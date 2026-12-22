/* LLM Token Counter Tool */
;(function() {
'use strict';

const SAMPLE_JSON = `{
  "users": [
    {
      "id": 1,
      "name": "Alice Johnson",
      "email": "alice@example.com",
      "profile": {
        "bio": "Software engineer passionate about building great products.",
        "skills": ["JavaScript", "Python", "React", "Node.js"],
        "experience": 5
      }
    },
    {
      "id": 2,
      "name": "Bob Smith",
      "email": "bob@example.com",
      "profile": {
        "bio": "Data scientist with expertise in machine learning and AI.",
        "skills": ["Python", "TensorFlow", "PyTorch", "SQL"],
        "experience": 7
      }
    }
  ],
  "metadata": {
    "total": 2,
    "page": 1,
    "generatedAt": "2024-01-15T10:30:00Z"
  }
}`;

// Pricing per 1M tokens (input/output) as of October 2026 - approximate
const MODEL_PRICING = {
  // OpenAI
  'gpt-4.1': { input: 2.00, output: 8.00 },
  'gpt-4.1-mini': { input: 0.40, output: 1.60 },
  'gpt-4.1-nano': { input: 0.10, output: 0.40 },
  'gpt-4o': { input: 2.50, output: 10.00 },
  'gpt-4o-mini': { input: 0.15, output: 0.60 },
  'gpt-4-turbo': { input: 10.00, output: 30.00 },
  'o1': { input: 15.00, output: 60.00 },
  'o1-mini': { input: 3.00, output: 12.00 },
  'o3-mini': { input: 1.10, output: 4.40 },
  // Anthropic
  'claude-4-opus': { input: 15.00, output: 75.00 },
  'claude-4-sonnet': { input: 3.00, output: 15.00 },
  'claude-3.7-sonnet': { input: 3.00, output: 15.00 },
  'claude-3.5-sonnet': { input: 3.00, output: 15.00 },
  'claude-3.5-haiku': { input: 0.80, output: 4.00 },
  'claude-3-opus': { input: 15.00, output: 75.00 },
  // Google
  'gemini-2.5-pro': { input: 1.25, output: 10.00 },
  'gemini-2.5-flash': { input: 0.15, output: 0.60 },
  'gemini-2.0-flash': { input: 0.10, output: 0.40 },
  'gemini-1.5-pro': { input: 1.25, output: 5.00 },
  'gemini-1.5-flash': { input: 0.075, output: 0.30 },
  // Meta
  'llama-4-maverick': { input: 0.50, output: 0.50 },
  'llama-4-scout': { input: 0.20, output: 0.20 },
  'llama-3.3-70b': { input: 0.60, output: 0.60 },
  'llama-3.1-405b': { input: 3.00, output: 3.00 },
  // Other
  'mistral-large': { input: 2.00, output: 6.00 },
  'deepseek-v3': { input: 0.27, output: 1.10 },
  'grok-2': { input: 2.00, output: 10.00 }
};

const statusEl = () => document.getElementById('status');

// Simple tokenizer estimation (GPT-style BPE approximation)
// This is an approximation - real tokenization varies by model
function estimateTokens(text, model = 'gpt-4') {
  if (!text) return { tokens: 0, words: 0, chars: 0 };
  
  const chars = text.length;
  const words = text.trim().split(/\s+/).filter(w => w).length;
  
  // Different models have different tokenization
  // These are rough estimates based on typical ratios
  let tokensPerChar;
  
  if (model.includes('claude')) {
    // Claude uses a similar tokenizer to GPT, roughly 4 chars per token
    tokensPerChar = 0.25;
  } else if (model.includes('gemini')) {
    // Gemini tends to have slightly different tokenization
    tokensPerChar = 0.27;
  } else if (model.includes('llama') || model.includes('mistral')) {
    // LLaMA-based models
    tokensPerChar = 0.26;
  } else {
    // GPT models - approximately 4 characters per token for English
    tokensPerChar = 0.25;
  }
  
  // Adjust for JSON structure (brackets, quotes, colons add tokens)
  const jsonChars = (text.match(/[{}\[\]:,"]/g) || []).length;
  const jsonOverhead = jsonChars * 0.3; // JSON punctuation tends to be individual tokens
  
  // Adjust for numbers (numbers are often split differently)
  const numberMatches = text.match(/\d+\.?\d*/g) || [];
  const numberOverhead = numberMatches.reduce((sum, n) => sum + Math.ceil(n.length / 3), 0);
  
  const baseTokens = Math.ceil(chars * tokensPerChar);
  const totalTokens = Math.ceil(baseTokens + jsonOverhead + numberOverhead * 0.5);
  
  return {
    tokens: totalTokens,
    words,
    chars,
    jsonChars
  };
}

// Calculate cost
function calculateCost(tokens, model) {
  const pricing = MODEL_PRICING[model];
  if (!pricing) return null;
  
  const inputCost = (tokens / 1000000) * pricing.input;
  const outputCost = (tokens / 1000000) * pricing.output;
  
  return {
    input: inputCost,
    output: outputCost,
    total: inputCost + outputCost
  };
}

function formatCurrency(value) {
  if (value < 0.0001) return '< $0.0001';
  if (value < 0.01) return '$' + value.toFixed(6);
  if (value < 1) return '$' + value.toFixed(4);
  return '$' + value.toFixed(2);
}

window.doCount = function() {
  const input = document.getElementById('input').value;
  const model = document.getElementById('modelSelect').value;
  
  if (!input.trim()) {
    Utils.showStatus(statusEl(), '⚠ Please enter some text or JSON', 'warn');
    clearResults();
    return;
  }
  
  const stats = estimateTokens(input, model);
  const cost = calculateCost(stats.tokens, model);
  
  // Update display
  document.getElementById('tokenCount').textContent = stats.tokens.toLocaleString();
  document.getElementById('wordCount').textContent = stats.words.toLocaleString();
  document.getElementById('charCount').textContent = stats.chars.toLocaleString();
  
  // Model-specific display
  document.getElementById('modelName').textContent = model;
  
  if (cost) {
    document.getElementById('inputCost').textContent = formatCurrency(cost.input);
    document.getElementById('outputCost').textContent = formatCurrency(cost.output);
    document.getElementById('totalCost').textContent = formatCurrency(cost.total);
    document.getElementById('costSection').style.display = 'block';
  } else {
    document.getElementById('costSection').style.display = 'none';
  }
  
  // Calculate for all models and show comparison
  updateModelComparison(stats.tokens);
  
  Utils.showStatus(statusEl(), `✓ Estimated ${stats.tokens.toLocaleString()} tokens for ${model}`, 'ok');
};

function updateModelComparison(tokens) {
  const table = document.getElementById('comparisonTable');
  const tbody = table.querySelector('tbody');
  tbody.innerHTML = '';
  
  const models = [
    ['GPT-4.1', 'gpt-4.1'],
    ['GPT-4.1 Mini', 'gpt-4.1-mini'],
    ['GPT-4o', 'gpt-4o'],
    ['o1', 'o1'],
    ['o3 Mini', 'o3-mini'],
    ['Claude 4 Opus', 'claude-4-opus'],
    ['Claude 4 Sonnet', 'claude-4-sonnet'],
    ['Claude 3.5 Sonnet', 'claude-3.5-sonnet'],
    ['Claude 3.5 Haiku', 'claude-3.5-haiku'],
    ['Gemini 2.5 Pro', 'gemini-2.5-pro'],
    ['Gemini 2.5 Flash', 'gemini-2.5-flash'],
    ['Llama 4 Maverick', 'llama-4-maverick'],
    ['DeepSeek V3', 'deepseek-v3'],
    ['Mistral Large', 'mistral-large']
  ];
  
  for (const [name, key] of models) {
    const cost = calculateCost(tokens, key);
    if (!cost) continue;
    
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${name}</td>
      <td>${formatCurrency(cost.input)}</td>
      <td>${formatCurrency(cost.output)}</td>
    `;
    tbody.appendChild(row);
  }
  
  table.style.display = 'table';
}

function clearResults() {
  document.getElementById('tokenCount').textContent = '0';
  document.getElementById('wordCount').textContent = '0';
  document.getElementById('charCount').textContent = '0';
  document.getElementById('costSection').style.display = 'none';
  document.getElementById('comparisonTable').style.display = 'none';
}

window.doCopy = function() {
  const tokens = document.getElementById('tokenCount').textContent;
  const model = document.getElementById('modelSelect').value;
  const text = `Tokens: ${tokens} (${model})`;
  
  navigator.clipboard.writeText(text).then(() => {
    Utils.showStatus(statusEl(), '✓ Copied token count', 'ok');
  });
};

window.doClear = function() {
  document.getElementById('input').value = '';
  clearResults();
  Utils.clearStatus(statusEl());
  updateMeta();
};

window.loadSample = function() {
  document.getElementById('input').value = SAMPLE_JSON;
  Utils.showStatus(statusEl(), '✓ Sample loaded — click Count Tokens', 'ok');
  updateMeta();
};

function updateMeta() {
  const input = document.getElementById('input').value;
  document.getElementById('inputMeta').textContent = input ? Utils.formatBytes(input.length) : '';
}

// Auto-count on model change
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('modelSelect').addEventListener('change', () => {
    const input = document.getElementById('input').value;
    if (input.trim()) {
      doCount();
    }
  });
  
  // Real-time counting on input (debounced)
  let debounceTimer;
  document.getElementById('input').addEventListener('input', () => {
    updateMeta();
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      const input = document.getElementById('input').value;
      if (input.trim()) {
        doCount();
      } else {
        clearResults();
      }
    }, 300);
  });
  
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
    doCount();
  });
});

})();
