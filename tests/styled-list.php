<?php
function add_action(...$args) {}
function get_template_directory_uri() { return 'https://example.com/theme'; }
function bis_get_asset_version($path) { return '1.0'; }
function wp_register_script(...$args) {}
function wp_register_style(...$args) {}
function wp_localize_script($handle, $name, $data) { $GLOBALS['editor_config'] = $data; }
function register_block_type($name, $args) { $GLOBALS['registered_block'] = array($name, $args); }
function sanitize_textarea_field($value) { return strip_tags($value); }
function esc_html($value) { return htmlspecialchars($value, ENT_QUOTES); }
function get_block_wrapper_attributes($attrs) {
    $html = array();
    foreach ($attrs as $name => $value) $html[] = $name . '="' . esc_html($value) . '"';
    return implode(' ', $html);
}
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }
require __DIR__ . '/../wp-theme/inc/styled-list.php';
bis_register_styled_list_block();
if (($argv[1] ?? '') === '--config') {
    echo json_encode($editor_config, JSON_UNESCAPED_UNICODE);
    exit;
}
check($registered_block[0] === 'bis/styled-list', 'Styled list registered for the editor');
check($registered_block[1]['style'] === 'bis-styled-list', 'Frontend style registered with block');
check(count($editor_config['settings']) === 7, 'All appearance controls supplied to the editor');
$html = bis_render_styled_list(array('items' => array('Первый пункт', '', '0', 'Третий пункт')));
check(strpos($html, '<ol ') === 0 && substr_count($html, '<li ') === 3, 'Default list is ordered and blank items are omitted');
check(strpos($html, 'aria-hidden="true">3</span>') !== false, 'Numbering follows visible items');
check(strpos($html, 'bis-styled-list--layout-bars') !== false, 'Default layout is full-width rows');
$custom = bis_render_styled_list(array('marker' => 'check', 'layout' => 'compact', 'markerColor' => 'accent', 'rowColor' => 'dark', 'textSize' => 'large', 'spacing' => 'loose', 'items' => array('A & B', '<script>alert(1)</script>')));
check(strpos($custom, '<ul ') === 0 && substr_count($custom, '✓') === 2, 'Unordered list uses selected symbol');
foreach (array('layout-compact', 'markerColor-accent', 'rowColor-dark', 'textSize-large', 'spacing-loose') as $class) {
    check(strpos($custom, 'bis-styled-list--' . $class) !== false, 'Selected setting is reflected in markup: ' . $class);
}
check(strpos($custom, 'A &amp; B') !== false && strpos($custom, '<script>') === false, 'Text safely escaped');
$invalid = bis_render_styled_list(array('marker' => '" onmouseover="alert(1)', 'layout' => array(), 'items' => array('Item', null, array('bad'))));
check(strpos($invalid, 'onmouseover') === false && strpos($invalid, 'bis-styled-list--marker-number') !== false, 'Invalid styles fall back to trusted settings');
check(bis_render_styled_list(array('items' => array('', '  '))) === '', 'Empty list produces no markup');
$colored = bis_render_styled_list(array('items' => array('Item'), 'markerBackground' => '#ffffff', 'rowBackground' => '#102030', 'rowForeground' => '#abcDEF', 'markerSize' => 'large'));
check(strpos($colored, '--list-marker-bg:#ffffff') !== false && strpos($colored, '--list-marker-text:#0d1118') !== false, 'Custom background has readable default text');
check(strpos($colored, '--list-row-bg:#102030') !== false && strpos($colored, '--list-row-text:#abcdef') !== false, 'Custom row and text colors render safely');
check(strpos($colored, 'bis-styled-list--markerSize-large') !== false, 'Marker size rendered');
check(bis_styled_list_color_style(array('markerBackground' => '#123456;position:fixed', 'rowForeground' => 'url(evil)')) === '', 'Invalid inline CSS is rejected');
check(bis_styled_list_color_style(array()) === '', 'Previously saved lists retain their appearance');
echo "Styled list checks passed\n";
