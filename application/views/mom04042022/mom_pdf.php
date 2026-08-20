<?php 
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
?>
 <html>
<head>
    <title>Convert HTML to PDF in CodeIgniter using Dompdf</title>
	<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-3.5.1.min.js"></script>
	<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/bootstrap/bootstrap-3.3.7.min.css" />
	<script src="<?= site_url(); ?>assets/externaljscss/bootstrap/bootstrap-3.4.1.min.js"></script>
</head>
<body>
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
	                <div class="col-md-12">
	                    <table class="table table-bordered">
	                        <thead>
	                            <tr>
	                                <th>Employee Name</th>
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
	            </div>
	            <hr>
	            <div class="col-md-12 row">
	                <div class="col-md-12">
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
	            <div class="col-md-12">
	                <p><strong>Meeting Description</strong>
	                <p><?=$mom_data->mom_description;?></p>
	            </div>
	            <hr>
	            <div class="col-md-12">
	                <p><strong>Meeting Location</strong>
	                <p><?=$mom_data->mom_location;?></p>
	            </div>
	            <hr>
	            <?php if($mom_data->user_id == $login_id) { ?>
	            <hr>
	            <div class="col-md-12 row">
	                <div class="col-md-12">
	                    <table class="table table-bordered" style="width: 100%;">
	                        <thead>
	                            <tr>
	                                <th><strong>Task Name</strong></th>
	                                <th><strong>Assigned to</strong></th>
	                                <th><strong>Target Date</strong></th>
	                                <th><strong>Status</strong></th>
	                                <th><strong>Remark</strong></th>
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
</body>
</html>
