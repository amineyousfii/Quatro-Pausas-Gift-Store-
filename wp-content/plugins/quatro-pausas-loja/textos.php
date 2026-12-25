<?php
/** WooCommerce's Portuguese says "você" and "sua". The shop says "tu". On the left: WooCommerce's English original. */
defined('ABSPATH') || exit;

const QP_TEXTS = [
	// Boxes and cart
	'Add to cart' => 'Adicionar ao carrinho',
	'View cart' => 'Ver carrinho',
	'Choose an option' => 'Escolhe uma opção',
	'Search products&hellip;' => 'Procurar presentes…',
	'Search Results for %1$s' => 'Pesquisa: %1$s',
	'%1$sSearch Results for%2$s %3$s' => '%1$sPesquisa:%2$s %3$s',
	'This product has multiple variants. The options may be chosen on the product page' => 'Escolhe a versão antes de adicionar ao carrinho.',
	'Please select some product options before adding this product to your cart.' => 'Escolhe a versão antes de adicionar ao carrinho.',
	'Sorry, this product is unavailable. Please choose a different combination.' => 'Esta versão não está disponível. Escolhe outra.',
	'No products were found matching your selection.' => 'Não encontrámos caixas com essa pesquisa.',
	'&ldquo;%s&rdquo; has been removed from your cart' => '“%s” saiu do teu carrinho',
	'%s has been removed from your cart.' => '%s saiu do teu carrinho.',
	'%s removed.' => '%s saiu do carrinho.',
	'Your cart is currently empty.' => 'O teu carrinho está vazio.',
	'Your cart is currently empty!' => 'O teu carrinho está vazio.',
	'Your cart is empty' => 'O teu carrinho está vazio.',
	'Your cart' => 'O teu carrinho',
	'Return to shop' => 'Escolhe o teu presente',
	'Browse store' => 'Escolhe o teu presente',
	'No products in the cart.' => 'O teu carrinho está vazio.',
	'Remove item' => 'Remover',
	'Remove this item' => 'Remover',
	'Remove %s from cart' => 'Remover %s do carrinho',
	'Update cart' => 'Atualizar carrinho',
	'Cart updated.' => 'Carrinho atualizado.',
	'Cart totals' => 'Resumo',
	'Shipping' => 'Entrega',
	'Shipping to %s.' => 'Entrega em %s.',
	'Shipping options will be updated during checkout.' => 'Podes mudar a morada no passo seguinte.',
	'Proceed to checkout' => 'Finalizar encomenda',
	'Checkout' => 'Finalizar encomenda',
	'Quantity of %s in your cart.' => 'Quantidade de %s no teu carrinho.',
	// Checkout
	'Place order' => 'Encomendar com obrigação de pagar',
	'Contact information' => 'Contacto',
	'Email address' => 'Email',
	'You are currently checking out as a guest.' => 'Não precisas de criar uma conta.',
	'Click here to log in.' => 'Entrar na minha conta.',
	'Shipping address' => 'Morada',
	'Billing address' => 'Morada da fatura',
	'Billing &amp; Shipping' => 'Morada',
	'Address' => 'Morada',
	'Address (optional)' => 'Morada (opcional)',
	'+ Add %s' => '+ Juntar %s',
	'City' => 'Localidade',
	'Town / City' => 'Localidade',
	'Phone' => 'Telemóvel',
	'Phone (optional)' => 'Telemóvel (opcional)',
	'Use same address for billing' => 'Usar a mesma morada para a fatura',
	'Shipping options' => 'Entrega',
	'Delivery' => 'Entrega',
	'Free' => 'Sem custo extra',
	'Payment options' => 'Pagamento',
	'Additional order information' => 'Fatura',
	'Add a note to your order' => 'Juntar uma nota à encomenda',
	'Notes about your order.' => 'Notas sobre a tua encomenda.',
	'Notes about your order, e.g. special notes for delivery.' => 'Por exemplo, indicações para a entrega.',
	'Your order' => 'A tua encomenda',
	'Please enter a valid %s' => 'Preenche este campo: %s',
	'Please select a %s' => 'Escolhe uma opção: %s',
	'Select a %s' => 'Escolhe: %s',
	'Please select a valid option' => 'Escolhe uma opção.',
	'Please enter a valid email address' => 'Escreve um email válido, por exemplo nome@email.pt.',
	'Please enter a valid postcode' => 'Escreve o código postal assim: 1100-001.',
	'Please read and accept the terms and conditions.' => 'Aceita os termos de venda para continuar.',
	'Please read and accept the terms and conditions to proceed with your order.' => 'Aceita os termos de venda para continuar.',
	'No shipping options are available for this address. Please verify the address is correct or try a different address.' => 'Por agora só entregamos em Portugal Continental. Confirma o código postal.',
	'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.' => 'Por agora só entregamos em Portugal Continental. Confirma o código postal.',
	'No shipping method has been selected. Please double check your address, or contact us if you need any help.' => 'Escolhe a entrega. Se não vês nenhuma opção, confirma o código postal.',
	'Enter a shipping address to view shipping options.' => 'Escreve a morada para veres as opções de entrega.',
	'Enter your address to view shipping options.' => 'Escreve a morada para veres as opções de entrega.',
	'There was a problem with your shipping option.' => 'Houve um problema com a entrega que escolheste.',
	'There was a problem with your payment option.' => 'Houve um problema com o pagamento que escolheste.',
	'Something went wrong. Please contact us to get assistance.' => 'Algo correu mal. Tenta outra vez.',
	'Something went wrong when placing the order. Check your email for order updates before retrying.' => 'Algo correu mal. Vê o teu email antes de tentares outra vez: a encomenda pode já ter entrado.',
	"Something went wrong when placing the order. Check your account's order history or your email for order updates before retrying." => 'Algo correu mal. Vê o teu email antes de tentares outra vez: a encomenda pode já ter entrado.',
	'We were unable to process your order, please try again.' => 'Não conseguimos registar a tua encomenda. Tenta outra vez.',
	'Sorry, your session has expired.' => 'A tua sessão terminou.',
	'There are some issues with the items in your cart. Please go back to the cart page and resolve these issues before checking out.' => 'Há um problema com uma caixa do teu carrinho. Volta ao carrinho para o resolver.',
	'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.' => 'O banco recusou o pagamento. Tenta outra vez ou escolhe outro método.',
	'Total price for <quantity/> <productName/> item: <price/>' => 'Preço total, <quantity/> × <productName/>: <price/>',
	'Total price for <quantity/> <productName/> items: <price/>' => 'Preço total, <quantity/> × <productName/>: <price/>',
	'Please fix the following error before continuing' => 'Corrige isto antes de continuar',
	'Please fix the following errors before continuing' => 'Corrige isto antes de continuar',
	// Page not found
	'Oops! That page can&rsquo;t be found.' => 'Não encontrámos esta página',
	'It looks like nothing was found at this location. Maybe try to search for something else?' => 'Procura um presente ou escolhe uma página no menu.',
	'Remember me' => 'Manter sessão iniciada',
	// Thank you, account
	'Shipping:' => 'Entrega:',
	'Free!' => 'sem custo extra',
	'Order received' => 'Encomenda recebida',
	'Thank you. Your order has been received.' => 'Obrigado. Recebemos a tua encomenda.',
	'Order details' => 'A tua encomenda',
	'Processing' => 'Em preparação',
	'Order #%1$s was placed on %2$s and is currently %3$s.' => 'Encomenda n.º %1$s, feita a %2$s. Estado: %3$s.',
	'No order has been made yet.' => 'Ainda não tens encomendas.',
	'Browse products' => 'Escolhe o teu presente',
	'Login' => 'Entrar',
	'Log in' => 'Entrar',
	'Log out' => 'Sair',
	'Dashboard' => 'Início',
	'Account details' => 'Os teus dados',
	'Addresses' => 'Moradas',
	'Username or email address' => 'Email',
	'Username or email' => 'Email',
	'Lost your password?' => 'Esqueci-me da palavra-passe',
	'Lost your password? Please enter your username or email address. You will receive a link to create a new password via email.' => 'Escreve o teu email. Enviamos-te uma ligação para criares uma palavra-passe nova.',
	'Reset password' => 'Enviar ligação',
	'Enter a new password below.' => 'Escreve a tua palavra-passe nova.',
	'Re-enter new password' => 'Repete a palavra-passe nova',
	'Your password has been reset successfully.' => 'A tua palavra-passe foi mudada.',
	'Current password (leave blank to leave unchanged)' => 'Palavra-passe atual (deixa vazio para não mudar)',
	'New password (leave blank to leave unchanged)' => 'Palavra-passe nova (deixa vazio para não mudar)',
	'This will be how your name will be displayed in the account section and in reviews' => 'É assim que o teu nome aparece na tua conta.',
	'The following addresses will be used on the checkout page by default.' => 'Usamos estas moradas quando finalizas uma encomenda.',
	'You have not set up this type of address yet.' => 'Ainda não tens esta morada.',
	'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)' => 'Olá, %1$s (não és %1$s? <a href="%2$s">Sair</a>)',
	'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">shipping and billing addresses</a>, and <a href="%3$s">edit your password and account details</a>.' => 'Aqui podes ver as tuas <a href="%1$s">encomendas</a>, mudar as tuas <a href="%2$s">moradas</a> e editar <a href="%3$s">os teus dados e a palavra-passe</a>.',
	'A password reset email has been sent to the email address on file for your account, but may take several minutes to show up in your inbox. Please wait at least 10 minutes before attempting another reset.' => 'Enviámos-te um email para mudares a palavra-passe. Pode demorar alguns minutos a chegar.',
	'Password reset email has been sent.' => 'Enviámos-te um email.',
	// Email to the shop
	"[{site_title}]: You've got a new order: #{order_number}" => '[{site_title}] Nova encomenda n.º {order_number}',
	'New order: #{order_number}' => 'Nova encomenda n.º {order_number}',
	'You’ve received a new order from %s:' => 'Encomenda de %s:',
	'You’ve received the following order from %s:' => 'Encomenda de %s:',
	'Congratulations on the sale!' => 'Boa venda!',
	'Congratulations on the sale.' => 'Boa venda!',
	// Emails to customers
	'Your {site_title} order has been received!' => 'Recebemos a tua encomenda na {site_title}',
	'Your {site_title} order is now complete' => 'A tua encomenda na {site_title} está concluída',
	'Your {site_title} account has been created!' => 'A tua conta na {site_title} está criada',
	'Thank you for your order' => 'Obrigado pela tua encomenda',
	'Thanks for shopping with us' => 'Obrigado pela tua compra',
	'Just to let you know &mdash; we’ve received your order, and it is now being processed.' => 'Recebemos a tua encomenda e já a estamos a preparar.',
	"Just to let you know &mdash; we've received your order #%s, and it is now being processed:" => 'Recebemos a tua encomenda n.º %s e já a estamos a preparar:',
	'We’ve received your order and it’s currently on hold until we can confirm your payment has been processed.' => 'Recebemos a tua encomenda. Começamos a prepará-la quando o pagamento for confirmado.',
	'Thanks for your order. It’s on-hold until we confirm that payment has been received.' => 'Recebemos a tua encomenda. Começamos a prepará-la quando o pagamento for confirmado.',
	'We have finished processing your order.' => 'A tua encomenda está concluída.',
	'Here’s a reminder of what you’ve ordered:' => 'Foi isto que encomendaste:',
	'Here’s a reminder of what you’ve bought:' => 'Foi isto que encomendaste:',
	'As a reminder, here are your order details:' => 'Foi isto que encomendaste:',
	'We look forward to fulfilling your order soon.' => 'Até breve.',
	'Thanks again! If you need any help with your order, please contact us at %s.' => 'Obrigado. Se precisares de ajuda com a tua encomenda, escreve-nos para %s.',
	'Thanks again! If you need any help with your order, please contact us at {store_email}.' => 'Obrigado. Se precisares de ajuda com a tua encomenda, escreve-nos para {store_email}.',
	'Your order from %s has been refunded.' => 'Devolvemos o valor da tua encomenda na %s.',
	'We’re sorry to let you know that your order #%1$s has been cancelled.' => 'A tua encomenda n.º %1$s foi cancelada.',
	'A note has been added to your order' => 'Há uma nota nova na tua encomenda',
	'A note has been added to your order from {site_title}' => 'Há uma nota nova na tua encomenda na {site_title}',
	'Note added to your {site_title} order from {order_date}' => 'Há uma nota nova na tua encomenda na {site_title} de {order_date}',
	'The following note has been added to your order:' => 'Juntámos esta nota à tua encomenda:',
	'Unfortunately, we couldn\'t complete your order due to an issue with your payment method.' => 'Não conseguimos concluir a tua encomenda por causa de um problema com o pagamento.',
	'Sorry, your order was unsuccessful' => 'A tua encomenda não ficou concluída',
	'If you\'d like to continue with your purchase, please return to %s and try a different method of payment.' => 'Para continuares, volta a %s e escolhe outro método de pagamento.',
	'Reset your password' => 'Muda a tua palavra-passe',
	'Reset your password for {site_title}' => 'Muda a tua palavra-passe na {site_title}',
	'Set your new password.' => 'Escolhe a tua palavra-passe nova.',
	'Click here to set your new password.' => 'Escolhe a tua palavra-passe nova.',
	'Click here to reset your password' => 'Mudar a palavra-passe',
	'Thanks for creating an account on %s. Here’s a copy of your user details.' => 'A tua conta na %s está criada. Estes são os teus dados.',
	'You can access your account area to view orders, change your password, and more via the link below:' => 'Na tua conta podes ver as encomendas e mudar a palavra-passe:',
	'If you didn\'t request this email, there\'s nothing to worry about, and you can safely ignore it.' => 'Se não pediste este email, podes ignorá-lo.',
];

