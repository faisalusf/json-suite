/* JSON Flatten/Unflatten Tool */
;(function() {
'use strict';

const SAMPLE_NESTED = `{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "profile": {
      "bio": "Software developer",
      "avatar": "https://example.com/avatar.png",
      "settings": {
        "theme": "dark",
        "notifications": true
      }
    },
    "roles": ["admin", "editor"],
    "projects": [
      { "name": "Project A", "status": "active" },
      { "name": "Project B", "status": "completed" }
    ]
  },
  "metadata": {
    "createdAt": "2024-01-15",
    "version": "1.0"
  }
}`;

const SAMPLE_FLAT = `{
  "user.id": 1,
  "user.name": "John Doe",
  "user.email": "john@example.com",
  "user.profile.bio": "Software developer",
  "user.profile.avatar": "https://example.com/avatar.png",
  "user.profile.settings.theme": "dark",
  "user.profile.settings.notifications": true,
  "user.roles[0]": "admin",
  "user.roles[1]": "editor",
  "user.projects[0].name": "Project A",
  "user.projects[0].status": "active",
  "user.projects[1].name": "Project B",
  "user.projects[1].status": "completed",
  "metadata.createdAt": "2024-01-15",
  "metadata.version": "1.0"
}`;

const statusEl = () => document.getElementById('status');

// Flatten nested JSON
function flatten(obj, options = {}) {
  const { delimiter = '.', flattenArrays = true, keepEmpty = false } = options;
  const result = {};
  
  function recurse(current, path) {
    // Handle null
    if (current === null) {
      result[path] = null;
      return;
    }
    
    // Handle arrays
    if (Array.isArray(current)) {
      if (flattenArrays) {
        if (current.length === 0 && keepEmpty) {
          result[path] = [];
        } else {
          current.forEach((item, index) => {
            const newPath = path ? `${path}[${index}]` : `[${index}]`;
            recurse(item, newPath);
          });
        }
      } else {
        result[path] = current;
      }
      return;
    }
    
    // Handle objects
    if (typeof current === 'object') {
      const keys = Object.keys(current);
      if (keys.length === 0 && keepEmpty) {
        result[path] = {};
      } else {
        keys.forEach(key => {
          const newPath = path ? `${path}${delimiter}${key}` : key;
          recurse(current[key], newPath);
        });
      }
      return;
    }
    
    // Primitive values
    result[path] = current;
  }
  
  recurse(obj, '');
  return result;
}

// Unflatten flat JSON back to nested
function unflatten(obj, options = {}) {
  const { delimiter = '.' } = options;
  const result = {};
  
  for (const flatKey of Object.keys(obj)) {
    const value = obj[flatKey];
    
    // Parse the path into segments
    const segments = [];
    let current = '';
    let inBracket = false;
    
    for (let i = 0; i < flatKey.length; i++) {
      const char = flatKey[i];
      
      if (char === '[' && !inBracket) {
        if (current) {
          segments.push({ key: current, isIndex: false });
          current = '';
        }
        inBracket = true;
      } else if (char === ']' && inBracket) {
        segments.push({ key: current, isIndex: true });
        current = '';
        inBracket = false;
      } else if (char === delimiter && !inBracket) {
        if (current) {
          segments.push({ key: current, isIndex: false });
          current = '';
        }
      } else {
        current += char;
      }
    }
    
    if (current) {
      segments.push({ key: current, isIndex: false });
    }
    
    // Build nested structure
    let target = result;
    for (let i = 0; i < segments.length; i++) {
      const segment = segments[i];
      const key = segment.isIndex ? parseInt(segment.key, 10) : segment.key;
      const isLast = i === segments.length - 1;
      
      if (isLast) {
        target[key] = value;
      } else {
        const nextSegment = segments[i + 1];
        const nextIsArray = nextSegment && nextSegment.isIndex;
        
        if (target[key] === undefined) {
          target[key] = nextIsArray ? [] : {};
        }
        target = target[key];
      }
    }
  }
  
  return result;
}

function getOptions() {
  return {
    delimiter: document.getElementById('delimiter').value,
    flattenArrays: document.getElementById('flattenArrays').checked,
    keepEmpty: document.getElementById('keepEmptyObjects').checked
  };
}

window.doFlatten = function() {
  const input = document.getElementById('input').value.trim();
  const output = document.getElementById('output');
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter some JSON', 'warn');
    return;
  }
  
  const { data, error } = Utils.parseJSON(input);
  if (error) {
    Utils.showStatus(statusEl(), '✗ Invalid JSON: ' + error, 'err');
    return;
  }
  
  const options = getOptions();
  const flattened = flatten(data, options);
  const result = JSON.stringify(flattened, null, 2);
  
  output.value = result;
  
  const keyCount = Object.keys(flattened).length;
  Utils.showStatus(statusEl(), `✓ Flattened to ${keyCount} keys`, 'ok');
  updateMeta();
};

window.doUnflatten = function() {
  const input = document.getElementById('input').value.trim();
  const output = document.getElementById('output');
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter flat JSON', 'warn');
    return;
  }
  
  const { data, error } = Utils.parseJSON(input);
  if (error) {
    Utils.showStatus(statusEl(), '✗ Invalid JSON: ' + error, 'err');
    return;
  }
  
  const options = getOptions();
  const nested = unflatten(data, options);
  const result = JSON.stringify(nested, null, 2);
  
  output.value = result;
  Utils.showStatus(statusEl(), '✓ Unflattened to nested structure', 'ok');
  updateMeta();
};

window.swapPanels = function() {
  const input = document.getElementById('input');
  const output = document.getElementById('output');
  const temp = input.value;
  input.value = output.value;
  output.value = temp;
  Utils.showStatus(statusEl(), '✓ Swapped input and output', 'ok');
  updateMeta();
};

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
  Utils.downloadFile(output, 'flattened.json', 'application/json');
  Utils.showStatus(statusEl(), '✓ Downloaded flattened.json', 'ok');
};

window.doClear = function() {
  document.getElementById('input').value = '';
  document.getElementById('output').value = '';
  Utils.clearStatus(statusEl());
  updateMeta();
};

window.loadSample = function() {
  document.getElementById('input').value = SAMPLE_NESTED;
  document.getElementById('output').value = '';
  Utils.showStatus(statusEl(), '✓ Nested sample loaded — click Flatten', 'ok');
  updateMeta();
};

window.loadFlatSample = function() {
  document.getElementById('input').value = SAMPLE_FLAT;
  document.getElementById('output').value = '';
  Utils.showStatus(statusEl(), '✓ Flat sample loaded — click Unflatten', 'ok');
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
