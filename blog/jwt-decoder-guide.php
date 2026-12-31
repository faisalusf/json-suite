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
  <title>JWT Decoder: How to Inspect JSON Web Tokens Safely | JSON Suite</title>
  <meta name="description" content="Learn how to decode and inspect JWTs securely using client-side tools. Understand JWT structure, common claims, and why you should never paste tokens into server-side decoders.">
  <link rel="canonical" href="https://jsonsuit.com/blog/jwt-decoder-guide">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/jwt-decoder-guide">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/jwt-decoder-guide">
  <meta property="og:type" content="article">
  <meta property="og:title" content="JWT Decoder: How to Inspect JSON Web Tokens Safely">
  <meta property="og:description" content="Learn how to decode and inspect JWTs securely using client-side tools. Understand JWT structure, common claims, and why you should never paste tokens into server-side decoders.">
  <meta property="og:url" content="https://jsonsuit.com/blog/jwt-decoder-guide">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JWT Decoder: How to Inspect JSON Web Tokens Safely">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"JWT Decoder: How to Inspect JSON Web Tokens Safely","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-06-15","dateModified":"2024-06-15","description":"Learn how to decode and inspect JWTs securely using client-side tools. Understand JWT structure, common claims, and why you should never paste tokens into server-side decoders."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">JWT Decoder: How to Inspect JSON Web Tokens Safely</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: June 15, 2024 · Last updated: June 15, 2024 · 10 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">You need to debug a JWT. Maybe authentication is failing, maybe a user's permissions seem wrong, or maybe you're just trying to understand what's actually inside that opaque token string.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">So you do what everyone does: you Google "JWT decoder" and paste your token into the first result that pops up.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">But wait. Should you really be pasting production tokens into some random online tool?</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What is a JWT?</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">A JSON Web Token (JWT) is a compact, URL-safe way to represent claims between two parties. You've seen them if you've worked with OAuth, OpenID Connect, or most modern authentication systems.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Every JWT has three parts, separated by dots:</p>

        <div class="example-box" style="margin:1rem 0">eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c</div>

        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>Header:</strong> The first part contains metadata (algorithm used, token type)</li>
          <li><strong>Payload:</strong> The second part contains the claims (user data, permissions, expiration)</li>
          <li><strong>Signature:</strong> The third part verifies the token hasn't been tampered with</li>
        </ul>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Each part is Base64URL encoded. That's why you need a decoder to read what's actually inside.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Why You Need to Decode JWTs</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Developers decode JWTs constantly. Here are the most common scenarios:</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Debugging authentication issues.</strong> A user can't log in, and you need to see what claims their token actually contains versus what your backend expects.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Checking token expiration.</strong> The dreaded <code>exp</code> claim. Is the token expired? When was it issued? You need to decode it to find out.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Verifying claims.</strong> Does the token contain the right roles? Is the user ID correct? Are the permissions what you configured?</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Understanding OAuth flows.</strong> When integrating with identity providers like Auth0, Okta, or Azure AD, you often need to inspect the tokens they return.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Troubleshooting API 401 errors.</strong> The API says "unauthorized" but doesn't tell you why. Decoding the token often reveals the issue—wrong audience, expired, missing scope.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">The Security Problem with Online Decoders</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Here's the uncomfortable truth about most JWT decoders: they send your token to their server.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This matters because JWTs contain sensitive information:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>User IDs and email addresses</li>
          <li>Role and permission data</li>
          <li>Session identifiers</li>
          <li>Custom claims specific to your application</li>
        </ul>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">When you paste a token into a server-side decoder, that token gets transmitted. It might be logged. It might be stored. Even if the site seems trustworthy, you have no way to verify what happens to your data once it leaves your browser.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">"But the token is expired anyway."</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Even expired tokens reveal your authentication structure. An attacker can learn what claims you use, how you structure permissions, and what identity provider you're using. This is valuable reconnaissance for targeting your system.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For enterprise developers, there's also the compliance angle. Sending tokens containing PII to third-party servers could violate your organization's data handling policies, GDPR requirements, or SOC 2 controls.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Client-Side vs Server-Side Decoders</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The key difference comes down to where the decoding happens.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Server-side decoders</strong> receive your token, process it on their backend, and return the decoded result. Your token travels across the internet to their infrastructure.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Client-side decoders</strong> run entirely in your browser. The token never leaves your machine. All the Base64 decoding and JSON parsing happens locally using JavaScript.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">You can verify this yourself. Open your browser's developer tools, go to the Network tab, and paste a token. If no requests fire, it's truly client-side.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">A Safer Approach: JSON Suite's JWT Decoder</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This is exactly why I built the <a href="/jwt-decoder">JWT Decoder at JSON Suite</a>. It's designed with security as the first priority.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>100% client-side processing.</strong> Your token never leaves your browser. Period. No network requests, no server-side logging, no data collection.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Clean, readable output.</strong> The decoder displays the header, payload, and signature as separate, properly formatted JSON blocks.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Human-readable timestamps.</strong> Those Unix timestamps in <code>exp</code>, <code>iat</code>, and <code>nbf</code> claims? The decoder converts them to actual dates so you can see at a glance when the token expires.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Zero friction.</strong> No account required. No signup. No tracking. Just paste and decode.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Open for inspection.</strong> Don't trust me? Check your Network tab. You'll see zero outbound requests when you decode a token.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Understanding JWT Claims</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Once you decode a token, you'll see various claims. Here are the standard ones you'll encounter:</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Registered Claims</h3>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Claim</th><th>Name</th><th>Description</th></tr></thead>
            <tbody>
              <tr><td><code>iss</code></td><td>Issuer</td><td>Who created and signed this token</td></tr>
              <tr><td><code>sub</code></td><td>Subject</td><td>The user or entity this token represents</td></tr>
              <tr><td><code>aud</code></td><td>Audience</td><td>Who this token is intended for</td></tr>
              <tr><td><code>exp</code></td><td>Expiration</td><td>When this token expires (Unix timestamp)</td></tr>
              <tr><td><code>iat</code></td><td>Issued At</td><td>When this token was created</td></tr>
              <tr><td><code>nbf</code></td><td>Not Before</td><td>Token isn't valid before this time</td></tr>
              <tr><td><code>jti</code></td><td>JWT ID</td><td>Unique identifier for this specific token</td></tr>
            </tbody>
          </table>
        </div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Custom Claims</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Beyond the standard claims, you'll often see custom claims specific to your application or identity provider:</p>

        <div class="example-box" style="margin:1rem 0">{
  "sub": "user_123",
  "email": "developer@example.com",
  "roles": ["admin", "developer"],
  "permissions": ["read:users", "write:users"],
  "org_id": "org_456",
  "feature_flags": ["beta_dashboard", "new_editor"]
}</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Custom claims can contain anything. User metadata, feature flags, tenant information, permission sets—whatever your application needs to authorize requests.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Decoding JWTs in Code</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For quick debugging, an online decoder is perfect. But sometimes you need to decode tokens programmatically. Here's how to do it in JavaScript:</p>

        <div class="example-box" style="margin:1rem 0">function decodeJWT(token) {
  const parts = token.split('.');
  
  if (parts.length !== 3) {
    throw new Error('Invalid JWT format');
  }
  
  const header = JSON.parse(atob(parts[0]));
  const payload = JSON.parse(atob(parts[1]));
  
  return { header, payload, signature: parts[2] };
}

