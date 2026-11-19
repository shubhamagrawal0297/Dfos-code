<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }

    .mt-2 {
        margin-top: 2rem !important;
    }
</style>
<div class="m-content">

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Create QRCode : <?= $form_data->fvf_main_form_name; ?>
                    </h3>
                </div>
                <div style="float: right; margin-top: -50px;">
                    <a href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $form_id; ?>" style="background-color:#F2F3F8;" class="btn btn-white mb-3">Back</a>
                </div>
            </div>
        </div>

        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>

            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/areaqrcode/store">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                <input type="hidden" name="qr_type" value="<?= $qr_type; ?>">

                <div class="m-portlet__body">
                    <div class="row col-12">
                        <?php if ($qr_type == "area") : ?>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <!-- <label class="form-label">Area</label> -->
                                    <select class="form-control m-select2" id="area_list" name="area_id">
                                        <option value="">---Select Area---</option>
                                        <?php
                                        foreach ($area_list as $key => $value) {
                                        ?>
                                            <option value="<?= $value->department_id; ?>"><?= $value->department_name; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if ($qr_type == "resource") : ?>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Resource</label>
                                    <select class="form-control m-select2" id="area_list" name="area_id">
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
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success hidden"> Submit </button>
                                <button type="button" class="btn btn-secondary hidden" onclick="location.reload();">Cancel</button>
                              </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= ucfirst($qr_type); ?></th>
                        <th>QRCode</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($qrcodes as $key => $value) {
                    ?>
                        <tr>
                            <td><?= $value->fvf_areaqrcode_id; ?></td>
                            <td><?= $value->area_name; ?></td>
                            <td>
                                <?php if ($value->qrcode) : ?>
                                    <a href="<?= site_url(); ?>uploads/form_via_form/areaqrcodes/<?= $value->qrcode; ?>" class="btn action_btn" target="_blank" rel="noopener noreferrer"><img src="<?= site_url(); ?>uploads/form_via_form/areaqrcodes/<?= $value->qrcode; ?>" width="20"></a>
                                <?php endif; ?>
                            </td>
                            <td>

                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="<?= site_url(); ?>admin/formviaform/areaqrcode/delete/<?= $value->fvf_areaqrcode_id; ?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                    </div>
                                </div>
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
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "bSort": false,
        "ordering": false,
        dom: 'fBrtlip',
        order: [],
        buttons: [

        ],
        "language": {
            "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>

<script type="text/javascript">
    var qr_type = "<?= $qr_type; ?>";
    $('#area_list').select2({
        placeholder: "Select " + qr_type
    });
</script>