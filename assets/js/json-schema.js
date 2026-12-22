/* JSON Schema Generator — wrapped in IIFE */
;(function() {
'use strict';

let inputEditor, outputEditor;

const SAMPLE = `{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "age": 30,
  "active": true,
  "tags": ["developer", "admin"],
  "address": {
    "street": "123 Main St",
    "city": "New York",
    "zip": "10001"
  },
  "scores": [95, 87, 92]
}`;

function showToast(msg, type) {
  const existing = document.querySelector('.toast');
  if (existing) existing.remove();
  const toast = document.createElement('div');
  toast.className = 'toast ' + type;
  toast.setAttribute('role', 'alert');
  toast.textContent = msg;
  const region = document.getElementById('toastRegion');
  if (region) region.appendChild(toast);
  else document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

// === Schema Generator Logic ===

function generateSchema(value) {
  if (value === null) return { type: 'null' };
  if (typeof value === 'string') return { type: 'string' };
  if (typeof value === 'number') return Number.isInteger(value) ? { type: 'integer' } : { type: 'number' };
  if (typeof value === 'boolean') return { type: 'boolean' };

  if (Array.isArray(value)) {
    if (value.length === 0) return { type: 'array', items: {} };
    // Use first item to infer item schema
    const itemSchema = generateSchema(value[0]);
    return { type: 'array', items: itemSchema };
  }

  if (typeof value === 'object') {
    const properties = {};
    const required = [];

    for (const [key, val] of Object.entries(value)) {
      properties[key] = generateSchema(val);
      if (val !== null && val !== undefined) {
        required.push(key);
      }
    }

    const schema = {
      type: 'object',
      properties: properties
    };
    if (required.length > 0) schema.required = required;
    return schema;
  }

  return {};
}

function jsonToSchema(jsonStr) {
  const data = JSON.parse(jsonStr);
  const schema = {
    "$schema": "https://json-schema.org/draft/2020-12/schema",
    "title": "Generated Schema",
    "description": "Auto-generated from JSON data",
    ...generateSchema(data)
  };
  return JSON.stringify(schema, null, 2);
}

// === UI Functions ===

function doGenerate() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');
  try {
    const schema = jsonToSchema(val);
    outputEditor.setValue(schema);
    showToast('\u2713 Schema generated!', 'ok');
  } catch (e) {
    showToast('\u2717 Invalid JSON: ' + e.message, 'err');
  }
}

function doCopy() {
  const text = outputEditor.getValue();
  if (!text.trim()) return showToast('\u2717 Generate first', 'err');
  navigator.clipboard.writeText(text).then(() => showToast('\u2713 Copied!', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err'));
}

function doDownload() {
  const text = outputEditor.getValue();
  if (!text.trim()) return showToast('\u2717 Generate first', 'err');
  Utils.download(text, 'schema.json', 'application/json');
  showToast('\u2713 Download started', 'ok');
}

function doClear() { inputEditor.setValue(''); outputEditor.setValue(''); }
function loadSample() { inputEditor.setValue(SAMPLE); showToast('\u2713 Sample loaded', 'ok'); }

document.addEventListener('DOMContentLoaded', () => {
  inputEditor = Utils.createEditor(document.getElementById('input'), {
    placeholder: 'Paste JSON here...', ariaLabel: 'JSON input for schema generation'
  });
  outputEditor = Utils.createEditor(document.getElementById('output'), {
    readOnly: true, ariaLabel: 'Generated JSON Schema output'
  });
});

window.doGenerate = doGenerate;
window.doCopy = doCopy;
window.doDownload = doDownload;
window.doClear = doClear;
window.loadSample = loadSample;

})();
