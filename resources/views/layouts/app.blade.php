<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('portfolio.name', config('app.name')))</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Instrument Sans', 'sans-serif'],
                        },
                    },
                },
            }
        </script>
    </head>
    <body class="min-h-screen bg-[#0B0F19] text-[#E6EAF2]">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:text-black">Skip to content</a>

        <header class="sticky top-0 z-40 border-b border-white/10 bg-[#0B0F19]/80 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-4 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-sm font-semibold">{{ str(config('portfolio.name', 'You'))->substr(0, 1)->upper() }}</span>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold">{{ config('portfolio.name', 'Your Name') }}</div>
                        <div class="text-xs text-white/60">{{ config('portfolio.headline') }}</div>
                    </div>
                </a>

                <nav class="flex items-center gap-1 text-sm">
                    @php
                        $links = [
                            ['label' => 'Home', 'route' => 'home'],
                            ['label' => 'About', 'route' => 'about'],
                            ['label' => 'Projects', 'route' => 'projects'],
                            ['label' => 'Resume', 'route' => 'resume'],
                            ['label' => 'Contact', 'route' => 'contact'],
                        ];
                    @endphp

                    @foreach ($links as $link)
                        <a
                            href="{{ route($link['route']) }}"
                            class="rounded-md px-3 py-2 transition {{ request()->routeIs($link['route']) ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </header>

        <main id="main" class="mx-auto w-full max-w-6xl px-4 py-10">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-white/10 bg-white/5 p-4 text-sm text-white/80">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-white/10">
            <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-10 md:flex-row md:items-center md:justify-between">
                <div class="text-sm text-white/60">© {{ now()->year }} {{ config('portfolio.name', 'Your Name') }}. All rights reserved.</div>
                <div class="flex items-center gap-4 text-sm">
                    @php
                        $social = config('portfolio.social', []);
                    @endphp

                    @if (!empty($social['github']))
                        <a class="text-white/70 hover:text-white" href="{{ $social['github'] }}" target="_blank" rel="noreferrer">GitHub</a>
                    @endif
                    @if (!empty($social['linkedin']))
                        <a class="text-white/70 hover:text-white" href="{{ $social['linkedin'] }}" target="_blank" rel="noreferrer">LinkedIn</a>
                    @endif
                    @if (!empty($social['website']))
                        <a class="text-white/70 hover:text-white" href="{{ $social['website'] }}" target="_blank" rel="noreferrer">Website</a>
                    @endif
                </div>
            </div>
        </footer>
    </body>
</html>
