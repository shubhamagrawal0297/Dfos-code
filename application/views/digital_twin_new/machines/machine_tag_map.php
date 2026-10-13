<style type="text/css">
	.select2-dropdown{
		z-index: 1050 !important;
	}
	.select2-container{
		text-align: left;
	}
	.select2-search__field{
		width: 100% !important;
	}
</style>
<form id="submit_map"  action="<?=site_url();?>admin/digital_twin_new/DigitalTwinNewMachineController/updateTag" method="post">

	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	
	<input type="hidden" name="machine_id" value="<?=$machine_id;?>">
		<!-- <p class="mb-3 pl-0" style="text-align: left;">Name : &nbsp;<?=$machine_data->location_name;?></p> -->
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label class="form-label">Map Tag</label>
				<select class="form-control m-select2" placeholder="Operator" id="tag_assigned" name="tag_assigned" style="width:100%;">
					<option value="">Select Tag</option>
					<?php 

					//$selected_modules = !empty($machine_data->operator_assigned) ? explode(',',$machine_data->operator_assigned) : array();
					foreach ($machine_tags as $value) { 
					?>
					<option value="<?=$value->name;?>" <?=($value->id == $machine_tag_mappings[0]->machine_tag_id) ? "selected" : "";?>><?=$value->name;?></option>
					<?php
					}
					?>
				</select>
			</div>
			<div class="m-form__actions">
				<div class="row">
					<button type="Submit" class="btn btn-success">
						Submit
					</button>
				</div>
			</div>
		</div>
	</div>
</form>

<script type="text/javascript">
    $('#tag_assigned').select2({
        //dropdownParent: $('#map-tagmodel'),
        placeholder:"Select Tag",
        tags: true,
      //   createTag: function (params) {
	  //   var term = $.trim(params.term);

	  //   if (term === '') {
	  //     return null;
	  //   }
	  //   if ($.isNumeric(term) == true) {
	  //   	alert('tag can not be numeric');
	  //     return false;
	  //   }

	  //   return {
	  //     id: term,
	  //     text: term,
	  //     newTag: true // add additional parameters
	  //   }
	  // }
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
			 	$('#map-tagmodel').modal('hide');
			}
		});
	});
</script>