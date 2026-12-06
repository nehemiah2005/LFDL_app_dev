@extends('layouts.auth')

@section('title', 'VERIFY EMAIL — LIVE FAST, DIE LAST.')

@section('content')
    <a href="{{ route('home') }}" class="inline-block font-display text-2xl sm:text-3xl leading-[0.88] tracking-tighter uppercase text-lfdl-white mb-8 hover:opacity-80 transition">
        LIVE FAST,<br>
        DIE LAST.
    </a>

    <h1 class="mb-2 font-mono text-sm font-bold tracking-[0.15em] uppercase text-lfdl-white">
        VERIFY YOUR EMAIL
    </h1>
    <p class="mb-6 font-sans text-sm leading-relaxed text-lfdl-muted">
        Enter the six-digit code sent to <span class="text-lfdl-white">{{ $email }}</span>. The code expires in 10 minutes.
    </p>

    @if ($errors->any())
        <div class="mb-5 border border-red-500/70 bg-red-950/40 px-3.5 py-2 font-mono text-[11px] text-red-200" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('status'))
        <div class="mb-5 border border-lfdl-border px-3.5 py-2 font-mono text-[11px] text-lfdl-white" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.verify.submit') }}" class="space-y-4 font-mono">
        @csrf
        <div>
            <label for="otp" class="mb-1.5 block text-[9px] font-bold tracking-[0.15em] uppercase text-lfdl-white">
                VERIFICATION CODE
            </label>
            <input id="otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code"
                   pattern="[0-9]{6}" maxlength="6" required autofocus
                   class="h-10 w-full bg-lfdl-white px-3 text-center text-lg tracking-[0.5em] text-lfdl-black focus:outline-none">
        </div>
        <button type="submit"
                class="w-full border border-lfdl-white/80 py-2.5 text-[10px] font-bold tracking-[0.18em] uppercase text-lfdl-white transition hover:bg-lfdl-white hover:text-lfdl-black">
            VERIFY EMAIL
        </button>
    </form>

    <form method="POST" action="{{ route('register.verify.resend') }}" class="mt-4">
        @csrf
        <button type="submit" class="w-full py-2 font-mono text-[10px] tracking-wide text-lfdl-muted underline hover:text-lfdl-white">
            RESEND CODE
        </button>
    </form>
@endsection
