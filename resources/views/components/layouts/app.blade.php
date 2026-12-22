<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        @include('partials.gtag-head')
        @include('partials.gtm-head')

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <title>{{ $title ?? 'CleMwa Developers - Engineering Digital Excellence' }}</title>
        <meta name="description" content="We build secure, scalable and intelligent software solutions that transform businesses.">

        <!-- Favicon -->
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
        <link rel="icon" type="image/png" sizes="192x192" href="/favicon-192.png">
        <link rel="alternate icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts Preconnect -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet">
        
        <!-- Livewire Styles -->
        @livewireStyles
        
        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- GSAP Core & Plugins -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
        
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <style>[x-cloak]{display:none !important}</style>
        <script>
            // Paged, filterable list for Alpine: items = one key (or list of keys) per card.
            window.pagedList = function (items, per) {
                return {
                    items: items, per: per || 9, filter: 'all', page: 1,
                    get matches() { return this.items.map((t, i) => i).filter(i => { const v = this.items[i]; return this.filter === 'all' || (Array.isArray(v) ? v.includes(this.filter) : v === this.filter); }); },
                    get pages() { return Math.max(1, Math.ceil(this.matches.length / this.per)); },
                    show(i) { const pos = this.matches.indexOf(i); return pos >= 0 && Math.floor(pos / this.per) === this.page - 1; },
                    setFilter(f) { this.filter = f; this.page = 1; },
                    go(n) {
                        if (n < 1 || n > this.pages || n === this.page) return;
                        this.page = n;
                        const top = this.$refs.top; if (top && top.getBoundingClientRect().top < 0) top.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    },
                };
            };
        </script>
    </head>
    <body class="bg-white text-slate-900 font-sans antialiased selection:bg-accent-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">
        @include('partials.gtm-body')

        <x-navigation />
        
        <main class="flex-grow pt-24">
            {{ $slot }}
        </main>
        
        <x-footer />
        <div class="no-print">
            <x-floating-actions />
        </div>

        <x-custom-dialog />
        <x-cookie-consent />
        
        <!-- Livewire Scripts -->
        @livewireScripts
        
        <!-- Global GSAP Initializer -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                gsap.registerPlugin(ScrollTrigger);
                
                // Example Global Scroll Animation
                const revealElements = document.querySelectorAll('.gsap-reveal');
                revealElements.forEach((el) => {
                    gsap.fromTo(el, 
                        { y: 50, opacity: 0 },
                        { 
                            y: 0, 
                            opacity: 1, 
                            duration: 0.8, 
                            ease: "power3.out",
                            scrollTrigger: {
                                trigger: el,
                                start: "top 85%",
                            }
                        }
                    );
                });
            });
        </script>
    </body>
</html>
