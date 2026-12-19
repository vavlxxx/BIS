<?php
/** Reusable service-page blocks, with an illustrated PNR workflow. */
function bis_pnr_gallery_blocks() {
    $slides = array(
        array('diagnostics', 'Обследование и измерения', 'Проверяем фактическое исполнение систем, измеряем расходы воздуха и выявляем монтажные дефекты до сдачи объекта.', 'Инженеры проводят обследование вентиляционного оборудования'),
        array('adjustment', 'Настройка инженерных систем', 'Регулируем оборудование и балансируем сеть, чтобы системы работали в соответствии с проектными параметрами.', 'Инженер настраивает приточную вентиляционную установку'),
        array('automation', 'Испытания и контроль результата', 'Проверяем работу автоматики и оборудования, фиксируем результаты испытаний и оформляем паспорта и протоколы.', 'Инженер проверяет шкаф управления инженерными системами'),
    );
    $gallery = '<!-- wp:gallery {"linkTo":"none","imageCrop":false,"className":"bis-landing-carousel bis-pnr-slides bis-pnr-photo-slides"} -->'
        . '<figure class="wp-block-gallery has-nested-images columns-default bis-landing-carousel bis-pnr-slides bis-pnr-photo-slides">';
    foreach ($slides as list($filename, $title, $description, $alt)) {
        $url = get_template_directory_uri() . '/assets/img/pnr-photos/' . $filename . '.webp';
        $gallery .= '<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->'
            . '<figure class="wp-block-image size-full"><img src="' . esc_url($url) . '" alt="' . esc_attr($alt) . '"/>'
            . '<figcaption class="wp-element-caption"><strong>' . esc_html($title) . '</strong><br>' . esc_html($description) . '</figcaption></figure>'
            . '<!-- /wp:image -->';
    }
    return $gallery . '</figure><!-- /wp:gallery -->';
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

/** Supply the presentation on the requested existing service until it is placed in the editor. */
function bis_service_needs_pnr_presentation($service_id, $content) {
    $service = get_post($service_id);
    if (!$service || strpos($content, 'bis-landing-carousel') !== false) {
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
    return $parent && $parent->post_name === $pnr_slug;
}

/** Insert the default gallery after the introduction, preserving the stored article blocks. */
function bis_insert_pnr_presentation($content) {
    if (!is_singular('bis_service') || !is_main_query() || !in_the_loop()
        || !bis_service_needs_pnr_presentation(get_the_ID(), $content)) {
        return $content;
    }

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
add_filter('the_content', 'bis_insert_pnr_presentation', 8);
