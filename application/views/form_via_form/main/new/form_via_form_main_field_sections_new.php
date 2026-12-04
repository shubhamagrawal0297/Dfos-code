<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$current_url = current_url(); // @maulik@23092024- ##backURL
// @maulik @30082024 ##userpersona
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$isSectionCreationAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_qscreate'
));
$isChangePreviewAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_change_preview'
));
// $isSetupInfraAvailable = $this->UserPersona->getAccessLevelData(array(
//     "group_id" => $group_id, 
//     "screen_slug" => 'workflow_control', 
//     "access_level_slug" => 'workflow_control_setup_infra'
// ));
$isSetupInfraNewAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_setup_infra_new'
));
$isExcelExportAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_excel_export'
));
$isPDFExportAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_pdf_export'
));
$isChecksheetGalaryAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_checksheet_galary'
));
$isChecksheetControlAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_checksheet_control'
));
$isUploadExcelAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_upload_excel'
));
$isSectionCloneAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_section_clone'
));
$isSectionSettingsAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_section_setting'
));
$isSectionDeleteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug" => 'workflow_control', 
    "access_level_slug" => 'workflow_control_section_delete'
));

// @maulik @02092024 ##userpersona
$isViewControlsAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug"=>'workflow_list',
    "access_level_slug"=>'workflow_list_view_controls'
));
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id, 
    "screen_slug"=>'workflow_list',
    "access_level_slug"=>'workflow_list_edit'
));

