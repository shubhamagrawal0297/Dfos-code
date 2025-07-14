<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>

<style>
    .dt-buttons {
        right: 0px !important;
    }
</style>
<div class="m-content">
    <?php $this->load->view('module/module_new/module_header'); ?>
    <br>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <a href="<?= site_url('admin/module/list/controls/'); ?><?= $module_id; ?>" class="btn btn-white mb-2 ml-0">Back</a>

    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab bg-white mt-20 rounded-12">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption row" style="display: inline-flex;">
                        <div class="m-portlet__head-title col-md-6 mt-4">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Plan Expiry Alert Add
                            </h3>
                        </div>
                        <!-- <div class="col-md-6 text-right">
                            <a href="<?= site_url('admin/module/list/controls/'); ?><?= $module_id; ?>" class="btn btn-blueButton mt-4">Back</a>
                        </div> -->
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form action="<?= site_url(); ?>admin/module/ModuleController/alertDataStore" method="post">
                    <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                    <input type="hidden" name="id" value="<?= ($id ?? 0); ?>">
                    <input type="hidden" name="alert_type" value="plan_expiry">
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-4 mt-3">
                                <div class="form-group m-form__group">
                                    <label class="form-label">Resources</label>
                                    <select class="form-control m-input" id="resourceId" name="resource_ids[]" multiple required style="width: 100%;">
                                        <!-- <option value="">Select Resource</option> -->
                                        <?php foreach ($machine_list as $mkey => $mvalue) : ?>
                                            <option value="<?= $mvalue->location_id ?>" <?= (!empty($resource_edit_id) && is_array($resource_edit_id) && in_array($mvalue->location_id, $resource_edit_id) ? 'selected' : ''); ?>><?= $mvalue->location_name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="m-checkbox-inline mt-1">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" id="checkAllModules" name="checkAllModules">Select All
                                            <span></span>
                                        </label>
                                    </div>


                                </div>
                            </div>
                            <div class="col-md-4 mt-3">
                                <div class="form-group m-form__group">
                                    <label class="form-label">Users</label>
                                    <select class="form-control m-input" id="userId" name="user_ids[]" multiple required style="width: 100%;">
                                        <!-- <option value="">Select Users</option> -->
                                        <?php foreach ($users as $ukey => $uvalue) : ?>
                                            <option value="<?= $uvalue->user_id ?>" <?= (!empty($resource_edit_id) && is_array($user_edit_id) && in_array($uvalue->user_id, $user_edit_id) ? 'selected' : ''); ?>><?= $uvalue->username ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="m-checkbox-inline mt-1">
                                        <label class="m-checkbox m-checkbox--brand">
                                            <input type="checkbox" id="checkAllUsers" name="checkAllUsers">Select All
                                            <span></span>
                                        </label>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-4 mt-3">
                                <div class="form-group m-form__group">
                                    <label class="form-label">Before Expiry Minutes</label>
                                    <input class="form-control m-input" type="number" min="5" max="100" name="time_duration" value="<?= (!empty($edit_data) && !empty($edit_data->time_duration) ? $edit_data->time_duration : 0); ?>" required>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3 mb-3 ">
                                    <button type="Submit" class="btn btn-success mr-3">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!--begin: Datatable -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Creation Date</th>
                        <th>Resources</th>
                        <th>Users</th>
                        <th>Before Expiry Minutes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($alert_data)) : ?>
                        <?php foreach ($alert_data as $key => $value) : ?>
                            <?php
                            $user_name = $this->ModuleModel->get_alert_users($value->user_ids);
                            $resource_name = $this->ModuleModel->get_alert_resources($value->resource_ids);
                            ?>
                            <tr>
                                <td><?= $key + 1; ?></td>
                                <td><?= date("d M, Y", strtotime($value->created_at)); ?></td>
                                <td><?= $resource_name; ?></td>
                                <td><?= $user_name; ?></td>
                                <td><?= $value->time_duration; ?></td>
                                <td>
                                    <a href="<?= site_url(); ?>admin/module/plan/expiry/alert/<?= $module_id ?>?id=<?= $value->id; ?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                                    <a href="<?= site_url(); ?>admin/module/offline/machine/delete/<?= $value->id; ?>"><i class="fa fa-trash-o deleteIcon" onclick="return confirm('Are you sure you want to delete?')" title="delete"></i></a>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
        bSort: false,
        ordering: false,
        order: [],
        dom: 'fBrtlip',
        buttons: [{
            extend: 'excelHtml5',
            text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
            titleAttr: 'Excel',
            exportOptions: {
                columns: ':not(:last-child)' // Exclude action column from export
            }
        }],
        language: {
            search: '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            searchPlaceholder: "Search",
            lengthMenu: '_MENU_ items per page',
            info: '_START_ - _END_ of _TOTAL_ items'
        },
        drawCallback: function(settings) {
            $(".company_status_change").bootstrapSwitch(); // Optional toggle UI binding
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1] // Last column (typically actions)
        }]
    });


    $("#resourceId").select2({
        placeholder: 'Select Resources.'
    });
    $("#userId").select2({
        placeholder: 'Select Users.'
    });
    $("#checkAll").click(function() {
        if ($(this).prop('checked') == true) {
            $("#resourceId > option").prop("selected", "selected");
            $("#resourceId").trigger("change");
        } else {
            $("#resourceId").val('').change();
        }
    });

    $("#checkAllUsers").click(function() {
        if ($(this).prop('checked') == true) {
            $("#userId > option").prop("selected", "selected");
            $("#userId").trigger("change");
        } else {
            $("#userId").val('').change();
        }
    });
</script>