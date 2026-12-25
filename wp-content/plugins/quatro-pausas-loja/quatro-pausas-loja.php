<?php
/**
 * Plugin Name: Quatro Pausas: regras da loja
 * Description: Price with and without delivery, colour choice on the boxes, NIF field, the company quote form and the returns.
 * Version: 1.0
 * Requires Plugins: woocommerce
 */
defined('ABSPATH') || exit;

/* 1. Price with and without delivery --------------------------------------------------
   The normal price includes delivery. A box can also have a price without delivery:
   Products > (box) > Product data > General > "Preço sem entrega". Leave it empty to offer delivery only. */

const QP_WITHOUT = '_qp_sem_entrega';

function qp_price_without_delivery($product) {
	if (!$product) return null;
	$owner = $product->get_parent_id() ? wc_get_product($product->get_parent_id()) : $product;
	$price = $owner ? $owner->get_meta(QP_WITHOUT) : '';
	return $price === '' ? null : (float) $price;
}

add_action('woocommerce_product_options_pricing', 'qp_price_field');
add_action('woocommerce_product_options_general_product_data', function () {
	global $product_object;
	if ($product_object && $product_object->is_type('variable')) {
		echo '<div class="options_group">';
		qp_price_field();
		echo '</div>';
	}
});
function qp_price_field() {
	global $product_object;
	static $shown = false;
	if ($shown || !$product_object) return;
	$shown = true;
	woocommerce_wp_text_input([
		'id' => QP_WITHOUT, 'data_type' => 'price', 'label' => 'Preço sem entrega (€)', 'desc_tip' => true,
		'description' => 'Price when the customer collects the box. Leave empty to offer this box with delivery only.',
		'value' => $product_object->get_meta(QP_WITHOUT),
	]);
}
add_action('woocommerce_admin_process_product_object', function ($product) {
	if (isset($_POST[QP_WITHOUT])) { // WooCommerce has already checked the nonce here.
		$product->update_meta_data(QP_WITHOUT, wc_format_decimal(wp_unslash($_POST[QP_WITHOUT])));
	}
});

add_filter('woocommerce_get_price_html', function ($html, $product) {
	if ((is_admin() && !wp_doing_ajax()) || $html === '' || $product->is_type('variation')) return $html;
	$without = qp_price_without_delivery($product);
	return $html . '<small class="qp-portes">portes incluídos</small>'
		. ($without === null ? '' : '<small class="qp-portes">' . wc_price($without) . ' sem entrega</small>');
}, 20, 2);

function qp_cart_allows_pickup() {
	if (!WC()->cart || WC()->cart->is_empty()) return false;
	foreach (WC()->cart->get_cart() as $line) {
		if (qp_price_without_delivery($line['data']) === null) return false;
	}
	return true;
}

// "Sem entrega" is offered only when every box in the cart has a price without delivery.
add_filter('woocommerce_package_rates', function ($rates) {
	return qp_cart_allows_pickup() ? $rates : array_filter($rates, fn($rate) => $rate->get_method_id() !== 'local_pickup');
}, 20);
add_filter('woocommerce_cart_shipping_packages', function ($packages) {
	foreach ($packages as &$package) $package['qp_pickup'] = qp_cart_allows_pickup(); // keeps the saved rates up to date
	return $packages;
});

add_action('woocommerce_cart_calculate_fees', function ($cart) {
	$chosen = WC()->session ? (array) WC()->session->get('chosen_shipping_methods') : [];
	if (!str_starts_with((string) reset($chosen), 'local_pickup') || !qp_cart_allows_pickup()) return;
	$less = 0;
	foreach ($cart->get_cart() as $line) {
		$less += ((float) $line['data']->get_price() - qp_price_without_delivery($line['data'])) * $line['quantity'];
	}
	if ($less > 0) $cart->add_fee('Desconto sem entrega', -$less, false);
});

/* 2. Colour choice on the boxes and on the product page ------------------------------- */