// end@maulik
$this->load->view("layout/header");
$is_show = 1;
if ($mainform_data->is_secondary == 1) {
    $is_show = 0;
}
// @maulik@18102024 - add condition for information form
$is_information_show = 1;
if ($mainform_data->is_informationform == 1) {
    $is_information_show = 0;
}
//@mitesh@06072026#sub_section - Sub-section context labels and enable_sub_section flag for conditional UI (menu, row nav, create form)
$is_sub_section_context = !empty($is_sub_section_context);
$entity_label = $is_sub_section_context ? 'Sub Section' : 'Section';
$enable_sub_section = !empty($enable_sub_section);
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
<style type="text/css">
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }
    .swal2-container {
        z-index: 20000;
    }
    .section_btns {
        text-align: left;
        font-size: 16px;
        width: 87%;
    }

    .section-name-button {
        margin-top: 2.2rem;
    }

    select.m-select2 {
        opacity: 1;
    }

    .nav.nav-pills,
    .nav.nav-tabs {
        margin-bottom: 21px;
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 0.25rem;
    }

    .daysCount {
        margin-left: 15px;
        margin-right: 15px;
        font-size: 18px;
    }

    .type-setting {
        width: 100%;
        border: 0px;
        font-size: 20px;
        background-color: transparent;
        resize: none;
    }

    .text-transform {
        padding-left: 9px;
        padding-right: 9px;
        cursor: pointer;
    }

    /* #CloneSection - @maulik@15072024 - section clone */
    #loading_ajax {
        display: block;
    }
    /* end */

    /* @mitesh@23042025#SaveSectionImageNew - section_image added in select */
    .fa-image{
        color:gray;
    }
    
    .m-accordion__item-title a{ display: block; color: #45464E}
    .m-accordion__item-title a:hover{ color: #45464E; text-decoration: none; }

    .sec_block{
        min-width: 100%;
    }

    .section-name-error {
        display: block;
        margin-top: 6px;
        color: #f4516c;
        font-size: 13px;
    }
    .section-name-error[hidden] {
        display: none !important;
    }

    /* ==========================================================================
       Responsive Form Via Form Sections Layout (Mobile / Tablet / Desktop)
       ========================================================================== */

    /* Toolbar (Back, Flowy, Title, View Controls) */
    .sf-section-toolbar {
        margin-bottom: 12px;
        align-items: center;
    }
    .sf-section-toolbar .sf-section-title h5 {
        color: #45464E;
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        text-align: center;
        word-break: break-word;
    }
    .sf-section-toolbar .btn-white {
        background-color: #fff !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 4px !important;
        color: #6C7D91 !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        height: 38px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 0 16px !important;
        box-shadow: none !important;
        text-decoration: none !important;
        white-space: nowrap !important;
    }
    .sf-section-toolbar .btn-white img {
        width: 16px;
        height: 16px;
    }

    /* Toolbar Mobile (< 768px):
       Row 1: BACK (50%) & FLOWY (50%)
       Row 2: VIEW CONTROLS (100%)
       Row 3: Title (centered)
    */
    @media (max-width: 767px) {
        .sf-section-toolbar {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
            width: 100% !important;
            margin: 0 0 12px 0 !important;
        }
        .sf-section-toolbar .sf-top-btns-row {
            display: flex !important;
            width: 100% !important;
            gap: 8px !important;
            order: 1 !important;
        }
        .sf-section-toolbar .sf-top-btns-row .btn-white {
            flex: 1 1 50% !important;
            width: 50% !important;
        }
        .sf-section-toolbar .sf-view-controls-wrap {
            width: 100% !important;
            order: 2 !important;
        }
        .sf-section-toolbar .sf-view-controls-wrap .btn-white {
            width: 100% !important;
        }
        .sf-section-toolbar .sf-section-title {
            width: 100% !important;
            text-align: center !important;
            order: 3 !important;
            margin: 10px 0 4px 0 !important;
        }
    }

    /* Toolbar Tablet & Desktop (>= 768px):
       Left: BACK & FLOWY | Center: Title | Right: VIEW CONTROLS
    */
    @media (min-width: 768px) {
        .sf-section-toolbar {
            display: flex !important;
            flex-direction: row !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 16px !important;
            width: 100% !important;
            margin: 0 0 16px 0 !important;
        }
        .sf-section-toolbar .sf-top-btns-row {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            order: 1 !important;
            flex: 0 0 auto !important;
        }
        .sf-section-toolbar .sf-section-title {
            order: 2 !important;
            flex: 1 1 auto !important;
            text-align: center !important;
            margin: 0 16px !important;
        }
        .sf-section-toolbar .sf-view-controls-wrap {
            order: 3 !important;
            flex: 0 0 auto !important;
        }
    }

    /* Create New Section Card */
    .sf-create-section-card {
        border-radius: 12px !important;
        border: 1px solid #edf2f7;
        box-shadow: none !important;
        margin-top: 16px !important;
    }
    .sf-create-section-card .m-portlet__head {
        border-bottom: 1px solid #ebedf2;
        padding: 14px 20px;
        height: auto;
    }
    .sf-create-section-card .m-portlet__head-title .m-portlet__head-text {
        font-size: 16px;
        font-weight: 600;
        color: #45464E;
    }
    .sf-create-section-card .m-portlet__body {
        padding: 20px !important;
    }
    .sf-create-section-card .form-label {
        font-size: 14px;
        font-weight: 500;
        color: #45464E;
        margin-bottom: 6px;
    }
    .sf-create-section-card .form-control {
        height: 40px;
        border: 1px solid #dbe3ee;
        border-radius: 6px;
        padding: 0 14px;
        font-size: 14px;
        color: #45464E;
    }
    .sf-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
    }
    .sf-form-actions .sf-btn-cancel {
        background-color: #fff !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 6px !important;
        color: #6C7D91 !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        height: 38px !important;
        min-width: 90px !important;
        padding: 0 18px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        text-decoration: none !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    .sf-form-actions .sf-btn-submit {
        background-color: #5570F1 !important;
        border: 1px solid #5570F1 !important;
        border-radius: 6px !important;
        color: #fff !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        height: 38px !important;
        min-width: 90px !important;
        padding: 0 18px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: none !important;
        margin: 0 !important;
    }

   

    /* Sections List Portlet & Cards */
    .sf-sections-portlet {
        border-radius: 12px !important;
        border: 1px solid #edf2f7;
        box-shadow: none !important;
        margin-top: 16px !important;
    }
    .sf-sections-portlet .m-portlet__head {
        border-bottom: 1px solid #ebedf2;
        padding: 14px 20px;
        height: auto;
    }
    .sf-sections-portlet .m-portlet__head-title .m-portlet__head-text {
        font-size: 16px;
        font-weight: 600;
        color: #45464E;
    }
    .sf-sections-portlet .m-portlet__body {
        padding: 20px !important;
    }
    .sf-section-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        width: 100%;
    }
    .sf-section-card {
        width: 100%;
        margin-bottom: 0;
    }
    .sf-section-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: nowrap;
        background: #F8FAFC;
        border: 1px solid #E1E2E9;
        border-radius: 8px;
        padding: 0 16px;
        height: 48px;
        min-height: 48px;
        box-sizing: border-box;
    }
    .sf-section-title-wrap {
        display: flex;
        align-items: center;
        min-width: 0;
        flex: 1 1 auto;
    }
    .sf-section-title-link {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: #45464E;
        font-size: 15px;
        font-weight: 500;
        text-decoration: none !important;
        word-break: break-word;
        min-width: 0;
    }
    .sf-section-title-link:hover {
        color: #5570F1;
    }
    .sf-section-badge-icon {
        width: 28px;
        height: 28px;
        flex-shrink: 0;
    }
    .sf-section-dropdown {
        display: flex;
        align-items: center;
        flex: 0 0 auto;
        margin: 0;
    }
    .sf-dots-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 32px !important;
        margin: 0 !important;
        background: transparent !important;
        border: none !important;
        padding: 4px 6px !important;
        box-shadow: none !important;
        float: none !important;
    }
    .sf-dots-btn img {
        width: 16px;
        height: 16px;
    }

    /* Image action controls */
    .sf-section-image-actions,
    .sf-section-upload-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        box-sizing: border-box;
    }
    .sf-section-card .previewBtn,
    .sf-section-card .delete-section-image,
    .sf-section-card .uploadImageButton {
        position: static !important;
        float: none !important;
        top: auto !important;
        right: auto !important;
        left: auto !important;
        margin: 0 !important;
        align-self: center !important;
    }
    .previewBtn {
        position: static !important;
        float: none !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 38px !important;
        background-color: #EBF0FF !important;
        color: #5570F1 !important;
        border: 1px solid #E0E7FF !important;
        border-radius: 6px !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
        padding: 0 16px !important;
        box-shadow: none !important;
        white-space: nowrap !important;
    }
    .previewBtn img {
        width: 20px;
        height: 20px;
        margin-right: 8px;
    }
    .delete-section-image {
        position: static !important;
        float: none !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 38px !important;
        height: 38px !important;
        background-color: #FDE8E8 !important;
        border: 1px solid #FCD2D2 !important;
        border-radius: 6px !important;
        box-shadow: none !important;
    }
    .delete-section-image img {
        width: 16px;
        height: 16px;
    }
    .uploadImageButton {
        position: static !important;
        float: none !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 38px !important;
        background-color: #EBF0FF !important;
        color: #5570F1 !important;
        border: 1px solid #E0E7FF !important;
        border-radius: 6px !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
        padding: 0 16px !important;
        box-shadow: none !important;
        white-space: nowrap !important;
    }
    .uploadImageButton img {
        width: 16px;
        height: 16px;
        margin-right: 8px;
    }

    /* MOBILE (< 768px): Section card stacked layout */
    @media (max-width: 767px) {
        .sf-section-card {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
        }
        .sf-section-card-head {
            width: 100% !important;
        }
        .sf-section-image-actions {
            width: 100% !important;
        }
        .sf-section-image-actions .previewBtn {
            flex: 1 1 auto !important;
            width: calc(100% - 46px) !important;
        }
        .sf-section-image-actions .delete-section-image {
            flex: 0 0 38px !important;
        }
        .sf-section-upload-actions {
            width: 100% !important;
        }
        .sf-section-upload-actions .uploadImageButton {
            width: 100% !important;
        }
    }

    /* TABLET & DESKTOP (>= 768px): Section card inline layout */
    @media (min-width: 768px) {
        .sf-section-card.has-image,
        .sf-section-card.no-image {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 12px !important;
            width: 100% !important;
        }
        .sf-section-card.has-image .sf-section-card-head,
        .sf-section-card.no-image .sf-section-card-head {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
        }
        .sf-section-card.has-image .sf-section-image-actions,
        .sf-section-card.no-image .sf-section-upload-actions {
            flex: 0 0 210px !important;
            width: 210px !important;
            height: 48px !important;
        }
        .sf-section-card.has-image .sf-section-image-actions .previewBtn {
            flex: 1 1 auto !important;
            width: auto !important;
            min-width: 0 !important;
        }
        .sf-section-card.has-image .sf-section-image-actions .delete-section-image {
            flex: 0 0 38px !important;
        }
        .sf-section-card.no-image .sf-section-upload-actions .uploadImageButton {
            width: 100% !important;
            min-width: 0 !important;
        }
    }
