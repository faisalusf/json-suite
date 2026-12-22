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
  <title>JWT Decoder Online - Decode JSON Web Tokens | JSON Suite</title>
  <meta name="description" content="Free online JWT decoder. Paste a JSON Web Token to decode and inspect its header, payload, and signature. See expiry, issuer, and all claims. 100% client-side.">
  <meta name="keywords" content="jwt decoder, decode jwt, jwt parser, json web token decoder, jwt online, jwt debugger, jwt inspector free">
  <link rel="canonical" href="https://jsonsuit.com/jwt-decoder">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/jwt-decoder">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/jwt-decoder">
  <meta property="og:type" content="website">
  <meta property="og:title" content="JWT Decoder Online Free - Decode JSON Web Tokens">
  <meta property="og:description" content="Decode and inspect JWT tokens. See header, payload, expiry, and claims.">
  <meta property="og:url" content="https://jsonsuit.com/jwt-decoder">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta property="og:image:alt" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JWT Decoder - JSON Suite">
  <meta name="twitter:description" content="Decode and inspect JWT tokens online for free.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JWT Decoder","url":"https://jsonsuit.com/jwt-decoder","description":"Decode and inspect JSON Web Tokens (JWT) - view header, payload, and expiry.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JWT Decoder","item":"https://jsonsuit.com/jwt-decoder"}]}</script>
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
  
  <?php $activePage = 'jwt-decoder'; include 'includes/navbar.php'; ?>

  <div class="container">
    <!-- WebMCP Tool Annotation (hidden form for agent discovery) -->
    <form id="webmcp-decode-jwt" style="display:none"
          data-toolname="decode_jwt"
          data-tooldescription="Decode and inspect a JSON Web Token (JWT). Extracts header, payload, and signature. Shows expiry time and whether the token is expired. Does not verify the signature.">
      <input type="text" name="token" data-description="The JWT token string to decode">
    </form>

    <div class="tool-header">
      <h1>🔐 JWT Decoder</h1>
      <p>Paste a JSON Web Token to decode and inspect its header, payload, and expiry.</p>
    </div>

    <div class="panel">
      <div class="panel-header"><span>Paste JWT Token</span></div>
      <div style="padding:1rem">
        <textarea id="jwtInput" class="form-control" rows="4" style="width:100%;padding:.75rem;border:1px solid var(--border);border-radius:var(--radius);font-family:monospace;font-size:.85rem;resize:vertical;background:var(--surface);color:var(--text)" placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c"></textarea>
      </div>
    </div>

    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="doDecode()">🔓 Decode JWT</button>
      <button class="btn btn-danger" onclick="doClear()">✕ Clear</button>
      <button class="btn-ghost" onclick="loadSample()">📝 Load Sample</button>
    </div>

    <div id="status" class="status"></div>
    <div id="jwtResult" style="display:none">
      <div class="split" style="gap:1rem">
        <div class="panel">
          <div class="panel-header"><span style="color:var(--danger)">Header</span></div>
          <div style="padding:1rem"><pre id="jwtHeader" style="margin:0;font-size:.85rem;white-space:pre-wrap;color:var(--text)"></pre></div>
        </div>
        <div class="panel">
          <div class="panel-header"><span style="color:var(--accent)">Payload</span></div>
          <div style="padding:1rem"><pre id="jwtPayload" style="margin:0;font-size:.85rem;white-space:pre-wrap;color:var(--text)"></pre></div>
        </div>
      </div>
      <div class="panel" style="margin-top:1rem">
        <div class="panel-header"><span>Token Info</span></div>
        <div style="padding:1rem" id="jwtInfo"></div>
      </div>
    </div>

    <div class="example-section">
      <h2>What is a JWT?</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.7">A JSON Web Token (JWT) is a compact, URL-safe token format used for authentication and information exchange. It consists of three parts separated by dots: <strong>Header</strong> (algorithm), <strong>Payload</strong> (claims/data), and <strong>Signature</strong> (verification). This tool decodes the header and payload - it does NOT verify the signature.</p>
    </div>

    <p style="margin-top:1.5rem;font-size:.9rem;color:var(--muted)">Have questions? Check our <a href="faq">FAQ page</a>.</p>

    
    <div class="example-section" style="margin-top:2.5rem">
      <h2>Understanding JSON Web Tokens</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON Web Tokens (JWT) are an industry standard for securely transmitting information between parties as a compact, URL-safe token. They're widely used for authentication in modern web applications, APIs, and mobile apps. A JWT consists of three base64-encoded parts separated by dots.</p>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">JWT Structure</h3>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><strong>Header</strong> - Contains the algorithm (e.g., HS256, RS256) and token type</li>
        <li><strong>Payload</strong> - Contains claims (data) like user ID, email, roles, and expiration time</li>
        <li><strong>Signature</strong> - Cryptographic signature to verify the token hasn't been tampered with</li>
      </ul>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Common JWT Claims</h3>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><code>sub</code> - Subject (usually user ID)</li>
        <li><code>iss</code> - Issuer (who created the token)</li>
        <li><code>exp</code> - Expiration time (Unix timestamp)</li>
        <li><code>iat</code> - Issued at (when the token was created)</li>
        <li><code>aud</code> - Audience (intended recipient)</li>
      </ul>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Important Security Note</h3>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8">This tool decodes the header and payload of a JWT - it does NOT verify the signature. Decoding a JWT does not require a secret key (the payload is just base64-encoded, not encrypted). Never store sensitive data in JWT payloads as they can be decoded by anyone.</p>
    </div>

    <div class="example-section" style="margin-top:2rem">
      <h2>Related Tools</h2>
      <div class="split" style="gap:.75rem;margin-top:.75rem">
        <a href="base64" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">🔢 Base64 Encode/Decode</h3><p style="color:var(--muted);font-size:.82rem">Encode or decode Base64 strings.</p></div>
        </a>
        <a href="json-formatter" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">✨ JSON Formatter</h3><p style="color:var(--muted);font-size:.82rem">Format and validate JSON.</p></div>
        </a>
        <a href="json-schema" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📗 JSON Schema</h3><p style="color:var(--muted);font-size:.82rem">Generate JSON Schema from data.</p></div>
        </a>
        <a href="json-to-typescript" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">TS JSON → TypeScript</h3><p style="color:var(--muted);font-size:.82rem">Generate TypeScript interfaces.</p></div>
        </a>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/jwt-decoder.js"></script>
</body>
</html>
