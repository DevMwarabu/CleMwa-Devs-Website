<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        @include('partials.gtag-head')
        @include('partials.gtm-head')

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Legal Documents - CleMwa Developers' }}</title>
        <meta name="description" content="{{ $description ?? 'Legal documentation for CleMwa Developers.' }}">
        <link rel="canonical" href="{{ url()->current() }}">

        <!-- Favicon -->
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
        <link rel="icon" type="image/png" sizes="192x192" href="/favicon-192.png">
        <link rel="alternate icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Open Graph Tags -->
        <meta property="og:title" content="{{ $title ?? 'Legal Documents - CleMwa Developers' }}">
        <meta property="og:description" content="{{ $description ?? 'Legal documentation for CleMwa Developers.' }}">
        <meta property="og:type" content="article">
        <meta property="og:url" content="{{ url()->current() }}">
        
        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title ?? 'Legal Documents - CleMwa Developers' }}">
        <meta name="twitter:description" content="{{ $description ?? 'Legal documentation for CleMwa Developers.' }}">

        <!-- Fonts Preconnect -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet">
        
        <!-- Livewire Styles -->
        @livewireStyles
        
        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            @media print {
                .no-print { display: none !important; }
                body { background-color: white !important; color: black !important; }
                .print-text-black { color: black !important; }
                a { color: #2563eb !important; text-decoration: underline !important; }
                h1, h2, h3, h4, h5, h6 { color: black !important; page-break-after: avoid; }
                p, ul, li { color: black !important; page-break-inside: avoid; }
                .highlight-box { border: 1px solid #ccc !important; background: transparent !important; }
                * { filter: none !important; } /* Disable dark mode invert for printing */
            }
        </style>
    </head>
    <body class="bg-white text-slate-600 font-sans antialiased selection:bg-accent-500 selection:text-white min-h-screen flex flex-col"
          x-data="{ scrollProgress: 0, scrolled: false }"
          @scroll.window="
            scrollProgress = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            scrolled = window.scrollY > 20;
          ">
        @include('partials.gtm-body')

        <!-- Reading Progress Bar -->
        <div class="fixed top-0 left-0 h-1 bg-accent-500 z-[60] transition-all duration-150 ease-out no-print"
             :style="`width: ${scrollProgress}%`"></div>

        <!-- Minimal Navigation -->
        <header class="fixed top-0 w-full z-50 transition-all duration-300 no-print bg-white/90 backdrop-blur-sm border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center gap-2">
                            <img src="/images/brand/clemwa-logo.png" alt="CleMwa Developers" class="h-8 w-auto" width="720" height="163">
                        </a>
                    </div>

                    <!-- Right Links -->
                    <nav class="flex items-center space-x-6">
                        <a href="/" class="text-slate-600 hover:text-slate-900 text-sm font-medium transition-colors hidden sm:block">Home</a>
                        <a href="/contact" class="text-slate-600 hover:text-slate-900 text-sm font-medium transition-colors hidden sm:block">Contact</a>
                        <a href="/" class="flex items-center gap-2 text-accent-600 hover:text-accent-700 text-sm font-semibold transition-colors bg-accent-500/10 hover:bg-accent-500/20 px-4 py-2 rounded-full">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back to Website
                        </a>
                    </nav>
                </div>
            </div>
        </header>
        
        <main class="flex-grow pt-24 pb-24 relative">
            {{ $slot }}
        </main>
        
        <!-- Footer -->
        <div class="no-print">
            <x-footer />
        </div>
        
        <!-- Floating Actions -->
        <div class="no-print">
            <x-floating-actions />
        </div>
        
        <!-- Custom Dialog -->
        <x-custom-dialog />
        
        <!-- Cookie Consent -->
        <x-cookie-consent />
        
        @livewireScripts
    </body>
</html>
