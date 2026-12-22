/* Bulk JSON Converter — wrapped in IIFE */
;(function() {
'use strict';

let uploadedFiles = [];
let convertedResults = [];
let zipBlob = null;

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
  setTimeout(() => toast.remove(), 4000);
}

// === File Upload Handling ===

function handleFiles(fileList) {
  for (const file of fileList) {
    if (file.size > 10 * 1024 * 1024) {
      showToast(`\u2717 "${file.name}" exceeds 10MB limit — skipped`, 'err');
      continue;
    }
    // Avoid duplicates
    if (uploadedFiles.some(f => f.name === file.name && f.size === file.size)) continue;
    uploadedFiles.push(file);
  }
  renderFileList();
  updateConvertButton();
}

function renderFileList() {
  const section = document.getElementById('fileListSection');
  const list = document.getElementById('fileList');
  const count = document.getElementById('fileCount');

  if (uploadedFiles.length === 0) {
    section.style.display = 'none';
    return;
  }

  section.style.display = 'block';
  count.textContent = uploadedFiles.length;

  list.innerHTML = uploadedFiles.map((f, i) => `
    <div class="file-item">
      <span class="file-name">\ud83d\udcc4 ${f.name}</span>
      <span class="file-size">${formatSize(f.size)}</span>
      <span class="file-status" id="status-${i}"></span>
      <span class="file-remove" onclick="removeFile(${i})" title="Remove">\u2715</span>
    </div>
  `).join('');
}

function removeFile(index) {
  uploadedFiles.splice(index, 1);
  renderFileList();
  updateConvertButton();
}

function clearFiles() {
  uploadedFiles = [];
  convertedResults = [];
  zipBlob = null;
  renderFileList();
  updateConvertButton();
  document.getElementById('resultSummary').style.display = 'none';
  document.getElementById('downloadBtn').style.display = 'none';
  document.getElementById('progressBar').style.display = 'none';
}

function updateConvertButton() {
  document.getElementById('convertBtn').disabled = uploadedFiles.length === 0;
}

function formatSize(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

// === Conversion Logic ===

function getSelectedFormat() {
  return document.querySelector('input[name="format"]:checked').value;
}

function getExtension(format) {
  const map = { formatted: '.json', minified: '.json', csv: '.csv', yaml: '.yaml', xml: '.xml', typescript: '.ts' };
  return map[format] || '.txt';
}

function convertContent(jsonStr, format, filename) {
  const data = JSON.parse(jsonStr);

  switch (format) {
    case 'formatted':
      return JSON.stringify(data, null, 2);

    case 'minified':
      return JSON.stringify(data);

    case 'csv':
      if (!Array.isArray(data)) throw new Error('CSV requires a JSON array');
      const flat = Utils.flattenArray(data);
      return Utils.arrayToCsv(flat);

    case 'yaml':
      return Utils.jsonToYaml(data);

    case 'xml': {
      let rootName = 'root', content = data;
      if (typeof data === 'object' && !Array.isArray(data)) {
        const keys = Object.keys(data);
        if (keys.length === 1) { rootName = keys[0]; content = data[keys[0]]; }
      }
      return '<?xml version="1.0" encoding="UTF-8"?>\n' + Utils.jsonToXml(content, rootName);
    }

    case 'typescript':
      return jsonToTypeScriptBulk(data, filename);

    default:
      return JSON.stringify(data, null, 2);
  }
}

// Simple TypeScript generator for bulk mode
function jsonToTypeScriptBulk(data, filename) {
  const name = filename.replace(/\.json$/i, '').replace(/[^a-zA-Z0-9]/g, '_');
  const interfaceName = name.charAt(0).toUpperCase() + name.slice(1);

  function inferType(val, key) {
    if (val === null) return 'any';
    if (typeof val === 'string') return 'string';
    if (typeof val === 'number') return 'number';
    if (typeof val === 'boolean') return 'boolean';
    if (Array.isArray(val)) {
      if (val.length === 0) return 'any[]';
      return inferType(val[0], key) + '[]';
    }
    if (typeof val === 'object') return genInterface(val, key);
    return 'any';
  }

  const interfaces = [];

  function genInterface(obj, name) {
    const iName = name.charAt(0).toUpperCase() + name.slice(1);
    const fields = Object.entries(obj).map(([k, v]) => {
      const type = inferType(v, k);
      return `  ${k}: ${type};`;
    });
    interfaces.push(`interface ${iName} {\n${fields.join('\n')}\n}`);
    return iName;
  }

  if (Array.isArray(data) && data.length > 0 && typeof data[0] === 'object') {
    genInterface(data[0], interfaceName + 'Item');
    return interfaces.join('\n\n') + `\n\ntype ${interfaceName} = ${interfaceName}Item[];`;
  } else if (typeof data === 'object' && data !== null) {
    genInterface(data, interfaceName);
    return interfaces.join('\n\n');
  }
  return `type ${interfaceName} = ${typeof data};`;
}

// === Main Conversion Process ===

async function startConversion() {
  if (uploadedFiles.length === 0) return;

  const format = getSelectedFormat();
  const ext = getExtension(format);
  convertedResults = [];
  zipBlob = null;

  const progressBar = document.getElementById('progressBar');
  const progressFill = document.getElementById('progressFill');
  progressBar.style.display = 'block';
  progressFill.style.width = '0%';

  document.getElementById('convertBtn').disabled = true;
  document.getElementById('resultSummary').style.display = 'none';
  document.getElementById('downloadBtn').style.display = 'none';

  let successCount = 0;
  let errorCount = 0;

  for (let i = 0; i < uploadedFiles.length; i++) {
    const file = uploadedFiles[i];
    const statusEl = document.getElementById(`status-${i}`);

    try {
      const text = await readFileAsText(file);
      const converted = convertContent(text, format, file.name);
      const outName = file.name.replace(/\.json$/i, '') + ext;
      convertedResults.push({ name: outName, content: converted });
      if (statusEl) statusEl.innerHTML = '<span style="color:var(--success)">\u2713</span>';
      successCount++;
    } catch (e) {
      if (statusEl) statusEl.innerHTML = `<span style="color:var(--danger)" title="${e.message}">\u2717</span>`;
      errorCount++;
    }

    progressFill.style.width = `${((i + 1) / uploadedFiles.length) * 100}%`;
  }

  // Generate ZIP
  if (convertedResults.length > 0) {
    const zip = new JSZip();
    convertedResults.forEach(r => zip.file(r.name, r.content));
    zipBlob = await zip.generateAsync({ type: 'blob' });
    document.getElementById('downloadBtn').style.display = 'inline-flex';
  }

  // Show summary
  const summary = document.getElementById('resultSummary');
  const details = document.getElementById('resultDetails');
  summary.style.display = 'block';
  details.textContent = `${successCount} file(s) converted successfully` + (errorCount > 0 ? `, ${errorCount} failed` : '') + ` → Format: ${format.toUpperCase()}`;

  document.getElementById('convertBtn').disabled = false;
  showToast(`\u2713 Done! ${successCount} converted, ${errorCount} failed`, successCount > 0 ? 'ok' : 'err');
}

function downloadZip() {
  if (!zipBlob) return showToast('\u2717 No files to download', 'err');
  const format = getSelectedFormat();
  const a = document.createElement('a');
  a.href = URL.createObjectURL(zipBlob);
  a.download = `json-suite-bulk-${format}.zip`;
  a.click();
  URL.revokeObjectURL(a.href);
  showToast('\u2713 ZIP download started', 'ok');
}

function readFileAsText(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(reader.result);
    reader.onerror = () => reject(new Error('Failed to read file'));
    reader.readAsText(file);
  });
}

// === Drop Zone Setup ===

document.addEventListener('DOMContentLoaded', () => {
  const dropZone = document.getElementById('dropZone');
  const fileInput = dropZone.querySelector('input[type=file]');

  ['dragenter', 'dragover'].forEach(e => dropZone.addEventListener(e, ev => {
    ev.preventDefault(); dropZone.classList.add('dragover');
  }));
  ['dragleave', 'drop'].forEach(e => dropZone.addEventListener(e, ev => {
    ev.preventDefault(); dropZone.classList.remove('dragover');
  }));

  dropZone.addEventListener('drop', ev => {
    const files = ev.dataTransfer.files;
    if (files.length) handleFiles(files);
  });

  dropZone.addEventListener('click', () => fileInput.click());
  fileInput.addEventListener('change', (e) => {
    if (e.target.files.length) handleFiles(e.target.files);
    e.target.value = ''; // Allow re-selecting same files
  });
});

// Expose to HTML
window.startConversion = startConversion;
window.downloadZip = downloadZip;
window.removeFile = removeFile;
window.clearFiles = clearFiles;

})();
