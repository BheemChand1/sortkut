@extends('layouts.frontend')

@section('title', 'Partner Login | SortKut')
@section('meta_description', 'Partner login for salons and beauty parlours to manage slots, bookings, and customer flow on SortKut.')

@section('content')
<main class="mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
    <section class="grid gap-8 lg:grid-cols-2 lg:items-center lg:gap-12">
        <div class="reveal space-y-5">
            <p class="inline-flex items-center gap-2 rounded-full border border-gold/30 bg-gold/10 px-4 py-2 text-sm font-semibold text-ink">
                <i data-lucide="store" class="h-4 w-4"></i>
                Partner Portal Access
            </p>
            <h1 class="text-3xl font-extrabold leading-tight sm:text-5xl">
                Grow your salon with
                <span class="bg-gradient-to-r from-gold via-cobalt to-velvet bg-clip-text text-transparent">SortKut Partners</span>
            </h1>
            <p class="max-w-lg text-black/70">
                Sign in to manage appointments, update real-time availability, track peak hours, and improve customer retention.
            </p>
            <div class="grid max-w-md gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-4 shadow-premium">
                    <p class="text-xs text-black/60">Bookings Managed</p>
                    <p class="mt-1 text-lg font-bold">1.2L+</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-premium">
                    <p class="text-xs text-black/60">No-show Drop</p>
                    <p class="mt-1 text-lg font-bold">-38%</p>
                </div>
                <div class="rounded-2xl bg-white p-4 shadow-premium">
                    <p class="text-xs text-black/60">Avg. Response</p>
                    <p class="mt-1 text-lg font-bold">Instant</p>
                </div>
            </div>
        </div>

        <div class="reveal">
            <div class="glass mx-auto w-full max-w-md rounded-3xl p-6 shadow-premium sm:p-8">
                <div class="mb-5 grid grid-cols-2 rounded-xl bg-black/5 p-1 text-sm font-semibold">
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-center text-black/65 transition hover:text-ink">User Login</a>
                    <a href="{{ route('partner.login') }}" class="rounded-lg bg-white px-3 py-2.5 text-center text-ink shadow-sm">Partner Login</a>
                </div>

                <h2 class="text-2xl font-bold">Partner Login</h2>
                <p class="mt-1 text-sm text-black/60">For salon and parlour owners/managers.</p>

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-black/75">Business Email</label>
                        <input id="email" name="email" type="email" required autofocus autocomplete="username" placeholder="owner@salon.com" class="w-full rounded-xl border border-black/10 bg-white px-4 py-3 text-sm outline-none transition focus:border-cobalt focus:ring-2 focus:ring-cobalt/20" />
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-black/75">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password" class="w-full rounded-xl border border-black/10 bg-white px-4 py-3 text-sm outline-none transition focus:border-cobalt focus:ring-2 focus:ring-cobalt/20" />
                    </div>

                    <button type="submit" class="min-h-[44px] w-full rounded-xl bg-ink px-4 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-cobalt">
                        Sign In as Partner
                    </button>

                    <button type="button" class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-black/10 bg-white px-4 py-3 text-sm font-semibold text-black transition hover:-translate-y-0.5 hover:border-cobalt hover:text-cobalt">
                        <svg class="h-5 w-5" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M44.5 20H24V28.5H35.8C34.8 33.7 30.6 36 24 36C16.8 36 11 30.2 11 23C11 15.8 16.8 10 24 10C27.1 10 30 11.1 32.3 13.2L38.6 6.9C34.7 3.3 29.6 1 24 1C11.3 1 1 11.3 1 24C1 36.7 11.3 47 24 47C36 47 46 38.2 46 24C46 22.6 45.9 21.3 44.5 20Z" fill="#FFC107"/>
                            <path d="M6.3 14.7L13.3 19.8C15.2 15.1 19.2 12 24 12C27.1 12 30 13.1 32.3 15.2L38.6 8.9C34.7 5.3 29.6 3 24 3C16.2 3 9.3 7.4 6.3 14.7Z" fill="#FF3D00"/>
                            <path d="M24 45C29.5 45 34.5 42.8 38.4 39.3L31.5 33.6C29.3 35.2 26.8 36 24 36C17.5 36 13.4 31.8 12.3 26.7L5.4 32C8.3 39.4 15.8 45 24 45Z" fill="#4CAF50"/>
                            <path d="M44.5 20H24V28.5H35.8C35.3 31.2 33.8 33.6 31.5 35.3L31.5 35.3L38.4 41C37.9 41.4 46 35.5 46 24C46 22.6 45.9 21.3 44.5 20Z" fill="#1976D2"/>
                        </svg>
                        Continue with Google
                    </button>

                    <p class="text-center text-xs text-black/50">Partner Google sign-in is UI-only for now and will be connected later.</p>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection
