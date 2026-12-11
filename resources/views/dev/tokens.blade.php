@extends('layouts.dev')

@section('title', 'API tokens')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">API tokens</h2>
            <p class="mt-1 text-sm text-ink/60">
                Signed in as <span class="font-semibold text-ink">{{ $email }}</span>
            </p>
        </div>

        <form method="POST" action="{{ route('dev.logout') }}">
            @csrf
            <button type="submit" class="btn-ghost bg-red-600 text-gray-100 cursor-pointer px-3 py-2 text-xs">Sign out</button>
        </form>
    </div>

    @if (session('new_token'))
        <div class="mt-6 rounded-2xl bg-ink p-4">
            <p class="text-[11px] font-bold tracking-wider text-white/50 uppercase">
                New token &middot; {{ session('new_token_name') }}
            </p>
            <code id="new-token" class="mt-2 block font-mono text-sm break-all text-brand-300">{{ session('new_token') }}</code>
        </div>

        <button
            type="button"
            class="btn-primary cursor-pointer mt-3 w-full"
            onclick="navigator.clipboard.writeText(document.getElementById('new-token').textContent); this.textContent = 'Copied to clipboard';"
        >
            Copy token
        </button>

        <p class="mt-2 text-xs text-ink/55">Copy it now &mdash; it won't be shown again.</p>
    @endif

    <div class="mt-8 flex items-center justify-between gap-3">
        <h3 class="text-xs font-bold tracking-wider text-ink/60 uppercase">Your tokens</h3>
        <span class="text-xs font-semibold text-ink/50">{{ $tokens->count() }} of {{ $tokenLimit }}</span>
    </div>

    <ul class="mt-3 space-y-3">
        @forelse ($tokens as $token)
            <li class="flex items-center justify-between gap-4 rounded-2xl border border-ink/10 bg-white px-4 py-3">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ $token->name }}</p>
                    <p class="mt-0.5 text-xs text-ink/50">
                        Created {{ $token->created_at?->diffForHumans() }}
                        &middot;
                        {{ $token->last_used_at ? 'Last used '.$token->last_used_at->diffForHumans() : 'Never used' }}
                    </p>
                </div>

                <li class="flex items-center justify-between gap-4 rounded-2xl border border-ink/10 bg-white px-4 py-3">

                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ $token->name }}</p>
                    <p class="mt-0.5 text-xs text-ink/50">
                        Created {{ $token->created_at?->diffForHumans() }}
                        &middot;
                        {{ $token->last_used_at ? 'Last used '.$token->last_used_at->diffForHumans() : 'Never used' }}
                    </p>
                </div>

            <button
                type="button"
                class="btn-ghost bg-red-600 text-gray-100 cursor-pointer px-3 py-2 text-xs"
                data-revoke
                data-url="{{ route('dev.tokens.destroy', $token->id) }}"
                data-name="{{ $token->name }}">
                Revoke
            </button>
            </li>
            </li>
        @empty
            <li class="rounded-2xl border border-dashed border-ink/15 px-4 py-8 text-center text-sm text-ink/50">
                No tokens yet. Create one below.
            </li>
        @endforelse
    </ul>

    <div class="mt-8 rounded-2xl border border-ink/10 bg-ink/[0.02] p-4">
        <h3 class="text-sm font-bold">Create a token</h3>
        <p class="mt-1 text-xs text-ink/55">Give it a name so you can recognize it later.</p>

        <form method="POST" action="{{ route('dev.tokens.store') }}" class="mt-3 flex flex-col gap-3 sm:flex-row">
            @csrf

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                maxlength="255"
                placeholder="e.g. local-dev"
                class="form-field"
                @disabled($tokens->count() >= $tokenLimit)
            >

            <button type="submit" class="btn-primary text-gray-100 cursor-pointer shrink-0" @disabled($tokens->count() >= $tokenLimit)>
                Create token
            </button>
        </form>

        @if ($tokens->count() >= $tokenLimit)
            <p class="mt-2 text-xs font-semibold text-ink/60">Token limit reached. Revoke one before creating another.</p>
        @endif
    </div>

        <dialog
        id="revoke-dialog"
        class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-5 text-ink shadow-xl backdrop:bg-ink/40 backdrop:backdrop-blur-sm"
    >
        <h3 class="text-base font-bold">Revoke this token?</h3>
        <p class="mt-2 text-sm text-ink/60">
            <span id="revoke-name" class="font-semibold text-ink"></span>
            will stop working immediately. This can't be undone.
        </p>

        <form id="revoke-form" method="POST" class="mt-5 flex justify-end gap-2">
            @csrf
            @method('DELETE')

            <button type="button" id="revoke-cancel" class="btn-ghost  px-4 py-2 text-xs">Cancel</button>
            <button
                type="submit"
                class="rounded-xl bg-red-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
            >
                Revoke token
            </button>
        </form>
    </dialog>

    <script>
        (() => {
            const dialog = document.getElementById('revoke-dialog');
            const form = document.getElementById('revoke-form');
            const name = document.getElementById('revoke-name');

            document.querySelectorAll('[data-revoke]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    form.action = btn.dataset.url;
                    name.textContent = btn.dataset.name;
                    dialog.showModal();
                });
            });

            document.getElementById('revoke-cancel').addEventListener('click', () => dialog.close());

            // Click on the backdrop (outside the dialog box) closes it
            dialog.addEventListener('click', (e) => {
                if (e.target === dialog) dialog.close();
            });
        })();
    </script>
@endsection
