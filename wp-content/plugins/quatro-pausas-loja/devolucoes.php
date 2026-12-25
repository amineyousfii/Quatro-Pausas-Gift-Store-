<?php
/** Changing one's mind ("livre resolução"), 14 days after receiving the box.
    1. The customer's order email carries the return information and the law's form, so the shopper can keep it (DL 24/2014 art. 4 to 6).
    2. The page "Desistir da compra" [qp_desistir]: fill in, check, confirm, then an automatic receipt by email with the date and time
       (DL 24/2014 art. 11, Directive (EU) 2023/2673 art. 11-A). Requests are saved under "Devoluções" and sent to the shop.
    Nothing is refunded or cancelled automatically: the owner decides after reading the request. */
defined('ABSPATH') || exit;

// The seller's name, NIF, address and phone are kept in the database (option "qp_vendedor", set by 03-paginas.php),
// not here: this file is in a public GitHub repository. The policy pages and the footer show the same details.
define('QP_SELLER', array_merge(array_fill_keys(['name', 'type', 'nif', 'address', 'email', 'phone'], ''), (array) get_option('qp_vendedor', [])));

/** The model form from the law (DL 24/2014, annex, part B). Keep its wording. */
function qp_return_form() {
	return [
		'Para ' . QP_SELLER['name'] . ', ' . QP_SELLER['address'] . ', ' . QP_SELLER['email'] . ':',
		'Pela presente comunico/comunicamos (*) que resolvo/resolvemos (*) o meu/nosso (*) contrato de compra e venda relativo ao seguinte bem:',
		'Solicitado em (*) / recebido em (*):',
		'Nome do(s) consumidor(es):',
		'Endereço do(s) consumidor(es):',
		'Assinatura do(s) consumidor(es) (só no caso de o presente formulário ser notificado em papel):',
		'Data:',
		'(*) Riscar o que não interessa.',
	];
}

function qp_return_page($order_number = '') {
	$page = get_page_by_path('desistir-da-compra');
	$url = $page ? get_permalink($page) : '';
	return $url && $order_number !== '' ? add_query_arg('encomenda', rawurlencode($order_number), $url) : $url;
}

function qp_day($timestamp, $time = false) {
	return mb_strtolower(wp_date('j \d\e F \d\e Y', $timestamp)) . ($time ? wp_date(', \à\s H:i', $timestamp) : '');
}

/* 1. The order email ---------------------------------------------------------------------- */

add_action('woocommerce_email_customer_details', function ($order, $sent_to_admin, $plain_text, $email = null) {
	if ($sent_to_admin || !in_array($email->id ?? '', ['customer_processing_order', 'customer_on_hold_order'], true)) return;
	$s = QP_SELLER;
	$link = fn($text, $url) => $plain_text ? "$text ($url)" : '<a href="' . esc_url($url) . '">' . esc_html($text) . '</a>';
	$collect = array_filter($order->get_shipping_methods(), fn($m) => $m->get_method_id() === 'local_pickup');
	$parts = [
		'Quem vende' => ["{$s['name']}, {$s['type']}, NIF {$s['nif']}. {$s['address']}. {$s['email']}, {$s['phone']}."],
		'Entrega' => [$collect ? 'Escolheste “Sem entrega”. Contactamos-te para combinar onde e quando vais buscar a caixa.' : 'Entregamos em 2 a 3 dias úteis, a contar da encomenda.'],
		'Se mudares de ideias' => [
			'Tens 14 dias, a contar do dia em que recebes a caixa, para desistires da compra sem dizeres porquê. Avisa-nos em ' . $link('Desistir da compra', qp_return_page($order->get_order_number())) . ', por email ou com o formulário no fim desta mensagem.',
			"Depois tens 14 dias para nos enviares a caixa, para: {$s['name']}, {$s['address']}. O envio é pago por ti. Devolve os artigos sem uso: se algum tiver sido usado, podemos descontar a perda de valor.",
			'Devolvemos-te o dinheiro nos 14 dias depois de nos avisares, incluindo o custo da entrega normal. Podemos esperar até recebermos a caixa ou o comprovativo do envio.',
		],
		'Garantia legal' => ['Se um artigo tiver um defeito ou não for o que compraste, somos responsáveis durante três anos a contar da entrega. A garantia também é de quem recebeu a caixa como presente.'],
		'Reclamações' => ['Fala connosco primeiro. Também podes usar o ' . $link('Livro de Reclamações Eletrónico', 'https://www.livroreclamacoes.pt/Inicio/') . ' ou um centro de arbitragem de conflitos de consumo: ' . $link('Lisboa', 'https://www.centroarbitragemlisboa.pt/') . ' ou ' . $link('CNIACC', 'https://www.cniacc.pt/pt') . ', se vives noutra zona.'],
		'Formulário de livre resolução' => ['Só precisas dele se quiseres desistir da compra.', ...qp_return_form()],
	];
	$terms = $link('Termos de venda', get_permalink(wc_terms_and_conditions_page_id())) . ' e ' . $link('Privacidade', get_privacy_policy_url()) . '.';
	if ($plain_text) {
		echo "\n\nINFORMAÇÕES SOBRE A TUA COMPRA\nGuarda este email.\n";
		foreach ($parts as $title => $texts) echo "\n" . mb_strtoupper($title) . "\n" . implode("\n", $texts) . "\n";
		echo "\nLê também: $terms\n";
		return;
	}
	echo '<div class="qp-info"><h2>Informações sobre a tua compra</h2><p>Guarda este email.</p>';
	foreach ($parts as $title => $texts) echo '<h3>' . esc_html($title) . '</h3>' . implode('', array_map(fn($x) => '<p>' . wp_kses_post($x) . '</p>', $texts));
	echo '<p>Lê também: ' . wp_kses_post($terms) . '</p></div>';
}, 40, 4);

