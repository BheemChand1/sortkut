@extends('layouts.frontend')

@section('title', 'Terms and Conditions | SortKut')
@section('meta_description', 'Read the terms and conditions for using SortKut services.')

@section('content')
<main class="mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
    <section class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium sm:p-10">
        <p class="inline-flex items-center gap-2 rounded-full border border-cobalt/20 bg-cobalt/5 px-4 py-2 text-xs font-semibold text-cobalt sm:text-sm">
            <i data-lucide="file-text" class="h-4 w-4"></i>
            Legal
        </p>
        <h1 class="mt-4 text-3xl font-black sm:text-5xl">Terms and Conditions</h1>
        <p class="mt-3 text-sm text-black/60">Last updated: {{ now()->format('F d, Y') }}</p>
    </section>

    <section class="cv-auto mt-8 space-y-5">
        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
            <h2 class="text-xl font-bold">1. Platform Use</h2>
            <p class="mt-2 text-sm text-black/70">SortKut is a booking platform connecting users with salons and beauty parlours. By using this platform, you agree to provide accurate details and use services lawfully.</p>
        </article>

        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
            <h2 class="text-xl font-bold">2. Bookings and Cancellations</h2>
            <p class="mt-2 text-sm text-black/70">Booking confirmation depends on slot availability. Cancellation and refund eligibility may vary based on timing, salon policy, and payment method.</p>
        </article>

        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
            <h2 class="text-xl font-bold">3. User Responsibilities</h2>
            <p class="mt-2 text-sm text-black/70">Users must maintain account confidentiality and are responsible for activities under their account. Misuse may result in temporary or permanent access restrictions.</p>
        </article>

        <article class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
            <h2 class="text-xl font-bold">4. Service Availability</h2>
            <p class="mt-2 text-sm text-black/70">We strive for uninterrupted access, but availability can be affected by maintenance, third-party issues, or force majeure events.</p>
        </article>
    </section>
</main>
@endsection
