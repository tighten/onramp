import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import SelectDropdown from '../../resources/js/components/SelectDropdown.vue';

const mountDropdown = () => mount(SelectDropdown, { props: { options: ['one', 'two', 'three'] } });

const toggle = (wrapper) => wrapper.get('[aria-haspopup="listbox"]');
const options = (wrapper) => wrapper.findAll('[role="option"]');
const selectedStates = (wrapper) => options(wrapper).map((o) => o.attributes('aria-selected'));

describe('SelectDropdown', () => {
    it('selects the first option and announces it on mount', () => {
        const wrapper = mountDropdown();

        expect(selectedStates(wrapper)).toEqual(['true', 'false', 'false']);
        expect(wrapper.emitted('selectChanged')).toEqual([['one']]);
    });

    it('opens and closes the list', async () => {
        const wrapper = mountDropdown();
        expect(toggle(wrapper).attributes('aria-expanded')).toBe('false');

        await toggle(wrapper).trigger('click');
        expect(toggle(wrapper).attributes('aria-expanded')).toBe('true');

        await toggle(wrapper).trigger('click');
        expect(toggle(wrapper).attributes('aria-expanded')).toBe('false');
    });

    it('selects an option, closes, and emits the choice', async () => {
        const wrapper = mountDropdown();
        await toggle(wrapper).trigger('click');

        await options(wrapper)[2].trigger('click');

        expect(selectedStates(wrapper)).toEqual(['false', 'false', 'true']);
        expect(toggle(wrapper).attributes('aria-expanded')).toBe('false');
        expect(wrapper.emitted('selectChanged').at(-1)).toEqual(['three']);
    });

    it('closes when it loses focus', async () => {
        const wrapper = mountDropdown();
        await toggle(wrapper).trigger('click');

        await wrapper.trigger('blur');

        expect(toggle(wrapper).attributes('aria-expanded')).toBe('false');
    });
});
