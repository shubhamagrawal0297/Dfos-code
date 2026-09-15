 <form action="<?=site_url();?>admin/module/ModuleController/updateDashboarName" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?=$module_data->module_id;?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold">Dashboard Name</label>
                    <input class="form-control m-input" type="text" name="dashboard_name" value="<?=$module_data->dashboard_name;?>"  >
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold mr-3">Button Background Color : </label>
                    <input class="" type="color" name="dashboard_color" value="<?=$module_data->dashboard_color;?>" style="width: 28px; height: 28px; border: 2px solid #E1E2E9; padding: 0; border-radius: 7px;">
                    <!-- <span class="colorCode ml-2"><?=$module_data->dashboard_color;?></span> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold mr-3">Dashboard Background Color : </label>
                    <input class="" type="color" name="dashboard_bc" value="<?=$module_data->dashboard_background_color;?>" style="width: 28px; height: 28px; border: 2px solid #E1E2E9; padding: 0; border-radius: 7px;">
                    <!-- <span class="colorCode ml-2"><?=$module_data->dashboard_background_color ? $module_data->dashboard_background_color : '#000000';?></span> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold" style="margin-right:15px;">Predictive InSights Display :</label>
                    <div class="m-radio-inline">
                        <label class="m-radio">
                        <input type="radio" name="future_dashboard_status" value="1" <?=(!empty($module_data->future_dashboard_status) && $module_data->future_dashboard_status == '1' ? 'checked' : '');?> >
                        Yes
                        <span></span>
                        </label>
                        <label class="m-radio">
                        <input type="radio" name="future_dashboard_status" value="0" <?=(isset($module_data->future_dashboard_status) && $module_data->future_dashboard_status == '0' ? 'checked' : '');?> >
                        No
                        <span></span>
                        </label>
                    </div>
                    <!-- <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="future_dashboard_status" id="inlineRadio1"  value="1" <?=(!empty($module_data->future_dashboard_status) && $module_data->future_dashboard_status == '1' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="inlineRadio1">Yes</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="future_dashboard_status" id="inlineRadio2" value="0" <?=(isset($module_data->future_dashboard_status) && $module_data->future_dashboard_status == '0' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="inlineRadio2">No</label>
                    </div> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold" style="margin-right:15px;">Display SPC Dashboard :</label>
                    <div class="m-radio-inline">
                        <label class="m-radio">
                        <input type="radio" name="spc_dashboard_status" value="1" <?=(!empty($module_data->spc_dashboard_status) && $module_data->spc_dashboard_status == '1' ? 'checked' : '');?> >
                        Yes
                        <span></span>
                        </label>
                        <label class="m-radio">
                        <input type="radio" name="spc_dashboard_status" value="0" <?=(isset($module_data->spc_dashboard_status) && $module_data->spc_dashboard_status == '0' ? 'checked' : '');?> >
                        No
                        <span></span>
                        </label>
                    </div>
                    <!-- <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="spc_dashboard_status" id="inlineRadio1"  value="1" <?=(!empty($module_data->spc_dashboard_status) && $module_data->spc_dashboard_status == '1' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="inlineRadio1">Yes</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="spc_dashboard_status" id="inlineRadio2" value="0" <?=(isset($module_data->spc_dashboard_status) && $module_data->spc_dashboard_status == '0' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="inlineRadio2">No</label>
                    </div> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold" style="margin-right:15px;">Dashboard Style :</label>
                    <div class="m-radio-inline">
                        <label class="m-radio">
                        <input type="radio" name="style_setting" value="1" <?=(!empty($module_data->dashboard_style) && $module_data->dashboard_style == '1' ? 'checked' : '');?> >
                        Style-1
                        <span></span>
                        </label>
                        <label class="m-radio">
                        <input type="radio" name="style_setting" value="2" <?=(isset($module_data->dashboard_style) && $module_data->dashboard_style == '2' ? 'checked' : '');?> >
                        Style-2
                        <span></span>
                        </label>
                        <label class="m-radio">
                        <input type="radio" name="style_setting" value="3" <?=(isset($module_data->dashboard_style) && $module_data->dashboard_style == '3' ? 'checked' : '');?> >
                        Style-3
                        <span></span>
                        </label>
                    </div>
                    <!-- <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="style_setting" id="style_1"  value="1" <?=(!empty($module_data->dashboard_style) && $module_data->dashboard_style == '1' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="style_1">Style-1</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="style_setting" id="style_2" value="2" <?=(isset($module_data->dashboard_style) && $module_data->dashboard_style == '2' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="style_2">Style-2</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="style_setting" id="style_3" value="3" <?=(isset($module_data->dashboard_style) && $module_data->dashboard_style == '3' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="style_3">Style-3</label>
                    </div> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold" style="margin-right:15px;">Display Resource Dropdown :</label>
                    <div class="m-radio-inline">
                        <label class="m-radio">
                        <input type="radio" name="resource_setting" value="1" <?=(!empty($module_data->resource_list) && $module_data->resource_list == '1' ? 'checked' : '');?> >
                        Yes
                        <span></span>
                        </label>
                        <label class="m-radio">
                        <input type="radio" name="resource_setting" value="0" <?=(isset($module_data->resource_list) && $module_data->resource_list == '0' ? 'checked' : '');?> >
                        No
                        <span></span>
                        </label>
                    </div>
                    <!-- <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="resource_setting" id="r_yes"  value="1" <?=(!empty($module_data->resource_list) && $module_data->resource_list == '1' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="r_yes">Yes</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="resource_setting" id="r_no" value="0" <?=(isset($module_data->resource_list) && $module_data->resource_list == '0' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="r_no">No</label>
                    </div> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label font-weight-bold" style="margin-right:15px;">Raw data table for reporting :</label>
                    <div class="m-radio-inline">
                        <label class="m-radio">
                        <input type="radio" name="row_table_reporting" value="0" <?=(isset($module_data->row_table_reporting) && $module_data->row_table_reporting == '0' ? 'checked' : '');?> >
                        Raw Table
                        <span></span>
                        </label>
                        <label class="m-radio">
                        <input type="radio" name="row_table_reporting" value="1" <?=(isset($module_data->row_table_reporting) && $module_data->row_table_reporting == '1' ? 'checked' : '');?> >
                        Processed Table
                        <span></span>
                        </label>
                    </div>
                    <!-- <div class="form-check form-check-inline" style="margin-left:15px;">
                        <input class="form-check-input" type="radio" name="row_table_reporting" id="rowTable"  value="0" <?=(isset($module_data->row_table_reporting) && $module_data->row_table_reporting == '0' ? 'checked' : '');?> >
                        <label class="form-check-label" style="padding-left: 0;" for="rowTable">Raw Table</label>
                    </div>
                    &nbsp;&nbsp;&nbsp;&nbsp;
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="row_table_reporting" id="processedTable" value="1" <?=(isset($module_data->row_table_reporting) && $module_data->row_table_reporting == '1' ? 'checked' : '');?>  >
                        <label class="form-check-label" style="padding-left: 0;" for="processedTable">Processed Table</label>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success"> Submit </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>