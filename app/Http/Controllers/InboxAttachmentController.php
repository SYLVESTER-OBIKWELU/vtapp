<?php

namespace App\Http\Controllers;

use App\Models\InboxMessage;
use App\Services\Inbox;
use Illuminate\Support\Str;
use Throwable;

/** Streams an attachment of an inbox message straight from the mail server. */
class InboxAttachmentController extends Controller
{
    public function __invoke(InboxMessage $message, int $index)
    {
        abort_unless(collect($message->attachments ?? [])->contains('index', $index), 404);

        try {
            $file = Inbox::forFolder($message->folder)->attachment($message, $index);
        } catch (Throwable $e) {
            report($e);
            abort(502, 'The mail server could not be reached.');
        }
        abort_unless($file, 404);

        $name = Str::of($file['name'])->replaceMatches('/[\x00-\x1F\/\\\\"]+/', '_')->limit(150, '')->toString() ?: 'attachment';

        return response($file['content'], 200, [
            'Content-Type' => $file['mime'],
            'Content-Disposition' => 'attachment; filename="' . $name . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
