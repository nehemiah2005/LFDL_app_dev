<section class="space-y-6">
    <header>
        <p class="font-mono text-[10px] font-bold tracking-[0.18em] uppercase text-red-400">
            {{ __('Danger zone') }}
        </p>
        <h2 class="mt-1 font-display text-lg tracking-wide text-lfdl-white">
            {{ __('Delete account') }}
        </h2>

        <p class="mt-2 font-sans text-sm leading-relaxed text-lfdl-muted">
            {{ __('Permanently delete your account, profile details, and order history. This action cannot be undone.') }}
        </p>
    </header>

    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="border border-red-500 px-4 py-2 font-mono text-xs font-bold tracking-wide uppercase text-red-300 transition hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-400">
        {{ __('Delete account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-5 p-6">
            @csrf
            @method('delete')

            <h2 class="font-display text-lg text-lfdl-white">
                {{ __('Delete your account?') }}
            </h2>

            <p class="font-sans text-sm leading-relaxed text-lfdl-muted">
                {{ __('Your profile and order history will be permanently deleted. Enter your current password to confirm.') }}
            </p>

            <div>
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       placeholder="{{ __('Current password') }}"
                       class="block w-full border border-lfdl-border bg-lfdl-black px-3 py-3 font-mono text-sm text-lfdl-white placeholder:text-lfdl-muted focus:border-lfdl-white focus:outline-none focus:ring-0">

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 !text-red-300" />
                <x-input-error :messages="$errors->userDeletion->get('account')" class="mt-2 !text-red-300" />
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                        class="border border-lfdl-border px-4 py-2 font-mono text-xs font-bold uppercase tracking-wide text-lfdl-white transition hover:bg-lfdl-white hover:text-lfdl-black focus:outline-none focus:ring-2 focus:ring-lfdl-white">
                    {{ __('Cancel') }}
                </button>

                <button type="submit"
                        class="border border-red-500 bg-red-600 px-4 py-2 font-mono text-xs font-bold uppercase tracking-wide text-white transition hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-400">
                    {{ __('Permanently delete') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
