<style>
.checked_user {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

/* Optional: Make the text slightly larger to match */
.fm_select_all_user label {
    font-size: 14px;
    line-height: 1;
}
</style>
<form action="<?= site_url('admin/formviaform/assigned-users/store'); ?>" method="post">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <label class="clone-text" for="remark">Users</label>
                <select class="form-control m-select2 assigned_users_list" id="assigned_users_list" name="assigned_users_list[]" multiple style="width: 100%;">
                    <?php
                    foreach ($userList as $key => $value) { 
                        $selected = (is_array($active_users) && in_array($value->user_id, $active_users)) ? "selected" : "";
                    ?>
                        <option value="<?= $value->user_id; ?>" <?= $selected; ?>><?= $value->name; ?></option>
                    <?php } ?>
                </select>
                <div class="fm_select_all_user mt-2 d-flex align-items-center">
                    <input type="checkbox" class="checked_user" id="select_all_check">
                    <label for="select_all_check" class="ml-2 mb-0" style="cursor: pointer;">
                        Select All
                    </label>
                </div>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
   $(document).ready(function() {
    // 1. Initialize your Select2
    var $select = $('#assigned_users_list').select2({
        width: '100%'
    });

    // 2. Define the "Select All" logic
    $(document).on('change', '.checked_user', function() {
        if ($(this).is(':checked')) {
            // Select all options
            $select.find('option').prop('selected', true);
        } else {
            // Unselect all options
            $select.find('option').prop('selected', false);
        }
        // CRITICAL: Trigger change so Select2 updates the UI tags
        $select.trigger('change');
    });

    // 3. Sync the "Select All" checkbox when tags are removed manually
    $select.on('select2:unselect', function (e) {
        // If any single user is removed manually, the "Select All" is no longer true
        $('.checked_user').prop('checked', false);
    });
});
</script>