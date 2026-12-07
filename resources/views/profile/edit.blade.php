<x-app-layout>
    <div class="mx-auto w-full max-w-6xl px-5 py-10 sm:px-8 sm:py-14">
        <header class="mb-8 flex flex-col gap-6 border-b border-lfdl-border pb-7 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-lfdl-muted">
                    ACCOUNT / SETTINGS
                </p>
                <h1 class="font-display text-3xl leading-tight tracking-tight text-lfdl-white sm:text-4xl">
                    PROFILE
                </h1>
                <p class="mt-3 max-w-xl font-sans text-sm leading-relaxed text-lfdl-muted">
                    Manage your personal information, sign-in security, and account preferences.
                </p>
            </div>

            <div class="border-l-2 border-lfdl-white pl-4 sm:min-w-56">
                <p class="font-mono text-[9px] font-bold uppercase tracking-[0.16em] text-lfdl-muted">
                    Signed in as
                </p>
                <p class="mt-1 break-all font-mono text-xs text-lfdl-white">{{ auth()->user()->email }}</p>
                <form class="mt-4" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center border border-lfdl-white/70 px-4 py-2 font-mono text-[10px] font-bold tracking-[0.14em] uppercase text-lfdl-white transition hover:bg-lfdl-white hover:text-lfdl-black">
                        SIGN OUT
                    </button>
                </form>
            </div>
        </header>

        <div class="grid gap-5 lg:grid-cols-2">
            <section class="border border-lfdl-border bg-lfdl-surface p-5 sm:p-7">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="border border-lfdl-border bg-lfdl-surface p-5 sm:p-7">
                @include('profile.partials.update-password-form')
            </section>

            <section class="border border-red-900/80 bg-red-950/10 p-5 sm:p-7 lg:col-span-2">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>
