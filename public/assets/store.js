/* HandiBloom storefront interactions. Server-driven cart + wishlist. */
(function (window, $) {
  'use strict';

  var HB = window.HB || {};
  var U = HB.urls || {};
  var csrf = HB.csrf;

  function post(url, data, method) {
    return $.ajax({
      url: url,
      method: method || 'POST',
      data: data,
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    });
  }

  /* ---------- Toast ---------- */
  var toastTimer = null;
  function toast(msg) {
    var $t = $('.toast');
    $t.text(msg).attr('data-open', 'true');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { $t.attr('data-open', 'false'); }, 3000);
  }
  window.HBUI = window.HBUI || {};
  window.HBUI.toast = toast;

  /* ---------- Cart ---------- */
  function refreshCart(opts) {
    opts = opts || {};
    return $.getJSON(U.cartItems).done(function (res) {
      $('.js-cart-count').text(res.count);
      $('.js-cart-badge').text(res.count + (res.count === 1 ? ' piece' : ' pieces'));
      $('[data-cart-label]').attr('aria-label', 'Cart, ' + res.count + (res.count === 1 ? ' item' : ' items'));
      $('#drawer .js-cart-body').html(res.body);
      $('#drawer .js-cart-foot').html(res.foot);
      if (opts.bump) bumpCount();
    });
  }

  function bumpCount() {
    var $c = $('.js-cart-count').removeClass('count-bump');
    if (!$c.length) return;
    void $c[0].offsetWidth;
    $c.addClass('count-bump');
  }

  function openDrawer(trigger) {
    lastFocus = trigger || document.activeElement;
    refreshCart();
    var $d = $('#drawer');
    $d.attr('data-open', 'true').removeAttr('aria-hidden');
    $('body').css('overflow', 'hidden');
    setTimeout(function () {
      var $first = $d.find('button, a').filter(':visible').first();
      if ($first.length) $first.focus();
    }, 80);
  }
  function closeDrawer() {
    $('#drawer').attr('data-open', 'false').attr('aria-hidden', 'true');
    $('body').css('overflow', '');
    if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
  }

  /* ---------- Wishlist ---------- */
  function toggleWish(id, $btn) {
    post(U.wishToggle, { product_id: id }).done(function (res) {
      if ($btn) {
        $btn.toggleClass('is-on', res.added).attr('aria-pressed', res.added ? 'true' : 'false');
      }
      $('.pc-heart[data-wish="' + id + '"]').toggleClass('is-on', res.added).attr('aria-pressed', res.added ? 'true' : 'false');
      var $count = $('.js-wish-count').text(res.count);
      if (res.count > 0) { $count.prop('hidden', false); } else { $count.prop('hidden', true); }
      toast(res.added ? 'Saved to wishlist' : 'Removed from wishlist');
      $(document).trigger('hb:wish');
    });
  }

  /* ---------- Search ---------- */
  function searchRows(query) {
    $.getJSON(U.search, { q: query || '' }).done(function (res) {
      var q = String(query || '').trim();
      $('.js-search-hint').text(q
        ? res.count + (res.count === 1 ? ' piece matches' : ' pieces match') + ' “' + q + '”'
        : '18 pieces in the shop');

      if (!res.results.length) {
        $('.js-search-results').html('<p style="padding:36px 0;text-align:center;font-size:12.5px;color:var(--muted)">Nothing handmade matches that yet. Try “resin”, “candle” or “wishlist” after browsing.</p>');
        return;
      }
      $('.js-search-results').html(res.results.map(function (p) {
        return '<a href="' + p.url + '" class="search-row">'
          + '<span class="search-thumb" style="background:' + p.tint + '"><svg aria-hidden="true" viewBox="0 0 200 200"><use href="#' + p.art + '"/></svg></span>'
          + '<span style="min-width:0;flex:1">'
          + '<span style="display:block;font-size:12px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">' + p.name + '</span>'
          + '<span style="margin-top:2px;display:block;font-size:11px;color:var(--muted)">' + p.price + ' · ' + Number(p.rating).toFixed(1) + ' stars</span>'
          + '</span>'
          + '<svg style="height:14px;width:14px;color:var(--muted)" aria-hidden="true"><use href="#i-arrow"/></svg>'
          + '</a>';
      }).join(''));
    });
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

  var lastFocus = null;

  /* ---------- Global delegation ---------- */
  $(document).on('click', '[data-add]', function (e) {
    e.preventDefault();
    var id = $(this).data('add');
    post(U.cartAdd, { product_id: id }).done(function (res) {
      refreshCart({ bump: true });
      toast(res.message || 'Added to cart');
      openDrawer(this);
    });
  });

  $(document).on('click', '[data-wish]', function (e) {
    e.preventDefault();
    toggleWish($(this).data('wish'), $(this));
  });

  $(document).on('click', '.js-line-inc', function () {
    var key = $(this).data('key');
    var qty = Number($(this).closest('.qty').find('output').text()) + 1;
    post(U.cartQty, { key: key, qty: qty }, 'PATCH').done(function () { refreshCart(); });
  });
  $(document).on('click', '.js-line-dec', function () {
    var key = $(this).data('key');
    var qty = Number($(this).closest('.qty').find('output').text()) - 1;
    if (qty < 1) qty = 1;
    post(U.cartQty, { key: key, qty: qty }, 'PATCH').done(function () { refreshCart(); });
  });
  $(document).on('click', '.js-line-remove', function () {
    var key = $(this).data('key');
    post(U.cartRemove, { key: key }, 'DELETE').done(function (res) {
      refreshCart({ bump: true });
      toast(res.message || 'Removed from cart');
    });
  });

  $(document).on('click', '[data-cart-open]', function () { openDrawer(this); });
  $(document).on('click', '[data-drawer-close]', function () { closeDrawer(); });
  $(document).on('click', '[data-search-open]', function () { openSearch(this); });
  $(document).on('click', '[data-search-close]', function () { closeSearch(); });

  var searchDebounce = null;
  $(document).on('input', '#hb-search', function () {
    var val = $(this).val();
    clearTimeout(searchDebounce);
    searchDebounce = setTimeout(function () { searchRows(val); }, 160);
  });

  $(document).on('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if ($('#search-drawer').attr('data-open') === 'true') closeSearch();
    else if ($('#drawer').attr('data-open') === 'true') closeDrawer();
  });

  /* ---------- Mobile menu ---------- */
  $(document).on('click', '[data-menu-toggle]', function () {
    var open = $(this).attr('aria-expanded') === 'true';
    $(this).attr('aria-expanded', !open).attr('aria-label', open ? 'Open menu' : 'Close menu');
    $('#mobile-menu').toggleClass('is-open', !open);
  });

  /* ---------- Reveal on scroll ---------- */
  function initReveal() {
    if (!('IntersectionObserver' in window)) {
      $('.reveal').addClass('is-in');
      $('.bar-fill').each(function () { $(this).css('width', $(this).data('width')); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-in');
        $(entry.target).find('.bar-fill').each(function () { $(this).css('width', $(this).data('width')); });
        io.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    $('.reveal').each(function () { io.observe(this); });
  }

  /* ---------- Sticky header shadow ---------- */
  $(window).on('scroll', function () {
    $('#site-header').toggleClass('is-stuck hb-header-stuck', $(window).scrollTop() > 8);
  });

  /* ---------- Flash messages from server ---------- */
  var flash = HB.flash || null;
  $(function () {
    if (flash) toast(flash);
    initReveal();
  });

})(window, window.jQuery);
