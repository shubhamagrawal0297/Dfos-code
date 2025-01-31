<!-- By Maulik 22April2024 Created for module details -->
<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<style>
    .renew-subs {
        padding: 10px;
        background-color: rgb(17, 28, 49);
    }

    #sample_1 thead tr th {
        width: 100px !important;
        padding: 10px;
        font-weight: 600;
        color: #111c31;
    }

    #sample_1 thead tr th,
    #sample_1 tbody tr td {
        font-size: 14px;
        padding: 10px;
        font-family: sans-serif;
    }

    .order-history-div {
        color: black;
        background-color: #f2f3f8;
        padding-left: 8px;
        padding-top: 9px;
        padding-bottom: 3px;
        margin-bottom: 5px;
    }
</style>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<div class="m-content">
    <a href="<?= site_url() ?>admin/module/edit/<?= $module_id ?>" class="btn btn-secondary mb-2">Back</a>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Module Details
                    </h3>
                </div>
            </div>
        </div>
        <!-- @maulik@22012025 ## module details changes  -->
        <div class="m-portlet__body">
            <form id="module_details_form" action="<?= site_url('admin/module/details/storeDetails'); ?>" method="post">
                <input type="hidden" name="module_id" value="<?= $module_id ?>">
                <input type="hidden" name="module_details_id" value="<?= $module_data->id ?>">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="consultant_name">Consultant Name</label>
                        <input class="form-control form-control-inline" type="text" id="consultant_name" name="consultant_name" value="<?= $module_data->consultant_name ?? '' ?>" placeholder="Enter Name" autocomplete="off" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="po_number">PO Number</label>
                        <input class="form-control form-control-inline" type="text" id="po_number" name="po_number" value="<?= $module_data->po_number ?? '' ?>" placeholder="Enter Amount" autocomplete="off" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="start_date">Project Live Date</label> 
                        <input class="form-control form-control-inline" type="text" id="start_date" name="start_date" value="<?= date('m/d/Y', strtotime($module_data->start_date ?? 'now')) ?>" autocomplete="off" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="client_name">Client Name</label>
                        <input class="form-control form-control-inline" type="text" id="client_name" name="client_name" value="<?= $module_data->client_name ?? '' ?>" placeholder="Enter Name" autocomplete="off" required>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="location">Location</label>
                        <input class="form-control form-control-inline" type="text" id="location" name="location" value="<?= $module_data->location ?? '' ?>" placeholder="Enter Location" autocomplete="off" required>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="tag1">Tag 1</label>
                        <input class="form-control form-control-inline" type="text" id="tag1" name="tag1" value="<?= $module_data->tag1 ?? '' ?>" placeholder="Enter Tag" autocomplete="off">
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="tag2">Tag 2</label>
                        <input class="form-control form-control-inline" type="text" id="tag2" name="tag2" value="<?= $module_data->tag2 ?? '' ?>" placeholder="Enter Tag" autocomplete="off">
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="project_type">Project Type</label>
                        <select id="project_type" name="project_type" class="form-control form-control-inline" required>
                            <option></option>
                            <option <?= ($module_data->project_type == 'IOT Hybrid') ? 'selected' : '' ?>>IOT Hybrid</option>
                            <option <?= ($module_data->project_type == 'Process') ? 'selected' : '' ?>>Process</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="project_status">Project Status</label>
                        <select id="project_status" name="project_status" class="form-control form-control-inline" required>
                            <option></option>
                            <option <?= ($module_data->project_status == 'BAU') ? 'selected' : '' ?>>BAU</option>
                            <option <?= ($module_data->project_status == 'Live') ? 'selected' : '' ?>>Live</option>
                            <option <?= ($module_data->project_status == 'WIP') ? 'selected' : '' ?>>WIP</option>
                            <option <?= ($module_data->project_status == 'Hold') ? 'selected' : '' ?>>Hold</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="link_design_document">Link To Design Document</label>
                        <input class="form-control form-control-inline" type="text" id="link_design_document" name="link_design_document" value="<?= $module_data->link_design_document ?? '' ?>" placeholder="Enter URL" autocomplete="off" onclick="hello();">
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="display_text">Display Text</label>
                        <input class="form-control form-control-inline" type="text" id="display_text" name="display_text" value="<?= $module_data->display_text ?? '' ?>" placeholder="Alternative Text" autocomplete="off">
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="link_availability">Link Availability</label>
                        <select id="link_availability" name="link_availability" class="form-control form-control-inline">
                            <option></option>
                            <option <?= ($module_data->link_availability == 'Ok') ? 'selected' : '' ?>>Ok</option>
                            <option <?= ($module_data->link_availability == 'Not Ok') ? 'selected' : '' ?>>Not Ok</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="design_document_status">Design Document Status</label>
                        <select id="design_document_status" name="design_document_status" class="form-control form-control-inline">
                            <option></option>
                            <option <?= ($module_data->design_document_status == 'Ok') ? 'selected' : '' ?>>Ok</option>
                            <option <?= ($module_data->design_document_status == 'Not Ok') ? 'selected' : '' ?>>Not Ok</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="communication_log_status">Communication Log Status</label>
                        <select id="communication_log_status" name="communication_log_status" class="form-control form-control-inline">
                            <option></option>
                            <option <?= ($module_data->communication_log_status == 'Ok') ? 'selected' : '' ?>>Ok</option>
                            <option <?= ($module_data->communication_log_status == 'Not Ok') ? 'selected' : '' ?>>Not Ok</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="amc_month">AMC Month</label>
                        <select id="amc_month" name="amc_month" class="form-control form-control-inline">
                            <option></option>
                            <option <?= ($module_data->amc_month == 'January') ? 'selected' : '' ?>>January</option>
                            <option <?= ($module_data->amc_month == 'February') ? 'selected' : '' ?>>February</option>
                            <option <?= ($module_data->amc_month == 'March') ? 'selected' : '' ?>>March</option>
                            <option <?= ($module_data->amc_month == 'April') ? 'selected' : '' ?>>April</option>
                            <option <?= ($module_data->amc_month == 'May') ? 'selected' : '' ?>>May</option>
                            <option <?= ($module_data->amc_month == 'June') ? 'selected' : '' ?>>June</option>
                            <option <?= ($module_data->amc_month == 'July') ? 'selected' : '' ?>>July</option>
                            <option <?= ($module_data->amc_month == 'August') ? 'selected' : '' ?>>August</option>
                            <option <?= ($module_data->amc_month == 'September') ? 'selected' : '' ?>>September</option>
                            <option <?= ($module_data->amc_month == 'October') ? 'selected' : '' ?>>October</option>
                            <option <?= ($module_data->amc_month == 'November') ? 'selected' : '' ?>>November</option>
                            <option <?= ($module_data->amc_month == 'December') ? 'selected' : '' ?>>December</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="amc_amount">AMC Amount</label>
                        <input class="form-control form-control-inline" type="number" id="amc_amount" name="amc_amount" value="<?= $module_data->amc_amount ?? '' ?>" placeholder="Enter Number" autocomplete="off">
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="company_spoc_1">Company SPOC 1</label>
                        <input class="form-control form-control-inline" type="email" id="company_spoc_1" name="company_spoc_1" value="<?= $module_data->company_spoc1 ?? '' ?>" placeholder="Enter Email" autocomplete="off">
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="company_spoc_2">Created On</label>
                        <input class="form-control form-control-inline" type="text" id="created_on" name="created_on" value="<?= date('d-m-Y', strtotime($module_details->created_at)) ?? '' ?>" autocomplete="off">
                    </div>

                    <!-- @kiran@03092024 -->
                    <div class="col-md-3 mt-3 form-group">
                        <label>Module Type</label>
                        <select id="amc_module_type" name="amc_module_type" class="form-control form-control-inline">
                            <option value=""></option>
                            <option value="Live" <?= ($module_data->amc_module_type == 'Live') ? 'selected' : '' ?>>Live</option>
                            <option value="Extra" <?= ($module_data->amc_module_type == 'Extra') ? 'selected' : '' ?>>Extra</option>
                            <option value="Internal" <?= ($module_data->amc_module_type == 'Internal') ? 'selected' : '' ?>>Internal</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-3 form-group">
                        <label for="company_spoc_2">Last AMC received on</label>
                        <input class="form-control form-control-inline" type="date" name="last_amc_date" value="<?= $module_data->last_amc_date ?? '' ?>" placeholder="Enter Last AMC received on">
                    </div>
                    <!--End @kiran@03092024 -->

                </div>
                <div class="col-6 mt-3">
                    <button type="submit" class="btn default btn-success mt-4">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="link_design_document" style="display: none;">
    <div class="col-md-3">
        <label for="link">Link</label>
        <input class="form-control form-control-inline" type="text" id="link" name="link" value="" placeholder="Enter URL" autocomplete="off" required>
    </div>

</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
    $('#start_date').datepicker({
        placeholder: "Select CheckSheet"
    });

    $('#project_type').select2({
        placeholder: "Select Project",
        width: '100%'
    });

    $('#project_status').select2({
        placeholder: "Select Status",
        width: '100%'
    });

    $('#link_availability').select2({
        placeholder: "Select Availability",
        width: '100%'
    });

    $('#design_document_status').select2({
        placeholder: "Select Document",
        width: '100%'
    });

    $('#communication_log_status').select2({
        placeholder: "Select Project Status",
        width: '100%'
    });

    $('#amc_month').select2({
        placeholder: "Select Month",
        width: '100%'
    });

    $('#amc_module_type').select2({
        placeholder: "Select Module Type",
        width: '100%'
    });
</script>

<script type="text/javascript">
    function hello() {
        $('#link_design_document').show();
    }
</script>