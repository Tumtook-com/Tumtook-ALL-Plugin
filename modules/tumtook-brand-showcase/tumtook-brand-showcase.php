<?php
/**
 * Plugin Name: Tumtook brand showCase
 * Description: Display up to eight brand pages with showcase images in a random order in a showcase slider.
 * Version: 1.0.35
 * Author: Tumtook
 * Text Domain: tumtook-brand-showcase
 */

if (!defined('ABSPATH')) {
	exit;
}

final class Tumtook_Brand_Showcase_Plugin
{
	const META_KEY = '_tumtook_brand_showcase_data';
	const BRAND_IMAGE_KEY = '_tumtook_brand_showcase_image_id';
	const SHORTCODE = 'tumtook_brand_showcase';
	const VERSION = '1.0.35';
	const FONT_HANDLE = 'tumtook-kanit-font';
	const SLIDE_COUNT = 6;
	const MAX_BRAND_SLIDES = 8;

	private $rendered_page_ids = array();

	public function __construct()
	{
		add_action('add_meta_boxes', array($this, 'register_meta_boxes'), 10, 2);
		add_action('save_post_page', array($this, 'save_page_meta'));
		add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
		add_action('wp_ajax_tumtook_brand_showcase_random', array($this, 'send_random_slides'));
		add_action('wp_ajax_nopriv_tumtook_brand_showcase_random', array($this, 'send_random_slides'));
		add_filter('template_include', array($this, 'brand_index_template'));
		add_shortcode(self::SHORTCODE, array($this, 'render_shortcode'));
		add_shortcode('tumtook_brand_showCase', array($this, 'render_shortcode'));
	}

	public function register_meta_boxes($post_type, $post)
	{
		if ('page' !== $post_type || !$this->is_brand_page($post->ID)) {
			return;
		}

		add_meta_box(
			'tumtook-brand-showcase-image',
			__('รูป Brand Showcase', 'tumtook-brand-showcase'),
			array($this, 'render_brand_image_meta_box'),
			'page'
		);
	}

	public function brand_index_template($template)
	{
		if (!is_404()) {
			return $template;
		}

		$request_path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
		$index_path = wp_parse_url(home_url('/brand/'), PHP_URL_PATH);
		if (!is_string($request_path) || rtrim($request_path, '/') !== rtrim($index_path, '/')) {
			return $template;
		}

		// Supply a directory when WordPress has no authored page at /brand/.
		$GLOBALS['wp_query']->is_404 = false;
		status_header(200);
		add_filter('pre_get_document_title', static function () {
			return __('รวมผลงานแบรนด์', 'tumtook-brand-showcase') . ' | ' . get_bloginfo('name');
		});

		return __DIR__ . '/brand-index.php';
	}

	private function is_brand_page($post_id)
	{
		$path = wp_parse_url((string) get_permalink($post_id), PHP_URL_PATH);
		$brand_root = trailingslashit(wp_parse_url(home_url('/brand/'), PHP_URL_PATH));

		return is_string($path) && strpos($path, $brand_root) === 0 && rtrim($path, '/') !== rtrim($brand_root, '/');
	}

	public function render_brand_image_meta_box($post)
	{
		$image_id = absint(get_post_meta($post->ID, self::BRAND_IMAGE_KEY, true));
		$image_url = wp_get_attachment_image_url($image_id, 'medium');
		wp_nonce_field('tumtook_brand_image_' . $post->ID, 'tumtook_brand_image_nonce');
		?>
		<div class="ttbs-admin-field">
			<p><?php esc_html_e('เลือกรูปแนวตั้ง 4:5 สำหรับการ์ดบนหน้า Brand Showcase ระบบจะใช้ชื่อและลิงก์ของหน้านี้', 'tumtook-brand-showcase'); ?></p>
			<input type="hidden" class="ttbs-media-id" name="tumtook_brand_image_id" value="<?php echo esc_attr($image_id); ?>">
			<button type="button" class="button ttbs-upload"><?php esc_html_e('เลือกรูปหรืออัปโหลด', 'tumtook-brand-showcase'); ?></button>
			<button type="button" class="button ttbs-clear"><?php esc_html_e('เอารูปออก', 'tumtook-brand-showcase'); ?></button>
			<p><img class="ttbs-image-preview" style="max-width:180px;height:auto;<?php echo $image_url ? '' : 'display:none'; ?>" src="<?php echo esc_url((string) $image_url); ?>" alt=""></p>
		</div>
		<?php
	}

