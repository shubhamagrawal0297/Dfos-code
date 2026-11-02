<style type="text/css">
	.select2-dropdown {
		z-index: 1050 !important;
	}

	.select2-container {
		text-align: left;
	}

	.select2-search__field {
		width: 100% !important;
	}
</style>
<form id="limitForm" name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagControlLimitStore">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <?php 
    $tag_limitControl = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$tag_id);
    // print_r($tag_limitControl);
    ?>
    <input type="hidden" name="tag_id" value="<?=$tag_id;?>">
    <input type="hidden" name="resource_id" value="<?=$resource_id; ?>">
    <input type="hidden" name="tag_type" value="<?=$parameter_name; ?>">
    
    <div class="m-portlet__body">
        <!-- <h5>Dynamic Limits</h5> -->
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="min" class="form-label">Tag</label>
                    <select class="form-control inputclass" name="tags" id="tags">
                        <option value="">---Select Tags---</option><?php 
                        if($resourceSensorTags){
                            foreach ($resourceSensorTags as $tkey => $tvalue) {?>
                                <option value="<?="tag".$tvalue->tag_id?>" <?php if(isset($tag_limitControl)){if($tag_limitControl->tags == 'tag'.$tvalue->tag_id){ ?> selected="selected"<?php }} ?> ><?="tag".$tvalue->tag_id?></option>
                                <?php
                            }
                        }?>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="lower_limit" class="form-label">Lower limit (in percentage)</label>
                    <input type="number" name="lower_limit" class="form-control" placeholder="Lower Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->lower_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->tags ? 'required=""' : '') : '';?> />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="upper_limit" class="form-label">Upper limit (in percentage)</label>
                    <input type="number" name="upper_limit" class="form-control" placeholder="Upper Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->upper_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->tags ? 'required=""' : '') : '';?> />
                </div>
            </div>
        </div>
        <hr/>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="min" class="form-label">Min</label>
                    <input type="text" name="limit[]" class="form-control" placeholder="Enter Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->limit1 : '';?>" <?= (isset($tag_limitControl)) ? ($tag_limitControl->tags ? '' : '') : '';?> />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="max" class="form-label">Max</label>
                    <input type="text" name="limit[]" class="form-control" placeholder="Enter Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->limit2 : '';?>" <?= (isset($tag_limitControl)) ? ($tag_limitControl->tags ? '' : '') : '';?> />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="control-limit-1" class="form-label">Control Limit 1</label>
                    <input type="text" name="limit[]" class="form-control" placeholder="Control Limit 1" value="<?= ($tag_limitControl) ? $tag_limitControl->limit3 : '';?>" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="control-limit-2" class="form-label">Control Limit 2</label>
                    <input type="text" name="limit[]" class="form-control" placeholder="Control Limit 2" value="<?= ($tag_limitControl) ? $tag_limitControl->limit4 : '';?>" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="control-limit-3" class="form-label">Control Limit 3</label>
                    <input type="text" name="limit[]" class="form-control" placeholder="Control Limit 3" value="<?= ($tag_limitControl) ? $tag_limitControl->limit5 : '';?>" />
                </div>
            </div>
        </div>
        <hr/>
        <!-- <h5>TimeLine Limits</h5> -->
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="lower_limit" class="form-label">TimeLine limit</label>
                    <input type="number" min="0" name="linespeed_limit" class="form-control" placeholder="TimeLine Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->linespeed_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'required=""' : '') : '';?> />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="m-checkbox-inline">
                    <label class="m-checkbox m-checkbox--brand">
                        <input type="checkbox" name="islinespeed" value="1" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'checked' : '') : '';?> >isTimeLine Tag
                        <span></span>
                    </label>

                    <label class="m-checkbox m-checkbox--brand">
                        <input type="checkbox" name="is_deviation" value="1" <?= ($tag_limitControl) ? ($tag_limitControl->is_deviation == '1' ? 'checked' : '') : '';?>>is Standard Deviation
                        <span></span>
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
		<div class="m-form__actions">
			<div class="row">
				<div class="col-12">
                    <button type="button" title="Control Hitory" style="width: 145px; color:#6C7D91" class="btn btn-add" onclick="window.location.href='<?=site_url('admin/resource/allocation/view');?>/<?=$tag_id;?>?location=<?=$resource_id; ?>'"><img src="<?=site_url();?>assets/image_used/history.svg" style="margin-right: 6px;">Control History</button>
					<button type="Submit" class="btn btn-success">
						Submit
					</button>
					<button type="button" class="btn btn-secondary clear_limit" rel="<?=$tag_id?>" data-id="<?=$tag_limitControl->id;?>">Clear</button>
				</div>
			</div>
		</div>
	</div>
</form>
<!-- Include Select2 CSS -->


<!-- Include Select2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script type="text/javascript">
	$(document).on("click", ".clear_limit", function(){
        console.log('clear limit');
    	var tag_id = $(this).attr('rel');
    	var id = $(this).data('id');
    	if(id){
    		$.ajax({
	            type: 'GET',
	            url: site_url+"admin/computervision/ComputerVisionController/delete_tag_limit_data",
	            data: {id:id},
	            success: function (data) {
	            	location.reload();
	            }
	        });
    	}else{
			$('#limitForm')[0].reset();
			$('#limitForm').find('[name="islinespeed"]').prop('checked', false);
			$('#limitForm').find('[name="linespeed_limit"]').val('');
    		//$('#addLimit-'+tag_id).modal('toggle');
    	}
    });
</script>
