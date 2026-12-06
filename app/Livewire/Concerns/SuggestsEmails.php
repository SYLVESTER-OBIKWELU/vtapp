<?php

namespace App\Livewire\Concerns;

use App\Models\Contact;
use App\Models\NewsLetter;
use App\Models\SentEmail;
use Livewire\Attributes\Renderless;

/**
 * Address suggestions for x-admin.email-chips (`suggest`): people you have emailed
 * from the panel, people who sent an enquiry, and newsletter subscribers.
 */
trait SuggestsEmails
{
    /**
     * @param  string[]  $exclude  addresses already added
     * @return array<int, array{email:string, name:?string, source:string}>
     */
    #[Renderless]
    public function suggestEmails(string $query, array $exclude = []): array
    {
        $query = strtolower(trim($query));
        if (mb_strlen($query) < 1 || mb_strlen($query) > 100) {
            return [];
        }

        $exclude = array_map('strtolower', $exclude);
        $like = '%' . addcslashes($query, '%_\\') . '%';
        $found = [];

        $add = function (string $email, ?string $name, string $source, int $score) use (&$found, $query, $exclude) {
            $email = strtolower(trim($email));
            if ($email === '' || in_array($email, $exclude, true) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return;
            }
            $haystack = $email . ' ' . strtolower((string) $name);
            if (! str_contains($haystack, $query)) {
                return;
            }
            // Prefer addresses/names that start with what was typed.
            if (str_starts_with($email, $query) || str_starts_with(strtolower((string) $name), $query)) {
                $score += 50;
            }
            $current = $found[$email] ?? null;
            if (! $current || $current['score'] < $score) {
                $found[$email] = [
                    'email' => $email,
                    'name' => $name ?: ($current['name'] ?? null),
                    'source' => $source,
                    'score' => $score,
                ];
            } elseif (! $current['name'] && $name) {
                $found[$email]['name'] = $name;
            }
        };

        // Recently emailed from the panel (most relevant).
        SentEmail::query()
            ->where(fn ($q) => $q->where('to', 'like', $like)->orWhere('cc', 'like', $like)->orWhere('bcc', 'like', $like))
            ->latest()->limit(40)->get(['to', 'cc', 'bcc'])
            ->each(function ($mail) use ($add) {
                foreach (array_merge($mail->to ?? [], $mail->cc ?? [], $mail->bcc ?? []) as $email) {
                    $add($email, null, 'Emailed before', 30);
                }
            });

        Contact::query()
            ->where(fn ($q) => $q->where('email', 'like', $like)->orWhere('name', 'like', $like))
            ->latest()->limit(20)->get(['name', 'email'])
            ->each(fn ($c) => $add($c->email, $c->name, 'Enquiry', 20));

        NewsLetter::query()->where('email', 'like', $like)->latest()->limit(20)->pluck('email')
            ->each(fn ($email) => $add($email, null, 'Subscriber', 10));

        return collect($found)->sortByDesc('score')->take(8)
            ->map(fn ($s) => ['email' => $s['email'], 'name' => $s['name'], 'source' => $s['source']])
            ->values()->all();
    }
}
