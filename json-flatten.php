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
  <title>JSON Flatten & Unflatten - Dot Notation Converter | JSON Suite</title>
  <meta name="description" content="Free JSON flatten and unflatten tool. Convert nested JSON to flat dot notation and back. Perfect for analytics, CSV export, and NoSQL databases. 100% client-side.">
  <meta name="keywords" content="json flatten, json unflatten, json to dot notation, nested json, flat json, json converter, json to csv">
  <link rel="canonical" href="https://jsonsuit.com/json-flatten">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/json-flatten">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/json-flatten">
  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON Flatten & Unflatten - Dot Notation Converter">
  <meta property="og:description" content="Convert nested JSON to flat dot notation and back. Free online tool that runs 100% in your browser.">
  <meta property="og:url" content="https://jsonsuit.com/json-flatten">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON Flatten & Unflatten Tool">
  <meta name="twitter:description" content="Convert nested JSON to dot notation. Free online tool.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <!-- Schema.org -->
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSON Flatten & Unflatten","url":"https://jsonsuit.com/json-flatten","description":"Convert nested JSON to flat dot notation and back.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"browserRequirements":"Requires a modern web browser"}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSON Flatten & Unflatten","item":"https://jsonsuit.com/json-flatten"}]}</script>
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
  
  <?php $activePage = 'flatten'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>📋 JSON Flatten & Unflatten</h1>
      <p>Convert nested JSON to flat dot notation, or unflatten back to nested structure.</p>
    </div>

    <div class="drop-zone" id="dropZone">
      📂 Drag & drop a .json file here, or click to browse
      <input type="file" accept=".json,.txt">
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="doFlatten()">⬇️ Flatten</button>
      <button class="btn btn-primary" onclick="doUnflatten()">⬆️ Unflatten</button>
      <button class="btn btn-outline" onclick="swapPanels()">⇄ Swap</button>
      <button class="btn btn-outline" onclick="doCopy()">📋 Copy</button>
      <button class="btn btn-outline" onclick="doDownload()">⬇ Download</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Nested Sample</button>
      <button class="btn-ghost" onclick="loadFlatSample()">📝 Flat Sample</button>
    </div>

    <div class="options-row">
      <label>Delimiter: 
        <select id="delimiter" class="select-input">
          <option value=".">Dot (.)</option>
          <option value="/">Slash (/)</option>
          <option value="_">Underscore (_)</option>
          <option value="__">Double underscore (__)</option>
        </select>
      </label>
      <label class="checkbox-label">
        <input type="checkbox" id="flattenArrays" checked> 
        Flatten arrays (use [0], [1], etc.)
      </label>
      <label class="checkbox-label">
        <input type="checkbox" id="keepEmptyObjects"> 
        Keep empty objects/arrays
      </label>
    </div>

    <div id="status" class="status"></div>

    <div id="editorContainer" class="split-view">
      <div class="panel">
        <div class="panel-header"><span>Input JSON</span><span class="meta" id="inputMeta"></span></div>
        <div class="panel-body"><textarea id="input" placeholder="Paste nested or flat JSON here..."></textarea></div>
      </div>
      <div class="panel">
        <div class="panel-header"><span>Output</span><span class="meta" id="outputMeta"></span></div>
        <div class="panel-body"><textarea id="output" readonly placeholder="Result will appear here..."></textarea></div>
      </div>
    </div>

    <!-- SEO Content -->
    <section class="seo-content">
      <h2>What is JSON Flattening?</h2>
      <p>JSON flattening converts nested objects into a flat structure using dot notation. For example, <code>{"user": {"name": "John"}}</code> becomes <code>{"user.name": "John"}</code>.</p>
      
      <h2>Examples</h2>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin:1rem 0">
        <div>
          <strong>Nested (Original)</strong>
          <pre style="background:var(--surface);padding:1rem;border-radius:8px;font-size:.85rem;overflow-x:auto">{
  "user": {
    "name": "John",
    "address": {
      "city": "NYC"
    }
  }
}</pre>
        </div>
        <div>
          <strong>Flattened</strong>
          <pre style="background:var(--surface);padding:1rem;border-radius:8px;font-size:.85rem;overflow-x:auto">{
  "user.name": "John",
  "user.address.city": "NYC"
}</pre>
        </div>
      </div>

      <h2>Use Cases</h2>
      <ul>
        <li><strong>CSV/Excel export</strong> — Flat JSON converts cleanly to tabular formats</li>
        <li><strong>Analytics</strong> — Many analytics tools prefer flat data</li>
        <li><strong>Search indexing</strong> — Elasticsearch and similar tools index flat structures better</li>
        <li><strong>Form data</strong> — HTML forms naturally produce flat key-value pairs</li>
        <li><strong>NoSQL databases</strong> — Some NoSQL stores work better with flat documents</li>
      </ul>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/json-flatten.js"></script>
</body>
</html>
