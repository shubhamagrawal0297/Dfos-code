<?php
// Retrieve session data once
$user_data = $this->session->userdata("is_user_logged_in");
$company_data = $this->session->userdata("company_data");

//$selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1; // @bhavesh@15072025 - Default to old theme if not set
$selected_theme = 2;
if (is_url_in_patterns()){
	$selected_theme = 2; // @bhavesh@15072025 - If URL matches pattern, set to new theme
}

// Extract individual fields
$user_id = $user_data['USER_ID'];
$user_role = $user_data['USER_ROLE'];
$user_name = $user_data['USER_NAME'];
$company_name = $company_data['company_name'];
$theme_color = ($selected_theme == 2) ? '#fff' : ((isset($design_option) && $design_option) ? '#fff' : $company_data['theme_color']);
$font_color = ($selected_theme == 2) ? '#45464E' : ((isset($design_option) && $design_option) ? '#45464E' : ($company_data['font_color'] ?? '#ffffff'));//@kiran@23042025-Improvement - Welcome text color set option for either white or black
$module_name = $user_data['module_name'];
$email = isset($user_data['USER_EMAIL']) ? $user_data['USER_EMAIL'] : '';
$module_id = $user_data['module_id'];
$module_type = isset($user_data['module_type']) ? $user_data['module_type'] : "audit";
$selected_module = isset($user_data['selected_module']) ? $user_data['selected_module'] : "";

// Fetch logo data
$array_logo = array("name_logo" => "yes", "login_logo" => "yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
//$name_logo = ((isset($design_option) && $design_option) || $selected_theme == 2) ? site_url() . '/assets/image_used/logo_n1.png'  : $logo_data['name_logo'];
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];

// echo '<pre>';print_r($liveModuleStatusData);exit;
$dashboard_defualt_url = site_url('admin/dashboard/') . ((isset($user_data['selected_theme']) && $user_data['selected_theme'] == 2) ? 'new' : '') . '?clear=1';
if(isset($user_role) && $user_role == 1){
	$dashboard_defualt_url = site_url('admin/company/list');
}

// @shiv-shankar - UI change setting the browser tab from the current page instead of Dashboard
$browserPagePath = trim((string) uri_string(), '/');
$browserPageTitles = array(
	'admin/company/list' => 'Companies',
	'admin/company/add-company' => 'Add Company',
	'admin/company/user/list' => 'Users',
	'admin/company/app/user/list' => 'App Users',
	'admin/user/acknowledgement/list' => 'User Consent',
	'admin/user/acknowledgement/add' => 'Add User Consent',
	'admin/industry/list' => 'Industry Add',
	'admin/industry/add' => 'Industry Add',
	'admin/grafana/clients' => 'Grafana Clients',
	'admin/image-repository' => 'Image Repository',
	'admin/module-images/upload' => 'Module Images',
	'admin/company/resource/list' => 'Active Resources',
	'admin/company/resource/view' => 'Deleted Resources',
	'admin/dashboard' => 'Dashboard',
	'admin/dashboard/new' => 'Dashboard',
);
if ($browserPagePath === 'admin/company/add-company' && $this->input->get('company_id')) {
	$browserPageName = 'Edit Company';
} elseif (isset($browserPageTitles[$browserPagePath])) {
	$browserPageName = $browserPageTitles[$browserPagePath];
} else {
	$browserPageName = 'Dashboard';
	$browserPageParts = array_values(array_filter(explode('/', $browserPagePath), function ($part) {
		return $part !== '' && $part !== 'admin' && !ctype_digit($part);
	}));
	$browserPageLast = end($browserPageParts);
	if (is_string($browserPageLast) && $browserPageLast !== '' && $browserPageLast !== 'dashboard') {
		$browserPageName = ucwords(str_replace(array('-', '_'), ' ', $browserPageLast));
	}
}
$browserTabTitle = $browserPageName . ' | ' . APP_TITLE;

