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
  <title>What is JSON — A Complete Guide for Beginners | JSON Suite</title>
  <meta name="description" content="Learn what JSON is, its history, syntax rules, data types, and why it's the most popular data format for APIs and web development. Includes examples, security considerations, and JSON Schema introduction.">
  <link rel="canonical" href="https://jsonsuit.com/blog/what-is-json">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/what-is-json">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/what-is-json">
  <meta property="og:type" content="article">
  <meta property="og:title" content="What is JSON — A Complete Guide for Beginners">
  <meta property="og:description" content="Learn what JSON is, its syntax, history, security considerations, and why it's used everywhere in web development.">
  <meta property="og:url" content="https://jsonsuit.com/blog/what-is-json">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="What is JSON — Complete Guide">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"What is JSON — A Complete Guide for Beginners","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-05-18","dateModified":"2024-06-20","description":"Learn what JSON is, how it works, and why it is the most popular data format."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">What is JSON — A Complete Guide for Beginners</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: May 18, 2024 · Last updated: June 20, 2024 · 12 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">If you're learning web development, working with APIs, or handling data in any programming language, you'll encounter JSON almost immediately. It's everywhere — and for good reason. This comprehensive guide explains what JSON is, its history, syntax rules, when to use it, security considerations, and how JSON Schema helps validate your data structures.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON Stands for JavaScript Object Notation</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON (pronounced "jay-son") is a text-based format for representing structured data. Despite its name referencing JavaScript, JSON is completely language-independent. Every major programming language — Python, Java, C#, Go, Ruby, PHP, Swift, Kotlin, Rust — can read and write JSON natively or through standard libraries.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The format uses human-readable text to store and transmit data objects consisting of attribute-value pairs and arrays. Its simplicity and universality have made JSON the dominant data interchange format on the web, surpassing XML in most modern applications.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">The History of JSON: From JavaScript to Web Standard</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON was created by Douglas Crockford in the early 2000s. Crockford, a software architect who later became famous for his book "JavaScript: The Good Parts," noticed that JavaScript's object literal syntax could serve as a lightweight data interchange format. He didn't invent new syntax — he simply recognized that a subset of existing JavaScript notation could be useful for data exchange.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">The first JSON specification was published on json.org in 2002. Unlike XML, which required complex parsing and verbose markup, JSON could be parsed directly by JavaScript's eval() function (though this practice is now discouraged for security reasons). This made it incredibly easy for web developers to work with API responses.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON's popularity exploded with the rise of AJAX (Asynchronous JavaScript and XML) web applications in the mid-2000s. Despite "XML" being in the acronym, developers quickly discovered that JSON was far more convenient for client-server communication. By 2010, JSON had effectively replaced XML as the default format for REST APIs.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON Standards: RFC 8259 and ECMA-404</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON is defined by two complementary standards that ensure consistent implementation across all platforms:</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>RFC 8259</strong> (published December 2017) is the IETF standard that defines JSON as an Internet data format. It specifies the grammar, character encoding requirements (UTF-8), and interoperability considerations. RFC 8259 superseded earlier specifications (RFC 4627 and RFC 7159) and is the authoritative reference for JSON implementations.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>ECMA-404</strong> (2nd edition, December 2017) is the Ecma International standard that provides a minimal, language-independent description of JSON syntax. While RFC 8259 includes guidance for implementers, ECMA-404 focuses purely on the grammar specification.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Both standards agree on the core syntax but RFC 8259 adds important requirements: JSON text must be encoded in UTF-8, parsers should handle duplicate keys gracefully, and implementations should be prepared for potential interoperability issues with numbers outside IEEE 754 double precision range.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON Syntax Rules</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON has a small set of strict rules that make parsing unambiguous:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>Data is organized in <strong>key-value pairs</strong></li>
          <li>Keys must be <strong>double-quoted strings</strong> (no single quotes)</li>
          <li>Values can be: strings, numbers, booleans (<code>true</code>/<code>false</code>), <code>null</code>, arrays, or objects</li>
          <li>Objects are wrapped in curly braces <code>{}</code></li>
          <li>Arrays are wrapped in square brackets <code>[]</code></li>
          <li>Items are separated by commas (no trailing comma allowed)</li>
          <li>No comments are allowed in standard JSON</li>
          <li>Whitespace (spaces, tabs, newlines) is insignificant outside strings</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">A Comprehensive JSON Example</h2>
        <div class="example-box" style="margin:1rem 0">{
  "name": "Sarah Johnson",
  "age": 28,
  "email": "sarah@example.com",
  "isActive": true,
  "balance": 1250.75,
  "middleName": null,
  "hobbies": ["reading", "coding", "hiking"],
  "address": {
    "street": "456 Oak Avenue",
    "city": "San Francisco",
    "state": "CA",
    "zip": "94102",
    "country": "USA"
  },
  "phoneNumbers": [
    {"type": "home", "number": "555-1234"},
    {"type": "work", "number": "555-5678"},
    {"type": "mobile", "number": "555-9012"}
  ],
  "preferences": {
    "newsletter": true,
    "notifications": {
      "email": true,
      "sms": false,
      "push": true
    }
  }
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">This single JSON document demonstrates strings, numbers, booleans, null, arrays, nested objects, and arrays of objects. JSON can represent virtually any data structure by combining these building blocks recursively.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON Data Types Explained</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Type</th><th>Example</th><th>Notes</th></tr></thead>
            <tbody>
              <tr><td>String</td><td><code>"hello world"</code></td><td>Must use double quotes. Supports Unicode and escape sequences (\n, \t, \", \\, \uXXXX)</td></tr>
              <tr><td>Number</td><td><code>42</code>, <code>3.14</code>, <code>-7</code>, <code>1.5e10</code></td><td>Integer or float, scientific notation allowed, no quotes, no leading zeros</td></tr>
              <tr><td>Boolean</td><td><code>true</code>, <code>false</code></td><td>Lowercase only — True, TRUE, FALSE are invalid</td></tr>
              <tr><td>Null</td><td><code>null</code></td><td>Represents empty/missing value, lowercase only</td></tr>
              <tr><td>Array</td><td><code>[1, 2, 3]</code></td><td>Ordered list of values, can be mixed types, can be nested</td></tr>
              <tr><td>Object</td><td><code>{"key": "value"}</code></td><td>Unordered key-value pairs, keys must be unique strings</td></tr>
            </tbody>
          </table>
        </div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem;margin-top:1rem">Note that JSON does not have a native date/time type. Dates are typically represented as ISO 8601 strings (e.g., <code>"2025-05-18T10:30:00Z"</code>) or Unix timestamps (e.g., <code>1716029400</code>).</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON vs XML: A Detailed Comparison</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Before JSON became dominant, XML was the standard for data interchange. Here's how they compare:</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Aspect</th><th>JSON</th><th>XML</th></tr></thead>
            <tbody>
              <tr><td>Syntax</td><td>Lightweight, minimal punctuation</td><td>Verbose with opening/closing tags</td></tr>
              <tr><td>Data Types</td><td>Native types (string, number, boolean, null, array, object)</td><td>Everything is text, types via schema</td></tr>
              <tr><td>Parsing</td><td>Fast, direct mapping to objects</td><td>Slower, requires DOM or SAX parsing</td></tr>
              <tr><td>File Size</td><td>30-50% smaller for equivalent data</td><td>Larger due to tag repetition</td></tr>
              <tr><td>Comments</td><td>Not allowed in standard JSON</td><td>Supported with &lt;!-- --&gt; syntax</td></tr>
              <tr><td>Attributes</td><td>No concept of attributes</td><td>Elements can have attributes</td></tr>
              <tr><td>Namespaces</td><td>Not supported</td><td>Full namespace support</td></tr>
              <tr><td>Schema</td><td>JSON Schema (separate standard)</td><td>XSD, DTD (mature, integrated)</td></tr>
              <tr><td>Browser Support</td><td>Native JSON.parse(), JSON.stringify()</td><td>Requires DOMParser</td></tr>
              <tr><td>Human Readability</td><td>Excellent for small documents</td><td>Better for document-like content</td></tr>
            </tbody>
          </table>
        </div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem;margin-top:1rem">JSON wins for API communication and data storage, while XML remains relevant for document formats (DOCX, SVG), enterprise integrations (SOAP), and systems requiring strict schema validation with namespaces.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Where is JSON Used?</h2>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>REST APIs</strong> — nearly every modern API sends and receives JSON (Twitter, GitHub, Stripe, etc.)</li>
          <li><strong>Configuration files</strong> — package.json (Node.js), tsconfig.json (TypeScript), settings.json (VS Code)</li>
          <li><strong>Databases</strong> — MongoDB stores documents as BSON (binary JSON), PostgreSQL has JSONB columns, DynamoDB uses JSON</li>
          <li><strong>Web Storage</strong> — localStorage and sessionStorage use JSON strings</li>
          <li><strong>Data exchange</strong> — between microservices, mobile apps, and web clients</li>
          <li><strong>Webhooks</strong> — Stripe, GitHub, Slack, Twilio all send JSON payloads</li>
          <li><strong>GraphQL</strong> — queries return JSON responses</li>
          <li><strong>Logging</strong> — structured logging in JSON format for easy parsing</li>
          <li><strong>Message Queues</strong> — RabbitMQ, Kafka, SQS messages often contain JSON</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">When NOT to Use JSON</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">While JSON is versatile, it's not the right choice for every situation:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>Binary data</strong> — JSON is text-based and cannot efficiently represent binary data. Images, videos, and files should use dedicated formats or Base64 encoding (which increases size by ~33%)</li>
          <li><strong>Streaming data</strong> — Standard JSON requires the entire document to be valid, making it unsuitable for streaming. Consider NDJSON (Newline Delimited JSON) or JSON Streaming for continuous data</li>
          <li><strong>Circular references</strong> — JSON cannot represent circular data structures. If object A references object B which references object A, JSON.stringify() will throw an error</li>
          <li><strong>Very large datasets</strong> — For multi-gigabyte data, columnar formats like Parquet or binary formats like Protocol Buffers are more efficient</li>
          <li><strong>Documents with mixed content</strong> — For documents combining text, markup, and metadata (like word processor files), XML or specialized formats work better</li>
          <li><strong>Type-critical applications</strong> — JSON numbers have precision limits (IEEE 754 double). For financial applications requiring exact decimal precision, strings or specialized formats may be safer</li>
          <li><strong>Configuration needing comments</strong> — Standard JSON doesn't support comments. Use JSONC, JSON5, or YAML for commented configuration files</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON Security Considerations</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Working with JSON requires awareness of several security concerns:</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">JSON Injection</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">When user input is concatenated into JSON strings without proper escaping, attackers can inject malicious content. Always use proper JSON encoding functions (JSON.stringify() in JavaScript, json.dumps() in Python) rather than string concatenation.</p>
        <div class="example-box" style="margin:1rem 0">// WRONG - vulnerable to injection
const json = '{"name": "' + userInput + '"}';

// CORRECT - properly escaped
const json = JSON.stringify({ name: userInput });</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Denial of Service (DoS)</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Deeply nested JSON structures or extremely large documents can exhaust memory and CPU during parsing. Implement depth limits and maximum size restrictions when accepting JSON from untrusted sources. Most web frameworks allow configuring these limits.</p>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Prototype Pollution (JavaScript)</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">In JavaScript, carelessly merging JSON data into objects can allow attackers to modify Object.prototype through keys like <code>__proto__</code> or <code>constructor</code>. Use Object.create(null) for data objects or sanitize keys from untrusted JSON.</p>
        <div class="example-box" style="margin:1rem 0">// Potentially dangerous - if json contains __proto__
Object.assign(config, JSON.parse(untrustedJson));

// Safer - create object with no prototype
const data = Object.assign(Object.create(null), JSON.parse(untrustedJson));</div>

        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Sensitive Data Exposure</h3>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON.stringify() will serialize all enumerable properties, potentially exposing sensitive data. Always explicitly select which fields to include in API responses rather than serializing entire objects.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON vs JavaScript Objects</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">While JSON looks like JavaScript object syntax, there are important differences:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li>JSON keys <strong>must</strong> be quoted — JS objects don't require it</li>
          <li>JSON doesn't support functions, undefined, Symbol, or BigInt</li>
          <li>JSON doesn't allow comments</li>
          <li>JSON doesn't allow trailing commas</li>
          <li>JSON is always a string — it needs to be parsed into an object</li>
          <li>JSON strings must use double quotes — JS allows single quotes</li>
          <li>JSON numbers cannot be NaN, Infinity, or have leading zeros</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Working with JSON in Code</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>JavaScript:</strong></p>
        <div class="example-box" style="margin:.5rem 0 1rem">// Parse JSON string → object
const data = JSON.parse('{"name": "Alice", "age": 30}');
console.log(data.name); // "Alice"

// Convert object → JSON string
const json = JSON.stringify(data, null, 2);
console.log(json); // formatted JSON

// With error handling
try {
  const result = JSON.parse(untrustedInput);
} catch (e) {
  console.error('Invalid JSON:', e.message);
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem"><strong>Python:</strong></p>
        <div class="example-box" style="margin:.5rem 0 1rem">import json

# Parse JSON string → dictionary
data = json.loads('{"name": "Alice", "age": 30}')
print(data["name"])  # "Alice"

# Convert dictionary → JSON string
json_str = json.dumps(data, indent=2)

# Read JSON from file
with open('data.json', 'r') as f:
    data = json.load(f)

# Write JSON to file
with open('output.json', 'w') as f:
    json.dump(data, f, indent=2)</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Introduction to JSON Schema</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON Schema is a vocabulary that allows you to annotate and validate JSON documents. It defines the structure, types, and constraints that JSON data must conform to — similar to how XSD works for XML.</p>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Here's a simple example of a JSON Schema:</p>
        <div class="example-box" style="margin:1rem 0">{
  "$schema": "https://json-schema.org/draft/2020-12/schema",
  "type": "object",
  "properties": {
    "name": {
      "type": "string",
      "minLength": 1,
      "maxLength": 100
    },
    "email": {
      "type": "string",
      "format": "email"
    },
    "age": {
      "type": "integer",
      "minimum": 0,
      "maximum": 150
    },
    "hobbies": {
      "type": "array",
      "items": { "type": "string" }
    }
  },
  "required": ["name", "email"]
}</div>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">JSON Schema enables:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><strong>Validation</strong> — Automatically verify that incoming JSON matches expected structure</li>
          <li><strong>Documentation</strong> — Schema serves as machine-readable API documentation</li>
          <li><strong>Code generation</strong> — Generate TypeScript interfaces, Python classes, or database models from schemas</li>
          <li><strong>IDE support</strong> — Get autocompletion and validation in VS Code, JetBrains IDEs</li>
          <li><strong>API contracts</strong> — Define clear contracts between frontend and backend teams</li>
        </ul>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Learn more in our detailed guide: <a href="json-schema-explained">JSON Schema Explained</a>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Try It Yourself</h2>
        <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">Want to practice with JSON? Try our free tools:</p>
        <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
          <li><a href="../json-formatter">JSON Formatter</a> — paste JSON and see it beautifully formatted with syntax highlighting</li>
          <li><a href="../json-tree">JSON Tree Viewer</a> — visualize JSON as an interactive, expandable tree</li>
          <li><a href="../fix-json">Fix JSON</a> — automatically repair broken JSON with detailed error reports</li>
          <li><a href="../json-schema">JSON Schema Validator</a> — validate your JSON against a schema</li>
          <li><a href="../json-diff">JSON Diff</a> — compare two JSON documents and see the differences</li>
        </ul>
      </div>
    </article>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="json-tutorial-beginners">JSON Tutorial for Beginners — Learn Step by Step</a></p>
      <p style="margin-bottom:.35rem"><a href="json-in-multiple-languages">JSON in Multiple Languages — Python, Java, PHP & More</a></p>
      <p style="margin-bottom:.35rem"><a href="how-to-format-json">How to Format JSON — A Complete Beginner's Guide</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">10+ Common JSON Errors and How to Fix Them</a></p>
      <p style="margin-bottom:.35rem"><a href="json-vs-xml-vs-yaml">JSON vs XML vs YAML — When to Use Which</a></p>
      <p style="margin-bottom:.35rem"><a href="how-to-compare-json">How to Compare Two JSON Files</a></p>
      <p style="margin-bottom:.35rem"><a href="json-schema-explained">JSON Schema Explained</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
