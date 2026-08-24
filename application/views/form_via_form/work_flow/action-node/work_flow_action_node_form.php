<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <?php $this->load->view('form_via_form/work_flow/action-node/work_flow_action_node_header',["form_id"=>$form_id,"left_form_id"=>$left_form_id,"active_flow"=>"form"]); ?>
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
                                        Action-Form Workflow - (<?=$left_form_data->fvf_main_form_name;?>)
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form class="m-form m-form--fit m-form--label-align-right" id="ifBlockForm" method="post" action="<?=site_url();?>admin/formviaform/workflow/action-node-form-store">

                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            
                            <input type="hidden" name="form_id" value="<?=$form_id?>">

                            <input type="hidden" name="left_form_id" value="<?=$left_form_id?>">

                            <div class="m-portlet__body">
                                <div class="row col-md-12">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Users</label>
                                        <select class="form-control" id="userlist-select" name="user_ids[]" multiple>
                                            <option value="">Select User</option>
                                            <?php foreach($user_list as $user):?>
                                                <option value="<?=$user->user_id;?>" <?=is_array($left_form_data->fvfmain_workflow_users_ex) && in_array($user->user_id,$left_form_data->fvfmain_workflow_users_ex) ? 'selected' : '';?>><?=$user->name;?></option>
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <p><strong>Note:</strong> This is a form-level action workflow where assigned users are considered as responsible for non-conformance (NC) issues. Whenever an auditor marks a question as NC, an API checks for matching workflow conditions; if found, these assigned users are automatically recognized as NC responsible users. The priority of this workflow is high(first-level).</p>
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
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $("#userlist-select").select2({
        placeholder:"Select Users"
    });
</script>