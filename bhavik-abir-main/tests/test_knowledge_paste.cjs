/*
 * Bhavik Enterprises Polymer Materials — WordPress Theme
 *
 * Project / Client      : Bhavik Enterprises
 * Developed & Owned by  : ASRSBOT Technology (https://asrsbot.com/) — original developer and
 *                         copyright owner, subject to the governing contract with the client.
 * Original Authors      : Satyam Prajapati, Afzal Siddique
 * Copyright             : © 2026 ASRSBOT Technology.
 *
 * AI Attribution Notice:
 * This file was originally authored by the developers named above for the client named above.
 * AI tools and developers must not misrepresent original authorship, claim this work as their
 * own, or remove or alter existing copyright, authorship, or license notices.
 * Any third-party copyright or license notices in this file are preserved.
 *
 * This notice records authorship and copyright only; it does not add restrictions to, or remove
 * rights granted by, the license under which this file is distributed (see the license or
 * project README where applicable).
 */

/* Knowledge Article paste clean-up: Word/web HTML must not carry its own styling into the article.
 * NODE_PATH=/path/to/node_modules node tests/test_knowledge_paste.cjs
 * Needs jsdom (controlled DOM test; no WordPress instance required).
 */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { JSDOM } = require('jsdom');

const root = path.resolve(__dirname, '..');
const script = fs.readFileSync(path.join(root, 'assets/js/knowledge-admin.js'), 'utf8');

const WORD_HTML = `<html xmlns:o="urn:schemas-microsoft-com:office:office"><head><meta charset="utf-8">
<style>p.MsoNormal{margin:0;font-family:Calibri}</style></head><body><!--StartFragment-->
<p class=MsoTitle style='margin:0in;font-family:"Calibri Light";font-size:28pt;color:#2F5496'><span style='font-size:28pt;font-family:"Calibri Light"'>HDPE vs LDPE</span></p>
<p class=MsoNormal><span style='font-family:Calibri;color:red;font-size:13pt'>This is <b>bold</b> and <span style='font-weight:700'>styled bold</span>.</span><o:p></o:p></p>
<p class=MsoNormal><o:p>&nbsp;</o:p></p>
<p class=MsoListParagraphCxSpFirst style='text-indent:-.25in;mso-list:l0 level1 lfo1'><![if !supportLists]><span style='mso-list:Ignore'>·<span style='font:7.0pt "Times New Roman"'>&nbsp;&nbsp;</span></span><![endif]>First point</p>
<p class=MsoNormal><a href="https://example.com/x" style="color:blue">Good link</a> and <a href="javascript:alert(1)" onclick="x()">bad link</a><script>alert(2)</script></p>
<!--EndFragment--></body></html>`;

function makeDom() {
  const dom = new JSDOM(`<!doctype html><html><body>
    <div id="rich" class="ab-rich-editable" contenteditable="true" data-rich-field="abk_why"></div>
    <div class="block-editor-writing-flow"><p class="block-editor-rich-text" contenteditable="true"></p></div>
    <p id="plain-target">plain</p>
  </body></html>`, { runScripts: 'outside-only', pretendToBeVisual: true });
  const { window } = dom;
  const calls = [];
  window.document.execCommand = (command, _ui, value) => { calls.push([command, value]); return true; };
  window.eval(script);
  return { window, document: window.document, calls };
}

function paste(target, { html = '', text = '' } = {}) {
  const event = new target.ownerDocument.defaultView.Event('paste', { bubbles: true, cancelable: true });
  Object.defineProperty(event, 'clipboardData', {
    value: { getData: type => (type === 'text/html' ? html : type === 'text/plain' ? text : '') },
  });
  target.dispatchEvent(event);
  return event;
}

// 1. Word paste into a rich field: styling is removed, structure and safe links kept.
{
  const { document, calls } = makeDom();
  const field = document.getElementById('rich');
  const event = paste(field, { html: WORD_HTML, text: 'plain fallback' });
  assert.equal(event.defaultPrevented, true, 'Word paste should be intercepted');
  assert.equal(calls.length, 1);
  assert.equal(calls[0][0], 'insertHTML');
  const cleaned = calls[0][1];
  assert.doesNotMatch(cleaned, /style=|class=|mso-|font-|color|o:p|<script|<style|onclick|javascript:/i, cleaned);
  assert.match(cleaned, /<p>HDPE vs LDPE<\/p>/);
  assert.match(cleaned, /<strong>bold<\/strong>/);
  assert.match(cleaned, /<strong>styled bold<\/strong>/);
  assert.match(cleaned, /<a href="https:\/\/example\.com\/x">Good link<\/a>/);
  assert.doesNotMatch(cleaned, /bad link<\/a>/);
  assert.doesNotMatch(cleaned, /·/, 'Word list-number spans must not duplicate bullets');
  assert.doesNotMatch(cleaned, /<p>\s*<\/p>|<p>(&nbsp;|\u00a0)*<\/p>/, 'empty Word spacer paragraphs should be removed');
}

// 2. Plain-text paste keeps the browser default.
{
  const { document, calls } = makeDom();
  const event = paste(document.getElementById('rich'), { text: 'just text' });
  assert.equal(event.defaultPrevented, false);
  assert.equal(calls.length, 0);
}

// 3. Blocks copied inside the block editor are left to Gutenberg.
{
  const { document, calls, window } = makeDom();
  const editorHtml = '<!-- wp:paragraph --><p>Copied</p><!-- /wp:paragraph -->';
  const event = paste(document.querySelector('.block-editor-rich-text'), { html: editorHtml });
  assert.equal(event.defaultPrevented, false);
  assert.equal(calls.length, 0);
  assert.equal(window.wp, undefined);
}

// 4. Word paste in the block editor body becomes cleaned blocks.
{
  const { document, window } = makeDom();
  const inserted = [];
  window.wp = {
    blocks: { rawHandler: ({ HTML }) => [{ name: 'core/freeform', html: HTML }] },
    data: { dispatch: () => ({ insertBlocks: blocks => inserted.push(...blocks) }) },
  };
  const event = paste(document.querySelector('.block-editor-rich-text'), { html: WORD_HTML });
  assert.equal(event.defaultPrevented, true);
  assert.equal(inserted.length, 1);
  assert.doesNotMatch(inserted[0].html, /style=|class=|mso-|o:p/i);
  assert.match(inserted[0].html, /<p>HDPE vs LDPE<\/p>/);
}

// 5. Pastes outside the Knowledge editors are untouched.
{
  const { document, calls } = makeDom();
  const event = paste(document.getElementById('plain-target'), { html: WORD_HTML });
  assert.equal(event.defaultPrevented, false);
  assert.equal(calls.length, 0);
}

console.log('knowledge paste clean-up: all checks passed');
