<?php

namespace App\Services;

use App\Models\InboxFolder;
use App\Models\Mailbox;
use App\Models\InboxMessage;
use App\Support\EmailHtml;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;
use Webklex\PHPIMAP\Address;
use Webklex\PHPIMAP\Client;
use Webklex\PHPIMAP\ClientManager;
use Webklex\PHPIMAP\Folder;
use Webklex\PHPIMAP\Message;

/**
 * Reads one IMAP mailbox and keeps a local copy in inbox_folders / inbox_messages,
 * so the admin Inbox is fast and works offline. The default mailbox comes from
 * config/inbox.php (.env); extra mailboxes are App\Models\Mailbox rows.
 *
 * Always create it with Inbox::for($mailbox) (null = default mailbox).
 */
class Inbox
{
    private ?Client $client = null;

    final public function __construct(private ?Mailbox $mailbox = null)
    {
    }

    public static function for(?Mailbox $mailbox): static
    {
        return new static($mailbox);
    }

    public static function forFolder(InboxFolder $folder): static
    {
        return new static($folder->mailbox_id ? $folder->mailbox : null);
    }

    public function mailboxId(): ?int
    {
        return $this->mailbox?->id;
    }

    /** IMAP connection settings for this mailbox. */
    private function account(): array
    {
        if ($this->mailbox) {
            return [
                'host' => $this->mailbox->imap_host,
                'port' => $this->mailbox->imap_port,
                'encryption' => self::imapEncryption($this->mailbox->imap_encryption),
                'validate_cert' => true,
                'username' => $this->mailbox->login,
                'password' => $this->mailbox->password,
            ];
        }

        return [
            'host' => config('inbox.host'),
            'port' => config('inbox.port'),
            'encryption' => config('inbox.encryption'),
            'validate_cert' => config('inbox.validate_cert'),
            'username' => config('inbox.username'),
            'password' => config('inbox.password'),
        ];
    }

    public static function configured(?Mailbox $mailbox = null): bool
    {
        return $mailbox
            ? filled($mailbox->password)
            : filled(config('inbox.username')) && filled(config('inbox.password'));
    }

    /** Cache key scoped to a mailbox. */
    private static function key(string $name, ?int $mailboxId): string
    {
        return "inbox:{$name}:" . ($mailboxId ?? 'default');
    }

    /** Check that IMAP credentials work (used before saving a new mailbox). */
    public static function testLogin(string $host, int $port, string $username, string $password, string $encryption = 'ssl'): void
    {
        $client = (new ClientManager(['options' => ['soft_fail' => false]]))->make([
            'host' => $host, 'port' => $port, 'encryption' => self::imapEncryption($encryption), 'validate_cert' => true,
            'username' => $username, 'password' => $password, 'protocol' => 'imap', 'timeout' => 15,
        ]);
        $client->connect();
        $client->disconnect();
    }

    /** Stored encryption (ssl | starttls | none) as the IMAP client expects it. */
    private static function imapEncryption(?string $encryption): string|false
    {
        return match ($encryption) {
            'starttls' => 'starttls',
            'none' => false,
            default => 'ssl',
        };
    }

    public function client(): Client
    {
        if ($this->client) {
            return $this->client;
        }
        if (! self::configured($this->mailbox)) {
            throw new RuntimeException('The inbox is not configured. Add IMAP_USERNAME and IMAP_PASSWORD to the server .env file.');
        }

        $manager = new ClientManager([
            'options' => [
                'fetch' => \Webklex\PHPIMAP\IMAP::FT_PEEK, // reading here never marks mail as read
                'fetch_order' => 'desc',
                'soft_fail' => true,
            ],
        ]);

        $this->client = $manager->make($this->account() + [
            'protocol' => 'imap',
            'timeout' => config('inbox.timeout'),
        ]);
        $this->client->connect();

        return $this->client;
    }

