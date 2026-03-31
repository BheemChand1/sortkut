@extends('layouts.frontend')

@section('title', 'SortKut | Smart Salon Booking')
@section('meta_description', 'SortKut helps you book nearby salons and beauty parlours instantly with real-time availability and exclusive offers.')

@section('content')
<main>
    <section class="mx-auto grid w-full max-w-screen-2xl gap-10 px-4 py-10 sm:gap-12 sm:px-6 sm:py-14 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-20">
        <div class="reveal space-y-6" data-reveal-delay="1">
            <p class="inline-flex items-center gap-2 rounded-full border border-cobalt/20 bg-white px-4 py-2 text-xs font-semibold text-cobalt sm:text-sm">
                <i data-lucide="sparkles" class="h-4 w-4"></i>
                Tagline: Your Time, Your Style, Zero Waiting.
            </p>
            <h1 class="text-3xl font-black sm:text-5xl lg:text-6xl">
                <span class="block bg-gradient-to-r from-cobalt via-velvet to-gold bg-clip-text leading-[1.05] text-transparent">
                    Book Fast, Look Smart
                </span>
                <span class="font-devanagari mt-2 block py-1 bg-gradient-to-r from-velvet via-cobalt to-gold bg-clip-text text-[2rem] leading-[1.35] text-transparent sm:text-[2.85rem] lg:text-[3.5rem]">
                    अब बिना इंतज़ार!
                </span>
            </h1>
            <p class="max-w-xl text-base leading-relaxed text-black/70 sm:text-lg">
                Find nearby salons, book instantly, and skip the queue.
            </p>
            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                <a href="#download" class="btn-shimmer w-full rounded-full bg-ink px-6 py-3 text-center text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-cobalt sm:w-auto">Book Now</a>
                <a href="#download" class="btn-shimmer w-full rounded-full border border-ink/15 bg-white px-6 py-3 text-center text-sm font-semibold text-ink transition hover:-translate-y-0.5 hover:border-cobalt hover:text-cobalt sm:w-auto">Download App</a>
            </div>
            <div class="grid grid-cols-2 gap-4 pt-4 text-sm sm:grid-cols-3 sm:gap-6">
                <div>
                    <p class="text-2xl font-bold">1.2L+</p>
                    <p class="text-black/60">Bookings Completed</p>
                </div>
                <div>
                    <p class="text-2xl font-bold">4.8/5</p>
                    <p class="text-black/60">Average App Rating</p>
                </div>
                <div>
                    <p class="text-2xl font-bold">2K+</p>
                    <p class="text-black/60">Verified Partners</p>
                </div>
            </div>
        </div>

        <div class="reveal relative" data-reveal-delay="2">
            <div class="glass spotlight-card mx-auto w-full max-w-md rounded-[2rem] p-4 shadow-premium animate-floaty">
                <div class="rounded-[1.7rem] bg-ink p-5 text-white">
                    <div class="mb-5 flex items-center justify-between">
                        <p class="font-semibold">Nearby in 2.5 km</p>
                        <span class="animate-pulseGlow rounded-full bg-cobalt/20 px-3 py-1 text-xs text-cobalt">Live Slots</span>
                    </div>
                    <div class="space-y-3">
                        <div class="rounded-2xl bg-white/10 p-4">
                            <p class="font-semibold">Urban Glow Salon</p>
                            <p class="text-sm text-white/70">Haircut + Beard | 10:30 AM</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4">
                            <p class="font-semibold">Aura Beauty Studio</p>
                            <p class="text-sm text-white/70">Facial + Cleanup | 11:15 AM</p>
                        </div>
                    </div>
                    <button class="mt-5 w-full rounded-xl bg-gradient-to-r from-cobalt to-velvet px-4 py-3 text-sm font-semibold transition hover:brightness-110">Confirm in 1 Tap</button>
                </div>
            </div>
        </div>
    </section>

    <section id="how" class="cv-auto mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
        <div class="reveal mb-10 text-center">
            <h2 class="text-3xl font-bold sm:text-4xl">How It Works</h2>
            <p class="mx-auto mt-3 max-w-2xl text-black/65">Three quick steps to a no-queue salon experience.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            <article class="reveal glass hover-lift spotlight-card rounded-3xl p-6 shadow-premium" data-reveal-delay="1">
                <div class="mb-4 inline-flex rounded-xl bg-cobalt/10 p-3 text-cobalt"><i data-lucide="map-pin" class="h-6 w-6"></i></div>
                <h3 class="text-lg font-semibold">1. Find Nearby Salons</h3>
                <p class="mt-2 text-sm text-black/65">Use location-based search to discover top salons and parlours around you.</p>
            </article>
            <article class="reveal glass hover-lift spotlight-card rounded-3xl p-6 shadow-premium" data-reveal-delay="2">
                <div class="mb-4 inline-flex rounded-xl bg-velvet/10 p-3 text-velvet"><i data-lucide="calendar-clock" class="h-6 w-6"></i></div>
                <h3 class="text-lg font-semibold">2. Choose Your Time Slot</h3>
                <p class="mt-2 text-sm text-black/65">See real-time availability and pick the exact appointment time that suits your day.</p>
            </article>
            <article class="reveal glass hover-lift spotlight-card rounded-3xl p-6 shadow-premium" data-reveal-delay="3">
                <div class="mb-4 inline-flex rounded-xl bg-gold/10 p-3 text-gold"><i data-lucide="badge-check" class="h-6 w-6"></i></div>
                <h3 class="text-lg font-semibold">3. Book Instantly</h3>
                <p class="mt-2 text-sm text-black/65">Confirm in seconds and walk in right on time without waiting in long queues.</p>
            </article>
        </div>
    </section>

    <section id="features" class="cv-auto mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
        <div class="reveal mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold sm:text-4xl">Built for Speed, Comfort, and Value</h2>
                <p class="mt-3 max-w-2xl text-black/65">Everything you need for hassle-free salon bookings in one clean experience.</p>
            </div>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
                <i data-lucide="zap" class="h-6 w-6 text-cobalt"></i>
                <h3 class="mt-4 font-semibold">Instant Nearby Booking</h3>
                <p class="mt-2 text-sm text-black/65">Book salons and beauty parlours near you in just a few taps.</p>
            </div>
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
                <i data-lucide="clock-3" class="h-6 w-6 text-cobalt"></i>
                <h3 class="mt-4 font-semibold">Real-Time Availability</h3>
                <p class="mt-2 text-sm text-black/65">Live time slots help you avoid delays and wasted travel.</p>
            </div>
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="3">
                <i data-lucide="ticket-percent" class="h-6 w-6 text-cobalt"></i>
                <h3 class="mt-4 font-semibold">Exclusive Discounts</h3>
                <p class="mt-2 text-sm text-black/65">Unlock member-only deals, offers, and cashback campaigns.</p>
            </div>
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
                <i data-lucide="calendar-plus" class="h-6 w-6 text-cobalt"></i>
                <h3 class="mt-4 font-semibold">Easy Scheduling</h3>
                <p class="mt-2 text-sm text-black/65">Plan and reschedule appointments effortlessly whenever needed.</p>
            </div>
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
                <i data-lucide="layout-grid" class="h-6 w-6 text-cobalt"></i>
                <h3 class="mt-4 font-semibold">Clean User Experience</h3>
                <p class="mt-2 text-sm text-black/65">Simple navigation, smart filters, and smooth booking flow.</p>
            </div>
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="3">
                <i data-lucide="crosshair" class="h-6 w-6 text-cobalt"></i>
                <h3 class="mt-4 font-semibold">Location-Based Search</h3>
                <p class="mt-2 text-sm text-black/65">Discover highly rated salons exactly where you need them.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-screen-2xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8 lg:py-12">
        <div class="reveal rounded-3xl bg-ink p-6 text-white shadow-premium sm:p-8">
            <div class="grid gap-5 lg:grid-cols-2 lg:gap-6">
                <div class="lg:col-span-2">
                    <p class="text-xs uppercase tracking-[0.2em] text-white/60">Why SortKut</p>
                    <h2 class="mt-2 text-2xl font-bold sm:text-3xl">Why Choose SortKut</h2>
                    <p class="mt-2 max-w-3xl text-sm text-white/75 sm:text-base">
                        SortKut is built for people who value time, consistency, and quality. From instant discovery to on-time service,
                        every step is designed to reduce friction and make personal care bookings feel effortless.
                    </p>
                    <div class="mt-4 grid gap-2 text-xs text-white/80 sm:grid-cols-3 sm:text-sm">
                        <p class="rounded-xl border border-white/15 bg-white/5 px-3 py-2">Smart slot engine</p>
                        <p class="rounded-xl border border-white/15 bg-white/5 px-3 py-2">Verified partners</p>
                        <p class="rounded-xl border border-white/15 bg-white/5 px-3 py-2">Transparent pricing</p>
                    </div>
                </div>

                <div class="rounded-2xl bg-white/10 p-5 hover-lift spotlight-card">
                    <i data-lucide="hourglass" class="h-5 w-5 text-cobalt"></i>
                    <h3 class="mt-3 text-lg font-semibold">No Waiting Time</h3>
                    <p class="mt-2 text-sm text-white/70">Pick a real-time slot and arrive when your service is ready.</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-5 hover-lift spotlight-card">
                    <i data-lucide="shield-check" class="h-5 w-5 text-cobalt"></i>
                    <h3 class="mt-3 text-lg font-semibold">Verified Salons</h3>
                    <p class="mt-2 text-sm text-white/70">Trusted, quality-checked salons with clear ratings and details.</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-5 hover-lift spotlight-card">
                    <i data-lucide="badge-percent" class="h-5 w-5 text-cobalt"></i>
                    <h3 class="mt-3 text-lg font-semibold">Best Deals Daily</h3>
                    <p class="mt-2 text-sm text-white/70">Daily offers, member perks, and loyalty rewards in one place.</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-5 hover-lift spotlight-card">
                    <i data-lucide="refresh-ccw" class="h-5 w-5 text-cobalt"></i>
                    <h3 class="mt-3 text-lg font-semibold">Flexible Rebooking</h3>
                    <p class="mt-2 text-sm text-white/70">Reschedule quickly in a few taps without starting over.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="offers" class="cv-auto mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
        <div class="reveal mb-10 text-center">
            <h2 class="text-3xl font-bold sm:text-4xl">Offers and Deals</h2>
            <p class="mx-auto mt-3 max-w-2xl text-black/65">Premium grooming should feel good and cost less.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            <div class="reveal hover-lift spotlight-card rounded-3xl bg-gradient-to-br from-cobalt to-velvet p-6 text-white shadow-premium" data-reveal-delay="1">
                <p class="text-sm uppercase tracking-widest text-white/80">Starter Offer</p>
                <h3 class="mt-2 text-3xl font-bold">40% OFF</h3>
                <p class="mt-3 text-white/90">On your first booking above Rs. 399.</p>
            </div>
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-gold/30 bg-white p-6 shadow-premium" data-reveal-delay="2">
                <p class="text-sm uppercase tracking-widest text-gold">Weekday Saver</p>
                <h3 class="mt-2 text-3xl font-bold">Flat Rs.150 OFF</h3>
                <p class="mt-3 text-black/70">For appointments booked Mon to Thu, 11AM-4PM.</p>
            </div>
            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="3">
                <p class="text-sm uppercase tracking-widest text-cobalt">Loyalty Rewards</p>
                <h3 class="mt-2 text-3xl font-bold">Every 5th Booking</h3>
                <p class="mt-3 text-black/70">Get free add-on services and member-only specials.</p>
            </div>
        </div>
    </section>

    <section id="testimonials" class="cv-auto mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
        <div class="reveal mb-10 text-center">
            <h2 class="text-3xl font-bold sm:text-4xl">Loved by Busy People</h2>
            <p class="mx-auto mt-3 max-w-2xl text-black/65">From professionals to students, everyone values no-wait bookings.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            <figure class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="1">
                <p class="text-black/75">"I booked on my lunch break, walked in at my slot, and finished in 30 minutes. Brilliant experience."</p>
                <figcaption class="mt-5 font-semibold">Ritika M. - Product Designer</figcaption>
            </figure>
            <figure class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="2">
                <p class="text-black/75">"The real-time slots are super accurate. No awkward waiting room delays anymore."</p>
                <figcaption class="mt-5 font-semibold">Arjun K. - Software Engineer</figcaption>
            </figure>
            <figure class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-6 shadow-premium" data-reveal-delay="3">
                <p class="text-black/75">"The offers are amazing and the UI is so clean. I now book everything through SortKut."</p>
                <figcaption class="mt-5 font-semibold">Neha S. - MBA Student</figcaption>
            </figure>
        </div>
    </section>

    <section id="ratings" class="cv-auto mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
        <div class="reveal mb-10 text-center">
            <h2 class="text-3xl font-bold sm:text-4xl">Real Ratings. Real Reviews.</h2>
            <p class="mx-auto mt-3 max-w-2xl text-black/65">Transparent feedback from users who book on SortKut every day.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-5">
            <div class="reveal hover-lift spotlight-card rounded-3xl bg-ink p-7 text-white shadow-premium lg:col-span-2" data-reveal-delay="1">
                <p class="text-sm uppercase tracking-[0.2em] text-white/65">Overall Rating</p>
                <div class="mt-3 flex items-end gap-3">
                    <p class="text-6xl font-extrabold leading-none">4.8</p>
                    <p class="pb-2 text-white/70">out of 5</p>
                </div>
                <div class="mt-4 flex gap-1 text-gold">
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star" class="h-5 w-5 fill-current"></i>
                    <i data-lucide="star-half" class="h-5 w-5 fill-current"></i>
                </div>
                <p class="mt-4 text-sm text-white/70">Based on 18,000+ verified booking reviews.</p>
            </div>

            <div class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-7 shadow-premium lg:col-span-3" data-reveal-delay="2">
                <div class="space-y-4">
                    <div class="grid grid-cols-[40px,1fr,45px] items-center gap-3 text-sm">
                        <span class="font-semibold">5★</span>
                        <div class="h-2 rounded-full bg-black/10"><div class="h-2 w-[78%] rounded-full bg-gradient-to-r from-cobalt to-velvet"></div></div>
                        <span class="text-black/60">78%</span>
                    </div>
                    <div class="grid grid-cols-[40px,1fr,45px] items-center gap-3 text-sm">
                        <span class="font-semibold">4★</span>
                        <div class="h-2 rounded-full bg-black/10"><div class="h-2 w-[16%] rounded-full bg-gradient-to-r from-cobalt to-velvet"></div></div>
                        <span class="text-black/60">16%</span>
                    </div>
                    <div class="grid grid-cols-[40px,1fr,45px] items-center gap-3 text-sm">
                        <span class="font-semibold">3★</span>
                        <div class="h-2 rounded-full bg-black/10"><div class="h-2 w-[4%] rounded-full bg-gradient-to-r from-cobalt to-velvet"></div></div>
                        <span class="text-black/60">4%</span>
                    </div>
                    <div class="grid grid-cols-[40px,1fr,45px] items-center gap-3 text-sm">
                        <span class="font-semibold">2★</span>
                        <div class="h-2 rounded-full bg-black/10"><div class="h-2 w-[1%] rounded-full bg-gradient-to-r from-cobalt to-velvet"></div></div>
                        <span class="text-black/60">1%</span>
                    </div>
                    <div class="grid grid-cols-[40px,1fr,45px] items-center gap-3 text-sm">
                        <span class="font-semibold">1★</span>
                        <div class="h-2 rounded-full bg-black/10"><div class="h-2 w-[1%] rounded-full bg-gradient-to-r from-cobalt to-velvet"></div></div>
                        <span class="text-black/60">1%</span>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-black/5 bg-slate p-4">
                        <p class="font-semibold">"Exactly on-time service"</p>
                        <p class="mt-1 text-sm text-black/65">Booked in 20 seconds and got my slot exactly when promised.</p>
                        <p class="mt-2 text-xs text-black/50">Aman R., Delhi</p>
                    </div>
                    <div class="rounded-2xl border border-black/5 bg-slate p-4">
                        <p class="font-semibold">"Best app for busy schedules"</p>
                        <p class="mt-1 text-sm text-black/65">No queue, clean UX, and I got 30% off on my first booking.</p>
                        <p class="mt-2 text-xs text-black/50">Sneha P., Mumbai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="use-anywhere" class="cv-auto mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
        <div class="reveal mb-10 text-center">
            <h2 class="text-3xl font-bold sm:text-4xl">Use SortKut Your Way</h2>
            <p class="mx-auto mt-3 max-w-2xl text-black/65">You can book instantly without downloading, or unlock more with the app.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <article class="reveal hover-lift spotlight-card rounded-3xl border border-black/5 bg-white p-7 shadow-premium" data-reveal-delay="1">
                <div class="mb-4 inline-flex rounded-xl bg-cobalt/10 p-3 text-cobalt">
                    <i data-lucide="globe" class="h-6 w-6"></i>
                </div>
                <h3 class="text-2xl font-bold">Book Without Downloading</h3>
                <p class="mt-3 text-black/70">Use SortKut directly on web, search nearby salons, choose slot, and confirm booking in minutes.</p>
                <a href="{{ route('login') }}" class="btn-shimmer mt-6 inline-flex rounded-full border border-ink/15 bg-white px-6 py-3 text-sm font-semibold text-ink transition hover:-translate-y-0.5 hover:border-cobalt hover:text-cobalt">Continue on Web</a>
            </article>

            <article class="reveal hover-lift spotlight-card rounded-3xl bg-gradient-to-br from-ink via-black to-ink p-7 text-white shadow-premium" data-reveal-delay="2">
                <div class="mb-4 inline-flex rounded-xl bg-white/10 p-3 text-cobalt">
                    <i data-lucide="smartphone" class="h-6 w-6"></i>
                </div>
                <h3 class="text-2xl font-bold">Use With The App</h3>
                <p class="mt-3 text-white/75">Download the app for one-tap rebooking, faster checkout, loyalty rewards, and smart reminders.</p>
                <a href="#download" class="btn-shimmer mt-6 inline-flex rounded-full bg-white px-6 py-3 text-sm font-semibold text-ink transition hover:-translate-y-0.5 hover:bg-cobalt hover:text-white">Get The App</a>
            </article>
        </div>

        <div class="reveal mt-6 rounded-3xl border border-black/5 bg-white p-4 shadow-premium sm:p-6">
            <h3 class="mb-4 text-xl font-semibold">Frequently Asked Questions</h3>
            <div class="space-y-3">
                <details class="group rounded-2xl border border-black/10 p-4 open:bg-slate">
                    <summary class="cursor-pointer list-none pr-8 font-semibold">Can I use SortKut without installing the app?</summary>
                    <p class="mt-2 text-sm text-black/65">Yes. You can browse salons and book appointments directly on the website.</p>
                </details>
                <details class="group rounded-2xl border border-black/10 p-4 open:bg-slate">
                    <summary class="cursor-pointer list-none pr-8 font-semibold">What extra benefits do I get in the app?</summary>
                    <p class="mt-2 text-sm text-black/65">The app gives quicker repeat bookings, reminder notifications, and reward-first offers.</p>
                </details>
                <details class="group rounded-2xl border border-black/10 p-4 open:bg-slate">
                    <summary class="cursor-pointer list-none pr-8 font-semibold">Are slots really real-time?</summary>
                    <p class="mt-2 text-sm text-black/65">Yes, available slots are synced live with partner salons to reduce waiting time.</p>
                </details>
            </div>
        </div>
    </section>

    <section id="download" class="mx-auto w-full max-w-screen-2xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
        <div class="reveal overflow-hidden rounded-3xl bg-gradient-to-r from-ink via-black to-ink p-8 text-white shadow-premium sm:p-12">
            <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-white/70">Web + App Access</p>
                    <h2 class="mt-2 text-3xl font-bold sm:text-4xl">Book on web now, or download for more power.</h2>
                    <p class="mt-4 max-w-xl text-white/75">Start booking instantly in your browser and switch to app anytime for smart reminders, loyalty rewards, and one-tap repeat bookings.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap lg:justify-end">
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold transition hover:-translate-y-0.5 hover:bg-white/20 sm:w-auto">
                        <i data-lucide="globe" class="h-5 w-5"></i>
                        Use on Web
                    </a>
                    <a href="#" class="inline-flex w-full items-center justify-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold transition hover:-translate-y-0.5 hover:bg-white/20 sm:w-auto">
                        <i data-lucide="play-circle" class="h-5 w-5"></i>
                        Google Play
                    </a>
                    <a href="#" class="inline-flex w-full items-center justify-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold transition hover:-translate-y-0.5 hover:bg-white/20 sm:w-auto">
                        <i data-lucide="apple" class="h-5 w-5"></i>
                        App Store
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