?>
<!DOCTYPE html>
<html lang="en">
<!-- begin::Head -->

<head>
	<meta charset="utf-8" />
	<title><?= htmlspecialchars($browserTabTitle, ENT_QUOTES, 'UTF-8'); ?></title>

	<!-- Open Graph Meta Tags -->
	<meta property="og:title" content="<?= htmlspecialchars($browserTabTitle, ENT_QUOTES, 'UTF-8'); ?>" />
	<meta property="og:description" content="<?=getWebDescription()?>" />
	<meta property="og:url" content="<?=$_SERVER['HTTP_HOST']?>" />
	<meta property="og:type" content="website" />
	<meta property="og:image" content="<?=getPageLogo()?>"

	<!-- Optional Twitter card for better preview -->
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:image" content="<?=getFavIcon()?>" />

	<script type="text/javascript">
		window.onbeforeunload = function() {
			var data = window.confirm("Did you save your stuff?");
		}
	</script>
	<meta name="description" content="<?=getWebDescription();?>">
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
	<?php if((isset($design_option) && $design_option)) { ?>
	<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
	<?php } ?>
	<link rel="shortcut icon" href="<?=getFavIcon();?>" />
	<link href="<?= site_url(); ?>assets/css/custom.css?<?= time(); ?>" rel="stylesheet" type="text/css" />

	<!-- //@kiran@12082025#sidebardesign -->
	<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/sidebar_new.css?<?= time(); ?>">
	<!-- end -->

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

			/* background-color: rgb(17, 28, 49); */
			/*@gunjan@11062024-Dynamic theme color*/
			background-color: <?php if ($theme_color != '') {
									echo $theme_color;
								} else {
									echo 'rgb(17, 28, 49)';
								} ?>;
		}
	</style>
	<style type="text/css">
		.img-h {
			height: 40px;
		}

		.raise_ticket {
			width: 40px !important;
			height: 40px !important;
			max-width: 40px !important;
			max-height: 40px !important;
			display: block;
			position: relative;
			top: 0;
			margin: 0;
			padding: 0;
			vertical-align: middle;
		}
		.raise-ticket-btn__wrap,
		.header-home-btn__wrap {
			display: inline-flex !important;
			align-items: center;
			justify-content: center;
			width: 40px !important;
			height: 40px !important;
			min-width: 40px !important;
			min-height: 40px !important;
			max-width: 40px !important;
			max-height: 40px !important;
			border-radius: 50% !important;
			background: #EEF0FF;
			border: 1px solid #D8DCF8;
			box-shadow: 0 2px 8px rgba(124, 92, 252, 0.14);
			box-sizing: border-box;
			overflow: hidden;
			line-height: 0;
			padding: 0;
			margin: 0;
			flex-shrink: 0;
		}
		.header-home-btn__wrap {
			border: none !important;
		}
		/* Same Need Help headset icon — SVG already has circular bg */
		.raise-ticket-btn__wrap {
			background: transparent !important;
			box-shadow: none !important;
			border: none !important;
			border-radius: 50% !important;
			overflow: visible;
		}
		.header-home-btn__wrap .la-home,
		.header-home-btn__wrap .la-bullhorn {
			font-size: 22px !important;
			color: #6366F1 !important;
			line-height: 1 !important;
			margin: 0 !important;
			padding: 0 !important;
		}
		/* @Nilesh@22072026 - desktop: keep icons on right; vertically center */
		@media (min-width: 993px) {
			#pageHeader > .m-container,
			#pageHeader > .m-container > .m-stack {
				height: 100% !important;
			}
			#m_header_nav.m-header-head {
				display: flex !important;
				align-items: center !important;
				height: 100% !important;
			}
			#m_header_menu {
				flex: 1 1 auto;
				min-width: 0;
			}
			#m_header_topbar.m-topbar {
				float: none !important;
				margin-left: auto !important;
				margin-right: 0 !important;
				height: auto !important;
				display: flex !important;
				align-items: center !important;
				align-self: center !important;
				padding: 0 !important;
			}
			#m_header_topbar .m-topbar__nav-wrapper {
				display: flex !important;
				align-items: center !important;
				height: auto !important;
			}
			#m_header_topbar .m-topbar__nav.m-nav {
				display: flex !important;
				align-items: center !important;
				margin: 0 12px 0 0 !important;
				height: auto !important;
			}
			#m_header_topbar .m-topbar__nav.m-nav > .m-nav__item {
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				height: auto !important;
				padding: 0 8px !important;
				float: none !important;
			}
			#m_header_topbar .m-topbar__nav.m-nav > .m-nav__item > .m-nav__link {
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				height: auto !important;
				min-height: 0 !important;
				padding: 0 !important;
				line-height: normal !important;
			}
			#m_header_topbar .m-topbar__userpic {
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
				margin: 0 !important;
				padding: 0 !important;
			}
			#m_header_topbar .m-topbar__userpic img {
				width: 40px !important;
				height: 40px !important;
				max-width: 40px !important;
				max-height: 40px !important;
				border-radius: 50%;
				margin: 0 !important;
				display: block;
				object-fit: cover;
			}
		}
		/* @Nilesh@22072026 - mobile: always show home/support/profile in header */
		@media (max-width: 992px) {
			.img-h {
				height: 32px;
			}
			#pageHeader > .m-container > .m-stack {
				display: flex !important;
				align-items: center !important;
				width: 100% !important;
				height: 100% !important;
			}
			#pageHeader .m-brand {
				flex: 1 1 auto;
				min-width: 0;
				width: auto !important;
			}
			#m_header_nav.m-header-head {
				display: flex !important;
				align-items: center !important;
				justify-content: flex-end !important;
				height: 100% !important;
				width: auto !important;
				flex: 0 0 auto !important;
				overflow: visible !important;
				padding: 0 !important;
			}
			#m_header_menu {
				display: none !important;
			}
			#m_header_topbar.m-topbar {
				display: flex !important;
				float: none !important;
				width: auto !important;
				max-width: none !important;
				height: auto !important;
				min-height: 0 !important;
				margin: 0 4px 0 0 !important;
				padding: 0 !important;
				position: relative !important;
				top: 0 !important;
				left: auto !important;
				right: auto !important;
				background: transparent !important;
				box-shadow: none !important;
				align-items: center !important;
				align-self: center !important;
				z-index: 5;
			}
			body.m-header--fixed-mobile #m_header_topbar.m-topbar,
			body.m-header--fixed-mobile.m-topbar--on #m_header_topbar.m-topbar {
				top: 0 !important;
				margin-top: 0 !important;
				display: flex !important;
			}
			#m_header_topbar .m-topbar__nav-wrapper {
				display: flex !important;
				align-items: center !important;
				height: auto !important;
			}
			#m_header_topbar .m-topbar__nav.m-nav {
				display: flex !important;
				align-items: center !important;
				flex-wrap: nowrap !important;
				margin: 0 !important;
				height: auto !important;
				float: none !important;
			}
			#m_header_topbar .m-topbar__nav.m-nav > .m-nav__item {
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				height: auto !important;
				padding: 0 3px !important;
				float: none !important;
			}
			#m_header_topbar .m-topbar__nav.m-nav > .m-nav__item > .m-nav__link {
				display: flex !important;
				align-items: center !important;
				justify-content: center !important;
				height: auto !important;
				min-height: 0 !important;
				padding: 0 !important;
			}
			.raise-ticket-btn__wrap,
			.header-home-btn__wrap {
				width: 40px !important;
				height: 40px !important;
				min-width: 40px !important;
				min-height: 40px !important;
				max-width: 40px !important;
				max-height: 40px !important;
				border-radius: 50% !important;
			}
			.header-home-btn__wrap .la-home,
			.header-home-btn__wrap .la-bullhorn {
				font-size: 22px !important;
			}
			.raise_ticket {
				width: 40px !important;
				height: 40px !important;
				max-width: 40px !important;
				max-height: 40px !important;
			}
			#m_header_topbar .m-topbar__userpic {
				display: inline-flex !important;
				align-items: center !important;
				justify-content: center !important;
				margin: 0 !important;
				padding: 0 !important;
			}
			#m_header_topbar .m-topbar__userpic img {
				width: 40px !important;
				height: 40px !important;
				max-width: 40px !important;
				max-height: 40px !important;
				border-radius: 50%;
				margin: 0 !important;
				display: block;
				object-fit: cover;
			}
			#m_aside_header_topbar_mobile_toggle,
			#m_aside_header_menu_mobile_toggle {
				display: none !important;
			}
			#m_aside_left_minimize_toggle {
				display: none !important;
			}
			#m_aside_left_offcanvas_toggle {
				display: inline-block !important;
			}
			/* @Nilesh@22072026 - center profile popup on mobile */
			.m-topbar__user-profile.m-dropdown > .m-dropdown__wrapper,
			.m-topbar__user-profile .m-dropdown__wrapper {
				position: fixed !important;
				left: 50% !important;
				right: auto !important;
				transform: translateX(-50%) !important;
				-webkit-transform: translateX(-50%) !important;
				width: calc(100vw - 32px) !important;
				max-width: 330px !important;
				margin: 0 !important;
				top: 64px !important;
				z-index: 99999 !important;
			}
			.m-topbar__user-profile .m-dropdown__inner {
				width: 100% !important;
				max-width: 100% !important;
			}
		}

		/* calender was hidden in nav bar #vipin@01May2023 */
		.datepicker {
			z-index: 101 !important;
		}

		/* @mitesh@03042025 - Excel button in datatable */
		.buttons-excel {
			margin-left: 10px;
		}

		<?php if((isset($design_option) && !$design_option)) { ?>
			.m-switch span::before {
				height: 20px;
				width: 40px !important;
			}
			.m-switch span::after {
				height: 15px !important;
				width: 15px !important;
			}
			.m-switch span { width: 45px !important;}
			.m-switch.m-switch--outline.m-switch--warning input:checked ~ span:before {
 			   background-color: rgba(85, 112, 241, 0.4);
			   border: none;
			}
			.m-switch.m-switch--outline.m-switch--warning input:checked ~ span:after {
 			   background-color: rgba(85, 112, 241, 1);
			}
			.m-topbar__nav li .m-switch { margin-top: 30px; color: <?=$font_color?>; font-weight: 600; }
			#m_header_topbar .m-switch label { font-size: 15px !important; }
		<?php } 
		
		if((isset($design_option) && $design_option) || $selected_theme == 2) {?>
			#m_header_nav {
				border-left: 1px solid #f2f2f2;
			}
			.m-switch.m-switch--outline.m-switch--warning input:checked ~ span:before {
				border: none;
				box-shadow: none;
			}
			.m-switch input:checked ~ span:after {
				margin-left: 22px !important;
			}
			#m_header_topbar .m-switch label { color: #2B2F32; font-size: 15px !important; }
			body.m-aside-left--skin-dark .m-header .m-header-head { box-shadow: none}
			.m-topbar__nav li .m-switch { margin-top: 28px; }
			
			/*.m-topbar__nav li .raise_ticket { width: 18px !important; height: 18px; top: 22px; }
			#m_header_nav { height: 60px; display: block;}
			#pageHeader { height: 60px; }
			.m-topbar__nav li .m-switch { margin-top: 18px; }
			.m-topbar__nav li .raise_ticket { width: 18px !important; height: 18px; top: 12px; }
			.m-topbar__nav li .m-dropdown__toggle img { width: 32px; height: 32px; }
			.m-topbar .m-topbar__nav.m-nav > .m-nav__item { padding: 0px 10px; }
			.breadcumbs img{ margin-left: 30px; margin-top: 4px;}*/
		<?php } ?> 

		@media (min-width: 993px) and (max-width: 1200px) {
			.m-header-menu .m-menu__nav > .m-menu__item {
				padding: 0px 0px;
			}
		}

		/* Redesigned User Profile Dropdown Styling */
		.m-header {
			z-index: 9999 !important;
		}

		.m-topbar__user-profile .m-dropdown__inner {
			border-radius: 16px !important;
			overflow: hidden !important;
			border: none !important;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08) !important;
			background: #ffffff !important;
		}

		.m-topbar__user-profile .m-dropdown__wrapper {
			width: 330px !important;
			z-index: 99999 !important;
		}

		.m-topbar__user-profile .m-dropdown__arrow {
			display: none !important;
		}

		.custom-profile-header {
			/* background-color: #002d84 !important; */
			background-color: #0046cd !important;
			padding: 24px 20px 20px 20px;
			text-align: center;
			border-top-left-radius: 16px;
			border-top-right-radius: 16px;
		}

		.profile-avatar-container {
			position: relative;
			width: 68px;
			height: 68px;
			margin: 0 auto 12px auto;
			border-radius: 50%;
			border: 1.5px solid rgba(255, 255, 255, 0.4);
			display: flex;
			align-items: center;
			justify-content: center;
			background: rgba(255, 255, 255, 0.08);
		}

		.profile-avatar-initials {
			font-size: 20px;
			font-weight: 600;
			color: #ffffff;
			letter-spacing: 0.5px;
			font-family: 'Roboto', 'Montserrat', sans-serif;
		}

		.profile-avatar-img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			border-radius: 50%;
		}

		.profile-status-dot {
			position: absolute;
			bottom: 2px;
			right: 2px;
			width: 11px;
			height: 11px;
			border-radius: 50%;
			background-color: #fd9672;
			border: 2px solid #002d84;
		}

		.custom-profile-name {
			font-size: 18px;
			font-weight: 600;
			color: #ffffff;
			margin: 0 0 4px 0;
			line-height: 1.2;
			font-family: 'Roboto', 'Montserrat', sans-serif;
		}

		.custom-profile-email {
			font-size: 13px;
			font-weight: 400;
			color: rgba(255, 255, 255, 0.7);
			margin: 0 0 12px 0;
			display: block;
			word-break: break-all;
			font-family: 'Roboto', 'Montserrat', sans-serif;
		}

		.custom-profile-role {
			display: inline-block;
			background-color: rgba(255, 255, 255, 0.15);
			color: #ffffff;
			font-size: 12px;
			font-weight: 500;
			padding: 4px 14px;
			border-radius: 20px;
			line-height: 1;
			font-family: 'Roboto', 'Montserrat', sans-serif;
		}

		.custom-profile-body {
			background-color: #ffffff;
			padding: 16px;
			border-bottom-left-radius: 16px;
			border-bottom-right-radius: 16px;
		}

		.custom-profile-list {
			list-style: none;
			padding: 0;
			margin: 0;
		}

		.custom-profile-item {
			display: flex;
			align-items: center;
			padding: 11px 16px;
			border-radius: 10px;
			text-decoration: none !important;
			transition: all 0.2s ease;
			margin-bottom: 8px;
		}

		.custom-profile-item.active {
			background-color: #eff1f6;
		}

		.custom-profile-item.active .custom-profile-text {
			color: #002d84;
			font-weight: 600;
		}

		.custom-profile-item.active .profile-icon {
			color: #002d84;
		}

		.custom-profile-item:not(.active) {
			background-color: transparent;
		}

		.custom-profile-item:not(.active) .custom-profile-text {
			color: #5f728a;
			font-weight: 500;
		}

		.custom-profile-item:not(.active) .profile-icon {
			color: #5f728a;
		}

		.custom-profile-item:hover {
			background-color: #f5f6f9;
		}

		.custom-profile-item.active:hover {
			background-color: #e5e8ef;
		}

		.profile-icon {
			width: 18px;
			height: 18px;
			margin-right: 12px;
			flex-shrink: 0;
		}

		.custom-profile-text {
			font-size: 14px;
			font-family: 'Roboto', 'Montserrat', sans-serif;
		}

		.custom-profile-divider {
			height: 1px;
			background-color: #eef1f5;
			margin: 12px 0;
		}

		.custom-logout-btn {
			display: flex;
			align-items: center;
			justify-content: center;
			width: 100%;
			height: 42px;
			border: 1.5px solid #5f728a;
			border-radius: 10px;
			background-color: transparent;
			/* color: #5f728a; */
			color : #ed0101;
			font-weight: 500;
			text-decoration: none !important;
			transition: all 0.2s ease;
			cursor: pointer;
			font-size: 14px;
			font-family: 'Roboto', 'Montserrat', sans-serif;
		}

		.custom-logout-btn:hover {
			background-color: #f5f6f9;
			color : #ed0101 !important;
		}

		.custom-logout-btn .profile-icon {
			margin-right: 8px;
			/* color: #5f728a; */
			color: #ed0101;
		}
		
	</style>
	<meta name="csrf-token-name" content="<?= htmlspecialchars($this->config->item('csrf_token_name'), ENT_QUOTES, 'UTF-8'); ?>">
	<meta name="csrf-token" content="<?= htmlspecialchars($this->security->get_csrf_hash(), ENT_QUOTES, 'UTF-8'); ?>">

