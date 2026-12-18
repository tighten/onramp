import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import Skill from '../../resources/js/components/Skill.vue';

const badge = (wrapper) => wrapper.find('[data-testid="skill-completion-toggle"]');

beforeEach(() => {
    vi.stubGlobal('route', (name) => `/${name}`);
    window.axios = { post: vi.fn(() => Promise.resolve()), delete: vi.fn(() => Promise.resolve()) };
});

describe('Skill', () => {
    it('is not completable for learners outside the module', () => {
        const wrapper = mount(Skill, { props: { id: 1, text: 'A skill', type: 'skill' } });

        expect(badge(wrapper).exists()).toBe(false);
    });

    it('can be marked complete when completable', async () => {
        const wrapper = mount(Skill, {
            props: { completable: true, id: 5, text: 'A skill', type: 'skill' },
        });
        expect(badge(wrapper).attributes('aria-pressed')).toBe('false');

        await badge(wrapper).trigger('click');

        expect(badge(wrapper).attributes('aria-pressed')).toBe('true');
        expect(window.axios.post).toHaveBeenCalledWith('/user.completions.store', {
            completable_type: 'skill',
            completable_id: 5,
        });
    });

    it('starts completed when the learner has already completed it', () => {
        const wrapper = mount(Skill, {
            props: {
                completable: true,
                initCompleted: true,
                id: 5,
                text: 'A skill',
                type: 'skill',
            },
        });

        expect(badge(wrapper).attributes('aria-pressed')).toBe('true');
    });
});
