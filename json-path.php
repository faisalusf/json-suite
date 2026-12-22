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
  <title>JSON Path Query Tool Online Free | JSON Suite</title>
  <meta name="description" content="Free JSON Path query tool. Use JSONPath expressions to extract and filter data from JSON. Supports dot notation, wildcards, and arrays.">
  <meta name="keywords" content="json path, jsonpath query, json path online, extract json data, json path tester, json query tool, jsonpath evaluator free">
  <link rel="canonical" href="https://jsonsuit.com/json-path">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/json-path">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/json-path">
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON Path Query Tool Online Free">
  <meta property="og:description" content="Use JSONPath expressions to extract data from JSON. Free and private.">
  <meta property="og:url" content="https://jsonsuit.com/json-path">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta property="og:image:alt" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON Path Query - JSON Suite">
  <meta name="twitter:description" content="Extract data from JSON using path expressions.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSON Path Query Tool","url":"https://jsonsuit.com/json-path","description":"Use JSONPath expressions to extract and filter data from JSON documents.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSON Path Query","item":"https://jsonsuit.com/json-path"}]}</script>
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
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
  <noscript><div class="noscript-msg"><h2>JavaScript Required</h2><p>This tool requires JavaScript to run.</p></div></noscript>
  
  <?php $activePage = 'json-path'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>📗 JSON Path Query</h1>
      <p>Use path expressions to extract specific data from JSON documents.</p>
    </div>

    <div class="panel" style="margin-bottom:.75rem">
      <div class="panel-header"><span>Path Expression</span></div>
      <div style="padding:.75rem">
        <div style="display:flex;gap:.5rem">
          <input type="text" id="pathInput" style="flex:1;padding:.55rem .85rem;border:1px solid var(--border);border-radius:var(--radius);font-family:monospace;font-size:.9rem;background:var(--surface);color:var(--text);outline:none" placeholder="e.g. $.address.city  or  $.users[0].name  or  $.items[*].price">
          <button class="btn btn-primary" onclick="doQuery()">▶ Query</button>
        </div>
        <div style="margin-top:.5rem;font-size:.78rem;color:var(--muted)">
          Examples: <code>$.name</code> - <code>$.users[0]</code> - <code>$.items[*].price</code> - <code>$.address</code> - <code>$..email</code>
        </div>
      </div>
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-outline" onclick="doCopy()">📋 Copy Result</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Load Sample</button>
    </div>

    <div id="status" class="status"></div>

    <div class="split-view">
      <div class="panel">
        <div class="panel-header"><span>Input JSON</span></div>
        <div class="panel-body"><textarea id="input"></textarea></div>
      </div>
      <div class="panel">
        <div class="panel-header"><span>Query Result</span></div>
        <div class="panel-body"><textarea id="output"></textarea></div>
      </div>
    </div>

    <div class="example-section">
      <h2>JSON Path Syntax</h2>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Expression</th><th>Description</th><th>Example</th></tr></thead>
          <tbody>
            <tr><td><code>$</code></td><td>Root object</td><td><code>$</code> ? entire document</td></tr>
            <tr><td><code>.key</code></td><td>Child property</td><td><code>$.name</code> ? value of "name"</td></tr>
            <tr><td><code>[0]</code></td><td>Array index</td><td><code>$.items[0]</code> ? first item</td></tr>
            <tr><td><code>[*]</code></td><td>All array items</td><td><code>$.items[*].name</code> ? all names</td></tr>
            <tr><td><code>..</code></td><td>Recursive descent</td><td><code>$..email</code> ? all emails at any depth</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <p style="margin-top:1.5rem;font-size:.9rem;color:var(--muted)">Have questions? Check our <a href="faq">FAQ page</a>.</p>

    
    <div class="example-section" style="margin-top:2.5rem">
      <h2>About JSONPath Queries</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSONPath is a query language for JSON, similar to XPath for XML. It allows you to extract specific values from complex JSON documents using concise path expressions. This is invaluable when working with large API responses where you only need specific fields.</p>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">JSONPath Expression Examples</h3>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><code>$.store.books[0].title</code> - Get the title of the first book</li>
        <li><code>$.users[*].email</code> - Get all user email addresses</li>
        <li><code>$..price</code> - Find all "price" fields at any depth (recursive)</li>
        <li><code>$.data[0:5]</code> - Get the first 5 items from an array</li>
        <li><code>$.config.database.host</code> - Navigate nested objects with dot notation</li>
      </ul>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">When to Use JSONPath</h3>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8">JSONPath is commonly used in API testing tools (like Postman), data pipeline configurations, log analysis, and anywhere you need to extract specific data from JSON without writing full parsing code. It's also used in tools like jq (command-line JSON processor) and various programming language libraries.</p>
    </div>

    <div class="example-section" style="margin-top:2rem">
      <h2>Related Tools</h2>
      <div class="split" style="gap:.75rem;margin-top:.75rem">
        <a href="json-tree" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📂 Tree Viewer</h3><p style="color:var(--muted);font-size:.82rem">Explore JSON in an interactive tree.</p></div>
        </a>
        <a href="json-formatter" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">✨ JSON Formatter</h3><p style="color:var(--muted);font-size:.82rem">Format and validate JSON.</p></div>
        </a>
        <a href="json-compare" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📗 JSON Compare</h3><p style="color:var(--muted);font-size:.82rem">Compare two JSON objects.</p></div>
        </a>
        <a href="json-schema" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📐 JSON Schema</h3><p style="color:var(--muted);font-size:.82rem">Generate schema from data.</p></div>
        </a>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/matchbrackets.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/closebrackets.min.js"></script>
  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/json-path.js"></script>
</body>
</html>
