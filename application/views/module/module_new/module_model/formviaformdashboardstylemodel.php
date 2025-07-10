<form action="<?= site_url(); ?>admin/module/ModuleController/updateDashboarStyle" method="post">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="module_id" value="<?= $module_data->module_id; ?>">

    <div class="m-portlet__body">

        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label" style="margin-right:15px;"><b>Checksheet </b>:</label>
                    <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="style_setting" id="style_1" value="1" <?= (!empty($module_data->dashboard_style) && $module_data->dashboard_style == '1' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="style_1">Style-1</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <!-- @kiran@21062024#userAdminModule - added disabled -->
                        <input class="form-check-input" type="radio" name="style_setting" id="style_2" value="2" <?= (isset($module_data->dashboard_style) && $module_data->dashboard_style == '2' ? 'checked' : ''); ?> disabled>
                        <label class="form-check-label" style="padding-left: 0;" for="style_2">Style-2</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <!-- @kiran@21062024#userAdminModule - added disabled -->
                        <input class="form-check-input" type="radio" name="style_setting" id="style_3" value="3" <?= (isset($module_data->dashboard_style) && $module_data->dashboard_style == '3' ? 'checked' : ''); ?> disabled>
                        <label class="form-check-label" style="padding-left: 0;" for="style_3">Style-3</label>
                    </div>
                    <?php // #vipin@18Jan2024 
                    ?>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="style_setting" id="style_4" value="4" <?= (isset($module_data->dashboard_style) && $module_data->dashboard_style == '4' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="style_4" title="Form as Dropdown ">Style-4</label>
                    </div>
                    <?php //end 
                    ?>
                </div>
                <div class="form-group m-form__group">
                    <label class="form-label" style="margin-right:15px;"><b>HIRA KPI</b> :</label>
                    <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="hira_module_status" id="style_k1" value="1" <?= (!empty($module_data->hira_module_status) && $module_data->hira_module_status == '1' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="style_k1">Enable</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="hira_module_status" id="style_k2" value="0" <?= (isset($module_data->hira_module_status) && $module_data->hira_module_status == '0' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="style_k2">Disable</label>
                    </div>
                </div>
                <div class="form-group m-form__group">
                    <label class="form-label" style="margin-right:15px;"><b>HIRA Graph</b> :</label>
                    <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="hira_graph_status" id="style_h1" value="1" <?= (!empty($module_data->hira_graph_status) && $module_data->hira_graph_status == '1' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="style_h1">Enable</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="hira_graph_status" id="style_h2" value="0" <?= (isset($module_data->hira_graph_status) && $module_data->hira_graph_status == '0' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="style_h2">Disable</label>
                    </div>
                </div>
                <div class="form-group m-form__group">
                    <label class="form-label" style="margin-right:15px;"><b>PM Dashboard</b> :</label>
                    <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="pm_dashboard_status" id="stylepm" value="1" <?= (!empty($module_data->pm_dashboard_status) && $module_data->pm_dashboard_status == '1' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="stylepm">Enable</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="pm_dashboard_status" id="stylepm1" value="0" <?= (isset($module_data->pm_dashboard_status) && $module_data->pm_dashboard_status == '0' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="stylepm1">Disable</label>
                    </div>
                </div>
                <div class="form-group m-form__group">
                    <label class="form-label" style="margin-right:15px;"><b>PM Machine Dashboard</b> :</label>
                    <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="pm_machine_dashboard_status" id="pmdash1" value="1" <?= (!empty($module_data->pm_machine_dashboard_status) && $module_data->pm_machine_dashboard_status == '1' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="pmdash1">Enable</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="pm_machine_dashboard_status" id="pmdash2" value="0" <?= (isset($module_data->pm_machine_dashboard_status) && $module_data->pm_machine_dashboard_status == '0' ? 'checked' : ''); ?>>
                        <label class="form-check-label" style="padding-left: 0;" for="pmdash2">Disable</label>
                    </div>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>