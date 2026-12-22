/* Base64 Encode/Decode — wrapped in IIFE */
;(function() {
'use strict';

let currentMode = 'encode';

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

function switchMode(mode) {
  currentMode = mode;
  document.querySelectorAll('.mode-tab').forEach((t, i) => {
    t.classList.toggle('active', (mode === 'encode' && i === 0) || (mode === 'decode' && i === 1));
  });
  document.getElementById('inputLabel').textContent = mode === 'encode' ? 'Input Text' : 'Input Base64';
  document.getElementById('outputLabel').textContent = mode === 'encode' ? 'Base64 Output' : 'Decoded Text';
  document.getElementById('b64Input').placeholder = mode === 'encode' ? 'Paste text to encode...' : 'Paste Base64 to decode...';
  document.getElementById('b64Output').placeholder = 'Result will appear here...';
}

function doConvert() {
  const input = document.getElementById('b64Input').value;
  if (!input.trim()) return showToast('\u2717 Please enter some text', 'err');

  try {
    let result;
    if (currentMode === 'encode') {
      result = btoa(unescape(encodeURIComponent(input)));
    } else {
      result = decodeURIComponent(escape(atob(input.trim())));
    }
    document.getElementById('b64Output').value = result;
    showToast(`\u2713 ${currentMode === 'encode' ? 'Encoded' : 'Decoded'} successfully!`, 'ok');
  } catch (e) {
    showToast(`\u2717 ${currentMode === 'encode' ? 'Encoding' : 'Decoding'} failed: Invalid input`, 'err');
  }
}

function doCopy() {
  const output = document.getElementById('b64Output').value;
  if (!output) return showToast('\u2717 Nothing to copy', 'err');
  navigator.clipboard.writeText(output).then(() => showToast('\u2713 Copied!', 'ok')).catch(() => showToast('\u2717 Copy failed', 'err'));
}

function doSwap() {
  const input = document.getElementById('b64Input');
  const output = document.getElementById('b64Output');
  const temp = output.value;
  input.value = temp;
  output.value = '';
  // Flip mode
  switchMode(currentMode === 'encode' ? 'decode' : 'encode');
  showToast('\u2713 Swapped — mode flipped', 'ok');
}

function doClear() {
  document.getElementById('b64Input').value = '';
  document.getElementById('b64Output').value = '';
}

window.switchMode = switchMode;
window.doConvert = doConvert;
window.doCopy = doCopy;
window.doSwap = doSwap;
window.doClear = doClear;

})();
