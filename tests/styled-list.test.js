const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const { execFileSync } = require('node:child_process');
const path = require('node:path');

const config = JSON.parse(execFileSync('php', [path.join(__dirname, 'styled-list.php'), '--config'], { encoding: 'utf8' }));
const source = fs.readFileSync(path.join(__dirname, '../wp-theme/assets/js/admin-styled-list.js'), 'utf8');
function setup() {
    let block;
    const wp = {
        blocks: { registerBlockType: (name, settings) => { block = { name, ...settings }; } },
        blockEditor: { useBlockProps: props => props, InspectorControls: 'InspectorControls', PlainText: 'PlainText' },
        components: { Button: 'Button', PanelBody: 'PanelBody', SelectControl: 'SelectControl' },
        element: { Fragment: 'Fragment', createElement: (type, props, ...children) => ({ type, props: props || {}, children }) },
    };
    vm.runInNewContext(source, { window: { wp, bisStyledListConfig: config } });
    let attributes = { items: [''] };
    const render = () => block.edit({ attributes, isSelected: true, setAttributes: update => { attributes = { ...attributes, ...update }; } });
    const find = (node, predicate) => !node || typeof node !== 'object' ? [] : [
        ...(predicate(node) ? [node] : []), ...(node.children || []).flatMap(child => find(child, predicate)),
    ];
    return { block, render, find, items: () => Array.from(attributes.items) };
}

test('styled list supports adding, editing, reordering and deleting items', () => {
    const { block, render, find, items } = setup();
    assert.equal(block.name, 'bis/styled-list');
    assert.equal(block.save(), null);
    find(render(), node => node.type === 'PlainText')[0].props.onChange('First');
    find(render(), node => node.type === 'Button' && node.children.includes('Добавить пункт'))[0].props.onClick();
    find(render(), node => node.type === 'PlainText')[1].props.onChange('Second');
    find(render(), node => node.type === 'Button' && node.props.label === 'Переместить выше')[1].props.onClick();
    assert.deepEqual(items(), ['Second', 'First']);
    find(render(), node => node.type === 'Button' && node.props.label === 'Удалить пункт')[0].props.onClick();
    assert.deepEqual(items(), ['First']);
});

test('each appearance setting updates live preview and keeps controls in sync', () => {
    const { render, find } = setup();
    for (const [key, definition] of Object.entries(config.settings)) {
        const selected = Object.keys(definition.options).find(option => option !== definition.default);
        find(render(), node => node.type === 'SelectControl' && node.props.label === definition.label)[0].props.onChange(selected);
        const list = find(render(), node => node.type === 'ul' || node.type === 'ol')[0];
        assert.ok(list.props.className.includes(`bis-styled-list--${key}-${selected}`));
        assert.equal(find(render(), node => node.type === 'SelectControl' && node.props.label === definition.label)[0].props.value, selected);
    }
});
