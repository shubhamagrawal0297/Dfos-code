<?php
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_name = '';
$user_role = ''; 
$company_name = '';
$module_name = $this->session->userdata("is_user_logged_in")['module_name'];
$selected_module = '';
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : ''; 
?>
<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Dashboard
		</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!--begin::Web font -->
		<script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
		<script>
          WebFont.load({
            google: {"families":["Montserrat:300,400,500,600,700","Roboto:300,400,500,600,700"]},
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
	<!-- end::Head -->
    <!-- end::Body -->
	<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >

	<div id="loading_ajax"></div>
	
		<!-- begin:: Page -->
		<div class="m-grid m-grid--hor m-grid--root m-page">
			<!-- BEGIN: Header -->
			<header class="m-grid__item    m-header "  data-minimize-offset="200" data-minimize-mobile-offset="200" >
				<div class="m-container m-container--fluid m-container--full-height">
					<div class="m-stack m-stack--ver m-stack--desktop">
						<!-- BEGIN: Brand -->
						<div class="m-stack__item m-brand  m-brand--skin-dark ">
							<div class="m-stack m-stack--ver m-stack--general">
								<div class="m-stack__item m-stack__item--middle m-stack__item--center m-brand__logo">
									<a href="<?=site_url();?>admin/dashboard?clear=1" class="m-brand__logo-wrapper">
										<img alt="" src="<?=site_url();?>assets/image_used/logo_name.png" width="100"/>
									</a>
								</div>
								<div class="m-stack__item m-stack__item--middle m-brand__tools">
									<!-- BEGIN: Responsive Aside Left Menu Toggler -->
									<a href="javascript:;" id="m_aside_left_offcanvas_toggle" class="m-brand__icon m-brand__toggler m-brand__toggler--left m--visible-tablet-and-mobile-inline-block">
										<span></span>
									</a>
									<!-- END -->
							<!-- BEGIN: Responsive Header Menu Toggler -->
									<a id="m_aside_header_menu_mobile_toggle" href="javascript:;" class="m-brand__icon m-brand__toggler m--visible-tablet-and-mobile-inline-block">
										<span></span>
									</a>
									<!-- END -->
			<!-- BEGIN: Topbar Toggler -->
									<a id="m_aside_header_topbar_mobile_toggle" href="javascript:;" class="m-brand__icon m--visible-tablet-and-mobile-inline-block">
										<i class="flaticon-more"></i>
									</a>
									<!-- BEGIN: Topbar Toggler -->
								</div>
							</div>
						</div>
						<!-- END: Brand -->
						<div class="m-stack__item m-stack__item--fluid m-header-head" id="m_header_nav">
														<!-- BEGIN: Topbar -->
							<div id="m_header_menu" class="m-header-menu m-aside-header-menu-mobile m-aside-header-menu-mobile--offcanvas  m-header-menu--skin-light m-header-menu--submenu-skin-light m-aside-header-menu-mobile--skin-dark m-aside-header-menu-mobile--submenu-skin-dark "  >
								<ul class="m-menu__nav  m-menu__nav--submenu-arrow ">
									<li class="m-menu__item  m-menu__item--submenu m-menu__item--rel"  data-menu-submenu-toggle="click" aria-haspopup="true">
										<a  class="m-menu__link m-menu__toggle">
											<span class="m-menu__link-text" style="font-weight:  bold;font-size: 19px;">
											<?=$company_name;?> <?=$selected_module !='' ? "- ".$module_name : "";?>
											</span>
										</a>
									</li>
								</ul>
							</div>
							<!-- <div id="m_header_topbar" class="m-topbar  m-stack m-stack--ver m-stack--general">
								<div class="m-stack__item m-topbar__nav-wrapper">
									<ul class="m-topbar__nav m-nav m-nav--inline">

										<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img m-dropdown m-dropdown--large m-dropdown--header-bg-fill m-dropdown--arrow m-dropdown--align-right m-dropdown--align-push m-dropdown--mobile-full-width m-dropdown--skin-light"  data-dropdown-toggle="click">
											
											<div class="m-dropdown__wrapper" style="padding-top: 0;">
												<!-- <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
												<div class="m-dropdown__inner">
													<div class="m-dropdown__body m-dropdown__body--paddingless">
														<div class="m-dropdown__content">
															<div class="m-scrollable" data-scrollable="true" data-max-height="400">
																<div class="m-nav-grid m-nav-grid--skin-light">
																	<!-- <div class="m-nav-grid__row">
																	<style type="text/css">
																		span.m-nav-grid__text {
																		    color: #000 !important;
																		}
																		.m-nav-grid > .m-nav-grid__row > .m-nav-grid__item{
																			padding: 15px 5px 15px 5px;
																		}
																		.circle-icon {
																			background: #ffc0c0;
																		    width: 60px;
																		    height: 60px;
																		    border-radius: 50%;
																		    margin: 0 auto;
																		}
																		.circle-icon-img{
																			width: 35px;
																	    	height: 35px;
																		    display: inline-flex;
																		    margin: 21% auto;
																		}
																		.active_module{
																			background: #f0f0f0;
																		}
																		.circle-icon:hover {
																			background: #957DAD !important;
																		} 
																	</style>
																	<?php
																		$module_name = $this->session->userdata("is_user_logged_in")['module_name'];
																		$company_id = $this->session->userdata('company_data')['company_id'];
																		$color_array = array("#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1");
																	?>
																	

																	<?php if($user_role == 2 || $user_role == 5 || $user_role == 6) { ?>
																        <?php if($temp == 0){ ?>
														        			<div class="m-nav-grid__row">
														        		<?php } ?>
																        	<?php
																              $url = site_url()."admin/module/dashboard/selection?module_id=";
																            ?>
																			<a href="<?=$url;?>1234" class="m-nav-grid__item <?=$module_name == "General Module" ? "active_module" : ""?>">
																				<div class="circle-icon" style="background-color: <?=$color_array[0];?>">
																					<img src="<?=site_url();?>assets/image_used/module_dash_static/general.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					General Module
																				</span>
																			</a>

																			<a href="<?=$url;?>12345" class="m-nav-grid__item <?=$module_name == "Hectos" ? "active_module" : ""?>">
																				<div class="circle-icon" style="background-color: <?=$color_array[1];?>">
																					<img src="<?=site_url();?>assets/image_used/module_dash_static/hectos.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					Hectos
																				</span>
																			</a>
																			<a href="<?=$url;?>123456" class="m-nav-grid__item <?=$module_name == "IOT" ? "active_module" : ""?>">
																				<div class="circle-icon" style="background-color: <?=$color_array[2];?>">
																					<img src="<?=site_url();?>assets/image_used/module_dash_static/iot.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					IOT
																				</span>
																			</a>
																			
														        		<?php if($temp == 2){ ?>
														        			</div>
														        		<?php } ?>
													        		<?php } ?>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</li>


										<li class="m-nav__item m-topbar__user-profile m-topbar__user-profile--img m-dropdown m-dropdown--medium m-dropdown--arrow m-dropdown--header-bg-fill m-dropdown--align-right m-dropdown--mobile-full-width m-dropdown--skin-light" data-dropdown-toggle="click">
											<a href="#" class="m-nav__link m-dropdown__toggle">
												<?php
													$user_avatar = isset($this->session->userdata("is_user_logged_in")['user_avatar']) ? $this->session->userdata("is_user_logged_in")['user_avatar'] : '';

													$user_avatar = $user_avatar !=''  ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$user_avatar : site_url()."assets/app/media/img/default_avatar.png";
												?>
												<span class="m-topbar__userpic">
													<img src="<?=$user_avatar;?>" alt=""/>
												</span>
											</a>
											<div class="m-dropdown__wrapper">
												<span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
												<div class="m-dropdown__inner">
													<div class="m-dropdown__header m--align-center theme_gradiant_bg">
														<div class="m-card-user m-card-user--skin-dark">
															<div class="m-card-user__pic">
																<img src="<?=$user_avatar;?>" alt=""/>
															</div>
															<div class="m-card-user__details">
																<span class="m-card-user__name m--font-weight-500">
																	<?=$user_name;?>
																</span>
																<a href="" class="m-card-user__email m--font-weight-300 m-link" style="color: white">
																	<?=$email;?>
																</a>
																<a href="" class="m-card-user__email m--font-weight-300 m-link" style="color: white;display: block;">
																	<?php if($user_role == 1){ echo "Super Admin";}?>
																	<?php if($user_role == 2){ echo "Company Admin";}?>
																	<?php if($user_role == 3){ echo "User";}?>
																	<?php if($user_role == 4){ echo "Site Admin";}?>
																	<?php if($user_role == 5){ echo "Plant Admin";}?>
																	<?php if($user_role == 6){ echo "Department Admin";}?>
																</a>
															</div>
														</div>
													</div>
													<div class="m-dropdown__body">
														<div class="m-dropdown__content">
															<ul class="m-nav m-nav--skin-light">
																<li class="m-nav__section m--hide">
																	<span class="m-nav__section-text">
																		Section
																	</span>
																</li>
																
																<li class="m-nav__separator m-nav__separator--fit"></li>
																<li class="m-nav__item">
																	<a href="<?=site_url();?>logout" class="btn m-btn--pill    btn-secondary m-btn m-btn--custom m-btn--label-brand m-btn--bolder">
																		Logout
																	</a>
																</li>
															</ul>
														</div>
													</div>
												</div>
											</div>
										</li>
										<li id="m_quick_sidebar_toggle" class="m-nav__item">
											<a href="#" class="m-nav__link m-dropdown__toggle">
												<span class="m-nav__link-icon">
													<i class="flaticon-menu-button"></i>
												</span>
											</a>
										</li> 
									</ul>
								</div>
							</div> -->
							<!-- END: Topbar -->
						</div>
					</div>
				</div>
			</header>
			<!-- END: Header -->		
		<!-- begin::Body -->
			<div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body">
				<!-- BEGIN: Left Aside -->
				<button class="m-aside-left-close m-aside-left-close--skin-dark" id="m_aside_left_close_btn">
					<i class="la la-close"></i>
				</button>
				<div id="" class="">