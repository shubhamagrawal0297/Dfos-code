<?php $this->load->view("layout/header"); ?>
<style>
	.dynamic-buttons > a {
		margin-right: 5px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<?php
						//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
						// Get the previous URL from the cookie
						$backUrl = get_ttm_previous_url_cookie();
						// Check if the cookie exists and set a default value if it doesn't
						if (!$backUrl) {
							$backUrl = site_url().'admin/web/formviaform/tasktome/secondary-form-list'; 
						}
						?>
                        <a href="<?=$backUrl; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a>
						<span class="ml-2">Secondary Form Detail #<?=$audit_id?></span>
					</h3>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
			<div class="row">
				<!-- @Maulik @27-05-2024 secondary dynamic report button -->
				<div class="dynamic-buttons col-md-12">
					<?php if(!empty($secondary_dynamic_buttons)) :?>
						<?php foreach($secondary_dynamic_buttons as $secondary_button) :?>
							<!-- #M0307@maulik@03072024 - API button -->
							<?php
								//@kiran@05072024#botforbutton - BOT button 
								if($secondary_button->button_url_type == 2) : 
							?>
								<a href='javascript:void(0)' data-id="<?= $secondary_button->modules_url_id ?>" class="btn btn-dark float-right btn-dynamic ml-3 mr-3 botApibutton"> <?= $secondary_button->title ?></a>
							<?php elseif($secondary_button->disp_new_tab == 2) : ?>
								<a href='javascript:void(0)' data-url="<?= $secondary_button->url ?>" class="btn btn-dark float-right btn-dynamic api-button"> <?= $secondary_button->title ?> </a>
							<?php else : 
								//@kiran@29122025 - Improvement - Button URL : question_answer_id to be passed as a new parameter using question mark
								$secondary_button->linked_mainaudit_id = $linked_mainaudit_id;
								$secondary_button->fvf_main_audit_id = $fvf_main_audit_id;
								$secondary_button->url = $this->FormViaFormMainModel->getButtonURLquestionAnswerID($secondary_button);
								//end@kiran@29122025
							?>
							<a href='<?= $secondary_button->url ?>' class="btn btn-dark float-right mb-3" <?= $secondary_button->disp_new_tab == 1 ? 'target="_blank"' : '' ?>> <?= $secondary_button->title ?> </a>
							<?php endif; ?>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
				<!-- End -->
			</div>
			<?php
			if($filter_status!=1)
			{
			?>
			<div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
				<!-- @mitesh@21062024-ttm_secondary_form_view - bind common view for main form details -->
				<?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details",[
					'main_form'=>$main_form,
					'secondary_forms'=>$secondaryFormList,
					'dynamic_labels'=>$dynamic_labels,
					'page_screen'=>'task_to_me_secondary'//@mitesh@27052025#AllowEditSecondaryForm - Value changed from secondary_form to task_to_me_secondary
				]); ?>
				<!-- /.@mitesh@21062024-ttm_secondary_form_view-bind common view for main form details -->
			</div>

			<?php 
			}
			else if($filter_status ==  1) //@mitesh@27062024 - old - existing code below
			{
				foreach ($secondaryFormList as $value) { 
				
					if($value->secondary_audit_status == '1')
					{
                		set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

						$url_pending = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id . "&redirect=tasktome_secondary";
						if ($value->is_section_wise_audit) 
						{
							if ($value->is_section_show) 
							{
								$url_pending = site_url() . "admin/web/formviaform/main/section/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id . "&redirect=tasktome_secondary";
							}
							if ($value->fvf_section_id && !$value->is_section_show) 
							{
								$url_pending .= "&fvf_section_id=" . $value->fvf_section_id;
							}
						}

						//@mitesh@11072024-T0 hide/show main form details on above of seconday form question list, based on flag
						if(isset($other_data) && isset($other_data->is_detailbtn_form) && $other_data->is_detailbtn_form==1)
						{
							$url_pending.= "&is_detailbtn_form={$other_data->is_detailbtn_form}";
						}

						if($url_pending)
						{
							$url_pending.="&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
						}

						//@kiran@16012026#sectionwiseusersecondaryform
						if($value->fvf_main_audit_id){
							$url_pending .= "&fvf_main_audit_id=".$value->fvf_main_audit_id;
						}
						$pending_backgroundcolor = "yellow";
						if($value->is_draft_save == 1){
							$pending_backgroundcolor = "#64C9FA";
						}
						//end@kiran@16012026#sectionwiseusersecondaryform

						?>
				
						<a class="btn btn-primary <?=($value->is_allow_multiple_audit)?'col-md-12':'col-md-12'?> subFormBtn" style="background: <?= $pending_backgroundcolor ?> !important;margin-bottom:10px;color:black;text-decoration: none;" href="<?= $url_pending; ?>"><?= $value->fvf_main_form_name; ?></a>
				
						<?php if ($value->is_allow_multiple_audit && false)
						{
						?>	
							<a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="margin-top: -3px;margin-left: 3px;font-size: 35px;color: black;vertical-align: middle;"></i></a>
						<?php 
						} 
					?>
					<?php 
					}

					if($value->secondary_audit_status == '2')
					{
						//$url_completed = site_url() . "admin/web/formviaform/main/auditedform/detail/new/" . $value->lastAuditData->fvf_main_audit_id;
						$url_completed = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $value->lastAuditData->fvf_main_audit_id."?is_screen=closure_form_audit";
						if ($value->is_allow_multiple_audit) 
						{
							$url_completed = site_url() . "admin/web/formviaform/secondary/auditedforms/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id;
						} ?>
						
						<div class="btn btn-primary <?=($value->is_allow_multiple_audit)?'col-md-10':'col-md-12'?> subFormBtn" style="background: green !important;margin-bottom:4px;text-align:left">
							<a href="<?= $url_completed; ?>" target="_blank" style="color:white;text-decoration: none;">
								<p><strong><?= $value->fvf_main_form_name; ?></strong></p>
								<p><strong>Last Submitted By:</strong> <?= $value->lastAuditData->audited_by; ?></p>
								<p><strong>Last Submitted Date:</strong> <?= date("d M, Y h:i A", strtotime($value->lastAuditData->created_at)); ?></p>
								<!-- <p><strong>Total Submission:</strong> <?= $value->lastAuditData->total_audit; ?></p> --> <!--@kiran@13062024 -->
							</a>
							<?php if ($value->lastAuditData->auditQRcode) : ?>
								<!-- <a href="<?= $value->lastAuditData->auditQRcode; ?>" target="_blank"><img src="<?= $value->lastAuditData->auditQRcode; ?>" width="100"></a> --> <!--@kiran@13062024 --> 
							<?php endif; ?>
						</div>

						<?php if ($value->is_allow_multiple_audit)
						{
                			set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
							
							//changes by vipin#18nov2023
							$url_pending = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id ."&redirect=tasktome_secondary";
							if ($value->is_section_wise_audit) {
								if ($value->is_section_show) {
									$url_pending = site_url() . "admin/web/formviaform/main/section/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id . "&redirect=tasktome_secondary";
								}
								if ($value->fvf_section_id && !$value->is_section_show) {
									$url_pending .= "&fvf_section_id=" . $value->fvf_section_id;
								}
							}

							if($url_pending)
							{
								$url_pending.="&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
							}

						?>
						<a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="margin-top: -9px;margin-left: 3px;font-size: 35px;color: black;vertical-align: middle;"></i>asdfaf</a>
						<?php 
						} 
						?>

					<?php 
					}
					if($value->secondary_audit_status == '3')
					{
					?>
						<div class="btn btn-primary col-md-12 subFormBtn" style="background: grey !important;margin-bottom:10px;">
							<a style="color:black;"><?= $value->fvf_main_form_name; ?></a>
						</div>
						<?php 
					}
				} 
			}
		?>
		</div>
	</div>
<div>

<?php $this->load->view("layout/footer"); ?>
<!-- #Maulik@18062024 - dynamic variable -->
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
	var dynamicVariables = {
        module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
        form_id: <?= json_encode(isset($form_id) ? $form_id : ''); ?>,
        audit_id: <?= json_encode(isset($audit_id) ? $audit_id : ''); ?>,
        nc_id: <?= json_encode(isset($nc_id) ? $nc_id : ''); ?>,
		// #M0407@maulik@04072024 - add section id dynamic
        section_id: <?= json_encode(isset($section_id) ? $section_id : ''); ?>
    };

    replaceDynamicVariable(dynamicVariables);
</script>
<!-- #M0307@maulik@03072024 - call api url in background and redirect same url and show sweet alert -->
<script>
    $(document).ready(function() {
        $('.api-button').click(function() {
            var url = $(this).data('url');
            callAPI(url); // function for calling api url in background
        });
    });
</script>
<!-- end#M0307@maulik -->