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
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="<?=getWebDescription();?>">
		<!--begin::Web font -->
		<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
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
		<link rel="shortcut icon" href="<?=site_url();?>assets/image_used/favicon.png" />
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
										<img src="<?=site_url();?>assets/image_used/logo_login.png" class="login_logo_img">
									</a>
								</div>
								<div class="m-login__signin">
									<div class="m-login__head">
										<h3 class="m-login__title">
											Sign In To Admin
										</h3>
									</div>
									<?php 
									$url =  current_url(); 
									$url = explode("/", $url);
                                    $id = $url[count($url) - 1];
									 ?>
									<?php $this->load->view("layout/flash_messages"); ?>
									<form class="m-login__form m-form" action="<?=site_url();?>admin/vendorloginAction" method="post" id="vendorloginForm" novalidate>

										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

										<div class="form-group"><!-- m-form__group -->
											<input class="form-control m-input" type="text" placeholder="Enter Vendor Email" name="email" value="" autocomplete="off" required="">
										</div>
										<div class="form-group"><!-- m-form__group -->
											<input class="form-control m-input" type="hidden" name="mom_id" value="<?= $id; ?>" autocomplete="off" required="">
										</div>
										<div class="row m-login__form-sub">
											<!-- <div class="col m--align-left">
												<label class="m-checkbox m-checkbox--focus">
													<input type="checkbox" name="remember">
													Remember me
													<span></span>
												</label>
											</div> -->
											<!-- <div class="col m--align-right">
												<a href="javascript:;" id="m_login_forget_password" class="m-link">
													Forgot Password ?
												</a>
											</div> -->
										</div>
										<div class="m-login__form-action">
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
									<form class="m-login__form m-form" action="" id="forgotpassForm">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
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
								<!-- <div class="m-stack__item m-stack__item--center">
									<div class="m-login__account">
										<span class="m-login__account-msg">
											Don't have an account yet ?
										</span>
										&nbsp;&nbsp;
										<a href="<?=site_url();?>signup"  class="m-link m-link--focus m-login__account-link">
											Sign Up
										</a>
									</div>
								</div> -->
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
							<img alt="" src="<?=site_url();?>assets/image_used/logo_name.png" width="150"/>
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

	</body>
	<!-- end::Body -->
</html>
