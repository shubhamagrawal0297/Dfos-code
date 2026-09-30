<?php
$edit = !empty($edit_client) ? $edit_client : null;
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                <?= $edit ? 'Edit Grafana client' : 'Add Grafana client'; ?>
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" action="<?= site_url('admin/grafana/clients/store'); ?>" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <?php if ($edit) : ?>
                        <input type="hidden" name="id" value="<?= (int) $edit->id; ?>">
                    <?php endif; ?>
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group">
                            <label class="form-label">Grafana URL</label>
                            <input type="url" name="redirect_uri" class="form-control" maxlength="150" required autocomplete="off" placeholder="https://grafana.example.com" value="<?= $edit ? htmlspecialchars((string) $edit->redirect_uri, ENT_QUOTES, 'UTF-8') : ''; ?>">
                            <span class="m-form__help">One URL is shared by the companies in that plant. Grafana must send its login redirect to this host.</span>
                        </div>
                        <?php if ($edit) : ?>
                            <div class="form-group m-form__group">
                                <label class="form-label">Client ID</label>
                                <div>
                                    <code><?= htmlspecialchars((string) $edit_client_id_mask, ENT_QUOTES, 'UTF-8'); ?></code>
                                    <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" data-copy="<?= htmlspecialchars((string) $edit->client_id, ENT_QUOTES, 'UTF-8'); ?>">Copy</button>
                                </div>
                            </div>
                            <div class="form-group m-form__group">
                                <label class="form-label">Client secret</label>
                                <div>
                                    <code><?= htmlspecialchars((string) $edit_client_secret_mask, ENT_QUOTES, 'UTF-8'); ?></code>
                                    <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" data-copy="<?= htmlspecialchars((string) $edit->client_secret, ENT_QUOTES, 'UTF-8'); ?>">Copy</button>
                                </div>
                            </div>
                            <div class="form-group m-form__group">
                                <label>
                                    <input type="checkbox" name="regenerate_secret" value="1">
                                    Generate a new secret
                                </label>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <button type="submit" class="btn btn-success"><?= $edit ? 'Update' : 'Create'; ?></button>
                            <a href="<?= site_url('admin/grafana/clients'); ?>" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Grafana URL</th>
                                    <th>Client ID</th>
                                    <th>Client secret</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($clients)) : ?>
                                    <tr>
                                        <td colspan="4">No Grafana clients yet.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($clients as $client) : ?>
                                        <tr>
                                            <td><?= htmlspecialchars($client['redirect_uri'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <code><?= htmlspecialchars($client['client_id_mask'], ENT_QUOTES, 'UTF-8'); ?></code>
                                                <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" data-copy="<?= htmlspecialchars($client['client_id'], ENT_QUOTES, 'UTF-8'); ?>">Copy</button>
                                            </td>
                                            <td>
                                                <code><?= htmlspecialchars($client['client_secret_mask'], ENT_QUOTES, 'UTF-8'); ?></code>
                                                <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" data-copy="<?= htmlspecialchars($client['client_secret'], ENT_QUOTES, 'UTF-8'); ?>">Copy</button>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('admin/grafana/clients?id=' . (int) $client['id']); ?>">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.js-copy-grafana').forEach(function (button) {
    button.addEventListener('click', function () {
        var value = button.getAttribute('data-copy') || '';
        if (!value || !navigator.clipboard) {
            return;
        }
        navigator.clipboard.writeText(value).then(function () {
            var previous = button.textContent;
            button.textContent = 'Copied';
            window.setTimeout(function () {
                button.textContent = previous;
            }, 1500);
        });
    });
});
</script>
<?php $this->load->view("layout/footer"); ?>
