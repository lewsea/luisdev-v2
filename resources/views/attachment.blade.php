@extends('layouts.site')

@section('content')
    @while (have_posts())
        @php(the_post())
        @include('partials.content-attachment')
    @endwhile
@endsection
