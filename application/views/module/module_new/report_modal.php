<?php
$mintime = !empty($dashboard_data) ? date("H:i:s a", strtotime($dashboard_data->start_at)) : '00:00:00';
$maxtime = !empty($dashboard_data) ? date("H:i:s a", strtotime($dashboard_data->end_at)) : '00:00:00';
$default_date = !empty($dashboard_data) ? date("Y-m-d", strtotime($dashboard_data->start_at)) : date('Y-m-d');
?>
<style type="text/css">
    #sample_22 tbody td {
        max-width: 750px !important;
        min-width: 250px !important;
        white-space: normal;
    }

    #sample_22 thead th {
        max-width: 750px !important;
        min-width: 250px !important;
        white-space: normal;
    }

    #sample_22>thead {
        border: 0;
        background: rgb(17, 28, 49) !important;
        color: white;
        vertical-align: middle;
    }

    #sample_22 tbody td#status {
        max-width: 50px !important;
        min-width: 50px !important;
        white-space: normal;
    }

    #sample_22 thead th#status {
        max-width: 50px !important;
        min-width: 50px !important;
        white-space: normal;
    }

    table.dataTable.no-footer {
        border-bottom: none;
    }

    .remove_kpi2 {
        height: 20px;
        width: 20px;


    }

    #sample_1 tr td:nth-child(5) {
        text-align: center;
    }

    #sample_1 th:nth-child(4),#sample_1 td:nth-child(4),#sample_1 th:nth-child(3),#sample_1 td:nth-child(3) {
        /* max-width: 30px !important; */
        /* min-width: 10px !important; */
        text-align: center;
    }
    .select2-container { display: inline;}
    #sample_1 th:nth-child(1), #sample_1 td:nth-child(1) {
        max-width: 130px !important;
        max-width: 130px !important;
    }
    /* @Nilesh@03032026#select2 option not visible on boostrap model */
    /* Add this to your stylesheet */
    .select2-container--open {
        z-index: 9999 !important;
    }
    .resourceTbl td {
        max-width: 200px; /* Adjust based on your needs */
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #sample_1 thead th#max-Col{
        min-width: 260px !important;
        max-width: 260px !important;
        white-space: normal;
    }
    /* end */
