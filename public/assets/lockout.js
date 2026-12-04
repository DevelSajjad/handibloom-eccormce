/* HandiBloom — login lockout countdown */
(function () {
  'use strict';

  var box = document.getElementById('lockout');
  if (!box) return;

  var total = parseInt(box.getAttribute('data-seconds'), 10);
  if (isNaN(total) || total <= 0) total = 300;
  var remaining = total;

  var clock = document.getElementById('lockoutClock');
  var bar = document.getElementById('lockoutBar');
  var hint = document.getElementById('lockoutHint');

  var form = box.closest('form') || document.querySelector('form');
  var submit = form ? form.querySelector('button[type="submit"]') : null;
  var original = submit ? submit.innerHTML : '';
  var timer = null;

  function fmt(s) {
    var m = Math.floor(s / 60);
    var x = s % 60;
    return (m < 10 ? '0' : '') + m + ':' + (x < 10 ? '0' : '') + x;
  }

  function paint() {
    if (clock) clock.textContent = fmt(remaining);
    if (bar) bar.style.width = (remaining / total * 100) + '%';
    if (submit) {
      submit.disabled = true;
      submit.classList.add('is-locked-btn');
      submit.innerHTML = 'Locked &middot; ' + fmt(remaining);
    }
  }

  function unlock() {
    box.classList.add('is-ready');
    if (hint) hint.textContent = 'you can sign in again';
    if (clock) clock.textContent = '00:00';
    if (bar) bar.style.width = '0%';
    if (submit) {
      submit.disabled = false;
      submit.classList.remove('is-locked-btn');
      submit.innerHTML = original;
    }
  }

  if (remaining <= 0) { unlock(); return; }

  paint();

  timer = setInterval(function () {
    remaining -= 1;
    if (remaining <= 0) {
      clearInterval(timer);
      unlock();
      return;
    }
    paint();
    if (clock) {
      clock.classList.remove('is-tick');
      void clock.offsetWidth; /* restart the tick pulse */
      clock.classList.add('is-tick');
    }
  }, 1000);
})();
