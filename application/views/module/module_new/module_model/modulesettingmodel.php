<form action="<?= site_url(); ?>admin/module/new/settings" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?= $module_data->module_id; ?>">
    <div class="m-portlet__body">

        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <div class="m-checkbox-inline mt-1">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_onlyNcDetail" value="1" <?= $module_data->is_onlyNcDetail == 1 ? 'checked' : ''; ?>> Is Only NC Detail
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <div class="m-checkbox-inline mt-1">

                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_message_alert" value="1" <?= $module_data->is_message_alert == 1 ? 'checked' : ''; ?>> Is SMS Alert
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <div class="m-checkbox-inline mt-1">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_detailbtn_form" value="1" <?= $module_data->is_detailbtn_form == 1 ? 'checked' : ''; ?>> View-detail Btn Task Closure
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <div class="m-checkbox-inline mt-1">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" name="is_detailbtn_task" value="1" <?= $module_data->is_detailbtn_task == 1 ? 'checked' : ''; ?>> View-detail Btn Form Closure
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Set Workflow Limit</label>
                    <input type="number" class="form-control m-input" placeholder="0" name="set_workflow_limit" value="<?= $module_data->workflow_limit_flag; ?>">

                </div>
            </div>

        </div>
    </div>

    <!-- Removed expiry date field by maulik@12-03-2024 -->
    <!-- <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                Is Expiry Date &nbsp;&nbsp;<input type="checkbox" onchange="checkExpiryDate(this)" name="is_expiry_date" value="1" style="width: 17px;height: 17px;" <?= !empty($module_data->expiry_date) ? 'checked' : ''; ?>>
                <input type="date" name="expiry_date" id="expiryDate" class="ml-2" value="<?= $module_data->expiry_date ?>" style="<?= empty($module_data->expiry_date) ? 'display:none;' : ''; ?>" >
            </div>
        </div>
    </div> -->
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-md-12">

                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>

        </div>
    </div>
</form>
<script>
    function checkExpiryDate(thisa) {
        if ($(thisa).is(":checked")) {
            $('#expiryDate').attr('required', true);
            $('#expiryDate').show();
        } else {
            $('#expiryDate').attr('required', false);
            $('#expiryDate').hide();
        }
    }
</script>