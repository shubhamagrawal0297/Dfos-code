<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <?php $this->load->view('form_via_form/work_flow/action-node/work_flow_action_node_header',["form_id"=>$form_id,"left_form_id"=>$left_form_id,"active_flow"=>"question"]); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Action-Question Workflow - (<?=$left_form_data->fvf_main_form_name;?>)
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/action-node-question-store">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <input type="hidden" name="form_id" value="<?=$form_id?>">
                        <input type="hidden" name="left_form_id" value="<?=$left_form_id?>">
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Question</th>
                                    <th>Users</th>
                                    <th width="100">Target Days</th>
                                    <th>Is-Volunteer</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach($questions as $key => $question):
                                        $question->fvf_main_field_workflow_users_ex = explode(',',$question->fvf_main_field_workflow_users);
                                ?>
                                    <tr>
                                        <input type="hidden" name="question_id[<?=$question->fvf_main_field_id;?>]" value="<?=$question->fvf_main_field_id;?>">
                                        <td><?=$question->fvf_main_field_name;?></td>
                                        <td>
                                            <select class="form-control userlist-select" name="user_ids[<?=$question->fvf_main_field_id;?>][]" style="width: 100%;" multiple>
                                                <option value="">Select User</option>
                                                <?php foreach($user_list as $user):?>
                                                    <option value="<?=$user->user_id;?>" <?=is_array($question->fvf_main_field_workflow_users_ex) && in_array($user->user_id,$question->fvf_main_field_workflow_users_ex) ? 'selected' : '';?>><?=$user->name;?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </td>
                                        <td><input type="text" name="target_date_days[<?=$question->fvf_main_field_id;?>]" class="form-control" value="<?=$question->fvf_main_field_workflow_targetdate;?>"></td>
                                        <td><input type="checkbox" name="is_volunteer[<?=$question->fvf_main_field_id;?>]" value="1" style="width: 20px;height: 20px;" <?=$question->fvf_main_field_workflow_is_volunteer == 1 ? "checked" : "";?>></td>
                                    </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                        <div class="col-md-12">
                            <p><strong>Note:</strong> This is a question-level action workflow where assigned users for a particular question are considered responsible for non-conformance (NC) issues. Whenever an auditor marks a question as NC, an API checks for matching workflow conditions; if found, these assigned users are automatically recognized as NC responsible users. If you mark the 'is_volunteer' checkbox, in that case, there is an option for the auditor to select any user from the above-selected users as a dropdown. The priority of this workflow is second-level</p>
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
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $(".userlist-select").select2({
        placeholder:"Select Users"
    });
    $("#sample_1").DataTable();
</script>