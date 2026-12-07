@extends('layouts.auth')

@section('title', 'SIGN IN — LIVE FAST, DIE LAST.')

@section('content')
    <a href="{{ route('home') }}" class="inline-block font-display text-3xl sm:text-4xl leading-[0.88] tracking-tighter uppercase text-lfdl-white mb-12 hover:opacity-80 transition">
        LIVE FAST,<br>
        DIE LAST.
    </a>

    @if ($errors->any())
        <div class="mb-6 border border-red-500/70 bg-red-950/40 px-3.5 py-2.5 font-mono text-[11px] text-red-200">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5 font-mono">
        @csrf

        <div>
            <label for="email" class="block text-[10px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-2">
                EMAIL
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   class="w-full h-9 px-3 bg-lfdl-white text-lfdl-black text-xs focus:outline-none focus:ring-2 focus:ring-lfdl-white/60">
        </div>

        <div>
            <label for="password" class="block text-[10px] font-bold tracking-[0.15em] uppercase text-lfdl-white mb-2">
                PASSWORD
            </label>
            <div class="relative">
                <input id="password"
                       type="password"
                       name="password"
                       required
                       class="w-full h-9 pl-3 pr-11 bg-lfdl-white text-lfdl-black text-xs focus:outline-none focus:ring-2 focus:ring-lfdl-white/60">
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

            <div class="mt-2">
                <a href="{{ route('password.request') }}" class="text-[10px] tracking-[0.12em] uppercase text-lfdl-muted hover:text-lfdl-white transition">
                    FORGOT YOUR PASSWORD?
                </a>
            </div>
        </div>

        <div class="pt-3">
            <button type="submit"
                    class="w-full py-2.5 border border-lfdl-white/80 text-[11px] font-bold tracking-[0.18em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition">
                SIGN IN
            </button>
        </div>
    </form>

    <div class="my-6 text-center font-mono text-[10px] tracking-[0.18em] uppercase text-lfdl-muted">
        OR
    </div>

    <a href="{{ route('register') }}"
       class="block w-full py-2.5 bg-lfdl-white text-center font-mono text-[11px] font-bold tracking-[0.18em] uppercase text-lfdl-black hover:bg-lfdl-muted transition">
        CREATE ACCOUNT
    </a>
@endsection
