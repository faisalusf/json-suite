/**
 * JSON5 Formatter, Validator & Converter
 * Handles JSON5 parsing and conversion to standard JSON
 */

(function() {
    'use strict';
    
    let currentMode = 'format';
    const input = document.getElementById('input');
    const output = document.getElementById('output');
    const status = document.getElementById('status');
    const outputLabel = document.getElementById('outputLabel');
    const actionBtn = document.getElementById('actionBtn');
    
    // Sample JSON5
    const SAMPLE_JSON5 = `{
  // Configuration for the application
  name: 'MyApp',
  version: 1.0,
  
  /* Database settings
     with multi-line comment */
  database: {
    host: 'localhost',
    port: 5432,
    ssl: true,
  },
  
  // Feature flags
  features: [
    'dark-mode',
    'notifications',
    'analytics',  // trailing comma allowed
  ],
  
  // Special numeric values
  timeout: Infinity,
  retryDelay: NaN,
  maxConnections: 0xFF,  // hex number
  
  // Numbers with leading/trailing decimals
  threshold: .75,
  ratio: 2.,
  
  // Multi-line string (escaped newlines)
  description: "A powerful \\
application for \\
developers",
  
  // Nested with mixed quotes
  ui: {
    'theme': "dark",
    "primary-color": '#6c5ce7',
  },
}`;
    
    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        input.addEventListener('input', () => {
            updateMeta();
            if (document.getElementById('autoProcess').checked) {
                doProcess();
            }
        });
        
        // Setup drag & drop
        const dropZone = document.getElementById('dropZone');
        const fileInput = dropZone.querySelector('input[type="file"]');
        
        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.classList.add('drag-over');
        });
        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('drag-over');
        });
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('drag-over');
            const file = e.dataTransfer.files[0];
            if (file) loadFile(file);
        });
        fileInput.addEventListener('change', e => {
            if (e.target.files[0]) loadFile(e.target.files[0]);
        });
        
        updateMeta();
    });
    
    function loadFile(file) {
        const reader = new FileReader();
        reader.onload = e => {
            input.value = e.target.result;
            updateMeta();
            doProcess();
            showStatus('✓ File loaded: ' + file.name, 'ok');
        };
        reader.readAsText(file);
    }
    
    // Switch mode
    function switchMode(mode) {
        currentMode = mode;
        
        document.querySelectorAll('.mode-tab').forEach(tab => {
            tab.classList.toggle('active', tab.dataset.mode === mode);
        });
        
        switch (mode) {
            case 'format':
                outputLabel.textContent = 'Formatted JSON5';
                actionBtn.innerHTML = '✨ Format JSON5';
                break;
            case 'convert':
                outputLabel.textContent = 'Standard JSON Output';
                actionBtn.innerHTML = '🔄 Convert to JSON';
                break;
            case 'minify':
                outputLabel.textContent = 'Minified Output';
                actionBtn.innerHTML = '📦 Minify';
                break;
        }
        
        if (input.value.trim()) {
            doProcess();
        }
    }
    
    // Main processing function
    function doProcess() {
        const text = input.value.trim();
        
        if (!text) {
            output.value = '';
            clearStatus();
            updateMeta();
            return;
        }
        
        try {
            // Parse JSON5
            const parsed = parseJSON5(text);
            
            let result;
            const indentSetting = document.getElementById('indentSize').value;
            const indent = indentSetting === 'tab' ? '\t' : parseInt(indentSetting);
            
            switch (currentMode) {
                case 'format':
                    // Format as JSON5 (preserving JSON5-like output)
                    result = formatAsJSON5(parsed, indent);
                    showStatus('✓ JSON5 formatted successfully', 'ok');
                    break;
                case 'convert':
                    // Convert to standard JSON
                    result = JSON.stringify(parsed, replacer, indent);
                    showStatus('✓ Converted to standard JSON', 'ok');
                    break;
                case 'minify':
                    // Minify
                    result = JSON.stringify(parsed, replacer);
                    showStatus('✓ Minified successfully', 'ok');
                    break;
            }
            
            output.value = result;
        } catch (e) {
            output.value = '';
            showStatus('✗ ' + e.message, 'err');
        }
        
        updateMeta();
    }
    
    // Custom replacer for Infinity and NaN
    function replacer(key, value) {
        if (value === Infinity) return 'Infinity';
        if (value === -Infinity) return '-Infinity';
        if (typeof value === 'number' && isNaN(value)) return 'NaN';
        return value;
    }
    
    // Parse JSON5 string
    function parseJSON5(text) {
        // Tokenizer states
        let pos = 0;
        const len = text.length;
        
        function parseValue() {
            skipWhitespaceAndComments();
            
            if (pos >= len) {
                throw new SyntaxError('Unexpected end of input');
            }
            
            const ch = text[pos];
            
            if (ch === '{') return parseObject();
            if (ch === '[') return parseArray();
            if (ch === '"' || ch === "'") return parseString();
            if (ch === '-' || ch === '+' || ch === '.' || isDigit(ch)) return parseNumber();
            if (text.slice(pos, pos + 4) === 'true') { pos += 4; return true; }
            if (text.slice(pos, pos + 5) === 'false') { pos += 5; return false; }
            if (text.slice(pos, pos + 4) === 'null') { pos += 4; return null; }
            if (text.slice(pos, pos + 8) === 'Infinity') { pos += 8; return Infinity; }
            if (text.slice(pos, pos + 9) === '-Infinity') { pos += 9; return -Infinity; }
            if (text.slice(pos, pos + 3) === 'NaN') { pos += 3; return NaN; }
            
            throw new SyntaxError(`Unexpected character '${ch}' at position ${pos}`);
        }
        
        function parseObject() {
            const obj = {};
            pos++; // skip '{'
            skipWhitespaceAndComments();
            
            if (text[pos] === '}') {
                pos++;
                return obj;
            }
            
            while (pos < len) {
                skipWhitespaceAndComments();
                
                // Allow trailing comma
                if (text[pos] === '}') {
                    pos++;
                    return obj;
                }
                
                // Parse key (quoted or unquoted)
                const key = parseKey();
                
                skipWhitespaceAndComments();
                
                if (text[pos] !== ':') {
                    throw new SyntaxError(`Expected ':' after key at position ${pos}`);
                }
                pos++; // skip ':'
                
                skipWhitespaceAndComments();
                
                obj[key] = parseValue();
                
                skipWhitespaceAndComments();
                
                if (text[pos] === ',') {
                    pos++;
                    continue;
                }
                
                if (text[pos] === '}') {
                    pos++;
                    return obj;
                }
                
                throw new SyntaxError(`Expected ',' or '}' at position ${pos}`);
            }
            
            throw new SyntaxError('Unterminated object');
        }
        
        function parseArray() {
            const arr = [];
            pos++; // skip '['
            skipWhitespaceAndComments();
            
            if (text[pos] === ']') {
                pos++;
                return arr;
            }
            
            while (pos < len) {
                skipWhitespaceAndComments();
                
                // Allow trailing comma
                if (text[pos] === ']') {
                    pos++;
                    return arr;
                }
                
                arr.push(parseValue());
                
                skipWhitespaceAndComments();
                
                if (text[pos] === ',') {
                    pos++;
                    continue;
                }
                
                if (text[pos] === ']') {
                    pos++;
                    return arr;
                }
                
                throw new SyntaxError(`Expected ',' or ']' at position ${pos}`);
            }
            
            throw new SyntaxError('Unterminated array');
        }
        
        function parseKey() {
            const ch = text[pos];
            
            // Quoted key
            if (ch === '"' || ch === "'") {
                return parseString();
            }
            
            // Unquoted key (identifier)
            let key = '';
            while (pos < len && isIdentifierChar(text[pos])) {
                key += text[pos];
                pos++;
            }
            
            if (!key) {
                throw new SyntaxError(`Expected property name at position ${pos}`);
            }
            
            return key;
        }
        
        function parseString() {
            const quote = text[pos];
            pos++; // skip opening quote
            
            let str = '';
            
            while (pos < len) {
                const ch = text[pos];
                
                if (ch === quote) {
                    pos++;
                    return str;
                }
                
                if (ch === '\\') {
                    pos++;
                    if (pos >= len) throw new SyntaxError('Unterminated string');
                    
                    const esc = text[pos];
                    switch (esc) {
                        case '"': str += '"'; break;
                        case "'": str += "'"; break;
                        case '\\': str += '\\'; break;
                        case '/': str += '/'; break;
                        case 'b': str += '\b'; break;
                        case 'f': str += '\f'; break;
                        case 'n': str += '\n'; break;
                        case 'r': str += '\r'; break;
                        case 't': str += '\t'; break;
                        case 'u':
                            pos++;
                            const hex = text.slice(pos, pos + 4);
                            if (!/^[0-9a-fA-F]{4}$/.test(hex)) {
                                throw new SyntaxError(`Invalid unicode escape at position ${pos}`);
                            }
                            str += String.fromCharCode(parseInt(hex, 16));
                            pos += 3;
                            break;
                        case '\n':
                        case '\r':
                            // Multi-line string (line continuation)
                            if (esc === '\r' && text[pos + 1] === '\n') pos++;
                            break;
                        default:
                            str += esc;
                    }
                    pos++;
                } else if (ch === '\n' || ch === '\r') {
                    throw new SyntaxError(`Unterminated string at position ${pos}`);
                } else {
                    str += ch;
                    pos++;
                }
            }
            
            throw new SyntaxError('Unterminated string');
        }
        
        function parseNumber() {
            const start = pos;
            let numStr = '';
            
            // Sign
            if (text[pos] === '+' || text[pos] === '-') {
                numStr += text[pos];
                pos++;
            }
            
            // Check for Infinity after sign
            if (text.slice(pos, pos + 8) === 'Infinity') {
                pos += 8;
                return numStr === '-' ? -Infinity : Infinity;
            }
            
            // Hex number
            if (text[pos] === '0' && (text[pos + 1] === 'x' || text[pos + 1] === 'X')) {
                pos += 2;
                let hex = '';
                while (pos < len && /[0-9a-fA-F]/.test(text[pos])) {
                    hex += text[pos];
                    pos++;
                }
                if (!hex) throw new SyntaxError(`Invalid hex number at position ${start}`);
                const val = parseInt(hex, 16);
                return numStr === '-' ? -val : val;
            }
            
            // Leading decimal (e.g., .5)
            if (text[pos] === '.') {
                numStr += '0';
            }
            
            // Integer part
            while (pos < len && isDigit(text[pos])) {
                numStr += text[pos];
                pos++;
            }
            
            // Decimal part
            if (text[pos] === '.') {
                numStr += '.';
                pos++;
                
                // Trailing decimal (e.g., 5.)
                if (!isDigit(text[pos])) {
                    numStr += '0';
                }
                
                while (pos < len && isDigit(text[pos])) {
                    numStr += text[pos];
                    pos++;
                }
            }
            
            // Exponent
            if (text[pos] === 'e' || text[pos] === 'E') {
                numStr += text[pos];
                pos++;
                
                if (text[pos] === '+' || text[pos] === '-') {
                    numStr += text[pos];
                    pos++;
                }
                
                while (pos < len && isDigit(text[pos])) {
                    numStr += text[pos];
                    pos++;
                }
            }
            
            const num = parseFloat(numStr);
            if (isNaN(num)) {
                throw new SyntaxError(`Invalid number at position ${start}`);
            }
            
            return num;
        }
        
        function skipWhitespaceAndComments() {
            while (pos < len) {
                const ch = text[pos];
                
                // Whitespace
                if (ch === ' ' || ch === '\t' || ch === '\n' || ch === '\r') {
                    pos++;
                    continue;
                }
                
                // Single-line comment
                if (ch === '/' && text[pos + 1] === '/') {
                    pos += 2;
                    while (pos < len && text[pos] !== '\n' && text[pos] !== '\r') {
                        pos++;
                    }
                    continue;
                }
                
                // Multi-line comment
                if (ch === '/' && text[pos + 1] === '*') {
                    pos += 2;
                    while (pos < len) {
                        if (text[pos] === '*' && text[pos + 1] === '/') {
                            pos += 2;
                            break;
                        }
                        pos++;
                    }
                    continue;
                }
                
                break;
            }
        }
        
        function isDigit(ch) {
            return ch >= '0' && ch <= '9';
        }
        
        function isIdentifierChar(ch) {
            return /[a-zA-Z0-9_$]/.test(ch) || ch === '-';
        }
        
        const result = parseValue();
        skipWhitespaceAndComments();
        
        if (pos < len) {
            throw new SyntaxError(`Unexpected character at position ${pos}`);
        }
        
        return result;
    }
    
    // Format as JSON5-style output (unquoted keys where valid)
    function formatAsJSON5(value, indent, level = 0) {
        const indentStr = typeof indent === 'string' ? indent : ' '.repeat(indent || 2);
        const currentIndent = indentStr.repeat(level);
        const nextIndent = indentStr.repeat(level + 1);
        
        if (value === null) return 'null';
        if (value === Infinity) return 'Infinity';
        if (value === -Infinity) return '-Infinity';
        if (typeof value === 'number' && isNaN(value)) return 'NaN';
        if (typeof value === 'boolean') return String(value);
        if (typeof value === 'number') return String(value);
        if (typeof value === 'string') return JSON.stringify(value);
        
        if (Array.isArray(value)) {
            if (value.length === 0) return '[]';
            
            const items = value.map(v => nextIndent + formatAsJSON5(v, indent, level + 1));
            return '[\n' + items.join(',\n') + ',\n' + currentIndent + ']';
        }
        
        if (typeof value === 'object') {
            const keys = Object.keys(value);
            if (keys.length === 0) return '{}';
            
            const lines = keys.map(key => {
                const formattedKey = isValidIdentifier(key) ? key : JSON.stringify(key);
                const formattedValue = formatAsJSON5(value[key], indent, level + 1);
                return nextIndent + formattedKey + ': ' + formattedValue;
            });
            
            return '{\n' + lines.join(',\n') + ',\n' + currentIndent + '}';
        }
        
        return String(value);
    }
    
    // Check if a string is a valid unquoted identifier
    function isValidIdentifier(str) {
        return /^[a-zA-Z_$][a-zA-Z0-9_$]*$/.test(str);
    }
    
    // Load sample
    function loadSample() {
        input.value = SAMPLE_JSON5;
        doProcess();
        showStatus('✓ Sample loaded', 'ok');
    }
    
    // Clear
    function doClear() {
        input.value = '';
        output.value = '';
        clearStatus();
        updateMeta();
    }
    
    // Copy
    function doCopy() {
        if (!output.value) {
            showStatus('✗ Nothing to copy', 'err');
            return;
        }
        
        navigator.clipboard.writeText(output.value).then(() => {
            showStatus('✓ Copied to clipboard', 'ok');
        }).catch(() => {
            showStatus('✗ Copy failed', 'err');
        });
    }
    
    // Download
    function doDownload() {
        if (!output.value) {
            showStatus('✗ Nothing to download', 'err');
            return;
        }
        
        const ext = currentMode === 'convert' ? 'json' : 'json5';
        const blob = new Blob([output.value], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `output.${ext}`;
        a.click();
        URL.revokeObjectURL(url);
        showStatus('✓ Downloaded', 'ok');
    }
    
    // Update character counts
    function updateMeta() {
        document.getElementById('inputMeta').textContent = (input.value.length || 0).toLocaleString() + ' chars';
        document.getElementById('outputMeta').textContent = (output.value.length || 0).toLocaleString() + ' chars';
    }
    
    // Show status
    function showStatus(msg, type) {
        status.textContent = msg;
        status.className = 'status ' + type;
    }
    
    // Clear status
    function clearStatus() {
        status.textContent = '';
        status.className = 'status';
    }
    
    // Expose to global
    window.switchMode = switchMode;
    window.doProcess = doProcess;
    window.loadSample = loadSample;
    window.doClear = doClear;
    window.doCopy = doCopy;
    window.doDownload = doDownload;
    
})();
