<header class="sticky top-0 z-30 border-b border-black/5 bg-white/75 backdrop-blur-xl">
    <nav class="mx-auto w-full max-w-screen-2xl px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">Sort<span class="text-cobalt">Kut</span></a>

            <div class="hidden items-center gap-8 text-sm font-medium lg:flex">
                <a href="{{ url('/#how') }}" class="transition hover:text-cobalt">How It Works</a>
                <a href="{{ url('/#features') }}" class="transition hover:text-cobalt">Features</a>
                <a href="{{ url('/#offers') }}" class="transition hover:text-cobalt">Offers</a>
                <a href="{{ url('/#testimonials') }}" class="transition hover:text-cobalt">Testimonials</a>
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                @guest
                    <a href="{{ route('login') }}" class="rounded-full border border-ink/15 bg-white px-5 py-2.5 text-sm font-semibold text-ink transition hover:-translate-y-0.5 hover:border-cobalt hover:text-cobalt">User Login</a>
                    <a href="{{ route('partner.login') }}" class="rounded-full border border-gold/30 bg-gold/10 px-5 py-2.5 text-sm font-semibold text-ink transition hover:-translate-y-0.5 hover:border-gold hover:bg-gold/20">Partner Login</a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full border border-ink/15 bg-white px-5 py-2.5 text-sm font-semibold text-ink transition hover:-translate-y-0.5 hover:border-cobalt hover:text-cobalt">Dashboard</a>
                @endauth
                <a href="{{ url('/#download') }}" class="rounded-full bg-ink px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-cobalt">Download App</a>
            </div>

            <button id="mobile-menu-button" type="button" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-black/10 bg-white/80 p-2.5 text-ink lg:hidden" aria-label="Toggle menu" aria-expanded="false">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-black/5 pt-4 lg:hidden">
            <div class="flex flex-col gap-2 text-sm font-medium">
                <a href="{{ url('/#how') }}" class="rounded-lg px-3 py-3 transition hover:bg-white hover:text-cobalt">How It Works</a>
                <a href="{{ url('/#features') }}" class="rounded-lg px-3 py-3 transition hover:bg-white hover:text-cobalt">Features</a>
                <a href="{{ url('/#offers') }}" class="rounded-lg px-3 py-3 transition hover:bg-white hover:text-cobalt">Offers</a>
                <a href="{{ url('/#testimonials') }}" class="rounded-lg px-3 py-3 transition hover:bg-white hover:text-cobalt">Testimonials</a>
                @guest
                    <a href="{{ route('login') }}" class="rounded-full border border-ink/15 px-5 py-3 text-center text-sm font-semibold text-ink transition hover:border-cobalt hover:text-cobalt">User Login</a>
                    <a href="{{ route('partner.login') }}" class="rounded-full border border-gold/30 bg-gold/10 px-5 py-3 text-center text-sm font-semibold text-ink transition hover:border-gold hover:bg-gold/20">Partner Login</a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full border border-ink/15 px-5 py-3 text-center text-sm font-semibold text-ink transition hover:border-cobalt hover:text-cobalt">Dashboard</a>
                @endauth
                <a href="{{ url('/#download') }}" class="mt-1 rounded-full bg-ink px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-cobalt">Download App</a>
            </div>
        </div>
    </nav>
</header>