	private function save_brand_image($post_id)
	{
		$nonce = $_POST['tumtook_brand_image_nonce'] ?? '';
		$value = $_POST['tumtook_brand_image_id'] ?? null;
		if (!is_string($nonce) || !is_string($value)
			|| !wp_verify_nonce(wp_unslash($nonce), 'tumtook_brand_image_' . $post_id)
			|| !$this->is_brand_page($post_id)) {
			return;
		}

		if ('' === $value) {
			delete_post_meta($post_id, self::BRAND_IMAGE_KEY);
		} elseif (ctype_digit($value) && wp_attachment_is_image((int) $value)) {
			update_post_meta($post_id, self::BRAND_IMAGE_KEY, (int) $value);
		}
	}

	private function get_random_brand_slides()
	{
		$ids = get_posts(array(
			'post_type' => 'page',
			'post_status' => 'publish',
			'has_password' => false,
			'meta_key' => self::BRAND_IMAGE_KEY,
			'posts_per_page' => -1,
			'fields' => 'ids',
			'orderby' => 'none',
		));
		shuffle($ids);
		$slides = array();

		foreach ($ids as $id) {
			if (!$this->is_brand_page($id)) {
				continue;
			}

			$image_id = absint(get_post_meta($id, self::BRAND_IMAGE_KEY, true));
			$image_url = wp_get_attachment_image_url($image_id, 'large');
			if (!$image_url) {
				continue;
			}

			$slides[] = array(
				'image_url' => $image_url,
				'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true),
				'link_url' => get_permalink($id),
				'brand_name' => get_the_title($id),
				'description' => '',
			);
			if (count($slides) >= self::MAX_BRAND_SLIDES) {
				break;
			}
		}

		return $slides;
	}

	public function enqueue_admin_assets($hook)
	{
		global $post;

		if (('post.php' !== $hook && 'post-new.php' !== $hook) || !($post instanceof WP_Post) || 'page' !== $post->post_type || !$this->is_brand_page($post->ID)) {
			return;
		}

		$this->enqueue_kanit_font();

		wp_enqueue_media();
		wp_enqueue_script(
			'tumtook-brand-showcase-admin',
			plugin_dir_url(__FILE__) . 'assets/js/admin.js',
			array('jquery'),
			$this->get_asset_version('assets/js/admin.js'),
			true
		);
	}

	public function register_front_assets()
	{
		$this->register_kanit_font();

		wp_register_style(
			'tumtook-brand-showcase',
			plugin_dir_url(__FILE__) . 'assets/css/tumtook-brand-showcase.css',
			array(self::FONT_HANDLE),
			$this->get_asset_version('assets/css/tumtook-brand-showcase.css')
		);

		wp_register_script(
			'tumtook-brand-showcase',
			plugin_dir_url(__FILE__) . 'assets/js/tumtook-brand-showcase.js',
			array(),
			$this->get_asset_version('assets/js/tumtook-brand-showcase.js'),
			true
		);
	}

	private function enqueue_kanit_font()
	{
		$this->register_kanit_font();
		wp_enqueue_style(self::FONT_HANDLE);
	}

	private function register_kanit_font()
	{
		if (function_exists('tumtook_aio_register_kanit_font')) {
			tumtook_aio_register_kanit_font(self::FONT_HANDLE);
			return;
		}

		wp_register_style(
			self::FONT_HANDLE,
			'https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800&display=swap',
			array(),
			null
		);
	}

