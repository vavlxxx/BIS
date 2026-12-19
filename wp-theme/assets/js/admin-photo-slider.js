(function (wp) {
    const { registerBlockType } = wp.blocks;
    const { useBlockProps, MediaUpload, MediaUploadCheck } = wp.blockEditor;
    const { Button, TextControl, TextareaControl, Notice } = wp.components;
    const { createElement: h } = wp.element;

    const emptySlide = () => ({ id: 0, url: '', alt: '', title: '', description: '' });

    function PhotoSliderEdit({ attributes, setAttributes }) {
        const slides = Array.isArray(attributes.slides) ? attributes.slides : [];
        const blockProps = useBlockProps({ className: 'bis-photo-slider-editor' });
        const update = updated => setAttributes({ slides: updated });
        const changeSlide = (index, fields) => update(slides.map((slide, i) =>
            i === index ? { ...slide, ...fields } : slide));
        const moveSlide = (index, direction) => {
            const other = index + direction;
            if (other < 0 || other >= slides.length) return;
            const reordered = [...slides];
            [reordered[index], reordered[other]] = [reordered[other], reordered[index]];
            update(reordered);
        };

        return h('div', blockProps,
            h('div', { className: 'bis-photo-slider-editor__heading' },
                h('strong', null, 'Фотослайдер БИС'),
                h('span', null, `Слайдов: ${slides.length}`)
            ),
            slides.length === 0 && h('p', null, 'Добавьте слайд, выберите фотографию из медиатеки и напишите текст.'),
            ...slides.map((slide, index) => h('section', { className: 'bis-photo-slider-editor__slide', key: index },
                h('header', { className: 'bis-photo-slider-editor__toolbar' },
                    h('strong', null, `Слайд ${index + 1}`),
                    h('div', { className: 'bis-photo-slider-editor__actions' },
                        h(Button, { icon: 'arrow-up-alt2', label: 'Переместить выше', disabled: index === 0, onClick: () => moveSlide(index, -1) }),
                        h(Button, { icon: 'arrow-down-alt2', label: 'Переместить ниже', disabled: index === slides.length - 1, onClick: () => moveSlide(index, 1) }),
                        h(Button, { icon: 'trash', label: 'Удалить слайд', isDestructive: true, onClick: () => update(slides.filter((_, i) => i !== index)) })
                    )
                ),
                h('div', { className: 'bis-photo-slider-editor__body' },
                    h('div', { className: 'bis-photo-slider-editor__media' },
                        slide.url && h('img', { src: slide.url, alt: slide.alt || '' }),
                        h(MediaUploadCheck, { fallback: h('p', null, 'Нет доступа к загрузке медиафайлов.') },
                            h(MediaUpload, {
                                allowedTypes: ['image'],
                                multiple: false,
                                value: slide.id || undefined,
                                onSelect: image => changeSlide(index, {
                                    id: image.id || 0,
                                    url: image.url || '',
                                    alt: image.alt || '',
                                }),
                                render: ({ open }) => h(Button, { variant: 'secondary', onClick: open }, slide.url ? 'Заменить фотографию' : 'Выбрать фотографию'),
                            })
                        ),
                        h(TextControl, { label: 'Описание фотографии (alt)', value: slide.alt || '', onChange: alt => changeSlide(index, { alt }) })
                    ),
                    h('div', { className: 'bis-photo-slider-editor__text' },
                        h(TextControl, { label: 'Заголовок', value: slide.title || '', onChange: title => changeSlide(index, { title }) }),
                        h(TextareaControl, { label: 'Текст слайда', value: slide.description || '', onChange: description => changeSlide(index, { description }), rows: 4 })
                    )
                )
            )),
            slides.some(slide => !slide.url && !slide.id) && h(Notice, { status: 'info', isDismissible: false }, 'Слайды без фотографии не выводятся на сайте.'),
            h(Button, { variant: 'primary', icon: 'plus-alt2', onClick: () => update([...slides, emptySlide()]) }, 'Добавить слайд')
        );
    }

    registerBlockType('bis/photo-slider', {
        apiVersion: 3,
        title: 'Фотослайдер БИС',
        description: 'Фотографии с заголовками и текстом, которые переключаются на сайте.',
        category: 'media',
        icon: 'images-alt2',
        keywords: ['слайдер', 'карусель', 'фото'],
        attributes: { slides: { type: 'array', default: [] } },
        supports: { html: false },
        edit: PhotoSliderEdit,
        save: () => null,
    });
})(window.wp);
