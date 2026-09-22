<form action="<?=site_url();?>admin/module/ModuleController/alertDataStore" method="post">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="id" value="<?=(!empty($alert_data) && $alert_data->id > 0 ? $alert_data->id : 0); ?>" />
    <input type="hidden" name="module_id" value="<?=$module_id;?>">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                <label class="form-label">Resources</label>
                <select class="form-control m-input" id="resourceId" name="resource_ids[]" multiple required style="width: 100%;">
                    <option value="">Select Resource</option>
                    <?php foreach ($machine_list as $mkey => $mvalue) : ?>
                        <option value="<?=$mvalue->location_id?>" <?=(!empty($resource_edit_id) && is_array($resource_edit_id) && in_array($mvalue->location_id,$resource_edit_id) ? 'selected' : '');?> ><?=$mvalue->location_name?></option>
                    <?php endforeach; ?>
                </select>
                <label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                <label class="form-label">Users</label>
                <select class="form-control m-input" id="userId" name="user_ids[]" multiple required style="width: 100%;">
                    <option value="">Select Users</option>
                    <?php foreach ($users as $ukey => $uvalue) : ?>
                        <option value="<?=$uvalue->user_id?>" <?=(!empty($resource_edit_id) && is_array($user_edit_id) && in_array($uvalue->user_id,$user_edit_id) ? 'selected' : '');?> ><?=$uvalue->username?></option>
                    <?php endforeach; ?>
                </select>
                <label><input type="checkbox" id="checkAllUsers" name="checkAllUsers"> Select All</label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group m-form__group">
                <label class="form-label">Time Duration</label>
                <input class="form-control m-input" type="number" min="5" max="100" name="time_duration" value="<?=(!empty($alert_data) && !empty($alert_data->time_duration) ? $alert_data->time_duration : 0 );?>" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <button type="Submit" class="btn btn-success">
                Submit
            </button>
        </div>
    </div>
</form>
<script>
    $("#resourceId").select2({
        placeholder: 'Select Resources.'
    });
    $("#userId").select2({
        placeholder: 'Select Users.'
    });
    $("#checkAll").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#resourceId > option").prop("selected", "selected");
            $("#resourceId").trigger("change");
	    }else{
	    	$("#resourceId").val('').change();
	    }
	});

    $("#checkAllUsers").click(function(){
	    if($(this).prop('checked') == true ){
	        $("#userId > option").prop("selected", "selected");
            $("#userId").trigger("change");
	    }else{
	    	$("#userId").val('').change();
	    }
	});
</script>