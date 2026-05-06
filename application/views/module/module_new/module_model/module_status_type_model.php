<style>
    /* Force Select2 dropdown to appear above Bootstrap Modal */
    .select2-container--open {
        z-index: 9999999 !important;
    }
</style>
<form action="<?= site_url(); ?>admin/module/ModuleController/updateModuleStatusType" method="post">
    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group m-form__group">
                    <label class="form-label">Module Status Type</label>
                    <select class="form-control module_status_type" name="module_status_type">
                        <option value=""></option> <!-- Empty option for placeholder -->
                        <option value="Draft" <?= (isset($module_data) && $module_data->module_status_type == 'Draft') ? 'selected' : '' ?>>Draft</option>
                        <option value="Live" <?= (isset($module_data) && $module_data->module_status_type == 'Live') ? 'selected' : '' ?>>Live</option>
                        <option value="UAT" <?= (isset($module_data) && $module_data->module_status_type == 'UAT') ? 'selected' : '' ?>>UAT</option>
                    </select>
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
<script type="text/javascript">
    $(document).ready(function() {
        $('.DynamicSelect').select2({
            placeholder: "Select Module Status Type",
            dropdownParent: $('#yourModalId'), // Change this to your actual Modal ID
            width: '100%' // Ensures it fills the container correctly
        });
    });
</script>