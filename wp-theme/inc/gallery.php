<?php
function bis_register_gallery() {
    register_post_type('bis_gallery',array('labels'=>array('name'=>'Фото / Видео','singular_name'=>'Материал галереи','add_new_item'=>'Добавить фото или видео','edit_item'=>'Редактировать материал'),'public'=>false,'show_ui'=>true,'show_in_rest'=>true,'menu_icon'=>'dashicons-format-gallery','supports'=>array('title','editor')));
}
add_action('init','bis_register_gallery');
function bis_gallery_box() { add_meta_box('bis_gallery_media','Фото / Видео в S3','bis_gallery_fields','bis_gallery','normal','high'); }
add_action('add_meta_boxes','bis_gallery_box');
function bis_gallery_fields($post) {
    wp_nonce_field('bis_gallery_fields','bis_gallery_nonce');
    $ready=bis_s3_ready();
    echo '<div data-gallery-upload data-post-id="'.esc_attr($post->ID).'" data-nonce="'.esc_attr(wp_create_nonce('bis_gallery_upload')).'">';
    if (!$ready) echo '<div class="notice notice-warning inline"><p>Хранилище S3 пока не подключено. <a href="'.esc_url(admin_url('edit.php?post_type=bis_gallery&page=bis-gallery-s3')).'">Открыть настройки</a></p></div>';
    foreach (array('media'=>'Основное фото или видео','poster'=>'Обложка видео (фото)') as $slot=>$label) {
        $key=$slot==='poster'?'bis_gallery_poster':'bis_gallery_url';
        $accept = '.' . implode(',.', bis_gallery_formats($slot === 'poster'));
        echo '<p><strong>'.esc_html($label).'</strong></p><input type="file" data-upload-slot="'.$slot.'" accept="'.esc_attr($accept).'" '.disabled(!$ready,true,false).'><p><input type="url" class="widefat" readonly name="'.$key.'" data-upload-result="'.$slot.'" value="'.esc_attr(get_post_meta($post->ID,$key,true)).'"></p>';
    }
    echo '<progress data-upload-progress value="0" max="100" hidden></progress><p data-upload-status role="status" aria-live="polite"></p><p>Дождитесь завершения загрузки, затем опубликуйте или сохраните материал. Предел — 2 ГБ на файл.</p><p>Допустимые расширения: '.esc_html(implode(', ', bis_gallery_formats())).'. Для показа в большинстве браузеров используйте JPG, PNG, WebP или видео MP4 с кодеком H.264.</p></div>';
}
function bis_gallery_scripts($hook) {
    if (!in_array($hook,array('post.php','post-new.php'),true) || get_current_screen()->post_type!=='bis_gallery') return;
    wp_enqueue_script('bis-gallery-admin',get_template_directory_uri().'/assets/js/admin-gallery.js',array(),bis_get_asset_version('assets/js/admin-gallery.js'),true);
}
add_action('admin_enqueue_scripts','bis_gallery_scripts');
function bis_gallery_items($limit=-1) {
    return get_posts(array('post_type'=>'bis_gallery','post_status'=>'publish','posts_per_page'=>$limit,'orderby'=>'date','order'=>'DESC','meta_query'=>array(array('key'=>'bis_gallery_url','value'=>'','compare'=>'!='))));
}
function bis_render_gallery($limit=-1) {
    $items = bis_gallery_items($limit);
    ?>
    <div data-gallery-section>
        <nav class="bis-filter-tabs" aria-label="Тип материалов">
            <?php foreach (array('all' => 'Все', 'photo' => 'Фото', 'video' => 'Видео') as $filter => $label) : ?>
                <button type="button" class="btn <?php echo $filter === 'all' ? 'btn-primary' : 'btn-outline'; ?>" data-gallery-filter="<?php echo esc_attr($filter); ?>" aria-pressed="<?php echo $filter === 'all' ? 'true' : 'false'; ?>"><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </nav>
        <div class="bis-gallery-grid">
            <?php foreach ($items as $item) :
                $url = get_post_meta($item->ID, 'bis_gallery_url', true);
                $is_video = get_post_meta($item->ID, 'bis_gallery_kind', true) === 'video';
                $poster = $is_video ? get_post_meta($item->ID, 'bis_gallery_poster', true) : $url;
                $title = $item->post_title;
                $label = ($is_video ? 'Воспроизвести видео: ' : 'Открыть фото: ') . $title;
                ?>
                <article class="bis-gallery-card" data-gallery-kind="<?php echo $is_video ? 'video' : 'photo'; ?>">
                    <a class="bis-gallery-preview" href="<?php echo esc_url($url); ?>" <?php echo $is_video ? 'data-gallery-video' : 'data-gallery-photo'; ?> data-gallery-title="<?php echo esc_attr($title); ?>" aria-label="<?php echo esc_attr($label); ?>">
                        <?php if ($poster) : ?>
                            <img src="<?php echo esc_url($poster); ?>" alt="" loading="lazy" decoding="async">
                        <?php endif; ?>
                        <?php if ($is_video) : ?>
                            <span class="bis-gallery-play" aria-hidden="true"></span>
                        <?php endif; ?>
                    </a>
                    <h3><?php echo esc_html($title); ?></h3>
                    <div><?php echo wpautop(wp_kses_post($item->post_content)); ?></div>
                </article>
            <?php endforeach; ?>
        </div>
        <p data-gallery-empty <?php echo $items ? 'hidden' : ''; ?>>Материалы скоро появятся.</p>
        <?php if ($items) : ?>
            <dialog class="bis-gallery-dialog" data-gallery-dialog aria-label="Просмотр галереи">
                <button class="btn bis-gallery-dialog__close" type="button" data-gallery-close autofocus>Закрыть</button>
                <button class="btn bis-gallery-dialog__previous" type="button" data-gallery-step="-1" aria-label="Предыдущее фото" hidden><span aria-hidden="true">‹</span></button>
                <div class="bis-gallery-dialog__content">
                    <div class="bis-gallery-dialog__media" data-gallery-media></div>
                    <p class="bis-gallery-dialog__status" data-gallery-status aria-live="polite"></p>
                    <p data-gallery-error hidden>Браузер не смог открыть файл. <a data-gallery-original target="_blank" rel="noopener">Открыть оригинал</a></p>
                </div>
                <button class="btn bis-gallery-dialog__next" type="button" data-gallery-step="1" aria-label="Следующее фото" hidden><span aria-hidden="true">›</span></button>
            </dialog>
        <?php endif; ?>
    </div>
    <?php
}
