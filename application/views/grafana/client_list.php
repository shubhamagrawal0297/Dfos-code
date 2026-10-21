<?php
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <?php $this->load->view("layout/flash_messages"); ?>
            <?php if (!empty($can_create)) : ?>
                <div class="m-portlet m-portlet--tab">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text">Add Grafana client</h3>
                            </div>
                        </div>
                    </div>
                    <form class="m-form m-form--fit m-form--label-align-right js-grafana-client-form" action="<?= site_url('admin/grafana/clients/store'); ?>" method="post">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                        <div class="m-portlet__body">
                            <div class="form-group m-form__group">
                                <label class="form-label">Name</label>
                                <input type="text" name="client_name" class="form-control" maxlength="150" required autocomplete="off" placeholder="Grafana client name">
                                <span class="m-form__help">Only one Grafana client can be created. Use View to copy the client id and secret into Grafana.</span>
                            </div>
                        </div>
                        <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <button type="submit" class="btn btn-success">Create</button>
                                <a href="<?= site_url('admin/grafana/clients'); ?>" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="m-portlet m-portlet--mobile">
                <?php if (empty($can_create)) : ?>
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text">Grafana clients</h3>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="m-portlet__body">
                    <?php if (empty($can_create)) : ?>
                        <p class="m-form__help">Only one Grafana client can be created.</p>
                    <?php endif; ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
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
                                            <td><?= htmlspecialchars($client['client_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <code><?= htmlspecialchars($client['client_id_mask'], ENT_QUOTES, 'UTF-8'); ?></code>
                                                <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" data-copy="<?= htmlspecialchars($client['client_id'], ENT_QUOTES, 'UTF-8'); ?>">Copy</button>
                                            </td>
                                            <td>
                                                <code><?= htmlspecialchars($client['client_secret_mask'], ENT_QUOTES, 'UTF-8'); ?></code>
                                                <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" data-copy="<?= htmlspecialchars($client['client_secret'], ENT_QUOTES, 'UTF-8'); ?>">Copy</button>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-link p-0 js-view-grafana" data-toggle="modal" data-target="#grafanaClientModal" data-name="<?= htmlspecialchars($client['client_name'], ENT_QUOTES, 'UTF-8'); ?>" data-client-id="<?= htmlspecialchars($client['client_id'], ENT_QUOTES, 'UTF-8'); ?>" data-client-secret="<?= htmlspecialchars($client['client_secret'], ENT_QUOTES, 'UTF-8'); ?>">View</button>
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

<div class="modal fade" id="grafanaClientModal" tabindex="-1" role="dialog" aria-labelledby="grafanaClientModalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="grafanaClientModalTitle">Grafana client</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <div id="grafanaClientName"></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Client ID</label>
                    <div>
                        <code id="grafanaClientId" style="word-break: break-all;"></code>
                        <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" id="grafanaCopyClientId" data-copy="">Copy</button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Client secret</label>
                    <div>
                        <code id="grafanaClientSecret" style="word-break: break-all;"></code>
                        <button type="button" class="btn btn-secondary btn-sm js-copy-grafana" id="grafanaCopyClientSecret" data-copy="">Copy</button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.js-view-grafana').forEach(function (button) {
    button.addEventListener('click', function () {
        var name = button.getAttribute('data-name') || '';
        var clientId = button.getAttribute('data-client-id') || '';
        var clientSecret = button.getAttribute('data-client-secret') || '';
        document.getElementById('grafanaClientName').textContent = name;
        document.getElementById('grafanaClientId').textContent = clientId;
        document.getElementById('grafanaClientSecret').textContent = clientSecret;
        document.getElementById('grafanaCopyClientId').setAttribute('data-copy', clientId);
        document.getElementById('grafanaCopyClientSecret').setAttribute('data-copy', clientSecret);
    });
});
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
var grafanaClientForm = document.querySelector('.js-grafana-client-form');
if (grafanaClientForm) {
    grafanaClientForm.addEventListener('submit', function () {
        var submitButton = grafanaClientForm.querySelector('[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
        }
    });
}
</script>
<?php $this->load->view("layout/footer"); ?>