</style>


<!-- // @maulik @30082024 ##userpersona -->
<?php if (!$isSectionCreationAvailable) : ?>
    <style type="text/css">
        .section-add-div {
            pointer-events: none !important;
            background: lightgrey;
        }

        /* //@Maulik@25062024 - disable section list page buttons, delete button and old ui button for Approved or Pending Approval 1,2 status */
        .disable-section-buttons {
            background-color: gray;
            border: 1px solid gray;
            pointer-events: none !important;
        }

        /* end@maulik@25062024 */

        /* @Nilesh@19012026#responsive design */
        div.m-body{
            /* display: inherit; */
        }
        /* end */
    </style>
<?php endif; ?>
<!-- end@maulik@30082024 -->

<div class="m-content">
    <div class="row sf-section-toolbar">
        <?php 
         if (isset($_GET['backUrl']) && $_GET['backUrl']) {#it will redirect to Excel upload page //@gunjan@23052025
            $url_back = $_GET['backUrl']; 
        } 
        elseif ($is_sub_section_context && !empty($parent_section_id)) {
            //@mitesh@06072026#sub_section - Back from sub-section list returns to main section list
            $url_back = site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id;
        }
        else
        {
            if(isset($is_secondary_status) && $is_secondary_status == 1){
                $url_back = site_url().'admin/formviaform/secondary/form/list/'. $linked_main_form;
            }else{
                $url_back = site_url().'admin/formviaform/gui/flow';
            }
        } 
        ?>
      
        <div class="sf-top-btns-row">
            <a href="<?= htmlspecialchars((string) $url_back, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-white sf-btn-back">BACK</a>
            <?php if ($isEditIconAvailable) : ?>
                <?php if ($is_show == 0 || $is_information_show == 0) : ?>
                <a
                    href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $mainform_data->linked_main_form; ?>&screen=section_list"
                    class="btn btn-white sf-btn-flowy">
                    <img class="add_btns"
                        src="<?= base_url('assets/image_used/data-2.svg') ?>"
                        alt="icon">
                    FLOWY
                </a>
                <?php else : ?>
                <a
                    href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $fvf_main_form_id; ?>&screen=section_list"
                    class="btn btn-white sf-btn-flowy">
                    <img class="add_btns"
                        src="<?= base_url('assets/image_used/data-2.svg') ?>"
                        alt="icon">
                    FLOWY
                </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="sf-section-title">
            <h5><?= $mainform_data->fvf_main_form_name; ?></h5>
        </div>

        <div class="sf-view-controls-wrap">
            <?php if ($isViewControlsAvailable) : ?>
                <a
                    href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $fvf_main_form_id ?>?screen=section_list"
                    class="btn btn-white sf-btn-view-controls">
                    <img class="add_btns"
                        src="<?= base_url('assets/image_used/category.svg') ?>" alt="icon">
                    VIEW CONTROLS
                </a>
            <?php endif; ?>
        </div>
    </div>
            
    <?php if ($allowQuestionCreation) { ?>
    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12 sf-create-section-card">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Create New <?= $entity_label; ?>
                    </h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body" >
            <!--begin::Form-->
            <form id="createSectionForm" class="m-form m-form--fit" method="post" action="<?= site_url(); ?>admin/formviaform/main/sections-store" novalidate>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                <?php if ($is_sub_section_context && !empty($parent_section_id)) : ?>
                    <!-- //@mitesh@06072026#sub_section - Posted on sections-store to create child row under parent -->
                    <input type="hidden" name="parent_section_id" value="<?= (int) $parent_section_id; ?>">
                    <?php if (!empty($move_existing_questions)) : ?>
                    <!-- //@mitesh@06072026#sub_section - User confirmed moving existing main-section questions into first sub-section -->
                    <input type="hidden" name="move_existing_questions" value="1">
                    <?php endif; ?>
                <?php endif; ?>

                <div class="form-group mb-3">
                    <label for="fvf_section_name" class="form-label">
                        <?= $entity_label; ?> Name <span class="required-star text-danger">*</span>
                    </label>
                    <input id="fvf_section_name" placeholder="Enter <?= $entity_label; ?> Name" class="form-control m-input" type="text" value="" name="fvf_section_name" required>
                    <span class="section-name-error" id="fvf_section_name_error" hidden><?= $entity_label; ?> Name is required.</span>
                </div>

                <div class="sf-form-actions mb-3">
                    <!-- @Nilesh@01102026#CancelButton - Cancel button url replace - admin/global/question/tag/list -->
                    <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-secondary sf-btn-cancel">
                        Cancel
                    </a>
                    <button type="Submit" class="btn btn-success sf-btn-submit">
                        Submit
                    </button>
                </div>
            </form>
            <script type="text/javascript">
                (function () {
                    var form = document.getElementById('createSectionForm');
                    var input = document.getElementById('fvf_section_name');
                    var error = document.getElementById('fvf_section_name_error');
                    if (!form || !input || !error) {
                        return;
                    }

                    function showSectionNameError(isVisible) {
                        error.hidden = !isVisible;
                    }

                    input.addEventListener('input', function () {
                        if (input.value !== '') {
                            showSectionNameError(false);
                        }
                    });

                    form.addEventListener('submit', function (event) {
                        if (input.value !== '') {
                            showSectionNameError(false);
                            return;
                        }
                        event.preventDefault();
                        showSectionNameError(true);
                        input.focus();
                    });
                })();
            </script>
            <!--end::Form-->
        </div>
    </div>
    <?php } ?>

    <?php /*
    <div class="col-md-12 d-flex flex-column flex-md-row align-items-center justify-content-between">
        <!-- BACK Button (left) -->
        <!-- <a href="<?= site_url(); ?>admin/formviaform/gui/flow" class="btn btn-secondary mb-2 mb-md-0">BACK</a> -->
         <?php 
         if (isset($_GET['backUrl']) && $_GET['backUrl']) {#it will redirect to Excel upload page //@gunjan@23052025
            $url_back = $_GET['backUrl']; 
        } 
        else
        {
            $url_back = site_url().'admin/formviaform/gui/flow';
        }
         ?>
        <a href="<?= $url_back; ?>" class="btn btn-secondary mb-2 mb-md-0">BACK</a>

        <!-- Section Name (center) -->
        <!-- <h4 class="mx-auto mb-2 mb-md-0" style="color: darkblue;"><?= $mainform_data->fvf_main_form_name; ?></h4> -->

        <!-- Flowy and View Controls Buttons (right) -->
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
            <?php if ($isEditIconAvailable) : ?>
                <?php if ($is_show == 0 || $is_information_show == 0) : ?>
                <a href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $mainform_data->linked_main_form; ?>&screen=section_list" class="btn btn-primary mb-2 mb-md-0">Flowy</a>
                <?php else : ?>
                <a href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $fvf_main_form_id; ?>&screen=section_list" class="btn btn-primary mb-2 mb-md-0">Flowy</a>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($isViewControlsAvailable) : ?>
                <a href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $fvf_main_form_id ?>?screen=section_list" class="btn btn-primary ml-2 mb-md-0">View Controls</a>
            <?php endif; ?>
        </div>
    </div>
    */?>


    <!--  create section -->
    <?php /*
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row" style="padding-top: 19px;">
        <!-- @Maulik@09042024-old code is committed -->
        <div class="col-md-12">
            <!-- <?php $this->load->view("layout/flash_messages"); ?> -->
            <div class="m-portlet m-portlet--tab section-add-div">
                <form class="" method="post" action="<?= site_url(); ?>admin/formviaform/main/sections-store">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <input type="hidden" name="fvf_main_form_id" value="<?= $fvf_main_form_id; ?>">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-10">
                                <label class="form-label">Section Name<span id="alert">*</span></label>
                                <input class="form-control m-input" type="text" value="" name="fvf_section_name" required="">
                            </div>
                            <div class="col-2 section-name-button">
                                <button type="Submit" class="btn btn-success">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    */?>
    <!--  end -->

    <div class="row mb-0 p-3 bg-white ml-0 mr-0 mt-3 rounded-12 sf-twin-header-card">
        <div class="col-12 btn-twin-header pl-0 pr-0 sf-twin-header-scroll">
            <?php if ($isChangePreviewAvailable) : ?>
            <div class="btn-div">
                <a href="<?= site_url(); ?>admin/formviaform/main/field/orderchange/new/<?= $fvf_main_form_id; ?>" class="btn btn-twins disable-section-buttons-1">
                    Change Preview
                </a>
            </div>
            <?php endif; ?>
            <?php if ($is_show && $isSetupInfraNewAvailable) { ?>
            <div class="btn-div">
                <a href="<?= site_url(); ?>admin/formviaform/main/field/setup-infra/<?= $fvf_main_form_id; ?>" class="btn btn-twins disable-section-buttons-1">
                    Setup Infra
                </a>
            </div>
            <?php } ?>
            <?php if ($isExcelExportAvailable) { ?>
            <div class="btn-div">
                <a href="<?= site_url(); ?>admin/formviaform/main/field/export-excel/<?= $fvf_main_form_id; ?>" class="btn btn-twins disable-section-buttons-1">
                    Excel Export
                </a>
            </div>
            <?php } ?>
            <?php if ($isPDFExportAvailable) { ?>
            <div class="btn-div">
                <a href="<?= site_url(); ?>admin/formviaform/fields/pdf/<?= $fvf_main_form_id; ?>" class="btn btn-twins disable-section-buttons-1">
                    PDF Export
                </a>
            </div>
            <?php } ?>
            <?php if ($is_show && $isChecksheetGalaryAvailable) { ?>
                <div class="btn-div">
                    <a href="<?= site_url(); ?>admin/formviaform/main/checksheet-gallery/<?= $fvf_main_form_id; ?>" class="btn btn-twins disable-section-buttons-1">
                        Checksheet Gallery
                    </a>
                </div>
            <?php } ?>

            <?php if ($isChecksheetControlAvailable) { ?>
                <div class="btn-div">
                    <a href="<?= site_url(); ?>admin/formviaform/main/checksheet-control/<?= $fvf_main_form_id; ?>" class="btn btn-twins disable-section-buttons-1">
                        Checksheet Control
                    </a>
                </div>
            <?php } ?>

            <?php if ($isUploadExcelAvailable) { ?>
                <div class="btn-div">
                    <a href="<?= site_url(); ?>admin/formviaform/main/field/excel-upload/<?= $fvf_main_form_id; ?>?redirect=<?= urlencode($current_url); ?>" class="btn btn-twins disable-section-buttons-1">
                        Upload Excel
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Sections -->
    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12 sf-sections-portlet">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?= $is_sub_section_context ? 'Sub Sections' : 'Sections'; ?>
                        <?php if ($is_sub_section_context && !empty($parent_section_data->fvf_section_name)) : ?>
                            <small class="text-muted">(<?= $parent_section_data->fvf_section_name; ?>)</small>
                        <?php endif; ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="sf-section-list">
                    <?php foreach ($sections as $section) :
                        //@mitesh@06072026#sub_section - Row opens sub-section list when children exist; else unchanged section-details URL
                        $section_row_url = site_url('admin/formviaform/main/field/section-details/' . $fvf_main_form_id . '/' . $section->fvf_section_id);
                        if ($enable_sub_section && !$is_sub_section_context && !empty($section->sub_section_count)) {
                            $section_row_url = site_url('admin/formviaform/main/field/sections/' . $fvf_main_form_id . '/' . $section->fvf_section_id);
                        }
                    ?>
                    <?php 
                        $showSectionImageUploadOption = true;
                        $existingImage = ($showSectionImageUploadOption && $section->section_image) ? site_url(IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $this->module_id."/".$fvf_main_form_id."/".$section->fvf_section_id.'/'.$section->section_image) : false;
                    ?>
                    <div class="sf-section-card <?= $existingImage ? 'has-image' : 'no-image'; ?>">
                        <div class="sf-section-card-head">
                            <div class="sf-section-title-wrap">
                                <a href="<?= $section_row_url; ?>" class="sf-section-title-link">
                                    <img class="sf-section-badge-icon" src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" />
                                    <span><?= $section->fvf_section_name; ?></span>
                                </a>
                            </div>
                            <div class="dropdown sf-section-dropdown">
                                <a href="#" class="btn sf-dots-btn" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <?php if ($enable_sub_section && !$is_sub_section_context) : ?>
                                    <!-- //@mitesh@06072026#sub_section - 3-dot menu: navigate to sub-section list/create for this parent -->
                                    <a title="Add Sub Section" class="dropdown-item js-add-sub-section" href="<?= site_url('admin/formviaform/main/field/sections/' . $fvf_main_form_id . '/' . $section->fvf_section_id); ?>" data-sub-section-count="<?= (int) ($section->sub_section_count ?? 0); ?>" data-question-count="<?= (int) ($section->question_count ?? 0); ?>"><img src="<?= site_url(); ?>assets/image_used/Addicongray.svg?>" alt="Add Sub Section"> Add Sub Section </a>
                                    <?php endif; ?>
                                    <?php if ($isSectionSettingsAvailable) : ?>
                                    <a style="cursor: pointer;" title="Section Setting" class="dropdown-item showSettingPopup" data-section-id="<?= $section->fvf_section_id; ?>" data-toggle="modal" data-target="#exampleModal<?= $section->fvf_section_id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Section Setting"> Section Setting </a>
                                    <?php endif; ?>
                                    <?php if ($isSectionCloneAvailable && $allowQuestionCreation) : ?>
                                    <a title="Clone" class="dropdown-item cloneButton" href="<?= site_url(); ?>admin/formviaform/main/section/clone-section/<?= $section->fvf_section_id; ?>/<?= $mainform_data->fvf_main_form_id; ?>"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Clone"> Clone </a>
                                    <?php endif; ?>
                                    <?php if ($isSectionDeleteAvailable && $allowQuestionCreation) : ?>
                                    <a title="Delete" class="dropdown-item js-section-delete" href="<?= site_url(); ?>admin/formviaform/main/field/section-delete/<?= $section->fvf_section_id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if ($showSectionImageUploadOption) : ?>
                            <?php if ($existingImage) : ?>
                                <div class="sf-section-image-actions">
                                    <button title="View Image" type="button" onclick="showDetails('<?= $existingImage; ?>')" class="btn previewBtn">
                                        <img src="<?= site_url(); ?>assets/image_used/gallery.svg"> View Image
                                    </button>
                                    <a title="Remove section image" class="delete-section-image" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" href="javascript:void(0);">
                                        <img src="<?= site_url(); ?>assets/image_used/trash.svg" alt="Delete" class="deleteIcon ml-0">
                                    </a>
                                </div>
                            <?php else : ?>
                                <?php if ($allowQuestionCreation) : ?>
                                    <div class="sf-section-upload-actions">
                                        <button title="Upload Image" type="button" class="btn uploadImageButton" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>">
                                            <img src="<?= site_url(); ?>assets/image_used/Addicongray.svg"> Upload image
                                        </button>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            <input type="file" class="imageUploadInput" id="imageUploadInput_<?= $section->fvf_section_id ?>" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" style="display:none;" accept="image/*">
                        <?php endif; ?>
                    </div>

                        <!-- Modal -->
                        <div class="modal fade" id="config_model<?= $mainform_data->fvf_main_form_id; ?>_<?= $section->fvf_section_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Create Open Url</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        <form method="post" action="<?= site_url('admin/form_via_form/FormViaFormGuiController/updateFormStyle'); ?>">
                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            <input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id" value="<?= $mainform_data->fvf_main_form_id; ?>">
                                            <input type="hidden" name="fvf_section_id_<?= $section->fvf_section_id; ?>" id="fvf_section_id_<?= $section->fvf_section_id; ?>" value="<?= $section->fvf_section_id; ?>">

                                            <input type="hidden" name="userid" value="<?php echo $this->session->userdata("is_user_logged_in")['USER_ID']; ?>" id="userid">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group m-form__group ">
                                                        <label class="form-label " style="margin-right:15px;">Open Url : </label>
                                                        <div class="custom-control custom-checkbox pl-0">
                                                            <input type="checkbox" name="is_open_url" class="custom-control-input " onclick='handleClick(this,<?= $section->fvf_section_id; ?>);' id="open_url" <?= ($section->open_url_status == '1' ? 'checked' : ''); ?> style="opacity: 1;z-index: 100;margin-top: 10px;">
                                                        </div>

                                                    </div>
                                                    <span id="qrcode_<?= $mainform_data->fvf_main_form_id; ?>_<?= $section->fvf_section_id; ?>"> <?php
                                                                                                                                                    if ($section->open_url_status == '1') { ?> (For scanning click on the generated QR code)
                                                        <?php } ?></span>
                                                </div>
                                                <div class="col-md-6">
                                                    <?php $src = site_url() . '/uploads/qr_codes/openurlform/' . $section->fvf_main_form_id . '/' . $section->openurl_qr_code; ?>
                                                    <div class="form-group m-form__group ">
                                                        <div class="custom-control custom-checkbox pl-0">

                                                            <a id="hrefdata_<?= $section->fvf_section_id; ?>" target="_blank" rel="noopener noreferrer" <?php
                                                                                                                                if ($section->open_url_status == '1') { ?> style="display: block;" <?php } else { ?> style="display: none;" <?php } ?>>
                                                                <span style="margin-left: 67px;"><img style="height: 68px;width: 68px;" <?php
                                                                                                                                        if ($section->open_url_status == '1') { ?> src="<?php echo $src; ?>" onclick="window.open(this.src, '_blank');" style="cursor: pointer !important;" <?php } else { ?> <?php } ?> id="datasrc_<?= $section->fvf_section_id; ?>"></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 modal-footer">
                                                    <input type="hidden" id="datasrcnew_<?= $section->fvf_section_id; ?>" value="<?php echo $section->nc_form_open_url; ?>">
                                                    <p id="datacopy_<?= $section->fvf_section_id; ?>" onclick="copyText('<?= $section->fvf_section_id; ?>')" style="cursor:pointer;color:#5867dd;">
                                                        <?php
                                                        if ($section->open_url_status == '1') { ?>
                                                            Click here to copy open url
                                                        <?php } ?>
                                                    </p>
                                                    <!-- <a target="_blank" rel="noopener noreferrer" id="datasrcnew_<?= $section->fvf_section_id; ?>" style="cursor:pointer;">
                                                    Click to render open url
                                                    </a> -->
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- end -->
     
    <!-- @maulik@11072024 - section setting popup -->
    <div class="modal fade" id="sectionSettingsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document" style="max-width: 900px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        Section Setting
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="section_setting_div">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end -->
    <!-- Clone Confirmation Modal -->
    <div class="modal fade" id="cloneConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="cloneModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        Confirm Cloning
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            &times;
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="example-email-input" class="form-label">
                                        <h5>Are you sure you want to clone this section?</h5>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions text-left">
                            <div class="row">
                                <div class="col-12">
                                    <button type="button" class="btn btn-success" id="confirmClone">
                                        Yes, Clone It
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?php 
$this->load->view("layout/footer"); 
$this->load->view("layout/image_preview"); //@mitesh@23042025#SaveSectionImageNew
?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view('layout/cdn/toastr'); ?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!-- New Design Script -->
<script type="text/javascript">
    $(document).on('click', '.addSection', function() {
        var img_url = '<?= site_url(); ?>assets/image_used/';

        var data = $('#cloneSection .creationSection').clone();
        var section_no = $('.contentSection .creationSection:last').attr('id');
        var section_split = section_no.split('_');
        var numberAdd = section_split[1];
        var newNumb = parseInt(numberAdd) + 1;
        data.find('.innerElements').slice(1).remove();
        //data.find('input[type=radio]').attr('name', 'answer_type_'+newNumb+'_1');
        data.find('.sectionName').attr('name', 'section_id[' + newNumb + ']');
        data.find('.IsRepeatClass').attr('name', 'is_repeat_section[' + newNumb + ']');
        data.find('.IsHideClass').attr('name', 'is_hide_section[' + newNumb + ']');
        data.find('input[type=radio]').attr('name', 'answer_type[' + newNumb + '][1]');
        data.find('input[type=radio]').prop('checked', false);
        data.find('input[type=text]').val('');
        data.find('.questionName').attr('name', 'question_name[' + newNumb + '][1]');

        data.find('.displayInQR').attr('name', 'is_displayIn_QR[' + newNumb + '][1]');

        /*data.find('input[value=Radio]').parent().find('img').attr('src', img_url+'radio_blue.png');
        data.find('input[value=Dropdown]').parent().find('img').attr('src', img_url+'dropdown_blue.png');
        data.find('input[value=Number]').parent().find('img').attr('src', img_url+'Number_blue.png');
        data.find('input[value=Textbox]').parent().find('img').attr('src', img_url+'pen_blue.png');
        data.find('input[value=Scoring]').parent().find('img').attr('src', img_url+'Slider_Blue.png');
        data.find('input[value=Image]').parent().find('img').attr('src', img_url+'image_blue.png');
        data.find('input[value=Date]').parent().find('img').attr('src', img_url+'calendar_blue.png');
        data.find('input[value=Checkbox]').parent().find('img').attr('src', img_url+'checkbox_blue.png');*/

        $('.contentSection .creationSection:last').after(data);

        $('.contentSection .creationSection:last').attr('id', 'section_' + newNumb);
        $('.contentSection .creationSection:last').find('.innerElements').attr('id', 'innerElements_' + newNumb + '_1');
        $('.contentSection .creationSection:last').find('input[type=radio]').attr('name', 'answer_type[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('[value="DateTime"]').prop('checked', true);

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info"]').attr('name', 'question_info[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_info_2"]').attr('name', 'question_info_2[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="fvf_max_question_number"]').attr('name', 'fvf_max_question_number[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_mask"]').attr('name', 'question_mask[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('select[name="global_tag_id"]').attr('name', 'global_tag_id[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_nc"]').attr('name', 'question_nc[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_image"]').attr('name', 'question_image[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_critical_point_mapping"]').attr('name', 'is_critical_point_mapping[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_hide_question"]').attr('name', 'is_hide_question[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="show_external_view_flag"]').attr('name', 'show_external_view_flag[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="image_attachment"]').attr('name', 'image_attachment[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="image_attachment_mandatory"]').attr('name', 'image_attachment_mandatory[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_concern_question"]').attr('name', 'is_concern_question[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_rpn_question"]').attr('name', 'is_rpn_question[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_remark"]').attr('name', 'is_question_remark[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_number_value"]').attr('name', 'is_number_value[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_nc"]').attr('name', 'is_question_nc[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_improvement"]').attr('name', 'is_question_improvement[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_question_rnc"]').attr('name', 'is_question_rnc[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_task_completion_image_required"]').attr('name', 'is_task_completion_image_required[' + newNumb + '][1]');
        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="is_dynamic_completion_date"]').attr('name', 'is_dynamic_completion_date[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="question_nc[' + newNumb + '][1]"]').val('NC');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('select[name="esg_report_flag"]').attr('name', 'esg_report_flag[' + newNumb + '][1]');

        $('.contentSection .creationSection:last').find('.questionInformationPopup').find('input[name="esg_answer_formula"]').attr('name', 'esg_answer_formula[' + newNumb + '][1]');
    });
