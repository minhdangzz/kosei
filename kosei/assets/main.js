(function () {
  var top = document.querySelector('.top'), b = document.querySelector('.burger');
  if (!top || !b) return;
  function set(open) {
    top.classList.toggle('open', open);
    b.setAttribute('aria-expanded', open);
    b.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
    document.documentElement.style.overflow = open ? 'hidden' : '';
  }
  b.addEventListener('click', function () { set(!top.classList.contains('open')); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && top.classList.contains('open')) { set(false); b.focus(); }
  });
  document.querySelectorAll('.nav a').forEach(function (a) { a.addEventListener('click', function () { set(false); }); });
  var mq = window.matchMedia('(min-width:1221px)');
  if (mq.addEventListener) mq.addEventListener('change', function (m) { if (m.matches) set(false); });
})();
