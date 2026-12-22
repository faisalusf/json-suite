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
  <title>10+ Common JSON Errors and How to Fix Them | JSON Suite</title>
  <meta name="description" content="The most common JSON parsing errors developers encounter with step-by-step instructions on how to fix each one. Covers trailing commas, quotes, encoding, precision issues, and debugging strategies.">
  <link rel="canonical" href="https://jsonsuit.com/blog/common-json-errors">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/common-json-errors">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/common-json-errors">
  <meta property="og:type" content="article">
  <meta property="og:title" content="10+ Common JSON Errors and How to Fix Them">
  <meta property="og:description" content="Debugging JSON errors? Here are the most common mistakes and how to fix them with practical examples.">
  <meta property="og:url" content="https://jsonsuit.com/blog/common-json-errors">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="10+ Common JSON Errors and Fixes">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"10+ Common JSON Errors and How to Fix Them","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-05-25","dateModified":"2024-06-20","description":"The most common JSON parsing errors and how to fix each one with examples and debugging strategies."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">10+ Common JSON Errors and How to Fix Them</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: May 25, 2024 · Last updated: June 20, 2024 · 11 min read</p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Every developer has seen the dreaded "Unexpected token" or "JSON.parse error" message. JSON has strict syntax rules, and even a tiny mistake breaks the entire document. This comprehensive guide covers all the common errors, debugging strategies, and tools to help you fix JSON issues quickly.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 1: Trailing Commas</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The most common JSON error. JavaScript allows trailing commas, but JSON does not. This trips up developers constantly because they're used to JavaScript's more lenient syntax.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  "name": "Alice",
  "age": 30,
  "city": "NYC",  // ← trailing comma - NOT allowed!
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Fixed:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  "name": "Alice",
  "age": 30,
  "city": "NYC"
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Rule:</strong> The last item in an object or array must NOT have a comma after it. This applies to both arrays and objects at every nesting level.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 2: Single Quotes Instead of Double Quotes</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON requires double quotes for all strings and keys. Single quotes are completely invalid, even though many programming languages allow them for strings.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{'name': 'Alice', 'city': 'NYC'}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Fixed:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"name": "Alice", "city": "NYC"}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Rule:</strong> Always use double quotes (<code>"</code>) for both keys and string values. Never single quotes (<code>'</code>) or backticks.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 3: Unquoted Keys</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">In JavaScript objects, keys don't need quotes unless they contain special characters. In JSON, all keys must be double-quoted strings — no exceptions.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{name: "Alice", age: 30, isActive: true}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Fixed:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"name": "Alice", "age": 30, "isActive": true}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Rule:</strong> Every key in JSON must be a double-quoted string, even if it's a simple identifier.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 4: Missing Commas Between Properties</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Forgetting a comma between key-value pairs is easy to do, especially when editing multi-line JSON manually or when copy-pasting sections.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  "name": "Alice"
  "age": 30
  "city": "NYC"
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Fixed:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  "name": "Alice",
  "age": 30,
  "city": "NYC"
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Rule:</strong> Every key-value pair must be followed by a comma, except the last one. Same applies to array elements.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 5: Unmatched Brackets or Braces</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Opening a bracket or brace without closing it — or closing one that was never opened. This is especially common in deeply nested structures.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"users": [{"name": "Alice"}, {"name": "Bob"}}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Fixed:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"users": [{"name": "Alice"}, {"name": "Bob"}]}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Rule:</strong> Every <code>{</code> needs a matching <code>}</code>, and every <code>[</code> needs a matching <code>]</code>. Use an editor with bracket matching and highlighting to catch these errors quickly.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 6: Invalid Escape Sequences</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON strings support a limited set of escape sequences. Using unsupported escapes or forgetting to escape special characters causes parsing failures.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"path": "C:\Users\name"}  // backslash not escaped
{"message": "Say "hello""}  // quotes not escaped</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Fixed:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"path": "C:\\Users\\name"}
{"message": "Say \"hello\""}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Valid escape sequences in JSON:</strong></p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><code>\"</code> — double quote</li>
          <li><code>\\</code> — backslash</li>
          <li><code>\/</code> — forward slash (optional)</li>
          <li><code>\b</code> — backspace</li>
          <li><code>\f</code> — form feed</li>
          <li><code>\n</code> — newline</li>
          <li><code>\r</code> — carriage return</li>
          <li><code>\t</code> — tab</li>
          <li><code>\uXXXX</code> — Unicode character (4 hex digits)</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 7: NaN and Infinity Values</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JavaScript's special numeric values <code>NaN</code>, <code>Infinity</code>, and <code>-Infinity</code> are not valid in JSON. They must be represented differently.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid (will fail to parse):</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"result": NaN, "max": Infinity, "min": -Infinity}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Options for fixing:</strong></p>
        <div class="example-box" style="margin:.5rem 0">// Option 1: Use null for missing/invalid values
{"result": null, "max": null, "min": null}

