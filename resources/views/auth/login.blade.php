@extends('layouts.frontend')

@section('title', 'Login | SortKut')
@section('meta_description', 'Login to SortKut and manage your salon appointments with one tap booking.')

@section('content')
<main class="mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
    <section class="grid gap-8 lg:grid-cols-2 lg:items-center lg:gap-12">
        <div class="reveal space-y-5">
            <p class="inline-flex items-center gap-2 rounded-full border border-cobalt/20 bg-white px-4 py-2 text-sm font-semibold text-cobalt">
                <i data-lucide="shield-check" class="h-4 w-4"></i>
                Secure Login Experience
            </p>
            <h1 class="text-3xl font-extrabold leading-tight sm:text-5xl">
                Welcome back to
                <span class="bg-gradient-to-r from-cobalt via-velvet to-gold bg-clip-text text-transparent">SortKut</span>
            </h1>
            <p class="max-w-lg text-black/70">
                Sign in to book nearby salons, track appointments, and unlock personalized discounts.
            </p>
            <div class="grid max-w-md gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-4 shadow-premium">
                    <p class="text-xs text-black/60">Live Availability</p>
                    <p class="mt-1 text-lg font-bold">Real-Time</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-premium">
                    <p class="text-xs text-black/60">Partner Salons</p>
                    <p class="mt-1 text-lg font-bold">2K+</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-premium">
                    <p class="text-xs text-black/60">Booking Time</p>
                    <p class="mt-1 text-lg font-bold">~10 Sec</p>
                </div>
            </div>
        </div>

        <div class="reveal">
            <div class="glass mx-auto w-full max-w-md rounded-3xl p-6 shadow-premium sm:p-8">
                <div class="mb-5 grid grid-cols-2 rounded-xl bg-black/5 p-1 text-sm font-semibold">
                    <a href="{{ route('login') }}" class="rounded-lg bg-white px-3 py-2.5 text-center text-ink shadow-sm">User Login</a>
                    <a href="{{ route('partner.login') }}" class="rounded-lg px-3 py-2.5 text-center text-black/65 transition hover:text-ink">Partner Login</a>
                </div>

                <h2 class="text-2xl font-bold">Login</h2>
                <p class="mt-1 text-sm text-black/60">Access your account to continue booking.</p>

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-black/75">Email Address</label>
                        <input id="email" name="email" type="email" required autofocus autocomplete="username" placeholder="you@example.com" class="w-full rounded-xl border border-black/10 bg-white px-4 py-3 text-sm outline-none transition focus:border-cobalt focus:ring-2 focus:ring-cobalt/20" />
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-black/75">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password" class="w-full rounded-xl border border-black/10 bg-white px-4 py-3 text-sm outline-none transition focus:border-cobalt focus:ring-2 focus:ring-cobalt/20" />
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-black/70">
                            <input type="checkbox" name="remember" class="rounded border-black/20 text-cobalt focus:ring-cobalt/30" />
                            Remember me
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-medium text-cobalt hover:underline">Forgot Password?</a>
                        @endif
                    </div>

                    <button type="submit" class="min-h-[44px] w-full rounded-xl bg-ink px-4 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-cobalt">
                        Sign In
                    </button>

                    <div class="relative py-1 text-center text-xs uppercase tracking-[0.2em] text-black/40">
                        <span class="bg-white px-2">or</span>
                        <div class="absolute left-0 top-1/2 -z-10 h-px w-full -translate-y-1/2 bg-black/10"></div>
                    </div>

                    <button type="button" class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-black/10 bg-white px-4 py-3 text-sm font-semibold text-black transition hover:-translate-y-0.5 hover:border-cobalt hover:text-cobalt">
                        <svg class="h-5 w-5" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M44.5 20H24V28.5H35.8C34.8 33.7 30.6 36 24 36C16.8 36 11 30.2 11 23C11 15.8 16.8 10 24 10C27.1 10 30 11.1 32.3 13.2L38.6 6.9C34.7 3.3 29.6 1 24 1C11.3 1 1 11.3 1 24C1 36.7 11.3 47 24 47C36 47 46 38.2 46 24C46 22.6 45.9 21.3 44.5 20Z" fill="#FFC107"/>
                            <path d="M6.3 14.7L13.3 19.8C15.2 15.1 19.2 12 24 12C27.1 12 30 13.1 32.3 15.2L38.6 8.9C34.7 5.3 29.6 3 24 3C16.2 3 9.3 7.4 6.3 14.7Z" fill="#FF3D00"/>
                            <path d="M24 45C29.5 45 34.5 42.8 38.4 39.3L31.5 33.6C29.3 35.2 26.8 36 24 36C17.5 36 13.4 31.8 12.3 26.7L5.4 32C8.3 39.4 15.8 45 24 45Z" fill="#4CAF50"/>
                            <path d="M44.5 20H24V28.5H35.8C35.3 31.2 33.8 33.6 31.5 35.3L31.5 35.3L38.4 41C37.9 41.4 46 35.5 46 24C46 22.6 45.9 21.3 44.5 20Z" fill="#1976D2"/>
                        </svg>
                        Continue with Google
                    </button>

                    <p class="text-center text-xs text-black/50">Google sign-in is UI-only for now and will be connected later.</p>
                </form>

                @if (Route::has('register'))
                    <p class="mt-5 text-center text-sm text-black/70">
                        New to SortKut?
                        <a href="{{ route('register') }}" class="font-semibold text-cobalt hover:underline">Create account</a>
                    </p>
                @endif
            </div>
        </div>
    </section>
</main>
@endsection
