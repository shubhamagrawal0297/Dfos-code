<?php
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID']; 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$color_array = array("#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1");
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
	.fa-cubes {
	    content: "\f1b3";
	    font-size: 25px;
	    border-radius: 50%;
	    padding: 10px;
	    background-color: #75CB80;
	    color: white;
	    margin-top: 15px;
	    line-height: 30px;
	}
	.m-wizard.m-wizard--4.m-wizard--brand .m-wizard__head .m-wizard__nav .m-wizard__steps .m-wizard__step.m-wizard__step--current {
    	 background-color: #f2f0f0; 
	}
	.m-wizard.m-wizard--4.m-wizard--brand .m-wizard__head .m-wizard__nav .m-wizard__steps .m-wizard__step.m-wizard__step--current .m-wizard__step-info a.m-wizard__step-number:hover > span{
		background-color: #f2f0f0;
	}
	.m-wizard.m-wizard--4.m-wizard--brand .m-wizard__head .m-wizard__nav .m-wizard__steps .m-wizard__step.m-wizard__step--current .m-wizard__step-info a.m-wizard__step-number > span{
		background-color: #f2f0f0; 
	}
	.m-wizard.m-wizard--4.m-wizard--brand .m-wizard__head .m-wizard__nav .m-wizard__steps .m-wizard__step.m-wizard__step--current .m-wizard__step-info .m-wizard__step-label{
		color: #9699a2 !important;
	}
	.m-wizard.m-wizard--4 .m-wizard__form {
    	padding: 10px 12px;
	}
	.m-portlet .m-portlet__foot:not(.m-portlet__no-border){
		border: none;
	}
