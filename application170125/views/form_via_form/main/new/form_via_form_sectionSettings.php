<!-- 
Created by : Maulik @11072024
Task : Popup view for section setting 
-->
<form class="m-form m-form--fit m-form--label-align-right" method="post" id="sectionSettingForm" action="<?= site_url(); ?>admin/formviaform/main/field/store/section-setting" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="section_id" value="<?= $section->fvf_section_id; ?>">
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
</script>