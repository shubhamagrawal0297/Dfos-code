<?php
$array_logo = array("login_logo"=>"yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$login_logo = $logo_data['login_logo'];
?>
<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Login
		</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta http-equiv="Cache-Control" content="no-cache" />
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
		<link rel="shortcut icon" href="<?=$login_logo;?>" />
		<link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
	</head>
	<style type="text/css">
		.m-login.m-login--1 .m-login__wrapper{
			/*padding: 5% 10rem 2rem 2rem;*/
			padding: 10%;
		}
		.m-login.m-login--1 .m-login__aside{
			width: 40%;
		}
		.m-login.m-login--1 .m-login__aside{
			padding: 0;
		}
	</style>
	<!-- end::Head -->
    <!-- end::Body -->
	<body class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
		<!-- begin:: Page -->
		<div class="m-grid m-grid--hor m-grid--root m-page">
			<div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-grid--tablet-and-mobile m-grid--hor-tablet-and-mobile m-login m-login--1 m-login--signin" id="m_login">
				<div class="m-grid__item m-grid__item--order-tablet-and-mobile-2 m-login__aside">
					<div class="m-stack m-stack--hor m-stack--desktop">
						<div class="m-stack__item m-stack__item--fluid">
							<div class="m-login__wrapper">
								<div class="m-login__logo">
									<a href="#">
										<img src="<?=$login_logo;?>" class="login_logo_img">
									</a>
								</div>
								<div class="m-login__signin">
									<div class="m-login__head">
										<h3 class="m-login__title">
											Sign In To Admin
										</h3>
									</div>
									<?php $this->load->view("layout/flash_messages"); ?>
									<form class="m-login__form m-form" action="<?=site_url();?>admin/loginAction" method="post" id="loginForm" novalidate>

										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />

										<div class="form-group"><!-- m-form__group -->
											<!-- <input class="form-control m-input" type="text" placeholder="Email" name="email" value="" autocomplete="off" required=""> -->
											<!-- @maulik@17072024 - Retain email if email and password not matched -->
											<input class="form-control m-input" type="text" placeholder="Email" name="email" value="<?= htmlspecialchars($this->session->flashdata('email')); ?>" autocomplete="off" required="">
											<!-- end@maulik -->
										</div>
										<!-- <div class="form-group">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="Password" name="password" required="">
										</div> -->
										<!-- @gunjan@15102024 - Add eye button on password field to view password -->
										<div class="form-group position-relative">
											<input class="form-control m-input m-login__form-input--last" 
												type="password" 
												placeholder="Password" 
												name="password" 
												id="password" 
												required="">
											<span class="eye-icon position-absolute" 
												style="right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;" 
												onclick="togglePasswordVisibility()">
												<i id="eye-icon" class="fa fa-eye"></i>
											</span>
										</div>
										<!-- @end -->
										<div class="row m-login__form-sub">
											<div class="col m--align-left">
												<label class="m-checkbox m-checkbox--focus">
													<input type="checkbox" name="remember">
													Remember me
													<span></span>
												</label>
											</div>
											<div class="col m--align-right">
												<a href="javascript:;" id="m_login_forget_password" class="m-link">
													Forgot Password ?
												</a>
											</div>
										</div>
										<div class="m-login__form-action mb-3">
											<!-- id="m_login_signin_submit" -->
											<button type="submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air">
												Sign In
											</button>
										</div>
									</form>
								</div>
								<div class="m-login__forget-password">
									<div class="m-login__head">
										<h3 class="m-login__title">
											Forgotten Password ?
										</h3>
										<div class="m-login__desc">
											Enter your email to reset your password:
										</div>
									</div>
									<form class="m-login__form m-form" method="post" action="<?=site_url();?>admin/forgetPassword" id="forgotpassForm">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
										<div class="form-group">
											<input class="form-control m-input" type="text" placeholder="Email" name="email" id="m_email" autocomplete="off" required="">
										</div>
										<div class="m-login__form-action">
											<!-- id="m_login_forget_password_submit" -->
											<button type="submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air">
												Request
											</button>
											<button id="m_login_forget_password_cancel" class="btn btn-outline-focus m-btn m-btn--pill m-btn--custom">
												Cancel
											</button>
										</div>
									</form>
								</div>
								<div class="m-stack__item m-stack__item--center">
									<div style="text-align: center;
									"><h5>Or</h5></div>
									<div class="m-login__form-action" style="text-align: center;margin-bottom: 15px;">
										<a href="<?=site_url()?>signin/google">
											<img src="<?=base_url()?>assets/image_used/google-btn.png" style="width: 280px;" alt=""/>
										</a>
									</div>
									<div style="text-align: center;
									"><h5>Or</h5></div>
									<div class="m-login__form-action" style="text-align: center;margin-bottom: 15px;">
										<!-- <p href="javascript:void(0)" style="border: 0.5px solid #cdbdbd !important;
    padding: 3px;
    width: 280px !important;
    margin-left: 77px !important;
    border-radius: 4px"onclick="login()">&nbsp;&nbsp;&nbsp;&nbsp;
											 
											<img src="<?=base_url()?>assets/image_used/login.png" style="width: 28px !important;
									    margin-left: -80px !important;" alt=""/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="color: #624e4e !important;"><b>Login with Outlook </b></span>
										</p> -->
										<a href="<?=site_url()?>signin/outlook">
											<img src="<?=base_url()?>assets/image_used/login_icon.PNG" style="width: 340px;" alt=""/>
										</a>
									</div>
									<div class="m-login__account">
										<span class="m-login__account-msg">
											Don't have an account yet ?
										</span>
										&nbsp;&nbsp;
										<a href="<?=site_url();?>user/signup"  class="m-link m-link--focus m-login__account-link">
											Sign Up
										</a>
									</div>
								</div>
							</div>
						</div>
						
					</div>
				</div>
				<div class="m-grid__item m-grid__item--fluid m-grid m-grid--center m-grid--hor m-grid__item--order-tablet-and-mobile-1	m-login__content" style="background-image: url(<?=site_url();?>assets/image_used/login_bg.png)">
					<style type="text/css">
						.boxDiv{
							margin-top: 3%;
							margin-bottom: 4%;
						}
						.boxCount{
						    color: white;
						    font-size: 15px;
						    box-sizing: border-box;
						    border: 2px solid;
						    padding: 15px 5px 15px 5px;
						}
						.iconBox{
							text-align: center;
							margin-bottom: 18%;
						}
						.iconBox img{
							width: 40px;
						}
						.boxText{
							margin-bottom: 7%;
							text-align: center;
						}
						.boxText h6{ 
							font-size: 1rem;
						}	
						.boxCountNumber h2{
							font-size: 1.5rem;
						}
						.boxCountNumber{
							text-align: center;
						}
						.m-login.m-login--1 .m-login__content .m-login__msg {
						    font-size: 1.4rem;
						}
						.boxModule{
						    list-style-position: outside;
						    padding-left: 30px;
						}
						.boxModules li {
						    color: #fff;
						    font-size: 1.4rem;
						}
					</style>
					<div class="m-grid__item m-grid__item--middle">
						<h3 class="m-login__welcome">
							<!-- <?=APP_TITLE;?> -->
							<!-- <img alt="" src="<?=site_url();?>assets/image_used/logo_name.png" width="150"/> -->
						</h3>

						<!-- <div>
							<strong class="text20k">200K</strong> <span class="textcheckpoint">Check Points Digitized  Globally</span>
						</div> -->
						
						<div class="row boxDiv">
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/manufactring_plant.png">
									</div>
									<div class="boxText">
										<h6>MANUFACTURING<br>PLANTS</h6>
									</div>
									<div class="boxCountNumber">
										<h2>80+</h2>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/checksheet.png">
									</div>
									<div class="boxText">
										<h6>CHECKSHEETS<br>DIGITIZED</h6>
									</div>
									<div class="boxCountNumber">
										<h2>40000+</h2>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/meetings.png">
									</div>
									<div class="boxText">
										<h6>MEETINGS<br>CONDUCTED</h6>
									</div>
									<div class="boxCountNumber">
										<h2>459+</h2>
									</div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="boxCount">
									<div class="iconBox">
										<img src="<?=site_url();?>assets/image_used/loginboxicon/tags.png">
									</div>
									<div class="boxText">
										<h6>TAGS<br>GENERATED</h6>
									</div>
									<div class="boxCountNumber">
										<h2>60000+</h2>
									</div>
								</div>
							</div>
						</div>
						<div class="row" style="margin-bottom: 3%;">
							<ul class="boxModules">
								<li>
									9+ Dynamic modules & counting
								</li>
								<li>
									Digitise all your existing paperwork
								</li>
								<li>
									Conduct Meetings on the go
								</li>
								<li>
									Raise tags while having lunch
								</li>
								<!-- <li>
									Do digital audits
								</li>
								<li>
									Raise NCs
								</li>
								<li>
									Assign Tasks
								</li> -->
								<li>
									Distribute SOPs digitally and do many more things…
								</li>
							</ul>
						</div>
						<p class="m-login__msg">
							An Efficient & productive way to conduct your all the audit activities. 
							Ultimate auditing mobile application & web based portal to track all 
							your activities & results
						</p>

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

		<script type="text/javascript">
			var site_url = '<?=site_url();?>';
		</script>
		<script type="text/javascript">
			
			 function login(){
			 	 
			 	 window.location = site_url+"signin/outlook";
			 }
		</script>
		
	</body>
	<!-- end::Body -->
</html>

<!-- @kiran@22082024 - Feature: Prevent DFOS from running on the Internet Explorer browser. -->
<script type="text/javascript">
	function checkIEbrowser(){
		const ua = window.navigator.userAgent;
		const msie = ua.indexOf('MSIE ');
		const trident = ua.indexOf('Trident/');
		if (msie > 0 || trident > 0) {
			//Internet - Explorer
			return true;
		} else if (ua.indexOf('Edge/') > 0) {
			//Edge
			return false;
		} else {
			//Crome
			return false;
		}
	}
	let isIE = checkIEbrowser();
	if(isIE){
		alert("Sorry, this website does not support Internet Explorer. Please use a modern browser like Google Chrome, Mozilla Firefox, or Microsoft Edge.");
		window.location.href = "https://www.google.com/chrome/"; // redirect to Chrome download page
	}
</script>
<!-- End -->

<!-- @kiran@23092024#usersessionlogout -->
<script type="text/javascript">
	$('.alert-success').delay(5000).fadeOut(500);
	$('.alert-danger').delay(5000).fadeOut(500);
</script>
<!-- end -->

<!-- @gunjan@15102024 - script to view password form eye button -->
<script>
        // function togglePasswordVisibility() {
        //     var passwordField = document.getElementById("password");
        //     var eyeIcon = document.getElementById("eye-icon");

        //     if (passwordField.type === "password") {
        //         passwordField.type = "text";
        //         eyeIcon.classList.remove("fa-eye");
        //         eyeIcon.classList.add("fa-eye-slash");
        //     } else {
        //         passwordField.type = "password";
        //         eyeIcon.classList.remove("fa-eye-slash");
        //         eyeIcon.classList.add("fa-eye");
        //     }
        // }

		// Show the eye icon only when the password field is focused
		document.getElementById("password").addEventListener("focus", function() {
			document.querySelector(".eye-icon").style.visibility = "visible";
		});

		// // Hide the eye icon when the password field loses focus
		document.getElementById("password").addEventListener("blur", function() {
		setTimeout(function() {
			document.querySelector(".eye-icon").style.visibility = "hidden";
		}, 5000); // Delay of 5000 milliseconds (5 seconds)
});

	// Initially hide the eye icon
	document.querySelector(".eye-icon").style.visibility = "hidden";
		function togglePasswordVisibility() {
    var passwordField = document.getElementById("password");
    var eyeIcon = document.getElementById("eye-icon");

    if (passwordField.type === "password") {
        passwordField.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
		eyeIcon.show();
		document.querySelector(".eye-icon").style.visibility = "visible";
    } else {
        passwordField.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }
}

	
    </script>
<!-- @end -->