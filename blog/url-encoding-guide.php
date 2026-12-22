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
  <title>Complete Guide to URL Encoding (Percent Encoding) | JSON Suite</title>
  <meta name="description" content="Learn URL encoding (percent encoding) from basics to advanced. Understand when to use encodeURI vs encodeURIComponent, common characters, and practical examples.">
  <link rel="canonical" href="https://jsonsuit.com/blog/url-encoding-guide">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/blog/url-encoding-guide">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/blog/url-encoding-guide">
  <meta property="og:type" content="article">
  <meta property="og:title" content="Complete Guide to URL Encoding (Percent Encoding)">
  <meta property="og:description" content="Master URL encoding: when to use it, how it works, and the difference between encodeURI and encodeURIComponent.">
  <meta property="og:url" content="https://jsonsuit.com/blog/url-encoding-guide">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Complete Guide to URL Encoding">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"Article","headline":"Complete Guide to URL Encoding (Percent Encoding)","author":{"@type":"Person","name":"JSON Suite Team","url":"https://jsonsuit.com/about"},"publisher":{"@type":"Organization","name":"JSON Suite","url":"https://jsonsuit.com","logo":{"@type":"ImageObject","url":"https://jsonsuit.com/assets/icons/icon-512.svg"}},"datePublished":"2024-10-07","dateModified":"2024-10-07"}</script>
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
      <h1 style="font-size:1.75rem;margin-bottom:.5rem">Complete Guide to URL Encoding (Percent Encoding)</h1>
      <p style="color:var(--muted);font-size:.85rem;margin-bottom:2rem">Published: October 7, 2024 · 7 min read · By <a href="../about" style="color:var(--accent)">JSON Suite Team</a></p>

      <div style="color:var(--muted);font-size:.95rem;line-height:1.9">
        <p>Ever seen <code>%20</code> in a URL and wondered what it means? That's URL encoding in action — a critical concept for web developers working with APIs, forms, and query strings. This guide explains everything you need to know.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">What is URL Encoding?</h2>
        <p>URL encoding (also called percent-encoding) is a method of converting characters into a format that can be safely transmitted in URLs. URLs can only contain a limited set of characters from the ASCII character set. Any character outside this safe set must be encoded.</p>
        <p>The encoding format is simple: <code>%</code> followed by two hexadecimal digits representing the character's ASCII code. For example, a space (ASCII 32, hex 20) becomes <code>%20</code>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Why URL Encoding Exists</h2>
        <p>URLs have reserved characters with special meanings:</p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><code>?</code> — starts the query string</li>
          <li><code>&</code> — separates query parameters</li>
          <li><code>=</code> — separates key from value</li>
          <li><code>#</code> — starts the fragment identifier</li>
          <li><code>/</code> — separates path segments</li>
        </ul>
        <p>If your data contains these characters, they must be encoded to prevent breaking the URL structure. For example, searching for "Tom & Jerry" requires encoding the <code>&</code> as <code>%26</code>.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Common Character Encodings</h2>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Character</th><th>Encoded</th><th>Description</th></tr></thead>
            <tbody>
              <tr><td>Space</td><td><code>%20</code> or <code>+</code></td><td>Space character</td></tr>
              <tr><td><code>!</code></td><td><code>%21</code></td><td>Exclamation mark</td></tr>
              <tr><td><code>#</code></td><td><code>%23</code></td><td>Hash/pound sign</td></tr>
              <tr><td><code>$</code></td><td><code>%24</code></td><td>Dollar sign</td></tr>
              <tr><td><code>%</code></td><td><code>%25</code></td><td>Percent sign</td></tr>
              <tr><td><code>&</code></td><td><code>%26</code></td><td>Ampersand</td></tr>
              <tr><td><code>+</code></td><td><code>%2B</code></td><td>Plus sign</td></tr>
              <tr><td><code>/</code></td><td><code>%2F</code></td><td>Forward slash</td></tr>
              <tr><td><code>=</code></td><td><code>%3D</code></td><td>Equals sign</td></tr>
              <tr><td><code>?</code></td><td><code>%3F</code></td><td>Question mark</td></tr>
              <tr><td><code>@</code></td><td><code>%40</code></td><td>At sign</td></tr>
            </tbody>
          </table>
        </div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">encodeURI vs encodeURIComponent</h2>
        <p>JavaScript provides two functions, and choosing the right one matters:</p>
        
        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">encodeURIComponent() — For Query Parameters</h3>
        <p>Encodes everything except: <code>A-Z a-z 0-9 - _ . ! ~ * ' ( )</code></p>
        <p>Use this for encoding values in query strings:</p>
        <div class="example-box" style="margin:1rem 0">const searchTerm = "Tom & Jerry";
const url = `https://api.example.com/search?q=${encodeURIComponent(searchTerm)}`;
// Result: https://api.example.com/search?q=Tom%20%26%20Jerry</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">encodeURI() — For Complete URLs</h3>
        <p>Preserves URL structure characters: <code>: / ? # [ ] @ ! $ & ' ( ) * + , ; =</code></p>
        <p>Use this when encoding an entire URL that's already properly formed:</p>
        <div class="example-box" style="margin:1rem 0">const url = "https://example.com/path with spaces/file.html";
encodeURI(url);
// Result: https://example.com/path%20with%20spaces/file.html</div>

        <h3 style="font-size:1.05rem;color:var(--text);margin:1.25rem 0 .5rem">The Key Difference</h3>
        <div class="example-box" style="margin:1rem 0">const value = "hello?world";

