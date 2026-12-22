/* JSON Formatter Tool — wrapped in IIFE to avoid global scope pollution */
;(function() {
'use strict';

let inputEditor, outputEditor;
let isSplitView = false;
let isFullscreen = false;
let currentFontSize = 'M';
let isWrapping = true;
let currentOutputView = 'editor';
let currentParsedData = null;
const HISTORY_KEY = 'jsonFormatter_history';
const MAX_HISTORY = 5;

const statusEl = () => document.getElementById('status');
const outPanel = () => document.getElementById('outputPanel');

const SAMPLE_JSON = `{
  "name": "John Doe",
  "age": 30,
  "email": "john@example.com",
  "skills": ["JavaScript", "Python", "Go"],
  "address": {
    "street": "123 Main St",
    "city": "New York",
    "zip": "10001"
  },
  "projects": [
    { "name": "API Gateway", "status": "active", "stars": 142 },
    { "name": "CLI Tool", "status": "completed", "stars": 89 }
  ]
}`;

const FONT_SIZES = { S: '.78rem', M: '.9rem', L: '1.05rem' };

document.addEventListener('DOMContentLoaded', () => {
  inputEditor = Utils.createEditor(document.getElementById('input'), {
    placeholder: 'Paste your JSON here...',
    ariaLabel: 'JSON input editor — paste or type your JSON here'
  });
  outputEditor = Utils.createEditor(document.getElementById('output'), { readOnly: true, ariaLabel: 'Formatted JSON output' });

  // Drag & drop file loading
  Utils.setupDropZone(document.getElementById('dropZone'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('✗ ' + check.msg, 'err');
    const text = await Utils.readFile(file);
    inputEditor.setValue(text);
    showToast('✓ File loaded: ' + file.name, 'ok');
  });

  // Auto-format on paste
  inputEditor.on('beforeChange', (cm, change) => {
    if (change.origin === 'paste') {
      const autoFormat = document.getElementById('autoFormatToggle').checked;
      if (autoFormat) {
        setTimeout(() => {
          const val = cm.getValue().trim();
          if (!val) return;
          const { data, error } = Utils.parseJSON(val);
          if (!error) {
            const formatted = JSON.stringify(data, null, 2);
            cm.setValue(formatted);
            showOutput(formatted);
            showToast('✓ Auto-formatted on paste', 'ok');
          }
        }, 0);
      }
    }
  });

  // Real-time validation + meta update on change
  inputEditor.on('change', () => {
    clearErrorMark();
    updateMeta();
    const val = inputEditor.getValue().trim();
    if (!val) { Utils.clearStatus(statusEl()); return; }
    const { error } = Utils.parseJSON(val);
    if (error) Utils.showStatus(statusEl(), '✗ ' + error, 'err');
    else Utils.showStatus(statusEl(), '✓ Valid JSON', 'ok');
  });

  outputEditor.on('change', updateMeta);

  // Sticky button bar detection
  const btnRow = document.getElementById('btnRow');
  const observer = new IntersectionObserver(([e]) => {
    btnRow.classList.toggle('stuck', e.intersectionRatio < 1);
  }, { threshold: [1], rootMargin: '-53px 0px 0px 0px' });
  observer.observe(btnRow);

  // Default to split view unless user explicitly chose stacked
  if (localStorage.getItem('formatterView') !== 'stacked') {
    toggleView();
  }

  // Handle data from homepage hero
  const heroJSON = sessionStorage.getItem('heroJSON');
  const heroAction = sessionStorage.getItem('heroAction');
  if (heroJSON) {
    inputEditor.setValue(heroJSON);
    sessionStorage.removeItem('heroJSON');
    sessionStorage.removeItem('heroAction');
    if (heroAction === 'format') setTimeout(doFormat, 100);
    else if (heroAction === 'minify') setTimeout(doMinify, 100);
  }

  // Restore preferences
  const savedFont = localStorage.getItem('editorFontSize');
  if (savedFont) setFontSize(savedFont, true);
  const savedWrap = localStorage.getItem('editorWrap');
  if (savedWrap === 'false') toggleWrap(true);

  // Keyboard shortcuts
  document.addEventListener('keydown', handleShortcuts);

  // Close history on outside click
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.history-dropdown')) {
      document.getElementById('historyDropdown').classList.remove('open');
    }
  });

  // Check for shared URL data
  loadFromUrl();
});

