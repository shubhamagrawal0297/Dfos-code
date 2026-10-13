<?php 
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
    input.form-control {
        /*border-radius: 30px;
        border-color: #2484C5 !important;
        border-width: 3px;*/
        width: 40%;
    }
    .form-group.m-form__group.row{ padding-top: 5px; padding-bottom: 5px; padding-left: 40px; }
    .radio>input {
        position: absolute;
        z-index: -1;
        opacity: 0;
    }
    .radio img{ 
        width: 35px;
        height: 35px;
        /*background-color: #ccc;*/
        padding: 3px;
        border-radius: 0px;
        margin-right: 5px;
        cursor: pointer;
    }
    .innerElements {
        margin-left: 5%;
    }
    .btn.btn-secondary{
        margin-left: 2%;
        /*border-radius: 20px;
        border-color: #2484C5 !important;
        border-width: 3px;*/
    }
    .removeQuestion, .addQuestion, .removeSection{ /*background-color: #2484C5 !important; color: #fff;*/ }
    .la-plus, .la-minus{ /*color: #fff !important;*/ }
    .addSection {
        margin-left: 0 !important;
    }
    .removeSection{ float: right; margin-top: -25px; }

    /* The Modal (background) */
    .modal, .quesInfoModal, .modalPreview {
        display: none; /* Hidden by default */
        position: fixed; /* Stay in place */
        z-index: 1; /* Sit on top */
        left: 0;
        top: 0;
        width: 100%; /* Full width */
        height: 100%; /* Full height */
        overflow: auto; /* Enable scroll if needed */
        background-color: rgb(0,0,0); /* Fallback color */
        background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }

    /* Modal Content/Box */
    .modal-content, .modal-content-preview {
        background-color: #fefefe;
        margin: 7% auto; /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 80%; /* Could be more or less, depending on screen size */
        margin-left: 15%;
    }

    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
    .hiddenTypes {
        display: none;
    }
    input[type="radio"]:checked+span img{ /*background-color: rgb(31,115,188);*/ }
    .creationSection {
        background-color: #fff;
        padding: 30px 5px;
        margin-bottom: 20px;
        box-shadow: 0px 1px 18px -2px #ccc;
    }
    .m-portlet__foot.m-portlet__foot--fit {
        background-color: #fff;
    }
    span.select2.select2-container.select2-container--default:not(:first-of-type) {
          display: none;
      }
    .modalBodyContent input.form-control { width: 100%; }
    .checkbox_sizecls{
        width: 17px;
        height: 17px;
    }
    
    [type=checkbox]{
        width: 17px;
        height: 17px;
    }
    .modal-backdrop {
  z-index: -1;
}
</style>

