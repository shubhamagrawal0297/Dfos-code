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
    .Completed{
        color:green;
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
    <div class="row">
        <div class="col-md-12">
            <div class="AuditView" style="border-radius: 0;text-align: center;">
                <strong style="text-align: center;font-size: 15px;">My Task</strong>
            </div>
            <?php
                if($mom_data !='' && count($mom_data) > 0) {

                    foreach ($mom_data as $key => $value) {
                        
            ?>
            <a style="color: black;text-decoration: none;" href="<?=site_url();?>admin/mom/task/tome/insertview/<?=$value->mom_task_id;?>">
                <div class="AuditView <?=$value->mom_task_status;?>">
                    <p><strong>Task <?=$key+1;?>.</strong> : <?=$value->mom_task_question;?></p>
                </div>
            </a>
            <?php
                    }
                }
            ?>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>

<script type="text/javascript">
    $(".myAudits").addClass("m-menu__item--active");
</script>