// ===== KEYBOARD SHORTCUTS =====
function handleShortcuts(e) {
  if (e.ctrlKey && e.key === 'Enter') { e.preventDefault(); doFormat(); }
  else if (e.ctrlKey && e.shiftKey && (e.key === 'C' || e.key === 'c')) { e.preventDefault(); doCopy(); }
  else if (e.ctrlKey && e.shiftKey && (e.key === 'M' || e.key === 'm')) { e.preventDefault(); doMinify(); }
  else if (e.key === 'Escape' && isFullscreen) { toggleFullscreen(); }
  else if (e.key === 'F11' && !e.ctrlKey) { e.preventDefault(); toggleFullscreen(); }
}

// ===== HISTORY =====
function getHistory() {
  try { return JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]'); } catch { return []; }
}

function saveToHistory(json) {
  const trimmed = json.trim();
  if (!trimmed || trimmed.length < 5) return;
  let history = getHistory();
  // Remove duplicate
  history = history.filter(h => h.data !== trimmed);
  history.unshift({ data: trimmed, time: Date.now() });
  if (history.length > MAX_HISTORY) history = history.slice(0, MAX_HISTORY);
  localStorage.setItem(HISTORY_KEY, JSON.stringify(history));
}

function toggleHistory() {
  const dropdown = document.getElementById('historyDropdown');
  dropdown.classList.toggle('open');
  if (dropdown.classList.contains('open')) renderHistory();
}

function renderHistory() {
  const panel = document.getElementById('historyPanel');
  const history = getHistory();
  if (history.length === 0) {
    panel.innerHTML = '<div class="history-empty">No recent inputs</div>';
    return;
  }
  panel.innerHTML = history.map((h, i) => {
    const preview = h.data.substring(0, 60).replace(/</g, '&lt;');
    const ago = timeAgo(h.time);
    return `<div class="history-item" onclick="loadHistory(${i})">
      <span class="history-preview">${preview}...</span>
      <span class="history-time">${ago}</span>
    </div>`;
  }).join('');
}

function loadHistory(index) {
  const history = getHistory();
  if (history[index]) {
    inputEditor.setValue(history[index].data);
    document.getElementById('historyDropdown').classList.remove('open');
    showToast('✓ Loaded from history', 'ok');
  }
}

function timeAgo(ts) {
  const diff = Date.now() - ts;
  if (diff < 60000) return 'just now';
  if (diff < 3600000) return Math.floor(diff / 60000) + 'm ago';
  if (diff < 86400000) return Math.floor(diff / 3600000) + 'h ago';
  return Math.floor(diff / 86400000) + 'd ago';
}

// ===== FONT SIZE =====
function setFontSize(size, silent) {
  currentFontSize = size;
  const px = FONT_SIZES[size];
  document.querySelectorAll('.CodeMirror').forEach(el => {
    el.style.fontSize = px;
    if (el.CodeMirror) el.CodeMirror.refresh();
  });
  document.querySelectorAll('.editor-toolbar .toolbar-group .toolbar-btn').forEach(btn => {
    btn.classList.toggle('active', btn.textContent.trim() === size);
  });
  localStorage.setItem('editorFontSize', size);
  if (!silent) showToast(`Font size: ${size}`, 'ok');
}

// ===== WRAP TOGGLE =====
function toggleWrap(silent) {
  isWrapping = !isWrapping;
  inputEditor.setOption('lineWrapping', isWrapping);
  outputEditor.setOption('lineWrapping', isWrapping);
  const btn = document.getElementById('wrapToggle');
  btn.textContent = isWrapping ? 'Wrap ✓' : 'Wrap ✗';
  btn.classList.toggle('active', isWrapping);
  localStorage.setItem('editorWrap', isWrapping);
  if (!silent) showToast(isWrapping ? 'Line wrap ON' : 'Line wrap OFF', 'ok');
}

