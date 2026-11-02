<?php $this->load->view("layout/header"); ?>
<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<style>
    .action-switch {
        float: right;
        margin-top: -50px;
    }
    #data_file { padding: 8px;}
    div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table.dataTable.no-footer { border-bottom: none !important;}
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @bhavesh -->
    <?php $this->load->view('digital_twin_new/materials/digital_twin_material_submenu'); ?>
    <!-- End Sub header @bhavesh -->

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Add SKU</h3>
                </div>
                <!-- <div class="action-switch">
                    <a href="<?= site_url('admin/digital-twin-new/materials'); ?>" class="btn btn-secondary">Back</a>
                </div> -->
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/material/type/store">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <?php if (isset($materialtype_id)) { ?>
                    <input type="hidden" name="materialtype_id" value="<?= $materialtype_id; ?>">
                <?php } ?>
                <input type="hidden" name="plant_id" value="<?= $PLANT_ID; ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">SKU</label>
                                <input placeholder="Enter SKU" class="form-control m-input" type="text" value="<?= isset($materialtype_id) ? $edit_data->material_type : ''; ?>" name="material_type" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">SKU Code</label>
                                <input placeholder="Enter SKU Code" class="form-control m-input" type="text" value="<?= isset($materialtype_id) ? $edit_data->material_sku_code : ''; ?>" name="material_sku_code" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Material Unit</label>
                                <select class="form-control" name="material_unit" id="unit_in_sect" required>
                                    <option value=""></option>
                                    <?php foreach ($material_units as $key => $value) { ?>
                                        <option value="<?= $value->name; ?>" <?= isset($materialtype_id) && $value->name == $edit_data->material_unit ? "selected" : ""; ?>><?= $value->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Min</label>
                                <input placeholder="Enter Min" class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->min_weight : ''; ?>" name="min_weight">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-6">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Max</label>
                                <input placeholder="Enter Max" class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->max_weight : ''; ?>" name="max_weight">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Target</label>
                                <input placeholder="Enter Target" class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->target : ''; ?>" name="target">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">SG Max</label>
                                <input placeholder="Enter SG Max" class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->sg_max : ''; ?>" name="sg_max">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Map Sub Sku</label>
                                <!-- @maulik@17072024 -show mapped sub sku selected -->
                                <select class="form-control" name="sub_sku_map[]" id="sub_sku_map" multiple>
                                    <option value=""></option>
                                    <?php 
                                    // Extract the IDs of the selected sub SKUs for easy comparison
                                    $selected_ids = array_map(function($sku) {
                                        return $sku->materialsubsku_id;
                                    }, $selected_sub_sku);

                                    foreach ($sub_sku_list as $key => $value) { 
                                        $selected = in_array($value->materialsubsku_id, $selected_ids) ? 'selected' : '';
                                        ?>
                                        <option value="<?= $value->materialsubsku_id; ?>" <?= $selected ?>><?= $value->material_sub_sku . '-' . $value->material_sub_sku_code; ?></option>
                                    <?php
                                    } ?>
                                </select>
                                <!-- end@maulik -->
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
                                <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/material/type'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if (isset($materialtype_id)) { ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th title="Field #2">Sub SKU </th>
                        <th title="Field #2">Sub SKU Code</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($selected_sub_sku) && $selected_sub_sku != '') {
                        foreach ($selected_sub_sku as $key => $value) {
                    ?>
                            <tr>
                                <td><?= $value->material_sub_sku; ?></td>
                                <td><?= $value->material_sub_sku_code; ?></td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php } ?>

    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Data Bulk Upload</h3>
                </div>
            </div>
            <div>
                <p id="textId" style="font-size: 16px;text-align:right; display:none;color:darkblue;">
                    Data Inserted Successfully
                </p>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php if ($this->session->flashdata('success_csv')) { ?>
                <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                    <?php echo $this->session->flashdata('success_csv'); ?>
                </div>
            <?php }
            if ($this->session->flashdata('error_csv')) { ?>
                <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                    <?php echo $this->session->flashdata('error_csv'); ?>
                </div>
            <?php } ?>
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/material/type/upload" id="InsertReport" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">File</label>
                                <input class="form-control m-input" type="file" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" id="data_file" name="data_file" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="button" onclick="window.location.href='<?php echo base_url(); ?>sample_csv/material_upload.xlsx'" download="" class="btn btn-secondary downloadBtn" style="margin-top: 30px;"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                        </div>
                    </div>
                    <!-- <a style="margin-left:32px;" href="<?php echo base_url(); ?>sample_csv/material_upload.xlsx" download="">Download sample file</a> -->
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success record">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!-- <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div> -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>

                        <th title="Field #2">
                            SKU
                        </th>

                        <th title="Field #2">
                            SKU Code
                        </th>
                        <th>
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($materialtype_list) && $materialtype_list != '') {
                        foreach ($materialtype_list as $key => $value) {
                    ?>
                            <tr>
                                <td>
                                    <?= $value->material_type; ?>
                                </td>
                                <td>
                                    <?= $value->material_sku_code; ?>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item" href="<?= site_url(); ?>admin/material/type?materialtype_id=<?= $value->materialtype_id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                            <?php //@Nilesh@16102026##-Material type delete uses the same confirm popup as workflow delete ?>
                                            <a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="<?= site_url(); ?>admin/material/type/delete/<?= $value->materialtype_id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                            <a class="dropdown-item mapMaterial" rel="<?= $value->materialtype_id; ?>" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Edit"> Module Map </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-materialmodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map Material
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="material-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- @Nilesh@22012026# mobile responsive css  -->
<style>
    div.dt-buttons{
        right: 0 !important;
    }
    @media (max-width: 767px) {
        /* Make the DataTable Search bar full width on mobile */
        .dataTables_filter {
            text-align: left !important;
            width: 100%;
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

        /* Stack the Excel button and Search bar */
        .dt-buttons {
            width: 100%;
            justify-content: center;
            display: block;
            float: left !important;
        }
        
        /* Ensure the table doesn't break the container */
        .dataTables_wrapper {
            overflow-x: auto;
        }

        #sample_1_wrapper{
            margin-top: 0px;
        }
        button.dt-button.buttons-excel{
            margin-left: 0;
            margin-bottom: 0.5rem !important;
        }
        div.dt-buttons{
            float: left !important;
            text-align: left !important;
        }
        .md-filter{
            position: relative !important;
            margin-left:0px !important;
            margin-top:8px !important;
        }
        .dataTables_wrapper .dataTables_filter input{
            width: 100% !important;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
    }
</style>
<!-- #end -->
<script type="text/javascript">
    $("#sub_sku_map").select2();
    $('#sample_1').dataTable({
        "bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        order: [],
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
    $(document).on('click', '.resetFilter', function() {
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            "bSort":false,
            "ordering": false,
            dom: 'fBrtlip',
            order: [],
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel'
                },
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });
    });

    $('#sample_2').dataTable({
        "bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        order: [],
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel'
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
    $(document).on('click', '.resetFilter', function() {
        $('#sample_2').DataTable().destroy();

        $("#sample_2").DataTable({
            "bSort":false,
            "ordering": false,
            dom: 'fBrtlip',
            order: [],
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel'
                },
            ],
            "language": {
                "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });
    });


    $(document).on("click", ".mapMaterial", function() {
        var material_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/material/materialController/skuMapView',
            data: {
                material_id: material_id
            },
            success: function(data) {
                $(".material-mapassigndiv").html(data);
                $('#map-materialmodel').modal('toggle');
            }
        });
    });
</script>

<!-- #Maulik@23-01-2024 -->
<script type="text/javascript">
    $("#unit_in_sect").select2({
        placeholder: "Select Material Unit"
    });
    $("#sub_sku_map").select2({
        placeholder: "Select Map Sub Sku"
    });
</script>
<!-- end -->
<?php //@Nilesh@16102026##-Load the shared confirm popup for material type delete ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>