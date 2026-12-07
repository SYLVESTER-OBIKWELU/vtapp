<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Message extends Mailable
{
    use Queueable, SerializesModels;

    public $data;


    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $mail = $this->from($this->data['from_address'] ?? config('mail.from.address'), $this->data['name'])
            ->subject($this->data['subject'])
            ->view(($this->data['template'] ?? true) ? 'mail.template' : 'mail.plain')
            ->with('data', $this->data);

        // Forwarded attachments (fetched from the mailbox just before sending).
        foreach ($this->data['attach'] ?? [] as $file) {
            $mail->attachData($file['content'], $file['name'], ['mime' => $file['mime']]);
        }

        // Inbox replies: thread with the original message in the recipient's mail client.
        $inReplyTo = $this->data['in_reply_to'] ?? null;
        $references = $this->data['references'] ?? null;
        if ($inReplyTo || $references) {
            $mail->withSymfonyMessage(function (\Symfony\Component\Mime\Email $message) use ($inReplyTo, $references) {
                $headers = $message->getHeaders();
                if ($inReplyTo) {
                    $headers->addIdHeader('In-Reply-To', trim($inReplyTo, ' <>'));
                }
                $ids = collect(preg_split('/\s+/', trim(($references ?? '') . ' ' . ($inReplyTo ?? ''))))
                    ->filter()->map(fn ($id) => trim($id, '<>'))->unique()->values()->all();
                if ($ids) {
                    $headers->addIdHeader('References', $ids);
                }
            });
        }

        return $mail;
    }

//     public function build()
// {
//     // Attach and embed image if exists
//     if (!empty($this->data['image'])) {
//         $imagePath = public_path($this->data['image']);
//         if (file_exists($imagePath)) {
//             $this->withSymfonyMessage(function ($message) use ($imagePath) {
//                 $cid = $message->embedFromPath($imagePath);
//                 $this->data['embedded_image'] = $cid;
//             });
//         }
//     }

//     // Attach and embed logo
//     $logoPath = public_path('home/img/logo.png');
//     if (file_exists($logoPath)) {
//         $this->withSymfonyMessage(function ($message) use ($logoPath) {
//             $cid = $message->embedFromPath($logoPath);
//             $this->data['embedded_logo'] = $cid;
//         });
//     }

//     return $this->from(config('mail.from.address'), $this->data['name'])
//         ->subject($this->data['subject'])
//         ->view('mail.template')
//         ->with(['data' => $this->data]);
// }
}
