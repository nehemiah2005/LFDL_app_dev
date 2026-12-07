@extends('layouts.auth')

@section('title', 'RESET PASSWORD — LIVE FAST, DIE LAST.')

@section('content')
    <a href="{{ route('home') }}" class="mb-12 inline-block font-display text-3xl leading-[0.88] tracking-tighter uppercase text-lfdl-white transition hover:opacity-80 sm:text-4xl">
        LIVE FAST,<br>
        DIE LAST.
    </a>

    <div class="mb-8">
        <p class="mb-3 font-mono text-[10px] font-bold tracking-[0.2em] uppercase text-lfdl-muted">
            ACCOUNT RECOVERY
        </p>
        <h1 class="font-display text-3xl leading-[0.95] tracking-tight uppercase text-lfdl-white sm:text-4xl">
            Reset your<br>password
        </h1>
        <p class="mt-5 border-l border-lfdl-white pl-4 font-sans text-sm leading-6 text-lfdl-muted">
            Choose a new password to secure your account.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5 font-mono">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="mb-2 block text-[10px] font-bold tracking-[0.15em] uppercase text-lfdl-white">
                Email address
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
                   required
                   autofocus
                   autocomplete="username"
                   class="h-10 w-full border border-lfdl-border bg-lfdl-white px-3 text-xs text-lfdl-black focus:border-lfdl-white focus:outline-none focus:ring-2 focus:ring-lfdl-white/60">
            @if ($errors->has('email'))
                <p role="alert" class="mt-2 font-mono text-[11px] leading-5 text-red-300">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <div>
            <label for="password" class="mb-2 block text-[10px] font-bold tracking-[0.15em] uppercase text-lfdl-white">
                New password
            </label>
            <div class="relative">
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       class="h-10 w-full border border-lfdl-border bg-lfdl-white pl-3 pr-11 text-xs text-lfdl-black focus:border-lfdl-white focus:outline-none focus:ring-2 focus:ring-lfdl-white/60">
                <button type="button"
                        class="toggle-password absolute inset-y-0 right-0 flex w-10 items-center justify-center text-lfdl-black"
                        aria-label="Show password" aria-controls="password" aria-pressed="false">
                    <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg data-eye-closed aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" hidden>
                        <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14 14 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>
                </button>
            </div>
            @if ($errors->has('password'))
                <p role="alert" class="mt-2 font-mono text-[11px] leading-5 text-red-300">{{ $errors->first('password') }}</p>
            @endif
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-[10px] font-bold tracking-[0.15em] uppercase text-lfdl-white">
                Confirm new password
            </label>
            <div class="relative">
                <input id="password_confirmation"
                       type="password"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       class="h-10 w-full border border-lfdl-border bg-lfdl-white pl-3 pr-11 text-xs text-lfdl-black focus:border-lfdl-white focus:outline-none focus:ring-2 focus:ring-lfdl-white/60">
                <button type="button"
                        class="toggle-password absolute inset-y-0 right-0 flex w-10 items-center justify-center text-lfdl-black"
                        aria-label="Show password" aria-controls="password_confirmation" aria-pressed="false">
                    <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg data-eye-closed aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" hidden>
                        <path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14 14 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>
                    </svg>
                </button>
            </div>
            @if ($errors->has('password_confirmation'))
                <p role="alert" class="mt-2 font-mono text-[11px] leading-5 text-red-300">{{ $errors->first('password_confirmation') }}</p>
            @endif
        </div>

        <button type="submit"
                class="w-full border border-lfdl-white/80 py-3 text-[11px] font-bold tracking-[0.18em] uppercase text-lfdl-white transition hover:bg-lfdl-white hover:text-lfdl-black focus:outline-none focus:ring-2 focus:ring-lfdl-white focus:ring-offset-2 focus:ring-offset-lfdl-black">
            Reset password
        </button>
    </form>

    <a href="{{ route('login') }}" class="mt-6 inline-block font-mono text-[10px] tracking-[0.15em] uppercase text-lfdl-muted transition hover:text-lfdl-white">
        Back to sign in
    </a>
@endsection
