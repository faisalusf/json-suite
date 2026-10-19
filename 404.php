<!DOCTYPE html>
<html lang="en">
<head>
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3368435581850192" crossorigin="anonymous"></script>
  <meta charset="UTF-8">
  <script>!function(){var t=localStorage.getItem("theme"),d=window.matchMedia("(prefers-color-scheme: dark)").matches;if(t==="dark"||(t===null&&d))document.documentElement.classList.add("dark")}()</script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, follow">
  <title>Page Not Found — JSON Suite</title>
  <meta name="description" content="The page you're looking for doesn't exist. Browse our free JSON tools instead.">
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="assets/css/style.css?v=28" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="assets/css/style.css?v=28"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
</head>
<body class="nav-ready">
  <?php $activePage = '404'; include 'includes/navbar.php'; ?>

  <div class="container" style="max-width:700px;text-align:center;padding-top:4rem">
    <h1 style="font-size:4rem;margin-bottom:.5rem;opacity:.3">404</h1>
    <h2 style="font-size:1.5rem;margin-bottom:.75rem">Page Not Found</h2>
    <p style="color:var(--muted);font-size:1rem;margin-bottom:2rem">The page you're looking for doesn't exist or has been moved.</p>

    <div style="margin-bottom:2.5rem">
      <?php
      $isLocal = (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false);
      $basePath = $isLocal ? '/JsonSuit' : '';
      ?>
      <a href="<?php echo $basePath; ?>/" class="btn btn-primary" style="text-decoration:none;padding:.65rem 1.5rem;font-size:.95rem">← Back to Home</a>
    </div>

    <h3 style="font-size:1.1rem;margin-bottom:1rem">Or try one of our tools:</h3>
    <div style="display:flex;flex-wrap:wrap;gap:.5rem;justify-content:center">
      <a href="json-formatter" class="btn btn-outline" style="text-decoration:none">✨ Formatter</a>
      <a href="json-compare" class="btn btn-outline" style="text-decoration:none">🔍 Compare</a>
      <a href="fix-json" class="btn btn-outline" style="text-decoration:none">🔧 Fix JSON</a>
      <a href="json-csv" class="btn btn-outline" style="text-decoration:none">📊 JSON ↔ CSV</a>
      <a href="xml-json" class="btn btn-outline" style="text-decoration:none">📝 JSON ↔ XML</a>
      <a href="json-yaml" class="btn btn-outline" style="text-decoration:none">📄 JSON ↔ YAML</a>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="assets/js/layout.js?v=28"></script>
</body>
</html>
