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
</style>

<div class="m-content">

    <h4 style="text-align: center;color: darkblue;"><?=$checksheet_name;?></h4>

    <!-- Section start -->
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
            	<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/section/insert">
            		<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            		<?php if(isset($section_id)) { ?>
                        <input type="hidden" name="section_id" value="<?=$section_id;?>">
                    <?php } ?>

                    <input type="hidden" name="plant_id" value="<?=$plant_id;?>">

                    <div class="m-portlet__body">
                        <div class="col-12 row">
                            <div class="form-group m-form__group col-md-9">
                                <input class="form-control m-input" type="text" value="<?=isset($section_id) ? $edit_data->section_name : '';?>" id="example-email-input" name="section_name" placeholder="Section Name" required="">
                            </div>
                            <div class="col-3">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/question/list/<?=$checksheet_id;?>" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- end section -->

    <!-- Question start -->
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Question Add
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>

                <form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?=site_url();?>admin/question/insert" enctype="multipart/form-data" novalidate>
                	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php if(isset($question_id)) { ?>
                        <input type="hidden" name="question_id" value="<?=$question_id;?>">
                    <?php } ?>
                    <input type="hidden" name="checksheet_id" value="<?=$checksheet_id;?>">

                    <div class="m-portlet__body">
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Section Name<span id="alert">*</span>
                            </label>
                            <select class="form-control m-select2" id="sectionList" name="section_id" required>
                                <option value="">---Select Section---</option>
                                <?php
                                $section_list = $this->SectionModel->getSectionListDropdown($company_id);
                                foreach ($section_list as $key => $value) {
                                ?>
                                
                                <option value="<?=$value->section_id;?>"  <?=isset($edit_data) && $edit_data->section_id == $value->section_id ? 'selected' : '';?>><?=$value->section_name;?></option>
                                <?php
                                }
                                ?>                                
                            </select>
                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Answer Type<span id="alert">*</span>
                            </label>
                            <select class="form-control m-select2" id="answerTypeList" name="answer_type" required>
                                <option value="">---Select Answer Type---</option>
                                <?php
                                $answer_type = $this->Sitefunction->getTableData("answer_types");
                                foreach ($answer_type as $key => $value) {
                                ?>
                                <option value="<?=$value->answer_type;?>"  <?=isset($edit_data) && $edit_data->answer_type == $value->answer_type ? 'selected' : '';?>><?=$value->answer_type_label;?></option>
                                <?php 
                                    }
                                ?>
                                
                                <?php if(!$is_resource_question): ?>
                                    <option value="Resource" <?=isset($edit_data) && $edit_data->answer_type == 'Resource' ? 'selected' : '';?>>Resource</option>
                                <?php endif;?>

                            </select>
                        </div>

                        <div id="QuestionOptions">

                        	<div id="RadioOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Radio" ? '' : 'display: none;';?>">
                        		<div id="RadioCheckboxes" class="col-md-12">
                        			<input type="checkbox" name="is_value" value="1" <?=(isset($edit_data) && $edit_data->is_value == 1) ? "checked": ''; ?>> Value Mandatory
                                    <input type="checkbox" class="ml-2" name="is_description" value="1" <?=(isset($edit_data) && $edit_data->is_description == 1) ? "checked": ''; ?>> Description mandatory
                                    <input type="checkbox" class="ml-2" name="is_scoring_value" id="IsRadioScoring" value="1" <?=(isset($edit_data) && $edit_data->is_scoring_value == 1) ? "checked": ''; ?>> Scoring mandatory
                                    <input type="checkbox" name="is_nc_form" class="ml-2" value="1" <?=!isset($edit_data) ? 'checked' : '';?> <?=(isset($edit_data) && $edit_data->is_nc_form == 1) ? "checked": ''; ?>>&nbsp; Immediate allocation for NC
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
                        		</div>
                        		<div id="RadioScoringDiv" class="row col-md-12 ml-2 mt-3">
                        			<div class="col-md-4">
	                                    <label class="form-label">Min Score<span id="alert">*</span></label>
	                                    <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range_radio" value="<?=isset($edit_data) ? $edit_data->scoring_min_range : '';?>" required="">
		                            </div>
		                            <div class="col-md-4"> 
	                                    <label class="form-label">Max Score<span id="alert">*</span></label>
	                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range_radio" value="<?=isset($edit_data) ? $edit_data->scoring_max_range : '';?>" required="">
		                            </div>
                        		</div>
                        	</div>

                        	<div id="DropdownOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Dropdown" ? '' : 'display: none;';?>">
                        		<div id="DropdownDiv" class="col-md-12 ml-2">
                        			<table class="table table-bordered" id="dropdownOptionTable">
	                                    <thead>
	                                        <tr>
	                                            <th>Dropdown value</th>
	                                        </tr>
	                                    </thead>
	                                    <tbody>
	                                        <?php
	                                            if(isset($question_id)){
	                        						$answer_options = $this->Sitefunction->getQuestionOptionValues($question_id,"Dropdown");
	                        						foreach ($answer_options as $key => $value) {
	                                        ?>
	                                            <tr>
	                                                <td>
	                                                    <input type="text" name="answer_option[<?=$value->ans_option_id;?>-<?=$key;?>]" value="<?=$value->ans_option_name;?>" class="form-control" style="width: 96%;float: left;">
	                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?=$value->ans_option_id;?>" onclick="return removeCloneRow('dropdownOptionTable',this)"></i>
	                                                </td>
	                                            </tr>
	                                        <?php
	                                                }
	                                            }
	                                        ?>
	                                        <tr>
	                                            <td>
	                                                <input type="text" name="answer_option[]" value="" class="form-control" style="width: 96%;float: left;">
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
	                                            if(isset($question_id)){
	                        						$answer_options = $this->Sitefunction->getQuestionOptionValues($question_id,"Checkbox");
	                        						foreach ($answer_options as $key => $value) {
	                                        ?>
	                                            <tr>
	                                                <td>
	                                                    <input type="text" name="answer_option[<?=$value->ans_option_id;?>-<?=$key;?>]" value="<?=$value->ans_option_name;?>" class="form-control" style="width: 96%;float: left;">
	                                                    <i style="float: left;cursor: pointer;" class="fa fa-close ml-3" rel="<?=$value->ans_option_id;?>" onclick="return removeCloneRow('checkboxOptionTable',this)"></i>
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

                        	<div id="ScoringOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Scoring" ? '' : 'display: none;';?>">
                        		<div id="ScoringDiv" class="row col-md-12 ml-2">
                        			<div class="col-md-4">
	                                    <label class="form-label">Min Score<span id="alert">*</span></label>
	                                    <input class="form-control m-input" type="text" placeholder="Enter Min Score" name="scoring_min_range" value="<?=isset($edit_data) ? $edit_data->scoring_min_range : '';?>" required="">
		                            </div>
		                            <div class="col-md-4"> 
	                                    <label class="form-label">Max Score<span id="alert">*</span></label>
	                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_max_range" value="<?=isset($edit_data) ? $edit_data->scoring_max_range : '';?>" required="">
		                            </div>
		                            <div class="col-md-4">
	                                    <label class="form-label">Step Range<span id="alert">*</span></label>
	                                    <input class="form-control m-input" type="text" placeholder="Enter Max Score" name="scoring_step_range" value="<?=isset($edit_data) ? $edit_data->scoring_step_range : '';?>" required="">
		                            </div>
                        		</div>
                        	</div>

                        	<div id="NumberOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Number" ? '' : 'display: none;';?>">
                        		<div class="form-group col-md-12">
	                                <input type="checkbox" name="is_number_range" id="is_number_range" value="1" <?=(isset($edit_data) && $edit_data->is_number_range == 1) ? "checked": ''; ?>> Define Number range
	                            </div>
	                            <div id="NumberRange" class="row col-md-12 ml-2" style="<?=isset($edit_data) && $edit_data->is_number_range == 1 ? 'display: none;' : '';?>">
	                            	<div class="col-md-6">
	                                    <label class="form-label">Min Range<span id="alert">*</span></label>
	                                    <input class="form-control m-input" type="text" placeholder="Enter Min Range" name="number_min_range" value="<?=isset($edit_data) ? $edit_data->number_min_range : '';?>" required="">
		                            </div>
		                            <div class="col-md-6"> 
	                                    <label class="form-label">Max Range<span id="alert">*</span></label>
	                                    <input class="form-control m-input" type="text" placeholder="Enter Max Range" name="number_max_range" value="<?=isset($edit_data) ? $edit_data->number_max_range : '';?>" required="">
		                            </div>
	                            </div>
                        	</div>

                        	<div id="ImageOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Image" ? '' : 'display: none;';?>">
                        		<div id="ImagetypeDiv" class="row col-md-12 ml-2">
                        			<label class="form-label">Images</label>
                        			<input class="form-control m-input" type="file" value="" name="answer_type_images[]" accept="image/*" multiple="" id="gallery-photo-add">

                                	<div class="imageselectedgallery" style="width: 100%;"></div>
                                	<div class="mt-3">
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
		                                    $answer_type_images = isset($edit_data) && $edit_data->answer_type_images ? explode(',',$edit_data->answer_type_images) : array();
		                                    foreach ($answer_type_images as $key => $value) {
		                                ?>
		                                	<img src="<?=site_url();?>uploads/answer_type_images/<?=$edit_data->checksheet_id.'_'.$edit_data->question_id;?>/<?=$value;?>" class="answer_type_image_class">
		                                <?php 
		                            		} 
		                            	?>
                                	</div>
                        		</div>
                        	</div>

                            <div id="resourceOption" style="<?=isset($edit_data) && $edit_data->answer_type == "Resource" ? '' : 'display: none;';?>">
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

                        </div>

                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Question Name<span id="alert">*</span>
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($question_id) ? $edit_data->question_name : '';?>" id="example-email-input" name="question_name" required="">
                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Question Information
                            </label>
                            <input class="form-control m-input" type="text" value="<?=isset($question_id) ? $edit_data->question_info : '';?>" name="question_info">
                        </div>
                        <div class="form-group m-form__group row">
                            <label for="example-email-input" class="form-label">
                                Tag Name
                            </label>
                            <select class="form-control m-select2" id="global_tag_id" name="global_tag_id">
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
                            <label for="example-email-input" class="form-label">
                                Question Image
                            </label>
                            <input class="form-control m-input" type="file" accept="image/*"  value="" name="question_image" onchange="readImageUpload(this);">
                            <img id="imagepreview" src="" alt="" />

                            <?php if(isset($edit_data) && $edit_data->question_image != ""){ 
                                $question_image = site_url().QUESTION_IMAGE_PATH.$edit_data->question_image;
                            ?>
                                <img style="border: 1px solid black;" src="<?=$question_image;?>" width="100" height="100">
                            <?php } ?>
                        </div>
                        <div class="form-group m-form__group row">
                            <input type="checkbox" name="is_critical_point_mapping" value="1" <?=(isset($edit_data) && $edit_data->is_critical_point_mapping == 1) ? "checked": ''; ?>>&nbsp; Critical Point Mapping&nbsp;&nbsp;&nbsp;
                            <input type="checkbox" name="show_external_view_flag" value="1" <?=!isset($edit_data) ? 'checked' : '';?> <?=(isset($edit_data) && $edit_data->show_external_view_flag == 1) ? "checked": ''; ?>>&nbsp; Show external view &nbsp;&nbsp;&nbsp;
                            <input type="checkbox" name="image_attachment" value="1" <?=(isset($edit_data) && $edit_data->image_attachment == 1) ? "checked": ''; ?> id="image_attachment">&nbsp; Enable Image Attachment &nbsp;&nbsp;&nbsp;
                            <span class="mandatory_image" <?=(isset($edit_data) && $edit_data->image_attachment == 1) ? 'style="display: block;"' : 'style="display: none;"' ?> >
                                <input type="checkbox" name="image_attachment_mandatory" value="1" <?=(isset($edit_data) && $edit_data->image_attachment_mandatory == 1) ? "checked": ''; ?> >&nbsp; Image Attachment Mandatory &nbsp;&nbsp;&nbsp;
                            </span>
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
                </form>
            </div>
        </div>
    </div>
    <!-- end question -->

    <div class="row">
        <div class="col-md-12" style="margin-bottom: 20px;text-align: right;">
            <a href="<?=site_url();?>admin/question/orderchange?checksheet_id=<?=$checksheet_id;?>"><button class="btn btn-primary">Change Preview</button></a>
        </div>
    </div>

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
                            <th>Question Info</th>
                            <th>Tag</th>
                            <th>Section Name</th>
                            <th>Answer Type</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($question_list !=''){
                                foreach ($question_list as $key => $value) {
                                    $tag_data = $this->Sitefunction->getIdWiseData("global_tags","global_tag_id",$value->global_tag_id);
                        ?>
                        <tr id="<?=$value->question_id;?>">
                            <td>
                                <?php if($value->answer_type == "Dropdown"){ ?>
                                    <a href="<?=site_url();?>admin/checksheet/option/question/add/<?=$value->question_id;?>"><textarea class="form-control question_name" rows="3" cols="10" id="question_name_<?=$value->question_id;?>" onclick="updateQue('<?=$value->question_id;?>','<?=$value->question_name;?>')" readonly style="color: blue;"><?=$value->question_name;?></textarea></a>
                                <?php }else{?>
                                <textarea class="form-control question_name" rows="3" cols="10" id="question_name_<?=$value->question_id;?>" onclick="updateQue('<?=$value->question_id;?>','<?=$value->question_name;?>')" readonly><?=$value->question_name;?></textarea>
                                <!-- <?=$value->question_name;?> -->
                                <?php } ?>
                            </td>
                            <td><?=$value->question_info;?></td>
                            <td><?=$tag_data ? $tag_data->global_tag_name : "";?></td>
                            <td><?=$value->section_name;?></td>
                            <td><?=$value->answer_type;?></td>
                            <td>
                                <input data-switch="true" class="question_status_change make-switch" rel="<?=$value->question_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->question_status) && $value->question_status == 0){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
                            </td>
                            <td>
                                <a href="<?=site_url();?>admin/question/list/<?=$checksheet_id;?>?question_id=<?=$value->question_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                <a href="<?=site_url();?>admin/question/delete/<?=$value->question_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        "drawCallback": function( settings ) {
            $(".question_status_change").bootstrapSwitch();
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
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            "drawCallback": function( settings ) {
                $(".question_status_change").bootstrapSwitch();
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
    });

    $(document).on('click', '#image_attachment', function(){
        if($('#image_attachment').prop('checked')){
            $('.mandatory_image').css('display', 'block');
        }else{
            $('.mandatory_image').css('display', 'none');
        }
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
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
</script>

<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.question_status_change', function(e, state) {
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
</script>

<script type="text/javascript">
    function cloneTableRow(id){
        var $tableBody = $("#"+id).find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    }
    function removeCloneRow(tableid,el){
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
        $(el).parents("tr").fadeOut('slow', function () {
            $(el).parents("tr").empty();
            $(el).remove();
        });
    }
    
    function removeCloneRowFromDatabase(id){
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
</script>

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

<!-- Option script -->
<script type="text/javascript">
	$('#is_number_range').change(function() {
        if($(this).is(":checked")) {
            $("#NumberRange").show();
        }else{
            $("#NumberRange").hide();
        }
    }).trigger("change");
    $('#IsRadioScoring').change(function() {
        if($(this).is(":checked")) {
            $("#RadioScoringDiv").show();
        }else{
            $("#RadioScoringDiv").hide();
        }
    }).trigger("change");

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
        if(answer_type == 'Resource'){
            $("#resourceOption").show();
        }else{
            $("#resourceOption").hide();
        }
    });
</script>
<script type="text/javascript">
    function updateQue($que_id,$old_que)
    {
        // var question_name = $(this).val();
        // alert(question_name);
        var hasFired = false;
        $("#question_name_"+$que_id).attr("readonly", false); 
        $("#question_name_"+$que_id).on("blur",function(e){
            var question_name = $(this).val();
            if(!hasFired && $old_que != question_name){
                if(question_name != '' && question_name != null){
                	var csrf_token = '<?=$this->security->get_csrf_hash();?>';
                    $.ajax({
                        url : site_url+"admin/audit/QuestionController/updateQueAjax",
                        type: 'POST',
                        data: {question_name:question_name,que_id:$que_id,csrf_token:csrf_token},
                        success: function (r) {
                            var data = JSON.parse(r);
                            if(data.status == 200){
                                Swal.fire("Success!", "Question Name Updated Successfully.", "success");
                                $("#question_name_"+$que_id).attr("readonly", true); 
                                location.reload();
                            }
                        },
                    });
                }else{
                    alert('Question Name field required!');
                }
            }

        });
    }
</script>
<!-- end -->