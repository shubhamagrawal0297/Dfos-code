<!-- 
Created by : Maulik @11072024
Task : Popup view for section setting 
-->
<style>
    .select2-dropdown{
		z-index: 1050 !important;
	}
</style>
<?php $is_main_section_with_sub_sections = !empty($has_sub_sections); ?>
<form class="m-form m-form--fit m-form--label-align-right" method="post" id="sectionSettingForm" action="<?= site_url(); ?>admin/formviaform/main/field/store/section-setting" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <input type="hidden" name="section_id" value="<?= $section->fvf_section_id; ?>">
    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-6">
				<div class="form-group">
					<label for="example-email-input" class="form-label">
						Section Name <span class="required-star">*</span>
					</label>
					<input class="form-control m-input sectionName" type="text" value="<?= $section->fvf_section_name ?>" name="section_name" required="" placeholder="Section Name*">
				</div>
			</div>
            <?php if (!$is_main_section_with_sub_sections) { ?>
            <div class="col-md-6">
				<div class="form-group">
					<label class="form-label">Section Tags</label>
					<select class="form-control section_tags" name="section_tags" id="section_tags" data-placeholder="Select Tags" style="width: 100%">
                        <option value="">---Select Tags---</option>
                        <option value="0">No Tag</option> <!-- @maulik@18102024 ## Add option to deselect assigned tag -->
                        <?php foreach ($section_tags as $key => $value) {
                            if ($value->global_tag_id == $section->assigned_tag_id) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            
                        ?>
                            <option value="<?= $value->global_tag_id; ?>" <?= $selected; ?>><?= $value->global_tag_name; ?></option>
                        <?php } ?>
					</select>
				</div>
			</div>
            <?php } else { ?>
            <!-- //@kiran@15042025#universal_tag_id  -->
            <div class="col-md-6">
				<div class="form-group">
					<label class="form-label"> Universal Tag Id  </label>
					<input class="form-control m-input" type="number" value="<?=$section->universal_tag_id;?>" name="universal_tag_id" placeholder="Enter Universal Tag Id">
				</div>
			</div>
            <!-- end -->
            <?php } ?>
        </div>
        <?php if (!$is_main_section_with_sub_sections) { ?>
        <!-- @maulik@25092024 - ##sectionTags -->
        <div class="row">
            <div class="col-md-6">
				<div class="form-group">
					<label class="form-label">Section Users</label>
					<select class="form-control section_users" name="section_users[]" id="section_users" data-placeholder="Select User" multiple style="width: 100%">
                        <option value="">---Select User---</option>
                        <?php foreach ($assigned_user as $key => $resvalue) {
                            if (in_array($resvalue->user_id, explode(',', $section->fvf_section_users))) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            
                        ?>
                            <option value="<?= $resvalue->user_id; ?>" <?= $selected; ?>><?= $resvalue->name; ?></option>
                        <?php } ?>
					</select>
                    <!-- //@kiran@19012026#sectionwiseusersecondaryform -->
                    <span class="hint">
                        <strong>Note:</strong>
                        <small class="text-muted">(Please enable the section-wise audit flag for this form to activate section-wise user functionality.)</small>
                    </span>
                    <!-- end -->
				</div>
			</div>
            <!-- @kiran@10042025#sectionAnswerReferenceRequired -->
            <div class="col-md-6">
				<div class="form-group">
					<label class="form-label">Select Required Section</label>
					<select class="form-control m-select2 sectionlist_required" name="required_section_id" id="sectionlist_required" data-placeholder="Select option" style="width: 100%">
                        <?php if($section->required_section_id):?>
                            <option value="0">No section</option>
                        <?php else:?>
                            <option value="0">Select Section</option>
                        <?php endif; ?>
                        <?php foreach ($section_list as $key => $value) { ?>
                            <option value="<?= $value->fvf_section_id; ?>" <?=$section && $section->required_section_id == $value->fvf_section_id ? 'selected' : '';?>><?= $value->fvf_section_name; ?></option>
                        <?php } ?>
					</select>
                    <span class="hint">
                        <strong>Note:</strong>
                        <small class="text-muted">(Alert will show if the selected section is not submitted before submitting this section)</small>
                    </span>
				</div>
			</div>
        </div>
        <div class="row">
            <!-- //@kiran@15042025#universal_tag_id  -->
            <div class="col-md-6">
				<div class="form-group">
					<label class="form-label"> Universal Tag Id  </label>
					<input class="form-control m-input" type="number" value="<?=$section->universal_tag_id;?>" name="universal_tag_id" required="" placeholder="Enter Universal Tag Id">
				</div>
			</div>
            <!-- end -->
            <div class="col-md-6 answer_referenceaudit_check mt-4" style="display: none;">
				<div class="form-group mb-0">
                    <div class="m-checkbox-inline mt-2">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" value="1" class="checkbox" name="is_referenceaudit_filled" <?= ($section->is_referenceaudit_filled) ? "checked" : ''; ?>>
                            Verify Answer Reference Audit Submission for Required Section
                            <span></span>
                        </label>
                    </div>
                </div>  
            </div>
            <!-- End@kiran -->
        </div>
        <div class="row">
            <div class="col-md-3">
				<div class="form-group">
                    <div class="m-checkbox-inline mt-2">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" value="1" class="IsHideClass" name="is_hide_section" <?= ($section->is_hide_section) ? "checked" : ''; ?>>
                            Is Hide
                            <span></span>
                        </label>
                    </div>
                </div>  
            </div>
            <div class="col-md-3">
				<div class="form-group">
                    <div class="m-checkbox-inline mt-2">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" value="1" class="IsRepeatClass" name="is_repeat_section" <?= ($section->is_repeat_section) ? "checked" : ''; ?>>
                            Is Repeat
                            <span></span>
                        </label>
                    </div>
                </div>  
            </div>
            <!-- @kiran@02032026#sectionwiseNA -->
            <div class="col-md-3">
				<div class="form-group">
                    <div class="m-checkbox-inline mt-2">
                        <label class="m-checkbox m-checkbox--brand">
                            <input type="checkbox" value="1" class="IsNaSectionClass" name="is_section_na" <?= ($section->is_section_na) ? "checked" : ''; ?>>
                            Is NA (section)
                            <span></span>
                        </label>
                    </div>
                </div>
            </div>
            <!-- end@kiran@02032026#sectionwiseNA -->

            <div class="col-md-6 repeat_label_div"  style="<?= ($section->is_repeat_section) ? "display:block;" : 'display:none;'; ?>">
				<div class="form-group">
					<label for="example-email-input" class="form-label">
						Repeat Label 
					</label>
					<input class="form-control m-input is_repeat_label" type="text" value="<?= $section->is_repeat_label ?>" name="is_repeat_label" placeholder="Repeat Question Label">
                    <span class="repeat_label_error" style="color: red;"></span>
				</div>
			</div>
            
            <!-- @kiran@02032026#sectionwiseNA -->
            <div class="col-md-6 na_label_div"  style="<?= ($section->is_section_na) ? "display:block;" : 'display:none;'; ?>">
				<div class="form-group">
					<label for="example-email-input" class="form-label">
						NA Label (Section)
					</label>
					<input class="form-control m-input section_na_label" type="text" value="<?= $section->section_na_label ?>" name="section_na_label" placeholder="NA Label">
                    <span class="section_na_label_error" style="color: red;"></span>
				</div>
			</div>
            <!-- end@kiran@02032026#sectionwiseNA -->
        </div>
        <div class="row">
            <div class="col-md-6">
				<div class="form-group">
					<label for="example-email-input" class="form-label">
						Section Value <span class="required-star">*</span>
					</label>
					<input class="form-control m-input sectionValue" type="text" value="<?= $section->fvf_section_value ?>" name="fvf_section_value" required="" placeholder="Section Value*" step="1" oninput="this.value = this.value.replace(/[^0-9]/g, '');" >
				</div>
            </div>
        </div>
        <?php } ?>
        <!-- end -->
    </div>
    <?php if($allowQuestionCreation) { ?>
    <div class="m-portlet__foot m-portlet__foot--fit">
		<div class="m-form__actions text-left">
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
    <?php } ?>
