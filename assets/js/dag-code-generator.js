(() => {
  'use strict';

  const GENERATE_URL = window.DFOS_DAG_AI_URL || '';
  const DAG_EDITOR_SETTER = (code) => {
    if (window.dagAceEditor && typeof window.dagAceEditor.setValue === 'function') {
      window.dagAceEditor.setValue(code, -1);
      const hidden = document.getElementById('code') || document.getElementById('botRunsEditCode');
      if (hidden) {
        hidden.value = code;
      }
      return true;
    }
    return false;
  };

  const csrfToken = () => {
    if (typeof window.getCsrfHash === 'function') {
      const fromHelper = String(window.getCsrfHash() || '').trim();
      if (fromHelper !== '') {
        return fromHelper;
      }
    }

    const cookieName = String(window.DFOS_CSRF_COOKIE || 'csrf_cookie_name');
    const escapedCookie = cookieName.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const cookieMatch = document.cookie.match(new RegExp('(?:^|;\\s*)' + escapedCookie + '=([^;]+)'));
    if (cookieMatch && cookieMatch[1]) {
      return decodeURIComponent(cookieMatch[1]);
    }

    const tokenName = String(window.DFOS_CSRF_TOKEN_NAME || 'csrf_token');
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
      || document.querySelector('input[name="_token"]')?.value
      || document.querySelector('input[name="' + tokenName + '"]')?.value
      || '';
  };

  const prompt = document.getElementById('dag-ai-prompt');
  const generate = document.getElementById('dag-ai-generate');
  const status = document.getElementById('dag-ai-status');
  const review = document.getElementById('dag-ai-review');
  const notes = document.getElementById('dag-ai-notes');
  const blocksEl = document.getElementById('dag-ai-blocks');
  const useCode = document.getElementById('dag-ai-use-code');
  const infoBtn = document.getElementById('dag-ai-info');
  const dialog = document.getElementById('dag-ai-info-dialog');
  const dialogClose = document.getElementById('dag-ai-info-close');

  if (!prompt || !generate || !status || !review || !blocksEl || !useCode) return;

  const onEscape = (event) => {
    if (event.key === 'Escape') {
      closeInfoDialog();
    }
  };

  const closeInfoDialog = () => {
    if (!dialog) return;
    dialog.hidden = true;
    if (infoBtn) {
      infoBtn.setAttribute('aria-expanded', 'false');
      infoBtn.focus();
    }
    document.removeEventListener('keydown', onEscape);
  };

  const openInfoDialog = () => {
    if (!dialog) return;
    dialog.hidden = false;
    if (infoBtn) {
      infoBtn.setAttribute('aria-expanded', 'true');
    }
    document.addEventListener('keydown', onEscape);
    if (dialogClose) {
      dialogClose.focus();
    }
  };

  const unescapeCode = (code) => {
    const text = String(code || '');
    if (text.indexOf('\\n') === -1 && text.indexOf('\\r') === -1 && text.indexOf('\\t') === -1) {
      return text;
    }
    return text
      .replace(/\\r\\n/g, '\n')
      .replace(/\\n/g, '\n')
      .replace(/\\r/g, '\n')
      .replace(/\\t/g, '\t');
  };

  const textareaRows = (code) => {
    const lines = String(code || '').split('\n').length;
    if (lines < 4) return 4;
    if (lines > 16) return 16;
    return lines + 1;
  };

  const BLOCK_CODE_MIN_HEIGHT = 128;

  const fitBlockTextarea = (area) => {
    if (area.getClientRects().length === 0) {
      return;
    }
    area.style.height = 'auto';
    const nextHeight = Math.max(area.scrollHeight, BLOCK_CODE_MIN_HEIGHT);
    area.style.height = nextHeight + 'px';
  };

  const fitBlockTextareas = () => {
    blocksEl.querySelectorAll('textarea.dag-ai-block-code').forEach(fitBlockTextarea);
  };

  const blockKind = (value) => (value === 'function' ? 'function' : 'variable');

  const blockTitle = (block, index) => {
    const title = String(block && block.title ? block.title : '').trim();
    if (title !== '') return title;
    const name = String(block && block.name ? block.name : '').trim();
    if (name !== '') return name;
    return blockKind(block && block.kind) === 'function'
      ? 'Function ' + (index + 1)
      : 'Variable ' + (index + 1);
  };

  const normalizeBlocks = (data) => {
    if (Array.isArray(data.blocks) && data.blocks.length > 0) {
      return data.blocks.map((block, index) => ({
        kind: blockKind(block && block.kind),
        title: blockTitle(block, index),
        code: unescapeCode(block && block.code ? block.code : ''),
      }));
    }
    if (data.code) {
      return [{ kind: 'variable', title: 'Generated code', code: unescapeCode(data.code) }];
    }
    return [];
  };

  const renderBlocks = (blocks) => {
    blocksEl.replaceChildren();
    blocksEl.classList.add('dag-ai-blocks-timeline');
    blocks.forEach((block, index) => {
      const wrap = document.createElement('div');
      wrap.className = 'dag-ai-block dag-ai-block--step-' + (index % 5);

      const rail = document.createElement('div');
      rail.className = 'dag-ai-block-rail';
      rail.setAttribute('aria-hidden', 'true');
      const dot = document.createElement('span');
      dot.className = 'dag-ai-block-dot';
      rail.append(dot);

      const card = document.createElement('div');
      card.className = 'dag-ai-block-card';

      const fieldId = 'dag-ai-block-' + index;
      const heading = document.createElement('label');
      heading.className = 'dag-ai-block-title';
      heading.setAttribute('for', fieldId);

      const kind = document.createElement('span');
      kind.className = 'dag-ai-block-kind dag-ai-block-kind-' + block.kind;
      kind.textContent = block.kind;

      const name = document.createElement('span');
      name.className = 'dag-ai-block-name';
      name.textContent = block.title;
      heading.append(kind, name);

      const area = document.createElement('textarea');
      area.id = fieldId;
      area.className = 'dag-ai-block-code form-control m-input';
      area.spellcheck = false;
      area.rows = textareaRows(block.code);
      area.value = block.code;
      area.addEventListener('input', () => fitBlockTextarea(area));

      card.append(heading, area);
      wrap.append(rail, card);
      blocksEl.append(wrap);
    });
  };

  const collectCode = () => {
    const areas = blocksEl.querySelectorAll('textarea.dag-ai-block-code');
    return Array.from(areas)
      .map((area) => area.value.trimEnd())
      .filter((code) => code !== '')
      .join('\n\n');
  };

  const fillBotDescriptionFromPrompt = () => {
    const description = document.getElementById('api_description');
    if (!description) {
      return;
    }
    description.value = String(prompt.value || '').trim().slice(0, 1000);
    description.dispatchEvent(new Event('input'));
  };

  const addNoteList = (title, values) => {
    const heading = document.createElement('strong');
    heading.textContent = title;
    const list = document.createElement('ul');
    values.forEach((value) => {
      const item = document.createElement('li');
      item.textContent = value;
      list.appendChild(item);
    });
    notes.append(heading, list);
  };

  const renderNotes = (assumptions = [], warnings = []) => {
    if (!notes) return;
    notes.replaceChildren();
    const hasAssumptions = assumptions.length > 0;
    const hasWarnings = warnings.length > 0;
    if (!hasAssumptions && !hasWarnings) {
      const empty = document.createElement('p');
      empty.className = 'dag-ai-notes-empty';
      empty.textContent = 'No assumptions or warnings were returned for this draft.';
      notes.append(empty);
    } else {
      if (hasAssumptions) addNoteList('Assumptions', assumptions);
      if (hasWarnings) addNoteList('Warnings', warnings);
    }
    if (infoBtn) {
      infoBtn.classList.toggle('has-notes', hasAssumptions || hasWarnings);
    }
  };

  if (infoBtn && dialog) {
    infoBtn.addEventListener('click', openInfoDialog);
    if (dialogClose) {
      dialogClose.addEventListener('click', closeInfoDialog);
    }
    dialog.addEventListener('click', (event) => {
      if (event.target && event.target.getAttribute('data-dag-ai-close') === '1') {
        closeInfoDialog();
      }
    });
  }

  generate.addEventListener('click', async () => {
    const text = prompt.value.trim();
    if (!text) {
      status.textContent = 'Enter a business use case.';
      return;
    }
    if (!GENERATE_URL) {
      status.textContent = 'Generation URL is not configured.';
      return;
    }

    generate.disabled = true;
    review.hidden = true;
    closeInfoDialog();
    status.textContent = 'Generating…';

    try {
      const headers = { 'Content-Type': 'application/json' };
      const csrf = csrfToken();
      if (csrf) {
        headers['X-CSRF-TOKEN'] = csrf;
      }

      const response = await fetch(GENERATE_URL, {
        method: 'POST',
        credentials: 'same-origin',
        headers,
        body: JSON.stringify({
          prompt: text,
          csrf_token: csrf
        }),
      });
      const data = await response.json();
      if (!response.ok) {
        const extra = Array.isArray(data.details) ? ' ' + data.details.join(' ') : '';
        throw new Error((data.error || 'Generation failed.') + extra);
      }

      const blocks = normalizeBlocks(data);
      if (blocks.length === 0) {
        throw new Error('Generation returned no functions or variables.');
      }

      renderNotes(data.assumptions || [], data.warnings || []);
      renderBlocks(blocks);
      review.hidden = false;
      window.requestAnimationFrame(fitBlockTextareas);
      status.textContent = '';
    } catch (error) {
      status.textContent = error instanceof Error ? error.message : 'Generation failed.';
    } finally {
      generate.disabled = false;
    }
  });

  useCode.addEventListener('click', () => {
    if (DAG_EDITOR_SETTER(collectCode()) === true) {
      fillBotDescriptionFromPrompt();
      status.textContent = '';
      return;
    }
    status.textContent = 'Could not find the DAG editor.';
  });
})();
