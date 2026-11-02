
 <!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			DFOS | Dashboard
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
		<script src="https://dev.dfos.co/app/assets/externaljscss/jquery/webfont.js"></script>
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
		<link href="https://dev.dfos.co/app/assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
		<link href="https://dev.dfos.co/app/assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Base Styles -->
		<!-- <link rel="shortcut icon" href="https://dev.dfos.co/app/assets/image_used/favicon.png" /> -->
		<!-- <link rel="shortcut icon" href="https://dev.dfos.co/app/assets/image_used/logo_login.png" /> -->
		<link rel="shortcut icon" href="https://dev.dfos.co/app/assets/image_used/logo_login.png" />
		<link href="https://dev.dfos.co/app/assets/css/custom.css?1672223989" rel="stylesheet" type="text/css" />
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
			#m_header_nav{
				/*background-color: #1CBFDD;*/
				/*background-color: rgb(31,115,188);*/
				background-color: rgb(30,62,158);
			}
		</style>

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
									<a href="https://dev.dfos.co/app/admin/dashboard?clear=1" class="m-brand__logo-wrapper">
										<img alt="" src="https://dev.dfos.co/app/assets/image_used/logo_name.png" width="100"/>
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
											Welcome DesignX Industries <span id="module_name_text">- Keizen System</span>
											</span>
										</a>
									</li>
																	</ul>
							</div>
							<div id="m_header_topbar" class="m-topbar  m-stack m-stack--ver m-stack--general">
								<div class="m-stack__item m-topbar__nav-wrapper">
									<ul class="m-topbar__nav m-nav m-nav--inline">

										<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
											<a href="https://dev.dfos.co/app/admin/dashboard?clear=1" class="m-nav__link">
												<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
												<span class="m-nav__link-icon">
													<i class="la la-home" style="font-size: 30px;"></i>
												</span>
											</a>
										</li>

										<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
											<a href="https://dev.dfos.co/app/admin/shop/view" class="m-nav__link">
												<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
												<span class="m-nav__link-icon">
													<!-- <img src="https://dev.dfos.co/app/assets/image_used/shop_icon.png" width="30"> -->
													<i class="fa fa-shopping-cart" style="font-size: 30px;" aria-hidden="true"></i>


												</span>
											</a>
										</li>

																				<!-- <li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img">
																						<a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=1234" class="m-nav__link">
												<span class="m-nav__link-badge m-badge m-badge--dot m-badge--info m--hide"></span>
												<span class="m-nav__link-icon">
													<i class="flaticon-settings-1"></i>
												</span>
											</a>
										</li> -->
																				
										<li class="m-nav__item m-topbar__quick-actions m-topbar__quick-actions--img m-dropdown m-dropdown--large m-dropdown--header-bg-fill m-dropdown--arrow m-dropdown--align-right m-dropdown--align-push m-dropdown--mobile-full-width m-dropdown--skin-light"  data-dropdown-toggle="click">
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
																																																	        																	        			<div class="m-nav-grid__row">
															        																					<a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=322" class="m-nav-grid__item ">
																				<div class="circle-icon" style="background-color: #003466">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_icons/meeting-2.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					Minutes of Meeting (MOM)																				</span>
																			</a>
																																																																						        																					<a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=758" class="m-nav-grid__item ">
																				<div class="circle-icon" style="background-color: #325C84">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_icons/result.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					Engine Testing																				</span>
																			</a>
																																																																						        																					<a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=767" class="m-nav-grid__item active_module">
																				<div class="circle-icon" style="background-color: #4D7195">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_icons/big-data.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					Keizen System																				</span>
																			</a>
																																		        			</div>
															        																																																					        																	        			<div class="m-nav-grid__row">
															        																					<a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=845" class="m-nav-grid__item ">
																				<div class="circle-icon" style="background-color: #6685A2">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_icons/meeting-3.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					DS AC																				</span>
																			</a>
																																																																						        																					<a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=883" class="m-nav-grid__item ">
																				<div class="circle-icon" style="background-color: #809AB3">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_icons/checklist-3.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					NCPDR																				</span>
																			</a>
																																																							
																																	        																        																				<!-- <a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=1234" class="m-nav-grid__item ">
																				<div class="circle-icon" style="background-color: #003466">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_dash_static/general.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					General Module
																				</span>
																			</a> -->

																			<!-- <a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=12345" class="m-nav-grid__item ">
																				<div class="circle-icon" style="background-color: #325C84">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_dash_static/hectos.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					Hectos
																				</span>
																			</a>
																			<a href="https://dev.dfos.co/app/admin/module/dashboard/selection?module_id=123456" class="m-nav-grid__item ">
																				<div class="circle-icon" style="background-color: #4D7195">
																					<img src="https://dev.dfos.co/app/assets/image_used/module_dash_static/iot.png" class="m-nav-grid__icon circle-icon-img">
																				</div>
																				<span class="m-nav-grid__text">
																					IOT
																				</span>
																			</a> -->
																			
														        																        			</div>
														        															        																		</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</li>


										<li class="m-nav__item m-topbar__user-profile m-topbar__user-profile--img m-dropdown m-dropdown--medium m-dropdown--arrow m-dropdown--header-bg-fill m-dropdown--align-right m-dropdown--mobile-full-width m-dropdown--skin-light" data-dropdown-toggle="click">
											<a href="#" class="m-nav__link m-dropdown__toggle">
																								<span class="m-topbar__userpic">
													<img src="https://dev.dfos.co/app/assets/app/media/img/default_avatar.png" alt=""/>
												</span>
											</a>
											<div class="m-dropdown__wrapper">
												<span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
												<div class="m-dropdown__inner">
													<div class="m-dropdown__header m--align-center theme_gradiant_bg">
														<div class="m-card-user m-card-user--skin-dark">
															<div class="m-card-user__pic">
																<img src="https://dev.dfos.co/app/assets/app/media/img/default_avatar.png" alt=""/>
															</div>
															<div class="m-card-user__details">
																<span class="m-card-user__name m--font-weight-500">
																	Tarun Shrama																</span>
																<a href="" class="m-card-user__email m--font-weight-300 m-link" style="color: white">
																	tarun@gmail.com																</a>
																<a href="" class="m-card-user__email m--font-weight-300 m-link" style="color: white;display: block;">
																																																																																					Normal Admin																																	</a>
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
																	<a href="https://dev.dfos.co/app/admin/user/profile" class="m-nav__link">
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
																	

																<!-- <li class="m-nav__item">
																	<a href="https://dev.dfos.co/app/admin/dashboard?clear=1" class="m-nav__link">
																		<i class="m-nav__link-icon flaticon-profile-1"></i>
																		<span class="m-nav__link-title">
																			<span class="m-nav__link-wrap">
																				<span class="m-nav__link-text">
																					Change Module
																				</span>
																			</span>
																		</span>
																	</a>
																</li> -->

																<li class="m-nav__separator m-nav__separator--fit"></li>
																<li class="m-nav__item">
																	<a href="https://dev.dfos.co/app/logout" class="btn m-btn--pill    btn-secondary m-btn m-btn--custom m-btn--label-brand m-btn--bolder">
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

				
<style type="text/css">
	@media (min-width: 993px)
	{
		.m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover > .m-menu__submenu{
			width: 260px !important;
		}
		.m-aside-left--minimize .m-aside-menu .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover > .m-menu__submenu.m-menu__submenu--up, .m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover > .m-menu__submenu.m-menu__submenu--up {
		    top: 0 !important;
		    bottom: -10px;
		}
	}

	.fvfreport_subm{width: 50%;float: left !important;}

	.m-menu__subnav{
	    width: 600px;
	    min-height:150px;
	    height: 150px;
	    overflow-y:auto;
	    display: inline-block;
	}
	
</style>

