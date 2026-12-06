<section>
    <header class="mb-6">
        <p class="mb-2 font-mono text-[9px] font-bold uppercase tracking-[0.18em] text-lfdl-muted">
            {{ __('01 / Personal details') }}
        </p>
        <h2 class="font-display text-lg tracking-wide text-lfdl-white">
            {{ __('Profile information') }}
        </h2>

        <p class="mt-2 font-sans text-sm leading-relaxed text-lfdl-muted">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block font-mono text-[10px] font-bold uppercase tracking-[0.15em] text-lfdl-muted">
                {{ __('Name') }}
            </label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                   required autofocus autocomplete="name"
                   class="mt-2 block w-full border border-lfdl-border bg-lfdl-black px-3 py-3 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
            <x-input-error class="mt-2 !text-red-300" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block font-mono text-[10px] font-bold uppercase tracking-[0.15em] text-lfdl-muted">
                {{ __('Email address') }}
            </label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                   required autocomplete="username"
                   class="mt-2 block w-full border border-lfdl-border bg-lfdl-black px-3 py-3 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
            <x-input-error class="mt-2 !text-red-300" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-3 font-sans text-sm text-lfdl-muted">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="ml-1 font-mono text-xs text-lfdl-white underline underline-offset-4 hover:text-lfdl-muted focus:outline-none focus:ring-2 focus:ring-lfdl-white">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-mono text-xs text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="inline-flex items-center justify-center border border-lfdl-white px-5 py-3 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-lfdl-white transition hover:bg-lfdl-white hover:text-lfdl-black focus:outline-none focus:ring-2 focus:ring-lfdl-white focus:ring-offset-2 focus:ring-offset-lfdl-surface">
                {{ __('Save changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="font-mono text-xs uppercase tracking-wide text-green-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
