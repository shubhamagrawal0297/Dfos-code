<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    table.dynamicTable>thead {
        border: 0;
        background: rgb(17, 28, 49) !important;
        color: white;
        vertical-align: middle;
    }

    table.dynamicTable thead th {
        /*border: 0;*/
        background: rgb(17, 28, 49) !important;
        color: white;
        vertical-align: middle;
    }
</style>
<div class="m-content">
    <!-- Mainform infra start -->
    <div class="row">
        <div class="col-md-12">
            <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-secondary mb-2 ml-0">Back</a>
            <div class="m-portlet m-portlet--tab">
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url('admin/module/ModuleController/addMailReport') ?>">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="id" value="<?= (!empty($edit_data) && $edit_data->id != '' ? $edit_data->id : ''); ?>">
                    <input type="hidden" name="report_type" value="5">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text">
                                    <?= (!empty($module_data) ? $module_data->module_name : ''); ?> / Auto Mailer / Multi Resource Production Report
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__body pt-4">
                        <div class="col-md-12 row">
                            <div class="form-group col-md-12">
                                <label for="report_name">Email-Subject</label>
                                <input type="text" class="form-control m-input" name="subject_name" value="<?= (!empty($edit_data) && $edit_data->subject_name != '' ? $edit_data->subject_name : ''); ?>" style="width:100%;" placeholder="Email-Subject">
                            </div>
                            <div class="form-group col-md-12">
                                <label for="body_content">Email body content</label>
                                <input type="text" class="form-control m-input" name="body_content" value="<?= (!empty($edit_data) && $edit_data->body_content != '' ? $edit_data->body_content : ''); ?>" placeholder="Email body content">
                            </div>
                            <div class="form-group col-md-12">
                                <label for="location_id">Select Resource</label>
                                <select class="form-control m-input m-select2 location_id" name="location_id[]" id="location_id" multiple>
                                    <?php if (!empty($resource_list)) :
                                        $location_ids = !empty($edit_data->location_ids) ? explode(",", $edit_data->location_ids) : array();
                                    ?>
                                        <?php foreach ($resource_list as $rkey => $rrow) : ?>
                                            <option value="<?= $rrow->location_id; ?>" <?= (!empty($location_ids) && in_array($rrow->location_id, $location_ids) ? 'selected' : ''); ?>><?= $rrow->location_id; ?> - <?= $rrow->location_name; ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="user_ids">Select Users</label>
                                <select class="form-control m-input m-select2" name="user_ids[]" id="user_ids" multiple>
                                    <?php if (!empty($userlist)) : ?>
                                        <?php if (!empty($edit_data) && $edit_data->user_ids != '') {
                                            $userids = explode(",", $edit_data->user_ids);
                                        } else {
                                            $userids = array();
                                        } ?>
                                        <?php foreach ($userlist as $ukey => $uval) : ?>
                                            <option value="<?= $uval->user_id; ?>" <?= (!empty($edit_data) && in_array($uval->user_id, $userids) ? 'selected' : ''); ?>><?= $uval->firstname; ?> <?= $uval->lastname; ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="location_id">Select Frequency</label>
                                <select class="form-control m-input m-select2 frequency_type" name="frequency_type" id="frequency_type">
                                    <option value="">Select Frequency</option>
                                    <option value="daily" <?= (!empty($edit_data) && $edit_data->frequency_type == 'daily' ? 'selected' : ''); ?>>Daily</option>
                                    <option value="weekly" <?= (!empty($edit_data) && $edit_data->frequency_type == 'weekly' ? 'selected' : ''); ?>>Weekly</option>
                                    <option value="monthly" <?= (!empty($edit_data) && $edit_data->frequency_type == 'monthly' ? 'selected' : ''); ?>>Monthly</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 row">
                            <div class="col-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-success ">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- infat end -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div id="questionListFilter" class="table-responsive">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
                <div class="table-responsive">
                    <table id="sample_1" class="table table-bordered nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Subject</th>
                                <th>Resource Name</th>
                                <th>body content</th>
                                <th>Frequency</th>
                                <th>Users</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dataList)) : $i_counter = 0; ?>
                                <?php foreach ($dataList as $key => $row) : ?>
                                    <?php

                                    $location_name = $this->db->query("SELECT GROUP_CONCAT(location_name) AS location_name FROM locations WHERE location_id IN(" . $row->location_ids . ")")->row()->location_name ?? "";

                                    $user_name = $this->db->query("SELECT GROUP_CONCAT(CONCAT(firstname,' ',lastname)) AS user_name FROM users WHERE user_id IN(" . $row->user_ids . ")")->row()->user_name ?? "";

                                    ?>
                                    <tr>
                                        <td><?= $row->id; ?></td>
                                        <td><?= $row->subject_name; ?></td>
                                        <td><?= $location_name; ?></td>
                                        <td><?= $row->body_content; ?></td>
                                        <td><?= $row->frequency_type; ?></td>
                                        <td><?= $user_name; ?></td>
                                        <td width="15%">
                                            <a class="btn action_btn" href="<?= site_url(); ?>admin/module/things_connect/mail/report/send/setting/<?= $row->module_id; ?>?report_id=<?= $row->id; ?>"><i class="flaticon-edit-1"></i></a>
                                            <a class="btn action_btn" href="<?= site_url('admin/module/ModuleController/deleteMailReport'); ?>?report_id=<?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o"></i></a>
                                            <!-- <a class="btn action_btn" title="Send Mail" href="<?= site_url('cronjob/auto/mail/report/send'); ?>?report_id=<?= $row->id; ?>&action=webview"><i class="fa fa-envelope" aria-hidden="true"></i></a> -->
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/jquery.serializejson.min.js"> </script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#frequency_type').select2({
        placeholder: "Select Frequncy"
    });
    $('#user_ids').select2({
        placeholder: "Select Users"
    });
    $('.location_id').select2({
        placeholder: "Select Resource"
    });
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
</script>