// Option 2: Use string representations
{"result": "NaN", "max": "Infinity", "min": "-Infinity"}

// Option 3: Use very large numbers (if appropriate)
{"max": 1.7976931348623157e+308}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Note:</strong> When using JSON.stringify() in JavaScript, NaN and Infinity are automatically converted to <code>null</code>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 8: Comments in JSON</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Standard JSON does not support comments. This surprises many developers who want to document their configuration files.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  // This is a comment - NOT ALLOWED
  "name": "Alice",
  /* Multi-line comments
     are also invalid */
  "age": 30
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Workarounds:</strong></p>
        <div class="example-box" style="margin:.5rem 0">// Option 1: Use a "_comment" field (ignored by most parsers)
{
  "_comment": "User configuration settings",
  "name": "Alice",
  "age": 30
}

// Option 2: Use JSON5 or JSONC format (requires special parser)
// Option 3: Use YAML instead for config files (supports comments)</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 9: Duplicate Keys</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">While technically valid JSON (parsers accept it), duplicate keys cause unpredictable behavior. Different parsers handle duplicates differently — some keep the first value, others keep the last.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Problematic:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  "name": "Alice",
  "age": 30,
  "name": "Bob"  // Duplicate key - unpredictable!
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Best practice:</strong> Ensure all keys within an object are unique. Our <a href="../json-formatter">JSON Formatter</a> can detect and warn about duplicate keys.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 10: Incorrect Boolean and Null Casing</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON boolean and null values must be lowercase. Other casings are treated as invalid or as string values.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Invalid:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  "isActive": True,
  "isAdmin": FALSE,
  "middleName": NULL,
  "verified": TRUE
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Fixed:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{
  "isActive": true,
  "isAdmin": false,
  "middleName": null,
  "verified": true
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Rule:</strong> Always use lowercase <code>true</code>, <code>false</code>, and <code>null</code>. Python developers: note that Python uses <code>True</code>, <code>False</code>, and <code>None</code> — but JSON requires lowercase.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 11: Unicode and Encoding Issues</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON must be encoded in UTF-8 (per RFC 8259). Character encoding mismatches cause parsing failures or garbled text.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Common symptoms:</strong></p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Replacement characters appearing: <code>{"name": "Caf�"}</code></li>
          <li>Unexpected characters: <code>{"name": "CafÃ©"}</code></li>
          <li>Parse errors on seemingly valid JSON</li>
        </ul>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Solutions:</strong></p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Ensure source files are saved as UTF-8 (without BOM)</li>
          <li>Set proper Content-Type header: <code>application/json; charset=utf-8</code></li>
          <li>Use Unicode escape sequences for problematic characters: <code>{"name": "Caf\u00e9"}</code></li>
          <li>Verify database and API connections use UTF-8</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error 12: Numeric Precision Issues</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON numbers are parsed as IEEE 754 double-precision floating-point numbers in most languages. This causes precision loss for very large integers or precise decimals.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Problem — large ID loses precision:</strong></p>
        <div class="example-box" style="margin:.5rem 0">// Original JSON
{"id": 9007199254740993}

// After parsing in JavaScript
JSON.parse('{"id": 9007199254740993}').id
// Returns: 9007199254740992 (wrong!)</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Solution — use strings for large numbers:</strong></p>
        <div class="example-box" style="margin:.5rem 0">{"id": "9007199254740993"}
{"price": "19.99"}  // For exact decimal (financial data)</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Safe integer range:</strong> Numbers between -(2^53 - 1) and (2^53 - 1) are safe. That's approximately ±9 quadrillion. Beyond that, use strings.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Debugging Strategies: A Systematic Approach</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">When facing a JSON parsing error, follow this systematic debugging process:</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Step 1: Locate the Error Position</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Most JSON parsers report the line number and character position where parsing failed. The actual error is usually slightly before this position — often the previous line or a few characters back.</p>
        <div class="example-box" style="margin:.5rem 0">// Error message example:
SyntaxError: Unexpected token } in JSON at position 47

