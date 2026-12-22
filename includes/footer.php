<?php
// Footer Component - Single source of truth for all pages
// Usage: include 'includes/footer.php';

// Auto-detect environment: local XAMPP vs production
if (!isset($basePath)) {
    $isLocal = (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false);
    $basePath = $isLocal ? '/JsonSuit' : '';
    $ext = $isLocal ? '.php' : '';
}
?>
<!-- Footer -->
<footer class="site-footer" role="contentinfo">
  <div class="footer-grid">
    <div class="footer-col footer-brand">
      <a class="logo" href="<?php echo $basePath; ?>/">{<span>J</span>} Suite</a>
      <p>Free, fast, and private JSON tools for developers. Format, validate, convert, compare, and fix JSON — all in your browser. No data ever leaves your machine.</p>
      <div class="footer-social">
        <a href="https://github.com/faisalusf/json-suite" title="GitHub" aria-label="GitHub">🐙</a>
        <a href="https://x.com/jsonsuite" title="Twitter / X" aria-label="Twitter">𝕏</a>
        <a href="mailto:support@jsonsuit.com" title="Email" aria-label="Email">✉</a>
      </div>
    </div>
    <div class="footer-col">
      <h3>Tools</h3>
      <a href="<?php echo $basePath; ?>/json-formatter<?php echo $ext; ?>">JSON Formatter</a>
      <a href="<?php echo $basePath; ?>/json-compare<?php echo $ext; ?>">JSON Compare</a>
      <a href="<?php echo $basePath; ?>/fix-json<?php echo $ext; ?>">Fix JSON</a>
      <a href="<?php echo $basePath; ?>/json-tree<?php echo $ext; ?>">Tree Viewer</a>
      <a href="<?php echo $basePath; ?>/json-path<?php echo $ext; ?>">Path Query</a>
      <a href="<?php echo $basePath; ?>/json-search<?php echo $ext; ?>">JSON Search</a>
      <a href="<?php echo $basePath; ?>/json-sorter<?php echo $ext; ?>">JSON Sorter</a>
      <a href="<?php echo $basePath; ?>/json-size<?php echo $ext; ?>">Size Analyzer</a>
      <a href="<?php echo $basePath; ?>/jwt-decoder<?php echo $ext; ?>">JWT Decoder</a>
      <a href="<?php echo $basePath; ?>/base64<?php echo $ext; ?>">Base64</a>
      <a href="<?php echo $basePath; ?>/token-counter<?php echo $ext; ?>">Token Counter</a>
    </div>
    <div class="footer-col">
      <h3>Converters</h3>
      <a href="<?php echo $basePath; ?>/json-csv<?php echo $ext; ?>">JSON ↔ CSV</a>
      <a href="<?php echo $basePath; ?>/xml-json<?php echo $ext; ?>">JSON ↔ XML</a>
      <a href="<?php echo $basePath; ?>/json-to-excel<?php echo $ext; ?>">JSON → Excel</a>
      <a href="<?php echo $basePath; ?>/json-yaml<?php echo $ext; ?>">JSON ↔ YAML</a>
      <a href="<?php echo $basePath; ?>/json-to-typescript<?php echo $ext; ?>">JSON → TypeScript</a>
      <a href="<?php echo $basePath; ?>/json-to-code<?php echo $ext; ?>">JSON → Code (8 langs)</a>
      <a href="<?php echo $basePath; ?>/jsonc-to-json<?php echo $ext; ?>">JSONC → JSON</a>
      <a href="<?php echo $basePath; ?>/json-schema<?php echo $ext; ?>">Schema Generator</a>
      <a href="<?php echo $basePath; ?>/json-escape<?php echo $ext; ?>">Escape/Unescape</a>
      <a href="<?php echo $basePath; ?>/json-flatten<?php echo $ext; ?>">Flatten/Unflatten</a>
      <a href="<?php echo $basePath; ?>/bulk-convert<?php echo $ext; ?>">Bulk Convert</a>
    </div>
    <div class="footer-col">
      <h3>Resources</h3>
      <a href="<?php echo $basePath; ?>/blog/">Blog & Guides</a>
      <a href="<?php echo $basePath; ?>/json-grammar<?php echo $ext; ?>">JSON Grammar</a>
      <a href="<?php echo $basePath; ?>/datasets<?php echo $ext; ?>">Free Datasets</a>
      <a href="<?php echo $basePath; ?>/faq<?php echo $ext; ?>">FAQ</a>
      <a href="<?php echo $basePath; ?>/changelog<?php echo $ext; ?>">Changelog</a>
      <a href="<?php echo $basePath; ?>/glossary<?php echo $ext; ?>">JSON Glossary</a>
      <a href="<?php echo $basePath; ?>/about<?php echo $ext; ?>">About Us</a>
      <a href="<?php echo $basePath; ?>/privacy-policy<?php echo $ext; ?>">Privacy Policy</a>
      <a href="<?php echo $basePath; ?>/terms<?php echo $ext; ?>">Terms of Service</a>
      <a href="<?php echo $basePath; ?>/contact<?php echo $ext; ?>">Contact Us</a>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© <?php echo date('Y'); ?> JSON Suite — All rights reserved.</p>
    <p>Made with ❤️ for developers worldwide. 100% client-side, zero server processing.</p>
  </div>
</footer>

<!-- WebMCP: Register tools for AI agents -->
<script src="<?php echo $basePath; ?>/assets/js/webmcp.js"></script>
