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
  <title>JSON Sorter - Sort JSON Keys Alphabetically Online | JSON Suite</title>
  <meta name="description" content="Free online JSON sorter. Sort JSON object keys alphabetically (A-Z or Z-A), recursively sort nested objects, and organize your JSON data. 100% client-side.">
  <meta name="keywords" content="json sorter, sort json keys, alphabetical json, organize json, json key order, sort json online, json alphabetize">
  <link rel="canonical" href="https://jsonsuit.com/json-sorter">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/json-sorter">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/json-sorter">
  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON Sorter - Sort JSON Keys Alphabetically Online">
  <meta property="og:description" content="Sort JSON object keys alphabetically online. Recursive sorting for nested objects. Free and runs 100% in your browser.">
  <meta property="og:url" content="https://jsonsuit.com/json-sorter">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON Sorter - Sort JSON Keys Alphabetically">
  <meta name="twitter:description" content="Sort JSON keys A-Z or Z-A with recursive nested object support. Free online tool.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <!-- Schema.org -->
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSON Sorter","url":"https://jsonsuit.com/json-sorter","description":"Sort JSON object keys alphabetically online. Supports recursive sorting of nested objects.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"browserRequirements":"Requires a modern web browser"}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSON Sorter","item":"https://jsonsuit.com/json-sorter"}]}</script>
  <!-- Preconnect -->
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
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
  
  <?php $activePage = 'sorter'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>🔤 JSON Sorter</h1>
      <p>Sort JSON object keys alphabetically. Supports recursive sorting of nested objects and arrays.</p>
    </div>

    <div class="drop-zone" id="dropZone">
      📂 Drag & drop a .json file here, or click to browse
      <input type="file" accept=".json,.txt">
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="sortAsc()">🔼 Sort A → Z</button>
      <button class="btn btn-primary" onclick="sortDesc()">🔽 Sort Z → A</button>
      <button class="btn btn-outline" onclick="doCopy()">📋 Copy</button>
      <button class="btn btn-outline" onclick="doDownload()">⬇ Download</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Load Sample</button>
    </div>

    <div class="options-row">
      <label class="checkbox-label">
        <input type="checkbox" id="recursiveSort" checked> 
        Sort nested objects recursively
      </label>
      <label class="checkbox-label">
        <input type="checkbox" id="sortArrays"> 
        Sort arrays (by first key if objects)
      </label>
      <label class="checkbox-label">
        <input type="checkbox" id="caseInsensitive" checked> 
        Case-insensitive sorting
      </label>
    </div>

    <div id="status" class="status"></div>

    <div id="editorContainer" class="split-view">
      <div class="panel">
        <div class="panel-header"><span>Input JSON</span><span class="meta" id="inputMeta"></span></div>
        <div class="panel-body"><textarea id="input" placeholder="Paste your JSON here..."></textarea></div>
      </div>
      <div class="panel">
        <div class="panel-header"><span>Sorted Output</span><span class="meta" id="outputMeta"></span></div>
        <div class="panel-body"><textarea id="output" readonly placeholder="Sorted JSON will appear here..."></textarea></div>
      </div>
    </div>

    <!-- SEO Content -->
    <section class="seo-content">
      <h2>What is JSON Sorting?</h2>
      <p>JSON sorting organizes the keys within JSON objects alphabetically. This is useful for comparing JSON files, improving readability, and maintaining consistency across configurations and API responses.</p>
      
      <h2>Features</h2>
      <ul>
        <li><strong>Ascending (A-Z)</strong> — Sort keys from A to Z</li>
        <li><strong>Descending (Z-A)</strong> — Sort keys from Z to A</li>
        <li><strong>Recursive sorting</strong> — Sort keys in nested objects at any depth</li>
        <li><strong>Array sorting</strong> — Optionally sort arrays by object keys</li>
        <li><strong>Case-insensitive</strong> — Choose whether case affects sort order</li>
      </ul>

      <h2>Why Sort JSON Keys?</h2>
      <ul>
        <li><strong>Consistent diffs</strong> — Sorted JSON produces cleaner git diffs</li>
        <li><strong>Easier comparison</strong> — Compare objects with keys in same order</li>
        <li><strong>API documentation</strong> — Organized output for documentation</li>
        <li><strong>Code review</strong> — Reviewers can find keys faster</li>
      </ul>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/json-sorter.js"></script>
</body>
</html>
