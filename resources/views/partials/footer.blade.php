<footer class="border-t border-black/5 bg-white/70 backdrop-blur-xl">
    <div class="mx-auto grid w-full max-w-screen-2xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
        <div>
            <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">Sort<span class="text-cobalt">Kut</span></a>
            <p class="mt-3 text-sm text-black/65">Smart salon and beauty parlour booking for modern urban lifestyles.</p>
        </div>

        <div>
            <h4 class="font-semibold">Company</h4>
            <ul class="mt-3 space-y-2 text-sm text-black/65">
                <li><a href="#" class="hover:text-cobalt">About</a></li>
                <li><a href="#" class="hover:text-cobalt">Careers</a></li>
                <li><a href="#" class="hover:text-cobalt">Blog</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-semibold">Support</h4>
            <ul class="mt-3 space-y-2 text-sm text-black/65">
                <li><a href="{{ route('help.center') }}" class="hover:text-cobalt">Help Center</a></li>
                <li><a href="{{ route('terms') }}" class="hover:text-cobalt">Terms</a></li>
                <li><a href="{{ route('privacy') }}" class="hover:text-cobalt">Privacy</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-semibold">Contact</h4>
            <ul class="mt-3 space-y-2 text-sm text-black/65">
                <li>Email: hello@sortkut.com</li>
                <li>Phone: +91 98765 43210</li>
                <li class="flex gap-3 pt-2">
                    <a href="#" aria-label="Instagram" class="transition hover:text-cobalt"><i data-lucide="instagram" class="h-4 w-4"></i></a>
                    <a href="#" aria-label="X" class="transition hover:text-cobalt"><i data-lucide="twitter" class="h-4 w-4"></i></a>
                    <a href="#" aria-label="LinkedIn" class="transition hover:text-cobalt"><i data-lucide="linkedin" class="h-4 w-4"></i></a>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-black/5 py-4 text-center text-sm text-black/60">
        © {{ date('Y') }} SortKut. All rights reserved.
    </div>
</footer>
