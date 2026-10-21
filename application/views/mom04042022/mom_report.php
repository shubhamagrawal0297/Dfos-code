<?php 
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$this->load->view("layout/vendor_header");
?>
<style type="text/css">
    p{
        margin-top: 12px;
        margin-bottom: 18px;
        font-size: 16px;
    }
    .review_on_div p{
        font-size: 15px;
    }
    .review_on_div strong{
        width: 20%;
        display: inline-block;
    }
    .review_on_div span{
        margin-left: 10px;
        font-weight: bold;
    }
    th,td{
        font-size: 16px;
    }
    .Pending{
        background: yellow;
    }
    .WIP{
        background:orange;
    }
    .Complete{
        background:green;
    }
    hr{
        margin-top: 1rem;
        margin-bottom: 1rem;
        width: 100%;
        border-top: 2px solid lightgrey;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body row">
            <div class="col-md-12">
                <p style="text-align: center;text-decoration: underline;font-weight: bold;">Meeting No : <?=$mom_data->mom_no;?></p>
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting Subject</strong> : <?=$mom_data->mom_subject;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting Date</strong> : <?=$mom_data->mom_date;?></p>
                </div>
            </div>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting StartTime</strong> : <?=$mom_data->mom_start_time;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting EndTime</strong> : <?=$mom_data->mom_end_time;?></p>
                </div>
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Employee Name</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $employee_list = $mom_data->employee_list;

                                foreach ($employee_list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->person_name;?></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Vendor/3p Name</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $vendor_3p_list = $mom_data->vendor_3p_list;

                                foreach ($vendor_3p_list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->person_name;?></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="col-md-12 row">
            <div class="col-md-6">
                <p><strong>Meeting Description</strong>
                <p><?=$mom_data->mom_description;?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Meeting Location</strong>
                <p><?=$mom_data->mom_location;?></p>
            </div>
            </div>
            
            <?php if($task_list_vendors !='' && count($task_list_vendors) > 0) { ?>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Task Name</strong></th>
                                <th><strong>Assigned to</strong></th>
                                <th><strong>Target Date</strong></th>
                                <th><strong>Status</strong></th>
                                <th><strong>Remark</strong></th>
                                <th><strong>Attachment</strong></th>
                                <th><strong>Completed Date</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach ($task_list_vendors as $key => $value) {
                            ?>
                            <tr>
                                <td><a href="<?=site_url();?>admin/mom/task/tome/vendorinsertview/<?=$value->mom_task_id;?>" class=""><?=$value->mom_task_question;?></a></td>
                                <td><?=$value->vendor_email;?></td>
                                <td><?=$value->mom_task_targetdate;?></td>
                                <td><?=$value->mom_task_status == 1 ? "Completed" : "Pending";?></td>
                                <td><?=$value->mom_task_remark;?></td>
                                <td><?php if($value->mom_task_image){  ?>
                                    <a href="<?=site_url();?>uploads/mom_task_attach/<?=$value->mom_task_image;?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-download" aria-hidden="true"></i></a>
                                    <?php } ?></td>
                                <td><?=$value->mom_task_completeddate !='0000-00-00' ? $value->mom_task_completeddate : "";?></td>
                            </tr>
                            <?php
                                }
                            ?> 
                       </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>
        </div>
        
    </div>

</div>

<div class="modal fade" id="momEmailModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Send Pdf Email
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <form action="<?=site_url();?>admin/mom/email/report/<?=$mom_data->mom_id;?>" method="post">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="modal-body">
                    <div class="form-group m-form__group row">
                        <!-- <table class="table table-bordered" id="EmailListTable" style="width: 100%;">
                            <thead>
                                <th>Email</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input class="form-control m-input emailids" type="text" value=""  name="email_ids[]" required=""></td>
                                </tr>
                            </tbody>
                        </table>
                        <strong class="EmailAdd" style="font-size: 15px;text-decoration: underline;cursor: pointer;">Add Email</strong> -->
                        
                        <select class="form-control m-select2" id="userlistemail" name="email_ids[]" multiple required style="width: 100%;">
                            <?php
                                foreach ($user_list as $key => $value) {
                            ?>
                                <option value="<?=$value->email;?>"><?=$value->firstname." ".$value->lastname;?></option>
                            <?php
                                }
                            ?>
                        </select>
                        
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Send
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="momurlModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Send Public URL
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <form action="<?=site_url();?>admin/mom/public/url/<?=$mom_data->mom_id;?>" method="post">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                
                <div class="modal-body">
                    <div class="form-group m-form__group row">
                        <table class="table table-bordered" id="EmailListTable" style="width: 100%;">
                            <thead>
                                <th>URL</th>
                            </thead>
                            <tbody>
                                <tr>
                                    
                                    <td><input class="form-control m-input emailids" type="text" value="<?php echo current_url(); ?>"  name="url" required=""></td>
                                </tr>
                                <tr>
                                <th>3P Email</th>
                                </tr>
                              <?php
                                $vendor_3p_list = $mom_data->vendor_3p_list;

                                foreach ($vendor_3p_list as $key => $value) {
                              ?>
                                
                                <tr>
                                <td><input class="form-control m-input emailids" type="text" value="<?=$value->person_name;?>"  name="email_ids[]" required=""></td>
                                </tr>
                            <?php
                                }
                            ?>
                            </tbody>
                        </table>
                        
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Send
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

