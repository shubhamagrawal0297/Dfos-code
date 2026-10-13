<!-- Section Question Div -->
<!-- @mitesh07052025#FeatureAuditEdit - section_div_{section_id} class added, -->
<div class="sectionQuestions row <?= $value_sec->is_repeat_section ? 'repeatSecBorder' : ''; ?> section_div_<?= $value_sec->fvf_section_id; ?>" id="sectionQuestions_<?= $value_sec->fvf_section_id; ?>_<?= $uniqueSectionCount ?>">
    <!-- KT_req for below hidden input - is_repeat_section (Remove it if its not required-->
    <input type="hidden" name="is_repeat_section[<?= $value_sec->fvf_section_id; ?>]" value="<?= $value_sec->is_repeat_section ?>">

    <div class="row col-md-12">
        <?php
        $repeatSectionCounter = isset($last_section_repeat_id) && $last_section_repeat_id ? ($last_section_repeat_id + 1) : ($uniqueSectionCount + 1);

        if ($value_sec->is_repeat_section) { //Repeatsection if condition start
            //$repeat_label = !empty($value_sec->is_repeat_label)?$value_sec->is_repeat_label:'Repeat Section';
        ?>
            <span class="mb-1 ml-1"><span class="repeatCountNumber<?= $value_sec->fvf_section_id; ?> repeatCount"><?= ($repeatSectionCounter) ?></span></span>
        <?php
        } //Repeatsection if condition ends
        ?>

        <?php
        /*
            #@mitesh07052025#FeatureAuditEdit - Delete button will visible if
            1. Repeat section and same section has more than 1 repeat
            2. Draft section and same section has more than  1 repeat
            3. and will hide in case of only 1 section left of same section id
            //@mitesh@28092026#SubSectionDraftDeleteBtn - Original sub-section row uses child fvf_section_id; URL/hide uses parent id, so do not paint X on the first copy
        */
        $isSubSectionRow = !empty($value_sec->is_sub_section) || !empty($value_sec->parent_section_id);
        $showSectionDeleteBtn = ($uniqueSectionCount > 0) || ($is_draft_audit == 1 && !$isSubSectionRow);

        if ($showSectionDeleteBtn) { //Delete button will only visible when user click on repeat section button
        ?>
            <button
                title="Delete Section"
                type="button"
                data-unique-section-number="<?= $uniqueSectionCount ?>"
                data-section-id="<?= $value_sec->fvf_section_id; ?>"
                class="btn btn-danger ml-auto section-delete-btn section_delete_div_<?= $value_sec->fvf_section_id; ?>"
                id="#sectionQuestions_<?= $value_sec->fvf_section_id; ?>_<?= $uniqueSectionCount ?>"
                onclick="deleteSection(this.id, this,'<?= $value_sec->fvf_section_id; ?>');">X
            </button>
        <?php
        }
        ?>
    </div>
    <?php
    $isSameQuestion = false; // To check if same question is repeated in a section
    $previousQuestionId = ''; // To store the previous question id for comparison
    $uniqueQuestionCount = 0; // To keep track of unique questions in a section
    foreach ($value_sec->question_data as $key => $value) { //Question data loop start
        //@kiran@02092025#isrepeatquestion - Repeat Question Button
        // Pass all variables needed by question_item.php
        $numberid = $key + 1;
        $previousQuestionId = ($key > 0) ? $value_sec->question_data[$key - 1]->fvf_main_field_id : '';
        $nextQuestionId = ($key < count($value_sec->question_data) - 1) ? $value_sec->question_data[$key + 1]->fvf_main_field_id : '';
        $currentQuestionId = $value->fvf_main_field_id;
        // echo $value->fvf_main_field_type." == Previous ID: " . $previousQuestionId . " Current ID: " . $value->fvf_main_field_id . "<br>";
        // echo " Next ID: " . $nextQuestionId . "<br><br>";

        if ($nextQuestionId == $currentQuestionId) {
            $isSameQuestion = true;
            if($previousQuestionId == $nextQuestionId && $nextQuestionId == $currentQuestionId)
            {
                $uniqueQuestionCount++;
                // echo "A<br>";
            }
            else
            {
                $uniqueQuestionCount = 0;
                // echo "B<br>";
            }
            
        }
        else
        {
            if($previousQuestionId == '')
            {
                $uniqueQuestionCount = 0;
                // echo "C<br>";
            }
            else if($previousQuestionId == $currentQuestionId)
            {
                $uniqueQuestionCount++;
                // echo "D<br>";
            }
            else if($previousQuestionId != $currentQuestionId)
            {
                $uniqueQuestionCount = 0;
                // echo "E<br>";
            }
            else
            {
                $uniqueQuestionCount++;
                // echo "F<br>";
            }
            $isSameQuestion = false;
        }

        // echo "Question Type: " . $value->fvf_main_field_type . " | UniqueQuestionCount: " . $uniqueQuestionCount . " | Previous Question Id = " . $previousQuestionId . " | Next Question Id = " . $nextQuestionId . " | Current Question Id = " . $value->fvf_main_field_id . "<br> ";
        $question_data = [
            'value' => $value,
            'numberid' => $numberid,
            'value_sec' => $value_sec,
            'uniqueSectionCount' => $uniqueSectionCount,
            'uniqueQuestionCount' => $uniqueQuestionCount,
            'other_data' => $other_data,
            'main_form_data' => $main_form_data,
            'responsibility_list' => $responsibility_list,
            'repeat_section_call' => isset($repeat_section_call) ? $repeat_section_call : false,
            'is_draft_call' => isset($is_draft_audit) ? $is_draft_audit : false,
            'is_clone_call' => isset($is_clone_icon) ? $is_clone_icon : false,
            'is_audit_edit' => isset($is_audit_edit) ? $is_audit_edit : 0,
            'show_save_as_draft' => isset($show_save_as_draft) ? $show_save_as_draft : false,
            'question_count' => $question_count,
            // Add any other variables used in the question loop
            'department_list' => $departments,
            'selected_department' => isset($value->answer_object->selected_department) ? trim($value->answer_object->selected_department): "", //@kiran@02042026#multiuserResponsiblitykiran
            'selected_workflow_userids' => isset($value->answer_object->workflow_userids) ? trim($value->answer_object->workflow_userids): "", //@kiran@02042026#multiuserResponsiblitykiran
        ];
        $this->load->view('form_via_form/webaudit/main/v3/formviaform_mainform_question_item', $question_data);
        //end@kiran
        ?>
    
        <!-- @kiran@02092025#isrepeatquestion - Repeat Question Button -->
        <?php
        if(!$isSameQuestion)
        {
            if($value->is_repeat_question == 1)
            {
                //@mitesh@24112025#QuestionScreenCustomizedUI
                $columnstyle = "col-md-12";//@mitesh@24112025#RepeatQuestionStyle=FullWidth
                ?>
                <div id="questioncloneAppendDiv<?= $value_sec->fvf_section_id; ?>_<?= $value->fvf_main_field_id; ?>_<?= $uniqueSectionCount?>_<?= $key ?>" style="<?= $columnstyle!="col-md-4"?'width: 100%;':''; ?>"></div>
                <?php if($value->is_repeat_question == 1) { ?>
                <div class="row col-md-12 p-0">
                    <div class="form-group m-form__group">
                        <button type="button" class="btn default btn-repeat-question mb-3 process_termination_class"  
                        onclick="return repeatQuestion(this,<?= $value_sec->fvf_section_id; ?>,<?= $value->fvf_main_field_id; ?>,'<?= $other_data->fvf_main_form_id; ?>', <?=$uniqueSectionCount;?>,'<?= $key ?>','<?= $question_count?>','<?= $value->fvf_main_field_type?>')"><i class="fa fa-plus mr-2"></i><?= $value->repeat_question_label?$value->repeat_question_label:'Repeat Question' ?></button> 
                    </div>
                </div>
                <?php
                } 
            } 
        }
        ?>
    <!-- end@kiran -->

    <?php
        $question_count++;
    } //Question data loop ends
    ?>
</div>
<script>
    <?php
    #@mitesh@16012025 - #Answer_Formula
    if (!empty($validation_fields)) {
    ?>
        validationFields = '<?= json_encode($validation_fields); ?>';
    <?php
    }
    ?>
</script>
<!-- /.Section Question Div -->

<!-- @bhavesh@16032026 @departmentwise @nc - always define this function regardless of isNotAudited flag -->
<script>
    /*function getTaskUsersByDepartment_02042026(element) {
        var questionId = element.getAttribute('question_id');
        var selectedDepartment = element.value;
        // Parse uniqueSectionCount and uniqueQuestionCount from element id
        // id format: select_task_department_id_{questionId}_{uniqueSectionCount}_{uniqueQuestionCount}
        var idParts = element.id.split('_');
        var uniqueSectionCount = idParts[idParts.length - 2];
        var uniqueQuestionCount = idParts[idParts.length - 1];
        var taskResponsibilitySelect = document.getElementById('select_task_responsibility_id_' + questionId + '_' + uniqueSectionCount + '_' + uniqueQuestionCount);
        if (!taskResponsibilitySelect) return;
        //taskResponsibilitySelect.innerHTML = '<option value="" selected disabled>--- Select ---</option>';
        // if multi nc user selection is enabled then add multiple attribute
        if (element.getAttribute('data-multi-user-nc') == 1) {
            taskResponsibilitySelect.setAttribute('multiple', 'multiple');
            taskResponsibilitySelect.innerHTML = '<option value="0">All</option>';
        } else {
            taskResponsibilitySelect.removeAttribute('multiple');
            taskResponsibilitySelect.innerHTML = '<option value="" selected disabled>--- Select ---</option>';
        }

        // Clear Select2's internal selection state so tags/input visually resets
        $(taskResponsibilitySelect).val(null).trigger('change');

        if (selectedDepartment) {
            // responsibility_list is a flat array of user objects, each with a 'department' property
            var allUsers = <?= json_encode($responsibility_list); ?>;
            var filteredUsers = allUsers.filter(function(user) {
                return user.department == (selectedDepartment == 'NA' ? '' : selectedDepartment);
            });
            filteredUsers.forEach(function(user) {
                var optionElement = document.createElement('option');
                optionElement.value = user.user_id;
                optionElement.textContent = user.name;
                taskResponsibilitySelect.appendChild(optionElement);
            });
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        $(document).on('change', 'select[name^="task_responsibility_multi_user"]', function() {
            // Guard: skip if we triggered this ourselves to avoid infinite loop
            if (this._selectingAll) return;

            var vals = $(this).val() || [];
            // val() returns array for multi-select, string for single — normalise
            if (!Array.isArray(vals)) vals = [vals];

            //replace text from this id value select_task_responsibility_id should be replace with workflow_userids
            var id = this.getAttribute('id');
            var workflowId = id.replace('select_task_responsibility_id', 'workflow_userids');
            var workflowType = id.replace('select_task_responsibility_id', 'workflow_type');
            // now want to pass comma separated value of allUserValues to workflow_userids
            var workflowUserIds = vals.join(',');
            $("#" + workflowId).val(workflowUserIds);
            $("#" + workflowType).val('6'); //changed from 1 to 6 workflow type @kiran@01042026#multiuserResponsiblitykiran

            if (vals.indexOf('0') !== -1) {
                selectAllUsers(this);
            }
        });
    });
    function selectAllUsers(element) {
        // Collect all real user values (exclude the "All" placeholder value "0")
        var allUserValues = [];
        for (var i = 0; i < element.options.length; i++) {
            if (element.options[i].value !== '0') {
                allUserValues.push(element.options[i].value);
            }
        }
        // Use Select2's API to update value + sync its visible tags
        // Guard flag prevents our change handler from re-entering
        element._selectingAll = true;
        $(element).val(allUserValues).trigger('change');
        element._selectingAll = false;
        console.log(element.getAttribute('id'));
        $("#" + element.getAttribute('id')).trigger("change");

        //replace text from this id value select_task_responsibility_id should be replace with workflow_userids
        var id = element.getAttribute('id');
        var workflowId = id.replace('select_task_responsibility_id', 'workflow_userids');
        var workflowType = id.replace('select_task_responsibility_id', 'workflow_type');
        // now want to pass comma separated value of allUserValues to workflow_userids
        var workflowUserIds = allUserValues.join(',');
        $("#" + workflowId).val(workflowUserIds);
        $("#" + workflowType).val('6'); //changed from 1 to 6 workflow type @kiran@01042026#multiuserResponsiblitykiran
        $("#" + workflowId).trigger("change");
    }*/

    //@kiran@02042026#multiuserResponsiblitykiran
    function getTaskUsersByDepartment(element) {
        var questionId = element.getAttribute('question_id');
        var selectedDepartment = element.value;
        var idParts = element.id.split('_');
        var uniqueSectionCount = idParts[idParts.length - 2];
        var uniqueQuestionCount = idParts[idParts.length - 1];
        var idValue = questionId + '_' + uniqueSectionCount + '_' + uniqueQuestionCount;
        var taskResponsibilitySelect = document.getElementById('select_task_responsibility_id_' + idValue);
        if (!taskResponsibilitySelect) return;
        
        // Store the selected user IDs from department select
        var selectedUserIds = element.getAttribute('data-selected-userids');
        if (selectedUserIds) {
            selectedUserIds = selectedUserIds.split(',');
        }
        
        // Clear and rebuild options
        if (element.getAttribute('data-multi-user-nc') == 1) {
            taskResponsibilitySelect.setAttribute('multiple', 'multiple');
            taskResponsibilitySelect.innerHTML = '<option value="0">All</option>';
        } else {
            taskResponsibilitySelect.removeAttribute('multiple');
            taskResponsibilitySelect.innerHTML = '<option value="" selected disabled>Select Task Responsibility</option>';
        }

        if (selectedDepartment) {
            var allUsers = <?= json_encode($responsibility_list); ?>;
            var filteredUsers = allUsers.filter(function(user) {
                return user.department == (selectedDepartment == 'NA' ? '' : selectedDepartment);
            });

            filteredUsers.forEach(function(user) {
                var optionElement = document.createElement('option');
                optionElement.value = user.user_id;
                optionElement.textContent = user.name;
                if (selectedUserIds && selectedUserIds.indexOf(user.user_id.toString()) !== -1) {
                    optionElement.selected = true;  
                }
                taskResponsibilitySelect.appendChild(optionElement);
            });
        }
        
        // Destroy and reinitialize Select2
        if ($(taskResponsibilitySelect).hasClass('select2-hidden-accessible')) {
            $(taskResponsibilitySelect).select2('destroy');
        }
        
        // Reinitialize Select2
        $(taskResponsibilitySelect).select2({
            width: '100%',
            placeholder: 'Task Responsibility'
        });
        
        // Set the selected values after reinitialization
        if (selectedDepartment && selectedUserIds && selectedUserIds.length > 0) {
            var valuesToSelect = [];
            for (var i = 0; i < taskResponsibilitySelect.options.length; i++) {
                if (taskResponsibilitySelect.options[i].selected) {
                    valuesToSelect.push(taskResponsibilitySelect.options[i].value);
                }
            }
            $(taskResponsibilitySelect).val(valuesToSelect).trigger('change');
        }

        // Update workflow fields
        if(selectedUserIds && selectedUserIds.length > 0){
            var workflowUserIds = selectedUserIds.join(',');
            $("#workflow_userids_" + idValue).val(workflowUserIds);
            $("#workflow_type_" + idValue).val('6');
        }
        
    }
    document.addEventListener('DOMContentLoaded', function() {
        // Use event delegation for dynamically created elements
        $(document).on('change', 'select[id^="select_task_responsibility_id_"]', function() {
            // Guard: skip if we triggered this ourselves to avoid infinite loop
            if (this._selectingAll) return;

            var vals = $(this).val() || [];
            // val() returns array for multi-select, string for single — normalise
            if (!Array.isArray(vals)) vals = [vals];

            // Get the base ID
            var id = this.getAttribute('id');
            
            // Update workflow fields
            var workflowId = id.replace('select_task_responsibility_id', 'workflow_userids');
            var workflowType = id.replace('select_task_responsibility_id', 'workflow_type');
            
            // Pass comma separated value of all selected values to workflow_userids
            var workflowUserIds = vals.join(',');
            $("#" + workflowId).val(workflowUserIds);
            $("#" + workflowType).val('6');
            
            // Handle "All" selection
            if (vals.indexOf('0') !== -1) {
                selectAllUsers(this);
            }
        });
    });
    function selectAllUsers(element) {
        // Collect all real user values (exclude the "All" placeholder value "0")
        var allUserValues = [];
        for (var i = 0; i < element.options.length; i++) {
            if (element.options[i].value !== '0') {
                allUserValues.push(element.options[i].value);
            }
        }
        
        // Guard flag prevents our change handler from re-entering
        element._selectingAll = true;
        
        // Use Select2 to set all values
        $(element).val(allUserValues).trigger('change');
        
        element._selectingAll = false;
        
        // Update workflow fields
        var id = element.getAttribute('id');
        var workflowId = id.replace('select_task_responsibility_id', 'workflow_userids');
        var workflowType = id.replace('select_task_responsibility_id', 'workflow_type');
        var workflowUserIds = allUserValues.join(',');
        
        $("#" + workflowId).val(workflowUserIds);
        $("#" + workflowType).val('6');
    }
    //end@kiran@02042026

</script>