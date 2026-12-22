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
  <title>JSONC to JSON Converter - Remove Comments Online | JSON Suite</title>
  <meta name="description" content="Free JSONC to JSON converter. Strip comments and trailing commas from JSONC, JSON5, and jsonc files. Convert to valid JSON instantly. 100% client-side.">
  <meta name="keywords" content="jsonc to json, json5 to json, remove json comments, strip comments json, jsonc converter, json with comments, tsconfig json">
  <link rel="canonical" href="https://jsonsuit.com/jsonc-to-json">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/jsonc-to-json">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/jsonc-to-json">
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSONC to JSON - Remove Comments from JSON">
  <meta property="og:description" content="Convert JSONC/JSON5 to valid JSON by stripping comments and trailing commas. Free online tool.">
  <meta property="og:url" content="https://jsonsuit.com/jsonc-to-json">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSONC to JSON Converter">
  <meta name="twitter:description" content="Strip comments and trailing commas from JSONC/JSON5. Free online tool.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSONC to JSON Converter","url":"https://jsonsuit.com/jsonc-to-json","description":"Convert JSONC and JSON5 to valid JSON by removing comments and trailing commas.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSONC to JSON Converter","item":"https://jsonsuit.com/jsonc-to-json"}]}</script>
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
  
  <?php $activePage = 'jsonc'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>📝 JSONC to JSON Converter</h1>
      <p>Strip comments and trailing commas from JSONC, JSON5, and config files to get valid JSON.</p>
    </div>

    <div class="drop-zone" id="dropZone">
      📂 Drag & drop a .jsonc, .json5, or config file here
      <input type="file" accept=".json,.jsonc,.json5,.txt">
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="doConvert()">🔄 Convert to JSON</button>
      <button class="btn btn-outline" onclick="doCopy()">📋 Copy</button>
      <button class="btn btn-outline" onclick="doDownload()">⬇ Download</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Load Sample</button>
    </div>

    <div class="options-row">
      <label class="checkbox-label">
        <input type="checkbox" id="formatOutput" checked> 
        Pretty print output
      </label>
      <label class="checkbox-label">
        <input type="checkbox" id="preserveOrder" checked> 
        Preserve key order
      </label>
    </div>

    <div id="status" class="status"></div>

    <div id="editorContainer" class="split-view">
      <div class="panel">
        <div class="panel-header"><span>JSONC / JSON5 Input</span><span class="meta" id="inputMeta"></span></div>
        <div class="panel-body"><textarea id="input" placeholder="Paste your JSONC or JSON5 with comments here..."></textarea></div>
      </div>
      <div class="panel">
        <div class="panel-header"><span>Valid JSON Output</span><span class="meta" id="outputMeta"></span></div>
        <div class="panel-body"><textarea id="output" readonly placeholder="Clean JSON will appear here..."></textarea></div>
      </div>
    </div>

    <section class="seo-content">
      <h2>What is JSONC?</h2>
      <p>JSONC (JSON with Comments) is a superset of JSON that allows single-line (<code>//</code>) and multi-line (<code>/* */</code>) comments. It's commonly used in configuration files like <code>tsconfig.json</code>, <code>.vscode/settings.json</code>, and <code>eslint.json</code>.</p>
      
      <h2>What Gets Removed?</h2>
      <ul>
        <li><strong>Single-line comments</strong> — <code>// This is a comment</code></li>
        <li><strong>Multi-line comments</strong> — <code>/* Block comment */</code></li>
        <li><strong>Trailing commas</strong> — <code>{"a": 1, "b": 2,}</code> → <code>{"a": 1, "b": 2}</code></li>
        <li><strong>Single quotes</strong> — Converted to double quotes (JSON5 feature)</li>
        <li><strong>Unquoted keys</strong> — Quoted properly (JSON5 feature)</li>
      </ul>

      <h2>Common Use Cases</h2>
      <ul>
        <li>Converting <code>tsconfig.json</code> for programmatic parsing</li>
        <li>Processing VS Code settings files</li>
        <li>Cleaning ESLint/Prettier configs for tools that don't support comments</li>
        <li>Preparing JSON for APIs that require strict JSON</li>
      </ul>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/jsonc-to-json.js"></script>
</body>
</html>
