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
  <title>How to Fix Invalid JSON: Common Errors and Auto-Repair Solutions | JSON Suite</title>
  <meta name="description" content="Learn how to identify and fix common JSON syntax errors like missing commas, unquoted keys, and trailing commas. Plus, discover tools that auto-repair broken JSON instantly.">
  <link rel="canonical" href="https://jsonsuit.com/blog/fix-invalid-json">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/fix-invalid-json">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/fix-invalid-json">
  <meta property="og:type" content="article">
  <meta property="og:title" content="How to Fix Invalid JSON: Common Errors and Auto-Repair Solutions">
  <meta property="og:description" content="Learn how to identify and fix common JSON syntax errors like missing commas, unquoted keys, and trailing commas. Plus, discover tools that auto-repair broken JSON instantly.">
  <meta property="og:url" content="https://jsonsuit.com/blog/fix-invalid-json">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="How to Fix Invalid JSON: Common Errors and Auto-Repair Solutions">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"How to Fix Invalid JSON: Common Errors and Auto-Repair Solutions","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-06-15","dateModified":"2024-06-15","description":"Learn how to identify and fix common JSON syntax errors like missing commas, unquoted keys, and trailing commas. Plus, discover tools that auto-repair broken JSON instantly."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">How to Fix Invalid JSON: Common Errors and Auto-Repair Solutions</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: June 15, 2024 · Last updated: June 15, 2024 · 10 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">You paste a JSON response from ChatGPT into your code. You hit run. And then... the dreaded error:</p>

        <div class="example-box" style="margin:1rem 0">SyntaxError: Unexpected token ' in JSON at position 42</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Sound familiar?</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Whether it's a malformed API response, output from an LLM that "forgot" JSON rules, or just a copy-paste gone wrong, broken JSON is one of those small problems that can eat up way more time than it should.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The good news? Most JSON errors follow predictable patterns, and many can be fixed automatically. Let's break down the most common culprits and how to handle them.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">The Most Common JSON Syntax Errors</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON looks simple, but its strict syntax catches everyone off guard. Here are the errors I see most often:</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">1. Missing or Extra Commas</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This is probably the #1 JSON killer. JSON requires commas between elements, but not after the last one.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Missing comma
{
  "name": "John"
  "age": 30
}

