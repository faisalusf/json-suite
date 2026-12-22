/* JSON → Excel Converter — wrapped in IIFE */
;(function() {
'use strict';

let inputEditor, xlsxData = null;
const statusEl = () => document.getElementById('status');
const loadingEl = () => document.getElementById('loading');

const SAMPLE_JSON = `[
  { "name": "Alice", "age": 30, "department": "Engineering", "address": { "city": "NYC", "zip": "10001" } },
  { "name": "Bob", "age": 25, "department": "Design", "address": { "city": "LA", "zip": "90001" } },
  { "name": "Charlie", "age": 35, "department": "Marketing", "address": { "city": "Chicago", "zip": "60601" } }
]`;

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

document.addEventListener('DOMContentLoaded', () => {
  inputEditor = Utils.createEditor(document.getElementById('input'), {
    placeholder: 'Paste JSON array here, e.g. [{"name":"Alice"}, ...]',
    ariaLabel: 'JSON array input for Excel conversion'
  });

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
});

function loadSample() {
  inputEditor.setValue(SAMPLE_JSON);
  showToast('\u2713 Sample loaded \u2014 click Convert to Excel', 'ok');
}

function doConvert() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');

  Utils.showLoading(loadingEl());
  Utils.clearStatus(statusEl());

  setTimeout(() => {
    try {
      const { data, error } = Utils.parseJSON(val);
      if (error) { Utils.hideLoading(loadingEl()); return showToast('\u2717 Invalid JSON: ' + error, 'err'); }
      if (!Array.isArray(data) || data.length === 0) {
        Utils.hideLoading(loadingEl());
        return showToast('\u2717 Input must be a non-empty JSON array of objects', 'err');
      }

      const flat = Utils.flattenArray(data);
      const ws = XLSX.utils.json_to_sheet(flat);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'Data');
      xlsxData = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });

      const headers = Object.keys(flat[0]);
      let html = '<table aria-label="Excel preview"><thead><tr>' + headers.map(h => `<th>${h}</th>`).join('') + '</tr></thead><tbody>';
      flat.slice(0, 50).forEach(row => {
        html += '<tr>' + headers.map(h => `<td>${row[h] ?? ''}</td>`).join('') + '</tr>';
      });
      html += '</tbody></table>';
      if (flat.length > 50) html += `<p style="color:var(--muted);font-size:.8rem;padding:.5rem">Showing first 50 of ${flat.length} rows</p>`;
      const preview = document.getElementById('preview');
      preview.innerHTML = html;
      preview.style.display = 'block';

      Utils.hideLoading(loadingEl());
      showToast(`\u2713 Converted ${flat.length} rows. Ready to download.`, 'ok');
    } catch (e) {
      Utils.hideLoading(loadingEl());
      showToast('\u2717 Conversion error: ' + e.message, 'err');
    }
  }, 50);
}

function doDownload() {
  if (!xlsxData) return showToast('\u2717 Nothing to download \u2014 convert first', 'err');
  Utils.downloadBinary(xlsxData, 'data.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  showToast('\u2713 Download started', 'ok');
}

function doClear() {
  inputEditor.setValue('');
  xlsxData = null;
  document.getElementById('preview').style.display = 'none';
  Utils.clearStatus(statusEl());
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

// Expose to HTML
window.doConvert = doConvert;
window.doDownload = doDownload;
window.doClear = doClear;
window.loadSample = loadSample;
window.fetchFromUrl = fetchFromUrl;

})();
