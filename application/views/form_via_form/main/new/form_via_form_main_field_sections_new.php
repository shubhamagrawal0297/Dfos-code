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
    .section_btns {
        text-align: left;
        font-size: 16px;
        /*        width: 90%;*/
        width: 87%;
    }

    .section-name-button {
        margin-top: 2.2rem;
    }

    select.m-select2 {
        opacity: 1;
    }

    /* The Modal (background) */
    .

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
      
        <div class="col-12 col-md-4 order-1 order-md-2 sf-section-title">
            <h5 style="text-align: center;color: #45464E;margin-bottom: 6px; word-break: break-all;margin-top: 10px;"> <?= $mainform_data->fvf_main_form_name; ?></h5>
        </div>
        <div class="col-3 col-md-4 order-2 order-md-1 sf-section-actions">
            <a href="<?= htmlspecialchars((string) $url_back, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-white float-left mb-2" style="width: 75px;"> Back </a>
            <?php if ($isEditIconAvailable) : ?>
                <?php if ($is_show == 0 || $is_information_show == 0) : ?>
                <a
                    href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $mainform_data->linked_main_form; ?>&screen=section_list"
                    class="btn btn-white ml-3 mb-2" style="width: 94px;">
                    <img class="add_btns"
                        src="<?= base_url('assets/image_used/data-2.svg') ?>"
                        alt="icon">
                    Flowy
                </a>
                <?php else : ?>
                <a
                    href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?= $fvf_main_form_id; ?>&screen=section_list"
                    class="btn btn-white  ml-3 mb-2" style="width: 94px;">
                    <img class="add_btns"
                        src="<?= base_url('assets/image_used/data-2.svg') ?>"
                        alt="icon">
                    Flowy
                </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="col-9 col-md-4 order-3 order-md-3 sf-section-actions">
            <?php if ($isViewControlsAvailable) : ?>
                <a
                    href="<?= site_url(); ?>admin/formviaform/gui/flow-new/view-controls/<?= $fvf_main_form_id ?>?screen=section_list"
                    class="btn btn-white float-right mb-2 sf-section-btn--wide" style="width: 160px;">
                    <img class="add_btns"
                        src="<?= base_url('assets/image_used/category.svg') ?>" alt="icon">
                    View Controls
                </a>
            <?php endif; ?>
        </div>

        
    </div>
            
    <?php if ($allowQuestionCreation) { ?>
    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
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
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form id="createSectionForm" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/formviaform/main/sections-store" novalidate>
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

                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="example-email-input" class="form-label">
                                    <?= $entity_label; ?> Name <span class="required-star">*</span>
                                </label>
                                <input id="fvf_section_name" placeholder="Enter <?= $entity_label; ?> Name" class="form-control m-input" type="text" value="" name="fvf_section_name" required>
                                <span class="section-name-error" id="fvf_section_name_error" hidden><?= $entity_label; ?> Name is required.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <!-- @Nilesh@01102026#CancelButton - Cancel button url replace - admin/global/question/tag/list -->
                                <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/<?= $fvf_main_form_id; ?>" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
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

    <div class="row mb-0 p-4 bg-white ml-0 mr-0 mt-20">
        <div class="col-md-12 btn-twin-header pl-0 pr-0" style="overflow-y: auto;">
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
            <?php /*if ($is_show && $isSetupInfraNewAvailable) { ?>
            <div class="btn-div">
                <a href="<?= site_url(); ?>admin/formviaform/main/field/setup-infra-new/<?= $fvf_main_form_id; ?>" class="btn btn-twins disable-section-buttons-1">
                    Setup Infra New
                </a>
            </div>
            <?php }*/ ?>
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
    <div class="m-portlet m-portlet--mobile bg-white mt-4 rounded-12">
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
            <?php /*
            <div class="col-12 row mb-2">
                <div>

                    <!-- // @maulik @30082024 ##userpersona -->
                    <!-- @kiran@240902024 - $is_show removed -->

                    <!-- @mitesh@26062025
                    All button are now independent of Section & Question Creation
                    Earlier logic is that if Section & Question Creation is On then visible button will clickable 
                    This is now removed and If button is visible then it will clickable and if button checkbox form user persona is unchecked then it will not visible 
                    To do this i have renamed the class "disable-section-buttons" with "disable-section-buttons-1"
                    -->
                    <?php if ($isChangePreviewAvailable) : ?>
                        <!-- <a href="<?= site_url(); ?>admin/formviaform/main/field/orderchange/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons">Change Preview</a> -->
                        <!-- @maulik@05092024 - ##Changepreviewnew design -  new design for change preview -->
                        <a href="<?= site_url(); ?>admin/formviaform/main/field/orderchange/new/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons-1">Change Preview</a>
                    <?php endif; ?>


                    <?php if ($is_show && $isSetupInfraNewAvailable) { ?>
                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/setup-infra/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons-1">Setup Infra</a>
                    <?php } ?>

                    <?php if ($is_show && $isSetupInfraNewAvailable) { ?>
                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/setup-infra-new/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons-1">Setup Infra New</a>
                    <?php } ?>

                    <?php if ($isExcelExportAvailable) { ?>
                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/export-excel/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons-1">Excel Export</a>
                    <?php } ?>

                    <?php if ($isPDFExportAvailable) { ?>
                        <!-- @kiran pdf question sections -->
                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/fields/pdf/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons-1">PDF Export</a>
                    <?php } ?>

                    <?php if ($is_show && $isChecksheetGalaryAvailable) { ?>
                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/checksheet-gallery/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons-1">Checksheet Gallery</a>
                    <?php } ?>

                    <?php if ($isChecksheetControlAvailable) { ?>
                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/checksheet-control/<?= $fvf_main_form_id; ?>" class="btn btn-primary disable-section-buttons-1">Checksheet Control</a>
                    <?php } ?>

                    <?php if ($isUploadExcelAvailable) { ?>
                        <!-- @pravesh @12062024 @upload excel -->
                        &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/excel-upload/<?= $fvf_main_form_id; ?>?redirect=<?= urlencode($current_url); ?>" class="btn btn-primary disable-section-buttons-1">Upload Excel</a>
                    <?php } ?>
                    <!-- end@maulik -->
                </div>
            </div>
            */?>

            <div class="m-portlet__body">
                <div class="row col-md-12 sf-section-list" style="overflow-y: auto;">
                    <?php foreach ($sections as $section) :
                        //@mitesh@06072026#sub_section - Row opens sub-section list when children exist; else unchanged section-details URL
                        $section_row_url = site_url('admin/formviaform/main/field/section-details/' . $fvf_main_form_id . '/' . $section->fvf_section_id);
                        if ($enable_sub_section && !$is_sub_section_context && !empty($section->sub_section_count)) {
                            $section_row_url = site_url('admin/formviaform/main/field/sections/' . $fvf_main_form_id . '/' . $section->fvf_section_id);
                        }
                    ?>
                        <div class="m-accordion m-accordion--default sf-section-card" style="width: 100%; display: inline-block">
                            <div class="m-accordion__item" style="display: inline-block; width: 80%; float: left;">
                                <div class="m-accordion__item-head">
                                    <span class="m-accordion__item-title">
                                        <!-- @mitesh@20052026#QuestionScreenNewUICompulsory -->
                                        <a href="<?= $section_row_url; ?>">
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 1618873294.svg" /> <?= $section->fvf_section_name; ?>
                                        </a>
                                    </span>
                                    <span class="comp_txt">
                                        <div class="dropdown mt-2" style="display: flex; gap: 10px;">
                                        
                                            <!-- @kiran@27012026#conditionalsectionopen - add section questions button -->
                                            <!-- <a href="<?= site_url(); ?>admin/form_via_form/v3/FormQuestionCreateController/create_question/<?= $section->fvf_main_form_id; ?>/<?= $section->fvf_section_id; ?>" 
                                            class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-2 w-100 py-2" style="gap:5px;background:#E9ECF8;color:black;border: 1px solid lightgrey;">
                                                <img src="<?= site_url(); ?>assets/image_used/Addicongray.svg" alt="Add" width="16" height="16">
                                                <span class="fw-medium">Add Question</span>
                                            </a> -->
                                            <!-- end@kiran -->

                                            <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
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
                                                <a title="Delete" class="dropdown-item" onclick="return confirm('Are you sure want to delete?')" href="<?= site_url(); ?>admin/formviaform/main/field/section-delete/<?= $section->fvf_section_id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </span>
                                </div>
                            </div>
                            <?php 
                            // start@mitesh@23042025#SaveSectionImageNew
                            $showSectionImageUploadOption = true;
                            if ($showSectionImageUploadOption) : 
                                $existingImage = $section->section_image ? site_url(IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $this->module_id."/".$fvf_main_form_id."/".$section->fvf_section_id.'/'.$section->section_image) : false; 

                                if($existingImage) { ?>
                                    <!-- <div style="position: relative; display: inline-block;margin-left:5px">
                                        <a href="javascript:void(0);" class="delete-section-image" title="Remove section image" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>"
                                            style="position: absolute; top: -6px; right: -8px; background: #fff; border-radius: 50%; padding: 0px 4px; color: red; font-weight: bold; text-decoration: none; border: 1px solid #ccc;">
                                            &times;
                                        </a>
                                        <img title="Click here to preview" onclick="showDetails('<?= $existingImage; ?>')"  class="m-2 ml-3" style="cursor:pointer" width="20px" src="<?= $existingImage ?>" alt="">
                                    </div> -->
                                    <button title="View Image" type="button" onclick="showDetails('<?= $existingImage; ?>')" class="btn hidden mt-3 previewBtn"><img src="<?=site_url();?>assets/image_used/gallery.svg" style="margin-right: 8px;"> View Image </button>
                                    <a title="Remove section image" class="delete-section-image" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" href="javascript:void(0);"><img src="<?= site_url(); ?>assets/image_used/trash.svg?>" alt="Delete" class="deleteIcon ml-0"> </a>
                                <?php } else { ?>
                                    <?php if ($allowQuestionCreation) { ?>
                                    <button title="Upload Image" type="button" class="btn hidden mt-3 uploadImageButton" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>"><img src="<?=site_url();?>assets/image_used/Addicongray.svg" width="16px" style="margin-right: 8px;">Upload image</button>
                                    <?php } ?>
                                <?php } ?>
                                <input type="file" class="imageUploadInput" id="imageUploadInput_<?= $section->fvf_section_id ?>" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" style="display:none;" accept="image/*">
                                <?php 
                            endif;    
                            ?> 
                            
                        </div>
                        <?php /*
                        <div class="col-12 row">
                            <a href="<?= site_url(); ?>admin/formviaform/main/field/section-details/<?= $fvf_main_form_id; ?>/<?= $section->fvf_section_id; ?>" class="btn btn-block btn-secondary mb-2 section_btns" style="word-break: break-word; white-space: normal;"><?= $section->fvf_section_name; ?></a>

                            <!-- &nbsp;<a href="<?= site_url(); ?>admin/formviaform/main/field/section-details/new/<?= $fvf_main_form_id; ?>/<?= $section->fvf_section_id; ?>" class="btn mb-2 btn-info hide-controls">Old UI</a> -->
                            <!-- // @maulik @30082024 ##userpersona -->
                            <?php if ($isSectionSettingsAvailable) : ?>
                                <a class="ml-2  showSettingPopup" data-section-id="<?= $section->fvf_section_id; ?>" data-toggle="modal" data-target="#exampleModal<?= $section->fvf_section_id; ?>"> <i class="fa fa-cog  editIcon mt-2" style="color: #0f4b7e"></i> </a>
                            <?php endif; ?>

                            <?php if ($isSectionDeleteAvailable) : ?>
                                <a href="<?= site_url(); ?>admin/formviaform/main/field/section-delete/<?= $section->fvf_section_id; ?>" onclick="return confirm('Are you sure want to delete?')" class="ml-2 "><i class="fa fa-trash-o editIcon mt-2"></i></a>&nbsp;&nbsp;
                            <?php endif; ?>
                            <!-- #SectionClone - @maulik@15072024 -->
                            <!-- <a href="<?= site_url(); ?>admin/formviaform/main/section/clone-section/<?= $section->fvf_section_id; ?>/<?= $mainform_data->fvf_main_form_id; ?>" class="ml-2 " id="cloneButton"><i class="fa fa-regular fa-clone" style="scale: 1.2;margin-top:11px;"></i></a> -->

                            <?php if ($isSectionCloneAvailable) : ?>
                                <a href="<?= site_url(); ?>admin/formviaform/main/section/clone-section/<?= $section->fvf_section_id; ?>/<?= $mainform_data->fvf_main_form_id; ?>" class="ml-2  cloneButton">
                                    <i class="fa fa-regular fa-clone" style="scale: 1.2;margin-top:11px;"></i>
                                </a>
                            <?php endif; ?>

                            <?php
                            // start@mitesh@23042025#SaveSectionImageNew
                            $showSectionImageUploadOption = true;
                            if ($showSectionImageUploadOption) :
                            $existingImage = $section->section_image ? site_url(IMAGES_UPLOAD_DISPLAY_PATH .'form_via_form/section_images/'. $this->module_id."/".$fvf_main_form_id."/".$section->fvf_section_id.'/'.$section->section_image) : false;                                        
                            ?>
                                    <?php
                                    if($existingImage)
                                    {
                                        ?>
                                        <div style="position: relative; display: inline-block;margin-left:5px">
                                            <!-- Delete Icon -->
                                            <a href="javascript:void(0);" class="delete-section-image" title="Remove section image" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>"
                                                style="position: absolute; top: -6px; right: -8px; background: #fff; border-radius: 50%; padding: 0px 4px; color: red; font-weight: bold; text-decoration: none; border: 1px solid #ccc;">
                                                &times;
                                            </a>

                                            <!-- Image -->
                                            <img title="Click here to preview" onclick="showDetails('<?= $existingImage; ?>')"  class="m-2 ml-3" style="cursor:pointer" width="20px" src="<?= $existingImage ?>" alt="">
                                        </div>
                                        <?php
                                    }
                                    else
                                    {
                                        ?>
                                            <button type="button" class="uploadImageButton ml-2" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" style="background: none; border: none;">
                                            <i class="fa fa-image ml-2" style="scale: 1.3;margin-bottom:11px;cursor:pointer"></i>
                                        <?php
                                    }                                            
                                    ?> 
                                </button>
                                <input type="file" class="imageUploadInput" id="imageUploadInput_<?= $section->fvf_section_id ?>" data-section-id="<?= $section->fvf_section_id ?>" data-form-id="<?= $mainform_data->fvf_main_form_id ?>" style="display:none;" accept="image/*">
                            <?php endif; //end@mitesh@23042025#SaveSectionImageNew?>

                            <!-- end@maulik -->
                            <!-- <a href="javascript:void(0);" data-toggle="modal" data-target="#config_model<?= $mainform_data->fvf_main_form_id; ?>_<?= $section->fvf_section_id; ?>" class="ml-2" style="font-size: 19px;color: black;cursor: pointer;" title="Create Open Url" ><i class="fa fa-cog mt-2" style="font-size: 1.6rem;" aria-hidden="true"></i></a> -->
                        </div>
                        */?>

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
<style>
    @media (max-width: 767px) {
        .sf-section-toolbar {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            width: 100%;
            max-width: 100%;
            margin-left: 0;
            margin-right: 0;
        }
        .sf-section-toolbar > .sf-section-title {
            grid-column: 1 / -1;
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            padding-left: 0;
            padding-right: 0;
        }
        .sf-section-toolbar > .sf-section-actions {
            display: contents;
        }
        .sf-section-toolbar .btn {
            width: 100% !important;
            height: auto !important;
            min-height: 38px;
            float: none !important;
            margin: 0 !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: normal;
        }
        .sf-section-toolbar .sf-section-btn--wide {
            grid-column: 1 / -1;
        }
        .sf-section-list {
            width: 100% !important;
            max-width: 100%;
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 0;
            padding-right: 0;
            overflow-x: hidden;
        }
        .sf-section-card {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            width: 100% !important;
            margin: 0 0 14px !important;
            float: none !important;
        }
        .sf-section-card > .m-accordion__item {
            display: block !important;
            float: none !important;
            width: 100% !important;
            margin: 0 !important;
        }
        .sf-section-card .previewBtn,
        .sf-section-card .uploadImageButton {
            position: static !important;
            float: none !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: flex-start;
            flex: 1 1 auto;
            width: auto !important;
            max-width: calc(100% - 52px);
            min-width: 0;
            height: 40px !important;
            margin: 0 !important;
            box-sizing: border-box;
        }
        .sf-section-card .uploadImageButton {
            max-width: 100%;
            width: 100% !important;
        }
        .sf-section-card .delete-section-image {
            float: none !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            flex: 0 0 40px;
            width: 40px !important;
            height: 40px !important;
            margin: 0 !important;
        }
    }
    @media screen and (min-width: 320px) and (max-width: 750px) {
       .btn-twin-header{
            overflow-y: auto;
       }
       .uploadImageButton{
            position: relative;
            width: 155px;
       }
       .uploadImageButton{
            margin-top: 0px !important;
            margin-bottom: 16px;
       }
    }
</style>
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
    // $(document).ready(function() {
    //     $('#cloneButton').on('click', function(e) {
    //         e.preventDefault(); // Prevent the default action

    //         $('#loading_ajax').show();
    //         // $("#loading_ajax").css("display", "block");
    //         // $("#loading_ajax").html("<span style='position: fixed;margin-top: 26%;margin-left: 36%;width: 100%;height: 100%;top: 0;bottom: 0;color: white;'>Please wait for a few minutes. We are cloning your checksheet. <br/>Please do not perform any other activity until the cloning process is complete.</span>");
    //         window.location.href = $(this).attr('href');
    //     });
    // });

    $(document).ready(function() {
        var cloneUrl = '';

        // $('.cloneButton').on('click', function(e) {
        $(document).on('click', '.cloneButton', function(e) {
            e.preventDefault();
            cloneUrl = $(this).attr('href');
            $('#cloneConfirmationModal').modal('show'); // Show the confirmation modal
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

                $.ajax({
                    url: "<?= site_url(); ?>admin/formviaform/main/section/upload-section-image",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        try {
                            var data = JSON.parse(response);
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: data.message,
                                    allowOutsideClick: false,
                                    allowEscapeKey: false
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload();
                                    }
                                });

                                // Optionally update UI or image preview here
                            } else {
                                swal.fire(data.message)
                            }
                        } catch (e) {
                            swal.fire('Invalid response from server.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                        swal.fire('An error occurred while uploading the image.');
                    }
                });
            }
        });

        // @mitesh@23042025#SaveSectionImageNew
        $('.delete-section-image').on('click', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to remove this section image!",
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    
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
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Success',
                                        text: data.message,
                                        allowOutsideClick: false,
                                        allowEscapeKey: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.reload();
                                        }
                                    });

                                } else {
                                    swal.fire(data.message)
                                }
                            } catch (e) {
                                swal.fire('Invalid response from server.');
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(error);
                            swal.fire('An error occurred while uploading the image.');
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