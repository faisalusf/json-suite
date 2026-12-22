/* Handles theme toggle, dropdowns + PWA — navbar & footer are in HTML to prevent CLS */
;(function() {
'use strict';

// Check dark mode state once
const isDarkNow = document.documentElement.classList.contains('dark');

function initLayout() {
  // Sync dark mode to body
  if (isDarkNow) document.body.classList.add('dark');

  // Update theme toggle text if exists
  const toggle = document.getElementById('themeToggle');
  if (toggle) {
    toggle.textContent = isDarkNow ? '🌙 Dark' : '☀️ Light';
  }

  // Add toast region if not exists
  if (!document.getElementById('toastRegion')) {
    const toastRegion = document.createElement('div');
    toastRegion.id = 'toastRegion';
    toastRegion.className = 'toast-region';
    toastRegion.setAttribute('role', 'status');
    toastRegion.setAttribute('aria-live', 'polite');
    document.body.appendChild(toastRegion);
  }

  // Setup event listeners
  setupEventListeners();
  
  // Defer non-critical setup
  if ('requestIdleCallback' in window) {
    requestIdleCallback(setupPWAAndAnalytics, { timeout: 3000 });
  } else {
    setTimeout(setupPWAAndAnalytics, 1000);
  }
}

function setupEventListeners() {
  // Theme toggle
  const toggle = document.getElementById('themeToggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      const isDark = document.body.classList.toggle('dark');
      document.documentElement.classList.toggle('dark', isDark);
      toggle.textContent = isDark ? '🌙 Dark' : '☀️ Light';
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
      document.querySelectorAll('.CodeMirror').forEach(el => {
        if (el.CodeMirror) el.CodeMirror.setOption('theme', isDark ? 'dracula' : 'default');
      });
    });
  }

  // Desktop dropdown menus
  document.querySelectorAll('.nav-dropdown').forEach(dropdown => {
    const btn = dropdown.querySelector('.nav-dropdown-btn');
    if (btn) {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        // Close other dropdowns first
        document.querySelectorAll('.nav-dropdown.open').forEach(d => {
          if (d !== dropdown) {
            d.classList.remove('open');
            const otherBtn = d.querySelector('.nav-dropdown-btn');
            if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
          }
        });
        // Toggle this dropdown
        dropdown.classList.toggle('open');
        btn.setAttribute('aria-expanded', dropdown.classList.contains('open'));
      });
    }
  });

  // Mobile menu toggle
  const mobileBtn = document.querySelector('.mobile-menu-btn');
  if (mobileBtn) {
    mobileBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const menu = mobileBtn.closest('.mobile-menu');
      if (menu) {
        menu.classList.toggle('open');
        mobileBtn.setAttribute('aria-expanded', menu.classList.contains('open'));
      }
    });
  }

  // Close dropdowns and mobile menu on outside click
  document.addEventListener('click', () => {
    // Close desktop dropdowns
    document.querySelectorAll('.nav-dropdown.open').forEach(d => {
      d.classList.remove('open');
      const btn = d.querySelector('.nav-dropdown-btn');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    });
    // Close mobile menu
    document.querySelectorAll('.mobile-menu.open').forEach(m => {
      m.classList.remove('open');
      const btn = m.querySelector('[aria-expanded]');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    });
  });

  // Escape key handler
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      // Close desktop dropdowns
      document.querySelectorAll('.nav-dropdown.open').forEach(d => {
        d.classList.remove('open');
        const btn = d.querySelector('.nav-dropdown-btn');
        if (btn) { btn.setAttribute('aria-expanded', 'false'); btn.focus(); }
      });
      // Close mobile menu
      document.querySelectorAll('.mobile-menu.open').forEach(m => {
        m.classList.remove('open');
        const btn = m.querySelector('[aria-expanded]');
        if (btn) { btn.setAttribute('aria-expanded', 'false'); btn.focus(); }
      });
    }
  });
}

function setupPWAAndAnalytics() {
  // PWA meta tags
  if (!document.querySelector('link[rel=manifest]')) {
    const manifest = document.createElement('link');
    manifest.rel = 'manifest';
    manifest.href = '/manifest.json';
    document.head.appendChild(manifest);
  }
  if (!document.querySelector('meta[name=theme-color]')) {
    const tc = document.createElement('meta');
    tc.name = 'theme-color';
    tc.content = '#6c5ce7';
    document.head.appendChild(tc);
  }

  // Service worker
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
  }

  // Google Analytics — only if user consented
  const consent = localStorage.getItem('cookieConsent');
  if (consent === 'accepted' && !document.querySelector('script[src*="googletagmanager"]')) {
    const gaId = 'G-B1J1VY6PT9';
    const gs = document.createElement('script');
    gs.async = true;
    gs.src = `https://www.googletagmanager.com/gtag/js?id=${gaId}`;
    document.head.appendChild(gs);
    const gi = document.createElement('script');
    gi.textContent = `window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','${gaId}');`;
    document.head.appendChild(gi);
  }

  // Cookie consent banner
  if (!localStorage.getItem('cookieConsent')) {
    setTimeout(showCookieBanner, 2000);
  }
}

function showCookieBanner() {
  const banner = document.createElement('div');
  banner.className = 'cookie-banner';
  banner.setAttribute('role', 'dialog');
  banner.innerHTML = `
    <p>We use cookies for analytics and advertising. Your JSON data never leaves your browser. <a href="${base}privacy-policy">Privacy Policy</a></p>
    <div class="cookie-actions">
      <button class="btn btn-primary" onclick="acceptCookies()">Accept</button>
      <button class="btn btn-outline" onclick="declineCookies()">Decline</button>
    </div>`;
  document.body.appendChild(banner);
}

function acceptCookies() {
  localStorage.setItem('cookieConsent', 'accepted');
  document.querySelector('.cookie-banner')?.remove();
  const gaId = 'G-B1J1VY6PT9';
  if (!document.querySelector('script[src*="googletagmanager"]')) {
    const gs = document.createElement('script');
    gs.async = true;
    gs.src = `https://www.googletagmanager.com/gtag/js?id=${gaId}`;
    document.head.appendChild(gs);
  }
}

function declineCookies() {
  localStorage.setItem('cookieConsent', 'declined');
  document.querySelector('.cookie-banner')?.remove();
}

window.acceptCookies = acceptCookies;
window.declineCookies = declineCookies;

// Initialize
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initLayout);
} else {
  initLayout();
}

})();