	private function get_asset_version($relative_path)
	{
		if (function_exists('tumtook_aio_asset_version')) {
			return tumtook_aio_asset_version(__FILE__, $relative_path, self::VERSION);
		}

		return self::VERSION;
	}

	private function get_default_slide()
	{
		return array(
			'image_id' => 0,
			'image_url' => '',
			'alt' => '',
			'link_url' => '',
			'brand_name' => '',
			'description' => '',
		);
	}

	private function get_default_data()
	{
		return array(
			'title' => __('ไอเดียจากแบรนด์จริง', 'tumtook-brand-showcase'),
			'subtitle' => __('แบรนด์แอสเซ็ทไอเดียภาพที่ปรับเครื่องมือ Tumtook', 'tumtook-brand-showcase'),
			'view_all_label' => __('ดูทั้งหมด', 'tumtook-brand-showcase'),
			'view_all_url' => '',
			'slides' => array_fill(0, self::SLIDE_COUNT, $this->get_default_slide()),
		);
	}

	private function normalize_media_url($attachment_id, $fallback_url = '')
	{
		$attachment_id = absint($attachment_id);
		$uploads = wp_get_upload_dir();

		if ($attachment_id) {
			$attachment_url = wp_get_attachment_url($attachment_id);

			if ($attachment_url) {
				return $attachment_url;
			}

			$attached_file = get_post_meta($attachment_id, '_wp_attached_file', true);

			if ($attached_file && !empty($uploads['baseurl'])) {
				return trailingslashit($uploads['baseurl']) . ltrim($attached_file, '/');
			}
		}

		return esc_url_raw($fallback_url);
	}

	private function get_page_data($post_id)
	{
		$saved = get_post_meta($post_id, self::META_KEY, true);
		$defaults = $this->get_default_data();
		$data = wp_parse_args(is_array($saved) ? $saved : array(), $defaults);

		$data['title'] = sanitize_text_field($data['title']);
		$data['subtitle'] = sanitize_text_field($data['subtitle']);
		$data['view_all_label'] = sanitize_text_field(isset($data['view_all_label']) ? $data['view_all_label'] : $defaults['view_all_label']);
		$data['view_all_url'] = esc_url_raw(isset($data['view_all_url']) ? $data['view_all_url'] : '');
		$data['slides'] = isset($data['slides']) && is_array($data['slides']) ? array_values($data['slides']) : array();

		for ($index = 0; $index < self::SLIDE_COUNT; $index++) {
			$slide = isset($data['slides'][$index]) && is_array($data['slides'][$index]) ? $data['slides'][$index] : array();
			$slide = wp_parse_args($slide, $this->get_default_slide());

			$data['slides'][$index] = array(
				'image_id' => absint($slide['image_id']),
				'image_url' => $this->normalize_media_url($slide['image_id'], $slide['image_url']),
				'alt' => sanitize_text_field($slide['alt']),
				'link_url' => esc_url_raw($slide['link_url']),
				'brand_name' => sanitize_text_field($slide['brand_name']),
				'description' => sanitize_textarea_field($slide['description']),
			);
		}

		return $data;
	}

	private function get_slides_for_page($post_id)
	{
		$data = $this->get_page_data($post_id);
		$slides = array();

		foreach ($data['slides'] as $slide) {
			if (empty($slide['image_url'])) {
				continue;
			}

			$slides[] = array(
				'image_url' => $slide['image_url'],
				'alt' => $slide['alt'],
				'link_url' => $slide['link_url'],
				'brand_name' => $slide['brand_name'],
				'description' => $slide['description'],
			);
		}

		return $slides;
	}

