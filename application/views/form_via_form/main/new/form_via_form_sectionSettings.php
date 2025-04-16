<!-- 
Created by : Maulik @11072024
Task : Popup view for section setting 
-->
<style>
    .select2-dropdown{
        z-index: 1050 !important;
    }
</style>
<form class="m-form m-form--fit m-form--label-align-right" method="post" id="sectionSettingForm" action="<?= site_url(); ?>admin/formviaform/main/field/store/section-setting" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="section_id" value="<?= $section->fvf_section_id; ?>">
    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
    <div class="row modalBodyContent">
        <div class="col-md-12 mb-3">
            <span>Section Name</span>&nbsp;
            <input class="form-control m-input sectionName" type="text" value="<?= $section->fvf_section_name ?>" id="example-email-input" name="section_name" required="" placeholder="Section Name">
        </div>
        <div class="col-md-4 mb-3" style="display: inline-flex;">
            <input type="checkbox" name="is_hide_section" class="form-control IsHideClass" <?= ($section->is_hide_section) ? "checked" : ''; ?> value="1" style="width: 20px;height: 20px;">&nbsp;&nbsp; <span>Is Hide</span>
        </div>
        <div class="col-md-4" style="display: inline-flex;">
            <input type="checkbox" name="is_repeat_section" class="form-control IsRepeatClass" <?= ($section->is_repeat_section) ? "checked" : ''; ?> value="1" style="width: 20px;height: 20px;">&nbsp;&nbsp;<span>Is Repeat</span>
        </div>

        <!-- <div class="col-md-12 mb-3 repeat_label_div" style="<?= ($section->is_repeat_section) ? "display:block" : ''; ?>">
            <span>Repeat Label</span>&nbsp;
            <input class="form-control m-input is_repeat_label" style="width:100%" type="text" value="<?= $section->is_repeat_label ?>" name="is_repeat_label" placeholder="Repeat Question Label">
            <span class="repeat_label_error" style="color: red;"></span>
        </div> -->
        <div class="col-md-12 mb-3 repeat_label_div" style="<?= ($section->is_repeat_section) ? "display:block;" : 'display:none;'; ?>">
            <span>Repeat Label</span>&nbsp;
            <input class="form-control m-input is_repeat_label" style="width:100%" type="text" value="<?= $section->is_repeat_label ?>" name="is_repeat_label" placeholder="Repeat Question Label">
            <span class="repeat_label_error" style="color: red;"></span>
        </div>


    </div>
    <!-- @maulik@25092024 - ##sectionTags -->
    <div class="row" style="padding-top: 10px">
        <div class="col-md-12">
            <span>Section Tags</span>&nbsp;
            <select class="form-control m-select2 section_tags" id="section_tags" name="section_tags" style="width:100%;">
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
    <!-- end -->

    <div class="row" style="padding-top: 10px">
        <div class="col-md-12">
            <span>Section Users</span>&nbsp;
            <select class="form-control m-select2 section_users" id="section_users" name="section_users[]" style="width:100%;" multiple>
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
        </div>

        <!-- @kiran@10042025#sectionAnswerReferenceRequired -->
        <div class="col-md-12 mt-3">
            <span>Select Required Section <small class="text-muted">(Alert will show if the selected section is not submitted before submitting this section)</small></span>&nbsp;
            <select class="form-control m-select2 sectionlist_required" id="sectionlist_required" name="required_section_id" style="width:100%;">
                <?php if($section->required_section_id):?>
                    <option value="0">No section</option>
                <?php else:?>
                    <option value="">Select Section</option>
                <?php endif; ?>
                <?php foreach ($section_list as $key => $value) { ?>
                    <option value="<?= $value->fvf_section_id; ?>" <?=$section && $section->required_section_id == $value->fvf_section_id ? 'selected' : '';?>><?= $value->fvf_section_name; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-12 mt-3 answer_referenceaudit_check" style="display: none;">
            <input type="checkbox" name="is_referenceaudit_filled" value="1" <?= ($section->is_referenceaudit_filled) ? "checked" : ''; ?> class="checkbox">
            <span>Verify Answer Reference Audit Submission for Required Section</span>&nbsp;
        </div>
        <!-- End@kiran -->

        <div class="col-md-12 mt-3">
        <!-- #@mitesh@09042025#section_image -->
            <?php
            $existingImage = $section->section_image ? site_url(IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $this->module_id."/".$fvf_main_form_id."/".$section->fvf_section_id.'/'.$section->section_image) : false;
            ?>
            <span>Section Image</span>
            <?php if($existingImage): ?>
                <?php
                $existingImage = $section->section_image ? site_url(IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $this->module_id."/".$fvf_main_form_id."/".$section->fvf_section_id.'/'.$section->section_image) : false;
                ?>
                <?php if($existingImage): ?>
                    <div style="position: relative; display: inline-block;">
                        <!-- Delete Icon -->
                        <a href="javascript:void(0);" class="delete-section-image" title="Remove section image"
                            style="position: absolute; top: -8px; right: -8px; background: #fff; border-radius: 50%; padding: 0px 6px; color: red; font-weight: bold; text-decoration: none; border: 1px solid #ccc;">
                            &times;
                        </a>

                        <!-- Image -->
                        <a target="_blank" href="<?= $existingImage ?>">
                            <img class="m-2" width="25px" src="<?= $existingImage ?>" alt="">
                        </a>
                    </div>
                <?php endif; ?>
                
                <!-- Hidden flag to track deletion -->
                <input type="hidden" name="delete_section_image_flag" id="delete_section_image_flag" value="0">
            <?php endif; ?>
            <input class="form-control m-input sectionImage" type="file" name="section_image" accept="image/*">
        </div>

        <!-- //@kiran@15042025#universal_tag_id  -->
        <div class="col-md-12 mt-3">
            <label>Universal Tag Id </label>
            <input type="number" name="universal_tag_id" value="<?=$section->universal_tag_id;?>" class="form-control"/>
        </div>
        <!-- end -->

    </div>
    <div class="row mt-3">
        <div class="col-10">
            <button type="Submit" class="btn btn-success" fdprocessedid="0b6ty">
                Submit
            </button>
        </div>
    </div>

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

        $('#sectionSettingForm').on('submit', function(event) {
            if ($(".IsRepeatClass").is(":checked") && !$("input[name='is_repeat_label']").val()) {
                event.preventDefault();
                // $('.is_repeat_label').show();
                $('.repeat_label_error').text('Please fill out this field.')
            } else {
                // $('.is_repeat_label').hide();
            }
        });

        $('.section_users').select2({
            placeholder: "Select Users",
            dropdownParent: $('#sectionSettingsModal'),
        }).next().show();

        // @maulik@25092024 - ##sectionTags
        $('.section_tags').select2({
            placeholder: "Select Tags",
            dropdownParent: $('#sectionSettingsModal'),
        }).next().show();
    });

    //@kiran@10042025#sectionAnswerReferenceRequired
    $('#sectionlist_required').select2({
        placeholder:"Select Section"
    }).next().show();
    $("#sectionlist_required").on('change',function(e){
        $(".answer_referenceaudit_check").hide();
        if($(this).val()){
            $(".answer_referenceaudit_check").show();
        }
        if ($(this).val() == '0') {
            $(".answer_referenceaudit_check input[type='checkbox']").prop('checked', false);
        }
    }).trigger('change');
    //end@kiran

</script>
<script>
$(document).ready(function () {
    $('.delete-section-image').on('click', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to remove this section image!",
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Set hidden flag to indicate deletion
                $('#delete_section_image_flag').val('1');

                // Optionally hide the image + delete icon container
                $(this).closest('div').hide();

                Swal.fire(
                    'Done!',
                    'The section image will be removed on submit.',
                    'success'
                );
            }
        });
    });
});
</script>
