<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger {
        font-size: 15px;
    }
    .dt-button{
        display: none !important ;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div>
                <?php
                $url_back = site_url() . "admin/formviaform/gui/flow/create/new?fvf_main_form_id=" . $form_id;
                if ($process_type == 3 || $process_type == 5):
                    $url_back = site_url() . "admin/formviaform/main/checksheet-control/" . $form_id;
                endif;
                ?>

            </div>
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <div class="m-portlet m-portlet--tab">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text">
                                    Process <?= ($process_type == 1 ? 'Categorization - Question Level' : ($process_type == 3 ? 'Edit Disable Conditions' : ($process_type == 4 ? 'Termination Question-level' : 'Termination Form-level'))); ?> (<?= $left_form_data->fvf_main_form_name; ?>)
                                </h3>
                                <a href="<?= $url_back; ?>" class="btn btn-white" style="background-color:#F2F3F8; position: absolute; right: 20px; z-index: 1; padding: 10px; margin-top:15px;margin-right:15px; visibility: visible;width:60px">Back</a>

                            </div>
                            <?php if ($process_type == 2): ?>
                                <a class="btn btn-primary float-right" href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level/<?= $form_id ?>?left_form_id=<?= $left_form_id ?>&process_type=4" style="margin-top: -47px;margin-right:65px">Process Termination Question Level</a>
                            <?php endif; ?>
                            <?php if ($process_type == 4): ?>
                                <a class="btn btn-primary float-right" href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level/<?= $form_id ?>?left_form_id=<?= $left_form_id ?>&process_type=2" style="margin-top: -47px;margin-right:65px">Process Termination Form Level</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="m-portlet__body">

                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form class="m-form m-form--fit m-form--label-align-right" id="ifBlockForm" method="post" action="<?= site_url(); ?>admin/formviaform/process-categorization/question-level-store">

                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                            <input type="hidden" name="form_id" value="<?= $form_id ?>">

                            <input type="hidden" name="process_type" value="<?= $process_type ?>">

                            <input type="hidden" name="left_form_type" value="<?= $left_form_type ?>">

                            <input type="hidden" name="left_form_id" value="<?= $left_form_id ?>">

                            <input type="hidden" name="left_form_type" value="<?= $left_form_data->is_secondary ? 3 : 1; ?>">
                            <?php /* add process type => 4 for question level process termination #vipin07Dec2023 */ ?>
                            <?php if ($process_type == 4): ?>

                                <div class="m-portlet__body">
                                    <div class="row col-md-12">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Question</label>
                                            <select class="form-control m-select2" id="questionId_tflow" name="question_id" required style="width: 100%;">
                                                <option value="">---Select Question---</option>
                                                <?php
                                                foreach ($questions as $key => $value) {
                                                    // if($value->form_type == "sub"){
                                                ?>
                                                    <option value="<?= $value->fvf_main_field_id; ?>" <?= isset($edit_data) && $edit_data->fvf_main_field_id == $value->fvf_main_field_id ? "selected" : ""; ?>><?= $value->fvf_main_field_name; ?></option>
                                                <?php
                                                    // }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Answer options</label>
                                            <select class="form-control m-select2" id="questionOptions_tflow" name="option_id" required style="width: 100%;">
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="m-portlet__body">
                                    <div class="main_form">
                                        <div class="row col-md-12">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Question</label>
                                                <!--//@gunjan@09102024 - show question as per process type-->
                                                <?php if ($process_type != 5): ?>
                                                    <select class="form-control m-select2" id="questionId1" name="question_id" required style="width: 100%;">
                                                        <option value="">---Select Question---</option>
                                                        <?php
                                                        foreach ($questions as $key => $value) {
                                                        ?>
                                                            <option value="<?= $value->fvf_main_field_id; ?>"><?= $value->fvf_main_field_name; ?> (<?= $left_form_data->fvf_main_form_name; ?>)</option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                <?php endif; ?>

                                                <?php if ($process_type == 5):
                                                    $countData = $this->Sitefunction->fetchData("form_via_form_processcate_conditions", array("process_type" => 5, "left_form_id" => $left_form_id), "question_id")[0] ?? false;
                                                ?>
                                                    <select class="form-control m-select2" id="questionId1" name="question_id" required style="width: 100%;">
                                                        <option value="">---Select Question---</option>
                                                        <?php
                                                        foreach ($questions as $key => $value) {
                                                            if ($countData) {
                                                                if ($countData->question_id == $value->fvf_main_field_id):
                                                        ?>
                                                                    <option value="<?= $value->fvf_main_field_id; ?>"><?= $value->fvf_main_field_name; ?> (<?= $left_form_data->fvf_main_form_name; ?>)</option>
                                                                <?php
                                                                endif;
                                                            } else { ?>
                                                                <option value="<?= $value->fvf_main_field_id; ?>"><?= $value->fvf_main_field_name; ?> (<?= $left_form_data->fvf_main_form_name; ?>)</option>
                                                        <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                <?php endif; ?>
                                                <!-- @end -->
                                            </div>
                                            <div class="col-md-4 mb-3" id="questionOptionsValue">
                                                <label class="form-label">Answer</label>
                                                <input type="text" required name="answer_value" class="form-control" id="answerValue">
                                            </div>
                                            <?php if ($process_type == 1 || $process_type == 5): ?>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Color</label>
                                                    <input type="color" name="color_code" value="" style="display:block;">
                                                </div>
                                            <?php endif; ?>

                                            <!-- <?php if ($process_type == 5): ?>
                                        <div class="col-md-4 mb-3"> 
                                            <label class="form-label">Color</label>
                                            <input type="color" name="color_code" value="" style="display:block;">
                                        </div>
                                        <?php endif; ?> -->

                                            <!--  @pravesh @22052024 - Edit Disable Form List  -->
                                            <?php if ($process_type == 3): ?>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Select Form Which Need to be disabled</label>
                                                    <select class="form-control m-select2" id="edit_disable_form" name="edit_disable_form" required style="width: 100%;">
                                                        <option value="">---Select Form---</option>
                                                        <?php
                                                        foreach ($form_data as $key => $value) {
                                                        ?>
                                                            <option value="<?= $value->fvf_main_form_id; ?>"><?= $value->fvf_main_form_name; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="Submit" class="btn btn-success">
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
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <div class="m-portlet__body">
                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <?php if ($process_type == 3): ?>
                                    <th>Edit Disable Form</th>
                                <?php endif; ?>
                                <?php if ($process_type == 1 || $process_type == 5): ?>
                                    <th>Color</th>
                                <?php endif; ?>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($list as $key => $value):
                                if ($process_type != 4) {

                                    $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $value->question_id), "fvf_main_field_name as question_name")[0] ?? "";
                                    $value->question_name = $question_data->question_name;
                                }
                                // @pravesh @22052024 #for show edit disable form 
                                if ($value->edit_disable_form_id > 0) {
                                    $main_form_datas = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $value->edit_disable_form_id), "fvf_main_form_name as main_form_name")[0] ?? "";
                                    $main_form_data = $main_form_datas->main_form_name;
                                } else {
                                    $main_form_data = '';
                                }

                            ?>
                                <tr>
                                    <td><?= $key + 1; ?></td>
                                    <td><?= $value->question_name; ?></td>
                                    <td><?= $value->answer_value; ?></td>
                                    <?php if ($process_type == 3): ?>
                                        <td><?= $main_form_data; ?></td>
                                    <?php endif; ?>
                                    <?php if ($process_type == 1 || $process_type == 5): ?>
                                        <td><i class="fa fa-circle" style="font-size:24px;color:<?= $value->color_code; ?>"></i></td>
                                    <?php endif; ?>
                                    <td>
                                        <a href="<?= site_url(); ?>admin/formviaform/process-categorization/question-level-delete/<?= $value->id; ?>?process_type=<?= $process_type; ?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="remove_kpi" data-id="<?= $row->id ?>" onclick="removeQuestionRow(this)" style="cursor:pointer;" data-rel="checkboxOptionTable" width="16px" style="margin-right: 4px;"></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
    $("#questionId1").select2({
        placeholder: "Select Question"
    });
    $('#questionId_tflow').select2({
        placeholder: "Select Question"
    });
    $('#questionOptions_tflow').select2({
        placeholder: "Select option"
    });
    $("#edit_disable_form").select2({
        placeholder: "Select Form"
    });
    var table = $('#sample_1').DataTable({
        order: [],
        dom: 'fBrtlip',
        scrollX: true,
        scrollCollapse: true,
        scrollY: '50vh',
        buttons: [{

        }],
        language: {
            search: '<img src="' + site_url + 'assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            searchPlaceholder: "Search",
            lengthMenu: '_MENU_ items per page',
            info: '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 10,
        lengthMenu: [10, 50, 100, 200, 500, 1000, 2000],
        bSort: false,
        ordering: false,
        processing: true,
        serverSide: false,
        deferRender: true,

    });

    $('#questionId1').on('change', function(e) {
        e.preventDefault();
        var _question_id = $(this).val();
        var _answer_val = $(this).val();
        $.ajax({
            url: site_url + "admin/form_via_form/FormViaFormWorkFlowController/QuestionOptionListNewAjaxAns",
            type: 'GET',
            data: {
                question_id: _question_id,
                answer_val: _answer_val,
                fvf_main_form_id: "<?= $left_form_id; ?>"
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                console.log(data);
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
    });

    $('#questionId_tflow').on('change', function(e) {
        e.preventDefault();
        var question_id = $(this).val();
        $.ajax({
            url: site_url + "admin/form_via_form/FormViaFormWorkFlowController/QuestionOptionListNewAjax",
            type: 'GET',
            data: {
                question_id: question_id,
                fvf_main_form_id: "<?= $left_form_id; ?>"
            },
            cache: false,
            timeout: 20000,
            success: function(data) {

                $('#questionOptions_tflow').find('option').remove();
                $('#questionOptions_tflow').append($("<option></option>").attr("value", '').text("---Select Option---"));

                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    var question = data.questions;
                    $.each(question, function(key, value) {
                        $('#questionOptions_tflow').append($("<option></option>").attr("value", value.option_id).text(value.option_name));
                    });
                    /* edit code */
                    if (typeof option_id != 'undefined') {
                        $('#questionOptions_tflow' + ' option[value="' + option_id + '"]').attr("selected", "selected");
                    }

                    /* end */
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        // getQuestionOptions(question_id,"questionOptions_tflow");
    });
</script>