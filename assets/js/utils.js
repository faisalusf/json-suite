/* Shared utilities for all tools */
'use strict';

const Utils = {
  /* Show status message */
  showStatus(el, msg, type) {
    el.textContent = msg;
    el.className = 'status ' + type;
    el.setAttribute('role', 'status');
    el.setAttribute('aria-live', 'polite');
  },
  clearStatus(el) { el.className = 'status'; el.textContent = ''; },

  /* Copy text to clipboard */
  async copyToClipboard(text, statusEl) {
    try {
      await navigator.clipboard.writeText(text);
      if (statusEl) this.showStatus(statusEl, '✓ Copied to clipboard', 'ok');
    } catch { if (statusEl) this.showStatus(statusEl, '✗ Copy failed', 'err'); }
  },

  /* Download file */
  download(content, filename, mime = 'text/plain') {
    const blob = new Blob([content], { type: mime });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = filename;
    a.click();
    URL.revokeObjectURL(a.href);
  },

  /* Read file as text */
  readFile(file) {
    return new Promise((resolve, reject) => {
      const r = new FileReader();
      r.onload = () => resolve(r.result);
      r.onerror = () => reject(r.error);
      r.readAsText(file);
    });
  },

  /* Parse JSON safely */
  parseJSON(str) {
    try { return { data: JSON.parse(str), error: null }; }
    catch (e) { return { data: null, error: e.message }; }
  },

  /* CSV → Array of objects */
  csvToArray(csv, delimiter = ',') {
    const lines = csv.trim().split('\n');
    if (lines.length < 2) return [];
    const headers = this._parseCsvLine(lines[0], delimiter);
    return lines.slice(1).filter(l => l.trim()).map(line => {
      const vals = this._parseCsvLine(line, delimiter);
      const obj = {};
      headers.forEach((h, i) => obj[h] = vals[i] ?? '');
      return obj;
    });
  },

  /* Array of objects → CSV string */
  arrayToCsv(arr) {
    if (!Array.isArray(arr) || arr.length === 0) return '';
    const headers = Object.keys(arr[0]);
    const escape = v => {
      const s = String(v ?? '');
      return s.includes(',') || s.includes('"') || s.includes('\n')
        ? '"' + s.replace(/"/g, '""') + '"' : s;
    };
    const rows = [headers.map(escape).join(',')];
    arr.forEach(obj => rows.push(headers.map(h => escape(obj[h])).join(',')));
    return rows.join('\n');
  },

  /* Parse a single CSV line respecting quotes */
  _parseCsvLine(line, delim = ',') {
    const result = []; let cur = ''; let inQuotes = false;
    for (let i = 0; i < line.length; i++) {
      const ch = line[i];
      if (inQuotes) {
        if (ch === '"' && line[i + 1] === '"') { cur += '"'; i++; }
        else if (ch === '"') inQuotes = false;
        else cur += ch;
      } else {
        if (ch === '"') inQuotes = true;
        else if (ch === delim) { result.push(cur.trim()); cur = ''; }
        else cur += ch;
      }
    }
    result.push(cur.trim());
    return result;
  },

  /* Create CodeMirror instance */
  createEditor(el, options = {}) {
    const isDark = document.body.classList.contains('dark') ||
                   localStorage.getItem('theme') === 'dark';
    const cm = CodeMirror.fromTextArea(el, {
      mode: options.mode || 'application/json',
      theme: isDark ? 'dracula' : 'default',
      lineNumbers: true,
      matchBrackets: true,
      autoCloseBrackets: true,
      tabSize: 2,
      lineWrapping: true,
      readOnly: options.readOnly || false,
      placeholder: options.placeholder || '',
      ...options
    });
    // Accessibility: label the editor
    const wrapper = cm.getWrapperElement();
    const label = options.ariaLabel || options.placeholder || (options.readOnly ? 'Output editor' : 'JSON input editor');
    wrapper.setAttribute('aria-label', label);
    wrapper.setAttribute('role', 'textbox');
    wrapper.setAttribute('aria-multiline', 'true');
    return cm;
  },

  /* Flatten nested JSON for CSV */
  flattenArray(arr) {
    return arr.map(item => this._flattenObj(item));
  },
  _flattenObj(obj, prefix = '') {
    const out = {};
    for (const [k, v] of Object.entries(obj)) {
      const key = prefix ? `${prefix}.${k}` : k;
      if (v && typeof v === 'object' && !Array.isArray(v)) {
        Object.assign(out, this._flattenObj(v, key));
      } else {
        out[key] = Array.isArray(v) ? JSON.stringify(v) : v;
      }
    }
    return out;
  },

  /* ===== PHASE 2 ADDITIONS ===== */

  MAX_FILE_SIZE: 10 * 1024 * 1024, // 10MB

  /* Validate file size before reading */
  validateFileSize(file) {
    if (file.size > this.MAX_FILE_SIZE) {
      return { ok: false, msg: `File too large (${(file.size/1024/1024).toFixed(1)}MB). Max is 10MB.` };
    }
    return { ok: true };
  },

  /* Show/hide loading indicator */
  showLoading(el) { if (el) el.classList.add('active'); },
  hideLoading(el) { if (el) el.classList.remove('active'); },

  /* Setup drag & drop on a zone element */
  setupDropZone(zoneEl, onFile) {
    if (!zoneEl) return;
    ['dragenter','dragover'].forEach(e => zoneEl.addEventListener(e, ev => {
      ev.preventDefault(); zoneEl.classList.add('dragover');
    }));
    ['dragleave','drop'].forEach(e => zoneEl.addEventListener(e, ev => {
      ev.preventDefault(); zoneEl.classList.remove('dragover');
    }));
    zoneEl.addEventListener('drop', ev => {
      const file = ev.dataTransfer.files[0];
      if (file) onFile(file);
    });
    zoneEl.addEventListener('click', () => {
      const inp = zoneEl.querySelector('input[type=file]');
      if (inp) inp.click();
    });
    const inp = zoneEl.querySelector('input[type=file]');
    if (inp) inp.addEventListener('change', e => { if (e.target.files[0]) onFile(e.target.files[0]); });
  },

  /* Download binary (ArrayBuffer/Uint8Array) */
  downloadBinary(buffer, filename, mime) {
    const blob = new Blob([buffer], { type: mime });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = filename;
    a.click();
    URL.revokeObjectURL(a.href);
  },

  /* ===== JSON ↔ XML ===== */

  /* Parse XML string to DOM Document */
  parseXML(str) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(str, 'text/xml');
    const err = doc.querySelector('parsererror');
    if (err) return { doc: null, error: err.textContent.split('\n')[0] };
    return { doc, error: null };
  },

  /* XML DOM → JSON object */
  xmlToJson(node) {
    if (node.nodeType === 3) {
      const t = node.textContent.trim();
      return t || null;
    }
    const obj = {};
    // Attributes
    if (node.attributes) {
      for (const attr of node.attributes) {
        obj['@' + attr.name] = attr.value;
      }
    }
    // Children
    for (const child of node.childNodes) {
      if (child.nodeType === 3) {
        const t = child.textContent.trim();
        if (t) {
          if (node.childNodes.length === 1 && Object.keys(obj).length === 0) return t;
          obj['#text'] = t;
        }
        continue;
      }
      if (child.nodeType !== 1) continue;
      const name = child.nodeName;
      const val = this.xmlToJson(child);
      if (obj[name] !== undefined) {
        if (!Array.isArray(obj[name])) obj[name] = [obj[name]];
        obj[name].push(val);
      } else {
        obj[name] = val;
      }
    }
    return Object.keys(obj).length === 0 ? '' : obj;
  },

  /* JSON object → XML string */
  jsonToXml(obj, rootName = 'root', indent = '') {
    if (obj === null || obj === undefined) return `${indent}<${rootName}/>`;
    if (typeof obj !== 'object') return `${indent}<${rootName}>${this._escXml(String(obj))}</${rootName}>`;
    if (Array.isArray(obj)) {
      return obj.map(item => this.jsonToXml(item, rootName, indent)).join('\n');
    }
    let attrs = '', children = '', textContent = '';
    for (const [k, v] of Object.entries(obj)) {
      if (k.startsWith('@')) { attrs += ` ${k.slice(1)}="${this._escXml(String(v))}"`; }
      else if (k === '#text') { textContent = this._escXml(String(v)); }
      else { children += '\n' + this.jsonToXml(v, k, indent + '  '); }
    }
    if (children) return `${indent}<${rootName}${attrs}>${children}\n${indent}</${rootName}>`;
    if (textContent) return `${indent}<${rootName}${attrs}>${textContent}</${rootName}>`;
    return `${indent}<${rootName}${attrs}/>`;
  },

  _escXml(s) {
    return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  },

  /* ===== JSON ↔ YAML ===== */

  jsonToYaml(data, indent = 0) {
    const pad = '  '.repeat(indent);
    if (data === null) return 'null';
    if (data === undefined) return 'null';
    if (typeof data === 'boolean') return String(data);
    if (typeof data === 'number') return String(data);
    if (typeof data === 'string') {
      if (data === '' || data.includes('\n') || data.includes(':') || data.includes('#') ||
          data.includes('{') || data.includes('}') || data.includes('[') || data.includes(']') ||
          data.includes(',') || data.includes('&') || data.includes('*') || data.includes('!') ||
          data.includes('|') || data.includes('>') || data.includes("'") || data.includes('"') ||
          data.includes('%') || data.includes('@') || data.includes('`') ||
          data === 'true' || data === 'false' || data === 'null' || data === 'yes' || data === 'no' ||
          data.trim() !== data || !isNaN(data)) {
        return '"' + data.replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\n/g, '\\n') + '"';
      }
      return data;
    }
    if (Array.isArray(data)) {
      if (data.length === 0) return '[]';
      return data.map(item => {
        const val = this.jsonToYaml(item, indent + 1);
        if (typeof item === 'object' && item !== null) {
          return pad + '- ' + val.trimStart();
        }
        return pad + '- ' + val;
      }).join('\n');
    }
    if (typeof data === 'object') {
      const keys = Object.keys(data);
      if (keys.length === 0) return '{}';
      return keys.map(key => {
        const val = data[key];
        const yamlKey = /^[a-zA-Z0-9_.-]+$/.test(key) && key !== 'true' && key !== 'false' && key !== 'null'
          ? key : '"' + key.replace(/"/g, '\\"') + '"';
        if (val && typeof val === 'object' && ((Array.isArray(val) && val.length > 0) || (!Array.isArray(val) && Object.keys(val).length > 0))) {
          return pad + yamlKey + ':\n' + this.jsonToYaml(val, indent + 1);
        }
        return pad + yamlKey + ': ' + this.jsonToYaml(val, indent + 1);
      }).join('\n');
    }
    return String(data);
  },

  yamlToJson(yaml) {
    const lines = yaml.split('\n');
    const result = this._yamlParse(lines, 0);
    return result.value;
  },

  _yamlParse(lines, startIndent) {
    if (lines.length === 0) return { value: null, consumed: 0 };

    // Detect if array or object
    let firstContentLine = '';
    for (const l of lines) {
      const trimmed = l.trimStart();
      if (trimmed === '' || trimmed.startsWith('#')) continue;
      firstContentLine = trimmed;
      break;
    }

    if (firstContentLine.startsWith('- ')) return this._yamlParseArray(lines, startIndent);
    if (firstContentLine.includes(':')) return this._yamlParseObject(lines, startIndent);
    return { value: this._yamlParseScalar(firstContentLine), consumed: lines.length };
  },

  _yamlParseObject(lines, minIndent) {
    const obj = {};
    let i = 0;
    while (i < lines.length) {
      const line = lines[i];
      if (line.trim() === '' || line.trim().startsWith('#')) { i++; continue; }
      const indent = line.length - line.trimStart().length;
      if (indent < minIndent && i > 0) break;
      const trimmed = line.trimStart();
      const colonIdx = trimmed.indexOf(':');
      if (colonIdx === -1) { i++; continue; }
      let key = trimmed.substring(0, colonIdx).trim();
      if ((key.startsWith('"') && key.endsWith('"')) || (key.startsWith("'") && key.endsWith("'"))) key = key.slice(1, -1);
      const afterColon = trimmed.substring(colonIdx + 1).trim();
      if (afterColon === '' || afterColon.startsWith('#')) {
        const childLines = [];
        let j = i + 1;
        while (j < lines.length) {
          const cl = lines[j];
          if (cl.trim() === '' || cl.trim().startsWith('#')) { childLines.push(cl); j++; continue; }
          const ci = cl.length - cl.trimStart().length;
          if (ci <= indent) break;
          childLines.push(cl); j++;
        }
        const child = this._yamlParse(childLines, indent + 1);
        obj[key] = child.value;
        i = j;
      } else {
        obj[key] = this._yamlParseScalar(afterColon);
        i++;
      }
    }
    return { value: obj, consumed: i };
  },

  _yamlParseArray(lines, minIndent) {
    const arr = [];
    let i = 0;
    while (i < lines.length) {
      const line = lines[i];
      if (line.trim() === '' || line.trim().startsWith('#')) { i++; continue; }
      const indent = line.length - line.trimStart().length;
      if (indent < minIndent && i > 0) break;
      const trimmed = line.trimStart();
      if (!trimmed.startsWith('- ') && trimmed !== '-') { i++; continue; }
      const afterDash = trimmed.substring(2).trim();
      if (afterDash === '' || afterDash.startsWith('#')) {
        const childLines = [];
        let j = i + 1;
        while (j < lines.length) {
          const cl = lines[j];
          if (cl.trim() === '' || cl.trim().startsWith('#')) { childLines.push(cl); j++; continue; }
          const ci = cl.length - cl.trimStart().length;
          if (ci <= indent) break;
          childLines.push(cl); j++;
        }
        const child = this._yamlParse(childLines, indent + 2);
        arr.push(child.value);
        i = j;
      } else if (afterDash.includes(':')) {
        const childLines = [' '.repeat(indent + 2) + afterDash];
        let j = i + 1;
        while (j < lines.length) {
          const cl = lines[j];
          if (cl.trim() === '' || cl.trim().startsWith('#')) { childLines.push(cl); j++; continue; }
          const ci = cl.length - cl.trimStart().length;
          if (ci <= indent) break;
          childLines.push(cl); j++;
        }
        const child = this._yamlParse(childLines, indent + 2);
        arr.push(child.value);
        i = j;
      } else {
        arr.push(this._yamlParseScalar(afterDash));
        i++;
      }
    }
    return { value: arr, consumed: i };
  },

  _yamlParseScalar(s) {
    s = s.trim();
    if (s.startsWith('#') || s === '') return null;
    const commentIdx = s.search(/\s+#/);
    if (commentIdx > 0) s = s.substring(0, commentIdx).trim();
    if (s === 'null' || s === '~') return null;
    if (s === 'true' || s === 'yes') return true;
    if (s === 'false' || s === 'no') return false;
    if ((s.startsWith('"') && s.endsWith('"')) || (s.startsWith("'") && s.endsWith("'"))) {
      return s.slice(1, -1).replace(/\\n/g, '\n').replace(/\\"/g, '"').replace(/\\\\/g, '\\');
    }
    if (s.startsWith('[') || s.startsWith('{')) {
      try { return JSON.parse(s); } catch { return s; }
    }
    if (!isNaN(s) && s !== '') return Number(s);
    return s;
  },

  /* ===== AUTO-FIX JSON ===== */

  fixJSON(str) {
    let s = str.trim();
    const fixes = [];

    // Remove BOM
    if (s.charCodeAt(0) === 0xFEFF) { s = s.slice(1); fixes.push('Removed BOM character'); }

    // Replace smart quotes with regular quotes
    const smartQuotesBefore = s;
    s = s.replace(/[\u201C\u201D]/g, '"').replace(/[\u2018\u2019]/g, "'");
    if (s !== smartQuotesBefore) fixes.push('Replaced smart quotes');

    // Fix single quotes to double quotes (for keys and string values)
    // Only outside of already double-quoted strings
    const singleQuoteBefore = s;
    s = this._fixSingleQuotes(s);
    if (s !== singleQuoteBefore) fixes.push('Converted single quotes to double quotes');

    // Add quotes around unquoted keys: { key: "value" } → { "key": "value" }
    const unquotedBefore = s;
    s = s.replace(/([{,]\s*)([a-zA-Z_$][a-zA-Z0-9_$]*)\s*:/g, '$1"$2":');
    if (s !== unquotedBefore) fixes.push('Added quotes around unquoted keys');

    // Remove trailing commas before } or ]
    const trailingBefore = s;
    s = s.replace(/,\s*([}\]])/g, '$1');
    if (s !== trailingBefore) fixes.push('Removed trailing commas');

    // Try to add missing commas between values on separate lines
    const missingCommaBefore = s;
    s = s.replace(/("[^"]*"\s*|\d+\s*|true\s*|false\s*|null\s*|\}\s*|\]\s*)\n(\s*")/g, (m, p1, p2) => {
      const trimmed = p1.trimEnd();
      if (trimmed.endsWith(',') || trimmed.endsWith('{') || trimmed.endsWith('[') || trimmed.endsWith(':')) return m;
      return p1.trimEnd() + ',\n' + p2;
    });
    if (s !== missingCommaBefore) fixes.push('Added missing commas between values');

    // Fix missing closing brackets
    let openBraces = 0, openBrackets = 0;
    for (const ch of s) {
      if (ch === '{') openBraces++;
      else if (ch === '}') openBraces--;
      else if (ch === '[') openBrackets++;
      else if (ch === ']') openBrackets--;
    }
    if (openBraces > 0) { s += '}'.repeat(openBraces); fixes.push(`Added ${openBraces} missing closing brace(s)`); }
    if (openBraces < 0) { s = '{'.repeat(-openBraces) + s; fixes.push(`Added ${-openBraces} missing opening brace(s)`); }
    if (openBrackets > 0) { s += ']'.repeat(openBrackets); fixes.push(`Added ${openBrackets} missing closing bracket(s)`); }
    if (openBrackets < 0) { s = '['.repeat(-openBrackets) + s; fixes.push(`Added ${-openBrackets} missing opening bracket(s)`); }

    // Try parsing
    try {
      const data = JSON.parse(s);
      return { fixed: JSON.stringify(data, null, 2), fixes, success: true };
    } catch (e) {
      return { fixed: s, fixes, success: false, error: e.message };
    }
  },

  _fixSingleQuotes(s) {
    let out = '', inDouble = false, inSingle = false;
    for (let i = 0; i < s.length; i++) {
      const ch = s[i], prev = s[i - 1];
      if (ch === '"' && prev !== '\\' && !inSingle) { inDouble = !inDouble; out += ch; }
      else if (ch === "'" && prev !== '\\' && !inDouble) {
        if (!inSingle) { inSingle = true; out += '"'; }
        else { inSingle = false; out += '"'; }
      }
      else { out += ch; }
    }
    return out;
  }
};