</style>
<!-- main form wizar -->
<div class="m-content">
	<!--Begin::Main Portlet-->
	<div class="m-portlet m-portlet--full-height">
		<!--begin: Portlet Head-->
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Main forms
					</h3>
				</div>
			</div>
		</div>
		<!--end: Portlet Head-->
		<div class="m-portlet__body m-portlet__body--no-padding">
			<!--begin: Form Wizard-->
			<div class="m-wizard m-wizard--4 m-wizard--brand" id="m_wizard">
				<div class="row m-row--no-padding">
					<div class="col-xl-3 col-lg-12 m--padding-top-20 m--padding-bottom-15">
						<!--begin: Form Wizard Head -->
						<div class="m-wizard__head">
							<!--begin: Form Wizard Nav -->
							<div class="m-wizard__nav">
								<div class="m-wizard__steps">
									<?php if(!empty($form_list)) : $i_counter = 1; ?>
										<?php foreach ($form_list as $mf_key => $mf_row) : ?>
											<?php if($i_counter == 1) { ?>
											<div class="m-wizard__step m-wizard__step--done" data-wizard-target="#m_wizard_form_step_<?=$i_counter;?>">
												<div class="m-wizard__step-info">
													<a href="#" class="m-wizard__step-number" style="display:contents;" >
														<span>
															<span>
																<p class="fa fa-cubes" style="background: <?=$color_array[$mf_key];?>" aria-hidden="true"></p>
															</span>
														</span>
														<div class="m-wizard__step-label">
														 	<strong><?=$mf_row->fvf_main_form_name;?></strong>
														</div>
													</a>
													
													<!-- <div class="m-wizard__step-icon">
														<i class="la la-check"></i>
													</div> -->
												</div>
											</div>
											<?php }else{ ?>
											<div class="m-wizard__step" data-wizard-target="#m_wizard_form_step_<?=$i_counter;?>">
												<div class="m-wizard__step-info">
													<a href="#" class="m-wizard__step-number" style="display:contents;">
														<span>
															<span>
																<p class="fa fa-cubes" style="background: <?=$color_array[$mf_key];?>" aria-hidden="true"></p>
															</span>
														</span>
														<div class="m-wizard__step-label">
															<strong><?=$mf_row->fvf_main_form_name;?></strong>
														</div>
													</a>
													
													<!-- <div class="m-wizard__step-icon">
														<i class="la la-check"></i>
													</div> -->
												</div>
											</div>
											<?php } ?>
											<?php $i_counter++; ?>
										<?php endforeach; ?>
									<?php endif; ?>
								</div>
							</div>
							<!--end: Form Wizard Nav -->
						</div>
						<!--end: Form Wizard Head -->
					</div>
					<div class="col-xl-9 col-lg-12">
						<!--begin: Form Wizard Form-->
						<div class="m-wizard__form">
							<form class="m-form m-form--label-align-left- m-form--state-" id="m_form">
								<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
								<!--begin: Form Body -->
								<div class="m-portlet__body m-portlet__body--no-padding">
									<?php if(!empty($form_list)) : $i_counter = 1; ?>
										<?php foreach ($form_list as $mf_key => $mf_row) : ?>
											<input type="hidden" value="<?=$mf_row->fvf_main_form_id;?>" name="fvf_main_form_id" id="fvf_main_form_id_<?=$i_counter;?>" >
										<div class="m-wizard__form-step <?=$i_counter == 1 ? 'm-wizard__form-step--current' : '' ?> " id="m_wizard_form_step_<?=$i_counter;?>">
										</div>
										<?php $i_counter++; ?>
										<?php endforeach; ?>
									<?php endif; ?>
								</div>
								<!--end: Form Body -->
								<!--begin: Form Actions -->
								<div class="m-portlet__foot m-portlet__foot--fit m--margin-top-40" style="display:none;" >
									<div class="m-form__actions">
										<div class="row">
											<div class="col-lg-6 m--align-left">
												<a href="#" class="btn btn-secondary m-btn m-btn--custom m-btn--icon" data-wizard-action="prev">
													<span>
														<i class="la la-arrow-left"></i>
														&nbsp;&nbsp;
														<span>
															Back
														</span>
													</span>
												</a>
											</div>
											<div class="col-lg-6 m--align-right">
												<a href="#" class="btn btn-primary m-btn m-btn--custom m-btn--icon" data-wizard-action="submit">
													<span>
														<i class="la la-check"></i>
														&nbsp;&nbsp;
														<span>
															Submit
														</span>
													</span>
												</a>
												<a href="#" class="btn btn-success m-btn m-btn--custom m-btn--icon" data-wizard-action="next">
													<span>
														<span>
															Save &amp; Continue
														</span>
														&nbsp;&nbsp;
														<i class="la la-arrow-right"></i>
													</span>
												</a>
											</div>
										</div>
									</div>
								</div>
								<!--end: Form Actions -->
							</form>
						</div>
						<!--end: Form Wizard Form-->
					</div>
				</div>
			</div>
			<!--end: Form Wizard-->
		</div>
		<!--end: Portlet Body-->
	</div>
	<!--End::Main Portlet-->
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">

	var wizardEl = $('#m_wizard');
    var formEl = $('#m_form');
    var validator;
    var wizard;
    var initWizard = function () {

    	wizard = wizardEl.mWizard({
            startStep: 1
        });
    	// console.log('wizard step'+ wizard.startStep);
        wizard.on('change', function(wizard) {
        	updateMainFormAction(wizard.currentStep);
            mApp.scrollTop();
        });
    }
    initWizard(); 
    $(document).ready(function (){
    	updateMainFormAction(1);
    });

    function updateMainFormAction(fvf_main_form_step_id){
    	$('.m-wizard__form-step').empty();
    	var fvfstepId = "#fvf_main_form_id_"+fvf_main_form_step_id;
    	// var stepHtmlId = "m_wizard_form_step_"+fvf_main_form_step_id;
    	var fvf_main_form_id = $(fvfstepId).val();
    	if(fvf_main_form_id){
    		$.ajax({
	            url: site_url+"admin/form_via_form/webaudit/FormViaFormWebController/getFormStepField",
	            type:'get',
	            data:{fvf_main_form_id:fvf_main_form_id},
	            success:function(result){
	            	// console.log(result);
	                $('#m_wizard_form_step_'+fvf_main_form_step_id).append(result);
	            }
	        });
    	}
    }
	
</script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            order: [],
          });
    });
</script>