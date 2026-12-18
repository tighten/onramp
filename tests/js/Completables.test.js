import { flushPromises, mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import CompletedButton from '../../resources/js/components/Completables/CompletedButton.vue';
import CompletedCheckbox from '../../resources/js/components/Completables/CompletedCheckbox.vue';

beforeEach(() => {
    vi.stubGlobal('route', (name) => `/${name}`);
    window.axios = {
        post: vi.fn(() => Promise.resolve()),
        delete: vi.fn(() => Promise.resolve()),
    };
});

describe('CompletedButton', () => {
    const mountButton = (props = {}) =>
        mount(CompletedButton, { props: { type: 'module', id: 7, ...props } });

    it('reflects its initial state', () => {
        expect(mountButton().get('button').attributes('aria-pressed')).toBe('false');
        expect(
            mountButton({ initialIsCompleted: true }).get('button').attributes('aria-pressed')
        ).toBe('true');
    });

    it('saves a completion when clicked', async () => {
        const wrapper = mountButton();

        await wrapper.get('button').trigger('click');

        expect(wrapper.get('button').attributes('aria-pressed')).toBe('true');
        expect(window.axios.post).toHaveBeenCalledWith('/user.completions.store', {
            completable_type: 'module',
            completable_id: 7,
        });
    });

    it('removes the completion when clicked again', async () => {
        const wrapper = mountButton({ initialIsCompleted: true });

        await wrapper.get('button').trigger('click');

        expect(wrapper.get('button').attributes('aria-pressed')).toBe('false');
        expect(window.axios.delete).toHaveBeenCalledWith('/user.completions.destroy', {
            data: { completable_type: 'module', completable_id: 7 },
        });
    });

    it('does not log anything when saving succeeds', async () => {
        const log = vi.spyOn(console, 'log');

        await mountButton().get('button').trigger('click');
        await flushPromises();

        expect(log).not.toHaveBeenCalled();
    });

    it.each([
        ['marking complete', false, 'post', 'true'],
        ['marking incomplete', true, 'delete', 'false'],
    ])(
        'rolls back and tells the user when %s fails',
        async (_, initialIsCompleted, method, optimisticState) => {
            let failRequest;
            window.axios[method] = vi.fn(
                () => new Promise((_, reject) => (failRequest = () => reject(new Error('offline'))))
            );
            vi.spyOn(console, 'error').mockImplementation(() => {});
            const alert = vi.spyOn(window, 'alert').mockImplementation(() => {});
            const wrapper = mountButton({ initialIsCompleted });

            // While the request is in flight, the control shows the new state.
            await wrapper.get('button').trigger('click');
            expect(wrapper.get('button').attributes('aria-pressed')).toBe(optimisticState);

            failRequest();
            await flushPromises();

            expect(wrapper.get('button').attributes('aria-pressed')).toBe(
                String(initialIsCompleted)
            );
            expect(alert).toHaveBeenCalledOnce();
        }
    );
});

describe('CompletedCheckbox', () => {
    const mountCheckbox = () => mount(CompletedCheckbox, { props: { type: 'resource', id: 3 } });

    it('is an accessible checkbox', () => {
        const checkbox = mountCheckbox().get('[role="checkbox"]');

        expect(checkbox.attributes('aria-checked')).toBe('false');
        expect(checkbox.attributes('tabindex')).toBe('0');
    });

    it('can be toggled with the keyboard', async () => {
        const wrapper = mountCheckbox();
        const checkbox = wrapper.get('[role="checkbox"]');

        await checkbox.trigger('keydown', { key: ' ' });
        expect(checkbox.attributes('aria-checked')).toBe('true');

        await checkbox.trigger('keydown', { key: 'Enter' });
        expect(checkbox.attributes('aria-checked')).toBe('false');

        expect(window.axios.post).toHaveBeenCalledOnce();
        expect(window.axios.delete).toHaveBeenCalledOnce();
    });
});
