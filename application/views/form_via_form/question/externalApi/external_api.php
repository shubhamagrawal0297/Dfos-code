<?php 
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
$this->load->view("layout/header");

?>
<style type="text/css">
	
	.form-check-input {
    margin-left: 0px !important;
}

.round-switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 20px;
            margin-bottom: 14px;
        }

        .round-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .round-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            border-radius: 15px; /* Make it round */
            transition: .4s;
        }

        .round-slider:before {
            position: absolute;
            content: "";
            height: 15px;
            width: 15px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            border-radius: 50%; /* Make it round */
            transition: .4s;
        }

        input:checked + .round-slider {
            background-color: #17d346;
        }

        input:checked + .round-slider:before {
            transform: translateX(20px);
        }
</style>

<div class="m-content">

	<h4 style="text-align: center;color: darkblue;"><?=$question_name;?></h4>
	
	<!-- Question start -->
	<div class="row">
		<div class="col-md-12 mb-3" style="text-align: right;">
			<a class="btn btn-primary" href="<?=site_url();?>admin/formviaform/main/field/section-details/<?=$form_id;?>/<?=$section_id?>">Back to Question</a>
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
								External Api Configuration - <?=$form_name?>
							</h3>
						</div>
					</div>
				</div>

				<?php $this->load->view("layout/flash_messages"); ?>

				<form class="m-form m-form--fit m-form--label-align-right" method="post" id="questionForm" action="<?=site_url();?>admin/formviaform/question/external/api/store" enctype="multipart/form-data" novalidate>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php if(isset($opt_question_id)) { ?>
						<input type="hidden" name="opt_question_id" value="<?=$opt_question_id;?>">
					<?php } ?>
					<input type="hidden" name="fvf_main_field_id" value="<?=$fvf_main_field_id;?>">

					<div class="m-portlet__body">
						<div class="col-md-12">
							Note: For Dynamic Answer: {answer} , For Dynamic Header Token: {authorization}.
						</div>
						<div class="col-md-12">
							<div class="input-group mb-3">
								<div class="input-group-prepend">
									<div class="input-group-text">
										<select class="form-control" name="apiMethod" style="width:100%;border-radius: 0.25rem 0 0 0.25rem;background-color: #eee;">
											<option <?=($extapiData['method'][0]['parameter_value'] == 'GET')?'selected':''?>>GET</option>
											<option <?=($extapiData['method'][0]['parameter_value'] == 'POST')?'selected':''?>>POST</option>
										</select>
									</div>
								</div>
								<input type="text" class="form-control" name="apiURL" value="<?=$extapiData['url'][0]['parameter_value']?>" aria-label="Text input with checkbox" required>
							</div>

							<ul class="nav nav-tabs" id="myTab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="parameter-tab" data-toggle="tab" href="#parameter" role="tab" aria-controls="parameter" aria-selected="true" onclick="changeForm('parameterTable')">PARAMTER</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="header-tab" data-toggle="tab" href="#header" role="tab" aria-controls="header" aria-selected="false" onclick="changeForm('headerTable')">HEADER</a>
								</li>
								<li class="nav-item">
									<?php 
									// $bodyType = $extapiData['bodyType'][0]['parameter_value'] ? $extapiData['bodyType'][0]['parameter_value'] : 'formData';

									?>
									<a class="nav-link" id="body-tab" data-toggle="tab" href="#body" role="tab" aria-controls="body" aria-selected="false" onclick="bodyType('<?=$btype;?>')">BODY</a>
								</li>
							</ul>
							<div class="tab-content" id="myTabContent">
								<div class="tab-pane fade show active" id="parameter" role="tabpanel" aria-labelledby="parameter-tab">
									<table id="parameterTable" border="1" width="100%">
										<thead>
											<th style="text-align:center">Key</th>
											<th style="text-align:center">Value</th>
										</thead>
										<?php foreach ($extapiData['parameter'] as $key => $value) { ?>
											<tr class="js-row">
												<td><input type="text" value="<?=$value['parameter_key']?>" name="parameterKey[]" class="form-control" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
												<td><input type="text" value="<?=$value['parameter_value']?>" name ="parameterVal[]" class="form-control" style="border-radius: 0;" placeholder="Value"  onfocus="addNewRow()"></td>
											</tr>

										<?php } ?>
										<tr class="js-row">
											<td><input type="text" name="parameterKey[]" class="form-control" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
											<td><input type="text" name ="parameterVal[]" class="form-control" style="border-radius: 0;" placeholder="Value"  onfocus="addNewRow()"></td>
										<!-- Add more columns as needed -->
										</tr>
									</table>
								</div>
								<div class="tab-pane fade" id="header" role="tabpanel" aria-labelledby="header-tab">
									<table id="headerTable" border="1" width="100%">
										<thead>
											<th style="text-align:center">Key</th>
											<th style="text-align:center">Value</th>
										</thead>
										<?php foreach ($extapiData['header'] as $key => $value) { ?>
											<tr class="js-row">
												<td><input type="text" value="<?=$value['parameter_key']?>" class="form-control" name="headerKey[]" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
												<td><input type="text" value="<?=$value['parameter_value']?>" class="form-control" name="headerVal[]" style="border-radius: 0;" placeholder="Value" onfocus="addNewRow()"></td>
											<!-- Add more columns as needed -->
											</tr>
										<?php } ?>
										<tr class="js-row">
											<td><input type="text" class="form-control" name="headerKey[]" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
											<td><input type="text" class="form-control" name="headerVal[]" style="border-radius: 0;" placeholder="Value" onfocus="addNewRow()"></td>
										<!-- Add more columns as needed -->
										</tr>
									</table>
								</div>

								<div class="tab-pane fade" id="body" role="tabpanel" aria-labelledby="body-tab">

									<div class="form-check form-check-inline">
  										<input class="form-check-input" style="margin-left:0px ;" type="radio" <?=(empty($extapiData) || $extapiData['bodyType'][0]['parameter_value'] == 'form-data')?'checked':''?> onclick="bodyType('formData')" name="bodyVal" value="form-data">
  										<label class="form-check-label" for="inlineRadio1">form-data</label>
									</div>
									<div class="form-check form-check-inline">
  										<input class="form-check-input" style="margin-left:0px ;" type="radio" <?=($extapiData['bodyType'][0]['parameter_value'] == 'x-www-form-urlencoded')?'checked':''?> name="bodyVal" onclick="bodyType('urlencodeData')" value="x-www-form-urlencoded">
  										<label class="form-check-label" for="inlineRadio2">x-www-form-urlencoded</label>
									</div>
									<div class="form-check form-check-inline">
  										<input class="form-check-input" style="margin-left:0px ;" type="radio" <?=($extapiData['bodyType'][0]['parameter_value'] == 'raw')?'checked':''?> name="bodyVal" onclick="bodyType('rawData')" value="raw">
  										<label class="form-check-label" for="inlineRadio3">raw</label>
									</div>

									<div class="form-check form-check-inline">
										<select name="rawType" id="rawType" style="display:none;">
											<option value="Text" <?=(empty($extapiData) || $extapiData['rawType'][0]['parameter_value'] == 'Text')?'selected':''?>>Text</option>
											<option value="Javascript" <?=($extapiData['rawType'][0]['parameter_value'] == 'Javascript')?'selected':''?>>Javascript</option>
											<option value="JSON" <?=($extapiData['rawType'][0]['parameter_value'] == 'JSON')?'selected':''?>>JSON</option>
											<option value="HTML" <?=($extapiData['rawType'][0]['parameter_value'] == 'HTML')?'selected':''?>>HTML</option>
											<option value="XML" <?=($extapiData['rawType'][0]['parameter_value'] == 'XML')?'selected':''?>>XML</option>
										</select>
									</div>

									<div id="formData">
										<table id="formDataTable" border="1" width="100%">
											<thead>
												<th style="text-align:center">Key</th>
												<th style="text-align:center">Value</th>
											</thead>
											<?php foreach ($extapiData['form-data'] as $key => $value) { ?>
												<tr class="js-row">
													<td><input type="text" value="<?=$value['parameter_key']?>" class="form-control" name="formDataKey[]" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
													<td><input type="text" value="<?=$value['parameter_value']?>" class="form-control" name="formDataVal[]" style="border-radius: 0;" placeholder="Value" onfocus="addNewRow()"></td>
												<!-- Add more columns as needed -->
												</tr>
											<?php } ?>
											<tr class="js-row">
												<td><input type="text" class="form-control" name="formDataKey[]" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
												<td><input type="text" class="form-control" name="formDataVal[]" style="border-radius: 0;" placeholder="Value" onfocus="addNewRow()"></td>
											<!-- Add more columns as needed -->
											</tr>
										</table>
									</div>
									<div id="urlencodeData" style="display: none;">
										<table id="urlencodeDataTable" border="1" width="100%">
											<thead>
												<th style="text-align:center">Key</th>
												<th style="text-align:center">Value</th>
											</thead>
											<?php foreach ($extapiData['x-www-form-urlencoded'] as $key => $value) { ?>
												<tr class="js-row">
													<td><input type="text" value="<?=$value['parameter_key']?>" class="form-control" name="urlencodeDataKey[]" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
													<td><input type="text" value="<?=$value['parameter_value']?>" class="form-control" name="urlencodeDataVal[]" style="border-radius: 0;" placeholder="Value" onfocus="addNewRow()"></td>
												<!-- Add more columns as needed -->
												</tr>
											<?php } ?>
											<tr class="js-row">
												<td><input type="text" class="form-control" name="urlencodeDataKey[]" style="border-radius: 0;" placeholder="Key" onfocus="addNewRow()"></td>
												<td><input type="text" class="form-control" name="urlencodeDataVal[]" style="border-radius: 0;" placeholder="Value" onfocus="addNewRow()"></td>
											<!-- Add more columns as needed -->
											</tr>
										</table>
									</div>
									<div id="rawData" style="display: none;">
										<textarea name="rawData" class="form-control" rows="10"><?=$extapiData['raw'][0]['parameter_value'];?></textarea>
									</div>

								</div>
							</div>
							<div class="form-group m-form__group row pl-0 pr-0">
								<div class="col-md-2">
		                            <label class="round-switch">
		                                <input type="checkbox" <?=($extapiData['responseSave'][0]['parameter_value'] == '1')?'checked':''?> name="saveResponse" value="1">

		                                <span class="round-slider"></span>
		                            </label>
		                            Save Response
		                        </div>
		                        <div class="col-md-2">
		                            <label class="round-switch">
		                                <input type="checkbox" <?=(empty($extapiData) || $extapiData['apiStatus'][0]['parameter_value'] == '1')?'checked':''?> name="apiStatus" value="1">

		                                <span class="round-slider"></span>
		                            </label>
		                            Enable Api
		                        </div>
		                        <div class="col-md-2">
		                            <label class="round-switch">
		                                <input type="checkbox" <?=($extapiData['alwaysNew'][0]['parameter_value'] == '1')?'checked':''?>  name="alwaysNew" value="1">

		                                <span class="round-slider"></span>
		                            </label>
		                            Always New
		                        </div>
		                        <div class="col-md-6">
		                        	<!-- <div class="form-check form-check-inline"> -->
										<a class="btn btn-primary" style="color: #fff;float: right; padding: 0.5rem 0.8rem;" onclick="getApiData()">Fetch Data</a>
									<!-- </div> -->
		                        </div>
	                        </div>
							<!-- div class="form-check form-check-inline">
								<input class="form-check-input" style="margin-top: 13%;" <?=($extapiData['responseSave'][0]['parameter_value'] == '1')?'checked':''?> value="1" type="checkbox" name="saveResponse">
								<label class="form-check-label" style="margin-top: 10%;" for="inlineRadio1">Save Response</label>
							</div> -->
							
							<textarea name="responseData" id="responseData" class="form-control mt-2" rows="10"><?=$extapiData['response'][0]['parameter_value']?></textarea>
                            <label class="form-label mt-3">Parameters</label>
                            <select class="form-control m-select2" name="api_parameters[]" id="api_parameters" style="width: 100%;" multiple="">
                            	<?php
                            	$api_parameters = explode(',', $extapiData['api_parameters'][0]['parameter_value']);
                            	 foreach($api_parameters as $value){ ?>
                            		<option value="<?=$value?>" selected><?=$value?></option>
                            	<?php } ?>
                            </select>
                            <div class="form-group mt-3">
                            	<label class="form-label" style="width: 100%;">Answer View Type</label>
	                            <div class="form-check form-check-inline">
									<input class="form-check-input" style="margin-left:0px ;" type="radio" <?=(empty($extapiData) || $extapiData['api_view_type'][0]['parameter_value'] == 'Textbox')?'checked':''?> name="api_view_type" value="Textbox">
									<label class="form-check-label" for="inlineRadio1">Textbox</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" style="margin-left:0px ;" type="radio" <?=($extapiData['api_view_type'][0]['parameter_value'] == 'QrBarCode')?'checked':''?> name="api_view_type" value="QrBarCode">
									<label class="form-check-label" for="inlineRadio2">QrBarCode</label>
								</div>
                            	
                            </div>
                            <!-- </div> -->

							<!-- @kiran@20052025#externalapijson - 385470 - Feature - Implement Dcode in dfos for external api validation - API-->
							<div class="form-group mt-3">
								<label class="form-label" style="width: 100%;"><b>External API JSON </b><small>(Validation JSON)</small></label>
								<textarea class="form-control" style="margin-left:0px;" name="external_json_data" rows="5"><?= 
									isset($extapiData['external_json_data'][0]['parameter_value']) ? 
									htmlspecialchars(json_encode(json_decode($extapiData['external_json_data'][0]['parameter_value']), JSON_PRETTY_PRINT)) : 
									'' 
								?></textarea>
							</div>
							<!-- end@kiran -->
							 
						</div>
					</div>
					<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<!-- <div class="col-2"></div> -->
								<div class="col-10">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
									<a href="<?=site_url('admin/formviaform/main/field/section-details/'.$form_id.'/'.$section_id);?>" class="btn btn-secondary">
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

