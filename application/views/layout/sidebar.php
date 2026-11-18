<?php
// Retrieve session data once
$user_data = $this->session->userdata("is_user_logged_in");
$company_data = $this->session->userdata("company_data");
$selected_module = isset($user_data['selected_module']) ? strtolower($user_data['selected_module']) : "";
$selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1; // @bhavesh@15072025 - Default to old theme if not set

$selected_theme = 1;
if (is_url_in_patterns()){
	$selected_theme = 2; // @bhavesh@15072025 - If URL matches pattern, set to new theme
}

if (!$selected_module || $selected_module == "form_via_form") {
	//@mitesh@13112024
	$this->load->view("layout/sidebar_new");
} else {
	// Extract individual fields
	$user_role = $user_data['USER_ROLE'];
	$user_type = $user_data['user_type'];
	$user_id = $user_data['USER_ID'];
	$module_type = $selected_module;
	$module_id = $user_data['module_id'];
	$module_weld_dashboard = $user_data['module_weld_dashboard'];
	$company_id = $company_data['company_id'];
	$super_dashboard_status = $company_data['super_dashboard_status'];

	// Get view type and report list
	$view_type = $this->input->get("view_type");
	$report_list = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_list", "module_id", $module_id);

	//@kiran@20062024#userAdminModule
	$isModuleAdmin = $this->User->checkModuleAdmin();
	//End

	// @Maulik-14-03-2024 add Reports Dynamic label
	$DIYReportsDynamicName = $this->Sitefunction->dynamicLabelAdmin(
		array(
			'labelKey' => 'diy_report_menu',
			'module_id' => $module_id,
			'company_id' => $company_id,
		)
	);

	$DIYReportsDynamicName = $DIYReportsDynamicName ? $DIYReportsDynamicName : "Reports";

	$digitalTwinDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
		array(
			'labelKey' => 'digital_twin',
			'company_id' => $company_id
		)
	);

	$setupInfraDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
		array(
			'labelKey' => 'setup_infra',
			'company_id' => $company_id
		)
	);

	$workflowDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
		array(
			'labelKey' => 'workflow',
			'module_id' => $module_id,
			'company_id' => $company_id
		)
	);

	$reportDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
		array(
			'labelKey' => 'report',
			'module_id' => $module_id,
			'company_id' => $company_id
		)
	);
	// @maulik@18102024 ## add dynamic name for settings
	$settingDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
		array(
			'labelKey' => 'settings',
			'module_id' => $module_id,
			'company_id' => $company_id
		)
	);

	// @Nilesh@01042025##-external reports dyanmic laber fetch
	$externalReportDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
		array(
			'labelKey' => 'tab_external_report',
			'company_id' => $company_id
		)
	);

	// @Nilesh@06102025## fetch dynamic label for data model 
	if($module_id){
		$data_model_label_data = $this->Sitefunction->dynamicLabelWithDisplay(
			array(
				'labelKey' => 'data_model',
				'module_id' => $module_id
			)
		);

		$my_form_label_data = $this->Sitefunction->dynamicLabelWithDisplay(
			array(
				'labelKey' => 'my_forms',
				'module_id' => $module_id,
				'company_id' => $company_id,
			)
		);
	}
	// end

	//$external_report = $this->Sitefunction->getIdWiseDataAllData("tbl_external_reports","company_id",$this->company_id);
	$query_string_status = false;
	$this->db->where("deleted_at", "0000-00-00 00:00:00"); //@mitesh@01092026#HideSoftDeletedExternalReports
	if (empty($module_id)) {
		$query_string_status = true;
		$this->db->where("company_id", $company_id);
		$this->db->where("module_id", 0);
		$res = $this->db->get("tbl_external_reports");
		$external_report = $res->result();
	} else {
		$this->db->where("company_id", $company_id);
		$this->db->where("module_id !=", 0);
		$this->db->where("module_id", $module_id);
		$res = $this->db->get("tbl_external_reports");
		$external_report = $res->result();
	}

	$iot_report = $this->Sitefunction->getIOTReportList($module_id);
	$material_report = $this->Sitefunction->getIOTReportList($module_id, 'material_management');
	$audit_reports = $this->SitefunctionIot->get_audit_reports($module_id, array(13, 14));
	// echo "<pre>";print_r($audit_reports);exit();
	$is_aggregator = $this->session->userdata("is_user_logged_in")['is_aggregator'];

	if (!in_array($user_role, array(2, 4)) && !$is_aggregator && !empty($module_id) && $module_type == 'form_via_form') {
		/*
	* * Code commented by @mitesh@05092024 - To bind new api for TTM count
	//@gunjan@10072024 - Add authorization function for worflow screen.
	if (!$this->Authorization) {
		$this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
	}
	//@end
	$count_url  = site_url() . "api/v2/module/pendingtask/count/data?user_id=" . $user_id . "&module_id=" . $module_id . "&module_type=" . $module_type;
	$count_data = $this->Sitefunction->callAPI("GET", $count_url, "", $this->Authorization);
	* * Code commented by @mitesh@05092024 till here
	*/

		$count_url  = site_url() . "api/v3/formviaform/task-count?user_id=" . $user_id . "&module_id=" . $module_id . "&count_type=task_count";
		$count_data = $this->Sitefunction->callAPI("GET", $count_url, "", $this->Authorization);
	}
	// @Nilesh@28012025##-check manpower planning visible in sidebar
	$is_manpower_planning = false;
	if(in_array($user_role, array(5, 7, 8))){
		$is_manpower_planning = $this->SitefunctionIot->get_data_by_id('users','user_id',$user_id,"is_man_power_planning")[0]->is_man_power_planning ?? 0;
	}
	// end

