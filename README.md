# Quatro Pausas

An online shop for small Christmas gift boxes with a candle, a notebook, a pen, coasters and a pouch. It is made for shoppers and companies in Portugal, so the shop's text is in European Portuguese.

![Header section of the shop: the headline "Neste Natal, oferece uma pausa." next to an open gift box](docs/header.jpg)

> **Status:** in development. The shop runs on a local computer and isn't open yet. Only a test payment is switched on, so nothing is charged.

## Features

**Homepage**

- An open gift box stays in view while you scroll. The picture moves to the candle, the notebook and pen, the coasters and the pouch, one after the other.
- Choosing an object on the picture takes you straight to it.
- People whose device asks for less motion get a calm version.

**Shopping**

- Three boxes: Caixa Completa, Trio da Vela and Trio da Bolsa, in up to three versions (green, violet and classic).
- Filters by type of box, sorting and search.
- A cart that updates its totals by itself when the quantity changes.
- Checkout without an account, with an optional NIF (Portuguese tax number) that is checked for mistakes.
- Delivery in mainland Portugal, or a lower price without delivery for the Caixa Completa.

**After the order**

- Order emails in the shop's own style, with the return information included.
- An online return page in three steps: fill in, check, confirm. The shopper gets a receipt by email.

**For companies**

- A quote form. Each request is saved in the WordPress dashboard and sent by email.

**Privacy**

- Fonts are stored in the theme, so nothing is loaded from Google Fonts.
- No statistics or advertising cookies.

## Built with

| Tool | Version | Used for |
|---|---|---|
| [WordPress](https://wordpress.org/) | 7.2 | The website |
| PHP | 8.2 | The language WordPress runs on |
| [WooCommerce](https://woocommerce.com/) | 11.4.1 | Products, cart, checkout and orders |
| [Blocksy](https://creativethemes.com/blocksy/) | 2.1.66 | Main theme, with our own child theme on top |
| [GSAP](https://gsap.com/) | 3.15.1 | Homepage animation (with ScrollTrigger and SplitText) |
| WooCommerce Stripe Gateway | 11.3.0 | Cards and Apple Pay (not connected yet) |
| WooCommerce PayPal Payments | 4.2.3 | PayPal (not connected yet) |
| Newsreader and Ysabeau | | Fonts |
| [Local](https://localwp.com/) | | Running the shop on a computer |

## Install

This repository holds the code and the pictures. The pages, products, orders and settings are in the database, which is not here because this repository is public.

You need [Local](https://localwp.com/) and [Git](https://git-scm.com/).

1. In Local, create a new site with PHP 8.2. Local makes the database and the `wp-config.php` file for you.
2. Download this repository:

   ```
   git clone https://github.com/amineyousfii/Quatro-Pausas-Gift-Store-.git
   ```

3. Copy everything from the downloaded folder, except the hidden `.git` folder, into the new site's `app/public` folder. Replace the files that are already there and keep `wp-config.php`.
4. Start the site in Local and open **WP Admin**. If WordPress asks to update the database, accept.
5. In **Plugins**, activate **WooCommerce** first, then **Quatro Pausas: regras da loja**.
6. In **Appearance > Themes**, activate **Quatro Pausas**.

You now have the theme and the shop's rules, but an empty shop. To get the complete shop with its pages and products, the owner imports a full export of the original site in Local instead. That file is private.

## Where things are

**Our own code**

| Folder or file | What it does |
|---|---|
| [`wp-content/themes/quatro-pausas/`](wp-content/themes/quatro-pausas/) | The look of the shop |
| [`style.css`](wp-content/themes/quatro-pausas/style.css) | Colours, layout and animation timings |
| [`js/caixa.js`](wp-content/themes/quatro-pausas/js/caixa.js) | The gift box animation on the homepage |
| [`wp-content/plugins/quatro-pausas-loja/`](wp-content/plugins/quatro-pausas-loja/) | The rules of the shop |
| [`quatro-pausas-loja.php`](wp-content/plugins/quatro-pausas-loja/quatro-pausas-loja.php) | Price without delivery, versions, filters and NIF |
| [`orcamento.php`](wp-content/plugins/quatro-pausas-loja/orcamento.php) | Quote form for companies |
| [`devolucoes.php`](wp-content/plugins/quatro-pausas-loja/devolucoes.php) | Online returns and the return information in emails |
| [`textos.php`](wp-content/plugins/quatro-pausas-loja/textos.php) | Portuguese words used by the shop |

**Everything else**

| Folder | What it holds |
|---|---|
| [`wp-content/uploads/`](wp-content/uploads/) | Product pictures and the logo |
| [`docs/`](docs/) | The picture in this README |
| `wp-content/themes/blocksy/`, `wp-content/plugins/woocommerce/` | Made by others. Don't edit them: an update would erase the changes |
| `wp-admin/`, `wp-includes/` | WordPress itself. Don't edit them either |

**In the WordPress dashboard**

| To change | Go to |
|---|---|
| Page texts | Pages |
| Boxes, prices and pictures | Products |
| Colours, header and footer | Appearance > Customize |
| Delivery, payments and emails | WooCommerce > Settings |
| Quote requests | Pedidos de empresas |
| Return requests | Devoluções |

Passwords, the database, logs and customer files are never uploaded. The [`.gitignore`](.gitignore) file keeps them out.
