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
  <title>How to Flatten Nested JSON — JavaScript & Python Examples | JSON Suite</title>
  <meta name="description" content="Learn how to flatten deeply nested JSON objects into a single-level structure. Includes step-by-step examples in JavaScript and Python, with dot-notation keys.">
  <link rel="canonical" href="https://jsonsuit.com/blog/flatten-nested-json">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/flatten-nested-json">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/flatten-nested-json">
  <meta property="og:type" content="article">
  <meta property="og:title" content="How to Flatten Nested JSON — JavaScript & Python Examples">
  <meta property="og:description" content="Step-by-step guide to flattening deeply nested JSON into a single-level structure.">
  <meta property="og:url" content="https://jsonsuit.com/blog/flatten-nested-json">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="How to Flatten Nested JSON">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"How to Flatten Nested JSON — JavaScript & Python Examples","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-07-20","dateModified":"2024-09-07","description":"Learn how to flatten deeply nested JSON objects into a single-level structure."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">How to Flatten Nested JSON — JavaScript &amp; Python Examples</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: July 20, 2024 · Last updated: September 7, 2024 · 6 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>Nested JSON is easy to read but hard to process. When loading data into a spreadsheet, database table, or analytics tool, you often need a flat structure — one level of keys with no nested objects. This guide shows you how to flatten JSON in both JavaScript and Python. If you're new to JSON, start with our guide on <a href="what-is-json">what JSON is</a> first.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What Does "Flattening" Mean?</h2>
        <p>Flattening converts nested keys into dot-separated (or underscore-separated) keys at the top level.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">// Before (nested)
{
  "user": {
    "name": "Alice",
    "address": {
      "city": "Berlin",
      "zip": "10115"
    }
  }
}

// After (flat)
{
  "user.name": "Alice",
  "user.address.city": "Berlin",
  "user.address.zip": "10115"
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Flatten JSON in JavaScript</h2>
        <p>A recursive function that walks every key and builds dot-notation paths:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">function flattenJSON(obj, prefix = "", result = {}) {
  for (const key in obj) {
    if (!Object.prototype.hasOwnProperty.call(obj, key)) continue;

    const fullKey = prefix ? `${prefix}.${key}` : key;
    const value = obj[key];

    if (value !== null &amp;&amp; typeof value === "object" &amp;&amp; !Array.isArray(value)) {
      // Recurse into nested objects
      flattenJSON(value, fullKey, result);
    } else {
      // Primitive value or array — store as-is
      result[fullKey] = value;
    }
  }
  return result;
}

const nested = {
  user: {
    name: "Alice",
    address: { city: "Berlin", zip: "10115" }
  },
  score: 95
};

console.log(flattenJSON(nested));
// {
//   "user.name": "Alice",
//   "user.address.city": "Berlin",
//   "user.address.zip": "10115",
//   "score": 95
// }</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Handling Arrays During Flattening</h2>
        <p>Arrays can be treated in two ways: keep them as-is (default above), or expand each element with an index key.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">function flattenDeep(obj, prefix = "", result = {}) {
  for (const key in obj) {
    if (!Object.prototype.hasOwnProperty.call(obj, key)) continue;
    const fullKey = prefix ? `${prefix}.${key}` : key;
    const value = obj[key];

    if (value !== null &amp;&amp; typeof value === "object") {
      // Recurse into both objects AND arrays
      flattenDeep(value, fullKey, result);
    } else {
      result[fullKey] = value;
    }
  }
  return result;
}

const data = { tags: ["json", "api", "rest"] };
console.log(flattenDeep(data));
// { "tags.0": "json", "tags.1": "api", "tags.2": "rest" }</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Flatten JSON in Python</h2>
        <div class="example-box" style="margin:.5rem 0 1rem">def flatten_json(obj, prefix="", sep="."):
    result = {}
    for key, value in obj.items():
        full_key = f"{prefix}{sep}{key}" if prefix else key
        if isinstance(value, dict):
            # Recurse into nested dicts
            result.update(flatten_json(value, full_key, sep))
        else:
            result[full_key] = value
    return result

nested = {
    "user": {
        "name": "Alice",
        "address": {"city": "Berlin", "zip": "10115"}
    },
    "score": 95
}

print(flatten_json(nested))
# {'user.name': 'Alice', 'user.address.city': 'Berlin',
#  'user.address.zip': '10115', 'score': 95}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Using pandas.json_normalize (Python)</h2>
        <p>If you're already using pandas, <code>json_normalize</code> flattens JSON into a DataFrame in one line.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">from pandas import json_normalize

data = [
    {"user": {"name": "Alice", "city": "Berlin"}, "score": 95},
    {"user": {"name": "Bob", "city": "Paris"}, "score": 87}
]

df = json_normalize(data)
print(df)
#   user.name user.city  score
# 0     Alice    Berlin     95
# 1       Bob     Paris     87</div>
        <p style="margin-top:.75rem">The <code>sep</code> parameter controls the separator character (default is <code>.</code>). Use <code>sep="_"</code> for underscore-separated keys that work better as DataFrame column names.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Unflattening — Reverting to Nested</h2>
        <p>Sometimes you need the reverse operation — rebuilding a nested structure from flat keys:</p>
        <div class="example-box" style="margin:.5rem 0 1rem">function unflattenJSON(flat) {
  const result = {};
  for (const [key, value] of Object.entries(flat)) {
    const parts = key.split(".");
    let current = result;
    for (let i = 0; i &lt; parts.length - 1; i++) {
      if (!current[parts[i]]) current[parts[i]] = {};
      current = current[parts[i]];
    }
    current[parts[parts.length - 1]] = value;
  }
  return result;
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Common Use Cases for Flattening</h2>
        <p>Flattening nested JSON is essential in many scenarios. When working with APIs that return deeply nested responses, you may need flat data for <a href="json-to-csv-guide">CSV export</a> or database storage. Data analysts often flatten JSON for use in spreadsheets or SQL databases. If you're dealing with <a href="common-json-errors">JSON parsing errors</a>, flattening can help simplify debugging by revealing the full key paths.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Performance Considerations</h2>
        <p>For large JSON documents, recursive flattening can be memory-intensive. Consider using streaming approaches when processing files over 100MB. Our <a href="parse-json-javascript">JavaScript parsing guide</a> covers performance optimization techniques including Web Workers for heavy JSON operations. Python users can refer to our <a href="parse-json-python">Python JSON guide</a> for efficient handling of large datasets.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Try Our JSON Tools</h2>
        <p>Want to explore nested JSON before writing code to flatten it?</p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><a href="../json-tree">JSON Tree Viewer</a> — visualize nesting depth interactively</li>
          <li><a href="../json-path">JSON Path Tester</a> — extract nested values with JSONPath expressions</li>
          <li><a href="../json-csv">JSON to CSV Converter</a> — auto-flattens JSON for spreadsheet export</li>
        </ul>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Work with nested JSON structures using these free tools:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../json-tree">JSON Tree Viewer</a> — visualize and navigate nested structures</li>
        <li><a href="../json-csv">JSON to CSV Converter</a> — flatten and export to spreadsheet format</li>
        <li><a href="../json-formatter">JSON Formatter</a> — format and validate your JSON</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="parse-json-python">How to Parse JSON in Python</a></p>
      <p style="margin-bottom:.35rem"><a href="parse-json-javascript">How to Parse JSON in JavaScript</a></p>
      <p style="margin-bottom:.35rem"><a href="json-to-csv-guide">How to Convert JSON to CSV for Excel</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">10+ Common JSON Errors and How to Fix Them</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
