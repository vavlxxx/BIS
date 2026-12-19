<?php
function bis_hero_default_slide() {
    return array('image'=>'', 'title'=>'БИС — Баланс Инженерных Систем', 'text'=>'Компания «БИС — Баланс Инженерных Систем» специализируется на комплексных пусконаладочных работах инженерных систем, техническом обслуживании и сопровождении', 'button'=>'Рассчитать смету и сроки', 'url'=>'', 'new_tab'=>false, 'hidden'=>false);
}
function bis_hero_normalize_slides($slides) {
    if (!is_array($slides)) return array();
    $result = array();
    foreach (array_slice($slides, 0, 12) as $slide) {
        if (!is_array($slide)) continue;
        $title = sanitize_text_field($slide['title'] ?? '');
        $normalized = array('image'=>esc_url_raw($slide['image'] ?? ''), 'title'=>$title, 'text'=>sanitize_textarea_field($slide['text'] ?? ''), 'button'=>sanitize_text_field($slide['button'] ?? ''), 'url'=>esc_url_raw($slide['url'] ?? ''), 'new_tab'=>!empty($slide['new_tab']), 'hidden'=>!empty($slide['hidden']));
        if ($normalized['image'] === '' && $normalized['title'] === '' && $normalized['text'] === '' && $normalized['button'] === '' && $normalized['url'] === '') continue;
        $result[] = $normalized;
    }
    return array_values($result);
}
function bis_get_hero_slides($include_hidden = false) {
    $slides = get_option('bis_hero_slides', null);
    if (is_array($slides)) {
        $slides = bis_hero_normalize_slides($slides);
        return $include_hidden ? $slides : array_values(array_filter($slides, function ($slide) { return !$slide['hidden']; }));
    }
    $images = get_option('bis_hero_slider_images', array());
    if (!is_array($images)) return array();
    return array_map(function ($image) { return array_merge(bis_hero_default_slide(), array('image'=>esc_url_raw($image))); }, array_values(array_filter($images, 'is_string')));
}
function bis_hero_results_defaults() {
    return array(
        'image' => get_template_directory_uri() . '/assets/img/bg2.webp',
        'title' => 'Опыт, подтверждённый результатами',
        'text' => 'Экономия после ПНР',
        'metric_1_value' => '420', 'metric_1_unit' => 'руб./м² в год', 'metric_1_label' => 'Экономия энергопотребления',
        'metric_2_value' => '−30%', 'metric_2_unit' => '', 'metric_2_label' => 'Расходы на эксплуатацию в год',
        'metric_3_value' => '−20%', 'metric_3_unit' => '', 'metric_3_label' => 'Сроки сдачи объекта за счёт раннего выявления дефектов монтажа',
        'metric_4_value' => '1,5–2', 'metric_4_unit' => 'раза', 'metric_4_label' => 'Продление срока службы оборудования',
        'guarantee_value' => '5–10%', 'guarantee_title' => 'Гарантийное удержание',
        'guarantee_description' => 'Выявляем и устраняем дефекты до сдачи объекта, чтобы гарантийное удержание возвращалось в полном объёме.',
        'outcome_1_title' => 'Своевременная сдача ЗОС', 'outcome_1_description' => 'Без замечаний, пени и просрочек',
        'outcome_2_title' => 'Исполнительная документация', 'outcome_2_description' => 'Готовая к любой проверке',
    );
}

function bis_normalize_hero_results($settings) {
    $defaults = bis_hero_results_defaults();
    if (!is_array($settings)) {
        return $defaults;
    }
    foreach ($defaults as $key => $default) {
        if (!isset($settings[$key]) || !is_string($settings[$key])) {
            continue;
        }
        $defaults[$key] = $key === 'image' ? esc_url_raw($settings[$key]) : sanitize_text_field($settings[$key]);
    }
    return $defaults;
}

function bis_get_hero_results() {
    return bis_normalize_hero_results(get_option('bis_hero_results_settings', array()));
}

// The results slide is displayed ahead of the existing, independently editable slides.
function bis_get_homepage_hero_slides() {
    $slides = bis_get_hero_slides();
    if (!get_option('bis_hero_show_results', true)) {
        return $slides;
    }

    if (!$slides) {
        $slides[] = bis_hero_default_slide();
    }
    $settings = bis_get_hero_results();
    $results = array_merge(bis_hero_default_slide(), array(
        'image' => $settings['image'],
        'title' => $settings['title'],
        'text' => $settings['text'],
        'button' => '',
        'results' => true,
        'results_data' => $settings,
    ));
    array_unshift($slides, $results);
    return $slides;
}

