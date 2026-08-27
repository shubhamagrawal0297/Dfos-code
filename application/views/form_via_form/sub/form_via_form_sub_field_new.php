<?php $this->load->view("layout/header");?>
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
        margin-left: 10%;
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
        margin: 9% auto; /* 15% from the top and centered */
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
        /*background-color: #fff;
        padding: 30px 5px;
        margin-bottom: 20px;
        box-shadow: 0px 1px 18px -2px #ccc;*/
    }
    .m-portlet__foot.m-portlet__foot--fit {
        background-color: #fff;
    }
    span.select2.select2-container.select2-container--default:not(:first-of-type) {
          display: none;
      }
    .modalBodyContent input.form-control { width: 100%; }
    .model_close{
        color: #fff !important;
        background-color: #00a963 !important;
        border-color: #00a963 !important;
        display: inline-block !important;
        font-weight: 400 !important;
        text-align: center !important;
        white-space: nowrap !important;
        vertical-align: middle !important;
        user-select: none !important;
        border: 1px solid transparent !important;
        padding: 0.65rem 1.25rem !important;
        font-size: 1rem !important;
        line-height: 1.25 !important;
        border-radius: 0.25rem !important;
        transition: background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
        
    }
</style>
<div class="m-content">

    <!-- Form infra start -->
    <div class="row">
        <div class="col-md-7">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/sub/field/store/new/excelupload" enctype="multipart/form-data">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="fvf_sub_form_id" value="<?=$fvf_sub_form_id;?>">
                    <div class="m-portlet__body row" style="padding: 10px 0 0;">
                        <div class="form-group m-form__group col-md-6">
                            <input class="form-control" type="file" value="" name="question_excel_file" placeholder="Upload Question" required="" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="width: 100%;">
                        </div>
                        <div class="form-group m-form__group col-md-6 pt-0">
                            <button type="Submit" class="btn btn-success">
                                Upload
                            </button>
                            <a href="<?=site_url();?>sample_csv/form_via_form_sub_question_upload.xlsx" class="btn btn-secondary" download>
                                Sample File
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-5">
            <div class="m-portlet m-portlet--tab">
                <form action="<?=site_url();?>admin/formviaform/sub/allow-multiple-store" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_sub_form_id" value="<?=$fvf_sub_form_id;?>">
                    <div class="m-portlet__body" style="padding:15px;">
                        <div class="row col-md-12">
                            <div class="col-md-8">
                                <input type="checkbox" name="is_allow_multiple_audit" value="1" style="width: 20px;height: 20px;" <?=$subform_data->is_allow_multiple_audit ? 'checked' : '';?>>&nbsp;&nbsp;<span>Allow Multiple Audit</span>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-7">
            <div class="m-portlet m-portlet--tab">
                <form action="<?=site_url();?>admin/formviaform/sub/ncform" method="post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_sub_form_id" value="<?=$fvf_sub_form_id;?>">
                    <div class="m-portlet__body" style="padding:15px;">
                        <div class="row col-md-12">
                            <div class="col-md-8">
                                 <label>NC Sub Form</label> 
                                        <select class="form-control" name="nc_form_id" id="nc_form_id">
                                            <option value="0">No form</option>
                                            <?php foreach($forms as $form):?>
                                                <option value="<?=$form->fvf_sub_form_id;?>" <?=$subform_data->nc_form_id == $form->fvf_sub_form_id ? 'selected' : '';?>><?=$form->fvf_sub_form_name;?></option>
                                            <?php endforeach;?>
                                        </select>
                            </div>


                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary" style="margin-left: 15px;">Submit</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/subform/infra/store">
                    <input type="hidden" name="fvf_sub_form_id" value="<?=$fvf_sub_form_id;?>">
                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="col-md-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_sub_site" value="1" <?=($subform_data->is_fvf_sub_site == 1) ? "checked": ''; ?>> Enable Site</label>
                                <select class="form-control" name="fvf_sub_sites[]" id="site_ids" multiple="">
                                    <option value=""></option>
                                    <?php foreach($site_list as $key => $value){
                                        $selected = "";
                                        if(in_array($value->site_id, explode(',',$subform_data->fvf_sub_sites))) {
                                            $selected = "selected";
                                        }
                                    ?>
                                        <option value="<?=$value->site_id;?>" <?=$selected;?>><?=$value->site_name;?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_sub_plant" value="1" <?=($subform_data->is_fvf_sub_plant == 1) ? "checked": ''; ?>> Enable Plant</label>
                                <select class="form-control" name="fvf_sub_plants[]" id="plant_ids" multiple="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label><input type="checkbox" style="width: 16px;height: 16px;" class="" name="is_fvf_sub_area" value="1" <?=($subform_data->is_fvf_sub_area == 1) ? "checked": ''; ?>> Enable Area</label>
                                <select class="form-control" name="fvf_sub_areas[]" id="area_ids" multiple="">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-2 mt-4">
                                <button type="Submit" class="btn btn-success mt-1">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div> -->
    </div>
    <!-- Mainquestion end section -->

    <div class="row">
        <div class="col-md-12">
            <a href="<?=site_url()?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?=$fvf_main_form_id;?>" class="btn btn-primary mb-3">Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text" style="width: 100%;">
                                Sub Form Questions : <?=$subform_data->fvf_sub_form_name;?>
                            </h3>
                            <a href="<?=site_url()?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?=$fvf_main_form_id;?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/sub/field/store/new" enctype='multipart/form-data' >

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($fvf_sub_field_id)) { ?>
                        <input type="hidden" name="id" value="<?=$fvf_sub_field_id;?>">
                    <?php } ?>
                    <input type="hidden" name="fvf_sub_form_id" value="<?=$fvf_sub_form_id;?>">

                    <div class="m-portlet__body contentSection">
                        <?php 
                        if($formfield_list){?>
                            <div class="creationSection" id="">
                                <div>
                                    <span class="btn btn-secondary addQuestion" data-rel=""><i class="la la-plus"></i></span>
                                </div>
                            <?php
                            foreach ($formfield_list as $key => $fvalue) {

                                $answer_options = $this->FormViaFormSubModel->getSubFieldOptions($fvalue->fvf_sub_field_id);
                                

                                  /* Linked Checksheets code_added */
                                    $forms = array();
                                    $questions = array();
                                    if($fvalue->linked_checksheet_id){
                                        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvalue->linked_checksheet_id),"fvf_main_form_id,fvf_main_form_name"); 

                                        
                                    }
                                    if($fvalue->linked_question_id){
                                        //$linked_questions = explode(',',$fvalue->linked_question_id);


                                        if(strpos($fvalue->linked_question_id, ",") !== false ) {
                                           $linked_questions = explode(',',$fvalue->linked_question_id); 
                                     
                                        }else{
                                          
                                          $linked_questions = array();
                                          $linked_questions[0] = $fvalue->linked_question_id;  
                                        }

                                       
                                        $questions = $this->Sitefunction->fetchDataWhereIn("form_via_form_sub_fields",array("field"=>"fvf_sub_field_id","value"=>$linked_questions),"fvf_sub_field_id,fvf_sub_field_name");
                                        
                                    }
                                    /* code_added */
                                
                                /* SpecialBarCode Checksheets */
                                $special_barcode_forms = array();
                                $special_barcode_subforms = array();
                                $special_barcode_questions = array();
                                $special_barcode_parameters = array();
                                if($fvalue->special_barcode_checksheet_id){
                                    $special_barcode_forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvalue->special_barcode_checksheet_id),"fvf_main_form_id,fvf_main_form_name");
                                }
                                if($fvalue->special_barcode_subform_id){
                                    $special_barcode_subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_sub_form_id"=>$fvalue->special_barcode_subform_id),"fvf_sub_form_id,fvf_sub_form_name");
                                }
                                if($fvalue->special_barcode_question_id){
                                    $special_barcode_questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$fvalue->special_barcode_question_id),"fvf_main_field_id,fvf_main_field_name");
                                }
                                if($fvalue->special_barcode_parameters){
                                    $special_barcode_parameters_ex = explode(',',$fvalue->special_barcode_parameters);
                                    $special_barcode_parameters = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields",array("field"=>"fvf_main_field_id","value"=>$special_barcode_parameters_ex),"fvf_main_field_id,fvf_main_field_name");
                                }
                                /* end */

                                ?>
                                <div class="innerElements" id="innerElements_<?=$fvalue->fvf_sub_field_id?>">
                                    <div class="hiddenTypes1">
                                            
                                        <div class="modal">
                                            <!-- Modal content -->
                                            <div class="modal-content">
                                                <span class="close">&times;</span>
                                                <hr/>

                                                <input type="hidden" name="element_id" class="element_id" value="innerElements_<?=$fvalue->fvf_sub_field_id?>">
                                                <div class="modalBodyContent">
                                                    <?php if($fvalue->fvf_sub_field_type == 'Checkbox'):?>
                                                    <div id="CheckboxOption_<?=$fvalue->fvf_sub_field_id?>" class="Checkbox">
                                                        <div id="CheckboxDiv" class="col-md-12 ml-2">
                                                            <table class="table table-bordered" id="checkboxOptionTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Checkbox value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                <?php
                                                                if(count($answer_options) > 0 && $fvalue->fvf_sub_field_type == 'Checkbox'){
                                                                    foreach ($answer_options as $okey => $ovalue) {
                                                                ?>
                                                                    <tr>
                                                                        <td>
                                                                            <input type="text" name="answer_option[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id;?>]" value="<?=$ovalue->fvf_sub_field_option_name;?>" class="form-control" style="width: 96%;float: left;">
                                                                            <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" data-id="<?=$ovalue->fvf_sub_field_option_id;?>"></i>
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
                                                    
                                                     <?php  /*echo "<pre>"; 
                                                      print_r($answer_options);*/   ?>

                                                      <?php  //echo "hii"; echo "<pre>"; print_r($fvalue);\

                                                              //$fvalue->fvf_sub_field_type = 'Dropdown';
          
                                                       ?>

                                                    <?php if($fvalue->fvf_sub_field_type == 'Dropdown'):?>
                                                    <div id="DropdownOption_<?=$fvalue->fvf_sub_field_id?>" class="Dropdown">
                                                        <div id="DropdownDiv" class="col-md-12 ml-2">
                                                            <table class="table table-bordered" id="dropdownOptionTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Dropdown value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    if(count($answer_options) > 0 && $fvalue->fvf_sub_field_type == 'Dropdown'){
                                                                        foreach ($answer_options as $okey => $ovalue) {
                                                                           ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <input type="text" name="answer_option[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id;?>]" value="<?=$ovalue->fvf_sub_field_option_name;?>" class="form-control" style="width: 96%;float: left;">
                                                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" data-id="<?=$ovalue->fvf_sub_field_option_id;?>"></i>
                                                                                </td>
                                                                            </tr>
                                                                       <?php
                                                                        }
                                                                    }else{
                                                                    ?>
                                                                    <tr>
                                                                        <td>
                                                                            <input type="text" name="answer_option[<?=$fvalue->fvf_sub_field_id?>][]" value="" class="form-control" style="width: 96%;float: left;">
                                                                        </td>
                                                                    </tr>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                    
                                                                </tbody>
                                                            </table>
                                                            <div class="col-md-12 ml-3 mt-3">
                                                                <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="dropdownOptionTable" >Add New Value</strong>
                                                                <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php endif;?>

                                                    <?php if($fvalue->fvf_sub_field_type == 'Radio'):?>
                                                  <!--   <div id="RadioOption_<?=$fvalue->fvf_sub_field_id?>" class="Radio">
                                                        <div id="RadioCheckboxes" class="col-md-12">
                                                            <table class="table table-bordered" id="radioOptionTable">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Radio value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                        if(count($answer_options) > 0 && $fvalue->fvf_sub_field_type == 'Radio'){
                                                                            foreach ($answer_options as $okey => $ovalue) {
                                                                               ?>
                                                                                <tr>
                                                                                    <td>
                                                                                        <input type="text" name="answer_option[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id;?>]" value="<?=$ovalue->fvf_sub_field_option_name;?>" class="form-control" style="width: 96%;float: left;">
                                                                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" data-id="<?=$ovalue->fvf_sub_field_option_id;?>"></i>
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
                                                    </div> -->
                                                    <div id="RadioOption_<?=$fvalue->fvf_sub_field_id?>" class="Radio">
                                                        <div id="RadioCheckboxes" class="col-md-12">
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
                                                                        if(count($answer_options) > 0 && $fvalue->fvf_sub_field_type == 'Radio'){
                                                                            foreach ($answer_options as $okey => $ovalue) {
                                                                               ?>
                                                                                <tr>
                                                                                    <td>
                                                                                        <input type="text" name="answer_option[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id;?>]" value="<?=$ovalue->fvf_sub_field_option_name;?>" class="form-control">
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="text" name="ans_option_value[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id;?>]" value="<?=$ovalue->fvf_sub_field_option_value;?>" class="form-control ml-2">
                                                                                    </td>
                                                                                    <td style="width: 250px">
                                                                                    <input class="form-control m-input" type="file" type="file" accept="image/*"  name="ans_option_image[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id;?>]" id="ans_option_image[<?=$fvalue->fvf_sub_field_id?>][<?=$ovalue->fvf_sub_field_option_id;?>]" onchange="loadFile('<?=$fvalue->fvf_sub_field_id?>','<?= $ovalue->fvf_sub_field_option_id?>')" value=''>
                                                                                        <?php 
                                                                                            if(isset($ovalue) && $ovalue->fvf_sub_field_option_image){
                                                                                            $fvf_sub_field_option_image_name = $ovalue->fvf_sub_field_option_image;
                                                                                            $fvf_sub_field_option_image = site_url().'uploads/form_via_form/option_image/'.$ovalue->fvf_sub_field_option_image;
                                                                                        ?>
                                                                                            <i style="float: right;cursor: pointer; padding-top:10px; display:block;" title="Remove Image" class="fa fa-close ml-3" name="removeimg[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" id="removeimg[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" onclick="removeimg('<?=$fvalue->fvf_sub_field_id?>', '<?= $ovalue->fvf_sub_field_option_id?>','<?=$fvf_sub_field_option_image_name?>')" data-rel="radioOptionTable"></i>


                                                                                            <img style="padding-top:8px;" id="imagepreview[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" name="imagepreview[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" src="<?=$fvf_sub_field_option_image;?>" value="" class="imagepreview"  alt="" width="150" height="150">
                                                                                            
                                                                                        <?php }else{ ?>
                                                                                               <i style="float: right;cursor: pointer; padding-top:10px; display:none;" class="fa fa-close ml-3" name="removeimg[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" id="removeimg[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" 
                                                                                              onclick="removeimg('<?=$fvalue->fvf_sub_field_id?>', '<?= $ovalue->fvf_sub_field_option_id?>','<?= $fvf_sub_field_option_image?>')"
                                                                                                data-rel="radioOptionTable"></i>
                                                                                               <img style="padding-top:8px;" id="imagepreview[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" name="imagepreview[<?=$fvalue->fvf_sub_field_id?>][<?= $ovalue->fvf_sub_field_option_id?>]" value="" class="imagepreview"  alt="" />

                                                                                        <?php } ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id?>]" class="form-control IsNotOkFlag" <?=($ovalue->is_notok_flag) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                                                        </div>


                                                                                        <div style="margin-left: 10px;float: left;">
                                                                                            <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id?>]" class="form-control" <?=($ovalue->is_option_remark_required) ? "checked": ''; ?> style="width: 20px;height: 20px;" class="form-control dataFlag">
                                                                                        </div>
                                                                                        <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="radioOptionTable" data-id="<?=$ovalue->fvf_sub_field_option_id;?>"></i>
                                                                               <div style="margin-left: 10px;float: left;">
                                                                                      <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id?>]" class="form-control enableColorCodeFlag" <?=($ovalue->enable_color_code_flag) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                                                              </div>

                                                                              <div style="padding-top: 10px;margin-left: 10px;float: left;">
                                                                                    <span>Select Color  </span>&nbsp; <br>
                                                                                    <input type="color" id="favcolor" name="is_color_flag[<?=$fvalue->fvf_sub_field_id?>][<?="id".$ovalue->fvf_sub_field_option_id?>]"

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

                                                    <!-- New types -->

                                                    <?php if($fvalue->fvf_sub_field_type == 'Scoring'):?>
                                                    <div id="ScoringOption_<?=$fvalue->fvf_sub_field_id?>" class="Scoring">
                                                        <div id="ScoringDiv" class="row col-md-12 ml-2">
                                                            <div class="col-md-4">
                                                                <label class="form-label">Min Score<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range[<?=$fvalue->fvf_sub_field_id?>]" value="<?=$fvalue->scoring_min_range;?>">
                                                            </div>
                                                            <div class="col-md-4"> 
                                                                <label class="form-label">Max Score<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range[<?=$fvalue->fvf_sub_field_id?>]" value="<?=$fvalue->scoring_max_range;?>">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label">Step Range<span id="alert">*</span></label>
                                                                <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_step_range[<?=$fvalue->fvf_sub_field_id?>]" value="<?=$fvalue->scoring_step_range;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 ml-3 mt-3">
                                                            <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                                        </div>
                                                    </div>
                                                    <?php endif;?>
                                                    <?php if($fvalue->fvf_sub_field_type == 'Resource'):?>
                                                    <div id="resourceOption_<?=$fvalue->fvf_sub_field_id?>" class="Resource">
                                                        <div class="form-group m-form__group row ml-3">
                                                            <label class="form-label">Resources</label>
                                                            <select class="form-control m-select2" id="question_resources" name="question_resources[<?=$fvalue->fvf_sub_field_id?>][]" multiple="" style="width: 100%;">
                                                                <option value="">---Select Resource---</option>
                                                                <?php foreach ($resource_list as $key => $resvalue) {
                                                                    if(in_array($resvalue->location_id, explode(',', $fvalue->question_resources))) {
                                                                        $selected = "selected";
                                                                    }else{
                                                                        $selected = "";
                                                                    }
                                                                ?>

                                                                <option value="<?=$resvalue->location_id;?>" <?=$selected;?>><?=$resvalue->location_name;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12 ml-3 mt-3">
                                                            <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                                        </div>
                                                    </div>
                                                    <?php endif;?>
                                                    <?php if($fvalue->fvf_sub_field_type == 'Material'):?>
                                                        <div id="materialOption_<?=$fvalue->fvf_sub_field_id?>" class="Material">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <input type="checkbox" name="is_value[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=($fvalue->is_value == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is value&nbsp;&nbsp;&nbsp;
                                                            </div>
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">Material</label>
                                                                <select class="form-control m-select2" id="question_material" name="question_material[<?=$fvalue->fvf_sub_field_id?>][]" multiple="" style="width: 100%;">
                                                                    <option value="">---Select Material---</option>
                                                                    <?php foreach ($material_list as $mkey => $mvalue) {
                                                                        if(in_array($mvalue->material_id, explode(',', $fvalue->question_material))) {
                                                                            $selected = "selected";
                                                                        }else{
                                                                            $selected = "";
                                                                        }
                                                                    ?>
                                                                    <option value="<?=$mvalue->material_id;?>" <?=$selected;?>><?=$mvalue->material_name;?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-12 ml-3 mt-3">
                                                                <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                                            </div>
                                                        </div>
                                                    <?php endif;?>
                                                    <?php if($fvalue->fvf_sub_field_type == 'User'):?>
                                                        <div id="userOption_<?=$fvalue->fvf_sub_field_id?>" class="User">
                                                            <div class="form-group m-form__group row ml-3">
                                                                <label class="form-label">User</label>
                                                                <select class="form-control m-select2" id="question_user" name="question_user[<?=$fvalue->fvf_sub_field_id?>][]" multiple="" style="width: 100%;">
                                                                    <option value="">---Select User---</option>
                                                                    <?php foreach ($company_user_list as $ukey => $uvalue) {
                                                                        if(in_array($uvalue->user_id, explode(',', $fvalue->question_user))) {
                                                                            $uselected = "selected";
                                                                        }else{
                                                                            $uselected = "";
                                                                        }
                                                                    ?>
                                                                    <option value="<?=$uvalue->user_id;?>" <?=$uselected;?>><?=$uvalue->firstname.' '.$uvalue->lastname;?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-12 ml-3 mt-3">
                                                                <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                                            </div>
                                                        </div>
                                                    <?php endif;?>
                                                    





                                                   
                                                    <!-- Linked option code_added -->
                                                    <?php if($fvalue->fvf_sub_field_type == 'Linked'): ?>

                                                            <div id="linkedOption_<?=$fvalue->fvf_sub_field_id?>" class="Linked linkedOptionClass">
                                                                <div class="row col-md-12">
                                                                    <div class="col-md-4">
                                                                        <label class="form-label">Modules</label>
                                                                        <select class="form-control m-select2 linked_modules" name="linked_module_id[<?=$fvalue->fvf_sub_field_id?>]" style="width: 100%;" onchange="return linkedModulesChanged(this)">
                                                                            <option value="">---Select Module---</option>
                                                                            <?php foreach ($fvf_modules as $ukey => $mvalue) {
                                                                                if($fvalue->linked_module_id == $mvalue->module_id) {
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
                                                                        <select class="form-control m-select2 linked_checksheets" name="linked_checksheet_id[<?=$fvalue->fvf_sub_field_id?>]" style="width: 100%;">
                                                                            <option value="">---Select Checksheet---</option>
                                                                            <?php foreach ($forms as $ukey => $mvalue) { ?>
                                                                            <option value="<?=$mvalue->fvf_main_form_id;?>" selected><?=$mvalue->fvf_main_form_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label">Subform Questions</label>
                                                                        <select class="form-control m-select2 linked_questions" name="linked_question_id[<?=$fvalue->fvf_sub_field_id?>][]" multiple style="width: 100%;">
                                                                            <option value="">---Select Question---</option>
                                                                            <?php foreach ($questions as $ukey => $mvalue) { ?>
                                                                            <option value="<?=$mvalue->fvf_sub_field_id;?>" selected><?=$mvalue->fvf_sub_field_name;?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4 mt-2">
                                                                        <label class="form-label">Range</label>
                                                                        <select class="form-control m-select2 linked_ranges" name="linked_range_type[<?=$fvalue->fvf_sub_field_id?>]" style="width: 100%;">
                                                                            <option value="all" <?=$fvalue->linked_range_type == 'all' ? 'selected' : '';?>>All</option>
                                                                            <option value="today" <?=$fvalue->linked_range_type == 'today' ? 'selected' : '';?>>Today's</option>
                                                                            <option value="week" <?=$fvalue->linked_range_type == 'week' ? 'selected' : '';?>>Week</option>
                                                                            <option value="month" <?=$fvalue->linked_range_type == 'month' ? 'selected' : '';?>>Month</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif;?>
                                                        
                                                        <!-- code_added -->
                                
                                                      <?php if($fvalue->fvf_sub_field_type == 'SpecialBarcode'):?>
                                                        <div id="specialBarcodeOption_<?=$fvalue->fvf_sub_field_id?>" class="SpecialBarcode specialBarcodeOptionClass">
                                                            <div class="row col-md-12">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Modules</label>
                                                                    <select class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id[<?=$fvalue->fvf_sub_field_id?>]" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                                                                        <option value="">---Select Module---</option>
                                                                        <?php foreach ($fvf_modules as $ukey => $mvalue) { 
                                                                            if($fvalue->special_barcode_module_id == $mvalue->module_id) {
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
                                                                    <select class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id[<?=$fvalue->fvf_sub_field_id?>]" style="width: 100%;">
                                                                        <option value="">---Select Checksheet---</option>
                                                                        <?php foreach ($special_barcode_forms as $ukey => $mvalue) { ?>
                                                                        <option value="<?=$mvalue->fvf_main_form_id;?>" selected><?=$mvalue->fvf_main_form_name;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <!-- <div class="col-md-4"> 
                                                                    <label class="form-label">Sub forms</label>
                                                                    <select class="form-control m-select2 special_barcode_subform" name="special_barcode_subform_id[<?=$fvalue->fvf_sub_field_id?>]" style="width: 100%;">
                                                                        <option value="">--Select sub-forms</option>
                                                                        <?php foreach ($special_barcode_subforms as $ukey => $mvalue) { ?>
                                                                        <option value="<?=$mvalue->fvf_sub_form_id;?>" selected><?=$mvalue->fvf_sub_form_name;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div> -->
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Questions</label>
                                                                    <select class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[<?=$fvalue->fvf_sub_field_id?>]" style="width: 100%;">
                                                                        <option value="">---Select Question---</option>
                                                                        <?php foreach ($special_barcode_questions as $ukey => $mvalue) { ?>
                                                                        <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4 mt-3">
                                                                    <label class="form-label">Parameters</label>
                                                                    <select class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[<?=$fvalue->fvf_sub_field_id?>][]" multiple style="width: 100%;">
                                                                        <option value="">---Select Parameters---</option>
                                                                        <?php foreach ($special_barcode_parameters as $ukey => $mvalue) { ?>
                                                                        <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 ml-3 mt-3">
                                                                <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                                            </div>
                                                        </div>
                                                    <?php endif;?>

                                                    <!-- end -->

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
                                                        <input class="form-control m-input" type="text" value="<?=isset($fvalue) ? $fvalue->fvf_sub_field_info : '';?>" name="question_info[<?=$fvalue->fvf_sub_field_id?>]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Maximum Question Number
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="<?=isset($fvalue) ? $fvalue->fvf_max_question_number : '';?>" name="fvf_max_question_number[<?=$fvalue->fvf_sub_field_id?>]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Masking
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="<?=isset($fvalue) ? $fvalue->fvf_sub_field_mask_name : '';?>" name="question_mask[<?=$fvalue->fvf_sub_field_id?>]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Tag Name
                                                        </label>
                                                        <select class="form-control" id="global_tag_id" name="global_tag_id[<?=$fvalue->fvf_sub_field_id?>]">
                                                            <option value="">---Select Tag---</option>
                                                            <?php
                                                            foreach ($globaltag_list as $key => $value) {?>
                                                            <option value="<?=$value->global_tag_id;?>" <?=$fvalue->global_tag_id == $value->global_tag_id ? 'selected' : '';?>><?=$value->global_tag_name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            NC Label
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="<?=isset($fvalue) ? $fvalue->fvf_sub_field_nc_name : '';?>" name="question_nc[<?=$fvalue->fvf_sub_field_id?>]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Image
                                                        </label>
                                                        <input class="form-control m-input" type="file" value="" name="question_image[<?=$fvalue->fvf_sub_field_id?>]" onchange="readImageUpload(this);">
                                                        <img id="imagepreview" src="" alt="" />

                                                        <?php if(isset($fvalue) && $fvalue->fvf_sub_field_image != ""){ 
                                                            $question_image = site_url().FVF_QUESTION_IMAGE_PATH.$fvalue->fvf_sub_field_image;
                                                        ?>
                                                            <img style="border: 1px solid black;" src="<?=$question_image;?>" width="100" height="100">
                                                        <?php } ?>
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <input type="checkbox" name="is_critical_point_mapping[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->is_critical_point_mapping == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;">&nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="show_external_view_flag[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=($fvalue->show_external_view_flag == 1) ? "checked": ''; ?> class="show_external_view_flag" style="width: 18px;height: 18px;" >&nbsp; Show external view &nbsp;&nbsp;&nbsp;

                                                      <!--   <input type="checkbox" name="is_nc_flag[<?=$fvalue->fvf_sub_field_id?>]" class="ml-2" value="1" <?=($fvalue->is_nc_flag == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;">&nbsp; Is NC Flag -->
                                                      <!--   <input type="checkbox" name="is_answer_image[<?=$fvalue->fvf_sub_field_id?>]" class="ml-2" value="1" <?=($fvalue->is_answer_image == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;">&nbsp; Is Answer Image -->
                                                      <!--   <input type="checkbox" name="is_answer_remark[<?=$fvalue->fvf_sub_field_id?>]" class="ml-2" value="1" <?=($fvalue->is_answer_remark == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;">&nbsp; Is Answer Remark -->
                                                        <input type="checkbox" class="ml-2" name="image_attachment[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->image_attachment == 1) ? "checked": ''; ?> id="image_attachment" style="width: 18px;height: 18px;" >&nbsp; Enable Image Attachment &nbsp;&nbsp;&nbsp;
                                                        <span class="mandatory_image" <?=(isset($fvalue) && $fvalue->image_attachment == 1) ? 'style="display: block;"' : 'style="display: none;"' ?> >
                                                        <input type="checkbox" class="ml-2" name="image_attachment_mandatory[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->image_attachment_mandatory == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;" >&nbsp; Image Attachment Mandatory &nbsp;&nbsp;&nbsp;
                                                        </span>
                                                    </div>
                                                     <div class="form-group m-form__group row externalViewOptions" style="<?=($fvalue->show_external_view_flag == 1) ? 'display: block' : 'display: none'?>">
                                                        <input type="checkbox" name="is_answer_remark[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->is_answer_remark == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;" >&nbsp; Remark&nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_nc_flag[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->is_nc_flag == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;" >&nbsp; NC &nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_improvement[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->is_improvement == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;" >&nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_rnc[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->is_rnc == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;" >&nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_task_completion_image_required[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->is_task_completion_image_required == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;" >&nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_dynamic_completion_date[<?=$fvalue->fvf_sub_field_id?>]" value="1" <?=(isset($fvalue) && $fvalue->is_dynamic_completion_date == 1) ? "checked": ''; ?> style="width: 18px;height: 18px;" >&nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                                    </div>
                                                </div>                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group m-form__group row">
                                        <input class="form-control m-input questionName" type="text" value="<?=$fvalue->fvf_sub_field_name?>" id="example-email-input" name="question_name_edit[<?=$fvalue->fvf_sub_field_id?>]" required="" placeholder="Question Name">
                                        <div style="margin-left: 10px;">
                                            <span>Is Repeat</span>&nbsp;<input type="checkbox" name="is_repeat_question[<?=$fvalue->fvf_sub_field_id?>]" class="form-control IsRepeatClass" <?=($fvalue->is_repeat_question) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                        </div>

                                        <div style="margin-left: 10px;">
                                            <span>Display In-QR</span>&nbsp;<input type="checkbox" name="is_displayIn_QR[<?=$fvalue->fvf_sub_field_id?>]" class="form-control IsDisplayQRClass" <?=($fvalue->is_displayIn_QR) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                        </div>

                                        <span class="btn btn-secondary removeQuestion" data-rel="<?=$fvalue->fvf_sub_field_id?>"><i class="la la-minus"></i></span>
                                        <span class="btn btn-secondary questionInfo" data-rel="<?=$fvalue->fvf_sub_field_id?>"><i class="fa fa-info"></i></span>
                                        <?php if($fvalue->fvf_sub_field_type == "Dropdown"){?>
                                        <a href="<?=site_url();?>admin/formviaform/sub/option/question/add/<?=$fvalue->fvf_sub_field_id;?>" class="btn btn-primary ml-4">Add Dropdown Question</a>
                                        <?php } ?>
                                    </div>
                                    <div class="form-group m-form__group row">
                                        <div class="radio-inline">
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Date" <?= ($fvalue->fvf_sub_field_type == 'Date') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'Date') ? site_url().'assets/image_used/date_blue.svg' : site_url().'assets/image_used/date_black.svg'; ?>"  /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="DateTime" <?= ($fvalue->fvf_sub_field_type == 'DateTime') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'DateTime') ? site_url().'assets/image_used/datetime_blue.png' : site_url().'assets/image_used/datetime_black.png'; ?>"  /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="no_answer_type" <?= ($fvalue->fvf_sub_field_type == 'no_answer_type') ? 'checked' : '';?> >
                                                <span><img title="No Answer" src="<?= ($fvalue->fvf_sub_field_type == 'no_answer_type') ? site_url().'assets/image_used/NoAnswer_Blue.png' : site_url().'assets/image_used/NoAnswer.png'; ?>"  /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Checkbox" <?= ($fvalue->fvf_sub_field_type == 'Checkbox') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'Checkbox') ? site_url().'assets/image_used/check-box_blue.svg' : site_url().'assets/image_used/check-box_black.svg'; ?>" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Dropdown" <?= ($fvalue->fvf_sub_field_type == 'Dropdown') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'Dropdown') ? site_url().'assets/image_used/drodown_blue.svg' : site_url().'assets/image_used/drodown_black.svg'; ?>" /></span>
                                            </label>    
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Number" <?= ($fvalue->fvf_sub_field_type == 'Number') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'Number') ? site_url().'assets/image_used/number_blue.svg' : site_url().'assets/image_used/number_black.svg'; ?>" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Textbox" <?= ($fvalue->fvf_sub_field_type == 'Textbox') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'Textbox') ? site_url().'assets/image_used/texr_blue.svg' : site_url().'assets/image_used/texr_black.svg'; ?>" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Radio" <?= ($fvalue->fvf_sub_field_type == 'Radio') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'Radio') ? site_url().'assets/image_used/radiobutton_blue.svg' : site_url().'assets/image_used/radiobutton_black.svg'; ?>" /></span>
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Scoring" <?= ($fvalue->fvf_sub_field_type == 'Scoring') ? 'checked' : '';?> >
                                                <span><img title="Score" src="<?= ($fvalue->fvf_sub_field_type == 'Scoring') ? site_url().'assets/image_used/slider_blue.svg' : site_url().'assets/image_used/slider_black.svg'; ?>" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Resource" <?= ($fvalue->fvf_sub_field_type == 'Resource') ? 'checked' : '';?> >
                                                <span><img src="<?= ($fvalue->fvf_sub_field_type == 'Resource') ? site_url().'assets/image_used/resources_blue.svg' : site_url().'assets/image_used/resources_black.svg'; ?>" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Material" <?= ($fvalue->fvf_sub_field_type == 'Material') ? 'checked' : '';?> >
                                                <span><img title="Material" src="<?= ($fvalue->fvf_sub_field_type == 'Material') ? site_url().'assets/image_used/Material_Blue.png' : site_url().'assets/image_used/Material.png'; ?>" /></span>
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="User" <?= ($fvalue->fvf_sub_field_type == 'User') ? 'checked' : '';?> >
                                                <span><img title="User" src="<?= ($fvalue->fvf_sub_field_type == 'User') ? site_url().'assets/image_used/Users_Blue.png' : site_url().'assets/image_used/Users.png'; ?>" /></span>
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Attachment" <?= ($fvalue->fvf_sub_field_type == 'Attachment') ? 'checked' : '';?> >
                                                <span><img title="Attachment" src="<?= ($fvalue->fvf_sub_field_type == 'Attachment') ? site_url().'assets/image_used/attachment_blue.png' : site_url().'assets/image_used/attachment.png'; ?>"  /></span>
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="QrBarCode" <?= ($fvalue->fvf_sub_field_type == 'QrBarCode') ? 'checked' : '';?> >
                                                <span><img title="QR/Bar code" src="<?= ($fvalue->fvf_sub_field_type == 'QrBarCode') ? site_url().'assets/image_used/qrbarcode_blue.png' : site_url().'assets/image_used/qrbarcode.png'; ?>"  /></span>
                                            </label>
                                            
                                            <label class="radio">
                                                    <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="Linked" <?= ($fvalue->fvf_sub_field_type == 'Linked') ? 'checked' : '';?> >
                                                    <span><img title="Linked" src="<?= ($fvalue->fvf_sub_field_type == 'Linked') ? site_url().'assets/image_used/linked_blue.png' : site_url().'assets/image_used/linked.png'; ?>" /></span>
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="answer_type_edit[<?=$fvalue->fvf_sub_field_id?>]" value="SpecialBarcode" <?= ($fvalue->fvf_sub_field_type == 'SpecialBarcode') ? 'checked' : '';?> >
                                                <span><img title="SpecialBarcode" src="<?= ($fvalue->fvf_sub_field_type == 'SpecialBarcode') ? site_url().'assets/image_used/special_barcode_blue.png' : site_url().'assets/image_used/special_barcode.png'; ?>" /></span>
                                            </label>

                                        </div>
                                    </div>
                                </div>
                                <?php
                            }?>
                            </div><?php 
                        }else{?>
                            <div class="creationSection" id="">
                                <div>
                                    <span class="btn btn-secondary addQuestion"><i class="la la-plus"></i></span>
                                </div>
                                <div class="innerElements" id="innerElements_1">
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
                                                        <input class="form-control m-input" type="text" value="" name="question_info[1]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Maximum Question Number
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="fvf_max_question_number[1]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Masking
                                                        </label>
                                                        <input class="form-control m-input" type="text" value="" name="question_mask[1]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Tag Name
                                                        </label>
                                                        <select class="form-control" id="global_tag_id" name="global_tag_id[1]">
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
                                                        <input class="form-control m-input" type="text" value="" name="question_nc[1]">
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <label for="example-email-input" class="form-label">
                                                            Question Image
                                                        </label>
                                                        <input class="form-control m-input" type="file" value="" name="question_image[1]" onchange="readImageUpload(this);">
                                                        <img id="imagepreview" src="" alt="" />

                                                        <?php if(isset($fvalue) && $fvalue->fvf_sub_field_image != ""){ 
                                                            $question_image = site_url().FVF_QUESTION_IMAGE_PATH.$fvalue->fvf_sub_field_image;
                                                        ?>
                                                            <img style="border: 1px solid black;" src="<?=$question_image;?>" width="100" height="100">
                                                        <?php } ?>
                                                    </div>
                                                    <div class="form-group m-form__group row">
                                                        <input type="checkbox" name="is_critical_point_mapping[1]" value="1" style="width: 18px;height: 18px;">&nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                                                    <!--     <input type="checkbox" name="is_nc_flag[1]" class="ml-2" value="1" style="width: 18px;height: 18px;">&nbsp; Is NC Flag
                                                        <input type="checkbox" name="is_answer_image[1]" class="ml-2" value="1"  style="width: 18px;height: 18px;">&nbsp; Is Answer Image -->
                                                        <input type="checkbox" name="show_external_view_flag[1]" value="1" class="show_external_view_flag" style="width: 18px;height: 18px;" >&nbsp; Show external view &nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" class="ml-2" name="image_attachment[1]" value="1" id="image_attachment" style="width: 18px;height: 18px;" >&nbsp; Enable Image Attachment &nbsp;&nbsp;&nbsp;
                                                        <span class="mandatory_image" style="display: none;" >
                                                        <input type="checkbox" class="ml-2" name="image_attachment_mandatory[1]" value="1" style="width: 18px;height: 18px;" >&nbsp; Image Attachment Mandatory &nbsp;&nbsp;&nbsp;
                                                        </span>
                                                    </div>
                                                    <div class="form-group m-form__group row externalViewOptions" style="display: none;">
                                                        <input type="checkbox" name="is_answer_remark[1]" value="1" style="width: 18px;height: 18px;">&nbsp; Remark&nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_nc_flag[1]" value="1" style="width: 18px;height: 18px;">&nbsp; NC &nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_improvement[1]" value="1" style="width: 18px;height: 18px;">&nbsp; Improvement &nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_rnc[1]" value="1" style="width: 18px;height: 18px;">&nbsp; RNC&nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_task_completion_image_required[1]" value="1" style="width: 18px;height: 18px;">&nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                                                        <input type="checkbox" name="is_dynamic_completion_date[1]" value="1" style="width: 18px;height: 18px;">&nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                                                    </div>
                                                </div>                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group m-form__group row">
                                        <input class="form-control m-input questionName" type="text" value="" id="example-email-input" name="question_name[1]" required="" placeholder="Question Name">
                                        <div style="margin-left: 10px;">
                                            <span>Is Repeat</span>&nbsp;<input type="checkbox" name="is_repeat_question[1]" class="form-control IsRepeatClass" style="width: 20px;height: 20px;">
                                        </div>
                                        <div style="margin-left: 10px;">
                                            <span>Display In-QR</span>&nbsp;<input type="checkbox" name="is_displayIn_QR[1]" class="form-control IsDisplayQRClass" style="width: 20px;height: 20px;">
                                        </div>
                                        <span class="btn btn-secondary removeQuestion"><i class="la la-minus"></i></span>
                                        <span class="btn btn-secondary questionInfo"><i class="fa fa-info"></i></span>
                                    </div>
                                    <div class="form-group m-form__group row">
                                        <div class="radio-inline">
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Date" checked >
                                                <span><img src="<?=site_url();?>assets/image_used/date_blue.svg" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="DateTime" >
                                                <span><img src="<?=site_url();?>assets/image_used/datetime_black.png" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="no_answer_type">
                                                <span><img title="No Answer" src="<?=site_url()?>assets/image_used/NoAnswer.png"  /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Checkbox" >
                                                <span><img src="<?=site_url();?>assets/image_used/check-box_black.svg" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Dropdown" >
                                                <span><img src="<?=site_url();?>assets/image_used/drodown_black.svg" /></span>
                                            </label>    
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Number" >
                                                <span><img src="<?=site_url();?>assets/image_used/number_black.svg" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Textbox" >
                                                <span><img src="<?=site_url();?>assets/image_used/texr_black.svg" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Radio" >
                                                <span><img src="<?=site_url();?>assets/image_used/radiobutton_black.svg" /></span>
                                            </label>
                                            
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Scoring" >
                                                <span><img title="Score" src="<?=site_url();?>assets/image_used/slider_black.svg" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Resource" >
                                                <span><img src="<?= site_url().'assets/image_used/resources_black.svg'; ?>" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Material" >
                                                <span><img title="Material" src="<?= site_url().'assets/image_used/Material.png'; ?>" /></span>
                                            </label>
                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="User" >
                                                <span><img title="User" src="<?= site_url().'assets/image_used/Users.png'; ?>" /></span>
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="Attachment">
                                                <span><img title="Attachment" src="<?=site_url()?>assets/image_used/attachment.png"  /></span>
                                            </label>

                                            <label class="radio">
                                                <input type="radio" name="answer_type[1][1]" value="QrBarCode" >
                                                <span><img title="Qr/Bar Code" src="<?=site_url();?>assets/image_used/qrbarcode.png" /></span>
                                            </label>
                                            
                                            <!--Linked option code_added -->
                                            <label class="radio">
                                            <input type="radio" name="answer_type[1][1]" value="Linked" >
                                            <span><img title="Linked" src="<?= site_url().'assets/image_used/linked.png'; ?>" /></span>
                                            </label>
                                            
                                            <!-----code_added------>


                                            <label class="radio">
                                                <input type="radio" name="answer_type[1]" value="SpecialBarcode" >
                                                <span><img title="SpecialBarcode" src="<?= site_url().'assets/image_used/special_barcode.png'; ?>" /></span>
                                            </label>

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <?php
                        }?>

                        <div id="QuestionOptions" style="display: none;">

                            <div id="RadioOption">
                                <div id="RadioCheckboxes" class="col-md-12">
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
                                    <!-- <table class="table table-bordered" id="radioOptionTable">
                                        <thead>
                                            <tr>
                                                <th>Radio value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <tr>
                                                <td>
                                                    <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="radioOptionTable" ></i>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table> -->
                                    <div class="col-md-12 ml-3 mt-3">
                                        <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="radioOptionTable" >Add New Value</strong>
                                        <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                    </div>
                                </div>
                            </div>

                            <div id="DropdownOption">
                                <div id="DropdownDiv" class="col-md-12 ml-2">
                                    <table class="table table-bordered" id="dropdownOptionTable">
                                        <thead>
                                            <tr>
                                                <th>Dropdown value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <tr>
                                                <td>
                                                    <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="dropdownOptionTable" ></i>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="col-md-12 ml-3 mt-3">
                                        <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="dropdownOptionTable" >Add New Value</strong>
                                        <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                    </div>
                                </div>
                            </div>

                            <div id="CheckboxOption">
                                <div id="CheckboxDiv" class="col-md-12 ml-2">
                                    <table class="table table-bordered" id="checkboxOptionTable">
                                        <thead>
                                            <tr>
                                                <th>Checkbox value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                            <tr>
                                                <td>
                                                    <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="checkboxOptionTable" ></i>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="col-md-12 ml-3 mt-3">
                                        <strong style="text-decoration: underline;cursor: pointer;" class="cloneTableRow" data-rel="checkboxOptionTable" >Add New Value</strong>
                                        <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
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
                                <div class="col-md-12 ml-3 mt-3">
                                    <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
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
                                <div class="col-md-12 ml-3 mt-3">
                                    <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                </div>
                            </div>

                            <div id="materialOption">
                                <div class="form-group m-form__group row ml-3">
                                    <input type="checkbox" name="is_value[]" value="1" style="height:20px;width: 20px;">&nbsp; Is value&nbsp;&nbsp;&nbsp;
                                </div>
                                <div class="form-group m-form__group row ml-3">
                                    <label class="form-label">Material</label>
                                    <select class="form-control m-select2" id="question_material" name="question_material[]" multiple="" style="width: 100%;">
                                        <option value="">---Select Material---</option>
                                        <?php foreach ($material_list as $mkey => $mvalue) {
                                            if(isset($edit_data) && $edit_data->question_material && in_array($mvalue->material_id, explode(',', $edit_data->question_material))) {
                                                $selected = "selected";
                                            }else{
                                                $selected = "";
                                            }
                                        ?>
                                        <option value="<?=$mvalue->material_id;?>" <?=$selected;?>><?=$mvalue->material_name;?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-12 ml-3 mt-3">
                                    <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                </div>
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
                                        <option value="<?=$uvalue->user_id;?>" <?=$selected;?>><?=$uvalue->firstname.' '.$uvalue->lastname;?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-12 ml-3 mt-3">
                                    <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                </div>
                            </div>
                            

                            <!-- Linked option code_added -->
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
                                    <label class="form-label">Subform Questions</label>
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
                                    </select>
                                </div>
                            </div>
                          </div>
                          <!-- code_added -->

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
                                    <!-- <div class="col-md-4"> 
                                        <label class="form-label">Sub forms</label>
                                        <select class="form-control m-select2 special_barcode_subform" name="special_barcode_subform_id[]" style="width: 100%;">
                                            <option value="">--Select sub-forms</option>
                                        </select>
                                    </div> -->
                                    <div class="col-md-4">
                                        <label class="form-label">Questions</label>
                                        <select class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[]" style="width: 100%;">
                                        </select>
                                    </div>
                                    <div class="col-md-4 mt-3">
                                        <label class="form-label">Parameters</label>
                                        <select class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[]" multiple style="width: 100%;">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12 ml-3 mt-3">
                                    <!-- <button type="button" class="model_close close btn btn-success" data-dismiss="modal">Update</button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="<?=site_url();?>admin/formviaform/sub/field/create/<?=$fvf_sub_form_id;?>" class="btn btn-secondary"> Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12" style="margin-bottom: 20px;text-align: right;">
            <a href="<?=site_url();?>admin/formviaform/sub/field/orderchange/<?=$fvf_sub_form_id;?>" class="btn btn-primary">Change Preview</a>
            &nbsp;<a href="<?=site_url();?>admin/formviaform/question/reportflow/subform/<?=$fvf_sub_form_id;?>" class="btn btn-primary">Assign Report flow</a>
        </div>
    </div>
    
</div>
      
<!-- Section Cloning -->
<div id="cloneQuestionInfo" style="display: none;">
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
                        Maximum Question Number
                    </label>
                    <input class="form-control m-input" type="text" value="" name="fvf_max_question_number">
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
                    <select class="form-control" id="global_tag_id" name="global_tag_id[1]">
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
                    <input class="form-control m-input" type="text" value="" name="question_nc">
                </div>
                <div class="form-group m-form__group row">
                    <label for="example-email-input" class="form-label">
                        Question Image
                    </label>
                    <input class="form-control m-input" type="file" value="" name="question_image" onchange="readImageUpload(this);">
                    <img id="imagepreview" src="" alt="" />
                </div>
                <div class="form-group m-form__group row">
                    <input type="checkbox" name="is_critical_point_mapping" value="1" style="width: 18px;height: 18px;">&nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                    <input type="checkbox"  name="show_external_view_flag" value="1" style="width: 18px;height: 18px;" class="show_external_view_flag">&nbsp; Show external view &nbsp;&nbsp;&nbsp;
                   <!--  <input type="checkbox" name="is_nc_flag[1]" class="ml-2" value="1" style="width: 18px;height: 18px;">&nbsp; Is NC Flag
                    <input type="checkbox" name="is_answer_image[1]" class="ml-2" value="1"  style="width: 18px;height: 18px;">&nbsp; Is Answer Image -->
                    <input type="checkbox" name="image_attachment" class="ml-2" value="1" id="image_attachment" style="width: 18px;height: 18px;">&nbsp; Enable Image Attachment &nbsp;&nbsp;&nbsp;
                    <span class="mandatory_image" style="display: none;">
                        <input type="checkbox" name="image_attachment_mandatory" class="ml-2" value="1" style="width: 18px;height: 18px;">&nbsp; Image Attachment Mandatory &nbsp;&nbsp;&nbsp;
                    </span>
                </div>
                <div class="form-group m-form__group row externalViewOptions" style="display: none;">
                    <input type="checkbox" name="is_answer_remark" value="1" style="width: 18px;height: 18px;" >&nbsp; Remark&nbsp;&nbsp;&nbsp;
                    <input type="checkbox" name="is_nc_flag" value="1" style="width: 18px;height: 18px;">&nbsp; NC &nbsp;&nbsp;&nbsp;
                    <input type="checkbox" name="is_improvement" value="1" style="width: 18px;height: 18px;">&nbsp; Improvement &nbsp;&nbsp;&nbsp;
                    <input type="checkbox" name="is_rnc" value="1" style="width: 18px;height: 18px;">&nbsp; RNC&nbsp;&nbsp;&nbsp;
                    <input type="checkbox" name="is_task_completion_image_required" value="1" style="width: 18px;height: 18px;">&nbsp; Task Completion Image Mandatory&nbsp;&nbsp;&nbsp;
                    <input type="checkbox" name="is_dynamic_completion_date" value="1" style="width: 18px;height: 18px;">&nbsp; Enable Dynamic Completion Date&nbsp;&nbsp;&nbsp;
                </div>
            </div>                
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                }
            ]
        });
    });
</script>

<script type="text/javascript">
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
</script>

<!-- New Design-->
<script type="text/javascript">
    $(document).on('click', 'input[type="radio"]', function(){
        var inputType = $(this).val();  //alert(inputType);
        if ($(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent > div').hasClass(inputType)) {
            
            $(this).parents('.innerElements').find('.hiddenTypes1 .modal').show();

            if(inputType == 'Resource'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#question_resources').select2({placeholder:'Select Resource'});    
            }

            if(inputType == 'Material'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#question_material').select2({placeholder:'Select Material'});    
            }

            if(inputType == 'User'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('#question_user').select2({placeholder:'Select User'});    
            }
            
            //Linked option code_added
            if(inputType == 'Linked'){ 
                //Linked-change
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_modules').select2({placeholder:'Select Module'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_checksheets').select2({placeholder:'Select Checksheet'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_questions').select2({placeholder:' Select Subform Question'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.linked_ranges').select2({placeholder:'Select Range'});    
            }
            //code_added

            if(inputType == 'SpecialBarcode'){
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_modules').select2({placeholder:'Select Module'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_checksheets').select2({placeholder:'Select Checksheet'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_subform').select2({placeholder:'Select Sub-form'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_questions').select2({placeholder:'Select Question'});    
                $(this).parents('.innerElements').find('.hiddenTypes1 .modalBodyContent').find('.special_barcode_parameters').select2({placeholder:'Select Parameter'}); 
            }
        }
        else{

            /*var img_url = '<?=site_url();?>assets/image_used/';
            var eleID = $('.innerElements:last').attr('id');
            var id_split = eleID.split('_');
            $(this).parents('.innerElements').find('.element_id').val(eleID);*/
            //alert("hii"); 
            var img_url = '<?=site_url();?>assets/image_used/';
            var eleID = $(this).parents('.innerElements').attr('id');
            var id_split = eleID.split('_');
            //alert(id_split);
            $(this).parents('.innerElements').find('.element_id').val(eleID);

            $(this).parents('.innerElements').find('input[value=Radio]').parent().find('img').attr('src', img_url+'radiobutton_black.svg');
            $(this).parents('.innerElements').find('input[value=Dropdown]').parent().find('img').attr('src', img_url+'drodown_black.svg');
            $(this).parents('.innerElements').find('input[value=Number]').parent().find('img').attr('src', img_url+'number_black.svg');
            $(this).parents('.innerElements').find('input[value=Textbox]').parent().find('img').attr('src', img_url+'texr_black.svg');
            $(this).parents('.innerElements').find('input[value=Date]').parent().find('img').attr('src', img_url+'date_black.svg');
            $(this).parents('.innerElements').find('input[value=DateTime]').parent().find('img').attr('src', img_url+'datetime_black.png');
            $(this).parents('.innerElements').find('input[value=no_answer_type]').parent().find('img').attr('src', img_url+'NoAnswer.png');
            $(this).parents('.innerElements').find('input[value=Checkbox]').parent().find('img').attr('src', img_url+'check-box_black.svg');
            $(this).parents('.innerElements').find('input[value=Resource]').parent().find('img').attr('src', img_url+'resources_black.svg');


            $(this).parents('.innerElements').find('input[value=Scoring]').parent().find('img').attr('src', img_url+'slider_black.svg');
            $(this).parents('.innerElements').find('input[value=Resource]').parent().find('img').attr('src', img_url+'resources_black.svg');
            $(this).parents('.innerElements').find('input[value=Material]').parent().find('img').attr('src', img_url+'Material.png');
            $(this).parents('.innerElements').find('input[value=User]').parent().find('img').attr('src', img_url+'Users.png');

            $(this).parents('.innerElements').find('input[value=Attachment]').parent().find('img').attr('src', img_url+'attachment.png');

            $(this).parents('.innerElements').find('input[value=QrBarCode]').parent().find('img').attr('src', img_url+'qrbarcode.png');
           
           //Linked option code_added
           $(this).parents('.innerElements').find('input[value=Linked]').parent().find('img').attr('src', img_url+'linked.png');
           //code_added

            $(this).parents('.innerElements').find('input[value=SpecialBarcode]').parent().find('img').attr('src', img_url+'special_barcode.png');

            if(inputType == 'Radio'){
                // $(this).parent('.radio').find('img').attr('src', img_url+'radiobutton_blue.svg');
                // var html = $('#QuestionOptions #RadioOption').clone();
                // html.find('[name="answer_option[]"]').attr('name', 'answer_option['+id_split[1]+'][]');
                $(this).parent('.radio').find('img').attr('src', img_url+'radiobutton_blue.svg');
                var html = $('#QuestionOptions #RadioOption').clone();
                
                html.find('[name="is_description"]').attr('name', 'is_description['+id_split[1]+'][1]');
                // ['+id_split[2]+']
                html.find('[name="is_scoring_value"]').attr('name', 'is_scoring_value['+id_split[1]+'][1]');
                html.find('[name="is_nc_form[]"]').attr('name', 'is_nc_form['+id_split[1]+'][1]');

                html.find('[name="answer_option[]"]').attr('name', 'answer_option['+id_split[1]+'][1]');
               /* html.find('[name="is_notok_flag[]"]').attr('name', 'is_notok_flag['+id_split[1]+']['+id_split[2]+'][1]');
                html.find('[name="is_option_remark_required[]"]').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+'][1]');*/
                html.find('[name="ans_option_value[]"]').attr('name', 'ans_option_value['+id_split[1]+'][1]');
                
                //code_commneted
                //html.find('[name="ans_option_image[]"]').attr('name', 'ans_option_image['+id_split[1]+']['+id_split[2]+'][1]'); 
                
                /*code_added*/
                html.find('[name="ans_option_image[]"]').attr({name : 'ans_option_image['+id_split[1]+'][1]', id : 'ans_option_image['+id_split[1]+'][1]', onchange : 'loadFile('+id_split[1]+','+'1'+')', value : '' });
                html.find('[name="imagepreview[]"]').attr({name : 'imagepreview['+id_split[1]+'][1]', id : 'imagepreview['+id_split[1]+'][1]', src : '', style:'display:none;'   }); 
                
                html.find('[name="removeimg[]"]').attr({name : 'removeimg['+id_split[1]+'][1]', id : 'removeimg['+id_split[1]+'][1]', onclick : 'removeimg('+id_split[1]+','+'1'+')', style:'display:none;'  });
                
                /*code_added*/

                
                html.find('.enableColorCodeFlag').attr('name', 'enable_color_code_flag['+id_split[1]+'][1]');
                html.find('.dataFlag').attr('name', 'is_option_remark_required['+id_split[1]+'][1]');
                html.find('.IsNotOkFlag').attr('name', 'is_notok_flag['+id_split[1]+'][1]');
                html.find('[name="is_color_flag[]"]').attr('name', 'is_color_flag['+id_split[1]+'][1]');
            }

            if(inputType == 'Dropdown'){
                $(this).parent('.radio').find('img').attr('src', img_url+'drodown_blue.svg');
                var html = $('#QuestionOptions #DropdownOption').clone();
                html.find('[name="answer_option[]"]').attr('name', 'answer_option['+id_split[1]+'][]');
            }

            if(inputType == 'Number'){
                $(this).parent('.radio').find('img').attr('src', img_url+'number_blue.svg');
                var html = '';
            }

            if(inputType == 'Textbox'){
                $(this).parent('.radio').find('img').attr('src', img_url+'texr_blue.svg');
                var html = '';    
            }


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
                html.find('[name="answer_option[]"]').attr('name', 'answer_option['+id_split[1]+'][]');   
            }

            if(inputType == 'Scoring'){
                $(this).parent('.radio').find('img').attr('src', img_url+'slider_blue.svg');
                var html = $('#QuestionOptions #ScoringOption').clone();
                html.find('[name="scoring_min_range[]"]').attr('name', 'scoring_min_range['+id_split[1]+']');
                html.find('[name="scoring_max_range[]"]').attr('name', 'scoring_max_range['+id_split[1]+']');
                html.find('[name="scoring_step_range[]"]').attr('name', 'scoring_step_range['+id_split[1]+']');
            }
            if(inputType == 'Resource'){
                $(this).parent('.radio').find('img').attr('src', img_url+'resources_blue.svg');
                var html = $('#QuestionOptions #resourceOption').clone(); 
                html.find('[name="question_resources[]"]').attr('name', 'question_resources['+id_split[1]+'][]');
            }
            if(inputType == 'Material'){
                $(this).parent('.radio').find('img').attr('src', img_url+'Material_Blue.png');
                var html = $('#QuestionOptions #materialOption').clone(); 
                html.find('[name="question_material[]"]').attr('name', 'question_material['+id_split[1]+'][]');
                html.find('[name="is_value[]"]').attr('name', 'is_value['+id_split[1]+']');
            }
            if(inputType == 'User'){
                $(this).parent('.radio').find('img').attr('src', img_url+'Users_Blue.png');
                var html = $('#QuestionOptions #userOption').clone(); 
                html.find('[name="question_user[]"]').attr('name', 'question_user['+id_split[1]+'][]');
            }

            if(inputType == 'Attachment'){
                $(this).parent('.radio').find('img').attr('src', img_url+'attachment_blue.png');
                var html = '';
            }
            
            if(inputType == 'QrBarCode'){
                $(this).parent('.radio').find('img').attr('src', img_url+'qrbarcode_blue.png');
                var html = '';
            }
            

            //Linked option code_added
            if(inputType == 'Linked'){ 

                $(this).parent('.radio').find('img').attr('src', img_url+'linked_blue.png');
                var html = $('#QuestionOptions #linkedOption').clone();
                html.find('[name="linked_module_id[]"]').attr('name', 'linked_module_id['+id_split[1]+']').select2({placeholder:'Select Module'});
                html.find('[name="linked_checksheet_id[]"]').attr('name', 'linked_checksheet_id['+id_split[1]+']').select2({placeholder:'Select Checksheet'});
                html.find('[name="linked_question_id[]"]').attr('name', 'linked_question_id['+id_split[1]+']').select2({placeholder:' Select Subform Question'});
                html.find('[name="linked_range_type[]"]').attr('name', 'linked_range_type['+id_split[1]+']').select2({placeholder:'Select Range'});
            } 
            //code_added

            if(inputType == 'SpecialBarcode'){
                $(this).parent('.radio').find('img').attr('src', img_url+'special_barcode_blue.png');
                var html = $('#QuestionOptions #specialBarcodeOption').clone();
                html.find('[name="special_barcode_module_id[]"]').attr('name', 'special_barcode_module_id['+id_split[1]+']');
                html.find('[name="special_barcode_checksheet_id[]"]').attr('name', 'special_barcode_checksheet_id['+id_split[1]+']');
                html.find('[name="special_barcode_subform_id[]"]').attr('name', 'special_barcode_subform_id['+id_split[1]+']');
                html.find('[name="special_barcode_question_id[]"]').attr('name', 'special_barcode_question_id['+id_split[1]+']');
                html.find('[name="special_barcode_parameters[]"]').attr('name', 'special_barcode_parameters['+id_split[1]+'][]');
            }

            
            if(html != ''){
                $('#'+eleID+' .hiddenTypes1 .modalBodyContent').html(html);
                $('#'+eleID+' .modal').show();

                if(inputType == 'Resource'){
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('#question_resources').select2({placeholder:'Select Resource'});    
                }
                if(inputType == 'Material'){
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('#question_material').select2({placeholder:'Select Material'});    
                }
                if(inputType == 'User'){
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('#question_user').select2({placeholder:'Select User'});    
                }




                //Liked option code_added
                if(inputType == 'Linked'){
                    //Linked-change
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.linked_modules').select2({placeholder:'Select Module'});   
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.linked_checksheets').select2({placeholder:'Select Checksheet'});    
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.linked_questions').select2({placeholder:' Select Subform Question'});    
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.linked_ranges').select2({placeholder:'Select Range'});    
                }
                //code_added

                
                if(inputType == 'SpecialBarcode'){
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.special_barcode_modules').select2({placeholder:'Select Module'});   
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.special_barcode_checksheets').select2({placeholder:'Select Checksheet'});
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.special_barcode_subform').select2({placeholder:'Select Sub-form'});     
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.special_barcode_questions').select2({placeholder:'Select Question'});    
                    $('#innerElements_'+id_split[1]).find('.modalBodyContent').find('.special_barcode_parameters').select2({placeholder:'Select Parameter'});    
                }
            }
        }
        
    });

    $(document).on('click', '.questionInfo', function(){
        $(this).parents('.innerElements').find('.questionInformationPopup .quesInfoModal').show();
        $(this).parents('.innerElements').find('.questionInformationPopup .quesInfoModal').find('.modalBodyContent').find('#global_tag_id').select2({placeholder:'Select Tag'});
    })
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
        }else{
            $(this).parents('.modalBodyContent').find('.externalViewOptions').hide();
            $(this).parents('.modalBodyContent').find('.externalViewOptions').find('input').prop('checked',false);
        }
    });

    $(document).on('click', '.close', function(){
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        $('#'+eleID+' .modal').hide();
        $('.questionInformationPopup .quesInfoModal').hide();
        //$('.modalPreview').hide();
    });

    $(document).on('click', '.addQuestion', function(){
        var img_url = '<?=site_url();?>assets/image_used/';
        
        var editCheck = $(this).attr('data-attr');

        var answerTypes = $('.creationSection').find('.innerElements:first').clone();
        
        var lastDiv = $('.creationSection').find('.innerElements:last');

        var element_no = lastDiv.attr('id');
        var element_split = element_no.split('_');
        var eleNo = element_split[1];
        var newEle = parseInt(eleNo) + 1;

        answerTypes.find('input[type=radio]').attr('name', 'answer_type['+newEle+']');
        answerTypes.find('input[type=radio]').prop('checked', false);
        answerTypes.find('input[type=text]').val('');
        answerTypes.find('.questionName').attr('name', 'question_name['+newEle+']');
        answerTypes.find('.IsRepeatClass').attr('name', 'is_repeat_question['+newEle+']');
        answerTypes.find('.IsDisplayQRClass').attr('name', 'is_displayIn_QR['+newEle+']');
        if(editCheck == 'edit'){
            answerTypes.find('.questionName').attr('name', 'question_name_edit['+newEle+']');
            answerTypes.find('input[type=radio]').attr('name', 'answer_type_edit['+newEle+']');
        }

        answerTypes.find('[value="DateTime"]').prop('checked', true);

        answerTypes.find('input[value=Radio]').parent().find('img').attr('src', img_url+'radiobutton_black.svg');
        answerTypes.find('input[value=Dropdown]').parent().find('img').attr('src', img_url+'drodown_black.svg');
        answerTypes.find('input[value=Number]').parent().find('img').attr('src', img_url+'number_black.svg');
        answerTypes.find('input[value=Textbox]').parent().find('img').attr('src', img_url+'texr_black.svg');
        answerTypes.find('input[value=Date]').parent().find('img').attr('src', img_url+'date_black.svg');
        answerTypes.find('input[value=DateTime]').parent().find('img').attr('src', img_url+'datetime_blue.png');
        answerTypes.find('input[value=Checkbox]').parent().find('img').attr('src', img_url+'check-box_black.svg');
        answerTypes.find('input[value=Resource]').parent().find('img').attr('src', img_url+'resources_black.svg');

        answerTypes.find('input[value=Scoring]').parent().find('img').attr('src', img_url+'slider_black.svg');
        answerTypes.find('input[value=Resource]').parent().find('img').attr('src', img_url+'resources_black.svg');
        answerTypes.find('input[value=Material]').parent().find('img').attr('src', img_url+'Material.png');
        answerTypes.find('input[value=User]').parent().find('img').attr('src', img_url+'Users.png');

        answerTypes.find('input[value=QrBarCode]').parent().find('img').attr('src', img_url+'qrbarcode.png');
        answerTypes.find('input[value=Attachment]').parent().find('img').attr('src', img_url+'attachment.png');
        
        //linked option code_added
        answerTypes.find('input[value=Linked]').parent().find('img').attr('src', img_url+'linked.png');
        //code_added

        answerTypes.find('input[value=SpecialBarcode]').parent().find('img').attr('src', img_url+'special_barcode.png');
        
        lastDiv.after(answerTypes);


        $(this).parent().parent().find('.innerElements:last').attr('id', 'innerElements_'+newEle);
        $(this).parent().parent().find('.innerElements:last').find('.element_id').attr('value', 'innerElements_'+newEle);

        //clone question info
        answerTypes.find('.questionInformationPopup').html('');
        var questionInfo = $('#cloneQuestionInfo .quesInfoModal').clone();
        answerTypes.find('.questionInformationPopup').append(questionInfo);

        answerTypes.find('.questionInformationPopup').find('input[name="question_info"]').attr('name', 'question_info['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="fvf_max_question_number"]').attr('name', 'fvf_max_question_number['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_mask"]').attr('name', 'question_mask['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_nc"]').attr('name', 'question_nc['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="question_image"]').attr('name', 'question_image['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_critical_point_mapping"]').attr('name', 'is_critical_point_mapping['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="image_attachment"]').attr('name', 'image_attachment['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="image_attachment_mandatory"]').attr('name', 'image_attachment_mandatory['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="show_external_view_flag"]').attr('name', 'show_external_view_flag['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_answer_remark"]').attr('name', 'is_answer_remark['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_nc_flag"]').attr('name', 'is_nc_flag['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_improvement"]').attr('name', 'is_improvement['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_rnc"]').attr('name', 'is_rnc['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_task_completion_image_required"]').attr('name', 'is_task_completion_image_required['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name="is_dynamic_completion_date"]').attr('name', 'is_dynamic_completion_date['+newEle+']');

        answerTypes.find('.questionInformationPopup').find('select[name^="global_tag_id"]').attr('name', 'global_tag_id['+newEle+']');
        // answerTypes.find('.questionInformationPopup').find('input[name^="is_nc_flag"]').attr('name', 'is_nc_flag['+newEle+']');
        answerTypes.find('.questionInformationPopup').find('input[name^="is_answer_image"]').attr('name', 'is_answer_image['+newEle+']');


        answerTypes.find('.hiddenTypes1 .modalBodyContent').html('');
        
        answerTypes.find('.removeQuestion').attr('data-rel', '');
        answerTypes.find('.modalBodyContent').attr('data-rel', newEle);
        
    });

    $(document).on('click', '.removeQuestion', function(){
        var id = $(this).attr("data-rel");
        /*if((typeof id !='undefined') && (id != '') ){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                if($(this).parents('.creationSection').find('.innerElements').length > 1){
                    $(this).parents('.innerElements').remove();

                    removeQuestionFromDatabase(id);
                }
            }else{
                return false;
            }
        }else{
            if($(this).parents('.creationSection').find('.innerElements').length > 1){
                $(this).parents('.innerElements').remove();
            }
        }*/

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
        //$trNew.find('input').val('');
        $trNew.find('[name^=answer_option]').attr('name', 'answer_option['+id_split[1]+']['+newtr+']');
        // ['+id_split[2]+']
        //$trNew.find(':checkbox').attr('name', 'is_notok_flag['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        //$trNew.find(':checkbox').attr('name', 'is_option_remark_required['+id_split[1]+']['+id_split[2]+']['+newtr+']');
        $trNew.find('[name^=ans_option_value]').attr('name', 'ans_option_value['+id_split[1]+']['+newtr+']');
        
         //code_commented
        //$trNew.find('[name^=ans_option_image]').attr('name', 'ans_option_image['+id_split[1]+']['+id_split[2]+']['+newtr+']'); 
        
        /*code_added*/
        $trNew.find('[name^=ans_option_image]').attr({name : 'ans_option_image['+id_split[1]+']['+newtr+']', id : 'ans_option_image['+id_split[1]+']['+newtr+']', onchange :  'loadFile('+id_split[1]+','+newtr+')' , value : ''}); 

        $trNew.find('[name^=imagepreview]').attr({name : 'imagepreview['+id_split[1]+']['+newtr+']', id : 'imagepreview['+id_split[1]+']['+newtr+']', src : '', style:'display:none;' }); 

        $trNew.find('[name^=removeimg]').attr({name : 'removeimg['+id_split[1]+']['+newtr+']', id : 'removeimg['+id_split[1]+']['+newtr+']', onclick :  'removeimg('+id_split[1]+','+newtr+')', style:'display:none;'  }); 
        /*code_added*/
    
        $trNew.find('.enableColorCodeFlag').attr('name', 'enable_color_code_flag['+id_split[1]+']['+newtr+']');
        $trNew.find('[name^=is_option_remark_required]').attr('name', 'is_option_remark_required['+id_split[1]+']['+newtr+']');
        $trNew.find('.IsNotOkFlag').attr('name', 'is_notok_flag['+id_split[1]+']['+newtr+']');
        $trNew.find('[name^=is_color_flag]').attr('name', 'is_color_flag['+id_split[1]+']['+newtr+']'); 
        // $trNew.find(':text').attr('name', 'answer_option['+id_split[1]+'][]');
        // $trNew.find('.removeCloneRow').attr('data-id', '');
        $trLast.after($trNew);
    });
    $(document).on('click', '.removeCloneRow', function(){
        //var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        var rowCount = $(this).parents('tbody').find('tr:visible').length;
        if(rowCount <=1) return;
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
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
        
    });

    function removeQuestionFromDatabase(id){
        $.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/FormViaFormSubController/formViaFormSubFieldDelete/"+id,
            data: {fvf_sub_field_id:id},
            success: function (data) {

            }
        });
    }

    function removeCloneRowFromDatabase(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormSubController/removeDropdownOption",
            data: {ans_option_id:id},
            success: function (data) {

            }
        });
    }
</script>

<script type="text/javascript">
      var loadFile = function(i,x) {
        // return true;

        console.log(i);
        console.log(x);

        var ID = 'imagepreview['+i+']['+x+']';
        var deleteID = 'removeimg['+i+']['+x+']';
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
    var removeimg = function(i,x,delete_image=null) {

    //@kiran solved image remove issue
    if(delete_image !=null && delete_image != ''){
        let isdelete_c = confirm('Are you sure to remove image?');
        if(!isdelete_c){
            return false;
        }
        $.ajax({
            type: 'post',
            url: site_url+"admin/form_via_form/FormViaFormSubController/removesubFormOptionImage",
            data: {fvf_sub_field_option_id:x,fvf_main_field_option_image:delete_image},
            success: function (data) {
            }
        });
    }
    // return true;
     var newId = 'ans_option_image['+i+']['+x+']'; 
     var ID = 'imagepreview['+i+']['+x+']';
     var deleteID = 'removeimg['+i+']['+x+']';
     document.getElementById(ID).src = '';
     document.getElementById(newId).value = null;
     document.getElementById(ID).value = '';
     document.getElementById(ID).style.width = '';
     document.getElementById(ID).style.height = '';
     document.getElementById(ID).style.display = 'none';
     document.getElementById(deleteID).style.display = 'none'; 
  }
    $(document).on('change', '.modal #answerTypeList', function (e) {
        var eleID = $(this).parents('.modal').find('[name="element_id"]').val();
        var answer_type = $(this).val();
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
        if(answer_type == 'Radio'){
            $("#"+eleID+" #RadioOption").show();
        }else{
            $("#"+eleID+" #RadioOption").hide();
        }

        if(answer_type == 'Scoring'){
            $("#"+eleID+" #ScoringOption").css("display","flex");
        }else{
            $("#"+eleID+" #ScoringOption").css("display","none");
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
        
        if(answer_type == 'User'){
            $("#"+eleID+" #userOption").show();
        }else{
            $("#"+eleID+" #userOption").hide();
        }
        
        //Linked option code_added
        if(answer_type == 'Linked'){
            $("#"+eleID+" #linkedOption").css("display","flex");
        }else{
            $("#"+eleID+" #linkedOption").css("display","none");
        }
        //code_added

        



        if(answer_type == 'SpecialBarcode'){
            $("#"+eleID+" #specialBarcodeOption").show();
        }else{
            $("#"+eleID+" #specialBarcodeOption").hide();
        }

    }).trigger('change');
</script>


<!-- Checksheet Infra -->
<script type="text/javascript">
    $("#site_ids").select2({
        placeholder:"Select Sites"
    });
    $("#plant_ids").select2({
        placeholder:"Select Plants"
    });
    $("#area_ids").select2({
        placeholder:"Select Area"
    });
</script>

<!--Linked option code_added -->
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
</script>
<!--code_added-->

<script type="text/javascript">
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
            url: site_url+"admin/form_via_form/FormViaFormSubController/getChecksheetQuestions",
            data : {checksheet_id:checksheet_id},
            success: function (data){
                $("[name='"+htmlid+"']").parents('.linkedOptionClass').find(".linked_questions").empty();
                var questions = $.parseJSON(data); 
                $.each(questions, function(key, value) {
                    let text = "";
                    for (let i = 0; i < value.length; i++) {

                      $("[name='"+htmlid+"']").parents('.linkedOptionClass').find('.linked_questions').append($('<option>').val(value[i].fvf_sub_field_id).text(value[i].fvf_sub_field_name));
                    }  
                });
            }
        }); 
    });


    $(document).on('change','.special_barcode_checksheets',function(e){
        var checksheet_id = $(this).val();
        var htmlid = e.target.name;
        $.ajax({
            type: 'get',
            //url: site_url+"admin/form_via_form/FormViaFormSubController/getChecksheetSubforms",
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

                /*$("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find(".special_barcode_subform").empty();
                var sub_forms = $.parseJSON(data);
                $.each(sub_forms, function(key, value) {
                    $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find('.special_barcode_subform').append($('<option>').val(value.fvf_sub_form_id).text(value.fvf_sub_form_name));
                });

                var subform_id = $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find(".special_barcode_subform option:selected").val();
                if(subform_id){
                    $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find(".special_barcode_subform").val(subform_id).trigger('change');
                }*/
            }
        });
    });

    $(document).on('change','.special_barcode_subform',function(e){
        var subform_id = $(this).val();
        var htmlid = e.target.name;
        $.ajax({
            type: 'get',
            url: site_url+"admin/form_via_form/FormViaFormSubController/getSubformQuestions",
            data : {subform_id:subform_id},
            success: function (data){
                $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find(".special_barcode_questions").empty();
                var questions = $.parseJSON(data);
                $.each(questions, function(key, value) {
                    $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find('.special_barcode_questions').append($('<option>').val(value.fvf_sub_field_id).text(value.fvf_sub_field_name));
                });

                $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find(".special_barcode_parameters").empty();
                $.each(questions, function(key, value) {
                    $("[name='"+htmlid+"']").parents('.specialBarcodeOptionClass').find('.special_barcode_parameters').append($('<option>').val(value.fvf_sub_field_id).text(value.fvf_sub_field_name));
                });
            }
        });
    });

</script>

<?php
    $array_pass['checksheet_sites'] = $subform_data->fvf_sub_sites;
    $array_pass['checksheet_plants'] = $subform_data->fvf_sub_plants;
    $array_pass['checksheet_areas'] = $subform_data->fvf_sub_areas;
    $this->load->view("audit/question/infra_js",$array_pass);
?>