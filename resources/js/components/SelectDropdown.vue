<template>
    <div class="relative" :tabindex="tabindex" @blur="isOpen = false">
        <button
            type="button"
            class="text-black relative block h-12 w-full truncate rounded-md border bg-white px-5 py-4 pr-12 text-left text-base leading-none font-semibold focus:outline-none"
            :class="{ 'rounded-br-none rounded-bl-none': isOpen }"
            aria-haspopup="listbox"
            :aria-expanded="isOpen.toString()"
            @click="isOpen = !isOpen"
        >
            <span>{{ selected }}</span>

            <Icon
                name="chevron-down"
                class="absolute top-0 right-0 mr-5 h-full w-4 stroke-current"
                :class="{ 'mt-0 -scale-y-100 transform': isOpen }"
            />
        </button>

        <ul
            class="absolute top-0 left-0 mt-12 w-full overflow-hidden rounded-b-md shadow-md"
            :class="[isOpen ? 'h-auto border border-t-0' : 'h-0']"
            role="listbox"
        >
            <li v-for="option of options" :key="option" class="border-t first:border-t-0">
                <button
                    type="button"
                    class="relative block w-full truncate bg-white px-5 py-4 pr-12 text-left text-base font-semibold focus:outline-none"
                    :class="{ '': selected === option }"
                    role="option"
                    :aria-selected="(selected === option).toString()"
                    @click="setSelected(option)"
                >
                    <span>{{ option }}</span>

                    <template v-if="selected === option">
                        <Icon
                            name="check-thick"
                            class="absolute top-1/2 right-0 mr-5 h-3 w-3 -translate-y-1/2 transform fill-current text-emerald"
                        />
                    </template>
                </button>
            </li>
        </ul>
    </div>
</template>

<script setup>
import Icon from './Icon.vue';
import { ref, onMounted } from 'vue';

const { options, tabindex } = defineProps({
    options: {
        type: Array,
        default: () => [],
    },
    tabindex: {
        type: Number,
        default: 0,
    },
});

const emit = defineEmits(['selectChanged']);
const isOpen = ref(false);
const selected = ref(options.length > 0 ? options[0] : null);

function setSelected(option) {
    selected.value = option;
    isOpen.value = false;
    emit('selectChanged', option);
}

onMounted(() => {
    emit('selectChanged', selected.value);
});
</script>
