<link rel="stylesheet" href="<?= site_url('assets/css/dag-ai-panel.css'); ?>?v=20261003count">
<script>
window.DFOS_DAG_AI_URL = <?= json_encode(site_url('api/dag-ai/generate')); ?>;
window.DFOS_CSRF_COOKIE = <?= json_encode((string) $this->config->item('csrf_cookie_name')); ?>;
window.DFOS_CSRF_TOKEN_NAME = <?= json_encode((string) $this->config->item('csrf_token_name')); ?>;
</script>
<section class="dag-ai-panel">
  <div class="form-group">
    <label for="dag-ai-prompt" class="dag-ai-prompt-label">
      <img src="<?= site_url('assets/image_used/menu/new/ai-technology.svg'); ?>" alt="" class="dag-ai-prompt-icon" width="50" height="50">
      Describe the business use case
    </label>
    <textarea id="dag-ai-prompt" class="form-control m-input" rows="7" maxlength="1000" placeholder="Example: Fetch the submitted form with a query, then send an email or submit the next form using ManEx functions. Do not ask for for loops."><?= isset($dag_ai_prompt) ? htmlspecialchars((string) $dag_ai_prompt, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
    <p class="dag-char-count" id="dag-ai-prompt-count" aria-live="polite">0 / 1000</p>
  </div>
  <div class="dag-ai-actions">
    <button id="dag-ai-generate" type="button" class="btn btn-primary">Generate draft</button>
    <span id="dag-ai-status" role="status" aria-live="polite"></span>
  </div>
  <div id="dag-ai-review" hidden>
    <div class="dag-ai-review-head">
      <button
        id="dag-ai-info"
        type="button"
        class="dag-ai-info-btn"
        aria-haspopup="dialog"
        aria-expanded="false"
        aria-controls="dag-ai-info-dialog"
        title="Assumptions and warnings"
      >i</button>
    </div>
    <div id="dag-ai-blocks"></div>
    <div class="form-group">
      <button id="dag-ai-use-code" type="button" class="btn btn-success">Use in DAG editor</button>
    </div>
  </div>
  <div id="dag-ai-info-dialog" class="dag-ai-dialog" hidden>
    <div class="dag-ai-dialog-backdrop" data-dag-ai-close="1"></div>
    <div class="dag-ai-dialog-panel" role="dialog" aria-modal="true" aria-labelledby="dag-ai-info-title">
      <div class="dag-ai-dialog-head">
        <h4 id="dag-ai-info-title">Assumptions and warnings</h4>
        <button id="dag-ai-info-close" type="button" class="dag-ai-dialog-close" aria-label="Close">&times;</button>
      </div>
      <div id="dag-ai-notes"></div>
    </div>
  </div>
</section>
