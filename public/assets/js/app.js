(function () {
  var root = document.documentElement;
  var MIN_SKELETON = 450;
  var startedAt = performance.now();

  function reveal() {
    var wait = Math.max(0, MIN_SKELETON - (performance.now() - startedAt));
    setTimeout(function () { root.classList.remove('is-loading'); }, wait);
  }

  if (document.readyState === 'complete') reveal();
  else window.addEventListener('load', reveal);

  var loader = document.createElement('div');
  loader.className = 'loader';
  loader.setAttribute('role', 'status');
  loader.setAttribute('aria-live', 'polite');
  loader.innerHTML = '<div class="dots" aria-hidden="true"><i></i><i></i><i></i><i></i></div><div class="cap"></div>';
  document.body.appendChild(loader);

  function hideLoader() { loader.setAttribute('data-show', 'false'); }

  window.addEventListener('pageshow', function (e) {
    hideLoader();
    if (e.persisted) root.classList.remove('is-loading');
  });

  function startLoading() {
    root.classList.add('is-loading');
    setTimeout(function () { root.classList.remove('is-loading'); }, 8000);
  }

  function captionFor(form) {
    var path = (form.getAttribute('action') || '').toLowerCase();
    if (path.indexOf('/login') !== -1) return 'Signing you in';
    if (path.indexOf('/register') !== -1) return 'Creating your account';
    if (path.indexOf('/logout') !== -1) return 'Signing you out';
    if (path.indexOf('/reservations') !== -1) return 'Preparing your reservation';
    return 'Please wait';
  }

  function showLoader(form) {
    loader.querySelector('.cap').textContent = captionFor(form);
    loader.setAttribute('data-show', 'true');
    setTimeout(hideLoader, 10000);
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[href]') : null;
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    if (a.target && a.target !== '_self') return;
    if (a.hasAttribute('download') || a.getAttribute('aria-disabled') === 'true') return;
    var href = a.getAttribute('href') || '';
    if (href.charAt(0) === '#' || /^(mailto|tel|javascript):/i.test(href)) return;
    if (a.origin !== location.origin) return;
    if (a.pathname === location.pathname && a.search === location.search) return;
    startLoading();
  });

  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented) return;
    var form = e.target;
    if ((form.method || 'get').toLowerCase() === 'post') showLoader(form);
    else startLoading();
  });
  var toast = document.getElementById('toast');
  var flash = document.getElementById('flash');
  var timer;

  function show(msg, kind) {
    if (!toast || !msg) return;
    clearTimeout(timer);
    toast.textContent = msg;
    toast.setAttribute('data-kind', kind);
    toast.setAttribute('data-show', 'true');
    timer = setTimeout(function () { toast.setAttribute('data-show', 'false'); }, 3200);
  }

  if (flash) {
    if (flash.dataset.error) show(flash.dataset.error, 'error');
    else if (flash.dataset.success) show(flash.dataset.success, 'ok');
  }

  var pill = document.querySelector('.navpill');
  if (pill) {
    var cur = pill.getAttribute('data-i');
    var prev = null;
    try { prev = sessionStorage.getItem('navI'); } catch (e) { prev = null; }
    if (prev !== null && prev !== cur) {
      pill.style.transition = 'none';
      pill.style.setProperty('--i', prev);
      void pill.offsetWidth;
      pill.style.transition = '';
      requestAnimationFrame(function () {
        requestAnimationFrame(function () { pill.style.setProperty('--i', cur); });
      });
    }
    try { sessionStorage.setItem('navI', cur); } catch (e) { return; }
  }

  var detail = document.getElementById('unit-detail');
  document.querySelectorAll('.tile[data-detail]').forEach(function (tile) {
    tile.addEventListener('click', function () {
      document.querySelectorAll('.tile[data-sel="true"]').forEach(function (t) { t.removeAttribute('data-sel'); });
      tile.setAttribute('data-sel', 'true');
      if (detail) detail.textContent = tile.dataset.detail;
    });
  });

  document.querySelectorAll('form[data-busy]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button');
      if (!btn) return;
      btn.textContent = form.dataset.busy;
      setTimeout(function () { btn.disabled = true; }, 0);
    });
  });
})();