// Usage
const token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...';
const decoded = decodeJWT(token);

console.log('Header:', decoded.header);
console.log('Payload:', decoded.payload);

// Check if expired
const now = Math.floor(Date.now() / 1000);
if (decoded.payload.exp && decoded.payload.exp < now) {
  console.log('Token is expired');
}</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This is essentially what client-side decoders do under the hood. The <code>atob()</code> function handles Base64 decoding, and <code>JSON.parse()</code> converts the result to an object.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For production code, you'd want to handle the URL-safe Base64 variant and add proper error handling. But for understanding the concept, this demonstrates why client-side decoding works—and why server-side decoding is unnecessary.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Important: Decoding ≠ Verifying</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Here's a critical security point that many developers miss:</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Decoding a JWT does not verify it.</strong></p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Anyone can create a JWT with any claims they want. The only thing that makes a JWT trustworthy is signature verification. That requires the secret key (for HMAC algorithms) or the public key (for RSA/ECDSA).</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">What decoding tells you:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>What claims the token contains</li>
          <li>When it was issued and when it expires</li>
          <li>What algorithm was used</li>
        </ul>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">What decoding does NOT tell you:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Whether the token is authentic</li>
          <li>Whether it was actually issued by who it claims</li>
          <li>Whether it's safe to trust in your application</li>
        </ul>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Never trust decoded claims in production code.</strong> Always verify the signature using a proper JWT library like <code>jsonwebtoken</code> (Node.js), <code>PyJWT</code> (Python), or your framework's built-in JWT handling.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Client-side decoders like <a href="/jwt-decoder">JSON Suite's JWT Decoder</a> are for debugging and inspection. Your backend must still verify signatures before trusting any token.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Best Practices for JWT Debugging</h2>
        <ol style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>Use client-side decoders</strong> for inspecting tokens, especially production tokens or tokens from live systems.</li>
          <li><strong>Never paste tokens in public forums.</strong> Even in Stack Overflow questions, redact or use fake tokens.</li>
          <li><strong>Check expiration first.</strong> The <code>exp</code> claim is the most common cause of authentication failures.</li>
          <li><strong>Compare expected vs actual claims.</strong> Many auth bugs come from mismatched audience (<code>aud</code>) or issuer (<code>iss</code>) claims.</li>
          <li><strong>Watch for clock skew.</strong> If <code>nbf</code> or <code>exp</code> checks fail intermittently, server time synchronization might be the issue.</li>
          <li><strong>Rotate tokens regularly.</strong> Long-lived tokens that get logged or leaked are a bigger risk than short-lived ones.</li>
        </ol>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Conclusion</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JWTs are everywhere in modern authentication. Knowing how to decode and inspect them is essential for debugging auth issues, understanding OAuth flows, and troubleshooting API errors.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">But security matters. Every time you paste a token into an online decoder, you're potentially exposing user data, authentication patterns, and system architecture.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Client-side decoders solve this problem. Your tokens stay in your browser, never transmitted anywhere.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Next time you need to debug a JWT, try the <a href="/jwt-decoder">JWT Decoder at JSON Suite</a>. It's free, secure, and runs entirely in your browser. No signup, no tracking, no data collection—just fast, safe JWT inspection.</p>
      </div>
    </article>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="what-is-jwt">What is JWT — How Token Authentication Works</a></p>
      <p style="margin-bottom:.35rem"><a href="understanding-base64">Understanding Base64 Encoding for Developers</a></p>
      <p style="margin-bottom:.35rem"><a href="json-api-best-practices">JSON API Best Practices for Developers</a></p>
      <p style="margin-bottom:.35rem"><a href="fix-invalid-json">How to Fix Invalid JSON: Common Errors and Auto-Repair</a></p>
      <p style="margin-bottom:.35rem"><a href="llm-token-counter">LLM Token Counter: Estimate OpenAI API Costs</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide for Beginners</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
