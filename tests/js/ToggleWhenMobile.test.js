import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import ToggleWhenMobile from '../../resources/js/components/ToggleWhenMobile.vue';

const mountToggle = () =>
    mount(ToggleWhenMobile, { slots: { default: '<p data-testid="content">Content</p>' } });

// The content wrapper is hidden on small screens until opened. On larger
// screens CSS (md:block) always shows it, which jsdom can't evaluate, so these
// tests check the state the component controls: aria-expanded and the
// "hidden" class on the wrapper.
const contentIsHidden = (wrapper) =>
    wrapper.get('[data-testid="content"]').element.parentElement.classList.contains('hidden');

describe('ToggleWhenMobile', () => {
    it('starts closed', () => {
        const wrapper = mountToggle();

        expect(wrapper.get('button').attributes('aria-expanded')).toBe('false');
        expect(contentIsHidden(wrapper)).toBe(true);
    });

    it('opens and closes the content', async () => {
        const wrapper = mountToggle();

        await wrapper.get('button').trigger('click');
        expect(wrapper.get('button').attributes('aria-expanded')).toBe('true');
        expect(contentIsHidden(wrapper)).toBe(false);

        await wrapper.get('button').trigger('click');
        expect(wrapper.get('button').attributes('aria-expanded')).toBe('false');
        expect(contentIsHidden(wrapper)).toBe(true);
    });
});
