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
  <title>Bulk JSON Converter - Convert Multiple Files | JSON Suite</title>
  <meta name="description" content="Free bulk JSON converter. Upload multiple JSON files and convert all to CSV, XML, YAML, TypeScript, or formatted JSON. Download as ZIP.">
  <meta name="keywords" content="bulk json converter, batch json convert, multiple json to csv, bulk json formatter, batch convert json files, json bulk processing online free">
  <link rel="canonical" href="https://jsonsuit.com/bulk-convert">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/bulk-convert">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/bulk-convert">
  <meta property="og:type" content="website">
  <meta property="og:title" content="Bulk JSON Converter - Convert Multiple Files at Once">
  <meta property="og:description" content="Upload multiple JSON files and batch convert to CSV, XML, YAML, or TypeScript. Download as ZIP.">
  <meta property="og:url" content="https://jsonsuit.com/bulk-convert">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <meta property="og:image:alt" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Bulk JSON Converter - JSON Suite">
  <meta name="twitter:description" content="Batch convert multiple JSON files at once. Download as ZIP.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta name="twitter:site" content="@jsonsuite">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"Bulk JSON Converter","url":"https://jsonsuit.com/bulk-convert","description":"Upload multiple JSON files and batch convert to CSV, XML, YAML, TypeScript, or formatted JSON. Download as ZIP.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"Bulk Convert","item":"https://jsonsuit.com/bulk-convert"}]}</script>
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
  </head>
