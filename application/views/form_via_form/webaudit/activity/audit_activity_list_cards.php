<?php foreach($activity_list as $data) { 
    // Set the base URL based on activity type
    if($activity_type == 2) {
        $url = site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id;
    } else {
        $url = site_url()."admin/web/formviaform/main/auditedform/list/detail/".$data->fvf_main_audit_id;
    }
    
    // Determine dynamic color
    $bgColor = ($data->process_cate_auditcolor != "") ? "border-top: 5px solid $data->process_cate_auditcolor;" : "";
?>

<style>
    .audit-card {
    background: #fff;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: transform 0.2s;
    cursor: pointer;
    min-height: 220px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.audit-card:hover { transform: translateY(-3px); }

.card-header-flex {
    display: flex;
    gap: 15px;
    margin-bottom: 12px;
}

.qr-img {
    width: 95px;
    height: 95px;
    border: 1px solid #eee;
    padding: 2px;
    border-radius: 4px;
    background: #EEF1F6;
}

.form-name {
    font-size: 14px;
    font-weight: 700;
    margin: 0;
    color: #333;
    text-transform: uppercase;
}

.user-meta {
    display: flex;
    flex-direction: column;
    gap: 12px; /* Spacing between rows */
    padding-left: 15px;
    border-left: 1px solid #eee; /* Vertical separator line */
}

.meta-item {
    display: flex;
    align-items: flex-start; /* Aligns icon to the top of the text block */
    gap: 12px; /* Spacing between icon and text */
}

.meta-icon {
    width: 20px;
    height: auto;
    margin-top: 4px; /* Slight adjustment to center with the first line */
    opacity: 0.6; /* Matches the muted look of the icons in your image */
}

.meta-text {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.meta-label {
    font-size: 11px;
    color: #94a3b8; /* Muted gray-blue color */
    margin-bottom: 2px;
}

.meta-value {
    font-size: 13px;
    color: #1e293b; /* Dark navy color */
    font-weight: 600;
}

.card-details-grid {
    border-top: 1px solid #f5f5f5;
    padding-top: 10px;
    margin-bottom: 10px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    margin-bottom: 4px;
    color: #777;
}

.detail-row strong { color: #222; }

.card-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: auto;
}

.btn-action {
    font-size: 12px;
    padding: 5px 12px;
    border-radius: 5px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.title-container{
    width: 215px;
}

.btn-light { background: #f8f9fa; border: 1px solid #ddd; color: #333; }
.btn-primary { background: #eef4ff; color: #357ebd; border: none; }
</style>

<div class="col-md-6 mt-3">
    <div class="audit-card" style="<?= $bgColor ?>" onclick="window.open('<?=$url?>','_blank')">
        
        <div class="card-header-flex">
            <div class="qr-container">
                <?php if(isset($dynamic_labels->audit_qr_list)): ?>
                    <a href="<?=site_url().'admin/checksheet/audit/qrcode/scanner/'.$data->fvf_main_audit_id;?>" onclick="event.stopPropagation()">
                        <img src="<?=$data->auditQRcode;?>" class="qr-img" alt="QR">
                    </a>
                <?php endif;?>
            </div>

            <div class="title-container">
                <h4 class="form-name"><?=$data->fvf_main_form_name?></h4>
                <?php if($data->resource_label && $data->resource_name): ?>
                    <span class="resource-tag"><strong><?=$data->resource_label?>:</strong> <?=$data->resource_name?></span>
                <?php endif; ?>
            </div>

            <div class="user-meta">
                <?php if(isset($dynamic_labels->submitted_by_list)): ?>
                    <div class="meta-item">
                        <img src="<?=site_url();?>assets/image_used/profile.svg" class="meta-icon">
                        <div class="meta-text">
                            <span class="meta-label"><?=$dynamic_labels->submitted_by_list?></span>
                            <strong class="meta-value"><?=$data->audited_by?></strong>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if(isset($dynamic_labels->submission_duration_list)): ?>
                    <div class="meta-item">
                        <img src="<?=site_url();?>assets/image_used/datetime_black.png" class="meta-icon">
                        <div class="meta-text">
                            <span class="meta-label"><?=$dynamic_labels->submission_duration_list?></span>
                            <strong class="meta-value"><?=($data->audit_duration);?></strong>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if(isset($dynamic_labels->audit_date_list)): ?>
                    <div class="meta-item">
                        <img src="<?=site_url();?>assets/image_used/date_black.svg" class="meta-icon">
                        <div class="meta-text">
                            <span class="meta-label"><?=$dynamic_labels->audit_date_list?></span>
                            <strong class="meta-value"><?=(new DateTime($data->created_at))->format('d M Y, h:i a')?></strong>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-details-grid">
            <?php if(isset($dynamic_labels->ticket_no_list)): ?>
                <div class="detail-row"><span><?=$dynamic_labels->ticket_no_list?></span> <strong>#<?=$data->fvf_main_audit_id?></strong></div>
            <?php endif; ?>
            
            <?php if(isset($data->tag_serial_id)): ?>
                <div class="detail-row"><span><?=$dynamic_labels->tag_serial_id_list?></span> <strong>#<?=$data->tag_serial_id?></strong></div>
            <?php endif; ?>

            <?php if($data->is_total_score == 1): ?>
                <div class="detail-row"><span>Total Score</span> <strong class="text-primary"><?=$data->actual_max_score?></strong></div>
            <?php endif; ?>
        </div>

        <div class="card-actions">
            <?php if($activity_type == 2): // Draft Actions ?>
                <a href="javascript:void(0)" class="btn btn-action btn-danger delete-draft-btn" data-audit-id="<?=$data->fvf_main_audit_id?>">
                    <i class="fa fa-trash"></i> Delete
                </a>
            <?php endif; ?>

            <?php if(($activity_type == 1 || $activity_type == 3) && $data->is_clone_icon == 1): ?>
                <a href="<?=site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id.'?fvf_main_audit_id='.$data->fvf_main_audit_id?>" class="btn btn-action btn-light" onclick="event.stopPropagation();">
                    <i class="fa fa-copy"></i> Clone
                </a>
            <?php endif; ?>

            <a href="<?=$url?>" target="_blank" class="btn btn-action btn-primary">
                <i class="fa fa-eye"></i> View
            </a>
        </div>
    </div>
</div>
<?php } ?>

<!-- @kiran@26042024#norecordmsgnewui -->
<?php if(empty($activity_list)):?>
    <!-- @kiran@16092025 - No record found image in task to me  -->
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
    <!-- end -->
<?php endif;?>