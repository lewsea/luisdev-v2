// ---------------------------------------------------------------------------
// Theme Toggle (light / dark)
// Dark mode is the default. Preference is persisted in localStorage.
// ---------------------------------------------------------------------------
function initThemeToggle() {
  const root = document.documentElement;
  const buttons = document.querySelectorAll('[data-theme-toggle]');

  if (!buttons.length) return;

  const syncButtons = (theme) => {
    const isDark = theme === 'dark';

    buttons.forEach((btn) => {
      btn.setAttribute('aria-pressed', String(isDark));
      btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      btn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    });
  };

  const apply = (theme) => {
    if (theme === 'dark') {
      root.classList.add('dark');
    } else {
      root.classList.remove('dark');
    }
    try {
      localStorage.setItem('theme', theme);
    } catch (e) {
      /* ignore */
    }
    syncButtons(theme);
  };

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const next = root.classList.contains('dark') ? 'light' : 'dark';
      apply(next);
    });
  });

  syncButtons(root.classList.contains('dark') ? 'dark' : 'light');
}

// ---------------------------------------------------------------------------
// Bento card intro: transform-only entrance keeps LCP content visible
// ---------------------------------------------------------------------------
function initBentoIntro() {
  const cards = Array.from(document.querySelectorAll('[data-bento-card]'));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!cards.length || reduceMotion || !Element.prototype.animate) return;

  cards.forEach((card, index) => {
    const animation = card.animate(
      [
        { transform: 'translateY(16px) scale(.98)' },
        { transform: 'translateY(0) scale(1)' },
      ],
      {
        duration: 450,
        delay: index * 40,
        easing: 'cubic-bezier(.16, 1, .3, 1)',
        fill: 'backwards',
      }
    );

    animation.addEventListener('finish', () => animation.cancel(), { once: true });
  });
}

// ---------------------------------------------------------------------------
// PH Clock
// ---------------------------------------------------------------------------
function initClock() {
  const timeEl = document.getElementById('ph-time');
  const dateEl = document.getElementById('ph-date');
  if (!timeEl) return;

  const PH_TZ = 'Asia/Manila';

  function tick() {
    const now = new Date();
    timeEl.textContent = now.toLocaleTimeString('en-PH', {
      timeZone: PH_TZ,
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit',
      hour12: true,
    });
    if (dateEl) {
      dateEl.textContent = now.toLocaleDateString('en-PH', {
        timeZone: PH_TZ,
        weekday: 'long',
        month: 'long',
        day: 'numeric',
      });
    }
    timeEl.setAttribute('datetime', now.toISOString());
  }

  tick();
  let interval = setInterval(tick, 1000);

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      clearInterval(interval);
      return;
    }

    tick();
    interval = setInterval(tick, 1000);
  });
}

// ---------------------------------------------------------------------------
// Nyan Cat timer
// ---------------------------------------------------------------------------
function initNyanTimer() {
  const el = document.getElementById('nyan-timer');
  if (!el) return;
  let seconds = 0;
  let interval = setInterval(() => {
    seconds++;
    el.textContent = `You've NYANED for ${seconds} second${seconds !== 1 ? 's' : ''}`;
  }, 1000);

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      clearInterval(interval);
      return;
    }

    interval = setInterval(() => {
      seconds++;
      el.textContent = `You've NYANED for ${seconds} second${seconds !== 1 ? 's' : ''}`;
    }, 1000);
  });
}

function track(eventName, properties = {}) {
  if (!Array.isArray(window.dataLayer)) return;

  try {
    window.dataLayer.push({
      event: 'luisdev_interaction',
      interaction_name: eventName,
      ...properties,
    });
  } catch (e) {
    /* Analytics must never interrupt navigation or embeds. */
  }
}

function initAnalyticsEvents() {
  document.addEventListener('click', (event) => {
    const target = event.target.closest('[data-analytics-event]');
    if (!target) return;

    track(target.dataset.analyticsEvent, {
      label: target.dataset.analyticsLabel || target.textContent.trim(),
      destination: target.getAttribute('href') || '',
    });
  });
}

function initEmbedLoaders() {
  const shells = Array.from(document.querySelectorAll('[data-embed]'));
  if (!shells.length) return;

  const load = (shell) => {
    if (shell.dataset.embedLoaded === 'true') return;
    shell.dataset.embedLoaded = 'true';

    const iframe = document.createElement('iframe');
    iframe.src = shell.dataset.embedSrc;
    iframe.title = shell.dataset.embedTitle;
    iframe.className = 'h-full w-full';
    iframe.loading = 'eager';
    iframe.referrerPolicy = 'strict-origin-when-cross-origin';

    if (shell.dataset.embedAllow) {
      iframe.allow = shell.dataset.embedAllow;
    }
    if (shell.dataset.embedAllowfullscreen === 'true') {
      iframe.allowFullscreen = true;
    }

    shell.replaceChildren(iframe);
    track('Embed loaded', { provider: shell.dataset.embedProvider, trigger: 'viewport' });
  };

  if (!('IntersectionObserver' in window)) {
    shells.forEach(load);
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      observer.unobserve(entry.target);
      load(entry.target);
    });
  }, { threshold: 0.01 });

  shells.forEach((shell) => observer.observe(shell));
}

