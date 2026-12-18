<template>
    <completable :type="type" :id="id" :initial-is-completed="initialIsCompleted">
        <template v-slot="{ toggle, isCompleted }">
            <button
                type="button"
                class="relative flex cursor-pointer items-start rounded px-4 py-2 text-left leading-5 font-bold text-emerald transition focus:outline-none sm:leading-6 lg:items-center lg:leading-8"
                :class="isCompleted ? 'bg-teal/15 hover:bg-teal/30' : 'bg-teal/35 hover:bg-teal/45'"
                :aria-pressed="isCompleted.toString()"
                data-testid="skill-completion-toggle"
                @click="toggle"
            >
                <span>
                    {{ badgeText }}
                </span>

                <Icon name="check-circle" v-if="isCompleted" class="ml-3 h-3 w-3 fill-current" />
            </button>
        </template>
    </completable>
</template>

<script setup>
import Icon from '../Icon.vue';
import Completable from './Completable.vue';

defineProps({
    badgeText: {
        type: String,
        required: true,
    },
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
