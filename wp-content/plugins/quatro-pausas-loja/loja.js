/* Quatro Pausas shop: the colour choice, and what the shop shows while it works.
   Timings follow the theme's motion language (style.css, :root): quick 160 ms, base 240 ms, slow 480 ms, easing "arriving".
   With "reduce motion" switched on, nothing here moves: changes happen at once. Add ?motion to the address to force motion (for testing). */
jQuery($ => {
  const calm = matchMedia('(prefers-reduced-motion: reduce)');
  const force = new URLSearchParams(location.search).has('motion');
  const still = () => calm.matches && !force;
  const ARRIVE = 'cubic-bezier(.22,.61,.36,1)';
  const play = (el, frames, options) => (el && el.animate && !still() ? el.animate(frames, { easing: ARRIVE, ...options }) : null);

  /* 1. Colour choice on the box cards: changes the photo, the links, the version that goes to the cart and the sentence
        screen readers hear once it is in the cart. The new photo loads first, then fades in over the old one, so the card never blinks empty. */
  $(document.body).on('change', '.product .qp-cores input[data-src]', e => {
    const input = e.target, card = input.closest('.product'), { src, srcset, url } = input.dataset;
    const colour = input.parentNode.textContent.trim().toLowerCase();
    const img = card.querySelector('.ct-media-container img, img');
    if (img && src) {
      img.dataset.qpQuer = src; // a later choice wins over a photo that is still loading
      const show = () => {
        if (img.dataset.qpQuer !== src) return;
        img.srcset = srcset;
        img.src = src;
        img.alt = img.alt.replace(/verde|violeta|clássica/i, colour);
        play(img, [{ opacity: 0.35 }, { opacity: 1 }], { duration: 240 });
      };
      const next = new Image();
      next.sizes = img.sizes;
      next.srcset = srcset;
      next.src = src;
      next.decode ? next.decode().then(show, show) : show();
    }
    card.querySelectorAll('a[href]:not(.qp-add):not(.added_to_cart)').forEach(a => { a.href = url; });
    const $add = $(card.querySelector('.qp-add'));
    const said = `${$add.data('product_name')}, ${colour}, está no carrinho.`;
    $add.attr({ href: url, 'data-product_id': input.value, 'data-success_message': said }).data({ product_id: input.value, success_message: said });
  });
  // A card whose first version has sold out starts on the next one: show its photo too.
  $('.product .qp-cores input[data-src]:checked').each((_, input) => {
    const img = input.closest('.product').querySelector('.ct-media-container img, img');
    if (img && img.getAttribute('src') !== input.dataset.src) $(input).trigger('change');
  });

  // Product page: the buttons drive WooCommerce's own list, which stays in the page but out of sight.
  const mark = colour => { const page = document.querySelector('div.product'); if (page) page.dataset.cor = colour; };
  $('[data-qp-select]').each((_, box) => {
    const select = $(box).closest('td, .value, form').find('.qp-select select').first();
    const first = box.querySelector('input:checked');
    if (first && first.value !== select.val()) select.val(first.value).trigger('change'); // the usual version has sold out
    mark(select.val());
    $(box).on('change', 'input', e => { select.val(e.target.value).trigger('change'); mark(e.target.value); });
  });

  /* 2. The cart button in the header gives a small nudge when the number of boxes in it changes, so the eye finds where the box went. */
  const count = () => document.querySelector('#header .ct-dynamic-count-cart')?.textContent.trim();
  let known = count();
  const nudge = () => {
    const now = count();
    if (now === undefined || now === known) return;
    known = now;
    document.querySelectorAll('#header .ct-cart-item').forEach(item => {
      if (item.offsetParent) play(item, [{ transform: 'scale(1)' }, { transform: 'scale(1.08)' }, { transform: 'scale(1)' }], { duration: 360 });
    });
  };
  $(document.body).on('added_to_cart removed_from_cart wc_fragments_refreshed wc_fragments_loaded updated_wc_div', () => setTimeout(nudge));

  /* 3. "Adicionar ao carrinho" on a box card: busy while it works (WooCommerce shows the turning ring; the theme stops a second press),
        then the "Ver carrinho" link fades in beside it. Screen readers hear the sentence from step 1. */
  // A second press while it works (a double click, Enter pressed twice) would add a second box: ignore it.
  document.addEventListener('click', e => {
    if (e.target.closest && e.target.closest('.ajax_add_to_cart.loading')) {
      e.preventDefault();
      e.stopImmediatePropagation();
    }
  }, true);
  // On a box's own page Blocksy marks the button as busy only after loading a small file, so a quick second press would
  // get through and send twice. This counts from the first press until Blocksy is finished, also when adding fails.
  document.addEventListener('submit', e => {
    const form = e.target;
    if (!form.matches('form.cart') || !form.querySelector('[data-add-to-cart="ajax"]')) return;
    if (form.qpAdding) {
      e.preventDefault();
      e.stopImmediatePropagation();
      return;
    }
    const button = e.submitter || form.querySelector('.single_add_to_cart_button');
    let started = false;
    form.qpAdding = true;
    button.setAttribute('aria-busy', 'true');
    const done = () => {
      watch.disconnect();
      clearTimeout(timer);
      form.qpAdding = false;
      button.removeAttribute('aria-busy');
    };
    const watch = new MutationObserver(() => {
      if (button.classList.contains('loading')) started = true;
      else if (started) done();
    });
    watch.observe(button, { attributes: true, attributeFilter: ['class'] });
    const timer = setTimeout(() => { if (!started) done(); }, 10000); // Blocksy's file never came: let the shopper try again
  }, true);
  $(document.body)
    .on('adding_to_cart', (e, $button) => { if ($button) $button.attr('aria-busy', 'true'); })
    .on('added_to_cart', (e, fragments, hash, $button) => {
      if (!$button || !$button.length) return;
      $button.removeAttr('aria-busy');
      if ($button.is('.single_add_to_cart_button')) confirmOnPage($button.get(0));
      setTimeout(() => play($button.parent().find('.added_to_cart').get(0), [{ opacity: 0 }, { opacity: 1 }], { duration: 240 }));
    });

  /* On a box's own page Blocksy adds to the cart without leaving the page. Say it in words, as the cards do:
     a "Ver carrinho" link beside the button, and a sentence for screen readers ("Caixa Completa, verde, está no carrinho."). */
  let voice = null;
  const say = text => {
    if (!voice) {
      voice = Object.assign(document.createElement('div'), { className: 'screen-reader-text' });
      voice.setAttribute('role', 'status');
      document.body.append(voice);
    }
    voice.textContent = '';
    setTimeout(() => { voice.textContent = text; }, 100); // emptied first, so the same sentence is read again after a second add
  };
  const confirmOnPage = button => {
    const form = button.closest('form');
    const name = document.querySelector('.product_title')?.textContent.trim() || '';
    const colour = form?.querySelector('[data-qp-select] input:checked')?.parentNode.textContent.trim().toLowerCase();
    const qty = parseInt(form?.querySelector('input.qty')?.value, 10) || 1;
    say(`${name}${colour ? `, ${colour}` : ''}${qty > 1 ? ` (${qty})` : ''}, está no carrinho.`);
    if (!button.parentNode.querySelector('.added_to_cart')) {
      const cart = (window.wc_add_to_cart_params && wc_add_to_cart_params.cart_url) || document.querySelector('#header a.ct-cart-item')?.href;
      if (cart) button.after(Object.assign(document.createElement('a'), { href: cart, className: 'added_to_cart wc-forward', textContent: 'Ver carrinho' }));
    }
  };

  /* 4. Forms that load a new page (add to cart on a box's page, the company quote form): the button says what is happening
        and can't send twice. Coming back with the browser's Back button gives the button its words back. */
  const busy = (form, text) => {
    const button = form.querySelector('.single_add_to_cart_button, button[type="submit"]');
    if (!button || button.classList.contains('qp-ocupado')) return false;
    button.dataset.qpTexto = button.textContent;
    button.textContent = text;
    button.classList.add('qp-ocupado');
    button.setAttribute('aria-busy', 'true');
    return true;
  };
  document.addEventListener('submit', e => {
    const form = e.target;
    const text = form.matches('form.cart:not(.woocommerce-cart-form)') ? 'A adicionar…' : form.matches('form.qp-form') ? e.submitter?.dataset.espera ?? 'A enviar…' : ''; // data-espera: the button's own words, or empty for no waiting state
    if (!text || e.defaultPrevented) return;
    if (!busy(form, text)) e.preventDefault(); // already sending
  });
  addEventListener('pageshow', e => {
    if (!e.persisted) return;
    document.querySelectorAll('.qp-ocupado').forEach(button => {
      button.textContent = button.dataset.qpTexto;
      button.classList.remove('qp-ocupado');
      button.removeAttribute('aria-busy');
    });
  });

  /* 5. Cart page. A new quantity updates the cart in place:
        - WooCommerce would then scroll the page up to its "Carrinho atualizado." note, a one-second animated scroll after every change.
          The note is still read out (it is an alert), but the page stays where the shopper is; the amounts that changed glow gold for a moment.
          Other notes (an error, a removed box with "Desfazer?") still come into view if they are off screen, at once with "reduce motion".
        - WooCommerce rebuilds the table, so the keyboard focus would fall back to the top of the page: it goes back to the same control.
          (Half a second later WooCommerce would also move the focus to the "Carrinho atualizado." note, pulling the page up to it;
          for a quantity change it doesn't. An error, or a removed box with "Desfazer?", still gets the focus.) */
  if (!document.querySelector('.woocommerce-cart-form')) return;
  let quiet = false;
  let before = null;
  let last = null; // the quantity control that last had the focus: its row and which control
  const snapshot = () => {
    const out = new Map();
    document.querySelectorAll('.woocommerce-cart-form tr.cart_item').forEach(row => {
      const key = row.querySelector('input.qty')?.name;
      const cell = row.querySelector('td.product-subtotal');
      if (key && cell) out.set(key, cell.textContent.trim());
    });
    document.querySelectorAll('.cart_totals tr').forEach(tr => {
      const cell = tr.querySelector('td');
      if (cell) out.set(`.cart_totals tr.${tr.classList[0]} td`, cell.textContent.trim());
    });
    return out;
  };
  const cellFor = key => key.startsWith('.cart_totals')
    ? document.querySelector(key)
    : document.querySelector(`.woocommerce-cart-form input.qty[name="${CSS.escape(key)}"]`)?.closest('tr').querySelector('td.product-subtotal');

  $(document.body)
    .on('change input', '.woocommerce-cart-form input.qty', () => { quiet = true; before = before || snapshot(); })
    .on('focusin', '.woocommerce-cart-form .quantity', e => {
      const row = e.target.closest('tr');
      const kind = ['qty', 'ct-increase', 'ct-decrease'].find(c => e.target.classList.contains(c));
      last = row && kind ? { key: row.querySelector('input.qty')?.name, kind } : null;
    })
    .on('updated_wc_div', () => {
      if (!quiet) return;
      const notes = document.querySelectorAll('.woocommerce-notices-wrapper [role="alert"]');
      if (![...notes].some(note => note.matches('.woocommerce-error, .is-error'))) notes.forEach(note => note.removeAttribute('tabindex'));
      const lost = !document.activeElement || document.activeElement === document.body;
      if (lost && last && last.key) {
        const row = document.querySelector(`.woocommerce-cart-form input.qty[name="${CSS.escape(last.key)}"]`)?.closest('tr');
        row?.querySelector(`.${last.kind}`)?.focus({ preventScroll: true });
        if (row && !row.contains(document.activeElement)) row.querySelector('input.qty')?.focus({ preventScroll: true });
      }
    })
    .on('updated_cart_totals', () => {
      if (!before) return;
      snapshot().forEach((text, key) => {
        if (!before.has(key) || before.get(key) === text) return;
        const cell = cellFor(key);
        if (!cell) return;
        cell.classList.remove('qp-mudou');
        void cell.offsetWidth; // restart the glow
        cell.classList.add('qp-mudou');
      });
      before = null;
    });

  if ($.scroll_to_notices) {
    $.scroll_to_notices = $notes => {
      const note = $notes && $notes.get(0);
      const wasQuiet = quiet;
      quiet = false;
      if (!note) return;
      const error = $notes.is('.woocommerce-error, .is-error') || $notes.find('.woocommerce-error, .is-error').length > 0;
      if (wasQuiet && !error) return;
      const box = note.getBoundingClientRect();
      if (box.top >= 110 && box.bottom <= innerHeight) return; // already in view, under the floating header
      scrollTo({ top: scrollY + box.top - 120, behavior: still() ? 'instant' : 'smooth' });
    };
  }
});
