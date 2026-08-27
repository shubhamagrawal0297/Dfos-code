<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <?php $this->load->view('form_via_form/work_flow/action-node/work_flow_action_node_header',["form_id"=>$form_id,"left_form_id"=>$left_form_id,"active_flow"=>"answer"]); ?>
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
                                        Action-Answer Workflow - (<?=$left_form_data->fvf_main_form_name;?>)
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form class="m-form m-form--fit m-form--label-align-right" id="ifBlockForm" method="post" action="<?=site_url();?>admin/formviaform/workflow/action-node-store">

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
                                        <label class="form-label">Answer</label>
                                        <input type="text" required name="answer_value" class="form-control">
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
                                    <div class="col-md-4 mb-3">
                                        <label>Target Date Days</label>
                                        <input type="number" name="target_date_days" value="" class="form-control" min="0">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>NC Form</label>
                                        <select class="form-control" id="ncformlist-select" name="nc_form_id">
                                            <option value="">Select Form</option>
                                            <?php foreach($ncforms as $form):?>
                                                <option value="<?=$form->fvf_main_form_id;?>"><?=$form->fvf_main_form_name;?></option>
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label>Is User Dropdown(Volunteer)</label>
                                        <br><input type="checkbox" name="is_user_dropdown" value="1" class="checkbox" min="0">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <p><strong>Note:</strong> This is an answer-level action workflow where assigned users for a specific question's matched answer are considered responsible for non-conformance (NC) issues. Whenever an auditor marks a question as NC, an API checks for matching workflow conditions; if found, these assigned users are automatically recognized as NC responsible users. If you mark the 'is_volunteer(is dropdown user)' checkbox, there is an option for the auditor to select any user from the above-selected users using a dropdown. The priority of this workflow is at the fourth level.</p>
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
                                <th>ID</th>
                                <th>Question</th>
                                <th>Answer</th>
                                <th>Users</th>
                                <th>Is Dropdown</th>
                                <th>Target Days</th>
                                <th>NC-form</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach($list as $key => $value):
                                    $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value->question_id),"fvf_main_field_name as question_name")[0] ?? "";
                                    $value->question_name = $question_data->question_name;
                                    $value->user_names = $this->User->getUsernamesFromIds($value->user_ids);
                                    $value->nc_form_name = "";
                                    if($value->nc_form_id):
                                        $value->nc_form_name = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->nc_form_id),"fvf_main_form_name")[0]->fvf_main_form_name ?? "";
                                    endif;
                            ?>
                                <tr>
                                    <td><?=$key+1;?></td>
                                    <td><?=$value->question_name;?></td>
                                    <td><?=$value->answer_value;?></td>
                                    <td><?=$value->user_names;?></td>
                                    <td><?=$value->is_user_dropdown ? 'Yes' : '';?></td>
                                    <td><?=$value->target_date_days;?></td>
                                    <td><?=$value->nc_form_name;?></td>
                                    <td><a href="<?=site_url();?>admin/formviaform/workflow/action-node-delete/<?=$value->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a></td>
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
    })
    $("#ncformlist-select").select2({
        placeholder:"Select Form"
    });
    $("#sample_1").DataTable();
</script>