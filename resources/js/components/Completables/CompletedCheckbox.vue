<template>
    <completable :type="type" :id="id" :initial-is-completed="initialIsCompleted">
        <template v-slot="{ toggle, isCompleted }">
            <div class="mr-1 inline-block">
                <div
                    role="checkbox"
                    tabindex="0"
                    :aria-checked="isCompleted"
                    aria-label="Completed"
                    data-testid="resource-completion-toggle"
                    @click="toggle"
                    @keydown.space.prevent="toggle"
                    @keydown.enter.prevent="toggle"
                    class="cursor-pointer transition duration-200 ease-in-out"
                    :class="{
                        'text-teal hover:text-teal': isCompleted,
                        'text-gray hover:text-gray': !isCompleted,
                    }"
                >
                    <Icon name="check-circle-large" class="h-6 w-6 fill-current" />
                </div>
            </div>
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
