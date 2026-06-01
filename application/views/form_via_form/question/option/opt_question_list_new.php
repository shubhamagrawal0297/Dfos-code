<?php 
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
$this->load->view("layout/header");

?>
<style type="text/css">
    .info_msg_radio {
        font-size: 12px;
        font-weight: normal;
        color: red;
    }
    .question_name{
        border: none;
        padding: 0px;
        margin: 0px;
        overflow: auto;
        width: 300px !important;
        resize: none;
    }

    /* @mitesh@22042024#scoring_in_hidden_question */
    .select2-container--default{
        width:100% !important;
    }
    img.removeCloneRow {     cursor: pointer; background-color: #F8FAFC; padding: 10px; border-radius: 5px; }
    #radioOptionTable th:nth-child(3),
    #radioOptionTable td:nth-child(3), 
    #radioOptionTable th:nth-child(4),
    #radioOptionTable td:nth-child(4), 
    #dropdownOptionTable th:nth-child(3),
    #dropdownOptionTable th:nth-child(4),
    #dropdownOptionTable td:nth-child(3),
    #dropdownOptionTable td:nth-child(4)
    #checkboxOptionTable th:nth-child(1),
    #checkboxOptionTable th:nth-child(2),
    #checkboxOptionTable th:nth-child(3),
    #checkboxOptionTable td:nth-child(2),
    #checkboxOptionTable td:nth-child(3),
    #dropdownOptionTable td.text-align-center
    { text-align: -webkit-center; }

    /* @Nilesh@01062026#OptionQuestionDateOption */
    .date-option-modal .modal-dialog {
        width: calc(100% - 24px);
        max-width: 1250px;
    }
    .date-option-modal .modal-content {
        border: 0;
        border-radius: 12px;
        padding: 0;
        overflow: hidden;
    }
    .date-option-modal .modal-header {
        align-items: center;
        border-bottom: 1px solid #E9ECEF;
        padding: 28px 30px;
    }
    .date-option-modal .modal-title {
        color: #454750;
        font-size: 24px;
        font-weight: 600;
    }
    .date-option-modal .modal-body {
        border-bottom: 1px solid #E9ECEF;
        min-height: 154px;
        padding: 28px 24px 24px;
    }
    .date-option-modal .date-option-note {
        color: #6F7280;
        font-size: 17px;
    }
    .date-option-modal .date-option-row {
        margin-top: 26px;
    }
    .date-option-modal .date-option-control {
        align-items: center;
        display: flex;
        gap: 18px;
    }
    .date-option-modal .date-option-control label {
        color: #40424B;
        font-size: 17px;
        margin-bottom: 0;
        min-width: 94px;
    }
    .date-option-modal .control-btn {
        align-items: center;
        background-color: #E9ECF8 !important;
        border: 0;
        border-radius: 50%;
        color: #596174;
        display: flex;
        height: 50px;
        justify-content: center;
        width: 50px;
    }
    .date-option-modal .control-input {
        color: #6B6F7B;
        font-size: 22px;
        height: 56px;
        max-width: 100px;
    }
    .date-option-modal .modal-footer {
        border-top: 0;
        padding: 18px 30px 24px;
    }
    @media (max-width: 767px) {
        .date-option-modal .date-option-control {
            gap: 10px;
            margin-bottom: 16px;
        }
        .date-option-modal .date-option-control label {
            min-width: 88px;
        }
    }
    .control_buttons{
        border-radius: 50% !important;
        background-color: #E9ECF8 !important;
        width: 40px !important;
        height: 40px !important;
    }
    .daysCount{
        margin-left: 15px;
        margin-right: 15px;
        font-size: 18px;
        background-color: #F8FAFC;
        color: #6E7079;
    }
    .m-portlet .m-portlet__body {
        color: #6E7079 !important;
    }
</style>

<div class="m-content">
    <div class="m-portlet__head bg-white rounded-5 p-3 mb-4">
        <div class="m-portlet__head-caption">
            <div class="m-portlet__head-title">
                <h3 class="m-portlet__head-text text-center mb-0">
                    <?=$question_name;?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile bg-white rounded-5">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Option question add
					</h3>
				</div>
			</div>
            <?php
            $backUrl = "";
            if($rel_option_id)
            {
                $backUrl = site_url()."admin/formviaform/option/question/add/".$fvf_main_field_id;
            }
            else
            {
                $backUrl = site_url()."admin/formviaform/main/field/sections-questions/$fvf_main_form_id/$fvf_section_id";
            }
            //@kiran@22122025 - #fvfQuestionCreateTableDesignV3
            if($_GET['redirect'] && $_GET['redirect'] !=''){
                $backUrl = urldecode($_GET['redirect']);
            }
            //end@kiran22122025
            ?>
			<a href="<?= $backUrl ;?>" title="Back to Question" class="btn btn-white hidden mt-3 add-site-icon" style="position: absolute; right: 40px; z-index:1; padding: 12px 18px; background-color: rgb(248, 250, 252); width: 150px;">Back to Question</a>
			
		</div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?=site_url();?>admin/formviaform/option/question/store" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                <?php if(isset($opt_question_id)) { ?>
                    <input type="hidden" name="opt_question_id" value="<?=$opt_question_id;?>">
                <?php } ?>
                <input type="hidden" name="fvf_main_field_id" value="<?=$fvf_main_field_id;?>">
                <input type="hidden" name="rel_opt_question_id" value="<?=$rel_option_id;?>">

                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Option Name<span id="alert">*</span></label>
                                <select placeholder="Select Section" class="form-control m-input m-select2" id="optionlist" name="<?=$rel_option_id?'rel_option_id':'option_id'?>" required>
                                    <option value="">---Select Section---</option>
                                    <?php
                                    foreach ($options as $key => $value) { //@mitesh@02072025#HiddenQuestionDrillDown
                                        
                                        if($rel_option_id) //@mitesh@02072025#HiddenQuestionDrillDown - Hidden drilldown options
                                        {
                                            $optoinValue = $value->ans_opt_question_id;
                                            $optoinText = $value->ans_opt_question_name;
                                            $selected =  isset($edit_data) && $edit_data->rel_option_id == $value->ans_opt_question_id ? 'selected' : '';
                                        }
                                        else //@mitesh@02072025#HiddenQuestionDrillDown  - Normal hidden question options
                                        {
                                            $optoinValue = $value->fvf_main_field_option_id;
                                            $optoinText = $value->fvf_main_field_option_name;
                                            $selected =  isset($edit_data) && $edit_data->option_id == $value->fvf_main_field_option_id ? 'selected' : '';
                                        }
                                    ?>
                                    <option value="<?=$optoinValue;?>"  <?=$selected?>><?=$optoinText;?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label"> Question Name<span id="alert">*</span> </label>
                                <input placeholder="Enter Question" class="form-control m-input" type="text" value="<?=isset($opt_question_id) ? $edit_data->opt_question_name : '';?>" name="opt_question_name" required="">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mt-3">
                            <div class="form-group">
                                <label class="form-label">Answer Type<span id="alert">*</span></label>
                                <select placeholder="Select Answer Type" class="form-control m-input m-select2" id="answerTypeList" name="answer_type" required>
                                    <option value="">---Select Answer Type---</option>
                                    <?php
                                    $answer_type = $this->FormViaFormMainModel->formViaFormFieldTypes("form_via_form_field_types");
                                    foreach ($answer_type as $key => $value) 
                                    {
                                        if($rel_option_id && $value->fvf_field_type_name == "Material")
                                        {
                                            // @mitesh@02072025#HiddenQuestionDrillDown - exclude Material from list in case of second level dropdown
                                            continue;
                                        }
                                    ?>
                                    <option value="<?=$value->fvf_field_type_name;?>"  <?=isset($edit_data) && $edit_data->answer_type == $value->fvf_field_type_name ? 'selected' : '';?>><?=$value->fvf_field_type_label;?></option>
                                    <?php 
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <!-- @mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory -->
                        <div class="col-md-12 mt-3 remarkLabelDiv" style="<?=isset($edit_data) && ($edit_data->answer_type == "Dropdown" || $edit_data->answer_type == "Checkbox" || $edit_data->answer_type == "Radio") ? '' : 'display: none;';?>">
                            <div class="form-group">
                                <label class="form-label"> Remark Label</label>
                                <input class="form-control m-input" type="text" placeholder="Enter Remark Label" name="remark_label" value="<?=isset($opt_question_id) ? $edit_data->remark_label : '';?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mt-3">
                            <div id="QuestionOptions">
                                <div id="RadioOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Radio" ? '' : 'display: none;';?>">
                                    <div id="RadioDiv">
                                        <table class="table table-bordered resourceTbl" id="radioOptionTable" border="1" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>Option Name</th>
                                                    <th>Option Value</th>
                                                    <!-- @mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory -->
                                                    <th>Show Remark</th>
                                                    <th>Is Remark Req</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if(isset($opt_question_id)){
                                                        $answer_options = $this->FormViaFormMainModel->getOptQuesOptions($opt_question_id,"Radio");
                                                        foreach ($answer_options as $keyRadio => $value) {
                                                ?>
                                                    <tr>
                                                        <td>
                                                            <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                            <input type="hidden" name="ans_opt_question_id[]" value="<?=$value->ans_opt_question_id;?>">
                                                            <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control m-input" placeholder="Enter Option Name" />
                                                        </td>
                                                        <td>
                                                            <input type="text" name="ans_option_value[]" value="<?=$value->ans_opt_question_value;?>" class="form-control m-input" placeholder="Enter Option Value" />
                                                        </td>
                                                        <td>
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="hidden" name="is_option_remark_required[<?=$keyRadio?>]" value="0">
                                                            <input type="checkbox" value="1" name="is_option_remark_required[<?=$keyRadio?>]" class="form-control show_remark" style="width: 20px;height: 20px" <?php if($value->is_option_remark_required) echo 'checked'; ?>>
                                                        </td>
                                                        <td>
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="hidden" name="is_option_remark_mandatory[<?=$keyRadio?>]" value="0">
                                                            <input type="checkbox" value="1" name="is_option_remark_mandatory[<?=$keyRadio?>]" class="form-control mandatory_remark" style="width: 20px;height: 20px" <?php if($value->is_option_remark_mandatory) echo 'checked'; ?> <?=!$value->is_option_remark_required ? 'disabled' : '';?>>
                                                        </td>
                                                        <td>
                                                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('radioOptionTable',this)" />
                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('radioOptionTable',this)"></i>
                                                        </td>
                                                    </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                                <tr>
                                                    <td>
                                                        <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                        <input type="hidden" name="ans_opt_question_id[]" value="">
                                                        <input type="text" name="answer_option[]" value="" class="form-control m-input" placeholder="Enter Option Name" />
                                                    </td>
                                                    <td>
                                                        <input type="text" name="ans_option_value[]" value="" class="form-control m-input" placeholder="Enter Option Value" />
                                                    </td>
                                                    <td>
                                                        <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                        <input type="checkbox" value="1" name="is_option_remark_required[<?=isset($keyRadio)?($keyRadio+1):0?>]" class="form-control show_remark new_option" style="width: 20px;height: 20px">
                                                    </td>
                                                    <td>
                                                        <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                        <input type="checkbox" value="1" name="is_option_remark_mandatory[<?=isset($keyRadio)?($keyRadio+1):0?>]" class="form-control mandatory_remark new_option" style="width: 20px;height: 20px" disabled>
                                                    </td>
                                                    
                                                    <td>
                                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" onclick="return removeCloneRow('radioOptionTable',this)" />
                                                        <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" onclick="return removeCloneRow('radioOptionTable',this)"></i> -->
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-add addNewRow" onclick="return cloneTableRow('radioOptionTable')"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- @maulik@21-10-2024 - add dropdown value in relationational dropdown questions screen when selecting answer type is dropdown -->
                                <div id="DropdownOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Dropdown" ? '' : 'display: none;';?>">
                                    <div id="DropdownDiv">
                                        <table class="table table-bordered resourceTbl" id="dropdownOptionTable">
                                            <thead>
                                                <tr>
                                                    <th>Dropdown Name</th>
                                                    <th>Dropdown value</th>
                                                    <th>Show Remark</th>
                                                    <th>Is Remark Req</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if(isset($opt_question_id)){
                                                        $answer_options = $this->FormViaFormMainModel->getOptQuesOptions($opt_question_id,"Dropdown");
                                                        foreach ($answer_options as $keyDropdown => $value) {
                                                ?>
                                                    <tr>
                                                        <td>
                                                            <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                            <input type="hidden" name="ans_opt_question_id[]" value="<?=$value->ans_opt_question_id;?>">
                                                            <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control m-input" placeholder="Enter Dropdown Name" />
                                                        </td>
                                                        <td>
                                                            <input type="text" name="ans_option_value[]" value="<?=$value->ans_opt_question_value;?>" class="form-control m-input" placeholder="Enter Dropdown Value 1" />
                                                        </td>
                                                        <td class="text-align-center">
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="hidden" name="is_option_remark_required[<?=$keyDropdown?>]" value="0">
                                                            <input type="checkbox" value="1" name="is_option_remark_required[<?=$keyDropdown?>]" class="form-control show_remark" style="width: 20px;height: 20px" <?php if($value->is_option_remark_required) echo 'checked'; ?>>
                                                        </td>
                                                        <td class="text-align-center">
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="hidden" name="is_option_remark_mandatory[<?=$keyDropdown?>]" value="0">
                                                            <input type="checkbox" value="1" name="is_option_remark_mandatory[<?=$keyDropdown?>]" class="form-control mandatory_remark" style="width: 20px;height: 20px" <?php if($value->is_option_remark_mandatory) echo 'checked'; ?> <?=!$value->is_option_remark_required ? 'disabled' : '';?>>
                                                        </td>
                                                        <td>
                                                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('dropdownOptionTable',this)" />
                                                        </td>
                                                    </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                                <tr>
                                                    <td>
                                                        <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                        <input type="hidden" name="ans_opt_question_id[]" value="">
                                                        <input type="text" name="answer_option[]" value="" class="form-control m-input" placeholder="Enter Dropdown Name" />
                                                    </td>
                                                    <td>
                                                        <input type="text" name="ans_option_value[]" value="" class="form-control m-input" placeholder="Enter Dropdown Value 2" />
                                                    </td>
                                                    <td class="text-align-center">
                                                        <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                        <input type="checkbox" value="1" name="is_option_remark_required[<?=isset($keyDropdown)?($keyDropdown+1):0?>]" class="form-control show_remark new_option" style="width: 20px;height: 20px">
                                                    </td>
                                                    <td class="text-align-center">
                                                        <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                        <input type="checkbox" value="1" name="is_option_remark_mandatory[<?=isset($keyDropdown)?($keyDropdown+1):0?>]" class="form-control mandatory_remark new_option" style="width: 20px;height: 20px" disabled>
                                                    </td>
                                                    <td>
                                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" onclick="return removeCloneRow('dropdownOptionTable',this)" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-add addNewRow" onclick="return cloneTableRow('dropdownOptionTable')"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end -->
                                <div id="CheckboxOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Checkbox" ? '' : 'display: none;';?>">
                                    <div id="CheckboxDiv">
                                        <table class="table table-bordered resourceTbl" id="checkboxOptionTable">
                                            <thead>
                                                <tr>
                                                    <th>Checkbox value</th>
                                                    <!-- @mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory -->
                                                    <th>Show Remark</th>
                                                    <th>Is Remark Req</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if(isset($opt_question_id)){
                                                        $answer_options = $this->FormViaFormMainModel->getOptQuesOptions($opt_question_id,"Checkbox");
                                                        foreach ($answer_options as $keyCheckbox => $value) {
                                                ?>
                                                    <tr>
                                                        <td>
                                                            <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                            <input type="hidden" name="ans_opt_question_id[]" value="<?=$value->ans_opt_question_id;?>">
                                                            <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control m-input" placehodler="Enter Checkbox Value" />
                                                        </td>
                                                        <td>
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="hidden" name="is_option_remark_required[<?=$keyCheckbox?>]" value="0">
                                                            <input type="checkbox" value="1" name="is_option_remark_required[<?=$keyCheckbox?>]" class="form-control show_remark" style="width: 20px;height: 20px" <?php if($value->is_option_remark_required) echo 'checked'; ?>>
                                                        </td>
                                                        <td>
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="hidden" name="is_option_remark_mandatory[<?=$keyCheckbox?>]" value="0">
                                                            <input type="checkbox" value="1" name="is_option_remark_mandatory[<?=$keyCheckbox?>]" class="form-control mandatory_remark" style="width: 20px;height: 20px" <?php if($value->is_option_remark_mandatory) echo 'checked'; ?> <?=!$value->is_option_remark_required ? 'disabled' : '';?>>
                                                        </td>
                                                        <td>
                                                            <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('checkboxOptionTable',this)" />
                                                        </td>
                                                    </tr>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                                <tr>
                                                    <td>
                                                        <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                        <input type="hidden" name="ans_opt_question_id[]" value="">
                                                        <input type="text" name="answer_option[]" value="" class="form-control m-input" placeholder="Enter Checkbox Value" />
                                                    </td>
                                                    <td>
                                                        <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                        <input type="checkbox" value="1" name="is_option_remark_required[<?=isset($keyCheckbox)?($keyCheckbox+1):0?>]" class="form-control show_remark new_option" style="width: 20px;height: 20px">
                                                    </td>
                                                    <td>
                                                        <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                        <input type="checkbox" value="1" name="is_option_remark_mandatory[<?=isset($keyCheckbox)?($keyCheckbox+1):0?>]" class="form-control mandatory_remark new_option" style="width: 20px;height: 20px" disabled>
                                                    </td>
                                                    <td>
                                                        <img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" class="removeCloneRow" onclick="return removeCloneRow('checkboxOptionTable',this)" />
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-add addNewRow" onclick="return cloneTableRow('checkboxOptionTable')"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- @mitesh@22042024#scoring_in_hidden_question -->
                                <div id="ScoringOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Scoring" ? '' : 'display: none;';?>">
                                    <div id="ScoringDiv" class="row col-md-12 pl-0 pr-0">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Min Score<span id="alert">*</span></label>
                                                <input class="form-control m-input number-only-input" type="text" placeholder="Enter Min Score" name="scoring_min_range" value="<?=isset($edit_data) ? $edit_data->scoring_min_range : '';?>" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-4"> 
                                            <div class="form-group">
                                                <label class="form-label">Max Score<span id="alert">*</span></label>
                                                <input class="form-control m-input number-only-input" type="text" placeholder="Enter Max Score" name="scoring_max_range" value="<?=isset($edit_data) ? $edit_data->scoring_max_range : '';?>" required="">
                                            </div>
                                        </div>
                                        <!-- // @mitesh@22042024#scoring_in_hidden_question -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Step Range<span id="alert">*</span></label>
                                                <input class="form-control m-input number-only-input" type="text" placeholder="Enter Step Range" name="scoring_step_range" value="<?=isset($edit_data) ? $edit_data->scoring_step_range : '';?>" required="">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="materialOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Material" ? '' : 'display: none;';?>">
                                    <div class="form-group d-flex">
                                        <div class="m-checkbox-inline">
                                            <label class="m-checkbox m-checkbox--brand">
                                                <input type="checkbox" value="1" name="is_value" <?=($edit_data && $edit_data->is_value == 1) ? "checked": ''; ?> /> Is value
                                                <span></span>
                                            </label>
                                        </div>
                                        <div class="m-radio-inline ml-3">
                                            <label class="m-radio">
                                                <input type="radio" <?=($edit_data->is_value_operation == 2) ? "checked": ''; ?> name="is_value_operation" value="2" /> Plus
                                                <span></span>
                                            </label>
                                            <label class="m-radio">
                                                <input type="radio" <?=($edit_data->is_value_operation == 1) ? "checked": ''; ?> name="is_value_operation" value="1" <?=!$edit_data ? 'checked' : '';?> /> Minus
                                                <span></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Material</label>
                                        <select placeholder="Select Material" class="form-control m-input m-select2" id="question_material" name="question_material[]" multiple="" style="width: 100%;">
                                            <option value="">---Select Material---</option>
                                            <?php foreach ($material_list as $mkey => $mvalue) {
                                                if($edit_data && in_array($mvalue->material_id, explode(',', $edit_data->question_material))) {
                                                    $selected = "selected";
                                                }else{
                                                    $selected = "";
                                                }
                                            ?>
                                            <option value="<?=$mvalue->material_id;?>" <?=$selected;?>><?=$mvalue->material_name;?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="extraChecks">
                                <div class="ImageRequiredCheck" style="<?=isset($edit_data) && $edit_data->answer_type == "Image" ? '' : 'display: none;';?>">
                                    <div class="form-group d-flex">
                                        <div class="m-checkbox-inline">
                                            <label class="m-checkbox m-checkbox--brand">
                                                <input type="checkbox" value="1" name="image_attachment_mandatory" <?=$edit_data && $edit_data->image_attachment_mandatory ? 'checked' : '';?> /> Image Attachment Mandatory
                                                <span></span>
                                            </label>
                                        </div>
                                    </div>
                                    <!-- <input type="checkbox" name="image_attachment_mandatory" value="1" <?=$edit_data && $edit_data->image_attachment_mandatory ? 'checked' : '';?> style="width: 20px;height: 20px;"><span style="vertical-align: top;margin-left: 10px">Image Attachment Mandatory</span> -->
                                </div>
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
                                <a href="<?=site_url();?>admin/formviaform/option/question/add/<?=$fvf_main_field_id;?>" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    
    <!-- Question start -->
    <?php /*
    <div class="row">
        <div class="col-md-12 mb-3" style="text-align: right;">
            <a class="btn btn-primary" href="<?=site_url();?>admin/formviaform/main/field/sections-questions/<?=$fvf_main_form_id;?>/<?=$fvf_section_id;?>">Back to Question</a>
        </div>
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Option question add
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>

                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?=site_url();?>admin/formviaform/option/question/store" enctype="multipart/form-data" novalidate>

                    <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />

                    <?php if(isset($opt_question_id)) { ?>
                        <input type="hidden" name="opt_question_id" value="<?=$opt_question_id;?>">
                    <?php } ?>
                    <input type="hidden" name="fvf_main_field_id" value="<?=$fvf_main_field_id;?>">

                    <div class="m-portlet__body">
                        <div class="col-md-12 row">
                            <div class="col-md-4">
                                <label class="form-label">Option Name<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="optionlist" name="option_id" required>
                                    <option value="">---Select Section---</option>
                                    <?php
                                    foreach ($options as $key => $value) {
                                    ?>
                                    <option value="<?=$value->fvf_main_field_option_id;?>"  <?=isset($edit_data) && $edit_data->option_id == $value->fvf_main_field_option_id ? 'selected' : '';?>><?=$value->fvf_main_field_option_name;?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">
                                Question Name<span id="alert">*</span>
                                </label>
                                <input class="form-control m-input" type="text" value="<?=isset($opt_question_id) ? $edit_data->opt_question_name : '';?>" name="opt_question_name" required="">
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Answer Type<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="answerTypeList" name="answer_type" required>
                                    <option value="">---Select Answer Type---</option>
                                    <?php
                                    // error_reporting(E_ALL);
                                    // ini_set('display_errors', '1');
                                    $answer_type = $this->FormViaFormMainModel->formViaFormFieldTypes("form_via_form_field_types");
                                    foreach ($answer_type as $key => $value) {
                                    ?>
                                    <option value="<?=$value->fvf_field_type_name;?>"  <?=isset($edit_data) && $edit_data->answer_type == $value->fvf_field_type_name ? 'selected' : '';?>><?=$value->fvf_field_type_label;?></option>
                                    <?php 
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12 mt-3">
                                <div id="QuestionOptions">
                                    <div id="RadioOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Radio" ? '' : 'display: none;';?>">
                                        <div id="RadioDiv" class="col-md-12 ml-2">
                                            <table class="table table-bordered" id="radioOptionTable">
                                                <thead>
                                                    <tr>
                                                        <th>Option Name</th>
                                                        <th>Option Value</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        if(isset($opt_question_id)){
                                                            $answer_options = $this->FormViaFormMainModel->getOptQuesOptions($opt_question_id,"Radio");
                                                            foreach ($answer_options as $key => $value) {
                                                    ?>
                                                        <tr>
                                                            <td>
                                                                <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control" style="width: 96%;float: left;">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="ans_option_value[]" value="<?=$value->ans_opt_question_value;?>" class="form-control" style="width: 90%;float: left;">
                                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('radioOptionTable',this)"></i>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="ans_option_value[]" value="" class="form-control" style="width: 90%;float: left;">
                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" onclick="return removeCloneRow('radioOptionTable',this)"></i>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="col-md-12 ml-3 mt-3">
                                                <strong style="text-decoration: underline;cursor: pointer;" onclick="return cloneTableRow('radioOptionTable')">Add New Value</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- @maulik@21-10-2024 - add dropdown value in relationational dropdown questions screen when selecting answer type is dropdown -->
                                    <div id="DropdownOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Dropdown" ? '' : 'display: none;';?>">
                                        <div id="DropdownDiv" class="col-md-12 ml-2">
                                            <table class="table table-bordered" id="dropdownOptionTable">
                                                <thead>
                                                    <tr>
                                                        <th>Dropdown Name</th>
                                                        <th>Dropdown value</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        if(isset($opt_question_id)){
                                                            $answer_options = $this->FormViaFormMainModel->getOptQuesOptions($opt_question_id,"Dropdown");
                                                            foreach ($answer_options as $key => $value) {
                                                    ?>
                                                        <tr>
                                                            <td>
                                                                <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control" style="width: 100%;float: left;">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="ans_option_value[]" value="<?=$value->ans_opt_question_value;?>" class="form-control" style="width: 100%;float: left;">
                                                            </td>
                                                            <td>
                                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <input type="text" name="answer_option[]" value="" class="form-control" style="width: 100%;float: left;">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="ans_option_value[]" value="" class="form-control" style="width: 100%;float: left;">
                                                        </td>
                                                        <td>
                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="col-md-12 ml-3 mt-3">
                                                <strong style="text-decoration: underline;cursor: pointer;" onclick="return cloneTableRow('dropdownOptionTable')">Add New Value</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end -->
                                    <div id="CheckboxOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Checkbox" ? '' : 'display: none;';?>">
                                        <div id="CheckboxDiv" class="col-md-12 ml-2">
                                            <table class="table table-bordered" id="checkboxOptionTable">
                                                <thead>
                                                    <tr>
                                                        <th>Checkbox value</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        if(isset($opt_question_id)){
                                                            $answer_options = $this->FormViaFormMainModel->getOptQuesOptions($opt_question_id,"Checkbox");
                                                            foreach ($answer_options as $key => $value) {
                                                    ?>
                                                        <tr>
                                                            <td>
                                                                <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control" style="width: 96%;float: left;">
                                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('checkboxOptionTable',this)"></i>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" onclick="return removeCloneRow('checkboxOptionTable',this)"></i>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="col-md-12 ml-3 mt-3">
                                                <strong style="text-decoration: underline;cursor: pointer;" onclick="return cloneTableRow('checkboxOptionTable')">Add New Value</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- @mitesh@22042024#scoring_in_hidden_question -->
                                    <div id="ScoringOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Scoring" ? '' : 'display: none;';?>">
                                        <div id="ScoringDiv" class="row col-md-12 ml-2">
                                            <div class="col-md-4">
                                                <label class="form-label">Min Score<span id="alert">*</span></label>
                                                <input class="form-control m-input number-only-input" type="text" placeholder="Enter Min Score" name="scoring_min_range" value="<?=isset($edit_data) ? $edit_data->scoring_min_range : '';?>" required="">
                                            </div>
                                            <div class="col-md-4"> 
                                                <label class="form-label">Max Score<span id="alert">*</span></label>
                                                <input class="form-control m-input number-only-input" type="text" placeholder="Enter Max Score" name="scoring_max_range" value="<?=isset($edit_data) ? $edit_data->scoring_max_range : '';?>" required="">
                                            </div>
                                            <!-- // @mitesh@22042024#scoring_in_hidden_question -->
                                            <div class="col-md-4">
                                                <label class="form-label">Step Range<span id="alert">*</span></label>
                                                <input class="form-control m-input number-only-input" type="text" placeholder="Enter Step Range" name="scoring_step_range" value="<?=isset($edit_data) ? $edit_data->scoring_step_range : '';?>" required="">
                                            </div>
                                        </div>
                                    </div>

                                    <div id="materialOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Material" ? '' : 'display: none;';?>">
                                        <div class="form-group m-form__group row ml-3">
                                            <div style="width: 100%;margin-bottom: 10px;display: inline-flex;">
                                                <input type="checkbox" name="is_value" value="1" <?=($edit_data && $edit_data->is_value == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is value
                                                &nbsp;&nbsp;&nbsp;
                                                <div class="ml-2">
                                                    <input type="radio" name="is_value_operation" value="2" <?=($edit_data->is_value_operation == 2) ? "checked": ''; ?> style="width:18px;height: 18px;vertical-align: top;"> Plus
                                                </div>
                                                <div class="ml-2">
                                                    <input type="radio" name="is_value_operation" value="1" <?=($edit_data->is_value_operation == 1) ? "checked": ''; ?> style="width:18px;height: 18px;vertical-align: top;" <?=!$edit_data ? 'checked' : '';?>> Minus
                                                </div>
                                            </div>
                                            <label class="form-label">Material</label>
                                            <select class="form-control m-select2" id="question_material" name="question_material[]" multiple="" style="width: 100%;">
                                                <option value="">---Select Material---</option>
                                                <?php foreach ($material_list as $mkey => $mvalue) {
                                                    if($edit_data && in_array($mvalue->material_id, explode(',', $edit_data->question_material))) {
                                                        $selected = "selected";
                                                    }else{
                                                        $selected = "";
                                                    }
                                                ?>
                                                <option value="<?=$mvalue->material_id;?>" <?=$selected;?>><?=$mvalue->material_name;?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="extraChecks">
                                    <div class="ImageRequiredCheck" style="<?=isset($edit_data) && $edit_data->answer_type == "Image" ? '' : 'display: none;';?>">
                                        <input type="checkbox" name="image_attachment_mandatory" value="1" <?=$edit_data && $edit_data->image_attachment_mandatory ? 'checked' : '';?> style="width: 20px;height: 20px;"><span style="vertical-align: top;margin-left: 10px">Image Attachment Mandatory</span>
                                    </div>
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
                                    <a href="<?=site_url();?>admin/formviaform/option/question/add/<?=$fvf_main_field_id;?>" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    */ ?>
    <!-- end question -->

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div id="questionListFilter" class="table-responsive">
                <!-- <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div> -->
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Question Name</th>
                            <th>Option Name</th>
                            <th>Answer Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($question_list !=''){
                                foreach ($question_list as $key => $value) {
                        ?>
                        <tr>
                            <td><?=$value->opt_question_name;?></td>
                            <td><?=$value->option_name;?></td>
                            <td><?=$value->answer_type;?></td>
                            <td>
                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a title="Edit" class="dropdown-item" href="<?=site_url();?>admin/formviaform/option/question/add/<?=$fvf_main_field_id;?>?opt_question_id=<?=$value->opt_question_id;?>&rel_option_id=<?=$rel_option_id?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        <a title="Delete" class="dropdown-item" href="<?=site_url();?>admin/formviaform/option/question/delete/<?=$value->opt_question_id;?>" onclick="return confirm('Are you sure want to delete?')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                        <?php
                                        if($value->answer_type == "Dropdown" && !$rel_option_id)
                                        {
                                        ?>
                                            <a title="Add More Questions" class="dropdown-item" href="<?=site_url();?>admin/formviaform/option/question/add/<?=$fvf_main_field_id;?>?rel_option_id=<?=$value->opt_question_id;?>">
                                                <!-- <i class="fa fa-plus-circle deleteIcon" title="Add More Questions"></i> -->
                                                <img src="<?= site_url(); ?>assets/image_used/Addicongray.svg?>" alt="Add" class="deleteIcon ml-0"> Add More Questions
                                            </a>
                                        <?php
                                        }
                                        ?>

                                        <?php if($value->answer_type == "Date") { ?>
                                            <a title="Date Option"
                                                class="dropdown-item dateOptionBtn"
                                                href="javascript:void(0);"
                                                data-opt-question-id="<?=$value->opt_question_id;?>"
                                                data-past-days="<?=isset($value->past_days) ? (int)$value->past_days : 0;?>"
                                                data-future-days="<?=isset($value->future_days) ? (int)$value->future_days : 0;?>">
                                                <img src="<?= site_url(); ?>assets/image_used/date_black.svg" alt="Date Option" class="deleteIcon ml-0"> Date Option
                                            </a>
                                        <?php } ?>

                                    </div>
                                </div>
                                <!-- <a href="<?=site_url();?>admin/formviaform/option/question/add/<?=$fvf_main_field_id;?>?opt_question_id=<?=$value->opt_question_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                <a href="<?=site_url();?>admin/formviaform/option/question/delete/<?=$value->opt_question_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a> -->
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="dateOptionModal" tabindex="-1" role="dialog" aria-labelledby="dateOptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 1000px;">
        <div class="modal-content ml-0" style="margin-left: 0 !important;" >
            <div class="modal-header">
                <h5 class="modal-title" id="dateOptionModalLabel">Date Option</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="dateOptionQuestionId" value="">
                <div class="row">
                    <div class="col-md-12">
                       <div class="m-portlet__body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <span><strong>Note: </strong>Add value 1 to consider current day</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4 mb-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <label class="form-label mb-0 mr-3">Past Days</label>
                                        <button type="button" class="mt-1 btn btn-secondary date-days-minus control_buttons d-flex justify-content-center align-items-center" data-target="#dateOptionPastDays">
                                            <i class="fa fa-minus" aria-hidden="true"></i>
                                        </button>
                                        <input type="text" id="dateOptionPastDays" class="form-control daysCount text-center mx-3 number-only-input date-days-input" value="0" style="max-width: 100px;">
                                        <button type="button" class="mt-1 ml-0 btn btn-secondary date-days-plus control_buttons d-flex justify-content-center align-items-center" data-target="#dateOptionPastDays">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <label class="form-label mb-0 mr-3">Future Days</label>
                                        <button type="button" class="mt-1 btn btn-secondary  date-days-minus control_buttons d-flex justify-content-center align-items-center" data-target="#dateOptionFutureDays">
                                            <i class="fa fa-minus" aria-hidden="true"></i>
                                        </button>
                                        <input type="text" id="dateOptionFutureDays" class="form-control daysCount text-center mx-3 number-only-input date-days-input" value="0" style="max-width: 100px;">
                                        <button type="button" class="mt-1 ml-0 btn btn-secondary date-days-plus control_buttons d-flex justify-content-center align-items-center" data-target="#dateOptionFutureDays">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                       </div>
                       <div class="m-portlet__foot m-portlet__foot--fit">
                            <div class="m-form__actions">
                                <div class="row">
                                    <div class="col-12">
                                        <button type="button" class="btn btn-success" id="saveDateOption">Save</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    </div>
                            </div>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        "bSort":false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            //'excel'
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            },
            {
                bSortable: false,
                aTargets: [ -2 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            order: [],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                },
                {
                    bSortable: false,
                    aTargets: [ -2 ]
                }
            ]
        });
    });
</script>

<script type="text/javascript">
    $('#optionlist').select2({
        placeholder:"Select Option"
    });  
    $('#answerTypeList').select2({
        placeholder:"Select Answer Type"
    });
    $('#question_material').select2({
        placeholder:"Select Material"
    });
</script>

<script type="text/javascript">
    function cloneTableRow(id){
        var $tableBody = $("#"+id).find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        // Uncheck any checkboxes in the cloned row @mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
        $trNew.find('input[type="checkbox"]').prop('checked', false);
        $trNew.find('.mandatory_remark').prop('disabled', true);

        $trLast.after($trNew);

        // Recalculate indexes for all rows @mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
        reBindCheckboxNameIndex($tableBody);
    }
    function removeCloneRow(tableid,el){
        var $tableBody = $("#"+tableid).find("tbody"); //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
        var rowCount = $('#'+tableid+' tbody').find('tr:visible').length;
        if(rowCount <=1) return;
        var id = $(el).attr("rel");
        if(typeof id !='undefined'){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                removeCloneRowFromDatabase(id);
            }else{
                return false;
            }
        }
        $(el).closest("tr").fadeOut('slow', function () { //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
            $(this).remove(); // Remove the entire row from DOM
            // Call reBindCheckboxNameIndex after row removal
            reBindCheckboxNameIndex($tableBody);
        });
    }

    //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
    function reBindCheckboxNameIndex($tableBody)
    {
        $tableBody.find('tr').each(function(index) {
            // Update is_option_remark_required checkbox
            $(this).find('.show_remark.new_option')
                .attr('name', 'is_option_remark_required[' + index + ']');

            // Update is_option_remark_mandatory checkbox
            $(this).find('.mandatory_remark.new_option')
                .attr('name', 'is_option_remark_mandatory[' + index + ']');
        });
    }
    function removeCloneRowFromDatabase(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionOptionController/deleteDropdownOption",
            data: {ans_option_id:id},
            success: function (data) {

            }
        });
    }
</script>
<!-- Option script -->
<script type="text/javascript">
    $('#answerTypeList').on('change', function (e) {
        var answer_type = $(this).val();
        if(answer_type == 'Scoring'){
            $("#ScoringOption").css("display","flex");
        }else{
            $("#ScoringOption").css("display","none");
        }
        if(answer_type == 'Number'){
            $("#NumberOption").show();
        }else{
            $("#NumberOption").hide();
        }
        if(answer_type == 'Image'){
            $("#ImageOption").show();
        }else{
            $("#ImageOption").hide();
        }
        if(answer_type == 'Radio'){
            $("#RadioOption").show();
        }else{
            $("#RadioOption").hide();
        }
        if(answer_type == 'Dropdown'){
            $("#DropdownOption").show();
        }else{
            $("#DropdownOption").hide();
        }
        if(answer_type == 'Checkbox'){
            $("#CheckboxOption").show();
        }else{
            $("#CheckboxOption").hide();
        }
        if(answer_type == 'Material'){
            $("#materialOption").show();
        }else{
            $("#materialOption").hide();
        }

        if(answer_type == 'Image'){
            $(".ImageRequiredCheck").show();
        }else{
            $(".ImageRequiredCheck").hide();
        }

        //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
        if(answer_type == 'Dropdown' || answer_type == 'Checkbox' || answer_type == 'Radio'){
            $(".remarkLabelDiv").show();
        }else{
            $(".remarkLabelDiv").hide();
        }
        
    });
</script>

<script>
//@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
$(document).on('change', '.show_remark', function() {
    var $mandatory = $(this).closest('td').next('td').find('.mandatory_remark');

    if ($(this).is(':checked')) {
        $mandatory.prop('disabled', false);
    } else {
        $mandatory.prop('disabled', true).prop('checked', false);
    }
});
</script>

<script>
$(document).on('click', '.dateOptionBtn', function() {
    $('#dateOptionQuestionId').val($(this).data('opt-question-id'));
    $('#dateOptionPastDays').val(parseInt($(this).data('past-days')) || 0);
    $('#dateOptionFutureDays').val(parseInt($(this).data('future-days')) || 0);
    $('#dateOptionModal').modal('show');
});

$(document).on('input', '.date-days-input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');
});

$(document).on('click', '.date-days-plus', function() {
    var target = $($(this).data('target'));
    var currentValue = parseInt(target.val()) || 0;
    target.val(currentValue + 1);
});

$(document).on('click', '.date-days-minus', function() {
    var target = $($(this).data('target'));
    var currentValue = parseInt(target.val()) || 0;

    if (currentValue <= 0) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: "Negative number",
                text: "Must be greater than or equal to 0",
                icon: "error"
            });
        } else {
            alert("Must be greater than or equal to 0");
        }
        return false;
    }

    target.val(currentValue - 1);
});

$(document).on('click', '#saveDateOption', function() {
    var optQuestionId = $('#dateOptionQuestionId').val();
    var pastDays = parseInt($('#dateOptionPastDays').val()) || 0;
    var futureDays = parseInt($('#dateOptionFutureDays').val()) || 0;
    var csrfToken = $('input[name="csrf_token"]').val();

    $.ajax({
        type: 'post',
        url: site_url + 'admin/formviaform/option/question/date-option/update',
        dataType: 'json',
        data: {
            csrf_token: csrfToken,
            opt_question_id: optQuestionId,
            past_days: pastDays,
            future_days: futureDays
        },
        success: function(response) {
            if (response.csrf_token) {
                $('input[name="csrf_token"]').val(response.csrf_token);
            }

            if (response.status) {
                var action = $('.dateOptionBtn[data-opt-question-id="' + optQuestionId + '"]');
                action.data('past-days', response.past_days);
                action.data('future-days', response.future_days);
                $('#dateOptionModal').modal('hide');

                if (typeof toastr !== 'undefined') {
                    toastr.success(response.message);
                }
            } else {
                alert(response.message || 'Unable to update date option.');
            }
        },
        error: function() {
            alert('Unable to update date option.');
        }
    });
});
</script>
