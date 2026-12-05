<?php
/** Client-managed form and keyword settings. */
function bis_captcha_enabled() {
    return get_option('bis_captcha_enabled', '0') === '1';
}
function bis_render_captcha() {
    return bis_captcha_enabled() ? do_shortcode('[hcaptcha auto="true" force="true"]') : '';
}
function bis_split_keywords($value) {
    $parts = preg_split('/[,;\r\n]+/u', wp_strip_all_tags((string) $value));
    return array_values(array_unique(array_filter(array_map('trim', $parts))));
}
function bis_get_post_keywords($id) {
    $manual = bis_split_keywords(get_post_meta($id, 'bis_seo_keywords', true));
    if ($manual) return $manual;
    $tax = array('bis_service'=>'bis_service_tag', 'popular_page'=>'popular_tag', 'bis_project'=>'bis_project_service', 'bis_news'=>'bis_news_tag')[get_post_type($id)] ?? '';
    $terms = $tax ? get_the_terms($id, $tax) : false;
    return is_array($terms) ? array_values(array_unique(array_map(function($t) { return $t->name; }, $terms))) : array();
}
function bis_render_keywords($id) {
    $words = bis_get_post_keywords($id);
    if (!$words) return;
    echo '<section class="service-tags-section"><div class="service-tags mw-1400px" aria-label="Ключевые слова">';
    foreach ($words as $word) echo '<span class="service-tag">'.esc_html($word).'</span>';
    echo '</div></section>';
}
function bis_privacy_url() {
    $url = get_privacy_policy_url();
    return $url ?: home_url('/privacy-policy/');
}
function bis_render_form_consent() {
    echo '<div class="form-consent"><label class="form-consent__label"><input type="checkbox" name="privacy" value="1" required><span>Я даю согласие на обработку персональных данных и соглашаюсь с <a href="'.esc_url(bis_privacy_url()).'" target="_blank" rel="noopener">Политикой конфиденциальности сайта</a>.</span></label></div>';
}

function bis_client_general_settings() {
    register_setting('general', 'bis_home_keywords', array('sanitize_callback'=>'sanitize_textarea_field'));
    register_setting('general', 'bis_captcha_enabled', array('sanitize_callback'=>function($v) { return $v === '1' ? '1' : '0'; }));
    register_setting('general', 'bis_company_presentation_url', array('sanitize_callback' => 'esc_url_raw'));
    add_settings_field('bis_company_presentation_url', 'Презентация компании', function() {
        echo '<input type="url" id="bis_company_presentation_url" name="bis_company_presentation_url" class="regular-text" value="' . esc_attr(get_option('bis_company_presentation_url', '')) . '">';
        echo '<p class="description">Ссылка на файл для кнопки в подвале. Если поле пустое, кнопка открывает PDF-презентацию из темы сайта.</p>';
    }, 'general', 'default', array('label_for' => 'bis_company_presentation_url'));
    add_settings_field('bis_home_keywords', 'Ключевые слова главной БИС', function() {
        echo '<textarea class="large-text" rows="3" name="bis_home_keywords">'.esc_textarea(get_option('bis_home_keywords','')).'</textarea><p class="description">Только для meta keywords главной страницы. Разделяйте запятыми.</p>';
    }, 'general');
    add_settings_field('bis_captcha_enabled', 'Капча в формах БИС', function() {
        echo '<input type="hidden" name="bis_captcha_enabled" value="0"><label><input type="checkbox" name="bis_captcha_enabled" value="1" '.checked(bis_captcha_enabled(),true,false).'> Включить hCaptcha во всех формах</label><p class="description">Ключи hCaptcha сохраняются в прежних настройках. По умолчанию проверка отключена.</p>';
    }, 'general');
}
add_action('admin_init','bis_client_general_settings');
function bis_output_keywords_meta() {
    $words = is_front_page() ? bis_split_keywords(get_option('bis_home_keywords','')) : (is_singular() ? bis_get_post_keywords(get_queried_object_id()) : array());
    if ($words) echo '<meta name="keywords" content="'.esc_attr(implode(', ', $words)).'">' . "\n";
}
add_action('wp_head','bis_output_keywords_meta',2);
add_filter('the_generator','__return_empty_string');
function bis_remove_generator() { remove_action('wp_head','wp_generator'); }
add_action('init','bis_remove_generator');
function bis_get_service_message($post_id = 0) {
    if (!$post_id) {
        $post_id = get_queried_object_id();
    }
    $post_id = (int) $post_id;
    if ($post_id <= 0) {
        return '';
    }

    // Each service owns its field; identical text on other pages is allowed.
    return trim((string) get_post_meta($post_id, 'bis_service_message', true));
}

