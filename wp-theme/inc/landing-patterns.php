<?php
/** Reusable service-page blocks, with an illustrated PNR workflow. */
function bis_pnr_gallery_blocks() {
    $slides = array(
        array('diagnostics', 'Обследование и измерения', 'Проверяем фактическое исполнение систем, измеряем расходы воздуха и выявляем монтажные дефекты до сдачи объекта.', 'Инженеры проводят обследование вентиляционного оборудования'),
        array('adjustment', 'Настройка инженерных систем', 'Регулируем оборудование и балансируем сеть, чтобы системы работали в соответствии с проектными параметрами.', 'Инженер настраивает приточную вентиляционную установку'),
        array('automation', 'Испытания и контроль результата', 'Проверяем работу автоматики и оборудования, фиксируем результаты испытаний и оформляем паспорта и протоколы.', 'Инженер проверяет шкаф управления инженерными системами'),
    );
    $attributes = array('slides' => array());
    foreach ($slides as list($filename, $title, $description, $alt)) {
        $attributes['slides'][] = array(
            'id' => 0,
            'url' => get_template_directory_uri() . '/assets/img/pnr-photos/' . $filename . '.webp',
            'title' => $title,
            'description' => $description,
            'alt' => $alt,
        );
    }
    return serialize_block(array(
        'blockName' => 'bis/photo-slider',
        'attrs' => $attributes,
        'innerBlocks' => array(),
        'innerHTML' => '',
        'innerContent' => array(),
    ));
}

function bis_pnr_presentation_blocks() {
    return '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Как проходят пусконаладочные работы</h3><!-- /wp:heading -->'
        . bis_pnr_gallery_blocks();
}

function bis_register_landing_patterns() {
    register_block_pattern_category('bis-landing', array('label' => 'БИС — посадочные страницы'));
    register_block_pattern('bis/pnr-presentation', array(
        'title' => 'ПНР — этапы работ с фотографиями',
        'categories' => array('bis-landing'),
        'description' => 'Три слайда с фотографиями и текстом об этапах пусконаладочных работ.',
        'content' => bis_pnr_presentation_blocks(),
    ));
    register_block_pattern('bis/service-image-text', array(
        'title' => 'Услуга — изображение и текст',
        'categories' => array('bis-landing'),
        'content' => '<!-- wp:columns {"className":"bis-landing-highlight"} --><div class="wp-block-columns bis-landing-highlight">'
            . '<!-- wp:column --><div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->'
            . '<figure class="wp-block-image size-full"><img src="' . esc_url(get_template_directory_uri() . '/assets/img/pnr-photos/diagnostics.webp') . '" alt="Инженерные системы"/></figure><!-- /wp:image --></div><!-- /wp:column -->'
            . '<!-- wp:column --><div class="wp-block-column"><!-- wp:heading --><h2 class="wp-block-heading">Что входит в услугу</h2><!-- /wp:heading -->'
            . '<!-- wp:paragraph --><p>Опишите основные работы и результат для заказчика.</p><!-- /wp:paragraph --></div><!-- /wp:column -->'
            . '</div><!-- /wp:columns -->',
    ));
    register_block_pattern('bis/service-stages', array(
        'title' => 'Услуга — три этапа работ',
        'categories' => array('bis-landing'),
        'content' => '<!-- wp:heading --><h2 class="wp-block-heading">Этапы работ</h2><!-- /wp:heading -->'
            . '<!-- wp:columns {"className":"bis-landing-stages"} --><div class="wp-block-columns bis-landing-stages">'
            . '<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">01. Обследование</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Исходные данные, проверка объекта и согласование программы работ.</p><!-- /wp:paragraph --></div><!-- /wp:column -->'
            . '<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">02. Выполнение работ</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Испытания, измерения и настройка систем.</p><!-- /wp:paragraph --></div><!-- /wp:column -->'
            . '<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">03. Результат</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Проверка проектных показателей и оформление документации.</p><!-- /wp:paragraph --></div><!-- /wp:column -->'
            . '</div><!-- /wp:columns -->',
    ));
}
add_action('init', 'bis_register_landing_patterns');

