@extends('layouts.app')

@section('title', 'About | ' . config('portfolio.name', config('app.name')))

@section('content')
    <div class="grid gap-6 md:grid-cols-12">
        <section class="rounded-2xl border border-white/10 bg-white/5 p-6 md:col-span-7 md:p-8">
            <h1 class="text-2xl font-semibold">About</h1>
            <div class="mt-4 space-y-4 text-sm leading-relaxed text-white/70">
                @foreach (config('portfolio.about.summary', []) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6 md:col-span-5 md:p-8">
            <h2 class="text-base font-semibold">Quick facts</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-white/60">Name</dt>
                    <dd class="font-semibold text-white/90">{{ config('portfolio.name', 'Your Name') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <dt class="text-white/60">Focus</dt>
                    <dd class="text-white/80">Web Development</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6 md:col-span-12 md:p-8">
            <h2 class="text-base font-semibold">Skills</h2>
            <div class="mt-5 grid gap-6 md:grid-cols-3">
                @foreach (config('portfolio.about.skills', []) as $group => $items)
                    <div>
                        <div class="text-sm font-semibold text-white/90">{{ $group }}</div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($items as $skill)
                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-white/70">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-white/10 bg-white/5 p-6 md:col-span-12 md:p-8">
            <h2 class="text-base font-semibold">Highlights</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @foreach (config('portfolio.about.highlights', []) as $item)
                    <div class="rounded-xl border border-white/10 bg-black/20 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold">{{ $item['title'] ?? '' }}</div>
                                <div class="mt-1 text-xs text-white/60">{{ $item['subtitle'] ?? '' }}</div>
                            </div>
                            <div class="text-xs text-white/50">{{ $item['dates'] ?? '' }}</div>
                        </div>
                        @if (!empty($item['detail']))
                            <div class="mt-3 text-sm text-white/70">{{ $item['detail'] }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