<div id="m_ver_menu" class="m-aside-menu  m-aside-menu--skin-dark m-aside-menu--submenu-skin-dark m-aside-menu--dropdown " data-menu-vertical="true"
data-menu-dropdown="true" data-menu-scrollable="true" data-menu-dropdown-timeout="500">
	<ul class="m-menu__nav  m-menu__nav--dropdown-submenu-arrow ">
		
		
		
															<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="https://dev.dfos.co/app/admin/dashboard/form_via_form?module_id=767" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
									<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
						<a  href="https://dev.dfos.co/app/admin/digital/twin/modulwise" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Digital Twin
							</span>
						</a>
					</li>
												<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="https://dev.dfos.co/app/admin/formviaform/gui/flow" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							Workflow
						</span>
					</a>
				</li>
							
							<!-- WEB AUDIT FORM VIA FORM -->
				<li class="m-menu__item m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover" >
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon fa fa-wpforms"></i>
						<span class="m-menu__link-text">
							Web Audit
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--">
			        <span class="m-menu__arrow"></span>
			          <ul class="m-menu__subnav">
			        	<li class="m-menu__item m-menu__item--bottom-1 fvfmyform-menu" aria-haspopup="true">
					        <a  href="https://dev.dfos.co/app/admin/web/formviaform/main/formlist" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    My Forms
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvfschedule-menu" aria-haspopup="true">
					        <a  href="https://dev.dfos.co/app/admin/web/formviaform/schedule" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-calendar"></i>
						      <span class="m-menu__link-text">
							    Schedules
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvfactivity-menu" aria-haspopup="true">
					        <a  href="https://dev.dfos.co/app/admin/web/formviaform/main/auditedforms" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    Activity
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvftodo-menu" aria-haspopup="true">
					        <a  href="https://dev.dfos.co/app/admin/web/formviaform/main/todolist" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    To Do
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvftasktome-menu" aria-haspopup="true">
					        <a  href="https://dev.dfos.co/app/admin/web/formviaform/main/task/list" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    Task To Me
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvfapproval-menu" aria-haspopup="true">
					        <a  href="https://dev.dfos.co/app/admin/web/formviaform/main/auditedforms/approval/list" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    Approvals
						      </span>
					        </a>
				        </li>
				       </ul>
				    </div> 
				</li>
				<!-- END -->
			
			
			
								
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Report
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="width: 600px;">
							<style type="text/css">.fvfreport_subm{width: 50%;float: left !important;}</style>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Audit Report
									</span>
								</a>
							</li>
																					<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/supplier/audit/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Supplier Audit Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/detailed/forms" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Form Report
									</span>
								</a>
							</li>
							
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/dashboard/form_via_form/form/audit//1547?type=open_nc" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Task Open Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/dashboard/form_via_form/form/audit//1547?type=close_nc" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Task Closed Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/detailed/mtbfreport/1547" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										MTBF Report
									</span>
								</a>
							</li>
							
							
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/machineaudit/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Machine Audit Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/checksheet-audit/forms?type=checksheetaudit" class="m-menu__link">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Checksheet Audit Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/ncreport/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										NC Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/ncreport/list?type=nc_open" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										NC Open Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/ncreport/list?type=nc_close" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										NC Closed Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/schedulingreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Scheduling Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/mttr" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										MTTR Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/sectionperformance" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Section Performance Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/summaryreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Summary Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/scoringreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Scoring Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/schedulingstatusreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Scheduling Status Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/closuretime-formreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Closure Time Report Form
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/closuretime-taskreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Closure Time Report Task
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/mtbfadvanced" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Advance MTBF Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/schedulemaitenance" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Maintenance Schedule Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/scheduleweekly" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Cleaning & Disinfection Report
									</span>
								</a>
							</li>
														
														
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/esg-custom" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										ESG Monitoring Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/esg-complied" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										ESG Complied Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/esg-aggregate" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										ESG Aggregate Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/pm-schedule" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										PM Schedule Report
									</span>
								</a>
							</li>
																					<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/pm-compliance" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										PM Compliance Scheduled Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/process-report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Material Process Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/material-rework-report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Material Rework Report
									</span>
								</a>
							</li>
							
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/report/energy-consumption-report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Energy Consumption Report
									</span>
								</a>
							</li>
																					<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="https://dev.dfos.co/app/admin/formviaform/checksheet/qa/report?type=qa_report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Q&A Report
									</span>
								</a>
							</li>
							
						</ul>
					</div>
				</li>
								
		
		
		
		
		
		
				
	</ul>
</div>
<!-- END: Aside Menu -->
</div>
<div class="m-grid__item m-grid__item--fluid m-wrapper">



<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
	.m-select2{
		width: 100%;
	}
	.infoIcon{
		font-size: 18px;
	    float: right;
	    cursor: pointer;
	}
	.closeiconimage{
	    position: absolute;
	    font-size: 20px;
	    cursor: pointer;
	}
	.slider{
		width: 100% !important;
	}
