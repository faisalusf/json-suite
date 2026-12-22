/**
 * URL Encoder & Decoder Tool
 */

(function() {
    'use strict';
    
    let currentMode = 'encode';
    const input = document.getElementById('input');
    const output = document.getElementById('output');
    const status = document.getElementById('status');
    
    // Sample data
    const SAMPLE_ENCODE = 'Hello World! How are you?\n\nSpecial chars: @#$%^&*()+=\nQuery: name=John Doe&city=New York\nUnicode: 你好 🎉 café';
    const SAMPLE_DECODE = 'Hello%20World%21%20How%20are%20you%3F%0A%0ASpecial%20chars%3A%20%40%23%24%25%5E%26*()%2B%3D%0AQuery%3A%20name%3DJohn%20Doe%26city%3DNew%20York%0AUnicode%3A%20%E4%BD%A0%E5%A5%BD%20%F0%9F%8E%89%20caf%C3%A9';
    
    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        input.addEventListener('input', () => {
            updateMeta();
            if (document.getElementById('autoProcess').checked) {
                processInput();
            }
        });
        
        updateMeta();
    });
    
    // Switch between encode/decode modes
    function switchMode(mode) {
        currentMode = mode;
        
        // Update tabs
        document.querySelectorAll('.mode-tab').forEach(tab => {
            tab.classList.toggle('active', tab.dataset.mode === mode);
        });
        
        // Update labels
        const inputLabel = document.getElementById('inputLabel');
        const outputLabel = document.getElementById('outputLabel');
        const processLabel = document.getElementById('processLabel');
        
        if (mode === 'encode') {
            inputLabel.textContent = 'Text to Encode';
            outputLabel.textContent = 'Encoded Result';
            processLabel.textContent = '🔒 Encode';
            input.placeholder = 'Enter text or URL to encode...';
        } else {
            inputLabel.textContent = 'URL to Decode';
            outputLabel.textContent = 'Decoded Result';
            processLabel.textContent = '🔓 Decode';
            input.placeholder = 'Enter encoded URL to decode...';
        }
        
        // Clear and reprocess if there's content
        if (input.value.trim()) {
            processInput();
        }
    }
    
    // Process input based on current mode
    function processInput() {
        const text = input.value;
        
        if (!text) {
            output.value = '';
            clearStatus();
            updateMeta();
            return;
        }
        
        try {
            let result;
            
            if (currentMode === 'encode') {
                result = encodeText(text);
                showStatus('✓ Encoded successfully', 'ok');
            } else {
                result = decodeText(text);
                showStatus('✓ Decoded successfully', 'ok');
            }
            
            output.value = result;
        } catch (e) {
            output.value = '';
            showStatus('✗ Error: ' + e.message, 'err');
        }
        
        updateMeta();
    }
    
    // Encode text
    function encodeText(text) {
        const encodeAll = document.getElementById('encodeAll').checked;
        const encodePlus = document.getElementById('encodePlus').checked;
        
        let result;
        
        if (encodeAll) {
            // Encode ALL characters including safe ones
            result = Array.from(text).map(char => {
                const code = char.charCodeAt(0);
                if (code < 128) {
                    // ASCII - encode as %XX
                    if (char === ' ' && encodePlus) {
                        return '+';
                    }
                    return '%' + code.toString(16).toUpperCase().padStart(2, '0');
                } else {
                    // Non-ASCII - use encodeURIComponent
                    return encodeURIComponent(char);
                }
            }).join('');
        } else {
            // Standard encoding (safe chars preserved)
            result = encodeURIComponent(text);
            
            if (encodePlus) {
                // Replace %20 with + for form encoding
                result = result.replace(/%20/g, '+');
            }
        }
        
        return result;
    }
    
    // Decode text
    function decodeText(text) {
        // Replace + with space for form-encoded data
        const normalized = text.replace(/\+/g, ' ');
        return decodeURIComponent(normalized);
    }
    
    // Swap input and output
    function swapInputOutput() {
        const temp = input.value;
        input.value = output.value;
        output.value = temp;
        
        // Switch mode
        switchMode(currentMode === 'encode' ? 'decode' : 'encode');
        
        updateMeta();
    }
    
    // Load sample
    function loadSample() {
        if (currentMode === 'encode') {
            input.value = SAMPLE_ENCODE;
        } else {
            input.value = SAMPLE_DECODE;
        }
        processInput();
        showStatus('✓ Sample loaded', 'ok');
    }
    
    // Clear input
    function clearInput() {
        input.value = '';
        output.value = '';
        clearStatus();
        updateMeta();
    }
    
    // Copy output
    function copyOutput() {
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
    
    // Update character counts
    function updateMeta() {
        document.getElementById('inputMeta').textContent = input.value.length.toLocaleString() + ' characters';
        document.getElementById('outputMeta').textContent = output.value.length.toLocaleString() + ' characters';
    }
    
    // Show status message
    function showStatus(msg, type) {
        status.textContent = msg;
        status.className = 'status ' + type;
    }
    
    // Clear status
    function clearStatus() {
        status.textContent = '';
        status.className = 'status';
    }
    
    // Expose functions to global scope
    window.switchMode = switchMode;
    window.processInput = processInput;
    window.swapInputOutput = swapInputOutput;
    window.loadSample = loadSample;
    window.clearInput = clearInput;
    window.copyOutput = copyOutput;
    
})();
