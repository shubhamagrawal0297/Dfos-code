<?php $this->load->view("layout/header");?>
<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
    <div class="d-flex align-items-center">
        <div class="mr-auto">
            <h3 class="m-subheader__title m-subheader__title--separator">
                Dashboard
            </h3>
        </div>
    </div>
</div> -->
<style type="text/css">
    .info_msg_radio {
        font-size: 12px;
        font-weight: normal;
        color: red;
    }
</style>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/datatable/jquery.dataTables.min.css">

<div class="m-content">
    <h4 style="text-align: center;color: darkblue;"><?=$checksheet_name;?></h4>
    <div class="row">
        <div class="col-md-12">
            <?php $this->load->view("layout/flash_messages"); ?>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Question Bulk Upload
                            </h3>
                        </div>
                    </div>
                </div>

                <?php 
                    if($this->session->flashdata('success_csv'))
                    { 
                ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php 
                    } 
                ?>

                <?php 
                    if($this->session->flashdata('error_csv'))
                    { 
                ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php 
                    } 
                ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/questionwithoutanswer/insert/csv" enctype="multipart/form-data">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">

                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="file" accept=".csv" value="" name="question_csv" placeholder="Upload Question" required="">
                            </div>
                            <div class="col-3">
                                <button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                                <a href="<?=site_url();?>sample_csv/question_without_answer_add_csv.csv" class="btn btn-secondary" download>
                                    Sample CSV
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?=site_url();?>admin/question/answertype/insert" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
    <div class="row"  id="add_answer_type" style="display:none;" >
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div id="question_start_div"></div>
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Assign Answer Type
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- <p class="alert_msg_ajax" style="margin-top: 15px;padding: 5px;text-align: center;color: white;border-color: #f55f78;display: none;"></p> -->

                <!--begin::Form-->
                
                    <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">

                    <div class="m-portlet__body">

                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Answer Type
                            </label>
                            <select class="form-control" id="answerTypeList" style="width: 100%;" name="answer_type" required>
                            <option value="">---Select Answer Type---</option>
                            <?php
                            $answer_type = $this->Sitefunction->getTableData("answer_types");
                            foreach ($answer_type as $key => $value) {
                            ?>
                            <option value="<?=$value->answer_type;?>"  <?=isset($edit_data) && $edit_data->answer_type == $value->answer_type ? 'selected' : '';?>><?=$value->answer_type_label;?></option>
                            <?php 
                                }
                            ?>
                            </select>
                        </div>

                        <!-- Number Started  -->
                        <div id="answer_type_number_check" style="<?=isset($edit_data) && $edit_data->answer_type == 'Number' ? 'display: none;' : '';?>">
                            <div class="form-group col-md-12">
                                <input type="checkbox" name="is_number_range" id="is_number_range" value="1" <?=(isset($edit_data) && $edit_data->is_number_range == 1) ? "checked": ''; ?>> Is Number Range
                            </div>
                        </div>
                        <div id="answer_type_number" style="<?=isset($edit_data) && $edit_data->answer_type == 'Number' && $edit_data->is_number_range == 1 ? 'display: none;' : '';?>" class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Min Range
                                    </label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Min Range" name="number_min_range" value="<?=isset($edit_data) ? $edit_data->number_min_range : '';?>" required="">
                                </div>
                            </div>
                            <div class="col-md-6"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Max Range
                                    </label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Max Range" name="number_max_range" value="<?=isset($edit_data) ? $edit_data->number_max_range : '';?>" required="">
                                </div>
                            </div>
                        </div>
                        <!-- Number end  -->

                        <!-- Scoring Start -->
                        <div id="answer_type_scoring" style="<?=isset($edit_data) && $edit_data->answer_type == 'Scoring' ? 'display: none;' : '';?>" class="row col-md-12">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Min Score
                                    </label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range" value="<?=isset($edit_data) ? $edit_data->scoring_min_range : '';?>" required="">
                                </div>
                            </div>
                            <div class="col-md-4"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Max Score
                                    </label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range" value="<?=isset($edit_data) ? $edit_data->scoring_max_range : '';?>" required="">
                                </div>
                            </div>
                            <div class="col-md-4"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Step Range
                                    </label>
                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_step_range" value="<?=isset($edit_data) ? $edit_data->scoring_step_range : '';?>" required="">
                                </div>
                            </div>
                        </div>
                        <!--  Scoring end  -->

                        <!--  Dropdown Type -->
                        <div id="answer_type_dropdown" style="<?=isset($edit_data) && $edit_data->answer_type == 'Dropdown' ? 'display: none;' : '';?>" class="row col-md-12">
                            <div class="col-md-12 dropdownClone">
                                <table class="table table-bordered" id="dropdownOptionTable">
                                    <thead>
                                        <tr>
                                            <th>Dropdown value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(isset($question_id)){ 
                                            $dropdown_options = $this->Sitefunction->getQuestionOptionValues($question_id,"Dropdown");
                                            foreach ($dropdown_options as $key => $value){
                                        ?>
                                            <tr>
                                                <td>
                                                    <input type="text" name="answer_option_dropdown[]" value="<?=$value->ans_option_name;?>" class="form-control" style="width: 96%;float: left;">
                                                </td>
                                                <td>
                                                    <input class="form-control m-input" type="number" placeholder="Enter Option Value" name="ans_option_value[]" value="<?=$value->ans_option_value;?>" style="width: 96%;float: left;" required>
                                                    <i style="float: right;cursor: pointer;margin-right: -18px;font-size: 20px;" class="fa fa-close removeCloneDropdownValue" rel="<?=$value->ans_option_id;?>"></i>
                                                </td>
                                            </tr>
                                        <?php 
                                                } 
                                            }
                                        ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="answer_option_dropdown[]" value="" class="form-control" placeholder="Enter option label" style="width: 96%;float: left;">
                                            </td> 
                                            <td>
                                                <input class="form-control m-input" type="number" placeholder="Enter Option Value" name="ans_option_value[]" value="" style="width: 96%;float: left;" required>
                                                <i style="float: right;cursor: pointer;margin-right: -18px;font-size: 20px;" class="fa fa-close removeCloneDropdownValue"></i>
                                            </td> 
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12" style="margin-top: 10px;margin-left: 16px;">
                                <strong class="cloneDropdownBtn" style="text-decoration: underline;cursor: pointer;">Add New Value</strong>
                            </div>
                        </div>
                        <!--  Dropdown end -->
                        
                        <!-- Radio Start -->
                        <div id="answer_type_option" style="display: none">
                            <?php 
                                if(isset($question_id)){
                                    $answer_option_data = $this->Sitefunction->getIdWiseDataAllData("question_answer_options","question_id",$question_id);

                                    if($answer_option_data !=''){
                                        foreach ($answer_option_data as $key => $value) {
                            ?>

                                    <input type="hidden" name="ans_option_id[]" value="<?=$value->ans_option_id;?>">
                            <?php
                                       }
                                    }
                                }

                            ?>

                            
                            <div id="answer_type_radio" style="display: none" class="col-md-12 row">
                                <div class="form-group col-md-12">
                                    <input type="checkbox" name="is_value" value="1" <?=(isset($edit_data) && $edit_data->is_value == 1) ? "checked": ''; ?>> Is Value Required
                                    <input type="checkbox" name="is_description" value="1" <?=(isset($edit_data) && $edit_data->is_description == 1) ? "checked": ''; ?>> Is Description Required
                                    <input type="checkbox" class="is_scoring_value_class" name="is_scoring_value" value="1" <?=(isset($edit_data) && $edit_data->is_scoring_value == 1) ? "checked": ''; ?>> Is Scoring Value Required<br>
                                </div>
                                <div class="form-group col-md-4">
                                    <input class="form-control m-input" type="text" placeholder="Enter First Value" name="answer_option[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[0]->ans_option_name) && $edit_data->answer_type == 'Radio') ?  $answer_option_data[0]->ans_option_name : 'Ok'; ?>" required>
                                    <br>
                                    <input class="form-control m-input" type="number" placeholder="Enter Option Value" name="ans_option_value[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[0]->ans_option_value) && $edit_data->answer_type == 'Radio') ?  $answer_option_data[0]->ans_option_value : ''; ?>" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <input class="form-control m-input" type="text" placeholder="Enter Second Value" name="answer_option[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[1]->ans_option_name) && $edit_data->answer_type == 'Radio') ?  $answer_option_data[1]->ans_option_name : 'Not Ok'; ?>">
                                    <b class="info_msg_radio">*This value should be consider as a not ok value.</b>
                                    <br>
                                    <input class="form-control m-input" type="number" placeholder="Enter Option Value" name="ans_option_value[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[1]->ans_option_value) && $edit_data->answer_type == 'Radio') ?  $answer_option_data[1]->ans_option_value : ''; ?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <input class="form-control m-input" type="text" placeholder="Enter Third Value" name="answer_option[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[2]->ans_option_name) && $edit_data->answer_type == 'Radio') ?  $answer_option_data[2]->ans_option_name : 'N/A'; ?>">
                                    <b class="info_msg_radio">*This value should be consider as a N/A value.</b>
                                    <br>
                                    <input class="form-control m-input" type="number" placeholder="Enter Option Value" name="ans_option_value[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[2]->ans_option_value) && $edit_data->answer_type == 'Radio') ?  $answer_option_data[2]->ans_option_value : ''; ?>">
                                </div>
                            </div>

                            <!-- radio scoring -->
                            <div id="answer_type_scoring_radio" style="display: none;" class="row col-md-12">
                                <div class="col-md-6">
                                    <div class="form-group m-form__group row">
                                        <label for="example-text-input" class="form-label">
                                            Min Score
                                        </label>
                                        <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range_radio" value="<?=isset($edit_data) ? $edit_data->scoring_min_range : '';?>" required="">
                                    </div>
                                </div>
                                <div class="col-md-6"> 
                                    <div class="form-group m-form__group row">
                                        <label for="example-text-input" class="form-label">
                                            Max Score
                                        </label>
                                        <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range_radio" value="<?=isset($edit_data) ? $edit_data->scoring_max_range : '';?>" required="">
                                    </div>
                                </div>
                            </div>
                            <!-- end  -->

                            <div id="answer_type_checkbox" style="display: none" class="col-md-12 row">
                                <div class="form-group col-md-3">
                                    <input class="form-control m-input" type="text" placeholder="Enter First Value" name="answer_option[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[0]->ans_option_name) && $edit_data->answer_type == 'Checkbox') ?  $answer_option_data[0]->ans_option_name : ''; ?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <input class="form-control m-input" type="text" placeholder="Enter Second Value" name="answer_option[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[1]->ans_option_name) && $edit_data->answer_type == 'Checkbox') ?  $answer_option_data[1]->ans_option_name : ''; ?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <input class="form-control m-input" type="text" placeholder="Enter Third Value" name="answer_option[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[2]->ans_option_name)  && $edit_data->answer_type == 'Checkbox') ?  $answer_option_data[2]->ans_option_name : ''; ?>">
                                </div>
                                <div class="form-group col-md-3">
                                    <input class="form-control m-input" type="text" placeholder="Enter Fourth Value" name="answer_option[]" value="<?=(isset($answer_option_data) && isset($answer_option_data[3]->ans_option_name)  && $edit_data->answer_type == 'Checkbox') ?  $answer_option_data[3]->ans_option_name : ''; ?>">
                                </div>
                            </div>                           
                        </div>
                        <!-- Radio end  -->

                        <!-- IOT Start -->
                        <div id="answer_type_IOT" style="<?=isset($edit_data) && $edit_data->answer_type == 'IOT' ? 'display: none;' : '';?>" class="row col-md-12">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Map Assets
                                    </label>
                                    <?php
                                        $company_id = $this->session->userdata('company_data')['company_id'];
                                        $edit_id = isset($edit_data) ? $edit_data->question_id : "";
                                        $array_arg = array("company_id"=>$company_id,"checksheet_id"=>$checksheet_id,"question_id"=>$edit_id);
                                        $map_assets = $this->HecMapassetModel->getMapassetListForQuestionAdd($array_arg);
                                    ?>
                                    <select class="form-control m-select2" name="map_assets_id" id="map_asset_id_id" required="">
                                        <option value="">Select Map Asset</option>
                                        <?php
                                            foreach ($map_assets as $key => $value) {
                                        ?>
                                            <option value="<?=$value->mapassets_id;?>" <?=(isset($edit_data) && $edit_data->map_assets_id == $value->mapassets_id) ? "selected": ''; ?>><?=$value->mapasset_unique_id."-".$value->machine_name."-".$value->sensor_name."-".$value->device_name."-".$value->device_input;?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!--  IOT end  -->

                        <!-- Image -->
                        <div id="answer_type_image" style="<?=isset($edit_data) && $edit_data->answer_type == 'Image' ? '' : 'display: none';?>" class="row col-md-12">
                            <div class="form-group m-form__group row">
                                <label for="example-email-input" class="form-label">
                                    Images
                                </label>
                                <input class="form-control m-input" type="file" value="" name="answer_type_images[]" accept="image/*" multiple="" id="gallery-photo-add">
                                <div class="imageselectedgallery" style="width: 100%;"></div>

                                <div style="margin-top: 10px;">
                                    <style type="text/css">
                                        .answer_type_image_class{
                                            border: 2px solid;
                                            padding: 4px;
                                            margin-left: 7px;
                                            width: 60px;
                                            margin-top: 10px;
                                        }
                                    </style>
                                <?php 
                                    if(isset($edit_data) && $edit_data->answer_type_images) {
                                        $answer_type_images = explode(',',$edit_data->answer_type_images);
                                        foreach ($answer_type_images as $key => $value) {
                                ?>
                                    <img src="<?=site_url();?>uploads/answer_type_images/<?=$edit_data->checksheet_id.'_'.$edit_data->question_id;?>/<?=$value;?>" class="answer_type_image_class">
                                <?php }  } ?>
                                </div>
                            </div>
                        </div>
                        <!-- Image end -->
                        
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Name
                            </label>
                            <select class="form-control" id="global_tag_id" style="width: 100%;" name="global_tag_id">
                                <option value="">---Select Tag---</option>
                                <?php
                                foreach ($globaltag_list as $key => $value) {
                                ?>
                                <option value="<?=$value->global_tag_id;?>"  <?=isset($edit_data) && $edit_data->global_tag_id == $value->global_tag_id ? 'selected' : '';?>><?=$value->global_tag_name;?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group m-form__group row">
                            <input type="checkbox" name="is_critical_point_mapping" value="1" <?=(isset($edit_data) && $edit_data->is_critical_point_mapping == 1) ? "checked": ''; ?>>&nbsp; Is Critical Point Mapping<br>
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
                                    <a href="<?=site_url();?>admin/question/list/<?=$checksheet_id;?>" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                
            </div>
        </div>
    </div>                   
    <!-- <div class="row">
        <div class="col-md-12" style="margin-bottom: 20px;text-align: right;">
            <a href="<?=site_url();?>admin/question/orderchange?checksheet_id=<?=$checksheet_id;?>"><button class="btn btn-primary">Change Question Order</button></a>
        </div>
    </div> -->
    <!-- <form action="<?=site_url();?>admin/questionwithoutanswer/edit" method="post"> -->
       
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <!-- <div class="row align-items-center"> -->
                    <div class="col-xl-4 order-2 order-xl-1">
                        <div class="m-input-icon m-input-icon--left">
                                    <p id="select_question_id" class="btn btn-primary">Assign Answer Type To Selected Question</p>
                        </div>
                    </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <div id="questionListFilter" class="table-responsive">
                <table id="escalation" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            
                            <td><input type="checkbox" id="ckbCheckAll"></td>
                            
                            <th>Question Name</th>
                            <th>Question Info</th>
                            <th>Tag</th>
                            <th>Section Name</th>
                            <th>Answer Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($question_list !=''){
                                foreach ($question_list as $key => $value) {
                                    $tag_data = $this->Sitefunction->getIdWiseData("global_tags","global_tag_id",$value->global_tag_id);
                        ?>
                        <tr id="<?=$value->question_id;?>">
                            <td><input type="checkbox" name="question_select[]" class="checkBoxClass" value="<?=$value->question_id;?>" required ></td>
                            <td><?=$value->question_name;?></td>
                            <td><?=$value->question_info;?></td>
                            <td><?=$tag_data ? $tag_data->global_tag_name : "";?></td>
                            <td><?=$value->section_name;?></td>
                            <td><?=$value->answer_type;?></td>
                            <td>
                                <input data-switch="true" class="question_status_change make-switch" rel="<?=$value->question_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->question_status) && $value->question_status == 0){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                            </td>
                        </tr>
                        <?php 
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
    </form>
    
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/kendoui/KendoDatatableJsCss");?>
<?php $this->load->view("layout/kendoui/KendoDatatableIntialize");?>

<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>
<script>
  
  function toQuestionMsg()
  {
    $('html, body').animate({
        scrollTop: $("#question_start_div").offset().top
    }, 2000);
  }

</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/externaljscss/bootstrap/bootstrap-3.4.1.min.js"></script>
<script src="<?= site_url(); ?>assets/externaljscss/datatable/jquery.dataTables.min.js"></script>


<script type="text/javascript">
                $(document).on("click", ".AddBookDialog", function () {
                   var myBookId = $(this).data('id');
                   //alert(myBookId);
                   $(".modal-body #bookId").val( myBookId );
                });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#escalation').DataTable();
    });
</script>

<script type="text/javascript">
$(document).ready(function () {
    $("#ckbCheckAll").click(function () {
        $(".checkBoxClass").prop('checked', $(this).prop('checked'));
    });
    
    $(".checkBoxClass").change(function(){
        if (!$(this).prop("checked")){
            $("#ckbCheckAll").prop("checked",false);
        }
    });
});
</script>
<script type="text/javascript">
    $('#select_question_id').on('click', function (e) {
       var favorite = [];
       $.each($("input[name='question_select[]']:checked"), function(){
                favorite.push($(this).val());
       });
        
         if(favorite)
         {
            $("#add_answer_type").css("display", "block");
         }else
            { 
                alert('Please Select Question')
            }
       
    }).trigger("change");  
</script>
<script type="text/javascript">
    $('#grid').on('switchChange.bootstrapSwitch', '.question_status_change', function(e, state) {
        
        var status = e.target.checked;
        var question_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/audit/QuestionController/questionStatus',
            data:{status:status,id:question_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    }); 
    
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
    
    $('#answerTypeList').on('change', function (e) {
        var answer_type = $(this).val();

        if(answer_type == 'Radio' || answer_type == 'Radio4' || answer_type == 'Radio5' || answer_type == 'Checkbox'){

            $("#answer_type_option").css("display","block");

            if(answer_type == 'Radio'){
                $("#answer_type_radio").css("display","inline-flex");
            }else{ $("#answer_type_radio").css("display","none");}

            if(answer_type == 'Radio4'){
                $("#answer_type_radio4").css("display","inline-flex");
            }else{ $("#answer_type_radio4").css("display","none");}

            if(answer_type == 'Radio5'){
                $("#answer_type_radio5").css("display","inline-flex");
            }else{ $("#answer_type_radio5").css("display","none");}

            if(answer_type == 'Checkbox'){
                $("#answer_type_checkbox").css("display","inline-flex");
            }else{ $("#answer_type_checkbox").css("display","none");}

        }else{
            $("#answer_type_option").css("display","none");
        }

        if(answer_type == 'Number'){
            $("#answer_type_number_check").css("display","inline-flex");
        }else{
            $("#answer_type_number").css("display","none");
            $("#answer_type_number_check").css("display","none");
        }

        if(answer_type == 'Scoring'){
            $("#answer_type_scoring").css("display","inline-flex");
        }else{
            $("#answer_type_scoring").css("display","none");
        }

        if(answer_type == 'Dropdown'){
            $("#answer_type_dropdown").css("display","inline-flex");
        }else{
              $("#answer_type_dropdown").css("display","none");
        }

        if(answer_type == 'IOT'){
            $("#answer_type_IOT").css("display","inline-flex");
        }else{
            $("#answer_type_IOT").css("display","none");
        }

        /*if(answer_type == 'Radio_Scoring'){
            $("#answer_type_radio_scoring").css("display","inline-flex");
        }else{
            $("#answer_type_radio_scoring").css("display","none");
        }*/

        if(answer_type == 'Image'){
            $("#answer_type_image").css("display","inline-flex");
        }else{
            $("#answer_type_image").css("display","none");
        }

    }).trigger('change');

    $('.is_scoring_value_class').change(function() {
        if(this.checked) {
            $("#answer_type_scoring_radio").css("display","inline-flex");
        }else{
            $("#answer_type_scoring_radio").css("display","none");
        }
    }).trigger("change");

</script>
<script type="text/javascript">
    $(".cloneDropdownBtn").click(function(){
        var $tableBody = $("#dropdownOptionTable").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    });

    $('#dropdownOptionTable').on('click', '.removeCloneDropdownValue', function(e){
        if ( $('#dropdownOptionTable tbody tr').length === 1 ) return;
        var id = $(this).attr("rel");
        if(typeof id !='undefined'){
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                removeDataFromDatabase(id);
            }else{
                return false;
            }  
        }
        $(this).parents("tr").fadeOut('slow', function () {
            $(this).remove();
        });
    });

    function removeDataFromDatabase(id)
    {
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'post',
            url: site_url+"admin/audit/QuestionController/removeDropdownOption",
            data: {ans_option_id:id,csrf_token:csrf_token},
            success: function (data) {
                location.reload();
            }
        });
    }

    $('#is_number_range').change(function() {
        if($(this).is(":checked")) {
            $("#answer_type_number").css("display","inline-flex");
        }else{
            $("#answer_type_number").css("display","none");
        }
    }).trigger("change");

