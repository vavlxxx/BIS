<?php

function bis_register_news_cpt() {
    $labels = array(
        'name'                     => 'Медиа',
        'singular_name'            => 'Запись медиа',
        'add_new'                  => 'Добавить запись',
        'add_new_item'             => 'Добавить новую запись',
        'edit_item'                => 'Редактировать запись',
        'new_item'                 => 'Новая запись',
        'view_item'                => 'Просмотр записи',
        'search_items'             => 'Поиск записей',
        'not_found'                => 'Записи не найдены',
        'not_found_in_trash'       => 'В корзине нет записей',
        'all_items'                => 'Все записи',
        'archives'                 => 'Медиа компании',
        'attributes'               => 'Атрибуты записи',
        'insert_into_item'         => 'Вставить в запись',
        'uploaded_to_this_item'    => 'Загружено для этой записи',
        'menu_name'                => 'Медиа',
        'filter_items_list'        => 'Фильтровать записи',
        'items_list_navigation'    => 'Навигация по записям',
        'items_list'               => 'Список записей',
        'name_admin_bar'           => 'Запись медиа',
    );

    register_post_type('bis_news', array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => 'media',
        'rewrite'            => array('slug' => 'media/%bis_news_category%', 'with_front' => false),
        'menu_icon'          => 'dashicons-media-document',
        'show_in_rest'       => true, // Enables the block editor
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
    ));
}
add_action('init', 'bis_register_news_cpt');

function bis_news_permalink($post_link, $id = 0) {
    $post = get_post($id);
    if (is_object($post) && $post->post_type == 'bis_news') {
        $terms = wp_get_object_terms($post->ID, 'bis_news_category');
        if ($terms && !is_wp_error($terms)) {
            return str_replace('%bis_news_category%', $terms[0]->slug, $post_link);
        } else {
            return str_replace('%bis_news_category%', 'all', $post_link);
        }
    }
    return $post_link;
}
add_filter('post_type_link', 'bis_news_permalink', 1, 3);

function bis_register_news_taxonomies() {
    $category_labels = array(
        'name'              => 'Рубрики',
        'singular_name'     => 'Рубрика',
        'search_items'      => 'Поиск рубрик',
        'all_items'         => 'Все рубрики',
        'parent_item'       => 'Родительская рубрика',
        'parent_item_colon' => 'Родительская рубрика:',
        'edit_item'         => 'Редактировать рубрику',
        'update_item'       => 'Обновить рубрику',
        'add_new_item'      => 'Добавить рубрику',
        'new_item_name'     => 'Новая рубрика',
        'menu_name'         => 'Рубрики',
    );

    register_taxonomy('bis_news_category', array('bis_news'), array(
        'hierarchical'      => true,
        'labels'            => $category_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'media', 'with_front' => false),
    ));

    $tag_labels = array(
        'name'                       => 'Метки',
        'singular_name'              => 'Метка',
        'search_items'               => 'Поиск меток',
        'popular_items'              => 'Часто используемые',
        'all_items'                  => 'Все метки',
        'edit_item'                  => 'Редактировать метку',
        'update_item'                => 'Обновить метку',
        'add_new_item'               => 'Добавить метку',
        'new_item_name'              => 'Новая метка',
        'separate_items_with_commas' => 'Разделяйте метки запятыми',
        'add_or_remove_items'        => 'Добавить или удалить метки',
        'choose_from_most_used'      => 'Выбрать из часто используемых',
        'not_found'                  => 'Метки не найдены',
        'menu_name'                  => 'Метки',
    );

    register_taxonomy('bis_news_tag', array('bis_news'), array(
        'hierarchical'      => false,
        'labels'            => $tag_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'media-tag'),
    ));
}
add_action('init', 'bis_register_news_taxonomies');

function bis_flush_news_media_rewrites() {
    $target_version = '20260629-news-media-taxonomies';
    if (get_option('bis_news_media_rewrite_version') === $target_version) {
        return;
    }

    flush_rewrite_rules(false);
    update_option('bis_news_media_rewrite_version', $target_version, false);
}
add_action('init', 'bis_flush_news_media_rewrites', 100);

/**
 * Registers projects custom post type to manage portfolio objects.
 */
function bis_register_projects_cpt() {
    $labels = array(
        'name'               => 'Проекты',
        'singular_name'      => 'Проект',
        'add_new'            => 'Добавить проект',
        'add_new_item'       => 'Добавить новый проект',
        'edit_item'          => 'Редактировать проект',
        'new_item'           => 'Новый проект',
        'view_item'          => 'Просмотр проекта',
        'search_items'       => 'Искать проекты',
        'not_found'          => 'Проекты не найдены',
        'not_found_in_trash' => 'В корзине нет проектов',
        'all_items'          => 'Все проекты',
        'menu_name'          => 'Проекты',
        'name_admin_bar'     => 'Проект',
    );

    register_post_type('bis_project', array(
        'labels'        => $labels,
        'public'        => true,
        'has_archive'   => false,
        'rewrite'       => array('slug' => 'projects', 'with_front' => false),
        'menu_icon'     => 'dashicons-portfolio',
        'show_in_rest'  => true,
        'supports'      => array('title'),
    ));
}
add_action('init', 'bis_register_projects_cpt');

function bis_get_latin_slug_post_types() {
    return array('bis_news', 'bis_project', 'bis_service');
}

function bis_should_force_latin_slug($post_type) {
    return in_array($post_type, bis_get_latin_slug_post_types(), true);
}

function bis_transliterate_to_latin_slug($value) {
    $value = html_entity_decode(wp_strip_all_tags((string) $value), ENT_QUOTES, 'UTF-8');

    if ($value === '') {
        return '';
    }

    $map = array(
        'А' => 'A',   'Б' => 'B',   'В' => 'V',   'Г' => 'G',   'Д' => 'D',
        'Е' => 'E',   'Ё' => 'Yo',  'Ж' => 'Zh',  'З' => 'Z',   'И' => 'I',
        'Й' => 'Y',   'К' => 'K',   'Л' => 'L',   'М' => 'M',   'Н' => 'N',
        'О' => 'O',   'П' => 'P',   'Р' => 'R',   'С' => 'S',   'Т' => 'T',
        'У' => 'U',   'Ф' => 'F',   'Х' => 'Kh',  'Ц' => 'Ts',  'Ч' => 'Ch',
        'Ш' => 'Sh',  'Щ' => 'Shch','Ъ' => '',    'Ы' => 'Y',   'Ь' => '',
        'Э' => 'E',   'Ю' => 'Yu',  'Я' => 'Ya',
        'а' => 'a',   'б' => 'b',   'в' => 'v',   'г' => 'g',   'д' => 'd',
        'е' => 'e',   'ё' => 'yo',  'ж' => 'zh',  'з' => 'z',   'и' => 'i',
        'й' => 'y',   'к' => 'k',   'л' => 'l',   'м' => 'm',   'н' => 'n',
        'о' => 'o',   'п' => 'p',   'р' => 'r',   'с' => 's',   'т' => 't',
        'у' => 'u',   'ф' => 'f',   'х' => 'kh',  'ц' => 'ts',  'ч' => 'ch',
        'ш' => 'sh',  'щ' => 'shch','ъ' => '',    'ы' => 'y',   'ь' => '',
        'э' => 'e',   'ю' => 'yu',  'я' => 'ya',
    );

    $value = strtr($value, $map);
    $value = remove_accents($value);

    if (function_exists('iconv')) {
        $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        if ($transliterated !== false) {
            $value = $transliterated;
        }
    }

    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    $value = trim((string) $value, '-');

    return sanitize_title($value);
}

function bis_build_forced_latin_slug($post_type, $title, $post_id = 0, $post_status = 'publish', $post_parent = 0) {
    $base_slug = bis_transliterate_to_latin_slug($title);

    if ($base_slug === '') {
        $fallback_map = array(
            'bis_news' => 'news-item',
            'bis_project' => 'project',
            'bis_service' => 'service',
        );
        $base_slug = isset($fallback_map[$post_type]) ? $fallback_map[$post_type] : 'entry';
    }

    return wp_unique_post_slug($base_slug, $post_id, $post_status, $post_type, $post_parent);
}

function bis_force_latin_slug_on_save($data, $postarr) {
    if (empty($data['post_type']) || !bis_should_force_latin_slug($data['post_type'])) {
        return $data;
    }

    if (in_array($data['post_status'], array('auto-draft', 'trash'), true)) {
        return $data;
    }

    $post_id = !empty($postarr['ID']) ? (int) $postarr['ID'] : 0;
    $post_parent = isset($data['post_parent']) ? (int) $data['post_parent'] : 0;

    // WordPress passes the requested (or previously saved) slug in $postarr.
    // Only derive the slug from the title when an address has not been supplied yet.
    $slug = trim((string) ($postarr['post_name'] ?? ($post_id ? ($data['post_name'] ?? '') : '')));
    $title = trim((string) ($data['post_title'] ?? ''));
    if ($slug === '' && $title === '') {
        return $data;
    }

    if (preg_match('/^[a-z0-9_-]+$/iD', $slug)) {
        $data['post_name'] = wp_unique_post_slug(sanitize_title($slug), $post_id, $data['post_status'], $data['post_type'], $post_parent);
    } else {
        $data['post_name'] = bis_build_forced_latin_slug(
            $data['post_type'],
            $slug !== '' ? rawurldecode($slug) : $title,
            $post_id,
            $data['post_status'],
            $post_parent
        );
    }

    return $data;
}
add_filter('wp_insert_post_data', 'bis_force_latin_slug_on_save', 20, 2);

function bis_get_latin_slug_taxonomies() {
    return array('bis_service_category', 'bis_service_tag', 'bis_news_tag', 'bis_news_category', 'bis_project_type', 'bis_project_service', 'category', 'post_tag');
}

function bis_should_force_latin_term_slug($taxonomy) {
    return in_array($taxonomy, bis_get_latin_slug_taxonomies(), true);
}

function bis_force_latin_term_slug_on_save($data, $taxonomy, $args) {
    if (!bis_should_force_latin_term_slug($taxonomy)) {
        return $data;
    }

    $slug_base = !empty($args['slug']) ? $args['slug'] : $data['name'];
    $new_slug = bis_transliterate_to_latin_slug($slug_base);
    
    if ($new_slug !== '') {
        $data['slug'] = $new_slug;
    }

    return $data;
}
add_filter('wp_insert_term_data', 'bis_force_latin_term_slug_on_save', 20, 3);

function bis_force_latin_term_slug_on_update($data, $term_id, $taxonomy, $args) {
    if (!bis_should_force_latin_term_slug($taxonomy)) {
        return $data;
    }

    $slug_base = !empty($args['slug']) ? $args['slug'] : $data['name'];
    $new_slug = bis_transliterate_to_latin_slug($slug_base);
    
    if ($new_slug !== '') {
        $data['slug'] = $new_slug;
    }

    return $data;
}
add_filter('wp_update_term_data', 'bis_force_latin_term_slug_on_update', 20, 4);

function bis_migrate_existing_latin_slugs() {
    $current_version = (int) get_option('bis_slug_migration_version', 0);
    $target_version = 2;

    if ($current_version >= $target_version) {
        return;
    }

    $post_ids = get_posts(array(
        'post_type'      => bis_get_latin_slug_post_types(),
        'post_status'    => array('publish', 'future', 'draft', 'pending', 'private'),
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'orderby'        => 'ID',
        'order'          => 'ASC',
    ));

    if (!empty($post_ids)) {
        foreach ($post_ids as $post_id) {
            $post = get_post($post_id);
            if (!($post instanceof WP_Post) || !bis_should_force_latin_slug($post->post_type)) {
                continue;
            }

            if (preg_match('/^[a-z0-9_-]+$/D', $post->post_name)) {
                continue;
            }

            $new_slug = bis_build_forced_latin_slug(
                $post->post_type,
                $post->post_name !== '' ? rawurldecode($post->post_name) : $post->post_title,
                $post->ID,
                $post->post_status,
                $post->post_parent
            );

            if ($new_slug === '' || $new_slug === $post->post_name) {
                continue;
            }

            wp_update_post(array(
                'ID' => $post->ID,
                'post_name' => $new_slug,
            ));
        }
    }

    update_option('bis_slug_migration_version', $target_version, false);
    flush_rewrite_rules(false);
}
add_action('init', 'bis_migrate_existing_latin_slugs', 99);

function bis_register_news_meta() {
    register_post_meta('bis_news', 'bis_news_image', array(
        'single'            => true,
        'type'              => 'string',
        'show_in_rest'      => true,
        'sanitize_callback' => 'esc_url_raw',
        'auth_callback'     => function () {
            return current_user_can('edit_posts');
        },
    ));
}
add_action('init', 'bis_register_news_meta');

function bis_register_seo_meta() {
    foreach (array('bis_project', 'bis_service', 'bis_news', 'page', 'popular_page') as $post_type) {
        register_post_meta($post_type, 'bis_seo_title', array(
            'single'            => true,
            'type'              => 'string',
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback'     => function () {
                return current_user_can('edit_posts');
            },
        ));

        register_post_meta($post_type, 'bis_seo_keywords', array('single'=>true, 'type'=>'string', 'show_in_rest'=>true, 'sanitize_callback'=>'sanitize_textarea_field', 'auth_callback'=>function() { return current_user_can('edit_posts'); }));
        register_post_meta($post_type, 'bis_seo_description', array(
            'single'            => true,
            'type'              => 'string',
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_textarea_field',
            'auth_callback'     => function () {
                return current_user_can('edit_posts');
            },
        ));
    }
}
add_action('init', 'bis_register_seo_meta');