</style>
<style type="text/css">
	.question-div {	
	    width: 100%;	
	    box-shadow: 1px 1px 4px 0px;	
	    padding: 15px;	
	    border-radius: 6px;	
	    margin-bottom: 15px;
	}	
	.section-div{	
		box-shadow: 1px 0px 2px 1px black;	
    	padding-bottom: 10px;	
    	margin-bottom: 10px;	
	}
	.sectionQuestions{
		/*border:1px solid lightgrey;*/
		margin: 10px;
		padding: 5px;
		border-radius: 5px;
		padding-top: 15px;
	}
	.section-name{
		/*background: lightgrey;*/
		color: #FFFFFF;
		background: rgb(56 97 176);
	    margin-bottom: 10px;
	    padding: 5px;
	    padding-top: 8px;
	}
	.RadioDiv{
		width: 100%;
	}
	.RadioDiv > div > label{
		float: left;font-size: 15px;
	}
	.RadioDiv > div > input{
		height: 20px;width: 20px;margin-left: 4px;
	}
	.icon-flag{
		background: lightgrey;
	    padding: 0 10px;
	    border: 1px solid lightgrey;
	    font-size: 14px;
	    border-radius: 5px;
	    cursor: pointer;
	    margin-left: 5px;
	    line-height: 30px;
	    padding-top: 5px;
	}
	.question-flags-icons{
		margin-top: 10px;
    	margin-left: 10px;
    	display: inline-flex;
    	width: 100%;
	}
	.active-icon{
		background: #f00a1d;
		border: 1px solid #f00a1d;
		color:#fff;	
	}
	.range_sliderdiv {
	    min-height: 20px;
	    padding: 19px;
	    margin-bottom: 20px;
	    background-color: #f5f5f5;
	    border: 1px solid #e3e3e3;
	    border-radius: 4px;
	    -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
	    box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
	}
	.slider.slider-horizontal{
		width: 100%;
	}
	.tooltip{
		opacity: 1;
	}
	.m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 250px;
        border: 2px solid #CCCCCC;
    }
    .material-qtylabel{
    	font-weight: bold;
	    margin-bottom: -5px;
	    font-size: 14px;
    }
    .DynamicSelect{	
    	width: 100%;	
    }
    .img-delete-icon{
    	border: 1px solid grey;
	    vertical-align: top;
	    padding: 4px;
	    cursor: pointer;
    }
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<button class="btn btn-secondary mb-2" onclick="history.go(-1)">Back</button>
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Kaizen form</strong>
			</div>

			<div class="mb-3">
								<div class="progress" style="height: 2rem;">
					<div class="progress-bar m--bg-success progress-bar-striped" role="progressbar" style="width: 10%;font-size: 14px;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">0 Out of 2</div>
				</div>
			</div>

			<!-- <div class="m-portlet m-portlet--tab">
				
	        	<form class="m-form m-form--fit m-form--label-align-right" method="post" action="https://dev.dfos.co/app/admin/web/formviaform/main/audit/insert_excel"  enctype="multipart/form-data">
	                <input type="hidden" name="fvf_main_form_id" value="1547">
	                <div class="m-portlet__body">
	                    <div class="col-12 row">
	                        <div class="form-group m-form__group col-md-4" style="padding-bottom: 0">
	                            <input type="file" name="audit_excel_file" class="form-control" accept=".xlsx, .xls">
	                        </div>
	                        <div class="col-4">
	                            <button type="Submit" class="btn btn-success">
	                                Conduct Audit Through Excel
	                            </button>
	                        </div>
	                    </div>
	                </div>
	            </form>
	        </div> -->

	        
	        
			<div class="m-portlet m-portlet--tab">

				<form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm" action="https://dev.dfos.co/app/admin/web/formviaform/main/formaudit/store">
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
					
					<input type="hidden" name="fvf_main_form_id" value="1547">
					<input type="hidden" name="fvf_section_id_audit" value="">
					<input type="hidden" name="fvf_main_audit_id" value="">
					<input type="hidden" name="fvf_schedule_id" value="">

					<!-- Alarm Closure -->
					<input type="hidden" name="alarm_notification_id" value="">
					<input type="hidden" name="alarm_type" value="">
					<input type="hidden" name="closure_module_id" value="">
					<!-- end -->

					<!--  NC form -->
					<input type="hidden" name="nc_id" value="">
					<!--  end  -->

					<input type="hidden" name="audit_duration" value="1672223989">

					<input type="hidden" name="form_unique_number" value="">

					<div class="m-portlet__body pt-0">

						<div class="col-md-12">
							<div class="infraselection row">
																																																							</div>
						</div>

						<div class="totalscorediv col-md-12 mt-2" style="text-align:right;">
							<strong style="font-size: 17px;">Total Score : <span id="totalscorevalue"></span></strong>
						</div>

						<div class="col-md-12" style="margin-top: 1%;">
														<div class="section-div">
								<div class="section-name">
									<label class="form-label">
										<strong><i class="fa fa-circle"></i>&nbsp;&nbsp;Kaizen area informatio</strong>
									</label>
								</div>
								<div class="sectionQuestions row" id="sectionQuestionId7918">
																			<input type="hidden" name="fvf_section_name[7918]" value="Kaizen area informatio">
										<input type="hidden" name="fvf_section_id[7918]" class="fvf_section_id_class" value="7918">
										<input type="hidden" name="fvf_main_field_id[7918][0-0][47356]" class="fvf_main_field_id_class" value="47356">
										<input type="hidden" name="fvf_main_field_name[7918][0-0][47356]" value="Type of Kaizen">
										<input type="hidden" name="fvf_main_field_type[7918][0-0][47356]" value="Number">

										<div class="col-md-4 audit-question-div">
											<div class="form-group m-form__group row">
												<div class="question-div">
													<div class="question-name">
														<label class="form-label" style="width: 100%;text-align: left;">
															<strong>1:&nbsp;Type of Kaizen</strong>
																															<i class="fa fa-info-circle infoIcon" rel="47356"></i>
																													</label>

																																											<label class="col-md-12">Planned Value : 6</label>
																											</div>

													<div class="question-ans-options ml-3">

														
														
														
															  															  
															  <input type="number" name="answer[7918][0-0][47356]" value="" class="form-control" onkeyup="return checkNumberRangedata(this,{is_number_range:1,number_min_range:6.000,number_max_range:12.000,question_id:47356,is_nc_flag:1})" required>
														      
														      
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														<!-- External icons -->
																												<div class="answer-extra-options">
										                    <input id="is_nc_marked_id47356" name="is_nc_marked[7918][0-0][47356]" type="hidden" value="0">
										                    <input id="is_rnc_id47356" name="is_rnc[7918][0-0][47356]" type="hidden" value="0">
										                    <input id="is_improvement_id47356" name="is_improvement[7918][0-0][47356]" type="hidden" value="0">
										                    <input id="is_nc_hold47356" name="is_nc_hold[7918][0-0][47356]" type="hidden" value="0">
										                    <input id="workflow_userids47356" name="workflow_userids[7918][0-0][47356]" type="hidden" value="2104">
										                    <input id="workflow_type47356" name="workflow_type[7918][0-0][47356]" type="hidden" value="1">
										                    <input id="workflow_target_date47356" name="workflow_target_date[7918][0-0][47356]" type="hidden" value="">
										                    <input id="is_na_id47356" name="is_na[7918][0-0][47356]" type="hidden" value="0">

										                    <div class="question-flags-icons">
										                    																																		<span class="icon-flag NCMarked47356" rel="1" checktarget="1" onclick="return markAsNCchecked(this,'47356')">NC</span>
																																																																															</div>
															<div id="AnswerNumberDiv47356" class="mt-3 ml-3" style="display: none;">
																<label class="form-label">Number Value</label>
																<div id="AnswerNumberFieldDiv47356">
																	<input type="number" name="answer_number_value[7918][0-0][47356][]" class="form-control answer_number_field_47356 mb-2" />
																</div>
																<button type="button" class="btn btn-primary mt-2" onclick="cloneNumberValue(47356)">Add new</button>
															</div>
															<div id="AnswerRemarkDiv47356" class="mt-3 ml-3" style="display: none;">
																<label class="form-label">Remark</label>
																<textarea name="answer_remark[7918][0-0][47356]" class="form-control" ></textarea>
															</div>
															<div id="NCmarkedDiv47356" class="mt-3 ml-3" style="display: none;">
																<!-- Workflow Data -->
																<div id="task_res_divworkflow47356" class="mb-2" style="display: none;">
																	<strong>Responsibility Name</strong> : <span class="responsibilityname_span">Tarun Shrama</span>
																</div>
																<div id="target_date_divworkflow47356" class="mb-2" style="display: none;">
																	<strong>Target Date</strong> : <span class="targetdate_span"></span>
																</div>
																<div id="task_responsiblitylist_divworkflow47356" class="mb-2" style="display: none;">
																	<label class="form-label">Task Responsibility</label>
																	<select name="task_responsibility_id[7918][0-0][47356]" class="form-control" id="task_responsibility_id47356" style="width: 100%;">
																		<option value=""></option>
																																			</select>
																</div>
																<!-- Workflow end -->
																<div class="targetdate-div mb-3" id="target_date_div47356" style="display: none;">
																	<label class="form-label">Target Date</label>
																	<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[7918][0-0][47356]">
																</div>
																<div class="taskreponsibility-div mb-3" id="task_res_div47356" style="display: none;">
																	<label class="form-label">Task Responsibility</label>
																	<select name="task_responsibility_id[7918][0-0][47356]" class="form-control select2removed ncusers_cls" id="select-task_responsibility_id47356" style="width: 100%;" required>
																		<option value=""></option>
																																				<option value="2104">Tarun Shrama</option>
																																			</select>
																</div>
																<div class="nc-remark-div" style="display: none">
																	<label class="form-label">Suggested Counter Measure</label>
																	<textarea name="nc_remark[7918][0-0][47356]" class="form-control"></textarea>
																</div>
																<div class="mt-2" style="display: none">
																	<span class="icon-flag NCHoldMarked47356" onclick="return markedASNcHold(this,'47356')">NC HOLD</span>
																</div>
															</div>
														</div>
														
														
														<!-- End external icons -->

														<!-- Hide Question Functionlity -->
																												<!-- Hide question end -->

													</div>
													
													
												</div>
											</div>
										</div>
																			<input type="hidden" name="fvf_section_name[7918]" value="Kaizen area informatio">
										<input type="hidden" name="fvf_section_id[7918]" class="fvf_section_id_class" value="7918">
										<input type="hidden" name="fvf_main_field_id[7918][0-0][63297]" class="fvf_main_field_id_class" value="63297">
										<input type="hidden" name="fvf_main_field_name[7918][0-0][63297]" value="Date">
										<input type="hidden" name="fvf_main_field_type[7918][0-0][63297]" value="DateTime">

										<div class="col-md-4 audit-question-div">
											<div class="form-group m-form__group row">
												<div class="question-div">
													<div class="question-name">
														<label class="form-label" style="width: 100%;text-align: left;">
															<strong>2:&nbsp;Date</strong>
																															<i class="fa fa-info-circle infoIcon" rel="63297"></i>
																													</label>

																																									</div>

													<div class="question-ans-options ml-3">

														
														
														
														
																													<input type="text" name="answer[7918][0-0][63297]" value="" class="form-control m_datetimepicker_datetime" required>
														
														
														
														
														
														
														
														
														
														
														
														
														<!-- External icons -->
																												<div class="answer-extra-options">
										                    <input id="is_nc_marked_id63297" name="is_nc_marked[7918][0-0][63297]" type="hidden" value="0">
										                    <input id="is_rnc_id63297" name="is_rnc[7918][0-0][63297]" type="hidden" value="0">
										                    <input id="is_improvement_id63297" name="is_improvement[7918][0-0][63297]" type="hidden" value="0">
										                    <input id="is_nc_hold63297" name="is_nc_hold[7918][0-0][63297]" type="hidden" value="0">
										                    <input id="workflow_userids63297" name="workflow_userids[7918][0-0][63297]" type="hidden" value="2104">
										                    <input id="workflow_type63297" name="workflow_type[7918][0-0][63297]" type="hidden" value="1">
										                    <input id="workflow_target_date63297" name="workflow_target_date[7918][0-0][63297]" type="hidden" value="">
										                    <input id="is_na_id63297" name="is_na[7918][0-0][63297]" type="hidden" value="0">

										                    <div class="question-flags-icons">
										                    																																																																																</div>
															<div id="AnswerNumberDiv63297" class="mt-3 ml-3" style="display: none;">
																<label class="form-label">Number Value</label>
																<div id="AnswerNumberFieldDiv63297">
																	<input type="number" name="answer_number_value[7918][0-0][63297][]" class="form-control answer_number_field_63297 mb-2" />
																</div>
																<button type="button" class="btn btn-primary mt-2" onclick="cloneNumberValue(63297)">Add new</button>
															</div>
															<div id="AnswerRemarkDiv63297" class="mt-3 ml-3" style="display: none;">
																<label class="form-label">Remark</label>
																<textarea name="answer_remark[7918][0-0][63297]" class="form-control" ></textarea>
															</div>
															<div id="NCmarkedDiv63297" class="mt-3 ml-3" style="display: none;">
																<!-- Workflow Data -->
																<div id="task_res_divworkflow63297" class="mb-2" style="display: none;">
																	<strong>Responsibility Name</strong> : <span class="responsibilityname_span">Tarun Shrama</span>
																</div>
																<div id="target_date_divworkflow63297" class="mb-2" style="display: none;">
																	<strong>Target Date</strong> : <span class="targetdate_span"></span>
																</div>
																<div id="task_responsiblitylist_divworkflow63297" class="mb-2" style="display: none;">
																	<label class="form-label">Task Responsibility</label>
																	<select name="task_responsibility_id[7918][0-0][63297]" class="form-control" id="task_responsibility_id63297" style="width: 100%;">
																		<option value=""></option>
																																			</select>
																</div>
																<!-- Workflow end -->
																<div class="targetdate-div mb-3" id="target_date_div63297" style="display: none;">
																	<label class="form-label">Target Date</label>
																	<input type="text" class="form-control m_datepicker_date_targetdate" name="task_target_date[7918][0-0][63297]">
																</div>
																<div class="taskreponsibility-div mb-3" id="task_res_div63297" style="display: none;">
																	<label class="form-label">Task Responsibility</label>
																	<select name="task_responsibility_id[7918][0-0][63297]" class="form-control select2removed ncusers_cls" id="select-task_responsibility_id63297" style="width: 100%;" required>
																		<option value=""></option>
																																				<option value="2104">Tarun Shrama</option>
																																			</select>
																</div>
																<div class="nc-remark-div" style="display: none">
																	<label class="form-label">Suggested Counter Measure</label>
																	<textarea name="nc_remark[7918][0-0][63297]" class="form-control"></textarea>
																</div>
																<div class="mt-2" style="display: none">
																	<span class="icon-flag NCHoldMarked63297" onclick="return markedASNcHold(this,'63297')">NC HOLD</span>
																</div>
															</div>
														</div>
														
														
														<!-- End external icons -->

														<!-- Hide Question Functionlity -->
																												<!-- Hide question end -->

													</div>
													
													
												</div>
											</div>
										</div>
																	</div>

								<div id="cloneAppendDiv7918" style="width: 100%;"></div>
								<!-- Repeat Question -->
																<!-- End -->

							</div>

							
							
						</div>

												<div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
							<div class="m-form__actions">
								<div class="row">
									<div class="col-md-10 col-sm-12">
										<button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom" onclick="fnCheckRpnValue(event)">
											Submit
										</button>
										<a href="https://dev.dfos.co/app/admin/web/formviaform/main/formlist" class="btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent">
											Cancel
										</a>
									</div>
								</div>
							</div>
						</div>
											</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Question info view model -->
