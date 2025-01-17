<?php
$user_id = $userId;
$user_role = $userole;
$module_id = $moduleId;
$selected_module = "form_via_form";
$selected_module = $selected_module ? strtolower($selected_module) : "";
$module_type = $selected_module;
$module_weld_dashboard = 0;
$company_id = $companyId;
$super_dashboard_status = 0;
$view_type = $this->input->get("view_type");
$report_list = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_list","module_id",$module_id);
$external_report = $this->Sitefunction->getIdWiseDataAllData("tbl_external_reports","company_id",$this->company_id);
$iot_report = $this->Sitefunction->getIOTReportList($module_id);
$is_aggregator = 0;
?>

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
		
		<?php if(!$selected_module) : ?>
			<?php if(in_array($user_role, array(2))):?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/dashboard" class="m-menu__link ">
					<i class="m-menu__link-icon la la-home"></i>
					<span class="m-menu__link-text">
						dFOS
					</span>
				</a>
			</li>
			<?php endif;?>
			<?php if(in_array($user_role, array(5))):?>
				<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/digital/twin" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Digital Twin
						</span>
					</a>
				</li> -->
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/infra/view" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Setup Infra
						</span>
					</a>
				</li>
				<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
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
							<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true" >
								<span class="m-menu__link">
									<span class="m-menu__item-here"></span>
									<span class="m-menu__link-text">
										Setting
									</span>
								</span>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/module/new/list" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Module Edit
									</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
			<?php endif;?>
			<?php if(in_array($user_role, array(2,5))):?>
				<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/digital/twin" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Digital Twin
						</span>
					</a>
				</li> -->
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/digital-twin-new/users" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Digital Twin
						</span>
					</a>
				</li>
				<?php if(in_array($user_role, array(2))):?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/infra/view" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Setup Infra
						</span>
					</a>
				</li>
				<?php endif;?>
				<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-settings-1"></i>
						<span class="m-menu__link-text">
							Settings
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="width: 530px;display: table;">
							<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true" >
								<span class="m-menu__link">
									<span class="m-menu__item-here"></span>
									<span class="m-menu__link-text">
										Setting
									</span>
								</span>
							</li>
							<!-- <li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/emailtemplate/list/1" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Email Templates
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/module/prefix/list" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Module Prefix Settings
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/dynamiclabeling" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Dynamic Labeling
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url('admin/dashboard/faq');?>" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										FAQs
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/menu/label" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Menu Labeling
									</span>
								</a>
							</li> -->
							<?php if(in_array($user_role, array(2))):?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/module/new/list" class="m-menu__link ">
									<!-- <i class="m-menu__link-bullet m-menu__link-bullet--dot"> -->
									<i class="m-menu__link-bullet fa fa-folder-open-o">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Module Edit
									</span>
								</a>
							</li>
							<?php endif;?>
							<?php if(in_array($user_role, array(2,5))):?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/reason/master" class="m-menu__link ">
									<i class="m-menu__link-bullet fa fa-folder-open-o">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Master
									</span>
								</a>
							</li>
							<?php endif;?>
	                        <?php if(in_array($user_role, array(2))):?>
	                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/iot_data_upload_list" class="m-menu__link ">
									<i class="m-menu__link-bullet fa fa-folder-open-o">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										IOT Sample Data 
									</span>
								</a>
							</li>

							<li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/global/question/tag/list" class="m-menu__link ">
									<i class="m-menu__link-bullet fa fa-folder-open-o">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Question tags
									</span>
								</a>
							</li>

							<li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/dynamiclabel/new" class="m-menu__link ">
									<i class="m-menu__link-bullet fa fa-folder-open-o">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Dynamic Labels
									</span>
								</a>
							</li>

							<li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/service/tickets" class="m-menu__link ">
									<i class="m-menu__link-bullet fa fa-folder-open-o
									"><span></span></i>
									<span class="m-menu__link-text">Support</span>
								</a>
							</li>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
								<a  href="<?=site_url('admin/external/report/add');?>" class="m-menu__link ">
									<i class="m-menu__link-bullet fa fa-folder-open-o
									"><span></span></i>
									<span class="m-menu__link-text">Link External Reports</span>
								</a>
							</li>
							<?php endif;?>
						</ul>
					</div>
				</li>
				
				
			<?php endif;?>
			<?php if(!empty($super_dashboard_status) && $super_dashboard_status == "1") : ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/iot/shift/dashboard');?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Super Dashboard
						</span>
					</a>
				</li>
			<?php endif;?>
			<?php if(!empty($this->company_id) && $this->company_id == 103) : ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/iot/shift/production/report');?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Super Dashboard
						</span>
					</a>
				</li>
			<?php endif;?>
			<?php if(in_array($user_role, array(3))):?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="" class="m-menu__link ">
						<i class="m-menu__link-icon la la-home"></i>
						<span class="m-menu__link-text">
							Home
						</span>
					</a>
				</li>
			<?php endif; ?>
			
			<?php if(in_array($user_role, array(1))):?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/company/list" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Manage Companies
						</span>
					</a>
				</li>
				<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/company/job/list" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							JOBs
						</span>
					</a>
				</li> -->
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/company/cron/job/list" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-alarm-1"></i>
						<span class="m-menu__link-text">
							Cron JOBs
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/company/cron/job/log" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-list-2"></i>
						<span class="m-menu__link-text">
							JOBs Log
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/company/email/log');?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-folder-2"></i>
						<span class="m-menu__link-text">
							Email Log
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/company/user/list');?>" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-group"></i>
						<span class="m-menu__link-text">
							Users
						</span>
					</a>
				</li>
			<?php endif; ?>

			<?php if(in_array($user_role, array(7))):?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/digital-twin-new/users" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-user-settings"></i>
					<span class="m-menu__link-text">
						Digital Twin
					</span>
				</a>
			</li>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/settings/audit/list" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-user-settings"></i>
					<span class="m-menu__link-text">
						Settings
					</span>
				</a>
			</li>
			<?php endif; ?>
			<?php if(!empty($external_report) && count($external_report) > 0) : ?>
				<li class="m-menu__item  m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							External Reports
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="width: 530px;display: table;">
							<li class="m-menu__item  m-menu__item--parent" aria-haspopup="true" >
								<span class="m-menu__link">
									<span class="m-menu__item-here"></span>
									<span class="m-menu__link-text">
										External Reports
									</span>
								</span>
							</li>
							<?php foreach ($external_report as $ekey => $e_row) : ?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true" >
									<a  href="<?=site_url('admin/external/report/view/');?><?=$e_row->report_id;?>" class="m-menu__link ">
										<i class="m-menu__link-bullet fa fa-folder-open-o">
											<span></span>
										</i>
										<span class="m-menu__link-text">
											<?=$e_row->report_title;?>
										</span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</li>
			<?php endif;?>

		<?php endif;?>

		<?php if($selected_module == "audit"): ?>
			<?php if(!in_array($user_role, array(8))): ?>
				<?php $url_dash = "admin/dashboard/".$module_type."?module_id=".$module_id; ?>
				<?php if($module_type == 'audit') { 
					$module_data = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"module_dashboard_status,spc_dashboard_status",array(),"","","","row");
					if(!empty($module_data) && $module_data->spc_dashboard_status == '1'){ ?>
					<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
						<a  href="#" class="m-menu__link m-menu__toggle">
							<span class="m-menu__item-here"></span>
							<i class="m-menu__link-icon flaticon-line-graph"></i>
							<span class="m-menu__link-text">
								Dashboard
							</span>
							<i class="m-menu__ver-arrow la la-angle-right"></i>
						</a>
						<div class="m-menu__submenu m-menu__submenu--up">
							<span class="m-menu__arrow"></span>
							<ul class="m-menu__subnav">
								<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url().$url_dash;?>" class="m-menu__link ">
										<i class="m-menu__link-icon fa fa-file-text-o" ></i>
										<span class="m-menu__link-text">
											IOT Dashboard
										</span>
									</a>
								</li>
								<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url().$url_dash;?>&dashboard_type=spc" class="m-menu__link">
										<i class="m-menu__link-icon fa fa-file-text-o"></i>
										<span class="m-menu__link-text">
											SPC Dashboard
										</span>
									</a>
								</li>
							</ul>
						</div>
					</li>
					<?php }else{ ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
						<a  href="<?=site_url().$url_dash;?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-line-graph"></i>
							<span class="m-menu__link-text">
								Dashboard
							</span>
						</a>
					</li>
					<?php } ?>
				<?php }else{ ?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
						<a  href="<?=site_url().$url_dash;?>" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-line-graph"></i>
							<span class="m-menu__link-text">
								Dashboard
							</span>
						</a>
					</li>
				<?php } ?>
				
				<?php if(in_array($user_role, array(5))):?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
						<a  href="<?=site_url();?>admin/digital/twin/modulwise" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Digital Twin
							</span>
						</a>
					</li>
				<?php endif;?>
				<?php if(empty($view_type) && $view_type != 'dashboard' && !in_array($user_role, array(3))) : ?>
				<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?=site_url();?>admin/process/flow/view" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							Workflow
						</span>
					</a>
				</li>
				<?php if(!in_array($user_role, array(3))): ?>
					<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
						<a  href="<?=site_url();?>admin/audit/myaudit/list" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-file-text-o"></i>
							<span class="m-menu__link-text">
								Activity
							</span>
						</a>
					</li>

					<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
						<a  href="<?=site_url();?>admin/alarm/list" class="m-menu__link ">
							<i class="m-menu__link-icon fa fa-file-text-o"></i>
							<span class="m-menu__link-text">
								IOT Alarms
							</span>
						</a>
					</li>
				<?php endif;?>
				<?php endif; ?>

			<?php endif; ?>

			<?php if(!in_array($user_role, array(2,4))): ?>

				<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?=site_url();?>admin/audit/schedule/v2/list" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-calendar"></i>
						<span class="m-menu__link-text">
							Schedules
						</span>
					</a>
				</li> -->

				<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?=site_url();?>admin/audit/myaudit/list" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							Activity
						</span>
					</a>
				</li> -->

				<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?=site_url();?>admin/alarm/list" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							IOT Alarms
						</span>
					</a>
				</li> -->
				

				<li class="m-menu__item " aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/audit/tasktome/list" class="m-menu__link ">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list"></i>
						<span class="m-menu__link-text">
							Task To Me
						</span>
					</a>
				</li>

				<li class="m-menu__item" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/audit/approver/list" class="m-menu__link">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-user-ok"></i>
						<span class="m-menu__link-text">
							Approvals
						</span>
					</a>
				</li>
			<?php endif; ?>

			<!--2,3-->
			<?php if(!in_array($user_role, array(3))): ?>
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
						<ul class="m-menu__subnav" style="width: 530px;display: table;">
							<!--<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/audit/list" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Audit Database
									</span>
								</a>
							</li>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/audit/ncreport" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										NC Report
									</span>
								</a>
							</li>
	                        <li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/audit/report" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Audit Report
									</span>
								</a>
							</li>-->
							<!-- <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/iot/audit/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										IOT Report
									</span>
								</a>
							</li> -->	
							<?php if(!empty($iot_report) && $iot_report != false && $user_role != 2) { ?>	
							<?php foreach ($iot_report as $ikey => $ival)  : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?><?=$ival->report_url;?>" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										<?=$ival->report_name;?>
									</span>
								</a>
							</li>	
							<?php endforeach; ?>
							<?php }else{ 
								$static_report = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_list","report_status","1","*",array("module_type"=>"audit","deleted_at"=>"0000-00-00 00:00:00"));
								?>
								<?php foreach ($static_report as $skey => $sval)  : ?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url();?><?=$sval->report_url;?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-multimedia-1"></i>
										<span class="m-menu__link-text">
											<?=$sval->report_name;?>
										</span>
									</a>
								</li>	
								<?php endforeach; ?>
								<!-- <li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<span class="m-menu__link-text" style="margin-left:16px;color: red !important;" >No Report Mapped for this Module.</span>
								</li> -->
							<?php } ?>
							<?php if(!empty($report_list) && $report_list != false) { ?>	
								<?php foreach ($report_list as $r_key => $r_row) : ?>
									<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
										<a  href="<?=site_url('admin/iot/audit/custom/report');?>/<?=$r_row->id?>" class="m-menu__link ">
											<i class="m-menu__link-icon flaticon-multimedia-1"></i>
											<span class="m-menu__link-text">
												<?=(ucfirst($r_row->report_name));?>
											</span>
										</a>
									</li>	
								<?php endforeach; ?>
							<?php } ?>
							<?php if($this->company_id == 103){ ?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url('admin/iot/hourly/running/report');?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-multimedia-1"></i>
										<span class="m-menu__link-text">
											Hourly Running Time
										</span>
									</a>
								</li>	
							<?php } ?>
							<?php if($this->company_id == 97){ ?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url('admin/iot/hourly/cycle/report');?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-multimedia-1"></i>
										<span class="m-menu__link-text">
											Hourly Press Cycle
										</span>
									</a>
								</li>	
							<?php } ?>
							<?php if($this->company_id == 103 && $this->module_id == 649) : ?>
							<li class="m-menu__item fvfreport_subm " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/production/report');?>?shift=10" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Production Report Shift-A
									</span>
								</a>
							</li>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/production/report');?>?shift=11" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Production Report Shift-B
									</span>
								</a>
							</li>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/production/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Total Production Report
									</span>
								</a>
							</li>
							<?php endif;?>
							<?php if($this->module_id == 508){ ?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url('admin/iot/batch/audit/report');?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-multimedia-1"></i>
										<span class="m-menu__link-text">
											Btach Report
										</span>
									</a>
								</li>	
							<?php } ?>
							<?php if($this->module_id == 735){ ?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url('admin/iot/consumption/audit/report');?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-multimedia-1"></i>
										<span class="m-menu__link-text">
											Consumption Report
										</span>
									</a>
								</li>	
							<?php } ?>
							<?php $performance_report = $this->Sitefunction->getIdWiseData("tbl_performance_setting","module_id",$this->module_id); 
							if(!empty($performance_report) && $performance_report != false) : ?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url('admin/audit/iot/performance/report');?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-multimedia-1"></i>
										<span class="m-menu__link-text">
											<?=$performance_report->report_title;?>
										</span>
									</a>
								</li>	
							<?php endif; ?>

						</ul>
					</div>
				</li>
			<?php endif; ?>
			<?php if($this->module_id == 421) : ?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/water/balancing/dashboard" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-line-graph"></i>
					<span class="m-menu__link-text">
						Water Balancing Dashboard
					</span>
				</a>
			</li>
			<?php endif; ?>
			<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url('admin/rejection/add');?>" class="m-menu__link ">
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
			<?php if(!empty($module_weld_dashboard) && $module_weld_dashboard == '1') : ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/weld/insight/dashobard');?>?clear=2" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Weld Insight
						</span>
					</a>
				</li>
			<?php endif; ?>
		<?php endif; ?>

		<?php if($selected_module == "opd"): ?>
			<?php if(!in_array($user_role, array(3))): ?>
				<?php $url_dash = "admin/dashboard/".$module_type."?module_id=".$module_id; ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url().$url_dash;?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/opd/setting');?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Admin Control
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/opd/patients/list');?>" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-medkit"></i>
						<!-- <i class="fas fa-hospital-user"></i> -->
						<span class="m-menu__link-text">
							Patients
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/opd/employee/list');?>" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-users"></i>
						<span class="m-menu__link-text">
							Employees
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/opd/bmw/form');?>" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							BMW Form
						</span>
					</a>
				</li>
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
						<ul class="m-menu__subnav">
							<!-- <style  type="text/css">.fvfreport_subm{width: 50%;float: left !important;}</style> -->
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/opd/department/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Department Wise Reports
									</span>
								</a>
							</li>
							<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/opd/medicine/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Visits Report
									</span>
								</a>
							</li>
							<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/opd/user/visits/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										User wise Visits
									</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
			<?php endif; ?>
		<?php endif; ?>
		<?php if($selected_module == "form_via_form"): ?>
			<?php if(!in_array($user_role, array(8))): //replace 3 to 8 25-04-2022 ?>
				<?php
					$url_dash = "admin/dashboard/".$module_type."?module_id=".$module_id;
					if($is_aggregator){
						$url_dash = "admin/module/dashboard/aggregator?module_id=".$module_id;
					}
				?>
				
				<?php if(in_array($user_role, array(5)) && !$is_aggregator):?>
					
				<?php endif;?>
				<?php if(!in_array($user_role, array(3)) && !$is_aggregator): //add 3 25-04-2022 ?>
				
				<?php endif;?>
			<?php endif; ?>

			<?php if(!in_array($user_role, array(2,4,3)) && !$is_aggregator): ?>
				<!-- WEB AUDIT FORM VIA FORM -->
				
				<!-- END -->
			<?php endif; ?>

			<?php if(in_array($user_role, array(3)) && !$is_aggregator): ?>
				<?php $module_data = $this->Sitefunction->getIdWiseData("modules","module_id",$this->module_id); 
				if(!empty($module_data) && $module_data->dashboard_style == 3){ 
					$url  = site_url()."api/v2/formviaform/mainform/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        			$form_list = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
				?>
			
				<?php }else { ?>
				<li class="m-menu__item m-menu__item--bottom-1 fvfmyform-menu" aria-haspopup="true">
			        <a  href="<?=site_url();?>admin/web/formviaform/main/formlist" class="m-menu__link">
				      <span class="m-menu__item-here"></span>
				      <i class="m-menu__link-icon flaticon-list-1"></i>
				      <span class="m-menu__link-text">
					    My Forms
				      </span>
			        </a>
		        </li>
		    	<?php } ?>
		        <li class="m-menu__item m-menu__item--bottom-1 fvfschedule-menu" aria-haspopup="true">
			        <a  href="<?=site_url();?>admin/web/formviaform/schedule" class="m-menu__link">
				      <span class="m-menu__item-here"></span>
				      <i class="m-menu__link-icon flaticon-calendar-3"></i>
				      <span class="m-menu__link-text">
					    Schedules
				      </span>
			        </a>
		        </li>
		        <li class="m-menu__item m-menu__item--bottom-1 fvfactivity-menu" aria-haspopup="true">
			        <a  href="<?=site_url();?>admin/web/formviaform/main/auditedforms" class="m-menu__link">
				      <span class="m-menu__item-here"></span>
				      <i class="m-menu__link-icon flaticon-list"></i>
				      <span class="m-menu__link-text">
					    Activity
				      </span>
			        </a>
		        </li>
		        <li class="m-menu__item m-menu__item--bottom-1 fvftodo-menu" aria-haspopup="true">
			        <a  href="<?=site_url();?>admin/web/formviaform/main/todolist" class="m-menu__link">
				      <span class="m-menu__item-here"></span>
				      <i class="m-menu__link-icon flaticon-list-3"></i>
				      <span class="m-menu__link-text">
					    To Do
				      </span>
			        </a>
		        </li>
		        <li class="m-menu__item m-menu__item--bottom-1 fvftasktome-menu" aria-haspopup="true">
			        <a  href="<?=site_url();?>admin/web/formviaform/main/task/list" class="m-menu__link">
				      <span class="m-menu__item-here"></span>
				      <i class="m-menu__link-icon flaticon-list-1"></i>
				      <span class="m-menu__link-text">
					    Task To Me
				      </span>
			        </a>
		        </li>
		        <li class="m-menu__item m-menu__item--bottom-1 fvfapproval-menu" aria-haspopup="true">
			        <a  href="<?=site_url();?>admin/web/formviaform/main/auditedforms/approval/list" class="m-menu__link">
				      <span class="m-menu__item-here"></span>
				      <i class="m-menu__link-icon flaticon-user-ok"></i>
				      <span class="m-menu__link-text">
					    Approvals
				      </span>
			        </a>
		        </li>
			<?php endif; ?>

			<?php if(!in_array($user_role, array(4))): ?>

				<?php
					$module_data = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
					$module_form_reports = $module_data && $module_data->module_form_reports ? explode(',',$module_data->module_form_reports) : array();
					$mainFormList = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_forms","module_id",$module_id);
					if(!empty($mainFormList) && count($mainFormList) == 1){
					  	$fvf_main_form_id = $mainFormList[0]->fvf_main_form_id;
					  	$url_link = site_url('admin/dashboard/form_via_form/form/audit/').'/'.$fvf_main_form_id;
					  	$mtbf_link = site_url('admin/formviaform/report/detailed/mtbfreport').'/'.$fvf_main_form_id;
					}else if(!empty($mainFormList) && count($mainFormList) > 1){
					  	$url_link = site_url('admin/dashboard/form_via_form/form/list');
					  	$mtbf_link = site_url('admin/dashboard/form_via_form/form/list').'?type=mtbf';
					}else{
						$url_link = "";
						$mtbf_link = "";
					}
				?>
				
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="width: 600px;">
							<style type="text/css">.fvfreport_subm{width: 50%;float: left !important;}</style>
							
							<?php if(in_array("audit_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Audit Report
									</span>
								</a>
							</li>
							<?php endif;?>
							<?php if(in_array("supplier_audit_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/supplier/audit/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Supplier Audit Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("form_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/detailed/forms" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Form Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(!empty($url_link) && $url_link != ""): ?>

							<?php if(in_array("task_open_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=$url_link;?>?type=open_nc" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Task Open Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("task_closed_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=$url_link;?>?type=close_nc" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Task Closed Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("mtbf_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=$mtbf_link;?>" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										MTBF Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php endif;?>

							
							<?php if(in_array("machine_audit_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/machineaudit/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Machine Audit Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("checksheet_audit_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/checksheet-audit/forms?type=checksheetaudit" class="m-menu__link">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Checksheet Audit Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("nc_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/ncreport/list" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										NC Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("nc_open_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/report/ncreport/list')?>?type=nc_open" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										NC Open Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("nc_closed_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/report/ncreport/list')?>?type=nc_close" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										NC Closed Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("scheduling_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/schedulingreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Scheduling Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("mttr_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/mttr" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										MTTR Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("section_performance_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/sectionperformance" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Section Performance Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("summary_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/summaryreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Summary Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("scoring_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/scoringreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Scoring Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("schedulingStatus_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/schedulingstatusreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Scheduling Status Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("closuretimeform_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/closuretime-formreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Closure Time Report Form
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("closuretimetask_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/closuretime-taskreport" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Closure Time Report Task
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("mtbf_advanced_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/mtbfadvanced" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Advance MTBF Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("maintenance_schedule_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/schedulemaitenance" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Maintenance Schedule Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("schedule_weekly_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/scheduleweekly" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Cleaning & Disinfection Report
									</span>
								</a>
							</li>
							<?php endif;?>
							
							<?php if($this->module_id == 512) : ?>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/cld/detailed/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										CLD Report
									</span>
								</a>
							</li>
							<?php endif;?>
							<?php if($this->module_id == 711) : ?>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/mis/detailed/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										MIS Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("esg_monitoring_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/esg-custom" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										ESG Monitoring Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("esg_complied_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/esg-complied" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										ESG Complied Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("esg_aggregate_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/esg-aggregate" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										ESG Aggregate Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("pm_schedule_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/pm-schedule" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										PM Schedule Report
									</span>
								</a>
							</li>
							<?php endif;?>
							<?php if(in_array("pm_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/pm-compliance" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										PM Compliance Scheduled Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("material_process_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/process-report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Material Process Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("material_rework_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/material-rework-report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Material Rework Report
									</span>
								</a>
							</li>
							<?php endif;?>

							<?php if(in_array("energy_consumption_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/report/energy-consumption-report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Energy Consumption Report
									</span>
								</a>
							</li>
							<?php endif;?>
							<?php if(in_array("q_a_report", $module_form_reports) || !$module_form_reports) : ?>
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/formviaform/checksheet/qa/report?type=qa_report" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Q&A Report
									</span>
								</a>
							</li>
							<?php endif;?>

						</ul>
					</div>
				</li>
			<?php endif;?>
			<?php if($this->company_id == 103) : ?>
			<!-- <li class="m-menu__item m-menu__item--bottom-1 fvfactivity-menu" aria-haspopup="true">
		        <a  href="<?=site_url('admin/formviaform/production/report');?>" class="m-menu__link">
			      <span class="m-menu__item-here"></span>
			      <i class="m-menu__link-icon flaticon-suitcase"></i>
			      <span class="m-menu__link-text">
				    Production Report
			      </span>
		        </a>
	        </li> -->
			<?php endif;?>
		<?php endif;?>

		<?php if($selected_module == "material_management") : ?>
			<?php if(!in_array($user_role, array(3))): ?>
				<?php $url_dash = "admin/dashboard/".$module_type."?module_id=".$module_id; ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url().$url_dash;?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<?php if(in_array($user_role, array(5))):?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
						<a  href="<?=site_url();?>admin/digital/twin/modulwise" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Digital Twin
							</span>
						</a>
					</li>
				<?php endif;?>
			<?php endif; ?>

			<?php if(!in_array($user_role, array(2,4))): ?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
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
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/material/store/list" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Store Inventory
									</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
			<?php endif;?>

			<?php if(!in_array($user_role, array(3))): ?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Report
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--bottom">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav">
	                        <li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/material/store/report" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Store Inventory
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/dashboard/material/report" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-multimedia-1"></i>
									<span class="m-menu__link-text">
										Material Report
									</span>
								</a>
							</li>		
						</ul>
					</div>
				</li>
			<?php endif;?>
		<?php endif;?>

		<?php if($selected_module == "man_power_management") : ?>
			<?php if(!in_array($user_role, array(3))): ?>
				<?php $url_dash = "admin/dashboard/".$module_type."?module_id=".$module_id; ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url().$url_dash;?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<?php if(in_array($user_role, array(5))):?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
						<a  href="<?=site_url();?>admin/digital/twin/modulwise" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Digital Twin
							</span>
						</a>
					</li>
				<?php endif;?>
			<?php endif;?>
			<?php if(!in_array($user_role, array(2,3))): ?>
				<li class="m-menu__item m-menu__item--submenu" aria-haspopup="true" data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<i class="m-menu__link-icon flaticon-file-1"></i>
						<span class="m-menu__link-text">
							ManPower Admin
						</span>
					</a>
					<div class="m-menu__submenu m-menu__submenu--bottom">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav">
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/mpm/assets/adminmpm');?>" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-file-1"></i>
									<span class="m-menu__link-text">
										Update Weekly Roster
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/mpm/assets/update/daily/roster');?>" class="m-menu__link ">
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
					<a  href="#" class="m-menu__link m-menu__toggle">
						<i class="m-menu__link-icon flaticon-file-1"></i>
						<span class="m-menu__link-text">
							Roster
						</span>
					</a>
					<div class="m-menu__submenu m-menu__submenu--bottom">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav">
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/mpm/rooster/view" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-file-1"></i>
									<span class="m-menu__link-text">
										Roster View
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/mpm/rooster/traceability" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-file-1"></i>
									<span class="m-menu__link-text">
										Traceability
									</span>
								</a>
							</li>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/mpm/rooster/quick/update" class="m-menu__link ">
									<i class="m-menu__link-icon flaticon-file-1"></i>
									<span class="m-menu__link-text">
										Roster Quick Update
									</span>
								</a>
							</li>
						</ul>
					</div>
				</li>
				<li class="m-menu__item" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/mpm/assets/shiftChangeModule" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-refresh"></i>
						<span class="m-menu__link-text">
							Shift change Request
						</span>
					</a>
				</li>
			<?php endif;?>
		<?php endif;?>

		<?php if($selected_module == "things_connect_performance") :?>
			<?php $url_dash = "admin/dashboard/things_connect?module_id=".$module_id; ?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url().$url_dash;?>" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-line-graph"></i>
					<span class="m-menu__link-text">
						Dashboard
					</span>
				</a>
			</li>
			<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/things/connect/sku" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-user-settings"></i>
					<span class="m-menu__link-text">
						Create SKU
					</span>
				</a>
			</li>
			<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
				<a  href="<?=site_url();?>admin/things/connect/schedule" class="m-menu__link ">
					<i class="m-menu__link-icon fa fa-calendar"></i>
					<span class="m-menu__link-text">
						Create Schedules
					</span>
				</a>
			</li> -->
			<?php if(in_array($user_role, array(2,5))):?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/digital-twin-new/users" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Digital Twin
						</span>
					</a>
				</li>
			<?php endif;?>
			<?php if(in_array($user_role, array(2,3,5))) { ?>
				<?php $thing_report = $this->Sitefunction->getIOTReportList($module_id,"things_connect_performance",array(13,14));
				$hpi_report = $this->Sitefunction->getIOTReportListNew($module_id,"things_connect_performance",array(13,14));
				if(!empty($hpi_report) && $hpi_report != false) : ?>
					<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-folder-2"></i>
						<span class="m-menu__link-text">
							HPI
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="height: auto;" >
							<?php foreach ($hpi_report as $hrkey => $hrvalue) : ?>
								<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url();?><?=$hrvalue->report_url;?>?rid=<?=$hrvalue->id;?>" class="m-menu__link ">
										<i class="m-menu__link-icon fa fa-file-text-o"></i>
										<span class="m-menu__link-text">
											<?=$hrvalue->report_name;?>
										</span>
									</a>
								</li>	
							<?php endforeach; ?>
						</ul>
					</div>
				</li>
				<?php  
				endif;
				if(!empty($thing_report) && $thing_report != false) : 
				?>
				<!-- <li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url('admin/iot/production/mis/daily/report');?>" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Reports
						</span>
					</a>
				</li> -->
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Reports
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="height: auto;" >
							<?php foreach ($thing_report as $irkey => $irvalue) : ?>
								<li class="m-menu__item" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=site_url();?><?=$irvalue->report_url;?>?rid=<?=$irvalue->id;?>" class="m-menu__link ">
										<i class="m-menu__link-icon fa fa-file-text-o"></i>
										<span class="m-menu__link-text">
											<?=$irvalue->report_name;?>
										</span>
									</a>
								</li>	
							<?php endforeach; ?>
						</ul>
					</div>
				</li>
				<?php endif;?>
			<?php } ?>
		<?php endif;?>

		<?php if($selected_module == "ttat") : ?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/ttat/dashboard?module_id=<?=$module_id;?>" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-line-graph"></i>
					<span class="m-menu__link-text">
						Dashboard
					</span>
				</a>
			</li>
			<?php if(!in_array($user_role, array(2,4))): ?>
			<li class="m-menu__item ttat-alarm-menu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/ttat/web/my-alarms" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-alarm-1"></i>
					<span class="m-menu__link-text">
						Alarms
					</span>
				</a>
			</li>
			<?php endif;?>

			<?php if(!in_array($user_role, array(3))): ?>
			<li class="m-menu__item" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/ttat/trucks" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-truck"></i>
					<span class="m-menu__link-text">
						Trucks
					</span>
				</a>
			</li>
			<li class="m-menu__item" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/ttat/devices" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-technology"></i>
					<span class="m-menu__link-text">
						Devices
					</span>
				</a>
			</li>
			<li class="m-menu__item" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/ttat/trips" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-route"></i>
					<span class="m-menu__link-text">
						Trips
					</span>
				</a>
			</li>
			<li class="m-menu__item" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/ttat/stocks" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-coins"></i>
					<span class="m-menu__link-text">
						Stocks
					</span>
				</a>
			</li>
			<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
				<a  href="#" class="m-menu__link m-menu__toggle">
					<span class="m-menu__item-here"></span>
					<i class="m-menu__link-icon flaticon-list-3"></i>
					<span class="m-menu__link-text">
						Reports
					</span>
					<i class="m-menu__ver-arrow la la-angle-right"></i>
				</a>
				<div class="m-menu__submenu m-menu__submenu--up">
					<span class="m-menu__arrow"></span>
					<ul class="m-menu__subnav" style="width: 600px;display: table;">
						<style type="text/css">.fvfreport_subm{width: 50%;float: left !important;}</style>
						<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
							<a  href="<?=site_url();?>admin/ttat/report/trips" class="m-menu__link ">
								<i class="m-menu__link-icon fa fa-file-text-o"></i>
								<span class="m-menu__link-text">
									Trips Report
								</span>
							</a>
						</li>
						<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
							<a  href="<?=site_url();?>admin/ttat/report/truck-monitoring" class="m-menu__link ">
								<i class="m-menu__link-icon fa fa-file-text-o"></i>
								<span class="m-menu__link-text">
									Truck-Monitoring Report
								</span>
							</a>
						</li>
						<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
							<a  href="<?=site_url();?>admin/ttat/report/alarm-closures" class="m-menu__link ">
								<i class="m-menu__link-icon fa fa-file-text-o"></i>
								<span class="m-menu__link-text">
									Alarm-Closure Report
								</span>
							</a>
						</li>
					</ul>
				</div>
			</li>
			<?php endif;?>
			
		<?php endif;?>

		<?php if($selected_module == "mom") : ?>

			<?php if(!in_array($user_role, array(8))): ?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/dashboard/mom" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-line-graph"></i>
						<span class="m-menu__link-text">
							Dashboard
						</span>
					</a>
				</li>
				<?php if(in_array($user_role, array(5))):?>
					<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
						<a  href="<?=site_url();?>admin/digital/twin/modulwise" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user-settings"></i>
							<span class="m-menu__link-text">
								Digital Twin
							</span>
						</a>
					</li>
				<?php endif;?>
				<?php if(!in_array($user_role, array(3))): ?>
					<li class="m-menu__item" aria-haspopup="true" >
						<a  href="<?=site_url();?>admin/mom/user-groups" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user"></i>
							<span class="m-menu__link-text">
								Teams
							</span>
						</a>
					</li>

					<!-- <li class="m-menu__item" aria-haspopup="true" >
						<a  href="<?=site_url();?>admin/mom/projects" class="m-menu__link ">
							<i class="m-menu__link-icon flaticon-user"></i>
							<span class="m-menu__link-text">
								Projects
							</span>
						</a>
					</li> -->
					
				<?php endif;?>
			<?php endif;?>
			<?php if(!in_array($user_role, array(1,2))): ?>
			<li class="m-menu__item" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/mom/web/meetings" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-user"></i>
					<span class="m-menu__link-text">
						My Meetings
					</span>
				</a>
			</li>

			<li class="m-menu__item" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/mom/web/meetings/calendar" class="m-menu__link ">
					<i class="m-menu__link-icon fa fa-calendar"></i>
					<span class="m-menu__link-text">
						Meetings
					</span>
				</a>
			</li>
			<?php endif; ?>

			<?php if(in_array($user_role, array(2,5))): ?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  data-menu-submenu-toggle="hover">
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Reports
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--up">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav" style="width: 600px;display: table;">
							<style type="text/css">.fvfreport_subm{width: 50%;float: left !important;}</style>
							
							<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url();?>admin/mom/reports/meetings-weekly" class="m-menu__link">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Meetings Report
									</span>
								</a>
							</li>

						</ul>
					</div>
				</li>
			<?php endif;?>

		<?php endif; ?>

		<?php if($selected_module == 'weld_insight') : 
			$module_report_list = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_dashboard_config","module_id",$module_id,"*",array("dashboard_status"=>"1","dashboard_type"=>"report"),"dashboard_order","ASC");
			// echo $this->db->last_query();
		?>

			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url('admin/weld/insight/dashobard');?>" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-line-graph"></i>
					<span class="m-menu__link-text">
						Dashboard
					</span>
				</a>
			</li>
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
					<ul class="m-menu__subnav" style="width: 530px;display: table;">
						<?php if(!empty($module_report_list)) : ?>
							<?php foreach ($module_report_list as $rrkey => $rrrow) : ?>
								<?php $url_dashb = $this->Sitefunction->getIdWiseData("tbl_weld_dashboard","id",$rrrow->dashboard_id); 
								$url_report = !empty($url_dashb) && !empty($url_dashb->dashboard_url) ? site_url().$url_dashb->dashboard_url : 'javascript:void(0)';
								?>
								<li class="m-menu__item fvfreport_subm" aria-haspopup="true"  data-redirect="true">
									<a  href="<?=$url_report;?>" class="m-menu__link ">
										<i class="m-menu__link-icon flaticon-multimedia-1"></i>
										<span class="m-menu__link-text">
											<?=$rrrow->dashboard_title;?>
										</span>
									</a>
								</li>
							<?php endforeach; ?>
						<?php endif; ?>
					</ul>
				</div>
			</li>
		<?php endif;?>

		<?php if($selected_module == "facility_reservations"): ?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url()?>admin/dashboard/facilities" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-line-graph"></i>
					<span class="m-menu__link-text">
						Dashboard
					</span>
				</a>
			</li>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url()?>admin/facilities" class="m-menu__link ">
					<i class="m-menu__link-icon flaticon-app"></i>
					<span class="m-menu__link-text">
						Facilities
					</span>
				</a>
			</li>
			<?php if(in_array($user_role,[2,3,5])):?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url()?>admin/facilities/web/facilities" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-interface-5"></i>
						<span class="m-menu__link-text">
							Reservation Request
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url()?>admin/facilities/web/reservations" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-clipboard"></i>
						<span class="m-menu__link-text">
							Reservations
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url()?>admin/facilities/web/reservations/approvals" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-list-3"></i>
						<span class="m-menu__link-text">
							Approvals
						</span>
					</a>
				</li>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url()?>admin/facilities/web/reservations/calendar-view" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-calendar-3"></i>
						<span class="m-menu__link-text">
							Calendar
						</span>
					</a>
				</li>
			<?php endif;?>
		<?php endif; ?>
		
	</ul>
</div>
<!-- END: Aside Menu -->
</div>
<div class="m-grid__item m-grid__item--fluid m-wrapper">
