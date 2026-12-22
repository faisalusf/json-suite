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
  <title>JSON.stringify vs JSON.parse — Differences Explained | JSON Suite</title>
  <meta name="description" content="Understand the difference between JSON.stringify and JSON.parse in JavaScript. Learn when to use each, how replacers and revivers work, and common pitfalls to avoid.">
  <link rel="canonical" href="https://jsonsuit.com/blog/json-stringify-parse-explained">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/json-stringify-parse-explained">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/json-stringify-parse-explained">
  <meta property="og:type" content="article">
  <meta property="og:title" content="JSON.stringify vs JSON.parse — Differences Explained">
  <meta property="og:description" content="Learn the difference between JSON.stringify and JSON.parse with practical examples and common gotchas.">
  <meta property="og:url" content="https://jsonsuit.com/blog/json-stringify-parse-explained">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON.stringify vs JSON.parse Explained">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"JSON.stringify vs JSON.parse — Differences Explained","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-07-25","dateModified":"2024-09-07","description":"Understand the difference between JSON.stringify and JSON.parse in JavaScript."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">JSON.stringify vs JSON.parse — Differences Explained</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: July 25, 2024 · Last updated: September 7, 2024 · 6 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>These two functions are the core of JSON handling in JavaScript. They work in opposite directions, and understanding them fully — including their quirks — will save you from hard-to-debug bugs. For a deeper dive into JSON parsing, see our complete <a href="parse-json-javascript">JavaScript JSON parsing guide</a>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">The One-Line Summary</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Function</th><th>Direction</th><th>Returns</th></tr></thead>
            <tbody>
              <tr><td><code>JSON.parse(str)</code></td><td>JSON string → JS value</td><td>Object, array, string, number, boolean, or null</td></tr>
              <tr><td><code>JSON.stringify(val)</code></td><td>JS value → JSON string</td><td>String</td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON.parse() in Depth</h2>
        <p><strong>Signature:</strong> <code>JSON.parse(text, reviver?)</code></p>
        <div class="example-box" style="margin:.5rem 0 1rem">// Basic usage
const obj = JSON.parse('{"name":"Alice","age":30}');
// → { name: "Alice", age: 30 }

// Throws SyntaxError on invalid input
JSON.parse("{bad json}"); // SyntaxError!

// With reviver — transform values as they're parsed
const data = JSON.parse('{"created":"2025-01-01T00:00:00Z","value":42}', (key, val) =&gt; {
  if (key === "created") return new Date(val);
  return val;
});
console.log(data.created instanceof Date); // true</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSON.stringify() in Depth</h2>
        <p><strong>Signature:</strong> <code>JSON.stringify(value, replacer?, space?)</code></p>
        <div class="example-box" style="margin:.5rem 0 1rem">// Basic usage
JSON.stringify({ a: 1, b: "hello" }); // '{"a":1,"b":"hello"}'

// Pretty-print with indent
JSON.stringify({ a: 1 }, null, 2);
// '{
//   "a": 1
// }'

// With tab indentation
JSON.stringify({ a: 1 }, null, "\t");

// Replacer as array — whitelist specific keys
JSON.stringify({ name: "Alice", password: "secret", age: 30 }, ["name", "age"]);
// '{"name":"Alice","age":30}' — password is excluded

// Replacer as function — transform or filter values
JSON.stringify({ name: "Alice", joined: new Date("2025-01-01") }, (key, val) =&gt; {
  if (val instanceof Date) return val.toISOString().split("T")[0]; // date only
  return val;
});
// '{"name":"Alice","joined":"2025-01-01"}'

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What JSON.stringify Silently Drops</h2>
        <p>This is the most common source of bugs. These JavaScript values are not representable in JSON:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const tricky = {
  fn: () =&gt; "hello",     // → dropped (key removed)
  undef: undefined,       // → dropped (key removed)
  sym: Symbol("x"),       // → dropped (key removed)
  nan: NaN,               // → null
  inf: Infinity,          // → null
  negInf: -Infinity,      // → null
  date: new Date(),       // → ISO string (auto-converted)
  regex: /abc/,           // → {} (empty object!)
  map: new Map([[1,2]]),  // → {} (empty object!)
};

