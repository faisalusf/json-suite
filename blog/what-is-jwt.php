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
  <title>What is JWT — How Token Authentication Works | JSON Suite</title>
  <meta name="description" content="Learn what JSON Web Tokens (JWT) are, how token-based authentication works, JWT structure, common claims, and security best practices for developers.">
  <link rel="canonical" href="https://jsonsuit.com/blog/what-is-jwt">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/what-is-jwt">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/what-is-jwt">
  <meta property="og:type" content="article">
  <meta property="og:title" content="What is JWT — How Token Authentication Works">
  <meta property="og:description" content="Understand JWT tokens, authentication flow, and security best practices.">
  <meta property="og:url" content="https://jsonsuit.com/blog/what-is-jwt">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="What is JWT — Token Authentication Explained">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"What is JWT — How Token Authentication Works","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-05-27","dateModified":"2024-09-07"}</script>
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="../assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="../assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
</head>
<body class="nav-ready">
  
  <?php $activePage = 'blog'; include '../includes/navbar.php'; ?>

  <div class="container" style="max-width:800px">
    <div style="margin-top:1rem"><a href="../" style="font-size:.82rem">← Home</a> · <a href="./" style="font-size:.82rem">Blog</a></div>
    <article style="margin-top:1.5rem">
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">What is JWT — How Token Authentication Works</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: May 27, 2024 · Last updated: September 7, 2024 · 6 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>If you've built or used a modern web application, you've likely encountered JWT (JSON Web Tokens). They're the most popular method for handling authentication in single-page apps, mobile apps, and microservice architectures. This guide explains how they work from the ground up. If you're not familiar with JSON, start with our <a href="what-is-json">what is JSON</a> guide first.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">The Authentication Problem</h2>
        <p>HTTP is stateless — every request is independent. The server doesn't inherently know if two requests come from the same logged-in user. Traditional solutions used server-side sessions (storing user state on the server), but this doesn't scale well across multiple servers or microservices.</p>
        <p style="margin-top:.75rem">JWT solves this by putting the user's identity <strong>inside the token itself</strong>. The server doesn't need to store anything - it just verifies the token's signature on each request.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">How JWT Authentication Works</h2>
        <ol style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>Login:</strong> User sends username + password to the server</li>
          <li><strong>Token creation:</strong> Server verifies credentials, creates a JWT containing user info, signs it with a secret key</li>
          <li><strong>Token sent:</strong> Server returns the JWT to the client</li>
          <li><strong>Storage:</strong> Client stores the token (usually in localStorage or memory)</li>
          <li><strong>Authenticated requests:</strong> Client sends the token in the <code>Authorization: Bearer &lt;token&gt;</code> header with every request</li>
          <li><strong>Verification:</strong> Server validates the signature and reads user info from the token - no database lookup needed</li>
        </ol>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JWT Structure: Three Parts</h2>
        <p>A JWT looks like this: <code>xxxxx.yyyyy.zzzzz</code> — three Base64-encoded parts separated by dots.</p>

        <h3 style="font-size:1rem;margin:1rem 0 .5rem">Part 1: Header</h3>
        <div class="example-box" style="margin:.5rem 0">{"alg": "HS256", "typ": "JWT"}</div>
        <p>Specifies the signing algorithm (HS256, RS256, etc.) and token type.</p>

        <h3 style="font-size:1rem;margin:1rem 0 .5rem">Part 2: Payload (Claims)</h3>
        <div class="example-box" style="margin:.5rem 0">{
  "sub": "user123",
  "name": "Alice Smith",
  "role": "admin",
  "iat": 1716239022,
  "exp": 1716325422
}</div>
        <p>Contains the actual data - user ID, name, roles, issue time, and expiration. These are called "claims."</p>

        <h3 style="font-size:1rem;margin:1rem 0 .5rem">Part 3: Signature</h3>
        <p>Created by hashing the header + payload with a secret key. This prevents tampering — if anyone modifies the payload, the signature won't match and the server rejects the token.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Common JWT Claims</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Claim</th><th>Full Name</th><th>Purpose</th></tr></thead>
            <tbody>
              <tr><td><code>sub</code></td><td>Subject</td><td>User identifier (user ID)</td></tr>
              <tr><td><code>iss</code></td><td>Issuer</td><td>Who created the token (your app)</td></tr>
              <tr><td><code>exp</code></td><td>Expiration</td><td>When the token expires (Unix timestamp)</td></tr>
              <tr><td><code>iat</code></td><td>Issued At</td><td>When the token was created</td></tr>
              <tr><td><code>aud</code></td><td>Audience</td><td>Intended recipient of the token</td></tr>
              <tr><td><code>nbf</code></td><td>Not Before</td><td>Token not valid before this time</td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Security Best Practices</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>Set short expiration</strong> — 15 minutes for access tokens, use refresh tokens for longer sessions</li>
          <li><strong>Never store sensitive data</strong> in the payload — it's encoded, not encrypted (anyone can decode it)</li>
          <li><strong>Use HTTPS only</strong> — tokens sent over HTTP can be intercepted</li>
          <li><strong>Don't store in localStorage</strong> for high-security apps — vulnerable to XSS attacks. Use httpOnly cookies instead</li>
          <li><strong>Validate all claims</strong> — check expiration, issuer, and audience on every request</li>
          <li><strong>Use RS256 for public APIs</strong> — allows verification without sharing the secret key</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Related Concepts</h2>
        <p>JWTs use <a href="understanding-base64">Base64URL encoding</a> for their header and payload. When building APIs that use JWT authentication, follow our <a href="json-api-best-practices">JSON API best practices</a>. For validating JWT payloads, consider using <a href="json-schema-explained">JSON Schema</a>. Learn how <a href="parse-json-javascript">to parse JSON in JavaScript</a> when working with decoded JWT payloads.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Decode a JWT</h2>
        <p>Want to inspect what's inside a JWT? Use our free <a href="../jwt-decoder">JWT Decoder</a> — paste any token and instantly see the header, payload, expiration status, and all claims. It runs entirely in your browser — your tokens are never sent to a server.</p>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Work with JWT tokens using these free tools:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../jwt-decoder">JWT Decoder</a> — decode and inspect JWT tokens</li>
        <li><a href="../base64">Base64 Encoder/Decoder</a> — encode/decode Base64 data</li>
        <li><a href="../json-formatter">JSON Formatter</a> — format decoded JWT payloads</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="json-api-best-practices">JSON API Best Practices</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide</a></p>
      <p style="margin-bottom:.35rem"><a href="understanding-base64">Understanding Base64 Encoding</a></p>
      <p style="margin-bottom:.35rem"><a href="json-schema-explained">JSON Schema Explained</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
