@if (function_exists('yoast_breadcrumb'))
    <nav {{ $attributes->class(['yoast-breadcrumbs text-sm']) }} aria-label="{{ __('Breadcrumb', 'sage') }}">
        {!! yoast_breadcrumb('', '', false) !!}
    </nav>
@endif
