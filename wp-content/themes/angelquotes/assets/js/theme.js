(() => {
  const modeToggle = document.getElementById('toggle-dark-mode');
  const root = document.body;
  const stored = localStorage.getItem('angelquotes-mode');
  if (stored === 'dark') root.classList.add('dark-mode');

  modeToggle?.addEventListener('click', () => {
    root.classList.toggle('dark-mode');
    localStorage.setItem('angelquotes-mode', root.classList.contains('dark-mode') ? 'dark' : 'light');
  });

  document.addEventListener('click', async (event) => {
    const target = event.target;
    if (!(target instanceof HTMLElement) || !target.matches('.action-btn')) return;

    const action = target.dataset.action;
    if (action === 'copy' && target.dataset.quote) {
      await navigator.clipboard.writeText(target.dataset.quote);
      target.textContent = '✅';
      setTimeout(() => { target.textContent = '📋'; }, 1000);
    }

    if (action === 'share' && target.dataset.url) {
      const shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(target.dataset.url)}`;
      window.open(shareUrl, '_blank', 'noopener,noreferrer');
    }

    if (action === 'save') {
      target.textContent = '❤';
    }
  });
})();