/** The existing automatically illustrated services, identified by their hierarchy. */
function bis_is_pnr_presentation_service($service_id) {
    $service = get_post($service_id);
    if (!$service || $service->post_type !== 'bis_service') {
        return false;
    }
    $pnr_slug = 'kompleks-puskonaladochnykh-rabot-pnr-inzhenernykh-sistem';
    if ($service->post_name === $pnr_slug && !$service->post_parent) {
        return true;
    }
    if ($service->post_name !== 'obshcheobmennaya-ventilyatsiya' || !$service->post_parent) {
        return false;
    }
    $parent = get_post($service->post_parent);
    return $parent && $parent->post_type === 'bis_service' && $parent->post_name === $pnr_slug;
}

function bis_service_needs_pnr_presentation($service_id, $content) {
    return bis_is_pnr_presentation_service($service_id)
        && !get_post_meta($service_id, '_bis_pnr_slider_editor_managed', true)
        && strpos($content, 'bis-landing-carousel') === false
        && !has_block('bis/photo-slider', $content);
}

/** Insert the pattern at the same top-level position used for the current public slider. */
function bis_add_pnr_presentation_to_content($content) {
    $blocks = parse_blocks($content);
    $position = count($blocks);
    $found_intro = false;
    foreach ($blocks as $index => $block) {
        if (!$found_intro && $block['blockName'] === 'core/paragraph') {
            $position = $index + 1;
            $found_intro = true;
        }
        if ($block['blockName'] === 'core/cover') {
            $position = $index + 1;
            break;
        }
    }
    array_splice($blocks, $position, 0, parse_blocks(bis_pnr_presentation_blocks()));
    return serialize_blocks($blocks);
}

/** Until the service is opened in the admin editor, preserve the current public presentation. */
function bis_insert_pnr_presentation($content) {
    if (!is_singular('bis_service') || !is_main_query() || !in_the_loop()
        || !bis_service_needs_pnr_presentation(get_the_ID(), $content)) {
        return $content;
    }
    return bis_add_pnr_presentation_to_content($content);
}
add_filter('the_content', 'bis_insert_pnr_presentation', 8);

/** Move the virtual presentation into the actual article when an admin opens its editor. */
function bis_materialize_pnr_presentation($service_id) {
    if (!bis_is_pnr_presentation_service($service_id)
        || get_post_meta($service_id, '_bis_pnr_slider_editor_managed', true)
        || !current_user_can('manage_options') || !current_user_can('edit_post', $service_id)
        || wp_check_post_lock($service_id)) {
        return false;
    }

    $post = get_post($service_id);
    $content = $post->post_content;
    if (bis_service_needs_pnr_presentation($service_id, $content)) {
        // Services do not currently support revisions, so keep the original article for recovery.
        $backup_key = '_bis_pnr_content_before_slider';
        if (!metadata_exists('post', $service_id, $backup_key)
            && !add_post_meta($service_id, $backup_key, wp_slash($content), true)) {
            return false;
        }
        // Avoid overwriting changes saved by another editor since the article was read.
        clean_post_cache($service_id);
        $latest = get_post($service_id);
        if (!$latest || $latest->post_content !== $content || wp_check_post_lock($service_id)) {
            return false;
        }
        // This content-only operation must retain the existing URL even if the title has changed.
        $preserve_slug = static function ($data, $postarr) use ($service_id, $latest) {
            if ((int) ($postarr['ID'] ?? 0) === (int) $service_id) {
                $data['post_name'] = $latest->post_name;
            }
            return $data;
        };
        add_filter('wp_insert_post_data', $preserve_slug, 99, 2);
        try {
            $updated = wp_update_post(array(
                'ID' => $service_id,
                'post_content' => wp_slash(bis_add_pnr_presentation_to_content($content)),
            ), true);
        } finally {
            remove_filter('wp_insert_post_data', $preserve_slug, 99);
        }
        if (is_wp_error($updated) || !$updated || !has_block('bis/photo-slider', get_post_field('post_content', $service_id, 'raw'))) {
            return false;
        }
    }
    // Existing custom blocks and migrated sliders must never be restored automatically after deletion.
    update_post_meta($service_id, '_bis_pnr_slider_editor_managed', 1);
    return true;
}

function bis_prepare_pnr_slider_editor() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || ($_GET['action'] ?? '') !== 'edit'
        || !is_scalar($_GET['post'] ?? null)) {
        return;
    }
    bis_materialize_pnr_presentation(absint($_GET['post']));
}
add_action('load-post.php', 'bis_prepare_pnr_slider_editor');
