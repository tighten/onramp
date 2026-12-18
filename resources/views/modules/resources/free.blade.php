@php
    use App\Models\Resource;
@endphp

<div class="lg:hidden">
    <tabs-with-select
        :select-options="[
            'Videos &amp; Courses',
            'Books, Articles &amp; Audio',
        ]">
        <tab name="Videos &amp; Courses" :selected="true">
            <div class="bg-white border-t-4 shadow-md border-teal js-show-more-less">
                <div class="pt-8 pb-6 pl-6 pr-5">
                    <p class="text-xl font-bold md:text-2xl">{{ __('Videos & Courses') }}</p>

                    <ul class="mt-6 js-show-more-less-items">
                        @forelse ($freeResources->whereIn('type', [Resource::VIDEO_TYPE, Resource::COURSE_TYPE])->where('is_bonus', false)->all() as $resource)
                            @include('partials.resource-on-module-page')
                        @empty
                            <li class="list-none">{{ __('No resources') }}</li>
                        @endforelse
                    </ul>
                </div>

                <button
                    class="block w-full px-8 py-4 font-semibold text-left border-t-2 border-silver js-show-more-less-button">
                    {{ __('View more') }}
                </button>
            </div>

            @if ($freeResources->whereIn('type', [Resource::VIDEO_TYPE, Resource::COURSE_TYPE])->where('is_bonus', true)->isNotEmpty())
                <div class="mt-6 bg-white border-t-4 shadow-md border-teal js-show-more-less">
                    <div class="pt-8 pb-6 pl-6 pr-5">
                        <p class="text-xl font-bold">{{ __('Bonus') }}</p>

                        <ul class="mt-6 js-show-more-less-items">
                            @foreach ($freeResources->whereIn('type', [Resource::VIDEO_TYPE, Resource::COURSE_TYPE])->where('is_bonus', true) as $resource)
                                @include('partials.resource-on-module-page')
                            @endforeach
                        </ul>
                    </div>

                    <button
                        class="w-full px-8 py-4 font-semibold text-left border-t-2 border-silver text-persian-green js-show-more-less-button">
                        {{ __('View more') }}
                    </button>
                </div>
            @endif
        </tab>

        <tab name="Books, Articles &amp; Audio">
            <div class="bg-white border-t-4 shadow-md border-teal js-show-more-less">
                <div class="pt-8 pb-6 pl-6 pr-5">
                    <p class="text-xl font-bold md:text-2xl">{{ __('Books, Articles & Audio') }}</p>

                    <ul class="mt-6 js-show-more-less-items">
                        @forelse ($freeResources->whereIn('type', [Resource::ARTICLE_TYPE, Resource::AUDIO_TYPE, Resource::BOOK_TYPE])->where('is_bonus', false)->all() as $resource)
                            @include('partials.resource-on-module-page')
                        @empty
                            <li class="list-none">{{ __('No resources') }}</li>
                        @endforelse
                    </ul>
                </div>

                <button
                    class="w-full px-8 py-4 font-semibold text-left border-t-2 border-silver text-persian-green js-show-more-less-button">
                    {{ __('View more') }}
                </button>
            </div>

            @if ($freeResources->whereIn('type', [Resource::ARTICLE_TYPE, Resource::AUDIO_TYPE, Resource::BOOK_TYPE])->where('is_bonus', true)->isNotEmpty())
                <div class="mt-6 bg-white border-t-4 shadow-md border-teal js-show-more-less">
                    <div class="pt-8 pb-6 pl-6 pr-5">
                        <p class="text-xl font-bold">{{ __('Bonus') }}</p>

                        <ul class="mt-6 js-show-more-less-items">
                            @foreach ($freeResources->whereIn('type', [Resource::ARTICLE_TYPE, Resource::AUDIO_TYPE, Resource::BOOK_TYPE])->where('is_bonus', true) as $resource)
                                @include('partials.resource-on-module-page')
                            @endforeach
                        </ul>
                    </div>

                    <button
                        class="w-full px-8 py-4 font-semibold text-left border-t-2 border-silver text-persian-green js-show-more-less-button">
                        {{ __('View more') }}
                    </button>
                </div>
            @endif
        </tab>
    </tabs-with-select>
</div>

<div class="hidden pb-4 lg:flex lg:-mx-2">
    <div class="w-1/2 px-2">
        <div class="w-full h-full px-8 py-12 mb-6 bg-white border-t-4 shadow-md border-teal">
            <p class="flex items-start text-4xl font-bold">
                <x-icon name="video" class="flex-none w-8 h-8 mt-2 mr-5" />

                <span>{{ __('Videos & Courses') }}</span>
            </p>

            <ul class="pl-1 mt-6">
                @forelse ($freeResources->whereIn('type', [Resource::VIDEO_TYPE, Resource::COURSE_TYPE])->where('is_bonus', false)->all() as $resource)
                    @include('partials.resource-on-module-page')
                @empty
                    <li class="list-none">{{ __('No resources') }}</li>
                @endforelse

                @if ($freeResources->whereIn('type', [Resource::VIDEO_TYPE, Resource::COURSE_TYPE])->where('is_bonus', true)->isNotEmpty())
                    <li class="mt-16 text-xl font-bold">{{ __('Bonus') }}</li>

                    @foreach ($freeResources->whereIn('type', [Resource::VIDEO_TYPE, Resource::COURSE_TYPE])->where('is_bonus', true) as $resource)
                        @include('partials.resource-on-module-page')
                    @endforeach
                @endif
            </ul>
        </div>
    </div>

    <div class="w-1/2 px-2">
        <div class="w-full h-full px-8 py-12 mb-6 bg-white border-t-4 shadow-md border-teal">
            <p class="flex items-start text-4xl font-bold">
                <x-icon name="document" class="flex-none w-8 h-8 mt-2 mr-5" />

                <span>{{ __('Books, Articles & Audio') }}</span>
            </p>

            <ul class="pl-1 mt-6">
                @forelse ($freeResources->whereIn('type', [Resource::ARTICLE_TYPE, Resource::AUDIO_TYPE, Resource::BOOK_TYPE])->where('is_bonus', false)->all() as $resource)
                    @include('partials.resource-on-module-page')
                @empty
                    <li class="list-none">{{ __('No resources') }}</li>
                @endforelse

                @if ($freeResources->whereIn('type', [Resource::ARTICLE_TYPE, Resource::AUDIO_TYPE, Resource::BOOK_TYPE])->where('is_bonus', true)->isNotEmpty())
                    <li class="mt-16 text-xl font-bold">{{ __('Bonus') }}</li>

                    @foreach ($freeResources->whereIn('type', [Resource::ARTICLE_TYPE, Resource::AUDIO_TYPE, Resource::BOOK_TYPE])->where('is_bonus', true) as $resource)
                        @include('partials.resource-on-module-page')
                    @endforeach
                @endif
            </ul>
        </div>
    </div>
</div>
