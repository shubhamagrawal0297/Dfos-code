<?php //$this->load->view("layout/header"); ?>
<?php $other_data = $activity_details->other_data;
$audit_detail = $activity_details->audit_detail;
?>
<style>
  
    
    .edit_icon {
		float: right;
		cursor: pointer;
		font-size: 20px;
	}
    
	.nc{
		padding: 10px;
    	border: 4px solid red !important;
	}
</style>


<div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_7" role="tablist">
<?php foreach ($multiple_form_list as  $multiple_form) { ?>
	<div class="m-accordion__item" >
		<div class="m-accordion__item-head collapsed" style="background:#fff;"  role="tab" id="m_accordion_5_item_<?=$multiple_form->fvf_main_form_id;?>_<?=$multiple_form->fvf_main_audit_id?>_head" data-toggle="collapse" href="#m_accordion_5_item_<?=$multiple_form->fvf_main_form_id;?>_<?=$multiple_form->fvf_main_audit_id?>_body" aria-expanded="false" onclick="getFormData(<?=$multiple_form->fvf_main_form_id;?>,<?=$multiple_form->fvf_main_audit_id?>)">
			<span class="m-accordion__item-title">
				<?php if(isset($dynamic_labels->ticket_no_list)){ ?>
					<strong><?=$dynamic_labels->ticket_no_list?></strong> <?=$multiple_form->fvf_main_audit_id?><br>
				<?php } ?>
				<?php if(isset($dynamic_labels->submitted_by_details)){
					$this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
						'icon' => 'user',
						'label' => $dynamic_labels->submitted_by_details,
						'value' => $multiple_form->audited_by,
					]);
				} ?>
				<?php if(isset($dynamic_labels->audit_date_details)){
					$this->load->view('form_via_form/webaudit/activity/activity_detail_meta_row', [
						'icon' => 'calendar',
						'label' => $dynamic_labels->audit_date_details,
						'value' => (new DateTime($multiple_form->created_at))->format('d F, Y | h:i a'),
					]);
				} ?>
			</span>
			<span class="m-accordion__item-mode">
				<i class="la la-plus" style="color:#575962"></i>
			</span>
		</div>
		<div class="m-accordion__item-body collapse" id="m_accordion_5_item_<?=$multiple_form->fvf_main_form_id;?>_<?=$multiple_form->fvf_main_audit_id?>_body" class=" " role="tabpanel" aria-labelledby="m_accordion_5_item_<?=$multiple_form->fvf_main_form_id;?>_head" data-parent="#m_accordion_7" style="margin:10px;">
		</div>	
	</div>
<?php } ?>
</div>	


<div class="modal fade submission-edit-modal activity-page-modal" id="auditEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered submission-edit-modal__dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					Submission Edit
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="audit_edit_view">
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade activity-page-modal nc-detail-modal" id="ncDetailModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered nc-detail-modal__dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					NC Detail
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="nc_detail_view">
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade submission-edit-modal activity-page-modal" id="auditHideEditModel" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered submission-edit-modal__dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding:10px;">
				<h5 class="modal-title">
					Submission Edit
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
					<span aria-hidden="true">
						&times;
					</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="audit_hide_edit_view">
				</div>
			</div>
		</div>
	</div>
</div>

