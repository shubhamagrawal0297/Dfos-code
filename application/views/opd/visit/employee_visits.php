<?php 
	$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
	$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
	$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
	$company_id = $this->session->userdata('company_data')['company_id'];
	//$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$this->load->view("layout/header");
?>
<style>
	.form-control[readonly], .form-control {
	    border-color: #adadad;
	    color: #575962;
	}
	.validate
	{
		color: red;
		font-weight: bold;
	    font-size: 15px;
	}
	table#html_table > thead{
		border: 0;
	    background: rgb(30,62,158) !important;
	    color: white;
	    vertical-align: middle;
	}
	button.dt-button, div.dt-button, a.dt-button {
	    background: rgb(30,62,158) !important;
	    padding: 5px 19px;
	    color: white !important;
	    font-size: 15px;
	    text-align: right;
	    border: 0;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
	  	<div class="m-portlet__body">
			<!--begin: Search Form -->
			<?php $this->load->view("layout/flash_messages"); ?>
			<a href="<?=site_url();?>admin/opd/OPDDashboardController/printVisit?employee_id=<?=$employee->emp_id;?>" target="_blank" rel="noopener" ><button class="btn btn-primary pull-right m--margin-bottom-10">Print Details</button></a>
			<div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
        		<table width="100%" border="1" style="border: 1px solid #ddd;" align="center" cellpadding="10" cellspacing="0">
				  	<tr>
				    	<td width="15%">Name :</td>
				    	<td colspan="4" width="75%"><strong><?=$employee->firstname." ".$employee->lastname;?></strong></td>
				    	<td width="10%" rowspan="5" align="center" valign="middle">
						<?php if($employee->profile_picture !=''){ ?>
							<img src="<?=base_url();?>uploads/employee_image/<?=$employee->profile_picture;?>" width="150" height="150" />
						<?php }else{ 
						if($employee->gender == 'Male'){ ?>
							<img src="<?=site_url();?>assets/image_used/male_default.png" width="150" height="150" />
						<?php }else{ ?>
							<img src="<?=site_url();?>assets/image_used/female_default.png" width="150" height="150" />
						<?php } } ?>
						</td>
	      			</tr>
				  	<tr>
				    	<td width="15%">Father's Name :</td>
				    	<td colspan="4" width="75%"><strong><?=$employee->father_name;?></strong></td>
	      			</tr>
			          <!--<tr>
							    <td width="15%">Address :</td>
							    <td colspan="4" width="75%"><strong>
							      
							    </strong></td>
				      </tr>-->
				  	<tr>
					    <td colspan="2" width="25%">Employee Id :<strong>
					      <?=$employee->employee_id_no;?>
					      </strong></td>
					    <td width="25%">Mobile No. :<strong>
					      <?=$employee->mobile;?>
					      </strong></td>
					    <td colspan="2" width="40%">Email Id. :<strong>
					      <?=$employee->employee_email;?>
					      </strong></td>
	      			</tr>
				  	<tr>
				    	<td colspan="2" width="25%">Age :<strong><?php echo date_diff(date_create($employee->emp_dob), date_create('today'))->y; ?></strong></td>
				    	<td width="25%">Gender :<strong><?=$employee->gender;?></strong></td>
				    	<td colspan="2" width="40%">Blood Group :<strong><?=$employee->blood_group;?></strong></td>
	      			</tr>
				  	<tr>
				    	<td colspan="2" width="10%">Department :<strong>
				      	<?php  $dd = $employee->department_id;
					  		$d_name = $this->db->query("SELECT * FROM `departments` where department_id=$dd ")->row(); 
					  		echo $d_name->department_name; ?></strong></td>
				    	<td width="10%">Grade :<strong><?=$employee->emp_grade;?></strong></td>
				    	<td width="20%">Level :<strong><?=$employee->emp_lvl;?></strong></td>
				    	<td width="25%">Type Of Employment : <strong><?=$employee->contract_type;?></strong></td>
	      			</tr>
			  	</table>
		 		<form name="myForm" onsubmit="return validateForm();" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/opd/OPDDashboardController/patientVisit');?>" id="userInsert" novalidate="novalidate">
		 			<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
          			<div class="row col-md-12" style="margin-top: 20px;">
            			<input class="form-control m-input" type="hidden" value="<?=$employee->emp_id;?>" name="employee_id" required="required" />
        				<div class="col-md-4">
          					<div class="form-group m-form__group row">
            					<label for="example-text-input" class="form-label"> Description / Remark <span class="validate">*</span> </label>
            					<textarea name="remark" required="required" rows="1" class="form-control m-input"></textarea>
          					</div>
        				</div>
						<div class="col-md-2">
							<label for="example-text-input" class="form-label">Serious Case</label>
		  					<select class="form-control m-input" id="serious_case" name="serious_case">
								<option value="No">No</option>
								<option value="Yes">Yes</option>
							</select>
						</div>
        				<div class="col-md-4">
          					<div class="form-group m-form__group row">
            					<label for="example-text-input" class="form-label"> Sickness Tags</label>
        						<select class="form-control m-select2" id="tagsListSelect2" name="tag_ids[]" multiple="multiple">
          							<option value="">---Tags---</option>
          							<?php
										foreach ($tag_list as $key => $value) { ?>
          									<option value="<?=$value->tag_id;?>"  <?=isset($edit_data) && $edit_data->tag_id == $value->tag_id ? 'selected' : '';?>><?=$value->tag_name;?></option><?php } ?>
        						</select>
          					</div>
        				</div>
						<div class="col-md-2">
							<label for="example-text-input" class="form-label">Blood Pressure</label>
						  	<input type="text" class="form-control m-input" id="blood_pressure" name="blood_pressure">
						</div>
	    				<div class="row col-md-12" style="margin-top: 20px;" >
							<div class="field_wrapper row col-md-12">
			                    <table id="ank_table" style="margin-left: 30px;">
								   	<thead>
									<tr>
										<th>Medicine Furnished</th>
										<th>Quantity</th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
									</tr>
								   	</thead>
								   	<tbody>
									<tr class="ank_data_content">
										<td style="width: 200px;">
											<select class="form-control dy_add" id="medicineListSelect1" name="medicine_ids[]">
												<option value="">---Select Medicine---</option>
												<?php
												$Medicine_list = $this->Sitefunction->getIdWiseDataAllData("opd_medicines","company_id",$company_id);
												foreach ($Medicine_list as $key => $value) {
												?>
												<option value="<?=$value->medicine_id;?>" ><?=$value->medicine_name;?></option>
												<?php  } ?>
											</select>
										</td>
										<td style="width: 75px;"><input class="form-control m-input" type="number" min="0" value="0" name="qty[]"></td>
										<td><a href="javascript:void(0);" class="addbutton" title="Add field"><img src="<?php echo base_url("assets/image_used/add-icon.png"); ?>" style="margin-left: 15px;" /></a></td>
									</tr>
								   	</tbody>
								</table>
								<div class="col-md-3 col-sm-3" id="prescribed_by">
									<div class="form-group">
										<label>Prescribed By</label>
										<select class="form-control m-input" id="prescribed_by" name="prescribed_by">
											<option value="">Select Prescribed By</option>
											<?php 
												if($doctory_list != ''){
												foreach ($doctory_list as $key => $value) {
											?>
											<option value="<?php echo $value->doctor_id ?>"><?php echo $value->doctor_name ?></option>
											<?php } } ?>
									  	</select>
									</div>
								</div>	 
								<div class="col-md-2 col-sm-2" style="  margin-left: 8px;">
									<div class="form-group">
										<label>Referred Outside</label>
										<input type="checkbox" class="form-control m-input" id="chkBox" name="referred_outside" style="height: 28px;">
									</div>
								</div>				
								<div class="col-md-3 col-sm-3" id="doc_refer" style="display:none;">
									<div class="form-group">
										<label>Referred By <span class="required"> * </span>
										</label>
										<select class="form-control m-input" id="referred_by" name="referred_by">
											<option value="">Select Referred By</option>
											<option value="1">By Company Ambulance</option>
											<option value="2">By Self</option>
										</select>
									</div>
								</div>
							</div>
						</div>
			
			            <div class="col-md-1">
			              	<div class="form-group m-form__group row">
			              		<label for="submit" class="form-label">&nbsp;&nbsp;</label>
			              		<button type="submit" class="btn btn-primary"> Submit </button>
			              	</div>
			            </div>
          			</div>
        		</form>
        	<hr />
			<font style="float:right; color:#006; font-size:24px; font-weight:bold;">Patients Visits</font>	
			<div class="row align-items-center ">
				<!--<div class="col-xl-8 order-2 order-xl-1">
					<div class="form-group m-form__group row align-items-center">
					<div class="col-md-4">
							<div class="m-input-icon m-input-icon--left">
								<input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
								<span class="m-input-icon__icon m-input-icon__icon--left">
									<span>
										<i class="la la-search"></i>
									</span>
								</span>
							</div>
					  </div>
					</div>
				</div>-->
			</div>
    	</div>
		<table id="sample_1" width="100%">
			<thead>
				<tr>
				  	<th>Visit No</th>
				  	<th>Visit Date &amp; Time</th>
				  	<th>Symptoms</th>
                  	<th>Medicine Furnished </th>
				  	<th>Remark</th>
				  	<th>Serious Case</th>
				  	<th>Blood Pressure</th>
				  	<th>Referred Outside</th>
				  	<th>Referred By</th>
				  	<th>Prescribed By</th>
                </tr>
			</thead>
			<tbody>
				<?php if(!empty($visit_list)) : ?>
					<?php foreach ($visit_list as $key => $row) {
						$tagList = "";
						$md_list = "";
						if(!empty($row->tag_ids)){
							$tglist = explode(",",$row->tag_ids);
							foreach ($tglist as $tkey => $trow) {
								$opd_tags = $this->Sitefunction->getIdWiseData("opd_tags","tag_id",$trow);
								$tagList .= $opd_tags->tag_name."<br>";
							}
						}
						if(!empty($row->medicine_ids)){
							$mdList = explode(",",$row->medicine_ids);
							foreach ($mdList as $mkey => $mrow) {
								$opd_md = $this->Sitefunction->getIdWiseData("opd_medicines","medicine_id",$mrow);
								$md_list .= $opd_md->medicine_name."<br>";
							}
						} 
						$doctor = $this->Sitefunction->getIdWiseData("opd_doctor","doctor_id",$row->prescribed_by);
						?>
						
						<tr>
							<td><?=$row->visit_id;?></td>
							<td><?=$row->created_at;?></td>
							<td><?=$tagList;?></td>
							<td><?=$md_list;?></td>
							<td><?=$row->remark;?></td>
							<td><?=$row->serious_case;?></td>
							<td><?=$row->blood_pressure;?></td>
							<td><?=(!empty($row->referred_outside) && $row->referred_outside == "1" ? 'Yes' : 'No');?></td>
							<td>
								<?php if(!empty($row->referred_outside) && $row->referred_outside == "1") : ?>
								<?=(!empty($row->referred_by) && $row->referred_by == '1' ? 'By Company Ambulance' : 'By Self');?>	
								<?php endif; ?>
							</td>
							<td><?=(!empty($doctor) ? $doctor->doctor_name : '');?></td>
						</tr>
					<?php } ?>
				<?php endif;?>
			</tbody>
		  </table>

		  <!--end: Search Form -->

		  <!--begin: Datatable -->


		  <!--end: Datatable -->

	  </div>

	</div>

</div>

<?php if(isset($edit_data) && $edit_data !='') { ?>

<script type="text/javascript">

	var site_id = "<?=$edit_data->site_id;?>";

	var plant_id = "<?=$edit_data->plant_id;?>";

	var department_id_select2 = "<?=$edit_data->department_id;?>";

	var location_id_select2 = "<?=$edit_data->location_id;?>";

</script>	

<?php } ?>		

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script>
$(document).ready(function() {
    $('#sample_1').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ]
    } );
});
</script>

