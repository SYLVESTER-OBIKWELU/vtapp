<?php

namespace App\Support;

use App\Models\Mailbox;

/**
 * The mailbox selected in the admin sidebar. null means the default mailbox from
 * .env (IMAP_USERNAME for reading, MAIL_* for sending).
 */
class CurrentMailbox
{
    private const SESSION_KEY = 'admin.mailbox_id';

    public static function get(): ?Mailbox
    {
        static $cache = [];
        $id = session(self::SESSION_KEY);
        if (! $id) {
            return null;
        }
        if (! array_key_exists($id, $cache)) {
            $cache[$id] = Mailbox::find($id);
        }
        if (! $cache[$id]) {
            session()->forget(self::SESSION_KEY); // deleted meanwhile
        }

        return $cache[$id];
    }

    public static function id(): ?int
    {
        return self::get()?->id;
    }

    public static function isDefault(): bool
    {
        return self::get() === null;
    }

    public static function set(?int $id): void
    {
        $id ? session([self::SESSION_KEY => $id]) : session()->forget(self::SESSION_KEY);
    }

    /** Address shown for the selected mailbox. */
    public static function email(): ?string
    {
        return self::get()?->email ?? (config('inbox.username') ?: config('mail.from.address'));
    }

    public static function defaultEmail(): ?string
    {
        return config('inbox.username') ?: config('mail.from.address');
    }
}
