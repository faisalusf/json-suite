/* JSONC to JSON Converter */
;(function() {
'use strict';

const SAMPLE_JSONC = `{
  // This is a single-line comment
  "name": "my-project",
  "version": "1.0.0",
  
  /* 
   * Multi-line comment block
   * Describing the compiler options
   */
  "compilerOptions": {
    "target": "ES2020",
    "module": "commonjs",
    "strict": true, // Enable strict mode
    "esModuleInterop": true,
    "skipLibCheck": true,
    "outDir": "./dist",
  }, // Trailing comma here
  
  // Include patterns
  "include": [
    "src/**/*",
    "tests/**/*", // Also trailing comma
  ],
  
  "exclude": [
    "node_modules",
    "dist"
  ]
}`;

const statusEl = () => document.getElementById('status');

// Remove comments and trailing commas from JSONC/JSON5
function jsoncToJson(input) {
  let result = input;
  const changes = [];
  
  // Track if we're inside a string to avoid removing "comments" in strings
  let inString = false;
  let stringChar = null;
  let output = '';
  let i = 0;
  
  while (i < result.length) {
    const char = result[i];
    const nextChar = result[i + 1];
    const prevChar = result[i - 1];
    
    // Handle string state
    if ((char === '"' || char === "'") && prevChar !== '\\') {
      if (!inString) {
        inString = true;
        stringChar = char;
        // Convert single quotes to double quotes
        if (char === "'") {
          output += '"';
          i++;
          continue;
        }
      } else if (char === stringChar) {
        inString = false;
        stringChar = null;
        if (char === "'") {
          output += '"';
          i++;
          continue;
        }
      }
    }
    
    // If inside string, pass through (but escape internal quotes if needed)
    if (inString) {
      output += char;
      i++;
      continue;
    }
    
    // Single-line comment
    if (char === '/' && nextChar === '/') {
      changes.push('Removed single-line comment');
      // Skip until end of line
      while (i < result.length && result[i] !== '\n') {
        i++;
      }
      continue;
    }
    
    // Multi-line comment
    if (char === '/' && nextChar === '*') {
      changes.push('Removed multi-line comment');
      i += 2; // Skip /*
      while (i < result.length - 1) {
        if (result[i] === '*' && result[i + 1] === '/') {
          i += 2; // Skip */
          break;
        }
        i++;
      }
      continue;
    }
    
    output += char;
    i++;
  }
  
  result = output;
  
  // Remove trailing commas before } or ]
  const beforeTrailing = result;
  result = result.replace(/,(\s*[}\]])/g, '$1');
  if (result !== beforeTrailing) {
    changes.push('Removed trailing commas');
  }
  
  // Quote unquoted keys (JSON5 feature)
  const beforeQuoting = result;
  result = result.replace(/([{,]\s*)([a-zA-Z_$][a-zA-Z0-9_$]*)\s*:/g, '$1"$2":');
  if (result !== beforeQuoting) {
    changes.push('Quoted unquoted keys');
  }
  
  // Handle special JSON5 values
  result = result.replace(/:\s*undefined\b/g, ': null');
  result = result.replace(/:\s*NaN\b/g, ': null');
  result = result.replace(/:\s*Infinity\b/g, ': null');
  result = result.replace(/:\s*-Infinity\b/g, ': null');
  
  return { result, changes };
}

window.doConvert = function() {
  const input = document.getElementById('input').value;
  const output = document.getElementById('output');
  const formatOutput = document.getElementById('formatOutput').checked;
  
  if (!input.trim()) {
    Utils.showStatus(statusEl(), '⚠ Please enter some JSONC or JSON5', 'warn');
    return;
  }
  
  try {
    const { result, changes } = jsoncToJson(input);
    
    // Parse to validate
    const parsed = JSON.parse(result);
    
    // Format output
    const formatted = formatOutput 
      ? JSON.stringify(parsed, null, 2)
      : JSON.stringify(parsed);
    
    output.value = formatted;
    
    const changeList = [...new Set(changes)]; // Unique changes
    const msg = changeList.length > 0 
      ? `✓ Converted: ${changeList.join(', ')}`
      : '✓ Already valid JSON (no changes needed)';
    
    Utils.showStatus(statusEl(), msg, 'ok');
  } catch (e) {
    Utils.showStatus(statusEl(), '✗ Conversion failed: ' + e.message, 'err');
  }
  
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
  Utils.downloadFile(output, 'converted.json', 'application/json');
  Utils.showStatus(statusEl(), '✓ Downloaded converted.json', 'ok');
};

window.doClear = function() {
  document.getElementById('input').value = '';
  document.getElementById('output').value = '';
  Utils.clearStatus(statusEl());
  updateMeta();
};

window.loadSample = function() {
  document.getElementById('input').value = SAMPLE_JSONC;
  document.getElementById('output').value = '';
  Utils.showStatus(statusEl(), '✓ Sample loaded — click Convert', 'ok');
  updateMeta();
};

function updateMeta() {
  const input = document.getElementById('input').value;
  const output = document.getElementById('output').value;
  document.getElementById('inputMeta').textContent = input ? Utils.formatBytes(input.length) : '';
  document.getElementById('outputMeta').textContent = output ? Utils.formatBytes(output.length) : '';
}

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
