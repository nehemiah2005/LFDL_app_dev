<header class="relative w-full bg-lfdl-black text-lfdl-white" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-6 flex items-center justify-between">
        {{-- Stacked Brand Wordmark --}}
        <a href="{{ route('home') }}" class="font-display text-xl sm:text-2xl leading-[0.88] tracking-tighter uppercase hover:opacity-80 transition">
            LIVE FAST,<br>
            DIE LAST.
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden md:flex items-center gap-8 font-mono text-xs font-bold tracking-[0.15em] uppercase">
            <a href="{{ route('shop') }}" class="hover:text-lfdl-muted transition">SHOP</a>
            <a href="{{ route('lookbook') }}" class="hover:text-lfdl-muted transition">LOOKBOOK</a>
            <a href="{{ route('community') }}" class="hover:text-lfdl-muted transition">COMMUNITY</a>
            <a href="{{ route('contact') }}" class="hover:text-lfdl-muted transition">CONTACT</a>

            {{-- Opens Slide-Over Cart Drawer --}}
            <button type="button"
                    @click="$dispatch('open-cart')"
                    class="hover:text-lfdl-muted transition uppercase cursor-pointer">
                CART{{ ($drawerCartCount ?? 0) > 0 ? " ({$drawerCartCount})" : '' }}
            </button>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ url('/admin') }}" class="border border-lfdl-white px-2.5 py-1 hover:bg-lfdl-white hover:text-lfdl-black transition">
                        ADMIN
                    </a>
                @else
                    <a href="{{ url('/account') }}" class="hover:text-lfdl-muted transition">
                        ACCOUNT
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="hover:text-lfdl-muted transition">
                    PROFILE
                </a>
            @else
                <a href="{{ route('login') }}" class="hover:text-lfdl-muted transition">SIGN IN</a>
            @endauth
        </nav>

        {{-- Mobile Navigation --}}
        <button type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                @keydown.escape.window="mobileMenuOpen = false"
                class="flex md:hidden h-10 items-center gap-2 border border-lfdl-white px-3 font-mono text-xs font-bold tracking-widest uppercase"
                :aria-expanded="mobileMenuOpen"
                aria-controls="mobile-navigation">
            <span x-text="mobileMenuOpen ? 'CLOSE' : 'MENU'">MENU</span>
        </button>
    </div>

    <nav id="mobile-navigation"
         x-cloak
         x-show="mobileMenuOpen"
         x-transition
         @click.outside="mobileMenuOpen = false"
         class="absolute left-0 right-0 top-full z-50 border-t border-lfdl-white/30 bg-lfdl-black px-6 py-5 md:hidden">
        <div class="grid grid-cols-2 gap-px border border-lfdl-white/40 font-mono text-xs font-bold tracking-widest uppercase">
            <a href="{{ route('shop') }}" class="border-b border-r border-lfdl-white/40 px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">SHOP</a>
            <a href="{{ route('lookbook') }}" class="border-b border-lfdl-white/40 px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">LOOKBOOK</a>
            <a href="{{ route('community') }}" class="border-b border-r border-lfdl-white/40 px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">COMMUNITY</a>
            <a href="{{ route('contact') }}" class="border-b border-lfdl-white/40 px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">CONTACT</a>
            <button type="button"
                    @click="$dispatch('open-cart'); mobileMenuOpen = false"
                    class="border-r border-lfdl-white/40 px-4 py-4 text-left hover:bg-lfdl-white hover:text-lfdl-black">
                CART{{ ($drawerCartCount ?? 0) > 0 ? " ({$drawerCartCount})" : '' }}
            </button>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ url('/admin') }}" class="px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">ADMIN</a>
                @else
                    <a href="{{ url('/account') }}" class="px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">ACCOUNT</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">PROFILE</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-4 hover:bg-lfdl-white hover:text-lfdl-black">SIGN IN</a>
            @endauth
        </div>
    </nav>
</header>