@extends('layouts.app')

@section('title', 'Contact | ' . config('portfolio.name', config('app.name')))

@section('content')
    <div class="grid gap-6 md:grid-cols-12">
        <section class="rounded-2xl border border-white/10 bg-white/5 p-6 md:col-span-7 md:p-8">
            <h1 class="text-2xl font-semibold">Contact</h1>
            <p class="mt-2 text-sm text-white/60">Send a message and I’ll get back to you.</p>

            <form class="mt-6 space-y-4" method="POST" action="{{ route('contact.submit') }}">
                @csrf

                <div class="hidden">
                    <label>Website</label>
                    <input name="website" value="" />
                </div>

                <div>
                    <label class="text-sm font-semibold" for="name">Name</label>
                    <input
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="mt-2 w-full rounded-lg border border-white/10 bg-black/20 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:border-[#6EE7FF] focus:outline-none"
                        placeholder="Your name"
                        autocomplete="name"
                    />
                    @error('name')
                        <div class="mt-2 text-xs text-red-300">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold" for="email">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        class="mt-2 w-full rounded-lg border border-white/10 bg-black/20 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:border-[#6EE7FF] focus:outline-none"
                        placeholder="you@example.com"
                        autocomplete="email"
                    />
                    @error('email')
                        <div class="mt-2 text-xs text-red-300">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-semibold" for="message">Message</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        class="mt-2 w-full resize-none rounded-lg border border-white/10 bg-black/20 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:border-[#6EE7FF] focus:outline-none"
                        placeholder="What would you like to talk about?"
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <div class="mt-2 text-xs text-red-300">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-4">
                    <button class="rounded-lg bg-[#6EE7FF] px-4 py-2 text-sm font-semibold text-black hover:brightness-110" type="submit">Send message</button>
                    <div class="text-xs text-white/50">This form uses basic spam protection.</div>
                </div>
            </form>
        </section>

        <aside class="rounded-2xl border border-white/10 bg-white/5 p-6 md:col-span-5 md:p-8">
            <h2 class="text-base font-semibold">Direct links</h2>
            <div class="mt-4 space-y-3 text-sm">
                @php
                    $social = config('portfolio.social', []);
                    $email = config('portfolio.email');
                @endphp

                @if (!empty($email))
                    <a class="block rounded-lg border border-white/10 bg-black/20 px-4 py-3 text-white/80 hover:bg-white/5" href="mailto:{{ $email }}">{{ $email }}</a>
                @endif

                @if (!empty($social['github']))
                    <a class="block rounded-lg border border-white/10 bg-black/20 px-4 py-3 text-white/80 hover:bg-white/5" href="{{ $social['github'] }}" target="_blank" rel="noreferrer">GitHub</a>
                @endif

                @if (!empty($social['linkedin']))
                    <a class="block rounded-lg border border-white/10 bg-black/20 px-4 py-3 text-white/80 hover:bg-white/5" href="{{ $social['linkedin'] }}" target="_blank" rel="noreferrer">LinkedIn</a>
                @endif
            </div>

            <div class="mt-8 rounded-xl border border-white/10 bg-black/20 p-5">
                <div class="text-sm font-semibold">Tip</div>
                <div class="mt-2 text-sm text-white/70">Update contact/social details in <span class="font-semibold">config/portfolio.php</span>.</div>
            </div>
        </aside>
    </div>
@endsection
