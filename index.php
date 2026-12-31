<?php
// Cache control - prevent stale responses
header('Cache-Control: no-cache, must-revalidate');
header('X-Agent-Ready: jsonsuit-v2');

// RFC 8288 Link headers for agent discovery
header('Link: </llms.txt>; rel="describedby"; type="text/plain"; title="LLM-friendly site summary"', false);
header('Link: </index.md>; rel="alternate"; type="text/markdown"; title="Markdown version"', false);
header('Link: </.well-known/mcp/server-card.json>; rel="service-desc"; type="application/json"; title="MCP Server Card"', false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <script>!function(){var t=localStorage.getItem("theme"),d=window.matchMedia("(prefers-color-scheme: dark)").matches;if(t==="dark"||(t===null&&d))document.documentElement.classList.add("dark")}()</script>
  <script>
    // Force service worker update on version change
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.getRegistrations().then(function(registrations) {
        var swVersion = localStorage.getItem('sw-version');
        if (swVersion !== '26') {
          registrations.forEach(function(registration) {
            registration.unregister();
          });
          caches.keys().then(function(names) {
            names.forEach(function(name) { caches.delete(name); });
          });
          localStorage.setItem('sw-version', '26');
          if (swVersion) location.reload();
        }
      });
    }
  </script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="index, follow">
  <meta name="author" content="JSON Suite">
  <meta name="ahrefs-site-verification" content="dd19a2bfa55dba16d2b232942270970efe8b458227ea0c0efba1ecd3a39bf39c">
  <meta name="google-site-verification" content="sFiPhoEOeRRlIrrNFRYqI8suTw6piuoGfvI9Sxk1z6s">
  <title>JSON Suite - Free JSON Formatter, Validator & Converter</title>
  <meta name="description" content="Free JSON tools for developers. Format, validate, compare, fix and convert JSON. Runs 100% in your browser. No data sent to any server.">
  <meta name="keywords" content="json formatter, json validator, json to csv, csv to json, json compare, json diff, json to excel, json to xml, json to yaml, fix json, json tree viewer, online json tools, json suite">
  <link rel="canonical" href="https://jsonsuit.com/">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/">
  <!-- Agent discovery links -->
  <link rel="alternate" type="text/markdown" href="/index.md" title="Markdown version">
  <link rel="describedby" type="text/plain" href="/llms.txt" title="LLM-friendly site summary">
  <link rel="service-desc" type="application/json" href="/.well-known/mcp/server-card.json" title="MCP Server Card">
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON Suite - Free Online JSON Formatter, Validator, Converter & Compare">
  <meta property="og:description" content="Free online JSON tools for developers. Format, validate, compare, fix, and convert JSON. 100% browser-based, zero data collection.">
  <meta property="og:url" content="https://jsonsuit.com/">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta property="og:image:alt" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:description" content="Format, validate, compare, fix, and convert JSON online for free. 100% private.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebSite","name":"JSON Suite","url":"https://jsonsuit.com/","description":"Free online JSON tools for developers. Format, validate, compare, fix, and convert JSON."}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg","width":512,"height":512},"sameAs":["https://github.com/faisalusf/json-suite"],"description":"Free online JSON tools for developers. Format, validate, compare, fix, and convert JSON with 100% browser-based processing.","email":"support@jsonsuit.com","contactPoint":[{"@type":"ContactPoint","contactType":"customer support","email":"support@jsonsuit.com","url":"https://jsonsuit.com/contact","availableLanguage":"English","areaServed":"Worldwide"}],"areaServed":"Worldwide","foundingDate":"2024","slogan":"Free, fast, and private JSON tools for developers"}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"JSON Suite - Free JSON Formatter, Validator & Converter","description":"Free JSON tools for developers. Format, validate, compare, fix and convert JSON. Runs 100% in your browser.","url":"https://jsonsuit.com/","datePublished":"2024-01-15","dateModified":"2024-01-15","publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com"},"inLanguage":"en"}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"ItemList","name":"JSON Suite Tools","itemListElement":[{"@type":"ListItem","position":1,"name":"JSON Formatter & Validator","url":"https://jsonsuit.com/json-formatter"},{"@type":"ListItem","position":2,"name":"JSON Compare & Diff","url":"https://jsonsuit.com/json-compare"},{"@type":"ListItem","position":3,"name":"Auto-Fix Invalid JSON","url":"https://jsonsuit.com/fix-json"},{"@type":"ListItem","position":4,"name":"JSON Tree Viewer","url":"https://jsonsuit.com/json-tree"},{"@type":"ListItem","position":5,"name":"JSON to CSV Converter","url":"https://jsonsuit.com/json-csv"},{"@type":"ListItem","position":6,"name":"JSON to XML Converter","url":"https://jsonsuit.com/xml-json"},{"@type":"ListItem","position":7,"name":"JSON to Excel Converter","url":"https://jsonsuit.com/json-to-excel"},{"@type":"ListItem","position":8,"name":"JSON to YAML Converter","url":"https://jsonsuit.com/json-yaml"}]}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Is JSON Suite really free to use?","acceptedAnswer":{"@type":"Answer","text":"Yes, JSON Suite is completely free with no hidden costs, premium tiers, or usage limits. All tools work without registration or sign-up. We sustain the service through non-intrusive advertising."}},{"@type":"Question","name":"Is my JSON data safe and private?","acceptedAnswer":{"@type":"Answer","text":"Your data never leaves your browser. All processing happens client-side using JavaScript - we don't have servers that receive, store, or transmit your JSON. This makes JSON Suite safe for sensitive data like API keys, authentication tokens, and private configurations."}},{"@type":"Question","name":"What is the maximum JSON file size I can process?","acceptedAnswer":{"@type":"Answer","text":"Most tools handle JSON files up to 10MB comfortably. Performance depends on your browser and device resources. For very large files exceeding this limit, we recommend processing in chunks or using command-line tools like jq."}},{"@type":"Question","name":"Does JSON Suite work offline without internet?","acceptedAnswer":{"@type":"Answer","text":"Yes, JSON Suite is a Progressive Web App (PWA). After your first visit, all tools are cached locally and work without an internet connection. You can also install it as a standalone app on desktop or mobile devices."}},{"@type":"Question","name":"How do I format JSON online?","acceptedAnswer":{"@type":"Answer","text":"Paste your JSON into our JSON Formatter, and it will instantly pretty-print it with proper indentation and syntax highlighting. You can also minify, validate, and download the result - all in one tool."}},{"@type":"Question","name":"Can I fix invalid or broken JSON automatically?","acceptedAnswer":{"@type":"Answer","text":"Yes, our Auto-Fix JSON tool repairs common syntax errors including missing commas, single quotes, trailing commas, and unquoted keys. It can convert JavaScript objects to valid JSON automatically."}},{"@type":"Question","name":"How do I convert JSON to CSV or Excel?","acceptedAnswer":{"@type":"Answer","text":"Use our JSON to CSV converter or JSON to Excel converter. Paste your JSON array, preview the table, and download as CSV or XLSX. Nested objects are automatically flattened into columns."}}]}</script>
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f7f8fc;--surface:#fff;--border:#e5e7eb;--text:#1a1a2e;--muted:#4b5563;--accent:#6366f1;--radius:16px;--radius-sm:10px;--gradient:linear-gradient(135deg,#6366f1 0%,#8b5cf6 50%,#a855f7 100%);--accent-light:#eef2ff}html{font-size:15px;overscroll-behavior:none}@font-face{font-family:'Inter-Fallback';src:local('Arial');ascent-override:90%;descent-override:22%;line-gap-override:0%;size-adjust:107%}body{font-family:'Inter','Inter-Fallback',system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column}html.dark,body.dark{--bg:#0a0b0f;--surface:#13151c;--border:#1e2028;--text:#e8eaed;--muted:#9ca3af;--accent-light:rgba(99,102,241,.15)}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:rgba(255,255,255,.9);backdrop-filter:blur(12px);border-bottom:1px solid var(--border);padding:0 2rem;display:flex;align-items:center;gap:1.5rem;position:sticky;top:0;z-index:100;min-height:60px;flex-wrap:wrap}html.dark .navbar,body.dark .navbar{background:rgba(19,21,28,.9)}.navbar .logo{font-size:1.35rem;font-weight:800;color:var(--text);text-decoration:none;padding:1rem 0;letter-spacing:-.03em;display:flex;align-items:center;gap:.5rem}.navbar .logo span{background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}.nav-links{display:flex;gap:4px;flex-wrap:wrap;align-items:center}.nav-links a{padding:.6rem 1rem;border-radius:var(--radius-sm);font-size:.875rem;font-weight:500;color:var(--muted);text-decoration:none;transition:all .2s}.nav-links a:hover{background:var(--accent-light);color:var(--accent)}.nav-links a.active{background:var(--gradient);color:#fff}.theme-toggle{margin-left:auto;background:var(--surface);border:2px solid var(--border);color:var(--muted);padding:.5rem .85rem;border-radius:var(--radius-sm);cursor:pointer;font-size:.85rem;font-weight:600}.theme-toggle:hover{border-color:var(--accent);color:var(--accent)}.mobile-menu{display:none}@media(max-width:768px){.nav-links{display:none}.mobile-menu{display:block}}.container{max-width:1200px;margin:0 auto;padding:2rem;flex:1;width:100%}.hero{text-align:center;padding:4rem 1.5rem 3rem;background:linear-gradient(180deg,rgba(99,102,241,.03) 0%,transparent 100%)}.hero h1{font-size:2.75rem;font-weight:800;margin-bottom:.75rem;letter-spacing:-.04em;line-height:1.15}.hero h1 span{background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}.hero p{color:var(--muted);max-width:560px;margin:0 auto 1rem;font-size:1.15rem;line-height:1.6}.category-tabs{display:flex;gap:.5rem;flex-wrap:wrap;justify-content:center;margin:2rem 0 1.5rem;padding:0 1rem}.category-tab{padding:.6rem 1.25rem;border-radius:var(--radius);font-size:.9rem;font-weight:600;cursor:pointer;background:var(--surface);border:2px solid var(--border);color:var(--muted);transition:all .25s}.category-tab:hover{border-color:var(--accent);color:var(--accent)}.category-tab.active{background:var(--gradient);color:#fff;border-color:transparent;box-shadow:0 4px 12px rgba(99,102,241,.3)}@media(max-width:768px){.hero h1{font-size:2rem}.hero p{font-size:1rem}}</style>
  <link rel="preload" href="assets/css/style.css?v=30" as="style">
  <link rel="icon" href="favicon.ico" sizes="32x32">
  <link rel="icon" type="image/svg+xml" href="assets/icons/icon-192.svg">
  <link rel="stylesheet" href="assets/css/style.css?v=30">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=optional">
  <!-- WebMCP: Register tools for AI agents on page load -->
  <script src="assets/js/webmcp.js?v=3"></script>
