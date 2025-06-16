<?php $this->load->view("layout/header"); ?>
<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<style>
    #sample_1 > thead, #sample_2 > thead{ background-color: #fff;}
    .action-switch {
        float: right;
        margin-top: -50px;
    }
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
                    <h3 class="m-portlet__head-text">Add SUB SKU</h3>
                </div>
                <!-- <div class="action-switch">
                    <a href="<?= site_url('admin/digital-twin-new/materials'); ?>" class="btn btn-secondary">Back</a>
                </div> -->
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/material/subsku/store">
                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                <?php if (isset($materialsubsku_id)) { ?>
                    <input type="hidden" name="material_id" value="<?= $materialsubsku_id; ?>">
                    <input type="hidden" name="material_qrcode" value="<?= $edit_data->material_qrcode; ?>">
                <?php } ?>
                <input type="hidden" name="plant_id" value="<?= $PLANT_ID; ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Sub SKU</label>
                                <input placeholder="Enter SUB SKU" class="form-control m-input" type="text" value="<?= isset($materialsubsku_id) ? $edit_data->material_sub_sku : ''; ?>" name="material_name" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Sub SKU Code</label>
                                <input placeholder="Enter SUB SKU Code" class="form-control m-input" type="text" value="<?= isset($materialsubsku_id) ? $edit_data->material_sub_sku_code : ''; ?>" name="material_code" required="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Material Unit</label>
                                <select class="form-control" name="material_sub_sku_unit" id="unit_in_sect" required>
                                    <option value=""></option>
                                    <?php foreach ($material_units as $key => $value) { ?>
                                        <option value="<?= $value->name; ?>" <?= isset($materialsubsku_id) && $value->name == $edit_data->material_sub_sku_unit ? "selected" : ""; ?>><?= $value->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label"> Material Type </label>
                                <select class="form-control" name="material_sub_sku_type" required="" id="material_type">
                                    <option value=""></option>
                                    <option value="1" <?= isset($materialsubsku_id) && $edit_data->material_sub_sku_type == 1 ? "selected" : ""; ?>>RM</option>
                                    <option value="2" <?= isset($materialsubsku_id) && $edit_data->material_sub_sku_type == 2 ? "selected" : ""; ?>>PM</option>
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
                                <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/material/subsku'" class="btn btn-secondary">Cancel</button>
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
                        <th title="Field #2">SKU </th>
                        <th title="Field #2">SKU Code </th>
                        <th title="Field #2">SKU Unit </th>
                        <th title="Field #2">SKU Type </th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($materialsubsku_list) && $materialsubsku_list != '') {
                        foreach ($materialsubsku_list as $key => $value) {
                    ?>
                            <tr>
                                <td><?= $value->material_sub_sku; ?></td>
                                <td><?= $value->material_sub_sku_code; ?></td>
                                <td><?= $value->material_sub_sku_unit; ?></td>
                                <td><?= $value->material_sub_sku_type == '2' ? 'PM' : ($value->material_sub_sku_type == '1' ? 'RM' : ''); ?></td>

                                <td>
                                    <div class="dropdown">
                                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a title="Edit" class="dropdown-item" href="<?= site_url(); ?>admin/material/subsku?materialsubsku_id=<?= $value->materialsubsku_id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                            <a title="Delete" class="dropdown-item" href="<?= site_url(); ?>admin/material/subsku/delete/<?= $value->materialsubsku_id; ?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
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

<?php $this->load->view("layout/footer"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss"); ?>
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
</script>
<!-- #Maulik@23-01-2024 -->
<script type="text/javascript">
    $("#unit_in_sect").select2({
        placeholder: "Select Material Unit"
    });
    $("#material_type").select2({
        placeholder: "Select Material Type"
    });
</script>
<!-- end -->