function bis_hero_interval_seconds($value = null) {
    if ($value === null) $value = get_option('bis_hero_interval', 7);
    return max(3, min(60, (int) $value));
}
function bis_render_hero_admin_slide($slide, $index) {
    $slide = array_merge(bis_hero_default_slide(), $slide);
    ?>
    <li class="hero-slider-item">
        <span class="dashicons dashicons-move handle" aria-label="Перетащить слайд"></span>
        <div class="image-preview" style="background-image:url('<?php echo esc_url($slide['image']); ?>')"></div>
        <input type="hidden" data-hero-field="image" name="hero_slides[<?php echo (int) $index; ?>][image]" value="<?php echo esc_attr($slide['image']); ?>">
        <button type="button" class="button choose-hero-image">Выбрать фон</button>
        <?php foreach (array('title'=>'Заголовок','text'=>'Описание','button'=>'Текст кнопки','url'=>'Ссылка кнопки') as $field=>$label) : ?>
            <label><?php echo esc_html($label); ?>
            <?php if ($field === 'text') : ?>
                <textarea data-hero-field="text" name="hero_slides[<?php echo (int) $index; ?>][text]" rows="4"><?php echo esc_textarea($slide[$field]); ?></textarea>
            <?php else : ?>
                <input type="text" data-hero-field="<?php echo esc_attr($field); ?>" name="hero_slides[<?php echo (int) $index; ?>][<?php echo esc_attr($field); ?>]" value="<?php echo esc_attr($slide[$field]); ?>">
            <?php endif; ?>
            </label>
        <?php endforeach; ?>
        <?php foreach (array('new_tab'=>'Открывать ссылку в новой вкладке', 'hidden'=>'Скрыть слайд из показа') as $field=>$label) : ?>
            <label><input type="checkbox" data-hero-field="<?php echo esc_attr($field); ?>" name="hero_slides[<?php echo (int) $index; ?>][<?php echo esc_attr($field); ?>]" value="1" <?php checked($slide[$field]); ?>> <?php echo esc_html($label); ?></label>
        <?php endforeach; ?>
        <p class="description">Пустая ссылка открывает расчёт сметы. Порядок меняется перетаскиванием. До 12 слайдов.</p>
        <button type="button" class="button remove-image">Удалить слайд</button>
    </li>
    <?php
}

function bis_render_hero_results_admin_fields() {
    $settings = bis_get_hero_results();
    $groups = array(
        'Заголовок и описание' => array('title' => 'Заголовок', 'text' => 'Подзаголовок'),
    );
    for ($index = 1; $index <= 4; $index++) {
        $groups['Показатель ' . $index] = array(
            "metric_{$index}_value" => 'Значение',
            "metric_{$index}_unit" => 'Единица измерения',
            "metric_{$index}_label" => 'Описание',
        );
    }
    $groups['Гарантийное удержание'] = array('guarantee_value' => 'Значение', 'guarantee_title' => 'Заголовок', 'guarantee_description' => 'Описание');
    for ($index = 1; $index <= 2; $index++) {
        $groups['Результат ' . $index] = array("outcome_{$index}_title" => 'Заголовок', "outcome_{$index}_description" => 'Описание');
    }
    ?>
    <fieldset class="hero-slider-item hero-results-settings">
        <legend><strong>Первый слайд — инфографика</strong></legend>
        <div class="hero-results-settings__background">
            <div class="image-preview" style="background-image:url('<?php echo esc_url($settings['image']); ?>')"></div>
            <input type="hidden" data-hero-field="image" name="hero_results[image]" value="<?php echo esc_attr($settings['image']); ?>">
            <button type="button" class="button choose-hero-image">Выбрать фон</button>
        </div>
        <div class="hero-results-settings__grid">
            <?php foreach ($groups as $heading => $fields) : ?>
                <fieldset>
                    <legend><?php echo esc_html($heading); ?></legend>
                    <?php foreach ($fields as $key => $label) : ?>
                        <label><?php echo esc_html($label); ?>
                            <?php if ($label === 'Описание') : ?>
                                <textarea name="hero_results[<?php echo esc_attr($key); ?>]" rows="3"><?php echo esc_textarea($settings[$key]); ?></textarea>
                            <?php else : ?>
                                <input type="text" name="hero_results[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($settings[$key]); ?>">
                            <?php endif; ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>
        </div>
    </fieldset>
    <?php
}
