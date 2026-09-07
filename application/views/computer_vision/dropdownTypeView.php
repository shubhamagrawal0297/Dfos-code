<form name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagClassificationManualFieldDropdown">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

    <input type="hidden" name="tag_id" value="<?=$value->tag_id;?>">
    <div class="m-portlet__body">
        <div class="drop-downdiv">
        <?php 
        $dropdown_data = $this->Sitefunction->fetchData("tag_dropdown",array("tag_id"=>$value->tag_id));
        if(count($dropdown_data) > 0) {
            foreach ($dropdown_data as $dkey => $dvalue) { ?>
            <div class="row <?= ($dkey == 0) ? '' : 'additionalDrop'?>">
                <div class="col-md-12">
                    <div class="form-group">
                        <input type="text" name="dropOld[<?=$dvalue->id?>]" class="form-control" required="" value="<?= $dvalue->dropdown?>" />
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <i class="fa <?= ($dkey == 0) ? 'fa-plus-circle addDropdown' : 'fa-minus-circle removeDropdown';?>" data-tag="<?=$dvalue->id?>"></i>
                    </div>
                </div>
            </div> <?php 
            } ?>
            <?php
        } else { ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <input type="text" name="drop[]" class="form-control" required="" />
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <i class="fa fa-plus-circle addDropdown"></i>
                    </div>
                </div>  
            </div>
            <?php
        }
        ?>
            
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
		<div class="m-form__actions">
			<div class="row">
				<div class="col-12">
					<button type="Submit" class="btn btn-success">
						Submit
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
</form>
<script>
    $(document).on('click', '.addDropdown', function(){
		var tagID = $(this).parents('.modal').attr('data-rel');
		var lastDiv = '<div class="row col-md-12 additionalDrop">\
							<div class="form-group col-md-10">\
								<input type="text" name="drop[]" class="form-control" />\
							</div>\
							<div class="form-group col-md-2">\
								<i class="fa fa-minus-circle removeDropdown"></i>\
							</div>\
                        </div>';
		$('.drop-downdiv').append(lastDiv);
	});
</script>