</script>
<!-- End -->

<script type="text/javascript">
    $('#fvf_form_main_question').select2();
    $('#fvf_form_main_image_question').select2({
        placeholder: "Select Question"
    });
    $("#nc_users").select2({
        placeholder: "Select User"
    });
    $("#nc_approvers").select2({
        placeholder: "Select User"
    });
    $("#global_tag_id_id").select2({
        placeholder: "Select Tag"
    });
    $("#nc_form_id").select2({
        placeholder: "Select NC form"
    });
</script>

<script type="text/javascript">
    $(function() {
        $("#is_display_resource").change(function() {
            var item = $(this);
            if (item.is(":checked")) {
                window.location.href = item.data("target") + "&value=1";
            } else {
                window.location.href = item.data("target") + "&value=0";
            }
        });
        $("#is_esg_form").change(function() {
            var item = $(this);
            if (item.is(":checked")) {
                window.location.href = item.data("target") + "&value=1";
            } else {
                window.location.href = item.data("target") + "&value=0";
            }
        });
        $("#is_hide_submit_btn").change(function() {
            var item = $(this);
            if (item.is(":checked")) {
                window.location.href = item.data("target") + "&value=1";
            } else {
                window.location.href = item.data("target") + "&value=0";
            }
        });
        $("#is_defaultans_accept").change(function() {
            var item = $(this);
            if (item.is(":checked")) {
                window.location.href = item.data("target") + "&value=1";
            } else {
                window.location.href = item.data("target") + "&value=0";
            }
        });
        $("#is_hide_disabled_subform").change(function() {
            var item = $(this);
            if (item.is(":checked")) {
                window.location.href = item.data("target") + "&value=1";
            } else {
                window.location.href = item.data("target") + "&value=0";
            }
        });
    });
