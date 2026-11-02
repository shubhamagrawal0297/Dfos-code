<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style>
.form-control{ padding: 6px !important;}
</style>
<?php $this->load->view("layout/header"); ?>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>

    <!-- Sub menu @bhavesh30052025 -->
	<?php $this->load->view('settings/infra/infraSettings/location/digital_twin_upload_submenu'); ?>
	<!-- End Sub menu -->

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk <?= $dylabels->resource_label; ?> Upload</h3>
                </div>
                <!-- <div style="float: right; margin-top: -50px;">
                    <a href="<?= site_url(); ?>admin/digital-twin-new/machines" class="btn btn-secondary">Back</a>
                </div> -->
            </div>
        </div>
        <?php if ($this->session->flashdata('success_csv')) { ?>
            <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
            </div>
        <?php  } ?>
        <?php if ($this->session->flashdata('error_csv')) {  ?>
            <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
            </div>
        <?php } ?>

        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" id="location_csv_form" method="post" action="<?= site_url(); ?>admin/location/csv/store" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload File</label>
                                <input class="form-control m-input" type="file" value="" name="location_csv_file" placeholder="Upload Department" accept=".csv" required="">
                                <!-- <a href="<?= site_url(); ?>sample_csv/location_sample.csv" download>Download sample file</a> -->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Modules</label>
                                <select class="form-control m-select2" placeholder="Modules" id="machine_modules" name="assign_machine_modules[]" style="width:100%;" multiple>
                                    <?php foreach ($module_list as $key => $value) { ?>
                                        <option value="<?= $value->module_id; ?>" data-id="<?= $value->module_type; ?>"><?= $value->module_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="ml-3 mb-3">
                            <button type="button" onclick="window.location.href='<?= site_url(); ?>sample_csv/location_sample.csv'" download="" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success"> Submit </button>
                                <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/digital-twin-new/machines'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (isset($edit_data) && $edit_data != '') { ?>
    <script type="text/javascript">
        var site_id = "<?= $edit_data->site_id; ?>";
        var plant_id = "<?= $edit_data->plant_id; ?>";
        var department_id = "<?= $edit_data->department_id; ?>";
        var module_group_id = "<?= $edit_data->module_group_id; ?>";
    </script>
<?php } ?>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    var area_label = "<?= $dylabels->area_label; ?>";
    $('#siteList, #siteList1').select2({
        placeholder: "Select Site"
    });
    $('#plantList, #plantList1').select2({
        placeholder: "Select Plant"
    });
    $('#departmentList, #departmentList1').select2({
        placeholder: "Select " + area_label
    });
    $('#resource_owner').select2({
        placeholder: "Select Owner"
    });
    $('#machine_modules').select2({
        placeholder: "Select Modules"
    });
</script>

<?php if ($user_role == 4) { ?>
    <script type="text/javascript">
        var site_id = "<?= $SITE_ID; ?>";
        getPlantList(site_id);
    </script>
<?php } ?>

<?php if ($user_role == 5 || $user_role == 6) { ?>
    <script type="text/javascript">
        var plant_id = "<?= $PLANT_ID; ?>";
        getDepartmentList(plant_id);
        getDepartmentList1(plant_id);
    </script>
<?php } ?>

<?php if (isset($edit_data) && $edit_data != '') { ?>
    <script type="text/javascript">
        var site_id = "<?= $edit_data->site_id; ?>";
        getPlantList(site_id);
    </script>
<?php } ?>

<script type="text/javascript">
    $('#module_groups').select2({
        placeholder: "Select Module Groups"
    });
    $('#resource_modules').select2({
        placeholder: "Select Modules"
    });
    $('#module_groups').on('select2:select', function(e) {
        var module_group_id = e.params.data.id;
        if (module_group_id && module_group_id != '') {
            getModuleFromGroupFilter(module_group_id, "add"); /* ex : 2,4,5 */
        }
    });
    $('#module_groups').on('select2:unselect', function(e) {
        var module_group_id = e.params.data.id; //currently removed value
        if (module_group_id && module_group_id != '') {
            getModuleFromGroupFilter(module_group_id, "remove");
        }
    });

    if (typeof module_group_id != 'undefined') {
        var module_group_ids = module_group_id.split(",");
        getModuleFromGroupFilter(module_group_ids, "add")
    }

    function getModuleFromGroupFilter(module_group_id, calltype) {
        $.ajax({
            url: site_url + "admin/settings/infra/infraSettings/LocationController/moduleListGroupIdFilter",
            type: 'GET',
            data: {
                module_group_id: module_group_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                var $select_line = $('#resource_modules');
                var options = $select_line.data('select2').options.options;
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    if (calltype == "remove") {
                        $.each(data, function(key, value) {
                            $("#resource_modules option[value=\"" + value.module_id + "\"]").remove();
                        });
                    } else {
                        $.each(data, function(key, value) {
                            var selected = "";
                            var edit_modules = "<?= $edit_data->resource_modules; ?>";
                            if (typeof edit_modules != 'undefined') {
                                var edit_modules = edit_modules.split(",");
                                if (edit_modules.indexOf(value.module_id) !== -1) {
                                    var selected = "selected";
                                }
                            }
                            $select_line.append($("<option " + selected + "></option>").attr("value", value.module_id).text(value.module_name));
                        });
                    }
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });

        return false;
    }
</script>