</style>
<form action="<?= site_url('admin/module/ModuleController/addThingsReport'); ?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="module_id" value="<?= $module_id; ?>">

    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12 ml-2">
                <label>
                    <strong>Module :</strong> <?= $module->module_name; ?>
                </label>
            </div>
            <div class="col-md-12 table-responsive">
                <table class="table table-bordered display nowrap resourceTbl" style="width:100%" id="sample_1">
                    <thead>
                        <tr>

                            <th style="color:black; text-align: center;" id="max-Col"> Reports</th>
                            <th style="color:black; text-align: center;" id="max-Col" >Display Label</th>
                            <?php if(isset($report_type) && $report_type == 'form_via_form') : ?>
                                <th style="color:black; text-align: center;" id="max-Col" >Users</th>
                            <?php endif;?>
                            <th id="status" style="color:black; text-align: center;">Status</th>
                            <th style="color:black;text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($edit_data)) { ?>
                            <?php foreach ($edit_data as $key => $row) { 
                                
                                $user_selected = !empty($row->user_ids) ? explode(",",$row->user_ids) : "";

                                ?>
                                <tr>

                                    <td>
                                        <select class="form-control m-input" name="report_id[]" required data-placeholder="Select Report">
                                            <option value="">Select Report</option>
                                            <?php if (!empty($report_list)) : ?>
                                                <?php foreach ($report_list as $rkey => $rvalue) : ?>
                                                    <option value="<?= $rvalue->id; ?>" <?= $row->report_id == $rvalue->id ? 'selected' : ''; ?>><?= $rvalue->report_name; ?> (<?= $rvalue->module_type; ?>)</option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control m-input" value="<?= $row->report_name; ?>" name="report_name[]" required pattern="^(?!0$).+">
                                    </td>
                                    <?php if(isset($report_type) && $report_type == 'form_via_form') : ?>
                                    <td>
                                        <select class="form-control select2 m-input user_ids" name="user_ids[<?=$key?>][]"  data-placeholder="Select Users" multiple style="width: 100%;" >
                                            <option value="">Select Users</option>
                                            <?php if (!empty($module_users)) : ?>
                                                <?php foreach ($module_users as $ukey => $uvalue) : ?>
                                                    <option value="<?= $uvalue->user_id; ?>" <?=(!empty($user_selected) && in_array($uvalue->user_id,$user_selected) ? "selected" : '');?> ><?= $uvalue->username; ?></option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </td>
                                    <?php endif; ?>
                                    <td id="status">
                                        <input type="hidden" name="id[]" value="<?= $row->id; ?>">
                                        <div class="form-group" style="display:inline-flex;">
                                            <span class="m-switch m-switch--outline m-switch--warning" style="margin-top: 8px;">
                                                <label>
                                                    <input type="checkbox"
                                                        class="notification_switch"
                                                        name="report_status[<?= $key; ?>]"
                                                        rel="<?= $row->id; ?>"
                                                        <?= $row->report_status == "1" ? "checked" : ""; ?>>
                                                    <span></span>

                                                </label>
                                            </span>
                                        </div>
                                    </td>
                                    <td id="status" style="text-align: center; vertical-align: middle;">

                                        <img src="<?= site_url() ?>assets/image_used/Delete.svg"
                                            alt="Delete Icon"
                                            class="remove_kpi2"
                                            data-id="<?= $row->id; ?>"
                                            data-rel="checkboxOptionTable" />
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>

                                <td>

                                    <select class="form-control m-input" name="report_id[]" required>
                                        <option value="">Select Report</option>
                                        <?php if (!empty($report_list)) : ?>
                                            <?php foreach ($report_list as $rkey => $rvalue) : ?>
                                                <option value="<?= $rvalue->id; ?>"><?= $rvalue->report_name; ?> (<?= $rvalue->module_type; ?>)</option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control m-input" value="" name="report_name[]" required pattern="^(?!0$).+">
                                </td>
                                <?php if(isset($report_type) && $report_type == 'form_via_form') : ?>
                                <td>
                                    <select class="form-control select2 m-input user_ids" name="user_ids[0][]" data-placeholder="Select Users" multiple style="width: 100%;" >
                                       
                                        <?php if (!empty($module_users)) : ?>
                                            <?php foreach ($module_users as $ukey => $uvalue) : ?>
                                                <option value="<?= $uvalue->user_id; ?>" ><?= $uvalue->username; ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </td>
                                <?php endif; ?>
                                <td id="status">
                                    <input type="hidden" name="id[]" value="">
                                    <!-- <div class="form-group" style="display:inline-flex;">
                                        <input type="checkbox" name="report_status[0]" style="margin-top: 12px;">
                                    </div> -->

                                    <div class="form-group" style="display:inline-flex;">
                                        <span class="m-switch m-switch--outline m-switch--warning" style="margin-top: 8px;">
                                            <label>
                                                <input type="checkbox"
                                                    class="notification_switch"
                                                    name="report_status[0]">
                                                <span></span>

                                            </label>
                                        </span>
                                    </div>
                                </td>
                                <td id="status" style="text-align: center; vertical-align: middle;">
                                    <img src="<?= site_url() ?>assets/image_used/Delete.svg"
                                        alt="Delete Icon"
                                        class="remove_kpi2"
                                        data-id=""
                                        data-rel="checkboxOptionTable" />
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>
            <div class="col-md-6 pt-3">
                <button type="button" class="btn btn-white addNewRow" style="border: 1px solid #6C7D91; border-radius: 6px;"><img src="<?= site_url() ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value</button>
            </div>

        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
<script type="text/javascript">
    <?php if(isset($report_type) && $report_type == 'form_via_form') : ?>
    $(".user_ids").select2({
        placeholder: "Select Users",
        dropdownParent: $('#fvf_report-model') // Replace with your actual Modal ID
    });
    <?php endif; ?>
    $('#sample_1').dataTable({
        "paging": false,
        "ordering": false,
        "info": false,
        "searching": false
    });
    <?php if (!empty($edit_data)) { ?>
        var q_countar = "<?= count($edit_data); ?>";
    <?php } else { ?>
        var q_countar = 1;
    <?php } ?>
    var time_start = 'time_start';
    var time_end = 'time_end';
    $(".addNewRow").click(function() {

        let user_select_option = "";
        <?php if(isset($report_type) && $report_type == 'form_via_form') : ?>
            user_select_option += ` <td>
                            <select class="form-control select2 m-input user_ids" name="user_ids[${q_countar}][]" data-placeholder="Select Users" multiple style="width: 100%;" >
                                <option value="">Select Users</option>
                                <?php if (!empty($module_users)) : ?>
                                    <?php foreach ($module_users as $ukey => $uvalue) : ?>
                                        <option value="<?= $uvalue->user_id; ?>" ><?= $uvalue->username; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </td>`;
        <?php endif; ?>

        // <td><input type="number" class="form-control m-input" value="0" name="sku_quantity[]" required ></td>

        var row_html = `
                        <tr>
                        <td>
                            <select class="form-control m-input" name="report_id[]" required data-placeholder="Select Report">
                            <option value="">Select Report</option>
                            <?php if (!empty($report_list)) : ?>
                                <?php foreach ($report_list as $rkey => $rvalue) : ?>
                                <option value="<?= $rvalue->id; ?>"><?= $rvalue->report_name; ?> (<?= $rvalue->module_type; ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </select>
                        </td>
                        <td>
                            <input type="text"
                                class="form-control m-input"
                                value=""
                                name="report_name[]"
                                required
                                pattern="^(?!0$).+">
                        </td>
                        ${user_select_option}
                        <td id="status">
                            <input type="hidden" name="id[]" value="">
                            <div class="form-group" style="display:inline-flex;">
                            <span class="m-switch m-switch--outline m-switch--warning" style="margin-top: 8px;">
                                <label>
                                <input type="checkbox"
                                        class="notification_switch"
                                        name="report_status[${q_countar}]">
                                <span></span>
                                </label>
                            </span>
                            </div>
                        </td>
                        <td id="status" style="text-align: center; vertical-align: middle;">
                            <img src="<?= site_url() ?>assets/image_used/Delete.svg"
                                alt="Delete Icon"
                                class="remove_kpi2"
                                data-id=""
                                data-rel="checkboxOptionTable" />
                        </td>
                        </tr>`;

        q_countar++;
        var newRow = $("#sample_1").append(row_html);
        <?php if(isset($report_type) && $report_type == 'form_via_form') : ?>
            // Re-initialize only the newest row's select2
            $('#sample_1 tr:last .user_ids').select2({
                placeholder: "Select Users",
                width: '100%',
                dropdownParent: $('#fvf_report-model')
            });
        <?php endif; ?>
        // newRow.find('select[name="report_id[]"]').select2({
        //     placeholder: "Select Report",
        //     dropdownAutoWidth: true,
        //     width: '100%',
        //     dropdownParent: $(this).closest('.modal-content'),
        // });

        //@mitesh@05082025
        // $(".fvf-report-div select").select2({
        //     placeholder: "Select Report",
        //     allowClear: true,
        //     width: '100%',
        //     dropdownParent: $('#fvf_report-model')
        // });
    });
    $("#sample_1").on('click', '.remove_kpi2', function() {
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                delete_report(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function delete_report(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/deleteIOT",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }
</script>