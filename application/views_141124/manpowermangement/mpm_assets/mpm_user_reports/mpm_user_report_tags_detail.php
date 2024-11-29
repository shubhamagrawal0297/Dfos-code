<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
?>
<?php $this->load->view("layout/header");?>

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
    .NotokPoint{
        border-left: 9px solid red;
    }
    .OkNAPoint{
        border-left: 9px solid green;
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
    .lableName{
        font-size: 14px;
        color: #1589C2;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="AuditView" style="border-radius: 0;text-align: center;">
                <strong style="text-align: center;font-size: 15px;">Tags Audit View</strong>
            </div>
            <div class="AuditView">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <a href="<?=$_SERVER['HTTP_REFERER'];?>" class="btn btn-default">Back</a>
                    </div>
                </div>
                <div class="AuditData row">
                    <style type="text/css">
                        .tasktable th{
                            font-weight: bold;
                        }
                    </style>
                    <div class="col-md-6">
                        <p><strong class="lableName">Tag Data</strong>
                        <table class="table tasktable">
                            <tbody>
                                <tr>
                                    <th>Department</th>
                                    <td><?=$tags_detail->department_name;?></td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td><?=$tags_detail->location_name;?></td>
                                </tr>
                                <tr>
                                    <th>Machine</th>
                                    <td><?=$tags_detail->machine_name;?></td>
                                </tr>
                                <?php
                                    foreach ($tags_detail->audit_form_array as $key => $value) {
                                ?>
                                    <tr>
                                        <th><?=$value->tags_field_name;?></th>
                                        <td><?=$value->tags_field_answer;?></td>
                                    </tr>
                                <?php
                                    }
                                ?>
                                <tr>
                                    <th>Assigned To</th>
                                    <td><?=$tags_detail->assignto_name;?></td>
                                </tr>
                                <tr>
                                    <th>Audit Date</th>
                                    <td><?=$tags_detail->audit_date;?></td>
                                </tr>
                                <tr>
                                    <th>Audit Remark</th>
                                    <td><?=$tags_detail->audit_remark;?></td>
                                </tr>
                                <tr>
                                    <th>Tag Image</th>
                                    <td><div class="imageviewlargepopup"><img style="border: 1px solid black;" src="<?=$tags_detail->tags_image;?>" width="100" height="100"></div></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <p><strong class="lableName">Task Data</strong>

                        <table class="table tasktable">
                            <tbody>
                                <?php
                                    foreach ($tags_detail->task_form_array as $key => $value) {
                                ?>
                                    <tr>
                                        <th><?=$value->task_field_name;?></th>
                                        <td><?=$value->task_field_answer;?></td>
                                    </tr>
                                <?php
                                    }
                                ?>

                                <tr>
                                    <th>Completion Date</th>
                                    <td><?=$tags_detail->task_completion_date !='0000-00-00' ? date("d M, Y",strtotime($tags_detail->task_completion_date)) : '';?></td>
                                </tr>
                                <tr>
                                    <th>Task Remark</th>
                                    <td><?=$tags_detail->task_remark;?></td>
                                </tr>
                                <tr>
                                    <th>Tag Status</th>
                                    <td><?=$tags_detail->task_status == 0 ? "Pending" : "Completed"; ?></td>
                                </tr>
                                <tr>
                                    <th>Task Status</th>
                                    <td><?=$tags_detail->task_status == 0 ? "Pending" : "Completed"; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>