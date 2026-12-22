/* JSON Escape/Unescape Tool */
;(function() {
'use strict';

const SAMPLE_JSON = `{
  "message": "Hello, World!",
  "path": "C:\\Users\\Admin\\Documents",
  "quote": "She said \\"Hello\\"",
  "newlines": "Line1\\nLine2\\nLine3",
  "unicode": "Emoji: 🎉 Symbol: ™"
}`;

const SAMPLE_ESCAPED = `"{\\n  \\"message\\": \\"Hello, World!\\",\\n  \\"path\\": \\"C:\\\\Users\\\\Admin\\\\Documents\\",\\n  \\"quote\\": \\"She said \\\\\\"\\"Hello\\\\\\"\\"\\",\\n  \\"newlines\\": \\"Line1\\\\nLine2\\\\nLine3\\",\\n  \\"unicode\\": \\"Emoji: 🎉 Symbol: ™\\"\\n}"`;

const statusEl = () => document.getElementById('status');

// Escape JSON for embedding in strings
function escapeJson(input) {
  // First, validate it's valid JSON (or convert to string if not)
  let jsonStr;
  try {
    const parsed = JSON.parse(input);
    jsonStr = JSON.stringify(parsed, null, 2);
  } catch (e) {
    // Not valid JSON, treat as raw string
    jsonStr = input;
  }
  
  // Now escape it as a string literal
  return JSON.stringify(jsonStr);
}

// Unescape a stringified JSON
function unescapeJson(input) {
  let str = input.trim();
  
  // If wrapped in quotes, try to parse as JSON string
  if ((str.startsWith('"') && str.endsWith('"')) || 
      (str.startsWith("'") && str.endsWith("'"))) {
    try {
      const unescaped = JSON.parse(str);
      // Try to parse the unescaped result as JSON and format it
      try {
        const parsed = JSON.parse(unescaped);
        return JSON.stringify(parsed, null, 2);
      } catch (e) {
        return unescaped;
      }
    } catch (e) {
      // If JSON.parse fails, manually unescape
    }
  }
  
  // Manual unescape for edge cases
  str = str
    .replace(/^["']|["']$/g, '') // Remove outer quotes
    .replace(/\\"/g, '"')
    .replace(/\\'/g, "'")
    .replace(/\\\\/g, '\\')
    .replace(/\\n/g, '\n')
    .replace(/\\r/g, '\r')
    .replace(/\\t/g, '\t')
    .replace(/\\b/g, '\b')
    .replace(/\\f/g, '\f');
  
  // Try to parse and format as JSON
  try {
    const parsed = JSON.parse(str);
    return JSON.stringify(parsed, null, 2);
  } catch (e) {
    return str;
  }
}

// Stringify with custom handling
function stringifyJson(input) {
  const { data, error } = Utils.parseJSON(input.trim());
  if (error) {
    return { error };
  }
  
  const mode = document.getElementById('stringifyMode').value;
  let result;
  
  switch (mode) {
    case 'compact':
      result = JSON.stringify(JSON.stringify(data));
      break;
    case 'pretty':
      result = JSON.stringify(JSON.stringify(data, null, 2));
      break;
    case 'singleline':
      result = '"' + JSON.stringify(data).replace(/\\/g, '\\\\').replace(/"/g, '\\"') + '"';
      break;
    default:
      result = JSON.stringify(JSON.stringify(data));
  }
  
  return { result };
}

window.doEscape = function() {
  const input = document.getElementById('input').value.trim();
  const output = document.getElementById('output');
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter some text or JSON', 'warn');
    return;
  }
  
  try {
    const escaped = escapeJson(input);
    output.value = escaped;
    Utils.showStatus(statusEl(), '✓ JSON escaped successfully', 'ok');
  } catch (e) {
    Utils.showStatus(statusEl(), '✗ Error: ' + e.message, 'err');
  }
  
  updateMeta();
};

window.doUnescape = function() {
  const input = document.getElementById('input').value.trim();
  const output = document.getElementById('output');
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter escaped text', 'warn');
    return;
  }
  
  try {
    const unescaped = unescapeJson(input);
    output.value = unescaped;
    Utils.showStatus(statusEl(), '✓ JSON unescaped successfully', 'ok');
  } catch (e) {
    Utils.showStatus(statusEl(), '✗ Error: ' + e.message, 'err');
  }
  
  updateMeta();
};

window.doStringify = function() {
  const input = document.getElementById('input').value.trim();
  const output = document.getElementById('output');
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter valid JSON', 'warn');
    return;
  }
  
  const { result, error } = stringifyJson(input);
  
  if (error) {
    Utils.showStatus(statusEl(), '✗ ' + error, 'err');
    return;
  }
  
  output.value = result;
  Utils.showStatus(statusEl(), '✓ JSON stringified successfully', 'ok');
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
  Utils.downloadFile(output, 'escaped.txt', 'text/plain');
  Utils.showStatus(statusEl(), '✓ Downloaded escaped.txt', 'ok');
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
  Utils.showStatus(statusEl(), '✓ Sample loaded — try Escape or Stringify', 'ok');
  updateMeta();
};

window.loadEscapedSample = function() {
  document.getElementById('input').value = SAMPLE_ESCAPED;
  document.getElementById('output').value = '';
  Utils.showStatus(statusEl(), '✓ Escaped sample loaded — try Unescape', 'ok');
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
