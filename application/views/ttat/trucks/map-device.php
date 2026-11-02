<style type="text/css">
    .select2-container--open {
    z-index: 9999999
}
</style>
<?php if($device_idkey): ?>
<div style="text-align: right;">
    <form method="post" action="<?=site_url();?>admin/ttat/truck/map-truck-devices/delete">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
        <input type="hidden" name="truck_id" value="<?=$truck_id;?>">
        <input type="hidden" name="device_id" value="<?=$device_idkey;?>">
        <button type="submit" class="btn btn-danger mb-3" onclick="return confirm('Are you sure want to delete?')">Remove Device</button>
    </form>
</div>
<?php endif;?>

<form method="post" action="<?=site_url();?>admin/ttat/truck/map-truck-devices/store">
    <input type="hidden" name="truck_id" value="<?=$truck_id;?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <div class="form-group mb-2">
        <label>Devices</label>
        <select class="form-control device_id_id" name="device_id" required="" style="width: 100%;">
            <option value="">Select Device</option>
            <?php foreach($devices as $device): ?>
              <option value="<?=$device->id;?>" <?=$device_idkey && $device->id == $device_idkey ? 'selected' : '';?>><?=$device->name;?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary mr-2">Submit</button>
</form>

<script type="text/javascript">
    $(".device_id_id").select2();
</script>