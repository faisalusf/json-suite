/* JSON to TypeScript Generator — wrapped in IIFE */
;(function() {
'use strict';

let inputEditor, outputEditor;

const SAMPLE = `{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "age": 30,
  "active": true,
  "scores": [95, 87, 92],
  "address": {
    "street": "123 Main St",
    "city": "New York",
    "zip": "10001",
    "coordinates": { "lat": 40.7128, "lng": -74.006 }
  },
  "tags": ["developer", "admin"],
  "metadata": null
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

// === TypeScript Generator Logic ===

function capitalize(str) {
  return str.charAt(0).toUpperCase() + str.slice(1);
}

function toInterfaceName(key) {
  // Convert snake_case or kebab-case to PascalCase
  return key.replace(/[-_](.)/g, (_, c) => c.toUpperCase())
            .replace(/^(.)/, (_, c) => c.toUpperCase());
}

function inferType(value, key, interfaces) {
  if (value === null || value === undefined) return 'any';
  if (typeof value === 'string') return 'string';
  if (typeof value === 'number') return Number.isInteger(value) ? 'number' : 'number';
  if (typeof value === 'boolean') return 'boolean';
  
  if (Array.isArray(value)) {
    if (value.length === 0) return 'any[]';
    const firstType = inferType(value[0], key, interfaces);
    // Check if all items are same type
    const allSame = value.every(item => inferType(item, key, interfaces) === firstType);
    if (allSame) return firstType + '[]';
    // Mixed array
    const types = [...new Set(value.map(item => inferType(item, key, interfaces)))];
    return '(' + types.join(' | ') + ')[]';
  }
  
  if (typeof value === 'object') {
    const interfaceName = toInterfaceName(key || 'Root');
    generateInterface(value, interfaceName, interfaces);
    return interfaceName;
  }
  
  return 'any';
}

function generateInterface(obj, name, interfaces) {
  const fields = [];
  
  for (const [key, value] of Object.entries(obj)) {
    const type = inferType(value, key, interfaces);
    const isOptional = value === null || value === undefined;
    fields.push(`  ${key}${isOptional ? '?' : ''}: ${type};`);
  }
  
  interfaces.push({
    name: name,
    body: `interface ${name} {\n${fields.join('\n')}\n}`
  });
}

function jsonToTypeScript(jsonStr) {
  const data = JSON.parse(jsonStr);
  const interfaces = [];
  
  if (Array.isArray(data)) {
    if (data.length > 0 && typeof data[0] === 'object') {
      generateInterface(data[0], 'RootItem', interfaces);
      // Add the array type alias
      interfaces.push({ name: '_root', body: `type Root = RootItem[];` });
    } else {
      return '// Input is a simple array\ntype Root = ' + inferType(data[0], 'item', interfaces) + '[];';
    }
  } else if (typeof data === 'object' && data !== null) {
    generateInterface(data, 'Root', interfaces);
  } else {
    return `type Root = ${typeof data};`;
  }
  
  // Reverse so nested interfaces come first, Root last
  const seen = new Set();
  const unique = [];
  for (let i = interfaces.length - 1; i >= 0; i--) {
    if (!seen.has(interfaces[i].name)) {
      seen.add(interfaces[i].name);
      unique.unshift(interfaces[i]);
    }
  }
  
  return unique.map(i => i.body).join('\n\n');
}

// === UI Functions ===

function doConvert() {
  const val = inputEditor.getValue().trim();
  if (!val) return showToast('\u2717 Please enter JSON', 'err');
  
  try {
    const result = jsonToTypeScript(val);
    outputEditor.setValue(result);
    showToast('\u2713 TypeScript generated!', 'ok');
  } catch (e) {
    showToast('\u2717 Invalid JSON: ' + e.message, 'err');
  }
}

function doCopy() {
  const text = outputEditor.getValue();
  if (!text.trim()) return showToast('\u2717 Nothing to copy — generate first', 'err');
  navigator.clipboard.writeText(text).then(() => showToast('\u2713 Copied!', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err'));
}

function doDownload() {
  const text = outputEditor.getValue();
  if (!text.trim()) return showToast('\u2717 Nothing to download', 'err');
  Utils.download(text, 'types.ts', 'text/typescript');
  showToast('\u2713 Download started', 'ok');
}

function doClear() {
  inputEditor.setValue('');
  outputEditor.setValue('');
}

function loadSample() {
  inputEditor.setValue(SAMPLE);
  showToast('\u2713 Sample loaded — click Generate', 'ok');
}

document.addEventListener('DOMContentLoaded', () => {
  inputEditor = Utils.createEditor(document.getElementById('input'), {
    placeholder: 'Paste JSON here...', ariaLabel: 'JSON input for TypeScript generation'
  });
  outputEditor = Utils.createEditor(document.getElementById('output'), {
    readOnly: true, ariaLabel: 'Generated TypeScript output'
  });

  Utils.setupDropZone(document.getElementById('dropZone'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) return showToast('\u2717 ' + check.msg, 'err');
    inputEditor.setValue(await Utils.readFile(file));
    showToast('\u2713 File loaded', 'ok');
  });
});

window.doConvert = doConvert;
window.doCopy = doCopy;
window.doDownload = doDownload;
window.doClear = doClear;
window.loadSample = loadSample;

})();