// ❌ Extra trailing comma
{
  "name": "John",
  "age": 30,
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">2. Unquoted Keys</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JavaScript lets you skip quotes on object keys. JSON does not.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Invalid - unquoted keys
{
  name: "John",
  age: 30
}

// ✅ Valid
{
  "name": "John",
  "age": 30
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">3. Single Quotes Instead of Double Quotes</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This one trips up Python developers constantly. JSON only accepts double quotes.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Invalid - single quotes
{
  'name': 'John',
  'city': 'New York'
}

// ✅ Valid
{
  "name": "John",
  "city": "New York"
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">4. Trailing Commas</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Modern JavaScript allows trailing commas in arrays and objects. JSON is not modern JavaScript.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Invalid
{
  "items": [
    "apple",
    "banana",
    "orange",
  ]
}

// ✅ Valid
{
  "items": [
    "apple",
    "banana",
    "orange"
  ]
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">5. Unescaped Special Characters</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Newlines, tabs, and backslashes inside strings need proper escaping.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Invalid - literal newline in string
{
  "message": "Hello
World"
}

// ✅ Valid
{
  "message": "Hello\nWorld"
}</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Backslashes are especially tricky:</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Invalid
{
  "path": "C:\Users\Documents"
}

// ✅ Valid
{
  "path": "C:\\Users\\Documents"
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">6. Missing Brackets or Braces</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Easy to do when editing nested structures by hand.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Missing closing brace
{
  "user": {
    "name": "John",
    "settings": {
      "theme": "dark"
    }
  
}

// ✅ Valid
{
  "user": {
    "name": "John",
    "settings": {
      "theme": "dark"
    }
  }
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">7. Comments in JSON</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON does not support comments. At all. Not <code>//</code>, not <code>/* */</code>, not <code>#</code>.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Invalid
{
  "name": "John", // user's name
  "age": 30 /* years old */
}

// ✅ Valid
{
  "name": "John",
  "age": 30
}</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">If you need comments, consider JSON5 or JSONC (JSON with Comments) for config files. But standard JSON parsers will reject them.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">8. Undefined, NaN, and Infinity</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JavaScript values that JSON doesn't recognize.</p>

        <div class="example-box" style="margin:1rem 0">// ❌ Invalid
{
  "value": undefined,
  "result": NaN,
  "max": Infinity
}

// ✅ Valid alternatives
{
  "value": null,
  "result": null,
  "max": null
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">How to Read JSON Error Messages</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">When <code>JSON.parse()</code> fails, the error message usually tells you where things went wrong.</p>

        <div class="example-box" style="margin:1rem 0">SyntaxError: Unexpected token ' in JSON at position 15</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This tells you:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>What went wrong:</strong> Unexpected token (a single quote in this case)</li>
          <li><strong>Where:</strong> Position 15 in the string</li>
        </ul>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The position is the character index, counting from 0. In most editors, you can jump to that position to find the problem.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Some parsers give more helpful messages:</p>

        <div class="example-box" style="margin:1rem 0">Expected double-quoted property name in JSON at position 15</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This makes it clear: you probably have an unquoted key or single quotes.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Pro tip:</strong> If the error says "Unexpected end of JSON input," you're likely missing a closing bracket, brace, or quote somewhere.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Manual Fix vs Auto-Repair Tools</h2>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">The Manual Approach</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For small JSON files, manual fixing works:</p>
        <ol style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Paste your JSON into an editor with syntax highlighting</li>
          <li>Look for red squiggles or highlighted errors</li>
          <li>Check the line numbers mentioned in error messages</li>
          <li>Fix issues one at a time and re-validate</li>
        </ol>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This is fine for a 10-line config file. But when you're debugging a 500-line API response at 11 PM? Not fun.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">The Auto-Repair Approach</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Auto-repair tools parse your broken JSON, identify fixable issues, and correct them automatically. They handle:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Adding missing quotes around keys</li>
          <li>Converting single quotes to double quotes</li>
          <li>Removing trailing commas</li>
          <li>Escaping special characters</li>
          <li>Fixing minor bracket mismatches</li>
        </ul>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The advantage is speed. What takes 10 minutes of careful manual inspection takes 2 seconds with a good repair tool.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">A Tool That Actually Works</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">I've been using <a href="/fix-json">JSON Suite's Fix JSON tool</a> for this, and it handles most of the common issues I run into.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">A few things I appreciate about it:</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>100% client-side processing</strong> — Your JSON never leaves your browser. For anyone working with sensitive data or API responses containing user information, this matters. There's no server receiving and potentially logging your data.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Auto-detection</strong> — You don't need to know what's wrong. Paste your broken JSON, and it identifies the issues automatically.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Free, no account required</strong> — No sign-up forms, no "create an account to continue" popups. Just paste and fix.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">It won't fix everything (more on that below), but for the common syntax errors that make up 90% of JSON headaches, it's solid.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Before and After: Real Examples</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Let's look at some actual broken JSON and what fixed output looks like.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Example 1: LLM Output with Mixed Issues</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">ChatGPT and other LLMs often produce "almost valid" JSON:</p>

        <div class="example-box" style="margin:1rem 0">// Before (broken)
{
  name: 'John Doe',
  'email': "john@example.com",
  age: 30,
  "bio": "Software developer
who loves JSON",
}

// After (fixed)
{
  "name": "John Doe",
  "email": "john@example.com",
  "age": 30,
  "bio": "Software developer\nwho loves JSON"
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Example 2: Copy-Paste from JavaScript</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Copied from a JS file without thinking:</p>

        <div class="example-box" style="margin:1rem 0">// Before (broken)
{
  id: 123,
  items: ['apple', 'banana', 'orange'],
  active: true, // is active
  metadata: undefined
}

// After (fixed)
{
  "id": 123,
  "items": ["apple", "banana", "orange"],
  "active": true,
  "metadata": null
}</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Example 3: Truncated API Response</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Network issues sometimes cut off responses:</p>

        <div class="example-box" style="margin:1rem 0">// Before (broken - truncated)
{
  "users": [
    {"id": 1, "name": "Alice"},
    {"id": 2, "name": "Bob"

// After (fixed - brackets closed)
{
  "users": [
    {"id": 1, "name": "Alice"},
    {"id": 2, "name": "Bob"}
  ]
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">When Auto-Repair Can't Help</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Let's be honest about limitations. Auto-repair tools fix syntax errors, not logical ones.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Semantic Errors</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">If your JSON is syntactically valid but has wrong data, no tool can help:</p>

        <div class="example-box" style="margin:1rem 0">{
  "user_age": "thirty",
  "is_active": "yes"
}</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This is valid JSON. But if your code expects <code>"user_age"</code> to be a number and <code>"is_active"</code> to be a boolean, you have a semantic error. You'll need to fix that manually.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Missing Required Fields</h3>
        <div class="example-box" style="margin:1rem 0">{
  "name": "John"
}</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">If your API expects <code>"email"</code> to be present, the JSON is broken from a business logic perspective, but it's valid JSON. Auto-repair won't add fields that don't exist.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Severely Corrupted Data</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">If your JSON is completely mangled:</p>

        <div class="example-box" style="margin:1rem 0">{{{name: John age 30 "city</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">There's not enough structure to infer what you meant. Some repair tools will try, but the output might not match your original intent.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Wrong Data Types</h3>
        <div class="example-box" style="margin:1rem 0">{
  "count": "5",
  "prices": "10.99, 20.50, 15.00"
}</div>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Should <code>"count"</code> be an integer? Should <code>"prices"</code> be an array? The tool doesn't know your schema.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For these cases, you need to understand your data requirements and fix things manually.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Quick Checklist for Debugging JSON</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Before reaching for any tool, run through this checklist:</p>
        <ol style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>Are all keys double-quoted?</strong> — Check for unquoted or single-quoted keys</li>
          <li><strong>Are all strings double-quoted?</strong> — Single quotes are invalid</li>
          <li><strong>Is there a trailing comma?</strong> — Check the last item in every array and object</li>
          <li><strong>Are brackets balanced?</strong> — Every <code>{</code> needs a <code>}</code>, every <code>[</code> needs a <code>]</code></li>
          <li><strong>Are special characters escaped?</strong> — Look for newlines, tabs, backslashes in strings</li>
          <li><strong>Are there comments?</strong> — Remove any <code>//</code> or <code>/* */</code> comments</li>
          <li><strong>Are there JavaScript-only values?</strong> — Replace <code>undefined</code>, <code>NaN</code>, <code>Infinity</code> with <code>null</code></li>
        </ol>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">If you've checked all these and still can't find the issue, that's when a tool saves time.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Conclusion</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON syntax errors are annoying, but they're predictable. Once you know the common patterns—unquoted keys, single quotes, trailing commas, unescaped characters—you can spot them quickly.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">For fast fixes, especially with messy LLM output or large API responses, <a href="/fix-json">JSON Suite's Fix JSON tool</a> handles the grunt work automatically. It's client-side, free, and doesn't require an account.</p>

        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Next time ChatGPT hands you "JSON" with single quotes and trailing commas, you'll know exactly what to do.</p>
      </div>
    </article>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">10+ Common JSON Errors and How to Fix Them</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide for Beginners</a></p>
      <p style="margin-bottom:.35rem"><a href="json-tutorial-beginners">JSON Tutorial for Beginners — Learn Step by Step</a></p>
      <p style="margin-bottom:.35rem"><a href="json5-guide">JSON5 Explained: Features, Syntax & When to Use It</a></p>
      <p style="margin-bottom:.35rem"><a href="jwt-decoder-guide">JWT Decoder: How to Inspect JSON Web Tokens Safely</a></p>
      <p style="margin-bottom:.35rem"><a href="llm-token-counter">LLM Token Counter: Estimate OpenAI API Costs</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
