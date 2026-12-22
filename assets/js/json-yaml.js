/* JSON ↔ YAML — merged bidirectional converter, wrapped in IIFE */
;(function() {
'use strict';

let j2y_input, j2y_output, y2j_input, y2j_output;
let yamlResult = '', jsonResult = '';
let editorsInitialized = { j2y: false, y2j: false };

const J2Y_SAMPLE = `{
  "name": "Alice",
  "age": 30,
  "skills": ["JavaScript", "Python", "Go"],
  "address": { "city": "NYC", "zip": "10001" },
  "active": true
}`;

const Y2J_SAMPLE = `name: Alice
age: 30
skills:
  - JavaScript
  - Python
  - Go
address:
  city: NYC
  zip: "10001"
active: true`;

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
  initJ2Y();
  if (location.hash === '#yaml-to-json') switchMode('y2j');

  const btnRow = document.getElementById('btnRow');
  if (btnRow) {
    const observer = new IntersectionObserver(([e]) => {
      btnRow.classList.toggle('stuck', e.intersectionRatio < 1);
    }, { threshold: [1], rootMargin: '-53px 0px 0px 0px' });
    observer.observe(btnRow);
  }
});

function initJ2Y() {
  if (editorsInitialized.j2y) return;
  j2y_input = Utils.createEditor(document.getElementById('input-j2y'), {
    placeholder: 'Paste JSON here...', ariaLabel: 'JSON input for YAML conversion'
  });
  j2y_output = Utils.createEditor(document.getElementById('output-j2y'), {
    readOnly: true, mode: 'yaml', ariaLabel: 'YAML output'
  });
  Utils.setupDropZone(document.getElementById('dropZone-j2y'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    j2y_input.setValue(await Utils.readFile(file));
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });
  editorsInitialized.j2y = true;
}

function initY2J() {
  if (editorsInitialized.y2j) return;
  y2j_input = Utils.createEditor(document.getElementById('input-y2j'), {
    mode: 'yaml', placeholder: 'Paste YAML here...', ariaLabel: 'YAML input for JSON conversion'
  });
  y2j_output = Utils.createEditor(document.getElementById('output-y2j'), {
    readOnly: true, ariaLabel: 'JSON output from YAML'
  });
  Utils.setupDropZone(document.getElementById('dropZone-y2j'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    y2j_input.setValue(await Utils.readFile(file));
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });
  editorsInitialized.y2j = true;
}

function switchMode(mode) {
  document.querySelectorAll('.mode-tab').forEach((t, i) => {
    t.classList.toggle('active', (mode === 'j2y' && i === 0) || (mode === 'y2j' && i === 1));
  });
  document.getElementById('mode-j2y').classList.toggle('active', mode === 'j2y');
  document.getElementById('mode-y2j').classList.toggle('active', mode === 'y2j');
  if (mode === 'y2j') { initY2J(); setTimeout(() => y2j_input.refresh(), 10); }
  else { setTimeout(() => j2y_input.refresh(), 10); }
  history.replaceState(null, '', mode === 'y2j' ? '#yaml-to-json' : '#json-to-yaml');
}

function j2y_loadSample() { j2y_input.setValue(J2Y_SAMPLE); showToast('\u2713 Sample loaded', 'ok'); }
function y2j_loadSample() { y2j_input.setValue(Y2J_SAMPLE); showToast('\u2713 Sample loaded', 'ok'); }

function j2y_convert() {
  const val = j2y_input.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');
  Utils.showLoading(document.getElementById('loading-j2y'));
  setTimeout(() => {
    const { data, error } = Utils.parseJSON(val);
    if (error) { Utils.hideLoading(document.getElementById('loading-j2y')); return showToast('\u2717 Invalid JSON: ' + error, 'err'); }
    yamlResult = Utils.jsonToYaml(data);
    document.getElementById('outputPanel-j2y').style.display = 'block';
    j2y_output.setValue(yamlResult);
    setTimeout(() => j2y_output.refresh(), 10);
    Utils.hideLoading(document.getElementById('loading-j2y'));
    showToast('\u2713 Converted JSON to YAML', 'ok');
  }, 50);
}

function j2y_copy() { if (!yamlResult) return showToast('\u2717 Convert first', 'err'); navigator.clipboard.writeText(yamlResult).then(() => showToast('\u2713 Copied', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err')); }
function j2y_download() { if (!yamlResult) return showToast('\u2717 Convert first', 'err'); Utils.download(yamlResult, 'data.yaml', 'text/yaml'); showToast('\u2713 Download started', 'ok'); }
function j2y_clear() { j2y_input.setValue(''); j2y_output.setValue(''); yamlResult = ''; document.getElementById('outputPanel-j2y').style.display = 'none'; }

function y2j_convert() {
  const val = y2j_input.getValue().trim();
  if (!val) return showToast('\u2717 Please enter YAML', 'err');
  Utils.showLoading(document.getElementById('loading-y2j'));
  setTimeout(() => {
    try {
      const data = Utils.yamlToJson(val);
      jsonResult = JSON.stringify(data, null, 2);
      document.getElementById('outputPanel-y2j').style.display = 'block';
      y2j_output.setValue(jsonResult);
      setTimeout(() => y2j_output.refresh(), 10);
      Utils.hideLoading(document.getElementById('loading-y2j'));
      showToast('\u2713 Converted YAML to JSON', 'ok');
    } catch (e) {
      Utils.hideLoading(document.getElementById('loading-y2j'));
      showToast('\u2717 Invalid YAML: ' + e.message, 'err');
    }
  }, 50);
}

function y2j_copy() { if (!jsonResult) return showToast('\u2717 Convert first', 'err'); navigator.clipboard.writeText(jsonResult).then(() => showToast('\u2713 Copied', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err')); }
function y2j_download() { if (!jsonResult) return showToast('\u2717 Convert first', 'err'); Utils.download(jsonResult, 'data.json', 'application/json'); showToast('\u2713 Download started', 'ok'); }
function y2j_clear() { y2j_input.setValue(''); y2j_output.setValue(''); jsonResult = ''; document.getElementById('outputPanel-y2j').style.display = 'none'; }

// Expose to HTML
window.switchMode = switchMode;
window.j2y_convert = j2y_convert; window.j2y_copy = j2y_copy; window.j2y_download = j2y_download; window.j2y_clear = j2y_clear; window.j2y_loadSample = j2y_loadSample;
window.y2j_convert = y2j_convert; window.y2j_copy = y2j_copy; window.y2j_download = y2j_download; window.y2j_clear = y2j_clear; window.y2j_loadSample = y2j_loadSample;

})();
