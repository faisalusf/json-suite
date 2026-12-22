/* JSON Size Analyzer Tool */
;(function() {
'use strict';

const SAMPLE_JSON = `{
  "organization": {
    "name": "TechCorp International",
    "founded": 2010,
    "active": true,
    "headquarters": {
      "address": "123 Innovation Drive",
      "city": "San Francisco",
      "state": "CA",
      "country": "USA",
      "coordinates": { "lat": 37.7749, "lng": -122.4194 }
    },
    "subsidiaries": [
      { "name": "TechCorp Asia", "region": "APAC", "employees": 250 },
      { "name": "TechCorp Europe", "region": "EMEA", "employees": 180 }
    ]
  },
  "departments": [
    {
      "name": "Engineering",
      "headcount": 150,
      "teams": [
        { "name": "Frontend", "size": 45, "tech": ["React", "TypeScript", "CSS"] },
        { "name": "Backend", "size": 55, "tech": ["Node.js", "Python", "Go"] },
        { "name": "DevOps", "size": 25, "tech": ["Kubernetes", "Terraform", "AWS"] },
        { "name": "QA", "size": 25, "tech": ["Selenium", "Jest", "Cypress"] }
      ]
    },
    {
      "name": "Product",
      "headcount": 40,
      "teams": [
        { "name": "Design", "size": 15, "tech": ["Figma", "Sketch"] },
        { "name": "Management", "size": 25, "tech": ["Jira", "Notion"] }
      ]
    }
  ],
  "products": [
    {
      "id": "prod-001",
      "name": "Enterprise Suite",
      "description": "Comprehensive business management platform for enterprise customers with advanced analytics and reporting capabilities.",
      "pricing": { "monthly": 999, "yearly": 9990 },
      "features": ["Analytics", "Reporting", "Integrations", "API Access", "SSO", "Audit Logs"]
    },
    {
      "id": "prod-002",
      "name": "Starter Pack",
      "description": "Entry-level solution for small businesses getting started with digital transformation.",
      "pricing": { "monthly": 49, "yearly": 490 },
      "features": ["Basic Analytics", "Email Support"]
    }
  ],
  "metadata": {
    "version": "2.1.0",
    "lastUpdated": "2024-01-15T10:30:00Z",
    "schema": "https://jsonsuit.com/schemas/org.json"
  }
}`;

const statusEl = () => document.getElementById('status');

// Analyze JSON structure
function analyzeJson(data, rawText) {
  const stats = {
    totalSize: rawText.length,
    minifiedSize: JSON.stringify(data).length,
    maxDepth: 0,
    totalKeys: 0,
    totalValues: 0,
    objectCount: 0,
    arrayCount: 0,
    typeDistribution: {
      string: 0,
      number: 0,
      boolean: 0,
      null: 0,
      object: 0,
      array: 0
    },
    largestNodes: []
  };
  
  const nodeSizes = [];
  
  function traverse(value, path = '$', depth = 0) {
    stats.maxDepth = Math.max(stats.maxDepth, depth);
    
    if (value === null) {
      stats.typeDistribution.null++;
      stats.totalValues++;
      return;
    }
    
    if (Array.isArray(value)) {
      stats.arrayCount++;
      stats.typeDistribution.array++;
      
      const nodeSize = JSON.stringify(value).length;
      if (nodeSize > 50) { // Only track arrays larger than 50 chars
        nodeSizes.push({ path, size: nodeSize, type: 'array', length: value.length });
      }
      
      value.forEach((item, index) => {
        traverse(item, `${path}[${index}]`, depth + 1);
      });
    } else if (typeof value === 'object') {
      stats.objectCount++;
      stats.typeDistribution.object++;
      
      const nodeSize = JSON.stringify(value).length;
      if (nodeSize > 50) { // Only track objects larger than 50 chars
        nodeSizes.push({ path, size: nodeSize, type: 'object', keys: Object.keys(value).length });
      }
      
      for (const [key, val] of Object.entries(value)) {
        stats.totalKeys++;
        traverse(val, `${path}.${key}`, depth + 1);
      }
    } else {
      stats.totalValues++;
      const type = typeof value;
      if (stats.typeDistribution.hasOwnProperty(type)) {
        stats.typeDistribution[type]++;
      }
    }
  }
  
  traverse(data);
  
  // Sort by size and get top 5
  nodeSizes.sort((a, b) => b.size - a.size);
  stats.largestNodes = nodeSizes.slice(0, 5);
  
  return stats;
}

function formatBytes(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
}

window.doAnalyze = function() {
  const input = document.getElementById('input').value.trim();
  
  if (!input) {
    Utils.showStatus(statusEl(), '⚠ Please enter some JSON', 'warn');
    hideResults();
    return;
  }
  
  const { data, error } = Utils.parseJSON(input);
  if (error) {
    Utils.showStatus(statusEl(), '✗ Invalid JSON: ' + error, 'err');
    hideResults();
    return;
  }
  
  const stats = analyzeJson(data, input);
  
  // Display stats
  document.getElementById('totalSize').textContent = formatBytes(stats.totalSize);
  document.getElementById('minifiedSize').textContent = `Minified: ${formatBytes(stats.minifiedSize)}`;
  document.getElementById('maxDepth').textContent = stats.maxDepth;
  document.getElementById('totalKeys').textContent = stats.totalKeys.toLocaleString();
  document.getElementById('totalValues').textContent = stats.totalValues.toLocaleString();
  document.getElementById('objectCount').textContent = stats.objectCount.toLocaleString();
  document.getElementById('arrayCount').textContent = stats.arrayCount.toLocaleString();
  
  // Display largest nodes
  const largestNodesEl = document.getElementById('largestNodes');
  if (stats.largestNodes.length > 0) {
    largestNodesEl.innerHTML = stats.largestNodes.map(node => `
      <div class="largest-item">
        <div class="path">${escapeHtml(node.path)}</div>
        <div class="size">${formatBytes(node.size)} • ${node.type}${node.length ? ` (${node.length} items)` : ''}${node.keys ? ` (${node.keys} keys)` : ''}</div>
      </div>
    `).join('');
  } else {
    largestNodesEl.innerHTML = '<div class="no-results">No large nodes found</div>';
  }
  
  // Display type distribution
  const typeDistEl = document.getElementById('typeDistribution');
  const totalPrimitives = Object.values(stats.typeDistribution).reduce((a, b) => a + b, 0);
  
  const typeLabels = {
    string: '📝 Strings',
    number: '🔢 Numbers',
    boolean: '✓ Booleans',
    null: '∅ Nulls',
    object: '📦 Objects',
    array: '📋 Arrays'
  };
  
  typeDistEl.innerHTML = Object.entries(stats.typeDistribution)
    .filter(([_, count]) => count > 0)
    .sort((a, b) => b[1] - a[1])
    .map(([type, count]) => {
      const pct = ((count / totalPrimitives) * 100).toFixed(1);
      return `<li><span>${typeLabels[type] || type}</span><span>${count} (${pct}%)</span></li>`;
    }).join('');
  
  // Compression ratio visualization
  const compressionRatio = ((stats.totalSize - stats.minifiedSize) / stats.totalSize) * 100;
  document.getElementById('typeBarFill').style.width = (100 - compressionRatio) + '%';
  
  document.getElementById('statsGrid').style.display = 'grid';
  document.getElementById('analysisGrid').style.display = 'grid';
  
  Utils.showStatus(statusEl(), '✓ Analysis complete', 'ok');
};

function hideResults() {
  document.getElementById('statsGrid').style.display = 'none';
  document.getElementById('analysisGrid').style.display = 'none';
}

function escapeHtml(str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

window.doClear = function() {
  document.getElementById('input').value = '';
  hideResults();
  Utils.clearStatus(statusEl());
  updateMeta();
};

window.loadSample = function() {
  document.getElementById('input').value = SAMPLE_JSON;
  Utils.showStatus(statusEl(), '✓ Sample loaded — click Analyze', 'ok');
  updateMeta();
};

function updateMeta() {
  const input = document.getElementById('input').value;
  document.getElementById('inputMeta').textContent = input ? Utils.formatBytes(input.length) : '';
}

// Initialize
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
    doAnalyze();
  });
});

})();