// This means: look at character 47 and the characters before it</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Step 2: Isolate the Problem</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For large JSON documents, use binary search to isolate the problematic section:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Copy the first half of the JSON and try parsing it</li>
          <li>If it parses, the error is in the second half</li>
          <li>If it fails, the error is in the first half</li>
          <li>Repeat until you find the specific line</li>
        </ul>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Step 3: Check Common Culprits</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">At the error location, check for these issues in order:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Missing or extra comma on the previous line</li>
          <li>Unescaped quotes or backslashes in strings</li>
          <li>Single quotes instead of double quotes</li>
          <li>Unquoted key names</li>
          <li>Missing closing bracket or brace</li>
          <li>Trailing comma before a closing bracket/brace</li>
        </ul>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Step 4: Use a Validator Tool</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Paste your JSON into a validation tool that highlights the exact error location. Our <a href="../json-formatter">JSON Formatter & Validator</a> shows the line number, character position, and highlights the problematic area in red.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">IDE Tips: VS Code JSON Extensions</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Visual Studio Code provides excellent JSON support out of the box, but these extensions make it even better:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>JSON Tools</strong> — Format, minify, and sort JSON with keyboard shortcuts</li>
          <li><strong>Paste JSON as Code</strong> — Generate TypeScript interfaces from JSON samples</li>
          <li><strong>JSON Crack</strong> — Visualize JSON as interactive graphs</li>
          <li><strong>JSON Schema Store</strong> — Auto-complete and validation for common config files</li>
        </ul>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>VS Code built-in features:</strong></p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Format Document (<code>Shift+Alt+F</code>) — auto-formats JSON files</li>
          <li>Bracket Pair Colorization — visually match brackets (enable in settings)</li>
          <li>Error Squiggles — red underlines show syntax errors in real-time</li>
          <li>JSON Schema validation — add <code>"$schema"</code> property for auto-completion</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Command-Line JSON Tools</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For terminal workflows and automation, these CLI tools are invaluable:</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">jq — The Swiss Army Knife for JSON</h3>
        <div class="example-box" style="margin:.5rem 0"># Validate and format JSON
cat data.json | jq .

# Check if file is valid JSON (returns 0 or error)
jq empty data.json

# Pretty-print with 4-space indent
jq --indent 4 . data.json

# Extract specific field
jq '.users[0].name' data.json</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Install: <code>brew install jq</code> (Mac) or <code>apt install jq</code> (Linux)</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Python's json.tool</h3>
        <div class="example-box" style="margin:.5rem 0"># Validate and format (built into Python)
python -m json.tool data.json

# Pipe from curl
curl https://api.example.com/data | python -m json.tool</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Node.js One-Liners</h3>
        <div class="example-box" style="margin:.5rem 0"># Validate JSON
node -e "JSON.parse(require('fs').readFileSync('data.json'))"

# Format with 2-space indent
node -e "console.log(JSON.stringify(JSON.parse(require('fs').readFileSync('data.json')), null, 2))"</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">How to Fix JSON Automatically</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Don't want to hunt for errors manually? Our <a href="../fix-json">Auto-Fix JSON tool</a> detects and repairs many common errors automatically:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Removes trailing commas</li>
          <li>Converts single quotes to double quotes</li>
          <li>Adds quotes to unquoted keys</li>
          <li>Fixes boolean/null casing</li>
          <li>Removes JavaScript-style comments</li>
          <li>Escapes unescaped characters</li>
        </ul>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Just paste your broken JSON and click "Fix" — the tool shows you exactly what it repaired.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">You can also use our <a href="../json-formatter">JSON Formatter & Validator</a> to pinpoint the exact line and character where an error occurs, making manual fixes straightforward.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Prevention Tips</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Avoid JSON errors in the first place with these practices:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Use an editor with JSON syntax highlighting (VS Code, Sublime Text, JetBrains IDEs)</li>
          <li>Enable auto-format on save in your IDE</li>
          <li>Validate JSON before sending it to an API</li>
          <li>Use TypeScript or JSON Schema validation to catch errors at compile time</li>
          <li>Never manually edit minified JSON — format it first, edit, then minify</li>
          <li>Use <code>JSON.stringify()</code> to generate JSON instead of string concatenation</li>
          <li>Set up pre-commit hooks to validate JSON config files</li>
          <li>Use environment-specific configs instead of commenting out JSON sections</li>
        </ul>
      </div>
    </article>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="how-to-format-json">How to Format JSON — A Complete Beginner's Guide</a></p>
      <p style="margin-bottom:.35rem"><a href="json-vs-xml-vs-yaml">JSON vs XML vs YAML — When to Use Which Format</a></p>
      <p style="margin-bottom:.35rem"><a href="how-to-compare-json">How to Compare Two JSON Files</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide for Beginners</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