// ===== FULLSCREEN =====
function toggleFullscreen() {
  const panel = document.getElementById('inputPanel');
  isFullscreen = !isFullscreen;
  panel.classList.toggle('fullscreen-editor', isFullscreen);
  document.getElementById('fullscreenBtn').textContent = isFullscreen ? '✕ Exit' : '⛶ Fullscreen';
  document.body.style.overflow = isFullscreen ? 'hidden' : '';
  setTimeout(() => inputEditor.refresh(), 10);
}

// ===== SHARE =====
function doShare() {
  const text = outputEditor.getValue() || inputEditor.getValue();
  if (!text.trim()) return showToast('✗ Nothing to share', 'err');
  try {
    const encoded = btoa(unescape(encodeURIComponent(text)));
    if (encoded.length > 5000) return showToast('✗ JSON too large to share via URL', 'err');
    const url = location.origin + location.pathname + '?d=' + encoded;
    showShareModal(url);
  } catch { showToast('✗ Could not encode JSON', 'err'); }
}

function showShareModal(url) {
  const modal = document.createElement('div');
  modal.className = 'share-modal';
  modal.setAttribute('role', 'dialog');
  modal.setAttribute('aria-modal', 'true');
  modal.setAttribute('aria-label', 'Share JSON URL');
  modal.innerHTML = `<div class="share-modal-content">
    <h3>🔗 Share this JSON</h3>
    <input type="text" value="${url}" readonly onclick="this.select()" aria-label="Shareable URL">
    <div class="share-actions">
      <button class="btn btn-primary" onclick="copyShareUrl(this)">📋 Copy URL</button>
      <button class="btn btn-outline" onclick="this.closest('.share-modal').remove()">Close</button>
    </div>
  </div>`;
  modal.addEventListener('click', (e) => { if (e.target === modal) modal.remove(); });
  // Focus trap
  modal.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') { modal.remove(); return; }
    if (e.key === 'Tab') {
      const focusable = modal.querySelectorAll('input, button, [tabindex]:not([tabindex="-1"])');
      const first = focusable[0], last = focusable[focusable.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
  document.body.appendChild(modal);
  // Auto-focus the input
  setTimeout(() => modal.querySelector('input').focus(), 50);
}

function copyShareUrl(btn) {
  const input = btn.closest('.share-modal-content').querySelector('input');
  navigator.clipboard.writeText(input.value).then(() => {
    showToast('✓ Share URL copied!', 'ok');
    btn.closest('.share-modal').remove();
  });
}

function loadFromUrl() {
  const params = new URLSearchParams(location.search);
  const data = params.get('d');
  if (data) {
    try {
      const decoded = decodeURIComponent(escape(atob(data)));
      inputEditor.setValue(decoded);
      history.replaceState(null, '', location.pathname);
      setTimeout(doFormat, 100);
    } catch {}
  }
}

// ===== CORE FUNCTIONS =====
let errorMark = null;
function clearErrorMark() {
  if (errorMark) { errorMark.clear(); errorMark = null; }
}

function highlightError(msg) {
  clearErrorMark();
  const match = msg.match(/position\s+(\d+)/i) || msg.match(/column\s+(\d+)/i);
  if (match) {
    const pos = inputEditor.posFromIndex(parseInt(match[1]));
    errorMark = inputEditor.markText(
      { line: pos.line, ch: Math.max(0, pos.ch - 1) },
      { line: pos.line, ch: pos.ch + 1 },
      { className: 'cm-error', css: 'background:rgba(231,76,60,.35);border-bottom:2px solid var(--danger)' }
    );
    inputEditor.scrollIntoView(pos);
  }
}

function updateMeta() {
  const inputVal = inputEditor.getValue();
  const outputVal = outputEditor.getValue();
  document.getElementById('inputMeta').textContent =
    `${inputVal.length.toLocaleString()} chars · ${inputEditor.lineCount()} lines`;
  document.getElementById('outputMeta').textContent =
    `${outputVal.length.toLocaleString()} chars · ${outputEditor.lineCount()} lines`;
}

function showOutput(text) {
  outPanel().style.display = '';
  outputEditor.setValue(text);
  setTimeout(() => outputEditor.refresh(), 10);
  updateMeta();
  
  // Store parsed data for view switching
  try {
    currentParsedData = JSON.parse(text);
    document.getElementById('outputViewTabs').style.display = 'flex';
    // Update other views if they're active
    if (currentOutputView === 'tree') renderTreeView();
    else if (currentOutputView === 'table') renderTableView();
  } catch {
    currentParsedData = null;
    document.getElementById('outputViewTabs').style.display = 'none';
  }
}

function toggleView() {
  const container = document.getElementById('editorContainer');
  const btn = document.getElementById('viewToggle');
  isSplitView = !isSplitView;

  if (isSplitView) {
    container.classList.add('split-view');
    outPanel().style.display = '';
    btn.classList.add('active');
    btn.textContent = '⇥ Stacked View';
    localStorage.setItem('formatterView', 'split');
  } else {
    container.classList.remove('split-view');
    if (!outputEditor.getValue().trim()) outPanel().style.display = 'none';
    btn.classList.remove('active');
    btn.textContent = '⇔ Split View';
    localStorage.setItem('formatterView', 'stacked');
  }
  setTimeout(() => { inputEditor.refresh(); outputEditor.refresh(); }, 10);
}

function loadSample() {
  inputEditor.setValue(SAMPLE_JSON);
  showToast('✓ Sample JSON loaded — try Format or Validate', 'ok');
}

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

function doFormat() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('✗ Please enter JSON', 'err');
  const { data, error } = Utils.parseJSON(val);
  if (error) { highlightError(error); return showToast('✗ ' + error, 'err'); }
  const formatted = JSON.stringify(data, null, 2);
  showOutput(formatted);
  saveToHistory(val);
  showToast('✓ Formatted successfully', 'ok');
}

function doMinify() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('✗ Please enter JSON', 'err');
  const { data, error } = Utils.parseJSON(val);
  if (error) { highlightError(error); return showToast('✗ ' + error, 'err'); }
  const minified = JSON.stringify(data);
  showOutput(minified);
  saveToHistory(val);
  showToast('✓ Minified successfully', 'ok');
}

