<form action="<?= site_url(); ?>admin/module/new/assignuser" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <!-- <input type="hidden" name="module_id" value="<?= $value->module_id; ?>"> -->
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
    <div class="m-portlet__body">

        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label">Users</label>
                    <select class="form-control m-select2 DynamicSelect" placeholder="Modules" name="user_ids[]" style="width: 100%;" multiple>
                        <?php
                        $module_users = array();
                        foreach ($userlist as $keyU => $value_ur) {
                            $user_modules = explode(',', $value_ur->user_modules);
                            $selected = "";
                            if ($user_modules && in_array($module_id, $user_modules)) {
                                $selected = "selected";
                                $module_users[] = $value_ur->user_id;
                            }
                        ?>
                            <option value="<?= $value_ur->user_id; ?>" <?= $selected; ?>><?= $value_ur->name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <input type="hidden" name="module_users" value="<?= implode(',', $module_users); ?>">
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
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

<script type="text/javascript">
    $('.DynamicSelect').select2({});
</script>