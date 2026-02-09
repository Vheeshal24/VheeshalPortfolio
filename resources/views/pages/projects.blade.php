@extends('layouts.app')

@section('title', 'Projects | ' . config('portfolio.name', config('app.name')))

@section('content')
    @php
        $projects = collect(config('portfolio.projects', []));
    @endphp

    <section class="rounded-2xl border border-white/10 bg-white/5 p-6 md:p-8">
        <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Projects</h1>
                <p class="mt-2 text-sm text-white/60">Selected work, side projects, and experiments.</p>
            </div>
            <div class="text-sm text-white/60">{{ $projects->count() }} total</div>
        </div>

        @if ($projects->isEmpty())
            <div class="mt-6 rounded-xl border border-white/10 bg-black/20 p-6 text-sm text-white/70">
                Add items under <span class="font-semibold">portfolio.projects</span> in <span class="font-semibold">config/portfolio.php</span>.
            </div>
        @else
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($projects as $project)
                    <article class="rounded-2xl border border-white/10 bg-black/20 p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-base font-semibold">{{ $project['title'] }}</h2>
                                <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $project['description'] }}</p>
                            </div>
                            <div class="flex gap-2">
                                @if (!empty($project['links']['demo']))
                                    <a class="rounded-md bg-white/10 px-3 py-2 text-xs font-semibold text-white/80 hover:bg-white/15" href="{{ $project['links']['demo'] }}" target="_blank" rel="noreferrer">Demo</a>
                                @endif
                                @if (!empty($project['links']['repo']))
                                    <a class="rounded-md bg-white/10 px-3 py-2 text-xs font-semibold text-white/80 hover:bg-white/15" href="{{ $project['links']['repo'] }}" target="_blank" rel="noreferrer">Repo</a>
                                @endif
                            </div>
                        </div>

                        @if (!empty($project['tags']))
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($project['tags'] as $tag)
                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-white/70">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
