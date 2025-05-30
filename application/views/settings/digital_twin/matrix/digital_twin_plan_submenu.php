<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<div class="row p-4 bg-white ml-0 mr-0" style="margin-top: 20px; margin-bottom: 20px;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">
            <a href="<?=site_url();?>admin/line/quantity-base-plan/<?=$line_id?>" class="btn btn-twins <?=$active_plan == 'plan_quantity' ? 'btn-success': 'btn-default';?> ">
                Quantity Based Production Planning
            </a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url()?>admin/line/model/plan/<?=$line_id;?>" class="btn btn-twins <?=$active_plan == 'add_model' ? 'btn-success' : 'btn-default';?>">
                Add Models
            </a>
        </div>
    </div>
</div>