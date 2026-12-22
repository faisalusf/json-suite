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
  <title>JSON Schema Explained — Validate Your API Data | JSON Suite</title>
  <meta name="description" content="Learn what JSON Schema is, how to write validation rules, and how to validate API data. Practical guide with examples for developers.">
  <link rel="canonical" href="https://jsonsuit.com/blog/json-schema-explained">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/json-schema-explained">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/json-schema-explained">
  <meta property="og:type" content="article">
  <meta property="og:title" content="JSON Schema Explained — Validate Your Data">
  <meta property="og:description" content="Learn how to use JSON Schema to validate API data and configuration files.">
  <meta property="og:url" content="https://jsonsuit.com/blog/json-schema-explained">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON Schema Explained">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"JSON Schema Explained — Validate Your API Data","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-05-28","dateModified":"2024-09-07"}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">JSON Schema Explained — Validate Your API Data</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: May 28, 2024 · Last updated: September 7, 2024 · 6 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>How do you ensure that JSON data from an API, a form submission, or a config file has the correct structure? You write a JSON Schema. Think of it as a contract that describes exactly what valid data looks like — what fields are required, what types they should be, and what values are acceptable. If you're new to JSON, first check out our guide on <a href="what-is-json">what JSON is</a>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What is JSON Schema?</h2>
        <p>JSON Schema is itself written in JSON. It describes the expected structure of a JSON document — similar to how a TypeScript interface defines the shape of an object, or how an XML DTD/XSD validates XML documents. JSON Schema is an open standard (currently at Draft 2020-12) supported by validators in every major language.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">A Simple Example</h2>
        <p>Given this JSON data:</p>
        <div class="example-box" style="margin:1rem 0">{"name": "Alice", "age": 30, "email": "alice@example.com"}</div>
        <p>A schema that validates it:</p>
        <div class="example-box" style="margin:1rem 0">{
  "$schema": "https://json-schema.org/draft/2020-12/schema",
  "type": "object",
  "properties": {
    "name": {"type": "string", "minLength": 1},
    "age": {"type": "integer", "minimum": 0, "maximum": 150},
    "email": {"type": "string", "format": "email"}
  },
  "required": ["name", "email"]
}</div>
        <p>This schema says: the data must be an object with a required <code>name</code> (non-empty string) and <code>email</code> (valid email format), plus an optional <code>age</code> (integer between 0 and 150).</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Schema Keywords Reference</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Keyword</th><th>Purpose</th><th>Example</th></tr></thead>
            <tbody>
              <tr><td><code>type</code></td><td>Expected data type</td><td><code>"string"</code>, <code>"number"</code>, <code>"object"</code>, <code>"array"</code></td></tr>
              <tr><td><code>properties</code></td><td>Define object fields</td><td><code>{"name": {"type": "string"}}</code></td></tr>
              <tr><td><code>required</code></td><td>Fields that must exist</td><td><code>["name", "email"]</code></td></tr>
              <tr><td><code>items</code></td><td>Schema for array items</td><td><code>{"type": "string"}</code></td></tr>
              <tr><td><code>minimum/maximum</code></td><td>Number range</td><td><code>"minimum": 0</code></td></tr>
              <tr><td><code>minLength/maxLength</code></td><td>String length</td><td><code>"maxLength": 100</code></td></tr>
              <tr><td><code>pattern</code></td><td>Regex for strings</td><td><code>"pattern": "^[A-Z]"</code></td></tr>
              <tr><td><code>enum</code></td><td>Allowed values</td><td><code>"enum": ["active", "inactive"]</code></td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Nested Objects and Arrays</h2>
        <p>Schemas can validate deeply nested structures:</p>
        <div class="example-box" style="margin:1rem 0">{
  "type": "object",
  "properties": {
    "name": {"type": "string"},
    "address": {
      "type": "object",
      "properties": {
        "city": {"type": "string"},
        "zip": {"type": "string", "pattern": "^[0-9]{5}$"}
      },
      "required": ["city"]
    },
    "tags": {
      "type": "array",
      "items": {"type": "string"},
      "minItems": 1
    }
  }
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Where JSON Schema is Used</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>OpenAPI/Swagger</strong> — API documentation uses JSON Schema to define request/response bodies</li>
          <li><strong>Form validation</strong> — Libraries like Ajv (JavaScript) validate form data against schemas</li>
          <li><strong>Configuration files</strong> — VS Code uses schemas to validate settings.json, package.json, etc.</li>
          <li><strong>Data contracts</strong> — Microservices agree on data formats using shared schemas</li>
          <li><strong>Code generation</strong> — Generate TypeScript types, validation code, or documentation from schemas</li>
          <li><strong>Testing</strong> — Validate API responses in automated tests</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Validation Libraries</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>JavaScript:</strong> Ajv (fastest), Zod, Yup</li>
          <li><strong>Python:</strong> jsonschema, pydantic</li>
          <li><strong>Java:</strong> everit-org/json-schema</li>
          <li><strong>Go:</strong> xeipuuv/gojsonschema</li>
          <li><strong>.NET:</strong> Newtonsoft.Json.Schema</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Learn More About JSON</h2>
        <p>JSON Schema works hand-in-hand with other JSON concepts. Learn about <a href="json-api-best-practices">JSON API best practices</a> for designing well-structured APIs, explore <a href="common-json-errors">common JSON errors</a> to avoid, and understand <a href="how-to-format-json">how to format JSON</a> for better readability. For API security, check out our guide on <a href="what-is-jwt">JWT authentication</a>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Generate a Schema Automatically</h2>
        <p>Don't want to write schemas by hand? Our <a href="../json-schema">JSON Schema Generator</a> creates a schema from sample data. Paste your JSON, click Generate, and get a complete schema instantly. You can then refine it by adding constraints, patterns, and descriptions.</p>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Work with JSON Schema using these free tools:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../json-schema">JSON Schema Generator</a> — generate schemas from sample data</li>
        <li><a href="../json-formatter">JSON Formatter</a> — format and validate your JSON</li>
        <li><a href="../json-to-typescript">JSON to TypeScript</a> — generate TypeScript interfaces</li>
        <li><a href="../json-compare">JSON Compare</a> — compare JSON documents</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="what-is-jwt">What is JWT — Token Authentication</a></p>
      <p style="margin-bottom:.35rem"><a href="json-api-best-practices">JSON API Best Practices</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">10+ Common JSON Errors</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
