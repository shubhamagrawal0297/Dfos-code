<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Reset Password
		</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="<?=getWebDescription();?>">
		<!--begin::Web font -->
		<script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
		<script>
          WebFont.load({
            google: {"families":["Poppins:300,400,500,600,700","Roboto:300,400,500,600,700"]},
            active: function() {
                sessionStorage.fonts = true;
            }
          });
		</script>
		<!--end::Web font -->
        <!--begin::Base Styles -->
		<link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
		<link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Base Styles -->
		<!-- <link rel="shortcut icon" href="<?=site_url();?>assets/image_used/favicon.png" /> -->
		<link rel="shortcut icon" href="<?=site_url();?>assets/image_used/logo_login.png" /> <!--@gunjan@11102024 - change favicon icon-->
		<link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

	</head>
	<style type="text/css">
		.m-login.m-login--1 .m-login__aside{
			width: 100%;
		}
		.m-login.m-login--1 .m-login__wrapper{
			padding: 2%;
			width: 45%;
    		margin: 0 auto;
		}
		@media screen and (max-width: 992px) {
			.m-login.m-login--1 .m-login__wrapper{
				width: 100%;
			}
		}

		/* @gunjan@18102024 - css for eye button on password textboxes */
		.input-group .input-group-text {
			display: none; /* Initially hide the eye icon */
			cursor: pointer;
			background-color: transparent;
			border-left: 0;
		}

		/* .input-group .form-control {
			border-right: 0;
		} */

		.input-group .fa-eye, .input-group .fa-eye-slash {
			color: #666;
		}
		
		/* @end */

	</style>
	<!-- end::Head -->
    <!-- end::Body -->
	<body class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
		<!-- begin:: Page -->
		<div class="m-grid m-grid--hor m-grid--root m-page">
			<div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-grid--tablet-and-mobile m-grid--hor-tablet-and-mobile m-login m-login--1 m-login--signin" id="m_login">
				<div class="m-grid__item m-grid__item--fluid	m-login__wrapper">
					<div class="m-stack m-stack--hor m-stack--desktop">
						<div class="m-stack__item m-stack__item--fluid col-md-12">
							<div class="m-login__wrapper">
								<div class="m-login__logo">
									<a href="#">
										<img src="<?=site_url();?>assets/image_used/logo_login.png" class="login_logo_img">
									</a>
								</div>
								<div class="m-login__signin">
									<div class="m-login__head">
										<h3 class="m-login__title">
											Reset Password
										</h3>
									</div>
									<?php $this->load->view("layout/flash_messages"); ?>
									<form onsubmit="passwordValidate()" class="m-login__form m-form" onsub action="<?=site_url();?>user/reset/newPasswordStore" method="post" id="resetPassform">

										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
										
										<input type="hidden" name="user_id" value="<?=$user_id;?>">
										<!-- <div class="form-group">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="Old Password" name="old_password" required="">
										</div> -->
										<!-- <div class="form-group"> -->
											<!-- <input class="form-control m-input m-login__form-input--last" type="password" placeholder="New Password" name="password"id="password" onkeyup="passwordValidate()"  required=""> -->
											<!-- <input class="form-control m-input m-login__form-input--last" type="password" placeholder="New Password" name="password"id="password"  required="">@gnjan@03102024 - removed passwordValidate function it will work only when confirm password will be entered  -->
										<!-- </div>
										<div class="form-group">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="Confirm Password" onkeyup="passwordValidate()" name="confirm_password" id="confirm_password" required="">
											<span id="confirmMessage" class="confirm-message"></span>
										</div> -->
										
										<!-- @gunjan@18102024 - eye button on password textboxes -->
										<div class="form-group">
										<div class="input-group">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="Old Password" name="old_password" id="old_password" required="">
											<div class="input-group-append">
												<!-- <span class="input-group-text">
													<i class="fas fa-eye toggle-password" data-target="old_password"></i>
												</span> -->
												<span class="input-group-text" style="position: absolute;z-index: 100;top: 10px;right: 6px;">
												<i class="fas fa-eye toggle-password" data-target="old_password"></i>
												</span>
											</div>
										</div>
									</div>

									<div class="form-group">
										<div class="input-group">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="New Password" name="password" id="password" required="">
											<div class="input-group-append">
												<!-- <span class="input-group-text"> -->
												<span class="input-group-text" style="position: absolute;z-index: 100;top: 10px;right: 6px;">
													<i class="fas fa-eye toggle-password" data-target="password"></i>
												</span>
											</div>
										</div>
									</div>

									<div class="form-group">
										<div class="input-group">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="Confirm Password" name="confirm_password" id="confirm_password" required="" onkeyup="passwordValidate()">
											<div class="input-group-append">
												<!-- <span class="input-group-text"> -->
												<span class="input-group-text" style="position: absolute;z-index: 100;top: 10px;right: 6px;">
													<i class="fas fa-eye toggle-password" data-target="confirm_password"></i>
												</span>
											</div>
										</div>
										<span id="confirmMessage" class="confirm-message"></span>
									</div>
									<!-- @end -->

										<a style="float:right" href="<?=site_url();?>logout" >Login Another Account ?</a>
										
										<div class="m-login__form-action">
											<!-- id="m_login_signin_submit" -->
											<button type="submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air">
												Reset
											</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- end:: Page -->
    	<!--begin::Base Scripts -->
		<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
		<!--end::Base Scripts -->   
        <!--begin::Page Snippets -->
		<script src="<?=site_url();?>assets/snippets/pages/user/login.js" type="text/javascript"></script>
		<!--end::Page Snippets -->

		<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/js/validator/validation.js" type="text/javascript"></script>

	</body>
	<!-- end::Body -->

	<script>
    function passwordValidate(){
        var password = $('#password').val();
        var confirm_password = $('#confirm_password').val();
        var confirmMessage = $('#confirmMessage');
        var resetButton = $('#resetButton');

        if(password == confirm_password){
            confirmMessage.text('Password Match').css('color', 'green');;
            resetButton.prop('disabled', false);
        } else {
			event.preventDefault();
            confirmMessage.text('Passwords do not match!').css('color', 'red');
            resetButton.prop('disabled', true);
        }
    }
</script>

<!-- @gunjan@18102024 - js for eye button on password textboxes -->
<script>
    // Toggle password visibility
    $(document).ready(function(){
    // Show the eye icon when focusing on a password field
    $('.form-control').on('focus', function() {
        $(this).closest('.input-group').find('.input-group-text').css('display', 'flex');
    });

    // Hide the eye icon when focus is lost, unless the icon is clicked
    $('.form-control').on('blur', function() {
        var inputGroupText = $(this).closest('.input-group').find('.input-group-text');
        setTimeout(function(){
            inputGroupText.hide();
        }, 5000); // Small delay to allow the user to click the icon
    });

    // Toggle password visibility
    $(document).on('click', '.toggle-password', function() { 
        var target = $(this).attr('data-target');
        var input = $('#' + target);
        var icon = $(this);

        // Toggle the type attribute
        if (input.attr('type') === 'password') { 
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
});
</script>
<!-- @end -->

</html>
