<?php
defined('ABSPATH') || exit;

$showcase = do_shortcode('[tumtook_brand_showcase source="brands" layout="cards"]');
get_header();
?>
<main id="content" class="site-main">
	<header class="page-header">
		<h1><?php esc_html_e('รวมผลงานแบรนด์', 'tumtook-brand-showcase'); ?></h1>
	</header>
	<?php
	if ('' === $showcase) {
		echo '<p>' . esc_html__('ยังไม่มีผลงานแบรนด์ให้แสดง', 'tumtook-brand-showcase') . '</p>';
	} else {
		echo $showcase;
	}
	?>
</main>
<?php
get_footer();