<script type="text/javascript">
	$('#tagsListSelect2').select2({
		placeholder:"Select Tags"
    });
    $('#medicineListSelect1').select2({
		placeholder:"Select Medicine"
    }); 	
</script>


<script>
$(document).ready(function(){
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button'); //Add button selector
    var wrapper = $('.field_wrapper'); //Input field wrapper
    var fieldHTML = '<div class="row col-md-12" style="margin-top: 20px;"><div class="field_wrapper row col-md-10"><div class="col-md-4"><div class="form-group m-form__group row"><label for="example-text-input" class="form-label">Medicine Furnished</label><select class="form-control" id="medicineListSelect2" name="medicine_ids[]" required><option value="">---Select Medicine---</option><?php $Medicine_list = $this->Sitefunction->getIdWiseDataAllData("opd_medicines","company_id",$company_id); foreach ($Medicine_list as $key => $value) { ?><option value="<?=$value->medicine_id;?>"  ><?=$value->medicine_name;?></option><?php  } ?></select></div></div><div class="col-md-3"><div class="form-group m-form__group row"><label for="example-text-input" class="form-label">Quantity</label><input class="form-control m-input" type="number" name="qty[]" required></div></div></div></div>'; //New input field html 
    // var x = 1; //Initial field counter is 1
    
    //Once add button is clicked
    $(addButton).click(function(){
        //Check maximum number of input fields
        if(x < maxField){ 
            x++; //Increment field counter
            $(wrapper).append(fieldHTML); //Add field html
        }
    });
    
    //Once remove button is clicked
    $(wrapper).on('click', '.remove_button', function(e){
        e.preventDefault();
        $(this).parent('div').remove(); //Remove field html
        x--; //Decrement field counter
    });
});
</script>

