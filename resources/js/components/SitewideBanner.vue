<template>
    <transition name="slide">
        <div v-if="isVisible" class="px-6 pt-12 text-center" role="alert">
            <div class="relative container bg-lake py-4">
                <p class="text-base text-white">
                    <slot name="message" />
                </p>

                <div class="absolute top-1/2 right-0 -translate-y-1/2 transform">
                    <button
                        aria-label="dismiss"
                        class="flex rounded-md p-2 transition duration-200 ease-in-out focus:bg-purple focus:outline-none"
                        type="button"
                        @click="dismiss"
                    >
                        <Icon name="x-mark" class="h-6 w-6 text-white" />
                    </button>
                </div>
            </div>
        </div>
    </transition>
</template>

<script setup>
import Icon from './Icon.vue';
import { useLocalStorage } from '@vueuse/core';

const isVisible = useLocalStorage('showSiteBanner', true);

const dismiss = () => {
    isVisible.value = false;
};

defineExpose({
    isVisible,
});
</script>
