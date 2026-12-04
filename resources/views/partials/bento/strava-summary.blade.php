<x-bento.card :padded="false" class="flex w-full flex-col">
    <h2 class="mb-4 px-4 pt-4 text-xs font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
        {{ __('Hes limping, catch him', 'sage') }}
    </h2>
    <x-bento.embed-loader
        class="mx-auto h-[176px] w-full max-w-[300px]"
        src="https://www.strava.com/athletes/1286686360/activity-summary/8826eaafaee4e4e17a1a0e6a2ad53272c6d81d07"
        title="{{ __('Strava activity summary', 'sage') }}"
        provider="Strava"
        fallbackHref="https://www.strava.com/athletes/1286686360"
        fallbackLabel="{{ __('View activity on Strava', 'sage') }}"
    />
</x-bento.card>