/** WooCommerce's translation still uses the old spelling (actualizar, factura) and "senha". */
function qp_modern($text) {
	static $from = ['actua', 'Actua', 'factura', 'Factura', 'efectu', 'Efectu', 'activ', 'Activ', 'correct', 'Correct', 'direct', 'Direct', 'selecci', 'Selecci', 'afect', 'recepç', 'senha', 'Senha'];
	static $to = ['atua', 'Atua', 'fatura', 'Fatura', 'efetu', 'Efetu', 'ativ', 'Ativ', 'corret', 'Corret', 'diret', 'Diret', 'seleci', 'Seleci', 'afet', 'receç', 'palavra-passe', 'Palavra-passe'];
	return preg_replace('/(?<!se|Se)cç/u', 'ç', str_replace($from, $to, $text));
}

function qp_text($translated, $text) {
	if (determine_locale() !== 'pt_PT') return $translated;
	if ($text === 'Additional information' && !is_product()) return 'Fatura'; // the NIF block in orders and emails
	return QP_TEXTS[$text] ?? qp_modern($translated);
}
add_filter('gettext_woocommerce', 'qp_text', 20, 2);
add_filter('gettext_with_context_woocommerce', 'qp_text', 20, 2);
add_filter('gettext_blocksy', 'qp_text', 20, 2);
add_filter('ngettext_woocommerce', fn($translated) => determine_locale() === 'pt_PT' ? str_replace(['ao seu carrinho', 'no seu carrinho'], ['ao teu carrinho', 'no teu carrinho'], qp_modern($translated)) : $translated, 20);

