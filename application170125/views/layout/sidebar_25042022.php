<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$selected_module = $this->session->userdata("is_user_logged_in")['selected_module'];
$selected_module = $selected_module ? strtolower($selected_module) : "";
$module_type = $selected_module;
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$company_id = $this->session->userdata('company_data')['company_id'];
$super_dashboard_status = $this->session->userdata('company_data')['super_dashboard_status'];
$view_type = $this->input->get("view_type");
$report_list = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_list","module_id",$module_id);
$iot_report = $this->Sitefunction->getIOTReportList($module_id);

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
			<?php if(in_array($user_role, array(2))):?>
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/digital/twin" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							Digital Twin
						</span>
					</a>
				</li>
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
							Settings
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
	                        
	                        <li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/iot_data_upload_list" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										IOT Sample Data 
									</span>
								</a>
							</li>

							<li class="m-menu__item " aria-haspopup="true" >
								<a  href="<?=site_url();?>admin/global/question/tag/list" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot">
										<span></span>
									</i>
									<span class="m-menu__link-text">
										Question tags
									</span>
								</a>
							</li>
							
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
				<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/company/job/list" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user-settings"></i>
						<span class="m-menu__link-text">
							JOBs
						</span>
					</a>
				</li>
			<?php endif; ?>

			<?php if(in_array($user_role, array(7))):?>
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
				<a  href="<?=site_url();?>admin/digital/twin" class="m-menu__link ">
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

		<?php endif;?>

		<?php if($selected_module == "audit"): ?>
			<?php if(!in_array($user_role, array(3))): ?>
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
				<?php if(empty($view_type) && $view_type != 'dashboard') : ?>
				<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?=site_url();?>admin/process/flow/view" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							Workflow
						</span>
					</a>
				</li>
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
								$static_report = $this->Sitefunction->getIdWiseDataAllData("tbl_iot_report_list","report_status","1");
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
						</ul>
					</div>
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
				<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
					<a  href="<?=site_url('admin/formviaform/gui/flow');?>" class="m-menu__link ">
						<i class="m-menu__link-icon fa fa-file-text-o"></i>
						<span class="m-menu__link-text">
							Workflow
						</span>
					</a>
				</li>
			<?php endif; ?>

			<?php if(!in_array($user_role, array(2,4,3))): ?>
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
					<div class="m-menu__submenu m-menu__submenu--<?=$menu_up_d;?>">
			        <span class="m-menu__arrow"></span>
			          <ul class="m-menu__subnav">
			        	<li class="m-menu__item m-menu__item--bottom-1 fvfmyform-menu" aria-haspopup="true">
					        <a  href="<?=site_url();?>admin/web/formviaform/main/formlist" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    My Forms
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvfschedule-menu" aria-haspopup="true">
					        <a  href="<?=site_url();?>admin/web/formviaform/schedule" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-calendar"></i>
						      <span class="m-menu__link-text">
							    Schedules
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvfactivity-menu" aria-haspopup="true">
					        <a  href="<?=site_url();?>admin/web/formviaform/main/auditedforms" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    Activity
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvftodo-menu" aria-haspopup="true">
					        <a  href="<?=site_url();?>admin/web/formviaform/main/todolist" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    To Do
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvftasktome-menu" aria-haspopup="true">
					        <a  href="<?=site_url();?>admin/web/formviaform/main/task/list" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    Task To Me
						      </span>
					        </a>
				        </li>
				        <li class="m-menu__item m-menu__item--bottom-1 fvfapproval-menu" aria-haspopup="true">
					        <a  href="<?=site_url();?>admin/web/formviaform/main/auditedforms/approval/list" class="m-menu__link">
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
			<?php endif; ?>

			<?php if(in_array($user_role, array(3))): ?>
				<?php $module_data = $this->Sitefunction->getIdWiseData("modules","module_id",$this->module_id); 
				if(!empty($module_data) && $module_data->dashboard_style == 3){ 
					$url  = site_url()."api/v2/formviaform/mainform/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        			$form_list = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
				?>
				<li class="m-menu__item m-menu__item--submenu m-menu__item--bottom-1" aria-haspopup="true" data-menu-submenu-toggle="hover" >
					<a  href="#" class="m-menu__link m-menu__toggle">
						<span class="m-menu__item-here"></span>
						<i class="m-menu__link-icon flaticon-list-1"></i>
						<span class="m-menu__link-text">
							My Forms
						</span>
						<i class="m-menu__ver-arrow la la-angle-right"></i>
					</a>
					<div class="m-menu__submenu m-menu__submenu--<?=$menu_up_d;?>">
			        <span class="m-menu__arrow"></span>
			          <ul class="m-menu__subnav">
			          	<?php if(!empty($form_list)) {
			          	foreach ($form_list as $mf_key => $mf_raw) { ?>
			          	<li class="m-menu__item m-menu__item--bottom-1 fvfmyform-menu" aria-haspopup="true">
					        <a  href="<?=site_url();?>admin/web/formviaform/main/formfields/<?=$mf_raw->fvf_main_form_id;?>" class="m-menu__link">
						      <span class="m-menu__item-here"></span>
						      <i class="m-menu__link-icon fa fa-file-text-o"></i>
						      <span class="m-menu__link-text">
							    <?=$mf_raw->fvf_main_form_name;?>
						      </span>
					        </a>
				        </li>
			          	<?php } } ?>
				       </ul>
				    </div> 
				</li>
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

			<?php if(!in_array($user_role, array(3,4))): ?>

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
						<ul class="m-menu__subnav" style="width: 600px;display: table;">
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
								<a  href="<?=site_url();?>admin/formviaform/report/checksheetaudit/list" class="m-menu__link ">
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
							<?php if($this->company_id == 103) : ?>
							<li class="m-menu__item " aria-haspopup="true"  data-redirect="true">
								<a  href="<?=site_url('admin/formviaform/production/report');?>" class="m-menu__link ">
									<i class="m-menu__link-icon fa fa-file-text-o"></i>
									<span class="m-menu__link-text">
										Production Report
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

			<?php if(!in_array($user_role, array(2,3))): ?>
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
			<li class="m-menu__item dashboardMenu" aria-haspopup="true" >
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
			</li>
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

			<?php if(!in_array($user_role, array(3))): ?>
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

				<li class="m-menu__item" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/mom/user-groups" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user"></i>
						<span class="m-menu__link-text">
							User-group
						</span>
					</a>
				</li>

				<li class="m-menu__item" aria-haspopup="true" >
					<a  href="<?=site_url();?>admin/mom/projects" class="m-menu__link ">
						<i class="m-menu__link-icon flaticon-user"></i>
						<span class="m-menu__link-text">
							Projects
						</span>
					</a>
				</li>
				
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

	</ul>
</div>

<!-- END: Aside Menu -->
</div>
<div class="m-grid__item m-grid__item--fluid m-wrapper">
