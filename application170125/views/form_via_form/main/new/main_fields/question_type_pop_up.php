 <?php if($field_data->answer_type == 'Radio'):?>
<div>
    <div class="col-md-12">
        <input type="checkbox" class="checkbox mb-3" name="radio_viewtype[<?=$field_data->question_id?>]" value="1" <?=($field_data->radio_viewtype == 1) ? "checked": ''; ?>>&nbsp; View as button&nbsp;&nbsp;&nbsp;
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
                    if(count($answer_options) > 0 && $field_data->answer_type == 'Radio'){
                        foreach ($answer_options as $okey => $ovalue) {
                           ?>
                            <tr>
                                <td>
                                    <input type="text" name="answer_option[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" value="<?=$ovalue->fvf_main_field_option_name;?>" class="form-control">
                                </td>
                                <td>
                                    <input type="text" name="ans_option_value[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" value="<?=$ovalue->fvf_main_field_option_value;?>" class="form-control ml-2">
                                </td>
                                <td style="width: 250px">
                                    <input class="form-control m-input" type="file" type="file" accept="image/*"  name="ans_option_image[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" id="ans_option_image[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" onchange="loadFile('<?=$value->section_id?>','<?=$field_data->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>')" value=''>
                                    <?php 
                                        if(isset($ovalue) && $ovalue->fvf_main_field_option_image){
                                        $fvf_main_field_option_image_name = $ovalue->fvf_main_field_option_image;
                                        $fvf_main_field_option_image = site_url().'uploads/form_via_form/option_image/'.$ovalue->fvf_main_field_option_image;
                                    ?>  
                                        <i style="float: right;cursor: pointer; padding-top:10px; display:block;" class="fa fa-close ml-3" name="removeimg('<?=$value->section_id?>','<?=$field_data->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>')" id="removeimg[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" 
                                          onclick="removeimg('<?=$value->section_id?>','<?=$field_data->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>','<?= $fvf_main_field_option_image_name?>')"
                                            data-rel="radioOptionTable"></i>
                                        <img style="padding-top:8px;" id="imagepreview[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" name="imagepreview[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" src="<?=$fvf_main_field_option_image;?>" value="" class="imagepreview"  alt="" / width="150" height="150">
                                    <?php }else{ ?>
                                           
                                           <i style="float: right;cursor: pointer; padding-top:10px; display:none;" class="fa fa-close ml-3" name="removeimg('<?=$value->section_id?>','<?=$field_data->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>')" id="removeimg[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" 
                                          onclick="removeimg('<?=$value->section_id?>','<?=$field_data->fvf_main_field_id?>', '<?= $ovalue->ans_option_id?>','<?= $fvf_main_field_option_image_name?>')"
                                            data-rel="radioOptionTable"></i>
                                           <img style="padding-top:8px;" id="imagepreview[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" name="imagepreview[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" value="" class="imagepreview"  alt="" />

                                    <?php } ?>
                                </td>
                                <td>
                                    <div style="margin-left: 10px;float: left;">
                                        <span>Is NotOk</span>&nbsp;<input type="checkbox" value="1" name="is_notok_flag[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control IsNotOkFlag" <?=($ovalue->is_notok_flag) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                    </div>


                                    <div style="margin-left: 10px;float: left;">
                                        <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control" <?=($ovalue->is_option_remark_required) ? "checked": ''; ?> style="width: 20px;height: 20px;" class="form-control dataFlag">
                                    </div>
                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removeCloneRow" data-rel="radioOptionTable" data-id="<?=$ovalue->fvf_main_field_option_id;?>"></i>
                                    <div style="margin-left: 10px;float: left;">
                                          <span>Enable Color Code</span>&nbsp;<input type="checkbox" value="1" name="enable_color_code_flag[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control enableColorCodeFlag" <?=($ovalue->enable_color_code_flag) ? "checked": ''; ?> style="width: 20px;height: 20px;">
                                    </div>

                                    <div style="padding-top: 10px;margin-left: 10px;float: left;">
                                        <span>Select Color  </span>&nbsp; <br>
                                        <input type="color" id="favcolor" name="is_color_flag[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" value="<?= $ovalue->is_color_flag?>"><br><br>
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

<?php if($field_data->answer_type == 'Dropdown'):?>
<div id="DropdownOption_<?=$value->section_id?>_<?=$field_data->question_id?>" class="Dropdown">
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
                if(count($answer_options) > 0 && $field_data->answer_type == 'Dropdown'){
                    foreach ($answer_options as $okey => $ovalue) {
                ?>
                    <tr>
                        <td>
                            <input type="text" name="answer_option[<?=$field_data->question_id;?>][<?= $ovalue->ans_option_id?>]" value="<?=$ovalue->ans_option_name;?>" class="form-control" style="width: 96%;float: left;">
                        </td>
                        <td>
                            <div style="margin-left: 10px;float: left;">
                                <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control " <?=($ovalue->is_option_remark_required) ? "checked": ''; ?> style="width: 20px;height: 20px;">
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
                            <input type="text" name="answer_option[<?=$field_data->question_id;?>][]" value="" class="form-control" style="width: 96%;float: left;">
                        </td>
                        <td>
                            <div style="margin-left: 10px;float: left;">
                                <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$field_data->fvf_main_field_id?>][]" class="form-control " style="width: 20px;height: 20px;">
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

<?php if($field_data->answer_type == 'Checkbox'):?>
<div id="CheckboxOption_<?=$value->section_id?>_<?=$field_data->question_id?>" class="Checkbox">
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
            if(count($answer_options) > 0 && $field_data->answer_type == 'Checkbox'){
                foreach ($answer_options as $okey => $ovalue) {
            ?>
                <tr>
                    <td>
                        <input type="text" name="answer_option[<?=$field_data->question_id?>][<?=$ovalue->ans_option_id?>]" value="<?=$ovalue->ans_option_name;?>" class="form-control" style="width: 96%;float: left;">
                    </td>
                    <td>
                        <div style="margin-left: 10px;float: left;">
                            <span>Is Remark Req</span>&nbsp;<input type="checkbox" value="1" name="is_option_remark_required[<?=$field_data->fvf_main_field_id?>][<?= $ovalue->ans_option_id?>]" class="form-control " <?=($ovalue->is_option_remark_required) ? "checked": ''; ?> style="width: 20px;height: 20px;">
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

<?php if($field_data->answer_type == 'Scoring'):?>
<div id="ScoringOption_<?=$value->section_id?>_<?=$field_data->question_id?>" class="Scoring">
    <div id="ScoringDiv" class="row col-md-12 ml-2">
        <div class="col-md-4">
            <label class="form-label">Min Score<span id="alert">*</span></label>
            <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range[<?=$field_data->question_id?>]" value="<?= $field_data->scoring_min_range;?>" required="">
        </div>
        <div class="col-md-4"> 
            <label class="form-label">Max Score<span id="alert">*</span></label>
            <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range[<?=$field_data->question_id?>]" value="<?= $field_data->scoring_max_range;?>" required="">
        </div>
        <div class="col-md-4">
            <label class="form-label">Step Range<span id="alert">*</span></label>
            <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_step_range[<?=$field_data->question_id?>]" value="<?= $field_data->scoring_step_range;?>" required="">
        </div>
    </div>
</div>
<?php endif;?>

<?php if($field_data->answer_type == 'Number'):?>
<div id="NumberOption_<?=$value->section_id?>_<?=$field_data->question_id?>" class="Number">
    <div id="NumberDiv" class="row col-md-12 ml-2">
        <div class="col-md-4">
            <label class="form-label">Min Number</label>
            <input class="form-control m-input" type="number" placeholder="Enter Min Number" name="number_min_range[<?=$field_data->question_id?>]" value="<?= $field_data->number_min_range;?>" min="0" step="0.001">
        </div>
        <div class="col-md-4"> 
            <label class="form-label">Max Number</label>
            <input class="form-control m-input" type="number" placeholder="Enter Max Number" name="number_max_range[<?=$field_data->question_id?>]" value="<?= $field_data->number_max_range;?>"min="0" step="0.001">
        </div>
        <div class="col-md-4">
            <div class="form-group m-form__group row ml-3">
                <span>
                    <input type="checkbox" name="is_remark_outrange[<?=$field_data->question_id?>]" value="1" <?=($field_data->is_remark_outrange == 1) ? "checked": ''; ?>> Is Remark Mandatory of Outrange
                </span>
            </div>
        </div>
    </div>
</div>
<?php endif;?>

<?php if($field_data->answer_type == 'Resource'):?>
<div id="resourceOption_<?=$field_data->section_id?>_<?=$field_data->question_id?>" class="Resource">
    <div class="form-group m-form__group row ml-3">
        <label class="form-label">Resources</label>
        <select class="form-control m-select2" id="question_resources" name="question_resources[<?=$field_data->section_id?>][<?=$field_data->question_id?>][]" multiple="" style="width: 100%;">
            <option value="">---Select Resource---</option>
            <?php foreach ($resource_list as $key => $resvalue) {
                if(in_array($resvalue->location_id, explode(',', $field_data->question_resources))) {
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

<?php if($field_data->answer_type == 'Material'):?>
    <div id="materialOption_<?=$field_data->section_id?>_<?=$field_data->question_id?>" class="Material">
        <div class="form-group m-form__group row ml-3">
            <input type="checkbox" name="is_value[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="1" <?=($field_data->is_value == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is value&nbsp;&nbsp;&nbsp;
            <input type="checkbox" name="is_fetchqty_btn[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="1" <?=($field_data->is_fetchqty_btn == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is Fetch Qty Btn&nbsp;&nbsp;&nbsp;
            <input type="checkbox" name="is_value_approval[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="1" <?=($field_data->is_value_approval == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is value approval&nbsp;&nbsp;&nbsp;
            <div class="ml-2">
                <input type="radio" name="is_value_operation[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="2" <?=($field_data->is_value_operation == 2) ? "checked": ''; ?> style="width:18px;height: 18px;vertical-align: top;"> Plus
            </div>
            <div class="ml-2">
                <input type="radio" name="is_value_operation[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="1" <?=($field_data->is_value_operation == 1) ? "checked": ''; ?> style="width:18px;height: 18px;vertical-align: top;"> Minus
            </div>
        </div>
        <div class="form-group m-form__group row ml-3">
            <label class="form-label">Material</label>
            <select class="form-control m-select2" id="question_material" name="question_material[<?=$field_data->section_id?>][<?=$field_data->question_id?>][]" multiple="" style="width: 100%;">
                <option value="">---Select Material---</option>
                <?php foreach ($material_list as $mkey => $mvalue) {
                    if(in_array($mvalue->materialsubsku_id, explode(',', $field_data->question_material))) {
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
<?php if($field_data->answer_type == 'QrBarCode'):?>
    <div id="qrCodeOption_<?=$field_data->section_id?>_<?=$field_data->question_id?>" class="QrBarCode qrCodeOptionClass">
        <div class="form-group m-form__group row ml-3">
            <input type="checkbox" name="is_qrcode_answer[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="1" <?=($field_data->is_qrcode_answer == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is Qrcode Answer&nbsp;&nbsp;&nbsp;
        </div>
        <!-- #vipin@10Apr2023 -->
        <div class="form-group m-form__group row ml-3">
            <input type="checkbox" name="is_qrcode_showalert[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="1" <?=($field_data->is_qrcode_showalert == 1) ? "checked": ''; ?> style="height:20px;width: 20px;">&nbsp; Is Qrcode Alert&nbsp;&nbsp;&nbsp;
        </div>

        <div class="form-group m-form__group row ml-3">
            <label class="form-label">Checksheet</label>
            <select class="form-control m-select2 qr_linked_checksheets" id="qr_linked_checksheet_id" name="qr_linked_checksheet_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;" onchange="return linkedChecksheetChanged(this)">
                <option value="">---Select Module---</option>
                <?php foreach ($qr_checklist as $ukey => $mvalue) {
                    if($field_data->qr_linked_checksheet_id == $mvalue->fvf_main_form_id) {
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
            <select class="form-control m-select2 qr_linked_questions" name="qr_linked_question_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;">
                <option value="">---Select Question---</option>
                <?php foreach ($qr_questions as $ukey => $mvalue) { ?>
                <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                <?php } ?>
            </select>
        </div>
        <!-- End -->
</div>
<?php endif;?>

<?php if($field_data->answer_type == 'User'):?>
    <div id="userOption_<?=$field_data->section_id?>_<?=$field_data->question_id?>" class="User">
        <div class="form-group m-form__group row ml-3">
            <label class="form-label">User</label>
            <select class="form-control m-select2" id="question_user" name="question_user[<?=$field_data->section_id?>][<?=$field_data->question_id?>][]" multiple="" style="width: 100%;">
                <option value="">---Select User---</option>
                <?php foreach ($company_user_list as $ukey => $uvalue) {
                    if(in_array($uvalue->user_id, explode(',', $field_data->question_user))) {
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

<?php if($field_data->answer_type == 'Api'):?>
    <div id="apiOption_<?=$field_data->section_id?>_<?=$field_data->question_id?>" class="Api">
        <div class="row col-md-12">
            <div class="col-md-12">
                <label class="form-label">Api URL<span id="alert">*</span></label>
                <input class="form-control m-input" type="text" placeholder="" name="api_url[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="<?= $field_data->api_url;?>" required="">
                <button type="button" class="btn btn-success mt-2 mb-3" onclick="return fetchApiData(this)">Fetch Data</button>
            </div>
            <div class="col-md-12">
                <input type="radio" name="api_view_type[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="1" <?=$field_data->api_view_type == 1 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Dropdown&nbsp;&nbsp;
                <input type="radio" name="api_view_type[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="2" <?=$field_data->api_view_type == 2 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Qrcode&nbsp;&nbsp;
                <input type="radio" name="api_view_type[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="3" <?=$field_data->api_view_type == 3 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Barcode&nbsp;&nbsp;
                <input type="radio" name="api_view_type[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" value="4" <?=$field_data->api_view_type == 4 ? 'checked' : '';?> style="width: 16px;height: 16px;">&nbsp;Textbox&nbsp;&nbsp;
            </div>
            <div class="col-md-12 mt-2">
                <label class="form-label">Parameter<span id="alert">*</span></label>
                <select class="form-control m-select2" name="api_param_name[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" id="api_param_name" style="width: 100%;">
                    <option value="<?=$field_data->api_param_name;?>" selected><?=$field_data->api_param_name;?></option>
                </select>
            </div>
            <div class="col-md-12 mt-2">
                <label class="form-label">Parameters</label>
                <select class="form-control m-select2" name="api_parameters[<?=$field_data->section_id?>][<?=$field_data->question_id?>][]" id="api_parameters" style="width: 100%;" multiple="">
                    <?php 
                        if($field_data->api_parameters):
                            $ex_api_parameters = explode(',',$field_data->api_parameters);
                            foreach ($ex_api_parameters as $keyapi => $value_apiparam):
                    ?>
                        <option value="<?=$value_apiparam;?>" selected><?=$value_apiparam;?></option>
                    <?php endforeach; endif;?>
                </select>
            </div>
        </div>
    </div>
<?php endif;?>

<?php if($field_data->answer_type == 'Linked'): ?>
    <div id="linkedOption_<?=$field_data->section_id?>_<?=$field_data->question_id?>" class="Linked linkedOptionClass">
        <div class="row col-md-12">
            <div class="col-md-4">
                <label class="form-label">Modules</label>
                <select class="form-control m-select2 linked_modules" name="linked_module_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;" onchange="return linkedModulesChanged(this)">
                    <option value="">---Select Module---</option>
                    <?php foreach ($fvf_modules as $ukey => $mvalue) {
                        if($field_data->linked_module_id == $mvalue->module_id) {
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
                <select class="form-control m-select2 linked_checksheets" name="linked_checksheet_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;">
                    <option value="">---Select Checksheet---</option>
                    <?php foreach ($forms as $ukey => $mvalue) { ?>
                    <option value="<?=$mvalue->fvf_main_form_id;?>" selected><?=$mvalue->fvf_main_form_name;?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Questions</label>
                <select class="form-control m-select2 linked_questions" name="linked_question_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>][]" multiple style="width: 100%;">
                    <option value="">---Select Question---</option>
                    <?php foreach ($questions as $ukey => $mvalue) { ?>
                    <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4 mt-2">
                <label class="form-label">Range</label>
                <select class="form-control m-select2 linked_ranges" name="linked_range_type[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;">
                    <option value="all" <?=$field_data->linked_range_type == 'all' ? 'selected' : '';?>>All</option>
                    <option value="today" <?=$field_data->linked_range_type == 'today' ? 'selected' : '';?>>Today's</option>
                    <option value="week" <?=$field_data->linked_range_type == 'week' ? 'selected' : '';?>>Week</option>
                    <option value="month" <?=$field_data->linked_range_type == 'month' ? 'selected' : '';?>>Month</option>
                     <option value="latest" <?=$field_data->linked_range_type == 'latest' ? 'selected' : '';?>>Latest</option>
                </select>
            </div>
        </div>
    </div>
<?php endif;?>

<?php if($field_data->answer_type == 'SpecialBarcode'): ?>
    <div id="specialBarcodeOption_<?=$field_data->section_id?>_<?=$field_data->question_id?>" class="SpecialBarcode specialBarcodeOptionClass">
        <div class="row col-md-12">
            <div class="col-md-4">
                <label class="form-label">Modules</label>
                <select class="form-control m-select2 special_barcode_modules" name="special_barcode_module_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;" onchange="return specialBarcodeModulesChanged(this)">
                    <option value="">---Select Module---</option>
                    <?php foreach ($fvf_modules as $ukey => $mvalue) {
                        if($field_data->special_barcode_module_id == $mvalue->module_id) {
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
                <select class="form-control m-select2 special_barcode_checksheets" name="special_barcode_checksheet_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;">
                    <option value="">---Select Checksheet---</option>
                    <?php foreach ($special_barcode_forms as $ukey => $mvalue) { ?>
                    <option value="<?=$mvalue->fvf_main_form_id;?>" selected><?=$mvalue->fvf_main_form_name;?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Questions</label>
                <select class="form-control m-select2 special_barcode_questions" name="special_barcode_question_id[<?=$field_data->section_id?>][<?=$field_data->question_id?>]" style="width: 100%;">
                    <option value="">---Select Question---</option>
                    <?php foreach ($special_barcode_questions as $ukey => $mvalue) { ?>
                    <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4 mt-2">
                <label class="form-label">Parameters</label>
                <select class="form-control m-select2 special_barcode_parameters" name="special_barcode_parameters[<?=$field_data->section_id?>][<?=$field_data->question_id?>][]" style="width: 100%;" multiple>
                    <option value="">---Select Parameters---</option>
                    <?php foreach ($special_barcode_parameters as $ukey => $mvalue) { ?>
                    <option value="<?=$mvalue->fvf_main_field_id;?>" selected><?=$mvalue->fvf_main_field_name;?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
    </div>
<?php endif;?>