<div class="modal fade" id="infoModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding:10px;">
        <h5 class="modal-title">
          Question Info
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-scheduleview">
            <div class="infoModelData">
                <div class="mb-3">
                    <p><strong>Question : </strong><span class="infoQuestion"></span></p>
                    <ul class="question-info">
	                    <li><span class="infoText"></span></li>
	                    <li><span class="infoText2"></span></li>
	                    <li><span class="infoText3"></span></li>
	                    <li><span class="infoText4"></span></li>
	                    <li><span class="infoText5"></span></li>
                    </ul>
                </div>
                <div class="last_audit_data">
                </div>
            </div>
      	</div>
      </div>
    </div>
  </div>
</div>
<!-- End info model -->

<style type="text/css">
	div.m-content{
		min-height: 700px !important;
	}
</style>
</div>
			</div>
			<!-- end:: Body -->
<!-- begin::Footer -->
			<footer class="m-grid__item		m-footer " style="position: absolute;margin-bottom: -20px; background-color: #f2f3f8;box-shadow:none;" ><!-- style="display: none;" -->
				<div class="m-container m-container--fluid m-container--full-height m-page__container">
					<div class="m-stack m-stack--flex-tablet-and-mobile m-stack--ver m-stack--desktop">
						<div class="m-stack__item m-stack__item--left m-stack__item--middle m-stack__item--last" style="text-align:right;">
							<span class="m-footer__copyright">
								Copyright &copy; 2022 All Right Reserved | Designed & Developed by NRV DesignX Pvt Ltd
							</span>
						</div>
						
					</div>
				</div>
			</footer>
			<!-- end::Footer -->
		</div>
		<!-- end:: Page -->

		<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">              
		      <div class="modal-body">
		        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
		        <img src="" class="imageviewmodelclass" style="width: 100%;height: 300px;" >
		      </div>
		    </div>
		  </div>
		</div>
    		           
		<!-- begin::Quick Nav -->

		<script type="text/javascript">
			var site_url = "https://dev.dfos.co/app/";
		</script>	
		
    	<!--begin::Base Scripts -->
		<script src="https://dev.dfos.co/app/assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
		<script src="https://dev.dfos.co/app/assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
		<!--end::Base Scripts -->   
        <!--begin::Page Snippets -->
		<script src="https://dev.dfos.co/app/assets/app/js/dashboard.js" type="text/javascript"></script>
		<!--end::Page Snippets -->

		<script src="https://dev.dfos.co/app/assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

		<script src="https://dev.dfos.co/app/assets/js/validator/validation.js?1672223989" type="text/javascript"></script>
		<script src="https://dev.dfos.co/app/assets/js/validator/jquery.validate.js" type="text/javascript"></script>
		
		<script src="https://dev.dfos.co/app/assets/js/serverJS/serverAjaxCall.js?1672223989" type="text/javascript"></script>

		

	</body>
	<!-- end::Body -->
</html>
<style>
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__heading .m-menu__link-text, .m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__link .m-menu__link-text{
		color: #F68667 !important;
	}
	.m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__heading .m-menu__link-icon, .m-aside-menu.m-aside-menu--skin-dark .m-menu__nav > .m-menu__item .m-menu__submenu .m-menu__item.m-menu__item--active > .m-menu__link .m-menu__link-icon{
		color: #F68667 !important;
	}
</style>
<script type="text/javascript">
	$(function(){
	    var url = window.location.href;
	    $(".m-menu__nav a").each(function() {
	        if(url == (this.href)) {
	            $(this).closest("li").addClass("m-menu__item--active");
	        }
	    });
	    $(".m-menu__subnav a").each(function() {
	        if(url == (this.href)) {
	            $(this).closest("li").addClass("m-menu__item--active");
	        }
	    });
	});
</script>
<script type="text/javascript">
    var timeout = 3000; // in miliseconds (3*1000)
    var timeout_ermsg = 5000;
    $('.alert-success').delay(timeout).fadeOut(300);
    $('.alert-danger').delay(timeout_ermsg).fadeOut(300);
    $('.alert_msg_ajax').delay(timeout).fadeOut(300);
</script>

