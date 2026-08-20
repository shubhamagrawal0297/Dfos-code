<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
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
            <div class="row mb-3">
                <div class="col-md-4">
                    <a href="<?=$_SERVER['HTTP_REFERER'];?>" class="btn btn-default">Back</a>
                </div>
            </div>
            <div class="col-md-12">
                <p style="text-align: center;text-decoration: underline;font-weight: bold;">Meeting No : <?=$mom_detail->mom_no;?></p>
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting Subject</strong> : <?=$mom_detail->mom_subject;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting Date</strong> : <?=$mom_detail->mom_date;?></p>
                </div>
            </div>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting StartTime</strong> : <?=$mom_detail->mom_start_time;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting EndTime</strong> : <?=$mom_detail->mom_end_time;?></p>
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
                                $employee_list = $mom_detail->employee_list;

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
                                $vendor_3p_list = $mom_detail->vendor_3p_list;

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
                <p><?=$mom_detail->mom_description;?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Meeting Location</strong>
                <p><?=$mom_detail->mom_location;?></p>
            </div>
            </div>
            
            <?php if($task_list !='' && count($task_list) > 0 || $task_list_vendors !='' && count($task_list_vendors) > 0) { ?>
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
                                foreach ($task_list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->mom_task_question;?></td>
                                <td><?=$value->firstname." ".$value->lastname;?></td>
                                <td><?=$value->mom_task_targetdate;?></td>
                                <td><?=$value->mom_task_status == 1 ? "Completed" : "Pending";?></td>
                                <td><?=$value->mom_task_remark;?></td>
                                <td><a href="<?=site_url();?>uploads/mom_task_attach/<?=$value->mom_task_image;?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-download" aria-hidden="true"></i></a></td>
                                <td><?=$value->mom_task_completeddate !='0000-00-00' ? $value->mom_task_completeddate : "";?></td>
                            </tr>
                            <?php
                                }
                            if($task_list_vendors)
                                {
                                foreach ($task_list_vendors as $key => $value_v) {
                            ?>
                            <tr>
                                <td><?=$value_v->mom_task_question;?></td>
                                <td><?=$value_v->vendor_email;?></td>
                                <td><?=$value_v->mom_task_targetdate;?></td>
                                <td><?=$value_v->mom_task_status == 1 ? "Completed" : "Pending";?></td>
                                <td><?=$value_v->mom_task_remark;?></td>
                                <td><a href="<?=site_url();?>uploads/mom_task_attach/<?=$value_v->mom_task_image;?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-download" aria-hidden="true"></i></a></td>
                                <td><?=$value_v->mom_task_completeddate !='0000-00-00' ? $value_v->mom_task_completeddate : "";?></td>
                            </tr>
                            <?php
                                }
                                }
                            ?>                        </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

</div>

    
<?php $this->load->view("layout/footer");?>


