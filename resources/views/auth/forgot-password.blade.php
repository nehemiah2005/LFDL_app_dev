@extends('layouts.auth')

@section('title', 'PASSWORD RECOVERY — LIVE FAST, DIE LAST.')

@section('content')
    <a href="{{ route('home') }}" class="inline-block font-display text-3xl sm:text-4xl leading-[0.88] tracking-tighter uppercase text-lfdl-white mb-12 hover:opacity-80 transition">
        LIVE FAST,<br>
        DIE LAST.
    </a>

    <div class="mb-8">
        <p class="font-mono text-[10px] font-bold tracking-[0.2em] uppercase text-lfdl-muted mb-3">
            ACCOUNT RECOVERY
        </p>
        <h1 class="font-display text-3xl sm:text-4xl leading-[0.95] tracking-tight uppercase text-lfdl-white">
            Forgot your<br>password?
        </h1>
        <p class="mt-5 max-w-sm border-l border-lfdl-white pl-4 font-sans text-sm leading-6 text-lfdl-muted">
            Enter your email address and we will send you a secure password reset link.
        </p>
    </div>

    @if (session('status'))
        <div role="status" class="mb-6 border border-lfdl-white/40 bg-lfdl-surface px-4 py-3 font-mono text-xs leading-5 text-lfdl-white">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->has('email'))
        <div role="alert" class="mb-6 border border-red-500/70 bg-red-950/40 px-4 py-3 font-mono text-xs leading-5 text-red-200">
            {{ $errors->first('email') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5 font-mono">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-[10px] font-bold tracking-[0.15em] uppercase text-lfdl-white">
                Email address
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="email"
                   class="h-10 w-full border border-lfdl-border bg-lfdl-white px-3 text-xs text-lfdl-black focus:border-lfdl-white focus:outline-none focus:ring-2 focus:ring-lfdl-white/60">
        </div>

        <button type="submit"
                class="w-full border border-lfdl-white/80 py-3 text-[11px] font-bold tracking-[0.18em] uppercase text-lfdl-white transition hover:bg-lfdl-white hover:text-lfdl-black focus:outline-none focus:ring-2 focus:ring-lfdl-white focus:ring-offset-2 focus:ring-offset-lfdl-black">
            Email password reset link
        </button>
    </form>

    <a href="{{ route('login') }}" class="mt-6 inline-block font-mono text-[10px] tracking-[0.15em] uppercase text-lfdl-muted transition hover:text-lfdl-white">
        Back to sign in
    </a>
@endsection
