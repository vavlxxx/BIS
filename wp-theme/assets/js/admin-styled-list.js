(function (wp, config) {
    const { registerBlockType } = wp.blocks;
    const { useBlockProps, InspectorControls, PlainText } = wp.blockEditor;
    const { Button, PanelBody, SelectControl } = wp.components;
    const { createElement: h, Fragment } = wp.element;
    const symbols = { check: '✓', arrow: '→', dot: '•' };
    const validColor = value => typeof value === 'string' && /^#[\da-f]{6}$/i.test(value) ? value.toLowerCase() : '';

    function contrastColor(color) {
        const channels = [1, 3, 5].map(offset => {
            const channel = parseInt(color.slice(offset, offset + 2), 16) / 255;
            return channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
        });
        const luminance = 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
        return luminance > 0.19 ? config.palette.dark : config.palette.light;
    }

    function StyledListEdit({ attributes, setAttributes }) {
        const items = Array.isArray(attributes.items) ? attributes.items : [];
        const settings = {};
        Object.entries(config.settings).forEach(([key, definition]) => {
            settings[key] = Object.prototype.hasOwnProperty.call(definition.options, attributes[key]) ? attributes[key] : definition.default;
        });
        const classes = ['bis-styled-list', ...Object.entries(settings).map(([key, value]) => `bis-styled-list--${key}-${value}`)];
        const custom = {};
        Object.keys(config.customColors).forEach(key => { custom[key] = validColor(attributes[key]); });
        const markerBackground = custom.markerBackground || config.palette.markerColor[settings.markerColor];
        const rowBackground = custom.rowBackground || config.palette.rowColor[settings.rowColor];
        const colors = {
            markerBackground,
            markerForeground: custom.markerForeground || (custom.markerBackground ? contrastColor(markerBackground) :
                (settings.markerColor === 'neutral' ? config.palette.text : settings.markerColor === 'accent' ? config.palette.dark : config.palette.light)),
            rowBackground,
            rowForeground: custom.rowForeground || (custom.rowBackground ? contrastColor(rowBackground) :
                (settings.rowColor === 'dark' ? config.palette.light : config.palette.text)),
        };
        const style = {};
        Object.entries(config.customColors).forEach(([key, definition]) => {
            if (custom[key] || (key === 'markerForeground' && custom.markerBackground) || (key === 'rowForeground' && custom.rowBackground)) {
                style[definition.property] = colors[key];
            }
        });
        const blockProps = useBlockProps({ className: 'bis-styled-list-editor' });
        const update = next => setAttributes({ items: next });
        const move = (index, step) => {
            const destination = index + step;
            if (destination < 0 || destination >= items.length) return;
            const next = [...items];
            [next[index], next[destination]] = [next[destination], next[index]];
            update(next);
        };
        const changeSetting = (key, value) => {
            const changes = { [key]: value };
            if (key === 'markerColor') changes.markerBackground = '';
            if (key === 'rowColor') changes.rowBackground = '';
            setAttributes(changes);
        };
        const resetAppearance = () => {
            const defaults = {};
            Object.entries(config.attributes).forEach(([key, definition]) => {
                if (key !== 'items') defaults[key] = definition.default;
            });
            setAttributes(defaults);
        };
        const appearanceControls = () => h(Fragment, null,
            h('div', { className: 'bis-styled-list-editor__options' },
                ...Object.entries(config.settings).map(([key, definition]) => h(SelectControl, {
                    key, label: definition.label, value: settings[key],
                    options: Object.entries(definition.options).map(([value, label]) => ({ value, label })),
                    onChange: value => changeSetting(key, value),
                }))
            ),
            h('div', { className: 'bis-styled-list-editor__color-heading' }, 'Свои цвета'),
            h('div', { className: 'bis-styled-list-editor__colors' },
                ...Object.entries(config.customColors).map(([key, definition]) => h('div', { key, className: 'bis-styled-list-editor__color' },
                    h('label', null,
                        h('span', null, definition.label),
                        h('span', { className: 'bis-styled-list-editor__color-value' },
                            h('input', {
                                type: 'color', value: colors[key], 'aria-label': definition.label,
                                onChange: event => setAttributes({ [key]: validColor(event.target.value) }),
                            }),
                            h('span', null, colors[key].toUpperCase())
                        )
                    ),
                    h(Button, { variant: 'tertiary', disabled: !custom[key], onClick: () => setAttributes({ [key]: '' }), 'aria-label': `Сбросить: ${definition.label}` }, 'Сбросить')
                ))
            ),
            h(Button, { variant: 'secondary', onClick: resetAppearance }, 'Вернуть оформление по умолчанию')
        );
        const tag = settings.marker === 'number' ? 'ol' : 'ul';
        return h(Fragment, null,
            h(InspectorControls, null,
                h(PanelBody, { title: 'Оформление списка', initialOpen: true }, appearanceControls())
            ),
            h('div', blockProps,
                h('details', { className: 'bis-styled-list-editor__settings' },
                    h('summary', null, 'Настроить оформление'),
                    h('div', { className: 'bis-styled-list-editor__settings-body' }, appearanceControls())
                ),
                h(tag, { className: classes.join(' '), role: 'list', style },
                    ...items.map((item, index) => h('li', { className: 'bis-styled-list__item', key: index },
                        h('span', { className: 'bis-styled-list__marker', 'aria-hidden': true }, settings.marker === 'number' ? index + 1 : symbols[settings.marker]),
                        h('div', { className: 'bis-styled-list__text' },
                            h(PlainText, {
                                className: 'bis-styled-list-editor__input', value: typeof item === 'string' ? item : '',
                                placeholder: 'Введите текст пункта…', 'aria-label': `Пункт ${index + 1}`,
                                onChange: text => update(items.map((value, i) => i === index ? text : value)),
                            }),
                            h('div', { className: 'bis-styled-list-editor__actions' },
                                h(Button, { icon: 'arrow-up-alt2', label: 'Переместить выше', disabled: index === 0, onClick: () => move(index, -1) }),
                                h(Button, { icon: 'arrow-down-alt2', label: 'Переместить ниже', disabled: index === items.length - 1, onClick: () => move(index, 1) }),
                                h(Button, { icon: 'trash', label: 'Удалить пункт', isDestructive: true, onClick: () => update(items.filter((_, i) => i !== index)) })
                            )
                        )
                    ))
                ),
                h(Button, { className: 'bis-styled-list-editor__add', variant: 'primary', icon: 'plus-alt2', onClick: () => update([...items, '']) }, 'Добавить пункт')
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
