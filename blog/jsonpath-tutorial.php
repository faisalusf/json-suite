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
  <title>JSONPath Tutorial: Query JSON Like a Pro with Examples | JSON Suite</title>
  <meta name="description" content="Learn JSONPath syntax with practical examples. Master selectors, filters, wildcards, and recursive descent to extract data from JSON documents efficiently.">
  <link rel="canonical" href="https://jsonsuit.com/blog/jsonpath-tutorial">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/jsonpath-tutorial">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/jsonpath-tutorial">
  <meta property="og:type" content="article">
  <meta property="og:title" content="JSONPath Tutorial: Query JSON Like a Pro">
  <meta property="og:description" content="Master JSONPath with examples: selectors, filters, wildcards, and recursive descent for efficient JSON queries.">
  <meta property="og:url" content="https://jsonsuit.com/blog/jsonpath-tutorial">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSONPath Tutorial with Examples">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"JSONPath Tutorial: Query JSON Like a Pro with Examples","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-10-07","dateModified":"2024-10-07"}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">JSONPath Tutorial: Query JSON Like a Pro</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: October 7, 2024 · 10 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>JSONPath is a query language for <a href="what-is-json">JSON</a>, similar to how XPath works for XML. It lets you extract specific pieces of data from complex JSON structures using path expressions. Instead of writing loops to navigate nested objects, you write a single query string.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Sample JSON for Examples</h2>
        <p>We'll use this JSON throughout the tutorial:</p>
        <div class="example-box" style="margin:1rem 0">{
  "store": {
    "name": "Tech Haven",
    "books": [
      { "title": "1984", "author": "Orwell", "price": 9.99, "inStock": true },
      { "title": "Dune", "author": "Herbert", "price": 12.99, "inStock": true },
      { "title": "Foundation", "author": "Asimov", "price": 8.99, "inStock": false }
    ],
    "electronics": [
      { "name": "Laptop", "price": 999, "brand": "TechCo" },
      { "name": "Phone", "price": 699, "brand": "MobileCorp" }
    ]
  }
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Basic Syntax</h2>
        <p>JSONPath expressions always start with <code>$</code> representing the root object:</p>
        <div class="table-wrap" style="margin:1rem 0">
          <table>
            <thead><tr><th>Expression</th><th>Meaning</th></tr></thead>
            <tbody>
              <tr><td><code>$</code></td><td>The root object</td></tr>
              <tr><td><code>$.key</code></td><td>Child property "key"</td></tr>
              <tr><td><code>$['key']</code></td><td>Child property (bracket notation)</td></tr>
              <tr><td><code>$.array[0]</code></td><td>First element of array</td></tr>
              <tr><td><code>$.array[-1]</code></td><td>Last element of array</td></tr>
              <tr><td><code>$.*</code></td><td>All children (wildcard)</td></tr>
              <tr><td><code>$..</code></td><td>Recursive descent (any depth)</td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Dot Notation vs Bracket Notation</h2>
        <p>Both notations access properties, but bracket notation handles special characters:</p>
        <div class="example-box" style="margin:1rem 0">// Dot notation (cleaner for simple keys)
$.store.name              → "Tech Haven"
$.store.books             → [array of books]

// Bracket notation (required for special chars)
$['store']['name']        → "Tech Haven"
$['my-key']               → (handles hyphens)
$['key with spaces']      → (handles spaces)</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Array Access</h2>
        <div class="example-box" style="margin:1rem 0">// Single index
$.store.books[0]          → { "title": "1984", ... }
$.store.books[1].title    → "Dune"

// Negative index (from end)
$.store.books[-1]         → { "title": "Foundation", ... }

// Multiple indices
$.store.books[0,2]        → [first and third books]

// Slice notation [start:end:step]
$.store.books[0:2]        → [first two books]
$.store.books[1:]         → [all except first]
$.store.books[::2]        → [every other book]</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Wildcards</h2>
        <p>The <code>*</code> wildcard matches all elements at the current level:</p>
        <div class="example-box" style="margin:1rem 0">// All items in array
$.store.books[*]          → [all books]

// Specific field from all items
$.store.books[*].title    → ["1984", "Dune", "Foundation"]
$.store.books[*].price    → [9.99, 12.99, 8.99]

// All properties of an object
$.store.*                 → [books array, electronics array, "Tech Haven"]</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Recursive Descent (..)</h2>
        <p>The <code>..</code> operator searches recursively through all nested levels:</p>
        <div class="example-box" style="margin:1rem 0">// Find all "price" values anywhere
$..price                  → [9.99, 12.99, 8.99, 999, 699]

// Find all "title" values anywhere
$..title                  → ["1984", "Dune", "Foundation"]

// All arrays anywhere
$..[*]                    → [every element in every array]

// All objects with a "price" property
$..[?(@.price)]           → [all books and electronics]</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Filters (?())</h2>
        <p>Filters let you select elements that match a condition. Use <code>@</code> to reference the current element:</p>
        <div class="example-box" style="margin:1rem 0">// Books under $10
$.store.books[?(@.price < 10)]
→ [{ "title": "1984", ... }, { "title": "Foundation", ... }]

// Books in stock
$.store.books[?(@.inStock == true)]
→ [{ "title": "1984", ... }, { "title": "Dune", ... }]

// Books by specific author
$.store.books[?(@.author == 'Orwell')]
→ [{ "title": "1984", ... }]

// Expensive electronics (over $700)
$.store.electronics[?(@.price > 700)]
→ [{ "name": "Laptop", ... }]</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">Filter Operators</h3>
        <div class="table-wrap" style="margin:1rem 0">
          <table>
            <thead><tr><th>Operator</th><th>Description</th><th>Example</th></tr></thead>
            <tbody>
              <tr><td><code>==</code></td><td>Equals</td><td><code>@.status == 'active'</code></td></tr>
              <tr><td><code>!=</code></td><td>Not equals</td><td><code>@.type != 'admin'</code></td></tr>
              <tr><td><code>&lt;</code></td><td>Less than</td><td><code>@.price < 100</code></td></tr>
              <tr><td><code>&lt;=</code></td><td>Less or equal</td><td><code>@.age <= 30</code></td></tr>
              <tr><td><code>&gt;</code></td><td>Greater than</td><td><code>@.score > 90</code></td></tr>
              <tr><td><code>&gt;=</code></td><td>Greater or equal</td><td><code>@.qty >= 1</code></td></tr>
              <tr><td><code>=~</code></td><td>Regex match</td><td><code>@.name =~ /^A.*/</code></td></tr>
              <tr><td><code>in</code></td><td>In list</td><td><code>@.color in ['red','blue']</code></td></tr>
              <tr><td><code>&&</code></td><td>AND</td><td><code>@.price < 10 && @.inStock</code></td></tr>
              <tr><td><code>||</code></td><td>OR</td><td><code>@.type == 'A' || @.type == 'B'</code></td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Complex Filter Examples</h2>
        <div class="example-box" style="margin:1rem 0">// Cheap books that are in stock
$.store.books[?(@.price < 10 && @.inStock == true)]

// Books with title containing "D" (regex)
$.store.books[?(@.title =~ /D/)]

// Items where property exists
$.store.books[?(@.isbn)]  // books with ISBN field

// Nested property check
$.orders[?(@.customer.vip == true)]</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSONPath vs JavaScript</h2>
        <p>Here's how JSONPath queries compare to equivalent JavaScript code:</p>
        <div class="example-box" style="margin:1rem 0">// Get all book titles
// JSONPath:
$.store.books[*].title

// JavaScript:
data.store.books.map(book => book.title)

// Get books under $10
// JSONPath:
$.store.books[?(@.price < 10)]

// JavaScript:
data.store.books.filter(book => book.price < 10)

// Find all prices anywhere
// JSONPath:
$..price

// JavaScript:
function findPrices(obj) {
  let results = [];
  for (let key in obj) {
    if (key === 'price') results.push(obj[key]);
    if (typeof obj[key] === 'object') {
      results = results.concat(findPrices(obj[key]));
    }
  }
  return results;
}
findPrices(data)</div>
        <p>As you can see, JSONPath is much more concise for deep queries!</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Using JSONPath in Code</h2>
        <div class="example-box" style="margin:1rem 0">// JavaScript (jsonpath-plus library)
const { JSONPath } = require('jsonpath-plus');
const result = JSONPath({ path: '$.store.books[*].title', json: data });
// ["1984", "Dune", "Foundation"]

# Python (jsonpath-ng library)
from jsonpath_ng import jsonpath, parse
expr = parse('$.store.books[*].title')
matches = [m.value for m in expr.find(data)]
# ["1984", "Dune", "Foundation"]

// Java (Jayway JsonPath)
List&lt;String&gt; titles = JsonPath.read(json, "$.store.books[*].title");

// PHP (JSONPath library)
$titles = (new JSONPath($data))->find('$.store.books[*].title');</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Real-World Use Cases</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>API Response Parsing</strong> — Extract specific fields from complex API responses</li>
          <li><strong>Configuration Files</strong> — Query settings from nested config structures</li>
          <li><strong>Log Analysis</strong> — Find specific entries in JSON log files</li>
          <li><strong>Data Transformation</strong> — Select data for ETL pipelines</li>
          <li><strong>Testing</strong> — Assert specific values in API test responses</li>
          <li><strong>REST APIs</strong> — Some APIs support JSONPath for field selection</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">JSONPath Cheat Sheet</h2>
        <div class="table-wrap" style="margin:1rem 0">
          <table>
            <thead><tr><th>Expression</th><th>Description</th></tr></thead>
            <tbody>
              <tr><td><code>$</code></td><td>Root object</td></tr>
              <tr><td><code>@</code></td><td>Current object (in filters)</td></tr>
              <tr><td><code>.key</code> or <code>['key']</code></td><td>Child operator</td></tr>
              <tr><td><code>..</code></td><td>Recursive descent</td></tr>
              <tr><td><code>*</code></td><td>Wildcard (all elements)</td></tr>
              <tr><td><code>[n]</code></td><td>Array index</td></tr>
              <tr><td><code>[start:end]</code></td><td>Array slice</td></tr>
              <tr><td><code>[?(expr)]</code></td><td>Filter expression</td></tr>
              <tr><td><code>[a,b,c]</code></td><td>Multiple indices</td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Try It Yourself</h2>
        <p>Ready to practice? Use our free <a href="../json-path">JSONPath Query Tool</a> to test expressions against your own JSON data. Paste JSON, write queries, and see results instantly — great for learning and debugging.</p>
        <p>For exploring JSON structure visually, try our <a href="../json-tree">JSON Tree Viewer</a> to understand the paths before writing queries.</p>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Work with JSON paths and queries:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../json-path">JSONPath Query Tool</a> — test JSONPath expressions</li>
        <li><a href="../json-tree">JSON Tree Viewer</a> — visualize JSON structure</li>
        <li><a href="../json-search">JSON Search</a> — find keys and values</li>
        <li><a href="../json-formatter">JSON Formatter</a> — format and validate JSON</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide</a></p>
      <p style="margin-bottom:.35rem"><a href="parse-json-javascript">Parse JSON in JavaScript</a></p>
      <p style="margin-bottom:.35rem"><a href="json-api-best-practices">JSON API Best Practices</a></p>
      <p style="margin-bottom:.35rem"><a href="flatten-nested-json">Flattening Nested JSON</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
