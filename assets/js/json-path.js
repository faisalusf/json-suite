/* JSON Path Query Tool — wrapped in IIFE */
;(function() {
'use strict';

let inputEditor, outputEditor;

const SAMPLE = `{
  "store": {
    "name": "Tech Books",
    "books": [
      { "title": "JavaScript Guide", "author": "John", "price": 29.99, "tags": ["js", "web"] },
      { "title": "Python Basics", "author": "Jane", "price": 24.99, "tags": ["python", "beginner"] },
      { "title": "Go in Action", "author": "Bob", "price": 34.99, "tags": ["go", "backend"] }
    ],
    "location": {
      "city": "New York",
      "country": "US",
      "coordinates": { "lat": 40.7128, "lng": -74.006 }
    }
  },
  "metadata": { "version": "1.0", "generated": "2025-01-15" }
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

// === Simple JSONPath Implementation ===

function queryJsonPath(data, path) {
  if (!path || path === '$') return [data];

  // Remove leading $. or $
  let expr = path.startsWith('$.') ? path.slice(2) : path.startsWith('$') ? path.slice(1) : path;
  if (expr.startsWith('.')) expr = expr.slice(1);

  // Handle recursive descent (..)
  if (expr.startsWith('.')) {
    const key = expr.slice(1).split(/[.\[]/)[0];
    return recursiveSearch(data, key);
  }

  // Parse path segments
  const segments = parsePath(expr);
  return resolve(data, segments);
}

function parsePath(expr) {
  const segments = [];
  let i = 0;
  while (i < expr.length) {
    if (expr[i] === '[') {
      const end = expr.indexOf(']', i);
      if (end === -1) break;
      const inner = expr.slice(i + 1, end);
      if (inner === '*') segments.push({ type: 'wildcard' });
      else if (/^\d+$/.test(inner)) segments.push({ type: 'index', value: parseInt(inner) });
      else segments.push({ type: 'key', value: inner.replace(/['"]/g, '') });
      i = end + 1;
      if (expr[i] === '.') i++;
    } else if (expr.slice(i, i + 2) === '..') {
      i += 2;
      const match = expr.slice(i).match(/^([a-zA-Z_$][\w$]*)/);
      if (match) {
        segments.push({ type: 'recursive', value: match[1] });
        i += match[1].length;
      }
    } else {
      const match = expr.slice(i).match(/^([a-zA-Z_$][\w$]*)/);
      if (match) {
        segments.push({ type: 'key', value: match[1] });
        i += match[1].length;
        if (expr[i] === '.') i++;
      } else {
        i++;
      }
    }
  }
  return segments;
}

function resolve(data, segments) {
  let current = [data];

  for (const seg of segments) {
    const next = [];
    for (const item of current) {
      if (seg.type === 'key') {
        if (item && typeof item === 'object' && seg.value in item) {
          next.push(item[seg.value]);
        }
      } else if (seg.type === 'index') {
        if (Array.isArray(item) && seg.value < item.length) {
          next.push(item[seg.value]);
        }
      } else if (seg.type === 'wildcard') {
        if (Array.isArray(item)) {
          next.push(...item);
        } else if (item && typeof item === 'object') {
          next.push(...Object.values(item));
        }
      } else if (seg.type === 'recursive') {
        next.push(...recursiveSearch(item, seg.value));
      }
    }
    current = next;
  }

  return current;
}

function recursiveSearch(obj, key) {
  const results = [];
  if (!obj || typeof obj !== 'object') return results;

  if (key in obj) results.push(obj[key]);

  for (const val of Object.values(obj)) {
    if (val && typeof val === 'object') {
      results.push(...recursiveSearch(val, key));
    }
  }
  return results;
}

// === UI Functions ===

function doQuery() {
  const jsonStr = inputEditor.getValue().trim();
  const path = document.getElementById('pathInput').value.trim();

  if (!jsonStr) return showToast('\u2717 Please enter JSON', 'err');
  if (!path) return showToast('\u2717 Please enter a path expression', 'err');

  try {
    const data = JSON.parse(jsonStr);
    const results = queryJsonPath(data, path);

    if (results.length === 0) {
      outputEditor.setValue('// No results found for: ' + path);
      showToast('\u26a0 No matches found', 'err');
    } else if (results.length === 1) {
      outputEditor.setValue(JSON.stringify(results[0], null, 2));
      showToast('\u2713 1 result found', 'ok');
    } else {
      outputEditor.setValue(JSON.stringify(results, null, 2));
      showToast(`\u2713 ${results.length} results found`, 'ok');
    }
  } catch (e) {
    showToast('\u2717 ' + e.message, 'err');
  }
}

function doCopy() {
  const text = outputEditor.getValue();
  if (!text.trim()) return showToast('\u2717 Nothing to copy', 'err');
  navigator.clipboard.writeText(text).then(() => showToast('\u2713 Copied!', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err'));
}

function doClear() {
  inputEditor.setValue('');
  outputEditor.setValue('');
  document.getElementById('pathInput').value = '';
}

function loadSample() {
  inputEditor.setValue(SAMPLE);
  document.getElementById('pathInput').value = '$.store.books[*].title';
  showToast('\u2713 Sample loaded — click Query', 'ok');
}

document.addEventListener('DOMContentLoaded', () => {
  inputEditor = Utils.createEditor(document.getElementById('input'), {
    placeholder: 'Paste JSON here...', ariaLabel: 'JSON input for path query'
  });
  outputEditor = Utils.createEditor(document.getElementById('output'), {
    readOnly: true, ariaLabel: 'Query result output'
  });

  // Enter key in path input triggers query
  document.getElementById('pathInput').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') doQuery();
  });
});

window.doQuery = doQuery;
window.doCopy = doCopy;
window.doClear = doClear;
window.loadSample = loadSample;

})();
