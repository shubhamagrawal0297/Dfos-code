<form action="<?= site_url(); ?>admin/module/ModuleController/UpdateModule" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
    <input type="hidden" name="tab" value="<?= $module_data->calendar_default_tab_view ?>">

    <div class="m-portlet__body">
        <div class="row mt-2">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label" style="margin-right:15px;">Calendar Default Tab :</label>
                    <div class="m-radio-inline" style="margin-left:15px;">
                        <label class="m-radio">
                            <input type="radio" name="default_calender_view" value="1" <?= ($module_data->calendar_default_tab_view == 1) ? 'checked' : '' ?>>
                            Month
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="default_calender_view" value="2" <?= ($module_data->calendar_default_tab_view == 2) ? 'checked' : '' ?>>
                            Week
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="default_calender_view" value="3" <?= ($module_data->calendar_default_tab_view == 3) ? 'checked' : '' ?>>
                            Day
                            <span></span>
                        </label>
                        <label class="m-radio">
                            <input type="radio" name="default_calender_view" value="4" <?= ($module_data->calendar_default_tab_view == 4) ? 'checked' : '' ?>>
                            List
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
                <div class="col-md-7 mt-3">
                </div>
                <div class="col-md-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
                <div class="col-md-1 mt-3">
                </div>
                <div class="col-md-2 mt-3">
                    <button type="Submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </div>

    </div>


</form>