// The checkout is drawn by JavaScript, which gets its texts from separate files.
add_filter('load_script_translations', function ($json, $file, $handle, $domain) {
	if ($domain !== 'woocommerce' || !$json || is_admin()) return $json;
	$data = json_decode($json, true);
	if (!isset($data['locale_data']['messages'])) return $json;
	foreach ($data['locale_data']['messages'] as $text => &$ours) {
		if ($text !== '') $ours = isset(QP_TEXTS[$text]) ? [QP_TEXTS[$text]] : array_map(fn($x) => is_string($x) ? qp_modern($x) : $x, (array) $ours);
	}
	unset($ours);
	$data['locale_data']['messages'] += array_map(fn($x) => [$x], QP_TEXTS); // sentences WooCommerce has not translated yet
	return wp_json_encode($data);
}, 20, 4);

add_filter('woocommerce_shipping_package_name', fn() => 'Entrega');

// Thank-you page: its own title, and where the confirmation went.
add_filter('the_title', fn($title, $id = 0) => !is_admin() && (int) $id === (int) get_option('woocommerce_checkout_page_id') && did_action('wp') && is_order_received_page() ? 'Encomenda recebida' : $title, 20, 2);
add_filter('woocommerce_thankyou_order_received_text', fn($text, $order) => $order ? $text . '<span class="qp-email-enviado">Enviámos a confirmação para o teu email.</span>' : $text, 10, 2);

// The "get the app" advert WooCommerce adds to the shop's own order email.
add_action('woocommerce_email', fn($mailer) => remove_action('woocommerce_email_footer', [$mailer->emails['WC_Email_New_Order'], 'mobile_messaging'], 9));

// In emails the delivery name is already printed next to its price, so print the price, not the name again.
add_action('woocommerce_email_before_order_table', fn() => $GLOBALS['qp_in_email'] = true);
add_action('woocommerce_email_after_order_table', fn() => $GLOBALS['qp_in_email'] = false);
add_filter('woocommerce_order_shipping_to_display', fn($shipping, $order) => !empty($GLOBALS['qp_in_email']) && (float) $order->get_shipping_total() === 0.0 ? wc_price(0, ['currency' => $order->get_currency()]) : $shipping, 20, 2);