    /**
     * Find the Inbox, Sent, Spam and Trash folders and record their IMAP paths.
     *
     * @return array<string, InboxFolder>
     */
    public function discoverFolders(): array
    {
        $found = [];
        foreach ($this->client()->getFolders(false) as $folder) {
            /** @var Folder $folder */
            if ($folder->no_select) {
                continue;
            }
            $key = $this->folderKey($folder);
            if ($key && ! isset($found[$key])) {
                $found[$key] = $folder;
            }
        }

        $models = [];
        foreach ($found as $key => $folder) {
            $models[$key] = InboxFolder::updateOrCreate(['mailbox_id' => $this->mailboxId(), 'key' => $key], [
                'path' => $folder->path,
                'name' => InboxFolder::LABELS[$key][0],
            ]);
        }

        return $models;
    }

    private function folderKey(Folder $folder): ?string
    {
        $path = strtolower($folder->path);
        $name = strtolower($folder->name);

        return match (true) {
            $path === 'inbox' => 'inbox',
            str_contains($name, 'sent') => 'sent',
            str_contains($name, 'draft') => 'drafts',
            str_contains($name, 'junk') || str_contains($name, 'spam') => 'junk',
            str_contains($name, 'trash') || str_contains($name, 'deleted') || str_contains($name, 'bin') => 'trash',
            default => null,
        };
    }

    /**
     * Import new mail, drop messages removed on the server and refresh read flags.
     *
     * @return array<string, int> new messages per folder
     */
    public function sync(): array
    {
        // Folder discovery is a separate round trip; folders rarely change, so do it hourly.
        $folders = InboxFolder::forMailbox($this->mailboxId())->get()->keyBy('key')->all();
        $discovered = self::key('folders-discovered', $this->mailboxId());
        if (! $folders || ! Cache::has($discovered)) {
            $folders = $this->discoverFolders();
            Cache::put($discovered, true, now()->addHour());
        }

        $result = [];
        foreach ($folders as $key => $folder) {
            try {
                $result[$key] = $this->syncFolder($folder);
            } catch (Throwable $e) {
                Log::warning("Inbox sync failed for {$folder->path}: " . $e->getMessage());
                $result[$key] = 0;
            }
        }

        $this->repairHeaders();
        $this->threadMessages();

        return $result;
    }

    /** True while a sync is running (page requests never wait for one). */
    public static function syncing(?int $mailboxId = null): bool
    {
        return Cache::has(self::key('syncing', $mailboxId));
    }

    /** Outcome of the last background sync: ['new' => int] and/or an error message. */
    public static function lastResult(?int $mailboxId = null): array
    {
        return [
            'new' => (int) (Cache::get(self::key('last-result', $mailboxId))['new'] ?? 0),
            'error' => Cache::get(self::key('last-error', $mailboxId)),
        ];
    }

    /**
     * Start a sync after the current response has been sent. Returns false if one is
     * already running. The outcome is kept in the cache for the page to report.
     */
    public static function syncInBackground(?Mailbox $mailbox = null): bool
    {
        $id = $mailbox?->id;
        if (! self::configured($mailbox) || ! Cache::add(self::key('syncing', $id), now()->timestamp, 180)) {
            return false;
        }

        dispatch(function () use ($id) {
            @set_time_limit(170);
            try {
                $result = static::for($id ? Mailbox::find($id) : null)->sync();
                Cache::put(self::key('last-result', $id), ['new' => array_sum($result), 'at' => now()->timestamp], 600);
                Cache::forget(self::key('last-error', $id));
            } catch (Throwable $e) {
                report($e);
                Cache::put(self::key('last-error', $id), $e->getMessage(), 600);
            } finally {
                Cache::forget(self::key('syncing', $id));
            }
        })->afterResponse();

        return true;
    }

