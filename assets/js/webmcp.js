/**
 * WebMCP Tool Registration for JSON Suite
 * Exposes JSON tools to in-browser AI agents via navigator.modelContext API
 * 
 * This follows the WebMCP specification for registering tools that agents
 * can discover and invoke directly in the browser.
 */

;(function() {
  'use strict';

  // Helper: Parse JSON safely
  function parseJSON(str) {
    try {
      return { data: JSON.parse(str), error: null };
    } catch (e) {
      return { data: null, error: e.message };
    }
  }

  // Registration function - called when API is ready
  function registerTools() {
    if (typeof navigator === 'undefined' || !navigator.modelContext) {
      return false;
    }

    // Prevent double registration
    if (window.__webmcpRegistered) return true;
    window.__webmcpRegistered = true;

    const mc = navigator.modelContext;

    // === TOOL: format_json ===
    mc.registerTool({
      name: 'format_json',
      description: 'Format and validate JSON with pretty-printing. Returns formatted JSON or error details.',
      inputSchema: {
        type: 'object',
        properties: {
          json: { type: 'string', description: 'The JSON string to format' },
          indent: { type: 'integer', description: 'Spaces for indentation (default: 2)', default: 2 },
          minify: { type: 'boolean', description: 'If true, minify instead of pretty-print', default: false }
        },
        required: ['json']
      },
      execute: async (input) => {
        const { json, indent = 2, minify = false } = input;
        const result = parseJSON(json);
        if (result.error) return { success: false, error: result.error };
        const formatted = minify ? JSON.stringify(result.data) : JSON.stringify(result.data, null, indent);
        return { success: true, formatted, stats: { originalLength: json.length, formattedLength: formatted.length } };
      }
    });

    // === TOOL: validate_json ===
    mc.registerTool({
      name: 'validate_json',
      description: 'Validate JSON syntax. Returns detailed error information if invalid.',
      inputSchema: {
        type: 'object',
        properties: { json: { type: 'string', description: 'The JSON string to validate' } },
        required: ['json']
      },
      execute: async (input) => {
        const result = parseJSON(input.json);
        if (result.error) {
          const match = result.error.match(/position (\d+)/i);
          return { valid: false, error: result.error, position: match ? parseInt(match[1], 10) : null };
        }
        return { valid: true, type: Array.isArray(result.data) ? 'array' : typeof result.data };
      }
    });

    // === TOOL: fix_json ===
    mc.registerTool({
      name: 'fix_json',
      description: 'Automatically repair broken JSON. Fixes missing commas, single quotes, trailing commas, unquoted keys.',
      inputSchema: {
        type: 'object',
        properties: { json: { type: 'string', description: 'The broken JSON string to fix' } },
        required: ['json']
      },
      execute: async (input) => {
        let s = input.json.trim();
        const fixes = [];

        // Remove BOM
        if (s.charCodeAt(0) === 0xFEFF) { s = s.slice(1); fixes.push('Removed BOM'); }

        // Replace smart quotes
        const b1 = s;
        s = s.replace(/[\u201C\u201D]/g, '"').replace(/[\u2018\u2019]/g, "'");
        if (s !== b1) fixes.push('Replaced smart quotes');

        // Single to double quotes
        const b2 = s;
        let out = '', inDbl = false, inSgl = false;
        for (let i = 0; i < s.length; i++) {
          const ch = s[i], prev = s[i - 1];
          if (ch === '"' && prev !== '\\' && !inSgl) { inDbl = !inDbl; out += ch; }
          else if (ch === "'" && prev !== '\\' && !inDbl) { out += '"'; inSgl = !inSgl; }
          else out += ch;
        }
        s = out;
        if (s !== b2) fixes.push('Converted single quotes');

        // Quote unquoted keys
        const b3 = s;
        s = s.replace(/([{,]\s*)([a-zA-Z_$][a-zA-Z0-9_$]*)\s*:/g, '$1"$2":');
        if (s !== b3) fixes.push('Quoted unquoted keys');

        // Remove trailing commas
        const b4 = s;
        s = s.replace(/,\s*([}\]])/g, '$1');
        if (s !== b4) fixes.push('Removed trailing commas');

        // Fix brackets
        let ob = 0, os = 0;
        for (const c of s) { if (c === '{') ob++; else if (c === '}') ob--; else if (c === '[') os++; else if (c === ']') os--; }
        if (ob > 0) { s += '}'.repeat(ob); fixes.push(`Added ${ob} closing brace(s)`); }
        if (ob < 0) { s = '{'.repeat(-ob) + s; fixes.push(`Added ${-ob} opening brace(s)`); }
        if (os > 0) { s += ']'.repeat(os); fixes.push(`Added ${os} closing bracket(s)`); }
        if (os < 0) { s = '['.repeat(-os) + s; fixes.push(`Added ${-os} opening bracket(s)`); }

        try {
          return { success: true, fixed: JSON.stringify(JSON.parse(s), null, 2), fixes, fixCount: fixes.length };
        } catch (e) {
          return { success: false, partialFix: s, fixes, error: e.message };
        }
      }
    });

    // === TOOL: compare_json ===
    mc.registerTool({
      name: 'compare_json',
      description: 'Compare two JSON objects and report differences.',
      inputSchema: {
        type: 'object',
        properties: {
          json1: { type: 'string', description: 'First JSON string' },
          json2: { type: 'string', description: 'Second JSON string' }
        },
        required: ['json1', 'json2']
      },
      execute: async (input) => {
        const r1 = parseJSON(input.json1), r2 = parseJSON(input.json2);
        if (r1.error) return { success: false, error: `First JSON: ${r1.error}` };
        if (r2.error) return { success: false, error: `Second JSON: ${r2.error}` };

        function diff(a, b, path = '') {
          const diffs = [];
          const keys = [...new Set([...Object.keys(a || {}), ...Object.keys(b || {})])];
          for (const k of keys) {
            const p = path ? `${path}.${k}` : k;
            const inA = k in (a || {}), inB = k in (b || {});
            if (!inA) diffs.push({ path: p, type: 'added', value: b[k] });
            else if (!inB) diffs.push({ path: p, type: 'removed', value: a[k] });
            else if (typeof a[k] !== typeof b[k]) diffs.push({ path: p, type: 'changed', from: a[k], to: b[k] });
            else if (typeof a[k] === 'object' && a[k] !== null && b[k] !== null) diffs.push(...diff(a[k], b[k], p));
            else if (a[k] !== b[k]) diffs.push({ path: p, type: 'changed', from: a[k], to: b[k] });
          }
          return diffs;
        }

        const diffs = diff(r1.data, r2.data);
        return { success: true, identical: diffs.length === 0, differenceCount: diffs.length, differences: diffs.slice(0, 100) };
      }
    });

    // === TOOL: json_to_csv ===
    mc.registerTool({
      name: 'json_to_csv',
      description: 'Convert JSON array to CSV. Nested objects are flattened with dot notation.',
      inputSchema: {
        type: 'object',
        properties: {
          json: { type: 'string', description: 'JSON array to convert' },
          delimiter: { type: 'string', description: 'Field delimiter', default: ',' }
        },
        required: ['json']
      },
      execute: async (input) => {
        const { json, delimiter = ',' } = input;
        const result = parseJSON(json);
        if (result.error) return { success: false, error: result.error };
        if (!Array.isArray(result.data) || !result.data.length) return { success: false, error: 'Must be non-empty array' };

        function flatten(obj, pre = '') {
          const o = {};
          for (const [k, v] of Object.entries(obj)) {
            const key = pre ? `${pre}.${k}` : k;
            if (v && typeof v === 'object' && !Array.isArray(v)) Object.assign(o, flatten(v, key));
            else o[key] = Array.isArray(v) ? JSON.stringify(v) : v;
          }
          return o;
        }

        const flat = result.data.map(i => flatten(i));
        const hdrs = [...new Set(flat.flatMap(Object.keys))];
        const esc = v => { const s = String(v ?? ''); return s.includes(delimiter) || s.includes('"') || s.includes('\n') ? `"${s.replace(/"/g, '""')}"` : s; };
        const rows = [hdrs.map(esc).join(delimiter), ...flat.map(r => hdrs.map(h => esc(r[h])).join(delimiter))];
        return { success: true, csv: rows.join('\n'), rowCount: flat.length, headers: hdrs };
      }
    });

    // === TOOL: base64_encode ===
    mc.registerTool({
      name: 'base64_encode',
      description: 'Encode text to Base64',
      inputSchema: {
        type: 'object',
        properties: { text: { type: 'string', description: 'Text to encode' } },
        required: ['text']
      },
      execute: async (input) => {
        try {
          const enc = btoa(unescape(encodeURIComponent(input.text)));
          return { success: true, encoded: enc };
        } catch (e) { return { success: false, error: e.message }; }
      }
    });

    // === TOOL: base64_decode ===
    mc.registerTool({
      name: 'base64_decode',
      description: 'Decode Base64 to text',
      inputSchema: {
        type: 'object',
        properties: { base64: { type: 'string', description: 'Base64 string to decode' } },
        required: ['base64']
      },
      execute: async (input) => {
        try {
          const dec = decodeURIComponent(escape(atob(input.base64.trim())));
          return { success: true, decoded: dec };
        } catch (e) { return { success: false, error: 'Invalid Base64' }; }
      }
    });

    // === TOOL: decode_jwt ===
    mc.registerTool({
      name: 'decode_jwt',
      description: 'Decode JWT and extract header/payload. Does not verify signature.',
      inputSchema: {
        type: 'object',
        properties: { token: { type: 'string', description: 'JWT token to decode' } },
        required: ['token']
      },
      execute: async (input) => {
        const parts = input.token.trim().split('.');
        if (parts.length !== 3) return { success: false, error: 'Invalid JWT: expected 3 parts' };

        const dec = s => JSON.parse(atob(s.replace(/-/g, '+').replace(/_/g, '/') + '='.repeat((4 - s.length % 4) % 4)));
        try {
          const header = dec(parts[0]), payload = dec(parts[1]);
          const result = { success: true, header, payload };
          if (payload.exp) {
            const exp = new Date(payload.exp * 1000);
            result.expiresAt = exp.toISOString();
            result.isExpired = exp < new Date();
          }
          return result;
        } catch (e) { return { success: false, error: `Failed to decode: ${e.message}` }; }
      }
    });

    console.log('[WebMCP] JSON Suite tools registered:', 8, 'tools');
    return true;
  }

  // Try to register immediately, with retries for async API injection
  if (!registerTools()) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', registerTools);
    }
    setTimeout(registerTools, 100);
    setTimeout(registerTools, 500);
    setTimeout(registerTools, 1000);
    setTimeout(registerTools, 2000);
  }

})();
