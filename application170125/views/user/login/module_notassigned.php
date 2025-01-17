<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Module Not Assigned
		</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="description" content="Fully Featured Audit based Web Application.">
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
			padding: 5%;
		}
		.m-login.m-login--1 .m-login__aside{
			width: 100%;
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
								<div class="m-stack__item m-stack__item--center">
									<div class="m-login__account">
										<span class="m-login__account-msg" style="font-size: 25px;">
											Sorry ! . Admin has not assigned any module to your company.
										</span>
										<br>
										<a href="<?=site_url();?>logout"  class="btn btn-primary mt-4" style="padding: 14px 30px;font-size: 15px;">
											Sign Out
										</a>
									</div>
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

	</body>
	<!-- end::Body -->
</html>
