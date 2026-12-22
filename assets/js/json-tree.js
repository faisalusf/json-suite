/* JSON Tree Viewer — wrapped in IIFE to avoid global scope pollution */
;(function() {
'use strict';

const FONT_SIZES = { S: '.78rem', M: '.9rem', L: '1.05rem' };
let isWrapping = true;
let isFullscreen = false;
let isSplitView = false;

// Image URL detection patterns
const IMAGE_EXTENSIONS = /\.(jpg|jpeg|png|gif|webp|svg|bmp|ico|avif)(\?.*)?$/i;
const IMAGE_URL_PATTERN = /^https?:\/\/.*\.(jpg|jpeg|png|gif|webp|svg|bmp|ico|avif)(\?.*)?$/i;
const DATA_IMAGE_PATTERN = /^data:image\/(png|jpg|jpeg|gif|webp|svg\+xml);base64,/i;

let inputEditor;
const statusEl = () => document.getElementById('status');
const outPanel = () => document.getElementById('outputPanel');

const SAMPLE_JSON = `{
  "company": "Acme Corp",
  "founded": 2015,
  "employees": [
    { "name": "Alice", "role": "Engineer", "avatar": "https://i.pravatar.cc/150?u=alice", "skills": ["JS", "Python"] },
    { "name": "Bob", "role": "Designer", "avatar": "https://i.pravatar.cc/150?u=bob", "skills": ["Figma", "CSS"] }
  ],
  "address": { "city": "NYC", "zip": "10001" },
  "active": true,
  "logo": "https://via.placeholder.com/200x100.png?text=Acme+Corp",
  "banner": "https://picsum.photos/400/200"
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
    localStorage.setItem('treeView', 'split');
  } else {
    container.classList.remove('split-view');
    const treeOutput = document.getElementById('treeOutput');
    if (!treeOutput.innerHTML.trim()) outPanel().style.display = 'none';
    btn.classList.remove('active');
    btn.textContent = '\u21d4 Split View';
    localStorage.setItem('treeView', 'stacked');
  }
  setTimeout(() => inputEditor.refresh(), 10);
}

document.addEventListener('DOMContentLoaded', () => {
  inputEditor = Utils.createEditor(document.getElementById('input'), {
    placeholder: 'Paste JSON here...',
    ariaLabel: 'JSON input for tree viewer'
  });

  inputEditor.on('change', updateMeta);

  Utils.setupDropZone(document.getElementById('dropZone'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    const text = await Utils.readFile(file);
    inputEditor.setValue(text);
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });

  const btnRow = document.getElementById('btnRow');
  const observer = new IntersectionObserver(([e]) => {
    btnRow.classList.toggle('stuck', e.intersectionRatio < 1);
  }, { threshold: [1], rootMargin: '-53px 0px 0px 0px' });
  observer.observe(btnRow);

  if (localStorage.getItem('treeView') !== 'stacked') toggleView();

  const savedFont = localStorage.getItem('editorFontSize');
  if (savedFont) setFontSize(savedFont);
  const savedWrap = localStorage.getItem('editorWrap');
  if (savedWrap === 'false') toggleWrap();
});

function loadSample() {
  inputEditor.setValue(SAMPLE_JSON);
  showToast('\u2713 Sample loaded \u2014 click Render Tree', 'ok');
}

function escHtml(s) {
  return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function buildTree(data, key) {
  const li = document.createElement('li');

  if (data === null) {
    li.innerHTML = (key !== undefined ? `<span class="key">"${escHtml(String(key))}"</span>: ` : '') + '<span class="null">null</span>';
    return li;
  }

  if (typeof data !== 'object') {
    const cls = typeof data === 'string' ? 'str' : typeof data === 'boolean' ? 'bool' : 'num';
    const val = typeof data === 'string' ? `"${escHtml(data)}"` : String(data);
    
    // Check if string value is an image URL
    if (typeof data === 'string' && isImageUrl(data)) {
      const keyHtml = key !== undefined ? `<span class="key">"${escHtml(String(key))}"</span>: ` : '';
      const valueSpan = document.createElement('span');
      valueSpan.className = cls + ' image-url';
      valueSpan.textContent = `"${data}"`;
      valueSpan.setAttribute('data-image-url', data);
      valueSpan.setAttribute('title', 'Hover to preview image');
      
      // Add image icon indicator
      const imgIcon = document.createElement('span');
      imgIcon.className = 'img-indicator';
      imgIcon.textContent = ' 🖼️';
      imgIcon.style.cssText = 'font-size:.75em;cursor:help';
      
      li.innerHTML = keyHtml;
      li.appendChild(valueSpan);
      li.appendChild(imgIcon);
      
      // Add hover preview
      setupImagePreview(valueSpan, data);
      
      return li;
    }
    
    li.innerHTML = (key !== undefined ? `<span class="key">"${escHtml(String(key))}"</span>: ` : '') + `<span class="${cls}">${val}</span>`;
    return li;
  }

  const isArr = Array.isArray(data);
  const entries = isArr ? data.map((v, i) => [i, v]) : Object.entries(data);
  const bracket = isArr ? ['[', ']'] : ['{', '}'];

  const toggle = document.createElement('span');
  toggle.className = 'toggle';
  toggle.setAttribute('role', 'button');
  toggle.setAttribute('aria-label', 'Toggle expand');
  toggle.setAttribute('tabindex', '0');
  toggle.textContent = '\u25be';

  const label = document.createElement('span');
  if (key !== undefined) label.innerHTML = `<span class="key">"${escHtml(String(key))}"</span>: `;
  label.append(document.createTextNode(bracket[0]));

  const count = document.createElement('span');
  count.style.cssText = 'color:var(--muted);font-size:.8em';
  count.textContent = ` ${entries.length} ${isArr ? 'items' : 'keys'}`;

  const ul = document.createElement('ul');
  entries.forEach(([k, v]) => ul.appendChild(buildTree(v, k)));

  const closing = document.createTextNode(bracket[1]);

  const toggleFn = () => {
    const collapsed = ul.style.display === 'none';
    ul.style.display = collapsed ? '' : 'none';
    count.style.display = collapsed ? 'none' : '';
    closing.textContent = collapsed ? bracket[1] : '';
    toggle.textContent = collapsed ? '\u25be' : '\u25b8';
  };
  toggle.addEventListener('click', toggleFn);
  toggle.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleFn(); } });

  count.style.display = 'none';
  li.append(toggle, label, count, ul, closing);
  return li;
}

// Check if a string looks like an image URL
function isImageUrl(str) {
  if (!str || typeof str !== 'string') return false;
  
  // Check for data URLs
  if (DATA_IMAGE_PATTERN.test(str)) return true;
  
  // Check for http/https image URLs
  if (IMAGE_URL_PATTERN.test(str)) return true;
  
  // Check if URL ends with image extension (even without full URL match)
  try {
    const url = new URL(str);
    return IMAGE_EXTENSIONS.test(url.pathname);
  } catch {
    return false;
  }
}

// Setup image preview tooltip on hover
function setupImagePreview(element, imageUrl) {
  let previewEl = null;
  let hideTimeout = null;
  
  element.addEventListener('mouseenter', () => {
    if (hideTimeout) {
      clearTimeout(hideTimeout);
      hideTimeout = null;
    }
    
    if (previewEl) return;
    
    // Create preview container
    previewEl = document.createElement('div');
    previewEl.className = 'image-preview-tooltip';
    previewEl.innerHTML = `
      <div class="image-preview-loading">Loading...</div>
      <img src="" alt="Preview" style="display:none">
      <div class="image-preview-error" style="display:none">Failed to load image</div>
    `;
    
    // Style the tooltip
    previewEl.style.cssText = `
      position: fixed;
      z-index: 10000;
      background: var(--surface, #fff);
      border: 1px solid var(--border, #ccc);
      border-radius: 8px;
      padding: 8px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      max-width: 320px;
      max-height: 320px;
      overflow: hidden;
    `;
    
    const img = previewEl.querySelector('img');
    const loading = previewEl.querySelector('.image-preview-loading');
    const error = previewEl.querySelector('.image-preview-error');
    
    loading.style.cssText = 'color: var(--muted); font-size: .85rem; padding: 1rem;';
    error.style.cssText = 'color: #e74c3c; font-size: .85rem; padding: 1rem;';
    
    img.onload = () => {
      loading.style.display = 'none';
      img.style.display = 'block';
      img.style.maxWidth = '300px';
      img.style.maxHeight = '300px';
      img.style.objectFit = 'contain';
      img.style.borderRadius = '4px';
      
      // Add image dimensions info
      const info = document.createElement('div');
      info.style.cssText = 'font-size: .75rem; color: var(--muted); margin-top: 4px; text-align: center;';
      info.textContent = `${img.naturalWidth} × ${img.naturalHeight}`;
      previewEl.appendChild(info);
    };
    
    img.onerror = () => {
      loading.style.display = 'none';
      error.style.display = 'block';
    };
    
    // Position the tooltip
    const rect = element.getBoundingClientRect();
    previewEl.style.top = (rect.bottom + 8) + 'px';
    previewEl.style.left = rect.left + 'px';
    
    // Adjust if goes off screen
    document.body.appendChild(previewEl);
    
    const previewRect = previewEl.getBoundingClientRect();
    if (previewRect.right > window.innerWidth - 16) {
      previewEl.style.left = Math.max(16, window.innerWidth - previewRect.width - 16) + 'px';
    }
    if (previewRect.bottom > window.innerHeight - 16) {
      previewEl.style.top = (rect.top - previewRect.height - 8) + 'px';
    }
    
    // Start loading image
    img.src = imageUrl;
  });
  
  element.addEventListener('mouseleave', () => {
    hideTimeout = setTimeout(() => {
      if (previewEl) {
        previewEl.remove();
        previewEl = null;
      }
    }, 200);
  });
}

function doRender() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');

  const { data, error } = Utils.parseJSON(val);
  if (error) return showToast('\u2717 Invalid JSON: ' + error, 'err');

  outPanel().style.display = '';
  const treeOutput = document.getElementById('treeOutput');

  const ul = document.createElement('ul');
  ul.appendChild(buildTree(data));
  treeOutput.innerHTML = '';
  treeOutput.appendChild(ul);

  document.getElementById('searchInput').value = '';
  document.getElementById('searchCount').textContent = '';

  showToast('\u2713 Tree rendered', 'ok');
}

function doExpandAll() {
  document.querySelectorAll('#treeOutput ul').forEach(ul => ul.style.display = '');
  document.querySelectorAll('#treeOutput .toggle').forEach(t => t.textContent = '\u25be');
  document.querySelectorAll('#treeOutput li > span[style*="font-size"]').forEach(c => c.style.display = 'none');
}

function doCollapseAll() {
  const allUls = document.querySelectorAll('#treeOutput ul');
  allUls.forEach((ul, i) => { if (i > 0) ul.style.display = 'none'; });
  document.querySelectorAll('#treeOutput .toggle').forEach((t, i) => { if (i > 0) t.textContent = '\u25b8'; });
}

function doSearch() {
  const query = document.getElementById('searchInput').value.trim().toLowerCase();
  const countEl = document.getElementById('searchCount');

  document.querySelectorAll('#treeOutput .highlight').forEach(el => el.classList.remove('highlight'));

  if (!query) { countEl.textContent = ''; return; }

  let matches = 0;
  const spans = document.querySelectorAll('#treeOutput .key, #treeOutput .str, #treeOutput .num, #treeOutput .bool, #treeOutput .null');
  spans.forEach(span => {
    if (span.textContent.toLowerCase().includes(query)) {
      span.classList.add('highlight');
      matches++;
      let parent = span.closest('li');
      while (parent) {
        const ul = parent.closest('ul');
        if (ul) ul.style.display = '';
        const t = parent.querySelector(':scope > .toggle');
        if (t) t.textContent = '\u25be';
        parent = ul ? ul.closest('li') : null;
      }
    }
  });

  countEl.textContent = matches > 0 ? `${matches} match${matches > 1 ? 'es' : ''}` : 'No matches';
}

function doClear() {
  inputEditor.setValue('');
  document.getElementById('treeOutput').innerHTML = '';
  if (!isSplitView) outPanel().style.display = 'none';
  Utils.clearStatus(statusEl());
  updateMeta();
}

function fetchFromUrl() {
  const url = document.getElementById('urlInput').value.trim();
  if (!url) return showToast('\u2717 Please enter a URL', 'err');
  try { new URL(url); } catch { return showToast('\u2717 Invalid URL format', 'err'); }
  showToast('\u23f3 Fetching...', 'ok');
  fetch(url)
    .then(res => { if (!res.ok) throw new Error(`HTTP ${res.status}`); return res.text(); })
    .then(text => { inputEditor.setValue(text); document.getElementById('urlInput').value = ''; showToast('\u2713 JSON fetched from URL', 'ok'); })
    .catch(e => showToast('\u2717 Fetch failed: ' + e.message, 'err'));
}

// Expose to HTML onclick handlers
window.doRender = doRender;
window.doExpandAll = doExpandAll;
window.doCollapseAll = doCollapseAll;
window.doSearch = doSearch;
window.doClear = doClear;
window.loadSample = loadSample;
window.toggleView = toggleView;
window.setFontSize = setFontSize;
window.toggleWrap = toggleWrap;
window.toggleFullscreen = toggleFullscreen;
window.fetchFromUrl = fetchFromUrl;

})();
