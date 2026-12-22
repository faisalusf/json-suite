/* JSON ↔ CSV — merged bidirectional converter, wrapped in IIFE */
;(function() {
'use strict';

let j2c_input, j2c_output, c2j_input, c2j_output;
let csvResult = '', jsonResult = '';
let editorsInitialized = { j2c: false, c2j: false };

const J2C_SAMPLE = `[
  { "name": "Alice", "age": 30, "city": "New York", "role": "Engineer" },
  { "name": "Bob", "age": 25, "city": "Los Angeles", "role": "Designer" },
  { "name": "Charlie", "age": 35, "city": "Chicago", "role": "Manager" }
]`;

const C2J_SAMPLE = `name,age,city,role
Alice,30,New York,Engineer
Bob,25,Los Angeles,Designer
Charlie,35,Chicago,Manager`;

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
  initJ2C();
  if (location.hash === '#csv-to-json') switchMode('c2j');

  const btnRow = document.getElementById('btnRow');
  if (btnRow) {
    const observer = new IntersectionObserver(([e]) => {
      btnRow.classList.toggle('stuck', e.intersectionRatio < 1);
    }, { threshold: [1], rootMargin: '-53px 0px 0px 0px' });
    observer.observe(btnRow);
  }
});

function initJ2C() {
  if (editorsInitialized.j2c) return;
  j2c_input = Utils.createEditor(document.getElementById('input-j2c'), {
    placeholder: 'Paste JSON array here...', ariaLabel: 'JSON array input for CSV conversion'
  });
  j2c_output = Utils.createEditor(document.getElementById('output-j2c'), {
    readOnly: true, mode: 'text/plain', ariaLabel: 'CSV output'
  });
  Utils.setupDropZone(document.getElementById('dropZone-j2c'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    j2c_input.setValue(await Utils.readFile(file));
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });
  editorsInitialized.j2c = true;
}

function initC2J() {
  if (editorsInitialized.c2j) return;
  c2j_input = Utils.createEditor(document.getElementById('input-c2j'), {
    mode: 'text/plain', placeholder: 'Paste CSV here (first row = headers)...', ariaLabel: 'CSV input for JSON conversion'
  });
  c2j_output = Utils.createEditor(document.getElementById('output-c2j'), { readOnly: true, ariaLabel: 'JSON output from CSV' });
  Utils.setupDropZone(document.getElementById('dropZone-c2j'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    c2j_input.setValue(await Utils.readFile(file));
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });
  editorsInitialized.c2j = true;
}

function switchMode(mode) {
  document.querySelectorAll('.mode-tab').forEach((t, i) => {
    t.classList.toggle('active', (mode === 'j2c' && i === 0) || (mode === 'c2j' && i === 1));
  });
  document.getElementById('mode-j2c').classList.toggle('active', mode === 'j2c');
  document.getElementById('mode-c2j').classList.toggle('active', mode === 'c2j');
  if (mode === 'c2j') { initC2J(); setTimeout(() => c2j_input.refresh(), 10); }
  else { setTimeout(() => j2c_input.refresh(), 10); }
  history.replaceState(null, '', mode === 'c2j' ? '#csv-to-json' : '#json-to-csv');
}

function j2c_loadSample() { j2c_input.setValue(J2C_SAMPLE); showToast('\u2713 Sample loaded', 'ok'); }
function c2j_loadSample() { c2j_input.setValue(C2J_SAMPLE); showToast('\u2713 Sample loaded', 'ok'); }

function j2c_convert() {
  const val = j2c_input.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');
  Utils.showLoading(document.getElementById('loading-j2c'));
  setTimeout(() => {
    const { data, error } = Utils.parseJSON(val);
    if (error) { Utils.hideLoading(document.getElementById('loading-j2c')); return showToast('\u2717 Invalid JSON: ' + error, 'err'); }
    if (!Array.isArray(data) || data.length === 0) { Utils.hideLoading(document.getElementById('loading-j2c')); return showToast('\u2717 Input must be a non-empty JSON array', 'err'); }

    const flat = Utils.flattenArray(data);
    csvResult = Utils.arrayToCsv(flat);

    const headers = Object.keys(flat[0]);
    let html = '<table aria-label="CSV preview"><thead><tr>' + headers.map(h => `<th>${h}</th>`).join('') + '</tr></thead><tbody>';
    flat.slice(0, 100).forEach(row => { html += '<tr>' + headers.map(h => `<td>${row[h] ?? ''}</td>`).join('') + '</tr>'; });
    html += '</tbody></table>';
    if (flat.length > 100) html += `<p style="color:var(--muted);font-size:.8rem;padding:.5rem">Showing first 100 of ${flat.length} rows</p>`;
    const preview = document.getElementById('preview-j2c');
    preview.innerHTML = html; preview.style.display = 'block';

    document.getElementById('outputPanel-j2c').style.display = 'block';
    j2c_output.setValue(csvResult);
    setTimeout(() => j2c_output.refresh(), 10);
    Utils.hideLoading(document.getElementById('loading-j2c'));
    showToast(`\u2713 Converted ${flat.length} rows to CSV`, 'ok');
  }, 50);
}

function j2c_copy() { if (!csvResult) return showToast('\u2717 Convert first', 'err'); navigator.clipboard.writeText(csvResult).then(() => showToast('\u2713 Copied', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err')); }
function j2c_download() { if (!csvResult) return showToast('\u2717 Convert first', 'err'); Utils.download(csvResult, 'data.csv', 'text/csv'); showToast('\u2713 Download started', 'ok'); }
function j2c_clear() { j2c_input.setValue(''); j2c_output.setValue(''); csvResult = ''; document.getElementById('preview-j2c').style.display = 'none'; document.getElementById('outputPanel-j2c').style.display = 'none'; }

function c2j_convert() {
  const val = c2j_input.getValue().trim();
  if (!val) return showToast('\u2717 Please enter CSV data', 'err');
  Utils.showLoading(document.getElementById('loading-c2j'));
  setTimeout(() => {
    const arr = Utils.csvToArray(val);
    if (arr.length === 0) { Utils.hideLoading(document.getElementById('loading-c2j')); return showToast('\u2717 Could not parse CSV', 'err'); }
    jsonResult = JSON.stringify(arr, null, 2);
    document.getElementById('outputPanel-c2j').style.display = 'block';
    c2j_output.setValue(jsonResult);
    setTimeout(() => c2j_output.refresh(), 10);
    Utils.hideLoading(document.getElementById('loading-c2j'));
    showToast(`\u2713 Converted ${arr.length} rows to JSON`, 'ok');
  }, 50);
}

function c2j_copy() { if (!jsonResult) return showToast('\u2717 Convert first', 'err'); navigator.clipboard.writeText(jsonResult).then(() => showToast('\u2713 Copied', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err')); }
function c2j_download() { if (!jsonResult) return showToast('\u2717 Convert first', 'err'); Utils.download(jsonResult, 'data.json', 'application/json'); showToast('\u2713 Download started', 'ok'); }
function c2j_clear() { c2j_input.setValue(''); c2j_output.setValue(''); jsonResult = ''; document.getElementById('outputPanel-c2j').style.display = 'none'; }

// Expose to HTML
window.switchMode = switchMode;
window.j2c_convert = j2c_convert; window.j2c_copy = j2c_copy; window.j2c_download = j2c_download; window.j2c_clear = j2c_clear; window.j2c_loadSample = j2c_loadSample;
window.c2j_convert = c2j_convert; window.c2j_copy = c2j_copy; window.c2j_download = c2j_download; window.c2j_clear = c2j_clear; window.c2j_loadSample = c2j_loadSample;

})();
