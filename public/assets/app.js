/* HandiBloom storefront app: persistence, drawers, search, shared components. */
(function (window, $) {
  'use strict';

  var C = window.HB_CATALOG;
  var CART_KEY = 'hb.cart.v1';
  var WISH_KEY = 'hb.wish.v1';
  var ORDER_KEY = 'hb.orders.v1';

  function readJSON(key, fallback) {
    try {
      var raw = window.localStorage.getItem(key);
      if (!raw) return fallback;
      var parsed = JSON.parse(raw);
      return parsed == null ? fallback : parsed;
    } catch (e) { return fallback; }
  }

  function writeJSON(key, value) {
    try { window.localStorage.setItem(key, JSON.stringify(value)); } catch (e) { /* private mode */ }
  }

  function money(n) {
    return '\u09F3' + Number(n).toLocaleString('en-IN');
  }

  var Store = {
    money: money,

    product: function (id) {
      for (var i = 0; i < C.products.length; i++) { if (C.products[i].id === id) return C.products[i]; }
      return null;
    },

    maker: function (id) {
      for (var i = 0; i < C.makers.length; i++) { if (C.makers[i].id === id) return C.makers[i]; }
      return C.makers[0];
    },

    cart: function () { return readJSON(CART_KEY, []); },
    wishlist: function () { return readJSON(WISH_KEY, []); },
    orders: function () { return readJSON(ORDER_KEY, []); },

    saveCart: function (cart) { writeJSON(CART_KEY, cart); $(document).trigger('hb:cart'); },
    saveWish: function (list) { writeJSON(WISH_KEY, list); $(document).trigger('hb:wish'); },
    saveOrders: function (list) { writeJSON(ORDER_KEY, list); },

    lineKey: function (id, variant) { return id + '::' + variant; },

    addToCart: function (product, variant, qty, opts) {
      variant = variant || (product.colors && product.colors[0] ? product.colors[0].name : 'One size');
      qty = qty || 1;
      opts = opts || {};
      var cart = Store.cart();
      var key = Store.lineKey(product.id, variant);
      var found = null;
      for (var i = 0; i < cart.length; i++) { if (Store.lineKey(cart[i].id, cart[i].variant) === key) { found = cart[i]; break; } }
      if (found) {
        found.qty += qty;
      } else {
        cart.push({
          id: product.id,
          variant: variant,
          qty: qty,
          gift: !!opts.gift,
          price: product.price,
          name: product.name,
          art: opts.art || product.art,
          tint: product.tint
        });
      }
      Store.saveCart(cart);
      return cart;
    },

    addLine: function (line) {
      var cart = Store.cart();
      var key = line.id + '::' + line.variant;
      var found = null;
      for (var i = 0; i < cart.length; i++) { if (cart[i].id + '::' + cart[i].variant === key) { found = cart[i]; break; } }
      if (found) { found.qty += line.qty || 1; } else { cart.push($.extend({ qty: 1 }, line)); }
      Store.saveCart(cart);
      return cart;
    },

    setQty: function (key, qty) {
      var cart = Store.cart();
      cart = cart.map(function (line) {
        if (line.id + '::' + line.variant === key) { line.qty = Math.max(1, Math.min(10, qty)); }
        return line;
      });
      Store.saveCart(cart);
    },

    removeLine: function (key) {
      Store.saveCart(Store.cart().filter(function (line) { return line.id + '::' + line.variant !== key; }));
    },

    clearCart: function () { Store.saveCart([]); },

    cartCount: function () {
      return Store.cart().reduce(function (sum, line) { return sum + line.qty; }, 0);
    },

    subtotal: function () {
      return Store.cart().reduce(function (sum, line) {
        return sum + line.price * line.qty + (line.gift ? 60 * line.qty : 0);
      }, 0);
    },

    shipping: function () {
      var sub = Store.subtotal();
      if (!sub) return 0;
      return sub >= 999 ? 0 : 60;
    },

    total: function () { return Store.subtotal() + Store.shipping(); },

    toggleWish: function (id) {
      var list = Store.wishlist();
      var at = list.indexOf(id);
      if (at > -1) { list.splice(at, 1); } else { list.push(id); }
      Store.saveWish(list);
      return at === -1;
    },

    inWish: function (id) { return Store.wishlist().indexOf(id) > -1; },

    saveOrder: function (order) {
      var list = Store.orders();
      order.id = order.id || ('HB' + String(Date.now()).slice(-8));
      order.placed = new Date().toISOString();
      list.unshift(order);
      Store.saveOrders(list);
      return order;
    }
  };
  window.HB = Store;

  /* ---------- Shared markup ---------- */

  function starsMarkup(rating) {
    var out = '<span class="stars" aria-hidden="true">';
    for (var i = 1; i <= 5; i++) {
      out += '<svg class="' + (i <= Math.round(rating) ? '' : 'off') + '" viewBox="0 0 24 24"><use href="#i-star"/></svg>';
    }
    return out + '</span>';
  }

  function productCard(p) {
    var badge = '';
    if (p.tag === 'best') badge = '<span class="pc-badge">Bestseller</span>';
    if (p.tag === 'new') badge = '<span class="pc-badge new">New in</span>';
    var on = Store.inWish(p.id);
    var compare = p.compare ? '<span class="pc-compare">' + money(p.compare) + '</span>' : '';
    return ''
      + '<article class="product-card" data-id="' + p.id + '">'
      +   '<div class="pc-media" style="background:' + p.tint + '">'
      +     '<a href="product.html?id=' + p.id + '" aria-label="View ' + p.name + '">'
      +       (p.image ? '<img class="pc-photo" src="' + p.image + '" alt="' + p.name + '" loading="lazy" />' : '<svg aria-hidden="true" viewBox="0 0 200 200"><use href="#' + p.art + '"/></svg>')
      +     '</a>'
      +     badge
      +     '<button type="button" class="pc-heart' + (on ? ' is-on' : '') + '" data-wish="' + p.id + '" aria-pressed="' + on + '" aria-label="' + (on ? 'Remove ' + p.name + ' from wishlist' : 'Save ' + p.name + ' to wishlist') + '">'
      +       '<svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-heart"/></svg>'
      +     '</button>'
      +   '</div>'
      +   '<div style="padding:12px 4px 2px">'
      +     '<h3 class="pc-name"><a href="product.html?id=' + p.id + '">' + p.name + '</a></h3>'
      +     '<div style="margin-top:8px;display:flex;align-items:flex-end;justify-content:space-between;gap:8px">'
      +       '<div>'
      +         '<p class="pc-price">' + money(p.price) + ' ' + compare + '</p>'
      +         '<p class="pc-meta">' + starsMarkup(p.rating) + '<span style="color:rgba(34,48,43,.7)">' + p.rating.toFixed(1) + '</span><span>(' + p.reviews + ')</span></p>'
      +       '</div>'
      +       '<button type="button" class="pc-add" data-add="' + p.id + '" aria-label="Add ' + p.name + ' to cart">'
      +         '<svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-cart"/></svg>'
      +       '</button>'
      +     '</div>'
      +   '</div>'
      + '</article>';
  }

  function renderGrid($el, list) {
    if (!list.length) {
      $el.html('<p style="grid-column:1/-1;border:1px dashed var(--line-2);border-radius:14px;padding:44px 20px;text-align:center;font-size:12.5px;color:var(--muted)">Nothing here yet. Try another category or clear your filters.</p>');
      return;
    }
    $el.html(list.map(productCard).join(''));
  }

  /* ---------- Drawers ---------- */

  function drawerMarkup() {
    return ''
      + '<div class="drawer" id="drawer" data-open="false" aria-hidden="true">'
      +   '<div class="drawer-shade" data-drawer-close></div>'
      +   '<aside class="drawer-panel" role="dialog" aria-modal="true" aria-label="Shopping cart">'
      +     '<header style="display:flex;align-items:center;justify-content:space-between;gap:16px;border-bottom:1px solid var(--line);padding:18px 20px">'
      +       '<div style="display:flex;align-items:center;gap:10px">'
      +         '<h2 style="font-size:16px;font-weight:500">Your cart</h2>'
      +         '<span class="js-cart-badge" style="border-radius:999px;background:var(--sand);padding:3px 9px;font-size:10px;color:rgba(34,48,43,.7)">0 pieces</span>'
      +       '</div>'
      +       '<button type="button" class="btn btn-soft" style="height:40px;width:40px;padding:0;border-radius:999px" data-drawer-close aria-label="Close cart">'
      +         '<svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-close"/></svg>'
      +       '</button>'
      +     '</header>'
      +     '<div class="js-cart-body" style="flex:1;overflow-y:auto;padding:6px 20px 20px"></div>'
      +     '<footer class="js-cart-foot" style="border-top:1px solid var(--line);padding:16px 20px max(16px, env(safe-area-inset-bottom))"></footer>'
      +   '</aside>'
      + '</div>';
  }

  function cartLineMarkup(line, i) {
    var p = Store.product(line.id);
    var giftNote = line.gift ? '<p style="font-size:10px;color:var(--sagedeep);margin-top:2px">Gift wrap included</p>' : '';
    var lineTotal = line.price * line.qty + (line.gift ? 60 * line.qty : 0);
    return ''
      + '<div style="display:flex;gap:12px;border-bottom:1px solid rgba(237,230,220,.8);padding:14px 0">'
      +   '<span style="display:grid;place-items:center;height:76px;width:60px;flex-shrink:0;overflow:hidden;border-radius:10px;border:1px solid var(--line);background:' + (line.tint || '#F7F1EA') + '">'
      +     '<svg style="height:100%;width:100%" aria-hidden="true" viewBox="0 0 200 200"><use href="#' + (line.art || 'art-earrings') + '"/></svg>'
      +   '</span>'
      +   '<div style="min-width:0;flex:1">'
      +     '<div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">'
      +       '<div style="min-width:0">'
      +         '<p style="font-size:12px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">' + line.name + '</p>'
      +         '<p style="margin-top:2px;font-size:10.5px;color:var(--muted)">' + line.variant + '</p>'
      +         giftNote
      +       '</div>'
      +       '<button type="button" class="js-line-remove" data-key="' + line.id + '::' + line.variant + '" style="display:grid;place-items:center;height:28px;width:28px;flex-shrink:0;border-radius:999px;color:var(--muted);transition:color .2s" aria-label="Remove ' + line.name + '">'
      +         '<svg style="height:13px;width:13px" aria-hidden="true"><use href="#i-close"/></svg>'
      +       '</button>'
      +     '</div>'
      +     '<div style="margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:8px">'
      +       '<div class="qty" style="height:32px">'
      +         '<button type="button" class="js-line-dec" data-key="' + line.id + '::' + line.variant + '" style="height:32px;width:32px" aria-label="Decrease quantity"><svg style="height:12px;width:12px" aria-hidden="true"><use href="#i-minus"/></svg></button>'
      +         '<output style="font-size:11.5px">' + line.qty + '</output>'
      +         '<button type="button" class="js-line-inc" data-key="' + line.id + '::' + line.variant + '" style="height:32px;width:32px" aria-label="Increase quantity"><svg style="height:12px;width:12px" aria-hidden="true"><use href="#i-plus"/></svg></button>'
      +       '</div>'
      +       '<span style="font-size:12px;font-weight:500">' + money(lineTotal) + '</span>'
      +     '</div>'
      +   '</div>'
      + '</div>';
  }

  function renderCart() {
    var cart = Store.cart();
    var count = Store.cartCount();
    $('.js-cart-count').text(count);
    $('.js-cart-badge').text(count + (count === 1 ? ' piece' : ' pieces'));
    $('[data-cart-label]').attr('aria-label', 'Cart, ' + count + (count === 1 ? ' item' : ' items'));

    var $body = $('.js-cart-body');
    if (!cart.length) {
      $body.html(
        '<div style="display:grid;place-items:center;height:100%;padding:40px 0;text-align:center">'
        + '<div style="max-width:240px">'
        + '<span style="margin:0 auto;display:grid;place-items:center;height:56px;width:56px;border-radius:999px;border:1px solid var(--line);background:#fff">'
        + '<svg style="height:22px;width:22px;color:var(--muted)" aria-hidden="true"><use href="#i-cart"/></svg></span>'
        + '<p style="margin-top:16px;font-size:15px;font-weight:500">Nothing here yet</p>'
        + '<p style="margin-top:4px;font-size:12px;line-height:1.7;color:var(--muted)">Pick a piece and it will wait here for you.</p>'
        + '<a href="shop.html" class="btn btn-ghost btn-sm" style="margin-top:18px">Browse the shop</a>'
        + '</div></div>'
      );
      $('.js-cart-foot').html(
        '<p style="text-align:center;font-size:11px;color:var(--muted)">Free delivery over ৳999.</p>'
      );
      return;
    }

    $body.html(cart.map(cartLineMarkup).join(''));

    var sub = Store.subtotal();
    var ship = Store.shipping();
    var prog = Math.min(100, Math.round(sub / 999 * 100));
    var toFree = Math.max(0, 999 - sub);

    $('.js-cart-foot').html(
      '<div>'
      + '<div style="display:flex;align-items:center;justify-content:space-between;font-size:11px;color:var(--muted)">'
      + '<span>' + (toFree > 0 ? 'Add ' + money(toFree) + ' for free delivery' : 'Free delivery unlocked') + '</span>'
      + '<span>' + prog + '%</span></div>'
      + '<div style="margin-top:6px;height:4px;overflow:hidden;border-radius:999px;background:#EFE7DC">'
      + '<span style="display:block;height:100%;border-radius:999px;background:' + (toFree > 0 ? 'var(--clay)' : 'var(--sage)') + ';width:' + prog + '%"></span></div>'
      + '</div>'
      + '<dl style="margin-top:14px;display:flex;flex-direction:column;gap:6px;font-size:12px">'
      + '<div style="display:flex;justify-content:space-between;color:var(--muted)"><dt>Subtotal</dt><dd>' + money(sub) + '</dd></div>'
      + '<div style="display:flex;justify-content:space-between;color:var(--muted)"><dt>Delivery</dt><dd>' + (ship ? money(ship) : 'Free') + '</dd></div>'
      + '<div style="display:flex;justify-content:space-between;padding-top:6px;font-size:14px;font-weight:500"><dt>Total</dt><dd>' + money(sub + ship) + '</dd></div>'
      + '</dl>'
      + '<a href="checkout.html" class="btn btn-ink btn-block" style="margin-top:14px">Checkout</a>'
      + '<a href="cart.html" class="btn btn-soft btn-block btn-sm" style="margin-top:8px">View full cart</a>'
    );
  }

  function renderWish() {
    var list = Store.wishlist();
    $('.js-wish-count').text(list.length).prop('hidden', list.length === 0);
    $('[data-wish-label]').attr('aria-label', 'Wishlist, ' + list.length + (list.length === 1 ? ' item' : ' items'));
    $('.pc-heart').each(function () {
      var on = Store.inWish($(this).data('wish'));
      $(this).toggleClass('is-on', on).attr('aria-pressed', on ? 'true' : 'false');
    });
  }

  var toastTimer = null;
  function toast(msg) {
    var $t = $('.toast');
    $t.text(msg).attr('data-open', 'true');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { $t.attr('data-open', 'false'); }, 3000);
  }

  function bumpCount() {
    var $c = $('.js-cart-count').removeClass('count-bump');
    if (!$c.length) return;
    void $c[0].offsetWidth;
    $c.addClass('count-bump');
  }

  /* ---------- Drawer control ---------- */

  var lastFocus = null;

  function openDrawer(trigger) {
    lastFocus = trigger || document.activeElement;
    var $d = $('#drawer');
    renderCart();
    $d.attr('data-open', 'true').removeAttr('aria-hidden');
    $('body').css('overflow', 'hidden');
    setTimeout(function () {
      var $first = $d.find('button, a').filter(':visible').first();
      if ($first.length) $first.focus();
    }, 80);
  }

  function closeDrawer() {
    var $d = $('#drawer');
    $d.attr('data-open', 'false').attr('aria-hidden', 'true');
    $('body').css('overflow', '');
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  }

  /* ---------- Search ---------- */

  function searchMarkup() {
    return ''
      + '<div class="drawer" id="search-drawer" data-open="false" aria-hidden="true">'
      +   '<div class="drawer-shade" data-search-close></div>'
      +   '<aside class="drawer-panel" style="max-width:520px" role="dialog" aria-modal="true" aria-label="Search">'
      +     '<header style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 20px">'
      +       '<h2 style="font-size:16px;font-weight:500">Search</h2>'
      +       '<button type="button" class="btn btn-soft" style="height:40px;width:40px;padding:0;border-radius:999px" data-search-close aria-label="Close search">'
      +         '<svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-close"/></svg>'
      +       '</button>'
      +     '</header>'
      +     '<div style="padding:0 20px">'
      +       '<div style="display:flex;align-items:center;gap:10px;border-bottom:1px solid var(--line-2);padding-bottom:10px">'
      +         '<svg style="height:18px;width:18px;color:var(--muted)" aria-hidden="true"><use href="#i-search"/></svg>'
      +         '<label for="hb-search" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Search products</label>'
      +         '<input id="hb-search" type="search" placeholder="Try “resin”, “candle”, “bangle”…" autocomplete="off" style="height:40px;width:100%;border:0;background:transparent;font-size:14px;outline:none" />'
      +       '</div>'
      +       '<p class="js-search-hint" style="margin-top:10px;font-size:11px;color:var(--muted)"></p>'
      +     '</div>'
      +     '<div class="js-search-results" style="flex:1;overflow-y:auto;padding:12px 20px 24px"></div>'
      +   '</aside>'
      + '</div>';
  }

  function searchRows(query) {
    var q = String(query || '').trim().toLowerCase();
    var list = C.products.filter(function (p) {
      return !q || p.name.toLowerCase().indexOf(q) > -1 || p.cat.indexOf(q) > -1;
    });
    $('.js-search-hint').text(q
      ? list.length + (list.length === 1 ? ' piece matches' : ' pieces match') + ' “' + String(query).trim() + '”'
      : C.products.length + ' pieces in the shop');

    if (!list.length) {
      $('.js-search-results').html('<p style="padding:36px 0;text-align:center;font-size:12.5px;color:var(--muted)">Nothing handmade matches that yet. Try “resin”, “candle” or “wishlist” after browsing.</p>');
      return;
    }

    $('.js-search-results').html(list.slice(0, 8).map(function (p) {
      return '<a href="product.html?id=' + p.id + '" style="display:flex;align-items:center;gap:12px;border-radius:12px;border:1px solid var(--line);background:#fff;padding:10px;margin-bottom:8px;transition:border-color .2s" onmouseover="this.style.borderColor=\'#E3C9BC\'" onmouseout="this.style.borderColor=\'#EDE6DC\'">'
        + '<span style="display:grid;place-items:center;height:52px;width:52px;flex-shrink:0;overflow:hidden;border-radius:8px;background:' + p.tint + '">'
        + '<svg style="height:100%;width:100%" aria-hidden="true" viewBox="0 0 200 200"><use href="#' + p.art + '"/></svg></span>'
        + '<span style="min-width:0;flex:1">'
        + '<span style="display:block;font-size:12px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">' + p.name + '</span>'
        + '<span style="margin-top:2px;display:block;font-size:11px;color:var(--muted)">' + money(p.price) + ' · ' + p.rating.toFixed(1) + ' stars</span>'
        + '</span>'
        + '<svg style="height:14px;width:14px;color:var(--muted)" aria-hidden="true"><use href="#i-arrow"/></svg>'
        + '</a>';
    }).join(''));
  }

  function openSearch(trigger) {
    lastFocus = trigger || document.activeElement;
    var $d = $('#search-drawer');
    $d.attr('data-open', 'true').removeAttr('aria-hidden');
    $('body').css('overflow', 'hidden');
    searchRows('');
    setTimeout(function () { $('#hb-search').val('').trigger('focus'); }, 120);
  }

  function closeSearch() {
    $('#search-drawer').attr('data-open', 'false').attr('aria-hidden', 'true');
    $('body').css('overflow', '');
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  }

  /* ---------- Global delegation ---------- */

  $(document).on('click', '[data-add]', function (e) {
    e.preventDefault();
    var p = Store.product($(this).data('add'));
    if (!p) return;
    Store.addToCart(p, null, 1);
    renderCart(); renderWish(); bumpCount();
    toast(p.name + ' added to cart');
    var $btn = $(this).addClass('count-bump');
    setTimeout(function () { $btn.removeClass('count-bump'); }, 500);
  });

  $(document).on('click', '[data-wish]', function (e) {
    e.preventDefault();
    var id = $(this).data('wish');
    var added = Store.toggleWish(id);
    renderWish();
    toast(added ? 'Saved to wishlist' : 'Removed from wishlist');
  });

  $(document).on('click', '.js-line-inc', function () {
    var key = $(this).data('key');
    var line = Store.cart().filter(function (l) { return l.id + '::' + l.variant === key; })[0];
    if (line) Store.setQty(key, line.qty + 1);
    renderCart();
  });

  $(document).on('click', '.js-line-dec', function () {
    var key = $(this).data('key');
    var line = Store.cart().filter(function (l) { return l.id + '::' + l.variant === key; })[0];
    if (line) Store.setQty(key, line.qty - 1);
    renderCart();
  });

  $(document).on('click', '.js-line-remove', function () {
    Store.removeLine($(this).data('key'));
    renderCart(); bumpCount();
    toast('Removed from cart');
  });

  $(document).on('click', '[data-cart-open]', function () { openDrawer(this); });
  $(document).on('click', '[data-drawer-close]', function () { closeDrawer(); });
  $(document).on('click', '[data-search-open]', function () { openSearch(this); });
  $(document).on('click', '[data-search-close]', function () { closeSearch(); });

  $(document).on('input', '#hb-search', function () { searchRows($(this).val()); });

  $(document).on('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if ($('#search-drawer').attr('data-open') === 'true') closeSearch();
    else if ($('#drawer').attr('data-open') === 'true') closeDrawer();
  });

  $(document).on('hb:cart hb:wish', function () { renderCart(); renderWish(); });

  $(function () {
    $('body').prepend('<div class="toast" role="status" aria-live="polite" data-open="false"></div>');
    $('body').append(drawerMarkup()).append(searchMarkup());

    renderCart();
    renderWish();

    // Mobile menu
    $(document).on('click', '[data-menu-toggle]', function () {
      var open = $(this).attr('aria-expanded') === 'true';
      $(this).attr('aria-expanded', !open).attr('aria-label', open ? 'Open menu' : 'Close menu');
      $('#mobile-menu').toggleClass('is-open', !open);
    });

    // Reveal on scroll
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-in');
          $(entry.target).find('.bar-fill').each(function () { $(this).css('width', $(this).data('width')); });
          io.unobserve(entry.target);
        });
      }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
      $('.reveal').each(function () { io.observe(this); });
    } else {
      $('.reveal').addClass('is-in');
    }

    // Sticky header shadow
    $(window).on('scroll', function () {
      $('#site-header').toggleClass('is-stuck', $(window).scrollTop() > 8);
    });
  });

  window.HBUI = {
    productCard: productCard,
    renderGrid: renderGrid,
    stars: starsMarkup,
    toast: toast,
    openDrawer: openDrawer,
    renderCart: renderCart
  };
})(window, window.jQuery);
