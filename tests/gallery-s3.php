<?php
function add_action(...$a) {}
function add_filter(...$a) {}
function get_option($k,$d='') { return $d; }
function bis_get_runtime_setting($k,$d='') { return $d; }
require __DIR__.'/../wp-theme/inc/gallery-s3.php';
$config=['endpoint'=>'https://s3.example.com','region'=>'us-east-1','bucket'=>'photos','access_key'=>'example','secret_key'=>'secret','public_url'=>'https://cdn.example.com'];
$url=bis_s3_presign($config,'PUT','gallery/a b.jpg',900,1600000000);
parse_str(parse_url($url,PHP_URL_QUERY),$q);
if (parse_url($url,PHP_URL_PATH)!=='/photos/gallery/a%20b.jpg' || $q['X-Amz-Expires']!=='900' || $q['X-Amz-SignedHeaders']!=='host' || strlen($q['X-Amz-Signature'])!==64) throw new RuntimeException('Invalid presign');
if ($q['X-Amz-Signature']!=='1c2e8a80e1e1dbbbb0b1c9e7dc88eb5417f4a205551e6235062dba130503101d') throw new RuntimeException('Independent Python HMAC vector mismatch');
if ($url!==bis_s3_presign($config,'PUT','gallery/a b.jpg',900,1600000000)) throw new RuntimeException('Not deterministic');
if ($url===bis_s3_presign($config,'GET','gallery/a b.jpg',900,1600000000)) throw new RuntimeException('Method not signed');
$media_cases = array(
    array('x.mp4', 'video/mp4', 'video/mp4'),
    array('x.MOV', 'video/mp4', 'video/quicktime'),
    array('x.m4v', 'video/x-m4v', 'video/mp4'),
    array('x.HEIC', '', 'image/heic'),
    array('x.tiff', 'application/octet-stream', 'image/tiff'),
    array('x.png', 'image/apng', 'image/png'),
    array('x.gif', 'image/gif', 'image/gif'),
    array('x.svg', '', ''),
    array('x.html', 'application/octet-stream', ''),
    array('x.jpg', 'application/x-php', ''),
    array('x.jpg', 'video/mp4', ''),
);
foreach ($media_cases as list($name, $mime, $expected)) {
    if (bis_gallery_file_content_type($name, $mime) !== $expected) {
        throw new RuntimeException('Unexpected media type for ' . $name . ' with ' . $mime);
    }
}
if (!in_array('heic', bis_gallery_formats(true), true) || in_array('mov', bis_gallery_formats(true), true)) {
    throw new RuntimeException('Video covers must accept images only');
}
echo "S3 signing and file-type tests passed\n";
