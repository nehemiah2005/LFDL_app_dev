<section>
    <header class="mb-6">
        <p class="mb-2 font-mono text-[9px] font-bold uppercase tracking-[0.18em] text-lfdl-muted">
            {{ __('02 / Security') }}
        </p>
        <h2 class="font-display text-lg tracking-wide text-lfdl-white">
            {{ __('Update password') }}
        </h2>

        <p class="mt-2 font-sans text-sm leading-relaxed text-lfdl-muted">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block font-mono text-[10px] font-bold uppercase tracking-[0.15em] text-lfdl-muted">
                {{ __('Current password') }}
            </label>
            <input id="update_password_current_password" name="current_password" type="password"
                   autocomplete="current-password" required
                   class="mt-2 block w-full border border-lfdl-border bg-lfdl-black px-3 py-3 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 !text-red-300" />
        </div>

        <div>
            <label for="update_password_password" class="block font-mono text-[10px] font-bold uppercase tracking-[0.15em] text-lfdl-muted">
                {{ __('New password') }}
            </label>
            <input id="update_password_password" name="password" type="password"
                   autocomplete="new-password" required
                   class="mt-2 block w-full border border-lfdl-border bg-lfdl-black px-3 py-3 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 !text-red-300" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block font-mono text-[10px] font-bold uppercase tracking-[0.15em] text-lfdl-muted">
                {{ __('Confirm password') }}
            </label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   autocomplete="new-password" required
                   class="mt-2 block w-full border border-lfdl-border bg-lfdl-black px-3 py-3 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 !text-red-300" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="inline-flex items-center justify-center border border-lfdl-white px-5 py-3 font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-lfdl-white transition hover:bg-lfdl-white hover:text-lfdl-black focus:outline-none focus:ring-2 focus:ring-lfdl-white focus:ring-offset-2 focus:ring-offset-lfdl-surface">
                {{ __('Update password') }}
            </button>

            @if (session('status') === 'password-updated')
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
