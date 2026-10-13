<form action="<?= site_url(); ?>admin/module/ModuleController/updateDashboarStyle" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?= $module_data->module_id; ?>">

    <div class="m-portlet__body">


        <div class="row">
            <div class="col-md-12">
                <!-- Checksheet Style -->
                <div class="form-group m-form__group d-flex align-items-center mb-3">
                    <label class="mb-0 " style="min-width: 100px;"><b>Checksheet Style :</b></label>
                    <div class="m-radio-inline">
                        <label class="m-radio ">
                            <input type="radio" name="style_setting" value="1" <?= (!empty($module_data->dashboard_style) && $module_data->dashboard_style == '1') ? 'checked' : ''; ?>>
                            Style-1
                            <span></span>
                        </label>
                        <label class="m-radio ">
                            <input type="radio" name="style_setting" value="2" <?= (isset($module_data->dashboard_style) && $module_data->dashboard_style == '2') ? 'checked' : ''; ?> disabled>
                            Style-2
                            <span></span>
                        </label>
                        <label class="m-radio ">
                            <input type="radio" name="style_setting" value="3" <?= (isset($module_data->dashboard_style) && $module_data->dashboard_style == '3') ? 'checked' : ''; ?> disabled>
                            Style-3
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="style_setting" value="4" <?= (isset($module_data->dashboard_style) && $module_data->dashboard_style == '4') ? 'checked' : ''; ?>>
                            Style-4
                            <span></span>
                        </label>
                    </div>
                </div>

                <!-- HIRA KPI -->
                <div class="form-group m-form__group d-flex align-items-center mb-3">
                    <label class="mb-0 mr-3" style="min-width: 100px;"><b>HIRA KPI :</b></label>
                    <div class="m-radio-inline">
                        <label class="m-radio ">
                            <input type="radio" name="hira_module_status" value="1" <?= (!empty($module_data->hira_module_status) && $module_data->hira_module_status == '1') ? 'checked' : ''; ?>>
                            Enable
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="hira_module_status" value="0" <?= (isset($module_data->hira_module_status) && $module_data->hira_module_status == '0') ? 'checked' : ''; ?>>
                            Disable
                            <span></span>
                        </label>
                    </div>
                </div>

                <!-- HIRA Graph -->
                <div class="form-group m-form__group d-flex align-items-center mb-3">
                    <label class="mb-0 mr-3" style="min-width: 100px;"><b>HIRA Graph :</b></label>
                    <div class="m-radio-inline">
                        <label class="m-radio ">
                            <input type="radio" name="hira_graph_status" value="1" <?= (!empty($module_data->hira_graph_status) && $module_data->hira_graph_status == '1') ? 'checked' : ''; ?>>
                            Enable
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="hira_graph_status" value="0" <?= (isset($module_data->hira_graph_status) && $module_data->hira_graph_status == '0') ? 'checked' : ''; ?>>
                            Disable
                            <span></span>
                        </label>
                    </div>
                </div>

                <!-- PM Dashboard -->
                <div class="form-group m-form__group d-flex align-items-center mb-3">
                    <label class="mb-0 mr-3" style="min-width: 100px;"><b>PM Dashboard :</b></label>
                    <div class="m-radio-inline">
                        <label class="m-radio ">
                            <input type="radio" name="pm_dashboard_status" value="1" <?= (!empty($module_data->pm_dashboard_status) && $module_data->pm_dashboard_status == '1') ? 'checked' : ''; ?>>
                            Enable
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="pm_dashboard_status" value="0" <?= (isset($module_data->pm_dashboard_status) && $module_data->pm_dashboard_status == '0') ? 'checked' : ''; ?>>
                            Disable
                            <span></span>
                        </label>
                    </div>
                </div>

                <!-- PM Machine Dashboard -->
                <div class="form-group m-form__group d-flex align-items-center mb-3">
                    <label class="mb-0 mr-3 " style="min-width: 150px;"><b>PM Machine Dashboard :</b></label>
                    <div class="m-radio-inline">
                        <label class="m-radio ">
                            <input type="radio" name="pm_machine_dashboard_status" value="1" <?= (!empty($module_data->pm_machine_dashboard_status) && $module_data->pm_machine_dashboard_status == '1') ? 'checked' : ''; ?>>
                            Enable
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="pm_machine_dashboard_status" value="0" <?= (isset($module_data->pm_machine_dashboard_status) && $module_data->pm_machine_dashboard_status == '0') ? 'checked' : ''; ?>>
                            Disable
                            <span></span>
                        </label>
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