<div class="m-content">

    <h4 style="text-align: center;color: darkblue;margin-bottom: 10px;"><?=$mainform_data->fvf_main_form_name;?><div></h4>
    <a href="<?=site_url();?>admin/formviaform/main/field/sections/<?=$fvf_main_form_id;?>" class="btn btn-secondary mb-2 ml-0">BACK</a>
    
    &nbsp;&nbsp;
    <a href="<?=site_url();?>admin/formviaform/main/field/orderchange/<?=$fvf_main_form_id;?>" class="btn btn-secondary mb-2 ml-0">Change Preview</a>
    <!-- Question start -->
    <div class="row">
        <div class="col-md-12">
            <div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--<?=site_url();?>admin/question/insert-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?=site_url();?>admin/formviaform/main/field/store/new/sectionwise" enctype="multipart/form-data" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($fvf_main_field_id)) { ?>
                        <input type="hidden" name="id" value="<?=$fvf_main_field_id;?>">
                    <?php } else { ?>
                        <input type="hidden" name="id" value="1">

                    <?php } ?>
                    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id;?>">

                    <div class="m-portlet__body contentSection">
                    <?php 
                        if($section_list){
                            foreach ($section_list as $key => $value) {
                                $sectionQues = $this->FormViaFormMainModel->fvfQuestionListSectionWise($fvf_main_form_id,$value->fvf_section_id);
                    ?>
                        <div class="creationSection" id="section_<?= $value->section_id;?>">
                            <!-- <span class="btn btn-secondary removeSection" data-rel="<?= $value->section_id;?>"><i class="la la-minus"></i></span> -->
                            <div class="form-group m-form__group row">
                                <input class="form-control m-input sectionName" type="text" value="<?= $value->section_name?>" id="example-email-input" name="section_id_edit[<?= $value->section_id;?>]" required="" placeholder="Section Name">
                                <!-- Add setting of section in modal  #vipin@15Apr2023-->
                                <div style="margin-left: 10px;">
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" >
                                      Setting
                                    </button>

                                    <div class="modal fade " id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="padding-top: 43px;">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header" style="padding: 5px">
                                                    <h5 class="modal-title" id="exampleModalLabel">Section Setting</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                             
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div  class="col-md-2">
                                                            <span>Is Repeat</span>&nbsp;<input onchange="is_repeat_label('<?=$value->section_id;?>',this)" type="checkbox" name="is_repeat_section[<?=$value->section_id;?>]" class="form-control IsRepeatClass" <?=($value->is_repeat_section) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                        </div>
                                                        <div  class="col-md-6" id="is_repeat_label<?= $value->section_id;?>" style="display: <?=($value->is_repeat_section) ? "block": 'none'; ?>;" >
                                                            <span>Repeat Label</span>&nbsp;
                                                            <input class="form-control m-input" style="width:100%" type="text" value="<?= $value->is_repeat_label?>" name="is_repeat_label[<?= $value->section_id;?>]" required="" placeholder="Repeat Question Label">
                                                        </div>

                                                        <div class="col-md-4">
                                                            <span>Is Hide</span>&nbsp;<input type="checkbox" name="is_hide_section[<?=$value->section_id;?>]" class="form-control IsHideClass" <?=($value->is_hide_section) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                        </div>
                                                    </div>
                                                    <!-- section user #vipin@27Apr2023 -->
                                                    <div class="row" style="padding-top: 10px">
                                                        <div  class="col-md-12" id="section_users<?= $value->section_id;?>" >
                                                            <span>Section Users</span>&nbsp;
                                                            <select class="form-control m-select2" id="section_users" name="section_users[<?=$value->section_id;?>][]" multiple="" style="width: 100%;">
                                                                    <option value="">---Select User---</option>
                                                                    <?php foreach ($assigned_user as $key => $resvalue) {
                                                                        if(in_array($resvalue->user_id, explode(',', $value->fvf_section_users))) {
                                                                            $selected = "selected";
                                                                        }else{
                                                                            $selected = "";
                                                                        }
                                                                    ?>

                                                                    <option value="<?=$resvalue->user_id;?>" <?=$selected;?>><?=$resvalue->name;?></option>
                                                                    <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- End section user #vipin@27Apr2023 -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Add setting of section in modal  #vipin@15Apr2023-->
                                <span class="btn btn-secondary addQuestion" data-attr="edit"><i class="la la-plus"></i></span>
                            </div><?php
                            //if section consist no field or answer #vipin02May2023
                                if(empty($sectionQues)){
                                    $sectionQues[0]->fvf_main_field_id = 1;
                                    $sectionQues[0]->question_id = 1;
                                    $sectionQues[0]->section_id = $value->fvf_section_id;
                                }
                                foreach ($sectionQues as $qkey => $qvalue) {
                                    $answer_options = $this->FormViaFormMainModel->getMainFieldOptionsNew($qvalue->fvf_main_field_id);

                                    /* Linked Checksheets */
                                    $forms = array();
                                    $questions = array();
                                    $qr_questions = array();
                                    if($qvalue->linked_checksheet_id){
                                        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$qvalue->linked_checksheet_id),"fvf_main_form_id,fvf_main_form_name");
                                    }
                                    if($qvalue->linked_question_id){
                                        $linked_questions = explode(',',$qvalue->linked_question_id);
                                        $questions = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields",array("field"=>"fvf_main_field_id","value"=>$linked_questions),"fvf_main_field_id,fvf_main_field_name");
                                    }
                                    //vipin@10Apr2023
                                    if($qvalue->qr_linked_question_id){
                                        $qr_linked_questions = $qvalue->qr_linked_question_id;
                                        $qr_questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$qr_linked_questions),"fvf_main_field_id,fvf_main_field_name");
                                    }
                                    //end
                                    /* end */

                                    /* SpecialBarCode Checksheets */
                                    $special_barcode_forms = array();
                                    $special_barcode_questions = array();
                                    $special_barcode_parameters = array();
                                    if($qvalue->special_barcode_checksheet_id){
                                        $special_barcode_forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$qvalue->special_barcode_checksheet_id),"fvf_main_form_id,fvf_main_form_name");
                                    }
                                    if($qvalue->special_barcode_question_id){
                                        $special_barcode_questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$qvalue->special_barcode_question_id),"fvf_main_field_id,fvf_main_field_name");
                                    }
                                    if($qvalue->special_barcode_parameters){
                                        $special_barcode_parameters_ex = explode(',',$qvalue->special_barcode_parameters);
                                        $special_barcode_parameters = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields",array("field"=>"fvf_main_field_id","value"=>$special_barcode_parameters_ex),"fvf_main_field_id,fvf_main_field_name");
                                    }
                                    /* end */

                                ?>
                                    <div class="innerElements" id="innerElements_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>">
                                        <div class="hiddenTypes1">
                                            <div class="modal">
                                                <!-- Modal content -->
                                                <div class="modal-content">
                                                    <span class="close">&times;</span>
                                                    <hr/>

                                                    <input type="hidden" name="element_id" class="element_id" value="innerElements_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>">
                                                    <div class="modalBodyContent">

                                                        <?php if($qvalue->answer_type == 'Radio'):?>
                                                        <div id="RadioOption_<?=$value->section_id?>_<?=$qvalue->fvf_main_field_id?>" class="Radio">
                                                            <div id="RadioCheckboxes" class="col-md-12">
                                                                <input type="checkbox" class="checkbox mb-3" name="radio_viewtype[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->radio_viewtype == 1) ? "checked": ''; ?>>&nbsp; View as button&nbsp;&nbsp;&nbsp;
                                                                <table class="table table-bordered" id="radioOptionTable">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Radio Name</th>
                                                                            <th>Radio Value</th>
                                                                            <th>Image</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                            if(count($answer_options) > 0 && $qvalue->answer_type == 'Radio'){
                                                                                foreach ($answer_options as $okey => $ovalue) {
                                                                                   ?>
                                                                                    <tr>
                                                                                        <td>
                                                                                            <input type="text" name="answer_option[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" value="<?=$ovalue->fvf_main_field_option_name;?>" class="form-control">
                                                                                        </td>
                                                                                        <td>
                                                                                            <input type="text" name="ans_option_value[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" value="<?=$ovalue->fvf_main_field_option_value;?>" class="form-control ml-2">
                                                                                        </td>
                                                                                        <td style="width: 250px">
                                                                                        <input class="form-control m-input" type="file" type="file" accept="image/*"  name="ans_option_image[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" id="ans_option_image[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" onchange="loadFile('<?=$value->section_id?>','<?=$qvalue->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>')" value=''>
                                                                                            <!-- <img id="imagepreview" src="" alt="" /> -->
                                                                                            <?php 
                                                                                                if(isset($ovalue) && $ovalue->fvf_main_field_option_image){
                                                                                                $fvf_main_field_option_image_name = $ovalue->fvf_main_field_option_image;
                                                                                                $fvf_main_field_option_image = site_url().'uploads/form_via_form/option_image/'.$ovalue->fvf_main_field_option_image;
                                                                                            ?>  
                                                                                                <i style="float: right;cursor: pointer; padding-top:10px; display:block;" class="fa fa-close ml-3" name="removeimg('<?=$value->section_id?>','<?=$qvalue->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>')" id="removeimg[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" 
                                                                                                  onclick="removeimg('<?=$value->section_id?>','<?=$qvalue->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>','<?= $fvf_main_field_option_image_name?>')"
                                                                                                    data-rel="radioOptionTable"></i>
                                                                                                <img style="padding-top:8px;" id="imagepreview[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" name="imagepreview[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" src="<?=$fvf_main_field_option_image;?>" value="" class="imagepreview"  alt="" / width="150" height="150">
                                                                                                <!-- <img style="border: 1px solid black;" src="<?=$fvf_main_field_option_image;?>" width="150" height="150"> -->
                                                                                            <?php }else{ ?>
                                                                                                   
                                                                                                   <i style="float: right;cursor: pointer; padding-top:10px; display:none;" class="fa fa-close ml-3" name="removeimg('<?=$value->section_id?>','<?=$qvalue->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>')" id="removeimg[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" 
                                                                                                  onclick="removeimg('<?=$value->section_id?>','<?=$qvalue->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>','<?= $fvf_main_field_option_image_name?>')"
                                                                                                    data-rel="radioOptionTable"></i>
                                                                                                   <img style="padding-top:8px;" id="imagepreview[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" name="imagepreview[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" value="" class="imagepreview"  alt="" />

                                                                                            <?php } ?>
                                                                                        </td>
                                                                                        <td>
                                                                                            <div style="margin-left: 10px;float: left;">
                                                                                                <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control IsNotOkFlag" <?=($ovalue->is_notok_flag) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                                                            </div>


                                                                                            <div style="margin-left: 10px;float: left;">
                                                                                                <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control" <?=($ovalue->is_option_remark_required) ? "checked": ''; ?> style="width: 20px;height: 20px;" class="form-control dataFlag">
                                                                                            </div>
                                                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="radioOptionTable" data-id="<?=$ovalue->fvf_main_field_option_id;?>"></i>
                                                                                   <div style="margin-left: 10px;float: left;">
                                                                                          <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control enableColorCodeFlag" <?=($ovalue->enable_color_code_flag) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                                                  </div>

                                                                                  <div style="padding-top: 10px;margin-left: 10px;float: left;">
                                                                                        <span>Select Color  </span>&nbsp; <br>
                                                                                        <input type="color" id="favcolor" name="is_color_flag[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]"

                                                                                       value="<?= $ovalue->is_color_flag?>"><br><br>
                                                                                    </div> 
                                                                                        </td>
                                                                                    </tr>
                                                                               <?php
                                                                                }
                                                                            }
                                                                        ?>
                                                                    </tbody>
                                                                </table>
                                                                <div class="col-md-12 ml-3 mt-3">
                                                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="radioOptionTable" >Add New Value</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'Dropdown'):?>
                                                        <div id="DropdownOption_<?=$value->section_id?>_<?=$qvalue->question_id?>" class="Dropdown">
                                                            <div id="DropdownDiv" class="col-md-12 ml-2">
                                                                <table class="table table-bordered" id="dropdownOptionTable">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Dropdown value</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        if(count($answer_options) > 0 && $qvalue->answer_type == 'Dropdown'){
                                                                            foreach ($answer_options as $okey => $ovalue) {
                                                                        ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <input type="text" name="answer_option[<?=$value->section_id?>][<?=$qvalue->question_id;?>][<?= $ovalue->ans_option_id?>]" value="<?=$ovalue->ans_option_name;?>" class="form-control" style="width: 96%;float: left;">
                                                                                </td>
                                                                                <td>
                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control " <?=($ovalue->is_option_remark_required) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                                                    </div>
                                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" data-id="<?=$ovalue->ans_option_id;?>"></i>
                                                                                </td>
                                                                            </tr>
                                                                        <?php
                                                                            }
                                                                        }else{
                                                                        ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <input type="text" name="answer_option[<?=$value->section_id?>][<?=$qvalue->question_id;?>][]" value="" class="form-control" style="width: 96%;float: left;">
                                                                                </td>
                                                                                <td>
                                                                                    <div style="margin-left: 10px;float: left;">
                                                                                        <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][]" class="form-control " style="width: 20px;height: 20px;">
                                                                                    </div>
                                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" data-id=""></i>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?>
                                                                        
                                                                    </tbody>
                                                                </table>
                                                                <div class="col-md-12 ml-3 mt-3">
                                                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="dropdownOptionTable" >Add New Value</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'Checkbox'):?>
                                                        <div id="CheckboxOption_<?=$value->section_id?>_<?=$qvalue->question_id?>" class="Checkbox">
                                                            <div id="CheckboxDiv" class="col-md-12 ml-2">
                                                                <table class="table table-bordered" id="checkboxOptionTable">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Checkbox value</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <?php
                                                                    if(count($answer_options) > 0 && $qvalue->answer_type == 'Checkbox'){
                                                                        foreach ($answer_options as $okey => $ovalue) {
                                                                    ?>
                                                                        <tr>
                                                                            <td>
                                                                                <input type="text" name="answer_option[<?=$value->section_id?>][<?=$qvalue->question_id?>][<?=$ovalue->ans_option_id?>]" value="<?=$ovalue->ans_option_name;?>" class="form-control" style="width: 96%;float: left;">
                                                                            </td>
                                                                            <td>
                                                                                <div style="margin-left: 10px;float: left;">
                                                                                    <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$value->section_id?>][<?=$qvalue->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control " <?=($ovalue->is_option_remark_required) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                                                </div>
                                                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id="<?=$ovalue->ans_option_id;?>"></i>
                                                                            </td>
                                                                        </tr>
                                                                    <?php
                                                                        }
                                                                    }
                                                                        ?>
                                                                        
                                                                    </tbody>
                                                                </table>
                                                                <div class="col-md-12 ml-3 mt-3">
                                                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'Scoring'):?>
                                                        <div id="ScoringOption_<?=$value->section_id?>_<?=$qvalue->question_id?>" class="Scoring">
                                                            <div id="ScoringDiv" class="row col-md-12 ml-2">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Min Score<span id="alert">*</span></label>
                                                                    <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="<?= $qvalue->scoring_min_range;?>" required="">
                                                                </div>
                                                                <div class="col-md-4"> 
                                                                    <label class="form-label">Max Score<span id="alert">*</span></label>
                                                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="<?= $qvalue->scoring_max_range;?>" required="">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Step Range<span id="alert">*</span></label>
                                                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_step_range[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="<?= $qvalue->scoring_step_range;?>" required="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endif;?> 

                                                        <?php if($qvalue->answer_type == 'Number'):?>
                                                        <div id="NumberOption_<?=$value->section_id?>_<?=$qvalue->question_id?>" class="Number">
                                                            <div id="NumberDiv" class="row col-md-12 ml-2">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Min Number</label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Min Number" name="number_min_range[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="<?= $qvalue->number_min_range;?>"  step="0.001">
                                                                </div>
                                                                <div class="col-md-4"> 
                                                                    <label class="form-label">Max Number</label>
                                                                    <input class="form-control m-input" type="number" placeholder="Enter Max Number" name="number_max_range[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="<?= $qvalue->number_max_range;?>" step="0.001">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group m-form__group row ml-3">
                                                                        <span>
                                                                            <input type="checkbox" name="is_remark_outrange[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_remark_outrange == 1) ? "checked": ''; ?>> Is Remark Mandatory of Outrange
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'Resource'):?>
                                                        <div id="resourceOption_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>" class="Resource">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">Resources</label>
                                                                <select class="form-control m-select2" id="question_resources" name="question_resources[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>][]" multiple="" style="width: 100%;">
                                                                    <option value="">---Select Resource---</option>
                                                                    <?php foreach ($resource_list as $key => $resvalue) {
                                                                        if(in_array($resvalue->location_id, explode(',', $qvalue->question_resources))) {
                                                                            $selected = "selected";
                                                                        }else{
                                                                            $selected = "";
                                                                        }
                                                                    ?>

                                                                    <option value="<?=$resvalue->location_id;?>" <?=$selected;?>><?=$resvalue->location_name;?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'Material'):?>
                                                            <div id="materialOption_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>" class="Material">
                                                                <div class="form-group m-form__group row ml-3">
                                                                    <input type="checkbox" name="is_value[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_value == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is value&nbsp;&nbsp;&nbsp;
                                                                    <input type="checkbox" name="is_fetchqty_btn[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_fetchqty_btn == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is Fetch Qty Btn&nbsp;&nbsp;&nbsp;
                                                                    <input type="checkbox" name="is_value_approval[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_value_approval == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is value approval&nbsp;&nbsp;&nbsp;
                                                                    <div class="ml-2">
                                                                        <input type="radio" name="is_value_operation[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="2" <?=($qvalue->is_value_operation == 2) ? "checked": ''; ?> style="width:18px;height: 18px;vertical-align: top;"> Plus
                                                                    </div>
                                                                    <div class="ml-2">
                                                                        <input type="radio" name="is_value_operation[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_value_operation == 1) ? "checked": ''; ?> style="width:18px;height: 18px;vertical-align: top;"> Minus
                                                                    </div>
                                                                </div>
                                                                <div class="form-group m-form__group row ml-3">
                                                                    <label class="form-label">Material</label>
                                                                    <select class="form-control m-select2" id="question_material" name="question_material[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>][]" multiple="" style="width: 100%;">
                                                                        <option value="">---Select Material---</option>
                                                                        <?php foreach ($material_list as $mkey => $mvalue) {
                                                                            if(in_array($mvalue->materialsubsku_id, explode(',', $qvalue->question_material))) {
                                                                                $selected = "selected";
                                                                            }else{
                                                                                $selected = "";
                                                                            }
                                                                        ?>
                                                                        <option value="<?=$mvalue->materialsubsku_id;?>" <?=$selected;?>><?=$mvalue->material_sub_sku;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        <?php endif;?>
                                                        <?php if($qvalue->answer_type == 'QrBarCode'):?>
                                                            <div id="qrCodeOption_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>" class="QrBarCode qrCodeOptionClass">
                                                                <div class="form-group m-form__group row ml-3">
                                                                    <input type="checkbox" name="is_qrcode_answer[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_qrcode_answer == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is Qrcode Answer&nbsp;&nbsp;&nbsp;
                                                                </div>
                                                                <!-- #vipin@10Apr2023 -->
                                                                <div class="form-group m-form__group row ml-3">
                                                                    <input type="checkbox" name="is_qrcode_showalert[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_qrcode_showalert == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is Qrcode Alert&nbsp;&nbsp;&nbsp;
                                                                </div>

                                                                <div class="form-group m-form__group row ml-3">
                                                                    <label class="form-label">Checksheet</label>
                                                                    <select class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id" name="qr_linked_checksheet_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;" onchange="return linkedChecksheetChanged(this)">
                                                                        <option value="">---Select Module---</option>
                                                                        <?php foreach ($qr_checklist as $ukey => $mvalue) {
                                                                            if($qvalue->qr_linked_checksheet_id == $mvalue->fvf_main_form_id) {
                                                                                $selected = "selected";
                                                                            }else{
                                                                                $selected = "";
                                                                            }
                                                                        ?>
                                                                        <option value="<?=$mvalue->fvf_main_form_id;?>" <?=$selected;?>><?=$mvalue->fvf_main_form_name;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="form-group m-form__group row ml-3">
                                                                    <label class="form-label">Questions</label>
                                                                    <select class="form-control m-select2 qr_linked_questions" name="qr_linked_question_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;">
                                                                        <option value="">---Select Question---</option>
                                                                        <?php foreach ($qr_questions as $ukey => $mvalue) { ?>
                                                                        <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <!-- End -->
                                                        </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'User'):?>
                                                            <div id="userOption_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>" class="User">
                                                                <div class="form-group m-form__group row ml-3">
                                                                    <label class="form-label">User</label>
                                                                    <select class="form-control m-select2" id="question_user" name="question_user[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>][]" multiple="" style="width: 100%;">
                                                                        <option value="">---Select User---</option>
                                                                        <?php foreach ($company_user_list as $ukey => $uvalue) {
                                                                            if(in_array($uvalue->user_id, explode(',', $qvalue->question_user))) {
                                                                                $uselected = "selected";
                                                                            }else{
                                                                                $uselected = "";
                                                                            }
                                                                        ?>
                                                                        <option value="<?=$uvalue->user_id;?>" <?=$uselected;?>><?=$uvalue->name;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'Api'):?>
                                                            <div id="apiOption_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>" class="Api">
                                                                <div class="row col-md-12">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label">Api URL<span id="alert">*</span></label>
                                                                        <input class="form-control m-input" type="text" placeholder="" name="api_url[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="<?= $qvalue->api_url;?>" required="">
                                                                        <button type="button" class="btn btn-success mt-2 mb-3" onclick="return fetchApiData(this)">Fetch Data</button>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <input type="radio" name="api_view_type[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=$qvalue->api_view_type == 1 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Dropdown&nbsp;&nbsp;
                                                                        <input type="radio" name="api_view_type[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="2" <?=$qvalue->api_view_type == 2 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Qrcode&nbsp;&nbsp;
                                                                        <input type="radio" name="api_view_type[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="3" <?=$qvalue->api_view_type == 3 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Barcode&nbsp;&nbsp;
                                                                        <input type="radio" name="api_view_type[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" value="4" <?=$qvalue->api_view_type == 4 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Textbox&nbsp;&nbsp;
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <label class="form-label">Parameter<span id="alert">*</span></label>
                                                                        <select class="form-control m-select2" name="api_param_name[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" id="api_param_name" style="width: 100%;">
                                                                            <option value="<?=$qvalue->api_param_name;?>" selected><?=$qvalue->api_param_name;?></option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-12 mt-2">
                                                                        <label class="form-label">Parameters</label>
                                                                        <select class="form-control m-select2" name="api_parameters[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>][]" id="api_parameters" style="width: 100%;" multiple="">
                                                                            <?php 
                                                                                if($qvalue->api_parameters):
                                                                                    $ex_api_parameters = explode(',',$qvalue->api_parameters);
                                                                                    foreach ($ex_api_parameters as $keyapi => $value_apiparam):
                                                                            ?>
                                                                                <option value="<?=$value_apiparam;?>" selected><?=$value_apiparam;?></option>
                                                                            <?php endforeach; endif;?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'Linked'): ?>
                                                            <div id="linkedOption_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>" class="Linked linkedOptionClass">
                                                                <div class="row col-md-12">
                                                                    <div class="col-md-4">
                                                                        <label class="form-label">Modules</label>
                                                                        <select class="form-control m-select2 linked_modules" name="linked_module_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;" onchange="return linkedModulesChanged(this)">
                                                                            <option value="">---Select Module---</option>
                                                                            <?php foreach ($fvf_modules as $ukey => $mvalue) {
                                                                                if($qvalue->linked_module_id == $mvalue->module_id) {
                                                                                    $selected = "selected";
                                                                                }else{
                                                                                    $selected = "";
                                                                                }
                                                                            ?>
                                                                            <option value="<?=$mvalue->module_id;?>" <?=$selected;?>><?=$mvalue->module_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4"> 
                                                                        <label class="form-label">Checksheets</label>
                                                                        <select class="form-control m-select2 linked_checksheets" name="linked_checksheet_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;">
                                                                            <option value="">---Select Checksheet---</option>
                                                                            <?php foreach ($forms as $ukey => $mvalue) { ?>
                                                                            <option value="<?=$mvalue->fvf_main_form_id;?>" selected><?=$mvalue->fvf_main_form_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label">Questions</label>
                                                                        <select class="form-control m-select2 linked_questions" name="linked_question_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>][]" multiple style="width: 100%;">
                                                                            <option value="">---Select Question---</option>
                                                                            <?php foreach ($questions as $ukey => $mvalue) { ?>
                                                                            <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <label class="form-label">Range</label>
                                                                        <select class="form-control m-select2 linked_ranges" name="linked_range_type[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;">
                                                                            <option value="all" <?=$qvalue->linked_range_type == 'all' ? 'selected' : '';?>>All</option>
                                                                            <option value="today" <?=$qvalue->linked_range_type == 'today' ? 'selected' : '';?>>Today's</option>
                                                                            <option value="week" <?=$qvalue->linked_range_type == 'week' ? 'selected' : '';?>>Week</option>
                                                                            <option value="month" <?=$qvalue->linked_range_type == 'month' ? 'selected' : '';?>>Month</option>
                                                                             <option value="latest" <?=$qvalue->linked_range_type == 'latest' ? 'selected' : '';?>>Latest</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif;?>

                                                        <?php if($qvalue->answer_type == 'SpecialBarcode'): ?>
                                                            <div id="specialBarcodeOption_<?=$qvalue->section_id?>_<?=$qvalue->question_id?>" class="SpecialBarcode specialBarcodeOptionClass">
                                                                <div class="row col-md-12">
                                                                    <div class="col-md-4">
                                                                        <label class="form-label">Modules</label>
                                                                        <select class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                                                                            <option value="">---Select Module---</option>
                                                                            <?php foreach ($fvf_modules as $ukey => $mvalue) {
                                                                                if($qvalue->special_barcode_module_id == $mvalue->module_id) {
                                                                                    $selected = "selected";
                                                                                }else{
                                                                                    $selected = "";
                                                                                }
                                                                            ?>
                                                                            <option value="<?=$mvalue->module_id;?>" <?=$selected;?>><?=$mvalue->module_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4"> 
                                                                        <label class="form-label">Checksheets</label>
                                                                        <select class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;">
                                                                            <option value="">---Select Checksheet---</option>
                                                                            <?php foreach ($special_barcode_forms as $ukey => $mvalue) { ?>
                                                                            <option value="<?=$mvalue->fvf_main_form_id;?>" selected><?=$mvalue->fvf_main_form_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label">Questions</label>
                                                                        <select class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;">
                                                                            <option value="">---Select Question---</option>
                                                                            <?php foreach ($special_barcode_questions as $ukey => $mvalue) { ?>
                                                                            <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <label class="form-label">Parameters</label>
                                                                        <select class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[<?=$qvalue->section_id?>][<?=$qvalue->question_id?>][]" style="width: 100%;" multiple>
                                                                            <option value="">---Select Parameters---</option>
                                                                            <?php foreach ($special_barcode_parameters as $ukey => $mvalue) { ?>
                                                                            <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif;?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="questionInformationPopup">
                                            <div class="quesInfoModal">
                                                <div class="modal-content">
                                                    <span class="close">&times;</span>
                                                    <hr/>
                                                    <div class="modalBodyContent">
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <div class="m-portlet__body">
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Information
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_field_info : '';?>" name="question_info[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Information 2
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_field_info2 : '';?>" name="question_info_2[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Information 3
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_field_info3 : '';?>" name="question_info_3[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Information 4
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_field_info4 : '';?>" name="question_info_4[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Information 5
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_field_info5 : '';?>" name="question_info_5[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Maximum Question Number
                                                                        </label>
                                                                        <input class="form-control m-input" type="number" value="<?=isset($qvalue) ? $qvalue->fvf_max_question_number : '';?>" name="fvf_max_question_number[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Local Image Directory
                                                                            <input type="checkbox" name="is_local_directory[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=$qvalue->is_local_directory ? 'checked' :'';?> style="width: 18px;height: 18px;">
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->local_directory_path : '';?>" name="local_directory_path[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Masking
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_field_mask_name : '';?>" name="question_mask[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Tag Name
                                                                        </label>
                                                                        <select class="form-control " id="global_tag_id" name="global_tag_id[<?=$value->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;">
                                                                            <option value="">---Select Tag---</option>
                                                                            <?php
                                                                                //Tag Edited
                                                                                if($qvalue->global_tag_id){
                                                                                    $tag_data = $this->Sitefunction->getIdWiseData("global_tags","global_tag_id",$qvalue->global_tag_id);
                                                                                    if($tag_data){
                                                                                        echo '<option value="'.$tag_data->global_tag_id.'" selected>'.$tag_data->global_tag_name.'</option>';
                                                                                    }
                                                                                }
                                                                            ?>
                                                                            <?php
                                                                            foreach ($globaltag_list as $key => $tvalue) {
                                                                            ?>
                                                                            <option value="<?=$tvalue->global_tag_id;?>"  <?=isset($qvalue) && $qvalue->global_tag_id == $tvalue->global_tag_id ? 'selected' : '';?>><?=$tvalue->global_tag_name;?></option>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            NC Label
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_field_nc_name : 'NC';?>" name="question_nc[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>




                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Specification 1
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_first : '';?>" name="question_specification1[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>


                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Specification 2
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_second : '';?>" name="question_specification2[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>


                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Specification 3
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_third : '';?>" name="question_specification3[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>


                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Specification 4
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_fourth : '';?>" name="question_specification4[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>


                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Specification 5
                                                                        </label>
                                                                        <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_fifth : '';?>" name="question_specification5[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>


                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Image
                                                                        </label>
                                                                        <?php if(empty($qvalue->fvf_main_field_image)){
                                                                            $is_display = 'display:none;';
                                                                        } ?>
                                                                        <span style="margin-left: 79%;<?=$is_display?>" id="removeImageIcon<?=$qvalue->question_id?>"><a href="#" onclick="removeImage('<?=$qvalue->fvf_main_field_image?>','<?=$qvalue->question_id?>')">Remove Image</a></span> 
                                                                        <input class="form-control m-input" type="file" value="" name="question_image[<?=$value->section_id?>][<?=$qvalue->question_id?>]" onchange="readImageUpload1(this,<?=$qvalue->question_id?>);" id="questionInfoImage<?=$qvalue->question_id?>">
                                                                        <img id="imagepreview<?=$qvalue->question_id?>" src="" alt=""  />

                                                                        <?php if(isset($qvalue) && $qvalue->fvf_main_field_image != ""){ 
                                                                            $question_image = site_url().FVF_QUESTION_IMAGE_PATH.$qvalue->fvf_main_field_image;
                                                                        ?>
                                                                            <img id="questionInfoImageSave<?=$qvalue->question_id?>" style="border: 1px solid black;" src="<?=$question_image;?>" width="100" height="100">
                                                                        <?php } ?>
                                                                    </div>

                                                                    <?php // add question video #vipin@20may2023 ?>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question Video
                                                                        </label>
                                                                        <?php
                                                                        $is_display_v = '';
                                                                         if(empty($qvalue->fvf_main_field_video)){
                                                                            $is_display_v = 'display:none;';
                                                                        } ?>
                                                                        <span style="margin-left: 79%;<?=$is_display_v?>" id="removeVideoIcon<?=$qvalue->question_id?>"><a href="#" onclick="removeVideo('<?=$qvalue->fvf_main_field_video?>','<?=$qvalue->question_id?>')">Remove Video</a></span> 
                                                                        <input class="form-control m-input" accept="video/mp4,video/x-m4v,video/*" type="file" value="" name="question_video[<?=$value->section_id?>][<?=$qvalue->question_id?>]" onchange="readVideoUpload(event,<?=$qvalue->question_id?>);" id="questionInfoVideo<?=$qvalue->question_id?>" >
                                                                        <!-- <img id="videopreview" src="" alt=""  /> -->
                                                                        <?php $cond = 'style="display:none;"';
                                                                         if(isset($qvalue) && $qvalue->fvf_main_field_video != ""){ 
                                                                            $question_video = site_url().'uploads/form_via_form/question_video/'.$qvalue->fvf_main_field_video;
                                                                            $cond = 'src="'.$question_video.'"';
                                                                       
                                                                        } ?>
                                                                        <video <?=$cond;?> id="videopreview<?=$qvalue->question_id?>" controls height="300" width="400" ></video>
                                                                    </div>

                                                                    <?php // add question pdf #vipin@22june2023 ?>
                                                                    <div class="form-group m-form__group row">
                                                                        <label for="example-email-input" class="form-label">
                                                                            Question PDF
                                                                        </label>
                                                                        <?php $is_display_p = ''; 
                                                                        if(empty($qvalue->fvf_main_field_pdf)){
                                                                            $is_display_p = 'display:none;';
                                                                        } ?>
                                                                        <span style="margin-left: 79%;<?=$is_display_p?>" id="removePDFIcon<?=$qvalue->question_id?>"><a href="#" onclick="removePDF('<?=$qvalue->fvf_main_field_pdf?>','<?=$qvalue->question_id?>')">Remove PDF</a></span> 
                                                                        <input class="form-control m-input" accept="application/pdf" type="file" value="" name="question_pdf[<?=$value->section_id?>][<?=$qvalue->question_id?>]" onchange="readPDFUpload(event,<?=$qvalue->question_id?>);" id="questionInfoPDF<?=$qvalue->question_id?>" >

                                                                        <?php $cond_p = 'style="display:none;"';
                                                                         if(isset($qvalue) && $qvalue->fvf_main_field_pdf != ""){ 
                                                                            $question_pdf = site_url().'uploads/form_via_form/question_pdf/'.$qvalue->fvf_main_field_pdf;
                                                                            $cond_p = 'src="'.$question_pdf.'"';
                                                                       
                                                                        } ?>
                                                                        <embed <?=$cond_p;?> type="application/pdf"   height="700px" width="500" id="pdfpreview<?=$qvalue->question_id?>">
                                                                    </div>
                                                                    
                                                                     

                                                                    <div class="form-group m-form__group row">
                                                                        <label>ESG Report Flags</label>
                                                                        <select class="form-control flagDrp" name="esg_report_flag[<?=$value->section_id?>][<?=$qvalue->question_id?>]" style="width: 100%;">
                                                                            <option value="">Select Flag</option>
                                                                            <?php foreach($flags as $flg => $flg_vl):?>
                                                                                <option value="<?=$flg;?>" <?=$qvalue->esg_report_flag == $flg ? 'selected' : '';?>><?=$flg_vl;?></option>
                                                                            <?php endforeach;?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <label>Answer Formula : <span>(Example : <strong>({questionid} + {question_id}) * 100</strong> )</span></label>
                                                                        <input class="form-control m-input" type="text" value="<?=$qvalue->esg_answer_formula;?>" name="esg_answer_formula[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    

                                                                    <br>
                                                                     <div class="form-group m-form__group row">
                                                                         <label>Select Nc Types : </label>
                                                                     </div>
                                                                     <div class="form-group m-form__group row">
                                                                          <input type="checkbox" name="is_nc_label_first[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=$qvalue->is_nc_label_first ? 'checked' :'';?> >&nbsp; <?php echo $mainform_data->fvf_main_nc_label_first ? $mainform_data->fvf_main_nc_label_first : 'Nc Label Type 1'; ?>&nbsp;&nbsp;&nbsp;
                                                                          
                                                                          <input type="checkbox" name="is_nc_label_second[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=$qvalue->is_nc_label_second ? 'checked' :'';?> >&nbsp; <?php echo $mainform_data->fvf_main_nc_label_second ? $mainform_data->fvf_main_nc_label_second : 'Nc Label Type 2'; ?>&nbsp;&nbsp;&nbsp;
                                                                          
                                                                          <input type="checkbox" name="is_nc_label_third[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=$qvalue->is_nc_label_third ? 'checked' :'';?>>&nbsp; <?php echo $mainform_data->fvf_main_nc_label_third ? $mainform_data->fvf_main_nc_label_third : 'Nc Label Type 3'; ?>&nbsp;&nbsp;&nbsp;
                                                                          
                                                                          <input type="checkbox" name="is_nc_label_fourth[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=$qvalue->is_nc_label_fourth ? 'checked' :'';?>>&nbsp; <?php echo $mainform_data->fvf_main_nc_label_fourth ? $mainform_data->fvf_main_nc_label_fourth : 'Nc Label Type 4'; ?>&nbsp;&nbsp;&nbsp;
                                                                     </div>
                                                                   <br>


                                                                    <div class="form-group m-form__group row" style="display:list-item">
                                                                        <input type="checkbox" name="is_hide_question[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_hide_question == 1) ? "checked": ''; ?>>&nbsp; Is hide question (Dynamic calculation)&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_critical_point_mapping[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_critical_point_mapping == 1) ? "checked": ''; ?>>&nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_info_display_view[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_info_display_view == 1) ? "checked": ''; ?>>&nbsp; Display Info In Question&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_option_shuffle[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_option_shuffle == 1) ? "checked": ''; ?>>&nbsp; Is Option Shuffle&nbsp;&nbsp;&nbsp;
                                                                        <span id="is_submit_onselect_<?=$value->section_id?>_<?=$qvalue->question_id?>" style="<?=($qvalue->answer_type != 'Radio')?'display: none':'';?>;"><input type="checkbox" name="is_submit_onselect[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_submit_onselect == 1) ? "checked": ''; ?>>&nbsp; Is Submit Onselect&nbsp;&nbsp;&nbsp;</span>
                                                                        <input type="checkbox" name="is_countermeasure_required[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_countermeasure_required == 1) ? "checked": ''; ?>>&nbsp; Countermeasure Show&nbsp;&nbsp;&nbsp;
                                                                        <p></p>
                                                                        <input type="checkbox" name="is_targetdate_required[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_targetdate_required == 1) ? "checked": ''; ?>>&nbsp; Targetdate Show&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="show_external_view_flag[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->show_external_view_flag == 1) ? "checked": ''; ?> class="show_external_view_flag">&nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="image_attachment[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->image_attachment == 1) ? "checked": ''; ?> id="image_attachment">&nbsp; Enable Image Attachment &nbsp;&nbsp;&nbsp;
                                                                         <input type="checkbox" name="is_camera_only[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_camera_only == 1) ? "checked": ''; ?>>&nbsp; Allow Camera Only &nbsp;&nbsp;&nbsp;
                                                                         <input type="checkbox" name="is_autofill_answer[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_autofill_answer == 1) ? "checked": ''; ?>>&nbsp; Autofill Answer&nbsp;&nbsp;&nbsp;
                                                                        <span class="mandatory_image" <?=(isset($qvalue) && $qvalue->image_attachment == 1) ? 'style="display: block;"' : 'style="display: none;"' ?> >
                                                                            <input type="checkbox" name="image_attachment_mandatory[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->image_attachment_mandatory == 1) ? "checked": ''; ?> >&nbsp; Image Attachment Mandatory &nbsp;&nbsp;&nbsp;
                                                                        </span>

                                                                        <?php if($mainform_data->is_hira_checksheet):?>
                                                                            <input type="checkbox" name="is_concern_question[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_concern_question == 1) ? "checked": ''; ?> id="is_concern_question">&nbsp; Is Concern Question &nbsp;&nbsp;&nbsp;
                                                                            <input type="checkbox" name="is_rpn_question[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_rpn_question == 1) ? "checked": ''; ?> id="is_rpn_question">&nbsp; Is RPN Question &nbsp;&nbsp;&nbsp;
                                                                        <?php endif;?>

                                                                    </div>
                                                                    <!-- Show this while external view is enable -->
                                                                    <div class="form-group m-form__group row externalViewOptions" style="<?=($qvalue->show_external_view_flag == 1) ? 'display: list-item' : 'display: none'?>">
                                                                        <input type="checkbox" name="is_question_remark[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_answer_remark == 1) ? "checked": ''; ?>>&nbsp; Remark&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_answer_remark_required[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_answer_remark_required == 1) ? "checked": ''; ?>>&nbsp; Remark Mandatory&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_number_value[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_number_value == 1) ? "checked": ''; ?>>&nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_question_nc[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_nc_flag == 1) ? "checked": ''; ?>>&nbsp; NC &nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_nc_hold[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_nc_hold == 1) ? "checked": ''; ?>>&nbsp; Is NC Hold &nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_na[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_na == 1) ? "checked": ''; ?>>&nbsp; NA &nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_question_improvement[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_improvement == 1) ? "checked": ''; ?>>&nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_question_rnc[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->show_external_view_flag == 1 && $qvalue->is_rnc == 1) ? "checked": ''; ?>>&nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_task_completion_image_required[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_task_completion_image_required == 1) ? "checked": ''; ?>>&nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                                        <input type="checkbox" name="is_dynamic_completion_date[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=($qvalue->is_dynamic_completion_date == 1) ? "checked": ''; ?>>&nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;

                                                                        
                                                                    </div>
                                                                    <!-- end -->
                                                                    
                                                                    <!-- Energy report -->
                                                                    <hr>
                                                                    <div class="form-group m-form__group row">
                                                                        <label>Energy Consumption Formula</label>
                                                                        <div style="width:100%;">
                                                                            <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                                                            <ul>
                                                                                <li>(A - B) * 20000</li> 
                                                                                <li>(A) * 20000</li>
                                                                                <li>(B) * 20000</li>
                                                                                <li>Leave blank for today reading</li>
                                                                            </ul>
                                                                        </div>
                                                                        <input class="form-control m-input" type="text" value="<?=$qvalue->is_energy_consumption_formula;?>" name="is_energy_consumption_formula[<?=$value->section_id?>][<?=$qvalue->question_id?>]">
                                                                    </div>
                                                                    <div class="form-group m-form__group row">
                                                                        <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="1" <?=(isset($qvalue) && $qvalue->is_energy_difference_report == 1) ? "checked": ''; ?>>&nbsp; Is Energy Difference&nbsp;&nbsp;&nbsp;
                                                                    </div>
                                                                    <!-- end -->

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>                
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group m-form__group row">
                                            <input class="form-control m-input questionName" type="text" value="<?=$qvalue->question_name?>" name="question_name_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" required="" placeholder="Question Name">
                                            <span class="btn btn-secondary removeQuestion" data-rel="<?=$qvalue->question_id?>"><i class="la la-minus"></i></span>
                                            <span class="btn btn-secondary questionInfo" data-rel="<?=$qvalue->question_id?>"><i class="fa fa-info"></i></span>
                                            <a href="<?=site_url();?>admin/formviaform/main/field/planned-value/<?=$qvalue->question_id;?>" type="button" class="btn btn-secondary ml-2" style="background: lightgrey;">Add Planned</a>
                                            <div style="margin-left: 15px;">
                                                <span>Display In-QR</span>&nbsp;<input type="checkbox" name="is_displayIn_QR[<?=$value->section_id?>][<?=$qvalue->question_id?>]" class="form-control displayInQR" value="1" <?=$qvalue->is_displayIn_QR ? 'checked' : '';?> style="width: 20px;height: 20px;">
                                            </div>




                                            <div style="margin-left: 15px;">
                                                <span>Enable >=</span>&nbsp;<input type="checkbox" name="is_displayIn_greaterEqual[<?=$value->section_id?>][<?=$qvalue->question_id?>]" class="form-control displayIngreaterEqual" value="1" <?=$qvalue->displayIngreaterEqual ? 'checked' : '';?> style="width: 20px;height: 20px;">
                                            </div>

                                             <div style="margin-left: 15px;">
                                                <span>Enable <=</span>&nbsp;<input type="checkbox" name="is_displayIn_lesserEqual[<?=$value->section_id?>][<?=$qvalue->question_id?>]" class="form-control displayInlesserEqual" value="1" <?=$qvalue->displayInlesserEqual ? 'checked' : '';?> style="width: 20px;height: 20px;">
                                            </div>

                                            <div class="ml-2">
                                                <span><strong>ID:</strong>&nbsp;<?=$qvalue->fvf_main_field_id;?></span>&nbsp;
                                            </div>
                                            
                                            <?php if($qvalue->answer_type == "Dropdown"){?>
                                            <a href="<?=site_url();?>admin/formviaform/option/question/add/<?=$qvalue->fvf_main_field_id;?>" class="btn btn-primary ml-4">Add Dropdown Question</a>
                                            <?php } ?>
                                        </div>
                                        <div class="form-group m-form__group row">
                                            <div class="radio-inline">
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="DateTime" <?= ($qvalue->answer_type == 'DateTime' || empty($qvalue->answer_type)) ? 'checked' : '';?> >
                                                    <span><img title="Calendar" src="<?= ($qvalue->answer_type == 'DateTime' || empty($qvalue->answer_type)) ? site_url().'assets/image_used/datetime_blue.png' : site_url().'assets/image_used/datetime_black.png'; ?>"  /></span>
                                                </label>
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Date" <?= ($qvalue->answer_type == 'Date') ? 'checked' : '';?> >
                                                    <span><img title="Calendar" src="<?= ($qvalue->answer_type == 'Date') ? site_url().'assets/image_used/date_blue.svg' : site_url().'assets/image_used/date_black.svg'; ?>"  /></span>
                                                </label>
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="no_answer_type" <?= ($qvalue->answer_type == 'no_answer_type') ? 'checked' : '';?> >
                                                    <span><img title="No Answer" src="<?= ($qvalue->answer_type == 'no_answer_type') ? site_url().'assets/image_used/NoAnswer_Blue.png' : site_url().'assets/image_used/NoAnswer.png'; ?>"  /></span>
                                                </label>
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Checkbox" <?= ($qvalue->answer_type == 'Checkbox') ? 'checked' : '';?> >
                                                    <span><img title="Checkbox" src="<?= ($qvalue->answer_type == 'Checkbox') ? site_url().'assets/image_used/check-box_blue.svg' : site_url().'assets/image_used/check-box_black.svg'; ?>" /></span>
                                                </label>
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Dropdown" <?= ($qvalue->answer_type == 'Dropdown') ? 'checked' : '';?> >
                                                    <span><img title="Dropdown" src="<?= ($qvalue->answer_type == 'Dropdown') ? site_url().'assets/image_used/drodown_blue.svg' : site_url().'assets/image_used/drodown_black.svg'; ?>" /></span>
                                                </label>    
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Number" <?= ($qvalue->answer_type == 'Number') ? 'checked' : '';?> >
                                                    <span><img title="Number" src="<?= ($qvalue->answer_type == 'Number') ? site_url().'assets/image_used/number_blue.svg' : site_url().'assets/image_used/number_black.svg'; ?>" /></span>
                                                </label>
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Textbox" <?= ($qvalue->answer_type == 'Textbox') ? 'checked' : '';?> >
                                                    <span><img title="Text" src="<?= ($qvalue->answer_type == 'Textbox') ? site_url().'assets/image_used/texr_blue.svg' : site_url().'assets/image_used/texr_black.svg'; ?>" /></span>
                                                </label>
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Scoring" <?= ($qvalue->answer_type == 'Scoring') ? 'checked' : '';?> >
                                                    <span><img title="Score" src="<?= ($qvalue->answer_type == 'Scoring') ? site_url().'assets/image_used/slider_blue.svg' : site_url().'assets/image_used/slider_black.svg'; ?>" /></span>
                                                </label>
                                                <!-- <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Image" <?= ($qvalue->answer_type == 'Image') ? 'checked' : '';?> >
                                                    <span><img src="<?= ($qvalue->answer_type == 'Image') ? site_url().'assets/image_used/image_white.png' : site_url().'assets/image_used/image_blue.png'; ?>" /></span>
                                                </label> -->
                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Radio" <?= ($qvalue->answer_type == 'Radio') ? 'checked' : '';?> >
                                                    <span><img title="Radio" src="<?= ($qvalue->answer_type == 'Radio') ? site_url().'assets/image_used/radiobutton_blue.svg' : site_url().'assets/image_used/radiobutton_black.svg'; ?>" /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Resource" <?= ($qvalue->answer_type == 'Resource') ? 'checked' : '';?> >
                                                    <span><img title="Resource" src="<?= ($qvalue->answer_type == 'Resource') ? site_url().'assets/image_used/resources_blue.svg' : site_url().'assets/image_used/resources_black.svg'; ?>" /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Material" <?= ($qvalue->answer_type == 'Material') ? 'checked' : '';?> >
                                                    <span><img title="Material" src="<?= ($qvalue->answer_type == 'Material') ? site_url().'assets/image_used/Material_Blue.png' : site_url().'assets/image_used/Material.png'; ?>" /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="User" <?= ($qvalue->answer_type == 'User') ? 'checked' : '';?> >
                                                    <span><img title="User" src="<?= ($qvalue->answer_type == 'User') ? site_url().'assets/image_used/Users_Blue.png' : site_url().'assets/image_used/Users.png'; ?>" /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Api" <?= ($qvalue->answer_type == 'Api') ? 'checked' : '';?> >
                                                    <span><img title="Api" src="<?= ($qvalue->answer_type == 'Api') ? site_url().'assets/image_used/api_blue.png' : site_url().'assets/image_used/api_black.png'; ?>" /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="QrBarCode" <?= ($qvalue->answer_type == 'QrBarCode') ? 'checked' : '';?> >
                                                    <span><img title="QR/Bar code" src="<?= ($qvalue->answer_type == 'QrBarCode') ? site_url().'assets/image_used/qrbarcode_blue.png' : site_url().'assets/image_used/qrbarcode.png'; ?>"  /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Attachment" <?= ($qvalue->answer_type == 'Attachment') ? 'checked' : '';?> >
                                                    <span><img title="Attachment" src="<?= ($qvalue->answer_type == 'Attachment') ? site_url().'assets/image_used/attachment_blue.png' : site_url().'assets/image_used/attachment.png'; ?>"  /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Location" <?= ($qvalue->answer_type == 'Location') ? 'checked' : '';?> >
                                                    <span><img title="Location" src="<?= ($qvalue->answer_type == 'Location') ? site_url().'assets/image_used/location_blue.png' : site_url().'assets/image_used/location.png'; ?>"  /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="ocr_scan" <?= ($qvalue->answer_type == 'ocr_scan') ? 'checked' : '';?> >
                                                    <span><img title="OCR Scan" src="<?= ($qvalue->answer_type == 'ocr_scan') ? site_url().'assets/image_used/ocr_blue.png' : site_url().'assets/image_used/ocr.png'; ?>"  /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Linked" <?= ($qvalue->answer_type == 'Linked') ? 'checked' : '';?> >
                                                    <span><img title="Linked" src="<?= ($qvalue->answer_type == 'Linked') ? site_url().'assets/image_used/linked_blue.png' : site_url().'assets/image_used/linked.png'; ?>" /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="SpecialBarcode" <?= ($qvalue->answer_type == 'SpecialBarcode') ? 'checked' : '';?> >
                                                    <span><img title="SpecialBarcode" src="<?= ($qvalue->answer_type == 'SpecialBarcode') ? site_url().'assets/image_used/special_barcode_blue.png' : site_url().'assets/image_used/special_barcode.png'; ?>" /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="rfid" <?= ($qvalue->answer_type == 'rfid') ? 'checked' : '';?> >
                                                    <span><img title="RFID" src="<?= ($qvalue->answer_type == 'rfid') ? site_url().'assets/image_used/rfid_blue.png' : site_url().'assets/image_used/rfid.png'; ?>"  /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="MultipleImage" <?= ($qvalue->answer_type == 'MultipleImage') ? 'checked' : '';?> >
                                                    <span><img title="MultipleImage" src="<?= ($qvalue->answer_type == 'MultipleImage') ? site_url().'assets/image_used/multiple_image_blue.png' : site_url().'assets/image_used/multiple_image.png'; ?>"  /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Bluetooth" <?= ($qvalue->answer_type == 'Bluetooth') ? 'checked' : '';?> >
                                                    <span><img title="Bluetooth" src="<?= ($qvalue->answer_type == 'Bluetooth') ? site_url().'assets/image_used/bluetooth_blue.png' : site_url().'assets/image_used/bluetooth.png'; ?>"  /></span>
                                                </label>

                                                <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$value->section_id?>][<?=$qvalue->question_id?>]" value="Email" <?= ($qvalue->answer_type == 'Email') ? 'checked' : '';?> >
                                                    <span><img title="Email" src="<?= ($qvalue->answer_type == 'Email') ? site_url().'assets/image_used/email_blue.png' : site_url().'assets/image_used/email.png'; ?>"  /></span>
                                                </label>

                                            </div>

                                        </div>
                                    </div><?php
                                } ?>
                            </div><?php
                        }
                    }else{?>
                        <div class="creationSection" id="section_1">
                            <span class="btn btn-secondary removeSection"><i class="la la-minus"></i></span>
                            <div class="form-group m-form__group row">
                                <input class="form-control m-input sectionName" type="text" value="<?= $section_data->fvf_section_name?>" id="example-email-input" name="section_id[1]" required="" placeholder="Section Name">
                                <div style="margin-left: 10px;">
                                    <span>Is Repeat</span>&nbsp;<input type="checkbox" name="is_repeat_section[1]" class="form-control IsRepeatClass" style="width: 20px;height: 20px;">
                                </div>
                                <div style="margin-left: 10px;">
                                    <span>Is Hide</span>&nbsp;<input type="checkbox" name="is_hide_section[1]" class="form-control IsHideClass" style="width: 20px;height: 20px;">
                                </div>
                                <span class="btn btn-secondary addQuestion"><i class="la la-plus"></i></span>
                            </div>
                            <div class="innerElements" id="innerElements_1_1">
                                <div class="hiddenTypes1">
                                    
                                    <div class="modal">

                                      <!-- Modal content -->
                                      <div class="modal-content">
                                        <span class="close">&times;</span>
                                        <hr/>
                                        
                                        <input type="hidden" name="element_id" class="element_id" value="">
                                        <div class="modalBodyContent">
                                          
                                        </div>
                                        
                                      </div>
                                    </div>

                                </div>

                                
                                <div class="questionInformationPopup">
                                    <div class="quesInfoModal">
                                        <div class="modal-content">
                                            <span class="close">&times;</span>
                                            <hr/>
                                            <div class="modalBodyContent">
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Information
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="" name="question_info[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Information 2
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="" name="question_info_2[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Information 3
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="" name="question_info_3[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Information 4
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="" name="question_info_4[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Information 5
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="" name="question_info_5[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Maximum Question Number
                                                    </label>
                                                    <input class="form-control m-input" type="number" value="" name="fvf_max_question_number[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Local Image Directory
                                                        <input type="checkbox" name="is_local_directory[1][1]" value="1" style="width: 18px;height: 18px;">
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="" name="local_directory_path[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Masking
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="" name="question_mask[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Tag Name
                                                    </label>
                                                    <select class="form-control" id="global_tag_id" name="global_tag_id[1][1]" style="width: 100%;">
                                                        <option value="">---Select Tag---</option>
                                                        <?php
                                                        foreach ($globaltag_list as $key => $value) {
                                                        ?>
                                                        <option value="<?=$value->global_tag_id;?>"><?=$value->global_tag_name;?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        NC Label
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="NC" name="question_nc[1][1]">
                                                </div> 


                                              <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Specification 1
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_first : '';?>" name="question_specification1[1][1]">
                                                </div>


                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Specification 2
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_second : '';?>" name="question_specification2[1][1]">
                                                </div>


                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Specification 3
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_third : '';?>" name="question_specification3[1][1]">
                                                </div>


                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Specification 4
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_fourth : '';?>" name="question_specification4[1][1]">
                                                </div>


                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Specification 5
                                                    </label>
                                                    <input class="form-control m-input" type="text" value="<?=isset($qvalue) ? $qvalue->fvf_main_question_specification_fifth : '';?>" name="question_specification5[1][1]">
                                                </div>



                                                <div class="form-group m-form__group row">
                                                    <label for="example-email-input" class="form-label">
                                                        Question Image
                                                    </label>
                                                    <input class="form-control m-input" type="file" value="" name="question_image[1][1]" onchange="readImageUpload(this);">
                                                    <img id="imagepreview" src="" alt="" />
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label>ESG Report Flags</label>
                                                    <select class="form-control flagDrp" name="esg_report_flag[1][1]" style="width: 100%;">
                                                        <option value="">Select Flag</option>
                                                        <?php foreach($flags as $flg => $flg_vl):?>
                                                            <option value="<?=$flg;?>"><?=$flg_vl;?></option>
                                                        <?php endforeach;?>
                                                    </select>
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <label>Answer Formula : <span>(Example : <strong>({questionid} + {question_id}) * 100</strong> )</span></label>
                                                    <input class="form-control m-input" type="text" value="" name="esg_answer_formula[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row" style="display: list-item;">
                                                    <input type="checkbox" name="is_critical_point_mapping[1][1]" value="1">&nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_info_display_view[1][1]" value="1">&nbsp; Display Info In Question&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_option_shuffle[1][1]" value="1">&nbsp; Is Option Shuffle&nbsp;&nbsp;&nbsp;
                                                    <span id="is_submit_onselect_1_1"><input type="checkbox" name="is_submit_onselect[1][1]" value="1">&nbsp; Is Submit Onselect&nbsp;&nbsp;&nbsp;</span>
                                                    <input type="checkbox" name="is_countermeasure_required[1][1]" value="1">&nbsp; Countermeasure Show&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_targetdate_required[1][1]" value="1">&nbsp; Targetdate Show&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="show_external_view_flag[1][1]" value="1" class="show_external_view_flag">&nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="image_attachment[1][1]" value="1" id="image_attachment">&nbsp; Enable Image Attachment &nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_camera_only[1][1]" value="1" id="is_camera_only">&nbsp; Allow Camera Only  &nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_autofill_answer[1][1]" value="1">&nbsp; Autofill Answer&nbsp;&nbsp;&nbsp;
                                                    <span class="mandatory_image" style="display: none;">
                                                        <input type="checkbox" name="image_attachment_mandatory[1][1]" value="1">&nbsp; Image Attachment Mandatory &nbsp;&nbsp;&nbsp;
                                                    </span>

                                                    <?php if($mainform_data->is_hira_checksheet):?>
                                                        <input type="checkbox" name="is_concern_question[1][1]" value="1" id="is_concern_question">&nbsp; Is Concern Question &nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_rpn_question[1][1]" value="1" id="is_rpn_question">&nbsp; Is RPN Question &nbsp;&nbsp;&nbsp;
                                                    <?php endif;?>

                                                </div>
                                                <div class="form-group m-form__group row externalViewOptions" style="display: none;">
                                                    <input type="checkbox" name="is_question_remark[1][1]" value="1">&nbsp; Remark&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_answer_remark_required[1][1]" value="1">&nbsp; Remark Mandatory&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_number_value[1][1]" value="1">&nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_question_nc[1][1]" value="1">&nbsp; NC &nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_nc_hold[1][1]" value="1">&nbsp; Is NC Hold &nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_na[1][1]" value="1">&nbsp; NA &nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_question_improvement[1][1]" value="1">&nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_question_rnc[1][1]" value="1">&nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_task_completion_image_required[1][1]" value="1">&nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                    <input type="checkbox" name="is_dynamic_completion_date[1][1]" value="1">&nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                                    
                                                </div>

                                                <!-- Energy report -->
                                                <hr>
                                                <div class="form-group m-form__group row">
                                                    <label>Energy Consumption Formula</label>
                                                    <div style="width:100%;">
                                                        <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                                        <ul>
                                                            <li>(A - B) * 20000</li> 
                                                            <li>(A) * 20000</li>
                                                            <li>(B) * 20000</li>
                                                            <li>Leave blank for today reading</li>
                                                        </ul>
                                                    </div>
                                                    <input class="form-control m-input" type="text" value="" name="is_energy_consumption_formula[1][1]">
                                                </div>
                                                <div class="form-group m-form__group row">
                                                    <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report[1][1]" value="1">&nbsp; Is Energy Difference&nbsp;&nbsp;&nbsp;
                                                </div>
                                                <!-- end -->

                                            </div>                
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group m-form__group row">
                                    <input class="form-control m-input questionName" type="text" value="" name="question_name[1][1]" required="" placeholder="Question Name">
                                    <span class="btn btn-secondary removeQuestion"><i class="la la-minus"></i></span>
                                    <span class="btn btn-secondary questionInfo"><i class="fa fa-info"></i></span>
                                    <div style="margin-left: 15px;">
                                        <span>Display In-QR</span>&nbsp;<input type="checkbox" name="is_displayIn_QR[1][1]" class="form-control displayInQR" value="1" style="width: 20px;height: 20px;">
                                    </div>
                                    <div style="margin-left: 15px;">
                                        <span>Enable >=</span>&nbsp;<input type="checkbox" name="is_displayIn_greaterEqual[1][1]" class="form-control displayIngreaterEqual" value="1" style="width: 20px;height: 20px;">
                                    </div>
                                    <div style="margin-left: 15px;">
                                        <span>Enable <=</span>&nbsp;<input type="checkbox" name="is_displayIn_lesserEqual[1][1]" class="form-control displayInlesserEqual" value="1" style="width: 20px;height: 20px;">
                                    </div>
                                    <div style="margin-left: 15px;">
                                        <span>Enable >=</span>&nbsp;<input type="checkbox" name="is_displayIn_greaterEqual[1][1]" class="form-control displayIngreaterEqual" value="1" style="width: 20px;height: 20px;">
                                    </div>
                                    <div style="margin-left: 15px;">
                                        <span>Enable <=</span>&nbsp;<input type="checkbox" name="is_displayIn_lesserEqual[1][1]" class="form-control displayInlesserEqual" value="1" style="width: 20px;height: 20px;">
                                    </div>

                                </div>
                                <div class="form-group m-form__group row">
                                    <div class="radio-inline">
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="DateTime" checked="" >
                                            <span><img title="Calendar" src="<?=site_url();?>assets/image_used/datetime_blue.png" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Date" >
                                            <span><img title="Calendar" src="<?=site_url();?>assets/image_used/date_black.svg" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="no_answer_type" >
                                            <span><img title="No Answer" src="<?=site_url();?>assets/image_used/NoAnswer.png" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Checkbox" >
                                            <span><img title="Checkbox" src="<?=site_url();?>assets/image_used/check-box_black.svg" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Dropdown" >
                                            <span><img title="Dropdown" src="<?=site_url();?>assets/image_used/drodown_black.svg" /></span>
                                        </label>    
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Number" >
                                            <span><img title="Number" src="<?=site_url();?>assets/image_used/number_black.svg" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Textbox" >
                                            <span><img title="Text" src="<?=site_url();?>assets/image_used/texr_black.svg" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Scoring" >
                                            <span><img title="Score" src="<?=site_url();?>assets/image_used/slider_black.svg" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Radio" >
                                            <span><img title="Radio" src="<?=site_url();?>assets/image_used/radiobutton_black.svg" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Resource" >
                                            <span><img title="Resource" src="<?= site_url().'assets/image_used/resources_black.svg'; ?>" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Material" >
                                            <span><img title="Material" src="<?= site_url().'assets/image_used/Material.png'; ?>" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="User" >
                                            <span><img title="User" src="<?= site_url().'assets/image_used/Users.png'; ?>" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Api" >
                                            <span><img title="Api" src="<?= site_url().'assets/image_used/api_black.png'; ?>" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="QrBarCode" >
                                            <span><img title="Qr/Bar Code" src="<?=site_url();?>assets/image_used/qrbarcode.png" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Attachment" >
                                            <span><img title="Attachment" src="<?=site_url();?>assets/image_used/attachment.png" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Location" >
                                            <span><img title="Location" src="<?=site_url();?>assets/image_used/location.png" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="ocr_scan" >
                                            <span><img title="OCR Scan" src="<?=site_url();?>assets/image_used/ocr.png" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Linked" >
                                            <span><img title="Linked" src="<?= site_url().'assets/image_used/linked.png'; ?>" /></span>
                                        </label>
                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="SpecialBarcode" >
                                            <span><img title="SpecialBarcode" src="<?= site_url().'assets/image_used/special_barcode.png'; ?>" /></span>
                                        </label>

                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="rfid" >
                                            <span><img title="RFID" src="<?=site_url();?>assets/image_used/rfid.png" /></span>
                                        </label>

                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="MultipleImage" >
                                            <span><img title="MultipleImage" src="<?=site_url();?>assets/image_used/multiple_image.png" /></span>
                                        </label>

                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Bluetooth" >
                                            <span><img title="Bluetooth" src="<?=site_url();?>assets/image_used/bluetooth.png" /></span>
                                        </label>

                                        <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Email" >
                                            <span><img title="Email" src="<?=site_url();?>assets/image_used/email.png" /></span>
                                        </label>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <?php
                    }?>
                    
                    <div id="QuestionOptions" style="display: none;">

                        <div id="RadioOption">
                            <!-- <input type="checkbox" name="is_radio_nc[]" class="is_radio_nc" value="0"> Radio NC -->
                            <div id="RadioCheckboxes" class="col-md-12">
                                <input type="checkbox" class="checkbox mb-3" name="radio_viewtype[]" value="1">&nbsp; View as button&nbsp;&nbsp;&nbsp;
                                <table class="table table-bordered" id="radioOptionTable">
                                    <thead>
                                        <tr>
                                            <th>Radio Name</th>
                                            <th>Radio Value</th>
                                            <th>Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" name="answer_option[]" value="" class="form-control">
                                            </td>
                                            <td>
                                                <input type="text" name="ans_option_value[]" value="" class="form-control ml-2">
                                            </td>
                                            <td style="width: 250px">
                                                <input class="form-control m-input" type="file" accept="image/*"  name="ans_option_image[]">
                                                 <i style="float: right;cursor: pointer; padding-top:10px; display:none;" class="fa fa-close ml-3" name="removeimg[]" data-rel="radioOptionTable"></i>
                                                <img style="padding-top:8px;" name="imagepreview[]" value="" class="imagepreview"  alt="" />
                                            </td>
                                            <td>
                                                <div style="margin-left: 10px;float: left;">
                                                    <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[]" class="form-control IsNotOkFlag" style="width: 20px;height: 20px;">
                                                </div>
                                                <div style="margin-left: 10px;float: left;">
                                                    <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[]" class="form-control dataFlag" style="width: 20px;height: 20px;">         
                                                </div>
                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="radioOptionTable"></i>
                                                <div style="margin-left: 10px;float: left;">
                                                    <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[]" class="form-control enableColorCodeFlag" style="width: 20px;height: 20px;">
                                                </div>
                                                <div style="padding-top: 10px;margin-left: 10px;float: left;">
                                                    <span>Select Color  </span>&nbsp; <br>
                                                    <input type="color" id="favcolor" name="is_color_flag[]" value="#FFFFFF"><br><br>
                                                </div> 
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-12 ml-3 mt-3">
                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="radioOptionTable" >Add New Value</strong>
                                </div>
                            </div>
                            <?php /*?>
                            <div id="RadioCheckboxesNC" class="col-md-12" style="display: none;">
                                <div id="RadioCheckboxes1" class="col-md-12">
                                    <input type="checkbox" class="ml-2" name="is_description" value="1" <?=(isset($edit_data) && $edit_data->is_description == 1) ? "checked": ''; ?>> Description mandatory
                                    <input type="checkbox" class="ml-2" name="is_scoring_value" id="IsRadioScoring" value="1" <?=(isset($edit_data) && $edit_data->is_scoring_value == 1) ? "checked": ''; ?>> Scoring mandatory
                                    <input type="checkbox" class="ml-2" name="is_nc_form[]" value="1" <?=!isset($edit_data) ? 'checked' : '';?> <?=(isset($edit_data) && $edit_data->is_nc_form == 1) ? "checked": ''; ?>> Immediate allocation for NC
                                    <br>
                                </div>
                                <div id="RadioDiv" class="row col-md-12 ml-2 mt-3">
                                    <?php
                                        if(isset($question_id)){
                                            $answer_options = $this->Sitefunction->getQuestionOptionValues($question_id,"Radio");
                                            foreach ($answer_options as $key => $value) {
                                    ?>
                                        <input type="hidden" name="ans_option_id[]" value="<?=$value->ans_option_id;?>">

                                        <div class="col-md-4">
                                            <input class="form-control m-input" type="text" placeholder="Enter Value" name="answer_option_radio[<?=$value->ans_option_id;?>-<?=$key;?>]" value="<?=$value->ans_option_name;?>" required>
                                            <?php if($value->ans_option_note == "NotOk"){ ?>
                                                <b class="info_msg_radio">*This value should be consider as a not ok value.</b>
                                            <?php } ?>
                                            <br>
                                            <input class="form-control m-input" type="number" placeholder="Enter Option Value" name="ans_option_value[<?=$value->ans_option_id;?>]" value="<?=$value->ans_option_value;?>" required>
                                        </div>
                                    <?php
                                            }
                                        }else{
                                            $array_radio_options = array("Ok","NotOk","N/A");
                                            foreach ($array_radio_options as $key => $value) {
                                    ?>
                                        <div class="col-md-4">
                                            <input class="form-control m-input" type="text" placeholder="Enter Value" name="answer_option_radio[]" value="<?=$value;?>" required>
                                            <?php if($value == "NotOk"){ ?>
                                                <b class="info_msg_radio">*This value should be consider as a not ok value.</b>
                                            <?php } ?>
                                            <br>
                                            <input class="form-control m-input" type="number" placeholder="Enter Option Value" name="ans_option_value[]" value="" required> 
                                        </div>
                                    <?php
                                            }
                                        }
                                    ?>
                                    <!-- <div class="col-md-12 ml-3 mt-3">
                                        <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button>
                                    </div> -->
                                </div>

                                <div id="RadioScoringDiv" class="row col-md-12 ml-2 mt-3" style="display: none;">
                                    <div class="col-md-4">
                                        <label class="form-label">Min Score<span id="alert">*</span></label>
                                        <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range_radio[]" value="" required="">
                                    </div>
                                    <div class="col-md-4"> 
                                        <label class="form-label">Max Score<span id="alert">*</span></label>
                                        <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range_radio[]" value="" required="">
                                    </div>
                                </div>
                            </div>
                            <?php */?>
                        </div>

                        <div id="DropdownOption">
                            <div id="DropdownDiv" class="col-md-12 ml-2">
                                <table class="table table-bordered" id="dropdownOptionTable">
                                    <thead>
                                        <tr>
                                            <th>Dropdown value</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                        <tr>
                                            <td>
                                                <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                            </td>
                                            <td>
                                                <div style="margin-left: 10px;float: left;">
                                                    <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[]" class="form-control dataFlag" style="width: 20px;height: 20px;">
                                                </div>
                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" ></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-12 ml-3 mt-3">
                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="dropdownOptionTable" >Add New Value</strong>
                                </div>
                            </div>
                        </div>

                        <div id="CheckboxOption">
                            <div id="CheckboxDiv" class="col-md-12 ml-2">
                                <table class="table table-bordered" id="checkboxOptionTable">
                                    <thead>
                                        <tr>
                                            <th>Checkbox value</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                            </td>
                                            <td>
                                                <div style="margin-left: 10px;float: left;">
                                                    <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[]" class="form-control dataFlag" style="width: 20px;height: 20px;">
                                                </div>
                                                <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" ></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-12 ml-3 mt-3">
                                    <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                                </div>
                            </div>
                        </div>

                        <div id="ScoringOption">
                            <div id="ScoringDiv" class="row col-md-12 ml-2">
                                <div class="col-md-4">
                                    <label class="form-label">Min Score<span id="alert">*</span></label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range[]" value="">
                                </div>
                                <div class="col-md-4"> 
                                    <label class="form-label">Max Score<span id="alert">*</span></label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range[]" value="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Step Range<span id="alert">*</span></label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_step_range[]" value="">
                                </div>
                            </div>
                        </div>

                        <div id="NumberOption">
                            <div id="NumberDiv" class="row col-md-12 ml-2">
                                <div class="col-md-4">
                                    <label class="form-label">Min Number</label>
                                    <input class="form-control m-input" type="number" placeholder="Enter Min Number" name="number_min_range[]" value=""  step="0.001">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Max Number</label>
                                    <input class="form-control m-input" type="number" placeholder="Enter Max Number" name="number_max_range[]"  value="" step="0.001">
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group m-form__group row ml-3">
                                        <span>
                                            <input type="checkbox" name="is_remark_outrange[]" value="1"> Is Remark Mandatory of Outrange
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="resourceOption">
                            <div class="form-group m-form__group row ml-3">
                                <label class="form-label">Resources</label>
                                <select class="form-control m-select2" id="question_resources" name="question_resources[]" multiple="" style="width: 100%;">
                                    <option value="">---Select Resource---</option>
                                    <?php foreach ($resource_list as $key => $value) {
                                        if(isset($edit_data) && $edit_data->question_resources && in_array($value->location_id, explode(',', $edit_data->question_resources))) {
                                            $selected = "selected";
                                        }else{
                                            $selected = "";
                                        }
                                    ?>
                                    <option value="<?=$value->location_id;?>" <?=$selected;?>><?=$value->location_name;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div id="materialOption">
                            <div class="form-group m-form__group row ml-3">
                                <input type="checkbox" name="is_value[]" value="1" style="height:20px;width: 20px;">&nbsp; Is value&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_fetchqty_btn[]" value="1" style="height:20px;width: 20px;" checked>&nbsp; Is Fetch Qty Btn&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_value_approval[]" value="1" style="height:20px;width: 20px;">&nbsp; Is value approval&nbsp;&nbsp;&nbsp;
                                <div class="ml-2">
                                    <input type="radio" name="is_value_operation[]" value="2" style="width:18px;height: 18px;vertical-align: top;"> Plus
                                </div>
                                <div class="ml-2">
                                    <input type="radio" name="is_value_operation[]" value="1" checked style="width:18px;height: 18px;vertical-align: top;"> Minus
                                </div>
                            </div>
                            <div class="form-group m-form__group row ml-3">
                                <label class="form-label">Material</label>
                                <select class="form-control m-select2" id="question_material" name="question_material[]" multiple="" style="width: 100%;">
                                    <option value="">---Select Material---</option>
                                    <?php foreach ($material_list as $mkey => $mvalue) {
                                        if(isset($edit_data) && $edit_data->question_material && in_array($mvalue->materialsubsku_id, explode(',', $edit_data->question_material))) {
                                            $selected = "selected";
                                        }else{
                                            $selected = "";
                                        }
                                    ?>
                                    <option value="<?=$mvalue->materialsubsku_id;?>" <?=$selected;?>><?=$mvalue->material_sub_sku;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div id="qrCodeOption" class="qrCodeOptionClass">
                            <div class="form-group m-form__group row ml-3">
                                <input type="checkbox" name="is_qrcode_answer[]" value="1" style="height:20px;width: 20px;">&nbsp; Is Qrcode Answer&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_qrcode_showalert[]" value="1" style="height:20px;width: 20px;">&nbsp; Is Qrcode Answer&nbsp;&nbsp;&nbsp;
                            </div>
                            <!-- #vipin@10Apr2023 -->
                            <div class="form-group m-form__group row ml-3">
                                <label class="form-label">Checksheet</label>
                                <select class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id" name="qr_linked_checksheet_id[]" style="width: 100%;" onchange="return linkedChecksheetChanged(this)">
                                    <option value="">---Select Module---</option>
                                    <?php foreach ($qr_checklist as $ukey => $mvalue) {
                                        if($qvalue->linked_module_id == $mvalue->fvf_main_form_id) {
                                            $selected = "selected";
                                        }else{
                                            $selected = "";
                                        }
                                    ?>
                                    <option value="<?=$mvalue->fvf_main_form_id;?>" <?=$selected;?>><?=$mvalue->fvf_main_form_name;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group m-form__group row ml-3">
                                <label class="form-label">Questions</label>
                                <select class="form-control m-select2 qr_linked_questions" name="qr_linked_question_id[]" style="width: 100%;">
                                </select>
                            </div>
                            <!-- End --> 
                        </div>
                        <div id="userOption">
                            <div class="form-group m-form__group row ml-3">
                                <label class="form-label">User</label>
                                <select class="form-control m-select2" id="question_user" name="question_user[]" multiple="" style="width: 100%;">
                                    <option value="">---Select User---</option>
                                    <?php foreach ($company_user_list as $ukey => $uvalue) {
                                        if(isset($edit_data) && $edit_data->question_user && in_array($uvalue->user_id, explode(',', $edit_data->question_user))) {
                                            $selected = "selected";
                                        }else{
                                            $selected = "";
                                        }
                                    ?>
                                    <option value="<?=$uvalue->user_id;?>" <?=$selected;?>><?=$uvalue->name;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div id="apiOption">
                            <div class="row col-md-12">
                                <div class="col-md-12">
                                    <label class="form-label">Api URL<span id="alert">*</span></label>
                                    <input class="form-control m-input" type="text" placeholder="" name="api_url[]" value="" required="">
                                    <button type="button" class="btn btn-success mt-2 mb-3" onclick="return fetchApiData(this)">Fetch Data</button>
                                </div>
                                <div class="col-md-12">
                                    <input type="radio" name="api_view_type[]" value="1" style="width: 16px;height: 16px;">&nbsp;Dropdown&nbsp;&nbsp;
                                    <input type="radio" name="api_view_type[]" value="2" style="width: 16px;height: 16px;">&nbsp;Qrcode&nbsp;&nbsp;
                                    <input type="radio" name="api_view_type[]" value="3" style="width: 16px;height: 16px;">&nbsp;Barcode&nbsp;&nbsp;
                                    <input type="radio" name="api_view_type[]" value="4" style="width: 16px;height: 16px;">&nbsp;Textbox&nbsp;&nbsp;
                                </div>
                                <div class="col-md-12 mt-2"> 
                                    <label class="form-label">Parameter<span id="alert">*</span></label>
                                    <select class="form-control m-select2" name="api_param_name[]" id="api_param_name" style="width: 100%;">
                                    </select>
                                </div>
                                <div class="col-md-12 mt-2"> 
                                    <label class="form-label">Parameters</label>
                                    <select class="form-control m-select2" name="api_parameters[]" id="api_parameters" style="width: 100%;" multiple="">
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id="linkedOption" class="linkedOptionClass">
                            <div class="row col-md-12">
                                <div class="col-md-4">
                                    <label class="form-label">Modules</label>
                                    <select class="form-control m-select2 linked_modules" name="linked_module_id[]" style="width: 100%;" onchange="return linkedModulesChanged(this)">
                                        <option value="">---Select Module---</option>
                                        <?php foreach ($fvf_modules as $ukey => $mvalue) { ?>
                                        <option value="<?=$mvalue->module_id;?>"><?=$mvalue->module_name;?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4"> 
                                    <label class="form-label">Checksheets</label>
                                    <select class="form-control m-select2 linked_checksheets" name="linked_checksheet_id[]" style="width: 100%;">
                                        <option value="">--Select Checksheet</option>
                                        <?php foreach ($fvf_forms as $ukey => $mvalue) { ?>
                                        <option value="<?=$mvalue->module_id;?>" selected><?=$mvalue->module_name;?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Questions</label>
                                    <select class="form-control m-select2 linked_questions" name="linked_question_id[]" style="width: 100%;" multiple>
                                    </select>
                                </div>
                                <div class="col-md-4 mt-2">
                                    <label class="form-label">Range</label>
                                    <select class="form-control m-select2 linked_ranges" name="linked_range_type[]" style="width: 100%;">
                                        <option value="all">All</option>
                                        <option value="today">Today's</option>
                                        <option value="week">Week</option>
                                        <option value="month">Month</option>
                                        <option value="latest">Latest</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id="specialBarcodeOption" class="specialBarcodeOptionClass">
                            <div class="row col-md-12">
                                <div class="col-md-4">
                                    <label class="form-label">Modules</label>
                                    <select class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id[]" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                                        <option value="">---Select Module---</option>
                                        <?php foreach ($fvf_modules as $ukey => $mvalue) { ?>
                                        <option value="<?=$mvalue->module_id;?>"><?=$mvalue->module_name;?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4"> 
                                    <label class="form-label">Checksheets</label>
                                    <select class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id[]" style="width: 100%;">
                                        <option value="">--Select Checksheet</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Questions</label>
                                    <select class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[]" style="width: 100%;">
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Parameters</label>
                                    <select class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[]" multiple style="width: 100%;">
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                        
                    </div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end question -->

</div>

<!-- SEction Cloning -->
<div id="cloneSection" style="display: none;">
    <div class="creationSection" id="">
        <span class="btn btn-secondary removeSection"><i class="la la-minus"></i></span>
        <div class="form-group m-form__group row">
            <input class="form-control m-input sectionName" type="text" value="" id="example-email-input" name="section_id[1]" required="" placeholder="Section Name">
            <div style="margin-left: 10px;">
                <span>Is Repeat</span>&nbsp;<input type="checkbox" name="is_repeat_section[1]" class="form-control IsRepeatClass" style="width: 20px;height: 20px;">
            </div>
            <div style="margin-left: 10px;">
                <span>Is Hide</span>&nbsp;<input type="checkbox" name="is_hide_section[1]" class="form-control IsHideClass" style="width: 20px;height: 20px;">
            </div>

            <span class="btn btn-secondary addQuestion"><i class="la la-plus"></i></span>
        </div>
        <div class="innerElements" id="innerElements_1_1">
            <div class="hiddenTypes1">
                
                <div class="modal">

                  <!-- Modal content -->
                  <div class="modal-content">
                    <span class="close">&times;</span>
                    <hr/>
                    
                    <input type="hidden" name="element_id" class="element_id" value="">
                    <div class="modalBodyContent">
                      
                    </div>
                    
                  </div>
                </div>

            </div>
            <div class="questionInformationPopup">
                <div class="quesInfoModal">
                    <div class="modal-content">
                        <span class="close">&times;</span>
                        <hr/>
                        <div class="modalBodyContent">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Information
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_info">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Information 2
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_info_2">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Information 3
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_info_3">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Information 4
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_info_4">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Information 5
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_info_5">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Maximum Question Number
                                </label>
                                <input class="form-control m-input" type="number" value="" name="fvf_max_question_number">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Local Image Directory
                                    <input type="checkbox" name="is_local_directory" value="1" style="width: 18px;height: 18px;">
                                </label>
                                <input class="form-control m-input" type="text" value="" name="local_directory_path">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Masking
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_mask">
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Tag Name
                                </label>
                                <select class="form-control" id="global_tag_id" name="global_tag_id" style="width: 100%;">
                                    <option value="">---Select Tag---</option>
                                    <?php
                                    foreach ($globaltag_list as $key => $value) {
                                    ?>
                                    <option value="<?=$value->global_tag_id;?>"><?=$value->global_tag_name;?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    NC Label
                                </label>
                                <input class="form-control m-input" type="text" value="NC" name="question_nc">
                            </div>  

                           
                           <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Specification 1
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_specification1">
                            </div>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Specification 2
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_specification2">
                            </div>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Specification 3
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_specification3">
                            </div>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Specification 4
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_specification4">
                            </div>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Specification 5
                                </label>
                                <input class="form-control m-input" type="text" value="" name="question_specification5">
                            </div>
                            

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Image
                                </label><span style="margin-left: 79%; display: none;" id="removeImageIcon"><a href="#" id="imageRemove">Remove Image</a></span> 
                                <input class="form-control m-input" type="file" value="" name="question_image" onchange="readImageUpload1(this);">
                                <img id="imagepreview" src="" alt="" />
                            </div>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question Video
                                </label><span style="margin-left: 79%; display: none;" id="removeVideoIcon"><a href="#" id="videoRemove">Remove Video</a></span> 

                                <input class="form-control m-input" accept="video/mp4,video/x-m4v,video/*" type="file" value="" name="question_video" onchange="readVideoUpload(this);">
                                <video style="display: none;" id="videopreview" controls height="300" width="400" ></video>
                            </div>

                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Question PDF
                                </label><span style="margin-left: 79%; display: none;" id="removePDFIcon"><a href="#" id="pdfRemove">Remove PDF</a></span> 

                                <input class="form-control m-input" accept="application/pdf" type="file" value="" name="question_pdf" onchange="readPDFUpload(this);">
                                <embed style="display: none;" type="application/pdf" height="700px" width="500" id="pdfpreview">
                            </div>
                             
                             
                            <div class="form-group m-form__group row">
                                <label>ESG Report Flags</label>
                                <select class="form-control flagDrp" name="esg_report_flag" style="width: 100%;">
                                    <option value="">Select Flag</option>
                                    <?php foreach($flags as $flg => $flg_vl):?>
                                        <option value="<?=$flg;?>"><?=$flg_vl;?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                            <div class="form-group m-form__group row">
                                <label>Answer Formula : <span>(Example : <strong>({questionid} + {question_id}) * 100</strong> )</span></label>
                                <input class="form-control m-input" type="text" value="" name="esg_answer_formula">
                            </div>

                            <br>
                                 <div class="form-group m-form__group row">
                                     <label>Select Nc Types : </label>
                                 </div>
                                  <div class="form-group m-form__group row">
                                         <input type="checkbox" name="fvf_main_nc_label_first[1][1]" value="1">&nbsp; <?php echo $mainform_data->fvf_main_nc_label_first ? $mainform_data->fvf_main_nc_label_first : 'Nc Label Type 1'; ?>&nbsp;&nbsp;&nbsp;
                                         <input type="checkbox" name="fvf_main_nc_label_second[1][1]" value="1">&nbsp; <?php echo $mainform_data->fvf_main_nc_label_second ? $mainform_data->fvf_main_nc_label_second : 'Nc Label Type 2'; ?>&nbsp;&nbsp;&nbsp;
                                         <input type="checkbox" name="fvf_main_nc_label_third[1][1]" value="1">&nbsp; <?php echo $mainform_data->fvf_main_nc_label_third ? $mainform_data->fvf_main_nc_label_third : 'Nc Label Type 3'; ?>&nbsp;&nbsp;&nbsp;
                                         <input type="checkbox" name="fvf_main_nc_label_fourth[1][1]" value="1">&nbsp; <?php echo $mainform_data->fvf_main_nc_label_fourth ? $mainform_data->fvf_main_nc_label_fourth : 'Nc Label Type 4'; ?>&nbsp;&nbsp;&nbsp;
                                 </div>
                             <br>
                            <div class="form-group m-form__group row">
                                <input type="checkbox" name="is_hide_question" value="1">&nbsp; Is hide question (Dynamic calculation)&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_critical_point_mapping" value="1">&nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_info_display_view" value="1">&nbsp; Display Info in Question&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_option_shuffle" value="1">&nbsp; Is Option Shuffle&nbsp;&nbsp;&nbsp;
                                <span id="is_submit_onselect"><input type="checkbox" name="is_submit_onselect" value="1">&nbsp; Is Submit Onselect&nbsp;&nbsp;&nbsp;</span>
                                <input type="checkbox" name="is_countermeasure_required" value="1">&nbsp; Countermeasure Show&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_targetdate_required" value="1" checked>&nbsp; Targetdate Show&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="show_external_view_flag" value="1" class="show_external_view_flag">&nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="image_attachment" value="1" id="image_attachment">&nbsp; Enable Image Attachment &nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_camera_only" value="1" id="is_camera_only">&nbsp; Allow Camera Only &nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_autofill_answer" value="1">&nbsp; Autofill Answer&nbsp;&nbsp;&nbsp;
                                <span class="mandatory_image" style="display: none;">
                                    <input type="checkbox" name="image_attachment_mandatory" value="1">&nbsp; Image Attachment Mandatory &nbsp;&nbsp;&nbsp;
                                </span>

                                <?php if($mainform_data->is_hira_checksheet):?>
                                    <input type="checkbox" name="is_concern_question" value="1" id="is_concern_question">&nbsp; Is Concern Question &nbsp;&nbsp;&nbsp;
                                    <input type="checkbox" name="is_rpn_question" value="1" id="is_rpn_question">&nbsp; Is RPN Question &nbsp;&nbsp;&nbsp;
                                <?php endif;?>
                                
                            </div>
                            <div class="form-group m-form__group row externalViewOptions" style="display: none;">
                                <input type="checkbox" name="is_question_remark" value="1">&nbsp; Remark&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_answer_remark_required" value="1">&nbsp; Remark Mandatory&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_number_value" value="1">&nbsp; Number Value&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_question_nc" value="1">&nbsp; NC &nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_nc_hold" value="1">&nbsp; Is NC Hold &nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_na" value="1">&nbsp; NA &nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_question_improvement" value="1">&nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_question_rnc" value="1">&nbsp; RNC&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_task_completion_image_required" value="1">&nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                <input type="checkbox" name="is_dynamic_completion_date" value="1">&nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                 
                            </div>

                            <!-- Energy report -->
                            <hr>
                            <div class="form-group m-form__group row">
                                <label>Energy Consumption Formula</label>
                                <div style="width:100%;">
                                    <span>Notes) : Possible Formula : A as Today reading B as Yesterday reading</span>
                                    <ul>
                                        <li>(A - B) * 20000</li> 
                                        <li>(A) * 20000</li>
                                        <li>(B) * 20000</li>
                                        <li>Leave blank for today reading</li>
                                    </ul>
                                </div>
                                <input class="form-control m-input" type="text" value="" name="is_energy_consumption_formula">
                            </div>
                            <div class="form-group m-form__group row">
                                <input type="checkbox" class="checkbox_sizecls" name="is_energy_difference_report" value="1">&nbsp; Is Energy Difference&nbsp;&nbsp;&nbsp;
                            </div>
                            <!-- end -->

                        </div>                
                    </div>
                </div>
            </div>
            <div class="form-group m-form__group row">
                <input class="form-control m-input questionName" type="text" value="" name="question_name[1][1]" required="" placeholder="Question Name">
                <span class="btn btn-secondary removeQuestion"><i class="la la-minus"></i></span>
                <span class="btn btn-secondary questionInfo"><i class="fa fa-info"></i></span>
                <div style="margin-left: 15px;">
                    <span>Display In-QR</span>&nbsp;<input type="checkbox" name="is_displayIn_QR[1][1]" class="form-control displayInQR" value="1" style="width: 20px;height: 20px;">

                </div>
                <div style="margin-left: 15px;">
                <span>Enable >=</span>&nbsp;<input type="checkbox" name="is_displayIn_greaterEqual[1][1]" class="form-control displayIngreaterEqual" value="1" style="width: 20px;height: 20px;">
            </div>
            <div style="margin-left: 15px;">
                <span>Enable <=</span>&nbsp;<input type="checkbox" name="is_displayIn_lesserEqual[1][1]" class="form-control displayInlesserEqual" value="1" style="width: 20px;height: 20px;">
            </div>
            </div>
            <div class="form-group m-form__group row">
                <div class="radio-inline">
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="DateTime" checked="" >
                        <span><img title="Calendar" src="<?=site_url();?>assets/image_used/datetime_blue.png" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Date" >
                        <span><img title="Calendar" src="<?=site_url();?>assets/image_used/date_black.svg" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="no_answer_type" >
                        <span><img title="No Answer" src="<?=site_url();?>assets/image_used/NoAnswer.png" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Checkbox" >
                        <span><img title="Checkbox" src="<?=site_url();?>assets/image_used/check-box_black.svg" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Dropdown" >
                        <span><img title="Dropdown" src="<?=site_url();?>assets/image_used/drodown_black.svg" /></span>
                    </label>    
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Number" >
                        <span><img title="Number" src="<?=site_url();?>assets/image_used/number_black.svg" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Textbox" >
                        <span><img title="Textbox" src="<?=site_url();?>assets/image_used/texr_black.svg" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Scoring" >
                        <span><img title="Score" src="<?=site_url();?>assets/image_used/slider_black.svg" /></span>
                    </label>
                    <!-- <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Image" >
                        <span><img src="<?=site_url();?>assets/image_used/image_blue.png" /></span>
                    </label> -->
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Radio" >
                        <span><img title="Radio" src="<?=site_url();?>assets/image_used/radiobutton_black.svg" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Resource" >
                        <span><img title="Resource" src="<?= site_url().'assets/image_used/resources_black.svg'; ?>" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Material" >
                        <span><img title="Material" src="<?= site_url().'assets/image_used/Material.png'; ?>" /></span>
                    </label> 
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="User" >
                        <span><img title="User" src="<?= site_url().'assets/image_used/Users.png'; ?>" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Api" >
                        <span><img title="User" src="<?= site_url().'assets/image_used/api_black.png'; ?>" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="QrBarCode" >
                        <span><img title="Qr/Bar Code" src="<?=site_url();?>assets/image_used/qrbarcode.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Attachment" >
                        <span><img title="Attachment" src="<?=site_url();?>assets/image_used/attachment.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Location" >
                        <span><img title="Location" src="<?=site_url();?>assets/image_used/location.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="ocr_scan" >
                        <span><img title="OCR Scan" src="<?=site_url();?>assets/image_used/ocr.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Linked" >
                        <span><img title="Linked" src="<?= site_url().'assets/image_used/linked.png'; ?>" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="SpecialBarcode" >
                        <span><img title="SpecialBarcode" src="<?= site_url().'assets/image_used/special_barcode.png'; ?>" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="rfid" >
                        <span><img title="RFID" src="<?=site_url();?>assets/image_used/rfid.png" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="MultipleImage" >
                        <span><img title="MultipleImage" src="<?=site_url();?>assets/image_used/multiple_image.png" /></span>
                    </label>

                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Bluetooth" >
                        <span><img title="Bluetooth" src="<?=site_url();?>assets/image_used/bluetooth.png" /></span>
                    </label>
                    <label class="radio">
                        <input type="radio" name="answer_type[1][1]" value="Email" >
                        <span><img title="Email" src="<?=site_url();?>assets/image_used/email.png" /></span>
                    </label>

                </div>
  
            </div>
        </div>
    </div>
</div>

<div id="previewModal" class="modalPreview">
    <!-- Modal content -->
    <div class="modal-content-preview">
        <span class="close">&times;</span>
        <hr/>
        <div class="modalPreviewBodyContent">
        </div>
        <div class="modalAction">
            <div class="m-form__actions">
                <div class="row">
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript" src="<?=site_url();?>assets/externaljscss/jquery/jquery.serializejson.min.js"> </script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!-- New Design Script -->
<script type="text/javascript">
    $(document).on('click', 'input[type="radio"]', function(){
        var inputType = $(this).val();
        //$(this).parents('.innerElements').find('.modalBodyContent > div > div').addClass(inputType);
        var eleID = $(this).parents('.innerElements').attr('id'); 
        var id_split = eleID.split('_');
        var is_submit_select = 'is_submit_onselect_'+id_split[1]+'_'+id_split[2];
        $(this).parents('.innerElements').find('.questionInformationPopup .quesInfoModal').find('#'+is_submit_select).hide();
        if ($(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent > div').hasClass(inputType)) {
            //alert('has');
            $(this).parents('.innerElements').find('.hiddenTypes1 .modal').show();

            if(inputType == 'Resource'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#question_resources').select2({placeholder:'Select Resource'});    
            }

            if(inputType == 'Material'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#question_material').select2({placeholder:'Select Material'});    
            }
            if(inputType == 'QrBarCode'){
                // $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#question_material').select2({placeholder:'Select Material'});
                //#vipin@10Apr2023  
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.qr_linked_checksheets').select2({placeholder:'Select Checksheet'});  
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.qr_linked_questions').select2({placeholder:'Select Question'}); 
                //end
            }

            if(inputType == 'User'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#question_user').select2({placeholder:'Select User'});    
            }

            if(inputType == 'Api'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#api_param_name').select2({placeholder:'Select Parameter'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#api_parameters').select2({placeholder:'Select Parameters'});
            }

            if(inputType == 'Linked'){
                //Linked-change
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_modules').select2({placeholder:'Select Module'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_checksheets').select2({placeholder:'Select Checksheet'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_questions').select2({placeholder:'Select Question'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_ranges').select2({placeholder:'Select Range'});    
            }

            if(inputType == 'SpecialBarcode'){
                //special_barcode-change
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_modules').select2({placeholder:'Select Module'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_checksheets').select2({placeholder:'Select Checksheet'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_questions').select2({placeholder:'Select Question'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_parameters').select2({placeholder:'Select Parameter'});    
            }
        }
        else{

            var img_url = '<?=site_url();?>assets/image_used/';

            $(this).parents('.innerElements').find('.element_id').val(eleID);

            $(this).parents('.innerElements').find('input[value=Radio]').parent().find('img').attr('src', img_url+'radiobutton_black.svg');
            $(this).parents('.innerElements').find('input[value=Dropdown]').parent().find('img').attr('src', img_url+'drodown_black.svg');
            $(this).parents('.innerElements').find('input[value=Number]').parent().find('img').attr('src', img_url+'number_black.svg');
            $(this).parents('.innerElements').find('input[value=Textbox]').parent().find('img').attr('src', img_url+'texr_black.svg');
            $(this).parents('.innerElements').find('input[value=Scoring]').parent().find('img').attr('src', img_url+'slider_black.svg');
            //$(this).parents('.innerElements').find('input[value=Image]').parent().find('img').attr('src', img_url+'image_blue.png');
            $(this).parents('.innerElements').find('input[value=DateTime]').parent().find('img').attr('src', img_url+'datetime_black.png');
            $(this).parents('.innerElements').find('input[value=Date]').parent().find('img').attr('src', img_url+'date_black.svg');
            $(this).parents('.innerElements').find('input[value=no_answer_type]').parent().find('img').attr('src', img_url+'NoAnswer.png');
            $(this).parents('.innerElements').find('input[value=Checkbox]').parent().find('img').attr('src', img_url+'check-box_black.svg');
            $(this).parents('.innerElements').find('input[value=Resource]').parent().find('img').attr('src', img_url+'resources_black.svg');
            $(this).parents('.innerElements').find('input[value=Material]').parent().find('img').attr('src', img_url+'Material.png');
            $(this).parents('.innerElements').find('input[value=User]').parent().find('img').attr('src', img_url+'Users.png');
            $(this).parents('.innerElements').find('input[value=Api]').parent().find('img').attr('src', img_url+'api_black.png');
            $(this).parents('.innerElements').find('input[value=QrBarCode]').parent().find('img').attr('src', img_url+'qrbarcode.png');
            $(this).parents('.innerElements').find('input[value=Attachment]').parent().find('img').attr('src', img_url+ 'attachment.png');
            $(this).parents('.innerElements').find('input[value=Location]').parent().find('img').attr('src', img_url+'location.png');
            $(this).parents('.innerElements').find('input[value=ocr_scan]').parent().find('img').attr('src', img_url+'ocr.png');
            $(this).parents('.innerElements').find('input[value=Linked]').parent().find('img').attr('src', img_url+'linked.png');
            $(this).parents('.innerElements').find('input[value=SpecialBarcode]').parent().find('img').attr('src', img_url+'special_barcode.png');
            $(this).parents('.innerElements').find('input[value=rfid]').parent().find('img').attr('src', img_url+'rfid.png');
            $(this).parents('.innerElements').find('input[value=MultipleImage]').parent().find('img').attr('src', img_url+'multiple_image.png');
            $(this).parents('.innerElements').find('input[value=Bluetooth]').parent().find('img').attr('src', img_url+'bluetooth.png');
            $(this).parents('.innerElements').find('input[value=Email]').parent().find('img').attr('src', img_url+'email.png');

            if(inputType == 'Radio'){
                $(this).parent('.radio').find('img').attr('src', img_url+'radiobutton_blue.svg');
                $(this).parents('.innerElements').find('.questionInformationPopup .quesInfoModal').find('#'+is_submit_select).show();
                var html = $('#QuestionOptions #RadioOption').clone();
                
                html.find('[name="is_description"]').attr('name', 'is_description['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="is_scoring_value"]').attr('name', 'is_scoring_value['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="is_nc_form[]"]').attr('name', 'is_nc_form['+id_split[1]+']['+id_split[2]+']');

                html.find('[name="answer_option[]"]').attr('name', 'answer_option['+id_split[1]+']['+id_split[2]+'][1]');
               /* html.find('[name="is_notok_flag[]"]').attr('name', 'is_notok_flag['+id_split[1]+']['+id_split[2]+'][1]');
                html.find('[name="is_option_remark_required[]"]').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+'][1]');*/
                html.find('[name="ans_option_value[]"]').attr('name', 'ans_option_value['+id_split[1]+']['+id_split[2]+'][1]');
                
                //code_commneted
                //html.find('[name="ans_option_image[]"]').attr('name', 'ans_option_image['+id_split[1]+']['+id_split[2]+'][1]'); 
                
                /*code_added*/
                html.find('[name="ans_option_image[]"]').attr({name : 'ans_option_image['+id_split[1]+']['+id_split[2]+'][1]', id : 'ans_option_image['+id_split[1]+']['+id_split[2]+'][1]', onchange : 'loadFile('+id_split[1]+','+id_split[2]+','+'1'+')', value : '' });
                html.find('[name="imagepreview[]"]').attr({name : 'imagepreview['+id_split[1]+']['+id_split[2]+'][1]', id : 'imagepreview['+id_split[1]+']['+id_split[2]+'][1]', src : '', style:'display:none;'   }); 
                
                html.find('[name="removeimg[]"]').attr({name : 'removeimg['+id_split[1]+']['+id_split[2]+'][1]', id : 'removeimg['+id_split[1]+']['+id_split[2]+'][1]', onclick : 'removeimg('+id_split[1]+','+id_split[2]+','+'1'+')', style:'display:none;'  });
                
                /*code_added*/

                
                html.find('.enableColorCodeFlag').attr('name', 'enable_color_code_flag['+id_split[1]+']['+id_split[2]+'][1]');
                html.find('.dataFlag').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+'][1]');
                html.find('.IsNotOkFlag').attr('name', 'is_notok_flag['+id_split[1]+']['+id_split[2]+'][1]');
                html.find('[name="is_color_flag[]"]').attr('name', 'is_color_flag['+id_split[1]+']['+id_split[2]+'][1]');

                html.find('[name="radio_viewtype[]"]').attr('name', 'radio_viewtype['+id_split[1]+']['+id_split[2]+']');
            }

            if(inputType == 'Dropdown'){
                $(this).parent('.radio').find('img').attr('src', img_url+'drodown_blue.svg');
                var html = $('#QuestionOptions #DropdownOption').clone();
                html.find('[name="answer_option[]"]').attr('name', 'answer_option['+id_split[1]+']['+id_split[2]+'][1]');
                html.find('[name="is_option_remark_required[]"]').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+'][1]');
            }

            if(inputType == 'Number'){
                $(this).parent('.radio').find('img').attr('src', img_url+'number_blue.svg');
                var html = '';
                var html = $('#QuestionOptions #NumberOption').clone();
                html.find('[name="number_min_range[]"]').attr('name', 'number_min_range['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="number_max_range[]"]').attr('name', 'number_max_range['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="is_remark_outrange[]"]').attr('name', 'is_remark_outrange['+id_split[1]+']['+id_split[2]+']');
            }

            if(inputType == 'Textbox'){
                $(this).parent('.radio').find('img').attr('src', img_url+'texr_blue.svg');
                var html = '';    
            }

            if(inputType == 'Scoring'){
                $(this).parent('.radio').find('img').attr('src', img_url+'slider_blue.svg');
                var html = $('#QuestionOptions #ScoringOption').clone();
                html.find('[name="scoring_min_range[]"]').attr('name', 'scoring_min_range['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="scoring_max_range[]"]').attr('name', 'scoring_max_range['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="scoring_step_range[]"]').attr('name', 'scoring_step_range['+id_split[1]+']['+id_split[2]+']');
            }

            /*if(inputType == 'Image'){
                $(this).parent('.radio').find('img').attr('src', img_url+'image_white.png');
                var html = $('#QuestionOptions #ImageOption').clone();
                //html.find('[name="answer_type_images[]"]').attr('name', 'answer_type_images['+id_split[1]+']['+id_split[2]+'][]');
            }*/

            if(inputType == 'Date'){
                $(this).parent('.radio').find('img').attr('src', img_url+'date_blue.svg');
                var html = '';    
            }

            if(inputType == 'DateTime'){
                $(this).parent('.radio').find('img').attr('src', img_url+'datetime_blue.png');
                var html = '';    
            }

            if(inputType == 'no_answer_type'){
                $(this).parent('.radio').find('img').attr('src', img_url+'NoAnswer_Blue.png');
                var html = '';    
            }
            
            if(inputType == 'Checkbox'){
                $(this).parent('.radio').find('img').attr('src', img_url+'check-box_blue.svg');
                var html = $('#QuestionOptions #CheckboxOption').clone(); 
                html.find('[name="answer_option[]"]').attr('name', 'answer_option['+id_split[1]+']['+id_split[2]+'][1]');   
                html.find('[name="is_option_remark_required[]"]').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+'][1]');
            }

            if(inputType == 'Resource'){
                $(this).parent('.radio').find('img').attr('src', img_url+'resources_blue.svg');
                var html = $('#QuestionOptions #resourceOption').clone(); 
                html.find('[name="question_resources[]"]').attr('name', 'question_resources['+id_split[1]+']['+id_split[2]+'][]');
            }

            if(inputType == 'Material'){
                $(this).parent('.radio').find('img').attr('src', img_url+'Material_Blue.png');
                var html = $('#QuestionOptions #materialOption').clone(); 
                html.find('[name="question_material[]"]').attr('name', 'question_material['+id_split[1]+']['+id_split[2]+'][]');
                html.find('[name="is_value[]"]').attr('name', 'is_value['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="is_fetchqty_btn[]"]').attr('name', 'is_fetchqty_btn['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="is_value_approval[]"]').attr('name', 'is_value_approval['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="is_value_operation[]"]').attr('name', 'is_value_operation['+id_split[1]+']['+id_split[2]+']');
            }

            if(inputType == 'User'){
                $(this).parent('.radio').find('img').attr('src', img_url+'Users_Blue.png');
                var html = $('#QuestionOptions #userOption').clone(); 
                html.find('[name="question_user[]"]').attr('name', 'question_user['+id_split[1]+']['+id_split[2]+'][]');
                html.find('[name="qr_linked_checksheet_id[]"]').attr('name', 'qr_linked_checksheet_id['+id_split[1]+']['+id_split[2]+']');
                
            }

            if(inputType == 'Api'){
                $(this).parent('.radio').find('img').attr('src', img_url+'api_blue.png');
                var html = $('#QuestionOptions #apiOption').clone();
                html.find('[name="api_url[]"]').attr('name', 'api_url['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="api_param_name[]"]').attr('name', 'api_param_name['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="api_parameters[]"]').attr('name', 'api_parameters['+id_split[1]+']['+id_split[2]+'][]');
                html.find('[name="api_view_type[]"]').attr('name', 'api_view_type['+id_split[1]+']['+id_split[2]+']');
            }

            if(inputType == 'QrBarCode'){
                $(this).parent('.radio').find('img').attr('src', img_url+'qrbarcode_blue.png');
                // var html = '';    
                var html = $('#QuestionOptions #qrCodeOption').clone(); 
                html.find('[name="is_qrcode_answer[]"]').attr('name', 'is_qrcode_answer['+id_split[1]+']['+id_split[2]+'][]');
                // #vipin@10Apr2023
                html.find('[name="is_qrcode_showalert[]"]').attr('name', 'is_qrcode_showalert['+id_split[1]+']['+id_split[2]+'][]');
                html.find('[name="qr_linked_checksheet_id[]"]').attr('name', 'qr_linked_checksheet_id['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="qr_linked_question_id[]"]').attr('name', 'qr_linked_question_id['+id_split[1]+']['+id_split[2]+']');
                //end
            }

            if(inputType == 'Attachment'){
                $(this).parent('.radio').find('img').attr('src', img_url+'attachment_blue.png');
                var html = '';
            }

            if(inputType == 'Location'){
                $(this).parent('.radio').find('img').attr('src', img_url+'location_blue.png');
                var html = '';    
            }

            if(inputType == 'ocr_scan'){
                $(this).parent('.radio').find('img').attr('src', img_url+'ocr_blue.png');
                var html = '';    
            }

            if(inputType == 'Linked'){
                $(this).parent('.radio').find('img').attr('src', img_url+'linked_blue.png');
                var html = $('#QuestionOptions #linkedOption').clone();
                html.find('[name="linked_module_id[]"]').attr('name', 'linked_module_id['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="linked_checksheet_id[]"]').attr('name', 'linked_checksheet_id['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="linked_question_id[]"]').attr('name', 'linked_question_id['+id_split[1]+']['+id_split[2]+'][]');
                html.find('[name="linked_range_type[]"]').attr('name', 'linked_range_type['+id_split[1]+']['+id_split[2]+']');
            }

            if(inputType == 'SpecialBarcode'){
                $(this).parent('.radio').find('img').attr('src', img_url+'special_barcode_blue.png');
                var html = $('#QuestionOptions #specialBarcodeOption').clone();
                html.find('[name="special_barcode_module_id[]"]').attr('name', 'special_barcode_module_id['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="special_barcode_checksheet_id[]"]').attr('name', 'special_barcode_checksheet_id['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="special_barcode_question_id[]"]').attr('name', 'special_barcode_question_id['+id_split[1]+']['+id_split[2]+']');
                html.find('[name="special_barcode_parameters[]"]').attr('name', 'special_barcode_parameters['+id_split[1]+']['+id_split[2]+'][]');
            }

            if(inputType == 'rfid'){
                $(this).parent('.radio').find('img').attr('src', img_url+'rfid_blue.png');
                var html = '';
            }

            if(inputType == 'MultipleImage'){
                $(this).parent('.radio').find('img').attr('src', img_url+'multiple_image_blue.png');
                var html = '';
            }

            if(inputType == 'Bluetooth'){
                $(this).parent('.radio').find('img').attr('src', img_url+'bluetooth_blue.png');
                var html = '';
            }

            if(inputType == 'Email'){
                $(this).parent('.radio').find('img').attr('src', img_url+'email_blue.png');
                var html = '';
            }
            
            if(html != ''){
                $('#'+eleID+' .hiddenTypes1 .modalBodyContent').html(html);
                //$('#'+eleID+' #myModal').show();    
                $('#'+eleID+' .modal').show();    
                if(inputType == 'Resource'){
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('#question_resources').select2({placeholder:'Select Resource'});    
                }
                if(inputType == 'Material'){
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('#question_material').select2({placeholder:'Select Material'});    
                }
                if(inputType == 'User'){
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('#question_user').select2({placeholder:'Select User'});    
                }
                if(inputType == 'Api'){
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('#api_param_name').select2({placeholder:'Select Parameter'});    
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('#api_parameters').select2({placeholder:'Select Parameters'});    
                }

                if(inputType == 'Linked'){
                    //Linked-change
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.linked_modules').select2({placeholder:'Select Module'});   
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.linked_checksheets').select2({placeholder:'Select Checksheet'});    
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.linked_questions').select2({placeholder:'Select Question'});    
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.linked_ranges').select2({placeholder:'Select Range'});    
                }
                if(inputType == 'QrBarCode'){
                    //QRBarCode-change #vipin@10Apr2023 
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.qr_linked_checksheets').select2({placeholder:'Select Checksheet'});    
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.qr_linked_questions').select2({placeholder:'Select Question'});    
                    //end
                }
                if(inputType == 'SpecialBarcode'){
                    //Linked-change
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.special_barcode_modules').select2({placeholder:'Select Module'});   
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.special_barcode_checksheets').select2({placeholder:'Select Checksheet'}); 
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.special_barcode_questions').select2({placeholder:'Select Question'});    
                    $('#innerElements_'+id_split[1]+'_'+id_split[2]).find('.modalBodyContent').find('.special_barcode_parameters').select2({placeholder:'Select Parameter'});    
                }
            }
        }
    });

    $(document).on('click', '.questionInfo', function(){
        $(this).parents('.innerElements').find('.questionInformationPopup').find('.flagDrp').select2({placeholder:'Select Flag'});    
        $(this).parents('.innerElements').find('.questionInformationPopup .quesInfoModal').show();
    })

    $(document).on('click', '.close', function(){
        //alert('pop up');
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        $('#'+eleID+' .modal').hide();
        $('.questionInformationPopup .quesInfoModal').hide();
        $('.modalPreview').hide();
    });

    $(document).on('click', '.addSection', function(){
        var img_url = '<?=site_url();?>assets/image_used/';

        //var data = $('.creationSection:first').clone();
        var data = $('#cloneSection .creationSection').clone();
        var section_no = $('.contentSection .creationSection:last').attr('id');
        var section_split = section_no.split('_');
        var numberAdd = section_split[1];
        var newNumb = parseInt(numberAdd) + 1;
        data.find('.innerElements').slice(1).remove();
        //data.find('input[type=radio]').attr('name', 'answer_type_'+newNumb+'_1');
        data.find('.sectionName').attr('name', 'section_id['+newNumb+']');
        data.find('.IsRepeatClass').attr('name', 'is_repeat_section['+newNumb+']');
        data.find('.IsHideClass').attr('name', 'is_hide_section['+newNumb+']');
        data.find('input[type=radio]').attr('name', 'answer_type['+newNumb+'][1]');
        data.find('input[type=radio]').prop('checked', false);
        data.find('input[type=text]').val('');
        data.find('.questionName').attr('name', 'question_name['+newNumb+'][1]');

        data.find('.displayInQR').attr('name', 'is_displayIn_QR['+newNumb+'][1]');

        /*data.find('input[value=Radio]').parent().find('img').attr('src', img_url+'radio_blue.png');
        data.find('input[value=Dropdown]').parent().find('img').attr('src', img_url+'dropdown_blue.png');
        data.find('input[value=Number]').parent().find('img').attr('src', img_url+'Number_blue.png');
        data.find('input[value=Textbox]').parent().find('img').attr('src', img_url+'pen_blue.png');
        data.find('input[value=Scoring]').parent().find('img').attr('src', img_url+'Slider_Blue.png');
        data.find('input[value=Image]').parent().find('img').attr('src', img_url+'image_blue.png');
        data.find('input[value=Date]').parent().find('img').attr('src', img_url+'calendar_blue.png');
        data.find('input[value=Checkbox]').parent().find('img').attr('src', img_url+'checkbox_blue.png');*/

        $('.contentSection .creationSection:last').after(data);

        $('.contentSection .creationSection:last').attr('id', 'section_'+newNumb);
        $('.contentSection .creationSection:last').find('.innerElements').attr('id', 'innerElements_'+newNumb+'_1');
        $('.contentSection .creationSection:last').find('input[type=radio]').attr('name', 'answer_type['+newNumb+'][1]');

        $('.contentSection .creationSection:last').find('[value="DateTime"]').prop('checked', true);
        
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info"]').attr('name', 'question_info['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info_2"]').attr('name', 'question_info_2['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info_3"]').attr('name', 'question_info_3['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info_4"]').attr('name', 'question_info_4['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info_5"]').attr('name', 'question_info_5['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="fvf_max_question_number"]').attr('name', 'fvf_max_question_number['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_local_directory"]').attr('name', 'is_local_directory['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="local_directory_path"]').attr('name', 'local_directory_path['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_mask"]').attr('name', 'question_mask['+newNumb+'][1]');

       
         $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_specification1"]').attr('name', 'question_specification1['+newNumb+'][1]');
         $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_specification2"]').attr('name', 'question_specification2['+newNumb+'][1]');
         $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_specification3"]').attr('name', 'question_specification3['+newNumb+'][1]');
         $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_specification4"]').attr('name', 'question_specification4['+newNumb+'][1]');
         $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_specification5"]').attr('name', 'question_specification5['+newNumb+'][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('select[name="global_tag_id"]').attr('name', 'global_tag_id['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_nc"]').attr('name', 'question_nc['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_image"]').attr('name', 'question_image['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_critical_point_mapping"]').attr('name', 'is_critical_point_mapping['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_info_display_view"]').attr('name', 'is_info_display_view['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_option_shuffle"]').attr('name', 'is_option_shuffle['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_submit_onselect"]').attr('name', 'is_submit_onselect['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('#is_submit_onselect').attr('id', 'is_submit_onselect_'+newNumb+'_1');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_countermeasure_required"]').attr('name', 'is_countermeasure_required['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_targetdate_required"]').attr('name', 'is_targetdate_required['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_hide_question"]').attr('name', 'is_hide_question['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="show_external_view_flag"]').attr('name', 'show_external_view_flag['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="image_attachment"]').attr('name', 'image_attachment['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_camera_only"]').attr('name', 'is_camera_only['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="image_attachment_mandatory"]').attr('name', 'image_attachment_mandatory['+newNumb+'][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_concern_question"]').attr('name', 'is_concern_question['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_rpn_question"]').attr('name', 'is_rpn_question['+newNumb+'][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_remark"]').attr('name', 'is_question_remark['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_answer_remark_required"]').attr('name', 'is_answer_remark_required['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_number_value"]').attr('name', 'is_number_value['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_nc"]').attr('name', 'is_question_nc['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_nc_hold"]').attr('name', 'is_nc_hold['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_na"]').attr('name', 'is_na['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_improvement"]').attr('name', 'is_question_improvement['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_rnc"]').attr('name', 'is_question_rnc['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_task_completion_image_required"]').attr('name', 'is_task_completion_image_required['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_dynamic_completion_date"]').attr('name', 'is_dynamic_completion_date['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_autofill_answer"]').attr('name', 'is_autofill_answer['+newNumb+'][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_nc['+newNumb+'][1]"]').val('NC');
        
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('select[name="esg_report_flag"]').attr('name', 'esg_report_flag['+newNumb+'][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="esg_answer_formula"]').attr('name', 'esg_answer_formula['+newNumb+'][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_energy_consumption_formula"]').attr('name', 'is_energy_consumption_formula['+newNumb+'][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_energy_difference_report"]').attr('name', 'is_energy_difference_report['+newNumb+'][1]');
        
    });

    $(document).on('click', '.addQuestion', function(){

        var img_url = '<?=site_url();?>assets/image_used/';
        var section_no = $(this).parents('.creationSection').attr('id'); 
        var section_split = section_no.split('_');
        var secNo = section_split[1];

        var editCheck = $(this).attr('data-attr');

        var answerTypes = $('#cloneSection .creationSection').find('.innerElements:first').clone();
        //var answerTypes = $(this).parent().parent().find('.innerElements:first').clone();
        var lastDiv = $(this).parent().parent().find('.innerElements:last');

        var element_no = lastDiv.attr('id');
        var element_split = element_no.split('_');
        var eleNo = element_split[2];
        var newEle = parseInt(eleNo) + 1;

        answerTypes.find('input[type=radio]').attr('name', 'answer_type['+secNo+']['+newEle+']');
        answerTypes.find('input[type=radio]').prop('checked', false);
        answerTypes.find('input[type=text]').val('');
        answerTypes.find('.questionName').attr('name', 'question_name['+secNo+']['+newEle+']');
        if(editCheck == 'edit'){
            answerTypes.find('.questionName').attr('name', 'question_name_edit['+secNo+']['+newEle+']');
            answerTypes.find('input[type=radio]').attr('name', 'answer_type_edit['+secNo+']['+newEle+']');
        }

        answerTypes.find('[value="DateTime"]').prop('checked', true);

        answerTypes.find('input[value=Radio]').parent().find('img').attr('src', img_url+'radiobutton_black.svg');
        answerTypes.find('input[value=Dropdown]').parent().find('img').attr('src', img_url+'drodown_black.svg');
        answerTypes.find('input[value=Number]').parent().find('img').attr('src', img_url+'number_black.svg');
        answerTypes.find('input[value=Textbox]').parent().find('img').attr('src', img_url+'texr_black.svg');
        answerTypes.find('input[value=Scoring]').parent().find('img').attr('src', img_url+'slider_black.svg');
        //answerTypes.find('input[value=Image]').parent().find('img').attr('src', img_url+'image_blue.png');
        //answerTypes.find('input[value=DateTime]').parent().find('img').attr('src', img_url+'datetime_black.png');
        answerTypes.find('input[value=Date]').parent().find('img').attr('src', img_url+'date_black.svg');
        answerTypes.find('input[value=no_answer_type]').parent().find('img').attr('src', img_url+'NoAnswer.png');
        answerTypes.find('input[value=Checkbox]').parent().find('img').attr('src', img_url+'check-box_black.svg');
        answerTypes.find('input[value=Resource]').parent().find('img').attr('src', img_url+'resources_black.svg');
        answerTypes.find('input[value=Material]').parent().find('img').attr('src', img_url+'Material.png');
        answerTypes.find('input[value=User]').parent().find('img').attr('src', img_url+'Users.png');
        answerTypes.find('input[value=Api]').parent().find('img').attr('src', img_url+'api_black.png');
        answerTypes.find('input[value=QrBarCode]').parent().find('img').attr('src', img_url+'qrbarcode.png');
        answerTypes.find('input[value=Attachment]').parent().find('img').attr('src', img_url+'attachment.png');
        answerTypes.find('input[value=Location]').parent().find('img').attr('src', img_url+'location.png');
        answerTypes.find('input[value=ocr_scan]').parent().find('img').attr('src', img_url+'ocr.png');

        answerTypes.find('.displayInQR').attr('name', 'is_displayIn_QR['+secNo+']['+newEle+']');
        answerTypes.find('input[value=Linked]').parent().find('img').attr('src', img_url+'linked.png');
        answerTypes.find('input[value=SpecialBarcode]').parent().find('img').attr('src', img_url+'special_barcode.png');
        answerTypes.find('input[value=rfid]').parent().find('img').attr('src', img_url+'rfid.png');
        answerTypes.find('input[value=MultipleImage]').parent().find('img').attr('src', img_url+'multiple_image.png');
        answerTypes.find('input[value=Bluetooth]').parent().find('img').attr('src', img_url+'bluetooth.png');
        answerTypes.find('input[value=Email]').parent().find('img').attr('src', img_url+'email.png');

        lastDiv.after(answerTypes);

        $(this).parent().parent().find('.innerElements:last').attr('id', 'innerElements_'+secNo+'_'+newEle);


        answerTypes.find('.questionInformationPopup').find('input[name="question_info"]').attr('name', 'question_info['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_2"]').attr('name', 'question_info_2['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_3"]').attr('name', 'question_info_3['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_4"]').attr('name', 'question_info_4['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_info_5"]').attr('name', 'question_info_5['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="fvf_max_question_number"]').attr('name', 'fvf_max_question_number['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="local_directory_path"]').attr('name', 'local_directory_path['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_local_directory"]').attr('name', 'is_local_directory['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_mask"]').attr('name', 'question_mask['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('input[name="question_specification1"]').attr('name', 'question_specification1['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification2"]').attr('name', 'question_specification2['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification3"]').attr('name', 'question_specification3['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification4"]').attr('name', 'question_specification4['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_specification5"]').attr('name', 'question_specification5['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('select[name="global_tag_id"]').attr('name', 'global_tag_id['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_nc"]').attr('name', 'question_nc['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_image"]').attr({name:'question_image['+secNo+']['+newEle+']',onchange:'readImageUpload1(this,'+newEle+')',id:'questionInfoImage'+newEle});
        answerTypes.find('.questionInformationPopup').find('input[name="question_video"]').attr({name:'question_video['+secNo+']['+newEle+']',onchange:'readVideoUpload(event,'+newEle+')',id:'questionInfoVideo'+newEle});
        answerTypes.find('.questionInformationPopup').find('input[name="question_pdf"]').attr({name:'question_pdf['+secNo+']['+newEle+']',onchange:'readPDFUpload(event,'+newEle+')',id:'questionInfoPDF'+newEle});
        answerTypes.find('.questionInformationPopup').find('input[name="is_critical_point_mapping"]').attr('name', 'is_critical_point_mapping['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_info_display_view"]').attr('name', 'is_info_display_view['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_option_shuffle"]').attr('name', 'is_option_shuffle['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_submit_onselect"]').attr('name', 'is_submit_onselect['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('#is_submit_onselect').attr('id', 'is_submit_onselect_'+secNo+'_'+newEle);
        answerTypes.find('.questionInformationPopup').find('input[name="is_countermeasure_required"]').attr('name', 'is_countermeasure_required['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_targetdate_required"]').attr('name', 'is_targetdate_required['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_hide_question"]').attr('name', 'is_hide_question['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="show_external_view_flag"]').attr('name', 'show_external_view_flag['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="image_attachment"]').attr('name', 'image_attachment['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_camera_only"]').attr('name', 'is_camera_only['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="image_attachment_mandatory"]').attr('name', 'image_attachment_mandatory['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('input[name="is_concern_question"]').attr('name', 'is_concern_question['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_rpn_question"]').attr('name', 'is_rpn_question['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('input[name="is_question_remark"]').attr('name', 'is_question_remark['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_answer_remark_required"]').attr('name', 'is_answer_remark_required['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_number_value"]').attr('name', 'is_number_value['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_question_nc"]').attr('name', 'is_question_nc['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_nc_hold"]').attr('name', 'is_nc_hold['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_na"]').attr('name', 'is_na['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_question_improvement"]').attr('name', 'is_question_improvement['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_question_rnc"]').attr('name', 'is_question_rnc['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_task_completion_image_required"]').attr('name', 'is_task_completion_image_required['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_dynamic_completion_date"]').attr('name', 'is_dynamic_completion_date['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_autofill_answer"]').attr('name', 'is_autofill_answer['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('input[name="question_nc['+secNo+']['+newEle+']"]').val('NC');

        answerTypes.find('.questionInformationPopup').find('select[name="esg_report_flag"]').attr('name', 'esg_report_flag['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('input[name="esg_answer_formula"]').attr('name', 'esg_answer_formula['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('input[name="is_energy_consumption_formula"]').attr('name', 'is_energy_consumption_formula['+secNo+']['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_energy_difference_report"]').attr('name', 'is_energy_difference_report['+secNo+']['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('#imagepreview').attr('id', 'imagepreview'+newEle);
        answerTypes.find('.questionInformationPopup').find('#videopreview').attr('id', 'videopreview'+newEle);
        answerTypes.find('.questionInformationPopup').find('#pdfpreview').attr('id', 'pdfpreview'+newEle);
        answerTypes.find('.questionInformationPopup').find('#removeImageIcon').attr('id', 'removeImageIcon'+newEle);
        answerTypes.find('.questionInformationPopup').find('#imageRemove').attr({id:'imageRemove'+newEle ,onclick:'removeImage(null,'+newEle+')'});
        answerTypes.find('.questionInformationPopup').find('#removeVideoIcon').attr('id', 'removeVideoIcon'+newEle);
        answerTypes.find('.questionInformationPopup').find('#videoRemove').attr({id:'videoRemove'+newEle ,onclick:'removeVideo(null,'+newEle+')'});
        answerTypes.find('.questionInformationPopup').find('#removePDFIcon').attr('id', 'removePDFIcon'+newEle);
        answerTypes.find('.questionInformationPopup').find('#pdfRemove').attr({id:'pdfRemove'+newEle ,onclick:'removePDF(null,'+newEle+')'});

        //$(this).parent().parent().find('.innerElements:last').find('input[type=radio]').attr('name', 'answer_type__'+secNo+'_'+newEle);
        //$(this).parent().parent().find('.innerElements:last').find('input[type=text]').val('');
        //$(this).parent().parent().find('.innerElements:last').find('input[type=radio]').val('');
    });
    
    $(document).on('click', '.addTypeDetails', function(){
        var eleID = $('.element_id').val();
        //alert(eleID);
        //var typeDetail = $('#myModal .modalBodyContent').html();

        //$('#'+eleID).find('.hiddenTypes').html(typeDetail);

        //var formData = $('form#modalForm').serializeArray();
        var formData = [];

        var splittedFormData = $("form#modalForm").serialize().split('&');

                $.each(splittedFormData, function (key, value) {

                    item = {};
                    var splittedValue = value.split('=');               
                    item["name"] = splittedValue[0];
                    item["value"] = splittedValue[1];
                    formData.push(item);
                });

        console.log(formData)
        //alert(formData);

        $('#'+eleID).find('.hiddenTypes').html('<input type="hidden" name="'+eleID+'" value="'+formData+'" >');        

        $('#myModal').hide();
    });

    $(document).on('click', '.removeSection', function(){
        var id = $(this).attr("data-rel");
        var fvf_main_form_id = '<?=$fvf_main_form_id;?>';
        if($(this).parents('.contentSection').find('.creationSection').length > 1){
            if(typeof id !='undefined'){
                var confirm_action = confirm("Are you sure to delete!");
                if (confirm_action == true) {
                    $(this).parent().remove();
                    removeSectionFromDatabase(id,fvf_main_form_id);
                }else{
                    return false;
                }
            }else{
                $(this).parent().remove();
            }
        }
    });

    $(document).on('click', '.removeQuestion', function(){
        var id = $(this).attr("data-rel");
        
        if($(this).parents('.creationSection').find('.innerElements').length > 1){
            if(typeof id !='undefined'){
                var confirm_action = confirm("Are you sure to delete!");
                if (confirm_action == true) {
                    $(this).parents('.innerElements').remove();

                    removeQuestionFromDatabase(id);
                }else{
                    return false;
                }
            }else{
                $(this).parents('.innerElements').remove();
            }
        }
        
    });

    function removeQuestionFromDatabase(id){
        $.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/FormViaFormMainController/formViaFormMainFieldDelete/"+id,
            data: {question_id:id},
            success: function (data) {

            }
        });
    }
    function removeSectionFromDatabase(id,fvf_main_form_id){
        $.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/QuestionDeleteBasedOnSection",
            data: {section_id:id,fvf_main_form_id:fvf_main_form_id},
            success: function (data) {

            }
        });
    }
</script>
<!-- End -->

<script type="text/javascript">
    $(document).on('click', '#image_attachment', function(){
        if($(this).prop('checked')){
            $(this).parents('.modalBodyContent').find('.mandatory_image').css('display', 'block');
        }else{
            $(this).parents('.modalBodyContent').find('.mandatory_image').css('display', 'none');
            $(this).parents('.modalBodyContent').find('.mandatory_image').find('input').prop('checked',false);
        }
    });
    $(document).on('click', '.show_external_view_flag', function(){
        if($(this).prop('checked')){
            $(this).parents('.modalBodyContent').find('.externalViewOptions').show();
            $(this).parents('.modalBodyContent').find('.externalViewOptions').css('display','list-item');
        }else{
            $(this).parents('.modalBodyContent').find('.externalViewOptions').hide();
            $(this).parents('.modalBodyContent').find('.externalViewOptions').find('input').prop('checked',false);
        }
    });

</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#sectionList').select2({
        placeholder:"Select Section"
    });
    $('#answerTypeList').select2({
        placeholder:"Select Answer Type"
    });
    $('#map_assets_id').select2({
        placeholder:"Select Map Asset"
    });
    $('#global_tag_id').select2({
        placeholder:"Select Tag"
    });
    $('#question_resources').select2({
        placeholder:"Select Resource"
    });
    $('#question_material').select2({
        placeholder:"Select Material"
    });
    $('#question_user').select2({
        placeholder:"Select User"
    });
    $(".flagDrp").select2({
        placeholder:"Select Flag"
    });
    
    $('#api_parameters').select2({
        placeholder:"Select Parameters"
    });
    $('#api_param_name').select2({
        placeholder:"Select Parameter"
    });

    $('#section_users').select2({
        placeholder:"Select Users",
        //dropdownParent: $('#exampleModal'),
        // display: 'block',

    }).next().show();;
</script>

<script type="text/javascript">
    $(document).on('click', '.cloneTableRow', function(){
        var id = $(this).attr('data-rel');
        
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();//alert(eleID);
        var id_split = eleID.split('_');

        var ttr = $("#"+eleID+" #"+id).find("tbody tr").length;
        var newtr = parseInt(ttr) + 1;

        var $tableBody = $("#"+eleID+" #"+id).find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        //$trNew = $("#"+eleID+" #"+id).find("tbody").find("tr:first").clone();
        $trNew = $(this).parents('.modalBodyContent').find('tbody').find('tr:first').clone();
        $trNew.find(':text').val('');
        $trNew.find(':file').val('');
        
        $trNew.find('input[type="color"]').val('#FFFFFF');//@kiran@12092023
        $trNew.find('input[type="checkbox"]').prop('checked', false);//@kiran@12092023
        
        //$trNew.find('input').val('');
        $trNew.find('[name^=answer_option]').attr('name', 'answer_option['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        //$trNew.find(':checkbox').attr('name', 'is_notok_flag['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        //$trNew.find(':checkbox').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        $trNew.find('[name^=ans_option_value]').attr('name', 'ans_option_value['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        
         //code_commented
        //$trNew.find('[name^=ans_option_image]').attr('name', 'ans_option_image['+id_split[1]+']['+id_split[2]+']['+newtr+']'); 
        
        /*code_added*/
        $trNew.find('[name^=ans_option_image]').attr({name : 'ans_option_image['+id_split[1]+']['+id_split[2]+']['+newtr+']', id : 'ans_option_image['+id_split[1]+']['+id_split[2]+']['+newtr+']', onchange :  'loadFile('+id_split[1]+','+id_split[2]+','+newtr+')' , value : ''}); 

        $trNew.find('[name^=imagepreview]').attr({name : 'imagepreview['+id_split[1]+']['+id_split[2]+']['+newtr+']', id : 'imagepreview['+id_split[1]+']['+id_split[2]+']['+newtr+']', src : '', style:'display:none;' }); 

        $trNew.find('[name^=removeimg]').attr({name : 'removeimg['+id_split[1]+']['+id_split[2]+']['+newtr+']', id : 'removeimg['+id_split[1]+']['+id_split[2]+']['+newtr+']', onclick :  'removeimg('+id_split[1]+','+id_split[2]+','+newtr+')', style:'display:none;'  }); 
        /*code_added*/
    
        $trNew.find('.enableColorCodeFlag').attr('name', 'enable_color_code_flag['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        $trNew.find('[name^=is_option_remark_required]').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        $trNew.find('.IsNotOkFlag').attr('name', 'is_notok_flag['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        $trNew.find('[name^=is_color_flag]').attr('name', 'is_color_flag['+id_split[1]+']['+id_split[2]+']['+newtr+']'); 
        $trLast.after($trNew);
    });
    $(document).on('click', '.removeCloneRow', function(){
        //var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        var rowCount = $(this).parents('tbody').find('tr:visible').length;
        if(rowCount <=1) return;
        var id = $(this).attr("data-id");
        if(typeof id !='undefined'){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parents("tr").remove();
                removeCloneRowFromDatabase(id);
            }else{
                return false;
            }
        }else{
            $(this).parents("tr").remove();
        }
        /*$(this).parents("tr").fadeOut('slow', function () {
            //$(el).parents("tr").empty();
            $(this).parents("tr").remove();
        });*/
    });
    
    function removeCloneRowFromDatabase(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/removeDropdownOption",
            data: {ans_option_id:id},
            success: function (data) {

            }
        });
    }
</script>

<script type="text/javascript">
    var imagesPreview = function(input, placeToInsertImagePreview) {
      if (input.files) {
        var filesAmount = input.files.length;
        for (i = 0; i < filesAmount; i++) {
          var reader = new FileReader();
          reader.onload = function(event) {
              $($.parseHTML('<img width="70" class="answer_type_image_class">')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
          }
          reader.readAsDataURL(input.files[i]);
        }
      }
    };
    $('#gallery-photo-add').on('change', function() {
        $(".imageselectedgallery").empty();
        imagesPreview(this, 'div.imageselectedgallery');
    });
</script>

<!-- Option script -->
<script type="text/javascript">
    $(document).on('change', '.modal #is_number_range', function() {
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        if($(this).is(":checked")) {
            $("#"+eleID+" #NumberRange").show();
        }else{
            $("#"+eleID+" #NumberRange").hide();
        }
    }).trigger("change");
    $(document).on('change', '.modal #IsRadioScoring', function() {
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        if($(this).is(":checked")) {
            $("#"+eleID+" #RadioScoringDiv").show();
        }else{
            $("#"+eleID+" #RadioScoringDiv").hide();
        }
    }).trigger("change");

    $(document).on('change', '.modal #answerTypeList', function (e) {

        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();

        var answer_type = $(this).val();

        if(answer_type == 'Scoring'){
            $("#"+eleID+" #ScoringOption").css("display","flex");
        }else{
            $("#"+eleID+" #ScoringOption").css("display","none");
        }
        if(answer_type == 'Radio'){
            $("#"+eleID+" #RadioOption").show();
        }else{
            $("#"+eleID+" #RadioOption").hide();
        }
        if(answer_type == 'Dropdown'){
            $("#"+eleID+" #DropdownOption").show();
        }else{
            $("#"+eleID+" #DropdownOption").hide();
        }
        if(answer_type == 'Checkbox'){
            $("#"+eleID+" #CheckboxOption").show();
        }else{
            $("#"+eleID+" #CheckboxOption").hide();
        }

        if(answer_type == 'Resource'){
            $("#"+eleID+" #resourceOption").show();
        }else{
            $("#"+eleID+" #resourceOption").hide();
        }

        if(answer_type == 'Material'){
            $("#"+eleID+" #materialOption").show();
        }else{
            $("#"+eleID+" #materialOption").hide();
        }
        if(answer_type == 'QrBarCode'){
            $("#"+eleID+" #qrCodeOption").show();
        }else{
            $("#"+eleID+" #qrCodeOption").hide();
        }
        if(answer_type == 'User'){
            $("#"+eleID+" #userOption").show();
        }else{
            $("#"+eleID+" #userOption").hide();
        }

        if(answer_type == 'Api'){
            $("#"+eleID+" #apiOption").css("display","flex");
        }else{
            $("#"+eleID+" #apiOption").css("display","none");
        }

        if(answer_type == 'Linked'){
            $("#"+eleID+" #linkedOption").css("display","flex");
        }else{
            $("#"+eleID+" #linkedOption").css("display","none");
        }

        if(answer_type == 'SpecialBarcode'){
            $("#"+eleID+" #specialBarcodeOption").css("display","flex");
        }else{
            $("#"+eleID+" #specialBarcodeOption").css("display","none");
        }

        if(answer_type == 'Number'){
            $("#"+eleID+" #NumberOption").css("display","flex");
        }else{
            $("#"+eleID+" #NumberOption").css("display","none");
        }

    });
</script>
<script type="text/javascript" src="<?=site_url();?>assets/externaljscss/jquery/bootstrap-slider.js"></script>
<script type="text/javascript">
    $(".ex5").slider({
        tooltip: ''
    });
</script>

<!-- end -->

<script type="text/javascript">
    function fetchApiData(thiselement){
        var apiurl = $(thiselement).parent().find("input").val();
        if(apiurl){
            $.ajax({
                type: 'get',
                url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/answerTypeApiData",
                data : {apiurl:apiurl},
                success: function (response){
                    var selectbox_param = $(thiselement).parent().parent().find("#api_parameters");
                    var selectbox_params = $(thiselement).parent().parent().find("#api_param_name");
                    var data = JSON.parse(response);
                    for (var i=0; i<data.length; i++) {
                        selectbox_param.append('<option value="' + data[i] + '">' + data[i] + '</option>');
                        selectbox_params.append('<option value="' + data[i] + '">' + data[i] + '</option>');
                    }
                    selectbox_param.select2();
                    selectbox_params.select2();
                }
            });     
        }
    }
</script>
<script type="text/javascript">
    $(function(){
        $("#is_display_resource").change(function(){
            var item=$(this);
            if(item.is(":checked")){
                window.location.href= item.data("target")+"&value=1";
            }else{
                window.location.href= item.data("target")+"&value=0";
            }
        });
        $("#is_esg_form").change(function(){
            var item=$(this);
            if(item.is(":checked")){
                window.location.href= item.data("target")+"&value=1";
            }else{
                window.location.href= item.data("target")+"&value=0";
            }
        });
    });
</script>

<script type="text/javascript">

    function linkedModulesChanged(thisa){
        var module_id = $(thisa).val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/getModuleChecksheets",
            data : {module_id:module_id},
            success: function (data){
                
                $(thisa).parents('.linkedOptionClass').find(".linked_checksheets").empty();
                var checksheets = $.parseJSON(data);
                $.each(checksheets, function(key, value) {
                    $(thisa).parents('.linkedOptionClass').find('.linked_checksheets').append($('<option>').val(value.fvf_main_form_id).text(value.fvf_main_form_name));
                });

                var checksheet_id = $(thisa).parents('.linkedOptionClass').find(".linked_checksheets option:selected").val();
                if(checksheet_id){
                    $(thisa).parents('.linkedOptionClass').find(".linked_checksheets").val(checksheet_id).trigger('change');
                }
            }
        });
    }

    function specialBarcodeModulesChanged(thisa){
        var module_id = $(thisa).val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/getModuleChecksheets",
            data : {module_id:module_id},
            success: function (data){
                
                $(thisa).parents('.specialBarcodeOptionClass').find(".special_barcode_checksheets").empty();
                var checksheets = $.parseJSON(data);
                $.each(checksheets, function(key, value) {
                    $(thisa).parents('.specialBarcodeOptionClass').find('.special_barcode_checksheets').append($('<option>').val(value.fvf_main_form_id).text(value.fvf_main_form_name));
                });

                var checksheet_id = $(thisa).parents('.specialBarcodeOptionClass').find(".special_barcode_checksheets option:selected").val();
                if(checksheet_id){
                    $(thisa).parents('.specialBarcodeOptionClass').find(".special_barcode_checksheets").val(checksheet_id).trigger('change');
                }
            }
        });
    }

    $(document).on('change','.linked_checksheets',function(e){
        var checksheet_id = $(this).val();
        var htmlid = e.target.name;
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
            data : {checksheet_id:checksheet_id},
            success: function (data){
                $("[name='"+htmlid+"']").parents('.linkedOptionClass').find(".linked_questions").empty();
                var questions = $.parseJSON(data);
                $.each(questions, function(key, value) {
                    $("[name='"+htmlid+"']").parents('.linkedOptionClass').find('.linked_questions').append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });
            }
        }); 
    });

    $(document).on('change','.special_barcode_checksheets',function(e){
        var checksheet_id = $(this).val();
        var htmlid = e.target.name;
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
            data : {checksheet_id:checksheet_id},
            success: function (data){
                $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find(".special_barcode_questions").empty();
                var questions = $.parseJSON(data);
                $.each(questions, function(key, value) {
                    $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find('.special_barcode_questions').append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });

                $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find(".special_barcode_parameters").empty();
                $.each(questions, function(key, value) {
                    $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find('.special_barcode_parameters').append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });
            }
        }); 
    });

</script> 

<script type="text/javascript">
  var loadFile = function(i,j,x) {

    var ID = 'imagepreview['+i+']['+j+']['+x+']';
    var deleteID = 'removeimg['+i+']['+j+']['+x+']';
    var reader = new FileReader();
    reader.onload = function(){
      var output = document.getElementById(ID);
      output.src = reader.result;
    };
    if(event.target.files[0]){
    document.getElementById(ID).style.width = '150px';
    document.getElementById(ID).style.height = '150px';
    document.getElementById(ID).style.display = 'block';
    document.getElementById(deleteID).style.display = 'block'; 
    document.getElementById(deleteID).style.float = 'right'; 
    reader.readAsDataURL(event.target.files[0]);
   }

  };

  // #vipin@10Apr2023 
  function linkedChecksheetChanged(thisa){
        var checksheet_id = $(thisa).val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/getChecksheetQuestions",
            data : {checksheet_id:checksheet_id},
            success: function (data){
                
                $(thisa).parents('.qrCodeOptionClass').find(".qr_linked_questions").empty();
                var checksheets = $.parseJSON(data);
                $.each(checksheets, function(key, value) {
                    $(thisa).parents('.qrCodeOptionClass').find('.qr_linked_questions').append($('<option>').val(value.fvf_main_field_id).text(value.fvf_main_field_name));
                });

                // var checksheet_id = $(thisa).parents('.qrCodeOptionClass').find(".linked_questions option:selected").val();
                // if(checksheet_id){
                //     $(thisa).parents('.linkedOptionClass').find(".linked_checksheets").val(checksheet_id).trigger('change');
                // }
            }
        });
    }

    //end


  var removeimg = function(i,j,x,delete_image=null) {
    
    //@kiran solved image remove issue
    if(delete_image !=null){
        let isdelete_c = confirm('Are you sure to remove image?');
        if(!isdelete_c){
            return false;
        }
        $.ajax({
            type: 'post',
            url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/removeRadioOptionImage",
            data: {fvf_main_field_option_id:x,fvf_main_field_option_image:delete_image},
            success: function (data) {
            }
        });
    }

     var newId = 'ans_option_image['+i+']['+j+']['+x+']'; 
     var ID = 'imagepreview['+i+']['+j+']['+x+']';
     var deleteID = 'removeimg['+i+']['+j+']['+x+']';
     document.getElementById(ID).src = '';
     document.getElementById(newId).value = null;
     document.getElementById(ID).value = '';
     document.getElementById(ID).style.width = '';
     document.getElementById(ID).style.height = '';
     document.getElementById(ID).style.display = 'none';
     document.getElementById(deleteID).style.display = 'none'; 
  }


  function is_repeat_label(section_id,thisval){
    let sid = 'is_repeat_label'+section_id;
    if(thisval.checked){
        document.getElementById(sid).style.display = 'block';
    }
    else
    {
        document.getElementById(sid).style.display = 'none';
    }
  }
</script>
<script type="text/javascript">
 
    <?php // add question video #vipin@20may2023 ?>
    function readVideoUpload(event,question_id) {
        var file = event.target.files[0];
        if(file.size > 52428800){
            alert('Video file must be less than 50MB');
            event.value = null;
            return false;
        }
        var v_qu = '#videopreview'+question_id;
        var video = document.getElementById('videopreview'+question_id);
        $(v_qu).css("display", "block");
        
        removeVideoIcon = '#removeVideoIcon'+question_id;
        $(removeVideoIcon).css("display", "block");
        
        var reader = new FileReader();
        reader.onload = function (event) {
            video.src = event.target.result;
        };

      reader.readAsDataURL(file);
    }
    //vipin@02june2023
    function removeVideo(fileName,question_id) {
        let isdelete_c = confirm('Are you sure to remove video?');
            if(!isdelete_c){
                return false;
            }
        var v_qu = '#videopreview'+question_id;
        $('#questionInfoVideo'+question_id).val('');
        if(fileName !=null && fileName !=''){ 
            
            $.ajax({
                type: 'post',
                url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoVideo",
                data: {question_id:question_id,fileName:fileName},
                success: function (data) {
                    $(v_qu).css("display", "none");
                    removeVideoIcon = '#removeVideoIcon'+question_id;
                    $(removeVideoIcon).css("display", "none");
                }
            });
        }
        $(v_qu).css("display", "none"); 
        removeVideoIcon = '#removeVideoIcon'+question_id;
        $(removeVideoIcon).css("display", "none");

    }

    <?php // add question pdf #vipin@22june2023 ?>
    function readPDFUpload(event,question_id) {
        var file = event.target.files[0];
        // if(file.size > 10485760){
        //     alert('Video file must be less than 10MB');
        //     event.value = null;
        //     return false;
        // }
        var v_qu = '#pdfpreview'+question_id;
        var pdf = document.getElementById('pdfpreview'+question_id);
        $(v_qu).css("display", "block");
        
        removePDFIcon = '#removePDFIcon'+question_id;
        $(removePDFIcon).css("display", "block");
        
        var reader = new FileReader();
        reader.onload = function (event) {
            pdf.src = event.target.result;
        };

      reader.readAsDataURL(file);
    }
    //vipin@02june2023
    function removePDF(fileName,question_id) {
        let isdelete_c = confirm('Are you sure to remove pdf?');
            if(!isdelete_c){
                return false;
            }
        var v_qu = '#pdfpreview'+question_id;
        $('#questionInfoPDF'+question_id).val('');
        if(fileName !=null && fileName !=''){ 
            
            $.ajax({
                type: 'post',
                url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoPDF",
                data: {question_id:question_id,fileName:fileName},
                success: function (data) {
                    $(v_qu).css("display", "none");
                    removePDFIcon = '#removePDFIcon'+question_id;
                    $(removePDFIcon).css("display", "none");
                }
            });
        }
        $(v_qu).css("display", "none"); 
        removePDFIcon = '#removePDFIcon'+question_id;
        $(removePDFIcon).css("display", "none");

    }

    //vipin@02june2023
    function removeImage(fileName,question_id) {
        let isdelete_c = confirm('Are you sure to remove image?');
            if(!isdelete_c){
                return false;
            }
        var v_qu = '#questionInfoImageSave'+question_id;
        var v_qu1 = '#questionInfoImage'+question_id;
        $(v_qu1).val('');
        $(v_qu1).parent().find('#imagepreview'+question_id).attr("src", "").removeAttr("style"); 
        removeImageIcon = '#removeImageIcon'+question_id;
            $(removeImageIcon).css("display", "none");
        if(fileName !=null && fileName !=''){
            
            
            $.ajax({
                type: 'post',
                url: site_url+"admin/form_via_form/FormViaFormMainQuestionController/removeQuestionInfoImage",
                data: {question_id:question_id,fileName:fileName},
                success: function (data) {
                    $(v_qu).css("display", "none");
                    
                }
            });
        }

    }

    function readImageUpload1(input,question_id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#imagepreview'+question_id)
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
            removeImageIcon = '#removeImageIcon'+question_id;
            $(removeImageIcon).css("display", "block");
        }
    }
    
</script>