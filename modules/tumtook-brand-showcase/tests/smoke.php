<?php
/** Run: php modules/tumtook-brand-showcase/tests/smoke.php (no database). */
if ('cli' !== PHP_SAPI) exit;
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) { throw new ErrorException($message, 0, $severity, $file, $line); });
define('ABSPATH', dirname(__DIR__, 6) . '/');
require ABSPATH . 'wp-includes/plugin.php';
require ABSPATH . 'wp-includes/shortcodes.php';

$GLOBALS['meta'] = array();
$GLOBALS['assets'] = array();
$GLOBALS['queried_id'] = 10;
$GLOBALS['singular'] = true;
$GLOBALS['can_edit'] = true;
$GLOBALS['checks'] = array();
function admin_url($path) { return '/wp-admin/' . $path; }
function nocache_headers() { $GLOBALS['no_cache_sent'] = true; }
function wp_send_json_success($data) { $GLOBALS['json_data'] = $data; }
function plugins_url($path, $file) { return '/' . $path; }
function trailingslashit($value) { return rtrim($value, '/') . '/'; }
function get_post_meta($id, $key, $single) { return $GLOBALS['meta'][$id][$key] ?? ''; }
function update_post_meta($id, $key, $value) { $GLOBALS['meta'][$id][$key] = $value; }
function delete_post_meta($id, $key) { unset($GLOBALS['meta'][$id][$key]); }
function wp_parse_args($args, $defaults) { return array_merge($defaults, $args); }
function wp_html_split($text) { return array($text); }
function wp_unslash($value) { return is_array($value) ? array_map('wp_unslash', $value) : stripslashes($value); }
function sanitize_text_field($value) { return trim(preg_replace('/\s+/', ' ', strip_tags((string) $value))); }
function sanitize_textarea_field($value) { return trim(strip_tags((string) $value)); }
function esc_url_raw($value) { return preg_match('/^javascript:/i', $value) ? '' : $value; }
function esc_attr($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function esc_url($value) { return esc_attr(esc_url_raw($value)); }
function esc_html($value) { return esc_attr($value); }
function esc_textarea($value) { return esc_attr($value); }
function __($value, $domain) { return $value; }
function esc_html_e($value, $domain) { echo esc_html($value); }
function esc_attr_e($value, $domain) { echo esc_attr($value); }
function wp_nonce_field($action, $name) { echo '<input type="hidden" name="' . esc_attr($name) . '" value="valid">'; }
function wp_verify_nonce($nonce, $action) { return 'valid' === $nonce; }
function current_user_can(...$args) { return $GLOBALS['can_edit']; }
function absint($value) { return abs((int) $value); }
function is_404() { return $GLOBALS['wp_query']->is_404; }
function status_header($status) { $GLOBALS['http_status'] = $status; }
function get_queried_object_id() { return $GLOBALS['queried_id']; }
function is_singular($type) { return $GLOBALS['singular']; }
function wp_parse_url($url, $component) { return parse_url($url, $component); }
function home_url($path) { return 'https://example.com' . $path; }
function get_permalink($id) { return home_url($GLOBALS['brand_paths'][$id] ?? '/other/'); }
function get_the_title($id) { return 'Brand ' . $id; }
function get_posts($args) {
	check($args['post_status'] === 'publish' && $args['has_password'] === false, 'Only publicly accessible pages are queried');
	return $GLOBALS['brand_ids'] ?? array();
}
function wp_attachment_is_image($id) { return $id === 200; }
function wp_get_attachment_image_url($id, $size) { return in_array($id, array(200, 202), true) ? '/images/brand-' . $id . '.webp' : false; }
function wp_get_upload_dir() { return array('baseurl' => '/images'); }
function wp_get_attachment_url($id) { return ''; }
function wp_generate_uuid4() { static $id = 0; return 'test-' . ++$id; }
function wp_register_style(...$args) {}
function wp_register_script(...$args) {}
function add_meta_box($id, ...$args) { $GLOBALS['meta_boxes'][] = $id; }
function wp_enqueue_style($handle) { $GLOBALS['assets']['styles'][] = $handle; }
function wp_enqueue_script($handle) { $GLOBALS['assets']['scripts'][] = $handle; }
function check($condition, $message) {
	if (!$condition) throw new RuntimeException($message);
	$GLOBALS['checks'][] = 'PASS: ' . $message;
}
function parse_html($html) {
	$doc = new DOMDocument();
	$previous = libxml_use_internal_errors(true);
	$doc->loadHTML('<?xml encoding="UTF-8">' . $html);
	libxml_clear_errors();
	libxml_use_internal_errors($previous);
	return new DOMXPath($doc);
}

require dirname(__DIR__) . '/tumtook-brand-showcase.php';
$plugin = $GLOBALS['shortcode_tags']['tumtook_brand_showcase'][0];
$key = Tumtook_Brand_Showcase_Plugin::META_KEY;
$GLOBALS['meta'][10][$key] = array('title' => '', 'slides' => array(
	array('image_url' => '/images/sample.webp', 'alt' => 'Karaked', 'link_url' => '#karaked'),
	array('image_url' => '/images/sample.webp', 'alt' => 'นัวนิยม', 'link_url' => '#nuaniyom'),
));
$legacy = do_shortcode('[tumtook_brand_showcase]');
check(substr_count($legacy, 'data-slide>') === 2 && strpos($legacy, 'ttbs-showcase--cards') === false, 'Existing shortcode retains the classic layout and images');
$html = do_shortcode('[tumtook_brand_showcase layout="cards"]');
check(strpos($html, 'ttbs-showcase--cards') !== false && strpos($html, '>Karaked</h3>') !== false, 'Existing data can use portrait cards with alt text as the name fallback');
check(strpos($html, 'ttbs-showcase__card-link-icon') === false, 'Cards omit the classic overlay arrow button');
check(in_array('tumtook-brand-showcase', $GLOBALS['assets']['styles'], true)
	&& in_array('tumtook-brand-showcase', $GLOBALS['assets']['scripts'], true), 'Cards enqueue slider styles and behavior');
check(strpos(do_shortcode('[tumtook_brand_showcase layout="unknown"]'), 'ttbs-showcase--cards') === false, 'An unsupported layout falls back to the classic design');
check(strpos(do_shortcode('[tumtook_brand_showCase layout="cards"]'), 'ttbs-showcase--cards') !== false, 'The legacy shortcode alias supports cards');

$_POST = array('tumtook_brand_showcase_nonce' => 'valid', 'tumtook_brand_showcase_data' => array('title' => '', 'slides' => array(
	array('image_url' => '/images/sample.webp', 'alt' => 'ถ้วยกระดาษ', 'link_url' => '#karaked', 'brand_name' => '<b>Karaked</b>', 'description' => "ถ้วยกระดาษพิมพ์ลายใส่อาหาร\n<b>สั่งผลิตได้</b>"),
	array('image_url' => '/images/sample.webp', 'alt' => '', 'link_url' => '#nuaniyom', 'brand_name' => 'นัวนิยม', 'description' => 'เดลิเวอรี่เซ็ต ถ้วยกระดาษ กระดาษรองอาหาร และถุงกระดาษ'),
	array('image_url' => '/images/sample.webp', 'alt' => '', 'link_url' => '', 'brand_name' => 'Chuga Rest', 'description' => 'ถ้วยกระดาษใส่ซุปไม่มีลิงก์'),
	array('image_url' => '/images/sample.webp', 'alt' => '', 'link_url' => 'javascript:alert(1)', 'brand_name' => 'โกโก้สยาม', 'description' => ''),
)));
$plugin->save_page_meta(20);
$saved = $GLOBALS['meta'][20][$key];
check($saved['slides'][0]['brand_name'] === 'Karaked' && $saved['slides'][0]['description'] === "ถ้วยกระดาษพิมพ์ลายใส่อาหาร\nสั่งผลิตได้", 'Save sanitizes the brand name and preserves description line breaks');
check(count($saved['slides']) === 6 && $saved['slides'][3]['link_url'] === '', 'Save preserves six slide slots and removes unsafe URLs');
$html = do_shortcode('[tumtook_brand_showcase page_id="20" layout="cards"]');
$xpath = parse_html($html);
check($xpath->query('//article/a[@class="ttbs-brand-card"]')->length === 2, 'Each linked card uses one anchor wrapping its content');
check($xpath->query('//a[@class="ttbs-brand-card"]/div/img')->length === 2
	&& $xpath->query('//a[@class="ttbs-brand-card"]//h3')->length === 2
	&& $xpath->query('//a[@class="ttbs-brand-card"]//p')->length === 2, 'Images, names and descriptions are all inside the card link');
check($xpath->query('//a//a | //a[@class="ttbs-brand-card"]//button')->length === 0, 'Card links contain no nested interactive controls');
check($xpath->query('//article/div[@class="ttbs-brand-card"]')->length === 2, 'Cards without safe URLs render as non-link content');
check($xpath->query('//p[@class="ttbs-brand-card__description"]')->length === 3, 'An empty description adds no empty paragraph');
check(strpos(do_shortcode('[tumtook_brand_showcase page_id="20"]'), 'ttbs-brand-card__name') === false, 'New text fields do not appear in the classic design');
check($GLOBALS['meta'][20][$key] === $saved, 'Rendering both designs does not change saved data');

$GLOBALS['singular'] = false;
check(strpos(do_shortcode('[tumtook_brand_showcase page_id="20" layout="cards"]'), '>นัวนิยม</h3>') !== false, 'Explicit page_id reuses source cards outside a page context');
check(do_shortcode('[tumtook_brand_showcase layout="cards"]') === '', 'A template with no source shows no unrelated cards');
check(do_shortcode('[tumtook_brand_showcase page_id="999" layout="cards"]') === '', 'An empty source renders nothing');
$html = do_shortcode('[tumtook_brand_showcase page_id="20"] [tumtook_brand_showcase page_id="20" layout="cards"]');
preg_match_all('/id="(ttbs-showcase-[^"]+)"/', $html, $ids);
check(count(array_unique($ids[1])) === 2, 'The same source can render both designs with separate slider IDs');

$_POST['tumtook_brand_showcase_nonce'] = 'invalid';
$_POST['tumtook_brand_showcase_data']['slides'][0]['brand_name'] = 'Changed';
$plugin->save_page_meta(20);
check($GLOBALS['meta'][20][$key] === $saved, 'An invalid nonce cannot overwrite the new fields');
$_POST['tumtook_brand_showcase_nonce'] = 'valid';
$GLOBALS['can_edit'] = false;
$plugin->save_page_meta(20);
check($GLOBALS['meta'][20][$key] === $saved, 'A user without edit permission cannot overwrite the new fields');
ob_start(); $plugin->render_page_meta_box((object) array('ID' => 20)); $admin = ob_get_clean();
check(strpos($admin, '[tumtook_brand_showcase source=&quot;page&quot; page_id=&quot;20&quot; layout=&quot;cards&quot;]') !== false, 'The editor shows a copyable cards shortcode for its source page');
check(substr_count($admin, '][brand_name]') === 6 && substr_count($admin, '][description]') === 6, 'The editor includes brand and description inputs for every slide');

$GLOBALS['can_edit'] = true;
$brand_key = Tumtook_Brand_Showcase_Plugin::BRAND_IMAGE_KEY;
$_POST = array('tumtook_brand_image_nonce' => 'valid', 'tumtook_brand_image_id' => '200');
$GLOBALS['brand_paths'][40] = '/brand/';
$GLOBALS['brand_paths'][41] = '/brands/example/';
$GLOBALS['brand_paths'][42] = '/brand/example/';
$GLOBALS['meta_boxes'] = array();
do_action('add_meta_boxes', 'post', (object) array('ID' => 42));
do_action('add_meta_boxes', 'page', (object) array('ID' => 40));
do_action('add_meta_boxes', 'page', (object) array('ID' => 42));
check($GLOBALS['meta_boxes'] === array('tumtook-brand-showcase-page', 'tumtook-brand-showcase-image'),
	'The WordPress editor hook registers the image picker only for a brand page');
foreach (array(40, 41, 42) as $id) {
	$plugin->save_page_meta($id);
}
check(empty($GLOBALS['meta'][40][$brand_key]) && empty($GLOBALS['meta'][41][$brand_key])
	&& $GLOBALS['meta'][42][$brand_key] === 200, 'Only a page under /brand/ can save a showcase image');
$_POST['tumtook_brand_image_id'] = '201';
$plugin->save_page_meta(42);
check($GLOBALS['meta'][42][$brand_key] === 200, 'A non-image attachment cannot replace an existing image');
$_POST['tumtook_brand_image_id'] = '';
$plugin->save_page_meta(42);
check(empty($GLOBALS['meta'][42][$brand_key]), 'Clearing the picker removes the showcase image reference');

$GLOBALS['brand_ids'] = range(40, 54);
for ($id = 42; $id <= 54; $id++) {
	$GLOBALS['brand_paths'][$id] = '/brand/example-' . $id . '/';
	$GLOBALS['meta'][$id][$brand_key] = 200;
}
$GLOBALS['meta'][42][$brand_key] = 201;
$html = do_shortcode('[tumtook_brand_showcase page_id="20" layout="cards"]');
preg_match_all('~href="https://example.com/brand/example-(\d+)/"~', $html, $brand_links);
check(count($brand_links[1]) === 8 && count(array_unique($brand_links[1])) === 8, 'The showcase shows at most eight distinct eligible brands with page links');
check(!in_array('42', $brand_links[1], true), 'An invalid attachment cannot appear in the showcase');
$GLOBALS['brand_ids'] = array(42, 43);
check(substr_count(do_shortcode('[tumtook_brand_showcase page_id="20"]'), 'data-slide>') === 1, 'The showcase renders one card when only one valid brand exists');
check(strpos(do_shortcode('[tumtook_brand_showcase source="page" page_id="20" layout="cards"]'), '>นัวนิยม</h3>') !== false, 'The explicit page source retains the saved slides');
$GLOBALS['brand_ids'] = array(43, 44);
$GLOBALS['meta'][44][$brand_key] = 202;
$xpath = parse_html(do_shortcode('[tumtook_brand_showcase source="brands" page_id="20"]'));
foreach (array(43 => 200, 44 => 202) as $brand_id => $image_id) {
	$url = 'https://example.com/brand/example-' . $brand_id . '/';
	$src = '/images/brand-' . $image_id . '.webp';
	$matching_cards = $xpath->query('//article[.//a[@href="' . $url . '"]/img[@src="' . $src . '"] and .//button[@data-card-link="' . $url . '"]]');
	check($matching_cards->length === 1, 'Brand ' . $brand_id . ' uses its own image and permalink for both the image link and arrow');
}
check(strpos(do_shortcode('[tumtook_brand_showCase]'), 'data-ttbs-random-url="/wp-admin/admin-ajax.php"') !== false,
	'The random shortcode requests new slides after page load');
check(strpos(do_shortcode('[tumtook_brand_showcase source="page" page_id="20"]'), 'data-ttbs-random-url') === false,
	'An explicitly selected page keeps its configured slides');
$_POST = array('layout' => 'cards');
do_action('wp_ajax_nopriv_tumtook_brand_showcase_random');
check(!empty($GLOBALS['no_cache_sent']) && substr_count($GLOBALS['json_data'], 'data-slide>') === 2
	&& strpos($GLOBALS['json_data'], 'ttbs-brand-card') !== false, 'The public request serves fresh slides in the requested layout');
$GLOBALS['brand_ids'] = array();

$GLOBALS['wp_query'] = (object) array('is_404' => true);
$_SERVER['REQUEST_URI'] = '/brand/missing/';
check(apply_filters('template_include', '404.php') === '404.php' && is_404(), 'A missing individual brand keeps its original 404');
$_SERVER['REQUEST_URI'] = '/brand/?test=1';
check(basename(apply_filters('template_include', '404.php')) === 'brand-index.php'
	&& $GLOBALS['http_status'] === 200 && !is_404(), 'The missing brand index uses the showcase directory template');
check(apply_filters('template_include', 'page.php') === 'page.php', 'An existing brand index keeps its template');

if (in_array('--preview', $argv, true)) {
	// A fixture for browser checks; no database or site content is changed.
	$GLOBALS['meta'][20][$key]['slides'][0]['description'] = 'ถ้วยกระดาษพิมพ์ลายใส่อาหาร';
	$GLOBALS['meta'][20][$key]['slides'][2]['link_url'] = '#chuga';
	$GLOBALS['meta'][20][$key]['slides'][3]['link_url'] = '#cocoa';
	$GLOBALS['meta'][20][$key]['slides'][3]['description'] = 'ถ้วยกระดาษใส่แกงสำหรับเดลิเวอรี่';
	$GLOBALS['meta'][20][$key]['slides'][4] = $GLOBALS['meta'][20][$key]['slides'][1];
	$GLOBALS['meta'][20][$key]['slides'][5] = $GLOBALS['meta'][20][$key]['slides'][0];
	echo '<!doctype html><html lang="th"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
	echo '<link rel="stylesheet" href="/assets/css/tumtook-brand-showcase.css">';
	echo '<style>body{margin:0;padding:18px 15px;font-family:sans-serif}main{max-width:1180px;margin:auto}.narrow{width:360px;max-width:100%;margin-top:60px}</style><main>';
	echo do_shortcode('[tumtook_brand_showcase page_id="20" layout="cards"]');
	echo '<div class="narrow">' . do_shortcode('[tumtook_brand_showcase page_id="20" layout="cards"]') . '</div>';
	echo '</main><script src="/assets/js/tumtook-brand-showcase.js"></script></html>';
} else {
	echo implode("\n", $GLOBALS['checks']) . "\n";
}