	public function save_page_meta($post_id)
	{
		if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $post_id)) {
			return;
		}

		$this->save_brand_image($post_id);
	}

	private function resolve_page_id($atts)
	{
		if (!empty($atts['page_id'])) {
			return absint($atts['page_id']);
		}

		if (is_singular('page')) {
			return get_queried_object_id();
		}

		return 0;
	}

	private function build_slider_markup($page_id, $slides, $args)
	{
		if (empty($slides)) {
			return '';
		}

		$args = wp_parse_args(
			$args,
			array(
				'title' => '',
				'subtitle' => '',
				'view_all_label' => '',
				'view_all_url' => '',
				'layout' => 'classic',
				'random' => false,
			)
		);

		wp_enqueue_style('tumtook-brand-showcase');
		wp_enqueue_script('tumtook-brand-showcase');

		$instance_id = 'ttbs-showcase-' . $page_id . '-' . wp_generate_uuid4();
		$is_cards = 'cards' === $args['layout'];

		ob_start();
		?>
		<section class="ttbs-showcase<?php echo $is_cards ? ' ttbs-showcase--cards' : ''; ?>" id="<?php echo esc_attr($instance_id); ?>" data-autoplay-delay="4500"
			<?php if ($args['random']): ?>data-ttbs-random-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>"<?php endif; ?>>
			<?php if (!empty($args['title']) || !empty($args['view_all_url'])): ?>
				<div class="ttbs-showcase__header">
					<?php if (!empty($args['title'])): ?>
						<h2 class="ttbs-showcase__title"><?php echo esc_html($args['title']); ?></h2>
					<?php endif; ?>
					<?php if (!empty($args['view_all_url'])): ?>
						<a class="ttbs-showcase__view-all" href="<?php echo esc_url($args['view_all_url']); ?>">
							<?php echo esc_html($args['view_all_label']); ?>
							<span class="ttbs-showcase__view-all-icon" aria-hidden="true">&rsaquo;</span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="ttbs-showcase__viewport" data-slider-track>
				<?php $this->render_slides($slides, $is_cards); ?>
			</div>

			<div class="ttbs-showcase__nav"
				aria-label="<?php esc_attr_e('Brand showcase controls', 'tumtook-brand-showcase'); ?>">
				<div class="ttbs-showcase__dots" data-slider-dots></div>
				<div class="ttbs-showcase__buttons">
					<button type="button" class="ttbs-showcase__button ttbs-showcase__button--prev" data-slider-prev
						aria-label="<?php esc_attr_e('Previous slide', 'tumtook-brand-showcase'); ?>">
						<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
							<path d="M14.5 6.5L9 12l5.5 5.5" />
						</svg>
					</button>
					<button type="button" class="ttbs-showcase__button ttbs-showcase__button--next" data-slider-next
						aria-label="<?php esc_attr_e('Next slide', 'tumtook-brand-showcase'); ?>">
						<svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
							<path d="M9.5 6.5L15 12l-5.5 5.5" />
						</svg>
					</button>
				</div>
			</div>
		</section>
		<?php

		return ob_get_clean();
	}

	public function send_random_slides()
	{
		nocache_headers();
		$is_cards = isset($_POST['layout']) && 'cards' === $_POST['layout'];
		ob_start();
		$this->render_slides($this->get_random_brand_slides(), $is_cards);
		wp_send_json_success(ob_get_clean());
	}

	private function render_slides($slides, $is_cards)
	{
		?>
	<?php foreach ($slides as $index => $slide): ?>
			<article class="ttbs-showcase__slide<?php echo 0 === $index ? ' is-active' : ''; ?>" data-slide>
				<?php if ($is_cards): ?>
					<?php $this->render_brand_card($slide); ?>
				<?php else: ?>
				<div class="ttbs-showcase__card">
					<?php if (!empty($slide['link_url'])): ?>
							<a class="ttbs-showcase__card-link" href="<?php echo esc_url($slide['link_url']); ?>" draggable="false"
								aria-label="<?php esc_attr_e('Open brand link', 'tumtook-brand-showcase'); ?>">
								<img class="ttbs-showcase__image" src="<?php echo esc_url($slide['image_url']); ?>"
									alt="<?php echo esc_attr($slide['alt']); ?>" loading="lazy" decoding="async" draggable="false" />
							</a>
						<button class="ttbs-showcase__card-link-icon" type="button"
							data-card-link="<?php echo esc_url($slide['link_url']); ?>"
							aria-label="<?php esc_attr_e('Open brand link', 'tumtook-brand-showcase'); ?>"></button>
						<?php else: ?>
							<img class="ttbs-showcase__image" src="<?php echo esc_url($slide['image_url']); ?>"
								alt="<?php echo esc_attr($slide['alt']); ?>" loading="lazy" decoding="async" draggable="false" />
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</article>
	<?php endforeach; ?>
		<?php
	}

	private function render_brand_card($slide)
	{
		$brand_name = '' !== $slide['brand_name'] ? $slide['brand_name'] : $slide['alt'];
		$has_link = !empty($slide['link_url']);
		?>
		<?php if ($has_link): ?>
			<a class="ttbs-brand-card" href="<?php echo esc_url($slide['link_url']); ?>" draggable="false"
				<?php if ('' === $brand_name && '' === $slide['description']): ?>aria-label="<?php esc_attr_e('Open brand link', 'tumtook-brand-showcase'); ?>"<?php endif; ?>>
		<?php else: ?>
			<div class="ttbs-brand-card">
		<?php endif; ?>
			<div class="ttbs-brand-card__media">
				<img class="ttbs-brand-card__image" src="<?php echo esc_url($slide['image_url']); ?>"
					alt="<?php echo esc_attr($slide['alt']); ?>" loading="lazy" decoding="async" draggable="false" />
			</div>
			<?php if ('' !== $brand_name || '' !== $slide['description']): ?>
				<div class="ttbs-brand-card__body">
					<?php if ('' !== $brand_name): ?>
						<h3 class="ttbs-brand-card__name"><?php echo esc_html($brand_name); ?></h3>
					<?php endif; ?>
					<?php if ('' !== $slide['description']): ?>
						<p class="ttbs-brand-card__description"><?php echo esc_html($slide['description']); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		<?php if ($has_link): ?>
			</a>
		<?php else: ?>
			</div>
		<?php endif; ?>
		<?php
	}

	public function render_shortcode($atts = array())
	{
		$this->register_front_assets();

		$atts = shortcode_atts(
			array(
				'page_id' => 0,
				'source' => 'brands',
				'layout' => 'classic',
				'title' => '',
				'subtitle' => '',
				'view_all_label' => '',
				'view_all_url' => '',
			),
			$atts,
			self::SHORTCODE
		);

		$page_id = $this->resolve_page_id($atts);

		if (!$page_id && 'page' === $atts['source']) {
			return '';
		}

		$page_data = $this->get_page_data($page_id);
		$slides = 'page' === $atts['source'] ? array() : $this->get_random_brand_slides();
		if (empty($slides) && $page_id) {
			$slides = $this->get_slides_for_page($page_id);
		}

		if (empty($slides)) {
			return '';
		}

		$this->rendered_page_ids[$page_id] = true;

		return $this->build_slider_markup(
			$page_id,
			$slides,
			array(
				'layout' => 'cards' === $atts['layout'] ? 'cards' : 'classic',
				'random' => 'page' !== $atts['source'],
				'title' => '' !== $atts['title'] ? $atts['title'] : $page_data['title'],
				'subtitle' => '' !== $atts['subtitle'] ? $atts['subtitle'] : $page_data['subtitle'],
				'view_all_label' => '' !== $atts['view_all_label'] ? $atts['view_all_label'] : $page_data['view_all_label'],
				'view_all_url' => '' !== $atts['view_all_url'] ? $atts['view_all_url'] : $page_data['view_all_url'],
			)
		);
	}
}

new Tumtook_Brand_Showcase_Plugin();
