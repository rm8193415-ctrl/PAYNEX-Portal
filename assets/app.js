(function () {
  var root = document.documentElement;
  var side = document.getElementById('side');
  function setMenu(open) { document.body.classList.toggle('menu-open', open); }
  var mb = document.getElementById('menubtn');
  if (mb) mb.addEventListener('click', function () { setMenu(true); });
  document.querySelectorAll('[data-close]').forEach(function (el) {
    el.addEventListener('click', function () { setMenu(false); });
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });

  var tb = document.getElementById('themebtn');
  if (tb) tb.addEventListener('click', function () {
    var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
    root.dataset.theme = next;
    try { localStorage.setItem('pxTheme', next); } catch (e) {}
  });
})();
