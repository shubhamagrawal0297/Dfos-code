<style type="text/css">
	.select2-dropdown{
		z-index: 1050 !important;
	}
</style>
<form class="m-form m-form--fit" id="submit_map" action="<?=site_url();?>admin/user/maparea/store" method="post">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	<input type="hidden" name="user_id" value="<?=$user_id;?>">
	<div class="m-portlet__body">
		<div class="row">
			<div class="col-md-12">
				<div class="form-group">
					<label class="form-label">Site </label>
					<select class="form-control" id="site_ids" name="site_id" style="width:100%;">
						<option value="">---Select Site---</option>
						<?php foreach ($site_list as $key => $value) { ?>
						<option value="<?=$value->site_id;?>"  <?=$user_data->site_id == $value->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
						<?php
							}
						?>
					</select>
				</div>
			</div>
		</div>
	</div>
	<div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success">
                        Submit
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
	
</form>

<script type="text/javascript">
	$("#site_ids").change(function(e){
		var site_id = $(this).val();
	});
</script>
<script type="text/javascript">
	$('#site_ids').select2({
		placeholder:"Select Site",
		//dropdownParent: $('#mapSitearea')
    });
</script>
<script type="text/javascript">
	$("#submit_map").submit(function(e) {
	    e.preventDefault();
	    $.ajax({
			type: 'post',
			url: $(this).attr('action'),
			data: $(this).serialize(),
			success: function () {
			 	$('#sample_1').DataTable().ajax.reload(null, false);
			 	$('#mapSitearea').modal('hide');
			}
		});
	});
</script>