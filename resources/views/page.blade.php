@extends('layouts.site')

@section('content')
    @while (have_posts())
        @php(the_post())
        <article @php(post_class('mx-auto w-full max-w-3xl'))>
            @include('partials.page-header')
            @includeFirst(['partials.content-page', 'partials.content'])
        </article>
    @endwhile
@endsection
