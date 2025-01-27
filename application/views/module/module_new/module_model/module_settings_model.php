<form action="<?= site_url(); ?>admin/module/ModuleController/UpdateModule" method="post">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
    <input type="hidden" name="tab" value="<?= $module_data->calendar_default_tab_view ?>">

    <div class="row mt-2">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                <label class="form-label" style="margin-right:15px;">Calender Default Tab :</label>
                <div class="form-check form-check-inline" style="margin-left:15px;">
                    <input class="form-check-input" type="radio" name="default_calender_view" id="month" value="1" <?php echo ($module_data->calendar_default_tab_view == 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" style="padding-left: 0;" for="month">Month</label>
                </div>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="default_calender_view" id="week" value="2" <?php echo ($module_data->calendar_default_tab_view == 2) ? 'checked' : '' ?>>
                    <label class="form-check-label" style="padding-left: 0;" for="week">Week</label>
                </div>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="default_calender_view" id="day" value="3" <?php echo ($module_data->calendar_default_tab_view == 3) ? 'checked' : '' ?>>
                    <label class="form-check-label" style="padding-left: 0;" for="day">Day</label>
                </div>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="default_calender_view" id="list" value="4" <?php echo ($module_data->calendar_default_tab_view == 4) ? 'checked' : '' ?>>
                    <label class="form-check-label" style="padding-left: 0;" for="list">List</label>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-12 modal-footer" style="text-align:right;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="Submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>