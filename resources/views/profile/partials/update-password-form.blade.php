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
            <div class="relative mt-2">
                <input id="update_password_current_password" name="current_password" type="password"
                       autocomplete="current-password" required
                       class="block w-full border border-lfdl-border bg-lfdl-black py-3 pl-3 pr-12 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
                <button type="button"
                        class="toggle-password absolute inset-y-0 right-0 flex w-11 items-center justify-center text-lfdl-muted transition hover:text-lfdl-white"
                        aria-label="Show password" aria-controls="update_password_current_password" aria-pressed="false">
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
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 !text-red-300" />
        </div>

        <div>
            <label for="update_password_password" class="block font-mono text-[10px] font-bold uppercase tracking-[0.15em] text-lfdl-muted">
                {{ __('New password') }}
            </label>
            <div class="relative mt-2">
                <input id="update_password_password" name="password" type="password"
                       autocomplete="new-password" required
                       class="block w-full border border-lfdl-border bg-lfdl-black py-3 pl-3 pr-12 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
                <button type="button"
                        class="toggle-password absolute inset-y-0 right-0 flex w-11 items-center justify-center text-lfdl-muted transition hover:text-lfdl-white"
                        aria-label="Show password" aria-controls="update_password_password" aria-pressed="false">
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
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 !text-red-300" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block font-mono text-[10px] font-bold uppercase tracking-[0.15em] text-lfdl-muted">
                {{ __('Confirm password') }}
            </label>
            <div class="relative mt-2">
                <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                       autocomplete="new-password" required
                       class="block w-full border border-lfdl-border bg-lfdl-black py-3 pl-3 pr-12 font-mono text-sm text-lfdl-white focus:border-lfdl-white focus:outline-none focus:ring-0">
                <button type="button"
                        class="toggle-password absolute inset-y-0 right-0 flex w-11 items-center justify-center text-lfdl-muted transition hover:text-lfdl-white"
                        aria-label="Show confirm password" aria-controls="update_password_password_confirmation" aria-pressed="false">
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
