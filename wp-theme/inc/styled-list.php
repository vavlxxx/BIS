<?php
/** Structured, configurable list for the block editor. */
function bis_styled_list_settings() {
    return array(
        'marker' => array('label' => 'Маркеры', 'default' => 'number', 'options' => array(
            'number' => 'Номера', 'check' => 'Галочки', 'arrow' => 'Стрелки', 'dot' => 'Точки',
        )),
        'layout' => array('label' => 'Оформление', 'default' => 'bars', 'options' => array(
            'bars' => 'Цветные полосы', 'outline' => 'С рамкой', 'compact' => 'Компактное',
        )),
        'markerColor' => array('label' => 'Цвет маркеров', 'default' => 'teal', 'options' => array(
            'teal' => 'Бирюзовый', 'accent' => 'Светло-бирюзовый', 'dark' => 'Тёмный', 'neutral' => 'Светло-серый',
        )),
        'rowColor' => array('label' => 'Фон пунктов', 'default' => 'light', 'options' => array(
            'light' => 'Светло-серый', 'white' => 'Белый', 'dark' => 'Тёмный',
        )),
        'textSize' => array('label' => 'Размер текста', 'default' => 'normal', 'options' => array(
            'small' => 'Небольшой', 'normal' => 'Обычный', 'large' => 'Крупный',
        )),
        'spacing' => array('label' => 'Отступы между пунктами', 'default' => 'normal', 'options' => array(
            'tight' => 'Малые', 'normal' => 'Средние', 'loose' => 'Большие',
        )),
    );
}

function bis_register_styled_list_block() {
    $script = 'assets/js/admin-styled-list.js';
    $style = 'assets/css/styled-list.css';
    $editor_style = 'assets/css/admin-styled-list.css';
    wp_register_script('bis-styled-list-editor', get_template_directory_uri() . '/' . $script,
        array('wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element'), bis_get_asset_version($script), true);
    wp_register_style('bis-styled-list', get_template_directory_uri() . '/' . $style,
        array(), bis_get_asset_version($style));
    wp_register_style('bis-styled-list-editor', get_template_directory_uri() . '/' . $editor_style,
        array('bis-styled-list'), bis_get_asset_version($editor_style));

    $attributes = array('items' => array('type' => 'array', 'default' => array('')));
    $settings = bis_styled_list_settings();
    foreach ($settings as $key => $setting) {
        $attributes[$key] = array('type' => 'string', 'default' => $setting['default']);
    }
    wp_localize_script('bis-styled-list-editor', 'bisStyledListConfig', array(
        'settings' => $settings, 'attributes' => $attributes,
    ));
    register_block_type('bis/styled-list', array(
        'api_version' => 3,
        'title' => 'Список БИС',
        'category' => 'text',
        'attributes' => $attributes,
        'supports' => array('html' => false),
        'editor_script' => 'bis-styled-list-editor',
        'editor_style' => 'bis-styled-list-editor',
        'style' => 'bis-styled-list',
        'render_callback' => 'bis_render_styled_list',
    ));
}
add_action('init', 'bis_register_styled_list_block');

function bis_render_styled_list($attributes) {
    $items = $attributes['items'] ?? array();
    if (!is_array($items)) {
        return '';
    }
    $items = array_values(array_filter(array_map(function ($item) {
        return is_string($item) ? trim(sanitize_textarea_field($item)) : '';
    }, $items), function ($item) { return $item !== ''; }));
    if (!$items) {
        return '';
    }

    $settings = array();
    $classes = array('bis-styled-list');
    foreach (bis_styled_list_settings() as $key => $definition) {
        $value = $attributes[$key] ?? '';
        $settings[$key] = is_string($value) && isset($definition['options'][$value]) ? $value : $definition['default'];
        $classes[] = 'bis-styled-list--' . $key . '-' . $settings[$key];
    }
    $symbols = array('check' => '✓', 'arrow' => '→', 'dot' => '•');
    $tag = $settings['marker'] === 'number' ? 'ol' : 'ul';
    $wrapper = get_block_wrapper_attributes(array('class' => implode(' ', $classes), 'role' => 'list'));
    $html = '<' . $tag . ' ' . $wrapper . '>';
    foreach ($items as $index => $item) {
        $marker = $settings['marker'] === 'number' ? (string) ($index + 1) : $symbols[$settings['marker']];
        $html .= '<li class="bis-styled-list__item"><span class="bis-styled-list__marker" aria-hidden="true">'
            . esc_html($marker) . '</span><span class="bis-styled-list__text">' . esc_html($item) . '</span></li>';
    }
    return $html . '</' . $tag . '>';
}
