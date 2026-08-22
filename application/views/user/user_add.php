<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.select2-container{ width: 100% !important; border-radius: 20px;}
	.select2-selection{ border-radius: 20px !important; }
	.form-control{ border-radius: 20px; }
	.m-form.m-form--fit .m-form__content, .m-form.m-form--fit .m-form__heading, .m-form.m-form--fit .m-form__group{
		padding-left: 20px; padding-right: 0px;
	}
	.addUsers{
	    border: 1px solid;
	    text-align: center;
	    width: 30px;
	    height: 30px;
	    line-height: 30px;
	    border-radius: 20px;
	    background-color: darkgray;
	    color: #fff;
	    cursor: pointer;
	    margin-top: 10px;
	    margin-left: 10px;
	}
	.newCreate .col-md-2{ margin-top: 10px; }
</style>
<div class="m-content">

	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								User Add : &nbsp;&nbsp;&nbsp;&nbsp;
								<button class="btn btn-secondary mb-2" onclick="history.go(-2)">Back</button>
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/user/insert" id="profileEditForm" novalidate>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php if(isset($user_id)) { ?>
						<input type="hidden" name="user_id" id="user_id_id" value="<?=$user_id;?>">
					<?php } ?>
					<input type="hidden" name="user_qrcode" value="<?= isset($edit_data) && $edit_data->user_qrcode != NULL ? $edit_data->user_qrcode : '';?>">

					<div class="m-portlet__body">
						<div class="row col-md-12 userCreate">
							
							<?php if($edit_data): ?>
							<?php if($type != 'man') : ?>
							<div class="col-md-2 mb-3">
								<div class="form-group m-form__group row">
									<label class="form-label">User Role <span id="alert">*</span></label>
									<select name="user_role" class="form-control m-select2" required id="userroleList" required="">
										<option value="">--Select Role----</option>
										<?php
											$user_role_list = $this->CommonConnectionModel->getRoleList("user_role");
											foreach ($user_role_list as $key => $value) {
										?>
											<option value="<?=$value->role_id;?>" <?=isset($edit_data) && $edit_data->user_role == $value->role_id ? 'selected' : (!empty(set_value('user_role')) && set_value('user_role') == $value->role_id  ? 'selected' : '');?>><?=$value->role_name;?></option>
										<?php
											} 
										?>
									</select>
								</div>
							</div>
							<div class="col-md-2 mb-3">
								<div class="form-group m-form__group row">
									<label class="form-label">User Type <span id="alert">*</span></label>
									<select class="form-control m-select2" id="userTypeList" name="user_type" required>
										<option value="Normal" <?=isset($user_id) && $edit_data->user_type =='Normal' ? 'selected' : (!empty(set_value('user_type')) && set_value('user_type') == 'Normal' ? 'selected' : '');?>>Normal</option>
										<option value="Approver" <?=isset($user_id) && $edit_data->user_type =='Approver' ? 'selected' :  (!empty(set_value('user_type')) && set_value('user_type') == 'Approver' ? 'selected' : '');?>>Approver</option>

										<?php if(isset($user_id) && $edit_data->user_role == 3) { ?>
										<option value="Operator" <?=isset($user_id) && $edit_data->user_type =='Operator' ? 'selected' : (!empty(set_value('user_type')) && set_value('user_type') == 'Operator' ? 'selected' : '');?>>Operator</option>
										<?php } ?>
									</select>
								</div>
							</div>
							<?php endif; ?>
							<?php else:?>
								<input type="hidden" name="user_type" value="Normal">
								<input type="hidden" name="user_role" value="3">
							<?php endif;?>

							<div class="col-md-2">
								<div class="form-group m-form__group row">
									<?php if($edit_data): ?>
									<label class="form-label">
										First Name <span id="alert">*</span>
									</label>
									<?php endif;?>
									<input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->firstname : (!empty(set_value('firstname')) ? set_value('firstname') : '');?>" name="firstname" required="" placeholder="First Name *">
								</div>
							</div>
							<div class="col-md-2">
								<div class="form-group m-form__group row">
									<?php if($edit_data): ?><label class="form-label">Last Name</label><?php endif;?>
									<input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->lastname : (!empty(set_value('lastname')) ? set_value('lastname') : '');?>" name="lastname" placeholder="Last Name *">
								</div>
							</div>

							<div class="col-md-2">
								<div class="form-group m-form__group row">
									<?php if($edit_data): ?><label class="form-label">Email <span id="alert">*</span></label><?php endif;?>
									<input class="form-control m-input" type="email" value="<?=isset($user_id) ? $edit_data->email : (!empty(set_value('email')) ? set_value('email') : '');?>"  name="email" required="" readonly onfocus="this.removeAttribute('readonly');" placeholder="Email *">
								</div>
							</div>
                            <div class="col-md-2">
	                          <div class="form-group m-form__group row">
	                            <?php if($edit_data): ?><label class="form-label">Employee ID </label><?php endif;?>
	                            <input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->employee_id : (!empty(set_value('employee_id')) ? set_value('employee_id') : '');?>"  name="employee_id"  placeholder=" Employee Id">
	                          </div>
	                        </div>
							<div class="col-md-2">
								<?php
								//@kiran@22082026#passwordHashMigration - password is now a one-way bcrypt hash and can't be decrypted for display; admin must re-enter a password on every edit
								$password_de = '';
							?>
								<div class="form-group m-form__group row">
									<?php if($edit_data): ?>
										<label class="form-label">Password <span id="alert">*</span></label>
										<i class="fa fa-eye" onclick="showPassword()" style="cursor: pointer; right: 15px; top: 40px; position: absolute;"></i>
									<?php else:?>
										<i class="fa fa-eye" onclick="showPassword()" style="cursor: pointer; right: 15px; top: 12px; position: absolute;"></i>
									<?php endif;?>
									
									<input class="form-control m-input" type="password" value="<?=isset($user_id) ? $password_de : (!empty(set_value('password')) ? set_value('password') : '');?>" name="password" id="showPassword"  required="" placeholder="Password *">
								</div>
							</div>

							<!-- <div class="col-md-2">
								<div class="form-group m-form__group row">
									<?php if($edit_data): ?><label class="form-label">Gender</label><?php endif;?>
									<select class="form-control" id="gender" name="gender[]" placeholder="Gender">
										<option value="male" <?=isset($user_id) && $edit_data->gender =='male' ? 'selected' : (!empty(set_value('gender')) && set_value('gender') == 'male' ? 'selected' : '');?>>Male</option>
										<option value="female" <?=isset($user_id) && $edit_data->gender =='female' ? 'selected' : (!empty(set_value('gender')) && set_value('gender') == 'female' ? 'selected' : '');?>>Female</option>
									</select>
								</div>
							</div> -->

							<?php /*
							<div class="col-md-2">
								<div class="form-group m-form__group row">
									<!-- <label class="form-label">Modules</label> -->
									<select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" multiple>
										<?php foreach ($module_list as $key => $value) { 
											$selected_modules = isset($edit_data) && $edit_data->user_modules ? explode(',',$edit_data->user_modules) : array();
										?>
										<option value="<?=$value->module_id;?>" <?=in_array($value->module_id, $selected_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div><?php */?>
						</div>
						<div class="newCreate"></div>
						<?php if(!isset($user_id)){?>
						<div class="col-md-12">
							<div class="fa fa-plus addUsers"></div>	
						</div>
						<?php }?>
					</div>

					<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-10">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
									<?php if($type == 'man') { ?>
										<a href="<?=site_url('admin/digital/twin');?>" type="reset" class="btn btn-secondary">Cancel</a>
									<?php } else { ?>
										<a href="<?=site_url();?>admin/users" type="reset" class="btn btn-secondary">Cancel</a>
									<?php } ?>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	var plant_id = "<?=$edit_data->plant_id;?>";