function qp_colours($product) {
	$found = [];
	foreach ($product->get_children() as $id) {
		$variation = wc_get_product($id);
		$slug = $variation ? $variation->get_attribute('pa_cor') : '';
		if (!$slug || !$variation->is_purchasable() || !$variation->is_in_stock()) continue;
		$term = get_term_by('name', $slug, 'pa_cor');
		$found[] = ['id' => $id, 'name' => $slug, 'slug' => $term ? $term->slug : sanitize_title($slug), 'image' => $variation->get_image_id()];
	}
	return $found;
}

add_filter('woocommerce_loop_add_to_cart_link', function ($link, $product) {
	if (!$product->is_type('variable') || !($colours = qp_colours($product))) return $link;
	$url = $product->get_permalink();
	$out = '<fieldset class="qp-cores"><legend class="screen-reader-text">Versão</legend>';
	// One group per card, so picking a version un-picks the others and every version can be picked again.
	$group = 'qp-cor-' . $product->get_id() . '-' . wp_unique_id();
	foreach ($colours as $i => $c) {
		$src = wp_get_attachment_image_src($c['image'], 'woocommerce_thumbnail');
		$out .= sprintf('<label class="qp-%1$s"><input type="radio" name="%2$s" value="%3$d" data-src="%4$s" data-srcset="%5$s" data-url="%6$s"%7$s>%8$s</label>',
			esc_attr($c['slug']), esc_attr($group), $c['id'], esc_url($src[0] ?? ''), esc_attr(wp_get_attachment_image_srcset($c['image'], 'woocommerce_thumbnail') ?: ''),
			esc_url(add_query_arg('attribute_pa_cor', $c['slug'], $url)), checked($i, 0, false), esc_html($c['name']));
	}
	// data-success_message: what screen readers hear once the box is in the cart (loja.js keeps it in step with the chosen version).
	return $out . sprintf('</fieldset><a href="%s" class="button wp-element-button add_to_cart_button ajax_add_to_cart qp-add" data-product_id="%d" data-quantity="1" data-product_name="%s" data-success_message="%s" rel="nofollow">Adicionar ao carrinho</a>',
		esc_url(add_query_arg('attribute_pa_cor', $colours[0]['slug'], $url)), $colours[0]['id'], esc_attr($product->get_name()),
		esc_attr(sprintf('%s, %s, está no carrinho.', $product->get_name(), mb_strtolower($colours[0]['name']))));
}, 20, 2);

add_filter('woocommerce_dropdown_variation_attribute_options_html', function ($html, $args) {
	if ($args['attribute'] !== 'pa_cor') return $html;
	$ready = array_column(qp_colours($args['product']), 'slug'); // versions that can be bought now
	$selected = in_array($args['selected'], $ready, true) ? $args['selected'] : ($ready[0] ?? '');
	$out = '<span class="qp-cores" data-qp-select>';
	foreach (wc_get_product_terms($args['product']->get_id(), 'pa_cor') as $term) {
		if (!in_array($term->slug, $args['options'], true)) continue;
		$sold = !in_array($term->slug, $ready, true);
		$out .= sprintf('<label class="qp-%1$s%4$s"><input type="radio" name="qp-cor" value="%1$s"%2$s%5$s>%3$s%6$s</label>', esc_attr($term->slug), checked($selected, $term->slug, false), esc_html($term->name),
			$sold ? ' qp-esgotada' : '', $sold ? ' disabled' : '', $sold ? ' <small>esgotada</small>' : '');
	}
	return $out . '</span><span class="qp-select">' . $html . '</span>';
}, 20, 2);
add_filter('woocommerce_reset_variations_link', '__return_empty_string');

add_action('wp_enqueue_scripts', function () {
	// After WooCommerce's own script, because loja.js adjusts how it scrolls to its notes on the cart page.
	wp_enqueue_script('quatro-pausas-loja', plugins_url('loja.js', __FILE__), ['jquery', 'woocommerce'], filemtime(__DIR__ . '/loja.js'), true);
});

