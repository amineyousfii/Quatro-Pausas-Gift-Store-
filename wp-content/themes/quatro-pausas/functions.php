<?php
/**
 * Quatro Pausas: child theme of Blocksy.
 * Colours, header and footer live in Appearance > Customize. Texts live in Pages. This file only loads the fonts and the styles.
 */
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
	$file = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style('quatro-pausas', get_stylesheet_uri(), ['ct-main-styles'], filemtime($file));
}, 50);

add_action('after_setup_theme', function () {
	add_theme_support('editor-styles');
	add_editor_style('editor.css');
}, 20);

// Both fonts are stored in this theme, so visitors' browsers never contact Google Fonts.
add_filter('blocksy:typography:google:use-remote', '__return_false');

add_filter('blocksy_typography_font_sources', function ($sources) {
	$weights = ['n3', 'n4', 'n5', 'n6', 'n7'];
	$own = array_map(fn($name) => [
		'source' => 'system', 'family' => $name, 'display' => $name, 'variations' => $weights, 'all_variations' => $weights,
	], ['Newsreader', 'Ysabeau']);
	return ['quatro_pausas' => ['type' => 'quatro_pausas', 'families' => $own]] + $sources;
});

add_action('wp_head', function () {
	printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url(get_stylesheet_directory_uri() . '/fonts/newsreader.woff2'));
}, 2);

// "As quatro pausas" points to a part of the homepage, so it is never "the current page".
add_filter('nav_menu_link_attributes', function ($atts) {
	if (str_contains($atts['href'] ?? '', '#')) unset($atts['aria-current']);
	return $atts;
});

// Homepage only: the open box that follows the four pauses, and the text animations (js/caixa.js).
// GSAP 3.15.1, ScrollTrigger and SplitText are stored in this theme.
add_action('wp_enqueue_scripts', function () {
	if (!is_front_page()) return;
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	$args = ['in_footer' => true, 'strategy' => 'defer'];
	wp_enqueue_script('qp-gsap', "$uri/js/gsap.min.js", [], '3.15.1', $args);
	wp_enqueue_script('qp-scrolltrigger', "$uri/js/ScrollTrigger.min.js", ['qp-gsap'], '3.15.1', $args);
	wp_enqueue_script('qp-splittext', "$uri/js/SplitText.min.js", ['qp-gsap'], '3.15.1', $args);
	wp_enqueue_script('qp-caixa', "$uri/js/caixa.js", ['qp-scrolltrigger', 'qp-splittext'], filemtime("$dir/js/caixa.js"), $args);
}, 50);

// Homepage: hide the opening text until js/caixa.js animates it in, so it doesn't show once and then jump (style.css shows it after 3 s anyway).
// Only for people whose device allows motion, or with ?motion in the address (for testing).
add_action('wp_head', function () {
	if (!is_front_page()) return;
	echo "<script>if(matchMedia('(prefers-reduced-motion: no-preference)').matches||new URLSearchParams(location.search).has('motion'))document.documentElement.classList.add('qp-anima')</script>\n";
}, 1);

// Homepage: a short description for search results, and the preview (photo, title, text) shown when the link is shared on WhatsApp, Facebook and similar.
add_action('wp_head', function () {
	if (!is_front_page()) return;
	$text = 'Caixas de presente com vela, caderno, caneta, bases para copos e bolsa, prontas a oferecer. Portes incluídos para Portugal Continental.';
	$photo = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_qp_file', 'meta_value' => 'quatro-pausas-abertura-natal.jpg']);
	$image = $photo ? wp_get_attachment_image_src($photo[0], 'full') : [get_stylesheet_directory_uri() . '/img/caixa-aberta.jpg', 1122, 1122];
	$tags = [
		'name="description"' => $text,
		'property="og:type"' => 'website',
		'property="og:locale"' => 'pt_PT',
		'property="og:site_name"' => get_bloginfo('name'),
		'property="og:title"' => wp_get_document_title(),
		'property="og:description"' => $text,
		'property="og:url"' => home_url('/'),
		'property="og:image"' => $image[0],
		'property="og:image:width"' => $image[1],
		'property="og:image:height"' => $image[2],
		'property="og:image:alt"' => 'Caixa de presente Quatro Pausas aberta, com bolsa, vela, bases para copos, caneta e caderno.',
		'name="twitter:card"' => 'summary_large_image',
	];
	foreach ($tags as $attr => $value) printf("<meta %s content=\"%s\">\n", $attr, esc_attr($value));
}, 5);

// Homepage: the box names sit under the "Três caixas, várias versões" heading, so they are one heading level lower (h3).
// The Presentes page keeps them as h2, under its page title.
add_filter('theme_mod_woo_card_layout', function ($layout) {
	if (!did_action('wp') || !is_front_page() || !is_array($layout)) return $layout;
	foreach ($layout as &$layer) {
		if (is_array($layer) && ($layer['id'] ?? '') === 'product_title') $layer['heading_tag'] = 'h3';
	}
	return $layout;
});

// Header logo: tell browsers its real width (46, 38 and 30 px high on computer, tablet and phone), so phones and normal screens get the smaller file.
add_filter('wp_get_attachment_image_attributes', function ($attr) {
	if (str_contains($attr['class'] ?? '', 'default-logo')) $attr['sizes'] = '(max-width: 689.98px) 155px, (max-width: 999.98px) 196px, 237px';
	return $attr;
});
