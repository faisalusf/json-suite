/* JSON Search Tool */
;(function() {
'use strict';

const SAMPLE_JSON = `{
  "company": {
    "name": "TechCorp",
    "founded": 2015,
    "active": true,
    "headquarters": {
      "city": "San Francisco",
      "country": "USA",
      "address": "123 Tech Street"
    }
  },
  "employees": [
    {
      "id": 1,
      "name": "Alice Johnson",
      "email": "alice@techcorp.com",
      "department": "Engineering",
      "skills": ["JavaScript", "Python", "React"]
    },
    {
      "id": 2,
      "name": "Bob Smith",
      "email": "bob@techcorp.com",
      "department": "Marketing",
      "skills": ["SEO", "Content", "Analytics"]
    },
    {
      "id": 3,
      "name": "Charlie Brown",
      "email": "charlie@techcorp.com",
      "department": "Engineering",
      "skills": ["Go", "Kubernetes", "AWS"]
    }
  ],
  "products": [
    { "name": "ProductX", "price": 99.99, "active": true },
    { "name": "ProductY", "price": 149.99, "active": false }
  ]
}`;

const statusEl = () => document.getElementById('status');
let parsedData = null;

// Search through JSON recursively
function searchJson(obj, query, options = {}) {
  const { searchKeys = true, searchValues = true, caseSensitive = false, regex = false } = options;
  const results = [];
  
  let matcher;
  if (regex) {
    try {
      matcher = new RegExp(query, caseSensitive ? '' : 'i');
    } catch (e) {
      return { error: 'Invalid regex: ' + e.message };
    }
  } else {
    const q = caseSensitive ? query : query.toLowerCase();
    matcher = {
      test: (str) => {
        const s = caseSensitive ? String(str) : String(str).toLowerCase();
        return s.includes(q);
      }
    };
  }
  
  function traverse(value, path) {
    if (value === null || value === undefined) {
      if (searchValues && matcher.test('null')) {
        results.push({ path, key: null, value: value, type: 'null', matchIn: 'value' });
      }
      return;
    }
    
    if (Array.isArray(value)) {
      value.forEach((item, index) => {
        traverse(item, `${path}[${index}]`);
      });
    } else if (typeof value === 'object') {
      for (const [key, val] of Object.entries(value)) {
        const newPath = path ? `${path}.${key}` : key;
        
        // Check key
        if (searchKeys && matcher.test(key)) {
          results.push({ path: newPath, key, value: val, type: getType(val), matchIn: 'key' });
        }
        
        // Check primitive values
        if (searchValues && typeof val !== 'object') {
          if (matcher.test(String(val))) {
            // Avoid duplicate if key already matched
            const exists = results.find(r => r.path === newPath && r.matchIn === 'key');
            if (!exists) {
              results.push({ path: newPath, key, value: val, type: getType(val), matchIn: 'value' });
            } else {
              exists.matchIn = 'both';
            }
          }
        }
        
        traverse(val, newPath);
      }
    } else {
      // Primitive at root
      if (searchValues && matcher.test(String(value))) {
        results.push({ path, key: null, value, type: getType(value), matchIn: 'value' });
      }
    }
  }
  
  traverse(obj, '$');
  return { results };
}

function getType(value) {
  if (value === null) return 'null';
  if (Array.isArray(value)) return 'array';
  return typeof value;
}

function highlightMatch(text, query, caseSensitive, isRegex) {
  const str = String(text);
  if (!query) return escapeHtml(str);
  
  try {
    const regex = isRegex 
      ? new RegExp(`(${query})`, caseSensitive ? 'g' : 'gi')
      : new RegExp(`(${escapeRegex(query)})`, caseSensitive ? 'g' : 'gi');
    
    return escapeHtml(str).replace(regex, '<span class="highlight">$1</span>');
  } catch (e) {
    return escapeHtml(str);
  }
}

function escapeHtml(str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function escapeRegex(str) {
  return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function formatValue(value) {
  if (value === null) return 'null';
  if (typeof value === 'string') return `"${value}"`;
  if (typeof value === 'object') {
    const preview = JSON.stringify(value);
    return preview.length > 100 ? preview.slice(0, 100) + '...' : preview;
  }
  return String(value);
}

window.doSearch = function() {
  const input = document.getElementById('input').value.trim();
  const query = document.getElementById('searchInput').value.trim();
  const resultsPanel = document.getElementById('resultsPanel');
  const resultsList = document.getElementById('resultsList');
  const matchCount = document.getElementById('matchCount');
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter some JSON first', 'warn');
    resultsPanel.style.display = 'none';
    return;
  }
  
  if (!query) {
    Utils.showStatus(statusEl(), '⚠ Please enter a search term', 'warn');
    resultsPanel.style.display = 'none';
    return;
  }
  
  // Parse JSON if not already parsed or if input changed
  const { data, error } = Utils.parseJSON(input);
  if (error) {
    Utils.showStatus(statusEl(), '✗ Invalid JSON: ' + error, 'err');
    resultsPanel.style.display = 'none';
    return;
  }
  parsedData = data;
  
  const options = {
    searchKeys: document.getElementById('searchKeys').checked,
    searchValues: document.getElementById('searchValues').checked,
    caseSensitive: document.getElementById('caseSensitive').checked,
    regex: document.getElementById('regexMode').checked
  };
  
  const searchResult = searchJson(parsedData, query, options);
  
  if (searchResult.error) {
    Utils.showStatus(statusEl(), '✗ ' + searchResult.error, 'err');
    resultsPanel.style.display = 'none';
    return;
  }
  
  const results = searchResult.results;
  
  if (results.length === 0) {
    matchCount.textContent = 'No matches found';
    resultsList.innerHTML = '<div class="no-results">No matches found for "' + escapeHtml(query) + '"</div>';
  } else {
    matchCount.textContent = `${results.length} match${results.length === 1 ? '' : 'es'} found`;
    
    resultsList.innerHTML = results.map((r, i) => {
      const valueDisplay = highlightMatch(formatValue(r.value), query, options.caseSensitive, options.regex);
      const pathDisplay = highlightMatch(r.path, query, options.caseSensitive, options.regex);
      
      return `
        <div class="result-item" onclick="copyPath('${escapeHtml(r.path)}')" title="Click to copy path">
          <div class="result-path">${pathDisplay}</div>
          <span class="result-type">${r.type}</span>
          <span class="result-value">${valueDisplay}</span>
        </div>
      `;
    }).join('');
  }
  
  resultsPanel.style.display = 'block';
  Utils.showStatus(statusEl(), `✓ Found ${results.length} match${results.length === 1 ? '' : 'es'}`, 'ok');
};

window.copyPath = function(path) {
  navigator.clipboard.writeText(path).then(() => {
    Utils.showStatus(statusEl(), '✓ Copied: ' + path, 'ok');
  });
};

window.doClear = function() {
  document.getElementById('input').value = '';
  document.getElementById('searchInput').value = '';
  document.getElementById('resultsPanel').style.display = 'none';
  parsedData = null;
  Utils.clearStatus(statusEl());
  updateMeta();
};

window.loadSample = function() {
  document.getElementById('input').value = SAMPLE_JSON;
  document.getElementById('searchInput').value = 'Engineering';
  Utils.showStatus(statusEl(), '✓ Sample loaded — try searching!', 'ok');
  updateMeta();
  doSearch();
};

window.expandAll = function() {
  // For future tree view expansion
  Utils.showStatus(statusEl(), '✓ All expanded', 'ok');
};

window.collapseAll = function() {
  // For future tree view collapse  
  Utils.showStatus(statusEl(), '✓ All collapsed', 'ok');
};

function updateMeta() {
  const input = document.getElementById('input').value;
  document.getElementById('inputMeta').textContent = input ? Utils.formatBytes(input.length) : '';
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('searchInput');
  
  // Search on Enter
  searchInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      doSearch();
    }
  });
  
  // Real-time search (debounced)
  let debounceTimer;
  searchInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      if (searchInput.value.trim() && document.getElementById('input').value.trim()) {
        doSearch();
      }
    }, 300);
  });
  
  document.getElementById('input').addEventListener('input', updateMeta);
  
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
});

})();