</script>

<!-- <script type="text/javascript">

    $(function () {
        $('.m-datatable__body').sortable({
            stop: function() {
                var selectedData = new Array();
                $('tbody > tr').each(function() {
                    selectedData.push($(this).attr("id"));
                });
                console.log(selectedData);
                updateQuestionSequence(selectedData);
            }
        });
    });
    
    function updateQuestionSequence(data) {
        var checksheet_id = "<?=$checksheet_id;?>";
        $.ajax({
            url: site_url+"admin/audit/QuestionController/changeQuestionOrderSequence",
            type:'post',
            data:{position:data,checksheet_id:checksheet_id},
            success:function(){
                //alert('your change successfully saved');
            }
        })
    }
</script> -->

<script type="text/javascript">
    var imagesPreview = function(input, placeToInsertImagePreview) {
        if (input.files) {
            var filesAmount = input.files.length;
            for (i = 0; i < filesAmount; i++) {
                if(input.files[i] && input.files[i].type.split('/')[0] === 'image'){
                    var reader = new FileReader();
                    reader.onload = function(event) {
                        $($.parseHTML('<img width="70" class="answer_type_image_class">')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                    }
                    reader.readAsDataURL(input.files[i]);
                }
            }
        }
    };

    $('#gallery-photo-add').on('change', function() {
        $(".imageselectedgallery").empty();
        imagesPreview(this, 'div.imageselectedgallery');
    });
</script>