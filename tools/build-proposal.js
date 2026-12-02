#!/usr/bin/env node
/* ==========================================================================
   Proposal builder — converts proposal/*.md into a print-ready HTML file
   (also used to generate the Google Doc via Drive import).
   Run: node tools/build-proposal.js
   ========================================================================== */
'use strict';

const fs = require('fs');
const path = require('path');

const SRC = path.join(__dirname, '..', 'proposal', 'PMSHRI-School-Website-Proposal.md');
const OUT = path.join(__dirname, '..', 'proposal', 'PMSHRI-School-Website-Proposal.html');

const md = fs.readFileSync(SRC, 'utf8');
const lines = md.split('\n');

/* ---------- inline formatting ---------- */
function inline(text) {
  let out = text
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;');

  // links [label](url)
  out = out.replace(/\[([^\]]+)\]\((https?:\/\/[^)]+)\)/g,
    '<a href="$2">$1</a>');

  // bare URLs
  out = out.replace(/(^|[\s(])(https?:\/\/[^\s<)]+)/g,
    '$1<a href="$2">$2</a>');

  // bold then italic
  out = out.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
  out = out.replace(/(^|[^*])\*([^*\n]+)\*/g, '$1<em>$2</em>');

  // inline code
  out = out.replace(/`([^`]+)`/g, '<code>$1</code>');

  return out;
}

/* ---------- table builder ---------- */
function buildTable(rows) {
  const cells = rows.map((r) => r.replace(/^\||\|$/g, '').split('|').map((c) => c.trim()));
  const head = cells[0];
  const body = cells.slice(2); // rows[1] is the --- separator
  const isWide = head.length >= 5;

  let html = `<div class="table-wrap${isWide ? ' wide' : ''}"><table><thead><tr>`;
  head.forEach((c) => { html += `<th>${inline(c)}</th>`; });
  html += '</tr></thead><tbody>';
  body.forEach((row) => {
    html += '<tr>';
    row.forEach((c) => { html += `<td>${inline(c)}</td>`; });
    html += '</tr>';
  });
  html += '</tbody></table></div>';
  return html;
}

/* ---------- block parser ---------- */
const out = [];
let i = 0;
let titleDone = false;

while (i < lines.length) {
  const line = lines[i];

  /* blank */
  if (!line.trim()) { i++; continue; }

  /* horizontal rule — page break at the end of a section */
  if (/^---+$/.test(line.trim())) {
    out.push('<hr>');
    i++;
    continue;
  }

  /* headings */
  const h = line.match(/^(#{1,4})\s+(.*)$/);
  if (h) {
    const level = h[1].length;
    const text = h[2];
    if (level === 1 && !titleDone) {
      out.push(`<h1>${inline(text)}</h1>`);
      titleDone = true;
    } else if (level === 1) {
      out.push(`<h1 class="section-title">${inline(text)}</h1>`);
    } else if (level === 2) {
      out.push(`<h2>${inline(text)}</h2>`);
    } else if (level === 3) {
      out.push(`<h3>${inline(text)}</h3>`);
    } else {
      out.push(`<h4>${inline(text)}</h4>`);
    }
    i++;
    continue;
  }

  /* table */
  if (/^\|/.test(line.trim())) {
    const rows = [];
    while (i < lines.length && /^\|/.test(lines[i].trim())) {
      rows.push(lines[i].trim());
      i++;
    }
    out.push(buildTable(rows));
    continue;
  }

  /* unordered list */
  if (/^[-*]\s+/.test(line)) {
    const items = [];
    while (i < lines.length && /^[-*]\s+/.test(lines[i])) {
      items.push(lines[i].replace(/^[-*]\s+/, ''));
      i++;
    }
    out.push('<ul>' + items.map((t) => `<li>${inline(t)}</li>`).join('') + '</ul>');
    continue;
  }

  /* ordered list */
  if (/^\d+\.\s+/.test(line)) {
    const items = [];
    while (i < lines.length && /^\d+\.\s+/.test(lines[i])) {
      items.push(lines[i].replace(/^\d+\.\s+/, ''));
      i++;
    }
    out.push('<ol>' + items.map((t) => `<li>${inline(t)}</li>`).join('') + '</ol>');
    continue;
  }

  /* blockquote */
  if (/^>\s?/.test(line)) {
    const items = [];
    while (i < lines.length && /^>\s?/.test(lines[i])) {
      items.push(lines[i].replace(/^>\s?/, ''));
      i++;
    }
    out.push('<blockquote>' + items.map(inline).join('<br>') + '</blockquote>');
    continue;
  }


  /* images (one or more consecutive) */
  const imgRe = /^!\[([^\]]*)\]\(([^)]+)\)$/;
  if (imgRe.test(line.trim())) {
    const figs = [];
    while (i < lines.length && imgRe.test(lines[i].trim())) {
      const m = lines[i].trim().match(imgRe);
      figs.push({ alt: m[1], src: m[2] });
      i++;
    }
    const width = figs.length === 1 ? 150 : 200;
    const htmlFigs = figs.map((f) =>
      `<figure><img src="${f.src}" alt="${f.alt}" width="${width}"><figcaption>${inline(f.alt)}</figcaption></figure>`
    ).join('');
    out.push(`<div class="shots${figs.length === 1 ? ' shots--single' : ''}">${htmlFigs}</div>`);
    continue;
  }

  /* paragraph (consecutive non-blank lines) */
  const para = [];
  while (i < lines.length && lines[i].trim() && !/^(#{1,4}\s|\||[-*]\s|\d+\.\s|>|---+$|!\[)/.test(lines[i].trim())) {
    para.push(lines[i].trim());
    i++;
  }
  out.push('<p>' + inline(para.join(' ')) + '</p>');
}

/* ---------- meta styling: the cover block ---------- */
let body = out.join('\n');

// Turn the "Prepared for … Validity" block into a cover card
body = body.replace(
  /<p><strong>Prepared for:<\/strong>/,
  '<div class="cover"><p class="cover-kicker">Project proposal · Web development</p><p><strong>Prepared for:</strong>'
);
body = body.replace(
  /(<p><strong>Validity:<\/strong>[^<]*<\/p>)/,
  '$1</div>'
);

const html = `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Website Development Proposal — PM SHRI GIC Guptakashi</title>
<style>
  :root {
    --navy: #0b2f66;
    --navy-900: #061c3d;
    --saffron: #c87512;
    --green: #0f7b3e;
    --ink: #1a2434;
    --body: #33415a;
    --muted: #667389;
    --line: #dfe6f0;
    --soft: #f5f8fd;
  }
  @page { size: A4; margin: 18mm 16mm; }
  * { box-sizing: border-box; }
  body {
    font-family: "Georgia", "Times New Roman", serif;
    color: var(--body);
    font-size: 10.8pt;
    line-height: 1.62;
    max-width: 190mm;
    margin: 0 auto;
    padding: 18mm 16mm;
    background: #fff;
  }
  h1 {
    font-family: "Helvetica Neue", Arial, sans-serif;
    font-size: 22pt;
    line-height: 1.2;
    color: var(--navy-900);
    margin: 0 0 4pt;
    letter-spacing: -0.4pt;
  }
  h2 {
    font-family: "Helvetica Neue", Arial, sans-serif;
    font-size: 15pt;
    color: var(--navy);
    margin: 26pt 0 8pt;
    padding-bottom: 5pt;
    border-bottom: 2.5pt solid var(--saffron);
    letter-spacing: -0.2pt;
    page-break-after: avoid;
  }
  h1 + h2 { margin-top: 2pt; font-size: 14pt; border-bottom: 0; color: var(--muted); font-weight: 600; }
  h3 {
    font-family: "Helvetica Neue", Arial, sans-serif;
    font-size: 11.6pt;
    color: var(--navy-900);
    margin: 18pt 0 6pt;
    page-break-after: avoid;
  }
  h4 { font-family: Arial, sans-serif; font-size: 10.6pt; color: var(--navy); margin: 14pt 0 4pt; }
  p { margin: 0 0 8pt; }
  strong { color: var(--ink); }
  em { color: var(--muted); }
  a { color: var(--navy); text-decoration: none; border-bottom: 0.5pt solid #9db6dc; }
  hr { border: 0; border-top: 1pt solid var(--line); margin: 16pt 0; }
  ul, ol { margin: 0 0 10pt; padding-left: 16pt; }
  li { margin-bottom: 3.5pt; }
  code { font-family: "Courier New", monospace; font-size: 9.4pt; background: var(--soft); padding: 0 3pt; border-radius: 2pt; }

  .cover {
    background: linear-gradient(135deg, var(--navy-900), var(--navy));
    color: #e4edfb;
    border-radius: 8pt;
    padding: 16pt 18pt;
    margin: 12pt 0 20pt;
  }
  .cover p { margin: 0 0 4pt; font-family: "Helvetica Neue", Arial, sans-serif; font-size: 9.8pt; }
  .cover strong { color: #ffcf9b; }
  .cover-kicker {
    text-transform: uppercase;
    letter-spacing: 1.6pt;
    font-size: 8pt !important;
    color: #ffb765 !important;
    margin-bottom: 10pt !important;
  }
  .cover a { color: #ffd7a8; border-bottom: 0; }

  .table-wrap { margin: 8pt 0 14pt; page-break-inside: avoid; }
  table {
    width: 100%;
    border-collapse: collapse;
    font-family: "Helvetica Neue", Arial, sans-serif;
    font-size: 9pt;
    line-height: 1.4;
  }
  th, td {
    border: 0.6pt solid #ccd7e8;
    padding: 5pt 7pt;
    text-align: left;
    vertical-align: top;
  }
  th { background: #e9f0fb; color: var(--navy-900); font-size: 8.4pt; text-transform: uppercase; letter-spacing: 0.3pt; }
  tbody tr:nth-child(even) td { background: #fafcff; }

  blockquote {
    margin: 10pt 0;
    padding: 8pt 12pt;
    border-left: 3pt solid var(--saffron);
    background: #fffaf2;
    color: #5a4520;
  }

  .shots {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10pt;
    margin: 12pt 0 16pt;
    page-break-inside: avoid;
  }
  .shots--single { grid-template-columns: 150pt; }
  .shots figure { margin: 0; }
  .shots img {
    width: 100%;
    height: auto;
    border-radius: 5pt;
    border: 0.8pt solid #d3ddec;
    display: block;
  }
  .shots figcaption {
    font-family: "Helvetica Neue", Arial, sans-serif;
    font-size: 7.6pt;
    line-height: 1.35;
    color: var(--muted);
    margin-top: 3pt;
  }

  @media screen and (max-width: 700px) {
    .shots { grid-template-columns: 1fr; }
  }

  @media print {
    body { padding: 0; font-size: 10.4pt; }
    h2 { page-break-after: avoid; }
    .table-wrap { page-break-inside: avoid; }
    a { color: var(--navy); }
  }
  @media screen and (max-width: 700px) {
    body { padding: 20px; }
    table { font-size: 8pt; }
  }
</style>
</head>
<body>
${body}
</body>
</html>
`;

fs.writeFileSync(OUT, html);
console.log(`Proposal written: ${path.relative(process.cwd(), OUT)} (${(html.length / 1024).toFixed(1)} KB)`);
