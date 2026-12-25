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

(() => {
  const labels = {
    question: 'Question', answer: 'Answer', material: 'Material / option',
    best_for: 'Typical fit', consideration: 'Key consideration',
    detail: 'When to consider it', label: 'Link label', url: 'Full URL or site path'
  };
  const richKeys = new Set(['answer', 'detail']);

  function fieldValue(field) {
    return field.isContentEditable ? field.innerHTML : field.value;
  }
  function syncRepeater(group) {
    const output = group.querySelector('.ab-repeater-json');
    const rows = [...group.querySelectorAll('[data-row]')].map(row => {
      const item = {};
      row.querySelectorAll('[data-field]').forEach(field => { item[field.dataset.field] = fieldValue(field); });
      return item;
    }).filter(row => Object.values(row).some(value => String(value).trim() !== ''));
    if (output) output.value = JSON.stringify(rows);
  }
  function richTools() {
    const toolbar = document.createElement('div');
    toolbar.className = 'ab-rich-toolbar';
    toolbar.setAttribute('role', 'toolbar');
    toolbar.setAttribute('aria-label', 'Text formatting');
    [
      ['bold', 'B', 'Bold'], ['italic', 'I', 'Italic'],
      ['insertUnorderedList', '• List', 'Bulleted list'], ['link', '↗ Link', 'Insert link']
    ].forEach(([command, text, label]) => {
      const button = document.createElement('button');
      button.type = 'button'; button.className = 'button';
      button.dataset.richCommand = command; button.setAttribute('aria-label', label);
      button.textContent = text; toolbar.append(button);
    });
    return toolbar;
  }
  function makeRichRepeaterField(key, caption, value = '') {
    const wrapper = document.createElement('div');
    wrapper.className = 'ab-repeater-rich';
    const title = document.createElement('span');
    title.className = 'ab-admin-field-title'; title.textContent = caption;
    const editor = document.createElement('div');
    editor.className = 'ab-rich-editable'; editor.contentEditable = 'true';
    editor.dataset.field = key; editor.setAttribute('role', 'textbox'); editor.setAttribute('aria-multiline', 'true');
    editor.innerHTML = value;
    wrapper.append(title, richTools(), editor);
    return wrapper;
  }
  function makeRepeaterRow(fields) {
    const row = document.createElement('div');
    row.className = 'ab-repeater-row'; row.dataset.row = '';
    fields.forEach(key => {
      const caption = labels[key] || key;
      if (richKeys.has(key)) {
        row.append(makeRichRepeaterField(key, caption));
      } else {
        const label = document.createElement('label');
        label.append(document.createTextNode(caption));
        const input = document.createElement('textarea');
        input.dataset.field = key; input.rows = 2;
        label.append(input); row.append(label);
      }
    });
    const remove = document.createElement('button');
    remove.type = 'button'; remove.className = 'button-link-delete';
    remove.dataset.remove = ''; remove.textContent = 'Remove row'; row.append(remove);
    return row;
  }

  document.querySelectorAll('[data-repeater]').forEach(group => {
    let fields = [];
    try { fields = JSON.parse(group.dataset.fields || '[]'); } catch (_) { fields = []; }
    const rows = group.querySelector('[data-rows]');
    group.addEventListener('click', event => {
      if (event.target.closest('[data-add]')) {
        rows.append(makeRepeaterRow(fields)); syncRepeater(group);
      }
      const remove = event.target.closest('[data-remove]');
      if (remove) { remove.closest('[data-row]').remove(); syncRepeater(group); }
    });
    group.addEventListener('input', () => syncRepeater(group));
    syncRepeater(group);
  });

  // Section notes are opt-in: open an editor only when the author chooses to add/edit one.
  document.querySelectorAll('[data-section-note]').forEach(wrapper => {
    const toggle = wrapper.querySelector('[data-section-note-toggle]');
    const editor = wrapper.querySelector('.ab-admin-section-note-editor');
    if (!toggle || !editor) return;

    const setOpen = open => {
      wrapper.classList.toggle('is-enabled', open);
      editor.hidden = !open;
      toggle.setAttribute('aria-expanded', String(open));
      toggle.textContent = open ? 'Hide note editor' : '+ Add optional note / disclaimer';
    };

    setOpen(wrapper.classList.contains('is-enabled'));
    toggle.addEventListener('click', () => {
      setOpen(!wrapper.classList.contains('is-enabled'));
    });
  });

  function syncRichFields() {
    document.querySelectorAll('.ab-admin-rich-field').forEach(wrapper => {
      const editor = wrapper.querySelector('[data-rich-field]');
      const output = wrapper.querySelector('[data-rich-output]');
      if (editor && output) output.value = editor.innerHTML;
    });
  }
  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character]));
  }
  document.addEventListener('mousedown', event => {
    if (event.target.closest('[data-rich-command]')) event.preventDefault();
  });
  document.addEventListener('click', event => {
    const button = event.target.closest('[data-rich-command]');
    if (!button) return;
    const wrapper = button.closest('.ab-admin-rich-field, .ab-repeater-rich');
    const editor = wrapper && wrapper.querySelector('[contenteditable="true"]');
    if (!editor) return;
    editor.focus();
    const command = button.dataset.richCommand;
    if (command === 'link') {
      const url = window.prompt('Enter the link URL (site path or full URL):');
      if (!url) return;
      const selection = window.getSelection();
      const selectedText = selection && selection.toString();
      if (selectedText && editor.contains(selection.anchorNode)) {
        document.execCommand('createLink', false, url.trim());
      } else {
        const linkText = window.prompt('Text to display for this link:');
        if (linkText) document.execCommand('insertHTML', false, `<a href="${escapeHtml(url.trim())}">${escapeHtml(linkText)}</a>`);
      }
    } else {
      document.execCommand(command, false, null);
    }
    editor.dispatchEvent(new Event('input', { bubbles: true }));
    syncRichFields();
  });
  document.addEventListener('input', event => {
    if (event.target.closest('.ab-admin-rich-field')) syncRichFields();
  });

  document.querySelectorAll('.ab-rich-editable').forEach(editor => {
    editor.addEventListener('input', () => {
      const repeater = editor.closest('[data-repeater]');
      if (repeater) syncRepeater(repeater);
      syncRichFields();
    });
  });
  document.querySelectorAll('.ab-admin-rich-field').forEach(wrapper => {
    const editor = wrapper.querySelector('[data-rich-field]');
    if (editor) editor.addEventListener('input', syncRichFields);
  });
  syncRichFields();
  const postForm = document.getElementById('post');
  if (postForm) postForm.addEventListener('submit', () => {
    document.querySelectorAll('[data-repeater]').forEach(syncRepeater);
    syncRichFields();
  }, true);

  /* ---- Paste clean-up -------------------------------------------------------
   * Text copied from Word (or a web page) carries its own fonts, sizes, colours,
   * spacing and Office markup. Pasting that as-is overrides the Knowledge article
   * styling. Pasted HTML is reduced to the plain structure the theme styles:
   * paragraphs, headings, bold/italic, lists, tables and safe links. Content that
   * is already saved is not changed.
   */
  const PASTE_KEEP = new Set(['P', 'BR', 'STRONG', 'EM', 'UL', 'OL', 'LI', 'H2', 'H3', 'H4', 'BLOCKQUOTE', 'TABLE', 'THEAD', 'TBODY', 'TFOOT', 'TR', 'TH', 'TD', 'A']);
  const PASTE_RENAME = { B: 'STRONG', I: 'EM', H1: 'H2', H5: 'H4', H6: 'H4' };
  const PASTE_DROP = new Set(['STYLE', 'SCRIPT', 'META', 'LINK', 'TITLE', 'HEAD', 'XML', 'O:P', 'IMG', 'VIDEO', 'AUDIO', 'IFRAME', 'OBJECT', 'EMBED', 'SVG', 'NOSCRIPT', 'TEMPLATE', 'BUTTON', 'INPUT', 'SELECT', 'TEXTAREA']);
  const PASTE_EMPTY_CHECK = new Set(['P', 'H2', 'H3', 'H4', 'LI']);

  function isSafePasteHref(href) {
    return /^(https?:\/\/|mailto:|tel:|\/(?!\/)|#)/i.test(href);
  }

  function cleanPastedHtml(html) {
    const doc = new DOMParser().parseFromString(String(html), 'text/html');
    const isBlank = text => text.replace(/[\s\u00a0\u200b]+/g, '') === '';
    const wrapWith = (tag, nodes) => {
      const el = doc.createElement(tag);
      nodes.forEach(node => el.appendChild(node));
      return [el];
    };
    const convert = node => {
      if (node.nodeType === 3) return [doc.createTextNode(node.nodeValue)];
      if (node.nodeType !== 1) return [];
      const tag = node.tagName;
      const style = node.getAttribute('style') || '';
      if (PASTE_DROP.has(tag) || /mso-list\s*:\s*ignore|display\s*:\s*none/i.test(style)) return [];

      const name = PASTE_RENAME[tag] || tag;
      let kids = [];
      node.childNodes.forEach(child => { kids = kids.concat(convert(child)); });

      if (!PASTE_KEEP.has(name)) {
        // Unwrap span/font/div/etc. but keep bold and italic that the source applied through styles.
        let result = kids;
        if (result.length && /font-weight\s*:\s*(bold|[6-9]00)/i.test(style)) result = wrapWith('STRONG', result);
        if (result.length && /font-style\s*:\s*italic/i.test(style)) result = wrapWith('EM', result);
        return result;
      }
      if (name === 'A') {
        const href = (node.getAttribute('href') || '').trim();
        if (!kids.length || !isSafePasteHref(href)) return kids;
        const link = doc.createElement('a');
        link.setAttribute('href', href);
        kids.forEach(kid => link.appendChild(kid));
        return [link];
      }

      const el = doc.createElement(name);
      kids.forEach(kid => el.appendChild(kid));
      // Word uses empty paragraphs as spacers; the theme already spaces paragraphs.
      if (PASTE_EMPTY_CHECK.has(name) && isBlank(el.textContent) && !el.querySelector('img')) return [];
      return [el];
    };

    const out = doc.createElement('div');
    let nodes = [];
    doc.body.childNodes.forEach(child => { nodes = nodes.concat(convert(child)); });
    nodes.forEach(node => {
      if (node.nodeType === 3 && isBlank(node.nodeValue)) return;
      out.appendChild(node);
    });
    return out.innerHTML;
  }

  function insertAsBlocks(html) {
    const wpRef = window.wp;
    if (!wpRef || !wpRef.blocks || !wpRef.data || !html.trim()) return false;
    const blockEditor = wpRef.data.dispatch('core/block-editor');
    if (!blockEditor || typeof blockEditor.insertBlocks !== 'function') return false;
    const blocks = wpRef.blocks.rawHandler({ HTML: html });
    if (!blocks || !blocks.length) return false;
    blockEditor.insertBlocks(blocks);
    return true;
  }

  function onKnowledgePaste(event) {
    const target = event.target;
    if (!target || typeof target.closest !== 'function') return;
    const richField = target.closest('.ab-rich-editable');
    const blockCanvas = target.closest('.block-editor-writing-flow, .block-editor-block-list__layout');
    if (!richField && !blockCanvas) return;

    const data = event.clipboardData;
    if (!data) return;
    const html = data.getData('text/html');
    // Plain-text pastes, and blocks copied inside the editor (they carry <!-- wp: markers), keep the default behaviour.
    if (!html || /<!--\s*\/?wp:/i.test(html)) return;

    const plain = data.getData('text/plain');
    const clean = cleanPastedHtml(html);
    const doc = target.ownerDocument;
    event.preventDefault();
    event.stopImmediatePropagation();

    if (blockCanvas) {
      if (insertAsBlocks(clean)) return;
    } else if (clean.trim()) {
      doc.execCommand('insertHTML', false, clean);
      return;
    }
    if (plain) doc.execCommand('insertText', false, plain);
  }

  document.addEventListener('paste', onKnowledgePaste, true);

  // The block editor canvas can sit in an iframe on some WordPress versions; bind to it too.
  const boundCanvasDocs = new WeakSet();
  function bindCanvasFrame() {
    const frame = document.querySelector('iframe[name="editor-canvas"]');
    if (!frame) return;
    try {
      const frameDoc = frame.contentDocument;
      if (!frameDoc || boundCanvasDocs.has(frameDoc)) return;
      boundCanvasDocs.add(frameDoc);
      frameDoc.addEventListener('paste', onKnowledgePaste, true);
    } catch (_) { /* cross-origin or not ready yet */ }
  }
  document.addEventListener('pointerdown', bindCanvasFrame, true);
  document.addEventListener('focusin', bindCanvasFrame, true);
})();