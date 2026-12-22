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
  <title>URL Encoder & Decoder Online - Encode/Decode URLs Free | JSON Suite</title>
  <meta name="description" content="Free online URL encoder and decoder. Encode special characters for URLs or decode percent-encoded strings. Supports UTF-8, query strings, and full URLs.">
  <meta name="keywords" content="url encoder, url decoder, percent encoding, urlencode, urldecode, encode url online, decode url online, query string encoder">
  <link rel="canonical" href="https://jsonsuit.com/url-encode">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/url-encode">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/url-encode">
  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="URL Encoder & Decoder Online - Encode/Decode URLs Free">
  <meta property="og:description" content="Free online URL encoder and decoder. Encode special characters for URLs or decode percent-encoded strings. Supports UTF-8.">
  <meta property="og:url" content="https://jsonsuit.com/url-encode">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="URL Encoder & Decoder Online">
  <meta name="twitter:description" content="Encode special characters for URLs or decode percent-encoded strings. Free online tool.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <!-- Schema.org -->
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"URL Encoder & Decoder","url":"https://jsonsuit.com/url-encode","description":"Free online URL encoder and decoder. Encode special characters for URLs or decode percent-encoded strings.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"URL Encoder & Decoder","item":"https://jsonsuit.com/url-encode"}]}</script>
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
  
  <?php $activePage = 'url-encode'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>🔗 URL Encoder & Decoder</h1>
      <p>Encode special characters for URLs or decode percent-encoded strings instantly.</p>
    </div>

    <!-- Mode Tabs -->
    <div class="mode-tabs">
      <button class="mode-tab active" data-mode="encode" onclick="switchMode('encode')">Encode URL</button>
      <button class="mode-tab" data-mode="decode" onclick="switchMode('decode')">Decode URL</button>
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" id="processBtn" onclick="processInput()">🔒 Encode</button>
      <button class="btn btn-outline" onclick="swapInputOutput()">⇄ Swap</button>
      <button class="btn btn-outline" onclick="doCopy()">📋 Copy</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Load Sample</button>
    </div>

    <div class="options-row">
      <label class="checkbox-label">
        <input type="checkbox" id="encodeAll" onchange="processInput()">
        <span>Encode all characters (including safe ones)</span>
      </label>
      <label class="checkbox-label">
        <input type="checkbox" id="encodePlus" onchange="processInput()">
        <span>Encode spaces as + (form encoding)</span>
      </label>
      <label class="checkbox-label">
        <input type="checkbox" id="autoProcess" checked>
        <span>Auto-process on type</span>
      </label>
    </div>

    <div id="status" class="status"></div>

    <div id="editorContainer" class="split-view">
      <!-- Input Panel -->
      <div class="panel">
        <div class="panel-header">
          <span id="inputLabel">Text to Encode</span>
          <span class="meta" id="inputMeta">0 characters</span>
        </div>
        <div class="panel-body">
          <textarea id="input" placeholder="Enter text or URL to encode..."></textarea>
        </div>
      </div>
      
      <!-- Output Panel -->
      <div class="panel">
        <div class="panel-header">
          <span id="outputLabel">Encoded Result</span>
          <span class="meta" id="outputMeta">0 characters</span>
        </div>
        <div class="panel-body">
          <textarea id="output" readonly placeholder="Result will appear here..."></textarea>
        </div>
      </div>
    </div>

    <!-- Quick Reference -->
    <section class="seo-content" style="margin-top:2rem">
      <h2>URL Encoding Reference</h2>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">Common characters and their percent-encoded equivalents:</p>
      
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Character</th>
              <th>Encoded</th>
              <th>Description</th>
            </tr>
          </thead>
          <tbody>
            <tr><td><code>space</code></td><td><code>%20</code> or <code>+</code></td><td>Space character</td></tr>
            <tr><td><code>!</code></td><td><code>%21</code></td><td>Exclamation mark</td></tr>
            <tr><td><code>#</code></td><td><code>%23</code></td><td>Hash/pound sign</td></tr>
            <tr><td><code>$</code></td><td><code>%24</code></td><td>Dollar sign</td></tr>
            <tr><td><code>%</code></td><td><code>%25</code></td><td>Percent sign</td></tr>
            <tr><td><code>&</code></td><td><code>%26</code></td><td>Ampersand</td></tr>
            <tr><td><code>'</code></td><td><code>%27</code></td><td>Single quote</td></tr>
            <tr><td><code>+</code></td><td><code>%2B</code></td><td>Plus sign</td></tr>
            <tr><td><code>/</code></td><td><code>%2F</code></td><td>Forward slash</td></tr>
            <tr><td><code>=</code></td><td><code>%3D</code></td><td>Equals sign</td></tr>
            <tr><td><code>?</code></td><td><code>%3F</code></td><td>Question mark</td></tr>
            <tr><td><code>@</code></td><td><code>%40</code></td><td>At sign</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Educational Content -->
    <section class="seo-content" style="margin-top:2rem">
      <h2>What is URL Encoding?</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">URL encoding (also called percent-encoding) converts characters into a format that can be safely transmitted over the internet. URLs can only contain a limited set of characters from the ASCII character set. Characters outside this set, or reserved characters with special meanings in URLs, must be encoded.</p>
      
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">When to Use URL Encoding</h3>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><strong>Query string parameters</strong> — Values in <code>?key=value&key2=value2</code></li>
        <li><strong>Form data</strong> — When submitting forms with <code>application/x-www-form-urlencoded</code></li>
        <li><strong>Path segments</strong> — Special characters in URL paths</li>
        <li><strong>Non-ASCII characters</strong> — Unicode characters like emojis, accented letters</li>
        <li><strong>API requests</strong> — Parameters in REST API calls</li>
      </ul>
      
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">encodeURIComponent vs encodeURI</h3>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">In JavaScript:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><code>encodeURIComponent()</code> — Encodes everything except: <code>A-Z a-z 0-9 - _ . ! ~ * ' ( )</code></li>
        <li><code>encodeURI()</code> — Preserves URL structure characters: <code>: / ? # [ ] @ ! $ & ' ( ) * + , ; =</code></li>
      </ul>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8">This tool uses <code>encodeURIComponent()</code> by default, which is the safest choice for encoding query parameters.</p>
    </section>

    <!-- Related Tools -->
    <section class="seo-content" style="margin-top:2rem">
      <h2>Related Tools</h2>
      <div class="split" style="gap:.75rem;margin-top:.75rem">
        <a href="base64" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">🔐 Base64 Encode/Decode</h3><p style="color:var(--muted);font-size:.82rem">Encode text to Base64 or decode Base64 to text.</p></div>
        </a>
        <a href="json-escape" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">🔒 JSON Escape</h3><p style="color:var(--muted);font-size:.82rem">Escape JSON for embedding in strings.</p></div>
        </a>
        <a href="jwt-decoder" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">🔑 JWT Decoder</h3><p style="color:var(--muted);font-size:.82rem">Decode and inspect JSON Web Tokens.</p></div>
        </a>
      </div>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/url-encode.js"></script>
</body>
</html>