    public function syncFolder(InboxFolder $folder): int
    {
        // Read/unread changes made in the admin in the last few minutes (e.g. opening a
        // message) win over server state this sync reads before they reach the server.
        $startedAt = now()->subMinutes(2);
        $client = $this->client();
        $status = $client->openFolder($folder->path, true);
        $uidvalidity = (int) ($status['uidvalidity'] ?? 0);

        // The server renumbered this folder: start again.
        if ($folder->uidvalidity && $uidvalidity && $folder->uidvalidity !== $uidvalidity) {
            $folder->messages()->delete();
            $folder->last_uid = 0;
        }

        $serverUids = array_map('intval', array_values((array) $client->getConnection()->getUid()->validatedData()));
        rsort($serverUids);

        // Keep a local copy of the newest messages (initial_limit) plus anything newer
        // than we have seen. Imports are capped per run (smaller when triggered from a
        // web request) and the rest continues on the next sync, so no run times out.
        $lastUid = (int) $folder->last_uid;
        $wanted = array_values(array_unique(array_merge(
            array_slice($serverUids, 0, (int) config('inbox.initial_limit')),
            array_filter($serverUids, fn ($uid) => $uid > $lastUid),
        )));
        $local = $folder->messages()->pluck('uid')->map(fn ($u) => (int) $u)->all();
        $missing = array_values(array_diff($wanted, $local));
        rsort($missing);
        $perRun = app()->runningInConsole() ? (int) config('inbox.batch_limit') : 40;
        $new = array_slice($missing, 0, $perRun);

        foreach (array_chunk($new, 20) as $chunk) {
            try {
                $messages = $this->fetch($folder, $chunk, withBody: true);
            } catch (Throwable $e) {
                Log::warning("Inbox: could not fetch messages from {$folder->path}: " . $e->getMessage());

                continue;
            }
            foreach ($messages as $message) {
                try {
                    $this->store($folder, $message);
                } catch (Throwable $e) {
                    // One unusual message must not block the rest of the folder.
                    Log::warning("Inbox: skipped message {$message->uid} in {$folder->path}: " . $e->getMessage());
                }
            }
        }

        // Forget messages deleted or moved elsewhere.
        if ($serverUids) {
            $folder->messages()->whereNotIn('uid', $serverUids)->delete();
        } else {
            $folder->messages()->delete();
        }

        // Refresh read/flag state for the most recent messages (changes made in webmail or on a phone).
        $recent = $folder->messages()->orderByDesc('uid')->limit(50)->pluck('id', 'uid')->all();
        if ($recent) {
            foreach (array_chunk(array_keys($recent), 50) as $chunk) {
                foreach ($this->fetch($folder, $chunk, withBody: false) as $message) {
                    $flags = $this->flags($message);
                    InboxMessage::whereKey($recent[(int) $message->uid] ?? 0)
                        ->where('updated_at', '<', $startedAt)
                        ->update($flags);
                }
            }
        }

        $folder->fill([
            'uidvalidity' => $uidvalidity ?: $folder->uidvalidity,
            // Advance only once everything missing is imported, so nothing gets skipped.
            'last_uid' => count($missing) <= $perRun ? max($lastUid, $serverUids[0] ?? 0) : $lastUid,
            'total' => count($serverUids),
            'unread' => $folder->messages()->where('seen', false)->count(),
            'synced_at' => now(),
        ])->save();

        return count($new);
    }

    /** @return iterable<Message> */
    private function fetch(InboxFolder $folder, array $uids, bool $withBody): iterable
    {
        if (! $uids) {
            return [];
        }
        $imapFolder = $this->client()->getFolderByPath($folder->path);

        return $imapFolder->query()
            ->whereUidIn($uids)
            ->setFetchBody($withBody)
            ->setFetchFlags(true)
            ->leaveUnread()
            ->get();
    }

    private function flags(Message $message): array
    {
        $flags = collect($message->getFlags()->toArray())->map(fn ($f) => strtolower(ltrim((string) $f, '\\')));

        return [
            'seen' => $flags->contains('seen'),
            'flagged' => $flags->contains('flagged'),
            'answered' => $flags->contains('answered'),
        ];
    }

