<?php
/** Run: php tests/video-slider-image-seo.php. No database, API or browser required. */
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL);
set_error_handler(function ($level, $message, $file, $line) { throw new ErrorException($message, 0, $level, $file, $line); });
define('ABSPATH', __DIR__);
$GLOBALS['meta'] = array();
$GLOBALS['shortcodes'] = array();
$GLOBALS['filters'] = array();
$GLOBALS['page_id'] = 42;
$GLOBALS['singular'] = true;
$GLOBALS['protected'] = false;
$GLOBALS['admin'] = false;
function add_action(...$args) {}
function add_filter($hook, $callback, ...$args) { $GLOBALS['filters'][$hook] = $callback; }
function apply_filters($hook, $value, ...$args) { return isset($GLOBALS['filters'][$hook]) ? call_user_func($GLOBALS['filters'][$hook], $value, ...$args) : $value; }
function add_shortcode($name, $callback) { $GLOBALS['shortcodes'][$name] = $callback; }
function get_post_meta($id, $key, $single) { return $GLOBALS['meta'][$id][$key] ?? ''; }
function update_post_meta($id, $key, $value) { $GLOBALS['meta'][$id][$key] = $value; }
function delete_post_meta($id, $key) { unset($GLOBALS['meta'][$id][$key]); }
function wp_parse_args($args, $defaults) { return array_merge($defaults, $args); }
function shortcode_atts($defaults, $atts, ...$args) { return array_intersect_key($atts, $defaults) + $defaults; }
function absint($value) { return abs((int) $value); }
function wp_get_upload_dir() { return array('baseurl' => 'https://images.test/uploads'); }
function wp_get_attachment_url($id) { return $id >= 100 && $id <= 105 ? 'https://images.test/image-' . ($id - 100) . '.webp' : false; }
function wp_get_attachment_metadata($id) { return array('width' => 640, 'height' => 1137); }
function get_post_mime_type($id) { return 'image/webp'; }
function trailingslashit($value) { return rtrim($value, '/') . '/'; }
function sanitize_text_field($value) { return trim(preg_replace('/\s+/', ' ', strip_tags((string) $value))); }
function sanitize_textarea_field($value) { return trim(strip_tags((string) $value)); }
function wp_strip_all_tags($value) { return strip_tags($value); }
function __($value, ...$args) { return $value; }
function esc_attr($value) { return htmlspecialchars((string) $value, ENT_QUOTES); }
function esc_html($value) { return esc_attr($value); }
function esc_textarea($value) { return esc_attr($value); }
function esc_html_e($value, ...$args) { echo esc_html($value); }
function esc_attr_e($value, ...$args) { echo esc_attr($value); }
function esc_url_raw($value) { return (string) $value; }
function esc_url($value) { return esc_attr($value); }
function plugin_dir_url($file) { return 'https://site.test/assets/'; }
function wp_register_style(...$args) {}
function wp_register_script(...$args) {}
function wp_enqueue_style(...$args) {}
function wp_enqueue_script(...$args) {}
function wp_generate_uuid4() { return 'fixture-slider'; }
function wp_json_encode($value, $flags = 0) { return json_encode($value, $flags); }
function get_the_title($id) { return $id === 42 ? 'ป้ายโรลอัพ' : 'Other page'; }
function get_permalink($id) { return 'https://site.test/page/' . $id . '/'; }
function get_queried_object_id() { return $GLOBALS['page_id']; }
function is_singular($type = null) { return $GLOBALS['singular']; }
function is_admin() { return $GLOBALS['admin']; }
function post_password_required($id = null) { return $GLOBALS['protected']; }
function current_user_can(...$args) { return true; }
function wp_unslash($value) { return $value; }
function wp_verify_nonce($nonce, $action) { return $nonce === 'valid'; }
function wp_parse_url($url) { return parse_url($url); }
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); echo "PASS: $message\n"; }

require getenv('TT_VIDEO_MODULE') ?: dirname(__DIR__) . '/modules/tumtook-video-howtoknow-slider/tumtook-video-howtoknow-slider.php';
$plugin = $GLOBALS['shortcodes']['video_how_to_slider'][0];
$images = array();
for ($i = 0; $i < 6; $i++) $images[] = array('image_id' => 100 + $i, 'image_url' => '', 'heading' => $i === 3 ? "ติดตั้ง\nได้ง่าย" : '', 'alt' => $i === 0 ? 'ป้ายโรลอัพโปรโมชั่นหน้าร้าน' : '');
$GLOBALS['meta'][42][Video_Howtoknow_Slider_Plugin::META_KEY] = array('images' => $images, 'video' => array('video_url' => 'https://images.test/demo.mp4', 'poster_url' => 'https://images.test/poster.webp'));
$GLOBALS['meta'][101]['_wp_attachment_image_alt'] = 'การม้วนเก็บแผ่นภาพ';
$legacy_images = array();
for ($i = 0; $i < 6; $i++) $legacy_images[] = array('@type' => 'ImageObject', 'contentUrl' => wp_get_attachment_url(100 + $i), 'name' => $i === 2 ? 'วิธีกางป้ายโรลอัพและยึดเสาตั้ง' : '');
$legacy = '<section class="old-six-image-section">old image section</section><script type="application/ld+json" id="rollup-highlights-schema">' . json_encode(array('@type' => 'ImageGallery', 'image' => $legacy_images)) . '</script><script>/* old client-side alt updater */</script>';
$GLOBALS['meta'][42]['_elementor_data'] = json_encode(array(array('elType' => 'container', 'elements' => array(array('widgetType' => 'html', 'settings' => array('html' => $legacy))))));
$html = $plugin->render_shortcode(array('page_id' => 42));
if (getenv('TT_VIDEO_FIXTURE')) { echo $html; exit; }

