@extends('layouts.app')

@section('title', 'Resume | ' . config('portfolio.name', config('app.name')))

@section('content')
    <section class="rounded-2xl border border-white/10 bg-white/5 p-6 md:p-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Resume</h1>
                <p class="mt-2 text-sm text-white/60">Preview and download the latest version.</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('resume.download') }}" class="rounded-lg bg-[#6EE7FF] px-4 py-2 text-sm font-semibold text-black hover:brightness-110">Download PDF</a>
                <a href="{{ route('contact') }}" class="rounded-lg border border-white/15 bg-transparent px-4 py-2 text-sm font-semibold text-white/90 hover:bg-white/5">Contact</a>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-black/20">
            <iframe
                title="Resume PDF"
                class="h-[75vh] w-full"
                src="{{ route('resume.preview') }}"
            ></iframe>
        </div>
    </section>
@endsection