</script>

<script type="text/javascript">
    function handleClick(data, fvf_section_id) {
        var status = data.checked;

        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var fvf_main_form_id = $("#fvf_main_form_id").val();

        var detail;
        var userId = $("#userid").val();

        var qrcode_url = '';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/form_via_form/FormViaFormGuiController/updateformStatusAction',
            data: {
                status: status,
                fvf_main_form_id: fvf_main_form_id,
                'csrf_token': csrf_token,
                userId: userId,
                fvf_section_id: fvf_section_id
            },
            success: function(data) {

                detail = JSON.parse(data);
                console.log(detail);
                if (detail.status) {

                    var newopenurl = detail.in_url
                    qrcode_url = site_url + 'uploads/qr_codes/openurlform/' + fvf_main_form_id + '/' + detail.qr_code_url;
                    $('#datasrc_' + fvf_section_id).attr('src', qrcode_url);
                    $('#datasrcnew_' + fvf_section_id).attr('value', newopenurl);
                    $('#hrefdata_' + fvf_section_id).attr('href', qrcode_url);
                    $('#hrefdata_' + fvf_section_id).css("display", "block");


                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).text('(For scanning click on the generated QR code)');
                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).css('display', 'block');

                    $('#datacopy_' + fvf_section_id).text('Click here to copy open url');
                    $('#datacopy_' + fvf_section_id).css("display", "block");

                } else {
                    qrcode_url = '';
                    $('#datasrc_' + fvf_section_id).attr('src', '');
                    $('#hrefdata_' + fvf_section_id).attr('href', '');
                    $('#datasrcnew_' + fvf_section_id).attr('value', '');
                    $('#hrefdata_' + fvf_section_id).css("display", "none");
                    $('#datacopy_' + fvf_section_id).css("display", "none");
                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).text('');
                    $('#qrcode_' + fvf_main_form_id + '_' + fvf_section_id).css('display', 'none');
                }
            }
        });
    }
