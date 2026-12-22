/* JWT Decoder — wrapped in IIFE */
;(function() {
'use strict';

const SAMPLE_JWT = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiZW1haWwiOiJqb2huQGV4YW1wbGUuY29tIiwicm9sZSI6ImFkbWluIiwiaWF0IjoxNzE2MjM5MDIyLCJleHAiOjE3NDc3NzUwMjJ9.dummysignature';

function showToast(msg, type) {
  const existing = document.querySelector('.toast');
  if (existing) existing.remove();
  const toast = document.createElement('div');
  toast.className = 'toast ' + type;
  toast.setAttribute('role', 'alert');
  toast.textContent = msg;
  const region = document.getElementById('toastRegion');
  if (region) region.appendChild(toast);
  else document.body.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

function base64UrlDecode(str) {
  // Add padding
  let base64 = str.replace(/-/g, '+').replace(/_/g, '/');
  while (base64.length % 4) base64 += '=';
  return decodeURIComponent(atob(base64).split('').map(c =>
    '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2)
  ).join(''));
}

function formatTimestamp(ts) {
  if (!ts) return null;
  const d = new Date(ts * 1000);
  const now = new Date();
  const diff = d - now;
  const absDays = Math.abs(Math.floor(diff / 86400000));
  const status = diff > 0 ? `(in ${absDays} days)` : `(${absDays} days ago)`;
  return `${d.toLocaleString()} ${status}`;
}

function doDecode() {
  const token = document.getElementById('jwtInput').value.trim();
  if (!token) return showToast('\u2717 Please paste a JWT token', 'err');

  const parts = token.split('.');
  if (parts.length !== 3) return showToast('\u2717 Invalid JWT — must have 3 parts separated by dots', 'err');

  try {
    const header = JSON.parse(base64UrlDecode(parts[0]));
    const payload = JSON.parse(base64UrlDecode(parts[1]));

    document.getElementById('jwtHeader').textContent = JSON.stringify(header, null, 2);
    document.getElementById('jwtPayload').textContent = JSON.stringify(payload, null, 2);

    // Build info section
    let infoHtml = '<div style="font-size:.9rem">';
    infoHtml += `<p><strong>Algorithm:</strong> ${header.alg || 'N/A'}</p>`;
    infoHtml += `<p><strong>Type:</strong> ${header.typ || 'N/A'}</p>`;

    if (payload.sub) infoHtml += `<p><strong>Subject (sub):</strong> ${payload.sub}</p>`;
    if (payload.iss) infoHtml += `<p><strong>Issuer (iss):</strong> ${payload.iss}</p>`;
    if (payload.aud) infoHtml += `<p><strong>Audience (aud):</strong> ${payload.aud}</p>`;

    if (payload.iat) infoHtml += `<p><strong>Issued At (iat):</strong> ${formatTimestamp(payload.iat)}</p>`;
    if (payload.exp) {
      const isExpired = (payload.exp * 1000) < Date.now();
      infoHtml += `<p><strong>Expires (exp):</strong> <span style="color:${isExpired ? 'var(--danger)' : 'var(--success)'}">${formatTimestamp(payload.exp)} ${isExpired ? '⚠️ EXPIRED' : '✅ Valid'}</span></p>`;
    }
    if (payload.nbf) infoHtml += `<p><strong>Not Before (nbf):</strong> ${formatTimestamp(payload.nbf)}</p>`;

    infoHtml += '</div>';
    document.getElementById('jwtInfo').innerHTML = infoHtml;

    document.getElementById('jwtResult').style.display = 'block';
    showToast('\u2713 JWT decoded!', 'ok');
  } catch (e) {
    showToast('\u2717 Failed to decode: ' + e.message, 'err');
  }
}

function doClear() {
  document.getElementById('jwtInput').value = '';
  document.getElementById('jwtResult').style.display = 'none';
}

function loadSample() {
  document.getElementById('jwtInput').value = SAMPLE_JWT;
  showToast('\u2713 Sample JWT loaded — click Decode', 'ok');
}

window.doDecode = doDecode;
window.doClear = doClear;
window.loadSample = loadSample;

})();
