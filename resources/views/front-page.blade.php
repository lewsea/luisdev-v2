@extends('layouts.bento')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">

        {{-- Top bar --}}
        <div class="mb-6 flex items-center justify-end">
            <x-bento.theme-toggle />
        </div>

        {{-- Bento: 3-column layout (stacks on mobile, side-by-side on lg) --}}
        <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-[38fr_32fr_30fr]">

            {{-- Columns are balanced by hand so they end at roughly the same height on desktop --}}

            {{-- Left column — hero identity, video, clock, nyan cat, Strava summary --}}
            <div class="flex min-w-0 flex-col gap-4">
                @include('partials.bento.profile')
                @include('partials.bento.youtube')
                @include('partials.bento.clock')
                @include('partials.bento.particles')
                @include('partials.bento.strava-summary')
            </div>

            {{-- Middle column — quote, Spotify Wrapped, now --}}
            <div class="flex min-w-0 flex-col gap-4">
                @include('partials.bento.quote')
                @include('partials.bento.wrapped')
                @include('partials.bento.now')
            </div>

            {{-- Right column — contact, Spotify, Strava ride --}}
            <div class="flex min-w-0 flex-col gap-4">
                @include('partials.bento.contact')
                @include('partials.bento.spotify')
                @include('partials.bento.strava')
            </div>

        </div>

        {{-- Lower row: GitHub (38% + 32%) + image block (30%) --}}
        <div class="mt-4 grid grid-cols-1 items-start gap-4 lg:grid-cols-[70fr_30fr]">
            <div class="flex min-w-0 flex-col gap-4">
                @include('partials.bento.github')
            </div>
            <div class="flex min-w-0 flex-col gap-4">
                @include('partials.bento.image-block')
            </div>
        </div>

        {{-- Figma row --}}
        <div class="mt-4 flex flex-col gap-4">
            @include('partials.bento.figma')
        </div>

        {{-- Spacer so floating pill doesn't cover content --}}
        <div class="h-24"></div>
    </div>

    <x-bento.floating-pill href="mailto:luis.gudmalin@gmail.com" />
@endsection
