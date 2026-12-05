@extends('layouts.app')

@section('title', 'CONTACT — LIVE FAST, DIE LAST.')

@section('content')
<div class="w-full border-t border-lfdl-white/40">
    <section class="max-w-4xl mx-auto px-6 sm:px-10 pt-10 pb-20 font-mono">
        <h1 class="text-xl sm:text-2xl font-bold tracking-[0.06em] text-lfdl-white mb-6">
            Contact
        </h1>

        @if (session('contact_sent'))
            <div class="mb-6 border border-lfdl-white/70 bg-lfdl-surface px-4 py-3 text-xs tracking-[0.06em] text-lfdl-white">
                {{ session('contact_sent') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 border border-red-500/70 bg-red-950/40 px-4 py-3 text-xs text-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Half-Width Stacked Inputs (Name, Email, Phone number) --}}
            <div class="w-full sm:w-1/2 space-y-4">
                <div>
                    <label for="name" class="block text-xs font-bold tracking-[0.06em] text-lfdl-white mb-1.5">
                        Name
                    </label>
                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name', auth()->user()->name ?? '') }}"
                           required
                           class="w-full h-9 px-3 bg-transparent border border-lfdl-white/70 text-xs text-lfdl-white focus:border-lfdl-white focus:outline-none transition">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold tracking-[0.06em] text-lfdl-white mb-1.5">
                        Email
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email', auth()->user()->email ?? '') }}"
                           required
                           class="w-full h-9 px-3 bg-transparent border border-lfdl-white/70 text-xs text-lfdl-white focus:border-lfdl-white focus:outline-none transition">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold tracking-[0.06em] text-lfdl-white mb-1.5">
                        Phone number
                    </label>
                    <input id="phone"
                           type="text"
                           name="phone"
                           value="{{ old('phone', auth()->user()->phone_number ?? '') }}"
                           class="w-full h-9 px-3 bg-transparent border border-lfdl-white/70 text-xs text-lfdl-white focus:border-lfdl-white focus:outline-none transition">
                </div>
            </div>

            {{-- Full-Width Message Textarea --}}
            <div class="pt-1">
                <label for="message" class="block text-xs font-bold tracking-[0.06em] text-lfdl-white mb-1.5">
                    Message
                </label>
                <textarea id="message"
                          name="message"
                          rows="7"
                          required
                          class="w-full p-3 bg-transparent border border-lfdl-white/70 text-xs text-lfdl-white focus:border-lfdl-white focus:outline-none transition resize-y">{{ old('message') }}</textarea>
            </div>

            {{-- Bottom-Right Outlined Submit Button --}}
            <div class="pt-3 flex justify-end">
                <button type="submit"
                        class="px-5 py-2 border border-lfdl-white/75 text-xs font-bold tracking-[0.08em] text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition cursor-pointer">
                    Submit
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
