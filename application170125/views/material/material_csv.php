<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header"); ?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Bulk <?= $dylabels->resource_label; ?> Upload
                            </h3>
                        </div>
                        <div style="float: right; margin-top: -50px;">
                            <a href="<?= site_url(); ?>admin/digital-twin-new/materials" class="btn btn-secondary">Back</a>
                        </div>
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

                <form class="m-form m-form--fit m-form--label-align-right" id="location_csv_form" method="post" action="<?= site_url(); ?>admin/material/csv/store" enctype="multipart/form-data">

                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

                    <div class="m-portlet__body">
                        <div class="row col-md-12" style="margin-top: 15px; margin-bottom:30px;">
                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        SKU <span class="required-star">*</span>
                                    </label>
                                    <select class="form-control m-select2" name="material_type_id" id="material_type_id" required="">
                                        <option value="">---Select Material Type----</option>
                                        <?php

                                        foreach ($material_type_list as $key => $value) {
                                        ?>
                                            <option value="<?= $value->materialtype_id; ?>"><?= $value->material_type; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Material Unit
                                    </label>
                                    <select class="form-control m-select2" name="material_unit" id="material_unit">
                                        <?php
                                        foreach ($material_units as $key => $value) {
                                        ?>
                                            <option value="<?= $value->name; ?>" <?= isset($material_id) && $value->name == $edit_data->unit ? "selected" : ""; ?>><?= $value->name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Module Map <span class="required-star">*</span>
                                    </label>
                                    <select class="form-control m-select2" placeholder="Modules" id="modules" name="modules[]" multiple>
                                        <?php foreach ($module_list as $key => $value) {
                                            $selected_modules = isset($user_data) && $user_data->user_modules ? explode(',', $user_data->user_modules) : array();
                                        ?>
                                            <option value="<?= $value->module_id; ?>" <?= in_array($value->module_id, $selected_modules) ? "selected" : ""; ?>><?= $value->module_name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Upload File
                                    </label>
                                    <input class="form-control m-input" type="file" accept=".csv" value="" name="material_csv_file" required="" style="margin-bottom:10px;">


                                    <a href="<?= site_url(); ?>sample_csv/material_sample.csv" download>Download sample file</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <a href="<?= site_url(); ?>sample_csv/material_tag_sample.csv" download>Download Tag Reference</a>
                                </div>
                            </div>
                            <div class="col-2" style="margin-top: 25px;">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>


<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#material_type_id').select2({
        placeholder: "Select SKU - Alias Name"
    });
    $('#material_tag_id').select2({
        placeholder: "Select Material Tag"
    });
    $('#modules').select2({
        placeholder: "Select Module "
    });
    $('#material_unit').select2({
        placeholder: "Select Material Unit"
    });
</script>