<script type="text/javascript">
    function readImageUpload(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#imagepreview')
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<script type="text/javascript">
   $('.imageviewlargepopup').on('click',function(e){
     e.preventDefault();
     $('.imageviewmodelclass').attr('src', $(this).find('img').attr('src'));
     $('#imagemodal').modal('show');   
   }); 
</script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-165877172-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-165877172-1');
</script>



<link rel="stylesheet" type="text/css" href="https://dev.dfos.co/app/assets/externaljscss/jquery/bootstrap-slider.css">
<script type="text/javascript" src="https://dev.dfos.co/app/assets/externaljscss/jquery/bootstrap-slider.js"></script>

<script type="text/javascript">
	/*$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });*/
    $(document).on('focus', '.m_datepicker_date_targetdate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
    $(".ex5").slider({
		tooltip: 'always'
	});
	$(document).on('focus', '.m_datetimepicker_datetime',function(){
        $(this).datetimepicker({
            todayHighlight:true,
            autoclose:true
        })
    });
    $(document).on('focus', '.m_datetimepicker_date',function(){
        $(this).datepicker({
            todayHighlight:true,
            autoclose:true
        })
    });
</script>

<script type="text/javascript">
	function checkboxchecked(thisa,id) {
		var id1 = ".checkboxquestion"+id;
		var data = $(thisa).parents('.question-ans-options').find(id1+':checked').map(function() {
			return this.value;
		}).get().join(',');
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue"+id).val("");
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalue"+id).val(data);
	}
	function checkboxcheckedoptionquestion(thisa,id) {
		var id1 = ".checkboxquestionopquestion"+id;
		var data = $(thisa).parents('.question-ans-options').find(id1+':checked').map(function() {
			return this.value;
		}).get().join(',');
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn"+id).val("");
		$(thisa).parents('.question-ans-options').find(".checkboxquestionvalueopqn"+id).val(data);
	}
</script>
<script type="text/javascript">
    function readImageUploadQues(input,id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $(input).closest('div').find('#imagepreview'+id)
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);
            };
            reader.readAsDataURL(input.files[0]);
            uploadAnswerImage(input,input.files[0],id);
        }
    }
    
    function uploadAnswerImage(thisa,file,id)
    {
        var data = new FormData();
	    data.append('answer_image', $(thisa).closest('div').find("#answer_file"+id).get(0).files[0]);
	    data.append('csrf_token', $("#csrf_token_id").val());
    	uploadImageAjax(thisa,data,id);
    }
    
    function uploadImageAjax(thisa,data,id){
    	$.ajax({
		    url: site_url+"admin/web/formviaform/tempimage/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      var data = JSON.parse(res);
		      $("#csrf_token_id").val(data.csrf_token);
		      $(thisa).closest('div').find("#audit_temp_image_id"+id).val(data.audit_temp_image);
		      $(thisa).closest('div').find("#answer_file"+id).prop('required',false);
		    }
		});
    }

    function readFileUploadQues(input,id) {
        if (input.files && input.files[0]) {
            uploadAnswerAttachment(input,input.files[0],id);
        }
    }
    function uploadAnswerAttachment(thisa,file,id){
        var data = new FormData();
	    data.append('answer_attachment', $(thisa).closest('div').find("#answer_attachment_file"+id).get(0).files[0]);
	    data.append('csrf_token', $("#csrf_token_id").val());
    	$.ajax({
		    url: site_url+"admin/web/formviaform/tempfile/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false,
		    success: function (res) {
		      var data = JSON.parse(res);
		      $("#csrf_token_id").val(data.csrf_token);
		      $(thisa).closest('div').find("#audit_temp_file_id"+id).val(data.audit_temp_file);
		    }
		});
    }

</script>

<script type="text/javascript">

	function drpdownOptionSelected(thiselement,question_id){

		fetchApiDataHideQuestion(thiselement,question_id); // auto fill answer
		
		/* Hide question*/
		var selected_option_id = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr("idname");
		if(selected_option_id){
			$(thiselement).parent().parent().find(".hide-questions-div"+question_id).hide();
			$(thiselement).parent().parent().find('.hide-questions-div'+question_id+' *').prop('disabled', true);
			$(thiselement).parent().parent().find("#hidequestiondiv"+selected_option_id).show();
			$(thiselement).parent().parent().find('#hidequestiondiv'+selected_option_id+' *').prop('disabled', false);
		}
		/* end hide question*/

		/* Option remark check */
		var option_data_json = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr('jsonobject');
		var option_data_json = JSON.parse(option_data_json);
		var select_element = $(thiselement).closest(".question-ans-options");
		var remarkcheck = option_data_json.is_option_remark_required;
		var remarkdiv = select_element.find('#AnswerRemarkDiv'+question_id).find('textarea');
		if(remarkcheck == 1){
			remarkdiv.attr('required',true);
		}else{
			remarkdiv.removeAttr('required');
		}
		/* end */

		var workflow_type = $(thiselement).find("#dropdownAnswertype"+question_id).attr("rel");
		if(workflow_type == 4){
			workflowTypeOptionLevel(thiselement,question_id);
		}
	}

	function markAsNCchecked(thiselement,question_id){
		
		var select_element = $(thiselement).parent().parent();

		var nc_value = select_element.find('#is_nc_marked_id'+question_id).val();
		var workflow_type = $(thiselement).attr("rel");

		var is_target_date = $(thiselement).attr('checktarget');

		if(nc_value !=0){
			select_element.find("#NCmarkedDiv"+question_id).hide();
			select_element.find('#is_nc_marked_id'+question_id).val(0);
			select_element.find(".NCMarked"+question_id).removeClass("active-icon");
			return;
		}

		select_element.find('#is_nc_marked_id'+question_id).val(1);
		select_element.find(".NCMarked"+question_id).addClass("active-icon");

		if(!workflow_type || workflow_type==0){
			select_element.find("#NCmarkedDiv"+question_id).show();
			if(is_target_date == 1){
				select_element.find("#target_date_div"+question_id).show();
			}else{
				select_element.find("#target_date_div"+question_id).hide();
			}
			select_element.find("#task_res_div"+question_id).show();
			return;
		}

		//Workflow Logic

		if(workflow_type == 1){//Checksheet (Form) Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).show();
			//select_element.find("#target_date_div"+question_id).show();
			if(is_target_date == 1){
				select_element.find("#target_date_div"+question_id).show();
			}else{
				select_element.find("#target_date_div"+question_id).hide();
			}
			return;
		}

		if(workflow_type == 2){//Question Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).show();
			if(is_target_date == 1){
				select_element.find("#target_date_divworkflow"+question_id).show();
			}else{
				select_element.find("#target_date_divworkflow"+question_id).hide();
			}
			return;
		}

		if(workflow_type == 3){//Question volunteer Level Workflow 
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#task_responsiblitylist_divworkflow"+question_id).show();
			if(is_target_date == 1){
				select_element.find("#target_date_divworkflow"+question_id).show();
			}else{
				select_element.find("#target_date_divworkflow"+question_id).hide();
			}
			return;
		}

		if(workflow_type == 4){	//Option level Level Workflow 
			workflowTypeOptionLevel(thiselement,question_id);
			return;
		}
	}

	function workflowTypeOptionLevel(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var option_data_json = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr('jsonobject');
		var nc_value = select_element.find('#is_nc_marked_id'+question_id).val();
		if(option_data_json && nc_value !=0){
			var option_data = JSON.parse(option_data_json);
			var task_responsibility_name_workflow = option_data['task_responsibility_name_workflow'];
			var workflow_userids = option_data.workflow_userids;
			if(task_responsibility_name_workflow && workflow_userids){
				select_element.find("#task_res_divworkflow"+question_id).find('.responsibilityname_span').text(task_responsibility_name_workflow);
				select_element.find("#workflow_userids"+question_id).val(workflow_userids);
				select_element.find("#NCmarkedDiv"+question_id).show();
				select_element.find("#task_res_divworkflow"+question_id).show();
				select_element.find("#target_date_div"+question_id).show();
				select_element.find("#target_date_divworkflow"+question_id).hide();
				select_element.find("#task_res_div"+question_id).hide();
				return;
			}
			select_element.find("#workflow_userids"+question_id).val("");
			select_element.find("#workflow_type"+question_id).val("");
			select_element.find("#NCmarkedDiv"+question_id).show();
			select_element.find("#target_date_div"+question_id).show();
			select_element.find("#task_res_div"+question_id).show();
			select_element.find("#task_res_divworkflow"+question_id).hide();
			return;
		}
		return;
	}

	function answerRemarkClicked(thiselement,question_id){
		$(thiselement).parent().parent().find("#AnswerRemarkDiv"+question_id).toggle();
		$(thiselement).parent().parent().find(".AnswerRemarkAdd"+question_id).toggleClass("active-icon");
	}
	function isRNCMarked(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var rnc_value = select_element.find('#is_rnc_id'+question_id).val();
		if(rnc_value !=0){
			select_element.find('#is_rnc_id'+question_id).val(0);
			select_element.find(".RNCMarked"+question_id).removeClass("active-icon");
		}else{
			select_element.find('#is_rnc_id'+question_id).val(1);
			select_element.find(".RNCMarked"+question_id).addClass("active-icon");
		}
	}
	function isNAMarked(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var na_value = select_element.find('#is_na_id'+question_id).val();
		if(na_value !=0){
			select_element.find('#is_na_id'+question_id).val(0);
			select_element.find(".NAMarked"+question_id).removeClass("active-icon");
			
			/*Disable all other options */
			$(thiselement).parents().eq(3).css( "background", "none" );
			$(thiselement).parents().eq(3).css( "pointer-events", "all" );
			$(thiselement).parents().eq(3).find("input").prop('required',true);
			$(thiselement).parents().eq(3).find("select").prop('required',true);
			/* end */

		}else{
			select_element.find('#is_na_id'+question_id).val(1);
			select_element.find(".NAMarked"+question_id).addClass("active-icon");

			/*Disable all other options */
			$(thiselement).parents().eq(3).css( "background", "whitesmoke" );
			$(thiselement).parents().eq(3).css( "pointer-events", "none" );
			$(thiselement).parents().eq(3).find("input").prop('required',false);
			$(thiselement).parents().eq(3).find("select").prop('required',false);
			$(thiselement).css('pointer-events','all');
			/* end */

		}
		
	}
	function markedAsImprovement(thiselement,question_id){
		var select_element = $(thiselement).parent().parent();
		var imp_value = select_element.find('#is_improvement_id'+question_id).val();
		if(imp_value !=0){
			select_element.find('#is_improvement_id'+question_id).val(0);
			select_element.find(".IMarked"+question_id).removeClass("active-icon");
		}else{
			select_element.find('#is_improvement_id'+question_id).val(1);
			select_element.find(".IMarked"+question_id).addClass("active-icon");
		}
	}

	function markedASNcHold(thiselement,question_id){
		var select_element = $(thiselement).parent().parent().parent();
		var nchold_value = select_element.find('#is_nc_hold'+question_id).val();
		if(nchold_value !=0){
			select_element.find('#is_nc_hold'+question_id).val(0);
			select_element.find(".NCHoldMarked"+question_id).removeClass("active-icon");
		}else{
			select_element.find('#is_nc_hold'+question_id).val(1);
			select_element.find(".NCHoldMarked"+question_id).addClass("active-icon");
		}
	}
	
	/*function imageIconClicked(thiselement,question_id){
		$("#imageAttacheDiv"+question_id).toggle();
		$(".ImageAddShow"+question_id).toggleClass("active-icon");
	}*/

	function apiDropdownChange(thiselement,question_id){
		var apioption_json = $('option:selected', thiselement).attr('api_parameters_object');
		if(apioption_json){
			var apidata = JSON.parse(apioption_json);
			var htmlappend = "<div style='border: 1px solid lightgrey;padding: 7px;'>";
			for (var i = 0; i < apidata.length; i++) {
				htmlappend += "<p><strong>" + apidata[i].key + "</strong> : " + apidata[i].value + "</p>";
			}
			htmlappend +="</div>";
			$(thiselement).parent().parent().find(".apitype_labeldata"+question_id).html(htmlappend);
		}
	}
	
	function radioOptionSelected(thiselement,question_id) {
		var is_notok_flag = $(thiselement).attr("rel");
		var workflow_type = $(thiselement).attr("data-rel");
		var select_element = $(thiselement).closest(".question-ans-options");
		
		if(is_notok_flag && is_notok_flag !=0){
			select_element.find('#is_nc_marked_id'+question_id).val(1);
			select_element.find(".NCMarked"+question_id).addClass("active-icon");
			if(workflow_type !=1){
				select_element.find("#NCmarkedDiv"+question_id).show();
			}
			select_element.find("#target_date_div"+question_id).show();
			select_element.find("#task_res_div"+question_id).show();
			return;
		}

		var remarkcheck = $(thiselement).attr("remarkcheck");
		var remarkdiv = select_element.find('#AnswerRemarkDiv'+question_id).find('textarea');
		if(remarkcheck == 1){
			remarkdiv.attr('required',true);
		}else{
			remarkdiv.removeAttr('required');
		}

		select_element.find("#NCmarkedDiv"+question_id).hide();
		select_element.find('#is_nc_marked_id'+question_id).val(0);
		select_element.find(".NCMarked"+question_id).removeClass("active-icon");
		return;
	}