function doValidate() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('✗ Please enter JSON', 'err');
  const { error } = Utils.parseJSON(val);
  if (error) { highlightError(error); showToast('✗ Invalid: ' + error, 'err'); }
  else { saveToHistory(val); showToast('✓ Valid JSON — no errors found', 'ok'); }
}

function doCopy() {
  const text = outputEditor.getValue() || inputEditor.getValue();
  if (!text.trim()) return showToast('✗ Nothing to copy', 'err');
  navigator.clipboard.writeText(text).then(() => {
    showToast('✓ Copied to clipboard', 'ok');
  }).catch(() => showToast('✗ Copy failed', 'err'));
}

function doDownload() {
  const text = outputEditor.getValue() || inputEditor.getValue();
  if (!text.trim()) return showToast('✗ Nothing to download', 'err');
  Utils.download(text, 'formatted.json', 'application/json');
  showToast('✓ Download started', 'ok');
}

function doClear() {
  inputEditor.setValue('');
  outputEditor.setValue('');
  if (!isSplitView) outPanel().style.display = 'none';
  Utils.clearStatus(statusEl());
  clearErrorMark();
  updateMeta();
}

async function fetchFromUrl() {
  const url = document.getElementById('urlInput').value.trim();
  if (!url) return showToast('✗ Please enter a URL', 'err');
  // Basic URL validation
  try { new URL(url); } catch { return showToast('✗ Invalid URL format', 'err'); }
  try {
    showToast('⏳ Fetching...', 'ok');
    const res = await fetch(url);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const text = await res.text();
    inputEditor.setValue(text);
    document.getElementById('urlInput').value = '';
    showToast('✓ JSON fetched from URL', 'ok');
  } catch (e) {
    showToast('✗ Fetch failed: ' + e.message, 'err');
  }
}