</form>
<script type="text/javascript">
    $(document).ready(function() {
        $(".IsRepeatClass").change(function(){
            if($(this).is(":checked")){
                $('.repeat_label_div').show();
            } else {
                $('.repeat_label_div').hide();                
            }
        });

        //@kiran@02032026#sectionwiseNA
        $(".IsNaSectionClass").change(function(){
            if($(this).is(":checked")){
                $('.na_label_div').show();
            } else {
                $('.na_label_div').hide();                
            }
        });
        //end@kiran@02032026#sectionwiseNA

        $('#sectionSettingForm').on('submit', function(event) {
            if ($(".IsRepeatClass").is(":checked") && !$("input[name='is_repeat_label']").val()) {
                event.preventDefault();
                // $('.is_repeat_label').show();
                $('.repeat_label_error').text('Please fill out this field.')
            } else {
                // $('.is_repeat_label').hide();
            }
        });

        <?php if (!$is_main_section_with_sub_sections) { ?>
        if ($('.section_users').length) {
            $('.section_users').select2({
                placeholder: "Select Users",
                //dropdownParent: $('#sectionSettingsModal'),
            }).next().show();
        }

        // @maulik@25092024 - ##sectionTags
        if ($('.section_tags').length) {
            $('.section_tags').select2({
                placeholder: "Select Tags",
                //dropdownParent: $('#sectionSettingsModal'),
            }).next().show();
        }
        <?php } ?>
    });

    <?php if (!$is_main_section_with_sub_sections) { ?>
    //@kiran@10042025#sectionAnswerReferenceRequired
    if ($('#sectionlist_required').length) {
        $('#sectionlist_required').select2({
            placeholder:"Select Section"
        }).next().show();
        $("#sectionlist_required").on('change',function(e){
            $(".answer_referenceaudit_check").hide();
            if($(this).val() && $(this).val() != '0'){
                $(".answer_referenceaudit_check").show();
            }
            if ($(this).val() == '0') {
                $(".answer_referenceaudit_check input[type='checkbox']").prop('checked', false);
            }
        }).trigger('change');
    }
    <?php } ?>
    //end@kiran

</script>
<script>
$(document).ready(function () {
    $('.delete-section-image').on('click', function (e) {
        e.preventDefault();

        showSfStatusPopup({
            tone: 'delete',
            badge: 'Section Image',
            title: 'Are you sure?',
            text: 'You want to remove this section image!',
            showCancel: true,
            confirmText: 'Yes, remove it!',
            cancelText: 'Cancel',
            confirmColor: '#ef4444'
        }).then((result) => {
            if (!(result && (result.isConfirmed || result.value))) {
                return;
            }
            // Set hidden flag to indicate deletion
            $('#delete_section_image_flag').val('1');

            // Optionally hide the image + delete icon container
            $(this).closest('div').hide();

            showSfStatusPopup({
                tone: 'success',
                badge: 'Section Image',
                title: 'Done!',
                text: 'The section image will be removed on submit.',
                confirmText: 'OK'
            });
        });
    });
});
</script>
