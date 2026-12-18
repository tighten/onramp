import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import ResourceLanguagePreferenceSwitcher from '../../resources/js/components/ResourceLanguagePreferenceSwitcher.vue';

const mountSwitcher = (props) =>
    mount(ResourceLanguagePreferenceSwitcher, {
        props,
        global: { config: { globalProperties: { trans: { get: (key) => key } } } },
    });

const choice = (wrapper, value) => wrapper.find(`[data-testid="resource-language-${value}"]`);

beforeEach(() => {
    vi.stubGlobal('route', (name) => `/${name}`);
    window.axios = { patch: vi.fn(() => new Promise(() => {})) };
});

describe('ResourceLanguagePreferenceSwitcher', () => {
    it('marks the current choice as pressed', () => {
        const wrapper = mountSwitcher({ language: 'English', initialChoice: 'all' });

        expect(choice(wrapper, 'all').attributes('aria-pressed')).toBe('true');
        expect(choice(wrapper, 'local').attributes('aria-pressed')).toBe('false');
    });

    it('only offers "English and local" for non-English languages', () => {
        expect(
            choice(
                mountSwitcher({ language: 'English', initialChoice: 'all' }),
                'local-and-english'
            ).exists()
        ).toBe(false);

        expect(
            choice(
                mountSwitcher({ language: 'Español', initialChoice: 'all' }),
                'local-and-english'
            ).exists()
        ).toBe(true);
    });

    it.each(['all', 'local', 'local-and-english'])('saves the "%s" choice', async (value) => {
        const wrapper = mountSwitcher({ language: 'Español', initialChoice: 'all' });

        await choice(wrapper, value).trigger('click');

        expect(choice(wrapper, value).attributes('aria-pressed')).toBe('true');
        expect(window.axios.patch).toHaveBeenCalledWith('/user.preferences.update', {
            'resource-language': value,
        });
    });
});