    private function store(InboxFolder $folder, Message $message): void
    {
        $from = $this->addresses($message->getFrom())[0] ?? null;
        $html = $message->hasHTMLBody() ? $message->getHTMLBody() : null;
        $text = $message->hasTextBody() ? $message->getTextBody() : null;

        // Inline images (cid:) become data URIs so they display; real attachments are listed.
        $attachments = [];
        foreach ($message->getAttachments() as $index => $attachment) {
            $cid = trim((string) $attachment->id, '<>');
            $mime = (string) ($attachment->getMimeType() ?: $attachment->content_type ?: 'application/octet-stream');
            $isInlineImage = $cid !== '' && $html && str_contains($html, 'cid:' . $cid) && str_starts_with($mime, 'image/');
            if ($isInlineImage && strlen((string) $attachment->content) <= 400 * 1024) {
                $html = str_replace('cid:' . $cid, 'data:' . $mime . ';base64,' . base64_encode($attachment->content), $html);

                continue;
            }
            $attachments[] = [
                'index' => $index,
                'name' => (string) ($attachment->name ?: $attachment->filename ?: 'attachment'),
                'size' => (int) $attachment->size,
                'mime' => $mime,
            ];
        }

        $plain = $text ?: ($html ? html_entity_decode(strip_tags(preg_replace(
            ['/<(style|script|head)\b[^>]*>.*?<\/\1>/is', '/<\/(p|div|h[1-6]|li|tr|td|blockquote)>|<br\s*\/?>/i'],
            ['', ' '],
            $html
        )), ENT_QUOTES | ENT_HTML5) : '');
        $date = $this->date($message);

        InboxMessage::updateOrCreate(
            ['inbox_folder_id' => $folder->id, 'uid' => (int) $message->uid],
            array_merge($this->flags($message), [
                'message_id' => $this->header($message, 'message_id'),
                'in_reply_to' => $this->header($message, 'in_reply_to'),
                'references' => Str::limit((string) $this->header($message, 'references'), 4000, ''),
                'from_name' => $from['name'] ?? null,
                'from_email' => $from['email'] ?? null,
                'to' => $this->addresses($message->getTo()),
                'cc' => $this->addresses($message->getCc()) ?: null,
                'reply_to' => $this->addresses($message->getReplyTo()) ?: null,
                'subject' => Str::limit(self::decodeHeader($this->header($message, 'subject')) ?? '', 250, ''),
                'snippet' => Str::limit(trim(preg_replace('/\s+/u', ' ', $plain)), 280, '…'),
                'html' => $html,
                'text' => $text,
                'attachments' => $attachments ?: null,
                'sent_at' => $date,
            ])
        );
    }

    /**
     * Decode MIME encoded-words (=?UTF-8?Q?...?= / =?UTF-8?B?...?=), including long
     * headers split into several words, and drop quotes wrapped around display names.
     */
    public static function decodeHeader(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        if (str_contains($value, '=?')) {
            // Whitespace between adjacent encoded words is not part of the text (RFC 2047).
            $value = preg_replace('/(\?=)\s+(=\?)/', '$1$2', $value);
            $decoded = mb_decode_mimeheader($value);
            $value = $decoded !== '' ? $decoded : $value;
        }
        $value = trim(preg_replace('/\s+/u', ' ', $value));
        if (preg_match('/^"(.*)"$/su', $value, $m) || preg_match("/^'(.*)'$/su", $value, $m)) {
            $value = trim(stripslashes($m[1]));
        }

        return $value === '' ? null : $value;
    }