$dom = new DOMDocument();
$previous_libxml = libxml_use_internal_errors(true);
$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
libxml_clear_errors();
libxml_use_internal_errors($previous_libxml);
$xpath = new DOMXPath($dom);
$nodes = $xpath->query('//img[contains(@class,"video-rollup-video-card__image")]');
check($nodes->length === 6, 'Exactly six original carousel images remain in server HTML, without an extra image section');
$alts = array(); $urls = array();
foreach ($nodes as $node) { $alts[] = $node->getAttribute('alt'); $urls[] = $node->getAttribute('src'); }
check(count(array_filter($alts)) === 6, 'All six images have non-empty alt text before JavaScript runs');
check($alts[0] === 'ป้ายโรลอัพโปรโมชั่นหน้าร้าน' && $alts[1] === 'การม้วนเก็บแผ่นภาพ', 'Explicit alt and attachment alt are respected');
check($alts[2] === 'วิธีกางป้ายโรลอัพและยึดเสาตั้ง', 'Existing descriptions migrate from the old Elementor schema automatically');
check($alts[3] === 'ติดตั้ง ได้ง่าย' && $alts[4] === 'ป้ายโรลอัพ — ภาพที่ 5', 'Headings and page context fill remaining image descriptions');
check($xpath->query('//video')->length === 1 && $xpath->query('//article[@data-slide]')->length === 7, 'Existing video and all seven carousel cards remain unchanged');
$schema_nodes = $xpath->query('//script[@type="application/ld+json"]');
check($schema_nodes->length === 1, 'Only one ImageGallery schema is output for a rendered carousel');
$schema = json_decode($schema_nodes->item(0)->textContent, true);
check($schema['@type'] === 'ImageGallery' && array_column($schema['image'], 'contentUrl') === $urls, 'Schema references exactly the six image sources already shown in the carousel');
check(array_column($schema['image'], 'name') === $alts && $schema['primaryImageOfPage']['contentUrl'] === $urls[0], 'Schema descriptions match HTML alt and the first carousel image is primary');
check(strpos($plugin->render_shortcode(array('page_id' => 42)), 'application/ld+json') === false, 'Repeated shortcode instances cannot duplicate the schema');
check($GLOBALS['shortcodes']['tumtook_video_how_to_slider'][0] === $plugin, 'Both existing carousel shortcode aliases use the SEO changes');
class Widget { public $html; function __construct($html) { $this->html = $html; } function get_name() { return 'html'; } function get_settings($key) { return $this->html; } }
check($plugin->should_render_legacy_highlights(true, new Widget($legacy)) === false, 'The matching old section and its duplicate schema are removed from Elementor output');
check($plugin->should_render_legacy_highlights(true, new Widget('<p>Keep this content</p>')) === true, 'Unrelated Elementor HTML widgets remain intact');
$different = str_replace('image-0.webp', 'unrelated.webp', $legacy);
check($plugin->should_render_legacy_highlights(true, new Widget($different)) === true, 'A gallery with different images is not silently removed');
check($plugin->filter_social_image('https://site.test/old.webp') === $urls[0], 'Social image URL comes from the first image, not the video poster');
$presentation = (object) array('open_graph_images' => array(array('url' => 'https://site.test/old.webp', 'width' => 9999, 'height' => 9999)));
$presentation = $plugin->filter_yoast_presentation($presentation);
check(count($presentation->open_graph_images) === 1 && $presentation->open_graph_images[0]['url'] === $urls[0] && $presentation->open_graph_images[0]['width'] === 640, 'Yoast receives one correct image and its real dimensions instead of stale image metadata');
$other = (object) array('model' => (object) array('object_id' => 43), 'open_graph_images' => array(array('url' => 'keep.webp')));
check($plugin->filter_yoast_presentation($other)->open_graph_images[0]['url'] === 'keep.webp', 'Unrelated Yoast presentation contexts are not changed');
ob_start(); $plugin->render_open_graph(); $og = ob_get_clean();
check(substr_count($og, 'property="og:image"') === 1 && strpos($og, $urls[0]) !== false, 'Without an SEO plugin the module prints the preferred image once');
$GLOBALS['protected'] = true;
ob_start(); $plugin->render_open_graph(); $protected_og = ob_get_clean();
check($protected_og === '' && $plugin->filter_social_image('keep.webp') === 'keep.webp', 'Protected pages do not expose image metadata');
$GLOBALS['protected'] = false;
$GLOBALS['singular'] = false;
check($plugin->filter_social_image('keep.webp') === 'keep.webp', 'Archives do not inherit a page carousel image');
$GLOBALS['singular'] = true;
$GLOBALS['page_id'] = 99;
check($plugin->render_shortcode(array()) === '' && $plugin->filter_social_image('keep.webp') === 'keep.webp', 'Pages without configured media emit neither fake images nor schema');
$GLOBALS['page_id'] = 42;
$_POST = array('tumtook_video_howtoknow_page_nonce' => 'valid', 'tumtook_video_howtoknow_data' => array('images' => $images));
$_POST['tumtook_video_howtoknow_data']['images'][0]['alt'] = '<b>คำอธิบายที่บันทึกใหม่</b>';
$plugin->save_page_meta(42);
check($GLOBALS['meta'][42][Video_Howtoknow_Slider_Plugin::META_KEY]['images'][0]['alt'] === 'คำอธิบายที่บันทึกใหม่', 'Per-image alt fields save safely through the existing editor form');
define('WPSEO_VERSION', 'test');
ob_start(); $plugin->render_open_graph(); $og_with_yoast = ob_get_clean();
check($og_with_yoast === '', 'When Yoast is present the module does not print duplicate OG tags');
echo "All carousel image SEO checks passed.\n";