function bis_register_project_taxonomies() {
    $type_labels = array(
        'name'              => 'Типы проектов',
        'singular_name'     => 'Тип проекта',
        'search_items'      => 'Искать типы проектов',
        'all_items'         => 'Все типы проектов',
        'edit_item'         => 'Редактировать тип проекта',
        'update_item'       => 'Обновить тип проекта',
        'add_new_item'      => 'Добавить тип проекта',
        'new_item_name'     => 'Новый тип проекта',
        'menu_name'         => 'Типы проектов',
    );

    register_taxonomy('bis_project_type', array('bis_project'), array(
        'hierarchical'      => true,
        'labels'            => $type_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'project-type'),
    ));

    $service_labels = array(
        'name'              => 'Услуги проекта',
        'singular_name'     => 'Услуга проекта',
        'search_items'      => 'Искать услуги проекта',
        'all_items'         => 'Все услуги проекта',
        'edit_item'         => 'Редактировать услугу проекта',
        'update_item'       => 'Обновить услугу проекта',
        'add_new_item'      => 'Добавить услугу проекта',
        'new_item_name'     => 'Новая услуга проекта',
        'menu_name'         => 'Услуги проекта',
    );

    register_taxonomy('bis_project_service', array('bis_project'), array(
        'hierarchical'      => true,
        'labels'            => $service_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'project-service'),
    ));
}
add_action('init', 'bis_register_project_taxonomies');

function bis_normalize_project_type_label($value) {
    $value = trim(wp_strip_all_tags((string) $value));
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }

    return strtolower($value);
}

function bis_get_project_type_default_order_map() {
    return array(
        'промышленные'         => 10,
        'промышленные объекты' => 10,
        'promyshlennye'        => 10,
        'industrial'           => 10,
        'административные'     => 20,
        'administrativnye'     => 20,
        'administrative'       => 20,
        'жилые'        => 30,
        'zhilye'               => 30,
        'residential'          => 30,
    );
}

function bis_get_project_type_order_value($term) {
    if (!($term instanceof WP_Term)) {
        return 1000;
    }

    $custom_order = get_term_meta($term->term_id, 'bis_project_type_order', true);
    if ($custom_order !== '' && is_numeric($custom_order)) {
        return max(0, (int) $custom_order);
    }

    $fallback_map = bis_get_project_type_default_order_map();
    $candidates = array(
        bis_normalize_project_type_label($term->name),
        bis_normalize_project_type_label($term->slug),
        bis_normalize_project_type_label(sanitize_title($term->name)),
    );

    foreach ($candidates as $candidate) {
        if (isset($fallback_map[$candidate])) {
            return $fallback_map[$candidate];
        }
    }

    return 1000;
}

function bis_sort_project_type_terms($terms) {
    if (!is_array($terms) || empty($terms)) {
        return $terms;
    }

    usort($terms, function ($left, $right) {
        $left_order = bis_get_project_type_order_value($left);
        $right_order = bis_get_project_type_order_value($right);

        if ($left_order === $right_order) {
            return strcmp(
                bis_normalize_project_type_label($left->name),
                bis_normalize_project_type_label($right->name)
            );
        }

        return $left_order <=> $right_order;
    });

    return $terms;
}

function bis_get_project_type_sort_order_for_post($post_id) {
    $terms = get_the_terms($post_id, 'bis_project_type');
    if (!is_array($terms) || empty($terms) || is_wp_error($terms)) {
        return 1000;
    }

    $terms = bis_sort_project_type_terms($terms);
    $primary_term = reset($terms);

    return bis_get_project_type_order_value($primary_term);
}

function bis_sort_project_posts($posts) {
    if (!is_array($posts) || count($posts) < 2) {
        return $posts;
    }

    usort($posts, function ($left, $right) {
        $left_order = bis_get_project_type_sort_order_for_post($left->ID);
        $right_order = bis_get_project_type_sort_order_for_post($right->ID);

        if ($left_order !== $right_order) {
            return $left_order <=> $right_order;
        }

        $left_menu_order = (int) get_post_field('menu_order', $left->ID);
        $right_menu_order = (int) get_post_field('menu_order', $right->ID);
        if ($left_menu_order !== $right_menu_order) {
            return $left_menu_order <=> $right_menu_order;
        }

        return strcmp(
            bis_normalize_project_type_label(get_the_title($left->ID)),
            bis_normalize_project_type_label(get_the_title($right->ID))
        );
    });

    return $posts;
}

function bis_project_type_add_order_field() {
    ?>
    <div class="form-field term-order-wrap">
        <label for="bis-project-type-order">Порядок вывода</label>
        <input type="number" min="0" step="1" name="bis_project_type_order" id="bis-project-type-order" value="">
        <p>Меньшее значение выводится раньше. По умолчанию: промышленные → административные → жилые.</p>
    </div>
    <?php
}
add_action('bis_project_type_add_form_fields', 'bis_project_type_add_order_field');

function bis_project_type_edit_order_field($term) {
    $order = get_term_meta($term->term_id, 'bis_project_type_order', true);
    ?>
    <tr class="form-field term-order-wrap">
        <th scope="row"><label for="bis-project-type-order">Порядок вывода</label></th>
        <td>
            <input type="number" min="0" step="1" name="bis_project_type_order" id="bis-project-type-order" value="<?php echo esc_attr($order); ?>">
            <p class="description">Меньшее значение выводится раньше. Если поле пустое, используется базовый порядок типов.</p>
        </td>
    </tr>
    <?php
}
add_action('bis_project_type_edit_form_fields', 'bis_project_type_edit_order_field');

function bis_save_project_type_order($term_id) {
    if (!current_user_can('manage_categories')) {
        return;
    }

    if (!isset($_POST['bis_project_type_order'])) {
        return;
    }

    $order = sanitize_text_field(wp_unslash($_POST['bis_project_type_order']));

    if ($order === '') {
        delete_term_meta($term_id, 'bis_project_type_order');
        return;
    }

    update_term_meta($term_id, 'bis_project_type_order', max(0, (int) $order));
}
add_action('created_bis_project_type', 'bis_save_project_type_order');
add_action('edited_bis_project_type', 'bis_save_project_type_order');

function bis_project_type_columns($columns) {
    $columns['bis_project_type_order'] = 'Порядок';
    return $columns;
}
add_filter('manage_edit-bis_project_type_columns', 'bis_project_type_columns');

function bis_project_type_custom_column($content, $column_name, $term_id) {
    if ('bis_project_type_order' !== $column_name) {
        return $content;
    }

    $term = get_term($term_id, 'bis_project_type');
    if (!($term instanceof WP_Term)) {
        return '';
    }

    return (string) bis_get_project_type_order_value($term);
}
add_filter('manage_bis_project_type_custom_column', 'bis_project_type_custom_column', 10, 3);


function bis_projects_filter_request($query_vars) {
    if (isset($query_vars['pagename']) && 'projects' === $query_vars['pagename']) {
        if (isset($query_vars['year'])) {
            $query_vars['project_year'] = $query_vars['year'];
            unset($query_vars['year']);
        }
        if (isset($query_vars['area'])) {
            $query_vars['project_area'] = $query_vars['area'];
            unset($query_vars['area']);
        }
    }

    return $query_vars;
}
add_filter('request', 'bis_projects_filter_request');

function bis_register_services_cpt() {
    $labels = array(
        'name'               => 'Услуги',
        'singular_name'      => 'Услуга',
        'menu_name'          => 'Услуги',
        'name_admin_bar'     => 'Услуга',
        'add_new'            => 'Добавить',
        'add_new_item'       => 'Добавить услугу',
        'edit_item'          => 'Редактировать',
        'new_item'           => 'Новая услуга',
        'view_item'          => 'Просмотр',
        'search_items'       => 'Искать услуги',
        'not_found'          => 'Не найдено',
        'not_found_in_trash' => 'В корзине нет услуг',
        'all_items'          => 'Все услуги',
    );

    register_post_type('bis_service', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'hierarchical' => true,
        'rewrite'      => array('slug' => 'services', 'with_front' => false, 'hierarchical' => true),
        'menu_icon'    => 'dashicons-admin-tools',
        'show_in_rest' => true,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields'),
    ));
}
add_action('init', 'bis_register_services_cpt');

function bis_flush_service_hierarchy_rewrites() {
    $target_version = '20260615-service-hierarchy';
    if (get_option('bis_service_rewrite_version') === $target_version) {
        return;
    }

    flush_rewrite_rules(false);
    update_option('bis_service_rewrite_version', $target_version, false);
}
add_action('init', 'bis_flush_service_hierarchy_rewrites', 100);

function bis_register_service_taxonomies() {
    $category_labels = array(
        'name'                       => 'Рубрики',
        'singular_name'              => 'Рубрика',
        'search_items'               => 'Искать рубрики',
        'popular_items'              => 'Популярные рубрики',
        'all_items'                  => 'Все рубрики',
        'edit_item'                  => 'Редактировать рубрику',
        'update_item'                => 'Обновить рубрику',
        'add_new_item'               => 'Добавить рубрику',
        'new_item_name'              => 'Новая рубрика',
        'separate_items_with_commas' => 'Разделяйте рубрики запятыми',
        'add_or_remove_items'        => 'Добавить или удалить рубрики',
        'choose_from_most_used'      => 'Выбрать из часто используемых',
        'not_found'                  => 'Рубрики не найдены',
        'menu_name'                  => 'Рубрики',
    );

    register_taxonomy('bis_service_category', array('bis_service'), array(
        'hierarchical'      => true,
        'labels'            => $category_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'service-category', 'hierarchical' => true),
    ));

    $labels = array(
        'name'                       => 'Теги услуг',
        'singular_name'              => 'Тег услуги',
        'search_items'               => 'Искать теги услуг',
        'popular_items'              => 'Популярные теги услуг',
        'all_items'                  => 'Все теги услуг',
        'edit_item'                  => 'Редактировать тег услуги',
        'update_item'                => 'Обновить тег услуги',
        'add_new_item'               => 'Добавить тег услуги',
        'new_item_name'              => 'Новый тег услуги',
        'separate_items_with_commas' => 'Разделяйте теги запятыми',
        'add_or_remove_items'        => 'Добавить или удалить теги',
        'choose_from_most_used'      => 'Выбрать из часто используемых',
        'not_found'                  => 'Теги не найдены',
        'menu_name'                  => 'Теги услуг',
    );

    register_taxonomy('bis_service_tag', array('bis_service'), array(
        'hierarchical'      => false,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'service-tag'),
    ));
}
add_action('init', 'bis_register_service_taxonomies');

function bis_register_equipment_cpt() {
    $labels = array(
        'name'               => 'Оборудование',
        'singular_name'      => 'Оборудование',
        'menu_name'          => 'Оборудование',
        'name_admin_bar'     => 'Оборудование',
        'add_new'            => 'Добавить',
        'add_new_item'       => 'Добавить оборудование',
        'edit_item'          => 'Редактировать',
        'new_item'           => 'Новое оборудование',
        'view_item'          => 'Просмотр',
        'search_items'       => 'Искать оборудование',
        'not_found'          => 'Не найдено',
        'not_found_in_trash' => 'В корзине нет оборудования',
        'all_items'          => 'Все оборудование',
    );

    register_post_type('bis_equipment', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => false,
        'menu_icon'    => 'dashicons-hammer',
        'show_in_rest' => true,
        'supports'     => array('title', 'thumbnail', 'page-attributes'),
    ));
}
add_action('init', 'bis_register_equipment_cpt');

function bis_disable_project_block_editor($use_block_editor, $post_type) {
    if ('bis_project' === $post_type) {
        return false;
    }

    return $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'bis_disable_project_block_editor', 10, 2);

/**
 * Meta box with project details (address, area, year, featured flag, image).
 */
