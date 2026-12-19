<?php
function add_action(...$args) {}
function add_filter(...$args) {}
function get_template_directory_uri() { return 'https://example.com/theme'; }
function esc_url($value) { return htmlspecialchars($value, ENT_QUOTES); }
function esc_attr($value) { return htmlspecialchars($value, ENT_QUOTES); }
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }

$attachment = false;
$media_status = 'publish';
$media_url = 'https://example.com/uploads/example.jpg';
$redirect = null;
function is_attachment() { return $GLOBALS['attachment']; }
function get_queried_object_id() { return 231; }
function get_post_status($id) { return $GLOBALS['media_status']; }
function current_user_can(...$args) { return false; }
function wp_get_attachment_url($id) { return $GLOBALS['media_url']; }
function wp_redirect($url, $status, $by) {
    $GLOBALS['redirect'] = array($url, $status, $by);
    // Avoid exiting the test process after recording the redirect.
    return false;
}
require __DIR__ . '/../wp-theme/inc/media.php';
require __DIR__ . '/../wp-theme/inc/landing-patterns.php';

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
check(bis_service_needs_pnr_presentation(759, '<p>Intro</p>'), 'Presentation is enabled on the requested service');
check(!bis_service_needs_pnr_presentation(123, ''), 'Other service with same slug is unaffected');
check(!bis_service_needs_pnr_presentation(759, 'bis-landing-carousel'), 'Gallery inserted in editor prevents duplicate rendering');
$gallery = bis_pnr_gallery_blocks();
check(substr_count($gallery, '<!-- wp:image ') === 20, 'Gallery contains all 20 presentation slides');
for ($index = 1; $index <= 20; $index++) {
    $image = sprintf('%02d.webp', $index);
    check(is_file(__DIR__ . '/../wp-theme/assets/img/pnr-slides/' . $image), 'Presentation slide is packaged: ' . $image);
    check(strpos($gallery, '/pnr-slides/' . $image) !== false, 'Gallery references slide: ' . $image);
}
echo "Landing page and attachment checks passed\n";
