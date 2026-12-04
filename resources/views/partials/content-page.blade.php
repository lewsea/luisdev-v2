<div class="prose max-w-none">
    @php(the_content())
</div>

@if ($pagination())
    <nav class="page-nav mt-8 flex flex-wrap items-center gap-2 text-sm" aria-label="{{ __('Page', 'sage') }}">
        {!! $pagination !!}
    </nav>
@endif
