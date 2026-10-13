<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<style>
	.userAvatarImage{
		border-radius:40%;
		width: 100px;
		height: 100px;
		border: 1px solid black;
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
								Profile
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/user/profile/store" id="profileEditForm" novalidate enctype="multipart/form-data">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php if(isset($user_id)) { ?>
						<input type="hidden" name="user_id" id="user_id_id" value="<?=$user_id;?>">
					<?php } ?>

					<div class="m-portlet__body">

						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-12">
								<div class="form-group m-form__group row" style="text-align: center;display: block;">
									<?php
										if($edit_data->user_avatar !=''){
											$user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$edit_data->user_avatar;
										}else{

											$user_avatar = site_url().'assets/app/media/img/default_avatar.png';
										}
									?>
									<img id="imagepreview" class="userAvatarImage" src="<?=$user_avatar;?>" alt="" />
								</div>
								<div class="form-group m-form__group row" style="text-align: center;display: block;">
									<input class="" type="file" value="" name="user_avatar"  placeholder="Select User Image" onchange="readImageUpload(this);">
								</div>
							</div>
						</div>

						<div class="row col-md-12" style="margin-top: 20px;">

							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										First Name<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->firstname : '';?>" name="firstname" required="">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Last Name<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->lastname : '';?>" name="lastname" required="">
								</div>
							</div>
						</div>

						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Email<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="email" value="<?=isset($user_id) ? $edit_data->email : '';?>"  name="email" required="">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Employee Id
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($user_id) ? $edit_data->employee_id : '';?>" name="employee_id">
								</div>
							</div>
						</div>

						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Old Password
									</label>
									<input class="form-control m-input" type="text" value="" name="old_password">
									<p>Note :-> Old login password</p>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label class="form-label">
										Change Password
									</label>
									<input class="form-control m-input" type="text" value="" name="change_password">
									<p>Note :-> Please fill if you want to change password</p>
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
									<a href="<?=site_url();?>admin/users" type="reset" class="btn btn-secondary">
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
</div>

			
<?php $this->load->view("layout/footer");?>
