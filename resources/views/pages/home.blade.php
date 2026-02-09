@extends('layouts.app')

@section('title', 'Home | ' . config('portfolio.name', config('app.name')))

@section('content')
    @php
        $profilePath = config('portfolio.assets.profile_image.path');
    @endphp

    <section class="grid items-start gap-8 rounded-2xl border border-white/10 bg-white/5 p-6 md:grid-cols-12 md:p-10">
        <div class="md:col-span-7">
            <div
                class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-white/70">
                <span class="h-1.5 w-1.5 rounded-full bg-[#6EE7FF]"></span>
                Available for opportunities
            </div>

            <h1 class="mt-5 text-3xl font-semibold tracking-tight md:text-5xl">
                {{ config('portfolio.name', 'Your Name') }}
            </h1>
            <p class="mt-3 max-w-2xl text-base leading-relaxed text-white/70 md:text-lg">
                {{ config('portfolio.headline') }}
            </p>

            <div class="mt-4 max-w-2xl space-y-3 text-sm leading-relaxed text-white/60 md:text-base">
                @foreach (config('portfolio.about.summary', []) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('projects') }}"
                    class="rounded-lg bg-[#6EE7FF] px-4 py-2 text-sm font-semibold text-black hover:brightness-110">View
                    Projects</a>
                <a href="{{ route('resume') }}"
                    class="rounded-lg border border-white/15 bg-transparent px-4 py-2 text-sm font-semibold text-white/90 hover:bg-white/5">View
                    Resume</a>
                <a href="{{ route('contact') }}"
                    class="rounded-lg border border-white/15 bg-transparent px-4 py-2 text-sm font-semibold text-white/90 hover:bg-white/5">Contact</a>
            </div>
        </div>

        <div class="md:col-span-5">
            <div class="overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-white/10 to-white/0">
                <div class="aspect-[4/3] w-full p-6">
                    @if (!empty($profilePath) && file_exists($profilePath))
                        <img class="h-full w-full rounded-xl object-cover" alt="{{ config('portfolio.name', 'Profile') }}"
                            src="{{ route('asset.profile') }}" />
                    @else
                        <div class="flex h-full w-full items-center justify-center rounded-xl bg-white/5">
                            <div class="text-center">
                                <div
                                    class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-xl font-semibold">
                                    {{ str(config('portfolio.name', 'You'))->substr(0, 1)->upper() }}
                                </div>
                                <div class="text-sm font-semibold">Profile photo</div>
                                <div class="mt-1 text-xs text-white/60">Set `portfolio.assets.profile_image.path` in
                                    `config/portfolio.php`</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @php
        $projects = collect(config('portfolio.projects', []))->filter(fn($p) => !empty($p['featured']))->take(6);
        $skills = config('portfolio.about.skills', []);
        $highlights = config('portfolio.about.highlights', []);
    @endphp

    <section class="mt-12 grid gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Skills</h2>
            <div class="mt-4 flex flex-col gap-4">
                @foreach ($skills as $category => $items)
                    <div>
                        <div class="text-sm font-medium text-white/60">{{ $category }}</div>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($items as $skill)
                                <span
                                    class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-white/80 hover:bg-white/10">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-xl font-semibold">Experience & Education</h2>
            <div class="mt-4 space-y-6">
                @foreach ($highlights as $item)
                    <div
                        class="relative pl-4 before:absolute before:left-0 before:top-2 before:h-1.5 before:w-1.5 before:rounded-full before:bg-white/20">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <div class="text-sm font-medium text-white/90">{{ $item['title'] }}</div>
                            <div class="text-xs text-white/50">{{ $item['dates'] }}</div>
                        </div>
                        <div class="text-xs text-white/60">{{ $item['subtitle'] }}</div>
                        @if (!empty($item['detail']))
                            <div class="mt-1 text-xs text-white/70">{{ $item['detail'] }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mt-12">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold">Featured Projects</h2>
                <p class="mt-1 text-sm text-white/60">A quick snapshot of what I’ve been building.</p>
            </div>
            <a class="text-sm font-semibold text-[#6EE7FF] hover:brightness-110" href="{{ route('projects') }}">See all</a>
        </div>

        @if ($projects->isEmpty())
            <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-white/70">
                Add projects in <span class="font-semibold">config/portfolio.php</span> to show them here.
            </div>
        @else
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($projects as $project)
                    <div class="group rounded-2xl border border-white/10 bg-white/5 p-6 transition hover:bg-white/10">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-base font-semibold group-hover:text-[#6EE7FF] transition-colors">
                                    {{ $project['title'] }}</div>
                                <div class="mt-2 text-sm leading-relaxed text-white/70">{{ $project['description'] }}</div>
                            </div>
                            <div class="flex gap-2">
                                @if (!empty($project['links']['demo']))
                                    <a class="rounded-md bg-white/10 px-3 py-2 text-xs font-semibold text-white/80 hover:bg-white/15"
                                        href="{{ $project['links']['demo'] }}" target="_blank" rel="noreferrer">Demo</a>
                                @endif
                                @if (!empty($project['links']['repo']))
                                    <a class="rounded-md bg-white/10 px-3 py-2 text-xs font-semibold text-white/80 hover:bg-white/15"
                                        href="{{ $project['links']['repo'] }}" target="_blank" rel="noreferrer">Repo</a>
                                @endif
                            </div>
                        </div>

                        @if (!empty($project['tags']))
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($project['tags'] as $tag)
                                    <span
                                        class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-white/70">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection