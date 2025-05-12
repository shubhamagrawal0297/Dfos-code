<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" href="<?php echo get_react_asset('main.css'); ?>">
<style>
	.userAvatarImage{
		border-radius:50%;
		width: 100px;
		height: 100px;
		border: 1px solid black;
		padding: 0;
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
					<div style="float:right; margin-top:15px;">
                        <!-- <button type="button" class="btn btn-primary" id="btnAddUserGroup" style="float:right;margin-bottom: 4px;margin-left: 10px;"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;&nbsp;Manage Groups</button> -->
                        <a href="<?= site_url();?>admin/user/change-password" class="ml-2 btn btn-primary" title="Change Password">Change Password </a>
                    </div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<div id="root"></div>
			</div>
		</div>
	</div>
</div>

			
<?php $this->load->view("layout/footer");?>
<script src="<?php echo get_react_asset('main.js'); ?>"></script>