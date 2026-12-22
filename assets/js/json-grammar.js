/**
 * JSON Grammar Visualizer - Interactive Railroad Diagram
 * Highlights grammar rules as user types JSON
 */

(function() {
    'use strict';
    
    const jsonInput = document.getElementById('jsonInput');
    const parseStatus = document.getElementById('parseStatus');
    const parsePath = document.getElementById('parsePath');
    
    // Debounce function
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Token types for visualization
    const TokenType = {
        OPEN_BRACE: 'open-brace',
        CLOSE_BRACE: 'close-brace',
        OPEN_BRACKET: 'open-bracket',
        CLOSE_BRACKET: 'close-bracket',
        COLON: 'colon',
        COMMA: 'comma',
        STRING: 'string',
        NUMBER: 'number',
        TRUE: 'true',
        FALSE: 'false',
        NULL: 'null',
        WHITESPACE: 'whitespace'
    };
    
    // Parse JSON and build token stream for visualization
    function tokenizeJSON(json) {
        const tokens = [];
        let i = 0;
        
        while (i < json.length) {
            const char = json[i];
            
            // Whitespace
            if (/\s/.test(char)) {
                let ws = '';
                while (i < json.length && /\s/.test(json[i])) {
                    ws += json[i];
                    i++;
                }
                tokens.push({ type: TokenType.WHITESPACE, value: ws });
                continue;
            }
            
            // Structural characters
            if (char === '{') {
                tokens.push({ type: TokenType.OPEN_BRACE, value: '{' });
                i++;
                continue;
            }
            if (char === '}') {
                tokens.push({ type: TokenType.CLOSE_BRACE, value: '}' });
                i++;
                continue;
            }
            if (char === '[') {
                tokens.push({ type: TokenType.OPEN_BRACKET, value: '[' });
                i++;
                continue;
            }
            if (char === ']') {
                tokens.push({ type: TokenType.CLOSE_BRACKET, value: ']' });
                i++;
                continue;
            }
            if (char === ':') {
                tokens.push({ type: TokenType.COLON, value: ':' });
                i++;
                continue;
            }
            if (char === ',') {
                tokens.push({ type: TokenType.COMMA, value: ',' });
                i++;
                continue;
            }
            
            // String
            if (char === '"') {
                let str = '"';
                i++;
                while (i < json.length) {
                    if (json[i] === '\\' && i + 1 < json.length) {
                        str += json[i] + json[i + 1];
                        i += 2;
                    } else if (json[i] === '"') {
                        str += '"';
                        i++;
                        break;
                    } else {
                        str += json[i];
                        i++;
                    }
                }
                tokens.push({ type: TokenType.STRING, value: str });
                continue;
            }
            
            // Number
            if (char === '-' || /\d/.test(char)) {
                let num = '';
                if (char === '-') {
                    num += '-';
                    i++;
                }
                // Integer part
                while (i < json.length && /\d/.test(json[i])) {
                    num += json[i];
                    i++;
                }
                // Decimal part
                if (i < json.length && json[i] === '.') {
                    num += '.';
                    i++;
                    while (i < json.length && /\d/.test(json[i])) {
                        num += json[i];
                        i++;
                    }
                }
                // Exponent part
                if (i < json.length && (json[i] === 'e' || json[i] === 'E')) {
                    num += json[i];
                    i++;
                    if (i < json.length && (json[i] === '+' || json[i] === '-')) {
                        num += json[i];
                        i++;
                    }
                    while (i < json.length && /\d/.test(json[i])) {
                        num += json[i];
                        i++;
                    }
                }
                tokens.push({ type: TokenType.NUMBER, value: num });
                continue;
            }
            
            // true
            if (json.substr(i, 4) === 'true') {
                tokens.push({ type: TokenType.TRUE, value: 'true' });
                i += 4;
                continue;
            }
            
            // false
            if (json.substr(i, 5) === 'false') {
                tokens.push({ type: TokenType.FALSE, value: 'false' });
                i += 5;
                continue;
            }
            
            // null
            if (json.substr(i, 4) === 'null') {
                tokens.push({ type: TokenType.NULL, value: 'null' });
                i += 4;
                continue;
            }
            
            // Unknown character - skip it
            i++;
        }
        
        return tokens;
    }
    
    // Get grammar path from tokens
    function getGrammarPath(tokens) {
        const path = [];
        const valueTypes = new Set();
        let hasObject = false;
        let hasArray = false;
        let objectDepth = 0;
        let arrayDepth = 0;
        
        for (const token of tokens) {
            switch (token.type) {
                case TokenType.OPEN_BRACE:
                    path.push({ rule: 'object', label: '{', terminal: true });
                    hasObject = true;
                    objectDepth++;
                    break;
                case TokenType.CLOSE_BRACE:
                    path.push({ rule: 'object', label: '}', terminal: true });
                    objectDepth--;
                    break;
                case TokenType.OPEN_BRACKET:
                    path.push({ rule: 'array', label: '[', terminal: true });
                    hasArray = true;
                    arrayDepth++;
                    break;
                case TokenType.CLOSE_BRACKET:
                    path.push({ rule: 'array', label: ']', terminal: true });
                    arrayDepth--;
                    break;
                case TokenType.STRING:
                    if (objectDepth > 0) {
                        // Could be a key or value
                        const prevNonWs = path.filter(p => p.rule !== 'whitespace').slice(-1)[0];
                        if (!prevNonWs || prevNonWs.label === '{' || prevNonWs.label === ',') {
                            path.push({ rule: 'string', label: 'key', terminal: false });
                        } else {
                            path.push({ rule: 'string', label: 'string', terminal: false });
                            valueTypes.add('string');
                        }
                    } else {
                        path.push({ rule: 'string', label: 'string', terminal: false });
                        valueTypes.add('string');
                    }
                    break;
                case TokenType.NUMBER:
                    path.push({ rule: 'number', label: 'number', terminal: false });
                    valueTypes.add('number');
                    break;
                case TokenType.TRUE:
                    path.push({ rule: 'true', label: 'true', terminal: true });
                    valueTypes.add('true');
                    break;
                case TokenType.FALSE:
                    path.push({ rule: 'false', label: 'false', terminal: true });
                    valueTypes.add('false');
                    break;
                case TokenType.NULL:
                    path.push({ rule: 'null', label: 'null', terminal: true });
                    valueTypes.add('null');
                    break;
                case TokenType.COLON:
                    path.push({ rule: 'colon', label: ':', terminal: true });
                    break;
                case TokenType.COMMA:
                    path.push({ rule: 'comma', label: ',', terminal: true });
                    break;
                case TokenType.WHITESPACE:
                    // Skip whitespace in path display
                    break;
            }
        }
        
        return { path, valueTypes, hasObject, hasArray };
    }
    
    // Clear all active highlights
    function clearHighlights() {
        document.querySelectorAll('.railroad-svg .active').forEach(el => {
            el.classList.remove('active');
        });
    }
    
    // Highlight rules in diagrams
    function highlightRules(grammarInfo) {
        clearHighlights();
        
        const { valueTypes, hasObject, hasArray } = grammarInfo;
        
        // Highlight value diagram based on types found
        const valueSvg = document.getElementById('svg-value');
        if (valueSvg) {
            // Highlight start
            valueSvg.querySelector('.start-end[data-rule="start"]')?.classList.add('active');
            
            // Highlight paths based on value types
            valueTypes.forEach(type => {
                const rule = valueSvg.querySelector(`[data-rule="${type}"]`);
                if (rule) {
                    rule.classList.add('active');
                }
            });
            
            if (hasObject) {
                valueSvg.querySelector('[data-rule="object"]')?.classList.add('active');
            }
            if (hasArray) {
                valueSvg.querySelector('[data-rule="array"]')?.classList.add('active');
            }
            
            // Highlight end
            valueSvg.querySelector('.start-end[data-rule="end"]')?.classList.add('active');
        }
        
        // Highlight object diagram if object present
        if (hasObject) {
            const objectSvg = document.getElementById('svg-object');
            if (objectSvg) {
                objectSvg.querySelectorAll('.terminal, .nonterminal').forEach(el => {
                    el.classList.add('active');
                });
            }
        }
        
        // Highlight array diagram if array present
        if (hasArray) {
            const arraySvg = document.getElementById('svg-array');
            if (arraySvg) {
                arraySvg.querySelectorAll('.terminal, .nonterminal').forEach(el => {
                    el.classList.add('active');
                });
            }
        }
        
        // Highlight string diagram if strings present
        if (valueTypes.has('string') || hasObject) {
            const stringSvg = document.getElementById('svg-string');
            if (stringSvg) {
                stringSvg.querySelectorAll('.terminal, .nonterminal').forEach(el => {
                    el.classList.add('active');
                });
            }
        }
        
        // Highlight number diagram if numbers present
        if (valueTypes.has('number')) {
            const numberSvg = document.getElementById('svg-number');
            if (numberSvg) {
                numberSvg.querySelectorAll('.terminal, .nonterminal').forEach(el => {
                    el.classList.add('active');
                });
            }
        }
    }
    
    // Render parse path
    function renderParsePath(grammarInfo) {
        parsePath.innerHTML = '';
        
        if (grammarInfo.path.length === 0) {
            parsePath.style.display = 'none';
            return;
        }
        
        parsePath.style.display = 'flex';
        
        // Add "value" at start
        const valueStep = document.createElement('span');
        valueStep.className = 'step active';
        valueStep.textContent = 'value';
        parsePath.appendChild(valueStep);
        
        // Add arrow
        const arrow = document.createElement('span');
        arrow.textContent = '→';
        arrow.style.color = 'var(--muted)';
        parsePath.appendChild(arrow);
        
        // Group consecutive rules
        let currentRule = null;
        let count = 0;
        
        grammarInfo.path.forEach((step, index) => {
            const stepEl = document.createElement('span');
            stepEl.className = 'step' + (step.terminal ? ' terminal' : '');
            stepEl.textContent = step.label;
            parsePath.appendChild(stepEl);
            
            // Add arrow between steps
            if (index < grammarInfo.path.length - 1) {
                const arrowEl = document.createElement('span');
                arrowEl.textContent = '→';
                arrowEl.style.color = 'var(--muted)';
                parsePath.appendChild(arrowEl);
            }
        });
        
        // Animate steps
        const steps = parsePath.querySelectorAll('.step');
        steps.forEach((step, index) => {
            setTimeout(() => {
                step.classList.add('active');
            }, index * 100);
        });
    }
    
    // Validate and visualize JSON
    function validateAndVisualize() {
        const json = jsonInput.value.trim();
        
        if (!json) {
            parseStatus.className = 'parse-status empty';
            parseStatus.innerHTML = '<i class="bi bi-info-circle"></i><span>Enter JSON to see the parsing visualization</span>';
            parsePath.style.display = 'none';
            clearHighlights();
            return;
        }
        
        try {
            JSON.parse(json);
            
            // Valid JSON - tokenize and visualize
            const tokens = tokenizeJSON(json);
            const grammarInfo = getGrammarPath(tokens);
            
            parseStatus.className = 'parse-status valid';
            parseStatus.innerHTML = '<i class="bi bi-check-circle"></i><span>Valid JSON - Grammar rules applied successfully</span>';
            
            renderParsePath(grammarInfo);
            highlightRules(grammarInfo);
            
        } catch (e) {
            // Invalid JSON
            parseStatus.className = 'parse-status invalid';
            parseStatus.innerHTML = `<i class="bi bi-exclamation-circle"></i><span>Invalid JSON: ${e.message}</span>`;
            
            // Still try to tokenize what we have for partial visualization
            const tokens = tokenizeJSON(json);
            const grammarInfo = getGrammarPath(tokens);
            
            if (grammarInfo.path.length > 0) {
                renderParsePath(grammarInfo);
                highlightRules(grammarInfo);
            } else {
                parsePath.style.display = 'none';
                clearHighlights();
            }
        }
    }
    
    // Event listeners
    if (jsonInput) {
        jsonInput.addEventListener('input', debounce(validateAndVisualize, 150));
        
        // Initial example
        jsonInput.value = '{\n  "name": "John Doe",\n  "age": 30,\n  "active": true,\n  "hobbies": ["reading", "coding"]\n}';
        validateAndVisualize();
    }
    
    // Make diagrams interactive - click to scroll to diagram
    document.querySelectorAll('.nonterminal').forEach(el => {
        el.style.cursor = 'pointer';
        el.addEventListener('click', function() {
            const rule = this.querySelector('text')?.textContent?.toLowerCase();
            if (rule) {
                const targetDiagram = document.getElementById(`diagram-${rule}`);
                if (targetDiagram) {
                    targetDiagram.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    targetDiagram.style.boxShadow = '0 0 0 3px var(--accent)';
                    setTimeout(() => {
                        targetDiagram.style.boxShadow = '';
                    }, 2000);
                }
            }
        });
    });
    
})();
