<script setup>
import { computed } from 'vue';
import icons from '../icons';

const props = defineProps({
    name: {
        type: String,
        required: true,
        validator: (name) => name in icons,
    },
});

const icon = computed(() => icons[props.name]);
</script>

<template>
    <svg v-bind="icon.attrs" aria-hidden="true" v-html="icon.body" />
</template>