function bis_add_project_meta_boxes() {
    add_meta_box(
        'bis_project_details',
        'Детали проекта',
        'bis_project_details_metabox',
        'bis_project',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bis_add_project_meta_boxes');

function bis_add_page_banner_meta_boxes() {
    add_meta_box(
        'bis_page_banner',
        'Баннер страницы',
        'bis_page_banner_metabox',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bis_add_page_banner_meta_boxes');

function bis_add_service_meta_boxes() {
    add_meta_box(
        'bis_service_details',
        'Карточка услуги',
        'bis_service_details_metabox',
        'bis_service',
        'normal',
        'high'
    );
    add_meta_box(
        'bis_service_children_order',
        'Порядок дочерних услуг',
        'bis_service_children_order_metabox',
        'bis_service',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bis_add_service_meta_boxes');

function bis_add_seo_meta_boxes() {
    foreach (array('bis_project', 'bis_service', 'bis_news', 'page', 'popular_page') as $post_type) {
        add_meta_box(
            'bis_seo_meta',
            'SEO-метатеги',
            'bis_seo_metabox',
            $post_type,
            'normal',
            'high'
        );
    }
}
add_action('add_meta_boxes', 'bis_add_seo_meta_boxes');

function bis_add_equipment_meta_boxes() {
    add_meta_box(
        'bis_equipment_details',
        'Карточка оборудования',
        'bis_equipment_details_metabox',
        'bis_equipment',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bis_add_equipment_meta_boxes');

function bis_add_gratitude_meta_boxes() {
    add_meta_box(
        'bis_gratitude_image',
        'Изображение благодарности',
        'bis_gratitude_image_metabox',
        'bis_gratitude',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bis_add_gratitude_meta_boxes');

function bis_page_banner_metabox($post) {
    wp_nonce_field('bis_page_banner_nonce', 'bis_page_banner_nonce_field');

    $banner_title = get_post_meta($post->ID, 'bis_page_banner_title', true);
    $banner_subtitle = get_post_meta($post->ID, 'bis_page_banner_subtitle', true);
    $banner_image = get_post_meta($post->ID, 'bis_page_banner_image', true);
    $thumbnail_url = get_the_post_thumbnail_url($post->ID, 'full');
    $banner_preview = $banner_image ? $banner_image : $thumbnail_url;
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Текст баннера</h3>
                <p>Задайте текст для баннера страницы. Фоновое изображение берется из «Изображения записи».</p>
            </div>
        </div>

        <div class="bis-project-media bis-project-media--banner">
            <div class="bis-project-media__preview <?php echo $banner_preview ? '' : 'is-empty'; ?>" data-image-preview="bis_page_banner_image" style="background-image: url('<?php echo esc_url($banner_preview); ?>');">
                <?php if (!$banner_preview) : ?>
                    <span class="bis-project-media__placeholder">Нет изображения</span>
                <?php endif; ?>
            </div>
            <div class="bis-project-media__controls">
                <label for="bis_page_banner_image">Изображение баннера</label>
                <input type="text" id="bis_page_banner_image" name="bis_page_banner_image" value="<?php echo esc_url($banner_image); ?>" placeholder="https://" data-image-input data-preview-target="bis_page_banner_image">
                <div class="bis-project-media__buttons">
                    <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_page_banner_image">Выбрать в медиабиблиотеке</button>
                    <button type="button" class="button bis-project-image-clear" data-target="bis_page_banner_image">Убрать фото</button>
                </div>
                <p class="bis-field__hint">Можно указать ссылку вручную или выбрать файл. Если поле пустое, будет использовано «Изображение записи».</p>
            </div>
        </div>

        <div class="bis-project-grid">
            <div class="bis-field">
                <label for="bis_page_banner_title">Заголовок баннера</label>
                <input type="text" id="bis_page_banner_title" name="bis_page_banner_title" value="<?php echo esc_attr($banner_title); ?>" placeholder="<?php echo esc_attr(get_the_title($post->ID)); ?>">
            </div>
            <div class="bis-field">
                <label for="bis_page_banner_subtitle">Подзаголовок</label>
                <textarea id="bis_page_banner_subtitle" name="bis_page_banner_subtitle" rows="3" placeholder="Введите подзаголовок"><?php echo esc_textarea($banner_subtitle); ?></textarea>
            </div>
        </div>
    </div>
    <?php
}

function bis_seo_metabox($post) {
    wp_nonce_field('bis_seo_nonce', 'bis_seo_nonce_field');

    $seo_title = get_post_meta($post->ID, 'bis_seo_title', true);
    $seo_description = get_post_meta($post->ID, 'bis_seo_description', true);
    $seo_keywords = get_post_meta($post->ID, 'bis_seo_keywords', true);
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>SEO-метатеги</h3>
                <p>Укажите значения для meta title и meta description. Если поля пустые, используются стандартные заголовок и описание.</p>
            </div>
        </div>

        <div class="bis-project-box-clean">
            <div class="bis-field">
                <label for="bis_seo_title">Meta «title»</label>
                <input type="text" id="bis_seo_title" name="bis_seo_title" value="<?php echo esc_attr($seo_title); ?>" placeholder="<?php echo esc_attr(get_the_title($post->ID)); ?>">
            </div>
            <div class="bis-field">
                <label for="bis_seo_description">Meta «description»</label>
                <textarea id="bis_seo_description" name="bis_seo_description" rows="3" placeholder="Описание для поисковых систем"><?php echo esc_textarea($seo_description); ?></textarea>
                <label for="bis_seo_keywords">Meta «keywords»</label><textarea id="bis_seo_keywords" name="bis_seo_keywords" rows="3" placeholder="Ключевые слова через запятую; если пусто — используются метки"><?php echo esc_textarea($seo_keywords); ?></textarea>
            </div>
        </div>
    </div>
    <?php
}

function bis_service_details_metabox($post) {
    wp_nonce_field('bis_service_details_nonce', 'bis_service_details_nonce_field');

    $description = get_post_meta($post->ID, 'bis_service_description', true);
    $image = get_post_meta($post->ID, 'bis_service_image', true);
    $thumbnail = get_the_post_thumbnail_url($post->ID, 'full');
    $preview = $image ? $image : $thumbnail;
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Карточка услуги</h3>
                <p>Настройте изображение и описание. Заголовок берется из названия записи.</p>
            </div>
        </div>

        <div class="bis-project-media bis-project-media--banner">
            <div class="bis-project-media__preview <?php echo $preview ? '' : 'is-empty'; ?>" data-image-preview="bis_service_image" style="background-image: url('<?php echo esc_url($preview); ?>');">
                <?php if (!$preview) : ?>
                    <span class="bis-project-media__placeholder">Нет изображения</span>
                <?php endif; ?>
            </div>
            <div class="bis-project-media__controls">
                <label for="bis_service_image">Изображение</label>
                <input type="text" id="bis_service_image" name="bis_service_image" value="<?php echo esc_url($image); ?>" placeholder="https://" data-image-input data-preview-target="bis_service_image">
                <div class="bis-project-media__buttons">
                    <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_service_image">Выбрать в медиабиблиотеке</button>
                    <button type="button" class="button bis-project-image-clear" data-target="bis_service_image">Убрать фото</button>
                </div>
                <p class="bis-field__hint">Можно указать ссылку вручную или выбрать файл. Если поле пустое, используется «Изображение записи».</p>
            </div>
        </div>

        <div class="bis-field">
            <label for="bis_service_description">Описание</label>
            <textarea id="bis_service_description" name="bis_service_description" rows="4" placeholder="Краткое описание услуги"><?php echo esc_textarea($description); ?></textarea>
        </div>
    </div>
    <?php
}

function bis_service_children_order_metabox($post) {
    wp_nonce_field('bis_service_children_nonce', 'bis_service_children_nonce_field');
    
    $children = bis_get_associated_services($post->ID);
    
    if (empty($children)) {
        echo '<p>У этой услуги нет дочерних услуг.</p>';
        return;
    }
    
    wp_enqueue_script('jquery-ui-sortable');
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Порядок дочерних услуг</h3>
                <p>Перетащите услуги мышкой, чтобы изменить порядок их отображения на сайте (например, в блоке «Комплексное обследование»).</p>
            </div>
        </div>
        <ul id="bis-service-children-sortable" style="margin: 0; padding: 0; list-style: none;">
            <?php foreach ($children as $child) : ?>
                <li style="margin-bottom: 8px; padding: 10px 15px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04); cursor: move; display: flex; align-items: center;">
                    <span class="dashicons dashicons-menu" style="margin-right: 10px; color: #8c8f94;"></span>
                    <strong><?php echo esc_html(get_the_title($child->ID)); ?></strong>
                    <input type="hidden" name="bis_service_children_order[]" value="<?php echo esc_attr($child->ID); ?>">
                </li>
            <?php endforeach; ?>
        </ul>
        <script>
        jQuery(document).ready(function($) {
            $('#bis-service-children-sortable').sortable({
                containment: 'parent',
                cursor: 'move',
                opacity: 0.8
            });
        });
        </script>
    </div>
    <?php
}

function bis_equipment_details_metabox($post) {
    wp_nonce_field('bis_equipment_details_nonce', 'bis_equipment_details_nonce_field');

    $description = get_post_meta($post->ID, 'bis_equipment_description', true);
    $image = get_post_meta($post->ID, 'bis_equipment_image', true);
    $thumbnail = get_the_post_thumbnail_url($post->ID, 'full');
    $preview = $image ? $image : $thumbnail;
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Карточка оборудования</h3>
                <p>Настройте изображение и описание. Заголовок берется из названия записи.</p>
            </div>
        </div>

        <div class="bis-project-media bis-project-media--banner">
            <div class="bis-project-media__preview <?php echo $preview ? '' : 'is-empty'; ?>" data-image-preview="bis_equipment_image" style="background-image: url('<?php echo esc_url($preview); ?>');">
                <?php if (!$preview) : ?>
                    <span class="bis-project-media__placeholder">Нет изображения</span>
                <?php endif; ?>
            </div>
            <div class="bis-project-media__controls">
                <label for="bis_equipment_image">Изображение</label>
                <input type="text" id="bis_equipment_image" name="bis_equipment_image" value="<?php echo esc_url($image); ?>" placeholder="https://" data-image-input data-preview-target="bis_equipment_image">
                <div class="bis-project-media__buttons">
                    <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_equipment_image">Выбрать в медиабиблиотеке</button>
                    <button type="button" class="button bis-project-image-clear" data-target="bis_equipment_image">Убрать фото</button>
                </div>
                <p class="bis-field__hint">Можно указать ссылку вручную или выбрать файл. Если поле пустое, используется «Изображение записи».</p>
            </div>
        </div>

        <div class="bis-field">
            <label for="bis_equipment_description">Описание</label>
            <textarea id="bis_equipment_description" name="bis_equipment_description" rows="4" placeholder="Краткое описание оборудования"><?php echo esc_textarea($description); ?></textarea>
        </div>
    </div>
    <?php
}

function bis_gratitude_image_metabox($post) {
    wp_nonce_field('bis_gratitude_image_nonce', 'bis_gratitude_image_nonce_field');

    $gratitude_image = get_post_meta($post->ID, 'bis_gratitude_image', true);
    $thumbnail_url = get_the_post_thumbnail_url($post->ID, 'full');
    $preview = $gratitude_image ? $gratitude_image : $thumbnail_url;
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Изображение благодарности</h3>
                <p>Можно указать ссылку или выбрать изображение из медиабиблиотеки.</p>
            </div>
        </div>

        <div class="bis-project-media bis-project-media--banner">
            <div class="bis-project-media__preview <?php echo $preview ? '' : 'is-empty'; ?>" data-image-preview="bis_gratitude_image" style="background-image: url('<?php echo esc_url($preview); ?>');">
                <?php if (!$preview) : ?>
                    <span class="bis-project-media__placeholder">Нет изображения</span>
                <?php endif; ?>
            </div>
            <div class="bis-project-media__controls">
                <label for="bis_gratitude_image">Изображение</label>
                <input type="text" id="bis_gratitude_image" name="bis_gratitude_image" value="<?php echo esc_url($gratitude_image); ?>" placeholder="https://" data-image-input data-preview-target="bis_gratitude_image">
                <div class="bis-project-media__buttons">
                    <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_gratitude_image">Выбрать в медиабиблиотеке</button>
                    <button type="button" class="button bis-project-image-clear" data-target="bis_gratitude_image">Убрать фото</button>
                </div>
                <p class="bis-field__hint">Если поле пустое, будет использовано «Изображение записи».</p>
            </div>
        </div>
    </div>
    <?php
}

function bis_project_details_metabox_legacy($post) {
    wp_nonce_field('bis_project_details_nonce', 'bis_project_details_nonce_field');

    $address   = get_post_meta($post->ID, 'bis_project_address', true);
    $area      = get_post_meta($post->ID, 'bis_project_area', true);
    $year      = get_post_meta($post->ID, 'bis_project_year', true);
    $is_key    = get_post_meta($post->ID, 'bis_project_is_featured', true);
    $image_url = get_post_meta($post->ID, 'bis_project_image', true);
    $banner_image = get_post_meta($post->ID, 'bis_project_banner_image', true);
    $banner_layers = get_post_meta($post->ID, 'bis_project_banner_layers', true);
    $gallery = get_post_meta($post->ID, 'bis_project_gallery', true);

    if (!is_array($banner_layers)) {
        $banner_layers = array();
    }

    if (!is_array($gallery)) {
        $gallery = array();
    }

    $thumbnail_url = get_the_post_thumbnail_url($post->ID, 'full');
    $banner_preview = $banner_image ? $banner_image : ($image_url ? $image_url : $thumbnail_url);
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Детали проекта</h3>
                <p>Заполните основные параметры и выберите фото. Эти данные попадут на главную и в модальное окно проектов.</p>
            </div>
            <div class="bis-project-box__status <?php echo $is_key ? 'is-featured' : ''; ?>" data-featured-badge>
                <?php echo $is_key ? 'Ключевой проект' : 'Обычный проект'; ?>
            </div>
        </div>

        <div class="bis-project-grid">
            <div class="bis-field">
                <label for="bis_project_address">Адрес / локация</label>
                <input type="text" id="bis_project_address" name="bis_project_address" value="<?php echo esc_attr($address); ?>" placeholder="Москва, Кутузовский проспект">
                <p class="bis-field__hint">Город, бизнес-центр или точная площадка.</p>
            </div>

            <div class="bis-field">
                <label for="bis_project_area">Площадь (м²)</label>
                <input type="text" id="bis_project_area" name="bis_project_area" value="<?php echo esc_attr($area); ?>" placeholder="45 000">
                <p class="bis-field__hint">Укажите цифрой, без м² — мы добавим автоматически.</p>
            </div>

            <div class="bis-field">
                <label for="bis_project_year">Год</label>
                <input type="text" id="bis_project_year" name="bis_project_year" value="<?php echo esc_attr($year); ?>" placeholder="2024">
                <p class="bis-field__hint">Год завершения или активной фазы.</p>
            </div>
        </div>

        <div class="bis-project-media">
            <div class="bis-project-media__preview" data-image-preview="bis_project_image" style="background-image: url('<?php echo esc_url($image_url); ?>');">
                <?php if (!$image_url) : ?>
                    <span class="bis-project-media__placeholder">Нет изображения</span>
                <?php endif; ?>
            </div>
            <div class="bis-project-media__controls">
                <label for="bis_project_image">Фото проекта</label>
                <input type="text" id="bis_project_image" name="bis_project_image" value="<?php echo esc_url($image_url); ?>" placeholder="https://" data-image-input data-preview-target="bis_project_image">
                <div class="bis-project-media__buttons">
                    <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_project_image" data-preview="project">Выбрать в медиабиблиотеке</button>
                    <button type="button" class="button bis-project-image-clear" data-target="bis_project_image" data-preview="project">Убрать фото</button>
                </div>
                <p class="bis-field__hint">Лучше использовать горизонтальные изображения 1200px+ для четкой обложки.</p>
            </div>
        </div>

        <div class="bis-project-section">
            <div class="bis-project-section__header">
                <h4>Страница проекта</h4>
                <p class="bis-field__hint">Задайте баннер и тексты, которые будут показаны на странице проекта. Перетаскивайте текст прямо в превью.</p>
            </div>

            <div class="bis-project-media bis-project-media--banner">
                <div class="bis-project-media__preview <?php echo $banner_preview ? '' : 'is-empty'; ?>" data-image-preview="bis_project_banner_image" style="background-image: url('<?php echo esc_url($banner_preview); ?>');">
                    <?php if (!$banner_preview) : ?>
                        <span class="bis-project-media__placeholder">Нет изображения</span>
                    <?php endif; ?>
                </div>
                <div class="bis-project-media__controls">
                    <label for="bis_project_banner_image">Баннер проекта</label>
                    <input type="text" id="bis_project_banner_image" name="bis_project_banner_image" value="<?php echo esc_url($banner_image); ?>" placeholder="https://" data-image-input data-preview-target="bis_project_banner_image">
                    <div class="bis-project-media__buttons">
                        <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_project_banner_image" data-preview="banner">Выбрать баннер</button>
                        <button type="button" class="button bis-project-image-clear" data-target="bis_project_banner_image" data-preview="banner">Убрать фото</button>
                    </div>
                    <p class="bis-field__hint">Если баннер не выбран, используется фото проекта или миниатюра записи.</p>
                </div>
            </div>

            <div class="bis-project-banner-builder">
                <div class="bis-project-banner-previews">
                    <div class="bis-banner-preview" data-banner-preview="desktop" style="background-image: url('<?php echo esc_url($banner_preview); ?>');">
                        <?php foreach ($banner_layers as $index => $layer) :
                            $text = isset($layer['text']) ? $layer['text'] : '';
                            $size = isset($layer['size']) ? $layer['size'] : 'md';
                            $align = isset($layer['align']) ? $layer['align'] : 'left';
                            $dx = isset($layer['desktop_x']) ? $layer['desktop_x'] : 50;
                            $dy = isset($layer['desktop_y']) ? $layer['desktop_y'] : 50;
                            $mx = isset($layer['mobile_x']) ? $layer['mobile_x'] : $dx;
                            $my = isset($layer['mobile_y']) ? $layer['mobile_y'] : $dy;
                            ?>
                            <div class="bis-banner-preview__layer is-<?php echo esc_attr($size); ?> is-align-<?php echo esc_attr($align); ?>" data-layer-index="<?php echo esc_attr($index); ?>" style="left: <?php echo esc_attr($dx); ?>%; top: <?php echo esc_attr($dy); ?>%;">
                                <?php echo esc_html($text); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="bis-banner-preview bis-banner-preview--mobile" data-banner-preview="mobile" style="background-image: url('<?php echo esc_url($banner_preview); ?>');">
                        <?php foreach ($banner_layers as $index => $layer) :
                            $text = isset($layer['text']) ? $layer['text'] : '';
                            $size = isset($layer['size']) ? $layer['size'] : 'md';
                            $align = isset($layer['align']) ? $layer['align'] : 'left';
                            $dx = isset($layer['desktop_x']) ? $layer['desktop_x'] : 50;
                            $dy = isset($layer['desktop_y']) ? $layer['desktop_y'] : 50;
                            $mx = isset($layer['mobile_x']) ? $layer['mobile_x'] : $dx;
                            $my = isset($layer['mobile_y']) ? $layer['mobile_y'] : $dy;
                            ?>
                            <div class="bis-banner-preview__layer is-<?php echo esc_attr($size); ?> is-align-<?php echo esc_attr($align); ?>" data-layer-index="<?php echo esc_attr($index); ?>" style="left: <?php echo esc_attr($mx); ?>%; top: <?php echo esc_attr($my); ?>%;">
                                <?php echo esc_html($text); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bis-project-banner-list">
                    <ul id="bis-project-banner-layers" class="bis-banner-layer-list">
                        <?php foreach ($banner_layers as $index => $layer) :
                            $text = isset($layer['text']) ? $layer['text'] : '';
                            $size = isset($layer['size']) ? $layer['size'] : 'md';
                            $align = isset($layer['align']) ? $layer['align'] : 'left';
                            $dx = isset($layer['desktop_x']) ? $layer['desktop_x'] : 50;
                            $dy = isset($layer['desktop_y']) ? $layer['desktop_y'] : 50;
                            $mx = isset($layer['mobile_x']) ? $layer['mobile_x'] : $dx;
                            $my = isset($layer['mobile_y']) ? $layer['mobile_y'] : $dy;
                            ?>
                            <li class="bis-banner-layer-item" data-index="<?php echo esc_attr($index); ?>">
                                <div class="bis-banner-layer-item__header">
                                    <span class="dashicons dashicons-move handle" aria-hidden="true"></span>
                                    <strong>Текст <?php echo esc_html($index + 1); ?></strong>
                                    <button type="button" class="button-link-delete bis-banner-layer-remove">Удалить</button>
                                </div>
                                <div class="bis-banner-layer-fields">
                                    <label>Текст</label>
                                    <textarea rows="2" data-field="text" name="bis_project_banner_layers[<?php echo esc_attr($index); ?>][text]" placeholder="Введите текст"><?php echo esc_textarea($text); ?></textarea>
                                    <div class="bis-banner-layer-row">
                                        <div class="bis-banner-layer-field">
                                            <label>Размер</label>
                                            <select data-field="size" name="bis_project_banner_layers[<?php echo esc_attr($index); ?>][size]">
                                                <option value="xl" <?php selected($size, 'xl'); ?>>XL</option>
                                                <option value="lg" <?php selected($size, 'lg'); ?>>L</option>
                                                <option value="md" <?php selected($size, 'md'); ?>>M</option>
                                                <option value="sm" <?php selected($size, 'sm'); ?>>S</option>
                                            </select>
                                        </div>
                                        <div class="bis-banner-layer-field">
                                            <label>Выравнивание</label>
                                            <select data-field="align" name="bis_project_banner_layers[<?php echo esc_attr($index); ?>][align]">
                                                <option value="left" <?php selected($align, 'left'); ?>>Слева</option>
                                                <option value="center" <?php selected($align, 'center'); ?>>По центру</option>
                                                <option value="right" <?php selected($align, 'right'); ?>>Справа</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="bis-banner-layer-row">
                                        <div class="bis-banner-layer-field">
                                            <label>Desktop X (%)</label>
                                            <input type="number" step="0.1" min="0" max="100" data-field="desktop_x" name="bis_project_banner_layers[<?php echo esc_attr($index); ?>][desktop_x]" value="<?php echo esc_attr($dx); ?>">
                                        </div>
                                        <div class="bis-banner-layer-field">
                                            <label>Desktop Y (%)</label>
                                            <input type="number" step="0.1" min="0" max="100" data-field="desktop_y" name="bis_project_banner_layers[<?php echo esc_attr($index); ?>][desktop_y]" value="<?php echo esc_attr($dy); ?>">
                                        </div>
                                        <div class="bis-banner-layer-field">
                                            <label>Mobile X (%)</label>
                                            <input type="number" step="0.1" min="0" max="100" data-field="mobile_x" name="bis_project_banner_layers[<?php echo esc_attr($index); ?>][mobile_x]" value="<?php echo esc_attr($mx); ?>">
                                        </div>
                                        <div class="bis-banner-layer-field">
                                            <label>Mobile Y (%)</label>
                                            <input type="number" step="0.1" min="0" max="100" data-field="mobile_y" name="bis_project_banner_layers[<?php echo esc_attr($index); ?>][mobile_y]" value="<?php echo esc_attr($my); ?>">
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="button" id="bis-add-banner-layer">Добавить текст</button>
                </div>
            </div>
        </div>

        <div class="bis-project-section">
            <div class="bis-project-section__header">
                <h4>Галерея проекта</h4>
                <p class="bis-field__hint">Фото для слайдера на странице проекта. Можно менять порядок перетаскиванием.</p>
            </div>
            <div class="bis-project-gallery-admin">
                <ul id="bis-project-gallery-list" class="bis-project-gallery-list">
                    <?php foreach ($gallery as $image) : ?>
                        <li class="bis-project-gallery-item">
                            <div class="bis-project-gallery-thumb" style="background-image: url('<?php echo esc_url($image); ?>');"></div>
                            <input type="hidden" name="bis_project_gallery[]" value="<?php echo esc_url($image); ?>">
                            <button type="button" class="button-link-delete bis-project-gallery-remove">Удалить</button>
                            <span class="dashicons dashicons-move handle" aria-hidden="true"></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="button" id="bis-project-gallery-add">Добавить фото</button>
            </div>
        </div>

        <script type="text/template" id="bis-project-banner-layer-template">
            <li class="bis-banner-layer-item" data-index="">
                <div class="bis-banner-layer-item__header">
                    <span class="dashicons dashicons-move handle" aria-hidden="true"></span>
                    <strong>Текст</strong>
                    <button type="button" class="button-link-delete bis-banner-layer-remove">Удалить</button>
                </div>
                <div class="bis-banner-layer-fields">
                    <label>Текст</label>
                    <textarea rows="2" data-field="text" placeholder="Введите текст"></textarea>
                    <div class="bis-banner-layer-row">
                        <div class="bis-banner-layer-field">
                            <label>Размер</label>
                            <select data-field="size">
                                <option value="xl">XL</option>
                                <option value="lg">L</option>
                                <option value="md" selected>M</option>
                                <option value="sm">S</option>
                            </select>
                        </div>
                        <div class="bis-banner-layer-field">
                            <label>Выравнивание</label>
                            <select data-field="align">
                                <option value="left" selected>Слева</option>
                                <option value="center">По центру</option>
                                <option value="right">Справа</option>
                            </select>
                        </div>
                    </div>
                    <div class="bis-banner-layer-row">
                        <div class="bis-banner-layer-field">
                            <label>Desktop X (%)</label>
                            <input type="number" step="0.1" min="0" max="100" data-field="desktop_x" value="20">
                        </div>
                        <div class="bis-banner-layer-field">
                            <label>Desktop Y (%)</label>
                            <input type="number" step="0.1" min="0" max="100" data-field="desktop_y" value="30">
                        </div>
                        <div class="bis-banner-layer-field">
                            <label>Mobile X (%)</label>
                            <input type="number" step="0.1" min="0" max="100" data-field="mobile_x" value="20">
                        </div>
                        <div class="bis-banner-layer-field">
                            <label>Mobile Y (%)</label>
                            <input type="number" step="0.1" min="0" max="100" data-field="mobile_y" value="30">
                        </div>
                    </div>
                </div>
            </li>
        </script>
        <script type="text/template" id="bis-project-gallery-item-template">
            <li class="bis-project-gallery-item">
                <div class="bis-project-gallery-thumb"></div>
                <input type="hidden" value="">
                <button type="button" class="button-link-delete bis-project-gallery-remove">Удалить</button>
                <span class="dashicons dashicons-move handle" aria-hidden="true"></span>
            </li>
        </script>

        <div class="bis-project-toggle">
            <label class="bis-switch">
                <input type="checkbox" name="bis_project_is_featured" value="1" <?php checked($is_key, '1'); ?> data-featured-toggle>
                <span class="bis-switch__slider"></span>
                <span class="bis-switch__label">Показать в блоке «Ключевые проекты»</span>
            </label>
            <p class="bis-field__hint">Ключевые проекты отображаются на главной в верхнем списке, остальные — в блоке «Все проекты».</p>
        </div>
    </div>
    <?php
}

function bis_project_details_metabox($post) {
    wp_nonce_field('bis_project_details_nonce', 'bis_project_details_nonce_field');

    $is_key = get_post_meta($post->ID, 'bis_project_is_featured', true);
    $preview_image = get_post_meta($post->ID, 'bis_project_preview_image', true);
    $banner_image = get_post_meta($post->ID, 'bis_project_banner_image', true);
    $banner_blocks = get_post_meta($post->ID, 'bis_project_banner_blocks', true);
    $project_description = get_post_meta($post->ID, 'bis_project_description', true);
    $gallery = get_post_meta($post->ID, 'bis_project_gallery', true);
    $map_coords = get_post_meta($post->ID, 'bis_project_map_coords', true);
    $address = get_post_meta($post->ID, 'bis_project_address', true);

    if (!is_array($banner_blocks)) {
        $banner_blocks = array();
    }

    if (!is_array($gallery)) {
        $gallery = array();
    }

    $default_blocks = array(
        'top_left' => array('label' => '', 'value' => ''),
        'bottom_left' => array('label' => '', 'value' => ''),
        'top_right' => array('label' => '', 'value' => ''),
        'bottom_right' => array('label' => '', 'value' => ''),
    );
    $banner_blocks = wp_parse_args($banner_blocks, $default_blocks);

    $legacy_image = get_post_meta($post->ID, 'bis_project_image', true);
    $thumbnail_url = get_the_post_thumbnail_url($post->ID, 'full');
    $preview_fallback = $preview_image ? $preview_image : ($legacy_image ? $legacy_image : ($banner_image ? $banner_image : $thumbnail_url));
    $banner_preview = $banner_image ? $banner_image : ($legacy_image ? $legacy_image : $thumbnail_url);
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Страница проекта</h3>
                <p>Настройте баннер и галерею проекта. Тексты блоков можно задавать вручную.</p>
            </div>
            <div class="bis-project-box__status <?php echo $is_key ? 'is-featured' : ''; ?>" data-featured-badge>
                <?php echo $is_key ? 'Ключевой проект' : 'Обычный проект'; ?>
            </div>
        </div>

        <div class="bis-project-media">
            <div class="bis-project-media__preview <?php echo $preview_fallback ? '' : 'is-empty'; ?>" data-image-preview="bis_project_preview_image" style="background-image: url('<?php echo esc_url($preview_fallback); ?>');">
                <?php if (!$preview_fallback) : ?>
                    <span class="bis-project-media__placeholder">Нет изображения</span>
                <?php endif; ?>
            </div>
            <div class="bis-project-media__controls">
                <label for="bis_project_preview_image">Превью проекта</label>
                <input type="text" id="bis_project_preview_image" name="bis_project_preview_image" value="<?php echo esc_url($preview_image); ?>" placeholder="https://" data-image-input data-preview-target="bis_project_preview_image">
                <div class="bis-project-media__buttons">
                    <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_project_preview_image" data-preview="preview">Выбрать в медиабиблиотеке</button>
                    <button type="button" class="button bis-project-image-clear" data-target="bis_project_preview_image" data-preview="preview">Убрать фото</button>
                </div>
                <p class="bis-field__hint">Используется в карточках проекта. Если не задано, берется старое превью, баннер или миниатюра записи.</p>
            </div>
        </div>

        <div class="bis-project-media">
            <div class="bis-project-media__preview <?php echo $banner_preview ? '' : 'is-empty'; ?>" data-image-preview="bis_project_banner_image" style="background-image: url('<?php echo esc_url($banner_preview); ?>');">
                <?php if (!$banner_preview) : ?>
                    <span class="bis-project-media__placeholder">Нет изображения</span>
                <?php endif; ?>
            </div>
            <div class="bis-project-media__controls">
                <label for="bis_project_banner_image">Главное изображение (баннер)</label>
                <input type="text" id="bis_project_banner_image" name="bis_project_banner_image" value="<?php echo esc_url($banner_image); ?>" placeholder="https://" data-image-input data-preview-target="bis_project_banner_image">
                <div class="bis-project-media__buttons">
                    <button type="button" class="button button-primary bis-project-image-upload" data-target="bis_project_banner_image" data-preview="banner">Выбрать в медиабиблиотеке</button>
                    <button type="button" class="button bis-project-image-clear" data-target="bis_project_banner_image" data-preview="banner">Убрать фото</button>
                </div>
                <p class="bis-field__hint">Изображение используется только в баннере страницы проекта.</p>
            </div>
        </div>

        <div class="bis-project-section">
            <div class="bis-project-section__header">
                <h4>Текст на баннере</h4>
                <p class="bis-field__hint">Заполните подписи и значения для четырех блоков. Если подпись и значение пустые — блок не отображается.</p>
            </div>

            <div class="bis-project-grid">
                <div class="bis-field">
                    <label for="bis_project_description">Описание проекта</label>
                    <textarea id="bis_project_description" name="bis_project_description" rows="4" placeholder="Краткое описание проекта для карточек и страницы"><?php echo esc_textarea($project_description); ?></textarea>
                    <p class="bis-field__hint">Краткий текст для карточек и страницы проекта. Если оставить пустым, блоки описания не отображаются.</p>
                </div>
            </div>

            <div class="bis-project-banner-blocks">
                <?php
                $positions = array(
                    'top_left' => 'Левый верхний блок',
                    'bottom_left' => 'Левый нижний блок',
                    'top_right' => 'Правый верхний блок',
                    'bottom_right' => 'Правый нижний блок',
                );
                foreach ($positions as $key => $label) :
                    $block = isset($banner_blocks[$key]) ? $banner_blocks[$key] : array('label' => '', 'value' => '');
                    $block_label = isset($block['label']) ? $block['label'] : '';
                    $block_value = isset($block['value']) ? $block['value'] : '';
                    ?>
                    <div class="bis-banner-block">
                        <h4><?php echo esc_html($label); ?></h4>
                        <div class="bis-field">
                            <label>Подпись</label>
                            <input type="text" name="bis_project_banner_blocks[<?php echo esc_attr($key); ?>][label]" value="<?php echo esc_attr($block_label); ?>" placeholder="Например: Год реализации">
                        </div>
                        <div class="bis-field">
                            <label>Значение</label>
                            <textarea rows="2" name="bis_project_banner_blocks[<?php echo esc_attr($key); ?>][value]" placeholder="Например: 2024"><?php echo esc_textarea($block_value); ?></textarea>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bis-project-section">
            <div class="bis-project-section__header">
                <h4>Галерея проекта</h4>
                <p class="bis-field__hint">Фото для слайдера на странице проекта. Можно менять порядок перетаскиванием.</p>
            </div>
            <div class="bis-project-gallery-admin">
                <ul id="bis-project-gallery-list" class="bis-project-gallery-list">
                    <?php foreach ($gallery as $image) : ?>
                        <li class="bis-project-gallery-item">
                            <div class="bis-project-gallery-thumb" style="background-image: url('<?php echo esc_url($image); ?>');"></div>
                            <input type="hidden" name="bis_project_gallery[]" value="<?php echo esc_url($image); ?>">
                            <button type="button" class="button-link-delete bis-project-gallery-remove">Удалить</button>
                            <span class="dashicons dashicons-move handle" aria-hidden="true"></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="bis-project-gallery-actions">
                    <button type="button" class="button" id="bis-project-gallery-add">Добавить фото</button>
                    <div class="bis-project-gallery-url">
                        <input type="text" id="bis-project-gallery-url" placeholder="https://">
                        <button type="button" class="button" id="bis-project-gallery-add-url">Добавить по ссылке</button>
                    </div>
                </div>
            </div>
        </div>

        <script type="text/template" id="bis-project-gallery-item-template">
            <li class="bis-project-gallery-item">
                <div class="bis-project-gallery-thumb"></div>
                <input type="hidden" value="">
                <button type="button" class="button-link-delete bis-project-gallery-remove">Удалить</button>
                <span class="dashicons dashicons-move handle" aria-hidden="true"></span>
            </li>
        </script>

        <div class="bis-project-section">
            <div class="bis-project-section__header">
                <h4>Геолокация объекта</h4>
                <p class="bis-field__hint">Укажите координаты для отображения объекта на карте.</p>
            </div>
            <div class="bis-project-grid">
                <div class="bis-field">
                    <label for="bis_project_map_coords">Координаты для карты (Яндекс.Карты)</label>
                    <input type="text" id="bis_project_map_coords" name="bis_project_map_coords" value="<?php echo esc_attr($map_coords); ?>" placeholder="Например: 55.7558, 37.6173">
                    <p class="bis-field__hint">Широта и долгота через запятую. Если поле пустое, объект не отобразится на карте.</p>
                </div>
                <div class="bis-field">
                    <label for="bis_project_address">Адрес / Локация (для балуна)</label>
                    <input type="text" id="bis_project_address" name="bis_project_address" value="<?php echo esc_attr($address); ?>" placeholder="Например: БЦ Высоцкий, Екатеринбург">
                    <p class="bis-field__hint">Краткое текстовое описание места.</p>
                </div>
            </div>
        </div>

        <div class="bis-project-toggle">
            <label class="bis-switch">
                <input type="checkbox" name="bis_project_is_featured" value="1" <?php checked($is_key, '1'); ?> data-featured-toggle>
                <span class="bis-switch__slider"></span>
                <span class="bis-switch__label">Показать в блоке <Ключевые проекты></span>
            </label>
            <p class="bis-field__hint">Ключевые проекты отображаются на главной в верхнем списке, остальные - в блоке <Все проекты>.</p>
        </div>
    </div>
    <?php
}

function bis_save_project_details($post_id) {
    if (!isset($_POST['bis_project_details_nonce_field']) || !wp_verify_nonce($_POST['bis_project_details_nonce_field'], 'bis_project_details_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || 'bis_project' !== $_POST['post_type'] || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $preview_image = isset($_POST['bis_project_preview_image']) ? esc_url_raw(wp_unslash($_POST['bis_project_preview_image'])) : '';
    $banner_image = isset($_POST['bis_project_banner_image']) ? esc_url_raw(wp_unslash($_POST['bis_project_banner_image'])) : '';
    $project_description = isset($_POST['bis_project_description']) ? sanitize_textarea_field(wp_unslash($_POST['bis_project_description'])) : '';
    $is_key = isset($_POST['bis_project_is_featured']) ? '1' : '0';
    $map_coords = isset($_POST['bis_project_map_coords']) ? sanitize_text_field(wp_unslash($_POST['bis_project_map_coords'])) : '';
    $address = isset($_POST['bis_project_address']) ? sanitize_text_field(wp_unslash($_POST['bis_project_address'])) : '';

    $positions = array('top_left', 'bottom_left', 'top_right', 'bottom_right');
    $banner_blocks = array();
    if (isset($_POST['bis_project_banner_blocks']) && is_array($_POST['bis_project_banner_blocks'])) {
        $raw_blocks = $_POST['bis_project_banner_blocks'];
    } else {
        $raw_blocks = array();
    }

    foreach ($positions as $key) {
        $block = isset($raw_blocks[$key]) && is_array($raw_blocks[$key]) ? $raw_blocks[$key] : array();
        $label = isset($block['label']) ? sanitize_text_field(wp_unslash($block['label'])) : '';
        $value = isset($block['value']) ? sanitize_textarea_field(wp_unslash($block['value'])) : '';
        $banner_blocks[$key] = array(
            'label' => $label,
            'value' => $value,
        );
    }

    $gallery = array();
    if (isset($_POST['bis_project_gallery']) && is_array($_POST['bis_project_gallery'])) {
        foreach ($_POST['bis_project_gallery'] as $image) {
            $url = esc_url_raw(wp_unslash($image));
            if ($url) {
                $gallery[] = $url;
            }
        }
    }

    update_post_meta($post_id, 'bis_project_preview_image', $preview_image);
    update_post_meta($post_id, 'bis_project_image', $preview_image);
    update_post_meta($post_id, 'bis_project_banner_image', $banner_image);
    delete_post_meta($post_id, 'bis_project_banner_title');
    update_post_meta($post_id, 'bis_project_banner_blocks', $banner_blocks);
    update_post_meta($post_id, 'bis_project_gallery', $gallery);
    update_post_meta($post_id, 'bis_project_is_featured', $is_key);
    update_post_meta($post_id, 'bis_project_description', $project_description);
    update_post_meta($post_id, 'bis_project_map_coords', $map_coords);
    update_post_meta($post_id, 'bis_project_address', $address);
}
add_action('save_post', 'bis_save_project_details');

function bis_save_page_banner($post_id) {
    if (!isset($_POST['bis_page_banner_nonce_field']) || !wp_verify_nonce($_POST['bis_page_banner_nonce_field'], 'bis_page_banner_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || 'page' !== $_POST['post_type'] || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $banner_title = isset($_POST['bis_page_banner_title']) ? sanitize_text_field(wp_unslash($_POST['bis_page_banner_title'])) : '';
    $banner_subtitle = isset($_POST['bis_page_banner_subtitle']) ? sanitize_textarea_field(wp_unslash($_POST['bis_page_banner_subtitle'])) : '';
    $banner_image = isset($_POST['bis_page_banner_image']) ? esc_url_raw(wp_unslash($_POST['bis_page_banner_image'])) : '';

    update_post_meta($post_id, 'bis_page_banner_title', $banner_title);
    update_post_meta($post_id, 'bis_page_banner_subtitle', $banner_subtitle);
    update_post_meta($post_id, 'bis_page_banner_image', $banner_image);
}
add_action('save_post', 'bis_save_page_banner');

function bis_save_service_details($post_id) {
    if (!isset($_POST['post_ID']) || (int) $_POST['post_ID'] !== (int) $post_id) {
        return;
    }

    if (!isset($_POST['bis_service_details_nonce_field']) || !wp_verify_nonce($_POST['bis_service_details_nonce_field'], 'bis_service_details_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || 'bis_service' !== $_POST['post_type'] || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $image = isset($_POST['bis_service_image']) ? esc_url_raw(wp_unslash($_POST['bis_service_image'])) : '';
    $description = isset($_POST['bis_service_description']) ? sanitize_textarea_field(wp_unslash($_POST['bis_service_description'])) : '';

    update_post_meta($post_id, 'bis_service_image', $image);
    update_post_meta($post_id, 'bis_service_description', $description);
}
add_action('save_post', 'bis_save_service_details');

function bis_save_service_children_order($post_id) {
    if (!isset($_POST['post_ID']) || (int) $_POST['post_ID'] !== (int) $post_id) {
        return;
    }

    if (!isset($_POST['bis_service_children_nonce_field']) || !wp_verify_nonce($_POST['bis_service_children_nonce_field'], 'bis_service_children_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || 'bis_service' !== $_POST['post_type'] || !current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['bis_service_children_order']) && is_array($_POST['bis_service_children_order'])) {
        global $wpdb;
        $order = 0;
        foreach ($_POST['bis_service_children_order'] as $child_id) {
            $child_id = (int) $child_id;
            if ($child_id > 0) {
                $wpdb->update(
                    $wpdb->posts,
                    array('menu_order' => $order),
                    array('ID' => $child_id),
                    array('%d'),
                    array('%d')
                );
                clean_post_cache($child_id);
                $order++;
            }
        }
    }
}
add_action('save_post', 'bis_save_service_children_order');

function bis_save_seo_meta($post_id) {
    if (isset($_POST['post_ID']) && (int) $_POST['post_ID'] !== (int) $post_id) {
        return;
    }

    if (!isset($_POST['bis_seo_nonce_field']) || !wp_verify_nonce($_POST['bis_seo_nonce_field'], 'bis_seo_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!in_array(get_post_type($post_id), array('bis_project', 'bis_service', 'bis_news', 'page', 'popular_page'), true) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $seo_title = isset($_POST['bis_seo_title']) ? sanitize_text_field(wp_unslash($_POST['bis_seo_title'])) : '';
    $seo_description = isset($_POST['bis_seo_description']) ? sanitize_textarea_field(wp_unslash($_POST['bis_seo_description'])) : '';

    update_post_meta($post_id, 'bis_seo_title', $seo_title);
    update_post_meta($post_id, 'bis_seo_description', $seo_description);
    if (isset($_POST['bis_seo_keywords'])) update_post_meta($post_id, 'bis_seo_keywords', sanitize_textarea_field(wp_unslash($_POST['bis_seo_keywords'])));
}
add_action('save_post', 'bis_save_seo_meta');

function bis_save_equipment_details($post_id) {
    if (!isset($_POST['bis_equipment_details_nonce_field']) || !wp_verify_nonce($_POST['bis_equipment_details_nonce_field'], 'bis_equipment_details_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || 'bis_equipment' !== $_POST['post_type'] || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $image = isset($_POST['bis_equipment_image']) ? esc_url_raw(wp_unslash($_POST['bis_equipment_image'])) : '';
    $description = isset($_POST['bis_equipment_description']) ? sanitize_textarea_field(wp_unslash($_POST['bis_equipment_description'])) : '';

    update_post_meta($post_id, 'bis_equipment_image', $image);
    update_post_meta($post_id, 'bis_equipment_description', $description);
}
add_action('save_post', 'bis_save_equipment_details');

function bis_save_gratitude_image($post_id) {
    if (!isset($_POST['bis_gratitude_image_nonce_field']) || !wp_verify_nonce($_POST['bis_gratitude_image_nonce_field'], 'bis_gratitude_image_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!isset($_POST['post_type']) || 'bis_gratitude' !== $_POST['post_type'] || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $gratitude_image = isset($_POST['bis_gratitude_image']) ? esc_url_raw(wp_unslash($_POST['bis_gratitude_image'])) : '';
    update_post_meta($post_id, 'bis_gratitude_image', $gratitude_image);
}
add_action('save_post', 'bis_save_gratitude_image');

function bis_save_news_image($post_id) {
    if (!isset($_POST['bis_news_image_nonce_field']) || !wp_verify_nonce($_POST['bis_news_image_nonce_field'], 'bis_news_image_nonce')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if ('bis_news' !== get_post_type($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $news_image = isset($_POST['bis_news_image']) ? esc_url_raw(wp_unslash($_POST['bis_news_image'])) : '';
    update_post_meta($post_id, 'bis_news_image', $news_image);
}
add_action('save_post', 'bis_save_news_image');

/**
 * Custom columns for projects.
 */
function bis_project_columns($columns) {
    $new_columns = array();
    foreach ($columns as $key => $label) {
        if ('title' === $key) {
            $new_columns['bis_project_featured'] = 'Ключевой';
        }
        $new_columns[$key] = $label;
    }
    return $new_columns;
}
add_filter('manage_bis_project_posts_columns', 'bis_project_columns');

function bis_project_custom_column($column, $post_id) {
    if ('bis_project_featured' === $column) {
        $is_key = get_post_meta($post_id, 'bis_project_is_featured', true);
        echo $is_key ? '✓' : '—';
    }
}
add_action('manage_bis_project_posts_custom_column', 'bis_project_custom_column', 10, 2);

/**
 * Helpers for projects.
 */

function bis_register_gratitude_cpt() {
    $labels = array(
        'name'                  => 'Благодарности',
        'singular_name'         => 'Благодарность',
        'menu_name'             => 'Благодарности',
        'name_admin_bar'        => 'Благодарность',
        'add_new'               => 'Добавить',
        'add_new_item'          => 'Добавить благодарность',
        'edit_item'             => 'Редактировать',
        'new_item'              => 'Новая благодарность',
        'view_item'             => 'Просмотр',
        'search_items'          => 'Искать благодарности',
        'not_found'             => 'Не найдено',
        'not_found_in_trash'    => 'В корзине пусто',
        'all_items'             => 'Все благодарности',
    );

    register_post_type('bis_gratitude', array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_menu'       => true,
        'has_archive'        => false,
        'menu_icon'          => 'dashicons-format-image',
        'supports'           => array('title', 'thumbnail', 'page-attributes'),
        'hierarchical'       => true,
        'rewrite'            => array('slug' => 'gratitude'),
        'show_in_rest'       => true,
    ));
}
add_action('init', 'bis_register_gratitude_cpt');

/**
 * Sort gratitude posts by manual order in admin by default.
 */
function bis_gratitude_admin_order($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    if ('bis_gratitude' === $query->get('post_type') && !$query->get('orderby')) {
        $query->set('orderby', 'menu_order');
        $query->set('order', 'ASC');
    }
}
add_action('pre_get_posts', 'bis_gratitude_admin_order');

/**
 * Adds thumbnail and order columns for gratitude admin list.
 */
function bis_gratitude_columns($columns) {
    $new_columns = array();
    foreach ($columns as $key => $label) {
        if ('title' === $key) {
            $new_columns['thumbnail'] = 'Изображение';
        }
        $new_columns[$key] = $label;
    }
    $new_columns['menu_order'] = 'Порядок';

    return $new_columns;
}
add_filter('manage_bis_gratitude_posts_columns', 'bis_gratitude_columns');

function bis_gratitude_custom_column($column, $post_id) {
    if ('thumbnail' === $column) {
        $thumb = get_the_post_thumbnail($post_id, array(80, 80));
        echo $thumb ? $thumb : '—';
    }

    if ('menu_order' === $column) {
        echo intval(get_post_field('menu_order', $post_id));
    }
}
add_action('manage_bis_gratitude_posts_custom_column', 'bis_gratitude_custom_column', 10, 2);

/**
 * Service admin list columns & ordering.
 */
function bis_service_columns($columns) {
    $new_columns = array();
    foreach ($columns as $key => $label) {
        if ('date' === $key) {
            $new_columns['menu_order'] = 'Порядок';
        }
        $new_columns[$key] = $label;
    }
    if (!isset($new_columns['menu_order'])) {
        $new_columns['menu_order'] = 'Порядок';
    }
    return $new_columns;
}
add_filter('manage_bis_service_posts_columns', 'bis_service_columns');

function bis_service_sortable_columns($columns) {
    $columns['menu_order'] = 'menu_order';
    return $columns;
}
add_filter('manage_edit-bis_service_sortable_columns', 'bis_service_sortable_columns');

function bis_service_custom_column($column, $post_id) {
    if ('menu_order' === $column) {
        $order = (int) get_post_field('menu_order', $post_id);
        ?>
        <div class="bis-service-order-cell" data-post-id="<?php echo esc_attr($post_id); ?>">
            <span class="dashicons dashicons-menu bis-service-drag-handle" title="Перетащите для изменения порядка"></span>
            <div class="bis-service-order-input-wrap">
                <input type="number" class="bis-service-order-input" value="<?php echo esc_attr($order); ?>" min="0" step="1" title="Порядок (меньшее значение отображается раньше)">
                <div class="bis-service-order-btns">
                    <button type="button" class="bis-order-btn bis-order-btn--up" title="Переместить выше">▲</button>
                    <button type="button" class="bis-order-btn bis-order-btn--down" title="Переместить ниже">▼</button>
                </div>
            </div>
            <span class="bis-service-order-status dashicons" style="display:none;"></span>
        </div>
        <?php
    }
}
add_action('manage_bis_service_posts_custom_column', 'bis_service_custom_column', 10, 2);

function bis_service_admin_order($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }

    if ('bis_service' === $query->get('post_type') && !$query->get('orderby')) {
        $query->set('orderby', 'menu_order');
        $query->set('order', 'ASC');
    }
}
add_action('pre_get_posts', 'bis_service_admin_order');

/**
 * AJAX handler for updating a single service's order.
 */
function bis_ajax_update_service_order() {
    check_ajax_referer('bis_service_order_nonce', 'nonce');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error(array('message' => 'Недостаточно прав.'));
    }

    $post_id = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
    $menu_order = isset($_POST['menu_order']) ? (int) $_POST['menu_order'] : 0;

    if ($post_id <= 0 || 'bis_service' !== get_post_type($post_id) || !current_user_can('edit_post', $post_id)) {
        wp_send_json_error(array('message' => 'Некорректная запись.'));
    }

    global $wpdb;
    $wpdb->update(
        $wpdb->posts,
        array('menu_order' => $menu_order),
        array('ID' => $post_id),
        array('%d'),
        array('%d')
    );

    clean_post_cache($post_id);

    wp_send_json_success(array(
        'post_id'    => $post_id,
        'menu_order' => $menu_order,
    ));
}
add_action('wp_ajax_bis_update_service_order', 'bis_ajax_update_service_order');

/**
 * AJAX handler for batch reordering services (e.g. after drag-and-drop).
 */
function bis_ajax_reorder_services() {
    check_ajax_referer('bis_service_order_nonce', 'nonce');

    if (!current_user_can('edit_posts')) {
        wp_send_json_error(array('message' => 'Недостаточно прав.'));
    }

    $orders = isset($_POST['orders']) && is_array($_POST['orders']) ? $_POST['orders'] : array();

    if (empty($orders)) {
        wp_send_json_error(array('message' => 'Нет данных для обновления.'));
    }

    global $wpdb;
    $updated_count = 0;

    foreach ($orders as $post_id => $menu_order) {
        $post_id = (int) $post_id;
        $menu_order = (int) $menu_order;

        if ($post_id > 0 && current_user_can('edit_post', $post_id)) {
            $wpdb->update(
                $wpdb->posts,
                array('menu_order' => $menu_order),
                array('ID' => $post_id),
                array('%d'),
                array('%d')
            );
            clean_post_cache($post_id);
            $updated_count++;
        }
    }

    wp_send_json_success(array('updated' => $updated_count));
}
add_action('wp_ajax_bis_reorder_services', 'bis_ajax_reorder_services');

/**
 * ============================================================================
 * SERVICES DRAG-AND-DROP ORDER MANAGEMENT (bis_service_order)
 * ============================================================================
 */

function bis_service_order_submenu() {
    add_submenu_page(
        'edit.php?post_type=bis_service',
        'Порядок услуг на сайте',
        'Порядок услуг',
        'edit_posts',
        'bis_service_order',
        'bis_render_service_order_page'
    );
}
add_action('admin_menu', 'bis_service_order_submenu');

function bis_handle_save_service_order() {
    if (!current_user_can('edit_posts')) {
        wp_die('Недостаточно прав.');
    }
    check_admin_referer('bis_save_service_order_nonce');

    $submitted_ids = isset($_POST['bis_service_order']) && is_array($_POST['bis_service_order'])
        ? array_values(array_unique(array_filter(array_map('absint', wp_unslash($_POST['bis_service_order'])))))
        : array();

    global $wpdb;
    foreach ($submitted_ids as $index => $post_id) {
        $order_val = ($index + 1) * 10;
        $wpdb->update(
            $wpdb->posts,
            array('menu_order' => $order_val),
            array('ID' => $post_id),
            array('%d'),
            array('%d')
        );
        update_post_meta($post_id, 'menu_order', $order_val);
        clean_post_cache($post_id);
    }

    $tab = isset($_POST['tab']) ? sanitize_key($_POST['tab']) : 'root';
    $parent_id = isset($_POST['parent_id']) ? absint($_POST['parent_id']) : 0;

    wp_safe_redirect(add_query_arg(array(
        'post_type' => 'bis_service',
        'page'      => 'bis_service_order',
        'tab'       => $tab,
        'parent_id' => $parent_id,
        'saved'     => '1',
    ), admin_url('edit.php')));
    exit;
}
add_action('admin_post_bis_save_service_order', 'bis_handle_save_service_order');

function bis_render_service_order_page() {
    $current_tab = isset($_GET['tab']) && $_GET['tab'] === 'children' ? 'children' : 'root';
    $saved = !empty($_GET['saved']);

    // Fetch root catalog services
    $root_services = get_posts(array(
        'post_type'      => 'bis_service',
        'post_status'    => 'publish',
        'post_parent'    => 0,
        'posts_per_page' => -1,
        'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
    ));

    $selected_parent_id = isset($_GET['parent_id']) ? absint($_GET['parent_id']) : 0;
    if ($selected_parent_id === 0 && !empty($root_services)) {
        $selected_parent_id = (int) $root_services[0]->ID;
    }
    $selected_parent = ($selected_parent_id > 0) ? get_post($selected_parent_id) : null;

    $child_services = array();
    if ($selected_parent_id > 0) {
        $child_services = get_posts(array(
            'post_type'      => 'bis_service',
            'post_status'    => 'publish',
            'post_parent'    => $selected_parent_id,
            'posts_per_page' => -1,
            'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
        ));
    }
    ?>
    <div class="wrap bis-order-wrap">
        <div class="bis-order-header">
            <h1>
                <span class="dashicons dashicons-sort" style="font-size: 26px; width: 26px; height: 26px;"></span>
                Порядок услуг на сайте
            </h1>
            <p>
                Визуальное управление последовательностью вывода услуг. Перетаскивайте карточки мышью за ручку <code>☰</code> и нажимайте «Сохранить порядок».
                Заданный порядок применяется в каталоге услуг <code>/services/</code>, слайдере на главной странице и в меню подуслуг.
            </p>
        </div>

        <?php if ($saved) : ?>
            <div class="bis-order-notice bis-order-notice--success">
                <span><strong>✓ Порядок услуг успешно сохранен!</strong> Изменения применены на сайте.</span>
            </div>
        <?php endif; ?>

        <!-- Tabs Navigation -->
        <div class="bis-order-tabs">
            <a href="<?php echo esc_url(add_query_arg(array('post_type' => 'bis_service', 'page' => 'bis_service_order', 'tab' => 'root'), admin_url('edit.php'))); ?>" class="bis-order-tab-btn <?php echo ($current_tab === 'root') ? 'is-active' : ''; ?>">
                <span class="dashicons dashicons-admin-generic"></span>
                Основные услуги каталога (<?php echo count($root_services); ?>)
            </a>
            <a href="<?php echo esc_url(add_query_arg(array('post_type' => 'bis_service', 'page' => 'bis_service_order', 'tab' => 'children', 'parent_id' => $selected_parent_id), admin_url('edit.php'))); ?>" class="bis-order-tab-btn <?php echo ($current_tab === 'children') ? 'is-active' : ''; ?>">
                <span class="dashicons dashicons-networking"></span>
                Дочерние услуги (подуслуги)
            </a>
        </div>

        <?php if ($current_tab === 'root') : ?>
            <!-- TAB 1: ROOT CATALOG SERVICES -->
            <div class="bis-order-card" style="max-width: 900px;">
                <div class="bis-order-card-header">
                    <div>
                        <h2 class="bis-order-card-title">
                            <span class="dashicons dashicons-admin-tools"></span>
                            Основные услуги каталога
                        </h2>
                        <div class="bis-order-card-subtitle">
                            Корневые услуги верхнего уровня. Порядок следования определяет их вывод в сетке и слайдере на сайте.
                        </div>
                    </div>
                    <span class="bis-order-badge bis-order-badge--primary"><?php echo count($root_services); ?> услуг</span>
                </div>

                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('bis_save_service_order_nonce'); ?>
                    <input type="hidden" name="action" value="bis_save_service_order">
                    <input type="hidden" name="tab" value="root">

                    <div class="bis-order-card-body">
                        <?php if (empty($root_services)) : ?>
                            <div class="bis-order-empty">
                                <p>Основные услуги пока не созданы.</p>
                                <a href="<?php echo esc_url(admin_url('post-new.php?post_type=bis_service')); ?>" class="button button-primary" style="margin-top: 10px;">Добавить услугу</a>
                            </div>
                        <?php else : ?>
                            <div class="bis-order-list" data-drag-sort data-row-selector=".bis-order-row">
                                <?php foreach ($root_services as $index => $srv) : 
                                    $srv_id = $srv->ID;
                                    $children_count = count(bis_get_associated_services($srv_id));
                                    $menu_ord = (int) $srv->menu_order;
                                ?>
                                    <div class="bis-order-row" data-id="<?php echo esc_attr($srv_id); ?>">
                                        <span class="bis-drag-handle" title="Перетащите для изменения порядка">&#9776;</span>
                                        <span class="bis-order-num"><?php echo ($index + 1); ?></span>
                                        <input type="hidden" name="bis_service_order[]" value="<?php echo esc_attr($srv_id); ?>">
                                        <div class="bis-order-row-main">
                                            <div class="bis-order-row-title"><?php echo esc_html($srv->post_title); ?></div>
                                            <div class="bis-order-row-meta">
                                                <code>/services/<?php echo esc_html($srv->post_name); ?>/</code>
                                                <?php if ($children_count > 0) : ?>
                                                    &bull; подуслуг: <strong><?php echo $children_count; ?></strong>
                                                <?php endif; ?>
                                                <?php if ($menu_ord > 0) : ?>
                                                    &bull; шаг: <?php echo $menu_ord; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="bis-order-row-actions">
                                            <?php if ($children_count > 0) : ?>
                                                <a href="<?php echo esc_url(add_query_arg(array('post_type' => 'bis_service', 'page' => 'bis_service_order', 'tab' => 'children', 'parent_id' => $srv_id), admin_url('edit.php'))); ?>" class="bis-btn-secondary" style="font-size: 12px; padding: 4px 8px;">
                                                    Подуслуги (<?php echo $children_count; ?>)
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?php echo esc_url(get_edit_post_link($srv_id)); ?>" class="bis-btn-secondary" style="font-size: 12px; padding: 4px 8px;" target="_blank">
                                                Изменить
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($root_services)) : ?>
                        <div class="bis-order-card-footer">
                            <button type="submit" class="bis-btn-save">
                                <span class="dashicons dashicons-saved" style="margin-top:2px;"></span>
                                Сохранить порядок основных услуг
                            </button>
                            <a href="<?php echo esc_url(admin_url('edit.php?post_type=bis_service')); ?>" class="bis-btn-secondary">
                                Все услуги
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

        <?php else : ?>
            <!-- TAB 2: CHILD SERVICES (SUBSERVICES) -->
            <div class="bis-order-card" style="max-width: 900px;">
                <div class="bis-order-card-header">
                    <div>
                        <h2 class="bis-order-card-title">
                            <span class="dashicons dashicons-networking"></span>
                            Дочерние услуги: <?php echo $selected_parent ? esc_html($selected_parent->post_title) : '—'; ?>
                        </h2>
                        <div class="bis-order-card-subtitle">
                            Порядок отображения подуслуг в карточке родительской услуги и на её странице.
                        </div>
                    </div>
                    <?php if (!empty($child_services)) : ?>
                        <span class="bis-order-badge bis-order-badge--primary"><?php echo count($child_services); ?> подуслуг</span>
                    <?php endif; ?>
                </div>

                <!-- Parent Service Switcher -->
                <div style="padding: 12px 20px; background: #f1f5f9; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <label for="bis_parent_service_select" style="font-weight: 600; font-size: 13px; color: #334155;">Родительская услуга:</label>
                        <select id="bis_parent_service_select" class="bis-order-select" data-bis-category-filter data-base-url="<?php echo esc_url(add_query_arg(array('post_type' => 'bis_service', 'page' => 'bis_service_order', 'tab' => 'children'), admin_url('edit.php'))); ?>" data-param-name="parent_id">
                            <?php foreach ($root_services as $rs) : 
                                $c_cnt = count(bis_get_associated_services($rs->ID));
                            ?>
                                <option value="<?php echo esc_attr($rs->ID); ?>" <?php selected($rs->ID, $selected_parent_id); ?>>
                                    <?php echo esc_html($rs->post_title); ?> (<?php echo $c_cnt; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if ($selected_parent_id > 0) : ?>
                        <div>
                            <a href="<?php echo esc_url(admin_url('post-new.php?post_type=bis_service&post_parent=' . $selected_parent_id)); ?>" class="bis-btn-secondary" style="font-size: 13px; padding: 5px 12px;" target="_blank">
                                + Добавить подуслугу к этой
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('bis_save_service_order_nonce'); ?>
                    <input type="hidden" name="action" value="bis_save_service_order">
                    <input type="hidden" name="tab" value="children">
                    <input type="hidden" name="parent_id" value="<?php echo esc_attr($selected_parent_id); ?>">

                    <div class="bis-order-card-body">
                        <?php if (empty($child_services)) : ?>
                            <div class="bis-order-empty">
                                <span class="dashicons dashicons-info" style="font-size: 32px; width: 32px; height: 32px; color: #cbd5e1; margin-bottom: 8px;"></span>
                                <p>У выбранной услуги пока нет привязанных подуслуг.</p>
                                <?php if ($selected_parent_id > 0) : ?>
                                    <a href="<?php echo esc_url(admin_url('post-new.php?post_type=bis_service&post_parent=' . $selected_parent_id)); ?>" class="button button-primary" style="margin-top: 12px;" target="_blank">
                                        + Добавить подуслугу
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php else : ?>
                            <div class="bis-order-list" data-drag-sort data-row-selector=".bis-order-row">
                                <?php foreach ($child_services as $index => $cs) : 
                                    $cs_id = $cs->ID;
                                    $cs_ord = (int) $cs->menu_order;
                                ?>
                                    <div class="bis-order-row" data-id="<?php echo esc_attr($cs_id); ?>">
                                        <span class="bis-drag-handle" title="Перетащите для изменения порядка">&#9776;</span>
                                        <span class="bis-order-num"><?php echo ($index + 1); ?></span>
                                        <input type="hidden" name="bis_service_order[]" value="<?php echo esc_attr($cs_id); ?>">
                                        <div class="bis-order-row-main">
                                            <div class="bis-order-row-title"><?php echo esc_html($cs->post_title); ?></div>
                                            <div class="bis-order-row-meta">
                                                <code><?php echo esc_html(wp_make_link_relative(get_permalink($cs_id))); ?></code>
                                                <?php if ($cs_ord > 0) : ?>
                                                    &bull; шаг: <?php echo $cs_ord; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="bis-order-row-actions">
                                            <a href="<?php echo esc_url(get_edit_post_link($cs_id)); ?>" class="bis-btn-secondary" style="font-size: 12px; padding: 4px 8px;" target="_blank">
                                                Изменить
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($child_services)) : ?>
                        <div class="bis-order-card-footer">
                            <button type="submit" class="bis-btn-save">
                                <span class="dashicons dashicons-saved" style="margin-top:2px;"></span>
                                Сохранить порядок подуслуг
                            </button>
                            <a href="<?php echo esc_url(admin_url('edit.php?post_type=bis_service')); ?>" class="bis-btn-secondary">
                                Все услуги
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * ============================================================================
 * VACANCIES CPT & MANAGEMENT (bis_vacancy)
 * ============================================================================
 */

function bis_register_vacancy_cpt() {
    $labels = array(
        'name'               => 'Вакансии',
        'singular_name'      => 'Вакансия',
        'menu_name'          => 'Вакансии',
        'name_admin_bar'     => 'Вакансия',
        'add_new'            => 'Добавить вакансию',
        'add_new_item'       => 'Добавить новую вакансию',
        'edit_item'          => 'Редактировать вакансию',
        'new_item'           => 'Новая вакансия',
        'view_item'          => 'Просмотр вакансии',
        'search_items'       => 'Искать вакансии',
        'not_found'          => 'Вакансии не найдены',
        'not_found_in_trash' => 'В корзине нет вакансий',
        'all_items'          => 'Все вакансии',
    );

    register_post_type('bis_vacancy', array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => false,
        'rewrite'            => false,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 23,
        'menu_icon'          => 'dashicons-businessman',
        'supports'           => array('title', 'page-attributes'),
    ));
}
add_action('init', 'bis_register_vacancy_cpt');

function bis_add_vacancy_meta_boxes() {
    add_meta_box(
        'bis_vacancy_details',
        'Параметры вакансии',
        'bis_render_vacancy_metabox',
        'bis_vacancy',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'bis_add_vacancy_meta_boxes');

function bis_render_vacancy_metabox($post) {
    wp_nonce_field('bis_vacancy_meta_nonce', 'bis_vacancy_meta_nonce_field');

    $department  = get_post_meta($post->ID, 'bis_vacancy_department', true);
    $location    = get_post_meta($post->ID, 'bis_vacancy_location', true);
    $salary      = get_post_meta($post->ID, 'bis_vacancy_salary', true);
    $salary_note = get_post_meta($post->ID, 'bis_vacancy_salary_note', true);
    $chips       = get_post_meta($post->ID, 'bis_vacancy_chips', true);
    $duties      = get_post_meta($post->ID, 'bis_vacancy_duties', true);
    $reqs        = get_post_meta($post->ID, 'bis_vacancy_requirements', true);
    $highlight   = get_post_meta($post->ID, 'bis_vacancy_requirements_highlight', true);
    $conditions  = get_post_meta($post->ID, 'bis_vacancy_conditions', true);
    $is_hidden   = get_post_meta($post->ID, 'bis_vacancy_is_hidden', true);
    ?>
    <div class="bis-project-box">
        <div class="bis-project-box__header">
            <div>
                <h3>Основные параметры и публикация</h3>
                <p>Управляйте видимостью вакансии, условиями работы и требованиями.</p>
            </div>
            <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 700; color: #b91c1c; cursor: pointer; background: #fff; padding: 6px 12px; border: 1px solid #fca5a5; border-radius: 8px;">
                <input type="checkbox" name="bis_vacancy_is_hidden" value="1" <?php checked($is_hidden, '1'); ?>>
                Скрыть вакансию с сайта
            </label>
        </div>

        <div class="bis-project-grid">
            <div class="bis-field">
                <label for="bis_vacancy_department">Направление / Отдел</label>
                <input type="text" id="bis_vacancy_department" name="bis_vacancy_department" value="<?php echo esc_attr($department); ?>" placeholder="Например: Инженерия / АСУ ТП">
            </div>

            <div class="bis-field">
                <label for="bis_vacancy_location">Локация / Регион</label>
                <input type="text" id="bis_vacancy_location" name="bis_vacancy_location" value="<?php echo esc_attr($location); ?>" placeholder="Например: Москва и объекты РФ">
            </div>

            <div class="bis-field">
                <label for="bis_vacancy_salary">Заработная плата</label>
                <input type="text" id="bis_vacancy_salary" name="bis_vacancy_salary" value="<?php echo esc_attr($salary); ?>" placeholder="Например: от 170 000 ₽">
            </div>

            <div class="bis-field">
                <label for="bis_vacancy_salary_note">Пояснение к зарплате</label>
                <input type="text" id="bis_vacancy_salary_note" name="bis_vacancy_salary_note" value="<?php echo esc_attr($salary_note); ?>" placeholder="Например: за месяц, на руки">
            </div>
        </div>

        <div class="bis-field">
            <label for="bis_vacancy_chips">Метки-бейджи (chips) <small style="font-weight: normal; color: #6b7280;">(каждая метка с новой строки)</small></label>
            <textarea id="bis_vacancy_chips" name="bis_vacancy_chips" rows="4" placeholder="Опыт: 1–3 года&#10;График: 5/2 (+ 2 субботы)&#10;Формат: разъездной&#10;Оформление по ТК РФ"><?php echo esc_textarea($chips); ?></textarea>
        </div>

        <div class="bis-field">
            <label for="bis_vacancy_duties">Обязанности <small style="font-weight: normal; color: #6b7280;">(каждый пункт с новой строки)</small></label>
            <textarea id="bis_vacancy_duties" name="bis_vacancy_duties" rows="6" placeholder="Введите список обязанностей..."><?php echo esc_textarea($duties); ?></textarea>
        </div>

        <div class="bis-field">
            <label for="bis_vacancy_requirements">Требования к кандидату <small style="font-weight: normal; color: #6b7280;">(каждый пункт с новой строки)</small></label>
            <textarea id="bis_vacancy_requirements" name="bis_vacancy_requirements" rows="6" placeholder="Введите список требований..."><?php echo esc_textarea($reqs); ?></textarea>
        </div>

        <div class="bis-field">
            <label for="bis_vacancy_requirements_highlight">Выделенное примечание к требованиям <small style="font-weight: normal; color: #6b7280;">(будет выведено курсивом внизу блока требований)</small></label>
            <input type="text" id="bis_vacancy_requirements_highlight" name="bis_vacancy_requirements_highlight" value="<?php echo esc_attr($highlight); ?>" placeholder="Например: Глубокий опыт ПНР вентиляции и гидравлики на старте не является обязательным — обучаем в процессе работы.">
        </div>

        <div class="bis-field">
            <label for="bis_vacancy_conditions">Условия работы <small style="font-weight: normal; color: #6b7280;">(каждый пункт с новой строки)</small></label>
            <textarea id="bis_vacancy_conditions" name="bis_vacancy_conditions" rows="6" placeholder="Введите список условий..."><?php echo esc_textarea($conditions); ?></textarea>
        </div>
    </div>
    <?php
}

function bis_save_vacancy_meta($post_id) {
    if (!isset($_POST['bis_vacancy_meta_nonce_field']) || !wp_verify_nonce($_POST['bis_vacancy_meta_nonce_field'], 'bis_vacancy_meta_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $is_hidden = !empty($_POST['bis_vacancy_is_hidden']) ? '1' : '0';
    update_post_meta($post_id, 'bis_vacancy_is_hidden', $is_hidden);

    $fields = array(
        'bis_vacancy_department'              => 'sanitize_text_field',
        'bis_vacancy_location'                => 'sanitize_text_field',
        'bis_vacancy_salary'                  => 'sanitize_text_field',
        'bis_vacancy_salary_note'             => 'sanitize_text_field',
        'bis_vacancy_chips'                   => 'sanitize_textarea_field',
        'bis_vacancy_duties'                  => 'sanitize_textarea_field',
        'bis_vacancy_requirements'            => 'sanitize_textarea_field',
        'bis_vacancy_requirements_highlight'  => 'sanitize_text_field',
        'bis_vacancy_conditions'              => 'sanitize_textarea_field',
    );

    foreach ($fields as $field_key => $sanitize_fn) {
        if (isset($_POST[$field_key])) {
            update_post_meta($post_id, $field_key, call_user_func($sanitize_fn, $_POST[$field_key]));
        } else {
            delete_post_meta($post_id, $field_key);
        }
    }
}
add_action('save_post_bis_vacancy', 'bis_save_vacancy_meta');

function bis_vacancy_admin_columns($columns) {
    $new_columns = array(
        'cb'          => $columns['cb'],
        'title'       => 'Название вакансии',
        'bis_dept'    => 'Отдел / Направление',
        'bis_salary'  => 'Зарплата',
        'bis_loc'     => 'Локация',
        'bis_status'  => 'Статус на сайте',
        'bis_order'   => 'Порядок',
        'date'        => 'Дата',
    );
    return $new_columns;
}
add_filter('manage_bis_vacancy_posts_columns', 'bis_vacancy_admin_columns');

function bis_vacancy_admin_custom_column($column, $post_id) {
    switch ($column) {
        case 'bis_dept':
            echo esc_html(get_post_meta($post_id, 'bis_vacancy_department', true) ?: '—');
            break;
        case 'bis_salary':
            $sal = get_post_meta($post_id, 'bis_vacancy_salary', true);
            $note = get_post_meta($post_id, 'bis_vacancy_salary_note', true);
            echo esc_html($sal ? ($sal . ($note ? " ($note)" : '')) : '—');
            break;
        case 'bis_loc':
            echo esc_html(get_post_meta($post_id, 'bis_vacancy_location', true) ?: '—');
            break;
        case 'bis_status':
            $hidden = get_post_meta($post_id, 'bis_vacancy_is_hidden', true);
            $status = get_post_status($post_id);
            if ($hidden === '1' || $status !== 'publish') {
                echo '<span style="display:inline-block;padding:3px 8px;border-radius:4px;background:#fee2e2;color:#991b1b;font-weight:600;font-size:11px;">Скрыта</span>';
            } else {
                echo '<span style="display:inline-block;padding:3px 8px;border-radius:4px;background:#dcfce7;color:#166534;font-weight:600;font-size:11px;">Активна</span>';
            }
            break;
        case 'bis_order':
            $post = get_post($post_id);
            echo intval($post->menu_order);
            break;
    }
}
add_action('manage_bis_vacancy_posts_custom_column', 'bis_vacancy_admin_custom_column', 10, 2);

/**
 * Auto-seed initial 2 vacancies if CPT is empty so nothing is lost.
 */
function bis_maybe_seed_vacancies() {
    if (get_option('bis_vacancies_seeded_v3')) {
        return;
    }

    $existing = get_posts(array(
        'post_type'      => 'bis_vacancy',
        'posts_per_page' => 1,
        'post_status'    => 'any',
    ));

    if (empty($existing)) {
        // Vacancy 1
        $id1 = wp_insert_post(array(
            'post_title'   => 'Инженер АСУ ТП систем ОВиК',
            'post_type'    => 'bis_vacancy',
            'post_status'  => 'publish',
            'menu_order'   => 1,
        ));
        if ($id1 && !is_wp_error($id1)) {
            update_post_meta($id1, 'bis_vacancy_department', 'Инженерия / АСУ ТП');
            update_post_meta($id1, 'bis_vacancy_location', 'Москва и объекты РФ');
            update_post_meta($id1, 'bis_vacancy_salary', 'от 170 000 ₽');
            update_post_meta($id1, 'bis_vacancy_salary_note', 'за месяц, на руки');
            update_post_meta($id1, 'bis_vacancy_chips', "Опыт: 1–3 года\nГрафик: 5/2 (+ 2 субботы)\nФормат: разъездной\nОформление по ТК РФ\nВыплаты: 2 раза в месяц");
            update_post_meta($id1, 'bis_vacancy_duties', "Знание и умение программирования для сред АРМ и ПЛК.\nНаладка и испытания технологических функций АСУ ТП.\nОбследование объекта автоматизации, анализ исходных данных и формирование ТЗ.\nУчастие в разработке и согласовании разделов проектной документации АСУ ТП.\nУчастие в индивидуальных и комплексных пусконаладочных работах (ПНР) систем ОВиК совместно со специалистами команды.\nПроверка правильности подключения электродвигателей, приводов, датчиков и исполнительных механизмов.\nПроверка силовых и управляющих цепей, аудит шкафов автоматики и щитового оборудования (сборка, маркировка, коммутация).\nДиагностика и оперативный поиск неисправностей при запуске оборудования, корректировка принципиальных и функциональных схем.\nУчастие в подготовке исполнительной документации и фиксации результатов ПНР.");
            update_post_meta($id1, 'bis_vacancy_requirements', "Высшее профессиональное (техническое) образование.\nЗнания в области электротехники, теплоэнергетики, разработки и проектирования АСУ ТП оборудования систем АОВ.\nУмение читать и составлять технологические схемы, структурные, принципиальные и монтажные схемы.\nУмение проверять правильность монтажа и выполнять наладку средств КИПиА (датчики давления, температуры, расхода, электроприводы арматуры).\nУверенное владение Microsoft Office.\nГотовность к командировкам (обязательно).");
            update_post_meta($id1, 'bis_vacancy_requirements_highlight', "Глубокий опыт ПНР вентиляции и гидравлики на старте не является обязательным — обучаем в процессе работы.");
            update_post_meta($id1, 'bis_vacancy_conditions', "Официальное оформление по ТК РФ, стабильная зарплата 2 раза в месяц.\nОплачиваемый отпуск и больничные листы.\nОплата профильных курсов и сертификаций для решения реальных проектных задач.\nПредоставление фирменной спецодежды и всех необходимых СИЗ.\nГрафик: 5/2 + две рабочие субботы в месяц (остальные две субботы — выходные).\nРабота на строительных площадках Москвы, МО, РФ; оборудованные офисы в Москве и Мытищах.");
            update_post_meta($id1, 'bis_vacancy_is_hidden', '0');
        }

        // Vacancy 2
        $id2 = wp_insert_post(array(
            'post_title'   => 'Инженер-электрик ПНР ОВиК',
            'post_type'    => 'bis_vacancy',
            'post_status'  => 'publish',
            'menu_order'   => 2,
        ));
        if ($id2 && !is_wp_error($id2)) {
            update_post_meta($id2, 'bis_vacancy_department', 'Электрика / ПНР');
            update_post_meta($id2, 'bis_vacancy_location', 'Москва и объекты РФ');
            update_post_meta($id2, 'bis_vacancy_salary', 'от 170 000 ₽');
            update_post_meta($id2, 'bis_vacancy_salary_note', 'за месяц, на руки');
            update_post_meta($id2, 'bis_vacancy_chips', "Опыт: 1–3 года\nГрафик: 5/2 (+ 2 субботы)\nФормат: разъездной\nОформление по ТК РФ\nГруппа по ЭБ от III");
            update_post_meta($id2, 'bis_vacancy_duties', "Выполнение пусконаладочных работ, индивидуальных испытаний и запусков инженерного оборудования.\nПроверка правильности подключения оборудования перед запуском (электродвигатели, приводы, датчики, исполнительные механизмы).\nДиагностика и поиск неисправностей в силовых и управляющих электрических цепях.\nАудит щитового оборудования: проверка сборки, маркировки, аппаратов защиты, коммутации и соответствия проекту.\nВыявление ошибок монтажа и проектирования, предложение обоснованных технических решений.\nСамостоятельное выполнение необходимых электромонтажных и наладочных работ на объекте.\nРабота с проектной и рабочей документацией (ЭОМ, автоматизация), разработка и корректировка схем в AutoCAD по фактическому исполнению.\nПодготовка исполнительной документации и актов по результатам ПНР.\nПостепенное подключение к комплексному ПНР вентиляции, систем тепло- и холодоснабжения, гидравлики и автоматики.");
            update_post_meta($id2, 'bis_vacancy_requirements', "Профильное техническое образование (высшее или среднее профессиональное).\nПрактический опыт работы с электрооборудованием и инженерными системами.\nУверенное чтение принципиальных, однолинейных и монтажных электрических схем.\nНавыки работы в AutoCAD или аналогичном ПО для корректировки схем.\nЗнание ПУЭ и нормативных требований к электроустановкам.\nДействующая группа по электробезопасности не ниже III.\nГотовность работать непосредственно на объектах и отвечать за результат запуска.\nГотовность к командировкам.\nБудет преимуществом: опыт ПНР вентиляционных установок, насосов, КИПиА, частотных преобразователей.");
            update_post_meta($id2, 'bis_vacancy_requirements_highlight', "Будет преимуществом: опыт ПНР вентиляционных установок, насосов, КИПиА, частотных преобразователей.");
            update_post_meta($id2, 'bis_vacancy_conditions', "Работа по ТК РФ, стабильная выплата заработной платы 2 раза в месяц.\nОплачиваемый отпуск и больничные листы.\nРеальное обучение пусконаладке вентиляции, гидравлических систем и холодильного оборудования.\nОплата курсов повышения квалификации за счет компании.\nВыдача качественной спецодежды, СИЗ и профессионального инструмента.\nГрафик: 5/2 плюс две рабочие субботы в месяц.\nОбъекты в Москве, МО, РФ; комфортные офисы в Москве и Мытищах.");
            update_post_meta($id2, 'bis_vacancy_is_hidden', '0');
        }
    }

    update_option('bis_vacancies_seeded_v3', 1);
}
add_action('init', 'bis_maybe_seed_vacancies', 20);