function initReadingProgress() {
  const article = document.querySelector('[data-reading-article]');
  const indicator = document.querySelector('[data-reading-progress]');
  if (!article || !indicator) return;

  let frame = 0;

  const update = () => {
    frame = 0;
    const start = article.getBoundingClientRect().top + window.scrollY;
    const distance = Math.max(article.offsetHeight - window.innerHeight, 1);
    const progress = Math.min(Math.max((window.scrollY - start) / distance, 0), 1);
    indicator.style.transform = `scaleX(${progress})`;
  };

  const schedule = () => {
    if (frame) return;
    frame = window.requestAnimationFrame(update);
  };

  update();
  window.addEventListener('scroll', schedule, { passive: true });
  window.addEventListener('resize', schedule);
  window.addEventListener('load', update, { once: true });
}

function initTableOfContents() {
  const toc = document.querySelector('[data-table-of-contents]');
  if (!toc || !('IntersectionObserver' in window)) return;

  const links = new Map(
    Array.from(toc.querySelectorAll('[data-toc-link]'), (link) => [
      link.dataset.tocLink,
      link,
    ])
  );

  if (!links.size) return;

  const observer = new IntersectionObserver(
    (entries) => {
      const visible = entries
        .filter((entry) => entry.isIntersecting)
        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top)[0];

      if (!visible) return;

      links.forEach((link, id) => {
        if (id === visible.target.id) {
          link.setAttribute('aria-current', 'location');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    },
    {
      rootMargin: '-20% 0px -65% 0px',
      threshold: [0, 1],
    }
  );

  links.forEach((_, id) => {
    const heading = document.getElementById(id);
    if (heading) observer.observe(heading);
  });
}

function copyLabel(button) {
  return button.dataset.defaultLabel || button.textContent.trim();
}

async function copyText(text) {
  if (!navigator.clipboard?.writeText) {
    throw new Error('Clipboard API unavailable');
  }

  await navigator.clipboard.writeText(text);
}

function initCodeCopyButtons() {
  document.querySelectorAll('[data-article-content] pre').forEach((pre) => {
    if (pre.closest('.blog-code-shell')) return;

    const code = pre.querySelector('code');
    const source = code?.textContent || pre.textContent || '';
    const className = `${pre.className} ${code?.className || ''}`;
    const language = className.match(/(?:language-|lang-)([a-z0-9+#.-]+)/i)?.[1] || 'Code';
    const shell = document.createElement('div');
    const toolbar = document.createElement('div');
    const label = document.createElement('span');
    const button = document.createElement('button');
    const status = document.createElement('span');

    shell.className = 'blog-code-shell';
    toolbar.className = 'blog-code-toolbar';
    label.className = 'blog-code-language';
    label.textContent = language;
    button.className = 'blog-code-copy';
    button.type = 'button';
    button.dataset.defaultLabel = 'Copy code';
    button.textContent = button.dataset.defaultLabel;
    button.setAttribute('aria-label', `Copy ${language} code`);
    status.className = 'sr-only';
    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');

    button.addEventListener('click', async () => {
      try {
        await copyText(source);
        button.textContent = 'Copied';
        status.textContent = `${language} code copied to the clipboard.`;
        track('Code copied', { language });
        window.setTimeout(() => {
          button.textContent = copyLabel(button);
          status.textContent = '';
        }, 1800);
      } catch (error) {
        button.textContent = 'Copy failed';
        status.textContent =
          'The clipboard could not be accessed. Select the code and copy it manually.';
      }
    });

    toolbar.append(label, button, status);
    pre.replaceWith(shell);
    shell.append(toolbar, pre);
  });
}

function setShareStatus(share, message) {
  const status = share.querySelector('[data-share-status]');
  if (status) status.textContent = message;
}

function initShareControls() {
  document.querySelectorAll('[data-share]').forEach((share) => {
    const url = share.dataset.shareUrl;
    const title = share.dataset.shareTitle;
    const nativeButton = share.querySelector('[data-share-native]');
    const copyButton = share.querySelector('[data-copy-link]');

    if (nativeButton && typeof navigator.share === 'function') {
      nativeButton.hidden = false;
      nativeButton.addEventListener('click', async () => {
        try {
          await navigator.share({ title, url });
          track('Article shared', { method: 'native' });
          setShareStatus(share, 'Share sheet opened.');
        } catch (error) {
          if (error?.name === 'AbortError') {
            setShareStatus(share, 'Sharing canceled.');
            return;
          }

          setShareStatus(share, 'Sharing failed. Use Copy link instead.');
        }
      });
    }

    copyButton?.addEventListener('click', async () => {
      try {
        await copyText(url);
        setShareStatus(share, 'Article link copied.');
        track('Article shared', { method: 'copy' });
      } catch (error) {
        setShareStatus(
          share,
          'The clipboard could not be accessed. Copy the URL from your address bar instead.'
        );
      }
    });
  });
}

// ---------------------------------------------------------------------------
// Boot
// ---------------------------------------------------------------------------
function boot() {
  initThemeToggle();
  initBentoIntro();
  initNyanTimer();
  initClock();
  initEmbedLoaders();
  initAnalyticsEvents();
  initReadingProgress();
  initTableOfContents();
  initCodeCopyButtons();
  initShareControls();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', boot);
} else {
  boot();
}