</head>
<!-- end::Head -->
<!-- end::Body -->

<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">

	<div id="loading_ajax"></div>

	<!-- begin:: Page -->
	<div class="m-grid m-grid--hor m-grid--root m-page">
		<!-- BEGIN: Header -->
		<header class="m-grid__item    m-header " data-minimize-offset="200" data-minimize-mobile-offset="200" id="pageHeader">
			<div class="m-container m-container--fluid m-container--full-height">
				<div class="m-stack m-stack--ver m-stack--desktop">
					<!-- BEGIN: Brand -->
					<!--@gunjan@11062024-Dynamic theme color*/-->
					<div class="m-stack__item m-brand  m-brand--skin-dark " <?php if ($theme_color != '') {
																				echo 'style="background-color:' . $theme_color . '"';
																			} ?>;>
						<div class="m-stack m-stack--ver m-stack--general">
							<div class="m-stack__item m-stack__item--middle m-stack__item--center m-brand__logo">
								<a href="<?= $dashboard_defualt_url; ?>" class="m-brand__logo-wrapper">
									<img alt="" src="<?= $name_logo; ?>" width="100" style="height:40px; width:100px;"/><!-- @maulik@05122024 ##fixed header image size -->
								</a>
							</div>
							<div class="m-stack__item m-stack__item--middle m-brand__tools">
								
							    <!-- @kiran@18082025#sidebardesign -->
								<a href="javascript:;" id="m_aside_left_minimize_toggle" class="m-brand__icon m-brand__toggler m-brand__toggler--left m--visible-desktop-inline-block">
									<span></span>
								</a>
								<!-- end@kiran -->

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
									<a class=""> <!--@kiran@12082025#sidebardesign - class changed to empty (old : m-menu__link m-menu__toggle) and form span removed : m-menu__link-text -->
										<span class="" style="font-weight:  bold;font-size: 15px;color:<?=$font_color;?> !important;">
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
									<?php //if (isset($design_option) && !isWorkspaceUrl('dashboard')) : //@kiran@23022026 - line commented and below condition added to only show for hero url ?>
									<?php //@mitesh@19092026#ForceThemeType2 - hide New UI toggle; all users must use theme_type=2
									if (false && isset($design_option) && $_SERVER['HTTP_HOST'] == HERO_URL && strpos($_SERVER['REQUEST_URI'], 'dfos')): ?>
									<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img new-ui-switch-cls">
										<span class="m-switch m-switch--outline m-switch--warning">
											<label>
												<input type="checkbox" class="design_change" name="design_change" <?= $design_option == true ? 'checked' : '';?> > New UI
												<span style="margin-right: 8px"></span>
											</label>
										</span>
									</li>
									<?php endif; ?>
									
									<!-- @maulik@09102024 - ##hide icons: cart,setting,modules icon --><!--@kiran@21072025 - Home icon added again-->
									<!-- @Nilesh@22072026 - home icon style match support icon -->
									<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
										<a href="<?= site_url(); ?>admin/dashboard<?= (isset($user_data['selected_theme']) && $user_data['selected_theme'] == 2) ? '/new' : ''?>?clear=1" class="m-nav__link header-home-btn" title="Home">
											<span class="header-home-btn__wrap">
												<i class="la la-home"></i>
											</span>
										</a>
									</li>
									

									<?php if((isset($design_option) && $design_option) || $selected_theme == 2) { ?>
									<!-- <li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img" style="<?=$user_role == 1 ? 'display:none' : ''?>">
										<a href="javascript:void(0)" class="m-nav__link">
											<img class="raise_ticket" src="<?= site_url(); ?>/assets/image_used/clear-night.svg" alt="No image" title="Dark Theme" />
										</a>
									</li> -->
									<?php } ?>
									<!-- @maulik@15102024 - ## add raise ticket code -->
									<!-- @Nilesh@22072026 - support ticket icon (no count badge) -->
									<!-- @Nilesh@24072026 - Hide support ticket icon for Super Admin (role 1) -->
									<?php if ($user_role != 1) : ?>
									<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
										<a href="<?= site_url(); ?>admin/raise/ticket" class="m-nav__link raise-ticket-btn" title="Raise Ticket">
											<span class="raise-ticket-btn__wrap">
												<img class="raise_ticket" src="<?= site_url(); ?>assets/image_used/menu/new/support-help.svg?v=5" alt="Raise Ticket" title="Raise Ticket" />
											</span>
										</a>
									</li>
									<?php endif; ?>
									<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img" id="annHeaderItem">
										<a href="javascript:void(0)" class="m-nav__link header-ann-btn" id="annHeaderToggle" title="Announcements">
											<span class="header-home-btn__wrap">
												<i class="la la-bullhorn"></i>
											</span>
										</a>
									</li>
									<?php if((isset($design_option) && $design_option) || $selected_theme == 2) { ?>
									<!-- <li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img" style="<?=$user_role == 1 ? 'display:none' : ''?>">
										<a href="javascript:void(0)" class="m-nav__link">
											<img class="raise_ticket" src="<?= site_url(); ?>/assets/image_used/Notification.svg" alt="No image" title="Notification" />
										</a>
									</li> -->
									<?php } ?>

									<!-- end -->

									<!-- <li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
										<a href="<?= site_url(); ?>admin/shop/view" class="m-nav__link">
											<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
											<span class="m-nav__link-icon">
												<i class="fa fa-shopping-cart" style="font-size: 30px;" aria-hidden="true"></i>
											</span>
										</a>
									</li> -->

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


									<li class="m-nav__item m-topbar__user-profile m-topbar__user-profile--img m-dropdown m-dropdown--medium m-dropdown--arrow m-dropdown--header-bg-fill m-dropdown--align-right m-dropdown--mobile-full-width m-dropdown--skin-light" data-dropdown-toggle="click">
										<a href="#" class="m-nav__link m-dropdown__toggle">
											<?php //print_r($this->session->userdata("is_user_logged_in"));
											$user_avatar = isset($this->session->userdata("is_user_logged_in")['user_avatar']) ? $this->session->userdata("is_user_logged_in")['user_avatar'] : '';
											$profile_pic = site_url() . "assets/app/media/img/default_user.png";
											if ($user_avatar) {
												$img_name_arr = explode('/', $user_avatar);
												$img_name = $img_name_arr[count($img_name_arr) - 1];
												if (file_exists(IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $img_name)) {
													$ex_user = explode('.', $img_name);
													if (isset($ex_user[1]) && ($ex_user[1] == "png" || $ex_user[1] == "jpg" || $ex_user[1] == "jpeg")) {
														// $profile_pic = $user_avatar;
														$profile_pic = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $img_name; // @maulik@17102024 - change image from session also when uploading new image
													}
												}
											}
											$user_avatar = $profile_pic;
											
											// Extract user initials
											$words = array_values(array_filter(explode(" ", trim($user_name))));
											$initials = "";
											if (count($words) > 0) {
												$initials .= isset($words[0][0]) ? strtoupper($words[0][0]) : '';
												if (count($words) > 1) {
													$last_word = $words[count($words) - 1];
													$initials .= isset($last_word[0]) ? strtoupper($last_word[0]) : '';
												}
											}
											if (!$initials) {
												$initials = "U";
											}
											?>
											<span class="m-topbar__userpic">
												<img src="<?= $user_avatar; ?>" alt="" / class='img-h'>
											</span>
										</a>
										<div class="m-dropdown__wrapper">
											<div class="m-dropdown__inner">
												<div class="custom-profile-header">
													<div class="profile-avatar-container">
														<?php if (strpos($user_avatar, 'default_user.png') === false) { ?>
															<img src="<?= $user_avatar; ?>" alt="" class="profile-avatar-img">
														<?php } else { ?>
															<span class="profile-avatar-initials"><?= $initials; ?></span>
														<?php } ?>
														<span class="profile-status-dot"></span>
													</div>
													<h3 class="custom-profile-name"><?= $user_name; ?></h3>
													<span class="custom-profile-email"><?= $email; ?></span>
													<span class="custom-profile-role">
														<?php
														switch ($user_role) {
															case 1:
																echo "Super Admin";
																break;
															case 2:
																echo "Company Admin";
																break;
															case 3:
																echo "User";
																break;
															case 4:
																echo "Site Admin";
																break;
															case 5:
																echo "Normal Admin";
																break;
															case 6:
																echo "Department Admin";
																break;
															case 7:
																echo "IT Admin";
																break;
															case 8:
																echo "Machine Manager";
																break;
															default:
																echo "Unknown Role";
																break;
														}
														?>
													</span>
												</div>
												<div class="custom-profile-body">
													<ul class="custom-profile-list">
														<li>
															<a href="<?= site_url(); ?>admin/user/profile" class="custom-profile-item active">
																<svg class="profile-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
																	<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
																</svg>
																<span class="custom-profile-text">My Profile</span>
															</a>
														</li>
														<?php if ($user_role == 1) { ?>
															<!-- <li>
																<a href="<?= site_url(); ?>admin/company/select/list" class="custom-profile-item">
																	<svg class="profile-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
																		<path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
																	</svg>
																	<span class="custom-profile-text">Change Company</span>
																</a>
															</li> -->
														<?php } ?>
														<!-- <li>
															<a href="<?= site_url(); ?>admin/dashboard<?= (isset($user_data['selected_theme']) && $user_data['selected_theme'] == 2) ? '/new' : ''?>?clear=1" class="custom-profile-item">
																<svg class="profile-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
																	<path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
																</svg>
																<span class="custom-profile-text">Change Module</span>
															</a>
														</li> -->
													</ul>
													<div class="custom-profile-divider"></div>
													<a href="<?= site_url(); ?>logout" class="custom-logout-btn">
														<svg class="profile-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
															<path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
														</svg>
														<span>Logout</span>
													</a>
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
					<!-- @bhavesh@15072025 - breacumbs -->
					<?php if((isset($design_option) && $design_option) || $selected_theme == 2) : ?>
					<!-- <div class="m-stack__item m-stack__item--fluid m-header-head" id="m_header_nav" style="height: 24px !important; border-top: 1px solid #F1F3F9;">
						<div class="breadcumbs">
							<img src="<?= site_url(); ?>assets/image_used/Home.svg" alt="Breadcrumbs" />
						</div>
					</div> -->
					<?php endif; ?>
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
