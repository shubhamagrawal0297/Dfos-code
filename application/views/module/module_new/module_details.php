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

    .dt-buttons {
        right: 0px !important;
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
    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <!-- <a href="<?= site_url() ?>admin/module/edit/<?= $module_id ?>" class="btn btn-secondary mb-2">Back</a> -->
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Module Details - <?= $module_details->module_name ?>
                    </h3>
                </div>
            </div>
        </div>
        <!-- @maulik@22012025 ## module details changes  -->
        <div class="m-portlet__body">
            <form id="module_details_form" action="<?= site_url('admin/module/details/storeDetails'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?= $module_id ?>">
                <input type="hidden" name="module_details_id" value="<?= $module_data->id ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label for="consultant_email">Key Account Manager Mail</label>
                            <!-- @Nilesh@21042026## replace  Consultant Email  to Key Account Manager Mail -->
                            <input class="form-control form-control-inline" type="email" id="consultant_email" name="consultant_email" value="<?= $module_data->consultant_name ?? '' ?>" placeholder="Enter Email" autocomplete="off" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="po_number">PO Number</label>
                            <input class="form-control form-control-inline" type="text" id="po_number" name="po_number" value="<?= $module_data->po_number ?? '' ?>" placeholder="Enter Amount" autocomplete="off" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="start_date">Project Live Date</label>
                            <input class="form-control form-control-inline" type="text" id="start_date" name="start_date" value="<?= isset($module_data->start_date) && $module_data->start_date ? date('d/m/Y', strtotime($module_data->start_date)) : date('d/m/Y', strtotime(CURRENT_DATETIME)); ?>" autocomplete="off" required> <!-- @kiran@07102025 - datepicker change date format -->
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
                            <select id="amc_month" name="amc_month" class="form-control form-control-inline" required>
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
                            <input class="form-control form-control-inline" type="number" id="amc_amount" name="amc_amount" value="<?= $module_data->amc_amount ?? '' ?>" placeholder="Enter Number" autocomplete="off" required>
                        </div>
                        <div class="col-md-3 mt-3 form-group">
                            <label for="company_spoc_1">Company SPOC 1</label>
                            <input class="form-control form-control-inline" type="email" id="company_spoc_1" name="company_spoc_1" value="<?= $module_data->company_spoc1 ?? '' ?>" placeholder="Enter Email" autocomplete="off" required>
                        </div>
                        <div class="col-md-3 mt-3 form-group">
                            <label for="company_spoc_2">Created On</label>
                            <input class="form-control form-control-inline" type="text" name="created_on" value="<?= isset($module_data->created_at) && $module_data->created_at ? date('d/m/Y', strtotime($module_data->created_at)) : date('d/m/Y', strtotime(CURRENT_DATETIME)); ?>" autocomplete="off" disabled required>
                        </div>

                        <!-- @kiran@03092024 -->
                        <div class="col-md-3 mt-3 form-group">
                            <label>Module Type</label>
                            <select id="amc_module_type" name="amc_module_type" class="form-control form-control-inline" required>
                                <option value=""></option>
                                <option value="Live" <?= ($module_data->amc_module_type == 'Live') ? 'selected' : '' ?>>Live</option>
                                <!-- @Nilesh@05052026##remove extra & Internal module type add UAT & Draft -->
                                <option value="Extra" <?= ($module_data->amc_module_type == 'Extra') ? 'selected' : '' ?>>Extra</option>
                                <option value="Internal" <?= ($module_data->amc_module_type == 'Internal') ? 'selected' : '' ?>>Internal</option>
                                <!-- <option value="UAT" <?= ($module_data->amc_module_type == 'UAT') ? 'selected' : '' ?>>UAT</option> -->
                                <option value="Draft" <?= ($module_data->amc_module_type == 'Draft') ? 'selected' : '' ?>>Draft</option>
                                <!-- @end@nilesh -->
                            </select>
                        </div>
                        <div class="col-md-3 mt-3 form-group">
                            <label for="company_spoc_2">Last AMC received on</label>
                            <input class="form-control form-control-inline" type="text" id="last_amc_date" name="last_amc_date" value="<?= isset($module_data->last_amc_date) && $module_data->last_amc_date ? date('d/m/Y', strtotime($module_data->last_amc_date)) : date('d/m/Y', strtotime(CURRENT_DATETIME)); ?>" autocomplete="off" required> <!-- @kiran@07102025 - datepicker change date format -->

                        </div>
                        <!--End @kiran@03092024 -->

                        <!-- //@kiran@01042025#moduledetailnewrow -->
                        <div class="col-md-3 mt-3 form-group">
                            <label>Attachment File</label>
                            <input type="file" name="attachment_file" class="form-control form-control-inline" value="" <?= !$module_data ? 'required' : ''; ?> />
                            <?php
                            if ($module_data && $module_data->attachment_file):
                                $filePath = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $module_data->attachment_file_path;
                                echo "<a href='{$filePath}' target='_blank' rel='noopener noreferrer'>View file</a>";
                            endif;
                            ?>
                        </div>
                        <!-- @kiran@24042025 - Improvement - Allow Multiple attachment 2 upload in module details -->
                        <div class="col-md-3 mt-3 form-group">
                            <label>Attachment File 2</label>
                            <input type="file" name="attachment_file2" class="form-control form-control-inline" value="" />
                            <?php
                            if ($module_data && $module_data->attachment_file2):
                                $filePath = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $module_data->attachment_file2_path;
                                echo "<a href='{$filePath}' target='_blank' rel='noopener noreferrer'>View file</a>";
                            endif;
                            ?>
                        </div>
                        <!-- end -->
                        <div class="col-md-3 mt-3 form-group">
                            <label>Financial Year</label>
                            <select id="financial_year" name="financial_year" class="form-control form-control-inline" required>
                                <option value="">Select Financial Year</option>
                                <?php
                                $currentYear = date('Y');
                                $currentMonth = date('m');
                                $fyStartYear = ($currentMonth < 4) ? $currentYear - 1 : $currentYear;
                                // Generate last 7 financial years
                                for ($i = 0; $i < 7; $i++) {
                                    $fyYear = $fyStartYear - $i;
                                    $fyDisplay = $fyYear . '-' . substr($fyYear + 1, 2);
                                    $selected = $module_data && $module_data->financial_year == $fyDisplay ? 'selected' : '';
                                    echo '<option value="' . $fyDisplay . '" ' . $selected . '>' . $fyDisplay . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <!-- end -->
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn default btn-success">Submit</button>
                                <a href="<?= site_url(); ?>admin/module/details/<?= $module_id; ?>" class="btn default btn-secondary ">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- //@kiran@01042025#moduledetailnewrow -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Consultant Email</th>
                        <th>PO Number</th>
                        <th>Project Live Date</th>
                        <th>Client Name</th>
                        <th>Location</th>
                        <th>Tag 1</th>
                        <th>Tag 2</th>
                        <th>Project Type</th>
                        <th>Project Status</th>
                        <th>Link To Design Document</th>
                        <th>Display Text</th>
                        <th>Link Availability</th>
                        <th>Design Document Status</th>
                        <th>Communication Log Status</th>
                        <th>AMC Month</th>
                        <th>AMC Amount</th>
                        <th>Company SPOC 1</th>
                        <th>Company SPOC 2</th>
                        <th>Module Type</th>
                        <th>Last AMC received on</th>
                        <th>Attachment File</th>
                        <th>Attachment File 2</th>
                        <th>Financial Year</th>
                        <!-- <th>Expiring Soon</th> //@kiran@08102025 - 396353 - License expiring message flashing on Module and correction of date format for Project Detail -->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list as $row): ?>
                        <tr>
                            <td>
                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a title="Edit" class="dropdown-item" href="<?= site_url(); ?>admin/module/details/<?= $row->module_id; ?>?module_details_id=<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        <a title="Delete" class="dropdown-item" href="<?= site_url(); ?>admin/module/details/storeDetails/delete/<?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                    </div>
                                </div>
                                <!-- <a href="<?= site_url(); ?>admin/module/details/<?= $row->module_id; ?>?module_details_id=<?= $row->id; ?>">
                                    <i class="flaticon-edit-1 editIcon"></i>
                                </a>
                                <a href="<?= site_url(); ?>admin/module/details/storeDetails/delete/<?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')">
                                    <i class="fa fa-trash-o deleteIcon"></i>
                                </a> -->
                            </td>
                            <td><?= $row->consultant_name; ?></td>
                            <td><?= $row->po_number; ?></td>
                            <td><?= $row->start_date; ?></td>
                            <td><?= $row->client_name; ?></td>
                            <td><?= $row->location; ?></td>
                            <td><?= $row->tag1; ?></td>
                            <td><?= $row->tag2; ?></td>
                            <td><?= $row->project_type; ?></td>
                            <td><?= $row->project_status; ?></td>
                            <td><?= $row->link_design_document; ?></td>
                            <td><?= $row->display_text; ?></td>
                            <td><?= $row->link_availability; ?></td>
                            <td><?= $row->design_document_status; ?></td>
                            <td><?= isset($row->communication_log_status) ? $row->communication_log_status : ''; ?></td>
                            <td><?= $row->amc_month; ?></td>
                            <td><?= $row->amc_amount; ?></td>
                            <td><?= $row->company_spoc1; ?></td>
                            <td><?= $row->company_spoc2; ?></td>
                            <td><?= $row->amc_module_type; ?></td>
                            <td><?= $row->last_amc_date; ?></td>
                            <td><?= $row->attachment_file ? '<a href="' . site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $row->attachment_file_path . '" target="_blank" rel="noopener noreferrer">View File</a>' : '' ?></td>
                            <td><?= $row->attachment_file2 ? '<a href="' . site_url() . IMAGES_UPLOAD_DISPLAY_PATH . $row->attachment_file2_path . '" target="_blank" rel="noopener noreferrer">View File</a>' : '' ?></td>
                            <td><?= $row->financial_year; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- end -->
</div>

<div id="link_design_document" style="display: none;">
    <div class="col-md-3">
        <label for="link">Link</label>
        <input class="form-control form-control-inline" type="text" id="link" name="link" value="" placeholder="Enter URL" autocomplete="off" required>
    </div>

</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }

    /* Clean up button margins */
    button.dt-button.buttons-excel {
        margin-left: 0;
        /* margin-bottom: 0.5rem !important; */
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
}
</style>
<!-- @end -->
<script type="text/javascript">
    
    //@kiran@07102025 - datepicker change date format
    $('#start_date').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true,
        orientation: "bottom auto"
    });
    $("#last_amc_date").datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true,
        orientation: "bottom auto"
    });
    //end@kiran
    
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
        placeholder: "Select Communication Log Status",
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

<script type="text/javascript">
    $('#sample_1').dataTable({
        "bSort": false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
        buttons: [{
            extend: 'excelHtml5',
            text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
            titleAttr: 'Excel',
            exportOptions: {
                columns: ':not(:last-child)' // Exclude last column (usually actions)
            }
        }],
        "language": {
            "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        "drawCallback": function(settings) {
            $(".company_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1] // Make the last column unsortable
        }]
    });
</script>