</script>

<!-- Signature -->
<script type="text/javascript" src="https://dev.dfos.co/app/assets/js/signaturepad/signature_pad.min.js"></script>
<script type="text/javascript">
	var signaturePad = new SignaturePad(document.getElementById('signature-pad'));
	var saveButton = document.getElementById('save_signature');
	var cancelButton = document.getElementById('clear_signature');
	cancelButton.addEventListener('click', function (event) {
	  signaturePad.clear();
	  document.getElementById('auditor_signature').value = "";
	});
	$('form').submit(function(e) {
		if (signaturePad.isEmpty()) {
			document.getElementById('auditor_signature').value = "";
		}else{
			var data = signaturePad.toDataURL('image/png');
			if(data){
		  		document.getElementById('auditor_signature').value = data;
			}
		}
	});
</script>
<!-- end signature -->

<!-- Material qty api -->
<script type="text/javascript">
	function materialSelected(thiselement,type,id){
		$(thiselement).parent().find("#materialqtyDiv"+type+id).show();
		$(thiselement).parent().find("#materialQtyLabel"+type+id).text("");
	}
	function fetchMaterialQty(thiselement,type,id){
		var material_id = $(thiselement).parent().parent().find("#materialAnswerType"+type+id).find(":selected").attr("data-id");
		if(material_id){
			$.ajax({
			    url: site_url+"admin/web/formviaform/findmaterialqty",
			    type: "GET",
			    data: {material_id:material_id},
			    success: function (res) {
			      	$(thiselement).parent().find("#materialQtyLabel"+type+id).text(res);
			    }
			});
		}
	}
</script>
<!-- End -->

<!-- Check is nc assigned -->
<script type="text/javascript">
	var is_single_nc = "1";
	var single_nc_fieldid = '47356';
	if(is_single_nc==1){
		$(document).on('submit',function(e){
		   
		   var alert_message = "You have not assign task for this audit.Please raise NC to perform this submission";
		   var workflow_type_nc = $("#workflow_type"+single_nc_fieldid).val();
		   var is_nc_marked_id_nc = $("#is_nc_marked_id"+single_nc_fieldid).val();

		   //var task_responsibility_id_nc = $("#select2-task_responsibility_id"+single_nc_fieldid+"-container").attr("title");
		   var task_responsibility_id_nc = $('#select-task_responsibility_id'+single_nc_fieldid).find(":selected").val();

		   if(workflow_type_nc == 1 || workflow_type_nc == 2 || workflow_type_nc == 4){
		   		if(is_nc_marked_id_nc ==0){
		   			alert(alert_message);
		   			e.preventDefault();
		   		}
		   }else{
		   		if(!task_responsibility_id_nc && task_responsibility_id_nc !='undefined'){
		   			alert(alert_message);
		   			e.preventDefault();
		   		}
		   }
		});
	}
</script>
<!-- End -->

