@if (auth()->check() && is_null(auth()->user()->track_id))
    <div class="border-t-4" role="alert">
        <div class="mx-auto container">
            <div class="flex flex-wrap items-center justify-between">
                <div class="flex items-center justify-center flex-1 w-0">
                    <x-icon name="warning" class="flex-none w-5 h-5 mt-3 text-amber fill-current" />

                    <p class="mt-4 ml-3 text-base font-medium text-white lg:ml-5">
                        <span
                            class="font-bold">{{ __('Recommended updates to your preferences') }}</span><br>

                        <span
                            class="text-sm">{{ __("If you'd like to track your progress based on your current track, we recommend updating this setting in your") }}
                            <a class="underline"
                                href="{{ url_wlocale('preferences') }}">{{ __('user preferences') }}</a>.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endif
