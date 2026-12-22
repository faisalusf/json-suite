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
  <title>JSON to Excel (XLSX) Converter Online | JSON Suite</title>
  <meta name="description" content="Free JSON to Excel converter. Convert JSON arrays to .xlsx files with nested object flattening. No sign-up. 100% browser-based.">
  <meta name="keywords" content="json to excel, convert json to xlsx, json to spreadsheet, JSON to Excel converter online, json to xlsx online free, export json to excel">
  <link rel="canonical" href="https://jsonsuit.com/json-to-excel">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/json-to-excel">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/json-to-excel">
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON to Excel (XLSX) Converter Online Free">
  <meta property="og:description" content="Convert JSON arrays to Excel spreadsheets with nested object flattening. Free and private.">
  <meta property="og:url" content="https://jsonsuit.com/json-to-excel">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta property="og:image:alt" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON to Excel Converter - JSON Suite">
  <meta name="twitter:description" content="Convert JSON to downloadable .xlsx Excel files online for free.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <link rel="preconnect" href="https://cdn.sheetjs.com" crossorigin>
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
  <link rel="dns-prefetch" href="https://cdn.sheetjs.com">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSON to Excel Converter","url":"https://jsonsuit.com/json-to-excel","description":"Convert JSON arrays to downloadable Excel (.xlsx) files with nested object flattening.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSON → Excel Converter","item":"https://jsonsuit.com/json-to-excel"}]}</script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
</head>
<body class="nav-ready">
  <noscript><div class="noscript-msg"><h2>JavaScript Required</h2><p>This tool requires JavaScript to run. Please enable it in your browser settings.</p></div></noscript>
  
  <?php $activePage = 'json-to-excel'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>JSON → Excel (XLSX) Converter</h1>
      <p>Paste a JSON array or drag & drop a file to convert it to an Excel spreadsheet.</p>
    </div>

    <div class="drop-zone" id="dropZone">
      📂 Drag & drop a .json file here, or click to browse
      <input type="file" accept=".json">
    </div>

    <div class="url-import">
      <input type="text" id="urlInput" placeholder="Fetch JSON from URL - e.g. https://api.example.com/data.json">
      <button onclick="fetchFromUrl()">🔗 Fetch</button>
    </div>

    <div class="panel">
      <div class="panel-header"><span>Input JSON Array</span></div>
      <div class="panel-body"><textarea id="input"></textarea></div>
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="doConvert()">▶ Convert to Excel</button>
      <button class="btn btn-outline" onclick="doDownload()">⬇ Download .xlsx</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Load Sample</button>
    </div>

    <div id="loading" class="loading"><div class="spinner"></div> Converting...</div>
    <div id="status" class="status"></div>
    <div id="preview" class="table-wrap" style="display:none"></div>

    <div class="example-section">
      <h2>Example Input</h2>
      <div class="example-box">[
  { "name": "Alice", "age": 30, "address": { "city": "NYC", "zip": "10001" } },
  { "name": "Bob", "age": 25, "address": { "city": "LA", "zip": "90001" } }
]</div>
      <p style="color:var(--muted);font-size:.85rem;margin-top:.5rem">Nested objects like <code>address.city</code> are automatically flattened into separate columns.</p>
    </div>

    <p style="margin-top:1.5rem;font-size:.9rem;color:var(--muted)">Have questions? Check our <a href="faq">FAQ page</a>.</p>

    
    <div class="example-section" style="margin-top:2.5rem">
      <h2>About JSON to Excel Conversion</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Excel (.xlsx) is the world's most widely used spreadsheet format. While JSON is perfect for APIs and developers, business users, analysts, and managers often need data in Excel format for reporting, analysis, and visualization. This tool bridges that gap by converting JSON arrays directly into downloadable Excel files.</p>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">How It Works</h3>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li>Paste a JSON array of objects (e.g., from an API response)</li>
        <li>Nested objects are automatically flattened using dot notation (e.g., <code>address.city</code>)</li>
        <li>The tool generates a proper .xlsx file with headers and typed columns</li>
        <li>Preview the result in a table before downloading</li>
        <li>The file opens in Excel, Google Sheets, LibreOffice, or Numbers</li>
      </ul>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Common Use Cases</h3>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8">Developers use this to export API data for business stakeholders, generate reports from database queries, create spreadsheets from webhook payloads, or convert log data into analyzable formats. The tool handles arrays with thousands of rows efficiently - all processing happens in your browser.</p>
    </div>

    <div class="example-section" style="margin-top:2rem">
      <h2>Related Tools</h2>
      <div class="split" style="gap:.75rem;margin-top:.75rem">
        <a href="json-csv" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📗 JSON ↔ CSV</h3><p style="color:var(--muted);font-size:.82rem">Convert JSON to CSV with preview and download.</p></div>
        </a>
        <a href="xml-json" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📗 JSON ↔ XML</h3><p style="color:var(--muted);font-size:.82rem">Convert between JSON and XML formats.</p></div>
        </a>
        <a href="json-yaml" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📗 JSON ↔ YAML</h3><p style="color:var(--muted);font-size:.82rem">Convert JSON to YAML for configs and back.</p></div>
        </a>
        <a href="json-formatter" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">✨ JSON Formatter</h3><p style="color:var(--muted);font-size:.82rem">Format and validate JSON before exporting.</p></div>
        </a>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/matchbrackets.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/closebrackets.min.js"></script>
  <script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/json-to-excel.js"></script>
</body>
</html>
