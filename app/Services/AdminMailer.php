<?php

namespace App\Services;

use App\Mail\Message;
use App\Mail\NewsLetter;
use App\Models\SentEmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends emails composed in the admin panel.
 *
 * queue() records the email and delivers it after the HTTP response has been sent,
 * so the admin UI responds immediately (no queue worker needed on shared hosting).
 * Progress and failures are written back to the sent_emails row.
 */
class AdminMailer
{
    /** Hard cap per send, to stay inside hosting SMTP limits. */
    public const MAX_RECIPIENTS = 300;

    /**
     * @param  array{type?:string, mode?:string, subject:string, body:string, to:array, cc?:array, bcc?:array, extra?:array}  $email
     */
    public static function queue(array $email): SentEmail
    {
        $to = self::normalise($email['to'] ?? []);
        $cc = self::normalise($email['cc'] ?? []);
        $bcc = self::normalise($email['bcc'] ?? []);
        $mode = $email['mode'] ?? 'single';

        $log = SentEmail::create([
            'user_id' => auth()->id(),
            'mailbox_id' => $email['mailbox_id'] ?? null,
            'type' => $email['type'] ?? 'compose',
            'mode' => $mode,
            'subject' => $email['subject'],
            'body' => $email['body'],
            'to' => $to,
            'cc' => $cc ?: null,
            'bcc' => $bcc ?: null,
            'recipient_count' => $mode === 'individual' ? count($to) : count($to) + count($cc) + count($bcc),
            'status' => 'queued',
        ]);

        $extra = $email['extra'] ?? [];
        dispatch(fn () => self::deliver($log->id, $extra))->afterResponse();

        return $log;
    }

    public static function deliver(int $id, array $extra = []): void
    {
        $log = SentEmail::find($id);
        if (! $log || ! in_array($log->status, ['queued', 'failed', 'partial'], true)) {
            return;
        }

        @set_time_limit(0);
        ignore_user_abort(true);
        $log->update(['status' => 'sending']);

        $data = array_merge([
            'name' => $log->mailbox?->name ?: config('app.name'),
            'from_address' => $log->mailbox?->email,
            'subject' => $log->subject,
            'body' => $log->body,
        ], $extra);

        // Forwarding from the inbox: pull the original attachments from the mailbox now.
        if (! empty($extra['forward_attachments_from'])) {
            try {
                $original = \App\Models\InboxMessage::with('folder')->find($extra['forward_attachments_from']);
                $data['attach'] = $original ? Inbox::forFolder($original->folder)->attachments($original) : [];
            } catch (Throwable $e) {
                Log::warning('Forward: could not fetch the original attachments: ' . $e->getMessage());
            }
        }

        $sent = 0;
        $failures = [];

        $mailer = self::mailer($log->mailbox);
        $raw = null;
        $send = function (array $to, array $cc = [], array $bcc = []) use ($log, $data, $mailer, &$sent, &$failures, &$raw) {
            try {
                // Each newsletter copy carries its recipient, for a one-click unsubscribe link.
                $mailData = $log->type === 'newsletter' && count($to) === 1 ? $data + ['recipient_email' => $to[0]] : $data;
                $mailable = $log->type === 'newsletter' ? new NewsLetter($mailData) : new Message($mailData);
                $pending = $mailer->to($to);
                if ($cc) {
                    $pending->cc($cc);
                }
                if ($bcc) {
                    $pending->bcc($bcc);
                }
                $raw = $pending->send($mailable)?->toString();
                $sent += count($to) + count($cc) + count($bcc);
            } catch (Throwable $e) {
                Log::warning('Admin email failed', ['sent_email_id' => $log->id, 'to' => $to, 'error' => $e->getMessage()]);
                foreach (array_merge($to, $cc, $bcc) as $address) {
                    $failures[] = ['email' => $address, 'error' => mb_substr($e->getMessage(), 0, 300)];
                }
            }
        };

        if ($log->mode === 'individual') {
            foreach ($log->to as $address) {
                $send([$address]);
            }
        } else {
            $send($log->to, $log->cc ?? [], $log->bcc ?? []);
        }

        // Replies from the admin inbox: keep a copy in the mailbox's Sent folder and flag the original.
        if ((! empty($extra['inbox_message_id']) || ! empty($extra['save_to_sent'])) && $raw && $sent > 0) {
            try {
                $inbox = Inbox::for($log->mailbox);
                $inbox->saveToSent($raw);
                if (! empty($extra['inbox_message_id']) && ($original = \App\Models\InboxMessage::find($extra['inbox_message_id']))) {
                    $inbox->markAnswered($original);
                }
            } catch (Throwable $e) {
                Log::info('Reply sent, but saving it to the Sent folder failed: ' . $e->getMessage());
            }
        }

        $failed = count($failures);
        $log->update([
            'sent_count' => $sent,
            'failed_count' => $failed,
            'failures' => $failures ?: null,
            'status' => $failed === 0 ? 'sent' : ($sent === 0 ? 'failed' : 'partial'),
            'sent_at' => now(),
        ]);
    }

    /** SMTP mailer for a mailbox (its own server and login), or the default mailer. */
    public static function mailer(?\App\Models\Mailbox $mailbox): \Illuminate\Contracts\Mail\Mailer
    {
        if (! $mailbox) {
            return Mail::mailer();
        }

        return self::smtp($mailbox->smtp_host, (int) $mailbox->smtp_port, $mailbox->smtp_encryption, $mailbox->login, $mailbox->password);
    }

    /**
     * An SMTP mailer for the given server. ssl = implicit TLS (usually port 465);
     * starttls / none = plain connection that upgrades to TLS when the server offers it (usually 587).
     */
    public static function smtp(string $host, int $port, ?string $encryption, string $username, string $password, int $timeout = 30): \Illuminate\Contracts\Mail\Mailer
    {
        return Mail::build([
            'transport' => 'smtp',
            'scheme' => $encryption === 'ssl' || ! $encryption ? 'smtps' : 'smtp',
            'host' => $host,
            'port' => $port,
            'username' => $username,
            'password' => $password,
            'timeout' => $timeout,
        ]);
    }

    /** Sign in to an SMTP server without sending anything; throws when it fails. */
    public static function testSmtp(string $host, int $port, ?string $encryption, string $username, string $password): void
    {
        $transport = self::smtp($host, $port, $encryption, $username, $password, 15)->getSymfonyTransport();
        $transport->start();
        $transport->stop();
    }

    /** Lower-case, trim, de-duplicate and keep only valid addresses. */
    public static function normalise(array $emails): array
    {
        return collect($emails)
            ->flatMap(fn ($e) => preg_split('/[\s,;]+/', (string) $e))
            ->map(fn ($e) => strtolower(trim($e, " \t\n\r\0\x0B<>")))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();
    }
}
