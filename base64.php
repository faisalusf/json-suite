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
  <title>Base64 Encode & Decode Online Free | JSON Suite</title>
  <meta name="description" content="Free online Base64 encoder and decoder. Encode text to Base64 or decode Base64 back to text. Supports UTF-8, JSON, and binary data. 100% browser-based.">
  <meta name="keywords" content="base64 encode, base64 decode, base64 online, encode base64, decode base64, base64 converter, base64 to text, text to base64">
  <link rel="canonical" href="https://jsonsuit.com/base64">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/base64">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/base64">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Base64 Encode & Decode Online Free">
  <meta property="og:description" content="Encode text to Base64 or decode Base64 to text. Free and private.">
  <meta property="og:url" content="https://jsonsuit.com/base64">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta property="og:image:alt" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Base64 Encode/Decode - JSON Suite">
  <meta name="twitter:description" content="Encode or decode Base64 strings online for free.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"Base64 Encoder/Decoder","url":"https://jsonsuit.com/base64","description":"Encode text to Base64 or decode Base64 back to text.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"Base64 Encode/Decode","item":"https://jsonsuit.com/base64"}]}</script>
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
  
  <?php $activePage = 'base64'; include 'includes/navbar.php'; ?>

  <div class="container">
    <!-- WebMCP Tool Annotation (hidden form for agent discovery) -->
    <form id="webmcp-base64" style="display:none"
          data-toolname="base64_encode"
          data-tooldescription="Encode text to Base64 or decode Base64 back to text. Supports UTF-8 characters.">
      <textarea name="text" data-description="Text to encode to Base64, or Base64 string to decode"></textarea>
      <select name="mode" data-description="Operation mode: encode or decode">
        <option value="encode">encode</option>
        <option value="decode">decode</option>
      </select>
    </form>

    <div class="tool-header">
      <h1>?? Base64 Encode & Decode</h1>
      <p>Encode text to Base64 or decode Base64 back to readable text.</p>
    </div>

    <div class="mode-tabs">
      <button class="mode-tab active" onclick="switchMode('encode')">Encode ? Base64</button>
      <button class="mode-tab" onclick="switchMode('decode')">Decode ? Base64</button>
    </div>

    <div class="panel">
      <div class="panel-header"><span id="inputLabel">Input Text</span></div>
      <div style="padding:0">
        <textarea id="b64Input" style="width:100%;height:200px;padding:1rem;border:none;font-family:monospace;font-size:.9rem;resize:vertical;background:var(--surface);color:var(--text);outline:none" placeholder="Paste text or Base64 here..."></textarea>
      </div>
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="doConvert()">? Convert</button>
      <button class="btn btn-outline" onclick="doCopy()">?? Copy Result</button>
      <button class="btn btn-outline" onclick="doSwap()">?? Swap</button>
      <button class="btn btn-danger" onclick="doClear()">? Clear</button>
    </div>

    <div id="status" class="status"></div>

    <div class="panel">
      <div class="panel-header"><span id="outputLabel">Base64 Output</span></div>
      <div style="padding:0">
        <textarea id="b64Output" style="width:100%;height:200px;padding:1rem;border:none;font-family:monospace;font-size:.9rem;resize:vertical;background:var(--surface);color:var(--text);outline:none" readonly placeholder="Result will appear here..."></textarea>
      </div>
    </div>

    <div class="example-section">
      <h2>What is Base64?</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.7">Base64 is a binary-to-text encoding scheme that represents binary data as ASCII characters. It's commonly used to embed images in HTML/CSS, encode email attachments, transmit data in URLs, and store binary data in JSON. Every 3 bytes of input become 4 Base64 characters.</p>
    </div>

    <p style="margin-top:1.5rem;font-size:.9rem;color:var(--muted)">Have questions? Check our <a href="faq">FAQ page</a>.</p>

    
    <div class="example-section" style="margin-top:2.5rem">
      <h2>Understanding Base64 Encoding</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Base64 is a binary-to-text encoding scheme that converts binary data into a set of 64 printable ASCII characters. It's used whenever binary data needs to be transmitted over text-based protocols like HTTP, email (MIME), or stored in text formats like JSON and XML.</p>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">How Base64 Works</h3>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Base64 takes every 3 bytes (24 bits) of input and splits them into 4 groups of 6 bits. Each 6-bit group maps to one of 64 characters (A-Z, a-z, 0-9, +, /). If the input length isn't divisible by 3, padding characters (=) are added. This means Base64 output is always about 33% larger than the original data.</p>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Common Uses</h3>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><strong>Data URIs</strong> - Embedding images directly in HTML/CSS (e.g., <code>data:image/png;base64,...</code>)</li>
        <li><strong>API Authentication</strong> - HTTP Basic Auth encodes credentials as Base64</li>
        <li><strong>Email Attachments</strong> - MIME encoding uses Base64 for binary attachments</li>
        <li><strong>JWT Tokens</strong> - Header and payload are Base64URL-encoded</li>
        <li><strong>Storing binary in JSON</strong> - Since JSON doesn't support binary, Base64 is used</li>
      </ul>
    </div>

    <div class="example-section" style="margin-top:2rem">
      <h2>Related Tools</h2>
      <div class="split" style="gap:.75rem;margin-top:.75rem">
        <a href="jwt-decoder" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">?? JWT Decoder</h3><p style="color:var(--muted);font-size:.82rem">Decode and inspect JWT tokens.</p></div>
        </a>
        <a href="json-formatter" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">? JSON Formatter</h3><p style="color:var(--muted);font-size:.82rem">Format and validate JSON.</p></div>
        </a>
        <a href="json-to-typescript" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">?? JSON ? TypeScript</h3><p style="color:var(--muted);font-size:.82rem">Generate TypeScript interfaces.</p></div>
        </a>
        <a href="json-schema" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">?? JSON Schema</h3><p style="color:var(--muted);font-size:.82rem">Generate JSON Schema from data.</p></div>
        </a>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/base64.js"></script>
</body>
</html>