// "Dentro da caixa": the long description of the box, shown under the button.
add_action('woocommerce_after_add_to_cart_form', function () {
	$text = get_the_content();
	if ($text) echo '<div class="qp-conteudo">' . (wc_get_product()?->is_in_stock() ? '<p class="qp-pronta">Pronta a enviar.</p>' : '') . apply_filters('the_content', $text) . '</div>';
});

/* 3. Buttons and search above the boxes ------------------------------------------------ */

add_action('woocommerce_before_shop_loop', 'qp_shop_filters', 5);
add_action('woocommerce_no_products_found', 'qp_shop_filters', 5);
function qp_shop_filters() {
	if (!is_shop() && !is_product_taxonomy()) return;
	$kinds = get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true, 'exclude' => [(int) get_option('default_product_cat')], 'orderby' => 'menu_order']);
	if (is_wp_error($kinds) || !$kinds) return;
	$here = get_queried_object();
	$item = fn($url, $name, $on) => sprintf('<a href="%s"%s>%s</a>', esc_url($url), $on ? ' aria-current="page"' : '', esc_html($name));
	echo '<div class="qp-filtros"><nav aria-label="Tipos de caixa">', $item(wc_get_page_permalink('shop'), 'Todas', is_shop() && !is_search());
	foreach ($kinds as $kind) echo $item(get_term_link($kind), $kind->name, $here instanceof WP_Term && $here->term_id === $kind->term_id);
	echo '</nav>';
	get_product_search_form();
	echo '</div>';
}

/* 4. NIF at checkout ------------------------------------------------------------------- */

function qp_nif_ok($nif) {
	if (!preg_match('/^[1-9]\d{8}$/', $nif)) return false;
	$sum = 0;
	for ($i = 0; $i < 8; $i++) $sum += (int) $nif[$i] * (9 - $i);
	$check = 11 - $sum % 11;
	return (int) $nif[8] === ($check > 9 ? 0 : $check);
}
add_action('woocommerce_init', function () {
	if (!function_exists('woocommerce_register_additional_checkout_field')) return;
	woocommerce_register_additional_checkout_field([
		'id' => 'quatro-pausas/nif', 'label' => 'NIF', 'optionalLabel' => 'NIF (opcional)', 'location' => 'order', 'type' => 'text', 'required' => false,
		'attributes' => ['maxLength' => 11, 'autocomplete' => 'off'],
		'sanitize_callback' => fn($value) => preg_replace('/\s+/', '', (string) $value),
		'validate_callback' => fn($value) => $value === '' || qp_nif_ok($value) ? null : new WP_Error('qp_nif', 'Confirma o NIF: são 9 algarismos e este não é válido.'),
	]);
});

/* 5. Quote form for companies: [qp_orcamento] ------------------------------------------- */

require __DIR__ . '/orcamento.php';

/* Returns: the information in the order email, and the online form [qp_desistir] --------- */

require __DIR__ . '/devolucoes.php';

/* 6. The shop speaks to the customer as "tu" -------------------------------------------- */

require __DIR__ . '/textos.php';

/* 7. Emails: WooCommerce shrinks the text to 12 px on phones. Keep it readable. ---------- */

add_filter('woocommerce_email_styles', fn($css) => $css . '
@media screen and (max-width: 600px) {
	#body_content_inner { font-size: 15px !important; line-height: 150% !important; }
	.email-order-item-meta { font-size: 14px !important; }
	#body_content .email-order-details .order-totals-total td { font-size: 17px !important; }
	.email-order-detail-heading { font-size: 18px !important; }
}', 20);

/* 8. Cart: quantities and prices update by themselves (owner, 2026-12-23) ---------------- */
// Blocksy's own auto-update: it presses WooCommerce's hidden "update cart" button a moment after a change, and hides that button.
add_filter('blocksy:woocommerce:cart:wrapper-class', fn($class) => $class . ' ct-cart-auto-update');
