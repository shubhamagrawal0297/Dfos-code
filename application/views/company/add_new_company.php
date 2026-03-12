<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	.form-check-input{
		margin-left: 0;
	}
	.plusIcon{
        float: right;
        margin-top: 23px;
        margin-right: 5px;
        cursor:pointer;
    }
</style>
<div class="m-content">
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
                                Company Add
                            </h3>
                        </div>
                    </div>
					<div class="plusIcon">
                        <a href="<?= site_url() ?>admin/company/list" class="btn btn-secondary">Back</a>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/company/register" method="post" id="registerForm" enctype="multipart/form-data" novalidate>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<input type="hidden" name="register_admin" value="yes">

					<?php
						if(isset($company_id) && $company_id){
					?>
					<input type="hidden" name="company_id" value="<?=$company_id;?>">
					<input type="hidden" name="company_admin_id" id="user_id_id" value="<?=isset($company_admindata) && $company_admindata !='' ? $company_admindata->user_id : "";?>">
					<?php } ?>
					
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="col-md-6">
									<div class="form-group">
										<label>Industry <span style="color:red;">*</span> </label>
										<select id="industry_id" name="industry_id" class="form-control" required="">
											<option value=""></option>
											<?php
												$industry_list = $this->Sitefunction->getTableData("industries");
												foreach ($industry_list as $key => $value) {
											?>
												<option value="<?=$value->industry_id;?>" <?=isset($company_id) && $edit_data->industry_id == $value->industry_id ? "selected" : "";?>><?=$value->industry_name;?></option>
											<?php
												}
											?>
											<?php
											?>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Company Name *</label>
										<input class="form-control m-input" type="text" placeholder="Company name" name="company_name" data-current="<?=isset($company_id) ? $edit_data->company_name : "";?>" value="<?=isset($company_id) ? $edit_data->company_name : "";?>" required="">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Firstname</label>
										<input class="form-control m-input" type="text" placeholder="Firstname" name="firstname" value="<?=isset($company_id) ? $company_admindata->firstname : "";?>" required="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Lastname</label>
										<input class="form-control m-input" type="text" placeholder="Lastname" name="lastname" value="<?=isset($company_id) ? $company_admindata->lastname : "";?>" required="">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Email</label>
										<input class="form-control m-input" type="text" placeholder="Email" name="email" value="<?=isset($company_id) ? $company_admindata->email : "";?>" autocomplete="off" required="">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Password</label>
										<input class="form-control m-input" type="text" placeholder="Password" id="password" name="password" value="<?=isset($company_id) ? $company_admindata->password : "";?>" required="" autocomplete="off">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-12">
									<div class="form-group">
										<label>Company Base URL</label>
										<input class="form-control m-input" type="text" placeholder="Company Base URL" name="company_base_url" autocomplete="off" value="<?=isset($company_id) ? $edit_data->company_base_url : "";?>">
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Employee-Id Prefix</label>
										<input class="form-control m-input" type="text" placeholder="Emp Id Prefix" name="emp_id_prefix" autocomplete="off" value="<?=isset($company_id) ? $edit_data->emp_id_prefix : "";?>">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>Company Logo</label>
										<input type="file" accept="image/*" name="company_logo" class="form-control" onchange="readImageUpload1(this);"> <!-- @maulik@12122024  ## add onchange event -->
										<?php if(isset($edit_data) && $edit_data->company_logo): ?>
											<img src="<?=site_url();?>uploads/company_logos/<?=$edit_data->company_logo;?>" width="100" height="100">
										<?php endif;?>
										<img id="imagepreview" src="" alt="" style="margin-top:5px;margin-left:5px;"/> <!-- @maulik@12122024  ## add company logo preview -->
									</div>
								</div>
							</div>
							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<!-- <label>Super Dashboard Status</label>
										<input class="form-control m-input" type="text" placeholder="Company Base URL" name="company_base_url" autocomplete="off" value="<?=isset($company_id) ? $edit_data->company_base_url : "";?>"> -->
										<label class="m-checkbox m-checkbox--solid m-checkbox--state-brand">
											<input type="checkbox" name="super_dashboard_status" value="1" <?=!empty($edit_data) && $edit_data->super_dashboard_status == "1" ? "checked" : ''; ?> >
											Super Dashboard Status
											<span></span>
										</label>
									</div>
									<?php if($company_id && $company_id > 0) : ?>
										<div class="form-group">
											<label class="m-checkbox m-checkbox--solid m-checkbox--state-brand">
												<input type="checkbox" name="employee_salary_status" value="1" <?=!empty($edit_data) && $edit_data->employee_salary_status == 1 ? "checked" : ''; ?> >
												Employee Salary
												<span></span>
											</label>
										</div>
									<?php endif; ?>
								</div>
								<!--@gunjan@11062024-Add Theme color input-->
								<div class="col-md-6">
									<div class="form-group">
										<label>Theme color</label>
										<input type="color" name="theme_color" id="theme_color"  value="<?=isset($company_id) ? $edit_data->theme_color : "#000000";?>">
										<!-- @kiran@23042025-Improvement - Welcome text color set option for either white or black -->
										&nbsp;&nbsp;&nbsp;
										<label>Font color</label>
										<input type="color" name="font_color" id="font_color"  value="<?=isset($company_id) && $edit_data->font_color ? $edit_data->font_color : "#ffffff";?>">
										<!-- end -->
									</div>
								</div>
								<!--@end-->
							</div>

							<div class="col-md-12 row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Valid Till</label>
										<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="valid_till" value="<?=(!empty($edit_data) && $edit_data->valid_till != '0000-00-00' ? date('m/d/Y',strtotime($edit_data->valid_till)) : '');?>" placeholder="MM/DD/YYYY" />
									</div>
								</div>
								<div class="col-md-6">
									<label>Production Planning</label>
									<div class="form-group">
										<div class="form-check form-check-inline">
										  	<input class="form-check-input" type="radio" name="production_planning_type" id="inlineRadio1" value="quantity" <?=(!empty($edit_data) && $edit_data->production_planning_type == "quantity" ? "checked" : (!empty($edit_data) && $edit_data->production_planning_type == "time" ? '' : 'checked')); ?> >
										  	<label class="form-check-label" for="inlineRadio1">Quantity Based</label>
										</div>
										<div class="form-check form-check-inline">
										  	<input class="form-check-input" type="radio" name="production_planning_type" id="inlineRadio2" value="time" <?=!empty($edit_data) && $edit_data->production_planning_type == "time" ? "checked" : ''; ?> >
										  	<label class="form-check-label" for="inlineRadio2">Time Based</label>
										</div>
										<div class="form-check form-check-inline">
										  	<input class="form-check-input" type="radio" name="production_planning_type" id="inlineRadio3" value="shift" <?=!empty($edit_data) && $edit_data->production_planning_type == "shift" ? "checked" : ''; ?> >
										  	<label class="form-check-label" for="inlineRadio3">Shift Based</label>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<div class="row">
                            <!-- <div class="col-2"></div> -->
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <a href="<?=site_url();?>admin/company/list" class="btn btn-secondary"> Cancel</a>
                            </div>
                        </div>
					</div>
				</form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<!-- @maulik@06092024 - make it searchable -->
<script type="text/javascript">
	$("#industry_id").select2({
		placeholder:"Select Industry"
    });
	$("#datepicker_todate").datepicker();//@kiran@06022025
</script>

<!-- @maulik@12122024  ## add company logo preview -->
<script type="text/javascript">
    function readImageUpload1(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagepreview')
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<!-- end@maulik -->