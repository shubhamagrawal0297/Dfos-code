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
                            <h3 class="m-portlet__head-text">Add SKU</h3>
                        </div>
                        <div class="action-switch">
                            <a href="<?= site_url('admin/digital-twin-new/materials'); ?>" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/material/type/store">
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <?php if (isset($materialtype_id)) { ?>
                        <input type="hidden" name="materialtype_id" value="<?= $materialtype_id; ?>">
                    <?php } ?>
                    <input type="hidden" name="plant_id" value="<?= $PLANT_ID; ?>">
                    <div class="m-portlet__body">
                        <div class="row col-md-12" style="margin-left: 1px;">
                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">SKU</label>
                                <input class="form-control m-input" type="text" value="<?= isset($materialtype_id) ? $edit_data->material_type : ''; ?>" name="material_type" required="">
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">SKU Code</label>
                                <input class="form-control m-input" type="text" value="<?= isset($materialtype_id) ? $edit_data->material_sku_code : ''; ?>" name="material_sku_code" required="">
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Material Unit</label>
                                <select class="form-control" name="material_unit" id="unit_in_sect" required>
                                    <option value=""></option>
                                    <?php foreach ($material_units as $key => $value) { ?>
                                        <option value="<?= $value->name; ?>" <?= isset($materialtype_id) && $value->name == $edit_data->material_unit ? "selected" : ""; ?>><?= $value->name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Min</label>
                                <input class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->min_weight : ''; ?>" name="min_weight">
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Max</label>
                                <input class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->max_weight : ''; ?>" name="max_weight">
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Target</label>
                                <input class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->target : ''; ?>" name="target">
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">SG Max</label>
                                <input class="form-control m-input" type="text" pattern="^\d*(\.\d{0,2})?$" value="<?= isset($materialtype_id) ? $edit_data->sg_max : ''; ?>" name="sg_max">
                            </div>

                            <div class="col-md-3">
                                <label for="example-email-input" class="form-label">Map Sub Sku</label>
                                <!-- <select class="form-control" name="sub_sku_map[]" id="sub_sku_map" multiple>
                                    <option value=""></option>
                                    <?php foreach ($sub_sku_list as $key => $value) {
                                        if (array_search($value->materialsubsku_id, array_column($selected_sub_sku, 'materialsubsku_id')) === false) {
                                    ?>
                                            <option value="<?= $value->materialsubsku_id; ?>"><?php echo $value->material_sub_sku . '-' . $value->material_sub_sku_code; ?></option>
                                    <?php }
                                    } ?>
                                </select> -->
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
                            <div class="col-md-3">
                                <button type="Submit" class="btn btn-success" style="margin-top: 5%;">
                                    Submit
                                </button>
                                <a href="<?= site_url(); ?>admin/material/type" class="btn btn-secondary" style="margin-top: 14px; margin-left: 10px;"> Cancel</a>
                            </div>
                        </div>
                        <?php if (isset($materialtype_id)) { ?>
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
                        <?php } ?>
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
                                Data Bulk Upload
                            </h3>
                        </div>
                    </div>
                    <br>
                    <p id="textId" style="font-size: 16px;text-align:right; display:none;color:darkblue;">
                        Data Inserted Successfully
                    </p>
                </div>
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
                    <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-5">
                                <div class="form-group m-form__group row">
                                    <input class="form-control m-input" type="file" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" id="data_file" name="data_file" required="">
                                </div>
                            </div>
                            <div class="col-3">
                                <button type="submit" class="btn btn-primary record">Upload</button>&nbsp;
                            </div>
                        </div>
                        <br>
                        <a style="margin-left:32px;" href="<?php echo base_url(); ?>sample_csv/material_upload.xlsx" download="">Download sample file</a>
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
                                    <a href="<?= site_url(); ?>admin/material/type?materialtype_id=<?= $value->materialtype_id; ?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                    <a href="<?= site_url(); ?>admin/material/type/delete/<?= $value->materialtype_id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                    <i class="fa fa-sitemap mapMaterial control_icons ml-2" rel="<?= $value->materialtype_id; ?>" style="font-size: 20px;cursor: pointer;color: black;" title="Module Map"></i>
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


    $("#sample_1").on("click", ".mapMaterial", function() {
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