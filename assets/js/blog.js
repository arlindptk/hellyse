(function () {
  const btn = document.querySelector('[data-blog-like]');
  if (btn) {
    const postId = btn.getAttribute('data-post-id');
    const token = btn.getAttribute('data-csrf');
    const countEl = document.querySelector('[data-like-count]');

    btn.addEventListener('click', function () {
      btn.disabled = true;
      const body = new URLSearchParams();
      body.set('post_id', postId);
      body.set('csrf', token);

      fetch('api/like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString(),
        credentials: 'same-origin',
      })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data.ok) {
            if (countEl) countEl.textContent = data.count;
            btn.classList.toggle('is-active', !!data.liked);
            btn.setAttribute('aria-pressed', data.liked ? 'true' : 'false');
          }
        })
        .catch(function () {})
        .finally(function () {
          btn.disabled = false;
        });
    });
  }

  document.querySelectorAll('.js-hl-share').forEach(function (shareBtn) {
    shareBtn.addEventListener('click', function () {
      const url = shareBtn.getAttribute('data-share-url') || window.location.href;
      const label = shareBtn.innerHTML;
      function done() {
        shareBtn.innerHTML = label;
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(function () {
          shareBtn.innerHTML = '<span class="hl-action-ico">✓</span> Lien copié';
          setTimeout(done, 2200);
        }).catch(function () {
          window.prompt('Copiez le lien :', url);
        });
      } else {
        window.prompt('Copiez le lien :', url);
      }
    });
  });

  const searchInp = document.getElementById('hl-blog-search');
  const stream = document.getElementById('hl-post-stream');
  if (searchInp && stream) {
    searchInp.addEventListener('input', function () {
      const q = searchInp.value.trim().toLowerCase();
      stream.querySelectorAll('.hl-post--preview').forEach(function (card) {
        const t = card.getAttribute('data-search-text') || '';
        card.style.display = !q || t.indexOf(q) !== -1 ? '' : 'none';
      });
    });
  }
})();
