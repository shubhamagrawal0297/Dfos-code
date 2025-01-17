<?php
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];
$company_name = $this->session->userdata("company_data")['company_name'];
$module_name = $this->session->userdata("is_user_logged_in")['module_name'];
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : '';
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$module_type = isset($this->session->userdata("is_user_logged_in")['module_type']) ? $this->session->userdata("is_user_logged_in")['module_type'] : "audit";
$selected_module = isset($this->session->userdata("is_user_logged_in")['selected_module']) ? $this->session->userdata("is_user_logged_in")['selected_module'] : "";

$array_logo = array("name_logo" => "yes", "login_logo" => "yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];

?>

<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->

<head>
	<meta charset="utf-8" />
	<title>
		<?= APP_TITLE; ?> | Dashboard
	</title>
	<script type="text/javascript">
		window.onbeforeunload = function() {
			var data = window.confirm("Did you save your stuff?");

		}
	</script>
	<meta name="description" content="Latest updates and statistic charts">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta http-equiv="Cache-Control" content="no-cache" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!--begin::Web font -->
	<script src="<?= site_url(); ?>assets/externaljscss/jquery/webfont.js"></script>
	<script>
		WebFont.load({
			google: {
				"families": ["Montserrat:300,400,500,600,700", "Roboto:300,400,500,600,700"]
				// "families": ["Noto+Sans+Devanagari:400,700"]
			},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
		
	</script>
	<!--end::Web font -->
	<!--begin::Base Styles -->
	<link href="<?= site_url(); ?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
	<link href="<?= site_url(); ?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
	<!--end::Base Styles -->
	<!-- <link rel="shortcut icon" href="<?= site_url(); ?>assets/image_used/favicon.png" /> -->
	<!-- <link rel="shortcut icon" href="<?= site_url(); ?>assets/image_used/logo_login.png" /> -->
	<link rel="shortcut icon" href="<?= $login_logo; ?>" />
	<link href="<?= site_url(); ?>assets/css/custom.css?<?= time(); ?>" rel="stylesheet" type="text/css" />
	<style type="text/css">
		/*.search_txt{
	padding: 11px 20px;
	font-size: 14px;
	background-color: #F3F6F9;
	float: right;
	margin-left: -10px;
	border: none;
	border-right: 1px solid #F3F6F9;
	color: #74777b;
	border-top-right-radius: 25px 25px;
	border-bottom-right-radius: 25px 25px;
	}
	.search_txt:focus{
	color: #575962;
	box-shadow: none;
	background-color: #F3F6F9;
	outline: none;
	}*/
		/*.sub_btn{
	padding: 9px 10px;
	background: #ddd;
	font-size: 18px;
	border: none;
	color: #74777b;
	cursor: pointer;
	background-color: #F3F6F9;
	border-top-left-radius: 25px 25px;
	border-bottom-left-radius: 25px 25px;
	}
	button.sub_btn:hover {
	background: #F3F6F9;
	}*/
		#m_header_nav {
			/*background-color: #1CBFDD;*/
			/*background-color: rgb(31,115,188);*/
			background-color: rgb(17, 28, 49);
		}
	</style>
	<style type="text/css">
		.img-h {
			height: 50px;
		}

		@media (max-width: 992px) {
			.img-h {
				height: 27px;
			}
		}

		/* calender was hidden in nav bar #vipin@01May2023 */
		.datepicker {
			z-index: 101 !important;
		}
	</style>

</head>
<!-- end::Head -->
<!-- end::Body -->

<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">

	<div id="loading_ajax"></div>

	<!-- begin:: Page -->
	<div class="m-grid m-grid--hor m-grid--root m-page">
		<!-- BEGIN: Header -->
		<header class="m-grid__item    m-header " data-minimize-offset="200" data-minimize-mobile-offset="200">
			<div class="m-container m-container--fluid m-container--full-height">
				<div class="m-stack m-stack--ver m-stack--desktop">
					<!-- BEGIN: Brand -->
					<div class="m-stack__item m-brand  m-brand--skin-dark ">
						<div class="m-stack m-stack--ver m-stack--general">
							<div class="m-stack__item m-stack__item--middle m-stack__item--center m-brand__logo">
								<a href="<?= site_url(); ?>admin/dashboard?clear=1" class="m-brand__logo-wrapper">
									<img alt="" src="<?= $name_logo; ?>" width="100" />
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
						<div id="m_header_menu" class="m-header-menu m-aside-header-menu-mobile m-aside-header-menu-mobile--offcanvas  m-header-menu--skin-light m-header-menu--submenu-skin-light m-aside-header-menu-mobile--skin-dark m-aside-header-menu-mobile--submenu-skin-dark ">
							<ul class="m-menu__nav  m-menu__nav--submenu-arrow ">
								<li class="m-menu__item  m-menu__item--submenu m-menu__item--rel" data-menu-submenu-toggle="click" aria-haspopup="true">
									<a class="m-menu__link m-menu__toggle">
										<span class="m-menu__link-text" style="font-weight:  bold;font-size: 19px;">
											Welcome <?= $company_name; ?> <span id="module_name_text"><?= $selected_module != '' ? "- " . $module_name : ""; ?></span>
										</span>
									</a>
								</li>
								<?php if (isset($search_option) && $search_option == true) : ?>
									<li class="m-menu__item  m-menu__item--submenu m-menu__item--rel" data-menu-submenu-toggle="click" data-redirect="true" aria-haspopup="true">
										<form class="m-form m-form--fit m-form--label-align-right">
											<div class="m-portlet__body">
												<div class="form-group m-form__group">
													<div class="input-group m-input-group m-input-group--pill">
														<span class="input-group-addon" id="basic-addon1">
															<i class="fa fa-search"></i>
														</span>
														<input type="text" class="form-control m-input search_txt" placeholder="Search..." id="search_txt" aria-describedby="basic-addon1">
													</div>
												</div>
											</div>
										</form>
										<!-- <form action="javascript:void(0);">
											<button type="submit" class="sub_btn"><i class="fa fa-search"></i></button>
									      <input type="text" class="search_txt" placeholder="Search.." name="search">
									      
									    </form> -->
									</li>
								<?php endif; ?>
							</ul>
						</div>
						<div id="m_header_topbar" class="m-topbar  m-stack m-stack--ver m-stack--general">
							<div class="m-stack__item m-topbar__nav-wrapper">
								<ul class="m-topbar__nav m-nav m-nav--inline">

									<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
										<a href="<?= site_url(); ?>admin/dashboard?clear=1" class="m-nav__link">
											<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
											<span class="m-nav__link-icon">
												<i class="la la-home" style="font-size: 30px;"></i>
											</span>
										</a>
									</li>

									<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
										<a href="<?= site_url(); ?>admin/shop/view" class="m-nav__link">
											<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
											<span class="m-nav__link-icon">
												<!-- <img src="<?= site_url(); ?>assets/image_used/shop_icon.png" width="30"> -->
												<i class="fa fa-shopping-cart" style="font-size: 30px;" aria-hidden="true"></i>


											</span>
										</a>
									</li>

									<?php if ($user_role == 2 || $user_role == 5 || $user_role == 6) { ?>
										<!-- <li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
											<?php
											$url = site_url() . "admin/module/dashboard/selection?module_id=";
											?>
											<a href="<?= $url; ?>1234" class="m-nav__link">
												<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
												<span class="m-nav__link-icon">
													<i class="flaticon-settings-1"></i>
												</span>
											</a>
										</li> -->
									<?php } ?>

									<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img m-dropdown m-dropdown--large m-dropdown--header-bg-fill m-dropdown--arrow m-dropdown--align-right m-dropdown--align-push m-dropdown--mobile-full-width m-dropdown--skin-light" data-dropdown-toggle="click">
										<a href="#" class="m-nav__link m-dropdown__toggle">
											<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
											<span class="m-nav__link-icon">
												<i class="flaticon-grid-menu"></i>
											</span>
										</a>
										<div class="m-dropdown__wrapper" style="padding-top: 0;">
											<!-- <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span> -->
											<div class="m-dropdown__inner">
												<div class="m-dropdown__body m-dropdown__body--paddingless">
													<div class="m-dropdown__content">
														<div class="m-scrollable" data-scrollable="true" data-max-height="400">
															<div class="m-nav-grid m-nav-grid--skin-light">
																<!-- <div class="m-nav-grid__row"> -->
																<style type="text/css">
																	span.m-nav-grid__text {
																		color: #000 !important;
																	}

																	.m-nav-grid>.m-nav-grid__row>.m-nav-grid__item {
																		padding: 15px 5px 15px 5px;
																	}

																	.circle-icon {
																		background: #ffc0c0;
																		width: 60px;
																		height: 60px;
																		border-radius: 50%;
																		margin: 0 auto;
																	}

																	.circle-icon-img {
																		width: 35px;
																		height: 35px;
																		display: inline-flex;
																		margin: 21% auto;
																	}

																	.active_module {
																		background: #f0f0f0;
																	}

																	.circle-icon:hover {
																		background: #957DAD !important;
																	}
																</style>
																<?php
																$module_name = $this->session->userdata("is_user_logged_in")['module_name'];
																// echo $module_name;
																$company_id = $this->session->userdata('company_data')['company_id'];
																$color_array = array("#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73", "#003466", "#325C84", "#4D7195", "#6685A2", "#809AB3", "#002951", "#002448", "#001F3C", "#001A33", "#1B426B", "#284A6F", "#33526F", "#405A73");
																?>
																<?php
																$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
																$array_arg = array("company_id" => $company_id, "user_type" => $user_data->user_type, "user_modules" => $user_data->user_modules);
																$module_list = $this->ModuleModel->getAssignedModule($array_arg);
																$temp = 0;
																foreach ($module_list as $key => $value) {
																	// echo "<pre>";print_r($value);
																	$image_url = $value->module_image;
																	// echo $value->module_image;
																	$url = site_url() . "admin/module/dashboard/selection?module_id=" . $value->module_id;
																	$active_module = $selected_module != '' && $module_name == $value->module_name ? "active_module" : "";
																?>
																	<?php if ($temp == 0) { ?>
																		<div class="m-nav-grid__row">
																		<?php } ?>
																		<a href="<?= $url; ?>" class="m-nav-grid__item <?= $active_module; ?>">
																			<div class="circle-icon" style="background-color: <?= $color_array[$key]; ?>">
																				<img src="<?= $image_url; ?>" class="m-nav-grid__icon circle-icon-img">
																			</div>
																			<span class="m-nav-grid__text">
																				<?= $value->module_name; ?>
																			</span>
																		</a>
																		<?php if ($temp == 2) { ?>
																		</div>
																	<?php } ?>
																	<?php
																	$temp++;
																	if ($temp == 3) {
																		$temp = 0;
																	}
																	?>
																<?php } ?>

																<?php if ($user_role == 2 || $user_role == 5 || $user_role == 6) { ?>
																	<?php if ($temp == 0) { ?>
																		<div class="m-nav-grid__row">
																		<?php } ?>
																		<?php
																		$url = site_url() . "admin/module/dashboard/selection?module_id=";
																		?>
																		<!-- <a href="<?= $url; ?>1234" class="m-nav-grid__item <?= $module_name == "General Module" ? "active_module" : "" ?>">
																				<div class="circle-icon" style="background-color: <?= $color_array[0]; ?>">
																					<img src="<?= site_url(); ?>assets/image_used/module_dash_static/general.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					General Module
																				</span>
																			</a> -->

																		<!-- <a href="<?= $url; ?>12345" class="m-nav-grid__item <?= $module_name == "Hectos" ? "active_module" : "" ?>">
																				<div class="circle-icon" style="background-color: <?= $color_array[1]; ?>">
																					<img src="<?= site_url(); ?>assets/image_used/module_dash_static/hectos.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					Hectos
																				</span>
																			</a>
																			<a href="<?= $url; ?>123456" class="m-nav-grid__item <?= $module_name == "IOT" ? "active_module" : "" ?>">
																				<div class="circle-icon" style="background-color: <?= $color_array[2]; ?>">
																					<img src="<?= site_url(); ?>assets/image_used/module_dash_static/iot.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					IOT
																				</span>
																			</a> -->

																		<?php if ($temp == 2) { ?>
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
											$profile_pic = site_url() . "assets/app/media/img/default_avatar.png";
											if ($user_avatar) {
												$img_name_arr = explode('/', $user_avatar);
												$img_name = $img_name_arr[count($img_name_arr) - 1];
												if (file_exists(IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $img_name)) {
													$ex_user = explode('.', $img_name);
													if (isset($ex_user[1]) && ($ex_user[1] == "png" || $ex_user[1] == "jpg" || $ex_user[1] == "jpeg")) {
														$profile_pic = $user_avatar;
													}
												}
											}
											$user_avatar = $profile_pic;
											?>
											<span class="m-topbar__userpic">
												<img src="<?= $user_avatar; ?>" alt="" / class='img-h'>
											</span>
										</a>
										<div class="m-dropdown__wrapper">
											<span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
											<div class="m-dropdown__inner">
												<div class="m-dropdown__header m--align-center theme_gradiant_bg">
													<div class="m-card-user m-card-user--skin-dark">
														<div class="m-card-user__pic" style="height : 60px">
															<img src="<?= $user_avatar; ?>" alt="" / style='height: 85%;'>
														</div>
														<div class="m-card-user__details">
															<span class="m-card-user__name m--font-weight-500">
																<?= $user_name; ?>
															</span>
															<a href="" class="m-card-user__email m--font-weight-300 m-link" style="color: white">
																<?= $email; ?>
															</a>
															<a href="" class="m-card-user__email m--font-weight-300 m-link" style="color: white;display: block;">
																<?php if ($user_role == 1) {
																	echo "Super Admin";
																} ?>
																<?php if ($user_role == 2) {
																	echo "Company Admin";
																} ?>
																<?php if ($user_role == 3) {
																	echo "User";
																} ?>
																<?php if ($user_role == 4) {
																	echo "Site Admin";
																} ?>
																<?php if ($user_role == 5) { //echo "Plant Admin";
																	echo "Normal Admin";
																} ?>
																<?php if ($user_role == 6) {
																	echo "Department Admin";
																} ?>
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
															<li class="m-nav__item">
																<a href="<?= site_url(); ?>admin/user/profile" class="m-nav__link">
																	<i class="m-nav__link-icon flaticon-profile-1"></i>
																	<span class="m-nav__link-title">
																		<span class="m-nav__link-wrap">
																			<span class="m-nav__link-text">
																				My Profile
																			</span>
																			<span class="m-nav__link-badge">
																				<span class="m-badge m-badge--success">
																					<!-- 2 -->
																				</span>
																			</span>
																		</span>
																	</span>
																</a>
															</li>
															<?php if ($user_role == 1) { ?>
																<!-- <li class="m-nav__item">
																	<a href="<?= site_url(); ?>admin/company/select/list" class="m-nav__link">
																		<i class="m-nav__link-icon flaticon-profile-1"></i>
																		<span class="m-nav__link-title">
																			<span class="m-nav__link-wrap">
																				<span class="m-nav__link-text">
																					Change Company
																				</span>
																			</span>
																		</span>
																	</a>
																</li> -->
															<?php } ?>

															<li class="m-nav__item">
																<a href="<?= site_url(); ?>admin/dashboard?clear=1" class="m-nav__link">
																	<i class="m-nav__link-icon flaticon-profile-1"></i>
																	<span class="m-nav__link-title">
																		<span class="m-nav__link-wrap">
																			<span class="m-nav__link-text">
																				Change Module
																			</span>
																		</span>
																	</span>
																</a>
															</li>

															<li class="m-nav__separator m-nav__separator--fit"></li>
															<li class="m-nav__item">
																<a href="<?= site_url(); ?>logout" class="btn m-btn--pill    btn-secondary m-btn m-btn--custom m-btn--label-brand m-btn--bolder">
																	Logout
																</a>
															</li>
														</ul>
													</div>
												</div>
											</div>
										</div>
									</li>
									<!-- <li id="m_quick_sidebar_toggle" class="m-nav__item">
											<a href="#" class="m-nav__link m-dropdown__toggle">
												<span class="m-nav__link-icon">
													<i class="flaticon-menu-button"></i>
												</span>
											</a>
										</li> -->
								</ul>
							</div>
						</div>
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
			<div id="m_aside_left" class="m-grid__item	m-aside-left  m-aside-left--skin-dark ">

				<?php $this->load->view("layout/sidebar"); ?>


				<?php
				$is_web_view = isset($this->session->userdata("is_user_logged_in")['is_web_view']) ? $this->session->userdata("is_user_logged_in")['is_web_view'] : '';
				if ($is_web_view) :
				?>
					<style type="text/css">
						.m-aside-left--fixed .m-body {
							padding-left: 0px !important;
						}

						#m_aside_left {
							display: none;
						}

						.m-grid__item.m-grid__item--fluid.m-grid.m-grid--ver-desktop.m-grid--desktop.m-body {
							padding-top: 0px !important;
						}

						header {
							display: none;
						}

						footer {
							display: none;
						}
					</style>
				<?php
				endif;
				?>