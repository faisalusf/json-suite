/* Fix JSON Tool — wrapped in IIFE to avoid global scope pollution */
;(function() {
'use strict';

const FONT_SIZES = { S: '.78rem', M: '.9rem', L: '1.05rem' };
let isWrapping = true;
let isFullscreen = false;
let isSplitView = false;

let inputEditor, outputEditor, fixedResult = '';
const statusEl = () => document.getElementById('status');
const outPanel = () => document.getElementById('outputPanel');

const SAMPLE_BROKEN = `{
  name: "Alice"
  'age': 30,
  "skills": ["JavaScript", "Python",],
  "address": {"city": "NYC"
}`;

function showToast(msg, type) {
  const existing = document.querySelector('.toast');
  if (existing) existing.remove();
  const toast = document.createElement('div');
  toast.className = 'toast ' + type;
  toast.setAttribute('role', 'alert');
  toast.setAttribute('aria-live', 'assertive');
  toast.textContent = msg;
  const region = document.getElementById('toastRegion');
  if (region) region.appendChild(toast);
  else document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

function updateMeta() {
  const val = inputEditor.getValue();
  document.getElementById('inputMeta').textContent =
    `${val.length.toLocaleString()} chars \u00b7 ${inputEditor.lineCount()} lines`;
  const outVal = outputEditor ? outputEditor.getValue() : '';
  document.getElementById('outputMeta').textContent =
    `${outVal.length.toLocaleString()} chars \u00b7 ${(outputEditor ? outputEditor.lineCount() : 0)} lines`;
}

function setFontSize(size) {
  document.querySelectorAll('.CodeMirror').forEach(el => {
    el.style.fontSize = FONT_SIZES[size];
    if (el.CodeMirror) el.CodeMirror.refresh();
  });
  document.querySelectorAll('.editor-toolbar .toolbar-group .toolbar-btn').forEach(btn => {
    btn.classList.toggle('active', btn.textContent.trim() === size);
  });
  localStorage.setItem('editorFontSize', size);
}

function toggleWrap() {
  isWrapping = !isWrapping;
  inputEditor.setOption('lineWrapping', isWrapping);
  if (outputEditor) outputEditor.setOption('lineWrapping', isWrapping);
  const btn = document.getElementById('wrapToggle');
  btn.textContent = isWrapping ? 'Wrap \u2713' : 'Wrap \u2717';
  btn.classList.toggle('active', isWrapping);
  localStorage.setItem('editorWrap', isWrapping);
}

function toggleFullscreen() {
  const panel = document.getElementById('inputPanel');
  isFullscreen = !isFullscreen;
  panel.classList.toggle('fullscreen-editor', isFullscreen);
  document.getElementById('fullscreenBtn').textContent = isFullscreen ? '\u2715 Exit' : '\u26f6 Fullscreen';
  document.body.style.overflow = isFullscreen ? 'hidden' : '';
  setTimeout(() => inputEditor.refresh(), 10);
}

function toggleView() {
  const container = document.getElementById('editorContainer');
  const btn = document.getElementById('viewToggle');
  isSplitView = !isSplitView;

  if (isSplitView) {
    container.classList.add('split-view');
    outPanel().style.display = '';
    btn.classList.add('active');
    btn.textContent = '\u21e5 Stacked View';
    localStorage.setItem('fixJsonView', 'split');
  } else {
    container.classList.remove('split-view');
    if (!outputEditor.getValue().trim()) outPanel().style.display = 'none';
    btn.classList.remove('active');
    btn.textContent = '\u21d4 Split View';
    localStorage.setItem('fixJsonView', 'stacked');
  }
  setTimeout(() => { inputEditor.refresh(); outputEditor.refresh(); }, 10);
}

function showOutput(text) {
  outPanel().style.display = '';
  outputEditor.setValue(text);
  setTimeout(() => outputEditor.refresh(), 10);
  updateMeta();
}

function loadSample() {
  inputEditor.setValue(SAMPLE_BROKEN);
  showToast('\u2713 Broken sample loaded \u2014 click Fix', 'ok');
}

function doFix() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');

  // Check if already valid
  const preCheck = Utils.parseJSON(val);
  if (!preCheck.error) {
    fixedResult = JSON.stringify(preCheck.data, null, 2);
    showOutput(fixedResult);
    document.getElementById('fixList').style.display = 'none';
    showToast('\u2713 JSON is already valid! Formatted for you.', 'ok');
    return;
  }

  const result = Utils.fixJSON(val);
  fixedResult = result.fixed;

  // Show fixes list
  const fixListEl = document.getElementById('fixList');
  const fixContent = document.getElementById('fixListContent');
  if (result.fixes.length > 0) {
    fixContent.innerHTML = result.fixes.map(f =>
      `<div style="padding:.25rem 0;font-size:.85rem;color:var(--text)">\u2713 ${f}</div>`
    ).join('');
    fixListEl.style.display = 'block';
  } else {
    fixListEl.style.display = 'none';
  }

  showOutput(fixedResult);

  if (result.success) {
    showToast(`\u2713 Fixed! ${result.fixes.length} issue(s) repaired.`, 'ok');
  } else {
    showToast(`\u26a0 Applied ${result.fixes.length} fix(es) but still invalid`, 'err');
  }
}

function doCopy() {
  if (!fixedResult) return showToast('\u2717 Nothing to copy \u2014 fix first', 'err');
  navigator.clipboard.writeText(fixedResult).then(() => {
    showToast('\u2713 Copied to clipboard', 'ok');
  }).catch(() => showToast('\u2717 Copy failed', 'err'));
}

function doDownload() {
  if (!fixedResult) return showToast('\u2717 Nothing to download \u2014 fix first', 'err');
  Utils.download(fixedResult, 'fixed.json', 'application/json');
  showToast('\u2713 Download started', 'ok');
}

function doClear() {
  inputEditor.setValue('');
  outputEditor.setValue('');
  fixedResult = '';
  if (!isSplitView) outPanel().style.display = 'none';
  document.getElementById('fixList').style.display = 'none';
  Utils.clearStatus(statusEl());
  updateMeta();
}

function fetchFromUrl() {
  const url = document.getElementById('urlInput').value.trim();
  if (!url) return showToast('\u2717 Please enter a URL', 'err');
  // Basic URL validation
  try { new URL(url); } catch { return showToast('\u2717 Invalid URL format', 'err'); }
  showToast('\u23f3 Fetching...', 'ok');
  fetch(url)
    .then(res => { if (!res.ok) throw new Error(`HTTP ${res.status}`); return res.text(); })
    .then(text => {
      inputEditor.setValue(text);
      document.getElementById('urlInput').value = '';
      showToast('\u2713 JSON fetched from URL', 'ok');
    })
    .catch(e => showToast('\u2717 Fetch failed: ' + e.message, 'err'));
}

document.addEventListener('DOMContentLoaded', () => {
  inputEditor = Utils.createEditor(document.getElementById('input'), {
    placeholder: 'Paste broken JSON here...',
    ariaLabel: 'Broken JSON input editor'
  });
  outputEditor = Utils.createEditor(document.getElementById('afterOutput'), {
    readOnly: true,
    ariaLabel: 'Fixed JSON output'
  });

  inputEditor.on('change', updateMeta);
  outputEditor.on('change', updateMeta);

  // Drag & drop file loading
  Utils.setupDropZone(document.getElementById('dropZone'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    const text = await Utils.readFile(file);
    inputEditor.setValue(text);
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });

  // Sticky button bar
  const btnRow = document.getElementById('btnRow');
  const observer = new IntersectionObserver(([e]) => {
    btnRow.classList.toggle('stuck', e.intersectionRatio < 1);
  }, { threshold: [1], rootMargin: '-53px 0px 0px 0px' });
  observer.observe(btnRow);

  // Default to split view
  if (localStorage.getItem('fixJsonView') !== 'stacked') {
    toggleView();
  }

  // Handle data from homepage hero
  const heroJSON = sessionStorage.getItem('heroJSON');
  const heroAction = sessionStorage.getItem('heroAction');
  if (heroJSON && heroAction === 'fix') {
    inputEditor.setValue(heroJSON);
    sessionStorage.removeItem('heroJSON');
    sessionStorage.removeItem('heroAction');
    setTimeout(doFix, 100);
  }

  // Restore preferences
  const savedFont = localStorage.getItem('editorFontSize');
  if (savedFont) setFontSize(savedFont);
  const savedWrap = localStorage.getItem('editorWrap');
  if (savedWrap === 'false') toggleWrap();
});

// Expose functions needed by onclick handlers in HTML
window.doFix = doFix;
window.doCopy = doCopy;
window.doDownload = doDownload;
window.doClear = doClear;
window.loadSample = loadSample;
window.toggleView = toggleView;
window.setFontSize = setFontSize;
window.toggleWrap = toggleWrap;
window.toggleFullscreen = toggleFullscreen;
window.fetchFromUrl = fetchFromUrl;

})();
