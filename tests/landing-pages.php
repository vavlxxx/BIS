<?php
function add_action(...$args) {}
function add_filter(...$args) {}
function remove_filter(...$args) {}
function get_template_directory_uri() { return 'https://example.com/theme'; }
function esc_url($value) { return preg_match("~^https?://~i", $value) ? htmlspecialchars($value, ENT_QUOTES) : ''; }
function esc_html($value) { return htmlspecialchars($value, ENT_QUOTES); }
function esc_attr($value) { return htmlspecialchars($value, ENT_QUOTES); }
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }

$attachment = false;
$media_status = 'publish';
$media_url = 'https://example.com/uploads/example.jpg';
$redirect = null;
function is_attachment() { return $GLOBALS['attachment']; }
function get_queried_object_id() { return 231; }
function get_post_status($id) { return $GLOBALS['media_status']; }
$can_edit = false;
function current_user_can(...$args) { return $GLOBALS['can_edit']; }
function wp_get_attachment_url($id) { return $GLOBALS['media_url']; }
function wp_redirect($url, $status, $by) {
    $GLOBALS['redirect'] = array($url, $status, $by);
    // Avoid exiting the test process after recording the redirect.
    return false;
}
require __DIR__ . '/../wp-theme/inc/media.php';
require __DIR__ . '/../wp-theme/inc/photo-slider.php';
require __DIR__ . '/../wp-theme/inc/landing-patterns.php';
function has_block($name, $content) { return strpos($content, '<!-- wp:' . $name) !== false; }
function serialize_block($block) {
    return '<!-- wp:' . $block['blockName'] . ' ' . json_encode($block['attrs'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ' /-->';
}
function sanitize_text_field($value) { return strip_tags($value); }
function sanitize_textarea_field($value) { return strip_tags($value); }
function absint($value) { return abs((int) $value); }
function wp_attachment_is_image($id) { return $id === 19; }
function wp_get_attachment_image($id, $size, $icon, $attrs) { return '<img src="https://example.com/media/19.jpg" alt="' . esc_attr($attrs['alt']) . '">'; }
function get_block_wrapper_attributes($attrs) { return 'class="' . esc_attr($attrs['class']) . '"'; }

bis_redirect_attachment_to_file();
check($redirect === null, 'Ordinary page requests are unaffected');
$attachment = true;
bis_redirect_attachment_to_file();
check($redirect === array($media_url, 301, 'BIS Media'), 'Attachment permalink permanently redirects to the file');
$redirect = null;
$media_status = 'private';
bis_redirect_attachment_to_file();
check($redirect === null, 'Private attachment is not exposed by the redirect');
$media_status = 'publish';
$media_url = false;
bis_redirect_attachment_to_file();
check($redirect === null, 'Missing media URL does not redirect');
check(bis_noindex_attachment_pages(array('index' => true)) === array('noindex' => true), 'Attachment fallback is not indexable');
check(bis_exclude_attachments_from_sitemaps(array('attachment' => 1, 'page' => 2)) === array('page' => 2), 'Only attachments are removed from sitemaps');
$attachment = false;
check(bis_noindex_attachment_pages(array('index' => true)) === array('index' => true), 'Normal page robots directives are preserved');

$posts = array(
    759 => (object) array('post_name' => 'obshcheobmennaya-ventilyatsiya', 'post_parent' => 756),
    756 => (object) array('post_name' => 'kompleks-puskonaladochnykh-rabot-pnr-inzhenernykh-sistem', 'post_parent' => 0),
    123 => (object) array('post_name' => 'obshcheobmennaya-ventilyatsiya', 'post_parent' => 456),
    456 => (object) array('post_name' => 'other', 'post_parent' => 0),
);
function get_post($id) { return $GLOBALS['posts'][$id] ?? null; }
foreach ($posts as $id => $post) {
    $post->post_type = 'bis_service';
    $post->post_content = '<!-- wp:paragraph --><p>Intro</p><!-- /wp:paragraph --><!-- wp:cover --><div>Cover</div><!-- /wp:cover --><!-- wp:paragraph --><p>Details</p><!-- /wp:paragraph -->';
}
$meta = array();
function get_post_meta($id, $key, $single = false) { return $GLOBALS['meta'][$id][$key] ?? ''; }
function metadata_exists($type, $id, $key) { return isset($GLOBALS['meta'][$id][$key]); }
function add_post_meta($id, $key, $value, $unique = false) {
    if ($unique && metadata_exists('post', $id, $key)) return false;
    $GLOBALS['meta'][$id][$key] = $value; return true;
}
function update_post_meta($id, $key, $value) { $GLOBALS['meta'][$id][$key] = $value; return true; }
function wp_slash($value) { return $value; }
function clean_post_cache($id) {}
$locked = false;
function wp_check_post_lock($id) { return $GLOBALS['locked']; }
$updates = 0;
$fail_update = false;
function wp_update_post($data, $error = false) {
    if ($GLOBALS['fail_update']) return 0;
    $GLOBALS['updates']++;
    $GLOBALS['posts'][$data['ID']]->post_content = $data['post_content'];
    return $data['ID'];
}
function is_wp_error($value) { return false; }
function get_post_field($field, $id, $context = 'display') { return get_post($id)->$field; }
// Minimal parser for the top-level test fixture and the generated pattern.
function parse_blocks($content) {
    preg_match_all('~<!-- wp:(paragraph|cover|heading)\b[^>]*-->.*?<!-- /wp:\1 -->|<!-- wp:bis/photo-slider .*? /-->~s', $content, $matches);
    return array_map(function ($raw) {
        preg_match('~<!-- wp:([^ ]+)~', $raw, $name);
        return array('blockName' => strpos($name[1], '/') === false ? 'core/' . $name[1] : $name[1], 'raw' => $raw);
    }, $matches[0]);
}
function serialize_blocks($blocks) { return implode('', array_column($blocks, 'raw')); }

check(bis_service_needs_pnr_presentation(759, '<p>Intro</p>'), 'Presentation is enabled on the requested service');
check(!bis_service_needs_pnr_presentation(123, ''), 'Other service with same slug is unaffected');
check(!bis_service_needs_pnr_presentation(759, 'bis-landing-carousel'), 'Gallery inserted in editor prevents duplicate rendering');
$block = bis_pnr_gallery_blocks();
check(has_block('bis/photo-slider', $block), 'PNR pattern is an editable carousel block');
check(!bis_service_needs_pnr_presentation(759, $block), 'Editable custom block replaces default presentation');
$attributes = json_decode(substr($block, strlen('<!-- wp:bis/photo-slider '), -strlen(' /-->')), true);
$gallery = bis_render_photo_slider($attributes);
check(bis_service_needs_pnr_presentation(756, '<p>Intro</p>'), 'Presentation is enabled on the parent PNR service');
check(substr_count($gallery, '<figure class="wp-block-image ') === 3, 'Gallery contains exactly three photo slides');
check(substr_count($gallery, '<figcaption') === 3, 'Every slide has editable text');
foreach (array('diagnostics', 'adjustment', 'automation') as $filename) {
    $image = $filename . '.webp';
    check(is_file(__DIR__ . '/../wp-theme/assets/img/pnr-photos/' . $image), 'Photo is packaged: ' . $image);
    check(strpos($gallery, '/pnr-photos/' . $image) !== false, 'Gallery references photo: ' . $image);
}
$custom = bis_render_photo_slider(array('slides' => array(
    array('id' => 19, 'url' => 'https://example.com/old.jpg', 'title' => 'Photo & text', 'description' => "Line 1\nLine 2", 'alt' => 'Image "alt"'),
    array('url' => 'javascript:alert(1)', 'title' => 'Invalid image'),
    array('url' => 'https://example.com/second.jpg', 'title' => '<script>alert(1)</script>', 'alt' => '" onerror="alert(1)'),
    array('description' => 'Incomplete slide'),
    'invalid',
)));
check(substr_count($custom, '<figure class="wp-block-image ') === 2, 'Only slides with valid photographs render');
check(strpos($custom, 'https://example.com/media/19.jpg') !== false, 'Media library image resolves by attachment ID');
check(strpos($custom, 'Photo &amp; text') !== false && strpos($custom, 'Image &quot;alt&quot;') !== false, 'Slide text and alt are escaped');
check(strpos($custom, '<script>') === false && strpos($custom, 'javascript:') === false, 'Unsafe slide content cannot inject scripts');
check(bis_render_photo_slider(array('slides' => array())) === '', 'Unconfigured slider renders nothing');
$original = $posts[759]->post_content;
check(!bis_materialize_pnr_presentation(759) && $updates === 0, 'Unauthorized editors cannot migrate the article');
$can_edit = true;
$locked = true;
check(!bis_materialize_pnr_presentation(759) && $updates === 0, 'Locked article is not overwritten');
$locked = false;
$fail_update = true;
check(!bis_materialize_pnr_presentation(759), 'Failed migration remains retryable');
check(bis_service_needs_pnr_presentation(759, $posts[759]->post_content), 'Public fallback remains after failed migration');
$fail_update = false;
check(bis_materialize_pnr_presentation(759) && $updates === 1, 'Existing service slider is saved as a real editable block');
check(get_post_meta(759, '_bis_pnr_content_before_slider', true) === $original, 'Original article is backed up');
check(strpos($posts[759]->post_content, '<div>Cover</div>') < strpos($posts[759]->post_content, '<!-- wp:bis/photo-slider '), 'Slider follows the existing introductory cover');
check(strpos($posts[759]->post_content, '<!-- wp:bis/photo-slider ') < strpos($posts[759]->post_content, '<p>Details</p>'), 'Remaining article is preserved after slider');
check(!bis_materialize_pnr_presentation(759) && $updates === 1, 'Repeated admin visits do not duplicate or overwrite the slider');
$posts[759]->post_content = $original;
check(!bis_service_needs_pnr_presentation(759, $original), 'Deleting the managed slider does not recreate it');
$posts[756]->post_content = $block;
check(bis_materialize_pnr_presentation(756) && $updates === 1, 'Already edited slider is left intact');
check(!bis_materialize_pnr_presentation(123), 'Other services are never migrated');
echo "Landing page and attachment checks passed\n";
