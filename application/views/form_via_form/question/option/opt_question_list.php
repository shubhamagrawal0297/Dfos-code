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
</style>

<div class="m-content">

    <h4 style="text-align: center;color: darkblue;"><?=$question_name;?></h4>
    
    <!-- Question start -->
    <div class="row">
        <div class="col-md-12 mb-3" style="text-align: right;">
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
            ?>
            <a class="btn btn-primary" href="<?=$backUrl;?>">Back to Question</a>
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
                                Add Option Question
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>

                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?=site_url();?>admin/formviaform/option/question/store" enctype="multipart/form-data" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($opt_question_id)) { ?>
                        <input type="hidden" name="opt_question_id" value="<?=$opt_question_id;?>">
                    <?php } ?>
                    <input type="hidden" name="fvf_main_field_id" value="<?=$fvf_main_field_id;?>">
                    <input type="hidden" name="rel_opt_question_id" value="<?=$rel_option_id;?>">

                    <div class="m-portlet__body">
                        <div class="col-md-12 row pl-5 pr-5">
                            <div class="col-md-4">
                                <label class="form-label">Select Option<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="optionlist" name="<?=$rel_option_id?'rel_option_id':'option_id'?>" required>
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
                            <div class="col-md-8">
                                <label class="form-label">Question Title<span id="alert">*</span></label>
                                <input class="form-control m-input" type="text" value="<?=isset($opt_question_id) ? $edit_data->opt_question_name : '';?>" name="opt_question_name" required="">
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label">Answer Type<span id="alert">*</span></label>
                                <select class="form-control m-select2" id="answerTypeList" name="answer_type" required>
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
                            <div class="col-md-12 mt-3">
                                <div id="QuestionOptions">
                                    <div id="RadioOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Radio" ? '' : 'display: none;';?>">
                                        <div id="RadioDiv" class="col-md-12 ml-2">
                                            <table class="table table-bordered" id="radioOptionTable">
                                                <thead>
                                                    <tr>
                                                        <th>Option Name</th>
                                                        <th>Option Value</th>
                                                        <th>Is Remark Req</th>
                                                        <th>Action</th>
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
                                                                <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                                <input type="hidden" name="ans_opt_question_id[]" value="<?=$value->ans_opt_question_id;?>">
                                                                <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control" style="width: 96%;float: left;">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="ans_option_value[]" value="<?=$value->ans_opt_question_value;?>" class="form-control" style="width: 90%;float: left;">
                                                            </td>
                                                            <td>
                                                                <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                                <input type="hidden" name="is_option_remark_required[<?=$key?>]" value="0">
                                                                <input type="checkbox" value="1" name="is_option_remark_required[<?=$key?>]" class="form-control" style="width: 20px;height: 20px" <?php if($value->is_option_remark_required) echo 'checked'; ?>>
                                                            </td>
                                                            <td>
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
                                                            <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="ans_option_value[]" value="" class="form-control" style="width: 90%;float: left;">
                                                        </td>
                                                        <td>
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="checkbox" value="1" name="is_option_remark_required[<?=$key+1?>]" class="form-control" style="width: 20px;height: 20px">
                                                        </td>
                                                        <td>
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
                                                        <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                        <th>Is Remark Req</th> 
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
                                                                <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                                <input type="hidden" name="ans_opt_question_id[]" value="<?=$value->ans_opt_question_id;?>">
                                                                <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control" style="width: 100%;float: left;">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="ans_option_value[]" value="<?=$value->ans_opt_question_value;?>" class="form-control" style="width: 100%;float: left;">
                                                            </td>
                                                            <td>
                                                                <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                                <input type="hidden" name="is_option_remark_required[<?=$key?>]" value="0">
                                                                <input type="checkbox" value="1" name="is_option_remark_required[<?=$key?>]" class="form-control" style="width: 20px;height: 20px" <?php if($value->is_option_remark_required) echo 'checked'; ?>>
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
                                                            <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                            <input type="hidden" name="ans_opt_question_id[]" value="">
                                                            <input type="text" name="answer_option[]" value="" class="form-control" style="width: 100%;float: left;">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="ans_option_value[]" value="" class="form-control" style="width: 100%;float: left;">
                                                        </td>
                                                        <td>
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="checkbox" value="1" name="is_option_remark_required[<?=$key+1?>]" class="form-control" style="width: 20px;height: 20px">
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
                                                        <th>Is Remark Req</th>
                                                        <th>Action</th>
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
                                                                <!-- @mitesh@14072025#BugDeleteHiddenOptions Hidden Input added -->
                                                                <input type="hidden" name="ans_opt_question_id[]" value="<?=$value->ans_opt_question_id;?>">
                                                                <input type="text" name="answer_option[]" value="<?=$value->ans_opt_question_name;?>" class="form-control" style="width: 96%;float: left;">
                                                            </td>
                                                            <td>
                                                                <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                                <input type="hidden" name="is_option_remark_required[<?=$key?>]" value="0">
                                                                <input type="checkbox" value="1" name="is_option_remark_required[<?=$key?>]" class="form-control" style="width: 20px;height: 20px" <?php if($value->is_option_remark_required) echo 'checked'; ?>>
                                                            </td>
                                                            <td>
                                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?=$value->ans_opt_question_id;?>" onclick="return removeCloneRow('checkboxOptionTable',this)"></i>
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
                                                            <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                                        </td>
                                                        <td>
                                                            <!-- //@mitesh@24072025#NextLevelHiddenQuestionRemark -->
                                                            <input type="checkbox" value="1" name="is_option_remark_required[<?=$key+1?>]" class="form-control" style="width: 20px;height: 20px">
                                                        </td>
                                                        <td>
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
                                    <?php
                                    $cancelButtonUrl = site_url()."admin/formviaform/option/question/add/$fvf_main_field_id";
                                    if($rel_option_id)
                                    {
                                        $cancelButtonUrl = site_url()."admin/formviaform/option/question/add/$fvf_main_field_id?rel_option_id=$rel_option_id";
                                    }
                                    ?>
                                    <a href="<?=$cancelButtonUrl?>" class="btn btn-secondary">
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
    <!-- end question -->

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div id="questionListFilter" class="table-responsive">
                <div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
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
                                <a href="<?=site_url();?>admin/formviaform/option/question/add/<?=$fvf_main_field_id;?>?opt_question_id=<?=$value->opt_question_id;?>&rel_option_id=<?=$rel_option_id?>">
                                    <i class="flaticon-edit-1 editIcon" title="Edit"></i>
                                </a>
                                <a href="<?=site_url();?>admin/formviaform/option/question/delete/<?=$value->opt_question_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
                                <?php
                                if($value->answer_type == "Dropdown" && !$rel_option_id)
                                {
                                ?>
                                    <a href="<?=site_url();?>admin/formviaform/option/question/add/<?=$fvf_main_field_id;?>?rel_option_id=<?=$value->opt_question_id;?>"><i class="fa fa-plus-circle deleteIcon" title="Add More Questions"></i></a>
                                <?php
                                }
                                ?>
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

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $(function(){
        <?php
        if(isset($edit_data) && $edit_data->answer_type)
        {
            //@mitesh@14072025#BugDeleteHiddenOptions
            ?>
            $('input[name="answer_option[]"]').prop('disabled', true);
            $('#<?=$edit_data->answer_type?>Option input[name="answer_option[]"]').prop('disabled', false);
            
            $('input[name="ans_option_value[]"]').prop('disabled', true);
            $('#<?=$edit_data->answer_type?>Option input[name="ans_option_value[]"]').prop('disabled', false);
            
            $('input[name="ans_opt_question_id[]"]').prop('disabled', true);
            $('#<?=$edit_data->answer_type?>Option input[name="ans_opt_question_id[]"]').prop('disabled', false);
            <?php
        }
        ?>
    });

    $('#sample_1').dataTable({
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
        $rowCount = $tableBody.find("tr:visible").length + 1;
        $trNew = $trLast.clone();

        // Clear values in cloned row //@mitesh@24072025#NextLevelHiddenQuestionRemark
        $trNew.find('input, select, textarea').each(function() {
            if ($(this).is(':checkbox') || $(this).is(':radio')) {
                $(this).prop('checked', false);
            } else {
                $(this).val('');
            }
        });

        $trLast.after($trNew);

        //@mitesh@24072025#NextLevelHiddenQuestionRemark
        reIndexingRow($tableBody);
    }
    function removeCloneRow(tableid,el){
        var $tableBody = $("#"+tableid).find("tbody");
        var rowCount = $('#'+tableid+' tbody').find('tr:visible').length;
        if(rowCount <=1) return;
        var id = $(el).attr("rel");
        if(typeof id !='undefined'){
            //@mitesh@06082025#BugDeleteHiddenOptions - Confirm before deleting
            Swal.fire({
                title: "Are you sure?",
                text: "Do you really want to delete this?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
                    removeCloneRowFromDatabase(id);
                    removeRow(el,$tableBody)
                }
            });
        }
        else
        {
            removeRow(el,$tableBody);
        }
    }

    function removeRow(el,$tableBody)
    {
        $(el).parents("tr").fadeOut('slow', function () {
            $(el).parents("tr").remove();
            $(el).remove();

            //@mitesh@24072025#NextLevelHiddenQuestionRemark
            reIndexingRow($tableBody);
        });
    }

    function reIndexingRow($tableBody) //@mitesh@24072025#NextLevelHiddenQuestionRemark
    {
        // Re-index all rows
        $tableBody.find("tr:visible").each(function(index) {
            $(this).find('input, select, textarea').each(function() {
                var name = $(this).attr('name');
                if (name) {
                    // Replace the index inside square brackets [n]
                    var newName = name.replace(/\[\d+\]/, '[' + (index) + ']');
                    $(this).attr('name', newName);
                }
            });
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
        $("#loading_ajax").show();

        //@mitesh@14072025#BugDeleteHiddenOptions
        $('input[name="answer_option[]"]').prop('disabled', true);
        $('input[name="ans_option_value[]"]').prop('disabled', true);
        $('input[name="ans_opt_question_id[]"]').prop('disabled', true);

        //@mitesh@14072025#BugDeleteHiddenOptions - Default Hide everything and let show which answer type is selected
        $("#ScoringOption").css("display","none");
        $("#NumberOption").hide();
        $("#ImageOption").hide();
        $("#RadioOption").hide();
        $("#DropdownOption").hide();
        $("#CheckboxOption").hide();
        $("#materialOption").hide();
        $(".ImageRequiredCheck").hide();

        //@mitesh@14072025#BugDeleteHiddenOptions - if else, if else code optimized and if ... else if applied for better performance
        if(answer_type == 'Scoring'){
            $("#ScoringOption").css("display","flex");
        } else if(answer_type == 'Number'){
            $("#NumberOption").show();
        } else if(answer_type == 'Image'){
            $("#ImageOption").show();
            $(".ImageRequiredCheck").show();
        } else if(answer_type == 'Radio'){
            $("#RadioOption").show();
            //@mitesh@14072025#BugDeleteHiddenOptions
            $('#RadioOption input[name="answer_option[]"]').prop('disabled', false);
            $('#RadioOption input[name="ans_option_value[]"]').prop('disabled', false);
            $('#RadioOption input[name="ans_opt_question_id[]"]').prop('disabled', false);
        } else if(answer_type == 'Dropdown'){
            $("#DropdownOption").show();
            //@mitesh@14072025#BugDeleteHiddenOptions
            $('#DropdownOption input[name="answer_option[]"]').prop('disabled', false);
            $('#DropdownOption input[name="ans_option_value[]"]').prop('disabled', false);
            $('#DropdownOption input[name="ans_opt_question_id[]"]').prop('disabled', false);
        } else if(answer_type == 'Checkbox'){
            $("#CheckboxOption").show();
            //@mitesh@14072025#BugDeleteHiddenOptions
            $('#CheckboxOption input[name="answer_option[]"]').prop('disabled', false);
            $('#CheckboxOption input[name="ans_option_value[]"]').prop('disabled', false);
            $('#CheckboxOption input[name="ans_opt_question_id[]"]').prop('disabled', false);
        } else if(answer_type == 'Material'){
            $("#materialOption").show();
        }

        $("#loading_ajax").hide();
        
    });
</script>