// ===== OUTPUT VIEW SWITCHING =====
function switchOutputView(view) {
  currentOutputView = view;
  
  // Update tabs
  document.querySelectorAll('.output-view-tab').forEach(tab => {
    tab.classList.toggle('active', tab.dataset.view === view);
  });
  
  // Show/hide views
  document.getElementById('outputEditor').style.display = view === 'editor' ? '' : 'none';
  document.getElementById('outputTree').style.display = view === 'tree' ? '' : 'none';
  document.getElementById('outputTable').style.display = view === 'table' ? '' : 'none';
  
  // Render the view
  if (view === 'editor') {
    setTimeout(() => outputEditor.refresh(), 10);
  } else if (view === 'tree') {
    renderTreeView();
  } else if (view === 'table') {
    renderTableView();
  }
}

function renderTreeView() {
  const container = document.getElementById('outputTree');
  if (!currentParsedData) {
    container.innerHTML = '<div class="view-placeholder">No valid JSON to display</div>';
    return;
  }
  
  container.innerHTML = '<div class="tree">' + buildTreeHTML(currentParsedData, '') + '</div>';
  
  // Add toggle functionality
  container.querySelectorAll('.tree-toggle').forEach(toggle => {
    toggle.addEventListener('click', function() {
      const children = this.parentElement.querySelector('.tree-children');
      if (children) {
        const isCollapsed = children.style.display === 'none';
        children.style.display = isCollapsed ? '' : 'none';
        this.textContent = isCollapsed ? '▼' : '▶';
      }
    });
  });
}

function buildTreeHTML(data, path) {
  if (data === null) return '<span class="tree-null">null</span>';
  if (typeof data === 'boolean') return `<span class="tree-bool">${data}</span>`;
  if (typeof data === 'number') return `<span class="tree-num">${data}</span>`;
  if (typeof data === 'string') return `<span class="tree-str">"${escapeHTML(data)}"</span>`;
  
  if (Array.isArray(data)) {
    if (data.length === 0) return '<span class="tree-bracket">[]</span>';
    let html = '<span class="tree-toggle">▼</span><span class="tree-bracket">[</span> <span class="tree-count">' + data.length + ' items</span>';
    html += '<ul class="tree-children">';
    data.forEach((item, i) => {
      const itemPath = path + '[' + i + ']';
      html += '<li><span class="tree-index">[' + i + ']:</span> ' + buildTreeHTML(item, itemPath) + '</li>';
    });
    html += '</ul><span class="tree-bracket">]</span>';
    return html;
  }
  
  if (typeof data === 'object') {
    const keys = Object.keys(data);
    if (keys.length === 0) return '<span class="tree-bracket">{}</span>';
    let html = '<span class="tree-toggle">▼</span><span class="tree-bracket">{</span> <span class="tree-count">' + keys.length + ' keys</span>';
    html += '<ul class="tree-children">';
    keys.forEach(key => {
      const keyPath = path ? path + '.' + key : key;
      html += '<li><span class="tree-key">"' + escapeHTML(key) + '"</span>: ' + buildTreeHTML(data[key], keyPath) + '</li>';
    });
    html += '</ul><span class="tree-bracket">}</span>';
    return html;
  }
  
  return String(data);
}

function renderTableView() {
  const container = document.getElementById('outputTable');
  if (!currentParsedData) {
    container.innerHTML = '<div class="view-placeholder">No valid JSON to display</div>';
    return;
  }
  
  // Try to render as table if it's an array of objects
  if (Array.isArray(currentParsedData) && currentParsedData.length > 0 && typeof currentParsedData[0] === 'object' && currentParsedData[0] !== null) {
    container.innerHTML = buildTableHTML(currentParsedData);
  } else if (typeof currentParsedData === 'object' && currentParsedData !== null && !Array.isArray(currentParsedData)) {
    // Single object - render as key-value table
    container.innerHTML = buildKeyValueTableHTML(currentParsedData);
  } else {
    container.innerHTML = '<div class="view-placeholder"><p>Table view works best with arrays of objects or single objects.</p><p>Current data type: <strong>' + getDataType(currentParsedData) + '</strong></p></div>';
  }
}

