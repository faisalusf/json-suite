<!DOCTYPE html>
<html lang="en">
<head>
  <script src="https://analytics.ahrefs.com/analytics.js" data-key="iJ/qbw6nPp3opq2/pUKmrw" async></script>
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3368435581850192" crossorigin="anonymous"></script>
  <meta charset="UTF-8">
  <script>!function(){var t=localStorage.getItem("theme"),d=window.matchMedia("(prefers-color-scheme: dark)").matches;if(t==="dark"||(t===null&&d))document.documentElement.classList.add("dark")}()</script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="index, follow">
  <meta name="author" content="JSON Suite">
  <title>JSON5 Formatter & Validator Online - Convert JSON5 to JSON | JSON Suite</title>
  <meta name="description" content="Free JSON5 formatter, validator, and converter. Format JSON5 with comments, trailing commas, unquoted keys, hex numbers, and more. Convert to standard JSON instantly.">
  <meta name="keywords" content="json5 formatter, json5 validator, json5 to json, json5 converter, json5 online, format json5, json with comments, relaxed json">
  <link rel="canonical" href="https://jsonsuit.com/json5">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/json5">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/json5">
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON5 Formatter & Validator - Convert JSON5 to JSON">
  <meta property="og:description" content="Format and validate JSON5 with comments, trailing commas, unquoted keys. Convert to standard JSON instantly.">
  <meta property="og:url" content="https://jsonsuit.com/json5">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON5 Formatter & Validator">
  <meta name="twitter:description" content="Format JSON5 with comments, trailing commas, unquoted keys. Convert to standard JSON.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSON5 Formatter & Validator","url":"https://jsonsuit.com/json5","description":"Format and validate JSON5 with comments, trailing commas, unquoted keys, hex numbers. Convert to standard JSON.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSON5 Formatter & Validator","item":"https://jsonsuit.com/json5"}]}</script>
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <link rel="icon" type="image/svg+xml" href="assets/icons/icon-192.svg">
</head>
<body class="nav-ready">
  <noscript><div class="noscript-msg"><h2>JavaScript Required</h2><p>This tool requires JavaScript.</p></div></noscript>
  
  <?php $activePage = 'json5'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>📄 JSON5 Formatter & Validator</h1>
      <p>Format, validate, and convert JSON5 to standard JSON. Supports comments, trailing commas, unquoted keys, hex numbers, and more.</p>
    </div>

    <div class="drop-zone" id="dropZone">
      📂 Drag & drop a .json5, .jsonc, or .json file here
      <input type="file" accept=".json,.json5,.jsonc,.txt">
    </div>

    <!-- Mode Tabs -->
    <div class="mode-tabs">
      <button class="mode-tab active" data-mode="format" onclick="switchMode('format')">Format JSON5</button>
      <button class="mode-tab" data-mode="convert" onclick="switchMode('convert')">Convert to JSON</button>
      <button class="mode-tab" data-mode="minify" onclick="switchMode('minify')">Minify</button>
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" id="actionBtn" onclick="doProcess()">✨ Format JSON5</button>
      <button class="btn btn-outline" onclick="doCopy()">📋 Copy</button>
      <button class="btn btn-outline" onclick="doDownload()">⬇ Download</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Load Sample</button>
    </div>

    <div class="options-row">
      <label class="checkbox-label">
        <input type="checkbox" id="autoProcess" checked> 
        Auto-process on input
      </label>
      <div class="option-group">
        <label>Indent:</label>
        <select id="indentSize" onchange="doProcess()">
          <option value="2" selected>2 spaces</option>
          <option value="4">4 spaces</option>
          <option value="tab">Tab</option>
        </select>
      </div>
    </div>

    <div id="status" class="status"></div>

    <div id="editorContainer" class="split-view">
      <div class="panel">
        <div class="panel-header">
          <span>JSON5 Input</span>
          <span class="meta" id="inputMeta">0 chars</span>
        </div>
        <div class="panel-body"><textarea id="input" placeholder="Paste your JSON5 here...
{
  // Single-line comment
  name: 'JSON5',  // unquoted key, single quotes
  version: 1.0,
  features: [
    'comments',
    'trailing commas',
    'hex numbers',
  ],  // trailing comma allowed
  /* Multi-line
     comment */
  hexColor: 0xFF00FF,
  infinity: Infinity,
  nan: NaN,
}"></textarea></div>
      </div>
      <div class="panel">
        <div class="panel-header">
          <span id="outputLabel">Formatted JSON5</span>
          <span class="meta" id="outputMeta">0 chars</span>
        </div>
        <div class="panel-body"><textarea id="output" readonly placeholder="Formatted output will appear here..."></textarea></div>
      </div>
    </div>

    <!-- JSON5 Features Reference -->
    <section class="seo-content" style="margin-top:2rem">
      <h2>What is JSON5?</h2>
      <p>JSON5 is an extension of JSON that aims to be easier to write and maintain by hand. It's not a replacement for JSON but rather a superset that allows for a more relaxed, human-friendly syntax while remaining fully compatible with JavaScript object literals.</p>
      
      <h2>JSON5 Features</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem;margin:1.5rem 0">
        <div class="feature-card" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.25rem">
          <h3 style="font-size:1rem;margin-bottom:.75rem;display:flex;align-items:center;gap:.5rem">💬 Comments</h3>
          <pre style="background:var(--bg);padding:.75rem;border-radius:6px;font-size:.85rem;overflow-x:auto"><code>// Single-line comment
