<form name="limitForm" method="post" action="<?=site_url();?>admin/computervision/ComputerVisionController/tagControlLimitStoreNew">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

    <?php 
    $tag_limitControl = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$tag_id);?>
    <input type="hidden" name="tag_id" value="<?=$tag_id;?>">
    <input type="hidden" name="resource_id" value="<?=$resource_id; ?>">
    <input type="hidden" name="tag_type" value="<?=$parameter_name; ?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="lower_limit" class="form-label"> TimeLine limit </label>
                    <input type="number" min="0" name="linespeed_limit" class="form-control" placeholder="TimeLine Limit" value="<?= ($tag_limitControl) ? $tag_limitControl->linespeed_limit : '';?>" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'required=""' : '') : '';?> />
                </div>
            </div>
            <div class="col-md-12">
                <div class="m-checkbox-inline">
                    <label class="m-checkbox m-checkbox--brand">
                        <input type="checkbox" name="islinespeed" value="1" <?= ($tag_limitControl) ? ($tag_limitControl->islinespeed == '1' ? 'checked' : '') : '';?> >isTimeLine Tag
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
					<button type="Submit" class="btn btn-success">
						Submit
					</button>
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
</form>