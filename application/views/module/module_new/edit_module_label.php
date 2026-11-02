<?php
// echo "<pre>";print_r($subFormList);exit();
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
?>
<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    .material_icon {
        background: url("../../../uploads/module_image/material.png");
        height: 20px;
        width: 20px;
        display: block;
        /* Other styles here */
    }

    .dropbtn {
        background-color: #fff;
        padding: 16px;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        width: 100%;
        text-align: left;
        cursor: pointer;
    }

    .dropdown {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        overflow-y: auto;
        height: 340px;
    }

    .dropdown-content a {
        color: black;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
    }

    .dropdown-content a:hover {
        background-color: #f1f1f1
    }

    .dropdown:hover .dropdown-content {
        /*display: block; */
    }

    .dropdown:hover .dropbtn {
        background-color: lightgrey;
        color: #000;
    }

    .dropdown-content img {
        background-color: lightgrey;
        border: 1px solid;
        border-color: black;
        width: 40px;
        height: 40px;
    }

    a.moduleImage.active {
        background-color: darkgrey;
    }

    .module_image_preview {
        background-color: lightgrey;
        width: 40px;
        height: 40px;
        margin-top: 10px;
        border: 1px solid;
    }
</style>
<style type="text/css">
    .select2-dropdown {
        z-index: 1050 !important;
    }

    .select2-container {
        text-align: left;
    }

    .select2-search__field {
        width: 100% !important;
    }

    #sample_one_1>thead,
    #sample_one_2>thead,
    #sample_6>thead,
    #summationKPI_form>thead,
    #summationKPIsubForm>thead,
    #summationGraphMainForm>thead,
    #taggraphTable>thead {
        border: 0;
        /* background: rgb(17, 28, 49) !important; */
        color: white;
        vertical-align: middle;
    }

    .header {
        position: sticky;
        top: 0;
    }

    thead#tblHead,
    thead#graphHead {
        position: sticky;
        top: 0;
    }

    .back-btn {
        float: right;
        margin-top: 15px;
    }

    #sample_3>thead {}

    /* table#sample_1 thead, table#sample_1 tbody { 
        display: block; 
    }
    table#sample_6 thead, table#sample_6 tbody { 
        display: block; 
    }
    table#sample_1 tbody, table#sample_6 tbody {
        max-height: 450px;
        overflow-y: auto;
    }
    table#sample_1 th, table#sample_1 td, table#sample_6 th, table#sample_6 td{
        border: none;
    }*/