    /** Subject without Re:/Fwd: prefixes, for matching replies to their conversation. */
    public static function normalizeSubject(?string $subject): string
    {
        $subject = preg_replace('/^\s*(?:(?:re|fw|fwd|aw|sv|tr)\s*(?:\[\d+\])?\s*:\s*)+/iu', '', (string) $subject);

        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $subject)));
    }

    /**
     * Group this mailbox's messages into conversations, like Gmail: by the first
     * Message-ID in References (or In-Reply-To); replies without those headers join a
     * recent conversation with the same subject and the same correspondent.
     */
    public function threadMessages(): int
    {
        $scope = fn ($q) => $q->whereHas('folder', fn ($f) => $f->forMailbox($this->mailboxId()));
        $assigned = 0;

        InboxMessage::query()->where($scope)->whereNull('thread_id')
            ->orderBy('sent_at')->orderBy('id')
            ->select(['id', 'message_id', 'in_reply_to', 'references', 'subject', 'from_email', 'to', 'sent_at'])
            ->chunkById(200, function ($messages) use ($scope, &$assigned) {
                foreach ($messages as $message) {
                    $ids = array_values(array_filter(array_map(
                        fn ($id) => trim($id, " <>\t\r\n"),
                        preg_split('/\s+/', trim(($message->references ?? '') . ' ' . ($message->in_reply_to ?? '')))
                    )));

                    $thread = null;
                    if ($ids) {
                        // Join the conversation of any earlier message it refers to.
                        $wrapped = array_map(fn ($id) => "<{$id}>", $ids);
                        $thread = InboxMessage::query()->where($scope)->whereNotNull('thread_id')
                            ->whereIn('message_id', array_merge($ids, $wrapped))
                            ->orderBy('sent_at')->value('thread_id');
                        $thread ??= 't' . sha1(strtolower($ids[0]));
                    } elseif (self::normalizeSubject($message->subject) !== mb_strtolower(trim((string) $message->subject))) {
                        // "Re: ..." without headers: same subject + same correspondent, last 90 days.
                        $people = collect($message->to ?? [])->pluck('email')->push($message->from_email)->filter()->map(fn ($e) => strtolower($e))->all();
                        $base = self::normalizeSubject($message->subject);
                        $thread = InboxMessage::query()->where($scope)->whereNotNull('thread_id')->whereKeyNot($message->id)
                            ->where('subject', 'like', '%' . addcslashes($base, '%_\\') . '%')
                            ->where('sent_at', '>=', ($message->sent_at ?? now())->copy()->subDays(90))
                            ->orderByDesc('sent_at')->limit(20)->get(['thread_id', 'subject', 'from_email', 'to'])
                            ->first(function ($other) use ($base, $people) {
                                $theirs = collect($other->to ?? [])->pluck('email')->push($other->from_email)->filter()->map(fn ($e) => strtolower($e))->all();

                                return self::normalizeSubject($other->subject) === $base && array_intersect($people, $theirs);
                            })?->thread_id;
                    }

                    $own = trim((string) $message->message_id, ' <>');
                    $thread ??= 't' . sha1($own !== '' ? strtolower($own) : 'msg-' . $message->id);
                    InboxMessage::whereKey($message->id)->update(['thread_id' => $thread]);
                    $assigned++;
                }
            });

        return $assigned;
    }

    /**
     * Save a draft into the mailbox's Drafts folder (visible in webmail too), replacing
     * $replace if given. Returns the local copy of the new draft.
     *
     * @param  string[]  $to
     * @param  string[]  $cc
     * @param  string[]  $bcc
     */
    public function saveDraft(array $to, array $cc, array $bcc, string $subject, string $html, ?InboxMessage $replace = null): ?InboxMessage
    {
        $drafts = InboxFolder::forMailbox($this->mailboxId())->where('key', 'drafts')->first()
            ?? ($this->discoverFolders()['drafts'] ?? null);
        if (! $drafts) {
            throw new RuntimeException('This mailbox has no Drafts folder.');
        }

        $fromAddress = $this->mailbox?->email ?? (config('inbox.username') ?: config('mail.from.address'));
        $email = (new \Symfony\Component\Mime\Email())
            ->from(new \Symfony\Component\Mime\Address($fromAddress, (string) ($this->mailbox?->name ?: config('app.name'))))
            ->subject($subject !== '' ? $subject : '(no subject)')
            ->html($html !== '' ? $html : '<p></p>')
            ->text(trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5)));
        foreach ($to as $a) {
            $email->addTo($a);
        }
        foreach ($cc as $a) {
            $email->addCc($a);
        }
        foreach ($bcc as $a) {
            $email->addBcc($a);
        }

        $this->client()->getFolderByPath($drafts->path)?->appendMessage($email->toString(), ['\\Draft', '\\Seen']);

        if ($replace) {
            $this->deleteMessage($replace);
        }

        $this->syncFolder($drafts);
        $this->threadMessages();

        return $drafts->messages()->orderByDesc('uid')->first();
    }

    /** Delete a message on the mail server and locally (used for drafts). */
    public function deleteMessage(InboxMessage $local): void
    {
        try {
            $this->remote($local)?->delete(true);
        } catch (Throwable $e) {
            Log::info('Could not delete the message on the mail server: ' . $e->getMessage());
        }
        $folder = $local->folder;
        $local->delete();
        $folder?->update(['total' => max(0, $folder->total - 1), 'unread' => $folder->messages()->where('seen', false)->count()]);
    }

    /** Fix subjects and names stored before headers were decoded. */
    public function repairHeaders(): int
    {
        $fixed = 0;
        InboxMessage::query()
            ->where(fn ($q) => $q->where('subject', 'like', '%=?%')->orWhere('from_name', 'like', '%=?%')
                ->orWhere('from_name', 'like', '"%')->orWhere('to', 'like', '%=?%')->orWhere('cc', 'like', '%=?%'))
            ->select(['id', 'subject', 'from_name', 'to', 'cc'])
            ->chunkById(100, function ($messages) use (&$fixed) {
                foreach ($messages as $message) {
                    $names = fn ($list) => $list ? array_map(fn ($a) => ['name' => self::decodeHeader($a['name'] ?? null), 'email' => $a['email'] ?? null], $list) : $list;
                    $message->update([
                        'subject' => self::decodeHeader($message->subject),
                        'from_name' => self::decodeHeader($message->from_name),
                        'to' => $names($message->to),
                        'cc' => $names($message->cc),
                    ]);
                    $fixed++;
                }
            });

        return $fixed;
    }

    private function header(Message $message, string $name): ?string
    {
        try {
            $value = $message->get($name);
            $value = is_object($value) && method_exists($value, 'toString') ? $value->toString() : (string) $value;
            $value = trim($value);

            return $value === '' ? null : $value;
        } catch (Throwable) {
            return null;
        }
    }

    private function date(Message $message): ?Carbon
    {
        try {
            return Carbon::instance($message->getDate()->toDate())->setTimezone(config('app.timezone'));
        } catch (Throwable) {
            return now();
        }
    }

    /** @return array<int, array{name:?string, email:string}> */
    private function addresses($attribute): array
    {
        $list = [];
        foreach (Arr::wrap($attribute?->all() ?? []) as $address) {
            if ($address instanceof Address && $address->mail) {
                $list[] = ['name' => self::decodeHeader($address->personal) ?: null, 'email' => strtolower($address->mail)];
            }
        }

        return $list;
    }

    public function remote(InboxMessage $local, bool $withBody = false): ?Message
    {
        $folder = $local->folder;
        $this->client()->openFolder($folder->path, true);

        foreach ($this->fetch($folder, [$local->uid], $withBody) as $message) {
            return $message;
        }

        return null;
    }

    /** Mark read/unread on the server as well as locally. */
    /**
     * Mark several messages read at once: one local query now, then one mail-server
     * connection after the response (instead of a connection per message).
     *
     * @param  \Illuminate\Support\Collection<int, InboxMessage>  $messages
     */
    public static function markSeenMany(\Illuminate\Support\Collection $messages): void
    {
        $messages = $messages->where('seen', false);
        if ($messages->isEmpty()) {
            return;
        }

        InboxMessage::whereIn('id', $messages->pluck('id'))->update(['seen' => true]);
        $folderIds = $messages->pluck('inbox_folder_id')->unique();
        foreach (InboxFolder::whereIn('id', $folderIds)->get() as $folder) {
            $folder->update(['unread' => $folder->messages()->where('seen', false)->count()]);
        }

        $ids = $messages->pluck('id')->all();
        dispatch(function () use ($ids) {
            $byMailbox = InboxMessage::with('folder')->whereIn('id', $ids)->get()->groupBy(fn ($m) => $m->folder?->mailbox_id ?? 0);
            foreach ($byMailbox as $items) {
                $service = static::forFolder($items->first()->folder); // one connection per mailbox
                foreach ($items as $local) {
                    try {
                        $service->remote($local)?->setFlag('Seen');
                    } catch (Throwable $e) {
                        Log::info('Could not update the read flag on the mail server: ' . $e->getMessage());
                    }
                }
            }
        })->afterResponse();
    }

    public function setSeen(InboxMessage $local, bool $seen): void
    {
        $local->update(['seen' => $seen]);
        $local->folder->update(['unread' => $local->folder->messages()->where('seen', false)->count()]);

        // Update the server after the response, so opening a message is instant.
        $id = $local->id;
        dispatch(function () use ($id, $seen) {
            try {
                $local = InboxMessage::with('folder')->find($id);
                $message = $local ? static::forFolder($local->folder)->remote($local) : null;
                $seen ? $message?->setFlag('Seen') : $message?->unsetFlag('Seen');
            } catch (Throwable $e) {
                Log::info('Could not update the read flag on the mail server: ' . $e->getMessage());
            }
        })->afterResponse();
    }

    public function markAnswered(InboxMessage $local): void
    {
        $local->update(['answered' => true]);

        try {
            $this->remote($local)?->setFlag('Answered');
        } catch (Throwable $e) {
            Log::info('Could not set the answered flag on the mail server: ' . $e->getMessage());
        }
    }

    /**
     * All attachments of a message in one fetch (used when forwarding). Stops adding
     * files once $maxBytes is reached, to stay within SMTP size limits.
     *
     * @return array<int, array{name:string, mime:string, content:string}>
     */
    public function attachments(InboxMessage $local, int $maxBytes = 20 * 1024 * 1024): array
    {
        $message = $this->remote($local, withBody: true);
        $files = [];
        $total = 0;
        foreach ($message?->getAttachments() ?? [] as $index => $attachment) {
            if (! collect($local->attachments ?? [])->contains('index', $index)) {
                continue; // inline images were already embedded in the body
            }
            $content = (string) $attachment->content;
            if ($total + strlen($content) > $maxBytes) {
                break;
            }
            $total += strlen($content);
            $files[] = [
                'name' => (string) ($attachment->name ?: $attachment->filename ?: 'attachment'),
                'mime' => (string) ($attachment->getMimeType() ?: 'application/octet-stream'),
                'content' => $content,
            ];
        }

        return $files;
    }

    /** @return array{name:string, mime:string, content:string}|null */
    public function attachment(InboxMessage $local, int $index): ?array
    {
        $message = $this->remote($local, withBody: true);
        $attachment = $message?->getAttachments()->get($index);
        if (! $attachment) {
            return null;
        }

        return [
            'name' => (string) ($attachment->name ?: $attachment->filename ?: 'attachment'),
            'mime' => (string) ($attachment->getMimeType() ?: 'application/octet-stream'),
            'content' => (string) $attachment->content,
        ];
    }

    /** Save a copy of a sent message (raw MIME) in the mailbox's Sent folder, so it shows in webmail too. */
    public function saveToSent(string $raw): void
    {
        $sent = InboxFolder::forMailbox($this->mailboxId())->where('key', 'sent')->first() ?? ($this->discoverFolders()['sent'] ?? null);
        if (! $sent) {
            return;
        }
        $this->client()->getFolderByPath($sent->path)?->appendMessage($raw, ['\\Seen']);
    }

    /** Body as safe HTML for display in a sandboxed frame. */
    public static function displayHtml(InboxMessage $message): string
    {
        if ($message->html) {
            return $message->html;
        }

        return '<div style="white-space:pre-wrap;font:14px/1.6 -apple-system,Segoe UI,Roboto,sans-serif">' . e((string) $message->text) . '</div>';
    }

    /** Plain-text version of a message, for quoting in replies. */
    public static function plainText(InboxMessage $message): string
    {
        if ($message->text) {
            return $message->text;
        }

        return trim(html_entity_decode(strip_tags(EmailHtml::clean((string) $message->html)), ENT_QUOTES | ENT_HTML5));
    }
}