<script>
function loadElement()
{
	var rowCount = $('.ank_data_content').length+1;
	var htmlButton = '';
	if(rowCount != 1){
    
		htmlButton = '<td><a href="javascript:void(0);" class="addbutton" title="Add field"><img src="<?php echo base_url("assets/image_used/add-icon.png"); ?>" style="margin-left: 18px;"/></a>'
		+ '<a href="javascript:void(0);" class="deletebutton" title="Subtract field"><img src="<?php echo base_url("assets/image_used/remove-icon.png"); ?>" style="margin-left: 10px;width: 24px;"/></a></td> &nbsp;';
	}else{
    
		htmlButton = '<td><a href="javascript:void(0);" class="addbutton" title="Add field"><img src="<?php echo base_url("assets/image_used/add-icon.png"); ?> " style="margin-left: 18px;"/></a></td>';	
	}
	var content='<tr class="ank_data_content">'
					+'<td style="width: 200px;"><select class="form-control dy_add" id="medicineListSelect'+rowCount+'" name="medicine_ids[]" required><option value="">---Select Medicine---</option><?php $Medicine_list = $this->Sitefunction->getIdWiseDataAllData("opd_medicines","company_id",$company_id); foreach ($Medicine_list as $key => $value) { ?> <option value="<?=$value->medicine_id;?>" ><?=$value->medicine_name;?></option> <?php  } ?> </select></td>'
					+'<td style="width: 75px;"><input class="form-control m-input" id="validateNumber" type="number" min="1" value="1" name="qty[]" required></td>'
					+htmlButton;
				+'</tr>';
				
				$('#ank_table').append(content);
				
				$('#medicineListSelect'+rowCount).select2({
        		    placeholder:"Select Medicine"
                });
}
// $(document).ready(function(){	
	// loadElement();
// });
$(document).on('click', '.addbutton', function(){			
	loadElement();
	
});
	
$(document).on('click', '.deletebutton', function(){			
	$(this).closest('tr').remove();
});

$(document).ready(function(){
  $('#chkBox').click(function (){
    if ($(this).is(':checked')){
		$("#doc_refer").removeAttr("style");
		$("#referred_by").attr("required", "true");
    }else{
		$("#doc_refer").attr("style", "display: none;");
		$("#referred_by").removeAttr("required", "false");
    }
  });
});

</script>


