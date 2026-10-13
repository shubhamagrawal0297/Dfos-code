<style type="text/css">
    .select2-container--open {
        z-index: 9999999
    }
</style>

<?php if($alarm_noti_data && $alarm_noti_data->action_status): ?>

<div class="alarm-action-detail">
    <p><strong>Action By : </strong><?=$alarm_noti_data->action_by_name;?></p>
    <p><strong>Action Remark : </strong><?=$alarm_noti_data->action_remark;?></p>
    <!-- <p><strong>Action Date : </strong><?=$alarm_noti_data->action_date;?></p> -->
    <p><strong>Action Status : </strong> <?=$alarm_noti_data->action_status_name;?></p>
    <p>
        <strong>Action Image : </strong>
        <?php if($alarm_noti_data->action_image):;?>
            <img src="<?=$alarm_noti_data->action_image;?>" width="100">
        <?php endif;?>
    </p>
</div>

<?php else:?>

<form method="post" action="<?=site_url();?>admin/ttat/web/my-alarm/notifications-close-store" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=$id;?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <div class="form-group mb-2">
        <label>Action Remark</label>
        <textarea class="form-control" name="action_remark" required></textarea>
    </div>
    <!-- <div class="form-group mb-2 mt-3">
        <label>Action Date</label>
        <input type="date" name="action_date" class="form-control" required>
    </div> -->
    <div class="form-group mb-4 mt-3">
        <label>Action Image</label>
        <input type="file" accept="image/*" name="action_image" class="form-control">
    </div>
    
    <button type="submit" class="btn btn-primary mr-2">Submit</button>

</form>

<?php endif;?>