console.log(JSON.stringify(tricky, null, 2));
// {
//   "nan": null,
//   "inf": null,
//   "negInf": null,
//   "date": "2025-07-25T10:00:00.000Z",
//   "regex": {},
//   "map": {}
// }</div>
        <p style="margin-top:.75rem"><strong>Key rule:</strong> If a value would serialize as <code>undefined</code>, it gets dropped entirely when it's an object property. If it's in an array, it becomes <code>null</code>.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">JSON.stringify([1, undefined, 3]);   // "[1,null,3]"
JSON.stringify({ a: undefined });    // "{}"</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">toJSON() — Custom Serialization</h2>
        <p>You can control how any object is serialized by adding a <code>toJSON()</code> method. <code>JSON.stringify</code> calls it automatically.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">class Money {
  constructor(amount, currency) {
    this.amount = amount;
    this.currency = currency;
  }
  toJSON() {
    return `${this.amount} ${this.currency}`;
  }
}

const price = new Money(29.99, "USD");
JSON.stringify({ price }); // '{"price":"29.99 USD"}'</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Circular Reference Error</h2>
        <p>Trying to stringify an object that references itself throws a <code>TypeError</code>.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">const obj = { name: "Alice" };
obj.self = obj; // circular reference!

JSON.stringify(obj); // TypeError: Converting circular structure to JSON</div>
        <p style="margin-top:.75rem">Solutions: use a replacer function to detect and skip circular refs, or use a library like <code>flatted</code> or <code>json-stringify-safe</code> for serializing circular structures.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Quick Reference</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Use Case</th><th>Use This</th></tr></thead>
            <tbody>
              <tr><td>Parse API response body</td><td><code>JSON.parse(text)</code> or <code>response.json()</code></td></tr>
              <tr><td>Send data in fetch body</td><td><code>JSON.stringify(data)</code></td></tr>
              <tr><td>Save to localStorage</td><td><code>localStorage.setItem(key, JSON.stringify(val))</code></td></tr>
              <tr><td>Read from localStorage</td><td><code>JSON.parse(localStorage.getItem(key))</code></td></tr>
              <tr><td>Deep clone (simple objects)</td><td><code>JSON.parse(JSON.stringify(obj))</code></td></tr>
              <tr><td>Pretty-print for debugging</td><td><code>JSON.stringify(obj, null, 2)</code></td></tr>
              <tr><td>Filter sensitive fields</td><td><code>JSON.stringify(obj, ["field1","field2"])</code></td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Learn More</h2>
        <p>For complete coverage of JSON in JavaScript, check our <a href="parse-json-javascript">comprehensive JavaScript JSON guide</a>. Watch out for <a href="common-json-errors">common JSON errors</a> when parsing external data. If you're working with Python, see our <a href="parse-json-python">Python JSON parsing guide</a>. For fundamentals, start with <a href="what-is-json">what is JSON</a>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Try Our JSON Tools</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><a href="../json-formatter">JSON Formatter</a> — equivalent to JSON.stringify(data, null, 2) in your browser</li>
          <li><a href="../fix-json">Fix JSON</a> — repair malformed JSON that causes JSON.parse() to throw</li>
          <li><a href="../json-tree">JSON Tree Viewer</a> — explore any JSON structure visually</li>
        </ul>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Work with JSON.stringify and JSON.parse using these tools:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../json-formatter">JSON Formatter</a> — pretty-print JSON like JSON.stringify</li>
        <li><a href="../fix-json">Fix JSON</a> — repair broken JSON before parsing</li>
        <li><a href="../json-tree">JSON Tree Viewer</a> — visualize parsed JSON structures</li>
        <li><a href="../json-compare">JSON Compare</a> — compare stringified outputs</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="parse-json-javascript">How to Parse JSON in JavaScript</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">10+ Common JSON Errors and How to Fix Them</a></p>
      <p style="margin-bottom:.35rem"><a href="flatten-nested-json">How to Flatten Nested JSON</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