?>

	<style type="text/css">
		.notification-badge {
			position: relative;
			display: inline-block;
			margin-left: 2px;
		}

		/* .badge1 {
		background-color: #9b2929;
		color: #f2e9e9;
		border-radius: 50%;
		padding: 0px 4px;
		position: absolute;
		top: -58%;
		right: 160%;
		font-size: 111%;
		font-weight: 800;
	} */

		.badge1 {
			background-color: #9b2929;
			color: #f2e9e9;
			border-radius: 50%;
			padding: 5px 4px 2px 4px;
			position: absolute;
			top: -82%;
			right: 160%;
			font-size: 87%;
			font-weight: 800;
			width: 25px;
			height: 25px;
		}

		.badge2 {
			background-color: red;
			color: white;
			border-radius: 50%;
			padding: 0px 5px;
			position: absolute;
			top: -17px;
			/*	    right: 27%;*/
			font-size: 110%;
			font-weight: 600;
		}

		@media (min-width: 993px) {
			.m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover>.m-menu__submenu {
				width: 260px !important;
			}

			.m-aside-left--minimize .m-aside-menu .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover>.m-menu__submenu.m-menu__submenu--up,
			.m-aside-menu.m-aside-menu--dropdown .m-menu__nav .m-menu__item:not([data-menu-submenu-mode='accordion']).m-menu__item--hover>.m-menu__submenu.m-menu__submenu--up {
				top: 0 !important;
				bottom: -10px;
			}
		}

		.fvfreport_subm {
			width: 50%;
			float: left !important;
		}

		.m-menu__subnav {
			width: 600px;
			min-height: 190px;
			height: 190px;
			overflow-y: auto;
			display: inline-block;
		}


		.polygonImg { position: absolute; margin-top: 20px;}
		.setting-menu .fvfreport_subm {
			border: 1px solid #E2E6EB;
			padding: 10px !important;
			border-left: none;
		}
		.setting-menu .fvfreport_subm span.m-menu__link-text {
			padding-left: 12px !important;
			color: #53545C !important;
			font-size: 15px !important;
		}
		.setting-menu .fvfreport_subm a{ padding: 0px !important; }
		.setting-menu .fvfreport_subm img{ width: 24px;;}
		.setting-menu .fvfreport_subm:nth-child(2n + 1) {
			border-right: none;
			padding-left: 10px !important;
		}
		
	</style>

	<div id="m_ver_menu" class="m-aside-menu  m-aside-menu--skin-dark m-aside-menu--submenu-skin-dark m-aside-menu--dropdown " data-menu-vertical="true" data-menu-dropdown="true" data-menu-scrollable="true" data-menu-dropdown-timeout="500">
		<ul class="m-menu__nav  m-menu__nav--dropdown-submenu-arrow ">

			<?php if (!$selected_module) : ?>
				<?php if (in_array($user_role, array(2))) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/dashboard<?= $selected_theme == 2 ? '/new' : ''?>?clear=1" class="m-menu__link ">
							<i class="m-menu__link-icon la la-home"></i>
							<span class="m-menu__link-text">
								dFOS
							</span>
						</a>
					</li>
				<?php endif; ?>
				<?php if (in_array($user_role, array(5, 7))) : ?>
					<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?= site_url(); ?>admin/digital/twin" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Digital Twin
						</span>
					</a>
				</li> -->

					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/infra/view/new" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								<?= isset($setupInfraDynamicName->label_name) ? $setupInfraDynamicName->label_name : 'Setup Infra' ?>
							</span>
						</a>
					</li>

					<!-- end@maulik -->
					<!-- @kiran@31072024 - Module edit icon access removed from company admin account -->
					<!-- <li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
					<a href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-settings-1"></i>
						<span class="m-menu__link-text">
							Module Settings
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav">
							<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
								<span class="m-menu__link">
									<span class="m-menu__item-here"></span>
									<span class="m-menu__link-text">
										Setting
									</span>
								</span>
							</li>
							<li class="m-menu__item " aria-haspopup="true">
								<a href="<?= site_url(); ?>admin/module/list/new" class="m-menu__link ">
									<i class="m-menu__link-bullet fa fa-folder-open-o">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Module Edit
									</span>
								</a>
							</li>
						</ul>
					</div>
				</li> -->
				<?php endif; ?>




				<?php if (in_array($user_role, array(2, 5, 7))) : ?>
					<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?= site_url(); ?>admin/digital/twin" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Digital Twin
						</span>
					</a>
				</li> -->

					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/digital-twin-new/users" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								<?= isset($digitalTwinDynamicName->label_name) ? $digitalTwinDynamicName->label_name : 'Digital Twin' ?>
							</span>
						</a>
					</li>
					<?php if (in_array($user_role, array(2))) : ?>
						<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/infra/view" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
							<?= isset($setupInfraDynamicName->label_name) ? $setupInfraDynamicName->label_name : 'Setup Infra' ?>
							</span>
						</a>
					</li> -->
						<!-- @Maulik@21082024 - setup infra new ui changes -->
						<li class="m-menu__item dashboardMenu" aria-haspopup="true">
							<a href="<?= site_url(); ?>admin/infra/view/new" class="m-menu__link ">
								<i class="m-menu__link-icon flaticon-user-settings"></i>
								<span class="m-menu__link-text">
									<?= isset($setupInfraDynamicName->label_name) ? $setupInfraDynamicName->label_name : 'Setup Infra' ?>
								</span>
							</a>
						</li>
						<!-- end@Maulik -->
					<?php endif; ?>
					<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-settings-1"></i>
							<span class="m-menu__link-text">
								<!-- Settings -->
								<!-- @maulik@18102024 ## add dynamic name for settings -->
								<?= isset($settingDynamicName->label_name) ? $settingDynamicName->label_name : 'Settings' ?>
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav" style="width: 530px;display: table;">
								<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
									<span class="m-menu__link">
										<span class="m-menu__item-here"></span>
										<span class="m-menu__link-text">
											Setting
										</span>
									</span>
								</li>
								<!-- <li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?= site_url(); ?>admin/emailtemplate/list/1" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Email Templates
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?= site_url(); ?>admin/module/prefix/list" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Module Prefix Settings
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?= site_url(); ?>admin/dynamiclabeling" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Dynamic Labeling
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?= site_url('admin/dashboard/faq'); ?>" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										FAQs
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?= site_url(); ?>admin/menu/label" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Menu Labeling
									</span>
								</a>
							</li> -->
								<?php if (in_array($user_role, array(2, 7))) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url(); ?>admin/module/list/new" class="m-menu__link ">
											<!-- <i class="m-menu__link-bullet m-menu__link-bullet--dot"> -->
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												Module Edit
											</span>
										</a>
									</li>
								<?php endif; ?>
								<!-- @maulik-18072024 - add settings icon to IT admin also -->
								<?php if (in_array($user_role, array(2, 5, 7))) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url(); ?>admin/reason/master" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												Master
											</span>
										</a>
									</li>

									<!-- @maulik@15102024 - ## commented and move to header.php file -->
									<!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true">
									<a href="<?= site_url(); ?>admin/raise/ticket" class="m-menu__link ">
										<i class="m-menu__link-bullet fa fa-folder-open-o">
											<span></span>
										</i>
										<span class="m-menu__link-text">
											Raise Ticket
										</span>
									</a>
								</li> -->
								<?php endif; ?>
								<?php if (in_array($user_role, array(2, 7))) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url(); ?>admin/iot_data_upload_list" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												IOT Sample Data
											</span>
										</a>
									</li>

									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url(); ?>admin/global/question/tag/list" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												Question tags
											</span>
										</a>
									</li>

									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url(); ?>admin/dynamiclabel/new" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												Dynamic Infra Labels <!-- @maulik@02092024 rename labels -->
											</span>
										</a>
									</li>

									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url(); ?>admin/dynamiclabelnew" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												Dynamic Module Labels <!-- @maulik@02092024 rename labels -->
											</span>
										</a>
									</li>

									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url(); ?>admin/service/tickets" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o
									"><span></span></i>
											<span class="m-menu__link-text">Support</span>
										</a>
									</li>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url('admin/external/report/add'); ?>" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o
									"><span></span></i>
											<span class="m-menu__link-text">Link External Reports</span>
										</a>
									</li>
									<!-- @maulik@11092024 - ##botapinewmenu -->
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url('admin/bot-api/add'); ?>" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o
									"><span></span></i>
											<span class="m-menu__link-text">BOT API</span>
										</a>
									</li>
									<!-- end@maulik -->
								<?php endif; ?>
							</ul>
						</div>
					</li>
					<!-- #userperson@maulik@16082024 -->
					<?php if (in_array($user_role, array(2))) : ?>
						<li class="m-menu__item dashboardMenu" aria-haspopup="true">
							<a href="<?= site_url(); ?>admin/user-persona/manage-controls" class="m-menu__link ">
								<!-- <i class="m-menu__link-icon flaticon-user-settings"></i> -->
								<img src="<?= site_url(); ?>assets/image_used/user_person_svg.svg" alt="no img" />
								<span class="m-menu__link-text">
									User Persona
								</span>
							</a>
						</li>
					<?php endif; ?>
					<!-- end#userperson -->

				<?php endif; ?>
				<?php if (!empty($super_dashboard_status) && $super_dashboard_status == "1") : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/iot/shift/dashboard'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-line-graph"></i>
							<span class="m-menu__link-text">
								Super Dashboard
							</span>
						</a>
					</li>
				<?php endif; ?>
				<?php if (!empty($this->company_id) && $this->company_id == 103) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/iot/shift/production/report'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-line-graph"></i>
							<span class="m-menu__link-text">
								Super Dashboard
							</span>
						</a>
					</li>
				<?php endif; ?>
				<?php if (in_array($user_role, array(3, 8))) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="" class="m-menu__link ">
							<i class="m-menu__link-icon la la-home"></i>
							<span class="m-menu__link-text">
								Home
							</span>
						</a>
					</li>
				<?php endif; ?>

				<?php if (in_array($user_role, array(1))) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/company/list" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Companies
								<!-- Manage Companies -->
							</span>
						</a>
					</li>
					<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?= site_url(); ?>admin/company/job/list" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							JOBs
						</span>
					</a>
				</li> -->
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/company/cron/job/list" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-alarm-1"></i>
							<span class="m-menu__link-text">
								Cron JOBs
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/company/cron/job/log" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-list-2"></i>
							<span class="m-menu__link-text">
								JOBs Log
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/company/email/log'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-folder-2"></i>
							<span class="m-menu__link-text">
								Email Log
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/app-version/view'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-folder-2"></i>
							<span class="m-menu__link-text">
								App Version
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/company/user/list'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-group"></i>
							<span class="m-menu__link-text">
								Users
							</span>
						</a>
					</li>

					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/company/app/user/list'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-group"></i>
							<span class="m-menu__link-text">
								App Users
							</span>
						</a>
					</li>
					<!-- @Nilesh@11092026## - user acknowledgement, super admin sidebar only -->
					<?php $isAckMenuActive = strpos((string) uri_string(), 'admin/user/acknowledgement') !== false; ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/user/acknowledgement/list'); ?>" class="m-menu__link<?= $isAckMenuActive ? ' m-menu__item--active' : ''; ?>">
							<i class="m-menu__link-icon flaticon-file-2"></i>
							<span class="m-menu__link-text">
							User Consent
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/company/list/in-active" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-delete"></i>
							<span class="m-menu__link-text">
								Inactive Companies
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/industry/list" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-delete"></i>
							<span class="m-menu__link-text">
								Industry
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/grafana/clients'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Grafana Clients
							</span>
						</a>
					</li>
					<!-- @maulik@02082024 - add option in sidebar to add domains -->
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/server-domain/list" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Server Domain
							</span>
						</a>
					</li>
					<!-- end@maulik -->
				<?php endif; ?>

				<!-- @maulik@18072024 - commented -->
				<!-- <?php if (in_array($user_role, array(7))) : ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true">
					<a href="<?= site_url(); ?>admin/digital-twin-new/users" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							<?= isset($digitalTwinDynamicName->label_name) ? $digitalTwinDynamicName->label_name : 'Digital Twin' ?>
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true">
					<a href="<?= site_url(); ?>admin/settings/audit/list" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Settings
						</span>
					</a>
				</li>
			<?php endif; ?> -->
				<?php //add raise ticket for normal user #vipin@18Jan2024
				if (in_array($user_role, array(3))) : ?>
					<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-settings-1"></i>
							<span class="m-menu__link-text">
								Settings
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav">
								<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
									<span class="m-menu__link">
										<span class="m-menu__item-here"></span>
										<span class="m-menu__link-text">
											Setting
										</span>
									</span>
								</li>
								<li class="m-menu__item " aria-haspopup="true">
									<a href="<?= site_url(); ?>admin/raise/ticket" class="m-menu__link ">
										<i class="m-menu__link-bullet m-menu__link-bullet--dot">
											<span></span>
										</i>
										<span class="m-menu__link-text">
											Raise Tickets
										</span>
									</a>
								</li>
							</ul>
						</div>
					</li>
				<?php endif; ?>
				<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == true)) : ?>
					<!-- && !in_array($user_role, array(8)) -->
					<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-list-3"></i>
							<span class="m-menu__link-text">
							<!-- @nilesh@010425##dynamic label fetch -->
							<?= isset($externalReportDynamicName->label_name) ? $externalReportDynamicName->label_name : 'External Reports';  ?> 
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav" style="width: 530px;display: table;">
								<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
									<span class="m-menu__link">
										<span class="m-menu__item-here"></span>
										<span class="m-menu__link-text">
											<!-- @nilesh@010425##dynamic label fetch -->
											<?= isset($externalReportDynamicName->label_name) ? $externalReportDynamicName->label_name : 'External Reports';  ?>
										</span>
									</span>
								</li>
								<?php foreach ($external_report as $ekey => $e_row) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<a href="<?= site_url('admin/external/report/view/'); ?><?= $e_row->report_id; ?>" class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												<?= $e_row->report_title; ?>
											</span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</li>
				<?php endif; ?>






			<?php elseif ($selected_module == "audit") : ?>
				<?php if (!in_array($user_role, array(8))) : ?>
					<?php $url_dash = "admin/dashboard/" . $module_type . "?module_id=" . $module_id; ?>
					<?php if ($module_type == 'audit') {
						$module_data = $this->SitefunctionIot->get_data_by_id("modules", "module_id", $module_id, "module_dashboard_status,spc_dashboard_status", array(), "", "", "", "row");
						if (!empty($module_data) && $module_data->spc_dashboard_status == '1') { ?>
							<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
								<a href="#" class="m-menu__link m-menu__toggle">
									<span class="m-menu__item-here"></span>
									<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
									<span class="m-menu__link-text">
										Dashboard
									</span>
									<i class="m-menu__ver-arrow la la-angle-right"></i>
								</a>
								<div class="m-menu__submenu m-menu__submenu--up">
									<span class="m-menu__arrow"></span>
									<ul class="m-menu__subnav">
										<li class="m-menu__item" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
												<i class="m-menu__link-icon fa fa-file-text-o"></i>
												<span class="m-menu__link-text">
													IOT Dashboard
												</span>
											</a>
										</li>
										<li class="m-menu__item" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url() . $url_dash; ?>&dashboard_type=spc" class="m-menu__link">
												<i class="m-menu__link-icon fa fa-file-text-o"></i>
												<span class="m-menu__link-text">
													SPC Dashboard
												</span>
											</a>
										</li>
									</ul>
								</div>
							</li>
						<?php } else { ?>
							<li class="m-menu__item dashboardMenu" aria-haspopup="true">
								<a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
									<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
									<span class="m-menu__link-text">
										Dashboard
									</span>
								</a>
							</li>
						<?php } ?>
					<?php } else { ?>
						<li class="m-menu__item dashboardMenu" aria-haspopup="true">
							<a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
								<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
								<span class="m-menu__link-text">
									Dashboard
								</span>
							</a>
						</li>
					<?php } ?>


					<?php if (empty($view_type) && $view_type != 'dashboard' && !in_array($user_role, array(3))) : ?>
						<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
							<a href="<?= site_url(); ?>admin/process/flow/view" class="m-menu__link ">
								<img src="<?= site_url(); ?>assets/image_used/menu/new/workflows.svg?v=4" alt="Workflow" class="m-menu__link-icon m-menu__link-icon-img">
								<span class="m-menu__link-text">
									<?= isset($workflowDynamicName->label_name) ? $workflowDynamicName->label_name : 'Workflow' ?>
								</span>
							</a>
						</li>
						<?php if (!in_array($user_role, array(3))) : ?>
							<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
								<a href="<?= site_url(); ?>admin/audit/myaudit/list" class="m-menu__link ">
									<img src="<?= site_url(); ?>assets/image_used/menu/new/activity.svg?v=4" alt="Activity" class="m-menu__link-icon m-menu__link-icon-img">
									<span class="m-menu__link-text">
										Activity
									</span>
								</a>
							</li>

							<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
								<a href="<?= site_url(); ?>admin/alarm/list" class="m-menu__link ">
									<!-- @Nilesh@17072026 - IOT Alarms icon (new → new_white on hover/active) -->
									<img src="<?= site_url(); ?>assets/image_used/menu/new/iot-alarms.svg?v=5" alt="IOT Alarms" class="m-menu__link-icon m-menu__link-icon-img">
									<span class="m-menu__link-text">
										IOT Alarms
									</span>
								</a>
							</li>
						<?php endif; ?>

						<?php
						$hpi_report = $this->Sitefunction->getIOTReportListNew($module_id, "things_connect_performance", array(13, 14));
						// echo $this->db->last_query();
						if (!empty($hpi_report) && $hpi_report != false) : ?>
							<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
								<a href="#" class="m-menu__link m-menu__toggle">
									<span class="m-menu__item-here"></span>
									<img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg" alt="reports" class="m-menu__link-icon m-menu__link-icon-img">
									<span class="m-menu__link-text">
										HPI
									</span>
									<i class="m-menu__ver-arrow la la-angle-right"></i>
								</a>
								<div class="m-menu__submenu m-menu__submenu--up setting-menu">
                                    <img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
                                    <ul class="m-menu__subnav fvfreport_subm" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
										<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
											<span class="m-menu__link">
												<span class="m-menu__item-here"></span>
												<span class="m-menu__link-text ">
													HPI
												</span>
											</span>
										</li>
										<?php foreach ($hpi_report as $hrkey => $hrvalue) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?><?= $hrvalue->report_url; ?>?rid=<?= $hrvalue->id; ?>" class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														<?= $hrvalue->report_name; ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</li>
						<?php
						endif;
						?>

						<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
							<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
								<a href="#" class="m-menu__link m-menu__toggle">
									<span class="m-menu__item-here"></span>
									<img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg?v=4" alt="<?= $DIYReportsDynamicName ?>" class="m-menu__link-icon m-menu__link-icon-img">
									<span class="m-menu__link-text">
										<?= $DIYReportsDynamicName ?>
									</span>
									<i class="m-menu__ver-arrow la la-angle-right"></i>
								</a>
								<div class="m-menu__submenu m-menu__submenu--up setting-menu">
									<img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
									<ul class="m-menu__subnav" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
										<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
											<span class="m-menu__link">
												<span class="m-menu__item-here"></span>
												<span class="m-menu__link-text">
													<?= $DIYReportsDynamicName ?>
												</span>
											</span>
										</li>
										<?php foreach ($external_report as $ekey => $e_row) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
												<!-- #Maulik#26-March-2024 display linked external report in new tab -->
												<?php
												$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

												//@kiran@24092024#boldreportindfos
												$boldReportViewURL = $e_row->report_url;
												if ($e_row->is_display_in_new_tab == 2):
													$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
													$target = "target='_blank' rel='noopener noreferrer'";
												endif;
												//end

												?>
												<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg" alt="External Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														<?= $e_row->report_title; ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</li>
						<?php endif; ?>

					<?php endif; ?>

				<?php endif; ?>

				<?php if (!in_array($user_role, array(2, 4))) : ?>

					<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?= site_url(); ?>admin/audit/schedule/v2/list" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-calendar"></i>
						<span class="m-menu__link-text">
							Schedules
						</span>
					</a>
				</li> -->

					<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?= site_url(); ?>admin/audit/myaudit/list" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							Activity
						</span>
					</a>
				</li> -->

					<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?= site_url(); ?>admin/alarm/list" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							IOT Alarms
						</span>
					</a>
				</li> -->
					<style type="text/css">

					</style>

					<li class="m-menu__item " aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/audit/tasktome/list" class="m-menu__link ">
							<span class="m-menu__item-here"></span>
							<img src="<?= site_url(); ?>assets/image_used/menu/new/tasktome.svg" alt="Task to me" class="m-menu__link-icon m-menu__link-icon-img">
							<?php if (!empty($count_data)) { ?>
								<div class="notification-badge">
									<!-- Your notification content -->
									<i class="fa fa-bell"></i>
									<span class="badge1"><?= $count_data->pending_task; ?></span> <!-- Replace 5 with your notification count -->
								</div>
							<?php } ?>
							<span class="m-menu__link-text">
								Task To Me
							</span>
						</a>
					</li>

					<li class="m-menu__item " aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-list" class="m-menu__link ">
							<span class="m-menu__item-here"></span>
							<img src="<?= site_url(); ?>assets/image_used/menu/new/tasktome.svg" alt="Task to me" class="m-menu__link-icon m-menu__link-icon-img">
							<?php if (!empty($count_data)) { ?>
								<div class="notification-badge">
									<!-- Your notification content -->
									<i class="fa fa-bell"></i>
									<span class="badge1"><?= $count_data->pending_task; ?></span> <!-- Replace 5 with your notification count -->
								</div>
							<?php } ?>
							<span class="m-menu__link-text">
								Task To Me New
							</span>
						</a>
					</li>

					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/audit/approver/list" class="m-menu__link">
							<span class="m-menu__item-here"></span>
							<img src="<?= site_url(); ?>assets/image_used/menu/new/tasktome.svg" alt="Approvals" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Approvals
							</span>
						</a>
					</li>
				<?php endif; ?>

				<!--2,3-->
				<?php if (!in_array($user_role, array(3))) : ?>
					<!-- Nilesh 05/04/2023 -->
					<!-- @Maulik@17062024 add condition for display report section if value is 1 -->
					<?php if ($reportDynamicName->is_display) : ?>
						<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<img src="<?= site_url(); ?>assets/image_used/menu/new/reports-chart.svg?v=4" alt="Reports" class="m-menu__link-icon m-menu__link-icon-img">
								<span class="m-menu__link-text">
									<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up setting-menu">
								<img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
								<ul class="m-menu__subnav" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
									<?php if (!empty($audit_reports) && $audit_reports != false) { //&& $user_role != 2 
									?>
										<?php foreach ($audit_reports as $ikey => $ival) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?><?= $ival->report_url; ?>?rid=<?= $ival->id; ?>" class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														<?= $ival->report_name; ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>
										<?php
										$audit_reports = $this->SitefunctionIot->get_audit_reports($module_id, array(13, 14), "1");
										foreach ($audit_reports as $ikey => $ival) :
											$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
											$domainName = $_SERVER['HTTP_HOST'] . '/';
											$report_urlN = $protocol . $domainName . $ival->report_url . "?module_id=" . $module_id . "&user_id=" . $user_id;
										?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= $report_urlN; ?>" class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														<?= $ival->report_name; ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>
									<?php } else {
										// $static_report = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_list", "report_status", "1", "*", array("module_type" => "audit", "deleted_at" => "0000-00-00 00:00:00"));
										$static_report = "";
									?>
										<?php foreach ($static_report as $skey => $sval) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?><?= $sval->report_url; ?>" class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														<?= $sval->report_name; ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>

									<?php } ?>
									<?php if (!empty($report_list) && $report_list != false) { ?>
										<?php foreach ($report_list as $r_key => $r_row) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/iot/audit/custom/report'); ?>/<?= $r_row->id ?>" class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														<?= (ucfirst($r_row->report_name)); ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>
									<?php } ?>
									<?php if ($this->company_id == 103) { ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/iot/hourly/running/report'); ?>" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													Hourly Running Time
												</span>
											</a>
										</li>
									<?php } ?>
									<?php if ($this->company_id == 97) { ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/iot/hourly/cycle/report'); ?>" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													Hourly Press Cycle
												</span>
											</a>
										</li>
									<?php } ?>
									<?php if ($this->company_id == 103 && $this->module_id == 649) : ?>
										<li class="m-menu__item fvfreport_subm " aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/formviaform/production/report'); ?>?shift=10" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													Production Report Shift-A
												</span>
											</a>
										</li>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/formviaform/production/report'); ?>?shift=11" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													Production Report Shift-B
												</span>
											</a>
										</li>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/formviaform/production/report'); ?>" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													Total Production Report
												</span>
											</a>
										</li>
									<?php endif; ?>
									<?php if ($this->module_id == 508) { ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/iot/batch/audit/report'); ?>" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													Btach Report
												</span>
											</a>
										</li>
									<?php } ?>
									<?php if ($this->module_id == 735) { ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/iot/consumption/audit/report'); ?>" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													Consumption Report
												</span>
											</a>
										</li>
									<?php } ?>
									<?php $performance_report = $this->Sitefunction->getIdWiseData("tbl_performance_setting", "module_id", $this->module_id);
									if (!empty($performance_report) && $performance_report != false) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/audit/iot/performance/report'); ?>" class="m-menu__link ">
												<i class="m-menu__link-bullet">
													<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													<?= $performance_report->report_title; ?>
												</span>
											</a>
										</li>
									<?php endif; ?>
								</ul>
							</div>
						</li>
					<?php endif; ?>
					<!-- end  -->
					<li style="display:none;" class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<img src="<?= site_url(); ?>assets/image_used/menu/new/reports-chart.svg?v=4" alt="Reports" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Report
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav" style="width: 600px;display: table;">
								<?php if (!empty($iot_report) && $iot_report != false && $user_role != 2) { ?>
									<?php foreach ($iot_report as $ikey => $ival) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url(); ?><?= $ival->report_url; ?>" class="m-menu__link ">
												<i class="m-menu__link-icon flaticon-multimedia-1"></i>
												<span class="m-menu__link-text">
													<?= $ival->report_name; ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								<?php } else {
									$static_report = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_list", "report_status", "1", "*", array("module_type" => "audit", "deleted_at" => "0000-00-00 00:00:00"));
								?>
									<?php foreach ($static_report as $skey => $sval) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url(); ?><?= $sval->report_url; ?>" class="m-menu__link ">
												<i class="m-menu__link-icon flaticon-multimedia-1"></i>
												<span class="m-menu__link-text">
													<?= $sval->report_name; ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
									<!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<span class="m-menu__link-text" style="margin-left:16px;color: red !important;" >No Report Mapped for this Module.</span>
								</li> -->
								<?php } ?>
								<?php if (!empty($report_list) && $report_list != false) { ?>
									<?php foreach ($report_list as $r_key => $r_row) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url('admin/iot/audit/custom/report'); ?>/<?= $r_row->id ?>" class="m-menu__link ">
												<i class="m-menu__link-icon flaticon-multimedia-1"></i>
												<span class="m-menu__link-text">
													<?= (ucfirst($r_row->report_name)); ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								<?php } ?>
								<?php if ($this->company_id == 103) { ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/iot/hourly/running/report'); ?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												Hourly Running Time
											</span>
										</a>
									</li>
								<?php } ?>
								<?php if ($this->company_id == 97) { ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/iot/hourly/cycle/report'); ?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												Hourly Press Cycle
											</span>
										</a>
									</li>
								<?php } ?>
								<?php if ($this->company_id == 103 && $this->module_id == 649) : ?>
									<li class="m-menu__item fvfreport_subm " aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/formviaform/production/report'); ?>?shift=10" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												Production Report Shift-A
											</span>
										</a>
									</li>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/formviaform/production/report'); ?>?shift=11" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												Production Report Shift-B
											</span>
										</a>
									</li>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/formviaform/production/report'); ?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												Total Production Report
											</span>
										</a>
									</li>
								<?php endif; ?>
								<?php if ($this->module_id == 508) { ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/iot/batch/audit/report'); ?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												Btach Report
											</span>
										</a>
									</li>
								<?php } ?>
								<?php if ($this->module_id == 735) { ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/iot/consumption/audit/report'); ?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												Consumption Report
											</span>
										</a>
									</li>
								<?php } ?>
								<?php $performance_report = $this->Sitefunction->getIdWiseData("tbl_performance_setting", "module_id", $this->module_id);
								if (!empty($performance_report) && $performance_report != false) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/audit/iot/performance/report'); ?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												<?= $performance_report->report_title; ?>
											</span>
										</a>
									</li>
								<?php endif; ?>

							</ul>
						</div>
					</li>
				<?php endif; ?>
				<?php if ($this->module_id == 421) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/water/balancing/dashboard" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Water Balancing Dashboard
							</span>
						</a>
					</li>
				<?php endif; ?>
				<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?= site_url('admin/rejection/add'); ?>" class="m-menu__link ">
					<i class="m-menu__link-icon fa fa-file-text-o"></i>
					<span class="m-menu__link-text">
						Rejection
					</span>
				</a>
			</li>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="javascript:void(0)" class="m-menu__link ">
					<i class="m-menu__link-icon fa fa-file-text-o"></i>
					<span class="m-menu__link-text">
						Downtime
					</span>
				</a>
			</li> -->
				<?php if (!empty($module_weld_dashboard) && $module_weld_dashboard == '1') : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/weld/insight/dashobard'); ?>?clear=2" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-line-graph"></i>
							<span class="m-menu__link-text">
								Weld Insight
							</span>
						</a>
					</li>
				<?php endif; ?>

			<?php elseif ($selected_module == "opd") : ?>
				<?php if (!in_array($user_role, array(3))) : ?>
					<?php $url_dash = "admin/dashboard/" . $module_type . "?module_id=" . $module_id; ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Dashboard
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/opd/setting'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-line-graph"></i>
							<span class="m-menu__link-text">
								Admin Control
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/opd/patients/list'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-medkit"></i>
							<!-- <i class="fas fa-hospital-user"></i> -->
							<span class="m-menu__link-text">
								Patients
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/opd/employee/list'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-users"></i>
							<span class="m-menu__link-text">
								Employees
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url('admin/opd/bmw/form'); ?>" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-file-text-o"></i>
							<span class="m-menu__link-text">
								BMW Form
							</span>
						</a>
					</li>
					<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-list-3"></i>
							<span class="m-menu__link-text">
								Report
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav">
								<!-- <style  type="text/css">.fvfreport_subm{width: 50%;float: left !important;}</style> -->
								<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url('admin/opd/department/report'); ?>" class="m-menu__link ">
										<i class="m-menu__link-icon fa fa-file-text-o"></i>
										<span class="m-menu__link-text">
											Department Wise Reports
										</span>
									</a>
								</li>
								<li class="m-menu__item" aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url('admin/opd/medicine/report'); ?>" class="m-menu__link ">
										<i class="m-menu__link-icon fa fa-file-text-o"></i>
										<span class="m-menu__link-text">
											Visits Report
										</span>
									</a>
								</li>
								<li class="m-menu__item" aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url('admin/opd/user/visits/report'); ?>" class="m-menu__link ">
										<i class="m-menu__link-icon fa fa-file-text-o"></i>
										<span class="m-menu__link-text">
											User wise Visits
										</span>
									</a>
								</li>
							</ul>
						</div>
					</li>


					<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
						<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									<?= $DIYReportsDynamicName ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="width: 530px;display: table;">
									<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
										<span class="m-menu__link">
											<span class="m-menu__item-here"></span>
											<span class="m-menu__link-text">
												<?= $DIYReportsDynamicName ?>
											</span>
										</span>
									</li>
									<?php foreach ($external_report as $ekey => $e_row) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
											<!-- #Maulik#26-March-2024 display linked external report in new tab -->
											<?php
											$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

											//@kiran@24092024#boldreportindfos
											$boldReportViewURL = $e_row->report_url;
											if ($e_row->is_display_in_new_tab == 2):
												$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
												$target = "target='_blank' rel='noopener noreferrer'";
											endif;
											//end

											?>
											<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
												<i class="m-menu__link-bullet fa fa-folder-open-o">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													<?= $e_row->report_title; ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php endif; ?>
				<?php endif; ?>
			<?php elseif ($selected_module == "form_via_form") : ?>
				<?php if (!in_array($user_role, array(8))) : //replace 3 to 8 25-04-2022  
				?>

					<?php
					$url_dash = "admin/dashboard/" . $module_type . "?module_id=" . $module_id;
					if ($is_aggregator) {
						$url_dash = "admin/module/dashboard/aggregator?module_id=" . $module_id;
					}
					?>

					<?php
					//@kiran@05092024 - Feature : Default Dashboard Icon to be hidden if the dashboard URL is not Entered in config//@kiran@17092024 - Hero condition added
					$isHero = parse_url(base_url(), PHP_URL_HOST);
					// if ($isHero == 'dfos.azurewebsites.net'):
					if ($isHero == HERO_URL):
						$checkDasURLQ = $this->db->query("SELECT modules_url_id FROM modules_url WHERE (button_url_type = '0') AND url_status = '1' AND module_id = {$module_id}");
					else:
						$checkDasURLQ = $this->db->query("SELECT modules_url_id FROM modules_url WHERE (button_url_type = '0' || button_url_type = '1') AND url_status = '1' AND module_id = {$module_id}");
					endif;
					if ($checkDasURLQ->num_rows() > 0) {
					?>
						<li class="m-menu__item dashboardMenu" aria-haspopup="true">
							<a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
								<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
								<span class="m-menu__link-text">
									Dashboard
								</span>
							</a>
						</li>
					<?php } ?>

					<?php
					//@kiran@20062024#userAdminModule //if (!in_array($user_role, array(3)) && !$is_aggregator)
					if ($isModuleAdmin && !$is_aggregator):
					?>
						<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
							<a href="<?= site_url('admin/formviaform/gui/flow'); ?>" class="m-menu__link ">
								<i class="m-menu__link-icon fa fa-file-text-o"></i>
								<span class="m-menu__link-text">
									<?= isset($workflowDynamicName->label_name) ? $workflowDynamicName->label_name : 'Workflow' ?>
								</span>
							</a>
						</li>
					<?php endif; ?>

				<?php endif; ?>
				<!-- @maulik@18072024 - add condition of user role 7 to show all menu after module selection same like normal admin -->
				<?php if (in_array($user_role, array(3, 4, 5, 7, 8)) && !$is_aggregator) : ?>
					<li class="m-menu__item m-menu__item--bottom-1 fvfmyform-menu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/web/formviaform/main/formlist" class="m-menu__link">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-list-1"></i>
							<span class="m-menu__link-text">
								<?=$my_form_label_data->label_name;?>
							</span>
						</a>
					</li>
					<li class="m-menu__item m-menu__item--bottom-1 fvfschedule-menu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/web/formviaform/schedule" class="m-menu__link">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-calendar-3"></i>
							<span class="m-menu__link-text">
								Schedules
							</span>
						</a>
					</li>
					<li class="m-menu__item m-menu__item--bottom-1 fvfactivity-menu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/web/formviaform/main/auditedforms" class="m-menu__link">

							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-list"></i>
							<span class="m-menu__link-text">
								Activity
							</span>
						</a>
					</li>
					<li class="m-menu__item m-menu__item--bottom-1 fvftasktome-menu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-list" class="m-menu__link">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-list-1"></i>
							<?php if (!empty($count_data)) { ?>
								<div class="notification-badge">
									<!-- Your notification content -->
									<i class="fa fa-bell1"></i>
									<span class="badge1"><?php if ($count_data->pending_task > 99) {
																echo "99+";
															} else {
																echo $count_data->pending_task;
															} ?></span> <!-- Replace 5 with your notification count -->
								</div>
							<?php } ?>
							<span class="m-menu__link-text">
								Task To Me
							</span>
						</a>
					</li>

					<!-- @kiran@08032024#sequenceapproval- New approval -->
					<!-- Commented by@kiran@08072024 -->
					<!-- <li class="m-menu__item m-menu__item--bottom-1 fvfapproval-menu" aria-haspopup="true">
					<a href="<?= site_url(); ?>admin/web/formviaform/approval/audit-list" class="m-menu__link">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-user-ok"></i>
						<span class="m-menu__link-text">
							Approvals
						</span>
					</a>
				</li> -->

					<!-- <li class="m-menu__item m-menu__item--bottom-1 fvfapproval-menu" aria-haspopup="true">
					<a href="<?= site_url(); ?>admin/web/formviaform/main/auditedforms/approval/list" class="m-menu__link">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-user-ok"></i>
						<span class="m-menu__link-text">
							Approvals OLD
						</span>
					</a>
				</li> -->

				<?php endif; ?>

				<?php if (!in_array($user_role, array(4))) : ?>

					<?php
					$form_report_list = $this->Sitefunction->getIOTReportListNew($module_id, "form_via_form");

					// echo $this->db->last_query();
					// echo "<pre>";print_r($form_report_list);

					$module_data = $this->Sitefunction->getIdWiseData("modules", "module_id", $module_id);
					$module_form_reports = $module_data && $module_data->module_form_reports ? explode(',', $module_data->module_form_reports) : array();

					$mainFormList = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_forms", "module_id", $module_id);
					if (!empty($mainFormList) && count($mainFormList) == 1) {
						$fvf_main_form_id = $mainFormList[0]->fvf_main_form_id;
						$url_link = site_url('admin/dashboard/form_via_form/form/audit/') . '/' . $fvf_main_form_id;
						$mtbf_link = site_url('admin/formviaform/report/detailed/mtbfreport') . '/' . $fvf_main_form_id;
					} else if (!empty($mainFormList) && count($mainFormList) > 1) {
						$url_link = site_url('admin/dashboard/form_via_form/form/list');
						$mtbf_link = site_url('admin/dashboard/form_via_form/form/list') . '?type=mtbf';
					} else {
						$url_link = "";
						$mtbf_link = "";
					}
					if (!empty($form_report_list) && $form_report_list != false) {
					?>
						<!-- @Maulik@17062024 add condition for display report section if value is 1 -->
						<!-- @Maulik@12082024 add condition for display report section only company admin and IT admin -->
						<!-- @kiran@30082024 - Improvement : Reports tab to be shown to All (user,Normal Admin , IT admin , Aprrover & comapny admin  -->
						<?php if (in_array($user_role, array(2, 7, 3, 5))) : ?>
							<?php if ($reportDynamicName->is_display) : ?>
								<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
									<a href="#" class="m-menu__link m-menu__toggle">
										<span class="m-menu__item-here"></span>
										<i class="m-menu__link-icon flaticon-list-3"></i>
										<span class="m-menu__link-text">
											<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>
										</span>
										<i class="m-menu__ver-arrow la la-angle-right"></i>
									</a>
									<div class="m-menu__submenu m-menu__submenu--up">
										<span class="m-menu__arrow"></span>
										<ul class="m-menu__subnav" style="width: 600px;">
											<style type="text/css">
												.fvfreport_subm {
													width: 50%;
													float: left !important;
												}
											</style>
											<?php foreach ($form_report_list as $rk => $rv) : ?>
												<?php if ($rv->report_type == 'task_open_report' || $rv->report_type == 'task_closed_report' || $rv->report_type == 'mtbf_report' || $rv->report_type == 'checksheet_audit_report' || $rv->report_type == 'nc_open_report' || $rv->report_type == 'nc_closed_report' || $rv->report_type == 'q_a_report') { ?>
													<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
														<a href="<?= site_url(); ?><?= $rv->report_url; ?>&rid=<?= $rv->id; ?>" class="m-menu__link ">
															<i class="m-menu__link-icon fa fa-file-text-o"></i>
															<span class="m-menu__link-text">
																<?= $rv->report_name; ?>
															</span>
														</a>
													</li>
													<?php } else {
													if ($rv->report_version == 1) {
														$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
														$domainName = $_SERVER['HTTP_HOST'] . '/';
														$report_urlN = $protocol . $domainName . $rv->report_url . "?module_id=" . $module_id . "&user_id=" . $user_id;
													?>
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
															<a href="<?= $report_urlN; ?>" class="m-menu__link ">
																<i class="m-menu__link-icon fa fa-file-text-o"></i>
																<span class="m-menu__link-text">
																	<?= $rv->report_name; ?>
																</span>
															</a>
														</li>
													<?php } else {
														$parameters_url = "";
														if ($rv->report_type == 'parameter_report') {
															$parameters_url = "";
														} else {
															$parameters_url = "?rid=" . $rv->id;
														}
													?>
														<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
															<a href="<?= site_url(); ?><?= $rv->report_url; ?><?= $parameters_url; ?>" class="m-menu__link " target="_blank" rel="noopener noreferrer">
																<i class="m-menu__link-icon fa fa-file-text-o"></i>
																<span class="m-menu__link-text">
																	<?= $rv->report_name; ?>
																</span>
															</a>
														</li>
												<?php }
												} ?>

											<?php endforeach; ?>
											<?php $domain_name = parse_url(base_url(), PHP_URL_HOST);

											// if ($this->company_id == 1 && $domain_name == 'dfos.azurewebsites.net') : 
											if ($this->company_id == 1 && $domain_name == HERO_URL) : 
											
											?>
												<!-- @maulik@03102024 - commented as this static reports are added in form report in module controls -->
												<!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/formviaform/supplier/audit/list'); ?>?type=parameter" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Parameter Report
													</span>
												</a>
											</li>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/hero/nc-summary/audit/report'); ?>" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														NC Summary Report
													</span>
												</a>
											</li> -->
												<!-- @kiran@28082024#labauditreport -->
												<!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/formviaform/lab/audit/list'); ?>" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Lab Audit Report
													</span>
												</a>
											</li> -->
												<!-- End -->
											<?php endif; ?>
										</ul>
									</div>
								</li>
							<?php endif; ?>
						<?php endif; ?>
						<!-- end -->
					<?php } else { ?>

						<?php if ($module_form_reports) { //@kiran@20062024 
						?>
							<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
								<a href="#" class="m-menu__link m-menu__toggle">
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
										<style type="text/css">
											.fvfreport_subm {
												width: 50%;
												float: left !important;
											}
										</style>

										<!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
										<a  href="https://dev.dfos.co/bi-assets/global-reports/form-report?module_id=214&authorization=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjoiNzMxMyIsImVtYWlsIjoiYW1yaXRhQGRhYnVyLmNvbSIsInRpbWVzdGFtcCI6MTY4MTQ1NzM2MywiY29tcGFueV9pZCI6IjEwNiJ9.GIG5nK5-fc-0tl5k4KTdVV8vVe4Fbkap0i9Hv-j2CZ8" class="m-menu__link " target="_blank" rel="noopener noreferrer">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Test Index 
											</span>
										</a>
									</li> -->

										<?php if (in_array("mpcp_audit_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/mpcp/report/view" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														MP CP Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("audit_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/list" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Submission Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("daily_audit_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/datewise/list" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Daily Submission Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("supplier_audit_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/supplier/audit/list" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Supplier Submission Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("form_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/detailed/forms" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Form Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (!empty($url_link) && $url_link != "") : ?>

											<?php if (in_array("task_open_report", $module_form_reports)) : ?>


												<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
													<a href="<?= $url_link; ?>?type=open_nc" class="m-menu__link ">
														<i class="m-menu__link-icon fa fa-file-text-o"></i>
														<span class="m-menu__link-text">
															Task Open Report
														</span>
													</a>
												</li>
											<?php endif; ?>

											<?php if (in_array("task_closed_report", $module_form_reports)) : ?>
												<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
													<a href="<?= $url_link; ?>?type=close_nc" class="m-menu__link ">
														<i class="m-menu__link-icon fa fa-file-text-o"></i>
														<span class="m-menu__link-text">
															Task Closed Report
														</span>
													</a>
												</li>
											<?php endif; ?>

											<?php if (in_array("mtbf_report", $module_form_reports)) : ?>
												<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
													<a href="<?= $mtbf_link; ?>" class="m-menu__link ">
														<i class="m-menu__link-icon fa fa-file-text-o"></i>
														<span class="m-menu__link-text">
															MTBF Report
														</span>
													</a>
												</li>
											<?php endif; ?>

										<?php endif; ?>


										<?php if (in_array("machine_audit_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/machineaudit/list" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Machine Submission Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("checksheet_audit_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/checksheet-audit/forms?type=checksheetaudit" class="m-menu__link">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Checksheet Submission Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("combine_checksheet_audit_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/combineChecksheetaudit/list" class="m-menu__link">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Combine Checksheet Submission Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("nc_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/ncreport/list" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														NC Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("nc_open_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/formviaform/report/ncreport/list') ?>?type=nc_open" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														NC Open Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("nc_closed_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/formviaform/report/ncreport/list') ?>?type=nc_close" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														NC Closed Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("scheduling_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/schedulingreport" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Scheduling Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("mttr_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/mttr" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														MTTR Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("section_performance_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/sectionperformance" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Section Performance Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("summary_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/summaryreport" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Summary Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("scoring_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/scoringreport" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Scoring Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("schedulingStatus_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/schedulingstatusreport" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Scheduling Status Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("closuretimeform_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/closuretime-formreport" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Closure Time Report Form
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("closuretimetask_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/closuretime-taskreport" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Closure Time Report Task
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("mtbf_advanced_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/mtbfadvanced" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Advance MTBF Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("maintenance_schedule_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/schedulemaitenance" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Maintenance Schedule Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("schedule_weekly_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/scheduleweekly" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Cleaning & Disinfection Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if ($this->module_id == 512) : ?>
											<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/formviaform/cld/detailed/report'); ?>" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														CLD Report
													</span>
												</a>
											</li>
										<?php endif; ?>
										<?php if ($this->module_id == 711) : ?>
											<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/formviaform/mis/detailed/report'); ?>" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														MIS Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("esg_monitoring_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/esg-custom" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														ESG Monitoring Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("esg_complied_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/esg-complied" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														ESG Complied Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("esg_aggregate_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/esg-aggregate" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														ESG Aggregate Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("pm_schedule_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/pm-schedule" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Schedule Report
													</span>
												</a>
											</li>
										<?php endif; ?>
										<?php if (in_array("pm_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/pm-compliance" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Scheduled Compliance Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("material_process_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/process-report" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Material Process Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("material_rework_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/material-rework-report" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Material Rework Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("material_rework_total_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/material-rework-total-report" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Material Rework Total Report
													</span>
												</a>
											</li>
										<?php endif; ?>

										<?php if (in_array("energy_consumption_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/report/energy-consumption-report" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Energy Consumption Report
													</span>
												</a>
											</li>
										<?php endif; ?>
										<?php if (in_array("q_a_report", $module_form_reports)) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url(); ?>admin/formviaform/checksheet/qa/report?type=qa_report" class="m-menu__link ">
													<i class="m-menu__link-icon fa fa-file-text-o"></i>
													<span class="m-menu__link-text">
														Q&A Report
													</span>
												</a>
											</li>
										<?php endif; ?>
										<?php
										$domain_name = parse_url(base_url(), PHP_URL_HOST);
										// if ($this->company_id == 1 && $domain_name == 'dfos.azurewebsites.net') : 
										if ($this->company_id == 1 && $domain_name == HERO_URL) : 
										?>
											<!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/formviaform/supplier/audit/list'); ?>?type=parameter" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Parameter Report
											</span>
										</a>
									</li>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url('admin/hero/nc-summary/audit/report'); ?>" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												NC Summary Report
											</span>
										</a>
									</li> -->
										<?php endif; ?>
									</ul>
								</div>
							</li>
						<?php } ?>

					<?php } ?>
					<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
						<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									<?= $DIYReportsDynamicName ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="width: 530px;display: table;">
									<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
										<span class="m-menu__link">
											<span class="m-menu__item-here"></span>
											<span class="m-menu__link-text">
												<?= $DIYReportsDynamicName ?>
											</span>
										</span>
									</li>
									<?php foreach ($external_report as $ekey => $e_row) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
											<!-- #Maulik#26-March-2024 display linked external report in new tab -->
											<?php
											$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

											//@kiran@24092024#boldreportindfos
											$boldReportViewURL = $e_row->report_url;
											if ($e_row->is_display_in_new_tab == 2):
												$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
												$target = "target='_blank' rel='noopener noreferrer'";
											endif;
											//end

											?>
											<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
												<i class="m-menu__link-bullet fa fa-folder-open-o">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													<?= $e_row->report_title; ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php endif; ?>

					<!-- 13/03/2023 -->


				<?php endif; ?>


			<?php elseif ($selected_module == "material_management") : ?>
				<?php if (!in_array($user_role, array(3))) : ?>
					<?php $url_dash = "admin/dashboard/" . $module_type . "?module_id=" . $module_id; ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Dashboard
							</span>
						</a>
					</li>


					<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
						<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									<?= $DIYReportsDynamicName ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="width: 530px;display: table;">
									<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
										<span class="m-menu__link">
											<span class="m-menu__item-here"></span>
											<span class="m-menu__link-text">
												<?= $DIYReportsDynamicName ?>
											</span>
										</span>
									</li>
									<?php foreach ($external_report as $ekey => $e_row) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
											<!-- #Maulik#26-March-2024 display linked external report in new tab -->
											<?php
											$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

											//@kiran@24092024#boldreportindfos
											$boldReportViewURL = $e_row->report_url;
											if ($e_row->is_display_in_new_tab == 2):
												$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
												$target = "target='_blank' rel='noopener noreferrer'";
											endif;
											//end

											?>
											<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
												<i class="m-menu__link-bullet fa fa-folder-open-o">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													<?= $e_row->report_title; ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php endif; ?>
				<?php endif; ?>

				<?php if (!in_array($user_role, array(2, 4))) : ?>
					<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon la la-cogs"></i>
							<span class="m-menu__link-text">
								Material Inventory Update
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--bottom">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav">
								<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/store/list" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Store Inward-Outward
									</span>
								</a>
							</li> -->

								<?php
								// if($_SERVER['REMOTE_ADDR'] == '49.205.174.140'){
								$miu = array('Stock Upload', 'Production Planning', 'Production Upload', 'Recipe Dashboard');
								foreach ($material_report as  $value) {
									if (in_array($value->static_name, $miu)) { ?>
										<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url() . $value->report_url . '?rid=' . $value->id; ?>" class="m-menu__link ">
												<i class="m-menu__link-icon flaticon-multimedia-1"></i>
												<span class="m-menu__link-text">
													<?= $value->report_name; ?>
												</span>
											</a>
										</li>
								<?php	}
								}
								//} 
								?>
								<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/store/tag/list" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Stock Upload
									</span>
								</a>
							</li>

							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/sku/material/production/list" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										  Production Planning           
									</span>
								</a>
							</li>

							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/store/production/list" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Production Upload
									</span>
								</a>
							</li>

							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/material/dashboard" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										  Recipe Dashboard           
									</span>
								</a>
							</li> -->
							</ul>
						</div>
					</li>
				<?php endif; ?>

				<?php if (!in_array($user_role, array(3))) : ?>
					<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<img src="<?= site_url(); ?>assets/image_used/menu/new/reports-chart.svg?v=4" alt="Reports" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Report
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--bottom">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav">
								<?php
								$miu = array('Store Inventory', 'Material Report', 'Material Requirement', 'Email Log');
								foreach ($material_report as  $value) {
									if (in_array($value->static_name, $miu)) { ?>
										<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url() . $value->report_url . '?rid=' . $value->id; ?>" class="m-menu__link ">
												<i class="m-menu__link-icon flaticon-multimedia-1"></i>
												<span class="m-menu__link-text">
													<?= $value->report_name; ?>
												</span>
											</a>
										</li>
								<?php }
								} ?>
								<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/store/report" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Store Inventory
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/dashboard/material/report" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Material Report
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/requirement" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Material Requirement
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?= site_url(); ?>admin/material/emailReport" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Email Log
									</span>
								</a>
							</li> -->
							</ul>
						</div>
					</li>
				<?php endif; ?>

			<?php elseif ($selected_module == "man_power_management") : ?>
				<?php if (!in_array($user_role, array(3))) : ?>
					<?php $url_dash = "admin/dashboard/" . $module_type . "?module_id=" . $module_id; ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url() . $url_dash; ?>" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Dashboard
							</span>
						</a>
					</li>


					<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
						<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									<?= $DIYReportsDynamicName ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="width: 530px;display: table;">
									<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
										<span class="m-menu__link">
											<span class="m-menu__item-here"></span>
											<span class="m-menu__link-text">
												<?= $DIYReportsDynamicName ?>
											</span>
										</span>
									</li>
									<?php foreach ($external_report as $ekey => $e_row) : ?>
										<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
											<!-- #Maulik#26-March-2024 display linked external report in new tab -->
											<?php
											$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

											//@kiran@24092024#boldreportindfos
											$boldReportViewURL = $e_row->report_url;
											if ($e_row->is_display_in_new_tab == 2):
												$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
												$target = "target='_blank' rel='noopener noreferrer'";
											endif;
											//end

											?>
											<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
												<i class="m-menu__link-bullet fa fa-folder-open-o">
													<span></span>
												</i>
												<span class="m-menu__link-text">
													<?= $e_row->report_title; ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php endif; ?>
				<?php endif; ?>
				<?php if (!in_array($user_role, array(2, 3))) : ?>
					<li class="m-menu__item m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<i class="m-menu__link-icon flaticon-file-1"></i>
							<span class="m-menu__link-text">
								ManPower Admin
							</span>
						</a>
						<div class="m-menu__submenu m-menu__submenu--bottom">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav">
								<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url('admin/mpm/assets/adminmpm'); ?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-file-1"></i>
										<span class="m-menu__link-text">
											Update Weekly Roster
										</span>
									</a>
								</li>
								<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url('admin/mpm/assets/update/daily/roster'); ?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-file-1"></i>
										<span class="m-menu__link-text">
											Update Daily Attendance
										</span>
									</a>
								</li>

							</ul>
						</div>
					</li>
					<li class="m-menu__item m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<i class="m-menu__link-icon flaticon-file-1"></i>
							<span class="m-menu__link-text">
								Roster
							</span>
						</a>
						<div class="m-menu__submenu m-menu__submenu--bottom">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav">
								<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url(); ?>admin/mpm/rooster/view" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-file-1"></i>
										<span class="m-menu__link-text">
											Roster View
										</span>
									</a>
								</li>
								<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url(); ?>admin/mpm/rooster/traceability" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-file-1"></i>
										<span class="m-menu__link-text">
											Traceability
										</span>
									</a>
								</li>
								<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
									<a href="<?= site_url(); ?>admin/mpm/rooster/quick/update" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-file-1"></i>
										<span class="m-menu__link-text">
											Roster Quick Update
										</span>
									</a>
								</li>
							</ul>
						</div>
					</li>
					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/mpm/assets/shiftChangeModule" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-refresh"></i>
							<span class="m-menu__link-text">
								Shift change Request
							</span>
						</a>
					</li>
				<?php endif; ?>

			<?php elseif ($selected_module == "things_connect_performance") : ?>
				<?php

				//@Nilesh@27022026#userAdminModule
				$isModuleAdmin = $this->User->checkModuleAdmin(); #used for things_connect_performance
				//End

				$module_data_url = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $module_id, "modules_url_id,url,height,title,url_status", array("url_status" => "1"));
				$external_url = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $module_id, "modules_url_id,url,height,title,url_status", array("url_status" => "1"))[0] ?? "";
				if (!empty($external_url)) {
					$thing_connect_url = "admin/things/connect/external/dashboard/" . $external_url->modules_url_id;
				} else {
					// $thing_connect_url = "admin/dashboard/things_connect?module_id=" . $module_id;
					$thing_connect_url = "admin/audit/dashboard?module_id=" . $module_id . "&type=audit";
				}
				?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true">
					<a href="<?= site_url() . $thing_connect_url; ?>" class="m-menu__link ">
						<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<?php if (in_array($user_role, array(2, 5))) : ?>

					<?php
					$digital_url = $user_role == 8 ? site_url('admin/digital-twin-new/machines') : site_url('admin/digital-twin-new/users');
					?>

					<?php
					if(!$selected_module) //@mitesh@24122024 - As per confirmation with Nilesh - Chandrama - it will not shown if module is selected
					{
					?>
						<li class="m-menu__item dashboardMenu" aria-haspopup="true">
							<a href="<?= site_url('admin/digital-twin-new/users'); ?>" class="m-menu__link ">
								<i class="m-menu__link-icon flaticon-user-settings"></i>
								<span class="m-menu__link-text">
									<?= isset($digitalTwinDynamicName->label_name) ? $digitalTwinDynamicName->label_name : 'Digital Twin' ?>
								</span>
							</a>
						</li>
						<?php
					}
					?>
				<?php endif; ?>
				<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?= site_url(); ?>admin/things/connect/sku" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-user-settings"></i>
					<span class="m-menu__link-text">
						Create SKU
					</span>
				</a>
			</li>
			<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
				<a  href="<?= site_url(); ?>admin/things/connect/schedule" class="m-menu__link ">
					<i class="m-menu__link-icon fa fa-calendar"></i>
					<span class="m-menu__link-text">
						Create Schedules
					</span>
				</a>
			</li> -->
				<?php if (in_array($user_role, array(8))) : ?>
					<!-- <li class="m-menu__item" aria-haspopup="true" data-redirect="true">
						<a href="<?= site_url(); ?>admin/things/connect/production-planning" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-calendar"></i>
							<span class="m-menu__link-text">
								Production Planning
							</span>
						</a>
					</li> -->
					<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
						<a href="<?= site_url(); ?>admin/things/connect/production-planning" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/production-planning.svg?v=1" alt="Production Planning" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Production Planning
							</span>
						</a>
					</li>
				<?php endif; ?>

				<?php if (in_array($user_role, array(5, 7, 8)) && $is_manpower_planning == 1) : ?>
					<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
						<a href="<?= site_url(); ?>admin/things/connect/manpower-planning" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/manpower-planning.svg?v=1" alt="Manpower Planning" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Manpower Planning
							</span>
						</a>
					</li>
				<?php endif; ?>

				

				<?php // if (empty($view_type) && $view_type != 'dashboard' && !in_array($user_role, array(3, 8))) : ?>
				<?php if($isModuleAdmin) : ?>
					<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
						<a href="<?= site_url(); ?>admin/process/flow/view" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/workflows.svg?v=4" alt="Workflow" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								<?= isset($workflowDynamicName->label_name) ? $workflowDynamicName->label_name : 'Workflow' ?>
							</span>
						</a>
					</li>
				<?php endif; ?>

				<?php if (empty($view_type) && $view_type != 'dashboard'): //if (!in_array($user_role, array(3, 8)))  
				?>

					<?php if (!in_array($user_role, array(3))) : ?>
						<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
							<a href="<?= site_url(); ?>admin/audit/myaudit/list" class="m-menu__link ">
								<img src="<?= site_url(); ?>assets/image_used/menu/new/activity.svg?v=4" alt="Activity" class="m-menu__link-icon m-menu__link-icon-img">
								<span class="m-menu__link-text">
									Activity
								</span>
							</a>
						</li>
					<?php endif; ?>
					<li class="m-menu__item " aria-haspopup="true" data-redirect="true">
						<a href="<?= site_url(); ?>admin/alarm/list" class="m-menu__link ">
							<!-- @Nilesh@17072026 - IOT Alarms icon (new → new_white on hover/active) -->
							<img src="<?= site_url(); ?>assets/image_used/menu/new/iot-alarms.svg?v=5" alt="IOT Alarms" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								IOT Alarms
							</span>
						</a>
					</li>
				<?php endif; ?>


				<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
					<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg?v=4" alt="<?= $DIYReportsDynamicName ?>" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								<?= $DIYReportsDynamicName ?>
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up setting-menu">
                            <img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
                            <ul class="m-menu__subnav" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
								<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
									<span class="m-menu__link">
										<span class="m-menu__item-here"></span>
										<span class="m-menu__link-text">
											<?= $DIYReportsDynamicName ?>
										</span>
									</span>
								</li>
								<?php foreach ($external_report as $ekey => $e_row) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<!-- #Maulik#26-March-2024 display linked external report in new tab -->
										<?php
										$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

										//@kiran@24092024#boldreportindfos
										$boldReportViewURL = $e_row->report_url;
										if ($e_row->is_display_in_new_tab == 2):
											$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
											$target = "target='_blank' rel='noopener noreferrer'";
										endif;
										//end

										?>
										<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
											<i class="m-menu__link-bullet">
                                                <img src="<?= site_url(); ?>assets/image_used/menu/new/external-reports.svg" alt="External Reports">
                                                <span></span>
                                            </i>
											<span class="m-menu__link-text">
												<?= $e_row->report_title; ?>
											</span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</li>
				<?php endif; ?>

				<?php if (in_array($user_role, array(2, 3, 5, 8, 7))) { ?>
					<?php $thing_report = $this->Sitefunction->getIOTReportList($module_id, "things_connect_performance", array(13, 14));
					// echo "<pre>";print_r($thing_report);
					$hpi_report = $this->Sitefunction->getIOTReportListNew($module_id, "things_connect_performance", array(13, 14));
					if (!empty($hpi_report) && $hpi_report != false) : ?>
						<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt="Reports" class="m-menu__link-icon m-menu__link-icon-img">
								<span class="m-menu__link-text">
									HPI
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="height: auto;">
									<?php foreach ($hpi_report as $hrkey => $hrvalue) : ?>
										<li class="m-menu__item" aria-haspopup="true" data-redirect="true">
											<a href="<?= site_url(); ?><?= $hrvalue->report_url; ?>?rid=<?= $hrvalue->id; ?>" class="m-menu__link ">
												<i class="m-menu__link-icon fa fa-file-text-o"></i>
												<span class="m-menu__link-text">
													<?= $hrvalue->report_name; ?>
												</span>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php
					endif;
					if (!empty($thing_report) && $thing_report != false) :
					?>
						<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?= site_url('admin/iot/production/mis/daily/report'); ?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Reports
						</span>
					</a>
				</li> -->
						<!-- @Maulik@17062024 add condition for display report section if value is 1 -->
						<?php if ($reportDynamicName->is_display) : ?>
							<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
								<a href="#" class="m-menu__link m-menu__toggle">
									<span class="m-menu__item-here"></span>
									<img src="<?= site_url(); ?>assets/image_used/menu/new/reports-chart.svg?v=4" alt="<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>" class="m-menu__link-icon m-menu__link-icon-img">
									<span class="m-menu__link-text">
										<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>
									</span>
									<i class="m-menu__ver-arrow la la-angle-right"></i>
								</a>
								<div class="m-menu__submenu m-menu__submenu--up setting-menu">
									<img class="polygonImg" src="<?= site_url()?>assets/image_used/Polygon 16.png" />
									<ul class="m-menu__subnav" style="width: 530px;display: block; margin-left: 30px; padding:0 10px">
										<?php foreach ($thing_report as $irkey => $irvalue) : ?>
											<?php
											if ($irvalue->report_version == 1) {
												$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
												$domainName = $_SERVER['HTTP_HOST'] . '/';
												$tcp_rp = $protocol . $domainName . $irvalue->report_url . "?module_id=" . $module_id;
											} else {
												$tcp_rp = site_url() . $irvalue->report_url . '?rid=' . $irvalue->id;
											}
											?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
												<a href="<?= $tcp_rp; ?>" class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														&nbsp;&nbsp;<?= $irvalue->report_name; ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>
										<?php if ($this->company_id == 103 && $this->module_id == 1020) : ?>
											<li class="m-menu__item" aria-haspopup="true" data-redirect="true">
												<a href="<?= site_url('admin/performance/shift/wise-report') ?>" class="m-menu__link ">
													<i class="m-menu__link-bullet">
														<img src="<?= site_url(); ?>assets/image_used/menu/new/reports.svg" alt=" Reports">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														&nbsp;&nbsp;Multi Resource shift Wise Report
													</span>
												</a>
											</li>
											<!-- <li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
										<a  href="<?= site_url('admin/oee/textile/production/mis/report') ?>" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Hourly MIS Tex Report 
											</span>
										</a>
									</li> -->
										<?php endif; ?>
									</ul>
								</div>
							</li>
						<?php endif; ?>
						<!-- end -->
					<?php endif; ?>
				<?php } ?>

			<?php elseif ($selected_module == "ttat") : ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true">
					<a href="<?= site_url(); ?>admin/ttat/dashboard?module_id=<?= $module_id; ?>" class="m-menu__link ">
						<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<?php if (!in_array($user_role, array(2, 4))) : ?>
					<li class="m-menu__item ttat-alarm-menu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/ttat/web/my-alarms" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-alarm-1"></i>
							<span class="m-menu__link-text">
								Alarms
							</span>
						</a>
					</li>
				<?php endif; ?>

				<?php if (!in_array($user_role, array(3))) : ?>
					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/ttat/trucks" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-truck"></i>
							<span class="m-menu__link-text">
								Trucks
							</span>
						</a>
					</li>
					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/ttat/devices" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-technology"></i>
							<span class="m-menu__link-text">
								Devices
							</span>
						</a>
					</li>
					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/ttat/trips" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-route"></i>
							<span class="m-menu__link-text">
								Trips
							</span>
						</a>
					</li>
					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/ttat/stocks" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-coins"></i>
							<span class="m-menu__link-text">
								Stocks
							</span>
						</a>
					</li>
					<!-- @Maulik@17062024 add condition for display report section if value is 1 -->
					<?php if ($reportDynamicName->is_display) : ?>
						<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="width: 600px;display: table;">
									<style type="text/css">
										.fvfreport_subm {
											width: 50%;
											float: left !important;
										}
									</style>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url(); ?>admin/ttat/report/trips" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Trips Report
											</span>
										</a>
									</li>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url(); ?>admin/ttat/report/truck-monitoring" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Truck-Monitoring Report
											</span>
										</a>
									</li>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url(); ?>admin/ttat/report/alarm-closures" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Alarm-Closure Report
											</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
					<?php endif; ?>
					<!-- end -->
				<?php endif; ?>

			<?php elseif ($selected_module == "mom") : ?>
				<?php if (!in_array($user_role, array(8))) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/dashboard/mom" class="m-menu__link ">
							<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
							<span class="m-menu__link-text">
								Dashboard
							</span>
						</a>
					</li>

					<?php if (!in_array($user_role, array(3))) : ?>
						<li class="m-menu__item" aria-haspopup="true">
							<a href="<?= site_url(); ?>admin/mom/user-groups" class="m-menu__link ">
								<i class="m-menu__link-icon flaticon-user"></i>
								<span class="m-menu__link-text">
									Teams
								</span>
							</a>
						</li>

						<!-- <li class="m-menu__item" aria-haspopup="true" >
						<a  href="<?= site_url(); ?>admin/mom/projects" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user"></i>
							<span class="m-menu__link-text">
								Projects
							</span>
						</a>
					</li> -->

						<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
							<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
								<a href="#" class="m-menu__link m-menu__toggle">
									<span class="m-menu__item-here"></span>
									<i class="m-menu__link-icon flaticon-list-3"></i>
									<span class="m-menu__link-text">
										<?= $DIYReportsDynamicName ?>
									</span>
									<i class="m-menu__ver-arrow la la-angle-right"></i>
								</a>
								<div class="m-menu__submenu m-menu__submenu--up">
									<span class="m-menu__arrow"></span>
									<ul class="m-menu__subnav" style="width: 530px;display: table;">
										<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
											<span class="m-menu__link">
												<span class="m-menu__item-here"></span>
												<span class="m-menu__link-text">
													<?= $DIYReportsDynamicName ?>
												</span>
											</span>
										</li>
										<?php foreach ($external_report as $ekey => $e_row) : ?>
											<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
												<!-- #Maulik#26-March-2024 display linked external report in new tab -->
												<?php
												$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

												//@kiran@24092024#boldreportindfos
												$boldReportViewURL = $e_row->report_url;
												if ($e_row->is_display_in_new_tab == 2):
													$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
													$target = "target='_blank' rel='noopener noreferrer'";
												endif;
												//end

												?>
												<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
													<i class="m-menu__link-bullet fa fa-folder-open-o">
														<span></span>
													</i>
													<span class="m-menu__link-text">
														<?= $e_row->report_title; ?>
													</span>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</li>
						<?php endif; ?>
					<?php endif; ?>


				<?php endif; ?>
				<?php if (!in_array($user_role, array(1, 2))) : ?>
					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/mom/web/meetings" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user"></i>
							<span class="m-menu__link-text">
								My Meetings
							</span>
						</a>
					</li>

					<li class="m-menu__item" aria-haspopup="true">
						<a href="<?= site_url(); ?>admin/mom/web/meetings/calendar" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-calendar"></i>
							<span class="m-menu__link-text">
								Meetings
							</span>
						</a>
					</li>
				<?php endif; ?>

				<?php if (in_array($user_role, array(2, 7))) : ?>
					<!-- @Maulik@17062024 add condition for display report section if value is 1 -->
					<?php if ($reportDynamicName->is_display) : ?>
						<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="width: 600px;display: table;">
									<style type="text/css">
										.fvfreport_subm {
											width: 50%;
											float: left !important;
										}
									</style>

									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url(); ?>admin/mom/reports/meetings-weekly" class="m-menu__link">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Meetings Report
											</span>
										</a>
									</li>

								</ul>
							</div>
						</li>
					<?php endif; ?>
					<!-- end -->
				<?php endif; ?>

			<?php elseif ($selected_module == 'weld_insight') :
				$module_report_list = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_dashboard_config", "module_id", $module_id, "*", array("dashboard_status" => "1", "dashboard_type" => "report"), "dashboard_order", "ASC");
				// echo $this->db->last_query();
			?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true">
					<a href="<?= site_url('admin/weld/insight/dashobard'); ?>" class="m-menu__link ">
						<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
					<a href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Report
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="width: 530px;display: table;">
							<?php if (!empty($module_report_list)) : ?>
								<?php foreach ($module_report_list as $rrkey => $rrrow) : ?>
									<?php $url_dashb = $this->Sitefunction->getIdWiseData("tbl_weld_dashboard", "id", $rrrow->dashboard_id);
									$url_report = !empty($url_dashb) && !empty($url_dashb->dashboard_url) ? site_url() . $url_dashb->dashboard_url : 'javascript:void(0)';
									?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= $url_report; ?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												<?= $rrrow->dashboard_title; ?>
											</span>
										</a>
									</li>
								<?php endforeach; ?>
							<?php endif; ?>
						</ul>
					</div>
				</li>

			<?php elseif ($selected_module == "facility_reservations") : ?>
				<?php
				$dashurl_data = $this->Sitefunction->fetchData("modules_url", array("module_id" => $module_id, "url_status" => 1), "url")[0] ?? "";
				$dash_url = $dashurl_data->url ?? site_url() . "admin/dashboard/facilities";
				?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true">
					<a href="<?= $dash_url; ?>" class="m-menu__link" <?= $dashurl_data ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<img src="<?= site_url(); ?>assets/image_used/menu/new/dashboard.svg" alt="Dashboard" class="m-menu__link-icon m-menu__link-icon-img">
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<?php if (in_array($user_role, [2, 5])) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url() ?>admin/facilities" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-app"></i>
							<span class="m-menu__link-text">
								Facilities
							</span>
						</a>
					</li>
				<?php endif; ?>
				<?php if (in_array($user_role, [2, 3, 5])) : ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url() ?>admin/facilities/web/facilities" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-interface-5"></i>
							<span class="m-menu__link-text">
								Create Bookings
							</span>
						</a>
					</li>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url() ?>admin/facilities/web/reservations" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-clipboard"></i>
							<span class="m-menu__link-text">
								My Bookings
							</span>
						</a>
					</li>
					<?php if ($user_type == 'Approver') : ?>
						<li class="m-menu__item dashboardMenu" aria-haspopup="true">
							<a href="<?= site_url() ?>admin/facilities/web/reservations/approvals" class="m-menu__link ">
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									Approvals
								</span>
							</a>
						</li>
					<?php endif; ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true">
						<a href="<?= site_url() ?>admin/facilities/web/reservations/calendar-view" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-calendar-3"></i>
							<span class="m-menu__link-text">
								Calendar
							</span>
						</a>
					</li>
				<?php endif; ?>
				<?php if (in_array($user_role, [2, 7])) : ?>
					<!-- @Maulik@17062024 add condition for display report section if value is 1 -->
					<?php if ($reportDynamicName->is_display) : ?>
						<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
							<a href="#" class="m-menu__link m-menu__toggle">
								<span class="m-menu__item-here"></span>
								<i class="m-menu__link-icon flaticon-list-3"></i>
								<span class="m-menu__link-text">
									<?= isset($reportDynamicName->label_name) ? $reportDynamicName->label_name : 'Reports' ?>
								</span>
								<i class="m-menu__ver-arrow la la-angle-right"></i>
							</a>
							<div class="m-menu__submenu m-menu__submenu--up">
								<span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav" style="width: 600px;display: table;">
									<style type="text/css">
										.fvfreport_subm {
											width: 50%;
											float: left !important;
										}
									</style>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url(); ?>admin/facilities/reports/reservations" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Reservation Report
											</span>
										</a>
									</li>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true" data-redirect="true">
										<a href="<?= site_url(); ?>admin/facilities/reports/form-report/forms" class="m-menu__link ">
											<i class="m-menu__link-icon fa fa-file-text-o"></i>
											<span class="m-menu__link-text">
												Form Report
											</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
					<?php endif; ?>
					<!-- end -->
				<?php endif; ?>


				<?php if (!empty($external_report) && (count($external_report) > 0) && ($query_string_status == false)) : ?>
					<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover">
						<a href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-list-3"></i>
							<span class="m-menu__link-text">
								<?= $DIYReportsDynamicName ?>
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav" style="width: 530px;display: table;">
								<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true">
									<span class="m-menu__link">
										<span class="m-menu__item-here"></span>
										<span class="m-menu__link-text">
											<?= $DIYReportsDynamicName ?>
										</span>
									</span>
								</li>
								<?php foreach ($external_report as $ekey => $e_row) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true">
										<!-- #Maulik#26-March-2024 display linked external report in new tab -->
										<?php
										$target = ($e_row->is_display_in_new_tab == 1) ? 'target="_blank" rel="noopener noreferrer"' : '';

										//@kiran@24092024#boldreportindfos
										$boldReportViewURL = $e_row->report_url;
										if ($e_row->is_display_in_new_tab == 2):
											$boldReportViewURL = site_url() . "admin/bold-report/view?reporturl=" . urlencode($e_row->report_url); //code commented @kiran@05082024
											$target = "target='_blank' rel='noopener noreferrer'";
										endif;
										//end

										?>
										<a href="<?= $boldReportViewURL; ?>" <?= $target ?> class="m-menu__link ">
											<i class="m-menu__link-bullet fa fa-folder-open-o">
												<span></span>
											</i>
											<span class="m-menu__link-text">
												<?= $e_row->report_title; ?>
											</span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</li>
				<?php endif; ?>
			<?php endif; ?>

			<!--<li class="m-menu__item dashboardMenu" aria-haspopup="true">
			<a href="<?= site_url(); ?>admin/user/user-person" class="m-menu__link ">
				<i class="m-menu__link-icon flaticon-user-settings"></i>
				<img src="<?= site_url(); ?>assets/image_used/user_person_svg.svg" alt="no img" />
				<span class="m-menu__link-text">
					User Person
				</span>
			</a>
		</li>-->
		<!-- @Nilesh@06102025#- show data model if enable -->
		<?php if(isset($data_model_label_data) && $data_model_label_data->is_column_display == 1) : ?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true"  >
				<a href="<?= site_url('admin/data/model/view'); ?>" class="m-menu__link " title="<?=$data_model_label_data->label_name;?>" >
					<!-- @Nilesh@17072026 - Data Model icon (new → new_white on hover/active) -->
					<img src="<?= site_url(); ?>assets/image_used/menu/new/data-model.svg?v=2" class="m-menu__link-icon m-menu__link-icon-img" alt="Data Model">
					<span class="m-menu__link-text">
						<?=$data_model_label_data->label_name;?>
					</span>
				</a>
			</li>
		<?php endif; ?>
		<!-- end -->
		</ul>
	</div>
	<!-- END: Aside Menu -->
	</div>
	<div class="m-grid__item m-grid__item--fluid m-wrapper">
	<?php
}
	?>