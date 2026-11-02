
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
                                Question workflow Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/workflow/insert">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label class="form-label">Checksheet<span id="alert">*</span></label>
                            <select class="form-control m-select2" id="checksheet_id_id" name="checksheet_id" required>
                                <?php foreach ($checksheet_list as $key => $value) {
                                ?>
                                <option value="<?=$value->checksheet_id;?>" <?=($checksheet_id && $checksheet_id == $value->checksheet_id ? 'selected' : '');?> ><?=$value->checksheet_name;?></option>
                                <?php }
                                ?>
                            </select>
                        </div>
                        <div class="form-group m-form__group row">
                            <style type="text/css">
                                #workflowtable th{
                                    font-weight: bold;
                                }
                            </style>
                            <div class="TableDiv" style="width: 100%;">
                                <?php
                                $data_new = array("questionlist"=>$questionlist,"userlist"=>$userlist);
                                $this->load->view("checksheet_workflow/workflow_add_filter",$data_new);
                                ?>
                            </div>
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
                                    <a  href="<?=site_url();?>admin/location/list" type="reset" class="btn btn-secondary">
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

<script type="text/javascript">
    $('#checksheet_id_id').select2({
        placeholder:"Select CheckSheet"
    }); 
    $('.DynamicSelect').select2({
        placeholder:"--- Select User ---"
    }); 
</script>
<script type="text/javascript">
    $("#checksheet_id_id").on("change",function(e){
        var checksheet_id = $(this).val();
        getWorkflowQuestions(checksheet_id);
    });
    function getWorkflowQuestions(checksheet_id) {
        $.ajax({
            url : site_url+"admin/audit/ChecksheetWorkflowController/getWorkflowQuestionsFilter",
            type : 'GET',
            timeout: 20000,
            cache: false,
            data : {checksheet_id:checksheet_id},
            success : function(data) { 
                $(".TableDiv").html(data);
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
</script>