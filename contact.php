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
  <title>Contact Us — JSON Suite | Report Bugs & Request Features</title>
  <meta name="description" content="Get in touch with the JSON Suite team. Report bugs, request features, or ask questions about our free online JSON tools.">
  <meta name="keywords" content="contact json suite, json tools support, report bug json tools, feature request json suite, json tools feedback">
  <link rel="canonical" href="https://jsonsuit.com/contact">
  <link rel="alternate" hreflang="en" href="https://jsonsuit.com/contact">
  <link rel="alternate" hreflang="x-default" href="https://jsonsuit.com/contact">
  <script type="application/ld+json">{"@context":"https://schema.org","@type":"ContactPage","name":"Contact JSON Suite","url":"https://jsonsuit.com/contact","description":"Get in touch with the JSON Suite team. Report bugs, request features, or ask questions."}</script>
  <meta property="og:type" content="website">
  <meta property="og:title" content="Contact JSON Suite">
  <meta property="og:description" content="Report bugs, request features, or ask questions about JSON Suite tools.">
  <meta property="og:url" content="https://jsonsuit.com/contact">
  <meta property="og:site_name" content="JSON Suite">
  <meta property="og:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <meta property="og:image:alt" content="JSON Suite - Free Online JSON Tools for Developers">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Contact JSON Suite">
  <meta name="twitter:description" content="Report bugs, request features, or ask questions about JSON Suite tools.">
  <meta name="twitter:image" content="https://jsonsuit.com/assets/icons/og-image.png">
  <style>*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}:root{--bg:#f0f2f5;--surface:#fff;--border:#d1d5db;--text:#1f2937;--muted:#4b5563;--accent:#6c5ce7;--radius:10px}html{font-size:15px}body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;min-height:100vh;display:flex;flex-direction:column;padding-top:52px}body.nav-ready{padding-top:0}html.dark,body.dark{--bg:#0f1117;--surface:#1a1d27;--border:#2a2d3a;--text:#e1e4ed;--muted:#a1a5b8}html.dark body,body.dark{background:var(--bg);color:var(--text)}.navbar{background:var(--surface);border-bottom:1px solid var(--border);padding:0 1.5rem;display:flex;align-items:center;gap:1rem;position:sticky;top:0;z-index:100;min-height:52px}.container{max-width:1280px;margin:0 auto;padding:1.5rem;flex:1;width:100%}</style>
  <link rel="stylesheet" href="assets/css/style.css?v=30" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="assets/css/style.css?v=30"></noscript>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap"></noscript>
</head>
<body class="nav-ready">
  <?php $activePage = 'contact'; include 'includes/navbar.php'; ?>

  <div class="container" style="max-width:800px">
    <div class="tool-header" style="margin-top:2rem">
      <h1>Contact Us</h1>
      <p>Have feedback, found a bug, or want to request a feature? We'd love to hear from you.</p>
    </div>

    <div class="panel">
      <div style="padding:1.5rem">
        <form id="contactForm" action="https://formspree.io/f/xojyllrp" method="POST" onsubmit="return handleSubmit(event)">
          <div style="margin-bottom:1rem">
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.35rem;color:var(--text)">Name</label>
            <input type="text" id="name" required style="width:100%;padding:.55rem .75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--bg);color:var(--text);font-size:.9rem;outline:none" placeholder="Your name">
          </div>
          <div style="margin-bottom:1rem">
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.35rem;color:var(--text)">Email</label>
            <input type="email" id="email" required style="width:100%;padding:.55rem .75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--bg);color:var(--text);font-size:.9rem;outline:none" placeholder="your@email.com">
          </div>
          <div style="margin-bottom:1rem">
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.35rem;color:var(--text)">Subject</label>
            <select id="subject" style="width:100%;padding:.55rem .75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--bg);color:var(--text);font-size:.9rem;outline:none">
              <option>Bug Report</option>
              <option>Feature Request</option>
              <option>General Feedback</option>
              <option>Other</option>
            </select>
          </div>
          <div style="margin-bottom:1.25rem">
            <label style="display:block;font-size:.85rem;font-weight:600;margin-bottom:.35rem;color:var(--text)">Message</label>
            <textarea id="message" required rows="5" style="width:100%;padding:.55rem .75rem;border:1px solid var(--border);border-radius:var(--radius);background:var(--bg);color:var(--text);font-size:.9rem;outline:none;resize:vertical;font-family:inherit" placeholder="Describe your issue or suggestion..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="padding:.6rem 1.5rem">📨 Send Message</button>
        </form>
        <div id="formStatus" class="status" style="margin-top:.75rem"></div>
      </div>
    </div>

    <div class="panel" style="margin-top:1rem">
      <div style="padding:1.25rem">
        <h2 style="font-size:1.05rem;margin-bottom:.65rem">Other Ways to Reach Us</h2>
        <p style="font-size:.9rem;color:var(--muted);margin-bottom:.35rem">📧 Email: <a href="mailto:support@jsonsuit.com">support@jsonsuit.com</a></p>
        <p style="font-size:.9rem;color:var(--muted);margin-bottom:.35rem">🐙 GitHub: <a href="https://github.com/faisalusf/json-suite" target="_blank" rel="noopener">json-suite</a></p>
        <p style="font-size:.9rem;color:var(--muted)">🐦 Twitter: <a href="https://x.com/jsonsuite" target="_blank" rel="noopener">@jsonsuite</a></p>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script defer src="assets/js/layout.js?v=30"></script>
  <script>
    async function handleSubmit(e) {
      e.preventDefault();
      const status = document.getElementById('formStatus');
      const form = document.getElementById('contactForm');
      const btn = form.querySelector('button[type="submit"]');
      btn.disabled = true;
      btn.textContent = 'Sending...';
      try {
        const res = await fetch('https://formspree.io/f/xojyllrp', {
          method: 'POST',
          headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
          body: JSON.stringify({
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            subject: document.getElementById('subject').value,
            message: document.getElementById('message').value
          })
        });
        if (res.ok) {
          status.className = 'status ok';
          status.textContent = '✓ Thank you! Your message has been sent.';
          form.reset();
        } else {
          throw new Error();
        }
      } catch {
        status.className = 'status error';
        status.textContent = '✗ Something went wrong. Please try again or email us directly.';
      }
      btn.disabled = false;
      btn.textContent = '📨 Send Message';
      return false;
    }
  </script>
</body>
</html>
