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
  <title>JSON5 Explained: Features, Syntax & When to Use It | JSON Suite</title>
  <meta name="description" content="Learn JSON5 - a superset of JSON with comments, trailing commas, unquoted keys, and more. Compare JSON vs JSONC vs JSON5 and understand when to use each.">
  <link rel="canonical" href="https://jsonsuit.com/blog/json5-guide">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/json5-guide">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/json5-guide">
  <meta property="og:type" content="article">
  <meta property="og:title" content="JSON5 Explained: Features, Syntax & When to Use It">
  <meta property="og:description" content="Master JSON5: comments, trailing commas, unquoted keys, and more. Learn when to choose JSON5 over standard JSON.">
  <meta property="og:url" content="https://jsonsuit.com/blog/json5-guide">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON5 Explained: When to Use It">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"JSON5 Explained: Features, Syntax & When to Use It","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-10-07","dateModified":"2024-10-07"}</script>
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="../assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="../assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
</head>
<body class="nav-ready">
  
  <?php $activePage = 'blog'; include '../includes/navbar.php'; ?>

  <div class="container" style="max-width:800px">
    <div style="margin-top:1rem"><a href="../" style="font-size:.82rem">← Home</a> · <a href="./" style="font-size:.82rem">Blog</a></div>
    <article style="margin-top:1.5rem">
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">JSON5 Explained: Features, Syntax & When to Use It</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: October 7, 2024 · 8 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>If you've ever wished you could add comments to your JSON config files, or been frustrated by a trailing comma error, JSON5 is the answer. It's a superset of JSON designed to be easier for humans to write and maintain.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What is JSON5?</h2>
        <p>JSON5 is an extension of <a href="what-is-json">JSON</a> that adds features from ECMAScript 5.1 (ES5) to make it more human-friendly. It was created by Aseem Kishore in 2012 and is now a community-maintained standard.</p>
        <p>The key philosophy: <strong>JSON5 is a strict subset of ES5</strong>, meaning any valid JSON5 is also valid JavaScript. This makes it intuitive for JavaScript developers and easy to eval() in a pinch (though you should use a proper parser).</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON5 Features</h2>
        
        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">1. Comments</h3>
        <p>Both single-line and multi-line comments are supported:</p>
        <div class="example-box" style="margin:1rem 0">{
  // This is a single-line comment
  name: "MyApp",
  
  /* This is a 
     multi-line comment */
  version: 1.0,
}</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">2. Trailing Commas</h3>
        <p>Add commas after the last item without errors:</p>
        <div class="example-box" style="margin:1rem 0">{
  features: [
    "comments",
    "trailing commas",
    "unquoted keys",  // ← No error!
  ],
}</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">3. Unquoted Object Keys</h3>
        <p>Keys can be unquoted if they're valid identifiers:</p>
        <div class="example-box" style="margin:1rem 0">{
  name: "value",      // Valid: simple identifier
  $price: 99,         // Valid: starts with $
  _private: true,     // Valid: starts with _
  "with-dash": 1,     // Must quote: contains hyphen
  "123num": 2,        // Must quote: starts with number
}</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">4. Single-Quoted Strings</h3>
        <p>Use single or double quotes interchangeably:</p>
        <div class="example-box" style="margin:1rem 0">{
  single: 'Hello, World!',
  double: "Hello, World!",
  mixed: 'He said "Hello"',  // Easier escaping
}</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">5. Hexadecimal Numbers</h3>
        <p>Hex notation for numbers (great for colors):</p>
        <div class="example-box" style="margin:1rem 0">{
  primaryColor: 0x6C5CE7,
  permissions: 0x755,
  maxValue: 0xFFFFFFFF,
}</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">6. Special Numeric Values</h3>
        <p>Infinity and NaN are valid:</p>
        <div class="example-box" style="margin:1rem 0">{
  timeout: Infinity,
  negativeInfinity: -Infinity,
  notANumber: NaN,
  positive: +5,  // Explicit positive sign
}</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">7. Leading/Trailing Decimal Points</h3>
        <p>Numbers can start or end with a decimal:</p>
        <div class="example-box" style="margin:1rem 0">{
  half: .5,      // Same as 0.5
  five: 5.,      // Same as 5.0
  tiny: .001,
}</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">8. Multi-line Strings</h3>
        <p>Strings can span multiple lines using backslash escapes:</p>
        <div class="example-box" style="margin:1rem 0">{
  longText: "This is a very long string \
that spans multiple lines \
for better readability.",
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON vs JSONC vs JSON5</h2>
        <p>These three formats are often confused. Here's how they compare:</p>
        <div class="table-wrap" style="margin:1rem 0">
          <table>
            <thead><tr><th>Feature</th><th>JSON</th><th>JSONC</th><th>JSON5</th></tr></thead>
            <tbody>
              <tr><td>Comments</td><td>❌</td><td>✅</td><td>✅</td></tr>
              <tr><td>Trailing commas</td><td>❌</td><td>✅</td><td>✅</td></tr>
              <tr><td>Unquoted keys</td><td>❌</td><td>❌</td><td>✅</td></tr>
              <tr><td>Single quotes</td><td>❌</td><td>❌</td><td>✅</td></tr>
              <tr><td>Hex numbers</td><td>❌</td><td>❌</td><td>✅</td></tr>
              <tr><td>Infinity/NaN</td><td>❌</td><td>❌</td><td>✅</td></tr>
              <tr><td>Multi-line strings</td><td>❌</td><td>❌</td><td>✅</td></tr>
              <tr><td>Leading/trailing decimals</td><td>❌</td><td>❌</td><td>✅</td></tr>
              <tr><td>Standard</td><td>RFC 8259</td><td>VS Code</td><td>json5.org</td></tr>
            </tbody>
          </table>
        </div>
        <p><strong>JSONC</strong> (JSON with Comments) is a minimal extension used by VS Code for settings files. It only adds comments and trailing commas. <strong>JSON5</strong> goes much further with a richer feature set.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">When to Use JSON5</h2>
        <p><strong>Good use cases:</strong></p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>Configuration files</strong> — Comments document settings, trailing commas simplify diffs</li>
          <li><strong>Development fixtures</strong> — Test data that humans edit frequently</li>
          <li><strong>Build tool configs</strong> — Babel, some webpack plugins support JSON5</li>
          <li><strong>Local data files</strong> — When only your code reads the file</li>
        </ul>
        <p><strong>Not recommended:</strong></p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>API responses</strong> — Clients expect standard JSON</li>
          <li><strong>Data interchange</strong> — Most parsers only support JSON</li>
          <li><strong>Public files</strong> — Broad compatibility requires standard JSON</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Tools That Support JSON5</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>Babel</strong> — babel.config.json5</li>
          <li><strong>Next.js</strong> — next.config.json5 (with plugin)</li>
          <li><strong>Webpack</strong> — Via json5-loader</li>
          <li><strong>Node.js</strong> — Via json5 npm package</li>
          <li><strong>Python</strong> — Via pyjson5 package</li>
          <li><strong>VS Code</strong> — Syntax highlighting for .json5 files</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Using JSON5 in Code</h2>
        <div class="example-box" style="margin:1rem 0">// JavaScript/Node.js
const JSON5 = require('json5');

// Parse JSON5
const config = JSON5.parse(`{
  // Database settings
  host: 'localhost',
  port: 5432,
}`);

// Stringify (outputs standard JSON by default)
JSON5.stringify(config);

// Stringify as JSON5 (preserves formatting)
JSON5.stringify(config, null, 2);
</div>

        <div class="example-box" style="margin:1rem 0"># Python
import pyjson5

# Parse JSON5
config = pyjson5.load(open('config.json5'))

# Convert to standard JSON
import json
json.dumps(config)
</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Converting JSON5 to JSON</h2>
        <p>When you need to use JSON5 files with tools that only accept standard JSON, you'll need to convert. The process strips:</p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li>All comments (// and /* */)</li>
          <li>Trailing commas</li>
          <li>Single quotes → double quotes</li>
          <li>Unquoted keys → quoted keys</li>
          <li>Hex numbers → decimal numbers</li>
          <li>Infinity/NaN → null (or throws, depending on settings)</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Real-World Example</h2>
        <p>Here's a typical JSON5 configuration file:</p>
        <div class="example-box" style="margin:1rem 0">{
  // Application Configuration
  name: 'my-awesome-app',
  version: '2.0.0',
  
  /* Server Settings
     These can be overridden by environment variables */
  server: {
    host: 'localhost',
    port: 3000,
    timeout: Infinity,  // Never timeout in development
  },
  
  // Feature flags
  features: {
    darkMode: true,
    analytics: false,  // Disabled for now
    experimental: {
      newUI: true,
      aiAssistant: false,
    },
  },
  
  // Allowed origins for CORS
  cors: [
    'http://localhost:3000',
    'https://example.com',
    'https://staging.example.com',  // Trailing comma OK
  ],
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Try It Yourself</h2>
        <p>Want to format, validate, or convert JSON5? Use our free <a href="../json5">JSON5 Formatter & Converter</a>. It parses JSON5 with all features, formats it beautifully, and can convert to standard JSON when needed.</p>

        <p>For simpler files with just comments (like VS Code settings), try our <a href="../jsonc-to-json">JSONC to JSON Converter</a>.</p>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Work with JSON5 and related formats:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../json5">JSON5 Formatter & Converter</a> — format and convert JSON5</li>
        <li><a href="../jsonc-to-json">JSONC to JSON</a> — strip comments from JSONC</li>
        <li><a href="../json-formatter">JSON Formatter</a> — format standard JSON</li>
        <li><a href="../fix-json">Fix Invalid JSON</a> — auto-repair broken JSON</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide</a></p>
      <p style="margin-bottom:.35rem"><a href="json-vs-xml-vs-yaml">JSON vs XML vs YAML — Comparison</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">Common JSON Errors and How to Fix Them</a></p>
      <p style="margin-bottom:.35rem"><a href="how-to-format-json">How to Format JSON</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
