<div>
    <div x-data="{ isOpen: false, language: window.language, languages: window.locales }" @click.away="isOpen = false"
        class="relative hidden text-left xl:block">
        <div>
            <button type="button"
                class="inline-flex items-center justify-center w-full h-12 text-base font-semibold text-white transition-colors duration-300 ease-in-out focus:outline-none focus:border-white hover:text-mint"
                x-bind:aria-expanded="isOpen ? 'true' : 'false'"
                data-testid="language-switcher-toggle" @click="isOpen = !isOpen">
                <span x-text="language"></span>

                <svg class="w-3 h-auto ml-2 duration-300 ease-in-out stroke-current transition-rotate text-mint"
                    :class="{
                        'transform -scale-y-100': isOpen
                    }"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 11">
                    <path d="M2 2l6 6 6-6" stroke-width="3" fill="none" fill-rule="evenodd"
                        stroke-linecap="round" />
                </svg>
            </button>
        </div>

        <div x-show="isOpen"
            class="absolute right-0 z-50 w-32 mt-2 origin-top-right rounded-md shadow-lg"
            x-transition:enter="transition-all ease-in duration-200 origin-top"
            x-transition:enter-start="opacity-0 transform scale-y-0"
            x-transition:enter-end="opacity-100 transform scale-y-100"
            x-transition:leave="transition-all ease-out duration-200 origin-top"
            x-transition:leave-start="opacity-100 transform scale-y-100"
            x-transition:leave-end="opacity-0 transform scale-y-0">
            <div class="overflow-hidden bg-white rounded-md shadow-xs">
                <template x-for="(lang, slug) in languages" :key="slug">
                    <a href="#" @click="chooseLanguage(slug)" x-text="lang"
                        x-bind:data-testid="'language-option-' + slug"
                        class="block px-4 py-3 text-sm font-medium leading-5 transition-colors duration-75 ease-in-out cursor-pointer hover:no-underline hover:bg-silver/50 focus:outline-none focus:bg-silver/50">
                    </a>
                </template>
            </div>
        </div>
    </div>

    <div x-data="{ isOpen: false, language: window.language, languages: window.locales }" class="relative z-50 mb-6 xl:hidden">
        <button x-show="isOpen" x-on:click="isOpen = false" tabindex="-1"
            class="fixed inset-0 hidden w-full h-full cursor-default"
            aria-label="close language switcher"></button>

        <div class="px-6 py-3 xl:p-0">
            <label for="language-switcher"
                class="flex items-center -ml-2 text-white focus:outline-none ">
                <button x-text="language" x-on:click="isOpen = !isOpen"
                    x-bind:aria-expanded="isOpen ? 'true' : 'false'"
                    data-testid="mobile-language-switcher-toggle" id="alpine-language-switcher"
                    tabindex="1"
                    class="mr-3 font-bold text-body focus:outline-none focus:border-white">
                </button>

                <svg class="w-3 h-auto transition duration-300 ease-in-out stroke-current text-mint"
                    :class="{ 'transform -scale-y-100': isOpen }" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 16 11">
                    <path d="M2 2l6 6 6-6" stroke-width="3" fill="none" fill-rule="evenodd"
                        stroke-linecap="round" />
                </svg>
            </label>
        </div>

        <div x-show="isOpen" x-on:click.away="isOpen = false"
            class="overflow-hidden bg-steel xl:absolute xl:mt-12 xl:shadow-xl xl:left-0 xl:top-0"
            x-transition:enter="transition-all ease-in duration-200 origin-top"
            x-transition:enter-start="opacity-0 transform scale-y-0"
            x-transition:enter-end="opacity-100 transform scale-y-100"
            x-transition:leave="transition-all ease-out duration-200 origin-top"
            x-transition:leave-start="opacity-100 transform scale-y-100"
            x-transition:leave-end="opacity-0 transform scale-y-0">
            <template x-for="(lang, slug) in languages" :key="slug">
                <button x-text="lang" x-on:click="chooseLanguage(slug)"
                    x-bind:data-testid="'mobile-language-option-' + slug"
                    class="block w-full px-6 py-2 text-base font-normal text-left text-white transition-colors duration-200 ease-in-out focus:outline-none hover:bg-purple">
                </button>
            </template>
        </div>
    </div>
</div>
