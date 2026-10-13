<style type="text/css">
    #email_notification_users{
        z-index: 10000 !important;
        width: 100% !important;
    }
</style>
<form action="<?=site_url('admin/facility_reservations/FacilityController/updateEmailUsers');?>" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="facility_id" value="<?=$facility_id;?>">
    <label>
        <strong>Facilities :</strong> <?=$facilities->name;?>
    </label>
    <div class="row">
        <div class="col-md-12 form-group">
            <select class="form-control m-input" id="email_notification_users" name="email_notification_users[]" multiple="multiple" style="width:100% !important; z-index: 1000 !important;">
                <option value="">Select Userss</option>
                <?php if(!empty($users)) : ?>
                    <?php foreach ($users as $rkey => $row) : ?>
                        <?php if(is_array($approvers) && !in_array($row->user_id,$approvers) && is_array($coordinators) && !in_array($row->user_id,$coordinators)) : ?>
                        <option value="<?=$row->user_id;?>" <?=(is_array($active_users) && in_array($row->user_id,$active_users)) ? 'selected' : '';?> ><?=$row->name;?></option>
                        <?php endif;?>
                    <?php endforeach; ?>
                <?php endif;?>
            </select>
        </div>
        <div class="col-md-12  group-btn" style="text-align: right;margin-top: 15px;">
            <button type="Submit" class="btn btn-success">Submit</button>
        </div>
    </div>
</form>
<script type="text/javascript">
    $("#email_notification_users").select2({
        //dropdownParent: $("#user_email_map_model"),
        placeholder : "Select Users"
    });
</script>