encodeURIComponent(value);  // "hello%3Fworld" (? is encoded)
encodeURI(value);           // "hello?world"   (? is preserved)

// Wrong: using encodeURI for query params
`/search?q=${encodeURI("a&b")}`     // /search?q=a&b  ❌ BROKEN!

// Right: using encodeURIComponent
`/search?q=${encodeURIComponent("a&b")}` // /search?q=a%26b  ✅</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Form Encoding (application/x-www-form-urlencoded)</h2>
        <p>HTML forms use a slightly different encoding where spaces become <code>+</code> instead of <code>%20</code>. This is called "form encoding" or "application/x-www-form-urlencoded".</p>
        <div class="example-box" style="margin:1rem 0">// Standard URL encoding
"hello world" → "hello%20world"

// Form encoding
"hello world" → "hello+world"</div>
        <p>Both formats decode to the same result. Most servers accept either, but be consistent within your application.</p>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Unicode and UTF-8 Encoding</h2>
        <p>Non-ASCII characters (emojis, Chinese, Arabic, etc.) are first converted to UTF-8 bytes, then each byte is percent-encoded:</p>
        <div class="example-box" style="margin:1rem 0">// Emoji "😀" (U+1F600)
encodeURIComponent("😀");
// UTF-8 bytes: F0 9F 98 80
// Encoded: "%F0%9F%98%80"

// Chinese "你好"
encodeURIComponent("你好");
// "%E4%BD%A0%E5%A5%BD"</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">URL Encoding in Different Languages</h2>
        <div class="example-box" style="margin:1rem 0">// JavaScript
encodeURIComponent("hello world")  // "hello%20world"
decodeURIComponent("hello%20world") // "hello world"

# Python
from urllib.parse import quote, unquote
quote("hello world")     # "hello%20world"
unquote("hello%20world") # "hello world"

# Python (form encoding with + for spaces)
from urllib.parse import quote_plus, unquote_plus
quote_plus("hello world")     # "hello+world"

// PHP
urlencode("hello world");    // "hello+world" (form encoding)
rawurlencode("hello world"); // "hello%20world" (RFC 3986)

// Java
URLEncoder.encode("hello world", "UTF-8"); // "hello+world"

// Go
url.QueryEscape("hello world") // "hello+world"</div>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Common Mistakes to Avoid</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>Double encoding</strong> — Encoding an already-encoded string turns <code>%20</code> into <code>%2520</code>. Always decode first if unsure.</li>
          <li><strong>Using encodeURI for query values</strong> — This leaves <code>&</code> and <code>=</code> unencoded, breaking your URL.</li>
          <li><strong>Forgetting to encode</strong> — User input in URLs can contain anything. Always encode dynamic values.</li>
          <li><strong>Mixing + and %20</strong> — While both work for spaces, mixing them looks inconsistent. Pick one.</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">When to Use URL Encoding</h2>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>Query string parameters</strong> — <code>?name=John%20Doe&city=New%20York</code></li>
          <li><strong>Form submissions</strong> — Browser encodes form data automatically</li>
          <li><strong>API requests</strong> — REST API parameters need encoding</li>
          <li><strong>Redirect URLs</strong> — URLs passed as parameters need encoding</li>
          <li><strong>OAuth callbacks</strong> — Redirect URIs must be encoded</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">URL Encoding vs Base64</h2>
        <p>These serve different purposes:</p>
        <ul style="padding-left:1.5rem;margin:.75rem 0">
          <li><strong>URL encoding</strong> — Makes text URL-safe. Output is human-readable. Use for query strings.</li>
          <li><strong><a href="understanding-base64">Base64 encoding</a></strong> — Converts binary to text. Output is not readable. Use for binary data in JSON or headers.</li>
        </ul>

        <h2 style="font-size:1.2rem;color:var(--text);margin:1.5rem 0 .75rem">Try It Yourself</h2>
        <p>Need to encode or decode URLs quickly? Use our free <a href="../url-encode">URL Encoder/Decoder</a> tool. It handles both standard URL encoding and form encoding, supports Unicode, and processes instantly in your browser.</p>
      </div>
    </article>

    <div class="panel" style="margin-top:2rem;padding:1.25rem">
      <h3 style="font-size:1rem;margin-bottom:.75rem">Related Tools</h3>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:.5rem">Encode and decode with these free tools:</p>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><a href="../url-encode">URL Encoder/Decoder</a> — encode and decode URLs instantly</li>
        <li><a href="../base64">Base64 Encoder/Decoder</a> — convert text to/from Base64</li>
        <li><a href="../json-escape">JSON Escape/Unescape</a> — escape special characters in JSON</li>
      </ul>
    </div>

    <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid var(--border)">
      <h3 style="font-size:1rem;margin-bottom:.75rem">More Articles</h3>
      <p style="margin-bottom:.35rem"><a href="understanding-base64">Understanding Base64 Encoding</a></p>
      <p style="margin-bottom:.35rem"><a href="json-api-best-practices">JSON API Best Practices</a></p>
      <p style="margin-bottom:.35rem"><a href="what-is-jwt">What is JWT — Token Authentication</a></p>
      <p style="margin-bottom:.35rem"><a href="common-json-errors">Common JSON Errors and How to Fix Them</a></p>
    </div>
  </div>

  <?php include '../includes/footer.php'; ?>

  <script defer src="../assets/js/layout.js?v=28"></script>
</body>
</html>
