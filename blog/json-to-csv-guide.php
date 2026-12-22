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
  <title>How to Convert JSON to CSV for Excel | JSON Suite</title>
  <meta name="description" content="Step-by-step guide to converting JSON data to CSV format for use in Excel, Google Sheets, or any spreadsheet application. Includes handling nested objects.">
  <link rel="canonical" href="https://jsonsuit.com/blog/json-to-csv-guide">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/json-to-csv-guide">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/json-to-csv-guide">
  <meta property="og:type" content="article">
  <meta property="og:title" content="How to Convert JSON to CSV for Excel">
  <meta property="og:description" content="Step-by-step guide to converting JSON to CSV for spreadsheets.">
  <meta property="og:url" content="https://jsonsuit.com/blog/json-to-csv-guide">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON to CSV Conversion Guide">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"How to Convert JSON to CSV for Excel","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-05-23","dateModified":"2024-09-07","description":"Step-by-step guide to converting JSON data to CSV for use in Excel."}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">How to Convert JSON to CSV for Excel</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: May 23, 2024 · Last updated: September 7, 2024 · 5 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>You have JSON data from an API and need to open it in Excel or Google Sheets. JSON's nested structure doesn't directly translate to rows and columns — so you need a conversion step. This guide shows you exactly how to do it. Not familiar with JSON? Check out our guide on <a href="what-is-json">what JSON is</a> first.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What You Need</h2>
        <p>For JSON to CSV conversion to work, your JSON should be an <strong>array of objects</strong> where each object represents a row:</p>
        <div class="example-box" style="margin:1rem 0">[
  {"name": "Alice", "age": 30, "city": "New York"},
  {"name": "Bob", "age": 25, "city": "London"},
  {"name": "Charlie", "age": 35, "city": "Tokyo"}
]</div>
        <p>This converts cleanly to a table with 3 rows and 3 columns (name, age, city).</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Method 1: Online Tool (Fastest)</h2>
        <p>The quickest approach for any size of data:</p>
        <ol style="padding-left:1.5rem;margin:.75rem 0">
          <li>Go to <a href="json-csv">JSON ↔ CSV Converter</a></li>
          <li>Paste your JSON array in the input editor</li>
          <li>Click "Convert to CSV"</li>
          <li>Preview the table to verify correctness</li>
          <li>Click "Download CSV" — open directly in Excel</li>
        </ol>
        <p>The tool handles edge cases automatically: commas in values get properly quoted, nested objects get flattened, and null values become empty cells.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Method 2: JavaScript Code</h2>
        <p>If you need to convert programmatically:</p>
        <div class="example-box" style="margin:1rem 0">function jsonToCsv(jsonArray) {
  const headers = Object.keys(jsonArray[0]);
  const csvRows = [headers.join(',')];
  
  for (const row of jsonArray) {
    const values = headers.map(h => {
      const val = String(row[h] ?? '');
      // Escape commas and quotes
      return val.includes(',') || val.includes('"')
        ? `"${val.replace(/"/g, '""')}"` 
        : val;
    });
    csvRows.push(values.join(','));
  }
  return csvRows.join('\n');
}</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Method 3: Python</h2>
        <div class="example-box" style="margin:1rem 0">import json, csv, io

data = json.loads('[{"name":"Alice","age":30}]')
output = io.StringIO()
writer = csv.DictWriter(output, fieldnames=data[0].keys())
writer.writeheader()
writer.writerows(data)
print(output.getvalue())</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Handling Nested Objects</h2>
        <p>Real-world JSON often has nested structures:</p>
        <div class="example-box" style="margin:1rem 0">[{"name": "Alice", "address": {"city": "NYC", "zip": "10001"}}]</div>
        <p>You can't put an object into a single CSV cell. The solution is <strong>flattening</strong> — converting nested keys to dot notation:</p>
        <div class="example-box" style="margin:1rem 0">name,address.city,address.zip
Alice,NYC,10001</div>
        <p>Our <a href="json-csv">JSON to CSV tool</a> does this flattening automatically. Each nested key becomes a separate column with a dotted path name.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Handling Arrays Inside Objects</h2>
        <p>If a field contains an array (e.g., <code>"tags": ["dev", "admin"]</code>), it gets serialized as a JSON string in the CSV cell: <code>"[""dev"",""admin""]"</code>. This preserves the data but isn't ideal for spreadsheet analysis. Consider extracting arrays into separate columns or rows depending on your needs.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Tips for Clean Conversion</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li>Ensure all objects in your array have the same keys — inconsistent keys may cause empty columns</li>
          <li>Remove null or undefined values before converting if you want clean spreadsheets</li>
          <li>For large datasets (10,000+ rows), convert in chunks to avoid browser memory issues</li>
          <li>If you need Excel format (.xlsx) directly, use our <a href="json-to-excel">JSON to Excel converter</a> instead</li>
          <li>For bulk conversion of multiple files, try <a href="bulk-convert">Bulk Convert</a></li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Related Resources</h2>
        <p>For deeply nested JSON that needs manual flattening, see our guide on <a href="flatten-nested-json">how to flatten nested JSON</a>. If you're getting errors during conversion, check <a href="common-json-errors">common JSON errors</a>. For programmatic conversion, see how to <a href="parse-json-javascript">parse JSON in JavaScript</a> or <a href="parse-json-python">parse JSON in Python</a>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">CSV to JSON (Reverse)</h2>
        <p>Need to go the other direction? Our tool also converts CSV back to JSON. The first row becomes the property names, and each subsequent row becomes a JSON object. This is useful when importing spreadsheet data into a web application or API.</p>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Convert and work with JSON data using these free tools:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../json-csv">JSON ↔ CSV Converter</a> — convert between JSON and CSV</li>
        <li><a href="../json-formatter">JSON Formatter</a> — format and validate JSON first</li>
        <li><a href="../json-tree">JSON Tree Viewer</a> — visualize nested structures</li>
        <li><a href="../bulk-convert">Bulk Convert</a> — convert multiple files at once</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="what-is-json">What is JSON — A Complete Guide</a></p>
      <p style="margin-bottom:.35rem"><a href="how-to-format-json">How to Format JSON — Beginner's Guide</a></p>
      <p style="margin-bottom:.35rem"><a href="json-api-best-practices">JSON API Best Practices</a></p>
      <p style="margin-bottom:.35rem"><a href="flatten-nested-json">How to Flatten Nested JSON</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