<script type="text/javascript">
	var is_fvf_main_plant = "0";
	var is_fvf_main_area = "0";
	var is_fvf_main_resource = "0";
	var is_fvf_main_subresource = "0";
	var fvf_schedule_id = "";
	var form_id = "1547";
	var sitecount = "";
	var plantlist = "0";

	if(is_fvf_main_plant !=0){
		var trigger = sitecount == 1 ? "change" : "none";
		$("#infra_siteid").on("change",function(e){
			var site_id = $(this).val();
			$("#infra_plantid").empty();
			$("#infra_areaid").empty();
			plantlistInfra(site_id);
		}).trigger(trigger);

		function plantlistInfra(site_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/plantlist",
                data : {site_id:site_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var plants_dp = $("#infra_plantid");
                    plants_dp.empty();
                    
                    var plantcount = data.length;
                    if(plantcount != 1){
                    	plants_dp.append("<option value=\"\"></option>");
                    }

                    $.each(data, function(key, value) {
                        plants_dp.append("<option value=\"" + value.plant_id + "\">" + value.plant_name + "</option>");
                    });
                    
                    if(is_fvf_main_area !=0 && plantcount == 1){
                    	arealistInfra(data[0].plant_id);
                    }
                }
            });
		}
	}
	if(is_fvf_main_area !=0){
		var trigger = plantlist == 1 ? "change" : "none";
		$("#infra_plantid").on("change",function(e){
			var plant_id = $(this).val();
			$("#infra_areaid").empty();
			arealistInfra(plant_id);
		}).trigger(trigger);
		function arealistInfra(plant_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/arealist",
                data : {plant_id:plant_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var area_dp = $("#infra_areaid");
                    area_dp.empty();

                    var areacount = data.length;
                    if(typeof areacount !='undefined' && areacount != 1){
                    	area_dp.append("<option value=\"\"></option>");
                    }

                    $.each(data, function(key, value) {
                        area_dp.append("<option value=\"" + value.department_id + "\">" + value.department_name + "</option>");
                    });

                    if(is_fvf_main_resource !=0 && typeof areacount !='undefined' && areacount == 1){
                    	resourcelistInfra(data[0].department_id);
                    }
                }
            });
		}
	}

	/* Area wise responsiblity change */
	$("#infra_areaid").on("change",function(e){
		var area_id = $(this).val();
		areaNcUsers(area_id);
	});
	function areaNcUsers(area_id){
		$.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/webaudit/FormViaFormWebController/areaNcUsers",
            data : {area_id:area_id,form_id:form_id},
            dataType: "json",
            success: function (data){
            	var ncdrp = $(".ncusers_cls");
                ncdrp.empty();
                var areacount = data.length;
                if(typeof areacount !='undefined' && areacount != 1){
                	ncdrp.append("<option value=\"\"></option>");
                }
                $.each(data, function(key, value) {
                    ncdrp.append("<option value=\"" + value.user_id + "\">" + value.name + "</option>");
                });
            }
        });
	}
	/* end */
	
	if(is_fvf_main_resource !=0){

		$("#infra_areaid").on("change",function(e){
			var area_id = $(this).val();
			$("#infra_resourceid").empty();
			resourcelistInfra(area_id);
		}).trigger("change");
		function resourcelistInfra(area_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/resourcelist",
                data : {area_id:area_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var resource_dp = $("#infra_resourceid");
                    resource_dp.empty();
                    var resourcecount = data.length;
                    if(resourcecount != 1){
                    	resource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                        resource_dp.append("<option value=\"" + value.resource_id + "\">" + value.resource_name + "</option>");
                    });

                    if(is_fvf_main_subresource !=0 && typeof resourcecount !='undefined' && resourcecount == 1){
                    	subResourcelistInfra(data[0].resource_id);
                    }
                }
            });
		}
	}

	if(is_fvf_main_subresource !=0){

		$("#infra_resourceid").on("change",function(e){
			var resource_id = $(this).val();
			$("#infra_subresourceid").empty();
			subResourcelistInfra(resource_id);
		}).trigger("change");
		function subResourcelistInfra(resource_id){
			$.ajax({
                type: 'GET',
                url: site_url+"admin/web/formviaform/infra/subresourcelist",
                data : {resource_id:resource_id,form_id:form_id,fvf_schedule_id:fvf_schedule_id},
                dataType: "json",
                success: function (data){
                    var subresource_dp = $("#infra_subresourceid");
                    subresource_dp.empty();
                    var subresourcecount = data.length;
                    if(subresource_dp != 1){
                    	subresource_dp.append("<option value=\"\"></option>");
                    }
                    $.each(data, function(key, value) {
                        subresource_dp.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
                    });
                }
            });
		}

	}

</script>

<script type="text/javascript">
	var cloneId = 1;
	function repeatSection(thisa,section_id){
		var clone = $("#sectionQuestionId"+section_id).clone();
		clone.find("input:text").val("");
		clone.find("input:file").val("");
		clone.find("input:checkbox").prop("checked","");
		clone.find("input:radio").prop("checked","");
		clone.find(".question-ans-options > div > img").removeAttr("src");
		clone.find(".audit_temp_image_cls").val("");
		var names = clone.find('[name*="["]');
		$(clone).find(".hide-questions-div-section"+section_id).hide();
	 	clone.find('[name*="["]').attr('name', function (index, attr) {
 			if(attr){
 				var split = attr.split("-");
 				if(typeof split[1] !='undefined'){
		 			var split2 = split[1].substring(1);
		 			return form_value = split[0]+"-"+cloneId+split2;
 				}
 			}
		});
		/*var name_radio = clone.find('input[type=radio]').attr("name");
	 	if(name_radio){
		 	name_radio_ex = name_radio.split('[');
			strFile = name_radio_ex[name_radio_ex.length-1];
			name_radio_ex[name_radio_ex.length-1] = cloneId+']';
			var name_radio_new = name_radio_ex.join('[');
		 	clone.find('input[type=radio]').attr('name',name_radio_new);
	 	}*/
	 	cloneId++;
		clone.appendTo('#cloneAppendDiv'+section_id);
	}
</script>

<script type="text/javascript">
	
	function fetchApiDataHideQuestion(thiselement,question_id){
		
		var ingredientQn = 15587;
		if(ingredientQn != question_id){
			return;
		}

		var drpAnswer = $(thiselement).val();
		var drpAnswerId = $(thiselement).find('option:selected', "#dropdownAnswertype"+question_id).attr("idname");

		$.ajax({
            type: 'GET',
            url: site_url+"admin/web/formviaform/auto-answer/hide-question",
            data : {question_id:question_id,drpAnswer:drpAnswer,drpAnswerId:drpAnswerId},
            dataType: "json",
            success: function (data){
                var batchNumberQn = data.batchNoId;
                var expiryDateQn = data.expDateId;
                var weightId = data.weightId;
                var temperatureId = data.temperatureId;
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+batchNumberQn).val(data.batch_no);
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+expiryDateQn).val(data.expiry_date);
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+weightId).val(data.weight);
                $(thiselement).parent().find(".hideanswer"+ingredientQn+'-'+temperatureId).val(data.temprature);
            }
        });
	}
</script>

<script type="text/javascript">
	function fnCheckRpnValue(event){
		if($("#fvfAuditForm").valid()){
			var is_hira_checksheet = "0";
			if(is_hira_checksheet == 1){
				var rpn_qtn = '[]';
				var rpn_qtn_ar = JSON.parse(rpn_qtn);
				var rpn_value = 1;
				rpn_qtn_ar.forEach(function(element,index){
					var answer_drp = $("#dropdownAnswertype"+element+" option:selected").val();
					if(answer_drp){
						rpn_value = parseInt(answer_drp) * parseInt(rpn_value);
					}
				});
				var rpn_confirm = confirm("Your RPN value is "+rpn_value+". Do you wish to continue? (Fill decision matrix if value is >= 12)");
				if (!rpn_confirm) {
					event.preventDefault();
				}
			}
		}
	}
</script>

<script type="text/javascript">
	$(document).on('click', '.infoIcon', function(e){
		var question_id = $(this).attr("rel");
		if(question_id){
			$.ajax({
	            type: 'GET',
	            url: site_url+"admin/web/formviaform/webaudit/mainform/question-info",
	            data : {question_id:question_id},
	            dataType: "json",
	            success: function (data){
	            	if(!data){
	            		return false;
	            	}
	            	var audit_data_ex = data.last_audits;
	            	if(audit_data_ex){
	            		var audit_html = "";
		                audit_html +=`
							<p><strong>Last Audits</strong></p>
							<table class="table table-bordered table-responsive">
							<tr>
								<th>Date</th>
								<th>Answer</th>
							</tr>`;
						audit_data_ex.forEach(function(element,index){
							audit_html += `<tr>
								<td>${element.created_at}</td>
								<td style='word-break: break-all;'>${element.answer}</td>
								</tr>`;
						});
						audit_html += `</table>`;
						$(".last_audit_data").html(audit_html);
	            	}

					$(".infoText").html(data.fvf_main_field_info);
					$(".infoText2").html(data.fvf_main_field_info2);
					$(".infoText3").html(data.fvf_main_field_info3);
					$(".infoText4").html(data.fvf_main_field_info4);
					$(".infoText5").html(data.fvf_main_field_info5);
					$(".infoQuestion").html(data.fvf_main_field_name);
					$(".infoQuestion").html(data.fvf_main_field_name);
			        $('#infoModel').modal('toggle');
	            }
	        });
		}
	});
