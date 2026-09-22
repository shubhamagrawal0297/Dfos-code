<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <a href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $form_id ?>" class="btn btn-primary mb-3">Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Create QRCode : <?= $form_name; ?> (<?= ucfirst($form_type); ?> Form)
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>

                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/qrcode/store">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="form_type" value="<?= $form_type; ?>">
                    <input type="hidden" name="form_id" value="<?= $form_id; ?>">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-4">
                                <label class="form-label">Resource</label>
                                <select class="form-control m-select2" id="resource_id" name="resource_id">
                                    <option value="">---Select Resource---</option>
                                    <?php
                                    foreach ($resource_list as $key => $value) {
                                    ?>
                                        <option value="<?= $value->location_id; ?>"><?= $value->location_name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Material</label>
                                <select class="form-control m-select2" id="material_id" name="material_id">
                                    <option value="">---Select Material---</option>
                                    <?php
                                    foreach ($material_list as $key => $value) {
                                    ?>
                                        <option value="<?= $value->material_id; ?>"><?= $value->material_name; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="Submit" class="btn btn-success mt-4">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Resource</th>
                        <th>Material</th>
                        <th>QRCode</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($qrcodes as $key => $value) {
                    ?>
                        <tr>
                            <td><?= $value->fvf_qrcode_id; ?></td>
                            <td><?= $value->resource_name; ?></td>
                            <td><?= $value->material_name; ?></td>
                            <td>
                                <?php if ($value->qrcode) : ?>
                                    <a href="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $value->qrcode; ?>" class="btn action_btn" target="_blank" rel="noopener noreferrer"><img src="<?= site_url(); ?>uploads/form_via_form/qrcodes/<?= $value->qrcode; ?>" width="20"></a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url(); ?>admin/formviaform/qrcode/delete/<?= $value->fvf_qrcode_id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                            </td>
                        </tr>
                    <?php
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
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>

<script type="text/javascript">
    $('#resource_id').select2({
        placeholder: "Select Resource"
    });
    $('#material_id').select2({
        placeholder: "Select Material"
    });
</script>