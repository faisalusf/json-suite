<?php
// Navbar Component - Single source of truth for all pages
// Usage: $activePage = 'home'; include 'includes/navbar.php';

// Default active page if not set
if (!isset($activePage)) {
    $activePage = '';
}

// Auto-detect environment: local XAMPP vs production
if (!isset($basePath)) {
    $isLocal = (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false);
    $basePath = $isLocal ? '/JsonSuit' : '';
    $ext = $isLocal ? '.php' : '';
}

// Helper function for active class (only define if not already defined)
if (!function_exists('isActive')) {
    function isActive($page, $current) {
        return $page === $current ? ' class="active" aria-current="page"' : '';
    }
}
?>
<!-- Navbar -->
<nav class="navbar" role="navigation" aria-label="Main navigation">
  <a class="logo" href="<?php echo $basePath; ?>/" aria-label="JSON Suite Home">{<span>J</span>} Suite</a>
  <div class="nav-links">
    <a href="<?php echo $basePath; ?>/"<?php echo isActive('home', $activePage); ?>>Home</a>
    <a href="<?php echo $basePath; ?>/json-formatter<?php echo $ext; ?>"<?php echo isActive('formatter', $activePage); ?>>Formatter</a>
    <a href="<?php echo $basePath; ?>/json-compare<?php echo $ext; ?>"<?php echo isActive('compare', $activePage); ?>>Compare</a>
    <a href="<?php echo $basePath; ?>/fix-json<?php echo $ext; ?>"<?php echo isActive('fix-json', $activePage); ?>>Fix JSON</a>
    <div class="nav-dropdown">
      <button class="nav-dropdown-btn" aria-expanded="false" aria-haspopup="true">Converters <span class="chevron">▼</span></button>
      <div class="nav-dropdown-menu" role="menu">
        <a href="<?php echo $basePath; ?>/json-csv<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📊</span> JSON ↔ CSV</a>
        <a href="<?php echo $basePath; ?>/json-yaml<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📄</span> JSON ↔ YAML</a>
        <a href="<?php echo $basePath; ?>/xml-json<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📝</span> XML ↔ JSON</a>
        <a href="<?php echo $basePath; ?>/json-to-excel<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📗</span> JSON → Excel</a>
        <a href="<?php echo $basePath; ?>/json-to-typescript<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔷</span> JSON → TypeScript</a>
        <a href="<?php echo $basePath; ?>/json-to-code<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">💻</span> JSON → Code (8 langs)</a>
        <a href="<?php echo $basePath; ?>/jsonc-to-json<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📝</span> JSONC → JSON</a>
      </div>
    </div>
    <div class="nav-dropdown">
      <button class="nav-dropdown-btn" aria-expanded="false" aria-haspopup="true">More Tools <span class="chevron">▼</span></button>
      <div class="nav-dropdown-menu" role="menu">
        <a href="<?php echo $basePath; ?>/json-tree<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🌳</span> Tree Viewer</a>
        <a href="<?php echo $basePath; ?>/json-path<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔍</span> JSON Path</a>
        <a href="<?php echo $basePath; ?>/json-search<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔎</span> JSON Search</a>
        <a href="<?php echo $basePath; ?>/json-sorter<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔤</span> JSON Sorter</a>
        <a href="<?php echo $basePath; ?>/json-escape<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔐</span> Escape/Unescape</a>
        <a href="<?php echo $basePath; ?>/json-flatten<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📋</span> Flatten/Unflatten</a>
        <a href="<?php echo $basePath; ?>/json-size<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📊</span> Size Analyzer</a>
        <a href="<?php echo $basePath; ?>/json-schema<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📐</span> Schema Generator</a>
        <a href="<?php echo $basePath; ?>/json-grammar<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🚂</span> Grammar Diagrams</a>
        <a href="<?php echo $basePath; ?>/token-counter<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔢</span> Token Counter</a>
        <a href="<?php echo $basePath; ?>/jwt-decoder<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔑</span> JWT Decoder</a>
        <a href="<?php echo $basePath; ?>/base64<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔣</span> Base64 Tool</a>
        <a href="<?php echo $basePath; ?>/url-encode<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">🔗</span> URL Encode/Decode</a>
        <a href="<?php echo $basePath; ?>/json5<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📄</span> JSON5 Formatter</a>
        <a href="<?php echo $basePath; ?>/bulk-convert<?php echo $ext; ?>" role="menuitem"><span class="nav-icon">📦</span> Bulk Convert</a>
      </div>
    </div>
    <a href="<?php echo $basePath; ?>/faq<?php echo $ext; ?>"<?php echo isActive('faq', $activePage); ?>>FAQ</a>
    <a href="<?php echo $basePath; ?>/blog/"<?php echo isActive('blog', $activePage); ?>>Blog</a>
  </div>
  <div class="mobile-menu" id="mobileMenu">
    <button class="mobile-menu-btn" aria-expanded="false" aria-label="Open menu">☰ Menu</button>
  </div>
  <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode">☀️ Light</button>
</nav>
