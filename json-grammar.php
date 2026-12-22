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
  <title>JSON Grammar & Syntax Diagrams - Interactive Railroad Visualizer | JSON Suite</title>
  <meta name="description" content="Interactive railroad diagrams visualizing JSON grammar. See how JSON parsing works with animated syntax diagrams for objects, arrays, strings, numbers, and values.">
  <meta name="keywords" content="JSON grammar, JSON syntax diagram, railroad diagram, JSON specification, JSON BNF, JSON EBNF, JSON parser visualization">
  <link rel="canonical" href="https://jsonsuit.com/json-grammar">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/json-grammar">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/json-grammar">
  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="JSON Grammar & Syntax Diagrams - Interactive Railroad Visualizer">
  <meta property="og:description" content="Interactive railroad diagrams visualizing JSON grammar. See how JSON parsing works with animated syntax diagrams.">
  <meta property="og:url" content="https://jsonsuit.com/json-grammar">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:locale" content="en_US">
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="JSON Grammar & Syntax Diagrams">
  <meta name="twitter:description" content="Interactive railroad diagrams visualizing JSON grammar and parsing rules.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/images/og-home.png">
  <meta name="twitter:site" content="@jsonsuite">
  <!-- Schema.org -->
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebApplication","name":"JSON Grammar Visualizer","url":"https://jsonsuit.com/json-grammar","description":"Interactive railroad diagrams visualizing the official JSON specification.","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"}}</script>
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://jsonsuit.com/"},{"@type":"ListItem","position":2,"name":"JSON Grammar","item":"https://jsonsuit.com/json-grammar"}]}</script>
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px;--rail-color:#6c5ce7;--rail-active:#00b894;--terminal-bg:#fdcb6e;--terminal-border:#e17055;--nonterminal-bg:#74b9ff;--nonterminal-border:#0984e3}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8;--rail-color:#a29bfe;--rail-active:#55efc4;--terminal-bg:#ffeaa7;--terminal-border:#fab1a0;--nonterminal-bg:#81ecec;--nonterminal-border:#00cec9}html.dark body,body.dark{background:var(--bg);color:var(--text)}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}
  .railroad-container{overflow-x:auto;padding:1rem 0}
  .railroad-svg{display:block;margin:0 auto;max-width:100%}
  .railroad-svg .rail{stroke:var(--rail-color);stroke-width:3px;fill:none;transition:stroke .3s ease}
  .railroad-svg .rail.active{stroke:var(--rail-active);stroke-width:4px}
  .railroad-svg .terminal rect{fill:var(--terminal-bg);stroke:var(--terminal-border);stroke-width:2px;rx:15px;transition:all .3s ease}
  .railroad-svg .terminal.active rect{fill:var(--rail-active);stroke:#00755b}
  .railroad-svg .terminal text{font-family:'Monaco','Menlo','Consolas',monospace;font-size:14px;font-weight:600;fill:#2d3436}
  .railroad-svg .nonterminal rect{fill:var(--nonterminal-bg);stroke:var(--nonterminal-border);stroke-width:2px;transition:all .3s ease}
  .railroad-svg .nonterminal.active rect{fill:var(--rail-active);stroke:#00755b}
  .railroad-svg .nonterminal text{font-family:system-ui,-apple-system,sans-serif;font-size:14px;font-weight:500;fill:#2d3436}
  .railroad-svg .start-end circle{fill:var(--rail-color)}
  .railroad-svg .start-end.active circle{fill:var(--rail-active)}
  .diagram-card{border:1px solid var(--border);border-radius:12px;overflow:hidden;margin-bottom:1.5rem;background:var(--surface)}
  .diagram-header{background:linear-gradient(135deg,#6c5ce7 0%,#a29bfe 100%);color:white;padding:1rem 1.25rem;display:flex;align-items:center;justify-content:space-between}
  .diagram-header h3{margin:0;font-size:1.1rem;font-weight:600}
  .diagram-header .badge{background:rgba(255,255,255,0.9);color:#333;padding:.25rem .5rem;border-radius:4px;font-size:.75rem}
  .diagram-body{padding:1.5rem}
  .grammar-box{background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:1rem;font-family:'Monaco','Menlo','Consolas',monospace;font-size:.85rem;margin-top:1rem}
  .grammar-box code{color:var(--text)}
  .grammar-box .keyword{color:#6c5ce7;font-weight:600}
  .grammar-box .terminal{color:#e17055}
  .grammar-box .nonterminal{color:#0984e3}
  .live-parser{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:1.5rem;margin-bottom:2rem}
  .json-input{font-family:'Monaco','Menlo','Consolas',monospace;font-size:14px;resize:vertical;min-height:120px;width:100%;padding:.75rem;border:2px solid var(--border);border-radius:var(--radius);background:var(--surface);color:var(--text)}
  .json-input:focus{outline:none;border-color:var(--accent)}
  .parse-status{display:flex;align-items:center;gap:.5rem;padding:.75rem 1rem;border-radius:8px;margin-top:1rem;font-weight:500}
  .parse-status.valid{background:rgba(0,184,148,0.1);color:#00b894;border:1px solid rgba(0,184,148,0.3)}
  .parse-status.invalid{background:rgba(225,112,85,0.1);color:#e17055;border:1px solid rgba(225,112,85,0.3)}
  .parse-status.empty{background:var(--bg);color:var(--muted);border:1px solid var(--border)}
  .parse-path{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:1rem}
  .parse-path .step{padding:.35rem .75rem;border-radius:20px;font-size:.8rem;font-weight:500;background:var(--bg);border:1px solid var(--border);transition:all .3s ease}
  .parse-path .step.active{background:var(--rail-active);color:white;border-color:var(--rail-active)}
  .legend{display:flex;flex-wrap:wrap;gap:1.5rem;padding:1rem;background:var(--bg);border-radius:8px;margin-bottom:1.5rem}
  .legend-item{display:flex;align-items:center;gap:.5rem;font-size:.85rem}
  .legend-terminal{width:60px;height:24px;background:var(--terminal-bg);border:2px solid var(--terminal-border);border-radius:12px}
  .legend-nonterminal{width:60px;height:24px;background:var(--nonterminal-bg);border:2px solid var(--nonterminal-border);border-radius:4px}
  .legend-rail{width:40px;height:3px;background:var(--rail-color);border-radius:2px}
  .legend-active{width:40px;height:4px;background:var(--rail-active);border-radius:2px}
  .spec-links{display:flex;flex-wrap:wrap;gap:1rem;margin-top:1rem}
  .spec-links a{display:flex;align-items:center;gap:.5rem;padding:.5rem 1rem;background:var(--bg);border:1px solid var(--border);border-radius:8px;text-decoration:none;color:var(--text);font-size:.9rem;transition:all .2s ease}
  .spec-links a:hover{border-color:var(--accent);color:var(--accent)}
  @media (max-width:768px){.railroad-svg{min-width:600px}}
  </style>
  <link rel="stylesheet" href="assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <link rel="icon" type="image/svg+xml" href="assets/icons/icon-192.svg">
</head>
<body class="nav-ready">
  <noscript><div class="noscript-msg"><h2>JavaScript Required</h2><p>This tool requires JavaScript.</p></div></noscript>
  
  <?php $activePage = 'json-grammar'; include 'includes/navbar.php'; ?>

  <div class="container">
    <div class="tool-header" style="text-align:center;margin-bottom:2rem">
      <h1>📊 JSON Grammar & Syntax Diagrams</h1>
      <p>Interactive railroad diagrams visualizing the official JSON specification</p>
    </div>

    <!-- Live Parser -->
    <div class="live-parser">
      <h2 style="font-size:1.1rem;margin-bottom:1rem">⚡ Live JSON Parser Visualization</h2>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">Type or paste JSON below to see which grammar rules are applied in real-time:</p>
      
      <textarea id="jsonInput" class="json-input" placeholder='Try: {"name": "John", "age": 30}'></textarea>
      
      <div id="parseStatus" class="parse-status empty">
        ℹ️ Enter JSON to see the parsing visualization
      </div>
      
      <div id="parsePath" class="parse-path" style="display:none"></div>
    </div>

    <!-- Legend -->
    <div class="legend">
      <div class="legend-item">
        <div class="legend-terminal"></div>
        <span>Terminal (literal characters)</span>
      </div>
      <div class="legend-item">
        <div class="legend-nonterminal"></div>
        <span>Non-terminal (grammar rule)</span>
      </div>
      <div class="legend-item">
        <div class="legend-rail"></div>
        <span>Rail (path)</span>
      </div>
      <div class="legend-item">
        <div class="legend-active"></div>
        <span>Active (currently parsing)</span>
      </div>
    </div>

    <!-- JSON Value Diagram -->
    <div class="diagram-card" id="diagram-value">
      <div class="diagram-header">
        <h3>📦 value</h3>
        <span class="badge">Root Rule</span>
      </div>
      <div class="diagram-body">
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">A JSON value can be a string, number, object, array, boolean, or null:</p>
        <div class="railroad-container">
          <svg class="railroad-svg" id="svg-value" viewBox="0 0 700 280" width="700" height="280">
            <g class="start-end" data-rule="start"><circle cx="30" cy="140" r="8"/></g>
            <path class="rail" d="M 38 140 H 80" data-path="start"/>
            <path class="rail" d="M 80 140 Q 100 140 100 100" data-path="to-string"/>
            <path class="rail" d="M 80 140 Q 100 140 100 60" data-path="to-number"/>
            <path class="rail" d="M 80 140 H 120" data-path="to-object"/>
            <path class="rail" d="M 80 140 Q 100 140 100 180" data-path="to-array"/>
            <path class="rail" d="M 80 140 Q 100 140 100 220" data-path="to-true"/>
            <path class="rail" d="M 80 140 Q 100 140 100 260" data-path="to-false"/>
            <path class="rail" d="M 100 60 H 140" data-path="string-in"/>
            <g class="nonterminal" data-rule="string"><rect x="140" y="40" width="80" height="40" rx="4"/><text x="180" y="66" text-anchor="middle">string</text></g>
            <path class="rail" d="M 220 60 H 560 Q 580 60 580 100" data-path="string-out"/>
            <path class="rail" d="M 100 100 H 140" data-path="number-in"/>
            <g class="nonterminal" data-rule="number"><rect x="140" y="80" width="80" height="40" rx="4"/><text x="180" y="106" text-anchor="middle">number</text></g>
            <path class="rail" d="M 220 100 H 560 Q 580 100 580 120" data-path="number-out"/>
            <path class="rail" d="M 120 140 H 140" data-path="object-in"/>
            <g class="nonterminal" data-rule="object"><rect x="140" y="120" width="80" height="40" rx="4"/><text x="180" y="146" text-anchor="middle">object</text></g>
            <path class="rail" d="M 220 140 H 580" data-path="object-out"/>
            <path class="rail" d="M 100 180 H 140" data-path="array-in"/>
            <g class="nonterminal" data-rule="array"><rect x="140" y="160" width="80" height="40" rx="4"/><text x="180" y="186" text-anchor="middle">array</text></g>
            <path class="rail" d="M 220 180 H 560 Q 580 180 580 160" data-path="array-out"/>
            <path class="rail" d="M 100 220 H 140" data-path="true-in"/>
            <g class="terminal" data-rule="true"><rect x="140" y="200" width="60" height="40" rx="20"/><text x="170" y="226" text-anchor="middle">true</text></g>
            <path class="rail" d="M 200 220 H 560 Q 580 220 580 180" data-path="true-out"/>
            <path class="rail" d="M 100 260 H 140" data-path="false-in"/>
            <g class="terminal" data-rule="false"><rect x="140" y="240" width="60" height="40" rx="20"/><text x="170" y="266" text-anchor="middle">false</text></g>
            <path class="rail" d="M 200 260 H 540 Q 580 260 580 200" data-path="false-out"/>
            <path class="rail" d="M 80 140 Q 100 140 100 20" data-path="to-null"/>
            <path class="rail" d="M 100 20 H 140" data-path="null-in"/>
            <g class="terminal" data-rule="null"><rect x="140" y="0" width="60" height="40" rx="20"/><text x="170" y="26" text-anchor="middle">null</text></g>
            <path class="rail" d="M 200 20 H 560 Q 580 20 580 80" data-path="null-out"/>
            <path class="rail" d="M 580 140 H 620" data-path="merge"/>
            <g class="start-end" data-rule="end"><circle cx="640" cy="140" r="8"/><circle cx="640" cy="140" r="4" fill="white"/></g>
          </svg>
        </div>
        <div class="grammar-box">
          <code><span class="keyword">value</span> ::= <span class="nonterminal">string</span> | <span class="nonterminal">number</span> | <span class="nonterminal">object</span> | <span class="nonterminal">array</span> | <span class="terminal">"true"</span> | <span class="terminal">"false"</span> | <span class="terminal">"null"</span></code>
        </div>
      </div>
    </div>

    <!-- JSON Object Diagram -->
    <div class="diagram-card" id="diagram-object">
      <div class="diagram-header">
        <h3>{ } object</h3>
        <span class="badge">Container</span>
      </div>
      <div class="diagram-body">
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">An object is an unordered set of name/value pairs enclosed in curly braces:</p>
        <div class="railroad-container">
          <svg class="railroad-svg" id="svg-object" viewBox="0 0 750 160" width="750" height="160">
            <g class="start-end"><circle cx="30" cy="80" r="8"/></g>
            <path class="rail" d="M 38 80 H 60"/>
            <g class="terminal" data-rule="open-brace"><rect x="60" y="60" width="40" height="40" rx="20"/><text x="80" y="86" text-anchor="middle">{</text></g>
            <path class="rail" d="M 100 80 H 140"/>
            <g class="nonterminal" data-rule="ws1"><rect x="140" y="60" width="50" height="40" rx="4"/><text x="165" y="86" text-anchor="middle">ws</text></g>
            <path class="rail" d="M 190 80 H 220"/>
            <path class="rail" d="M 220 80 Q 240 80 240 40 H 520 Q 540 40 540 80" data-path="empty-object"/>
            <path class="rail" d="M 220 80 H 260"/>
            <g class="nonterminal" data-rule="key"><rect x="260" y="60" width="70" height="40" rx="4"/><text x="295" y="86" text-anchor="middle">string</text></g>
            <path class="rail" d="M 330 80 H 350"/>
            <g class="nonterminal" data-rule="ws2"><rect x="350" y="60" width="50" height="40" rx="4"/><text x="375" y="86" text-anchor="middle">ws</text></g>
            <path class="rail" d="M 400 80 H 420"/>
            <g class="terminal" data-rule="colon"><rect x="420" y="60" width="30" height="40" rx="15"/><text x="435" y="86" text-anchor="middle">:</text></g>
            <path class="rail" d="M 450 80 H 470"/>
            <g class="nonterminal" data-rule="value"><rect x="470" y="60" width="60" height="40" rx="4"/><text x="500" y="86" text-anchor="middle">value</text></g>
            <path class="rail" d="M 530 80 H 560"/>
            <path class="rail" d="M 560 80 Q 580 80 580 120 H 300 Q 260 120 260 100" data-path="comma-loop"/>
            <g class="terminal" data-rule="comma" transform="translate(400, 40)"><rect x="0" y="60" width="30" height="40" rx="15"/><text x="15" y="86" text-anchor="middle">,</text></g>
            <path class="rail" d="M 560 80 H 600"/>
            <g class="nonterminal" data-rule="ws3"><rect x="600" y="60" width="50" height="40" rx="4"/><text x="625" y="86" text-anchor="middle">ws</text></g>
            <path class="rail" d="M 650 80 H 670"/>
            <g class="terminal" data-rule="close-brace"><rect x="670" y="60" width="40" height="40" rx="20"/><text x="690" y="86" text-anchor="middle">}</text></g>
            <path class="rail" d="M 710 80 H 730"/>
            <g class="start-end"><circle cx="740" cy="80" r="8"/><circle cx="740" cy="80" r="4" fill="white"/></g>
          </svg>
        </div>
        <div class="grammar-box">
          <code><span class="keyword">object</span> ::= <span class="terminal">"{"</span> <span class="nonterminal">ws</span> [ <span class="nonterminal">member</span> ( <span class="terminal">","</span> <span class="nonterminal">member</span> )* ] <span class="nonterminal">ws</span> <span class="terminal">"}"</span><br><span class="keyword">member</span> ::= <span class="nonterminal">string</span> <span class="nonterminal">ws</span> <span class="terminal">":"</span> <span class="nonterminal">value</span></code>
        </div>
      </div>
    </div>

    <!-- JSON Array Diagram -->
    <div class="diagram-card" id="diagram-array">
      <div class="diagram-header">
        <h3>[ ] array</h3>
        <span class="badge">Container</span>
      </div>
      <div class="diagram-body">
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">An array is an ordered collection of values enclosed in square brackets:</p>
        <div class="railroad-container">
          <svg class="railroad-svg" id="svg-array" viewBox="0 0 600 160" width="600" height="160">
            <g class="start-end"><circle cx="30" cy="80" r="8"/></g>
            <path class="rail" d="M 38 80 H 60"/>
            <g class="terminal" data-rule="open-bracket"><rect x="60" y="60" width="40" height="40" rx="20"/><text x="80" y="86" text-anchor="middle">[</text></g>
            <path class="rail" d="M 100 80 H 130"/>
            <g class="nonterminal" data-rule="ws1"><rect x="130" y="60" width="50" height="40" rx="4"/><text x="155" y="86" text-anchor="middle">ws</text></g>
            <path class="rail" d="M 180 80 H 210"/>
            <path class="rail" d="M 210 80 Q 230 80 230 40 H 380 Q 400 40 400 80" data-path="empty-array"/>
            <path class="rail" d="M 210 80 H 250"/>
            <g class="nonterminal" data-rule="value"><rect x="250" y="60" width="60" height="40" rx="4"/><text x="280" y="86" text-anchor="middle">value</text></g>
            <path class="rail" d="M 310 80 H 340"/>
            <path class="rail" d="M 340 80 Q 360 80 360 120 H 280 Q 250 120 250 100" data-path="comma-loop"/>
            <g class="terminal" data-rule="comma" transform="translate(280, 40)"><rect x="0" y="60" width="30" height="40" rx="15"/><text x="15" y="86" text-anchor="middle">,</text></g>
            <path class="rail" d="M 340 80 H 420"/>
            <g class="nonterminal" data-rule="ws2"><rect x="420" y="60" width="50" height="40" rx="4"/><text x="445" y="86" text-anchor="middle">ws</text></g>
            <path class="rail" d="M 470 80 H 500"/>
            <g class="terminal" data-rule="close-bracket"><rect x="500" y="60" width="40" height="40" rx="20"/><text x="520" y="86" text-anchor="middle">]</text></g>
            <path class="rail" d="M 540 80 H 560"/>
            <g class="start-end"><circle cx="570" cy="80" r="8"/><circle cx="570" cy="80" r="4" fill="white"/></g>
          </svg>
        </div>
        <div class="grammar-box">
          <code><span class="keyword">array</span> ::= <span class="terminal">"["</span> <span class="nonterminal">ws</span> [ <span class="nonterminal">value</span> ( <span class="terminal">","</span> <span class="nonterminal">value</span> )* ] <span class="nonterminal">ws</span> <span class="terminal">"]"</span></code>
        </div>
      </div>
    </div>

    <!-- JSON String Diagram -->
    <div class="diagram-card" id="diagram-string">
      <div class="diagram-header">
        <h3>" " string</h3>
        <span class="badge">Primitive</span>
      </div>
      <div class="diagram-body">
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">A string is a sequence of Unicode characters wrapped in double quotes:</p>
        <div class="railroad-container">
          <svg class="railroad-svg" id="svg-string" viewBox="0 0 700 200" width="700" height="200">
            <g class="start-end"><circle cx="30" cy="80" r="8"/></g>
            <path class="rail" d="M 38 80 H 60"/>
            <g class="terminal" data-rule="quote-open"><rect x="60" y="60" width="40" height="40" rx="20"/><text x="80" y="86" text-anchor="middle">"</text></g>
            <path class="rail" d="M 100 80 H 140"/>
            <path class="rail" d="M 140 80 Q 160 80 160 40 H 500 Q 520 40 520 80" data-path="empty-string"/>
            <path class="rail" d="M 140 80 H 180"/>
            <g class="nonterminal" data-rule="char"><rect x="180" y="60" width="120" height="40" rx="4"/><text x="240" y="86" text-anchor="middle">Unicode char</text></g>
            <path class="rail" d="M 300 80 H 340"/>
            <path class="rail" d="M 180 80 Q 180 120 200 120 H 260" data-path="to-escape"/>
            <g class="terminal" data-rule="backslash"><rect x="260" y="100" width="40" height="40" rx="20"/><text x="280" y="126" text-anchor="middle">\</text></g>
            <path class="rail" d="M 300 120 H 320"/>
            <g class="nonterminal" data-rule="escape"><rect x="320" y="100" width="100" height="40" rx="4"/><text x="370" y="126" text-anchor="middle">escape char</text></g>
            <path class="rail" d="M 420 120 Q 440 120 440 100 Q 440 80 460 80 H 500"/>
            <path class="rail" d="M 340 80 Q 380 80 380 160 H 200 Q 160 160 160 120 Q 160 100 180 100" data-path="char-loop"/>
            <path class="rail" d="M 340 80 H 520"/>
            <g class="terminal" data-rule="quote-close"><rect x="520" y="60" width="40" height="40" rx="20"/><text x="540" y="86" text-anchor="middle">"</text></g>
            <path class="rail" d="M 560 80 H 600"/>
            <g class="start-end"><circle cx="620" cy="80" r="8"/><circle cx="620" cy="80" r="4" fill="white"/></g>
          </svg>
        </div>
        <div class="grammar-box">
          <code><span class="keyword">string</span> ::= <span class="terminal">'"'</span> <span class="nonterminal">character</span>* <span class="terminal">'"'</span><br><span class="keyword">character</span> ::= <span class="nonterminal">unescaped</span> | <span class="terminal">'\'</span> ( <span class="terminal">"</span> | <span class="terminal">\</span> | <span class="terminal">/</span> | <span class="terminal">b</span> | <span class="terminal">f</span> | <span class="terminal">n</span> | <span class="terminal">r</span> | <span class="terminal">t</span> | <span class="terminal">u</span> <span class="nonterminal">hex</span>{4} )</code>
        </div>
      </div>
    </div>

    <!-- JSON Number Diagram -->
    <div class="diagram-card" id="diagram-number">
      <div class="diagram-header">
        <h3>🔢 number</h3>
        <span class="badge">Primitive</span>
      </div>
      <div class="diagram-body">
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">A number can be an integer, decimal, or use scientific notation:</p>
        <div class="railroad-container">
          <svg class="railroad-svg" id="svg-number" viewBox="0 0 650 140" width="650" height="140">
            <g class="start-end"><circle cx="30" cy="70" r="8"/></g>
            <path class="rail" d="M 38 70 H 60"/>
            <path class="rail" d="M 60 70 Q 80 70 80 40 H 110 Q 130 40 130 70" data-path="no-minus"/>
            <path class="rail" d="M 60 70 H 75"/>
            <g class="terminal" data-rule="minus"><rect x="75" y="50" width="35" height="40" rx="17"/><text x="92" y="76" text-anchor="middle">-</text></g>
            <path class="rail" d="M 110 70 H 150"/>
            <g class="nonterminal" data-rule="integer"><rect x="150" y="50" width="80" height="40" rx="4"/><text x="190" y="76" text-anchor="middle">integer</text></g>
            <path class="rail" d="M 230 70 H 270"/>
            <path class="rail" d="M 270 70 Q 290 70 290 40 H 400 Q 420 40 420 70" data-path="no-fraction"/>
            <path class="rail" d="M 270 70 H 290"/>
            <g class="terminal" data-rule="dot"><rect x="290" y="50" width="30" height="40" rx="15"/><text x="305" y="76" text-anchor="middle">.</text></g>
            <path class="rail" d="M 320 70 H 340"/>
            <g class="nonterminal" data-rule="frac-digits"><rect x="340" y="50" width="60" height="40" rx="4"/><text x="370" y="76" text-anchor="middle">digits</text></g>
            <path class="rail" d="M 400 70 H 440"/>
            <path class="rail" d="M 440 70 Q 460 70 460 40 H 560 Q 580 40 580 70" data-path="no-exponent"/>
            <path class="rail" d="M 440 70 H 470"/>
            <g class="terminal" data-rule="exp"><rect x="470" y="50" width="40" height="40" rx="20"/><text x="490" y="76" text-anchor="middle">e</text></g>
            <path class="rail" d="M 510 70 H 530"/>
            <g class="nonterminal" data-rule="exp-digits"><rect x="530" y="50" width="50" height="40" rx="4"/><text x="555" y="76" text-anchor="middle">int</text></g>
            <path class="rail" d="M 580 70 H 600"/>
            <g class="start-end"><circle cx="620" cy="70" r="8"/><circle cx="620" cy="70" r="4" fill="white"/></g>
          </svg>
        </div>
        <div class="grammar-box">
          <code><span class="keyword">number</span> ::= <span class="terminal">"-"</span>? <span class="nonterminal">integer</span> ( <span class="terminal">"."</span> <span class="nonterminal">digits</span>+ )? ( [<span class="terminal">eE</span>] [<span class="terminal">+-</span>]? <span class="nonterminal">digits</span>+ )?</code>
        </div>
      </div>
    </div>

    <!-- Whitespace Diagram -->
    <div class="diagram-card" id="diagram-whitespace">
      <div class="diagram-header">
        <h3>⎵ whitespace</h3>
        <span class="badge">Utility</span>
      </div>
      <div class="diagram-body">
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">Whitespace can be inserted between any pair of tokens:</p>
        <div class="railroad-container">
          <svg class="railroad-svg" id="svg-whitespace" viewBox="0 0 500 120" width="500" height="120">
            <g class="start-end"><circle cx="30" cy="60" r="8"/></g>
            <path class="rail" d="M 38 60 H 80"/>
            <path class="rail" d="M 80 60 Q 100 60 100 30 H 360 Q 380 30 380 60" data-path="no-ws"/>
            <path class="rail" d="M 80 60 H 120"/>
            <g class="terminal" data-rule="space"><rect x="120" y="40" width="60" height="40" rx="20"/><text x="150" y="66" text-anchor="middle">space</text></g>
            <path class="rail" d="M 180 60 Q 200 60 200 90 H 160 Q 120 90 120 70"/>
            <path class="rail" d="M 180 60 H 220"/>
            <g class="terminal" data-rule="tab"><rect x="220" y="40" width="50" height="40" rx="20"/><text x="245" y="66" text-anchor="middle">\t</text></g>
            <path class="rail" d="M 270 60 Q 290 60 290 90 H 250 Q 220 90 220 70"/>
            <path class="rail" d="M 270 60 H 300"/>
            <g class="terminal" data-rule="newline"><rect x="300" y="40" width="50" height="40" rx="20"/><text x="325" y="66" text-anchor="middle">\n</text></g>
            <path class="rail" d="M 350 60 Q 370 60 370 90 H 330 Q 300 90 300 70"/>
            <path class="rail" d="M 350 60 H 400"/>
            <g class="start-end"><circle cx="420" cy="60" r="8"/><circle cx="420" cy="60" r="4" fill="white"/></g>
          </svg>
        </div>
        <div class="grammar-box">
          <code><span class="keyword">ws</span> ::= ( <span class="terminal">' '</span> | <span class="terminal">'\t'</span> | <span class="terminal">'\n'</span> | <span class="terminal">'\r'</span> )*</code>
        </div>
      </div>
    </div>

    <!-- Specification Links -->
    <section class="seo-content" style="margin-top:2rem">
      <h2>Official JSON Specifications</h2>
      <p style="color:var(--muted);font-size:.9rem;margin-bottom:1rem">JSON is defined by two complementary standards:</p>
      <div class="spec-links">
        <a href="https://www.rfc-editor.org/rfc/rfc8259" target="_blank" rel="noopener">📄 RFC 8259 (IETF)</a>
        <a href="https://ecma-international.org/publications-and-standards/standards/ecma-404/" target="_blank" rel="noopener">📄 ECMA-404</a>
        <a href="https://www.json.org/json-en.html" target="_blank" rel="noopener">🌐 JSON.org</a>
        <a href="https://json-schema.org/" target="_blank" rel="noopener">🛡️ JSON Schema</a>
      </div>
    </section>

    <!-- Related Tools -->
    <section class="seo-content" style="margin-top:2rem">
      <h2>Related Tools</h2>
      <div class="split" style="gap:.75rem;margin-top:.75rem">
        <a href="json-formatter" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">✨ JSON Formatter</h3><p style="color:var(--muted);font-size:.82rem">Format and validate JSON with syntax highlighting.</p></div>
        </a>
        <a href="fix-json" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">🔧 Fix JSON</h3><p style="color:var(--muted);font-size:.82rem">Auto-repair broken JSON syntax.</p></div>
        </a>
        <a href="json-schema" class="panel tool-card" style="text-decoration:none">
          <div style="padding:1rem"><h3 style="font-size:.95rem;margin-bottom:.25rem">📋 JSON Schema</h3><p style="color:var(--muted);font-size:.82rem">Generate and validate JSON schemas.</p></div>
        </a>
      </div>
    </section>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script src="assets/js/utils.js"></script>
  <script defer src="assets/js/layout.js?v=30"></script>
  <script src="assets/js/json-grammar.js"></script>
</body>
</html>