</script>	
<?php } ?>

<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

	$('#userroleList').select2({
		placeholder:"Select User Role"
    });   
    $('#userTypeList').select2({
		placeholder:"Select User Type"
    });
    $('#user_modules').select2({
		placeholder:"Select Modules"
    });

</script>

<script type="text/javascript">
$('#userroleList').on('change',function (){
	var user_role = $(this).val();
	if(user_role ==4){
		$("#plantListDiv").css("display","none");
	}else{
		$("#plantListDiv").css("display","block");
	}

	if(user_role ==3 || user_role ==5 || user_role == 6){
		$("#DepartmentLocationDiv").css("display","inline-flex");
	}else{
		$("#DepartmentLocationDiv").css("display","none");
	}

	if(user_role == 3){
		var optionExists = ($('#userTypeList option[value="Operator"]').length > 0);
		if(!optionExists){
			var o = new Option("Operator", "Operator");
			$(o).html("Operator");
			$("#userTypeList").append(o);
		}
	}else{
		$("#userTypeList option[value='Operator']").remove();
	}

}).trigger('change');

</script>

<?php if($user_role == 4) { ?>
<script type="text/javascript">
	var site_id = "<?=$SITE_ID;?>";
	getPlantList_user(site_id);
</script>
<?php } ?>

<script type="text/javascript">
	
	$('#locationListSelect2').on('select2:select', function(e) {
		var location_id= $(this).val();
		getApproverListLocationWise(location_id);
	});
	$('#locationListSelect2').on('select2:unselect', function(e) {
		var location_id= $(this).val();
		getApproverListLocationWise(location_id);
	});
	$('#departmentListSelect2').on('select2:unselect', function(e) {
		var location_id= $("#locationListSelect2").val();
		getApproverListLocationWise(location_id);
	});
	$(document).on('click', '.addUsers', function(){
		$('.newCreate').append('<div class="multiUser row col-md-12 ">'+$('.userCreate').html()+'</div>');

		$('.newCreate').find('input[name="user_type"]').remove();
		$('.newCreate').find('input[name="user_role"]').remove();

		var length = $('.multiUser').length;//alert(length);
		//$('#user_modules').addClass('user_modules');

		//$('.multiUser').last().addClass('.user_modules');

		$('#user_modules').select2({
			placeholder:"Select Modules"
	    });
	})
	
	function getApproverListLocationWise(location_id)
	{	
		var department_id = $("#departmentListSelect2").val();
		
		$.ajax({
		    url : site_url+"admin/audit/ChecksheetController/ApproverListLocationWise",
		    type : 'GET',
		    data : {location_id:location_id,department_id:department_id},
		    timeout: 10000,
		    dataType: "json",
		    success : function(data) { 
				var $select_line = $('#subResourceList');
				var options = $select_line.data('select2').options.options;
				$select_line.empty();
				$.each(data.subresource_list, function(key, value) {
					$select_line.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
				});
		    },
		    error : function(request,error)
		    {
		        alert("Request: "+JSON.stringify(request));
		    }
		});
	}

	function showPassword() {
		/*var x = document.getElementById("showPassword");
		if (x.type === "password") {
			x.type = "text";
		} else {
			x.type = "password";
		}*/
	}

	$(document).on('click', '.fa-eye', function(){
		var y = $(this).parent().find(':input');
		if(y.attr('type') === "password"){
			y.attr('type','text');
		} else {
			y.attr('type','password');;
		}
		//alert(y);	
	});
</script>