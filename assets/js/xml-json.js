/* JSON ↔ XML — merged bidirectional converter, wrapped in IIFE */
;(function() {
'use strict';

let x2j_input, x2j_output, j2x_input, j2x_output;
let x2j_result = '', j2x_result = '';
let editorsInitialized = { x2j: false, j2x: false };

const X2J_SAMPLE = `<users>
  <user id="1">
    <name>Alice</name>
    <age>30</age>
    <city>New York</city>
  </user>
  <user id="2">
    <name>Bob</name>
    <age>25</age>
    <city>Los Angeles</city>
  </user>
</users>`;

const J2X_SAMPLE = `{
  "users": {
    "user": [
      { "@id": "1", "name": "Alice", "age": "30", "city": "New York" },
      { "@id": "2", "name": "Bob", "age": "25", "city": "Los Angeles" }
    ]
  }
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

document.addEventListener('DOMContentLoaded', () => {
  initX2J();
  if (location.hash === '#json-to-xml') switchMode('j2x');

  const btnRow = document.getElementById('btnRow');
  if (btnRow) {
    const observer = new IntersectionObserver(([e]) => {
      btnRow.classList.toggle('stuck', e.intersectionRatio < 1);
    }, { threshold: [1], rootMargin: '-53px 0px 0px 0px' });
    observer.observe(btnRow);
  }
});

function initX2J() {
  if (editorsInitialized.x2j) return;
  x2j_input = Utils.createEditor(document.getElementById('input-x2j'), {
    mode: 'xml', placeholder: 'Paste XML here...', ariaLabel: 'XML input for conversion to JSON'
  });
  x2j_output = Utils.createEditor(document.getElementById('output-x2j'), { readOnly: true, ariaLabel: 'JSON output from XML conversion' });
  Utils.setupDropZone(document.getElementById('dropZone-x2j'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    x2j_input.setValue(await Utils.readFile(file));
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });
  editorsInitialized.x2j = true;
}

function initJ2X() {
  if (editorsInitialized.j2x) return;
  j2x_input = Utils.createEditor(document.getElementById('input-j2x'), {
    placeholder: 'Paste JSON here...', ariaLabel: 'JSON input for conversion to XML'
  });
  j2x_output = Utils.createEditor(document.getElementById('output-j2x'), {
    readOnly: true, mode: 'xml', ariaLabel: 'XML output from JSON conversion'
  });
  Utils.setupDropZone(document.getElementById('dropZone-j2x'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    j2x_input.setValue(await Utils.readFile(file));
    showToast('\u2713 File loaded: ' + file.name, 'ok');
  });
  editorsInitialized.j2x = true;
}

function switchMode(mode) {
  document.querySelectorAll('.mode-tab').forEach((t, i) => {
    t.classList.toggle('active', (mode === 'x2j' && i === 0) || (mode === 'j2x' && i === 1));
  });
  document.getElementById('mode-x2j').classList.toggle('active', mode === 'x2j');
  document.getElementById('mode-j2x').classList.toggle('active', mode === 'j2x');
  if (mode === 'j2x') { initJ2X(); setTimeout(() => j2x_input.refresh(), 10); }
  else { setTimeout(() => x2j_input.refresh(), 10); }
  history.replaceState(null, '', mode === 'j2x' ? '#json-to-xml' : '#xml-to-json');
}

function x2j_loadSample() { x2j_input.setValue(X2J_SAMPLE); showToast('\u2713 Sample loaded', 'ok'); }
function j2x_loadSample() { j2x_input.setValue(J2X_SAMPLE); showToast('\u2713 Sample loaded', 'ok'); }

function x2j_convert() {
  const val = x2j_input.getValue().trim();
  if (!val) return showToast('\u2717 Please enter XML', 'err');
  Utils.showLoading(document.getElementById('loading-x2j'));
  setTimeout(() => {
    const { doc, error } = Utils.parseXML(val);
    if (error) { Utils.hideLoading(document.getElementById('loading-x2j')); return showToast('\u2717 Invalid XML: ' + error, 'err'); }
    const json = {};
    json[doc.documentElement.nodeName] = Utils.xmlToJson(doc.documentElement);
    x2j_result = JSON.stringify(json, null, 2);
    document.getElementById('outputPanel-x2j').style.display = 'block';
    x2j_output.setValue(x2j_result);
    setTimeout(() => x2j_output.refresh(), 10);
    Utils.hideLoading(document.getElementById('loading-x2j'));
    showToast('\u2713 Converted XML to JSON', 'ok');
  }, 50);
}

function x2j_copy() { if (!x2j_result) return showToast('\u2717 Convert first', 'err'); navigator.clipboard.writeText(x2j_result).then(() => showToast('\u2713 Copied', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err')); }
function x2j_download() { if (!x2j_result) return showToast('\u2717 Convert first', 'err'); Utils.download(x2j_result, 'data.json', 'application/json'); showToast('\u2713 Download started', 'ok'); }
function x2j_clear() { x2j_input.setValue(''); x2j_output.setValue(''); x2j_result = ''; document.getElementById('outputPanel-x2j').style.display = 'none'; }

function j2x_convert() {
  const val = j2x_input.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');
  Utils.showLoading(document.getElementById('loading-j2x'));
  setTimeout(() => {
    const { data, error } = Utils.parseJSON(val);
    if (error) { Utils.hideLoading(document.getElementById('loading-j2x')); return showToast('\u2717 Invalid JSON: ' + error, 'err'); }
    let rootName = 'root', content = data;
    if (typeof data === 'object' && !Array.isArray(data)) {
      const keys = Object.keys(data);
      if (keys.length === 1) { rootName = keys[0]; content = data[keys[0]]; }
    }
    j2x_result = '<?xml version="1.0" encoding="UTF-8"?>\n' + Utils.jsonToXml(content, rootName);
    document.getElementById('outputPanel-j2x').style.display = 'block';
    j2x_output.setValue(j2x_result);
    setTimeout(() => j2x_output.refresh(), 10);
    Utils.hideLoading(document.getElementById('loading-j2x'));
    showToast('\u2713 Converted JSON to XML', 'ok');
  }, 50);
}

function j2x_copy() { if (!j2x_result) return showToast('\u2717 Convert first', 'err'); navigator.clipboard.writeText(j2x_result).then(() => showToast('\u2713 Copied', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err')); }
function j2x_download() { if (!j2x_result) return showToast('\u2717 Convert first', 'err'); Utils.download(j2x_result, 'data.xml', 'application/xml'); showToast('\u2713 Download started', 'ok'); }
function j2x_clear() { j2x_input.setValue(''); j2x_output.setValue(''); j2x_result = ''; document.getElementById('outputPanel-j2x').style.display = 'none'; }

// Expose to HTML
window.switchMode = switchMode;
window.x2j_convert = x2j_convert; window.x2j_copy = x2j_copy; window.x2j_download = x2j_download; window.x2j_clear = x2j_clear; window.x2j_loadSample = x2j_loadSample;
window.j2x_convert = j2x_convert; window.j2x_copy = j2x_copy; window.j2x_download = j2x_download; window.j2x_clear = j2x_clear; window.j2x_loadSample = j2x_loadSample;

})();