function bis_service_message_box() {
    add_meta_box('bis_service_message', 'Выдвижное предложение', 'bis_service_message_fields', 'bis_service', 'normal', 'default');
}
add_action('add_meta_boxes', 'bis_service_message_box');

function bis_service_message_fields($post) {
    wp_nonce_field('bis_service_message', 'bis_service_message_nonce');
    $val = bis_get_service_message($post->ID);
    echo '<p>Пустое поле отключает окно. Показ запоминается на сессию отдельно для каждой услуги.</p><textarea class="widefat" rows="5" name="bis_service_message">' . esc_textarea($val) . '</textarea>';
}

function bis_save_service_message($id) {
    if (wp_is_post_revision($id) || wp_is_post_autosave($id) || !current_user_can('edit_post', $id) || !isset($_POST['bis_service_message_nonce']) || !wp_verify_nonce($_POST['bis_service_message_nonce'], 'bis_service_message')) {
        return;
    }
    // wp_update_post() for child services triggers save_post again with the parent's form data in $_POST.
    if (!isset($_POST['post_ID']) || (int) $_POST['post_ID'] !== (int) $id) {
        return;
    }

    $message = sanitize_textarea_field(wp_unslash($_POST['bis_service_message'] ?? ''));
    if ($message === '') {
        delete_post_meta($id, 'bis_service_message');
    } else {
        update_post_meta($id, 'bis_service_message', $message);
    }


}
add_action('save_post_bis_service', 'bis_save_service_message');

function bis_render_service_message($post_id = 0) {
    if (!$post_id) {
        if (!is_singular('bis_service')) {
            return;
        }
        $post_id = get_queried_object_id();
    }
    $post_id = (int) $post_id;
    if ($post_id <= 0 || get_post_type($post_id) !== 'bis_service') {
        return;
    }

    $message = bis_get_service_message($post_id);
    if ($message === '') {
        return;
    }

    $theme_uri = function_exists('get_template_directory_uri') ? get_template_directory_uri() : '';
    $tg_url    = 'https://t.me/+79264380770';
    $max_url   = 'https://max.ru/u/f9LHodD0cOIYdHZd-s9_nqTN9t76kGjdQxmIoxXSFGhqRnW3d4TLAMEFfVs';

    echo '<aside class="bis-service-message" data-service-message="' . esc_attr($post_id) . '" hidden aria-label="Предложение по услуге">';
    echo '<button type="button" data-service-message-close aria-label="Закрыть предложение">×</button>';
    echo '<p>' . nl2br(esc_html($message)) . '</p>';
    echo '<div class="bis-service-message__actions">';
    echo '<button class="btn btn-primary callback-btn" type="button">Оставить заявку</button>';
    echo '<a class="bis-service-message__social bis-service-message__social--telegram" href="' . esc_url($tg_url) . '" target="_blank" rel="noopener noreferrer" aria-label="Telegram">';
    echo '<img src="' . esc_url($theme_uri . '/assets/img/telegram-white-32x32.png') . '" alt="Telegram" width="22" height="22" loading="lazy">';
    echo '</a>';
    echo '<a class="bis-service-message__social bis-service-message__social--max" href="' . esc_url($max_url) . '" target="_blank" rel="noopener noreferrer" aria-label="Max">';
    echo '<img src="' . esc_url($theme_uri . '/assets/img/MAX-white-32x32.png') . '" alt="Max" width="22" height="22" loading="lazy">';
    echo '</a>';
    echo '</div>';
    echo '</aside>';
}
