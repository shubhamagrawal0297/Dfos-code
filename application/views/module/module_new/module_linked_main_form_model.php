<form action="<?= site_url(); ?>admin/module/ModuleController/linkedExternalForm" method="post">
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label">Rejection Main Form</label>
                    <select class="form-control m-input" id="rejection_form_id" name="rejection_form_id" required style="width: 100%;">
                        <option value="0">Select Rejection Main Form</option>
                        <?php foreach ($form_list as $mkey => $mvalue) : ?>
                            <option value="<?= $mvalue->fvf_main_form_id; ?>" <?= (!empty($module_data) && $module_data->linked_rejection_form_id == $mvalue->fvf_main_form_id ? 'selected' : ''); ?>><?= $mvalue->fvf_main_form_name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label">Downtime Main Form</label>
                    <select class="form-control m-input" id="downtime_form_id" name="downtime_form_id" required style="width: 100%;">
                        <option value="0">Select Downtime Main Form</option>
                        <?php foreach ($form_list as $mkey => $mvalue) : ?>
                            <option value="<?= $mvalue->fvf_main_form_id; ?>" <?= (!empty($module_data) && $module_data->linked_downtime_form_id == $mvalue->fvf_main_form_id ? 'selected' : ''); ?>><?= $mvalue->fvf_main_form_name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-8">
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
                <div class="col-2">
                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    $("#rejection_form_id").select2({
        placeholder: 'Select Rejection Main Form.'
    });
    $("#downtime_form_id").select2({
        placeholder: 'Select Downtime Main Form.'
    });
</script>