</script>
<script type="text/javascript">
	function cloneNumberValue(question_id){
		var clone = $(".answer_number_field_"+question_id).first().clone();
		clone.find("input").val("");
		clone.appendTo('#AnswerNumberFieldDiv'+question_id);
	}
	function checkNumberRange(thisa,range_object){
		var current_val = $(thisa).val();
		$(thisa).attr('style', 'border-color:lightgray !important');

		//NC trigger if out of range
		var thisnc = $(thisa).parent().find('.NCMarked'+range_object.question_id);
		var select_element = $(thisnc).parent().parent();
		var nc_value = select_element.find('#is_nc_marked_id'+range_object.question_id).val();
		if(nc_value == 1){
			markAsNCchecked(thisnc,range_object.question_id);
		}

		if(range_object.is_number_range && (current_val < range_object.number_min_range || current_val > range_object.number_max_range) ){
			$(thisa).attr('style', 'border-color:red !important');
			if(range_object.is_nc_flag){
				markAsNCchecked(thisnc,range_object.question_id);//NC trigger if out range
			}
		}
	}






   

   function checkNumberRangedata(thisa,range_object){
		var current_val = $(thisa).val();
		if(current_val == "" || current_val == null){
           $(thisa).attr('style','style="border-color:lightgray !important;background-color: #fff;');
           return true;
		}
		

		//NC trigger if out of range
		var thisnc = $(thisa).parent().find('.NCMarked'+range_object.question_id);
		var select_element = $(thisnc).parent().parent();
		var nc_value = select_element.find('#is_nc_marked_id'+range_object.question_id).val();
		if(nc_value == 1){
			markAsNCchecked(thisnc,range_object.question_id);
		}

		if(current_val > range_object.number_max_range){
			$(thisa).attr('style', 'border-color:lightgray !important;background-color: #ff4242');
			if(range_object.is_nc_flag){
				markAsNCchecked(thisnc,range_object.question_id);//NC trigger if out range
			}
		}
		else{
		   $(thisa).attr('style', 'border-color:lightgray !important;background-color: #25e525');
		}
	}
</script>

<script type="text/javascript">
	var cloneIdM = 0;
	function cloneMultiImageDiv(question_id) {
		var clone = $(".MultipleImageDiv"+question_id).last().clone();
		clone.find("input").val("");
		clone.find("img").attr("src","");
		clone.appendTo('.multiImageClone'+question_id);
	}
	function cloneAnswerImageDiv(question_id){
		var clone = $(".AnswerImageDiv"+question_id).last().clone();
		clone.find("input").val("");
		clone.find("img").attr("src","");
		clone.appendTo('.answerImageClone'+question_id);
	}
</script>
<script type="text/javascript">
	var is_hide_submit_btn = '0';
	function imgRadioClicked(thisa,id){
		$(thisa).prev().attr('checked',true);
		var thisb = $(thisa).prev();
		radioOptionSelected(thisb,id);
		if(is_hide_submit_btn == 1){
			submitAudit();
		}
	}
	function submitAudit(){
		$("#fvfAuditForm").submit();
	}
</script>

<script type="text/javascript">
	var fvf_main_field_id_is_dir = "";
	$(document).ready(function(){
		if(fvf_main_field_id_is_dir > 0){
			//checkDirectoryImages();
			//setInterval(function(){checkDirectoryImages()}, 10000);
		}
	});
	function checkDirectoryImages(){
		var fvf_main_field_id = $(".fvf_main_field_id_class").val();
		var fvf_section_id = $(".fvf_section_id_class").val();
		var local_directory_path = $("#local_directory_path"+fvf_main_field_id).val();
		$.ajax({
            type: 'GET',
            url: site_url+"admin/form_via_form/webaudit/FormViaFormWebController/fnCheckDirectoryImages",
            data : {local_directory_path:local_directory_path},
            dataType: "json",
            success: function (data){
            	var html_dir = "";
            	data.forEach(function(img,index) {
            		var index_new = index + 1;
				    html_dir += `
				    <div class="col-md-3 mt-3" id="img-auto-div${index_new}${fvf_main_field_id}">
						<input type="hidden" id="answer_image_local${index_new}${fvf_main_field_id}" name="answer_image_local[${fvf_section_id}][0-0][${fvf_main_field_id}][]" value="${img.image_name}">
						<img src="${img.image_url}" width="200" height="200" style="border:2px solid grey;padding:5px;">
					</div>`;
					/*<i class="fa fa-trash-o img-delete-icon" 
						onclick="deleteImgName(${index_new}${fvf_main_field_id})">
						</i>*/
				});
				$(".load-directory-images"+fvf_main_field_id).html(html_dir);
            }
	    });
	}
	function deleteImgName(id){
		$("#img-auto-div"+id).remove();
	}
</script>

<script type="text/javascript">
	var video_data;
	var canvas;
	var answer_type_img;
	var image_question_id = '';
	if(image_question_id){
		fnStartCamera(this,image_question_id);
	}
	function fnStartCamera(thisa,question_id){
		$(".cameraDiv"+question_id).css("display",'flex');
		answer_type_img = $(thisa).attr("data-rel");
		video = document.querySelector("#video"+question_id);
		var mediaDevices = navigator.mediaDevices.getUserMedia({
			video: true,
			audio: false,
		}).then((stream) => {
			video.srcObject = stream;
			video.addEventListener("loadedmetadata", () => {
				video.play();
			});
			video_data = video;
		}).catch(alert);
		webcamthis = thisa;
	}
	function fnCapureImage(thisa,question_id){
		var photocanvas = document.getElementById("photocanvas");
		canvas = document.querySelector("#capture"+question_id);
		var context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        var data_base64 = canvas.toDataURL('image/png');
    	/*Upload image direct*/
    	var image_asfile = convertBase64File(data_base64);
    	var this_preview = $(thisa).parent('div').parent('div').find(".cameraImagePreview"+question_id);
    	var image_name_div = $('.cameraDiv'+question_id).parent('div').find("#audit_temp_image_id"+question_id);
    	uploadFileCamera(image_asfile).done(function(value) {
    		var data_return = JSON.parse(value);
    		var old_names = image_name_div.val();
            var new_names = old_names !='' ? old_names+","+data_return.audit_temp_image : data_return.audit_temp_image;
            image_name_div.val(new_names);
    		var image_html = `<div>
    		<i class="fa fa-close closeiconimage" 
	    	onclick='deleteCaptureImage(this,${question_id})' 
	    	rel="${data_return.audit_temp_image}"></i>
	    	<img src="${data_base64}" rel="${data_return.audit_temp_image}"
	    	style="margin-right:2px;border:1px solid grey;padding:3px;width:150px;">
    		</div>`;
	    	this_preview.append(image_html);
    	});
  		/*end*/
	}
	function deleteCaptureImage(thisa,question_id){
		$(thisa).parent('div').remove();
		var image_name = $(thisa).attr('rel');
		var image_name_div = $('.cameraDiv'+question_id).parent('div').find("#audit_temp_image_id"+question_id);
		var old_names = image_name_div.val();
		var string_ar = old_names.split(',');
		var filteredArray = string_ar.filter(function(e) { return e !== image_name })
		image_name_div.val(filteredArray.join(','));
	}
	function uploadImageAjaxWebcam(data){
		return $.ajax({
		    url: site_url+"admin/web/formviaform/tempimage/upload",
		    type: "POST",
		    data: data,
		    processData: false,
		    contentType: false
		});
    }
    function convertBase64File(str) {
	  var pos = str.indexOf(';base64,');
	  var type = str.substring(5, pos);
	  var b64 = str.substr(pos + 8);
	  var imageContent = atob(b64);
	  var buffer = new ArrayBuffer(imageContent.length);
	  var view = new Uint8Array(buffer);
	  for(var n = 0; n < imageContent.length; n++) {
	    view[n] = imageContent.charCodeAt(n);
	  }
	  return new File([buffer], 'camera.png', {type:type});
	}
	function uploadFileCamera(image_asfile,question_id){
		var data = new FormData();
	    data.append('answer_image', image_asfile);
	    data.append('csrf_token', $("#csrf_token_id").val());
		return uploadImageAjaxWebcam(data).done(function(value) {
        });
	}
	function closeCamera(){
		myImages = [];
        video_data.srcObject.getTracks().forEach(function(track) {
		  track.stop();
		});
	}
</script>
<script type="text/javascript">
	var is_submit_onselect = '';
	if(is_submit_onselect){
		$(function(){
		    $('body').keydown(function(e){
		        e.preventDefault();
		        if(e.altKey && e.keyCode == 78){//alt + f
		         	$("form#fvfAuditForm").submit();
		        }
		    });
		});
	}
</script>

<script type="text/javascript">
	function rangeslidervalue(thisa){
		$(thisa).addClass('slide_changed');
		var scoresar= $(".slide_changed").map(function() {
		   return parseInt($(this).val());
		}).get();
		const sum = scoresar.reduce((partialSum, a) => partialSum + a, 0);
		$("#totalscorevalue").text(sum);
	}
</script>

<!-- select2removed to select2 DynamicSelect -->