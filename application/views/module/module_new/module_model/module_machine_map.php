<form action="<?= site_url(); ?>admin/module/ModuleController/assignMachineStore" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
    <div class="m-portlet__body">

        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label">Machine</label>
                    <select class="form-control m-select2 DynamicSelect" placeholder="Select Machine" name="machine_ids[]" style="width: 100%;" multiple>
                        <?php
                        $module_machine = array();
                        $moduleMachine = $this->ModuleModel->getResourceListModuleWise($module_id);
                        $module_machine = array();
                        foreach ($moduleMachine as $k => $v) {
                            $module_machine[$k] = trim($v->location_id);
                        }

                        foreach ($machinelist as $keyU => $value_ur) {
                            //$user_modules = explode(',', $value_ur->user_modules);
                            $selected = "";
                            if ($module_machine && in_array($value_ur->location_id, $module_machine)) {
                                $selected = "selected";
                                $module_machine[] = $value_ur->location_id;
                            }
                        ?>
                            <option value="<?= $value_ur->location_id; ?>" <?= $selected; ?>><?= $value_ur->name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <input type="hidden" name="module_machine" value="<?= implode(',', $module_machine); ?>">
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