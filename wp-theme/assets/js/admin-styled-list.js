(function (wp, config) {
    const { registerBlockType } = wp.blocks;
    const { useBlockProps, InspectorControls, PlainText } = wp.blockEditor;
    const { Button, PanelBody, SelectControl } = wp.components;
    const { createElement: h, Fragment } = wp.element;
    const symbols = { check: '✓', arrow: '→', dot: '•' };

    function StyledListEdit({ attributes, setAttributes, isSelected }) {
        const items = Array.isArray(attributes.items) ? attributes.items : [];
        const settings = {};
        Object.entries(config.settings).forEach(([key, definition]) => {
            settings[key] = Object.prototype.hasOwnProperty.call(definition.options, attributes[key]) ? attributes[key] : definition.default;
        });
        const classes = ['bis-styled-list', ...Object.entries(settings).map(([key, value]) => `bis-styled-list--${key}-${value}`)];
        const blockProps = useBlockProps({ className: 'bis-styled-list-editor' });
        const update = next => setAttributes({ items: next });
        const move = (index, step) => {
            const destination = index + step;
            if (destination < 0 || destination >= items.length) return;
            const next = [...items];
            [next[index], next[destination]] = [next[destination], next[index]];
            update(next);
        };
        const tag = settings.marker === 'number' ? 'ol' : 'ul';
        return h(Fragment, null,
            h(InspectorControls, null,
                h(PanelBody, { title: 'Оформление списка', initialOpen: true },
                    ...Object.entries(config.settings).map(([key, definition]) => h(SelectControl, {
                        key, label: definition.label, value: settings[key],
                        options: Object.entries(definition.options).map(([value, label]) => ({ value, label })),
                        onChange: value => setAttributes({ [key]: value }),
                    }))
                )
            ),
            h('div', blockProps,
                h(tag, { className: classes.join(' '), role: 'list' },
                    ...items.map((item, index) => h('li', { className: 'bis-styled-list__item', key: index },
                        h('span', { className: 'bis-styled-list__marker', 'aria-hidden': true }, settings.marker === 'number' ? index + 1 : symbols[settings.marker]),
                        h('div', { className: 'bis-styled-list__text' },
                            h(PlainText, {
                                className: 'bis-styled-list-editor__input', value: typeof item === 'string' ? item : '',
                                placeholder: 'Введите текст пункта…', 'aria-label': `Пункт ${index + 1}`,
                                onChange: text => update(items.map((value, i) => i === index ? text : value)),
                            }),
                            isSelected && h('div', { className: 'bis-styled-list-editor__actions' },
                                h(Button, { icon: 'arrow-up-alt2', label: 'Переместить выше', disabled: index === 0, onClick: () => move(index, -1) }),
                                h(Button, { icon: 'arrow-down-alt2', label: 'Переместить ниже', disabled: index === items.length - 1, onClick: () => move(index, 1) }),
                                h(Button, { icon: 'trash', label: 'Удалить пункт', isDestructive: true, onClick: () => update(items.filter((_, i) => i !== index)) })
                            )
                        )
                    ))
                ),
                (isSelected || !items.length) && h(Button, { className: 'bis-styled-list-editor__add', variant: 'primary', icon: 'plus-alt2', onClick: () => update([...items, '']) }, 'Добавить пункт')
            )
        );
    }

    registerBlockType('bis/styled-list', {
        apiVersion: 3,
        title: 'Список БИС',
        description: 'Оформленный список с настраиваемыми маркерами, фоном, размером текста и отступами.',
        category: 'text',
        icon: 'editor-ol',
        keywords: ['список', 'этапы', 'пункты'],
        attributes: config.attributes,
        supports: { html: false },
        edit: StyledListEdit,
        save: () => null,
    });
})(window.wp, window.bisStyledListConfig);
