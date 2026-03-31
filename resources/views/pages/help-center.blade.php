@extends('layouts.frontend')

@section('title', 'Help Center | SortKut')
@section('meta_description', 'Get support for bookings, cancellations, refunds, and account help on SortKut.')

@section('content')
<main class="mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
    <section class="reveal rounded-3xl border border-black/5 bg-white p-6 shadow-premium sm:p-10">
        <p class="inline-flex items-center gap-2 rounded-full border border-cobalt/20 bg-cobalt/5 px-4 py-2 text-xs font-semibold text-cobalt sm:text-sm">
            <i data-lucide="life-buoy" class="h-4 w-4"></i>
            Support
        </p>
        <h1 class="mt-4 text-3xl font-black sm:text-5xl">Help Center</h1>
        <p class="mt-3 max-w-2xl text-black/70">Need help with your booking? Find quick answers below. If you still need support, contact us at hello@sortkut.com.</p>
    </section>

    <section class="cv-auto mt-8 grid gap-5 md:grid-cols-2">
        <article class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
            <h2 class="text-xl font-bold">Booking Issues</h2>
            <ul class="mt-3 space-y-2 text-sm text-black/70">
                <li>Unable to confirm slot: refresh and try another nearby slot.</li>
                <li>Wrong service selected: cancel and rebook from booking details.</li>
                <li>Salon did not receive booking: share booking ID with support.</li>
            </ul>
        </article>

        <article class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
            <h2 class="text-xl font-bold">Payments and Refunds</h2>
            <ul class="mt-3 space-y-2 text-sm text-black/70">
                <li>Failed payment attempts are auto-reversed within 5-7 business days.</li>
                <li>Refund timelines vary by payment method and bank policy.</li>
                <li>For refund status, contact support with your booking reference.</li>
            </ul>
        </article>

        <article class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
            <h2 class="text-xl font-bold">Cancellations</h2>
            <ul class="mt-3 space-y-2 text-sm text-black/70">
                <li>Open your booking details and select Cancel Appointment.</li>
                <li>Cancellation eligibility depends on salon policy and slot timing.</li>
                <li>Late cancellations may incur a fee.</li>
            </ul>
        </article>

        <article class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
            <h2 class="text-xl font-bold">Account and Login</h2>
            <ul class="mt-3 space-y-2 text-sm text-black/70">
                <li>Use Forgot Password on login to reset credentials securely.</li>
                <li>For account updates, visit profile after signing in.</li>
                <li>For partner accounts, use the dedicated Partner Login page.</li>
            </ul>
        </article>
    </section>
</main>
@endsection
