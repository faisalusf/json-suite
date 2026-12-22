/* JSON Sorter Tool */
;(function() {
'use strict';

const SAMPLE_JSON = `{
  "zebra": "animal",
  "apple": "fruit",
  "banana": {
    "yellow": true,
    "color": "yellow",
    "vitamins": ["B6", "C", "A"]
  },
  "Config": {
    "timeout": 30,
    "API_KEY": "secret",
    "debug": false
  },
  "users": [
    { "name": "Zoe", "age": 25 },
    { "name": "Alice", "age": 30 }
  ]
}`;

const statusEl = () => document.getElementById('status');

// Sort object keys
function sortObjectKeys(obj, order = 'asc', options = {}) {
  const { recursive = true, sortArrays = false, caseInsensitive = true } = options;

  if (obj === null || typeof obj !== 'object') {
    return obj;
  }

  if (Array.isArray(obj)) {
    let result = obj.map(item => recursive ? sortObjectKeys(item, order, options) : item);
    
    if (sortArrays && result.length > 0) {
      result = result.sort((a, b) => {
        // If objects, sort by first key's value
        if (typeof a === 'object' && a !== null && typeof b === 'object' && b !== null) {
          const keysA = Object.keys(a);
          const keysB = Object.keys(b);
          if (keysA.length > 0 && keysB.length > 0) {
            const valA = String(a[keysA[0]] ?? '');
            const valB = String(b[keysB[0]] ?? '');
            const cmp = caseInsensitive 
              ? valA.toLowerCase().localeCompare(valB.toLowerCase())
              : valA.localeCompare(valB);
            return order === 'asc' ? cmp : -cmp;
          }
        }
        // Primitives
        const strA = String(a ?? '');
        const strB = String(b ?? '');
        const cmp = caseInsensitive 
          ? strA.toLowerCase().localeCompare(strB.toLowerCase())
          : strA.localeCompare(strB);
        return order === 'asc' ? cmp : -cmp;
      });
    }
    
    return result;
  }

  // Sort object keys
  const keys = Object.keys(obj).sort((a, b) => {
    const cmp = caseInsensitive 
      ? a.toLowerCase().localeCompare(b.toLowerCase())
      : a.localeCompare(b);
    return order === 'asc' ? cmp : -cmp;
  });

  const sorted = {};
  for (const key of keys) {
    sorted[key] = recursive ? sortObjectKeys(obj[key], order, options) : obj[key];
  }
  
  return sorted;
}

function getOptions() {
  return {
    recursive: document.getElementById('recursiveSort').checked,
    sortArrays: document.getElementById('sortArrays').checked,
    caseInsensitive: document.getElementById('caseInsensitive').checked
  };
}

function doSort(order) {
  const input = document.getElementById('input').value.trim();
  const output = document.getElementById('output');
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter some JSON', 'warn');
    return;
  }

  const { data, error } = Utils.parseJSON(input);
  if (error) {
    Utils.showStatus(statusEl(), '✗ ' + error, 'err');
    return;
  }

  const options = getOptions();
  const sorted = sortObjectKeys(data, order, options);
  const result = JSON.stringify(sorted, null, 2);
  
  output.value = result;
  
  const direction = order === 'asc' ? 'A → Z' : 'Z → A';
  Utils.showStatus(statusEl(), `✓ Sorted ${direction} successfully`, 'ok');
  updateMeta();
}

window.sortAsc = () => doSort('asc');
window.sortDesc = () => doSort('desc');

window.doCopy = function() {
  const output = document.getElementById('output').value;
  if (!output) {
    Utils.showStatus(statusEl(), '⚠ Nothing to copy', 'warn');
    return;
  }
  navigator.clipboard.writeText(output).then(() => {
    Utils.showStatus(statusEl(), '✓ Copied to clipboard', 'ok');
  });
};

window.doDownload = function() {
  const output = document.getElementById('output').value;
  if (!output) {
    Utils.showStatus(statusEl(), '⚠ Nothing to download', 'warn');
    return;
  }
  Utils.downloadFile(output, 'sorted.json', 'application/json');
  Utils.showStatus(statusEl(), '✓ Downloaded sorted.json', 'ok');
};

window.doClear = function() {
  document.getElementById('input').value = '';
  document.getElementById('output').value = '';
  Utils.clearStatus(statusEl());
  updateMeta();
};

window.loadSample = function() {
  document.getElementById('input').value = SAMPLE_JSON;
  document.getElementById('output').value = '';
  Utils.showStatus(statusEl(), '✓ Sample loaded — click Sort to organize keys', 'ok');
  updateMeta();
};

function updateMeta() {
  const input = document.getElementById('input').value;
  const output = document.getElementById('output').value;
  
  document.getElementById('inputMeta').textContent = input ? Utils.formatBytes(input.length) : '';
  document.getElementById('outputMeta').textContent = output ? Utils.formatBytes(output.length) : '';
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
  Utils.setupDropZone(document.getElementById('dropZone'), async (file) => {
    const check = Utils.validateFileSize(file);
    if (!check.ok) {
      Utils.showStatus(statusEl(), '✗ ' + check.msg, 'err');
      return;
    }
    const text = await Utils.readFile(file);
    document.getElementById('input').value = text;
    Utils.showStatus(statusEl(), '✓ File loaded: ' + file.name, 'ok');
    updateMeta();
  });

  document.getElementById('input').addEventListener('input', updateMeta);
});

})();
