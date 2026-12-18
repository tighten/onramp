import { enableAutoUnmount, mount } from '@vue/test-utils';
import { afterEach, describe, expect, it } from 'vitest';
import Tab from '../../resources/js/components/Tabs/Tab.vue';
import Tabs from '../../resources/js/components/Tabs/Tabs.vue';

// Tabs are found by role and position, never by their names, so these tests
// don't break when the copy changes.
// They're attached to the document so isVisible() can see v-show's styles.
enableAutoUnmount(afterEach);

const mountTabs = (tabs) =>
    mount(
        {
            components: { Tabs, Tab },
            data: () => ({ tabs }),
            template: `
            <Tabs>
                <Tab v-for="tab in tabs" :key="tab.name" v-bind="tab">
                    <p>{{ tab.name }} content</p>
                </Tab>
            </Tabs>
        `,
        },
        { attachTo: document.body }
    );

const selectedStates = (wrapper) =>
    wrapper.findAll('[role="tab"]').map((tab) => tab.attributes('aria-selected'));

const visiblePanels = (wrapper) =>
    wrapper.findAll('[role="tabpanel"]').map((panel) => panel.isVisible());

describe('Tabs', () => {
    it('selects the first tab by default', async () => {
        const wrapper = mountTabs([{ name: 'One' }, { name: 'Two' }, { name: 'Three' }]);
        await wrapper.vm.$nextTick();

        expect(selectedStates(wrapper)).toEqual(['true', 'false', 'false']);
        expect(visiblePanels(wrapper)).toEqual([true, false, false]);
    });

    it('selects the tab marked as selected', async () => {
        const wrapper = mountTabs([{ name: 'One' }, { name: 'Two', selected: true }]);
        await wrapper.vm.$nextTick();

        expect(selectedStates(wrapper)).toEqual(['false', 'true']);
        expect(visiblePanels(wrapper)).toEqual([false, true]);
    });

    it('switches panels when an in-page tab is clicked', async () => {
        const wrapper = mountTabs([{ name: 'One' }, { name: 'Two' }]);
        await wrapper.vm.$nextTick();

        await wrapper.findAll('[role="tab"]')[1].trigger('click');

        expect(selectedStates(wrapper)).toEqual(['false', 'true']);
        expect(visiblePanels(wrapper)).toEqual([false, true]);
    });

    it('lets tabs with a URL navigate instead of switching in place', async () => {
        const wrapper = mountTabs([
            { name: 'One', url: '/one' },
            { name: 'Two', url: '/two' },
        ]);
        await wrapper.vm.$nextTick();

        const secondTab = wrapper.findAll('[role="tab"]')[1];
        expect(secondTab.attributes('href')).toBe('/two');

        await secondTab.trigger('click');

        expect(selectedStates(wrapper)).toEqual(['true', 'false']);
    });
});
