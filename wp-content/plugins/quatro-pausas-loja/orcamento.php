<?php
/** Quote form for companies. Requests are saved under "Pedidos de empresas" in the dashboard and sent to the shop's email address. */
defined('ABSPATH') || exit;

const QP_FIELDS = [
	'empresa' => ['Empresa', 'text', true, 'organization'],
	'nome' => ['O teu nome', 'text', true, 'name'],
	'email' => ['Email', 'email', true, 'email'],
	'numero' => ['Número de caixas', 'number', true, 'off'],
	'data' => ['Para quando?', 'date', false, 'off'],
	'mensagem' => ['Mensagem', 'textarea', false, 'off'],
];

add_action('init', function () {
	register_post_type('qp_pedido', [
		'labels' => ['name' => 'Pedidos de empresas', 'singular_name' => 'Pedido de empresa'],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-building', 'menu_position' => 56, 'supports' => ['title', 'editor'],
		'capability_type' => 'post', 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true, 'exclude_from_search' => true,
	]);
});

function qp_quote_state($set = null) {
	static $state = ['errors' => [], 'values' => []];
	return $set === null ? $state : $state = $set;
}

add_action('template_redirect', function () {
	if (($_POST['qp_orcamento'] ?? '') !== '1') return;
	$values = $errors = [];
	foreach (QP_FIELDS as $key => [, $type, $required]) {
		$raw = is_string($_POST["qp_$key"] ?? null) ? wp_unslash($_POST["qp_$key"]) : '';
		$v = trim($type === 'textarea' ? sanitize_textarea_field($raw) : sanitize_text_field($raw));
		$values[$key] = mb_substr($v, 0, $type === 'textarea' ? 3000 : 200);
		if ($required && $values[$key] === '') $errors[$key] = 'Preenche este campo.';
	}
	if (!isset($errors['email']) && !is_email($values['email'])) $errors['email'] = 'Escreve um email completo, por exemplo ana@exemplo.pt.';
	if (!isset($errors['numero']) && (!ctype_digit($values['numero']) || (int) $values['numero'] < 1)) $errors['numero'] = 'Escreve um número de caixas, a partir de 1.';
	if ($values['data'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $values['data'])) $errors['data'] = 'Escolhe uma data.';
	if (!wp_verify_nonce(sanitize_key($_POST['qp_nonce'] ?? ''), 'qp_orcamento')) $errors['form'] = 'A página esteve aberta muito tempo. Envia o pedido outra vez.';
	if ($errors) {
		qp_quote_state(compact('errors', 'values'));
		return;
	}
	$done = add_query_arg('pedido', 'recebido', get_permalink()) . '#orcamento';
	if (!empty($_POST['qp_site'])) { // Hidden field: only robots fill it in.
		wp_safe_redirect($done);
		exit;
	}
	$lines = [];
	foreach (QP_FIELDS as $key => [$label]) if ($values[$key] !== '') $lines[] = "$label: {$values[$key]}";
	$title = sprintf('%s, %d caixas', $values['empresa'], $values['numero']);
	$saved = wp_insert_post(['post_type' => 'qp_pedido', 'post_status' => 'private', 'post_title' => wp_slash($title), 'post_content' => wp_slash(implode("\n", $lines))]);
	$sent = wp_mail(get_option('admin_email'), 'Pedido de orçamento: ' . $title, implode("\n", $lines), ['Reply-To: ' . $values['email']]);
	if (!$saved && !$sent) {
		qp_quote_state(['errors' => ['form' => 'O pedido não foi enviado. Tenta outra vez.'], 'values' => $values]);
		return;
	}
	wp_safe_redirect($done);
	exit;
});

add_shortcode('qp_orcamento', function () {
	if (($_GET['pedido'] ?? '') === 'recebido') {
		return '<div class="qp-recebido" id="orcamento" role="status"><h2>Pedido recebido</h2><p>Vamos responder para o teu email.</p></div>';
	}
	['errors' => $errors, 'values' => $values] = qp_quote_state();
	$out = '<form class="qp-form" id="orcamento" method="post" action="' . esc_url(get_permalink() . '#orcamento') . '" novalidate>';
	if ($errors) $out .= '<p class="qp-aviso" role="alert">' . esc_html($errors['form'] ?? 'Falta corrigir os campos assinalados.') . '</p>';
	foreach (QP_FIELDS as $key => [$label, $type, $required, $auto]) {
		$id = "qp-$key";
		$bad = isset($errors[$key]);
		$attrs = sprintf('id="%s" name="qp_%s" autocomplete="%s"%s%s', $id, $key, $auto, $required ? ' required' : '', $bad ? " aria-invalid=\"true\" aria-describedby=\"$id-erro\"" : '');
		$value = $values[$key] ?? '';
		$out .= "<p class=\"qp-campo qp-campo-$key\"><label for=\"$id\">$label" . ($required ? '' : ' (opcional)') . '</label>'
			. ($type === 'textarea' ? "<textarea $attrs rows=\"4\" placeholder=\"Por exemplo, que caixas e que cor preferes.\">" . esc_textarea($value) . '</textarea>'
				: sprintf('<input type="%s"%s %s value="%s">', $type, $type === 'number' ? ' min="1" inputmode="numeric"' : '', $attrs, esc_attr($value)))
			. ($bad ? "<span class=\"qp-erro\" id=\"$id-erro\">" . esc_html($errors[$key]) . '</span>' : '') . '</p>';
	}
	return $out . '<p class="qp-robo" aria-hidden="true"><label>Site<input type="text" name="qp_site" tabindex="-1" autocomplete="off"></label></p>'
		. '<input type="hidden" name="qp_orcamento" value="1">' . wp_nonce_field('qp_orcamento', 'qp_nonce', true, false)
		. '<p class="qp-dados">Usamos estes dados só para responder ao teu pedido. Lê a página <a href="' . esc_url(get_privacy_policy_url()) . '" target="_blank">Privacidade</a>.</p>'
		. '<p><button type="submit" class="button wp-element-button">Pedir orçamento</button></p></form>';
});