</style>
<!-- production -->
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url('admin/module/list/controls/') . $module_id; ?>" class="btn btn-white back-btn">
        Back
    </a>
    <br />
    <br />
    <br />
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?= (!empty($moduleData) ? $moduleData->module_name : ''); ?> / KPI Label
                    </h3>
                </div>
            </div>
            <span>
                <!-- <a href="<?= $_SERVER['HTTP_REFERER']; ?>" class="btn btn-dark back-btn">
                    Back
                </a> -->

            </span>

        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/updateModuleLabel'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">

                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive" id="divFilterTable" style="overflow-x: auto;max-height:550px;">
                            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                <thead id="tblHead">
                                    <tr>
                                        <th class="header" scope="col" title="Field #2" width="10%">#Display Status</th>
                                        <th class="header" scope="col" width="20%" style="">Default Label</th>
                                        <th class="header" scope="col" width="20%">Display Label</th>
                                        <th class="header" scope="col" width="10%">Display Order</th>
                                        <th class="header" scope="col" width="10%">Font Color</th>
                                        <th class="header" scope="col" width="10%">Background</th>
                                        <th class="header" scope="col" width="20%">Hyperlinked Report</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $label_index = 0;
                                    foreach ($kpiLabel as $key => $row) {
                                        $label_index++;
                                        $lableList = $this->ModuleModel->getKPILabelList($module_id, $row->div_id);
                                    ?>
                                        <tr>
                                            <td width="10%">
                                                <input type="hidden" name="div_id[<?= $key; ?>]" value="<?= ($row->div_id); ?>">
                                                <input type="hidden" name="label_id[<?= $key; ?>]" value="<?= $lableList->Id ?>">
                                                <div class="form-group" style="display:inline-flex;">
                                                    <div class="m-checkbox-inline mt-1">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="label_status[<?= $key; ?>]" <?= (isset($lableList->div_status) && $lableList->div_status == 0 ? 'checked' : ''); ?>>

                                                            <span></span>
                                                        </label>
                                                    </div>
                                                    <!-- <?= ($row->div_id); ?> -->

                                                    <?php if (isset($row->element_type) && $row->element_type == 'Graph') : ?>
                                                        <select class="form-control m-input" name="report_type[<?= $key ?>]" style="width: 70%;margin-left: 10px;">
                                                            <option value="">Select Report Type</option>
                                                            <option value="1" <?= (isset($lableList->report_type) && $lableList->report_type == 1 ? 'selected' : ''); ?>>Form Report</option>
                                                            <option value="2" <?= (isset($lableList->report_type) && $lableList->report_type == 2 ? 'selected' : ''); ?>>Checksheet Report</option>
                                                        </select>
                                                    <?php endif; ?>
                                                    <?php if (isset($row->target_type) && $row->target_type == '1') : ?>
                                                        <input type="text" class="form-control m-input" name="target_val[<?= $key ?>]" value="<?= $lableList->target ?>" placeholder="<?= (!empty($row->div_id) && $row->div_id == 11 ? 'Target Hours' : 'Target'); ?>" style="width: 70%;margin-left: 10px;">
                                                    <?php endif; ?>
                                                    <?php if (isset($row->div_id) && $row->div_id == '28') : ?>
                                                        <input type="text" class="form-control m-input" name="default_val[<?= $key ?>]" value="<?= (isset($lableList->kpi_value) && !empty($lableList->kpi_value) ? $lableList->kpi_value : ''); ?>" placeholder="Default Value" style="width: 70%;margin-left: 10px;">
                                                    <?php endif; ?>

                                                </div>
                                            </td>
                                            <td width="20%">
                                                <input type="hidden" class="form-control m-input" value="<?= ucfirst($row->labels); ?>" name="default_name[]" disabled>
                                                <?php if (isset($row->div_id) && $row->div_id == '28') { ?>
                                                    <div class="form-group" style="display:inline-flex;">
                                                        <span style="margin-top: 7px;"><?= ucfirst($row->labels); ?></span>
                                                        <select class="form-control m-input" name="textalignment[<?= $key ?>]" style="width: 70%;margin-left: 10px;">
                                                            <option value="">Select Text Align</option>
                                                            <option value="left" <?= (isset($lableList->textalignment) && $lableList->textalignment == 'left' ? 'selected' : ''); ?>>Left</option>
                                                            <option value="center" <?= (isset($lableList->textalignment) && $lableList->textalignment == 'center' ? 'selected' : ''); ?>>Center</option>
                                                            <option value="right" <?= (isset($lableList->textalignment) && $lableList->textalignment == 'right' ? 'selected' : ''); ?>>Right</option>
                                                        </select>
                                                    </div>
                                                <?php } else if (isset($row->div_id) && $row->div_id == '30') { ?>
                                                    <div class="form-group" style="display:inline-flex;">
                                                        <span style="margin-top: 7px;"><?= ucfirst($row->labels); ?></span>
                                                        <input type="number" min="1" class="form-control m-input" name="default_val[<?= $key ?>]" value="<?= (isset($lableList->kpi_value) && !empty($lableList->kpi_value) ? $lableList->kpi_value : 1); ?>" placeholder="Multiple" style="width: 40%;">
                                                    </div>
                                                <?php } else { ?>
                                                    <span style="margin-top: 7px;"><?= ucfirst($row->labels); ?></span>
                                                <?php } ?>
                                                <?php if (isset($row->div_id) && $row->div_id == '32') { ?>
                                                    <?php $machinePlanned = $this->ModuleModel->getMachinePlannedHR($module_id, $lableList->Id, "N/A"); ?>
                                                    <div class="form-group" style="display:inline-flex;">
                                                        <input type="number" class="form-control m-input" name="machine_planned_hr" value="<?= (!empty($machinePlanned) ? $machinePlanned->total_hours : '0'); ?>" placeholder="machine planned hr" style="margin-left: 10px;">
                                                    </div>
                                                <?php } ?>
                                            </td>
                                            <td width="20%">
                                                <input type="text" class="form-control m-input" value="<?= $lableList->div_display_label; ?>" name="label_name[<?= $key; ?>]">
                                            </td>
                                            <td width="10%">
                                                <input type="number" class="form-control m-input" value="<?= ($lableList->div_order); ?>" name="label_order[<?= $key; ?>]">
                                            </td>
                                            <td width="10%">
                                                <input type="color" name="font_color[<?= $key; ?>]" value="<?= (!empty($lableList->font_color) ? $lableList->font_color : '#575962'); ?>">
                                            </td>
                                            <td width="10%">
                                                <input type="color" name="background[<?= $key; ?>]" value="<?= (!empty($lableList->background_color) ? $lableList->background_color : '#fdffff'); ?>">
                                            </td>
                                            <td width="20%">
                                                <input type="url" class="form-control m-input" value="<?= ($lableList->link_report); ?>" pattern="https?://.+" name="label_rul[<?= $key; ?>]">
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?= (!empty($moduleData) ? $moduleData->module_name : ''); ?> / Graph Label
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/updateModuleLabel'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive" id="divFilterTable" style="overflow-x: auto;max-height:550px;">

                            <table id="sample_6" class="table-bordered display nowrap" style="width:100%">
                                <thead id="graphHead">
                                    <tr>
                                        <th class="header" scope="col" width="15%">
                                            #Display Status
                                        </th>
                                        <th class="header" scope="col" width="25%">
                                            Default Label
                                        </th>
                                        <th class="header" scope="col" width="25%">
                                            Display Label
                                        </th>
                                        <th class="header" scope="col" width="10%">
                                            Display Order
                                        </th>
                                        <th class="header" scope="col" width="25%">
                                            Hyperlinked Report
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($mainLable as $key => $row) {
                                        $graphList = $this->ModuleModel->getKPILabelList($module_id, $row->div_id);
                                        if ($row->element_type == 'Graph') {
                                    ?>
                                            <tr>
                                                <td width="15%">
                                                    <input type="hidden" name="div_id[<?= $key; ?>]" value="<?= ($row->div_id); ?>">
                                                    <input type="hidden" name="label_id[<?= $key; ?>]" value="<?= $graphList->Id ?>">
                                                    <div class="form-group" style="display:inline-flex;">
                                                        <div class="m-checkbox-inline mt-1">
                                                            <label class="m-checkbox m-checkbox--brand">
                                                                <input type="checkbox" name="label_status[<?= $key; ?>]" <?= (isset($graphList->div_status) && $graphList->div_status == 0 ? 'checked' : ''); ?>>
                                                                <span></span>
                                                            </label>
                                                        </div><!-- <?= ($row->div_id); ?> -->

                                                        <?php if (isset($row->element_type) && $row->element_type == 'Graph') : ?>
                                                            <select class="form-control m-input" name="report_type[<?= $key ?>]" style="width: 70%;margin-left: 10px;">
                                                                <option value="">Select Report Type</option>
                                                                <option value="1" <?= (isset($graphList->report_type) && $graphList->report_type == 1 ? 'selected' : ''); ?>>Form Report</option>
                                                                <option value="2" <?= (isset($graphList->report_type) && $graphList->report_type == 2 ? 'selected' : ''); ?>>Checksheet Report</option>
                                                            </select>
                                                        <?php endif; ?>
                                                        <?php if (isset($row->target_type) && $row->target_type == '1') : ?>
                                                            <input type="text" class="form-control m-input" name="target_val[<?= $key ?>]" value="<?= $graphList->target ?>" placeholder="<?= (!empty($row->div_id) && $row->div_id == 11 ? 'Target Hours' : 'Target'); ?>" style="width: 70%;margin-left: 10px;">
                                                        <?php endif; ?>
                                                        <?php if (isset($row->div_id) && $row->div_id == '28') : ?>
                                                            <input type="text" class="form-control m-input" name="default_val[<?= $key ?>]" value="<?= (isset($graphList->kpi_value) && !empty($graphList->kpi_value) ? $graphList->kpi_value : ''); ?>" placeholder="Default Value" style="width: 70%;margin-left: 10px;">
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td width="25%">
                                                    <div class="form-group" style="display:inline-flex;width: 100%;">
                                                        <input type="hidden" class="form-control m-input" value="<?= ucfirst($row->labels); ?>" name="default_name[]" disabled>
                                                        <?php if (isset($row->div_id) && $row->div_id == '28') : ?>
                                                            <div class="form-group" style="display:inline-flex;">
                                                                <span style="margin-top: 7px;"><?= ucfirst($row->labels); ?></span>
                                                                <select class="form-control m-input" name="textalignment[<?= $key ?>]" style="width: 70%;margin-left: 10px;">
                                                                    <option value="">Select Text Align</option>
                                                                    <option value="left" <?= (isset($graphList->textalignment) && $graphList->textalignment == 'left' ? 'selected' : ''); ?>>Left</option>
                                                                    <option value="center" <?= (isset($graphList->textalignment) && $graphList->textalignment == 'center' ? 'selected' : ''); ?>>Center</option>
                                                                    <option value="right" <?= (isset($graphList->textalignment) && $graphList->textalignment == 'right' ? 'selected' : ''); ?>>Right</option>
                                                                </select>
                                                            </div>
                                                        <?php else : ?>
                                                            <span style="margin-top: 7px;width: 100%;overflow-x: auto;"><?= ucfirst($row->labels); ?></span>
                                                        <?php endif; ?>
                                                        <?php if (isset($row->div_id) && $row->div_id == '32') { ?>
                                                            <?php $machinePlanned = $this->ModuleModel->getMachinePlannedHR($module_id, $graphList->Id, "N/A"); ?>
                                                            <div class="form-group" style="display:inline-flex;">
                                                                <input type="number" class="form-control m-input" name="machine_planned_hr" value="<?= (!empty($machinePlanned) ? $machinePlanned->total_hours : '0'); ?>" placeholder="machine planned hr" style="margin-left: 10px;">
                                                            </div>
                                                        <?php } ?>
                                                        <?php if (isset($row->div_id) && $row->div_id == '13' || $row->div_id == '17' || $row->div_id == '20') : ?>
                                                            <select class="form-control m-input" name="graph_type[<?= $key ?>]" style="width: 70%;margin-left: 10px;">
                                                                <option value="bar" <?= (isset($graphList->graph_type) && $graphList->graph_type == 'bar' ? 'selected' : ''); ?>>Bar</option>
                                                                <option value="doughnut" <?= (isset($graphList->graph_type) && $graphList->graph_type == 'doughnut' ? 'selected' : ''); ?>>Doughnut</option>
                                                            </select>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td width="25%">
                                                    <input type="text" class="form-control m-input" value="<?= (!empty($graphList->div_display_label) ? $graphList->div_display_label : ''); ?>" name="label_name[<?= $key; ?>]">
                                                </td>
                                                <td width="10%">
                                                    <input type="number" class="form-control m-input" value="<?= ($graphList->div_order); ?>" name="label_order[<?= $key; ?>]">
                                                </td>
                                                <td width="25%">
                                                    <input type="url" class="form-control m-input" value="<?= ($graphList->link_report); ?>" pattern="https?://.+" name="label_rul[<?= $key; ?>]">
                                                </td>

                                                <!--  <td>
                                <input data-switch="true" class="moduleassign_status_change make-switch" rel="<?= $value->module_id; ?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if (isset($value->module_status) && $value->module_status == 0) { ?> checked="checked"  <?php } ?>  data-on-color="brand" > 
                            </td> -->

                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Sub Form Labels submitted
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/updateSubFormModuleLabel'); ?>">
                    <input type="hidden" name="report_type" value="submitted">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body pt-0">

                        <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th title="Field #2" width="5%">
                                        #Display Status
                                    </th>
                                    <th width="30%">
                                        Default Label
                                    </th>
                                    <th width="30%">
                                        Display Label
                                    </th>
                                    <th width="5%">
                                        Display Order
                                    </th>
                                    <th width="30%">
                                        Hyperlinked Report
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($subform_list as $key => $row) {
                                    $subFormUrl = site_url('admin/dashboard/formviaform/report/detailed/form/audits/') . $row->fvf_main_form_id . '?fvf_sub_form_id=' . $row->fvf_sub_form_id;
                                    $labelList = $this->SitefunctionIot->get_data_by_id("dashboard_div_reports_subforms", "module_id", $module_id, "*", array("fvf_sub_form_id" => $row->fvf_sub_form_id, "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
                                    // echo $this->db->last_query();
                                    // echo "<pre>";print_r($labelList);
                                ?>
                                    <tr>
                                        <td width="5%">
                                            <input type="hidden" name="label_id[]" value="<?= !empty($labelList) && $labelList->Id != '' ? $labelList->Id : ''; ?>">
                                            <input type="hidden" name="fvf_sub_form_id[<?= $key; ?>]" value="<?= $row->fvf_sub_form_id ?>">
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="label_status[<?= $key; ?>]" <?= !empty($labelList) && $labelList->div_status == 0 ? 'checked' : ''; ?>>
                                                    <span></span>
                                                </label>
                                            </div>
                                        </td>
                                        <td width="30%">
                                            <p><?= ucfirst($row->fvf_sub_form_name); ?></p>
                                            <input type="hidden" class="form-control m-input" value="<?= ucfirst($row->fvf_sub_form_name); ?>" name="default_name[]" disabled>
                                        </td>
                                        <td width="30%">
                                            <input type="text" class="form-control m-input" value="<?= !empty($labelList) && $labelList->div_display_label != '' ? $labelList->div_display_label : ''; ?>" name="label_name[]">
                                        </td>
                                        <td width="5%">
                                            <input type="number" class="form-control m-input" value="<?= !empty($labelList) && $labelList->div_order != '' ? $labelList->div_order : ''; ?>" name="label_order[]">
                                        </td>
                                        <td width="30%">
                                            <!-- $subFormUrl -->
                                            <input type="url" class="form-control m-input" value="<?= !empty($labelList) && $labelList->link_report != '' ? $labelList->link_report : $subFormUrl; ?>" pattern="https?://.+" name="label_rul[]">
                                        </td>
                                    <?php
                                }
                                    ?>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Sub Form Labels Not submitted
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/updateSubFormModuleLabel'); ?>">
                    <input type="hidden" name="report_type" value="notsubmitted">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body pt-0">
                        <table id="sample_3" class="table-bordered display nowrap" style="width:100%">
                            <thead style="  background: white !important;">
                                <tr>
                                    <th title="Field #2" width="5%">
                                        #Display Status
                                    </th>
                                    <th width="30%">
                                        Default Label
                                    </th>
                                    <th width="30%">
                                        Display Label
                                    </th>
                                    <th width="5%">
                                        Display Order
                                    </th>
                                    <th width="30%">
                                        Hyperlinked Report
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($not_audit_list as $key => $row) {
                                    $subFormUrl = site_url('admin/dashboard/formviaform/report/detailed/form/audits/') . $row->fvf_main_form_id . '?fvf_sub_form_id=' . $row->fvf_sub_form_id;
                                    $labelList = $this->SitefunctionIot->get_data_by_id("dashboard_div_reports_subforms", "module_id", $module_id, "*", array("fvf_sub_form_id" => $row->fvf_sub_form_id, "deleted_at" => "0000-00-00 00:00:00"), "", "", "", "row");
                                ?>
                                    <tr>
                                        <td width="5%">
                                            <input type="hidden" name="label_id[]" value="<?= !empty($labelList) && $labelList->Id != '' ? $labelList->Id : ''; ?>">
                                            <input type="hidden" name="fvf_sub_form_id[<?= $key; ?>]" value="<?= $row->fvf_sub_form_id ?>">
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="label_status[<?= $key; ?>]" <?= !empty($labelList) && $labelList->div_status == 0 ? 'checked' : ''; ?>>
                                                    <span></span>
                                                </label>
                                            </div>
                                        </td>
                                        <td width="30%">
                                            <p><?= ucfirst($row->fvf_sub_form_name); ?></p>
                                            <input type="hidden" class="form-control m-input" value="<?= ucfirst($row->fvf_sub_form_name); ?>" name="default_name[]" disabled>

                                        </td>
                                        <td width="30%">
                                            <input type="text" class="form-control m-input" value="<?= !empty($labelList) && $labelList->div_display_label != '' ? $labelList->div_display_label : ''; ?>" name="label_name[]">
                                        </td>
                                        <td width="5%">
                                            <input type="number" class="form-control m-input" value="<?= !empty($labelList) && $labelList->div_order != '' ? $labelList->div_order : ''; ?>" name="label_order[]">
                                        </td>
                                        <td width="30%">
                                            <!-- $subFormUrl -->
                                            <input type="url" class="form-control m-input" value="<?= !empty($labelList) && $labelList->link_report != '' ? $labelList->link_report : $subFormUrl; ?>" pattern="https?://.+" name="label_rul[]">
                                        </td>
                                    <?php
                                }
                                    ?>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Form Closure MTTR subforms KPI
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/updateSubFormModuleLabel'); ?>">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="report_type" value="form_closure">
                    <div class="m-portlet__body pt-0">
                        <table id="sample_4" class="table-bordered display nowrap" style="width:100%">
                            <thead style="background: white !important;">
                                <tr>
                                    <th title="Field #2" width="5%">
                                        #Display Status
                                    </th>
                                    <th width="30%">
                                        Default Label
                                    </th>
                                    <th width="30%">
                                        Display Label
                                    </th>
                                    <th width="5%">
                                        Display Order
                                    </th>
                                    <th width="30%">
                                        Hyperlinked Report
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($subFormClosure as $key => $row) {
                                    $subFormUrl = site_url('admin/dashboard/formviaform/report/detailed/form/audits/') . $row->fvf_main_form_id . '?fvf_sub_form_id=' . $row->fvf_sub_form_id;
                                ?>
                                    <tr>
                                        <td width="5%">
                                            <input type="hidden" name="label_id[]" value="<?= $row->Id ?>">
                                            <input type="hidden" name="fvf_sub_form_id[]" value="<?= $row->fvf_sub_form_id ?>">
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="label_status[<?= $key; ?>]" <?= (isset($row->div_status) && $row->div_status == 0 ? 'checked' : ''); ?>>
                                                    <span></span>
                                                </label>
                                            </div>

                                        </td>
                                        <td width="30%">
                                            <p><?= ucfirst($row->fvf_sub_form_name); ?></p>
                                            <input type="hidden" class="form-control m-input" value="<?= ucfirst($row->fvf_sub_form_name); ?>" name="default_name[]" disabled>

                                        </td>
                                        <td width="30%">
                                            <input type="text" class="form-control m-input" value="<?= $row->div_display_label; ?>" name="label_name[]">
                                        </td>
                                        <td width="5%">
                                            <input type="number" class="form-control m-input" value="<?= ($row->div_order); ?>" name="label_order[]">
                                        </td>
                                        <td width="30%">
                                            <!-- $subFormUrl -->
                                            <input type="url" class="form-control m-input" value="<?= (isset($row->link_report) && !empty($row->link_report) ? $row->link_report : $subFormUrl); ?>" pattern="https?://.+" name="label_rul[]">
                                        </td>
                                    <?php
                                }
                                    ?>
                                    </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Task Closure MTTR subforms
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/updateSubFormModuleLabel'); ?>">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="report_type" value="task_closure">
                    <div class="m-portlet__body pt-0">
                        <table id="sample_5" class="table-bordered display nowrap" style="width:100%">
                            <thead style="background: white !important;">
                                <tr>
                                    <th title="Field #2" width="5%">
                                        #Display Status
                                    </th>
                                    <th width="30%">
                                        Default Label
                                    </th>
                                    <th width="30%">
                                        Display Label
                                    </th>
                                    <th width="5%">
                                        Display Order
                                    </th>
                                    <th width="30%">
                                        Hyperlinked Report
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($subTaskClosure as $key => $row) {
                                    $subFormUrl = site_url('admin/dashboard/formviaform/report/detailed/form/audits/') . $row->fvf_main_form_id . '?fvf_sub_form_id=' . $row->fvf_sub_form_id;
                                ?>
                                    <tr>
                                        <td width="5%">
                                            <input type="hidden" name="label_id[]" value="<?= $row->Id ?>">
                                            <input type="hidden" name="fvf_sub_form_id[]" value="<?= $row->fvf_sub_form_id ?>">
                                            <div class="m-checkbox-inline mt-1">
                                                <label class="m-checkbox m-checkbox--brand">
                                                    <input type="checkbox" name="label_status[<?= $key; ?>]" <?= (isset($row->div_status) && $row->div_status == 0 ? 'checked' : ''); ?>>
                                                    <span></span>
                                                </label>
                                            </div>
                                        </td>
                                        <td width="30%">
                                            <p><?= ucfirst($row->fvf_sub_form_name); ?></p>
                                            <input type="hidden" class="form-control m-input" value="<?= ucfirst($row->fvf_sub_form_name); ?>" name="default_name[]" disabled>

                                        </td>
                                        <td width="30%">
                                            <input type="text" class="form-control m-input" value="<?= $row->div_display_label; ?>" name="label_name[]">
                                        </td>
                                        <td width="5%">
                                            <input type="number" class="form-control m-input" value="<?= ($row->div_order); ?>" name="label_order[]">
                                        </td>
                                        <td width="30%">
                                            <!-- $subFormUrl -->
                                            <input type="url" class="form-control m-input" value="<?= (isset($row->link_report) && !empty($row->link_report) ? $row->link_report : $subFormUrl); ?>" pattern="https?://.+" name="label_rul[]">
                                        </td>
                                    <?php
                                }
                                    ?>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        KPI basis on answer drop down MainForm
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); 
            ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/addDynamicOptionLabel'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="report_type" value="mainform">
                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive">
                            <table id="sample_one_1" class="table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="5%">Status</th>
                                        <th>MainForm</th>
                                        <th>Question</th>
                                        <th>Option</th>
                                        <th>KPI Label</th>
                                        <th>Order</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($option_kpi) && $option_kpi != false) {
                                        $k_counter = 0; ?>
                                        <?php foreach ($option_kpi as $key => $row) :
                                            $k_counter++;
                                            $question = $this->ModuleModel->getMainFormQue($row->fvf_main_form_id);
                                            $questionOption = $this->ModuleModel->getFormQueOption($row->fvf_main_field_id);
                                        ?>
                                            <tr>
                                                <td style="text-align: center;" width="5%">
                                                    <input type="hidden" name="id[<?= $key ?>]" value="<?= $row->id; ?>">
                                                    <div class="form-group m-checkbox-inline mt-1">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="kpi_status[<?= $key ?>]" <?= (isset($row->kpi_status) && $row->kpi_status == 1 ? 'checked' : ''); ?>>
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="functionGetQuestion(this,'<?= $k_counter; ?>')" name="fvf_main_form_id[<?= $key ?>]">
                                                        <option>Select MainForm</option>
                                                        <?php if (!empty($formList) && $formList != false) : ?>
                                                            <?php foreach ($formList as $f_key => $f_row) : ?>
                                                                <option value="<?= $f_row->fvf_main_form_id; ?>" <?= (isset($row->fvf_main_form_id) && $row->fvf_main_form_id == $f_row->fvf_main_form_id ? "selected" : ''); ?>><?= $f_row->fvf_main_form_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="functionGetOption(this,'<?= $k_counter; ?>')" id="fvf_main_field_id_<?= $k_counter; ?>" name="fvf_main_field_id[<?= $key ?>]">
                                                        <option>Select MainForm Question</option>
                                                        <?php if (!empty($question) && $question != false) : ?>
                                                            <?php foreach ($question as $q_key => $q_row) : ?>
                                                                <option value="<?= $q_row->fvf_main_field_id; ?>" <?= (isset($row->fvf_main_field_id) && $row->fvf_main_field_id == $q_row->fvf_main_field_id ? "selected" : ''); ?>><?= $q_row->fvf_main_field_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" name="fvf_main_field_option_id[<?= $key ?>]" id="fvf_main_field_option_id_<?= $k_counter; ?>">
                                                        <option>Select Option</option>
                                                        <?php if (!empty($questionOption) && $questionOption != false) : ?>
                                                            <?php foreach ($questionOption as $o_key => $o_row) : ?>
                                                                <option value="<?= $o_row->fvf_main_field_option_id; ?>" <?= (isset($row->fvf_main_field_option_id) && $row->fvf_main_field_option_id == $o_row->fvf_main_field_option_id ? "selected" : ''); ?>><?= $o_row->fvf_main_field_option_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control m-input" value="<?= (isset($row->kpi_label) && $row->kpi_label != '' ? $row->kpi_label : ''); ?>" name="kpi_label[<?= $key ?>]">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control m-input" value="<?= (isset($row->kpi_order) && $row->kpi_order != '' ? $row->kpi_order : ''); ?>" name="kpi_order[<?= $key ?>]">
                                                </td>
                                                <td style="display: flex;" width="5%">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="<?= !empty($row->id) ? $row->id : ''; ?>" data-rel="checkboxOptionTable"></i>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td style="text-align: center;" width="5%">
                                                <input type="hidden" name="id[]" value="">
                                                <div class="form-group m-checkbox-inline mt-1">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="kpi_status[]">
                                                        <span></span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="functionGetQuestion(this)" name="fvf_main_form_id[]">
                                                    <option>Select MainForm</option>
                                                    <?php if (!empty($formList) && $formList != false) : ?>
                                                        <?php foreach ($formList as $f_key => $f_row) : ?>
                                                            <option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="functionGetOption(this)" id="fvf_main_field_id_0" name="fvf_main_field_id[]">
                                                    <option>Select MainForm Question</option>
                                                    <?php if (!empty($question) && $question != false) : ?>
                                                        <?php foreach ($question as $q_key => $q_row) : ?>
                                                            <option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" name="fvf_main_field_option_id[]" id="fvf_main_field_option_id_0">
                                                    <option>Select Option</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control m-input" value="" name="kpi_label[]">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control m-input" value="" name="kpi_order[]">
                                            </td>
                                            <td style="display: flex;" width="5%">
                                                <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="" data-rel="checkboxOptionTable"></i> -->
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <button type="button" class="btn btn-white tableRowClone" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value</button>
                                        &nbsp; &nbsp;
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        KPI basis on answer drop down SubForm
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); 
            ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/addDynamicOptionLabel'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="report_type" value="subform">
                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive">
                            <table id="sample_one_2" class="table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="5%">Status</th>
                                        <th>MainForm</th>
                                        <th>SubForm</th>
                                        <th>Question</th>
                                        <th>Option</th>
                                        <th>KPI Label</th>
                                        <th>Order</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($option_kpi_sub) && $option_kpi_sub != false) {
                                        $u_counter = 0; ?>
                                        <?php foreach ($option_kpi_sub as $key => $row) :
                                            $u_counter++;
                                            $subformList = $this->ModuleModel->getMainFormWiseSubForm($row->fvf_main_form_id);
                                            $question = $this->ModuleModel->getSubFormQue($row->fvf_sub_form_id);
                                            $questionOption = $this->ModuleModel->getSubFormQueOption($row->fvf_sub_field_id);
                                        ?>
                                            <tr>
                                                <td style="text-align: center;" width="5%">
                                                    <input type="hidden" name="id[<?= $key ?>]" value="<?= $row->id; ?>">
                                                    <div class="form-group m-checkbox-inline mt-1">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="kpi_status[<?= $key ?>]" <?= (isset($row->kpi_status) && $row->kpi_status == 1 ? 'checked' : ''); ?>>
                                                            <span></span>
                                                        </label>
                                                    </div>

                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="functiongetSubForm(this,'<?= $u_counter; ?>')" name="fvf_main_form_id[<?= $key ?>]">
                                                        <option>Select MainForm</option>
                                                        <?php if (!empty($formList) && $formList != false) : ?>
                                                            <?php foreach ($formList as $f_key => $f_row) : ?>
                                                                <option value="<?= $f_row->fvf_main_form_id; ?>" <?= (isset($row->fvf_main_form_id) && $row->fvf_main_form_id == $f_row->fvf_main_form_id ? "selected" : ''); ?>><?= $f_row->fvf_main_form_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="functionGetSubField(this,'<?= $u_counter; ?>')" id="fvf_sub_form_id_<?= $u_counter; ?>" name="fvf_sub_form_id[]">
                                                        <option>Select SubForm </option>
                                                        <?php if (!empty($subformList) && $subformList != false) : ?>
                                                            <?php foreach ($subformList as $qs_key => $qs_row) : ?>
                                                                <option value="<?= $qs_row->fvf_sub_form_id; ?>" <?= (isset($row->fvf_sub_form_id) && $row->fvf_sub_form_id == $qs_row->fvf_sub_form_id ? "selected" : ''); ?>><?= $qs_row->fvf_sub_form_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="functionGetSubFormOption(this,'<?= $u_counter; ?>')" id="fvf_sub_field_id_<?= $u_counter; ?>" name="fvf_sub_field_id[]">
                                                        <option>Select SubForm Question</option>
                                                        <?php if (!empty($question) && $question != false) : ?>
                                                            <?php foreach ($question as $q_key => $q_row) : ?>
                                                                <option value="<?= $q_row->fvf_sub_field_id; ?>" <?= (isset($row->fvf_sub_field_id) && $row->fvf_sub_field_id == $q_row->fvf_sub_field_id ? "selected" : ''); ?>><?= $q_row->fvf_sub_field_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" name="fvf_sub_field_option_id[]" id="fvf_sub_field_option_id_<?= $u_counter; ?>">
                                                        <option>Select Option</option>
                                                        <?php if (!empty($questionOption) && $questionOption != false) : ?>
                                                            <?php foreach ($questionOption as $o_key => $o_row) : ?>
                                                                <option value="<?= $o_row->fvf_sub_field_option_id; ?>" <?= (isset($row->fvf_sub_field_option_id) && $row->fvf_sub_field_option_id == $o_row->fvf_sub_field_option_id ? "selected" : ''); ?>><?= $o_row->fvf_sub_field_option_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control m-input" value="<?= (isset($row->kpi_label) && $row->kpi_label != '' ? $row->kpi_label : ''); ?>" name="kpi_label[<?= $key ?>]">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control m-input" value="<?= (isset($row->kpi_order) && $row->kpi_order != '' ? $row->kpi_order : ''); ?>" name="kpi_order[<?= $key ?>]">
                                                </td>
                                                <td style="display: flex;" width="5%">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="<?= !empty($row->id) ? $row->id : ''; ?>" data-rel="checkboxOptionTable"></i>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td style="text-align: center;" width="5%">
                                                <input type="hidden" name="id[]" value="">
                                                <div class="form-group m-checkbox-inline mt-1">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="kpi_status[]">
                                                        <span></span>
                                                    </label>
                                                </div>

                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="functiongetSubForm(this)" name="fvf_main_form_id[]">
                                                    <option>Select MainForm</option>
                                                    <?php if (!empty($formList) && $formList != false) : ?>
                                                        <?php foreach ($formList as $f_key => $f_row) : ?>
                                                            <option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="functionGetSubField(this)" id="fvf_sub_form_id_0" name="fvf_sub_form_id[]">
                                                    <option>Select SubForm </option>
                                                    <?php if (!empty($question) && $question != false) : ?>
                                                        <?php foreach ($question as $q_key => $q_row) : ?>
                                                            <option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="functionGetSubFormOption(this)" id="fvf_sub_field_id_0" name="fvf_sub_field_id[]">
                                                    <option>Select MainForm Question</option>
                                                    <?php if (!empty($question) && $question != false) : ?>
                                                        <?php foreach ($question as $q_key => $q_row) : ?>
                                                            <option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" name="fvf_sub_field_option_id[]" id="fvf_sub_field_option_id_0">
                                                    <option>Select Option</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control m-input" value="" name="kpi_label[]">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control m-input" value="" name="kpi_order[]">
                                            </td>
                                            <td style="display: flex;" width="5%">
                                                <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="" data-rel="checkboxOptionTable"></i> -->
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <button type="button" class="btn btn-white SubFormtableRowClone" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;">
                                            <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value
                                        </button>
                                        &nbsp; &nbsp;
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>

    <!-- Answer SummationKPI basis of MainForm -->
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Answer Summation KPI basis of MainForm
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); 
            ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/addMainFormQueKpi'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="report_type" value="mainform">
                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive">
                            <table id="summationKPI_form" class="table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="5%">Status</th>
                                        <th>MainForm</th>
                                        <th>Question</th>
                                        <th>KPI Label</th>
                                        <th>Order</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($mainformKpi) && $mainformKpi != false) {
                                        $l_counter = 0;
                                        foreach ($mainformKpi as $mkey => $mfrow) {
                                            $l_counter++; ?>
                                            <tr>
                                                <td style="text-align: center;" width="5%">
                                                    <input type="hidden" name="id[]" value="<?= $mfrow->id; ?>">
                                                    <div class="form-group m-checkbox-inline mt-1">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="kpi_status[]" <?= (isset($mfrow->kpi_status) && $mfrow->kpi_status == 1 ? 'checked' : ''); ?>>
                                                            <span></span>
                                                        </label>
                                                    </div>

                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="functionGetNumberQuestion(this,'<?= $l_counter; ?>')" name="fvf_main_form_id[]">
                                                        <option>Select MainForm</option>
                                                        <?php if (!empty($formList) && $formList != false) : ?>
                                                            <?php foreach ($formList as $f_key => $f_row) : ?>
                                                                <option value="<?= $f_row->fvf_main_form_id; ?>" <?= (isset($mfrow->fvf_main_form_id) && $mfrow->fvf_main_form_id == $f_row->fvf_main_form_id ? "selected" : ''); ?>><?= $f_row->fvf_main_form_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" id="fvf_main_que_id_<?= $l_counter; ?>" name="fvf_main_field_id[]">
                                                        <option>---Select Question---</option>
                                                        <?php if (!empty($mainformQuestionList) && $mainformQuestionList != false) : ?>
                                                            <?php foreach ($mainformQuestionList as $q_key => $q_row) : ?>
                                                                <option value="<?= $q_row->fvf_main_field_id; ?>" <?= (isset($mfrow->fvf_main_field_id) && $mfrow->fvf_main_field_id == $q_row->fvf_main_field_id ? "selected" : ''); ?>><?= $q_row->fvf_main_field_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control m-input" value="<?= (!empty($mfrow) && $mfrow->kpi_label != '' ? $mfrow->kpi_label : ''); ?>" name="kpi_label[]">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control m-input" value="<?= (!empty($mfrow) && $mfrow->kpi_order != '' ? $mfrow->kpi_order : ''); ?>" name="kpi_order[]">
                                                </td>
                                                <td style="display: flex;" width="5%">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="<?= !empty($mfrow->id) ? $mfrow->id : ''; ?>" data-rel="checkboxOptionTable"></i>
                                                </td>
                                            </tr>

                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td style="text-align: center;" width="5%">
                                                <input type="hidden" name="id[]" value="">
                                                <div class="form-group m-checkbox-inline mt-1">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="kpi_status[]">
                                                        <span></span>
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="functionGetNumberQuestion(this)" name="fvf_main_form_id[]">
                                                    <option>Select MainForm</option>
                                                    <?php if (!empty($formList) && $formList != false) : ?>
                                                        <?php foreach ($formList as $f_key => $f_row) : ?>
                                                            <option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" id="fvf_main_que_id_0" name="fvf_main_field_id[]">
                                                    <option>---Select Question---</option>
                                                    <?php if (!empty($question) && $question != false) : ?>
                                                        <?php foreach ($question as $q_key => $q_row) : ?>
                                                            <option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control m-input" value="" name="kpi_label[]">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control m-input" value="" name="kpi_order[]">
                                            </td>
                                            <td style="display: flex;" width="5%">
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <button type="button" class="btn btn-white TableRowMainFormClone" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;">
                                            <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value
                                        </button> &nbsp;&nbsp;
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Answer Summation KPI basis of Subform
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); 
            ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/addMainFormQueKpi'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="report_type" value="subform">
                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive">
                            <table id="summationKPIsubForm" class="table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="5%">Status</th>
                                        <th>MainForm</th>
                                        <th>SubForm</th>
                                        <th>Question</th>
                                        <th>KPI Label</th>
                                        <th>Order</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($subformKpi) && $subformKpi != false) {
                                        $l_counter = 0;
                                        foreach ($subformKpi as $skey => $sfrow) {
                                            $l_counter++;
                                            $subFormList = $this->ModuleModel->getMainFormWiseSubForm($sfrow->fvf_main_form_id);
                                            $subFormque = $this->ModuleModel->getSubFormQue($sfrow->fvf_sub_form_id, "Number");

                                    ?>
                                            <tr>
                                                <td style="text-align: center;" width="5%">
                                                    <input type="hidden" name="id[]" value="<?= $sfrow->id; ?>">
                                                    <div class="form-group m-checkbox-inline mt-1">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="kpi_status[]" <?= (isset($sfrow->kpi_status) && $sfrow->kpi_status == 1 ? 'checked' : ''); ?>>
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="functionGetSubFormList(this,'<?= $l_counter; ?>')" name="fvf_main_form_id[]">
                                                        <option>Select MainForm</option>
                                                        <?php if (!empty($formList) && $formList != false) : ?>
                                                            <?php foreach ($formList as $f_key => $f_row) : ?>
                                                                <option value="<?= $f_row->fvf_main_form_id; ?>" <?= (isset($sfrow->fvf_main_form_id) && $sfrow->fvf_main_form_id == $f_row->fvf_main_form_id ? "selected" : ''); ?>><?= $f_row->fvf_main_form_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" id="fvf_subform_id_<?= $l_counter; ?>" onchange="functionToGetSubFormQuestion(this,'<?= $l_counter; ?>')" name="fvf_subform_id[]">
                                                        <option value="">---Select SubForm--</option>
                                                        <?php if (!empty($subFormList) && $subFormList != false) : ?>
                                                            <?php foreach ($subFormList as $sk => $sv) : ?>
                                                                <option value="<?= $sv->fvf_sub_form_id; ?>" <?= (!empty($sfrow->fvf_sub_form_id) && $sfrow->fvf_sub_form_id == $sv->fvf_sub_form_id ? 'selected' : ''); ?>><?= $sv->fvf_sub_form_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input" id="fvf_subformque_id_<?= $l_counter; ?>" name="fvf_sub_field_id[]">
                                                        <option>---Select Question---</option>
                                                        <?php if (!empty($subFormque) && $subFormque != false) : ?>
                                                            <?php foreach ($subFormque as $sqk => $sqv) : ?>
                                                                <option value="<?= $sqv->fvf_sub_field_id; ?>" <?= (!empty($sfrow->fvf_sub_field_id) && $sfrow->fvf_sub_field_id == $sqv->fvf_sub_field_id ? 'selected' : '') ?>><?= $sqv->fvf_sub_field_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control m-input" value="<?= (!empty($sfrow) && $sfrow->kpi_label != '' ? $sfrow->kpi_label : ''); ?>" name="kpi_label[]">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control m-input" value="<?= (!empty($sfrow) && $sfrow->kpi_order != '' ? $sfrow->kpi_order : ''); ?>" name="kpi_order[]">
                                                </td>
                                                <td style="display: flex;" width="5%">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="<?= !empty($sfrow->id) ? $sfrow->id : ''; ?>" data-rel="checkboxOptionTable"></i>
                                                </td>
                                            </tr>

                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td style="text-align: center;" width="5%">
                                                <input type="hidden" name="id[]" value="">
                                                <div class="form-group m-checkbox-inline mt-1">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="kpi_status[]">
                                                        <span></span>
                                                    </label>
                                                </div>

                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="functionGetSubFormList(this)" name="fvf_main_form_id[]">
                                                    <option>Select MainForm</option>
                                                    <?php if (!empty($formList) && $formList != false) : ?>
                                                        <?php foreach ($formList as $f_key => $f_row) : ?>
                                                            <option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" id="fvf_subform_id_0" onchange="functionToGetSubFormQuestion(this)" name="fvf_subform_id[]">
                                                    <option value="">---Select SubForm--</option>

                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input" id="fvf_subformque_id_0" name="fvf_sub_field_id[]">
                                                    <option>---Select Question---</option>

                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control m-input" value="" name="kpi_label[]">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control m-input" value="" name="kpi_order[]">
                                            </td>
                                            <td style="display: flex;" width="5%">
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <button type="button" class="btn btn-white tableSubFormSummation" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;">
                                            <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value
                                        </button> &nbsp; &nbsp;
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Answer Graphs of Main Form
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); 
            ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/addMainFormQuestionGraph'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <!-- <input type="hidden" name="report_type" value="subform" > -->
                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive">
                            <table id="summationGraphMainForm" class="table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="5%">Status</th>
                                        <th>MainForm</th>
                                        <th>Question</th>
                                        <th>Graph Label</th>
                                        <th>Order</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($mainform_graph) && $mainform_graph != false) {
                                        $l_counter = 0;
                                        $j_count = 0;
                                        foreach ($mainform_graph as $mfkey => $mfrow) {
                                            $l_counter++;
                                            $mainForm_que = $this->ModuleModel->getMainFormQue($mfrow->fvf_main_form_id, "Number");
                                            $main_que = array();
                                            if (!empty($mfrow->fvf_main_form_fields_id) && $mfrow->fvf_main_form_fields_id != '') {
                                                $main_que = explode(",", $mfrow->fvf_main_form_fields_id);
                                            }
                                    ?>
                                            <tr>
                                                <td style="text-align: center;" width="5%">
                                                    <input type="hidden" name="id[]" value="<?= $mfrow->id; ?>">
                                                    <div class="form-group m-checkbox-inline mt-1">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="kpi_status[]" <?= (isset($mfrow->graph_status) && $mfrow->graph_status == 1 ? 'checked' : ''); ?>>
                                                            <span></span>
                                                        </label>
                                                    </div>

                                                </td>
                                                <td>
                                                    <select class="form-control m-input" onchange="graphQuestion(this,'<?= $l_counter; ?>')" name="fvf_main_form_id[]">
                                                        <option>Select MainForm</option>
                                                        <?php if (!empty($formList) && $formList != false) : ?>
                                                            <?php foreach ($formList as $f_key => $f_row) : ?>
                                                                <option value="<?= $f_row->fvf_main_form_id; ?>" <?= (!empty($mfrow->fvf_main_form_id) && $mfrow->fvf_main_form_id == $f_row->fvf_main_form_id ? 'selected' : ''); ?>><?= $f_row->fvf_main_form_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input m-select2 DynamicSelect2" id="fvf_main_form_que_id_<?= $l_counter; ?>" name="fvf_main_form_que[<?= $j_count; ?>][]" multiple>
                                                        <option>---Select Question---</option>
                                                        <?php if (!empty($mainForm_que) && $mainForm_que != false) : ?>
                                                            <?php foreach ($mainForm_que as $mfqk => $mfq_v) : ?>
                                                                <option value="<?= $mfq_v->fvf_main_field_id; ?>" <?= (!empty($main_que) && in_array($mfq_v->fvf_main_field_id, $main_que) ? 'selected' : ''); ?>><?= $mfq_v->fvf_main_field_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control m-input" value="<?= (!empty($mfrow) && $mfrow->graph_label != '' ? $mfrow->graph_label : ''); ?>" name="kpi_label[]">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control m-input" value="<?= (!empty($mfrow) && $mfrow->graph_order != '' ? $mfrow->graph_order : ''); ?>" name="kpi_order[]">
                                                </td>
                                                <td style="display: flex;" width="5%">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="<?= !empty($mfrow->id) ? $mfrow->id : ''; ?>" data-rel="checkboxOptionTable"></i>
                                                </td>
                                            </tr>

                                        <?php $j_count++;
                                        }
                                    } else { ?>
                                        <tr>
                                            <td style="text-align: center;" width="5%">
                                                <input type="hidden" name="id[]" value="">
                                                <div class="form-group m-checkbox-inline mt-1">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="kpi_status[]">
                                                        <span></span>
                                                    </label>
                                                </div>

                                            </td>
                                            <td>
                                                <select class="form-control m-input" onchange="graphQuestion(this)" name="fvf_main_form_id[]">
                                                    <option>Select MainForm</option>
                                                    <?php if (!empty($formList) && $formList != false) : ?>
                                                        <?php foreach ($formList as $f_key => $f_row) : ?>
                                                            <option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input m-select2 DynamicSelect2" id="fvf_main_form_que_id_0" name="fvf_main_form_que[0][]" multiple>
                                                    <option>---Select Question---</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control m-input" value="" name="kpi_label[]">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control m-input" value="" name="kpi_order[]">
                                            </td>
                                            <td style="display: flex;" width="5%">
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <button type="button" class="btn btn-white tbl_graph_add_row" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;">
                                            <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value
                                        </button>
                                        &nbsp;&nbsp;
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile bg-white  rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Tag Based Graph
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php //$this->load->view("layout/flash_messages"); 
            ?>
            <div id="questionListFilter">
                <form method="post" action="<?= site_url('admin/module/ModuleController/storeTagGraphLabel'); ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <div class="m-portlet__body pt-0">
                        <div class="table-responsive">
                            <table id="taggraphTable" class="table-bordered display nowrap" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th width="5%">Status</th>
                                        <th>Tags</th>
                                        <th>Graph Label</th>
                                        <th>Order</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($tag_base_graph) && $tag_base_graph != false) {
                                        foreach ($tag_base_graph as $mfkey => $graph_row) {
                                    ?>
                                            <tr>
                                                <td style="text-align: center;" width="5%">
                                                    <input type="hidden" name="id[]" value="<?= $graph_row->id; ?>">
                                                    <div class="form-group m-checkbox-inline mt-1">
                                                        <label class="m-checkbox m-checkbox--brand">
                                                            <input type="checkbox" name="graph_status[]" <?= (isset($graph_row->graph_status) && $graph_row->graph_status == "1" ? "checked" : ''); ?>>
                                                            <span></span>
                                                        </label>
                                                    </div>

                                                </td>
                                                <td>
                                                    <select class="form-control m-input" name="global_tag_id[]">
                                                        <option value="">Select Tags</option>
                                                        <?php if (!empty($global_tag) && $global_tag != false) : ?>
                                                            <?php foreach ($global_tag as $f_key => $globaltags) : ?>
                                                                <option value="<?= $globaltags->global_tag_id; ?>" <?= (!empty($globaltags->global_tag_id) && $graph_row->global_tag_id == $globaltags->global_tag_id ? 'selected' : ''); ?>><?= $globaltags->global_tag_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control m-input" value="<?= (!empty($graph_row) && $graph_row->graph_label != '' ? $graph_row->graph_label : ''); ?>" name="graph_label[]">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control m-input" value="<?= (!empty($graph_row) && $graph_row->graph_order != '' ? $graph_row->graph_order : ''); ?>" name="graph_order[]">
                                                </td>
                                                <td style="display: flex;" width="5%">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-id="<?= !empty($graph_row->id) ? $graph_row->id : ''; ?>" data-rel="checkboxOptionTable"></i>
                                                </td>
                                            </tr>

                                        <?php $j_count++;
                                        }
                                    } else { ?>
                                        <tr>
                                            <td style="text-align: center;" width="5%">
                                                <input type="hidden" name="id[]" value="">
                                                <div class="form-group m-checkbox-inline mt-1">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" name="graph_status[]">
                                                        <span></span>
                                                    </label>
                                                </div>

                                            </td>
                                            <td>
                                                <select class="form-control m-input" name="global_tag_id[]">
                                                    <option value="">Select Tags</option>
                                                    <?php if (!empty($global_tag) && $global_tag != false) : ?>
                                                        <?php foreach ($global_tag as $f_key => $globaltags) : ?>
                                                            <option value="<?= $globaltags->global_tag_id; ?>"><?= $globaltags->global_tag_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                    </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control m-input" value="" name="graph_label[]">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control m-input" value="" name="graph_order[]">
                                            </td>
                                            <td style="display: flex;" width="5%">
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                        <button type="button" class="btn btn-white taggraphTableNewRow" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;">
                                            <img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value
                                        </button> &nbsp; &nbsp;
                                        <input class="btn btn-success m-btn" type="submit" name="submit" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#summationGraphMainForm').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#summationKPI_form').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#summationKPIsubForm').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_2').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_3').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_4').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_5').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_6').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_one_1').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_one_2').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#taggraphTable').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.moduleassign_status_change', function(e, state) {

        var status = e.target.checked;
        var module_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';

        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleStatusChange',
            data: {
                status: status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.moduledashboard_status_change', function(e, state) {

        var status = e.target.checked;
        var module_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';

        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        $.ajax({
            type: 'POST',
            url: site_url + 'admin/module/ModuleController/moduleDashboardStatusChange',
            data: {
                status: status,
                module_id: module_id,
                'csrf_token': csrf_token
            },
            success: function(data) {
                location.reload();
            }
        });
    });
    $(".DynamicSelect2").select2();
</script>
<script type="text/javascript">
    <?php if (!empty($option_kpi)) { ?>
        var i_countar = "<?= count($option_kpi); ?>";
    <?php } else { ?>
        var i_countar = 0;
    <?php } ?>
    $(".tableRowClone").click(function() {
        i_countar++;
        var row_html = '<tr>' +
            '<td style="text-align: center;" width="5%">' +
            '<input type="hidden" name="id[]" value="" >' +
            '<div class="form-group m-checkbox-inline pb-4">' +
            '<label class="m-checkbox m-checkbox--brand">' +
            '<input type="checkbox" name="kpi_status[]">' +
            '<span></span>' +
            '</label>' +
            '</div>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="functionGetQuestion(this,' + i_countar + ')" name="fvf_main_form_id[]">' +
            '<option>Select MainForm</option>' +
            '<?php if (!empty($formList) && $formList != false) : ?><?php foreach ($formList as $f_key => $f_row) : ?><option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="functionGetOption(this,' + i_countar + ')" id="fvf_main_field_id_' + i_countar + '" name="fvf_main_field_id[]">' +
            '<option>Select MainForm Question</option>' +
            '<?php if (!empty($question) && $question != false) : ?><?php foreach ($question as $q_key => $q_row) : ?><option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" name="fvf_main_field_option_id[]" id="fvf_main_field_option_id_' + i_countar + '">' +
            '<option>Select Option</option>' +
            '</select>' +
            '</td>' +
            '<td><input type="text" class="form-control m-input" value="" name="kpi_label[]"></td>' +
            '<td><input type="number" class="form-control m-input" value="" name="kpi_order[]"></td>' +
            '<td style="display: flex;" width="5%">' +
            '<img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="removeCloneRow" data-rel="checkboxOptionTable" width="16px" style="cursor:pointer; margin-left: 8px;" />' +
            '</td>' +
            '</tr>';
        $("#sample_one_1").append(row_html);

    });
    $("#sample_one_1").on('click', '.removeCloneRow', function() {
        // alert("deleted?");
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                deletetblOption(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });
    <?php if (!empty($mainformKpi)) { ?>
        var q_countar = "<?= count($mainformKpi); ?>";
    <?php } else { ?>
        var q_countar = 0;
    <?php } ?>
    $(".TableRowMainFormClone").click(function() {
        q_countar++;
        var rowData = '<tr>' +
            '<td style="text-align: center;" width="5%">' +
            '<input type="hidden" name="id[]" value="">' +
            '<div class="m-checkbox-inline mb-5">' +
            '<label class="m-checkbox m-checkbox--brand">' +
            '<input type="checkbox" name="kpi_status[]">' +
            '<span></span>' +
            '</label>' +
            '</div>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="functionGetNumberQuestion(this,' + q_countar + ')" name="fvf_main_form_id[]">' +
            '<option>Select MainForm</option>' +
            '<?php if (!empty($formList) && $formList != false) : ?><?php foreach ($formList as $f_key => $f_row) : ?><option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" id="fvf_main_que_id_' + q_countar + '" name="fvf_main_field_id[]">' +
            '<option>---Select Question---</option>' +
            '<?php if (!empty($question) && $question != false) : ?><?php foreach ($question as $q_key => $q_row) : ?><option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td><input type="text" class="form-control m-input" value="" name="kpi_label[]"></td>' +
            '<td><input type="number" class="form-control m-input" value="" name="kpi_order[]"></td>' +
            '<td style="display: flex;" width="5%">' +
            '<img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="removeCloneRow mt-3" data-id="" data-rel="checkboxOptionTable" width="16px" style="cursor:pointer; margin-left: 8px;" />' +
            '</td>' +
            '</tr>';

        $("#summationKPI_form").append(rowData);
    });
    $("#summationKPI_form").on('click', '.removeCloneRow', function() {
        // alert("deleted?");
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                deleteMainFormFieldKPI(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function deleteMainFormFieldKPI(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/deleteMainFromKPI",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }
    <?php if (!empty($option_kpi)) { ?>
        var y_countar = "<?= count($option_kpi); ?>";
    <?php } else { ?>
        var y_countar = 0;
    <?php } ?>
    $(".SubFormtableRowClone").click(function() {
        y_countar++;
        var row_html = '<tr>' +
            '<td style="text-align: center;" width="5%">' +
            '<input type="hidden" name="id[]" value="">' +
            '<div class="m-checkbox-inline pb-4">' +
            '<label class="m-checkbox m-checkbox--brand">' +
            '<input type="checkbox" name="kpi_status[]">' +
            '<span></span>' +
            '</label>' +
            '</div>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="functiongetSubForm(this,' + y_countar + ')" name="fvf_main_form_id[]">' +
            '<option>Select MainForm</option>' +
            '<?php if (!empty($formList) && $formList != false) : ?><?php foreach ($formList as $f_key => $f_row) : ?><option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="functionGetSubField(this,' + y_countar + ')" id="fvf_sub_form_id_' + y_countar + '" name="fvf_sub_form_id[]">' +
            '<option>Select SubForm</option>' +
            '<?php if (!empty($question) && $question != false) : ?><?php foreach ($question as $q_key => $q_row) : ?><option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="functionGetSubFormOption(this,' + y_countar + ')" id="fvf_sub_field_id_' + y_countar + '" name="fvf_sub_field_id[]">' +
            '<option>Select MainForm Question</option>' +
            '<?php if (!empty($question) && $question != false) : ?><?php foreach ($question as $q_key => $q_row) : ?><option value="<?= $q_row->fvf_main_field_id; ?>"><?= $q_row->fvf_main_field_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" name="fvf_sub_field_option_id[]" id="fvf_sub_field_option_id_' + y_countar + '">' +
            '<option>Select Option</option>' +
            '</select>' +
            '</td>' +
            '<td><input type="text" class="form-control m-input" value="" name="kpi_label[]"></td>' +
            '<td><input type="number" class="form-control m-input" value="" name="kpi_order[]"></td>' +
            '<td style="display: flex;" width="5%">' +
            '<img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="removeCloneRow mt-3" data-rel="checkboxOptionTable" width="16px" style="cursor:pointer; margin-left: 8px;" />' +
            '</td>' +
            '</tr>';


        $("#sample_one_2").append(row_html);

    });
    $("#sample_one_2").on('click', '.removeCloneRow', function() {
        // alert("deleted?");
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                deletetblOption(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function deletetblOption(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/deletetblOption",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }

    function functionGetQuestion(field, ids = "0") {

        var fvf_main_field_option_id = "#fvf_main_field_option_id_" + ids;
        var fvf_main_field_id = "#fvf_main_field_id_" + ids;
        $(fvf_main_field_option_id).find('option').remove();
        $(fvf_main_field_option_id).append($("<option></option>").attr("value", '').text("---Select Option---"));
        var fvf_main_form_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/getQuestionList",
            type: 'GET',
            data: {
                fvf_main_form_id: fvf_main_form_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_main_field_id).find('option').remove();
                $(fvf_main_field_id).append($("<option></option>").attr("value", '').text("---Select Question---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_main_field_id).append($("<option></option>")
                            .attr("value", value.fvf_main_field_id)
                            .text(value.fvf_main_field_name));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }

    function functionGetOption(field, ids = "0") {
        var fvf_main_field_option_id = "#fvf_main_field_option_id_" + ids;
        var fvf_main_field_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/getQuestionOptionList",
            type: 'GET',
            data: {
                fvf_main_field_id: fvf_main_field_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_main_field_option_id).find('option').remove();
                $(fvf_main_field_option_id).append($("<option></option>").attr("value", '').text("---Select Option---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_main_field_option_id).append($("<option></option>")
                            .attr("value", value.fvf_main_field_option_id)
                            .text(value.fvf_main_field_option_name));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
    // subforms data
    function functiongetSubForm(field, ids = "0") {
        // alert("subform lodded");
        var fvf_sub_field_option_id = "#fvf_sub_field_option_id_" + ids;
        var fvf_sub_field_id = "#fvf_sub_field_id_" + ids;
        var fvf_sub_form_id = "#fvf_sub_form_id_" + ids;

        $(fvf_sub_field_id).find('option').remove();
        $(fvf_sub_field_id).append($("<option></option>").attr("value", '').text("---Select Question---"));

        $(fvf_sub_field_option_id).find('option').remove();
        $(fvf_sub_field_option_id).append($("<option></option>").attr("value", '').text("---Select Option---"));

        var fvf_main_form_id = $(field).val();
        // alert(fvf_main_form_id);
        $.ajax({
            url: site_url + "admin/module/ModuleController/getSubFormList",
            type: 'GET',
            data: {
                fvf_main_form_id: fvf_main_form_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_sub_form_id).find('option').remove();
                $(fvf_sub_form_id).append($("<option></option>").attr("value", '').text("---Select Subform---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_sub_form_id).append($("<option></option>")
                            .attr("value", value.fvf_sub_form_id)
                            .text(value.fvf_sub_form_name));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }

    function functionGetSubField(field, ids = "0") {
        var fvf_sub_field_id = "#fvf_sub_field_id_" + ids;
        var fvf_sub_field_option_id = "#fvf_sub_field_option_id_" + ids;
        $(fvf_sub_field_option_id).find('option').remove();
        $(fvf_sub_field_option_id).append($("<option></option>").attr("value", '').text("---Select Option---"));

        var fvf_sub_form_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/getSubFormQuestionList",
            type: 'GET',
            data: {
                fvf_sub_form_id: fvf_sub_form_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_sub_field_id).find('option').remove();
                $(fvf_sub_field_id).append($("<option></option>").attr("value", '').text("---Select Question---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_sub_field_id).append($("<option></option>")
                            .attr("value", value.fvf_sub_field_id)
                            .text(value.fvf_sub_field_name));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }

    function functionGetSubFormOption(field, ids = "0") {
        var fvf_sub_field_option_id = "#fvf_sub_field_option_id_" + ids;
        var fvf_sub_field_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/getSubQuestionOptionList",
            type: 'GET',
            data: {
                fvf_sub_field_id: fvf_sub_field_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_sub_field_option_id).find('option').remove();
                $(fvf_sub_field_option_id).append($("<option></option>").attr("value", '').text("---Select Option---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_sub_field_option_id).append($("<option></option>")
                            .attr("value", value.fvf_sub_field_option_id)
                            .text(value.fvf_sub_field_option_name));
                    });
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

<script type="text/javascript">
    function functionGetNumberQuestion(field, ids = "0") {
        var fvf_main_que_id = "#fvf_main_que_id_" + ids;
        var fvf_main_form_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/getFieldList",
            type: 'GET',
            data: {
                fvf_main_form_id: fvf_main_form_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_main_que_id).find('option').remove();
                $(fvf_main_que_id).append($("<option></option>").attr("value", '').text("---Select Question---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_main_que_id).append($("<option></option>")
                            .attr("value", value.fvf_main_field_id)
                            .text(value.fvf_main_field_name));
                    });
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
<!-- SubForm Summation -->
<script type="text/javascript">
    <?php if (!empty($subformKpi)) { ?>
        var g_countar = "<?= count($subformKpi); ?>";
    <?php } else { ?>
        var g_countar = 0;
    <?php } ?>
    $(".tableSubFormSummation").click(function() {
        g_countar++;
        var htmlRowData = '<tr>' +
            '<td style="text-align: center;" width="5%">' +
            '<input type="hidden" name="id[]" value="">' +
            '<div class="m-checkbox-inline pb-4">' +
            '<label class="m-checkbox m-checkbox--brand">' +
            '<input type="checkbox" name="kpi_status[]">' +
            '<span></span>' +
            '</label>' +
            '</div>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="functionGetSubFormList(this,' + g_countar + ')" name="fvf_main_form_id[]">' +
            '<option>Select MainForm</option>' +
            '<?php if (!empty($formList) && $formList != false) : ?><?php foreach ($formList as $f_key => $f_row) : ?><option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" id="fvf_subform_id_' + g_countar + '" onchange="functionToGetSubFormQuestion(this,' + g_countar + ')" name="fvf_subform_id[]">' +
            '<option value="">---Select SubForm--</option>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" id="fvf_subformque_id_' + g_countar + '" name="fvf_sub_field_id[]">' +
            '<option>---Select Question---</option>' +
            '</select>' +
            '</td>' +
            '<td><input type="text" class="form-control m-input" value="" name="kpi_label[]"></td>' +
            '<td><input type="number" class="form-control m-input" value="" name="kpi_order[]"></td>' +
            '<td style="display: flex;" width="5%">' +
            '<img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="removeCloneRow mt-3" data-rel="checkboxOptionTable" width="16px" style="cursor:pointer; margin-left: 8px;" />' +
            '</td>' +
            '</tr>';
        $("#summationKPIsubForm").append(htmlRowData);
    });
    $("#summationKPIsubForm").on('click', '.removeCloneRow', function() {
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                deleteMainFormFieldKPI(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function functionGetSubFormList(field, ids = "0") {
        var fvf_subform_id = "#fvf_subform_id_" + ids;
        var fvf_main_form_id = $(field).val();
        $(fvf_subform_id).find('option').remove();
        $(fvf_subform_id).append($("<option></option>").attr("value", '').text("---Select Question---"));

        $.ajax({
            url: site_url + "admin/module/ModuleController/getSubFormList",
            type: 'GET',
            data: {
                fvf_main_form_id: fvf_main_form_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_subform_id).find('option').remove();
                $(fvf_subform_id).append($("<option></option>").attr("value", '').text("---Select Subform---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_subform_id).append($("<option></option>").attr("value", value.fvf_sub_form_id).text(value.fvf_sub_form_name));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }

    function functionToGetSubFormQuestion(field, ids = "0") {
        var fvf_sub_field_id = "#fvf_subformque_id_" + ids;
        // var fvf_sub_field_option_id = "#fvf_sub_field_option_id_"+ids;
        // $(fvf_sub_field_option_id).find('option').remove();
        // $(fvf_sub_field_option_id).append($("<option></option>").attr("value",'').text("---Select Option---"));

        var fvf_sub_form_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/getSubFormNumberQuestionList",
            type: 'GET',
            data: {
                fvf_sub_form_id: fvf_sub_form_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_sub_field_id).find('option').remove();
                $(fvf_sub_field_id).append($("<option></option>").attr("value", '').text("---Select Question---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_sub_field_id).append($("<option></option>")
                            .attr("value", value.fvf_sub_field_id)
                            .text(value.fvf_sub_field_name));
                    });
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

<!-- graph Summation -->
<script type="text/javascript">
    <?php if (!empty($mainform_graph)) { ?>
        var gl_countar = "<?= count($mainform_graph); ?>";
        var ii_countar = "<?= count($mainform_graph); ?>";
    <?php } else { ?>
        var gl_countar = 0;
        var ii_countar = 0;
    <?php } ?>
    $(".tbl_graph_add_row").click(function() {
        gl_countar++;
        var htmlRowData = '<tr>' +
            '<td style="text-align: center;" width="5%">' +
            '<input type="hidden" name="id[]" value="">' +
            '<div class="m-checkbox-inline pb-4">' +
            '<label class="m-checkbox m-checkbox--brand">' +
            '<input type="checkbox" name="kpi_status[]">' +
            '<span></span>' +
            '</label>' +
            '</div>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" onchange="graphQuestion(this,' + gl_countar + ')" name="fvf_main_form_id[]">' +
            '<option>Select MainForm</option>' +
            '<?php if (!empty($formList) && $formList != false) : ?><?php foreach ($formList as $f_key => $f_row) : ?><option value="<?= $f_row->fvf_main_form_id; ?>"><?= $f_row->fvf_main_form_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input m-select2 DynamicSelect2" id="fvf_main_form_que_id_' + gl_countar + '" name="fvf_main_form_que[' + ii_countar + '][]" multiple>' +
            '<option>---Select Question---</option>' +
            '</select>' +
            '</td>' +
            '<td><input type="text" class="form-control m-input" value="" name="kpi_label[]"></td>' +
            '<td><input type="number" class="form-control m-input" value="" name="kpi_order[]"></td>' +
            '<td style="display: flex;" width="5%">' +
            '<img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="removeCloneRow mt-3" data-rel="checkboxOptionTable" width="16px" style="cursor:pointer; margin-left: 8px;" />' +
            '</td>' +
            '</tr>';
        $("#summationGraphMainForm").append(htmlRowData);
        // $(".DynamicSelect2").select2();
        console.log('#fvf_main_form_que_id_' + gl_countar);
        $('#fvf_main_form_que_id_' + gl_countar).select2();
        ii_countar++;
    });
    $("#summationGraphMainForm").on('click', '.removeCloneRow', function() {
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                mainform_graph_delete(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function mainform_graph_delete(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/deleteMainformGraph",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }

    function graphQuestion(field, ids = "0") {
        var fvf_main_form_que_id = "#fvf_main_form_que_id_" + ids;
        var fvf_main_form_id = $(field).val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/getFieldList",
            type: 'GET',
            data: {
                fvf_main_form_id: fvf_main_form_id
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(fvf_main_form_que_id).find('option').remove();
                $(fvf_main_form_que_id).append($("<option></option>").attr("value", '').text("---Select Question---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(fvf_main_form_que_id).append($("<option></option>")
                            .attr("value", value.fvf_main_field_id)
                            .text(value.fvf_main_field_name));
                    });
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
<script type="text/javascript">
    // taggraphTableNewRow
    $(".taggraphTableNewRow").click(function() {
        var htmlRowData = '<tr>' +
            '<td style="text-align: center;" width="5%">' +
            '<input type="hidden" name="id[]" value="">' +
            '<div class="m-checkbox-inline pb-4">' +
            '<label class="m-checkbox m-checkbox--brand">' +
            '<input type="checkbox" name="graph_status[]">' +
            '<span></span>' +
            '</label>' +
            '</div>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input" name="global_tag_id[]">' +
            '<option value="">Select Tags</option>' +
            '<?php if (!empty($global_tag) && $global_tag != false) : ?><?php foreach ($global_tag as $f_key => $globaltags) : ?><option value="<?= $globaltags->global_tag_id; ?>"><?= $globaltags->global_tag_name; ?></option><?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td><input type="text" class="form-control m-input" value="" name="graph_label[]"></td>' +
            '<td><input type="number" class="form-control m-input" value="" name="graph_order[]"></td>' +
            '<td style="display: flex;" width="5%">' +
            '<img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="removeCloneRow mt-3" data-rel="checkboxOptionTable" width="16px" style="cursor:pointer; margin-left: 8px;" />' +
            '</td>' +
            '</tr>';

        $("#taggraphTable").append(htmlRowData);
    });
    $("#taggraphTable").on('click', '.removeCloneRow', function() {
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                tagBaseGraphDelete(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function tagBaseGraphDelete(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/deleteTagBaseGraph",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }
</script>