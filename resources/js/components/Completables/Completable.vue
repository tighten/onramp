<template>
    <div>
        <slot :is-completed="isCompleted" :toggle="toggle"></slot>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const { initialIsCompleted, type, id } = defineProps({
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

const isCompleted = ref(initialIsCompleted);

const payload = () => ({
    completable_type: type,
    completable_id: id,
});

const markCompleted = () =>
    window.axios.post(route('user.completions.store', { locale: 'en' }), payload());

const markNotCompleted = () =>
    window.axios.delete(route('user.completions.destroy', { locale: 'en' }), {
        data: payload(),
    });

const toggle = () => {
    const wasCompleted = isCompleted.value;

    // Update straight away so the control feels instant, then roll back if
    // the request fails so it never shows a state that wasn't saved.
    isCompleted.value = !wasCompleted;

    (wasCompleted ? markNotCompleted() : markCompleted()).catch((error) => {
        isCompleted.value = wasCompleted;

        console.error('Error updating completion:', error);
        alert(
            wasCompleted
                ? 'Error marking as not completed. Please try again.'
                : 'Error marking as completed. Please try again.'
        );
    });
};
</script>
