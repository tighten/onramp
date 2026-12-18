<template>
    <completable :id="id" :initial-is-completed="initialIsCompleted" :type="type">
        <template v-slot="{ toggle, isCompleted }">
            <button
                :aria-label="isCompleted ? 'mark as incomplete' : 'mark as completed'"
                :aria-pressed="isCompleted"
                data-testid="module-completion-toggle"
                :class="{
                    'bg-white text-teal hover:bg-transparent hover:text-white': isCompleted,
                }"
                class="mt-8 flex w-full items-center justify-center rounded-3xl border-2 border-white px-4 py-2 text-sm leading-none font-semibold text-white transition-colors duration-200 ease-in-out hover:bg-white hover:text-teal focus:outline-none lg:mt-0"
                @click="toggle"
            >
                <Icon name="check-circle" v-if="!isCompleted" class="mr-4 h-5 w-5 fill-current" />

                <Icon
                    name="x-circle"
                    v-else
                    :class="{ 'fill-teal': isCompleted }"
                    class="mr-4 h-5 w-5 fill-current"
                />

                <span
                    :class="{
                        'bg-white text-teal hover:bg-transparent': isCompleted,
                    }"
                    class="inline-block"
                >
                    {{ isCompleted ? 'Mark as Incomplete' : 'Mark as Completed' }}
                </span>
            </button>
        </template>
    </completable>
</template>

<script setup>
import Icon from '../Icon.vue';
import Completable from './Completable.vue';

defineProps({
    initialIsCompleted: {
        type: Boolean,
        default: false,
    },
    type: {
        type: String,
        required: true,
    },
    id: {
        type: [String, Number],
        required: true,
    },
});
</script>
