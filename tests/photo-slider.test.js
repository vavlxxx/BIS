const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const path = require('node:path');

const source = fs.readFileSync(path.join(__dirname, '../wp-theme/assets/js/admin-photo-slider.js'), 'utf8');
function setup() {
    let registration;
    const wp = {
        blocks: { registerBlockType: (name, settings) => { registration = { name, ...settings }; } },
        blockEditor: { useBlockProps: props => props, MediaUpload: 'MediaUpload', MediaUploadCheck: 'MediaUploadCheck' },
        components: { Button: 'Button', TextControl: 'TextControl', TextareaControl: 'TextareaControl', Notice: 'Notice' },
        element: { createElement: (type, props, ...children) => ({ type, props: props || {}, children }) },
    };
    vm.runInNewContext(source, { window: { wp } });
    let attributes = { slides: [] };
    const render = () => registration.edit({ attributes, setAttributes: update => { attributes = { ...attributes, ...update }; } });
    const find = (tree, predicate) => {
        if (!tree || typeof tree !== 'object') return [];
        return [ ...(predicate(tree) ? [tree] : []), ...(tree.children || []).flatMap(child => find(child, predicate)) ];
    };
    return { registration, render, find, slides: () => JSON.parse(JSON.stringify(attributes.slides)) };
}

test('editor adds, populates, reorders and removes slides using native media and text controls', () => {
    const { registration, render, find, slides } = setup();
    assert.equal(registration.name, 'bis/photo-slider');
    assert.equal(registration.save(), null);
    const add = () => find(render(), node => node.type === 'Button' && node.children.includes('Добавить слайд'))[0].props.onClick();
    add(); add();
    assert.equal(slides().length, 2);
    const media = find(render(), node => node.type === 'MediaUpload');
    assert.deepEqual(Array.from(media[0].props.allowedTypes), ['image']);
    media[0].props.onSelect({ id: 8, url: 'https://example.com/a.jpg', alt: 'First photo' });
    find(render(), node => node.type === 'MediaUpload')[1].props.onSelect({ id: 9, url: 'https://example.com/b.jpg', alt: 'Second photo' });
    find(render(), node => node.type === 'TextControl' && node.props.label === 'Заголовок')[0].props.onChange('First title');
    find(render(), node => node.type === 'TextareaControl')[0].props.onChange('First description');
    assert.deepEqual(slides()[0], { id: 8, url: 'https://example.com/a.jpg', alt: 'First photo', title: 'First title', description: 'First description' });
    const down = find(render(), node => node.type === 'Button' && node.props.label === 'Переместить ниже');
    assert.equal(down[1].props.disabled, true);
    down[0].props.onClick();
    assert.deepEqual(slides().map(slide => slide.id), [9, 8]);
    assert.equal(slides()[1].description, 'First description');
    find(render(), node => node.type === 'Button' && node.props.label === 'Удалить слайд')[0].props.onClick();
    assert.deepEqual(slides().map(slide => slide.id), [8]);
});
