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
  <title>How to Parse JSON in Python — Complete Guide | JSON Suite</title>
  <meta name="description" content="Learn how to parse, read, write, and work with JSON in Python using the built-in json module. Includes examples for files, APIs, nested data, and error handling.">
  <link rel="canonical" href="https://jsonsuit.com/blog/parse-json-python">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/parse-json-python">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/parse-json-python">
  <meta property="og:type" content="article">
  <meta property="og:title" content="How to Parse JSON in Python — Complete Guide">
  <meta property="og:description" content="Learn how to parse, read, and write JSON in Python with practical examples.">
  <meta property="og:url" content="https://jsonsuit.com/blog/parse-json-python">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="How to Parse JSON in Python">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"How to Parse JSON in Python — Complete Guide","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-07-10","dateModified":"2024-09-07","description":"Learn how to parse, read, write, and work with JSON in Python using the built-in json module."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">How to Parse JSON in Python — Complete Guide</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: July 10, 2024 · Last updated: September 7, 2024 · 7 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>Python makes working with JSON straightforward thanks to its built-in <code>json</code> module. Whether you're consuming REST APIs, reading config files, or storing structured data, this guide covers everything you need to know. Not familiar with JSON? Check out <a href="what-is-json">our beginner's guide to JSON</a> first.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">The json Module — No Install Required</h2>
        <p>Python ships with a <code>json</code> module in the standard library. You don't need to install anything.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">import json</div>
        <p>The four functions you'll use most:</p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><code>json.loads()</code> — parse a JSON string into a Python object</li>
          <li><code>json.dumps()</code> — convert a Python object to a JSON string</li>
          <li><code>json.load()</code> — read JSON directly from a file</li>
          <li><code>json.dump()</code> — write JSON directly to a file</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Parsing a JSON String (json.loads)</h2>
        <p><code>json.loads()</code> takes a JSON-formatted string and returns the equivalent Python data structure.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">import json

json_string = '{"name": "Alice", "age": 30, "active": true}'
data = json.loads(json_string)

print(data["name"])    # Alice
print(data["age"])     # 30
print(type(data))      # &lt;class 'dict'&gt;</div>
        <p>JSON types map to Python types as follows:</p>
        <div class="table-wrap">
          <table>
            <thead><tr><th>JSON Type</th><th>Python Type</th></tr></thead>
            <tbody>
              <tr><td>object</td><td>dict</td></tr>
              <tr><td>array</td><td>list</td></tr>
              <tr><td>string</td><td>str</td></tr>
              <tr><td>number (int)</td><td>int</td></tr>
              <tr><td>number (float)</td><td>float</td></tr>
              <tr><td>true / false</td><td>True / False</td></tr>
              <tr><td>null</td><td>None</td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Converting Python to JSON (json.dumps)</h2>
        <p>Use <code>json.dumps()</code> to serialize a Python dict or list into a JSON string.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">import json

data = {"name": "Bob", "scores": [95, 87, 92], "passed": True}

# Compact output
print(json.dumps(data))
# {"name": "Bob", "scores": [95, 87, 92], "passed": true}

# Pretty-printed with indentation
print(json.dumps(data, indent=2))

# Sort keys alphabetically
print(json.dumps(data, indent=2, sort_keys=True))</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Reading JSON from a File (json.load)</h2>
        <div class="example-box" style="margin:.5rem 0 1rem">import json

with open("data.json", "r", encoding="utf-8") as f:
    data = json.load(f)

print(data["users"][0]["name"])</div>
        <p>Always specify <code>encoding="utf-8"</code> to avoid issues with special characters on Windows.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Writing JSON to a File (json.dump)</h2>
        <div class="example-box" style="margin:.5rem 0 1rem">import json

users = [
    {"id": 1, "name": "Alice"},
    {"id": 2, "name": "Bob"}
]

with open("output.json", "w", encoding="utf-8") as f:
    json.dump(users, f, indent=2, ensure_ascii=False)</div>
        <p>The <code>ensure_ascii=False</code> option preserves non-ASCII characters like accents and emoji instead of escaping them.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Working with Nested JSON</h2>
        <div class="example-box" style="margin:.5rem 0 1rem">import json

response = '''
{
  "status": "ok",
  "data": {
    "user": {
      "id": 42,
      "profile": {
        "displayName": "Alice W.",
        "location": "Berlin"
      }
    }
  }
}
'''

obj = json.loads(response)

# Access nested values with chained keys
name = obj["data"]["user"]["profile"]["displayName"]
print(name)  # Alice W.

# Use .get() for safe access (returns None instead of KeyError)
city = obj["data"]["user"]["profile"].get("city", "Unknown")
print(city)  # Unknown</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Error Handling</h2>
        <p>Always wrap <code>json.loads()</code> in a try/except when dealing with untrusted input.</p>
        <div class="example-box" style="margin:.5rem 0 1rem">import json

raw = '{"name": "Alice", "age": }' # broken JSON

try:
    data = json.loads(raw)
except json.JSONDecodeError as e:
    print(f"JSON error: {e.msg} at line {e.lineno}, column {e.colno}")</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Parsing JSON from an API Response</h2>
        <div class="example-box" style="margin:.5rem 0 1rem">import json
import urllib.request

url = "https://api.github.com/repos/python/cpython"

with urllib.request.urlopen(url) as response:
    data = json.loads(response.read().decode("utf-8"))

print(data["stargazers_count"])  # current star count</div>
        <p style="margin-top:.75rem">If you use the popular <code>requests</code> library, it has a built-in <code>.json()</code> method on the response object that does this in one step.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Common JSON Operations in Python</h2>
        <p>Beyond basic parsing, you'll often need to compare JSON documents, convert between formats, or handle deeply nested structures. For comparing two JSON files programmatically, see our <a href="how-to-compare-json">JSON comparison guide</a>. If you're working with deeply nested data, our <a href="flatten-nested-json">guide to flattening nested JSON</a> shows practical techniques. Watch out for the <a href="common-json-errors">most common JSON errors</a> that can cause parsing failures.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Format and Validate JSON Online</h2>
        <p>Before working with a JSON payload in Python, it helps to inspect it visually first. Try our free tools:</p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><a href="../json-formatter">JSON Formatter</a> — pretty-print and validate JSON instantly</li>
          <li><a href="../json-tree">JSON Tree Viewer</a> — explore nested JSON as a collapsible tree</li>
          <li><a href="../fix-json">Fix JSON</a> — auto-repair broken JSON before passing it to Python</li>
        </ul>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Parse, format, and validate JSON with these free online tools:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../json-formatter">JSON Formatter</a> — format and validate JSON instantly</li>
        <li><a href="../fix-json">Fix JSON</a> — automatically repair broken JSON</li>
        <li><a href="../json-tree">JSON Tree Viewer</a> — visualize nested structures</li>
        <li><a href="../json-csv">JSON to CSV Converter</a> — convert for spreadsheet analysis</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="parse-json-javascript">How to Parse JSON in JavaScript</a></p>
      <p style="margin-bottom:.35rem"><a href="flatten-nested-json">How to Flatten Nested JSON</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">10+ Common JSON Errors and How to Fix Them</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
