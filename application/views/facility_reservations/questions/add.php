<?php
$this->load->view("layout/header");
?>
<style>
    .select2-container {
        width: 100% !important;
    }

    .select2-container--default {
        width: 100px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <a href="<?= site_url(); ?>admin/facilities" class="btn btn-secondary mb-2 ml-0">BACK</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Question Create
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!-- @maulik#20-02-2024 generates new tr-->
                <table style="display:none;">
                    <tbody class="sampleData">
                        <tr>
                            <td>
                                <input type="text" name="options[]" value="" class="form-control">
                            </td>
                            <!-- Coordinator select option wise @kiran  -->
                            <?php if ($coordinators) : ?>
                                <td>
                                    <select class="form-control" name="coordinator_id[]">
                                        <option value="0">--Select Coordinator</option>
                                        <?php foreach ($coordinators as $crd) : ?>
                                            <option value="<?= $crd->user_id; ?>"><?= $crd->name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            <?php endif; ?>

                            <!-- Coordinator select option wise #vipin@19Apr2023  -->
                            <?php if ($approvers) : ?>
                                <td>
                                    <select class="form-control sampleApprovers" name="approver_id[]" multiple style="width: 100%;">
                                        <option value="0">--Select Approver--</option>
                                        <?php foreach ($approvers as $apr) : ?>
                                            <option value="<?= $apr->user_id; ?>"><?= $apr->name; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            <?php endif; ?>
                            <td>
                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <!-- end-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/facilities/question/store">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="facility_id" value="<?= $facility_id; ?>">

                    <?php if (isset($id)) { ?>
                        <input type="hidden" name="id" value="<?= $id; ?>">
                    <?php } ?>

                    <div class="m-portlet__body">
                        <div class="col-md-12">
                            <div class="row col-md-12">
                                <div class="col-md-6">
                                    <label for="example-email-input" class="form-label">
                                        Question Name<span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="<?= isset($id) ? $edit_data->name : ''; ?>" name="name" required="">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Type<span id="alert">*</span></label>
                                    <select class="form-control m-select2" id="question_type_id" name="question_type" required>
                                        <option value="Textbox" <?= isset($id) && $edit_data->question_type == 'Textbox' ? 'selected' : ''; ?>>Textbox</option>
                                        <option value="Dropdown" <?= isset($id) && $edit_data->question_type == 'Dropdown' ? 'selected' : ''; ?>>Dropdown</option>
                                        <option value="User" <?= isset($id) && $edit_data->question_type == 'User' ? 'selected' : ''; ?>>User</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div id="QuestionOptions">
                                    <div id="DropdownOption" style="<?= isset($edit_data) && $edit_data->question_type == "Dropdown" ? '' : 'display: none;'; ?>">
                                        <div id="DropdownDiv" class="col-md-12 ml-2">
                                            <table class="table table-bordered" id="dropdownOptionTable">
                                                <thead>
                                                    <tr>
                                                        <th>Dropdown value</th>
                                                        <?php if ($coordinators) : ?>
                                                            <th>Coordinator</th>
                                                        <?php endif; ?>
                                                        <?php if ($approvers) : ?>
                                                            <th>approver</th>
                                                        <?php endif; ?>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if (isset($id)) {
                                                        foreach ($edit_data->options as $key => $value) {
                                                    ?>
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="options[<?= $value->id . 'id'; ?>]" value="<?= $value->name; ?>" class="form-control">
                                                                </td>
                                                                <!-- Coordinator select option wise @kiran  -->
                                                                <?php if ($coordinators) : ?>
                                                                    <td>
                                                                        <select class="form-control" name="coordinator_id[<?= $value->id . 'id'; ?>]">
                                                                            <option value="0">--Select Coordinator</option>
                                                                            <?php foreach ($coordinators as $crd) : ?>
                                                                                <option value="<?= $crd->user_id; ?>" <?= $value->coordinator_id == $crd->user_id ? 'selected' : ''; ?>><?= $crd->name; ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>
                                                                <?php endif; ?>

                                                                <!-- Aprrovers select option wise #vipin@19Apr2023  -->
                                                                <?php if ($approvers) : ?>
                                                                    <td>
                                                                        <select class="form-control editapprovers" name="approver_id[<?= $value->id . 'id'; ?>][]" multiple style="width: 100%;">
                                                                            <option value="0">--Select Approve--</option>
                                                                            <?php foreach ($approvers as $apr) : ?>
                                                                                <!-- @maulik-15-02-2024 multiple approvers selected-->
                                                                                <?php $selected = in_array($apr->user_id, explode(',', $value->approver_id)) ? 'selected' : ''; ?>
                                                                                <option value="<?= $apr->user_id; ?>" <?= $selected; ?>><?= $apr->name; ?></option>
                                                                                <!-- end -->
                                                                                <!-- <option value="<?= $apr->user_id; ?>" <?= $value->approver_id == $apr->user_id ? 'selected' : ''; ?>><?= $apr->name; ?></option> -->
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>
                                                                <?php endif; ?>
                                                                <td>
                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?= $value->id; ?>" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
                                                                </td>
                                                            </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <input type="text" name="options[]" value="" class="form-control">
                                                        </td>
                                                        <!-- Coordinator select option wise @kiran  -->
                                                        <?php if ($coordinators) : ?>
                                                            <td>
                                                                <select class="form-control" name="coordinator_id[]">
                                                                    <option value="0">--Select Coordinator</option>
                                                                    <?php foreach ($coordinators as $crd) : ?>
                                                                        <option value="<?= $crd->user_id; ?>"><?= $crd->name; ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </td>
                                                        <?php endif; ?>

                                                        <!-- Coordinator select option wise #vipin@19Apr2023  -->
                                                        <?php if ($approvers) : ?>
                                                            <td>
                                                                <select class="form-control approvers" name="approver_id[0][]" multiple style="width: 100%;">
                                                                    <option value="0">--Select Approvers--</option>
                                                                    <?php foreach ($approvers as $apr) : ?>
                                                                        <option value="<?= $apr->user_id; ?>"><?= $apr->name; ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </td>
                                                        <?php endif; ?>
                                                        <td>
                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="col-md-12 ml-0 pl-0 mt-3">
                                                <strong style="text-decoration: underline;cursor: pointer;" onclick="return cloneTableRow('dropdownOptionTable')">Add New Value</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row" id="userQuestionOption" style="<?= isset($edit_data) && $edit_data->question_type == "User" ? '' : 'display: none;'; ?>">
                                    <div class="col-md-3">
                                        <label class="form-label" for="option_users">Users<span id="alert">*</span></label>
                                    </div>
                                    <div class="col-md-12">
                                        <select class="form-control m-select2" id="option_users" name="option_users[]" multiple style="width: 100%;">
                                            <?php if (!empty($users)) : ?>
                                                <?php foreach ($users as $key => $value) : ?>
                                                    <option value="<?= $value->user_id; ?>" <?= (isset($optionUsers) && is_array($optionUsers) && in_array($value->user_id, $optionUsers) ? 'selected' : ''); ?>><?= $value->name; ?></option>
                                                <?php endforeach ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div class="col-md-6 pl-0">
                                    <input type="checkbox" name="is_calendar" class="checkbox mr-2" value="1" <?= isset($id) && $edit_data->is_calendar ? 'checked' : ''; ?>>Show in calendar&nbsp;&nbsp;
                                    <input type="checkbox" name="is_room_question" class="checkbox mr-2" value="1" <?= isset($id) && $edit_data->is_room_question ? 'checked' : ''; ?>>Is Room Question (Only enable for room name wise booking)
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
                                    <a href="<?= site_url(); ?>admin/facilities/questions/<?= $facility_id; ?>" class="btn btn-secondary"> Cancel</a>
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
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Is calendar</th>
                        <th>Is Room Question</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $row) : ?>
                        <?php
                        $users_list = "";
                        if ($row->question_type == 'User' && !empty($row->option_users)) {
                            $users_list = $this->User->getActiveUsers($row->option_users);
                        }
                        ?>
                        <tr>
                            <td><?= $row->name; ?></td>
                            <td><?= $row->question_type; ?> <?= $row->question_type == 'User' && $users_list != '' ? '(' . $users_list . ')' : ''; ?></td>
                            <td><?= $row->is_calendar ? 'Yes' : ''; ?></td>
                            <td><?= $row->is_room_question ? 'Yes' : ''; ?></td>
                            <td>
                                <a href="<?= site_url(); ?>admin/facilities/questions/<?= $facility_id; ?>/?id=<?= $row->id; ?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                <a href="<?= site_url(); ?>admin/facilities/questions/delete/<?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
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
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#question_type_id').select2({
            placeholder: "Select Type"
        });
        $('#option_users').select2({
            placeholder: "Select Users"
        });
        $('.editapprovers').select2({
            placeholder: "Select Approver"
        });
        $('.approvers').select2({
            placeholder: "Select Approver"
        });
    });