add_filter('woocommerce_email_styles', fn($css) => $css . '
.qp-info { margin: 8px 0 32px; padding-top: 24px; border-top: 1px solid #d9ccbb; }
.qp-info h3 { margin: 20px 0 4px; }
.qp-info p { margin: 0 0 8px; }
', 21);

/* 2. The page "Desistir da compra" ------------------------------------------------------------ */

const QP_RETURN_FIELDS = [
	'nome' => ['O teu nome', 'text', true, 'name', '', 100],
	'encomenda' => ['Número da encomenda', 'text', true, 'off', 'Está no email da encomenda. Se não o encontrares, escreve o dia em que encomendaste.', 60],
	'email' => ['Email', 'email', true, 'email', 'Usa o email da encomenda. Enviamos para lá a confirmação do teu pedido.', 200],
	'parte' => ['O que queres devolver?', 'text', false, 'off', 'Deixa vazio se for a encomenda toda.', 200],
];

add_action('init', function () {
	register_post_type('qp_devolucao', [
		'labels' => ['name' => 'Devoluções', 'singular_name' => 'Devolução'],
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-undo', 'menu_position' => 57, 'supports' => ['title', 'editor'],
		'capability_type' => 'post', 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true, 'exclude_from_search' => true,
	]);
});

function qp_return_state($set = null) {
	static $state = ['step' => 'form', 'errors' => [], 'values' => []];
	return $set === null ? $state : $state = $set;
}

add_action('template_redirect', function () {
	if (!is_page('desistir-da-compra')) return;
	defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true); // the form's security code must be fresh
	nocache_headers();
	if (($_POST['qp_desistir'] ?? '') !== '1') return;

	$values = $errors = [];
	foreach (QP_RETURN_FIELDS as $key => [, , $required, , , $max]) {
		$raw = is_string($_POST["qp_$key"] ?? null) ? wp_unslash($_POST["qp_$key"]) : '';
		$values[$key] = mb_substr(trim(sanitize_text_field($raw)), 0, $max);
		if ($required && $values[$key] === '') $errors[$key] = 'Preenche este campo.';
		// The receipt goes to the address typed here, so nobody may use it to send links to other people.
		elseif ($key !== 'email' && preg_match('~https?:|www\.|://~i', $values[$key])) $errors[$key] = 'Escreve este campo sem links.';
	}
	$values['encomenda'] = ltrim($values['encomenda'], '# ');
	if (!isset($errors['encomenda']) && $values['encomenda'] === '') $errors['encomenda'] = 'Preenche este campo.';
	if (!isset($errors['email']) && !is_email($values['email'])) $errors['email'] = 'Escreve um email completo, por exemplo ana@exemplo.pt.';
	if (!wp_verify_nonce(sanitize_key($_POST['qp_nonce'] ?? ''), 'qp_desistir')) $errors['form'] = 'A página esteve aberta muito tempo. Envia o pedido outra vez.';

	$step = sanitize_key($_POST['qp_passo'] ?? '');
	if ($errors || $step === 'corrigir') {
		qp_return_state(['step' => 'form', 'errors' => $errors, 'values' => $values]);
		return;
	}
	if (!empty($_POST['qp_site'])) { // Hidden field: only robots fill it in.
		wp_safe_redirect(get_permalink());
		exit;
	}
	$token = is_string($_POST['qp_codigo'] ?? null) ? $_POST['qp_codigo'] : '';
	if ($step !== 'confirmar' || !preg_match('/^[A-Za-z0-9]{20}$/', $token)) {
		qp_return_state(['step' => 'review', 'errors' => [], 'values' => $values]);
		return;
	}

	// Two presses, one request: the second one waits for the first and gets the same answer.
	global $wpdb;
	$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 15)', "qp_$token"));
	if (!get_transient("qp_desistir_$token")) {
		$limit = 'qp_desistir_n_' . md5(strtolower($values['email']));
		$count = (int) get_transient($limit);
		if ($count >= 3) {
			$wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', "qp_$token"));
			qp_return_state(['step' => 'form', 'errors' => ['form' => 'Já recebemos vários pedidos com este email. Escreve-nos para ' . QP_SELLER['email'] . '.'], 'values' => $values]);
			return;
		}
		$result = qp_return_save($values);
		if (!$result) {
			$wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', "qp_$token"));
			qp_return_state(['step' => 'review', 'errors' => ['form' => 'O pedido não foi enviado. Tenta outra vez ou escreve-nos para ' . QP_SELLER['email'] . '.'], 'values' => $values]);
			return;
		}
		set_transient($limit, $count + 1, HOUR_IN_SECONDS);
		set_transient("qp_desistir_$token", $result, HOUR_IN_SECONDS);
	}
	$wpdb->query($wpdb->prepare('SELECT RELEASE_LOCK(%s)', "qp_$token"));
	wp_safe_redirect(add_query_arg('pedido', $token, get_permalink()) . '#desistir');
	exit;
});