</head>
<body class="nav-ready">
  <noscript>
    <div class="noscript-msg">
      <h2>JavaScript Required</h2>
      <p>JSON Suite tools run entirely in your browser and require JavaScript to function. Please enable JavaScript in your browser settings to use our free JSON formatter, validator, converter, and comparison tools.</p>
    </div>
  </noscript>

  <?php $activePage = 'home'; include 'includes/navbar.php'; ?>

  <!-- WebMCP Tool Annotations (hidden forms for agent discovery) -->
  <div id="webmcp-tools" style="display:none" aria-hidden="true">
    <form toolname="format_json" tooldescription="Format and validate JSON with pretty-printing and syntax highlighting">
      <textarea name="json" description="JSON string to format"></textarea>
      <input type="number" name="indent" value="2" description="Spaces for indentation">
    </form>
    <form toolname="validate_json" tooldescription="Validate JSON syntax and report errors with line numbers">
      <textarea name="json" description="JSON string to validate"></textarea>
    </form>
    <form toolname="fix_json" tooldescription="Automatically repair broken JSON - fixes missing commas, quotes, brackets, unquoted keys">
      <textarea name="json" description="Broken JSON to fix"></textarea>
    </form>
    <form toolname="compare_json" tooldescription="Compare two JSON objects and show differences">
      <textarea name="json1" description="First JSON"></textarea>
      <textarea name="json2" description="Second JSON"></textarea>
    </form>
    <form toolname="json_to_csv" tooldescription="Convert JSON array to CSV format with nested object flattening">
      <textarea name="json" description="JSON array to convert"></textarea>
    </form>
    <form toolname="base64_encode" tooldescription="Encode text to Base64">
      <textarea name="text" description="Text to encode"></textarea>
    </form>
    <form toolname="base64_decode" tooldescription="Decode Base64 to text">
      <textarea name="base64" description="Base64 to decode"></textarea>
    </form>
    <form toolname="decode_jwt" tooldescription="Decode JWT token and extract header, payload, expiry">
      <input type="text" name="token" description="JWT token to decode">
    </form>
  </div>

  <div class="container" id="main-content" role="main">
    <!-- Hero Section -->
    <div class="hero">
      <h1>Every tool you need to work with <span>JSON</span></h1>
      <p>Format, validate, compare, fix, and convert JSON - 100% free, 100% private, runs entirely in your browser.</p>
    </div>

    <!-- Category Filter Tabs -->
    <div class="category-tabs">
      <button class="category-tab active" data-category="all">All Tools</button>
      <button class="category-tab" data-category="format">Format</button>
      <button class="category-tab" data-category="convert">Convert</button>
      <button class="category-tab" data-category="developer">Developer</button>
      <button class="category-tab" data-category="ai">AI Tools</button>
    </div>

    <!-- Tools Grid -->
    <div class="tools-grid" id="toolsGrid">
      <!-- Formatter & Validator -->
      <a href="json-formatter" class="panel tool-card" data-category="format">
        <div class="panel-header">Format & Validate</div>
        <div class="card-content">
          <span class="card-icon">✨</span>
          <span class="card-badge popular">⭐ Most Popular</span>
          <h2>JSON Formatter & Validator</h2>
          <p>Pretty-print, minify, and validate JSON with syntax highlighting and instant error detection.</p>
        </div>
      </a>

      <!-- Compare & Diff -->
      <a href="json-compare" class="panel tool-card" data-category="format">
        <div class="panel-header">Compare</div>
        <div class="card-content">
          <span class="card-icon">🔍</span>
          <h2>JSON Compare & Diff</h2>
          <p>Compare two JSON objects side-by-side with color-coded difference highlighting.</p>
        </div>
      </a>

      <!-- Auto-Fix -->
      <a href="fix-json" class="panel tool-card" data-category="format">
        <div class="panel-header">Repair</div>
        <div class="card-content">
          <span class="card-icon">🔧</span>
          <span class="card-badge hot">🔥 Hot</span>
          <h2>Auto-Fix Invalid JSON</h2>
          <p>Automatically repair broken JSON — fix missing commas, quotes, brackets, and more.</p>
        </div>
      </a>

      <!-- Tree Viewer -->
      <a href="json-tree" class="panel tool-card" data-category="format">
        <div class="panel-header">Visualize</div>
        <div class="card-content">
          <span class="card-icon">🌳</span>
          <h2>JSON Tree Viewer</h2>
          <p>Explore JSON in an expandable tree with search, path copying, and key/value highlighting.</p>
        </div>
      </a>

      <!-- JSON ↔ CSV -->
      <a href="json-csv" class="panel tool-card" data-category="convert">
        <div class="panel-header">Convert</div>
        <div class="card-content">
          <span class="card-icon">📊</span>
          <h2>JSON ↔ CSV</h2>
          <p>Convert between JSON arrays and CSV in either direction with preview table and download.</p>
        </div>
      </a>

      <!-- JSON ↔ XML -->
      <a href="xml-json" class="panel tool-card" data-category="convert">
        <div class="panel-header">Convert</div>
        <div class="card-content">
          <span class="card-icon">🔄</span>
          <h2>JSON ↔ XML</h2>
          <p>Convert between XML and JSON with attribute support, nested elements, and proper formatting.</p>
        </div>
      </a>

      <!-- JSON → Excel -->
      <a href="json-to-excel" class="panel tool-card" data-category="convert">
        <div class="panel-header">Convert</div>
        <div class="card-content">
          <span class="card-icon">📗</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSON → Excel (XLSX)</h2>
          <p>Convert JSON arrays to Excel files with nested object flattening and instant download.</p>
        </div>
      </a>

      <!-- JSON ↔ YAML -->
      <a href="json-yaml" class="panel tool-card" data-category="convert">
        <div class="panel-header">Convert</div>
        <div class="card-content">
          <span class="card-icon">📦</span>
          <h2>JSON ↔ YAML</h2>
          <p>Convert between JSON and YAML in either direction with proper indentation and type handling.</p>
        </div>
      </a>

      <!-- JSON → TypeScript -->
      <a href="json-to-typescript" class="panel tool-card" data-category="developer">
        <div class="panel-header">Code Gen</div>
        <div class="card-content">
          <span class="card-icon">🔷</span>
          <h2>JSON → TypeScript</h2>
          <p>Generate TypeScript interfaces from JSON with proper types and nested object support.</p>
        </div>
      </a>

      <!-- JSON Schema -->
      <a href="json-schema" class="panel tool-card" data-category="developer">
        <div class="panel-header">Schema</div>
        <div class="card-content">
          <span class="card-icon">📐</span>
          <h2>JSON Schema Generator</h2>
          <p>Generate JSON Schema with types, required fields, and nested definitions.</p>
        </div>
      </a>

      <!-- JSON Grammar -->
      <a href="json-grammar" class="panel tool-card" data-category="developer">
        <div class="panel-header">Learn</div>
        <div class="card-content">
          <span class="card-icon">🚂</span>
          <span class="card-badge new">✨ New</span>
          <h2>Grammar & Syntax Diagrams</h2>
          <p>Interactive railroad diagrams visualizing JSON grammar. See parsing in action.</p>
        </div>
      </a>

      <!-- JWT Decoder -->
      <a href="jwt-decoder" class="panel tool-card" data-category="developer">
        <div class="panel-header">Security</div>
        <div class="card-content">
          <span class="card-icon">🔑</span>
          <span class="card-badge hot">🔥 Hot</span>
          <h2>JWT Decoder</h2>
          <p>Decode and inspect JSON Web Tokens — view header, payload, expiry, and claims.</p>
        </div>
      </a>

      <!-- Base64 -->
      <a href="base64" class="panel tool-card" data-category="developer">
        <div class="panel-header">Encoding</div>
        <div class="card-content">
          <span class="card-icon">🔐</span>
          <h2>Base64 Encode/Decode</h2>
          <p>Encode text to Base64 or decode Base64 back to readable text instantly.</p>
        </div>
      </a>

      <!-- JSON Path -->
      <a href="json-path" class="panel tool-card" data-category="developer">
        <div class="panel-header">Query</div>
        <div class="card-content">
          <span class="card-icon">🔎</span>
          <h2>JSON Path Query</h2>
          <p>Use JSONPath expressions to extract and filter specific data from JSON documents.</p>
        </div>
      </a>

      <!-- JSON Sorter -->
      <a href="json-sorter" class="panel tool-card" data-category="format">
        <div class="panel-header">Organize</div>
        <div class="card-content">
          <span class="card-icon">🔤</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSON Sorter</h2>
          <p>Sort JSON object keys alphabetically (A-Z or Z-A) with recursive nested object support.</p>
        </div>
      </a>

      <!-- JSON Escape -->
      <a href="json-escape" class="panel tool-card" data-category="developer">
        <div class="panel-header">Encode</div>
        <div class="card-content">
          <span class="card-icon">🔐</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSON Escape & Stringify</h2>
          <p>Escape JSON for embedding in strings, or unescape stringified JSON back to readable format.</p>
        </div>
      </a>

      <!-- JSON Search -->
      <a href="json-search" class="panel tool-card" data-category="format">
        <div class="panel-header">Find</div>
        <div class="card-content">
          <span class="card-icon">🔎</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSON Search</h2>
          <p>Search for keys and values anywhere in JSON with full-text search and JSONPath display.</p>
        </div>
      </a>

      <!-- JSON Flatten -->
      <a href="json-flatten" class="panel tool-card" data-category="convert">
        <div class="panel-header">Transform</div>
        <div class="card-content">
          <span class="card-icon">📋</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSON Flatten/Unflatten</h2>
          <p>Convert nested JSON to flat dot notation, or unflatten back to nested structure.</p>
        </div>
      </a>

      <!-- JSONC to JSON -->
      <a href="jsonc-to-json" class="panel tool-card" data-category="convert">
        <div class="panel-header">Convert</div>
        <div class="card-content">
          <span class="card-icon">📝</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSONC → JSON</h2>
          <p>Strip comments and trailing commas from JSONC, JSON5, and config files.</p>
        </div>
      </a>

      <!-- JSON to Code -->
      <a href="json-to-code" class="panel tool-card" data-category="developer">
        <div class="panel-header">Code Gen</div>
        <div class="card-content">
          <span class="card-icon">💻</span>
          <span class="card-badge hot">🔥 Hot</span>
          <h2>JSON → Code (8 Languages)</h2>
          <p>Generate Python, Go, Java, C#, Kotlin, Swift, Rust, PHP code from JSON.</p>
        </div>
      </a>

      <!-- JSON Size Analyzer -->
      <a href="json-size" class="panel tool-card" data-category="developer">
        <div class="panel-header">Analyze</div>
        <div class="card-content">
          <span class="card-icon">📊</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSON Size Analyzer</h2>
          <p>Analyze JSON size, depth, structure complexity, and find the largest nodes.</p>
        </div>
      </a>

      <!-- Token Counter -->
      <a href="token-counter" class="panel tool-card" data-category="ai">
        <div class="panel-header">AI Tools</div>
        <div class="card-content">
          <span class="card-icon">🔢</span>
          <span class="card-badge hot">🔥 Hot</span>
          <h2>LLM Token Counter</h2>
          <p>Estimate tokens and calculate API costs for GPT-4, Claude, Gemini, and other LLMs.</p>
        </div>
      </a>

      <!-- Bulk Convert -->
      <a href="bulk-convert" class="panel tool-card" data-category="convert">
        <div class="panel-header">Batch</div>
        <div class="card-content">
          <span class="card-icon">📁</span>
          <h2>Bulk Convert</h2>
          <p>Upload multiple JSON files and convert them all at once. Download as ZIP.</p>
        </div>
      </a>

      <!-- URL Encode/Decode -->
      <a href="url-encode" class="panel tool-card" data-category="developer">
        <div class="panel-header">Encoding</div>
        <div class="card-content">
          <span class="card-icon">🔗</span>
          <span class="card-badge new">✨ New</span>
          <h2>URL Encode/Decode</h2>
          <p>Encode special characters for URLs or decode percent-encoded strings instantly.</p>
        </div>
      </a>

      <!-- JSON5 Formatter -->
      <a href="json5" class="panel tool-card" data-category="format">
        <div class="panel-header">Format</div>
        <div class="card-content">
          <span class="card-icon">📄</span>
          <span class="card-badge new">✨ New</span>
          <h2>JSON5 Formatter</h2>
          <p>Format and convert JSON5 to standard JSON. Supports comments, trailing commas, unquoted keys.</p>
        </div>
      </a>

      <!-- Free Datasets -->
      <a href="datasets" class="panel tool-card" data-category="developer">
        <div class="panel-header">Data</div>
        <div class="card-content">
          <span class="card-icon">📦</span>
          <span class="card-badge new">✨ New</span>
          <h2>Free JSON Datasets</h2>
          <p>Download sample datasets: countries, currencies, users, products, and more.</p>
        </div>
      </a>
    </div>

    <!-- Trust Section -->
    <div class="trust-section">
      <div class="trust-badge">
        <span class="trust-badge-icon">🔒</span>
        <span>Your data stays on your device</span>
      </div>
      <div class="trust-badge">
        <span class="trust-badge-icon">⚡</span>
        <span>No server processing</span>
      </div>
      <div class="trust-badge">
        <span class="trust-badge-icon">🌐</span>
        <span>Works offline (PWA)</span>
      </div>
      <div class="trust-badge">
        <span class="trust-badge-icon">💯</span>
        <span>100% Free forever</span>
      </div>
    </div>

    <!-- Educational Content Section -->
    <div class="content-section" style="margin-top:3.5rem">
      <h2 style="font-size:1.75rem;font-weight:800;margin-bottom:1.5rem;text-align:center;letter-spacing:-.02em">Understanding JSON: The Developer's Guide</h2>
      
      <div class="content-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:2rem;margin-top:2rem">
        
        <div class="content-block" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem">
          <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem">📘 What is JSON?</h3>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem">JSON (JavaScript Object Notation) is a lightweight, text-based data format that has become the standard for data exchange on the web. Despite its JavaScript origins, JSON is language-independent and supported by virtually every programming language including Python, Java, C#, Go, Ruby, and PHP — as defined in the <a href="https://ecma-international.org/publications-and-standards/standards/ecma-404/" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">ECMA-404 standard</a>.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem">Created by <a href="https://www.crockford.com/json" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">Douglas Crockford</a> in the early 2000s, JSON was designed as a simpler alternative to XML. Its human-readable syntax and minimal overhead made it the preferred format for REST APIs, configuration files, and data storage. The format is also standardized as <a href="https://datatracker.ietf.org/doc/html/rfc8259" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">RFC 8259</a> by the IETF.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8">JSON supports six data types: strings, numbers, booleans, null, arrays, and objects. These building blocks can represent virtually any data structure, from simple key-value pairs to complex nested hierarchies.</p>
          <a href="blog/what-is-json" style="display:inline-block;margin-top:1rem;font-size:.9rem;font-weight:600;color:var(--accent)">Read the full guide →</a>
        </div>

        <div class="content-block" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem">
          <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem">🔧 Common JSON Errors & How to Fix Them</h3>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem">Working with JSON often means encountering syntax errors. The most common mistakes include trailing commas after the last element, using single quotes instead of double quotes, unquoted property names, and missing or mismatched brackets.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem">Unlike JavaScript objects, JSON has strict rules defined in the <a href="https://www.json.org/json-en.html" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">official JSON specification</a>: all strings must use double quotes, no comments are allowed, and no trailing commas. A single misplaced character can break an entire document.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8">Our <a href="fix-json" style="color:var(--accent);font-weight:600">Auto-Fix JSON tool</a> automatically repairs these common errors, converting invalid JavaScript objects to valid JSON and fixing structural problems that would otherwise require manual debugging.</p>
          <a href="blog/common-json-errors" style="display:inline-block;margin-top:1rem;font-size:.9rem;font-weight:600;color:var(--accent)">Learn about JSON errors →</a>
        </div>

        <div class="content-block" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem">
          <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem">🔄 JSON vs XML vs YAML</h3>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem">JSON, XML, and YAML all serve similar purposes but have different strengths. JSON to Excels in web APIs due to its compact size and native JavaScript support. <a href="https://www.w3.org/XML/" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">XML</a> remains popular in enterprise systems and offers features like namespaces, schemas, and attributes.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem"><a href="https://yaml.org/spec/1.2.2/" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">YAML</a> prioritizes human readability with its indentation-based syntax, making it the preferred choice for configuration files in tools like Docker, Kubernetes, and GitHub Actions. However, YAML's flexibility can introduce subtle bugs through incorrect indentation.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8">Our converter tools help you transform data between these formats: <a href="xml-json" style="color:var(--accent);font-weight:600">JSON ↔ XML</a> and <a href="json-yaml" style="color:var(--accent);font-weight:600">JSON ↔ YAML</a> handle the conversion while preserving data integrity.</p>
          <a href="blog/json-vs-xml-vs-yaml" style="display:inline-block;margin-top:1rem;font-size:.9rem;font-weight:600;color:var(--accent)">Compare data formats →</a>
        </div>

        <div class="content-block" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem">
          <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem">🛡️ JSON Security & Best Practices</h3>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem">When working with JSON from external sources, security matters. Never use <code style="background:var(--bg);padding:.15rem .4rem;border-radius:4px;font-size:.85rem">eval()</code> to parse JSON — always use <code style="background:var(--bg);padding:.15rem .4rem;border-radius:4px;font-size:.85rem">JSON.parse()</code> which safely handles the data without executing code, as recommended by <a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/JSON/parse" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">MDN Web Docs</a>.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin-bottom:1rem">Validate JSON structure before processing, especially when handling user input or API responses. <a href="https://json-schema.org/" target="_blank" rel="noopener" style="color:var(--accent);font-weight:500">JSON Schema</a> provides a powerful way to define and validate the expected structure, types, and constraints of your data.</p>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8">Our tools process everything client-side — your JSON data never leaves your browser. This makes JSON Suite safe for handling sensitive configuration files, API keys, and private data that shouldn't be uploaded to third-party servers.</p>
          <a href="blog/json-api-best-practices" style="display:inline-block;margin-top:1rem;font-size:.9rem;font-weight:600;color:var(--accent)">API best practices →</a>
        </div>

      </div>
    </div>

    <!-- How It Works Section -->
    <div class="how-it-works" style="margin-top:3.5rem;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:2.5rem">
      <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:1.75rem;text-align:center">How JSON Suite Works</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:2rem;text-align:center">
        <div>
          <div style="font-size:2.5rem;margin-bottom:.75rem">1️⃣</div>
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem">Paste or Upload</h3>
          <p style="color:var(--muted);font-size:.9rem;line-height:1.7">Paste your JSON directly, drag and drop a file, or fetch from a URL. We support files up to 10MB.</p>
        </div>
        <div>
          <div style="font-size:2.5rem;margin-bottom:.75rem">2️⃣</div>
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem">Process Instantly</h3>
          <p style="color:var(--muted);font-size:.9rem;line-height:1.7">All processing happens in your browser using JavaScript. No server uploads, no waiting, no privacy concerns.</p>
        </div>
        <div>
          <div style="font-size:2.5rem;margin-bottom:.75rem">3️⃣</div>
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem">Copy or Download</h3>
          <p style="color:var(--muted);font-size:.9rem;line-height:1.7">Copy the result to your clipboard with one click, or download as a file. Share via URL for collaboration.</p>
        </div>
      </div>
    </div>

    <!-- Use Cases Section -->
    <div class="use-cases" style="margin-top:3.5rem">
      <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:1.5rem;text-align:center">Who Uses JSON Suite?</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.25rem">
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem">
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem">👨‍💻 Web Developers</h3>
          <p style="color:var(--muted);font-size:.9rem;line-height:1.7">Debug API responses, format configuration files, and validate JSON payloads before deployment. Our formatter and validator catch errors before they reach production.</p>
        </div>
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem">
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem">📊 Data Analysts</h3>
          <p style="color:var(--muted);font-size:.9rem;line-height:1.7">Convert JSON exports to CSV or Excel for analysis in spreadsheet tools. Transform data between formats without writing code or installing software.</p>
        </div>
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem">
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem">🔐 Security Engineers</h3>
          <p style="color:var(--muted);font-size:.9rem;line-height:1.7">Decode and inspect JWTs, analyze API payloads, and work with sensitive data safely. Everything stays local — we never transmit your data to external servers.</p>
        </div>
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem">
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:.5rem">📚 Students & Learners</h3>
          <p style="color:var(--muted);font-size:.9rem;line-height:1.7">Learn JSON structure through our tree viewer, understand data formats, and practice with real examples. Our blog provides tutorials and explanations for beginners.</p>
        </div>
      </div>
    </div>

    <!-- FAQ Preview Section -->
    <div class="faq-preview" style="margin-top:3.5rem">
      <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:1.5rem;text-align:center">Frequently Asked Questions</h2>
      <div class="faq-content" style="max-width:800px;margin:0 auto">
        
        <div class="faq-item" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:1rem">
          <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:.75rem;color:var(--text)">Is JSON Suite really free to use?</h2>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin:0">Yes, JSON Suite is completely free with no hidden costs, premium tiers, or usage limits. All tools work without registration or sign-up. We sustain the service through non-intrusive advertising.</p>
        </div>

        <div class="faq-item" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:1rem">
          <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:.75rem;color:var(--text)">Is my JSON data safe and private?</h2>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin:0">Your data never leaves your browser. All processing happens client-side using JavaScript — we don't have servers that receive, store, or transmit your JSON. This makes JSON Suite safe for sensitive data like API keys, authentication tokens, and private configurations.</p>
        </div>

        <div class="faq-item" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:1rem">
          <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:.75rem;color:var(--text)">What is the maximum JSON file size I can process?</h2>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin:0">Most tools handle JSON files up to 10MB comfortably. Performance depends on your browser and device resources. For very large files exceeding this limit, we recommend processing in chunks or using command-line tools like jq.</p>
        </div>

        <div class="faq-item" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:1rem">
          <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:.75rem;color:var(--text)">Does JSON Suite work offline without internet?</h2>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin:0">Yes, JSON Suite is a Progressive Web App (PWA). After your first visit, all tools are cached locally and work without an internet connection. You can also install it as a standalone app on desktop or mobile devices.</p>
        </div>

        <div class="faq-item" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:1rem">
          <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:.75rem;color:var(--text)">How do I format JSON online?</h2>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin:0">Paste your JSON into our <a href="json-formatter" style="color:var(--accent);font-weight:600">JSON Formatter</a>, and it will instantly pretty-print it with proper indentation and syntax highlighting. You can also minify, validate, and download the result — all in one tool.</p>
        </div>

        <div class="faq-item" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:1rem">
          <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:.75rem;color:var(--text)">Can I fix invalid or broken JSON automatically?</h2>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin:0">Yes, our <a href="fix-json" style="color:var(--accent);font-weight:600">Auto-Fix JSON tool</a> repairs common syntax errors including missing commas, single quotes, trailing commas, and unquoted keys. It can convert JavaScript objects to valid JSON automatically.</p>
        </div>

        <div class="faq-item" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem">
          <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:.75rem;color:var(--text)">How do I convert JSON to CSV or Excel?</h2>
          <p style="color:var(--muted);font-size:.95rem;line-height:1.8;margin:0">Use our <a href="json-csv" style="color:var(--accent);font-weight:600">JSON to CSV converter</a> or <a href="json-to-excel" style="color:var(--accent);font-weight:600">JSON to Excel converter</a>. Paste your JSON array, preview the table, and download as CSV or XLSX. Nested objects are automatically flattened into columns.</p>
        </div>

      </div>
      <p style="text-align:center;margin-top:1.5rem"><a href="faq" style="font-weight:600;color:var(--accent)">View all FAQs →</a></p>
    </div>

    <!-- Links -->
    <div style="margin-top:3rem;text-align:center">
      <p style="font-size:.95rem;color:var(--muted)">Have questions? Visit our <a href="faq" style="font-weight:600;color:var(--accent)">FAQ page</a> for answers, or read our <a href="blog/" style="font-weight:600;color:var(--accent)">JSON blog</a> for guides and tutorials.</p>
      <p style="font-size:.85rem;color:var(--muted);margin-top:.75rem">
        <a href="json-formatter">Formatter</a> · 
        <a href="json-compare">Compare</a> · 
        <a href="fix-json">Fix JSON</a> · 
        <a href="json-csv">JSON↔CSV</a> · 
        <a href="json-yaml">JSON↔YAML</a> · 
        <a href="bulk-convert">Bulk Convert</a>
      </p>
      <p style="font-size:.85rem;color:var(--muted);margin-top:.65rem">
        <a href="about">About</a> · 
        <a href="privacy-policy">Privacy Policy</a> · 
        <a href="terms">Terms</a> · 
        <a href="contact">Contact</a>
      </p>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="assets/js/layout.js?v=30"></script>
  <script>
    // Category filter
    document.querySelectorAll('.category-tab').forEach(tab => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const cat = tab.dataset.category;
        document.querySelectorAll('.tool-card').forEach(card => {
          if (cat === 'all' || card.dataset.category === cat) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    // Defer non-critical scripts until after page load
    function loadDeferredScripts() {
      // Ahrefs Analytics
      var ahrefs = document.createElement('script');
      ahrefs.src = 'https://analytics.ahrefs.com/analytics.js';
      ahrefs.dataset.key = 'iJ/qbw6nPp3opq2/pUKmrw';
      ahrefs.async = true;
      document.head.appendChild(ahrefs);

      // Google AdSense
      var adsense = document.createElement('script');
      adsense.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3368435581850192';
      adsense.async = true;
      adsense.crossOrigin = 'anonymous';
      document.head.appendChild(adsense);
    }

    // Load after page is fully loaded and idle
    if ('requestIdleCallback' in window) {
      requestIdleCallback(loadDeferredScripts, { timeout: 3000 });
    } else {
      window.addEventListener('load', function() {
        setTimeout(loadDeferredScripts, 2000);
      });
    }
  </script>
  <!-- WebMCP: Register tools for AI agents -->
  <script src="assets/js/webmcp.js" defer></script>
</body>
</html>