</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
var form;
var table;
var firstRow;

$(function(){
	$('#api_url_dd').select2({
        placeholder: "Select API"
    });
});

function changeForm(arg){
	form = document.querySelector("#"+arg);
	table = form.querySelector(":scope > tbody");
	firstRow = table.querySelector(".js-row");
}



function addNewRow(){
	debugger;
	if (!checkForInvalidRow()) {
	  appendTableRow();
	}
}

function checkForInvalidRow() {
  const rows = Array.from(table.querySelectorAll(".js-row"));
  const hasValue = (input) => input.value !== "";

  return rows.some((row) => {
	const inputs = Array.from(row.querySelectorAll('input[type="text"]'));
	return !inputs.some(hasValue);
  });
}

function appendTableRow() {
  const cloned = firstRow.cloneNode(true);

  cloned.querySelectorAll("input").forEach((i) => {
	i.value = "";
  });

  table.append(cloned);
}   

// bodyType('<?=$btype;?>')
function bodyType(arg) {
	$('#formData').css('display','none');
	$('#urlencodeData').css('display','none');
	$('#rawData').css('display','none');
	$('#rawType').css('display','none');

	$('#'+arg).css('display','block');
	if(arg=='urlencodeData' || arg=='formData'){
		changeForm(arg+'Table');
	}

	if(arg=='rawData'){
		$('#rawType').css('display','block');
	}
}

function getApiData() {

    var selectbox_param = $("#api_parameters");
	var data = $('#questionForm').serialize();
	var formData1 = new FormData();
	$('#responseData').val('');
	selectbox_param.empty();
	$.ajax({
        type: 'post',
        url: site_url+"admin/formviaform/question/external/api/fetch",
        data : {data:data},
        success: function (response){
        	if(response == undefined || response == null || response == ''){
        		$('#responseData').val('Error: Response is empty');
        		return;	
        	}
            var data = JSON.parse(response);
            $('#responseData').val(JSON.stringify(data['all_data'], null, 2));
            var para = data['parameter'];
            if(para != null){
	            for (var i=0; i<para.length; i++) {
	                selectbox_param.append('<option value="' + para[i] + '">' + para[i] + '</option>');
	            }

            }
        }
    });   
}

$('#api_parameters').select2({
    placeholder:"Select Parameters"
});

</script>

<script type="text/javascript">

<?php if($extapiData['method'][0]['parameter_value']=='POST'){ ?>
	$('[href="#body"]').tab('show');
	bodyType('<?=$btype;?>')
<?php } else { ?>
	changeForm('parameterTable');
<?php } ?>
</script>