function qp_return_lines($values) {
	return ['Nome' => $values['nome'], 'Encomenda' => $values['encomenda'], 'Email' => $values['email'], 'O que queres devolver' => $values['parte'] ?: 'A encomenda toda'];
}

/** Saves the request, tells the shop, sends the shopper the receipt. False when the request reached nobody. */
function qp_return_save($values) {
	$now = time();
	$when = qp_day($now, true);
	$limit = qp_day($now + 14 * DAY_IN_SECONDS);
	$lines = qp_return_lines($values);
	$text = implode("\n", array_map(fn($k, $v) => "$k: $v", array_keys($lines), $lines)) . "\nPedido feito em: $when";

	// For the shop only: the shopper is never told whether an order exists.
	$order = ctype_digit($values['encomenda']) ? wc_get_order((int) $values['encomenda']) : false;
	if (!$order instanceof WC_Order || strcasecmp($order->get_billing_email(), $values['email'])) $order = false;
	$shop = $text . "\n\n" . ($order
		? sprintf("Encomenda encontrada: n.º %s, feita em %s, total %s €.", $order->get_order_number(), qp_day($order->get_date_created()->getTimestamp()), number_format((float) $order->get_total(), 2, ',', ' '))
		: 'Atenção: não há nenhuma encomenda com este número e este email. Confirma antes de responder.')
		. "\nPrazo para devolver o dinheiro: até $limit. Podes esperar até receberes a caixa ou o comprovativo do envio."
		. "\nO cliente já recebeu um email automático a confirmar o pedido.";

	$title = "Encomenda {$values['encomenda']}, {$values['nome']}";
	$saved = wp_insert_post(['post_type' => 'qp_devolucao', 'post_status' => 'private', 'post_title' => wp_slash($title), 'post_content' => wp_slash($shop)]);

	$rows = implode('', array_map(fn($k, $v) => '<p><strong>' . esc_html($k) . ':</strong> ' . esc_html($v) . '</p>', array_keys($lines), $lines));
	$body = "<p>Recebemos o teu pedido em <strong>$when</strong>. Guarda este email: é o comprovativo de que desististe da compra.</p>$rows"
		. '<h2>O que fazer agora</h2>'
		. "<p>1. Envia-nos a caixa até <strong>$limit</strong>, para: " . esc_html(QP_SELLER['name'] . ', ' . QP_SELLER['address']) . '. O envio é pago por ti. Guarda o comprovativo.</p>'
		. "<p>2. Devolvemos-te o dinheiro até $limit, pelo mesmo meio de pagamento. Podemos esperar até recebermos a caixa ou o comprovativo do envio.</p>"
		. '<p>Se ainda não recebeste a caixa, não precisas de enviar nada agora: respondemos-te por email.</p>'
		. '<p>Se não foste tu a fazer este pedido, responde a este email.</p>';
	$mailer = WC()->mailer();
	$sent = $mailer->send($values['email'], "Recebemos o teu pedido de desistência, encomenda {$values['encomenda']}", $mailer->wrap_message('Recebemos o teu pedido', $body), "Content-Type: text/html\r\nReply-To: " . QP_SELLER['email'] . "\r\n");
	if (!$sent) $shop = str_replace('O cliente já recebeu um email automático a confirmar o pedido.', 'Atenção: o email automático para o cliente falhou. Confirma-lhe o pedido em 24 horas.', $shop);
	if (!$sent && $saved) wp_update_post(['ID' => $saved, 'post_content' => wp_slash($shop)]);
	$told = wp_mail(get_option('admin_email'), 'Pedido de desistência: encomenda ' . $values['encomenda'], $shop, ['Reply-To: ' . $values['email']]);
	if (!$saved && !$told) return false;
	if ($order) $order->add_order_note("Pedido de desistência recebido no site em $when.");
	return ['lines' => $lines, 'when' => $when, 'limit' => $limit, 'sent' => (bool) $sent];
}

