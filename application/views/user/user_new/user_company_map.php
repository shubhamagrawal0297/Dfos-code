<!-- //@kiran@25032025#ssoMultiEmail -->
<!-- Selected Companies Section -->
<div class="col-md-12 mb-3">
    <label><strong>Mapped Companies:</strong></label>
    <div class="border p-3 rounded bg-light">
        <?php if (!empty($selected_companies)) : ?>
            <ul class="list-group">
                <?php foreach ($companies as $value) : ?>
                    <?php if (in_array($value->company_id, $selected_companies)) : ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?= $value->company_id; ?> - <?= $value->company_name; ?></span>
                            <span class="badge badge-primary badge-pill">Selected</span>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p class="text-muted">No companies selected.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Form for Mapping Company -->
<form action="<?= site_url('admin/company/CompanyController/mapCompanyStore'); ?>" 
      method="POST" id="mapCompanyForm">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="id" value="<?=$id;?>" id="user_id_id">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <label for="company_id_model">Select Company</label>
                <select class="form-control m-input" name="company_ids[]" id="company_id_model" 
                        style="width:100%" multiple>
                    <?php if (!empty($companies)) : ?>
                        <?php 
                            foreach ($companies as $value) : 
                                if(in_array($value->company_id, $selected_companies)):
                                    continue;
                                endif;
                        ?>
                            <option value="<?= $value->company_id; ?>">
                                <?= $value->company_id; ?> - <?= $value->company_name; ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
$(document).ready(function() {
    // Initialize Select2 with preselected companies as non-removable
    $("#company_id_model").select2({
        placeholder: "Select Company",
        allowClear: true
    });
});
</script>
