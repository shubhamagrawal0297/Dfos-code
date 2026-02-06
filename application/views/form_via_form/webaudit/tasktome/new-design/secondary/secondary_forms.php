<!-- @kiran@06022026#secondaryformnewui -->
<?php foreach ($secondaryFormList as $value): ?>

    <?php
    $status = (string)$value->secondary_audit_status;
    ?>

    <?php /* =====================================================
    =============== PENDING FORMS (STATUS = 1) ===============
    ===================================================== */ ?>
    <?php if ($status === '1'): ?>

    <?php
    set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

    /* ---------- BASE URL ---------- */
    $url_pending = site_url(
        "admin/web/formviaform/main/formfields/".$value->fvf_main_form_id
    )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary";

    /* ---------- SECTION WISE ---------- */
    if ($value->is_section_wise_audit) {

        if ($value->is_section_show) {
            $url_pending = site_url(
                "admin/web/formviaform/main/section/".$value->fvf_main_form_id
            )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary";
        }

        if ($value->fvf_section_id && !$value->is_section_show) {
            $url_pending .= "&fvf_section_id=".$value->fvf_section_id;
        }
    }

    /* ---------- DETAIL BTN FLAG ---------- */
    if (!empty($other_data->is_detailbtn_form)) {
        $url_pending .= "&is_detailbtn_form=".$other_data->is_detailbtn_form;
    }

    /* ---------- BACK BUTTON ---------- */
    $url_pending .= "&backbtn=".base64_encode(current_url().'?'.$_SERVER['QUERY_STRING']);

    /* ---------- SECTIONWISE USER SECONDARY ---------- */
    if ($value->fvf_main_audit_id) {
        $url_pending .= "&fvf_main_audit_id=".$value->fvf_main_audit_id;
    }

    /* ---------- BACKGROUND COLOR ---------- */
    $bgColor = ($value->is_draft_save == 1) ? "#64C9FA" : "yellow";
    ?>

    <a
        href="<?= $url_pending ?>"
        class="btn btn-primary col-md-12 subFormBtn"
        style="background:<?= $bgColor ?>!important;margin-bottom:10px;color:black;text-decoration:none;"
    >
        <?= $value->fvf_main_form_name ?>
    </a>

    <?php endif; ?>


    <?php /* =====================================================
    ============== COMPLETED FORMS (STATUS = 2) ===============
    ===================================================== */ ?>
    <?php if ($status === '2'): ?>

    <?php
    $url_completed = site_url(
        "admin/web/formviaform/main/auditedform/list/detail/".
        $value->lastAuditData->fvf_main_audit_id
    )."?is_screen=closure_form_audit";

    if ($value->is_allow_multiple_audit) {
        $url_completed = site_url(
            "admin/web/formviaform/secondary/auditedforms/".$value->fvf_main_form_id
        )."?linked_mainaudit_id=".$value->linked_mainaudit_id;
    }
    ?>

    <div class="btn btn-primary col-md-12 subFormBtn"
        style="background:green!important;margin-bottom:4px;text-align:left">

        <a href="<?= $url_completed ?>" target="_blank"
        style="color:white;text-decoration:none;">

            <p><strong><?= $value->fvf_main_form_name ?></strong></p>
            <p><strong>Last Submitted By:</strong> <?= $value->lastAuditData->audited_by ?></p>
            <p><strong>Last Submitted Date:</strong>
                <?= date("d M, Y h:i A", strtotime($value->lastAuditData->created_at)) ?>
            </p>

        </a>
    </div>

    <?php if ($value->is_allow_multiple_audit): ?>

    <?php
    set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);

    $url_pending = site_url(
        "admin/web/formviaform/main/formfields/".$value->fvf_main_form_id
    )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary";

    if ($value->is_section_wise_audit) {

        if ($value->is_section_show) {
            $url_pending = site_url(
                "admin/web/formviaform/main/section/".$value->fvf_main_form_id
            )."?linked_mainaudit_id=".$value->linked_mainaudit_id."&redirect=tasktome_secondary";
        }

        if ($value->fvf_section_id && !$value->is_section_show) {
            $url_pending .= "&fvf_section_id=".$value->fvf_section_id;
        }
    }

    $url_pending .= "&backbtn=".base64_encode(current_url().'?'.$_SERVER['QUERY_STRING']);
    ?>

    <a href="<?= $url_pending ?>">
        <i class="fa fa-plus-circle"
        style="margin-top:-9px;margin-left:3px;font-size:35px;color:black;vertical-align:middle;">
        </i>
    </a>

    <?php endif; ?>
    <?php endif; ?>


    <?php /* =====================================================
    =============== DISABLED FORMS (STATUS = 3) ===============
    ===================================================== */ ?>
    <?php if ($status === '3'): ?>

    <div class="btn btn-primary col-md-12 subFormBtn"
        style="background:grey!important;margin-bottom:10px;">
        <span style="color:black;">
            <?= $value->fvf_main_form_name ?>
        </span>
    </div>

    <?php endif; ?>

<?php endforeach; ?>
