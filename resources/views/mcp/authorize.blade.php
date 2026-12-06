@php
    $allowed = method_exists($user, 'canUseMcp') && $user->canUseMcp();
    $redirect = collect($client->redirect_uris ?? [])->first();
    $redirectHost = $redirect ? parse_url($redirect, PHP_URL_HOST) . (parse_url($redirect, PHP_URL_PORT) ? ':' . parse_url($redirect, PHP_URL_PORT) : '') : 'unknown';
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')
    <title>Authorise {{ $client->name }} | VTAPP</title>
    <meta name="robots" content="noindex, nofollow">
</head>

<body class="bg-surface">
    <main class="flex min-h-dvh items-center justify-center px-5 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center justify-center gap-2.5">
                <x-site.logo class="h-8 w-auto" />
                <span class="text-lg font-semibold tracking-tight">VTAPP</span>
            </div>

            <div class="card overflow-hidden" style="box-shadow: var(--shadow-xl)">
                <div class="border-b border-line bg-ink px-7 py-6 text-white">
                    <p class="text-xs font-medium uppercase tracking-[0.14em] text-white/50">Authorisation request</p>
                    <h1 class="mt-2 text-xl font-semibold tracking-tight">
                        <span class="text-[#8fa2ff]">{{ $client->name }}</span> wants to access the VTAPP database
                    </h1>
                </div>

                <div class="space-y-6 px-7 py-6">
                    <div class="flex items-center gap-3 rounded-lg border border-line bg-surface px-4 py-3">
                        <span class="flex size-9 items-center justify-center rounded-full bg-brand text-sm font-semibold text-brand-fg">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 text-sm">
                            <p class="font-medium text-fg">{{ $user->name }}</p>
                            <p class="truncate text-muted">{{ $user->email }}</p>
                        </div>
                    </div>

                    @if ($allowed)
                        <div>
                            <p class="text-sm font-medium text-fg">This application will be able to:</p>
                            <ul class="mt-3 space-y-2.5 text-sm text-muted">
                                <li class="flex gap-2.5"><i class="icon icon-eye text-accent"></i> Read all content and run read-only SQL queries</li>
                                <li class="flex gap-2.5"><i class="icon icon-pencil-square text-accent"></i> Create, update and delete projects, reviews, messages, subscribers and settings</li>
                                <li class="flex gap-2.5"><i class="icon icon-exclamation-triangle text-amber-500"></i> Execute raw SQL that changes the live database</li>
                            </ul>
                        </div>

                        <div class="rounded-lg border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-sm text-fg">
                            Access is granted to your account for 8 hours (renewable for 30 days) and every change is logged.
                            Only approve if you started this sign-in yourself.
                        </div>
                    @else
                        <div class="rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-fg">
                            Your account does not have administrator access, so it cannot use the MCP server.
                        </div>
                    @endif

                    <dl class="space-y-1.5 text-xs text-subtle">
                        <div class="flex justify-between gap-4"><dt>Returns to</dt><dd class="font-mono text-muted">{{ $redirectHost }}</dd></div>
                        <div class="flex justify-between gap-4"><dt>Client ID</dt><dd class="truncate font-mono text-muted">{{ $client->getKey() }}</dd></div>
                    </dl>

                    <div class="flex gap-3 pt-1">
                        <form method="post" action="{{ route('passport.authorizations.deny') }}" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="state" value="{{ $request->state }}">
                            <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                            <input type="hidden" name="auth_token" value="{{ $authToken }}">
                            <button type="submit" class="btn btn-secondary w-full py-3">Deny</button>
                        </form>

                        @if ($allowed)
                            <form method="post" action="{{ route('passport.authorizations.approve') }}" class="flex-1">
                                @csrf
                                <input type="hidden" name="state" value="{{ $request->state }}">
                                <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                                <button type="submit" class="btn btn-primary w-full py-3">Approve</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-subtle">
                Signed in as {{ $user->email }} · Virtual Tech Applications
            </p>
        </div>
    </main>
</body>

</html>
