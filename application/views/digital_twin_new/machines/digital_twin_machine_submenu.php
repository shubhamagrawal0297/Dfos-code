<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<div class="row mb-0 p-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
    <div class="col-md-12 btn-twin-header pl-0 pr-0">
        <div class="btn-div">
            <a href="<?=site_url('admin/mould/add/')?><?=$location_id?>?type=<?=$type;?>" class="btn btn-twins <?=$active_machine == 'model' ? 'btn-success' : 'btn-default';?>">
                <?=(isset($user_role) && $user_role == 8 ? '' : 'Add')?> Models
            </a>
        </div>
        <?php if(!empty($production_type) && $production_type->production_planning_type == 'quantity') : ?>
        <div class="btn-div">
            <a href="<?=site_url('admin/production/quantity/add/')?><?=$location_id?>?type=<?=$type;?>" class="btn btn-twins <?=$active_machine == 'quantity' ? 'btn-success': 'btn-default';?> ">
                Quantity Based Production Planning 
            </a>
        </div>
        <?php endif; ?>
        <?php if(!empty($production_type) && $production_type->production_planning_type == 'time') : ?>
        <div class="btn-div">
            <a href="<?=site_url('admin/production/add/')?><?=$location_id?>?type=<?=$type;?>" class="btn btn-twins <?=$active_machine == 'time' ? 'btn-success' : 'btn-default';?>">
                Time Based Production Planning
            </a>
        </div>
        <?php endif; ?>
        <?php if(!empty($production_type) && $production_type->production_planning_type == 'shift') : ?>
        <div class="btn-div">
            <a href="<?=site_url('admin/production/shift/wise/add/')?><?=$location_id?>?type=<?=$type;?>" class="btn btn-twins <?=$active_machine == 'shift' ? 'btn-success' : 'btn-default';?>">
                Shift Based Production Planning
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<!-- <a style="float: right;" href="<?=$back_url;?>" class="btn btn-blueButton "> Back</a> -->