@extends('layouts.frontend')

@section('title', 'Privacy Policy | SortKut')
@section('meta_description', 'Understand how SortKut collects, uses, and protects your information.')

@section('content')
<main class="mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
    <section class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium sm:p-10">
        <p class="inline-flex items-center gap-2 rounded-full border border-cobalt/20 bg-cobalt/5 px-4 py-2 text-xs font-semibold text-cobalt sm:text-sm">
            <i data-lucide="shield-check" class="h-4 w-4"></i>
            Privacy
        </p>
        <h1 class="mt-4 text-3xl font-black sm:text-5xl">Privacy Policy</h1>
        <p class="mt-3 text-sm text-black/60">Last updated: {{ now()->format('F d, Y') }}</p>
    </section>

    <section class="cv-auto mt-8 space-y-5">
        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
            <h2 class="text-xl font-bold">1. Information We Collect</h2>
            <p class="mt-2 text-sm text-black/70">We may collect profile details, contact information, booking history, and device or usage information required to provide and improve SortKut services.</p>
        </article>

        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
            <h2 class="text-xl font-bold">2. How We Use Information</h2>
            <p class="mt-2 text-sm text-black/70">Your data helps us process bookings, send confirmations, provide customer support, personalize offers, and improve platform reliability.</p>
        </article>

        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
            <h2 class="text-xl font-bold">3. Data Sharing</h2>
            <p class="mt-2 text-sm text-black/70">We only share data with partner salons and trusted providers as necessary for booking fulfillment, payments, legal compliance, and platform operations.</p>
        </article>

        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
            <h2 class="text-xl font-bold">4. Data Security and Rights</h2>
            <p class="mt-2 text-sm text-black/70">We follow reasonable safeguards to protect your data. You may request profile updates or account-related actions by contacting support.</p>
        </article>
    </section>
</main>
@endsection
