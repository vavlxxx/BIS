<?php
/** Editable photo and text carousel for the WordPress block editor. */
function bis_register_photo_slider_block() {
    $script = 'assets/js/admin-photo-slider.js';
    $style = 'assets/css/admin-photo-slider.css';
    wp_register_script(
        'bis-photo-slider-editor',
        get_template_directory_uri() . '/' . $script,
        array('wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element'),
        bis_get_asset_version($script),
        true
    );
    wp_register_style(
        'bis-photo-slider-editor',
        get_template_directory_uri() . '/' . $style,
        array(),
        bis_get_asset_version($style)
    );
    register_block_type('bis/photo-slider', array(
        'api_version' => 3,
        'title' => 'Фотослайдер БИС',
        'category' => 'media',
        'attributes' => array(
            'slides' => array('type' => 'array', 'default' => array()),
        ),
        'supports' => array('html' => false),
        'editor_script' => 'bis-photo-slider-editor',
        'editor_style' => 'bis-photo-slider-editor',
        'render_callback' => 'bis_render_photo_slider',
    ));
}
add_action('init', 'bis_register_photo_slider_block');

function bis_photo_slider_image($slide) {
    $alt = sanitize_text_field(is_string($slide['alt'] ?? null) ? $slide['alt'] : '');
    $id = is_numeric($slide['id'] ?? null) ? absint($slide['id']) : 0;
    if ($id && wp_attachment_is_image($id)) {
        $image = wp_get_attachment_image($id, 'large', false, array('alt' => $alt));
        if ($image) {
            return $image;
        }
    }

    $url = esc_url(is_string($slide['url'] ?? null) ? $slide['url'] : '');
    if (!$url) {
        return '';
    }
    return '<img src="' . $url . '" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">';
}

function bis_render_photo_slider($attributes) {
    $slides = $attributes['slides'] ?? array();
    if (!is_array($slides)) {
        return '';
    }

    $items = array();
    foreach ($slides as $slide) {
        if (!is_array($slide)) {
            continue;
        }
        $image = bis_photo_slider_image($slide);
        if (!$image) {
            continue;
        }
        $title = sanitize_text_field(is_string($slide['title'] ?? null) ? $slide['title'] : '');
        $description = sanitize_textarea_field(is_string($slide['description'] ?? null) ? $slide['description'] : '');
        $caption = '<figcaption class="wp-element-caption">';
        if ($title !== '') {
            $caption .= '<strong>' . esc_html($title) . '</strong>';
        }
        if ($description !== '') {
            $caption .= '<span class="bis-photo-slider__description">' . esc_html($description) . '</span>';
        }
        $caption .= '</figcaption>';
        $items[] = '<figure class="wp-block-image size-large">' . $image . $caption . '</figure>';
    }
    if (!$items) {
        return '';
    }

    $wrapper = get_block_wrapper_attributes(array(
        'class' => 'wp-block-gallery has-nested-images columns-default bis-landing-carousel bis-pnr-photo-slides bis-photo-slider',
    ));
    return '<figure ' . $wrapper . '>' . implode('', $items) . '</figure>';
}
