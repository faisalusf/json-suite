/* JSON Compare Tool — wrapped in IIFE to avoid global scope pollution */
;(function() {
'use strict';

const FONT_SIZES = { S: '.78rem', M: '.9rem', L: '1.05rem' };
let isWrapping = true;
let leftEditor, rightEditor;
const statusEl = () => document.getElementById('status');

const SAMPLE_LEFT = `{
  "name": "Alice",
  "age": 30,
  "city": "New York",
  "skills": ["JavaScript", "Python"],
  "active": true
}`;

const SAMPLE_RIGHT = `{
  "name": "Alice",
  "age": 31,
  "country": "US",
  "skills": ["JavaScript", "Go"],
  "active": false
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
  leftEditor.setOption('lineWrapping', isWrapping);
  rightEditor.setOption('lineWrapping', isWrapping);
  const btn = document.getElementById('wrapToggle');
  btn.textContent = isWrapping ? 'Wrap \u2713' : 'Wrap \u2717';
  btn.classList.toggle('active', isWrapping);
  localStorage.setItem('editorWrap', isWrapping);
}

function updateMeta() {
  const lVal = leftEditor.getValue();
  const rVal = rightEditor.getValue();
  document.getElementById('leftMeta').textContent =
    `${lVal.length.toLocaleString()} chars \u00b7 ${leftEditor.lineCount()} lines`;
  document.getElementById('rightMeta').textContent =
    `${rVal.length.toLocaleString()} chars \u00b7 ${rightEditor.lineCount()} lines`;
}

function loadSample() {
  leftEditor.setValue(SAMPLE_LEFT);
  rightEditor.setValue(SAMPLE_RIGHT);
  showToast('\u2713 Sample loaded \u2014 click Compare', 'ok');
}

/* Deep diff two values, returns array of {path, type, left, right} */
function deepDiff(a, b, path) {
  path = path || '';
  const diffs = [];
  if (a === b) return diffs;
  if (a === null || b === null || typeof a !== typeof b || typeof a !== 'object') {
    diffs.push({ path: path || '(root)', type: 'changed', left: a, right: b });
    return diffs;
  }
  if (Array.isArray(a) && Array.isArray(b)) {
    const len = Math.max(a.length, b.length);
    for (let i = 0; i < len; i++) {
      const p = path ? `${path}[${i}]` : `[${i}]`;
      if (i >= a.length) diffs.push({ path: p, type: 'added', right: b[i] });
      else if (i >= b.length) diffs.push({ path: p, type: 'removed', left: a[i] });
      else diffs.push(...deepDiff(a[i], b[i], p));
    }
    return diffs;
  }
  const allKeys = new Set([...Object.keys(a), ...Object.keys(b)]);
  for (const key of allKeys) {
    const p = path ? `${path}.${key}` : key;
    if (!(key in a)) diffs.push({ path: p, type: 'added', right: b[key] });
    else if (!(key in b)) diffs.push({ path: p, type: 'removed', left: a[key] });
    else diffs.push(...deepDiff(a[key], b[key], p));
  }
  return diffs;
}

function fmt(v) {
  if (v === undefined) return '\u2014';
  const s = JSON.stringify(v);
  // Escape HTML to prevent XSS in table output
  return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function doCompare() {
  const lVal = leftEditor.getValue().trim();
  const rVal = rightEditor.getValue().trim();
  if (!lVal || !rVal) return showToast('\u2717 Please enter JSON in both panels', 'err');

  const lParsed = Utils.parseJSON(lVal);
  if (lParsed.error) return showToast('\u2717 Left JSON: ' + lParsed.error, 'err');
  const rParsed = Utils.parseJSON(rVal);
  if (rParsed.error) return showToast('\u2717 Right JSON: ' + rParsed.error, 'err');

  const diffs = deepDiff(lParsed.data, rParsed.data);
  document.getElementById('legend').style.display = 'flex';
  const out = document.getElementById('diffOutput');
  out.style.display = 'block';

  if (diffs.length === 0) {
    out.innerHTML = '<div class="status ok" role="status">\u2713 Both JSON objects are identical \u2014 no differences found.</div>';
    showToast('\u2713 No differences found', 'ok');
    return;
  }

  const counts = { added: 0, removed: 0, changed: 0 };
  diffs.forEach(d => counts[d.type]++);

  let html = `<div style="margin-bottom:.75rem;font-size:.85rem;color:var(--muted)" role="status" aria-live="polite">
    Found <strong>${diffs.length}</strong> difference(s): 
    <span style="color:var(--success)">${counts.added} added</span>, 
    <span style="color:var(--danger)">${counts.removed} removed</span>, 
    <span style="color:var(--warning)">${counts.changed} changed</span>
  </div>`;
  html += '<div class="table-wrap"><table aria-label="JSON differences"><thead><tr><th>Path</th><th>Type</th><th>Left</th><th>Right</th></tr></thead><tbody>';
  diffs.forEach(d => {
    const cls = d.type === 'added' ? 'diff-added' : d.type === 'removed' ? 'diff-removed' : 'diff-changed';
    html += `<tr class="${cls}">
      <td style="font-family:monospace;font-size:.82rem">${d.path.replace(/</g, '&lt;')}</td>
      <td>${d.type}</td>
      <td style="font-family:monospace;font-size:.82rem">${fmt(d.left)}</td>
      <td style="font-family:monospace;font-size:.82rem">${fmt(d.right)}</td>
    </tr>`;
  });
  html += '</tbody></table></div>';
  out.innerHTML = html;

  showToast(`\u2713 Found ${diffs.length} difference(s)`, 'ok');
}

function doSwap() {
  const l = leftEditor.getValue();
  const r = rightEditor.getValue();
  leftEditor.setValue(r);
  rightEditor.setValue(l);
  showToast('\u2713 Swapped', 'ok');
}

function doClear() {
  leftEditor.setValue('');
  rightEditor.setValue('');
  document.getElementById('diffOutput').style.display = 'none';
  document.getElementById('legend').style.display = 'none';
  Utils.clearStatus(statusEl());
}

document.addEventListener('DOMContentLoaded', () => {
  leftEditor = Utils.createEditor(document.getElementById('leftInput'), {
    placeholder: 'Paste left JSON here...',
    ariaLabel: 'Left JSON input for comparison'
  });
  rightEditor = Utils.createEditor(document.getElementById('rightInput'), {
    placeholder: 'Paste right JSON here...',
    ariaLabel: 'Right JSON input for comparison'
  });

  leftEditor.on('change', updateMeta);
  rightEditor.on('change', updateMeta);

  // Drag & drop for left
  Utils.setupDropZone(document.getElementById('dropZoneLeft'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    const text = await Utils.readFile(file);
    leftEditor.setValue(text);
    showToast('\u2713 Left file loaded: ' + file.name, 'ok');
  });

  // Drag & drop for right
  Utils.setupDropZone(document.getElementById('dropZoneRight'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    const text = await Utils.readFile(file);
    rightEditor.setValue(text);
    showToast('\u2713 Right file loaded: ' + file.name, 'ok');
  });

  // Sticky button bar
  const btnRow = document.getElementById('btnRow');
  const observer = new IntersectionObserver(([e]) => {
    btnRow.classList.toggle('stuck', e.intersectionRatio < 1);
  }, { threshold: [1], rootMargin: '-53px 0px 0px 0px' });
  observer.observe(btnRow);

  // Restore preferences
  const savedFont = localStorage.getItem('editorFontSize');
  if (savedFont) setFontSize(savedFont);
  const savedWrap = localStorage.getItem('editorWrap');
  if (savedWrap === 'false') toggleWrap();
});

// Expose functions needed by onclick handlers in HTML
window.doCompare = doCompare;
window.doSwap = doSwap;
window.doClear = doClear;
window.loadSample = loadSample;
window.setFontSize = setFontSize;
window.toggleWrap = toggleWrap;

})();
