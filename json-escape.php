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
  <title>JSON Escape & Unescape Online - Stringify JSON | JSON Suite</title>
  <meta name="description" content="Free JSON escape and unescape tool. Escape JSON for embedding in strings, unescape stringified JSON, and stringify JSON objects. 100% client-side.">
  <meta name="keywords" content="json escape, json unescape, json stringify, escape json online, unescape json, json string escape, json string converter">
  <link rel="canonical" href="https://jsonsuit.com/json-escape">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/json-escape">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/json-escape">
  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON Escape & Unescape - Stringify JSON Online">
  <meta property="og:description" content="Escape JSON for embedding in strings or unescape stringified JSON. Free online tool that runs 100% in your browser.">
  <meta property="og:url" content="https://jsonsuit.com/json-escape">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON Escape & Unescape - Stringify JSON">
  <meta name="twitter:description" content="Escape JSON for strings or unescape stringified JSON. Free online tool.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <!-- Schema.org -->
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSON Escape & Unescape","url":"https://jsonsuit.com/json-escape","description":"Escape JSON for embedding in strings or unescape stringified JSON back to readable format.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"browserRequirements":"Requires a modern web browser"}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSON Escape & Unescape","item":"https://jsonsuit.com/json-escape"}]}</script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <link rel="icon" type="image/svg+xml" href="assets/icons/icon-192.svg">
</head>
<body class="nav-ready">
  <noscript><div class="noscript-msg"><h2>JavaScript Required</h2><p>This tool requires JavaScript to run. Please enable it in your browser settings.</p></div></noscript>
  
  <?php $activePage = 'escape'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>🔐 JSON Escape & Unescape</h1>
      <p>Escape JSON for embedding in strings, or unescape stringified JSON back to readable format.</p>
    </div>

    <div class="drop-zone" id="dropZone">
      📂 Drag & drop a file here, or click to browse
      <input type="file" accept=".json,.txt">
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="doEscape()">🔒 Escape</button>
      <button class="btn btn-primary" onclick="doUnescape()">🔓 Unescape</button>
      <button class="btn btn-outline" onclick="doStringify()">📝 Stringify</button>
      <button class="btn btn-outline" onclick="swapPanels()">⇄ Swap</button>
      <button class="btn btn-outline" onclick="doCopy()">📋 Copy</button>
      <button class="btn btn-outline" onclick="doDownload()">⬇ Download</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 JSON Sample</button>
      <button class="btn-ghost" onclick="loadEscapedSample()">📝 Escaped Sample</button>
    </div>

    <div class="options-row">
      <label>Stringify mode: 
        <select id="stringifyMode" class="select-input">
          <option value="compact">Compact (single line)</option>
          <option value="pretty">Pretty (with newlines)</option>
          <option value="singleline">Single-line escaped</option>
        </select>
      </label>
    </div>

    <div id="status" class="status"></div>

    <div id="editorContainer" class="split-view">
      <div class="panel">
        <div class="panel-header"><span>Input</span><span class="meta" id="inputMeta"></span></div>
        <div class="panel-body"><textarea id="input" placeholder="Paste your JSON or escaped string here..."></textarea></div>
      </div>
      <div class="panel">
        <div class="panel-header"><span>Output</span><span class="meta" id="outputMeta"></span></div>
        <div class="panel-body"><textarea id="output" readonly placeholder="Result will appear here..."></textarea></div>
      </div>
    </div>

    <!-- SEO Content -->
    <section class="seo-content">
      <h2>What is JSON Escaping?</h2>
      <p>JSON escaping converts a JSON object or string into a format that can be safely embedded inside another string. Special characters like quotes, backslashes, and newlines are escaped with backslash sequences.</p>
      
      <h2>Common Escape Sequences</h2>
      <table class="info-table">
        <thead>
          <tr><th>Character</th><th>Escaped</th><th>Description</th></tr>
        </thead>
        <tbody>
          <tr><td>"</td><td>\"</td><td>Double quote</td></tr>
          <tr><td>\</td><td>\\</td><td>Backslash</td></tr>
          <tr><td>Newline</td><td>\n</td><td>Line feed</td></tr>
          <tr><td>Tab</td><td>\t</td><td>Horizontal tab</td></tr>
          <tr><td>Carriage return</td><td>\r</td><td>Carriage return</td></tr>
        </tbody>
      </table>

      <h2>When to Use</h2>
      <ul>
        <li><strong>Embedding in code</strong> — Store JSON as a string variable</li>
        <li><strong>API payloads</strong> — Send JSON inside JSON</li>
        <li><strong>Database storage</strong> — Store JSON in text columns</li>
        <li><strong>Configuration files</strong> — Embed JSON in shell scripts</li>
      </ul>

      <h2>Escape vs Stringify</h2>
      <p><strong>Escape</strong> adds quotes and escapes special characters, making the entire JSON a valid string literal. <strong>Stringify</strong> (JSON.stringify) converts a JavaScript object to a JSON string, then optionally escapes it for embedding.</p>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/json-escape.js"></script>
</body>
</html>