</script>
<script type="text/javascript">
    $('#question_type_id').on('change', function(e) {
        var answer_type = $(this).val();
        if (answer_type == 'Dropdown') {
            $("#DropdownOption").css("display", "flex");
            $("#userQuestionOption").css("display", "none");
        } else if (answer_type == 'User') {
            $("#userQuestionOption").css("display", "flex");
            $("#DropdownOption").css("display", "none");
        } else {
            $("#DropdownOption").css("display", "none");
            $("#userQuestionOption").css("display", "none");
        }
    });
</script>
<script type="text/javascript">
    var rowIndex = 1;

    function cloneTableRow(id) {
        // @maulik#20-02-2024 generates tr to append 
        var $tableBody = $("#" + id).find("tbody");
        // var $trNew = $trLast.clone();
        $(".sampleData .sampleApprovers").addClass('approvers');
        // $trNew.find(':text').val('');
        $tableBody.append($('.sampleData').html());
        $(".sampleData .sampleApprovers").removeClass('approvers');
        var $trLast = $tableBody.find("tr:last");

        $trLast.find('.approvers').select2({
            placeholder: "Select Approvers",
        });
        // Update the name attribute with the new index
        $trLast.find('.approvers').attr("name", "approver_id[" + rowIndex + "][]");
        $('.select2-search__field').css('width', '100%');
        rowIndex++; // Increment the rowIndex for the next row
        // end 
    }

    $(document).ready(function() {
        $('.select2-search__field').css('width', '100%');
    });

    function removeCloneRow(tableid, el) {
        var rowCount = $('#' + tableid + ' tbody').find('tr:visible').length;
        if (rowCount <= 1) return;
        var id = $(el).attr("rel");
        if (typeof id != 'undefined') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                removeCloneRowFromDatabase(id);
            } else {
                return false;
            }
        }
        $(el).parents("tr").fadeOut('slow', function() {
            $(el).parents("tr").empty();
            $(el).remove();
        });
    }

    function removeCloneRowFromDatabase(id) {
        $.ajax({
            type: 'post',
            url: site_url + "admin/facility_reservations/FacilityQuestionController/deleteDropdownOption",
            data: {
                option_id: id
            },
            success: function(data) {

            }
        });
    }
</script>