</script>
<script type="text/javascript">
    function copyText(id) {

        var id = "#datasrcnew_" + id;

        var geturl = $(id).val();
        console.log(geturl);
        navigator.clipboard.writeText(geturl);
        toastr.success("Copied");
    }
</script>

<!-- @maulik@11072024 - section users dropdown select 2 issue -->
<script type="text/javascript">
    $(document).ready(function() {
        $('.showSettingPopup').click(function() {
            var section_id = $(this).data('section-id');
            var fvf_main_form_id = <?= $fvf_main_form_id; ?>;
            if (fvf_main_form_id) {
                $.ajax({
                    type: 'get',
                    url: site_url + 'admin/form_via_form/FormViaFormMainQuestionController/viewSectionSettings',
                    data: {
                        fvf_main_form_id: fvf_main_form_id,
                        section_id: section_id
                    },
                    success: function(response) {
                        $(".section_setting_div").html(response);
                        $("#sectionSettingsModal").modal('toggle');
                    }
                });
            }
        });
    });
</script>
<!-- end -->
<!-- #CloneSection - @maulik@15072024 - section clone -->
<script type="text/javascript">
    function escapeSfStatusText(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function showSfStatusPopup(options) {
        var tone = options.tone || 'warning';
        var isSuccess = tone === 'success';
        var iconClass = isSuccess ? 'is-enable' : 'is-disable';
        var icon = isSuccess ? '&#10003;' : '&#9888;';
        var confirmColor = options.confirmColor;
        if (!confirmColor) {
            if (isSuccess) {
                confirmColor = '#10b981';
            } else if (tone === 'delete') {
                confirmColor = '#ef4444';
            } else if (tone === 'confirm') {
                confirmColor = '#1E6BAD';
            } else {
                confirmColor = '#f59e0b';
            }
        }
        var popupHtml = '<div class="sf-status-popup">'
            + '<div class="sf-status-popup__icon ' + iconClass + '">' + icon + '</div>'
            + '<span class="sf-status-popup__badge ' + iconClass + '">' + escapeSfStatusText(options.badge) + '</span>'
            + '<h3 class="sf-status-popup__title">' + escapeSfStatusText(options.title) + '</h3>'
            + '<p class="sf-status-popup__text">' + escapeSfStatusText(options.text) + '</p>'
            + '</div>';
        var popupClass = 'sf-status-swal sf-status-swal-confirm';
        if (isSuccess) {
            popupClass += ' sf-status-swal-result';
        }
        return Swal.fire({
            html: popupHtml,
            showCancelButton: options.showCancel === true,
            confirmButtonText: options.confirmText || 'OK',
            cancelButtonText: options.cancelText || 'Cancel',
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            allowEscapeKey: options.allowEscapeKey === true,
            focusConfirm: false,
            customClass: { popup: popupClass }
        });
    }

    function sfStatusAccepted(result) {
        return !!(result && (result.isConfirmed || result.value));
    }

    function showSectionImageResult(data, fallbackMessage) {
        if (data && data.success) {
            showSfStatusPopup({
                tone: 'success',
                badge: 'Section Image',
                title: 'Success',
                text: data.message,
                confirmText: 'OK'
            }).then(function (result) {
                if (sfStatusAccepted(result)) {
                    window.location.reload();
                }
            });
            return;
        }
        showSfStatusPopup({
            tone: 'warning',
            badge: 'Section Image',
            title: 'Error',
            text: (data && data.message) ? data.message : fallbackMessage,
            confirmText: 'OK',
            confirmColor: '#ef4444'
        });
    }

    $(document).ready(function() {
        var cloneUrl = '';

        $(document).on('click', '.cloneButton', function(e) {
            e.preventDefault();
            cloneUrl = $(this).attr('href');
            showSfStatusPopup({
                tone: 'confirm',
                badge: 'Clone',
                title: 'Are you sure?',
                text: 'Are you sure you want to clone this section?',
                showCancel: true,
                confirmText: 'Yes, Clone It',
                cancelText: 'No',
                confirmColor: '#1E6BAD'
            }).then(function (result) {
                if (!sfStatusAccepted(result)) {
                    return;
                }
                $('#loading_ajax').show();
                window.location.href = cloneUrl;
            });
        });

        $(document).on('click', '.js-section-delete', function(e) {
            e.preventDefault();
            var deleteUrl = $(this).attr('href');
            showSfStatusPopup({
                tone: 'delete',
                badge: 'Delete',
                title: 'Are you sure?',
                text: 'Are you sure want to delete?',
                showCancel: true,
                confirmText: 'OK',
                cancelText: 'Cancel',
                confirmColor: '#ef4444'
            }).then(function (result) {
                if (sfStatusAccepted(result)) {
                    window.location.href = deleteUrl;
                }
            });
        });

        $('#confirmClone').on('click', function() {
            $('#cloneConfirmationModal').modal('hide'); // Hide the modal
            $('#loading_ajax').show(); // Show the loading indicator
            window.location.href = cloneUrl; // Proceed with the cloning
        });

        // Trigger file input click when button is clicked -- @mitesh@23042025#SaveSectionImageNew
        $('.uploadImageButton').on('click', function () {
            var sectionId = $(this).data('section-id');
            $('#imageUploadInput_' + sectionId).click();
        });

        // Handle file input change and do AJAX upload -- @mitesh@23042025#SaveSectionImageNew
        $('.imageUploadInput').on('change', function () {
            var sectionId = $(this).data('section-id');
            var formId = $(this).data('form-id');
            var file = this.files[0];

            if (file) {
                var formData = new FormData();
                formData.append('section_image', file);
                formData.append('section_id', sectionId);
                formData.append('form_id', formId);

                $('#loading_ajax').show();
                $.ajax({
                    url: "<?= site_url(); ?>admin/formviaform/main/section/upload-section-image",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        $('#loading_ajax').hide();
                        try {
                            var data = JSON.parse(response);
                            showSectionImageResult(data, 'Invalid response from server.');
                        } catch (e) {
                            showSectionImageResult(null, 'Invalid response from server.');
                        }
                    },
                    error: function () {
                        $('#loading_ajax').hide();
                        showSectionImageResult(null, 'An error occurred while uploading the image.');
                    },
                    complete: function () {
                        $('#loading_ajax').hide();
                    }
                });
            }
        });

        // @mitesh@23042025#SaveSectionImageNew
        $('.delete-section-image').on('click', function (e) {
            e.preventDefault();

            showSfStatusPopup({
                tone: 'delete',
                badge: 'Section Image',
                title: 'Are you sure?',
                text: 'You want to remove this section image!',
                showCancel: true,
                confirmText: 'Yes, remove it!',
                cancelText: 'Cancel',
                confirmColor: '#ef4444'
            }).then((result) => {
                if (sfStatusAccepted(result)) {
                    
                    var sectionId = $(this).data('section-id');
                    var formId = $(this).data('form-id');

                    var formData = new FormData();
                    formData.append('section_id', sectionId);
                    formData.append('form_id', formId);

                    $.ajax({
                        url: "<?= site_url(); ?>admin/formviaform/main/section/delete-section-image",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            try {
                                var data = JSON.parse(response);
                                showSectionImageResult(data, 'Invalid response from server.');
                            } catch (e) {
                                showSectionImageResult(null, 'Invalid response from server.');
                            }
                        },
                        error: function () {
                            showSectionImageResult(null, 'An error occurred while uploading the image.');
                        }
                    });
                }
            });
        });
    });

    $(window).on('load', function() {
        $('#loading_ajax').hide();
    });

    //@mitesh@06072026#sub_section - Confirm before first sub-section when main section already has questions (view-controls swal style)
    function showMoveQuestionsConfirmSwal() {
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon is-disable">&#9888;</div>'
            + '  <span class="sf-status-popup__badge is-disable">Sub Section</span>'
            + '  <h3 class="sf-status-popup__title">Move Existing Questions?</h3>'
            + '  <p class="sf-status-popup__text">This section already contains questions. If you proceed, a sub section will be created and all existing questions from this section will be moved into it. Do you want to continue?</p>'
            + '</div>';

        return Swal.fire({
            html: popupHtml,
            showCancelButton: true,
            confirmButtonText: 'Yes, Create Sub Section',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#0f4b7e',
            cancelButtonColor: '#94a3b8',
            allowOutsideClick: false,
            focusConfirm: false,
            customClass: {
                popup: 'sf-status-swal sf-status-swal-confirm'
            }
        });
    }

    $(document).on('click', '.js-add-sub-section', function(e) {
        var $link = $(this);
        var subSectionCount = parseInt($link.data('sub-section-count') || 0, 10);
        var questionCount = parseInt($link.data('question-count') || 0, 10);
        var targetUrl = $link.attr('href');

        if (subSectionCount === 0 && questionCount > 0) {
            e.preventDefault();
            showMoveQuestionsConfirmSwal().then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = targetUrl + (targetUrl.indexOf('?') >= 0 ? '&' : '?') + 'move_questions=1';
                }
            });
        }
    });
</script>
<!-- end -->