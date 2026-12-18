// Icons shared with the Blade <x-icon> component: resources/svg/icons/{name}.svg
const files = import.meta.glob('../svg/icons/*.svg', {
    query: '?raw',
    import: 'default',
    eager: true,
});

const parse = (svg) => {
    const [, attributes, body] = svg.trim().match(/^<svg([^>]*)>([\s\S]*)<\/svg>$/);

    return {
        attrs: Object.fromEntries(
            [...attributes.matchAll(/([\w:-]+)="([^"]*)"/g)].map(([, key, value]) => [key, value])
        ),
        body,
    };
};

export default Object.fromEntries(
    Object.entries(files).map(([path, svg]) => [
        path.split('/').pop().replace('.svg', ''),
        parse(svg),
    ])
);
