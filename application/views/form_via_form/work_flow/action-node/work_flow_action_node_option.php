<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <?php $this->load->view('form_via_form/work_flow/action-node/work_flow_action_node_header',["form_id"=>$form_id,"left_form_id"=>$left_form_id,"active_flow"=>"option"]); ?>
    <div class="row">
        <div class="col-md-12">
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
                                        Action-Option Workflow - (<?=$left_form_data->fvf_main_form_name;?>)
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/action-node-option-store">

                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            
                            <input type="hidden" name="form_id" value="<?=$form_id?>">

                            <input type="hidden" name="left_form_id" value="<?=$left_form_id?>">

                            <div class="m-portlet__body">
                                <div class="row col-md-12">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Question</label>
                                        <select class="form-control m-select2" id="questionId1" name="question_id" required style="width: 100%;">
                                            <option value="">---Select Question---</option>
                                            <?php
                                                foreach ($questions as $key => $value) {
                                            ?>
                                                <option value="<?=$value->fvf_main_field_id;?>"><?=$value->fvf_main_field_name;?> (<?=$left_form_data->fvf_main_form_name;?>)</option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Answer Options</label>
                                        <select class="form-control" id="answer_option_id" name="answer_option_id" style="width: 100%;">
                                            <!-- JS -->
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Users</label>
                                        <select class="form-control" id="userlist-select" name="user_ids[]" multiple required>
                                            <option value="">Select User</option>
                                            <?php foreach($user_list as $user):?>
                                                <option value="<?=$user->user_id;?>"><?=$user->name;?></option>
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <p><strong>Note:</strong> This is a option-level action workflow where assigned users for a particular question's option are considered responsible for non-conformance (NC) issues. Whenever an auditor select above option and mark a question as NC, an API checks for matching workflow conditions; if found, these assigned users are automatically recognized as NC responsible users. The priority of this workflow is third-level</p>
                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-10">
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
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__body">
                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Option</th>
                                <th>Users</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach($list as $key => $value):
                                    $value->user_names = $this->User->getUsernamesFromIds($value->fvfmain_optionworkflow_users);
                            ?>
                                <tr>
                                    <td><?=$value->fvf_main_field_name;?></td>
                                    <td><?=$value->fvf_main_field_option_name;?></td>
                                    <td><?=$value->user_names;?></td>
                                    <td><a href="<?=site_url();?>admin/formviaform/workflow/action-node-option-delete/<?=$value->fvf_main_field_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a></td>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $("#questionId1").select2({
        placeholder:"Select Question"
    });
    $("#userlist-select").select2({
        placeholder:"Select User",
    });
    $("#answer_option_id").select2({
        placeholder:"Select Option"
    });
    $("#sample_1").DataTable();
    $('#questionId1').on('change', function(e) {
        e.preventDefault();
        var question_id = $(this).val();
        getQuestionOptions(question_id);
    });
    function getQuestionOptions(question_id) {
        $.ajax({
            url: site_url + "admin/form_via_form/FormViaFormWorkFlowController/ajaxQuestionOptions",
            type: 'GET',
            data: { question_id: question_id },
            contentType: 'application/json', // Corrected attribute name
            cache: false,
            timeout: 20000,
            success: function(responseData) {
                $('#answer_option_id').find('option').remove();
                $('#answer_option_id').append($("<option></option>").attr("value", '').text("---Select Option---"));
                if (responseData) { // Use a different variable name here
                    var parsedData = JSON.parse(responseData);
                    $.each(parsedData, function(key, value) {
                        $('#answer_option_id').append($("<option></option>").attr("value", value.fvf_main_field_option_id).text(value.fvf_main_field_option_name));
                    });
                }
            }
        });

    }
</script>