add_shortcode('qp_desistir', function () {
	$summary = fn($lines) => '<dl class="qp-resumo">' . implode('', array_map(fn($k, $v) => '<div><dt>' . esc_html($k) . '</dt><dd>' . esc_html($v) . '</dd></div>', array_keys($lines), $lines)) . '</dl>';

	$token = is_string($_GET['pedido'] ?? null) && preg_match('/^[A-Za-z0-9]{20}$/', $_GET['pedido']) ? $_GET['pedido'] : '';
	if ($token && ($done = get_transient("qp_desistir_$token"))) {
		return '<div class="qp-recebido qp-recebido--resumo" id="desistir" role="status"><h2>Recebemos o teu pedido</h2><p>' . esc_html($done['when']) . '</p>' . $summary($done['lines'])
			. '<p>' . ($done['sent'] ? 'Enviámos a confirmação para o teu email.' : 'O email de confirmação falhou. Guarda uma imagem desta página: confirmamos-te o pedido em 24 horas.') . '</p>'
			. '<p>Envia-nos a caixa até ' . esc_html($done['limit']) . ', para: ' . esc_html(QP_SELLER['name'] . ', ' . QP_SELLER['address']) . '. Se ainda não a recebeste, espera pela nossa resposta.</p></div>';
	}

	['step' => $step, 'errors' => $errors, 'values' => $values] = qp_return_state();
	$out = '<form class="qp-form qp-form--desistir" id="desistir" method="post" action="' . esc_url(get_permalink() . '#desistir') . '" novalidate>';
	if ($errors) $out .= '<p class="qp-aviso" role="alert">' . esc_html($errors['form'] ?? 'Falta corrigir os campos assinalados.') . '</p>';
	$hidden = '<input type="hidden" name="qp_desistir" value="1">' . wp_nonce_field('qp_desistir', 'qp_nonce', true, false);

	if ($step === 'review') {
		$out .= '<h2>Confirma a tua desistência</h2>' . $summary(qp_return_lines($values)) . '<p>Ao confirmares, desistes da compra. Enviamos-te logo um email com a data e a hora do pedido.</p>' . $hidden;
		foreach ($values as $key => $value) $out .= sprintf('<input type="hidden" name="qp_%s" value="%s">', $key, esc_attr($value));
		return $out . '<input type="hidden" name="qp_codigo" value="' . esc_attr(wp_generate_password(20, false)) . '">'
			. '<p class="qp-botoes"><button type="submit" class="button wp-element-button" name="qp_passo" value="confirmar">Confirmar desistência</button>'
			. '<button type="submit" class="qp-corrigir" name="qp_passo" value="corrigir" data-espera="">Corrigir</button></p></form>';
	}

	if (!$values && is_string($_GET['encomenda'] ?? null)) $values['encomenda'] = mb_substr(sanitize_text_field(wp_unslash($_GET['encomenda'])), 0, 20); // from the link in the order email
	foreach (QP_RETURN_FIELDS as $key => [$label, $type, $required, $auto, $hint, $max]) {
		$id = "qp-$key";
		$bad = isset($errors[$key]);
		$about = trim(($hint ? "$id-ajuda" : '') . ($bad ? " $id-erro" : ''));
		$out .= "<p class=\"qp-campo\"><label for=\"$id\">$label" . ($required ? '' : ' (opcional)') . '</label>'
			. ($hint ? "<span class=\"qp-ajuda\" id=\"$id-ajuda\">" . esc_html($hint) . '</span>' : '')
			. sprintf('<input type="%s" id="%s" name="qp_%s" maxlength="%d" autocomplete="%s"%s%s%s value="%s">', $type, $id, $key, $max, $auto, $required ? ' required' : '', $about ? " aria-describedby=\"$about\"" : '', $bad ? ' aria-invalid="true"' : '', esc_attr($values[$key] ?? ''))
			. ($bad ? "<span class=\"qp-erro\" id=\"$id-erro\">" . esc_html($errors[$key]) . '</span>' : '') . '</p>';
	}
	return $out . '<p class="qp-robo" aria-hidden="true"><label>Site<input type="text" name="qp_site" tabindex="-1" autocomplete="off"></label></p>' . $hidden
		. '<p class="qp-dados">Usamos estes dados só para tratar da tua desistência. Lê a página <a href="' . esc_url(get_privacy_policy_url()) . '" target="_blank">Privacidade</a>.</p>'
		. '<p><button type="submit" class="button wp-element-button" data-espera="A verificar…">Continuar</button></p></form>';
});
