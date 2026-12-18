import { describe, expect, it } from 'vitest';
import useModules from '../../resources/js/composables/useModules.js';

const module = (id, skillLevel, resources = []) => ({
    id,
    skill_level: skillLevel,
    resources_for_current_session: resources,
});

const standardModules = [
    module(1, 'beginner'),
    module(2, 'beginner'),
    module(3, 'intermediate'),
    module(4, 'advanced'),
];

const ids = (modules) => modules.map(({ id }) => id);

describe('useModules', () => {
    it('shows guests every module, grouped by skill level', () => {
        const modules = useModules({ userLoggedIn: false, standardModules, bonusModules: [] });

        expect(ids(modules.beginnerModules.value)).toEqual([1, 2]);
        expect(ids(modules.intermediateModules.value)).toEqual([3]);
        expect(ids(modules.advancedModules.value)).toEqual([4]);
    });

    it("shows signed-in learners only their track's modules by default", () => {
        const modules = useModules({
            userLoggedIn: true,
            userModules: ['2'],
            standardModules,
            bonusModules: [],
        });

        expect(ids(modules.beginnerModules.value)).toEqual([2]);
        expect(ids(modules.intermediateModules.value)).toEqual([]);
    });

    it("can show all modules, with the learner's own modules first", () => {
        const modules = useModules({
            userLoggedIn: true,
            userModules: ['2'],
            standardModules,
            bonusModules: [],
        });

        modules.toggleShowAllModules();

        expect(ids(modules.beginnerModules.value)).toEqual([2, 1]);
    });

    it('hides the bonus tab when there are no bonus modules to show', () => {
        const withoutBonus = useModules({ userLoggedIn: false, standardModules, bonusModules: [] });
        const withBonus = useModules({
            userLoggedIn: false,
            standardModules,
            bonusModules: [module(9, 'bonus')],
        });

        expect(withoutBonus.filteredTabs.value).toHaveLength(
            withBonus.filteredTabs.value.length - 1
        );
    });

    it('counts completed resources and completed modules for signed-in learners', () => {
        const mod = module(1, 'beginner', [{ id: 10 }, { id: 11 }, { id: 12 }]);
        const modules = useModules({
            userLoggedIn: true,
            userModules: ['1'],
            completedModules: ['1'],
            userResourceCompletions: ['10', '12'],
            standardModules: [mod],
            bonusModules: [],
        });

        expect(modules.getModuleCompletedResources(mod)).toBe(2);
        expect(modules.getModuleIsCompleted(mod)).toBe(true);
    });

    it('flags modules with new resources only for signed-in learners', () => {
        const mod = module(1, 'beginner', [{ id: 10, is_new: true }]);

        expect(
            useModules({
                userLoggedIn: true,
                standardModules: [],
                bonusModules: [],
            }).moduleHasNewResources(mod)
        ).toBe(true);
        expect(
            useModules({
                userLoggedIn: false,
                standardModules: [],
                bonusModules: [],
            }).moduleHasNewResources(mod)
        ).toBe(false);
    });
});