function buildTableHTML(data) {
  // Get all unique keys from all objects
  const allKeys = new Set();
  data.forEach(item => {
    if (typeof item === 'object' && item !== null) {
      Object.keys(item).forEach(key => allKeys.add(key));
    }
  });
  
  const keys = Array.from(allKeys);
  if (keys.length === 0) return '<div class="view-placeholder">No columns found</div>';
  
  let html = '<div class="table-view-wrapper"><table class="json-table">';
  
  // Header
  html += '<thead><tr><th class="row-num">#</th>';
  keys.forEach(key => {
    html += '<th>' + escapeHTML(key) + '</th>';
  });
  html += '</tr></thead>';
  
  // Body
  html += '<tbody>';
  data.forEach((row, i) => {
    html += '<tr><td class="row-num">' + (i + 1) + '</td>';
    keys.forEach(key => {
      const value = row && typeof row === 'object' ? row[key] : undefined;
      html += '<td>' + formatCellValue(value) + '</td>';
    });
    html += '</tr>';
  });
  html += '</tbody></table></div>';
  
  html += '<div class="table-info">' + data.length + ' rows × ' + keys.length + ' columns</div>';
  
  return html;
}

function buildKeyValueTableHTML(data) {
  const keys = Object.keys(data);
  if (keys.length === 0) return '<div class="view-placeholder">Empty object</div>';
  
  let html = '<div class="table-view-wrapper"><table class="json-table kv-table">';
  html += '<thead><tr><th>Key</th><th>Value</th><th>Type</th></tr></thead>';
  html += '<tbody>';
  
  keys.forEach(key => {
    const value = data[key];
    const type = getDataType(value);
    html += '<tr>';
    html += '<td class="kv-key">' + escapeHTML(key) + '</td>';
    html += '<td>' + formatCellValue(value) + '</td>';
    html += '<td class="kv-type">' + type + '</td>';
    html += '</tr>';
  });
  
  html += '</tbody></table></div>';
  html += '<div class="table-info">' + keys.length + ' properties</div>';
  
  return html;
}

function formatCellValue(value) {
  if (value === null) return '<span class="cell-null">null</span>';
  if (value === undefined) return '<span class="cell-undefined">—</span>';
  if (typeof value === 'boolean') return '<span class="cell-bool">' + value + '</span>';
  if (typeof value === 'number') return '<span class="cell-num">' + value + '</span>';
  if (typeof value === 'string') {
    const escaped = escapeHTML(value);
    if (value.length > 50) {
      return '<span class="cell-str" title="' + escaped + '">"' + escaped.substring(0, 47) + '..."</span>';
    }
    return '<span class="cell-str">"' + escaped + '"</span>';
  }
  if (Array.isArray(value)) {
    return '<span class="cell-array">[' + value.length + ' items]</span>';
  }
  if (typeof value === 'object') {
    return '<span class="cell-object">{' + Object.keys(value).length + ' keys}</span>';
  }
  return escapeHTML(String(value));
}

function getDataType(value) {
  if (value === null) return 'null';
  if (Array.isArray(value)) return 'array';
  return typeof value;
}

function escapeHTML(str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

// Expose functions needed by onclick handlers in HTML
window.doFormat = doFormat;
window.doMinify = doMinify;
window.doValidate = doValidate;
window.doCopy = doCopy;
window.doDownload = doDownload;
window.doShare = doShare;
window.doClear = doClear;
window.loadSample = loadSample;
window.toggleView = toggleView;
window.toggleHistory = toggleHistory;
window.loadHistory = loadHistory;
window.setFontSize = setFontSize;
window.toggleWrap = toggleWrap;
window.toggleFullscreen = toggleFullscreen;
window.fetchFromUrl = fetchFromUrl;
window.copyShareUrl = copyShareUrl;
window.switchOutputView = switchOutputView;

})();
