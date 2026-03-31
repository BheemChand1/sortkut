<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SortKut | Smart Salon Booking')</title>
    <meta name="description" content="@yield('meta_description', 'SortKut helps you book nearby salons and beauty parlours instantly with real-time availability and exclusive offers.')">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    },
                    colors: {
                        ink: '#0b0b0f',
                        slate: '#f6f7fb',
                        cobalt: '#316dff',
                        velvet: '#7a5cff',
                        gold: '#c89a2d'
                    },
                    boxShadow: {
                        premium: '0 24px 60px -30px rgba(12,18,34,0.55)'
                    },
                    keyframes: {
                        floaty: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                        pulseGlow: {
                            '0%, 100%': { boxShadow: '0 0 0 0 rgba(49,109,255,0.22)' },
                            '50%': { boxShadow: '0 0 0 14px rgba(49,109,255,0)' }
                        }
                    },
                    animation: {
                        floaty: 'floaty 6s ease-in-out infinite',
                        pulseGlow: 'pulseGlow 2.6s ease-in-out infinite'
                    }
                }
            }
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@700;800&display=swap" rel="stylesheet">

    <style>
        .glass {
            background: rgba(255, 255, 255, 0.66);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.in-view {
            opacity: 1;
            transform: translateY(0);
        }

        .font-devanagari {
            font-family: 'Noto Sans Devanagari', 'Poppins', sans-serif;
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="overflow-x-hidden bg-slate text-ink antialiased selection:bg-cobalt/20">
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-32 -left-20 h-72 w-72 rounded-full bg-cobalt/25 blur-3xl"></div>
        <div class="absolute top-1/3 -right-20 h-80 w-80 rounded-full bg-velvet/25 blur-3xl"></div>
        <div class="absolute -bottom-28 left-1/3 h-72 w-72 rounded-full bg-gold/20 blur-3xl"></div>
    </div>

    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach((element) => observer.observe(element));

        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (menuButton && mobileMenu) {
            menuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
                menuButton.setAttribute('aria-expanded', String(!isExpanded));
            });
            mobileMenu.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    menuButton.setAttribute('aria-expanded', 'false');
                });
            });
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    mobileMenu.classList.add('hidden');
                    menuButton.setAttribute('aria-expanded', 'false');
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
