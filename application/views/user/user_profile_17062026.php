<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style>
	.userAvatarImage{
		border-radius:50%;
		width: 100px;
		height: 100px;
		border: 1px solid black;
	}
	.removeImage{
		font-size: 10px;
	    positon: relative;
	    position: absolute;
	    top: 10px;
	    left: 53%;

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
								Edit Profile
							</h3>
						</div>
					</div>
					<?php if($edit_data->user_role != 1):?>
					<div style="float:right; margin-top:15px;">
                        <!-- <button type="button" class="btn btn-primary" id="btnAddUserGroup" style="float:right;margin-bottom: 4px;margin-left: 10px;"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;&nbsp;Manage Groups</button> -->
                        <a href="<?= site_url();?>admin/user/change-password" class="ml-2 btn btn-primary" title="Change Password">Change Password </a>
                    </div>
					<?php endif;?>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/user/profile/store" id="profileEditForm" novalidate enctype="multipart/form-data">

					<input type="hidden" name="csrf_token"
                                                        value="<?= $this->security->get_csrf_hash(); ?>" />

					<input type="hidden" name="company_id" id="company_id_id" value="<?= $company_id; ?>" />

					<?php if(isset($user_id)) { ?>
						<!-- //@gunjan@16092024 - #vaptreport - Account Takeover via IDOR on Profile Update -->
						<!-- <input type="hidden" name="user_id" id="user_id_id" value="<?=$user_id;?>"> -->
						<input type="hidden" name="user_id" id="user_id_id" value="<?=$this->Sitefunction->encrypt($user_id);?>">
						<!-- @end -->
					<?php } ?>

					<div class="m-portlet__body">
						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-12">
								<div class="form-group m-form__group row" style="text-align: center;display: block;">
									<?php
										// @maulik@11102024 - ## add condition for null check
										if($edit_data->user_avatar !='' || $edit_data->user_avatar != null){
											$user_avatar = IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$edit_data->user_avatar;
											if(file_exists($user_avatar)){
												$user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$edit_data->user_avatar;
											} else {
												$user_avatar = site_url().'assets/app/media/img/default_user.png';
											}
										}else{
											$user_avatar = site_url().'assets/app/media/img/default_user.png';
										}
									?>
									<img id="imagepreview" class="userAvatarImage" src="<?=$user_avatar;?>" alt="" />
									<!-- <a class="removeImage"><strong style="font-size: 22px;color: red;">X</strong></a> -->
								</div>
								<div class="form-group m-form__group row" style="text-align: center;display: block;">
									<input class="" type="file" value="" accept="image/*" name="user_avatar"  placeholder="Select User Image" onchange="readImageUpload(this);">
								</div>
							</div>
						</div>

						<div class="row col-md-12" style="margin-top: 20px;">

							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										First Name<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->firstname : '';?>" name="firstname" required="" onkeypress="return (event.charCode > 64 && 
        							event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)"> <!-- @maulik@15102024 - ## prevent number and spetial characters --> <!--@kiran@26052025 - 385906 - Edit Profile First name & last name to be disabled - API --> <!---//@kiran@06112025 - Improvement - Allow user to edit first name & last name in my profile screen-->
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Last Name<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->lastname : '';?>" name="lastname" required="" onkeypress="return (event.charCode > 64 && 
        							event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.keyCode==32)"> <!-- @maulik@15102024 - ## prevent number and spetial characters --><!--@kiran@26052025 - 385906 - Edit Profile First name & last name to be disabled - API --> <!---//@kiran@06112025 - Improvement - Allow user to edit first name & last name in my profile screen-->
								</div>
							</div>
						</div>

						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Email<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="email" value="<?=isset($user_id) ? $edit_data->email : '';?>"  name="email" required="" readonly> <!-- @maulik@24012025 ## disabled email edit -->
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Employee Id
									</label>
									<!-- @maulik@26122024 - ## Add employee prefix along with employee id -->
									<div style="display:flex;width: 100%;">
										<input class="form-control m-input" style="width: 30% !important;" type="text" name="employee_id_prefix" id="emp_id_prefix" value="<?= isset($emp_id_prefix) ? $emp_id_prefix : ''; ?>" readonly> <!-- @maulik@06012025 - ## Add name attribute -->
										<input class="form-control m-input" type="text" value="<?= isset($user_id) ? $edit_data->employee_id : ''; ?>" name="employee_id" readonly>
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
									<a href="<?=site_url();?>admin/user/profile" type="reset" class="btn btn-secondary">
										Cancel
									</a>
									<!-- @maulik@11102024 - ## removed delete account button from here -->
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

			
<?php $this->load->view("layout/footer");?>