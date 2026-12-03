/* Injects the shared header + footer. Every page calls this once. */
(function (window, $) {
  'use strict';

  var PAGES = [
    { href: 'index.html', label: 'Home' },
    { href: 'shop.html', label: 'Shop' },
    { href: 'collections.html', label: 'Collections' },
    { href: 'story.html', label: 'Our Story' },
    { href: 'contact.html', label: 'Contact' }
  ];

  var FOOT = [
    {
      title: 'Shop',
      links: [
        { href: 'shop.html', label: 'All pieces' },
        { href: 'shop.html?cat=jewelry', label: 'Jewelry' },
        { href: 'shop.html?cat=bangles', label: 'Bangles' },
        { href: 'shop.html?cat=candles', label: 'Candles' },
        { href: 'shop.html?cat=decor', label: 'Home Décor' },
        { href: 'shop.html?sort=new', label: 'New in' }
      ]
    },
    {
      title: 'Studio',
      links: [
        { href: 'story.html', label: 'Our story' },
        { href: 'story.html#makers', label: 'The makers' },
        { href: 'story.html#process', label: 'How it is made' },
        { href: 'contact.html', label: 'Visit the studio' },
        { href: 'collections.html', label: 'Collections' }
      ]
    },
    {
      title: 'Help',
      links: [
        { href: 'contact.html', label: 'Contact us' },
        { href: 'track.html', label: 'Track an order' },
        { href: 'shipping.html', label: 'Shipping & delivery' },
        { href: 'returns.html', label: 'Returns' },
        { href: 'faq.html', label: 'FAQ' }
      ]
    }
  ];

  function logo(cls) {
    return '<a href="index.html" class="' + cls + '" style="display:flex;align-items:center;gap:10px;color:var(--terra)" aria-label="HandiBloom home">'
      + '<svg style="height:32px;width:32px" aria-hidden="true"><use href="#logo-mark"/></svg>'
      + '<span style="line-height:1.15">'
      + '<span style="display:block;font-size:19px;font-weight:500;letter-spacing:-.015em;color:var(--ink)">HandiBloom</span>'
      + '<span style="margin-top:2px;display:block;font-size:9.5px;letter-spacing:.06em;color:var(--muted)">Handmade with Love</span>'
      + '</span></a>';
  }

  function headerMarkup() {
    var current = (window.HB_PAGE || '').toLowerCase();
    var nav = PAGES.map(function (p) {
      var active = current && p.href.indexOf(current) === 0;
      return '<a href="' + p.href + '" class="nav-link"' + (active ? ' aria-current="page"' : '') + '>' + p.label + '</a>';
    }).join('');

    var mobileNav = PAGES.map(function (p) {
      return '<a href="' + p.href + '" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">' + p.label + '</a>';
    }).join('') + '<a href="account.html" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">Account</a>'
      + '<a href="wishlist.html" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">Wishlist</a>'
      + '<a href="track.html" style="padding:13px 0">Track an order</a>';

    return ''
      + '<header id="site-header" style="position:sticky;top:0;z-index:40;background:rgba(252,248,243,.95);backdrop-filter:blur(6px);transition:box-shadow .3s">'
      +  '<div class="wrap" style="display:flex;height:68px;align-items:center;gap:24px">'
      +    logo('')
      +    '<nav aria-label="Primary" style="margin-inline:auto;display:none;align-items:center;gap:32px;font-size:12.5px;color:rgba(34,48,43,.85)" id="primary-nav">' + nav + '</nav>'
      +    '<div style="margin-inline-start:auto;display:flex;align-items:center;gap:6px" class="header-actions">'
      +      '<button type="button" data-search-open style="display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8);transition:background .2s,color .2s" aria-label="Search the shop" class="hb-icon">'
      +        '<svg style="height:19px;width:19px" aria-hidden="true"><use href="#i-search"/></svg></button>'
      +      '<a href="account.html" style="display:none;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8);transition:background .2s,color .2s" aria-label="Your account" class="hb-icon account-icon">'
      +        '<svg style="height:19px;width:19px" aria-hidden="true"><use href="#i-user"/></svg></a>'
      +      '<a href="wishlist.html" data-wish-label style="position:relative;display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8);transition:background .2s,color .2s" aria-label="Wishlist" class="hb-icon">'
      +        '<svg style="height:19px;width:19px" aria-hidden="true"><use href="#i-heart"/></svg>'
      +        '<span class="js-wish-count" hidden style="position:absolute;top:-2px;inset-inline-end:2px;display:grid;place-items:center;height:16px;min-width:16px;border-radius:999px;background:var(--terra);padding-inline:4px;font-size:9px;font-weight:500;color:#fff">0</span></a>'
      +      '<button type="button" data-cart-open data-cart-label style="position:relative;display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.85);transition:background .2s,color .2s" aria-label="Cart" class="hb-icon">'
      +        '<svg style="height:21px;width:21px" aria-hidden="true"><use href="#i-cart"/></svg>'
      +        '<span class="js-cart-count" style="position:absolute;top:-2px;inset-inline-end:0;display:grid;place-items:center;height:17px;min-width:17px;border-radius:999px;background:var(--rose);padding-inline:4px;font-size:9.5px;font-weight:500;color:#fff" aria-live="polite">0</span></button>'
      +      '<button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu" style="display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8)" class="hb-icon menu-icon">'
      +        '<svg style="height:20px;width:20px" aria-hidden="true"><use href="#i-menu"/></svg></button>'
      +    '</div>'
      +  '</div>'
      +  '<div id="mobile-menu" style="display:none">'
      +    '<nav aria-label="Mobile" style="display:flex;flex-direction:column;padding:4px 20px 14px;font-size:13px;border-top:1px solid rgba(237,230,220,.7)">' + mobileNav + '</nav>'
      +  '</div>'
      + '</header>';
  }

  function footerMarkup() {
    var cols = FOOT.map(function (col) {
      return '<div>'
        + '<p style="font-size:10px;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:var(--muted)">' + col.title + '</p>'
        + '<ul style="margin-top:12px;display:flex;flex-direction:column;gap:9px;font-size:12px">'
        + col.links.map(function (l) { return '<li><a href="' + l.href + '" style="color:rgba(34,48,43,.72);transition:color .2s" onmouseover="this.style.color=\'#C4705B\'" onmouseout="this.style.color=\'rgba(34,48,43,.72)\'">' + l.label + '</a></li>'; }).join('')
        + '</ul></div>';
    }).join('');

    return ''
      + '<footer style="border-top:1px solid var(--line);background:var(--paper);margin-top:64px">'
      +  '<div class="wrap" style="padding-block:52px 24px">'
      +    '<div class="footer-cols-grid" style="display:grid;gap:36px;grid-template-columns:1fr">'
      +      '<div style="max-width:320px">'
      +        logo('')
      +        '<p style="margin-top:14px;font-size:12px;line-height:1.75;color:var(--muted)">Small-batch jewelry, candles and home pieces, made by hand in India. Twelve makers, one shared table.</p>'
      +        '<div style="margin-top:16px;display:flex;align-items:center;gap:6px">'
      +        '<a href="contact.html" aria-label="Facebook" class="hb-icon" style="display:grid;place-items:center;height:36px;width:36px;border-radius:999px;color:rgba(34,48,43,.7);transition:background .2s,color .2s"><svg style="height:17px;width:17px" aria-hidden="true"><use href="#i-facebook"/></svg></a>'
      +        '<a href="contact.html" aria-label="Instagram" class="hb-icon" style="display:grid;place-items:center;height:36px;width:36px;border-radius:999px;color:rgba(34,48,43,.7);transition:background .2s,color .2s"><svg style="height:17px;width:17px" aria-hidden="true"><use href="#i-instagram"/></svg></a>'
      +        '<a href="contact.html" aria-label="YouTube" class="hb-icon" style="display:grid;place-items:center;height:36px;width:36px;border-radius:999px;color:rgba(34,48,43,.7);transition:background .2s,color .2s"><svg style="height:17px;width:17px" aria-hidden="true"><use href="#i-youtube"/></svg></a>'
      +        '<a href="contact.html" aria-label="WhatsApp" class="hb-icon" style="display:grid;place-items:center;height:36px;width:36px;border-radius:999px;color:rgba(34,48,43,.7);transition:background .2s,color .2s"><svg style="height:17px;width:17px" aria-hidden="true"><use href="#i-whatsapp"/></svg></a>'
      +        '<a href="contact.html" aria-label="TikTok" class="hb-icon" style="display:grid;place-items:center;height:36px;width:36px;border-radius:999px;color:rgba(34,48,43,.7);transition:background .2s,color .2s"><svg style="height:17px;width:17px" aria-hidden="true"><use href="#i-tiktok"/></svg></a>'
      +        '</div>'
      +      '</div>'
      +      '<div class="footer-cols" style="display:grid;gap:28px;grid-template-columns:repeat(3,minmax(0,1fr))">' + cols + '</div>'
      +    '</div>'
      +    '<div style="margin-top:40px;display:flex;flex-direction:column;gap:12px;border-top:1px solid var(--line);padding-top:20px;font-size:11px;color:var(--muted)">'
      +      '<p>&copy; 2026 HandiBloom. A demo storefront — no payments are taken.</p>'
      +      '<div style="display:flex;flex-wrap:wrap;gap:20px">'
      +        '<a href="privacy.html" style="transition:color .2s" onmouseover="this.style.color=\'#22302B\'" onmouseout="this.style.color=\'\'">Privacy Policy</a>'
      +        '<a href="terms.html" style="transition:color .2s" onmouseover="this.style.color=\'#22302B\'" onmouseout="this.style.color=\'\'">Terms of Service</a>'
      +        '<a href="shipping.html" style="transition:color .2s" onmouseover="this.style.color=\'#22302B\'" onmouseout="this.style.color=\'\'">Shipping</a>'
      +        '<a href="returns.html" style="transition:color .2s" onmouseover="this.style.color=\'#22302B\'" onmouseout="this.style.color=\'\'">Returns</a>'
      +        '<a href="faq.html" style="transition:color .2s" onmouseover="this.style.color=\'#22302B\'" onmouseout="this.style.color=\'\'">FAQ</a>'
      +      '</div>'
      +    '</div>'
      +  '</div>'
      + '</footer>';
  }

  window.HBLayout = {
    header: headerMarkup,
    footer: footerMarkup
  };

  // Inject synchronously: scripts load at the end of <body>, so the wrappers exist.
  var $header = $('#hb-header');
  if ($header.length) $header.replaceWith(headerMarkup());
  var $footer = $('#hb-footer');
  if ($footer.length) $footer.replaceWith(footerMarkup());

  var css = ''
    + '@media (min-width:768px){#primary-nav{display:flex !important}.menu-icon{display:none !important}.account-icon{display:grid !important}}'
    + '@media (max-width:767px){#mobile-menu.is-open{display:block !important}}'
    + '@media (min-width:900px){.footer-cols-grid{grid-template-columns:320px minmax(0,1fr) !important}}'
    + '.hb-icon:hover{background:var(--sand);color:var(--terra) !important}'
    + '.hb-header-stuck{box-shadow:0 6px 22px -14px rgba(70,50,35,.45)}'
    + '@media (max-width:420px){#site-header .wrap{padding-inline:12px;gap:8px}'
    + ' #site-header .hb-icon{height:34px;width:34px}'
    + ' #site-header .header-actions{gap:1px}'
    + ' #site-header a span span:first-child{font-size:16px;letter-spacing:-.02em}'
    + ' #site-header a span span:last-child{font-size:8.5px}'
    + ' #site-header svg{height:26px !important;width:26px !important}'
    + ' #site-header .hb-icon svg{height:18px !important;width:18px !important}'
    + ' .drawer-panel{max-width:100%}}'
    + 'a{text-decoration:none;color:inherit}'
    + 'button{background:none;border:0;cursor:pointer;font:inherit;color:inherit}'
    + 'ul{list-style:none;margin:0;padding:0}'
    + 'svg{display:block}'
    + '#hb-header .logo-mark{display:block;height:32px;width:32px;flex-shrink:0}'
    + '#hb-header svg{display:block}';
  document.head.insertAdjacentHTML('beforeend', '<style>' + css + '</style>');

  $(window).on('scroll', function () {
    $('#site-header').toggleClass('hb-header-stuck', $(window).scrollTop() > 8);
  });
})(window, window.jQuery);