/* Multi-line
   comment */</code></pre>
        </div>
        
        <div class="feature-card" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.25rem">
          <h3 style="font-size:1rem;margin-bottom:.75rem;display:flex;align-items:center;gap:.5rem">🔑 Unquoted Keys</h3>
          <pre style="background:var(--bg);padding:.75rem;border-radius:6px;font-size:.85rem;overflow-x:auto"><code>{
  name: "value",
  $price: 99,
  _private: true
}</code></pre>
        </div>
        
        <div class="feature-card" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.25rem">
          <h3 style="font-size:1rem;margin-bottom:.75rem;display:flex;align-items:center;gap:.5rem">✂️ Trailing Commas</h3>
          <pre style="background:var(--bg);padding:.75rem;border-radius:6px;font-size:.85rem;overflow-x:auto"><code>{
  "items": [
    "one",
    "two",
    "three",  // OK!
  ],
}</code></pre>
        </div>
        
        <div class="feature-card" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.25rem">
          <h3 style="font-size:1rem;margin-bottom:.75rem;display:flex;align-items:center;gap:.5rem">🔤 Single Quotes</h3>
          <pre style="background:var(--bg);padding:.75rem;border-radius:6px;font-size:.85rem;overflow-x:auto"><code>{
  'single': 'quotes',
  "mixed": 'allowed'
}</code></pre>
        </div>
        
        <div class="feature-card" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.25rem">
          <h3 style="font-size:1rem;margin-bottom:.75rem;display:flex;align-items:center;gap:.5rem">🔢 Special Numbers</h3>
          <pre style="background:var(--bg);padding:.75rem;border-radius:6px;font-size:.85rem;overflow-x:auto"><code>{
  hex: 0xDEADBEEF,
  infinity: Infinity,
  negInfinity: -Infinity,
  nan: NaN,
  leadingDot: .5,
  trailingDot: 5.
}</code></pre>
        </div>
        
        <div class="feature-card" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.25rem">
          <h3 style="font-size:1rem;margin-bottom:.75rem;display:flex;align-items:center;gap:.5rem">📝 Multi-line Strings</h3>
          <pre style="background:var(--bg);padding:.75rem;border-radius:6px;font-size:.85rem;overflow-x:auto"><code>{
  multiline: "Line 1\
Line 2\
Line 3"
}</code></pre>
        </div>
      </div>

      <h2>JSON5 vs JSON vs JSONC</h2>
      <div class="table-wrap" style="margin:1rem 0">
        <table>
          <thead>
            <tr>
              <th>Feature</th>
              <th>JSON</th>
              <th>JSONC</th>
              <th>JSON5</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Comments</td><td>❌</td><td>✅</td><td>✅</td></tr>
            <tr><td>Trailing commas</td><td>❌</td><td>✅</td><td>✅</td></tr>
            <tr><td>Unquoted keys</td><td>❌</td><td>❌</td><td>✅</td></tr>
            <tr><td>Single quotes</td><td>❌</td><td>❌</td><td>✅</td></tr>
            <tr><td>Hex numbers</td><td>❌</td><td>❌</td><td>✅</td></tr>
            <tr><td>Infinity/NaN</td><td>❌</td><td>❌</td><td>✅</td></tr>
            <tr><td>Multi-line strings</td><td>❌</td><td>❌</td><td>✅</td></tr>
            <tr><td>Leading/trailing decimals</td><td>❌</td><td>❌</td><td>✅</td></tr>
          </tbody>
        </table>
      </div>

      <h2>Common Use Cases</h2>
      <ul>
        <li><strong>Configuration files</strong> — Human-readable config with comments for documentation</li>
        <li><strong>Data fixtures</strong> — Test data that's easy to maintain and modify</li>
        <li><strong>API mocking</strong> — Quick prototyping with relaxed syntax</li>
        <li><strong>Build tool configs</strong> — Babel, webpack, and other tools support JSON5</li>
      </ul>

      <h2>Related Tools</h2>
      <div class="tools-grid" style="margin-top:1rem;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:.75rem">
        <a href="jsonc-to-json" class="panel tool-card" style="text-decoration:none;padding:1rem">
          <h3 style="font-size:.95rem;margin-bottom:.25rem">📝 JSONC → JSON</h3>
          <p style="color:var(--muted);font-size:.82rem">Strip comments from JSONC files.</p>
        </a>
        <a href="json-formatter" class="panel tool-card" style="text-decoration:none;padding:1rem">
          <h3 style="font-size:.95rem;margin-bottom:.25rem">✨ JSON Formatter</h3>
          <p style="color:var(--muted);font-size:.82rem">Format and validate standard JSON.</p>
        </a>
        <a href="fix-json" class="panel tool-card" style="text-decoration:none;padding:1rem">
          <h3 style="font-size:.95rem;margin-bottom:.25rem">🔧 Fix JSON</h3>
          <p style="color:var(--muted);font-size:.82rem">Auto-repair broken JSON syntax.</p>
        </a>
      </div>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/json5.js"></script>
</body>
</html>
