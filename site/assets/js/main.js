/* BRAIDEA site interactions */
(function () {
  var header = document.getElementById('site-header');
  var toggle = header && header.querySelector('.nav-toggle');
  function onScroll() { if (header) header.classList.toggle('is-scrolled', window.scrollY > 24); }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  if (toggle) toggle.addEventListener('click', function () {
    var open = header.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
  });

  // 背景動画: PC かつモーション軽減なしの時だけ読み込む
  var hero = document.querySelector('.hero');
  var video = hero && hero.querySelector('.hero-video');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (video && !reduce && window.innerWidth > 640 && video.dataset.src) {
    fetch(video.dataset.src, { method: 'HEAD' }).then(function (r) {
      if (!r.ok) return;
      video.src = video.dataset.src; video.play().catch(function () {});
      hero.classList.add('has-video');
    }).catch(function () {});
    var btn = hero.querySelector('.hero-video-toggle');
    if (btn) btn.addEventListener('click', function () {
      if (video.paused) { video.play(); btn.textContent = '❚❚'; btn.setAttribute('aria-label', '背景動画を停止'); }
      else { video.pause(); btn.textContent = '▶'; btn.setAttribute('aria-label', '背景動画を再生'); }
    });
  }

  // スクロール表示（控えめ）
  if (!reduce && 'IntersectionObserver' in window) {
    var targets = document.querySelectorAll('.section-title, .section-label, [class$="-card"], .flow-step, .scope-item, .faq-item, .service-detail');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    targets.forEach(function (el) { el.classList.add('reveal'); io.observe(el); });
  }
})();
