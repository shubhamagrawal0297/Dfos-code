<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Signup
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
		<link rel="shortcut icon" href="<?=site_url();?>assets/image_used/logo_login.png" />
		<link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
	</head>
	<style type="text/css">
		.m-login.m-login--1 .m-login__wrapper .m-login__form .m-login__form-action .btn{
			/*width: 100%;*/
			border-radius: 60px;
		    padding: 0 25px;
		    color: #fff;
		    font-weight: 400;
		    font-size: 15px;
		    letter-spacing: -.03em;
		    line-height: 48px;
		    border: none;
		    text-transform: uppercase;
		    text-shadow: 1px 1px 1px rgba(0,0,0,.05);
		    transition: all .25s ease-in-out;
		    cursor: pointer;
		}
		
		
		.m-login__desc{
			font-size: 18px;
	    	font-weight: bold;
	    	text-transform: uppercase;
		}
		.social-signup ul {
		    margin: 15px 0;
		}
		.social-signup p, ul {
		    display: inline-block;
		    color: #333;
		}
		.m-login.m-login--1 .m-login__wrapper .m-login__form{
			margin-top: 0px;
		}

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
								<!-- <div class="m-login__logo">
									<a href="#">
										<img src="<?=site_url();?>assets/image_used/logo_login.png"  class="login_logo_img">
									</a>
								</div> -->
								<div class="m-login__signup" style="display: block;">
									<div class="m-login__head">
										<!-- <h3 class="m-login__title">
											Sign Up
										</h3> -->
										<div class="m-login__desc">
											Get your account!
										</div>
									</div>
									<?php $this->load->view("layout/flash_messages"); ?>
									<form class="m-login__form m-form" action="<?=site_url();?>admin/user/register" method="post" id="registerForm" novalidate>
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
										<div style="margin-top: 40px;">
											
											<div class="row">
												
												<div class="row col-md-12">
													<div class="col-md-12">
														<div class="form-group">
															<label for="example-text-input" class="form-label">Company name</label><span>*</span>
															<input class="form-control m-input" type="text" placeholder="Company name" name="company_name" maxlength="100" required="">
														</div>	
													</div>
													<div class="col-md-12">
														<div class="form-group">
															<label for="example-text-input" class="form-label">First name</label><span>*</span>
															<input class="form-control m-input" type="text" placeholder="Firstname" name="firstname" required="">
														</div>	
													</div>
													<div class="col-md-12">
														<div class="form-group">
															<label for="example-text-input" class="form-label">Last name</label><span>*</span>
															<input class="form-control m-input" type="text" placeholder="Lastname" name="lastname" required="">
														</div>	
													</div>
												</div>
												<div class="row col-md-12">
													<div class="col-md-12">
														<div class="form-group">
															<label for="example-text-input" class="form-label">Email</label><span>*</span> <!-- @gunjan@07102024 - add astrick for email as email is mandatory-->
															<input class="form-control m-input groupChk" type="text" placeholder="Email" name="email" id="email" autocomplete="off" />
														</div>
													</div>
													<!--<div class="col-md-1" style="margin-top: 30px;"> OR </div>
													<div class="col-md-12">
														<div class="form-group">
															<label for="example-text-input" class="form-label">Phone</label>
															<input class="form-control m-input groupChk" type="text" placeholder="Phone" id="phone" name="phone" />
														</div>	
													</div>-->
												</div>
												<div class="row col-md-12">
													<div class="col-md-12">
														<div class="form-group">
															<label for="example-text-input" class="form-label">Password</label><span>*</span>
															<input class="form-control m-input" type="password" placeholder="Password" id="password" name="password" required="" autocomplete="off">
														</div>	
													</div>
													<div class="col-md-12">
														<div class="form-group">
															<label for="example-text-input" class="form-label">Confirm Password</label><span>*</span>
															<input class="form-control m-input" type="password" placeholder="Confirm Password" id="rpassword" name="rpassword" required="" autocomplete="off">
														</div>	
													</div>
												</div>
												
											</div>
										</div>

										<!-- <div class="row form-group m-form__group m-login__form-sub">
											<div class="col m--align-left">
												<label class="m-checkbox m-checkbox--focus">
													<input type="checkbox" name="agree" required="">
													I Agree the
													<a href="#" class="m-link m-link--focus">
														terms and conditions
													</a>
													.
													<span></span>
												</label>
												<span class="m-form__help"></span>
											</div>
										</div> -->
										<div class="m-login__form-action">
											<!-- id="m_login_signup_submit" -->
											<button type="submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air">
												CREATE ACCOUNT
											</button>
										</div>
										<!-- <div class="form-grp social-signup">
										  <p>or sign in using</p>
										  <ul style="list-style: none;">
										    <li><img src="https://www.google.com/images/branding/googleg/1x/googleg_standard_color_128dp.png" width="50"></li>
										  </ul>
										</div> -->
									</form>
								</div>
								<div class="m-stack__item m-stack__item--center">
									<div class="m-login__account">
										<span class="m-login__account-msg">
											Already account
										</span>
										&nbsp;&nbsp;
										<a href="<?=site_url();?>login" class="m-link m-link--focus m-login__account-link">
											Sign In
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
							<img alt="" src="<?=site_url();?>assets/image_used/logo_login.png" width="100"/> <!-- @gunjan@03102024 - updated logo in the signup page -->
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

		<script type="text/javascript">
			var site_url = "<?=site_url();?>";
		</script>

    	<!--begin::Base Scripts -->
		<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
		<!--end::Base Scripts -->   
        <!--begin::Page Snippets -->

		<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/js/validator/validation.js" type="text/javascript"></script>
		<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
		<script type="text/javascript">
			$('#industry_id').select2({
				placeholder:"Select Industry"
		    });  
		</script>

	</body>
	<!-- end::Body -->
</html>
