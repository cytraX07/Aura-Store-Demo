#!/usr/bin/env node
/* Copies the shared front-end assets (CSS/JS/images) from /docs into the
   PHP application so both versions stay visually identical.
   Run after editing docs/assets:  node tools/sync-assets.js            */
'use strict';
const fs = require('fs');
const path = require('path');

const from = path.join(__dirname, '..', 'docs', 'assets');
const to   = path.join(__dirname, '..', 'php-app', 'assets');

fs.mkdirSync(to, { recursive: true });

function copyDir(src, dest) {
  fs.mkdirSync(dest, { recursive: true });
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    const s = path.join(src, entry.name);
    const d = path.join(dest, entry.name);
    if (entry.isDirectory()) copyDir(s, d);
    else fs.copyFileSync(s, d);
  }
}

['css', 'js', 'img'].forEach((dir) => copyDir(path.join(from, dir), path.join(to, dir)));

// never copy the admin/uploads/downloads folders away
console.log('Assets synced from docs/assets → php-app/assets');
