<form action="<?= site_url(); ?>admin/module/new/settings" method="post">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="module_id" value="<?= $module_data->module_id; ?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                Is Only NC Detail &nbsp;&nbsp;<input type="checkbox" name="is_onlyNcDetail" value="1" style="width: 17px;height: 17px;" <?= $module_data->is_onlyNcDetail == 1 ? 'checked' : ''; ?>>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                Is SMS alert &nbsp;&nbsp;<input type="checkbox" name="is_message_alert" value="1" style="width: 17px;height: 17px;" <?= $module_data->is_message_alert == 1 ? 'checked' : ''; ?>>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                Is View-detail Btn Task Closure &nbsp;&nbsp;<input type="checkbox" name="is_detailbtn_form" value="1" style="width: 17px;height: 17px;" <?= $module_data->is_detailbtn_form == 1 ? 'checked' : ''; ?>>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                Is View-detail Btn Form Closure &nbsp;&nbsp;<input type="checkbox" name="is_detailbtn_task" value="1" style="width: 17px;height: 17px;" <?= $module_data->is_detailbtn_task == 1 ? 'checked' : ''; ?>>
            </div>
        </div>
    </div>
    <div class="row" style="padding-top: 18px;">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                Set Workflow Limit &nbsp;&nbsp;<input type="number" placeholder="0" name="set_workflow_limit" value="<?= $module_data->workflow_limit_flag; ?>">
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

    <div class="row">
        <div class="col-12">
            <button type="Submit" class="btn btn-success">
                Submit
            </button>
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