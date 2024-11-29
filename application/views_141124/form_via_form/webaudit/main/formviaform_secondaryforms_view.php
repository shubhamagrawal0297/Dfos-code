<?php foreach ($secondaryFormList->completed_forms as $value) : ?>
    <?php
    $url_completed = site_url() . "admin/web/formviaform/main/auditedform/detail/" . $value->lastaudit_data->fvf_main_audit_id;
    if ($value->is_allow_multiple_audit) {
        $url_completed = site_url() . "admin/web/formviaform/secondary/auditedforms/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id;
    }
    ?>

    <div class="btn <?= $value->is_subform_nc_marked == 1 ? 'btn-primary col-md-7 subFormBtn detailc' : 'btn-primary col-md-7 subFormBtn'; ?>" style="background: green !important;">
        <a href="<?= $url_completed; ?>" style="color:white;text-decoration: none;">
            <p><strong><?= $value->fvf_main_form_name; ?></strong></p>
            <p><strong>Last Submitted By:</strong> <?= $value->lastaudit_data->audited_by; ?></p>
            <p><strong>Last Submitted Date:</strong> <?= date("d M, Y h:i A", strtotime($value->lastaudit_data->created_at)); ?></p>
            <p><strong>Total Submission:</strong> <?= $value->lastaudit_data->total_audit; ?></p>
        </a>
        <?php if ($value->lastaudit_data->auditQRcode) : ?>
            <a href="<?= $value->lastaudit_data->auditQRcode; ?>" target="_blank"><img src="<?= $value->lastaudit_data->auditQRcode; ?>" width="100"></a>
        <?php endif; ?>
    </div>
    <?php if ($value->is_allow_multiple_audit) :

        $this->load->helper('custom'); //Load the custom helper
        set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
        //changes by vipin#18nov2023
        $url_pending = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id;
        if ($value->is_section_wise_audit) {
            if ($value->is_section_show) {
                $url_pending = site_url() . "admin/web/formviaform/main/section/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id;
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



        <a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="font-size: 40px;margin: 15px;color: black;"></i></a>
    <?php endif; ?>
<?php endforeach; ?>

<?php foreach ($secondaryFormList->pending_forms as $value) : ?>
    <?php
    
    $this->load->helper('custom'); //Load the custom helper
    set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

    $url_pending = site_url() . "admin/web/formviaform/main/formfields/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id;
    if ($value->is_section_wise_audit) {
        if ($value->is_section_show) {
            $url_pending = site_url() . "admin/web/formviaform/main/section/" . $value->fvf_main_form_id . "?linked_mainaudit_id=" . $value->linked_mainaudit_id;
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

    <div class="btn btn-primary col-md-7 subFormBtn" style="background: yellow !important;">
        <a href="<?= $url_pending; ?>" style="color:black;text-decoration: none;"><?= $value->fvf_main_form_name; ?></a>
    </div>
    <?php if ($value->is_allow_multiple_audit) : ?>
        <a href="<?= $url_pending; ?>"><i class="fa fa-plus-circle" style="font-size: 40px;margin: 15px;color: black;"></i></a>
    <?php endif; ?>
<?php endforeach; ?>

<?php foreach ($secondaryFormList->disabled_forms as $value) : ?>
    <div class="btn btn-primary col-md-7 subFormBtn" style="background: grey !important;">
        <a style="color:black;"><?= $value->fvf_main_form_name; ?></a>
    </div>
<?php endforeach; ?>