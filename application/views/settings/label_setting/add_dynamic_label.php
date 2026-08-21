<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }

    .modal-xl {
        max-width: 1140px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row" style="display:inline-flex;">
                    <div class="col-md-6 mt-4">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text">
                                    Dynamic Labels : <?= $module_data[0]->module_name ?? ''; ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mt-4 text-right">
                        <a href="javascript:void(0)" class="btn btn-blueButton mb-3" id="addLabel">Create Default Labels</a>
                        <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-primary mb-3">Back</a>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!-- <div class="row col-md-12">
                        <div class="col-md-4">
                            <label class="form-label">Report</label>
                            <select class="form-control m-select2" id="report_name_id" name="report_name" style="width: 100%;">
                                <?php
                                foreach ($report_list as $key => $value) {
                                ?>
                                    <option value="<?= $value->report_type; ?>" <?= $report_type == $value->report_type ? "selected" : ""; ?>><?= $value->report_name; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div> -->
                    <div class="reportColumns col-md-12 mt-3">
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form method="post" action="<?= site_url('admin/setting/module/label/store'); ?>">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                            <!-- <input type="hidden" name="report_type" value="<?= $report_type; ?>"> -->

                            <style type="text/css">
                                .table th {
                                    font-weight: bold;
                                }
                            </style>
                            <table id="FormTable" class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Default Label Name</th>
                                        <th>New Label Name</th>
                                        <th>Is Display</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($datalist as $key => $value) :
                                    ?>

                                        <tr>
                                            <input type="hidden" name="app_id[<?= $key; ?>]" value="<?= $value->app_id; ?>">
                                            <input type="hidden" name="edit_id[<?= $key; ?>]" value="<?= $value->edit_id ?? 0; ?>">
                                            <input type="hidden" name="defualt_name[<?= $key; ?>]" value="<?= $value->defualt_name; ?>">
                                            <input type="hidden" name="defualt_display[<?= $key; ?>]" value="<?= $value->defualt_display; ?>">
                                            <td><?= $value->defualt_name ?? ''; ?></td>
                                            <td>
                                                <input type="text" class="form-control" name="labelName[<?= $key; ?>]" value="<?= $value->labelName ? $value->labelName : $value->defualt_name; ?>">
                                            </td>
                                            <td><?php $is_display = $value->is_display != '' ? $value->is_display : $value->defualt_display; ?>
                                                <input type="checkbox" class="form-control" name="is_display[<?= $key; ?>]" value="1" <?= $is_display == 1 ? 'checked' : ''; ?>>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (!$datalist) : ?>
                                        <tr>
                                            <td colspan="2">
                                                <center>No record found</center>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add_default_label_model" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Default Labels</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?= site_url('admin/settings/label_setting/LabelSettingController/addDefaultLabel'); ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <div class="row">
                        <div class="col-md-3">Default Label Name</div>
                        <div class="col-md-2">Screen Name</div>
                        <div class="col-md-2">Module Type</div>
                        <div class="col-md-3">Label Type</div>
                        <div class="col-md-2">Is Display</div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <input type="text" class="form-control m-input" name="defaultName" value="" placeholder="Label Name" required>
                        </div>
                        <div class="col-md-2">
                            <select class="form-control m-input" name="screen_name" required>
                                <option value="">Select Screen</option>
                                <option value="activity">Activity</option>
                                <option value="home">Home</option>
                                <option value="forms">Forms</option>
                                <option value="tasks">Tasks</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select class="form-control m-input" name="module_type" required>
                                <option value="default">Default</option>
                                <option value="material">Material</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control m-input" name="label_type" value="" placeholder="Label Type" required>
                        </div>
                        <div class="col-md-2">
                            <select class="form-control m-input" name="is_display" required>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div class="row m-form__actions">
                        <div class="col-md-12 text-right">
                            <button type="Submit" class="btn btn-success">Submit</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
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
    $("#addLabel").on("click", function() {
        $('#add_default_label_model').modal('toggle');
    });
    /*$("#sample_1").on("click", ".editMachineBtn", function(e){
        e.preventDefault();
        $.ajax({
            type: 'get',
            url: site_url+'admin/settings/label_setting/LabelSettingController/',
            data:{machine_id},
            success:function(data){
                $(".add-label-div").html(data);
                $('#add_default_label_model').modal('toggle');
            }
        });
    });*/
</script>