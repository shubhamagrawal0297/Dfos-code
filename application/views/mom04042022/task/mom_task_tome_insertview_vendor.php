<?php 
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
?>
 <?php $this->load->view("layout/vendor_header"); ?>
<style type="text/css">
    .Pending{
        color: orange;
    }
    .Approved{
        color:green;
    }
    .Rejected{
        color:red;
    }
    .AuditView{
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }
    .AuditView > p{
        font-size: 13px;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
    <div class="m-portlet__body row">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="col-md-12">

            <div class="AuditView" style="border-radius: 0;text-align: center;">
                <strong style="text-align: center;font-size: 15px;">My Task</strong>
            </div>
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/vendortask/tome/insert" enctype="multipart/form-data">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="mom_task_id" value="<?=$mom_data->mom_task_id;?>">
            <?php
                if($mom_data !='') {
            ?>
            <div class="AuditView">
                <p><strong>Task </strong> : <strong><?=$mom_data->mom_task_question;?></strong></p>
                <p><strong>Target Date : </strong> <?=$mom_data->mom_task_targetdate;?></p>
                
                <?php if($mom_data->mom_task_status !=1) { ?>

                    <p><strong>Task Status</strong></p>
                    <p>
                        <select class="form-control m-select2" name="mom_task_status" id="mom_task_status">
                            <option value="0" <?=$mom_data->mom_task_status == 0 ? 'selected' : '';?>>Pending</option>
                            <option value="2" <?=$mom_data->mom_task_status == 2 ? 'selected' : '';?>>WIP</option>
                            <option value="1" <?=$mom_data->mom_task_status == 1 ? 'selected' : '';?>>Completed</option>
                        </select>
                    </p>
                    <p><strong>Completed Date<span id="alert">*</span></strong></p>
                    <p>
                        <input type="text" name="mom_task_completeddate" class="form-control m_datepicker_completedDate" required="" value="<?=$mom_data->mom_task_completeddate !='0000-00-00' ? $mom_data->mom_task_completeddate : "";?>">
                    </p>
                    <p><strong>Remark<span id="alert">*</span></strong></p>
                    <p><input type="text" name="mom_task_remark" class="form-control" required="" value="<?=$mom_data->mom_task_remark;?>"></p>

                <?php }else{ ?>

                    <p><strong style="color: blue;">Details</strong></p>
                    <p><strong>Status</strong></p>
                    <p>
                        <?php
                            if($mom_data->mom_task_status == 1){
                                echo "Completed";
                            }
                            if($mom_data->mom_task_status == 2){
                                echo "WIP";
                            }
                            if($mom_data->mom_task_status == 0){
                                echo "Pending";
                            }
                        ?>
                    </p>
                    <p><strong>Completion Date</strong>
                    <p><?=$mom_data->mom_task_completeddate;?></p>
                    <p><strong>Remark</strong></p>
                    <p><?=$mom_data->mom_task_remark;?></p>

                <?php }?>
                
                <?php if($mom_data->mom_task_status !=1) { ?>
                <div class="col-12" style="margin-top: 20px;">
                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                    <a href="<?=site_url();?>admin/mom/task/tome/list" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
                <?php } ?>
            </div>

            <?php
                }
            ?>

            </form>
        </div>
    </div>
</div>
</div>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body row">
            <div class="col-md-12">
                
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    
                </div>
                <div class="col-md-6">
                    
                </div>
            </div>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    
                </div>
                <div class="col-md-6">
                    
                </div>
            </div>
            <hr>
            <div class="col-md-12 row">
                
               
            </div>
            <hr>
            <div class="col-md-12 row">
            <div class="col-md-6">
                
            </div>
            <div class="col-md-6">
               
            </div>
            </div>
            
            
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong></strong></th>
                                <th><strong>Assigned to</strong></th>
                                <th><strong>Target Date</strong></th>
                                <th><strong>Status</strong></th>
                                <th><strong>Remark</strong></th>
                                <th><strong>Attachment</strong></th>
                                <th><strong>Completed Date</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
        
    </div>

</div>
    
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#mom_task_status').select2({
        placeholder:"Select MOM Task"
    });  
    //$(".TaskByme").addClass("m-menu__item--active");
    $(document).on('focus', '.m_datepicker_completedDate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
</script>