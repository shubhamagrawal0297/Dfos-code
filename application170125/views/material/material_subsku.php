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
</style>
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
                                Add Sub SKU
                            </h3>
                        </div>
                        <div class="action-switch">
                            <a href="<?= site_url('admin/digital-twin-new/materials'); ?>" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/material/subsku/store">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <?php if (isset($materialsubsku_id)) { ?>
                        <input type="hidden" name="material_id" value="<?= $materialsubsku_id; ?>">
                        <input type="hidden" name="material_qrcode" value="<?= $edit_data->material_qrcode; ?>">
                    <?php } ?>
                    <input type="hidden" name="plant_id" value="<?= $PLANT_ID; ?>">
                    <div class="m-portlet__body">
                        <div class="row col-md-12" style="margin-left: 1px;">
                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Sub SKU</label>
                                <input class="form-control m-input" type="text" value="<?= isset($materialsubsku_id) ? $edit_data->material_sub_sku : ''; ?>" name="material_name" required="">
                            </div>
                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Sub SKU Code</label>
                                <input class="form-control m-input" type="text" value="<?= isset($materialsubsku_id) ? $edit_data->material_sub_sku_code : ''; ?>" name="material_code" required="">
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Material Unit</label>
                                <select class="form-control" name="material_sub_sku_unit" id="unit_in_sect" required>
                                    <option value=""></option>
                                    <?php foreach ($material_units as $key => $value) { ?>
                                        <option value="<?= $value->name; ?>" <?= isset($materialsubsku_id) && $value->name == $edit_data->material_sub_sku_unit ? "selected" : ""; ?>><?= $value->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">
                                    Material Type
                                </label>
                                <select class="form-control" name="material_sub_sku_type" required="" id="material_type">
                                    <option value=""></option>
                                    <option value="1" <?= isset($materialsubsku_id) && $edit_data->material_sub_sku_type == 1 ? "selected" : ""; ?>>RM</option>
                                    <option value="2" <?= isset($materialsubsku_id) && $edit_data->material_sub_sku_type == 2 ? "selected" : ""; ?>>PM</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="Submit" class="btn btn-success" style="margin-top: 5%;"> Submit</button>
                                <a href="<?= site_url(); ?>admin/material/subsku" class="btn btn-secondary" style="margin-top: 15px; margin-left: 10px;"> Cancel</a>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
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
                                    <a href="<?= site_url(); ?>admin/material/subsku?materialsubsku_id=<?= $value->materialsubsku_id; ?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                    <a href="<?= site_url(); ?>admin/material/subsku/delete/<?= $value->materialsubsku_id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $("#sub_sku_map").select2();
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [{
                extend: 'excel',
                text: 'Export to Excel'
            } //'excel'
        ],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
    $(document).on('click', '.resetFilter', function() {
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [{
                    extend: 'excel',
                    text: 'Export to Excel'
                } //'excel'
            ],
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });
    });

    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [{
                extend: 'excel',
                text: 'Export to Excel'
            } //'excel'
        ],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
    $(document).on('click', '.resetFilter', function() {
        $('#sample_2').DataTable().destroy();

        $("#sample_2").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [{
                    extend: 'excel',
                    text: 'Export to Excel'
                } //'excel'
            ],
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