<body class="nav-ready">
  <noscript><div class="noscript-msg"><h2>JavaScript Required</h2><p>This tool requires JavaScript to run.</p></div></noscript>

  <?php $activePage = 'bulk-convert'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header">
      <h1>📦 Bulk JSON Converter</h1>
      <p>Upload multiple JSON files and convert them all at once. Download results as a ZIP.</p>
    </div>

    <!-- How it works -->
    <div class="bulk-steps">
      <div class="bulk-step">
        <div class="step-num">1</div>
        <h4>Upload Files</h4>
        <p>Drag & drop or browse for multiple .json files</p>
      </div>
      <div class="bulk-step">
        <div class="step-num">2</div>
        <h4>Choose Format</h4>
        <p>Select output: CSV, XML, YAML, TypeScript, or Formatted JSON</p>
      </div>
      <div class="bulk-step">
        <div class="step-num">3</div>
        <h4>Convert & Download</h4>
        <p>Process all files and download as a ZIP archive</p>
      </div>
    </div>

    <!-- Upload Area -->
    <div class="drop-zone" id="dropZone" style="padding:2.5rem 1.5rem">
      <div style="font-size:2rem;margin-bottom:.5rem">📁</div>
      <strong>Drag & drop JSON files here</strong><br>
      <span style="font-size:.82rem;color:var(--muted)">or click to browse - supports multiple files (max 10MB each)</span>
      <input type="file" accept=".json,.txt" multiple>
    </div>

    <!-- File List -->
    <div id="fileListSection" style="display:none">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem">
        <h3 style="font-size:1rem;margin:0"><span id="fileCount">0</span> file(s) selected</h3>
        <button class="btn btn-outline" onclick="clearFiles()" style="font-size:.8rem;padding:.3rem .7rem">✕ Clear All</button>
      </div>
      <div class="file-list" id="fileList"></div>
    </div>

    <!-- Format Selection -->
    <div class="panel" style="margin-top:1rem">
      <div class="panel-header"><span>Output Format</span></div>
      <div style="padding:1rem;display:flex;gap:.75rem;flex-wrap:wrap">
        <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;padding:.4rem .75rem;border:1px solid var(--border);border-radius:20px">
          <input type="radio" name="format" value="formatted" checked> ▶ Formatted JSON
        </label>
        <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;padding:.4rem .75rem;border:1px solid var(--border);border-radius:20px">
          <input type="radio" name="format" value="minified"> 📦 Minified JSON
        </label>
        <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;padding:.4rem .75rem;border:1px solid var(--border);border-radius:20px">
          <input type="radio" name="format" value="csv"> 📊 CSV
        </label>
        <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;padding:.4rem .75rem;border:1px solid var(--border);border-radius:20px">
          <input type="radio" name="format" value="yaml"> 📄 YAML
        </label>
        <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;padding:.4rem .75rem;border:1px solid var(--border);border-radius:20px">
          <input type="radio" name="format" value="xml"> 📝 XML
        </label>
        <label style="display:flex;align-items:center;gap:.4rem;cursor:pointer;font-size:.9rem;padding:.4rem .75rem;border:1px solid var(--border);border-radius:20px">
          <input type="radio" name="format" value="typescript"> TS TypeScript
        </label>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="btn-row" id="btnRow">
      <button class="btn btn-primary" onclick="startConversion()" id="convertBtn" disabled>▶ Convert All Files</button>
      <button class="btn btn-success" onclick="downloadZip()" id="downloadBtn" style="display:none">⬇ Download ZIP</button>
    </div>

    <!-- Progress -->
    <div class="progress-bar" id="progressBar" style="display:none">
      <div class="fill" id="progressFill"></div>
    </div>
    <div id="status" class="status"></div>

    <!-- Results -->
    <div class="result-summary" id="resultSummary">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem">
        <div>
          <strong style="font-size:1rem">✓ Conversion Complete!</strong>
          <p style="margin:.25rem 0 0;font-size:.85rem;color:var(--muted)" id="resultDetails"></p>
        </div>
        <button class="btn btn-success" onclick="downloadZip()">⬇ Download ZIP</button>
      </div>
    </div>

    <!-- Info Section -->
    <div class="example-section" style="margin-top:2rem">
      <h2>How Bulk Convert Works</h2>
      <div style="color:var(--muted);font-size:.9rem;line-height:1.8">
        <p><strong>100% Private:</strong> All files are processed entirely in your browser. Nothing is uploaded to any server.</p>
        <p><strong>Supported formats:</strong> Convert JSON files to Formatted JSON, Minified JSON, CSV (arrays only), YAML, XML, or TypeScript interfaces.</p>
        <p><strong>ZIP download:</strong> All converted files are packaged into a single .zip file for easy download.</p>
        <p><strong>Limits:</strong> Each file can be up to 10MB. No limit on number of files (browser memory permitting).</p>
      </div>
    </div>

    <p style="margin-top:1.5rem;font-size:.9rem;color:var(--muted)">Have questions? Check our <a href="faq">FAQ page</a>.</p>

    
    <div class="example-section" style="margin-top:2.5rem">
      <h2>Why Bulk Conversion?</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8;margin-bottom:1rem">When working with multiple JSON files - whether from API exports, database dumps, or configuration sets - converting them one by one is tedious and time-consuming. Bulk conversion lets you process dozens or hundreds of files in a single operation, saving significant time.</p>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">Supported Output Formats</h3>
      <ul style="color:var(--muted);font-size:.9rem;line-height:2;padding-left:1.5rem">
        <li><strong>Formatted JSON</strong> - Pretty-print all files with consistent 2-space indentation</li>
        <li><strong>Minified JSON</strong> - Compress all files by removing whitespace (reduces file size)</li>
        <li><strong>CSV</strong> - Convert JSON arrays to comma-separated values for spreadsheets</li>
        <li><strong>YAML</strong> - Transform to YAML for Kubernetes, Docker, and CI/CD configs</li>
        <li><strong>XML</strong> - Convert to XML for legacy systems and SOAP integrations</li>
        <li><strong>TypeScript</strong> - Generate TypeScript interfaces from each JSON structure</li>
      </ul>
      <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem">How the ZIP Download Works</h3>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8">After processing, all converted files are packaged into a single ZIP archive for convenient download. Each file retains its original name with the appropriate new extension (e.g., <code>data.json</code> becomes <code>data.csv</code>). The ZIP is generated entirely in your browser using JSZip - no server involved.</p>
    </div>

    <!-- Use Cases Section -->
    <div class="example-section" style="margin-top:2.5rem">
      <h2>Common Use Cases</h2>
      <div style="color:var(--muted);font-size:.9rem;line-height:1.8">
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1rem;color:var(--text)">📂 Data Migration & Export</h3>
        <p>When migrating data between systems, you often receive multiple JSON files from an API export or database dump. Use bulk convert to transform all files to CSV for spreadsheet analysis or to XML for legacy system imports - without manual file-by-file processing.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">📂 Configuration Standardization</h3>
        <p>DevOps teams frequently manage dozens of configuration files across environments. Bulk convert lets you transform all JSON configs to YAML for Kubernetes deployments, or standardize formatting across all files with consistent 2-space indentation.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">📂 API Response Processing</h3>
        <p>When testing APIs, you might save multiple response samples. Bulk convert helps you transform all responses to TypeScript interfaces for type-safe frontend development, or to CSV for data analysis in Excel or Google Sheets.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">📂 File Size Optimization</h3>
        <p>Reduce storage and bandwidth costs by bulk-minifying all JSON files in your project. The minified output removes all whitespace, reducing file sizes by 10-30% depending on the original formatting.</p>
      </div>
    </div>

    <!-- FAQ Section -->
    <div class="example-section" style="margin-top:2.5rem">
      <h2>Frequently Asked Questions</h2>
      <div style="color:var(--muted);font-size:.9rem;line-height:1.8">
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1rem;color:var(--text)">How many files can I convert at once?</h3>
        <p>There's no hard limit on the number of files. The practical limit depends on your browser's memory. Most modern browsers can handle 50-100 files of average size (under 1MB each) without issues. For very large batches, consider processing in groups of 25-50 files.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">What's the maximum file size?</h3>
        <p>Each individual file can be up to 10MB. Files larger than this may cause browser performance issues. For very large JSON files, consider using command-line tools like <code>jq</code> or splitting the data into smaller chunks.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">Is my data secure?</h3>
        <p>Yes, completely. All processing happens in your browser using JavaScript. Your files are never uploaded to any server - they stay on your local machine. This makes the tool safe for sensitive data like API credentials, configuration files, and proprietary business data.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">Why does CSV conversion fail for some files?</h3>
        <p>CSV conversion requires JSON arrays (lists of objects with consistent keys). If your JSON is a single object or has deeply nested structures, it can't be directly converted to a flat CSV table. For nested JSON, consider using our <a href="json-tree">Tree Viewer</a> to explore the structure first.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">Can I convert files to different formats?</h3>
        <p>Currently, all files in a batch are converted to the same output format. If you need different formats for different files, run multiple batch operations or use our individual converter tools for one-off conversions.</p>
        
        <h3 style="font-size:1rem;margin-bottom:.5rem;margin-top:1.5rem;color:var(--text)">What happens if one file has invalid JSON?</h3>
        <p>Invalid files are skipped and flagged in the results. The tool continues processing all valid files, so one bad file won't stop the entire batch. You'll see a summary showing which files succeeded and which failed.</p>
      </div>
    </div>

    <!-- Privacy Section -->
    <div class="example-section" style="margin-top:2.5rem">
      <h2>Privacy & Security</h2>
      <p style="color:var(--muted);font-size:.9rem;line-height:1.8">This tool processes all files 100% client-side in your browser. Your JSON data never leaves your machine - no uploads, no server processing, no logging. The ZIP file is generated locally using <a href="https://stuk.github.io/jszip/" target="_blank" rel="noopener">JSZip</a>, a trusted open-source library. This makes Bulk Convert safe for sensitive configuration files, API responses with credentials, and proprietary business data.</p>
    </div>

    <div class="example-section" style="margin-top:2rem">
      <h2>Related Tools</h2>
      <div class="split" style="gap:.75rem;margin-top:.75rem">
        <a href="json-formatter" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">✨ JSON Formatter</h3><p style="color:var(--muted);font-size:.82rem">Format single JSON files with validation.</p></div>
        </a>
        <a href="json-csv" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📗 JSON ↔ CSV</h3><p style="color:var(--muted);font-size:.82rem">Convert between JSON and CSV.</p></div>
        </a>
        <a href="json-to-typescript" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">🔷 JSON → TypeScript</h3><p style="color:var(--muted);font-size:.82rem">Generate TypeScript interfaces.</p></div>
        </a>
        <a href="json-yaml" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📗 JSON ↔ YAML</h3><p style="color:var(--muted);font-size:.82rem">Convert JSON to YAML and back.</p></div>
        </a>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/bulk-convert.js"></script>
</body>
</html>
