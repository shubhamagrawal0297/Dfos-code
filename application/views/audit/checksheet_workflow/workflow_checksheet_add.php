<?php $this->load->view("layout/header");?>

<div class="m-content">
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
                                Checksheet workflow Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/workflow/checksheetlevel/insert">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label class="form-label">Checksheet<span id="alert">*</span></label>
                            <select class="form-control m-select2" id="checksheet_id_id" name="checksheet_id" required>
                                <?php foreach ($checksheet_list as $key => $value) {
                                ?>
                                <option value="<?=$value->checksheet_id;?>" <?=isset($edit_data) && $value->checksheet_id == $edit_data->checksheet_id ? "selected" : "";?>><?=$value->checksheet_name;?></option>
                                <?php }
                                ?>
                            </select>
                        </div>
                        <div class="form-group m-form__group row">
                            <select class="form-control m-select2 DynamicSelect" name="user_id[]" style="width: 100%;" multiple>
                                <option value="">Select User</option>
                                <?php 
                                    foreach ($userlist as $keyU => $value_u) {
                                ?>
                                <option value="<?=$value_u->user_id;?>" <?=isset($edit_data) && is_array($edit_data->checksheet_workflow_users) && in_array($value_u->user_id,$edit_data->checksheet_workflow_users) ? "selected" : "";?>><?=$value_u->name;?></option>
                                <?php }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a  href="<?=site_url();?>admin/checksheet/workflow/checksheetlevel/add" type="reset" class="btn btn-secondary">
                                        Cancel
                                    </a>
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
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th style="width: 20%;">Controls</th>
                        <th>Checksheet Name</th>
                        <th>Users</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($checksheet_workflows as $key => $value) {
                            $user_name = "";
                            if($value->checksheet_workflow_users){
                                $user_name = $this->User->getUsernamesFromIds($value->checksheet_workflow_users); 
                            }
                    ?>
                        <tr>
                            <td>
                                <a class="btn action_btn" href="<?=site_url();?>admin/checksheet/workflow/checksheetlevel/add?checksheet_id=<?=$value->checksheet_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
                            </td>
                            <td>
                                <?=$value->checksheet_name;?>
                            </td>
                            <td>
                                <?=$user_name;?>
                            </td>
                            <td>
                                <input data-switch="true" class="checksheet_workflow_status make-switch" rel="<?=$value->checksheet_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if($value->is_checksheet_flow == 1){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                            </td>
                        </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        "drawCallback": function( settings ) {
            $('.DynamicSelect').select2({
                placeholder:"--- Select User ---"
            });
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#checksheet_id_id').select2({
        placeholder:"Select CheckSheet"
    }); 
    $('.DynamicSelect').select2({
        placeholder:"--- Select User ---"
    }); 
</script>
<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.checksheet_workflow_status', function(e, state) {
        var status = e.target.checked;
        var checksheet_id = $(this).attr("rel");
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/audit/ChecksheetWorkflowController/checksheetWorkflowStatus',
            data:{status:status,id:checksheet_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    }); 
</script>