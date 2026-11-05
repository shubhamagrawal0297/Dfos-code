<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$current_url = current_url(); // @maulik@23092024- ##backURL
//@mitesh@16092026#MismatchPqcsViewReport - keep query (e.g. reference_form_id) for Back
if (!empty($_SERVER['QUERY_STRING'])) {
    $current_url .= '?' . $_SERVER['QUERY_STRING'];
}
// @maulik @30082024 ##userpersona
$isCloneAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_list',
    "access_level_slug" => 'workflow_list_clone'
));
$isViewIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_list',
    "access_level_slug" => 'workflow_list_view'
));
$isScheduleIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_list',
    "access_level_slug" => 'workflow_list_schedule'
));
$isAddNewWorkflowAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_list',
    "access_level_slug" => 'workflow_list_add_workflow'
));
$isAllScheduleAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_list',
    "access_level_slug" => 'workflow_list_allschedules'
));
$isViewControlsAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_list',
    "access_level_slug" => 'workflow_list_view_controls'
));
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'workflow_list',
    "access_level_slug" => 'workflow_list_edit'
));

//@mitesh@04042025#RemarkDynamicLabel
$remarkDynamicName = $this->Sitefunction->dynamicLabelWithDisplay(
    array(
        'labelKey' => 'label_clone_remark',
        'module_id' => $this->module_id
    )
);
                            
// end@maulik
$this->load->view("layout/header");
?>

<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/fvf_gui_modern_ui.css">
<style type="text/css">

    .hidden {
        visibility: hidden;
    }

    /* Prevent blue header flash before DataTable/modern styles apply */
    .sf-flow-page #sample_1 > thead,
    .sf-flow-page #sample_1 thead th,
    .sf-flow-page .dataTables_scrollHead thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border-color: #e2e8f0 !important;
    }

    /* DataTables scroll — header follows body on horizontal scroll (scrollX) */
    .sf-flow-page .dataTables_scrollHead {
        background: #fff;
        overflow: hidden !important;
    }

    .sf-flow-page .dataTables_scrollHead table {
        margin-bottom: 0 !important;
    }

    .sf-flow-page .dataTables_scrollBody {
        border-bottom: 1px solid #e2e8f0;
        overflow-x: auto !important;
        overflow-y: auto !important;
    }

    /* Skeleton row loading — only thing visible until first DataTable draw */
    .sf-flow-table-area--loading .sf-flow-table-skeleton {
        display: block;
    }

    .sf-flow-table-area--loading #sample_1,
    .sf-flow-table-area--loading #sample_1_wrapper,
    .sf-flow-table-area--loading .dataTables_wrapper {
        visibility: hidden !important;
        position: absolute !important;
        width: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        pointer-events: none;
    }

    /* //@mitesh@17072026#sortLoaderSkeleton - ASC/DESC dropdown must not peek out while skeleton rows are shown */
    .sf-flow-table-area--loading .sf-flow-sort-host {
        visibility: hidden !important;
        position: absolute !important;
        width: 0 !important;
        height: 0 !important;
        overflow: hidden !important;
        pointer-events: none;
    }

    .sf-flow-table-skeleton {
        display: none;
        padding: 20px;
        min-height: 320px;
        background: #fff;
    }

    .sf-flow-table-skeleton__row {
        height: 48px;
        margin-bottom: 10px;
        border-radius: 6px;
        background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
        background-size: 200% 100%;
        animation: sf-flow-shimmer 1.4s ease-in-out infinite;
    }

    .sf-flow-table-skeleton__row:last-child {
        margin-bottom: 0;
    }

    @keyframes sf-flow-shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* @kiran@22012025#checksheetclonenewkiran */
    .select2-container {
        z-index: 2000 !important; /* Ensure it's above modal */
    }
    .select2-dropdown {
        display: block !important;
        visibility: visible !important;
    }
    /* End */

    .action_btn {
        display: initial !important;
        background: rgba(239, 239, 239) !important;
        margin-right: 5px;
    }

    /* .action_btn>i {
        color: #74777b !important;
    } */

    table.dataTable tbody th,
    table.dataTable tbody td {
        /* padding: 12px 10px !important; */
    }

    .editIcon,
    .deleteIcon,
    .qrcodeBtn {
        font-size: 16px !important;
        margin-left: 0px !important;
    }

    #sample_1 tbody td,
    #sample_2 tbody td {
        max-width: 400px;
        text-align: left;
    }

    .subformsDiv {
        border: 2px solid lightgray;
        padding: 9px;
        margin: 8px 0;
    }

    /* #sample_1 tbody td {
        max-width: 580px !important;
        white-space: normal;
    } */

    .d-flex {
        display: inline-flex;
    }

    select.form-control:not([size]):not([multiple]) {
        height: calc(2.55rem + 3px) !important;
    }

    .sort-option {
        /* display: flex; */
        /* position: relative; */
        /* left: 17rem; */
        /* top: 47px; */
        z-index: 95;
    }

    /* design start by pravesh for rename of form name edit functionality */
    .form_name_edit,
    .form_remark_edit {
        /* float: right; */
        font-weight: bold;
        font-size: 16px;
        /* position: relative; */
    }

    .form_name_edit:hover,
    .form_remark_edit:hover {
        cursor: pointer;
    }

    .fa-close {
        font-size: 21px;
        color: white !important;
        line-height: 26px;
        border-radius: 100%;
        background: red;
        width: 25px;
    }

    .fa-check {
        font-size: 21px;
        color: white !important;
        line-height: 26px;
        border-radius: 100%;
        background: #1f73bc;
        width: 25px;
    }

    .d-flex1 a {
        color: #1B7EBC;
        width: 315px;
        /* @maulik@07112024 */
        /*overflow: auto;*/
        text-align: justify;
    }

    .addbuttons,
    .addRemarkbuttons {
        float: right;
        position: absolute;
        margin-left: 41px;
        margin-top: -26px;
    }

    .addRemarkbuttons {
        float: right;
        position: relative;
        padding-left: 24px;
        margin-top: -22px;
    }

    .f_name_val,
    .f_remark_val {
        float: left;
        line-height: 36px;
        font-weight: 900;
        font-size: 13px;
        margin-top: -7px;
    }

    /* for clone module */
    .row1 {
        background: #c7c9e2;
        height: 29px;
    }

    .close {
        float: right;
        font-size: 2.0rem;
        font-weight: 700;
        margin-right: 6px;
        line-height: 1;
        color: #555a73;
        text-shadow: 0 1px 0 #fff;
    }

    .close:hover {
        color: #555a73;
    }

    .modal-content-560width {
        width: 560px;
    }

    .clone-text,
    .clonning_checksheet_name,
    .form-check-label,
    .select_option,
    .remark,
    .clone_destination {
        font-size: 15px;
        font-family: sans-serif;
        font-weight: 550;
    }

    .display_version {
        width: 72px !important;
        display: flex;
        font-weight: 900;
    }

    .sf-flow-page .select2-dropdown--above {
        top: auto !important;
    }

    .sf-flow-page .select2-container .select2-container--default.select2-container--open {
        position: absolute;
        top: auto !important;
        left: auto !important;
    }

    .creation {
        transform: scale(1.1);
    }

    .select_error,
    .remark_error,.assignuser_error {
        color: red;
        margin-top: 3px;
    }

    .sf-clone-users-note {
        font-size: 12px;
        color: #6c757d;
        margin-top: 8px;
        line-height: 1.45;
    }

    #sample_1 tbody div.d-flex {
        /* scale: 0.8; */
    }

    /* .select2-container {
        width: 110px !important;
    } */
    #sort_order {
        width: 180px !important;
        padding: 9.5px 8px !important;
    }

    /* @maulik@29102024 - ## datatable default record selection dropdown added */
    .dt-buttons {
        margin-left: 10px !important;
    }

    /* @maulik@19122024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }

    /* @maulik@20122024 */
    .sent-master {
        text-align: center !important;
        font-size: 16px;
    }

    /* table.dataTable thead th,
    table.dataTable thead td {
        padding: 10px 18px;
        border-bottom: 1px solid #111;
        background: rgb(17, 28, 49) !important;
        color: #fff;
    } */
    /* table.dataTable thead .sorting {
        background-image: url(../images/sort_both.png) !important;
    } */
    /* .dataTables_wrapper.no-footer div.dataTables_scrollHead table.dataTable, .dataTables_wrapper.no-footer div.dataTables_scrollBody>table
    {
        border-bottom: 1px solid #111 !important;
    } */

    /* design ends by pravesh for rename of form name edit functionality */
    .btn.btn-white{
        width: 175px;
        height: 38px;
    }
    .dt-buttons{
        right: 0 !important;
    }
    .dt-buttons > button{
        margin-right: 0 !important;
    }
    .btn-status{
        width: auto !important;
    }
    th:nth-child(3),td:nth-child(3){ min-width: 200px !important; max-width: 200px !important; }
    .longContentColumn { width: 200px;}
    .remarkLongContentColumn{ width: 100px;}
    /* th:nth-child(6),td:nth-child(6){ min-width: 150px !important; max-width: 150px !important; }
    td:nth-child(6) .longContentColumn { width: 120px;} */


    .rowCheckbox {
		transform: scale(1.5); /* Increase size */
		margin: 5px; /* Add some spacing */
	}

    /* @Nilesh@16012026#-responsive new design  */
    /* This will cover mobile (like iPhone 14 Pro Max) up to Tablet */
    @media screen and (min-width: 320px) and (max-width: 750px) {
        .button-div {
            display: flex !important;
            flex-wrap: wrap !important;
        }

        /* .dataTables_wrapper .dataTables_filter input{
            width: calc(25vw) !important;
        } */

        div.dt-buttons{
            float: right !important;
        }
    }
    /* end */
</style>

<div class="m-content sf-flow-page">

    <div class="sf-flow-toolbar sf-flow-toolbar--loading" id="sf_flow_toolbar">
        <div class="sf-flow-toolbar__card">
            <div id="sf_flow_toolbar_skeleton" class="sf-flow-toolbar-skeleton" aria-hidden="true">
                <div class="sf-flow-toolbar-skeleton__left">
                    <div class="sf-flow-toolbar-skeleton__btn"></div>
                    <div class="sf-flow-toolbar-skeleton__btn"></div>
                    <div class="sf-flow-toolbar-skeleton__btn sf-flow-toolbar-skeleton__btn--sm"></div>
                </div>
                <div class="sf-flow-toolbar-skeleton__right">
                    <div class="sf-flow-toolbar-skeleton__btn sf-flow-toolbar-skeleton__btn--md"></div>
                    <div class="sf-flow-toolbar-skeleton__btn sf-flow-toolbar-skeleton__btn--md"></div>
                </div>
            </div>
            <div class="sf-flow-toolbar__top sf-flow-toolbar__content">
                <div class="sf-flow-toolbar__left">
                    <?php if (isset($_GET['reference_form_id']) > 0) {
                        $refvar = 1; ?>
                            <a href="<?= site_url('admin/formviaform/gui/flow'); ?>" class="sf-action-btn hidden">Back</a>
                    <?php } 
                        else {
                        $refvar = 0;
                    } ?>
                    <?php if ($refvar == 0) { ?>
                        <?php if ($isAllScheduleAvailable) : ?>
                            <a href="<?= site_url('admin/formviaform/schedules-all'); ?>" class="sf-action-btn hidden"><img src="<?=site_url();?>/assets/image_used/note.svg" alt=""><span>All-Schedules</span></a>
                        <?php endif; ?>
                        <?php if ($isAddNewWorkflowAvailable) : ?>
                            <a href="<?= site_url('admin/formviaform/gui/flow/create/new'); ?>" class="sf-action-btn hidden"><img src="<?=site_url();?>/assets/image_used/Group 1182.svg" alt=""><span>Create New flow</span></a>
                        <?php endif; ?>
                    <?php } ?>
                </div>
                <?php if (!empty($workflow_buttons)) : ?>
                    <div class="sf-flow-toolbar__right button-div">
                        <?php foreach ($workflow_buttons as $workflow_button) : ?>
                            <?php
                            if ($workflow_button->button_url_type == 2) :
                            ?>
                                <a href='javascript:void(0)' data-id="<?= $workflow_button->modules_url_id ?>" class="sf-action-btn hidden btn-dynamic botApibutton"><img src="<?=site_url();?>/assets/image_used/document-text-active.svg" alt=""><span><?= $workflow_button->title ?></span></a>
                            <?php elseif ($workflow_button->disp_new_tab == 2) : ?>
                                <a href='javascript:void(0)' data-url="<?= $workflow_button->url ?>" class="sf-action-btn hidden btn-dynamic api-button"><img src="<?=site_url();?>/assets/image_used/document-text-active.svg" alt=""><span><?= $workflow_button->title ?></span></a>
                            <?php else : ?>
                                <a href='<?= $workflow_button->url ?>' class="sf-action-btn hidden" <?= $workflow_button->disp_new_tab == 1 ? 'target="_blank" rel="noopener"' : '' ?>><img src="<?=site_url();?>/assets/image_used/document-text-active.svg" alt=""><span><?= $workflow_button->title ?></span></a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row">
		<div class="col-md-12">
            <!-- bg-white -->
			<div class="m-portlet m-portlet--mobile  rounded-12">
				<!-- <div class="m-portlet__head bg-white">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title" style="width:100%;">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
                                Workflow
							</h3>
						</div>
					</div>
				</div> -->
                <?php $this->load->view("layout/flash_messages"); ?>
                <?php
                $uploadExcelTitle = "Upload Excel";
                $hideColumns = false;
                $hideSecondaryFormsColumn = false;
                $isMismatchPqcs = !empty($is_mismatch_pqcs);
                if($_SERVER['HTTP_HOST'] == HERO_URL && $moduleDepartment == 2){ // PQCS
                    $uploadExcelTitle = "Upload PQCS";
                    $hideColumns = true;
                    $hideSecondaryFormsColumn = true;
                }
                $uploadColumnTitle = $isMismatchPqcs ? "View Report" : $uploadExcelTitle;
                ?>
                <div class="m-portlet__body sf-flow-table-area sf-flow-table-area--loading" id="sf_flow_table_container">
                    <div class="sf-flow-sort-host hidden" aria-hidden="true">
                        <div class="sort-option sf-flow-sort">
                            <select class="m-input form-control" id="sort_order">
                                <option value="asc" selected>ASC</option>
                                <option value="desc">DESC</option>
                            </select>
                        </div>
                    </div>
                    <div id="sf_flow_table_skeleton" class="sf-flow-table-skeleton" aria-hidden="true">
                        <div class="sf-flow-table-skeleton__row"></div>
                        <div class="sf-flow-table-skeleton__row"></div>
                        <div class="sf-flow-table-skeleton__row"></div>
                        <div class="sf-flow-table-skeleton__row"></div>
                        <div class="sf-flow-table-skeleton__row"></div>
                        <div class="sf-flow-table-skeleton__row"></div>
                        <div class="sf-flow-table-skeleton__row"></div>
                        <div class="sf-flow-table-skeleton__row"></div>
                    </div>
                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>
                                    <div class="sf-id-cell sf-id-cell--head">
                                        <?php if ($isEditIconAvailable) { ?>
                                        <div class="m-checkbox-list">
                                            <label class="m-checkbox m-checkbox--brand">    
                                                <input type="checkbox" class="checkAll rowCheckbox" id="checkAll" rel="" />
                                                <span></span>
                                            </label>
                                        </div>
                                        <?php } ?>
                                        <span class="sf-id-cell__label">ID</span>
                                    </div>
                                </th>
                                <th>Controls</th>
                                <th>Form Name</th>
                                <th>Qr code</th>
                                <th>Workflow Status</th> <!-- @pravesh@24052024 - Workflow Update status  -->
                                <th>Version</th>
                                <th><?=$remarkDynamicName->label_name?$remarkDynamicName->label_name:'Clone Remark';?></th>
                                <th>Secondary-Forms</th>
                                <th>Information-Form</th> <!--//@kiran@23052024#informationForm -->
                                <th><?=$uploadColumnTitle?></th> <!--@pravesh@12062024 - Upload excel -->
                                <th>Assigned Users</th>
                                <th>Approvers</th>
                                <?php if ($user_role == 2) : ?><!--  @maulik@20122024 -- ## show only to company admin -->
                                    <th>Send To Master</th> <!-- @Maulik@18122024 -##issendtomaster -->
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="sub_form_model" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="exampleModalLabel">
                    Sub Forms
                </h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="sub_form_model_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary hidden" data-dismiss="modal">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="secondary_form_model" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="exampleModalLabel">
                    Secondary Forms
                </h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m-portlet__body">
                    <div class="secondary_form_model_div">

                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <!-- <button type="Submit" class="btn btn-success remarkSubmissionbtn">Submit</button> -->
                                <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                                <button type="button" class="btn btn-secondary hidden" style="color:#3BA8FE;background-color:#DAEEFF;border-color: #DAEEFF;" data-dismiss="modal">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- @maulik@17102024 - ##workflowassignusers -->
<div class="modal fade sf-user-modal" id="users_mainform_model" role="dialog" aria-labelledby="modal_title" aria-hidden="true" data-mode="assign">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content sf-user-modal__content">
            <div class="modal-header sf-user-modal__header">
                <div class="sf-user-modal__header-inner">
                    <div class="sf-user-modal__icon" id="modal_icon">
                        <img src="<?= site_url(); ?>assets/image_used/Manage.svg" width="22" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-user-modal__title" id="modal_title">Assign Users</h3>
                        <p class="sf-user-modal__subtitle" id="modal_subtitle">Select users to assign to this main form</p>
                    </div>
                </div>
                <button type="button" class="close sf-user-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-user-modal__body">
                <div class="users_mainform_model_div"></div>
            </div>
        </div>
    </div>
</div> 


<!-- Clone checksheet modal -->
<!-- @pravesh@29052024 - Version Control in Workflow Listing -->
<div class="modal hide fade sf-clone-modal" role="dialog" aria-labelledby="clone_chesheet_modal" aria-hidden="true" id="clone_chesheet_modal" data-backdrop="static" data-keyboard="false" aria-modal="true">
    <div class="modal-dialog modal-md" style="margin-top: 40px;">
        <form action="<?= site_url('admin/formviaform/form/clone-checksheet'); ?>" method="post" id="versionCopy">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <div class="modal-content modal-content-560width sf-clone-modal__content">
                <div class="modal-header sf-clone-modal__header">
                    <div class="sf-clone-modal__header-inner">
                        <div class="sf-clone-modal__icon">
                            <img src="<?= site_url(); ?>assets/image_used/document-copy-gray.svg" width="22" alt="">
                        </div>
                        <div class="sf-clone-modal__header-text">
                            <h3 class="modal-title sf-clone-modal__title">
                                <span class="clonning_checksheet_name"></span>
                            </h3>
                            <p class="sf-clone-modal__subtitle">Cloning of the complete workflow</p>
                        </div>
                    </div>
                    <button type="button" class="close sf-clone-modal__close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body sf-clone-modal__body">
                    <div class="sf-clone-modal__card">
                        <div class="m-portlet__body">
                            <input type="hidden" name="form_id">
                            <p class="clone-text">Cloning of the complete workflow</p>
                            <div class="mt-4">
                                <div class="container form-check create_new_version">
                                    <input class="form-check-input creation" onClick="_create_version_copy()" type="radio" name="clone_type" id="create_new_type_version" value="create_new_type_version" checked>
                                    <label class="form-check-label normal_status_label" for="create_new_type_version">
                                        Create a new version
                                    </label>
                                    <label class="form-check-label rejected_status_label" for="create_new_type_version" style="display:none">
                                        Create a new version <small class="text-danger">(Previous version is Rejected so you cannot create new version)</small>
                                    </label>
                                </div>
                                <div class="container form-check create_copy">
                                    <input class="form-check-input creation" onClick="_create_version_copy()" type="radio" name="clone_type" id="create_a_copy" value="create_a_copy">
                                    <label class="form-check-label" for="create_a_copy">
                                        Create a copy
                                    </label>
                                </div>
                                <?php if ($user_role == 5) : ?>
                                    <div class="form-group mt-4 selectOptionFD">
                                        <label for="select_option" class="select_option">Select Option<span style="color:red;">*</span></label>
                                        <select class="form-control" name="select_option" id="select_option" style="width:100%">
                                            <option value="0">Select Option</option>
                                            <option value="without_question">Without Questions</option>
                                        </select>
                                        <div class="select_error"></div>
                                    </div>
                                    <div class="form-group mt-1 destinationFD" style="display:none;">
                                        <label for="clone_destination" class="clone_destination">Destination</label>
                                        <select class="form-control" name="clone_destination" id="clone_destination" style="width:100%">
                                            <option value="" disabled selected>Select Destination</option>
                                            <?php foreach ($moduleData as $mData) { ?>
                                                <option value="<?= $mData->module_id ?>" <?= $mData->module_id == $currentModuleId ? 'selected' : '' ?>>#<?= $mData->module_id ?> - <?= $mData->module_name ?></option>
                                            <?php  }  ?>
                                        </select>
                                    </div>
                                <?php elseif ($user_role == 2 || $user_role == 7) : ?>
                                    <div class="form-group mt-4 selectOptionFD">
                                        <label for="select_option" class="select_option">Select Option<span style="color:red;">*</span></label>
                                        <select class="form-control" name="select_option" id="select_option" style="width:100%">
                                            <option value="0">Select Option</option>
                                            <option value="with_question">With Questions</option>
                                            <option value="without_question">Without Questions</option>
                                        </select>
                                        <div class="select_error"></div>
                                    </div>
                                    <div class="form-group mt-1 destinationFD" style="display:none;">
                                        <label for="clone_destination" class="clone_destination">Destination</label>
                                        <select class="form-control" name="clone_destination" id="clone_destination" style="width:100%">
                                            <option value="" disabled selected>Select Destination</option>
                                            <?php foreach ($moduleData as $mData) { ?>
                                                <option value="<?= $mData->module_id ?>" <?= $mData->module_id == $currentModuleId ? 'selected' : '' ?>>#<?= $mData->module_id ?> - <?= $mData->module_name ?></option>
                                            <?php  }  ?>
                                        </select>
                                    </div>
                                <?php endif; ?>

                                <div class="clone_assigneduserdiv" style="display:none;">
                                    <div class="form-group mt-4 sf-clone-users-section">
                                        <div class="sf-clone-users-head">
                                            <label for="clone_assigned_users" class="clone_assigned_users">Assign Users</label>
                                            <div class="sf-clone-select-all">
                                                <div class="m-checkbox-list">
                                                    <label class="m-checkbox m-checkbox--brand">
                                                        <input type="checkbox" id="selectAllUsers">
                                                        <span></span>
                                                        Select All Users
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <select class="form-control" name="clone_assigned_users[]" id="clone_assigned_users" style="width:100%" multiple>
                                        </select>
                                        <p class="sf-clone-users-note">
                                            If the workflow&rsquo;s current assigned users and IF block users already belong to the destination module, they will be kept. Otherwise, the users you select here will be applied to both assigned users and IF block users on the cloned workflow.
                                        </p>
                                        <div class="assignuser_error"></div>
                                    </div>
                                </div>
                                <div class="remarkFD">
                                    <label class="form-group remark" for="remark"> <?=$remarkDynamicName->label_name?$remarkDynamicName->label_name:'Clone Remark';?> <span style="color:red;">*</span></label>
                                    <textarea class="form-control" rows="2" name="remark" id="remark"></textarea>
                                    <div class="remark_error"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="sf-clone-modal__footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="Submit" class="btn btn-success">Clone</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!--/ Clone checksheet modal -->

<!--@gunjan@009072024 - Edit Form Name modal -->
<div class="modal hide fade sf-formname-modal" role="dialog" aria-labelledby="edit_formName_modal" aria-hidden="true" id="edit_formName_modal">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/form-edit.svg" width="20" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-formname-modal__title">
                            <span class="clonning_checksheet_name">Edit Form Name</span>
                        </h3>
                        <p class="sf-formname-modal__subtitle">Update the main form display name</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-formname-modal__body">
                <form method="post" id="form_name_edit">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="form_id">
                    <div class="sf-formname-modal__field">
                        <label class="clone-text" for="formName">Form Name</label>
                        <input type="text" class="form-control m-input" name="formName" id="formName" placeholder="Enter form name">
                        <input type="hidden" name="formId" id="formId">
                        <div class="remark_error"></div>
                    </div>
                    <div class="sf-formname-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success continue1">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--/ Edit Form Name modal -->

<!--@nilesh@25072025 - Edit Form remark modal -->
<div class="modal hide fade sf-formname-modal" role="dialog" aria-labelledby="edit_formremark_modal" aria-hidden="true" id="edit_formremark_modal">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content sf-formname-modal__content">
            <div class="modal-header sf-formname-modal__header">
                <div class="sf-formname-modal__header-inner">
                    <div class="sf-formname-modal__icon">
                        <img src="<?= site_url(); ?>assets/image_used/form-edit.svg" width="20" alt="">
                    </div>
                    <div>
                        <h3 class="modal-title sf-formname-modal__title">
                            <span class="clonning_checksheet_name">Edit Form Remark</span>
                        </h3>
                        <p class="sf-formname-modal__subtitle">Update the clone remark for this form</p>
                    </div>
                </div>
                <button type="button" class="close sf-formname-modal__close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body sf-formname-modal__body">
                <form method="post" id="form_remark_edit">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <div class="sf-formname-modal__field">
                        <label class="clone-text" for="formRemark">Form Clone Remark</label>
                        <textarea class="form-control m-input" name="formRemark" id="formRemark" rows="3" placeholder="Enter clone remark"></textarea>
                        <input type="hidden" name="formRemarkId" id="formRemarkId">
                        <div class="remark_error"></div>
                    </div>
                    <div class="sf-formname-modal__footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success remarkSubmissionbtn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--/ Edit Form Remark modal -->


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<style>
    /* Override global #sample_1_filter img rules from newDesignJsCss.php */
    .sf-flow-page .sf-flow-table-area {
        --sf-flow-row-gutter: 12px;
    }

    .sf-flow-page .sf-flow-table-area .dataTables_wrapper > .d-flex {
        padding-left: var(--sf-flow-row-gutter) !important;
    }

    .sf-flow-page .sf-flow-search-group {
        flex-wrap: nowrap !important;
    }

    .sf-flow-page .sf-flow-search-group #sample_1_filter,
    .sf-flow-page .sf-flow-search-group .dataTables_filter {
        width: auto !important;
        float: none !important;
    }

    .sf-flow-page #sample_1_filter label {
        position: relative !important;
        display: block !important;
        width: 100%;
        max-width: 320px;
        margin-bottom: 0 !important;
    }

    .sf-flow-page .sf-flow-search-group #sample_1_filter label {
        width: auto !important;
        max-width: none !important;
    }

    .sf-flow-page #sample_1_filter img {
        display: none !important;
    }

    .sf-flow-page #sample_1_filter input[type="search"] {
        box-sizing: border-box !important;
        width: 100% !important;
        min-width: 260px !important;
        height: 40px !important;
        padding: 0 16px 0 48px !important;
        margin-left: 0 !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 10px !important;
        background-color: #fff !important;
        background-image: url("<?= site_url(); ?>assets/image_used/Search.svg") !important;
        background-repeat: no-repeat !important;
        background-position: 16px center !important;
        background-size: 16px 16px !important;
        font-size: 14px !important;
        color: #1f2937 !important;
    }

    .sf-flow-page #sample_1_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }

    .sf-flow-page #sample_1_filter input[type="search"]:focus {
        outline: none;
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    /* Fit scroll body inside viewport so horizontal scrollbar is visible on load */
    .sf-flow-page #sf_flow_table_container .sf-flow-table-main {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .sf-flow-page #sf_flow_table_container .sf-dt-table-panel {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .sf-flow-page #sf_flow_table_container .sf-dt-table-panel .dataTables_scroll {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
    }

    .sf-flow-page #sf_flow_table_container .sf-dt-table-panel .dataTables_scrollBody {
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: auto !important;
        overflow-y: auto !important;
    }
</style>

<style>
    /* @Nilesh@16012026#-responsive new design  */
    /* This will cover mobile (like iPhone 14 Pro Max) up to Tablet */
    @media screen and (min-width: 320px) and (max-width: 750px) {
        #sort_order {
            width: 85px !important;
        }
        .button-div {
            display: flex !important;
            flex-wrap: wrap !important;
        }

        /* .dataTables_wrapper .dataTables_filter input{
            width: calc(25vw) !important;
        } */

        div.dt-buttons{
            float: right !important;
            margin-bottom: 10px;
            /* margin-top: 0.5em; */
        }
        .modal-content-560width {
            width: 390px !important;
        }
        #sample_1_wrapper{
            margin-top: 0px;
        }
        #sample_1_filter{
            margin-top: 2px;
        }
    }
    /* end */
</style>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
    function mountSfFlowSortBesideSearch() {
        var $filter = $('#sample_1_filter');
        var $sort = $('.sf-flow-sort');
        if (!$filter.length || !$sort.length || $sort.data('sf-mounted')) {
            return;
        }

        var $searchGroup = $('<div class="sf-flow-search-group"></div>');
        $filter.before($searchGroup);
        $searchGroup.append($filter);
        $searchGroup.append($sort);
        $sort.closest('.sf-flow-sort-host').removeAttr('aria-hidden');
        $sort.data('sf-mounted', true);

        var sortOrderCookie = getCookie('sort_order_cookie');
        if (sortOrderCookie) {
            $('#sort_order').val(sortOrderCookie);
        }
        if (!$('#sort_order').hasClass('select2-hidden-accessible')) {
            $('#sort_order').select2({
                minimumResultsForSearch: Infinity,
                width: '100px'
            });
        }
    }

    function wrapSfDataTableFooter(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scroll = $wrapper.children('.dataTables_scroll').first();
        if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
            $scroll.wrap('<div class="sf-dt-table-panel"></div>');
        }

        var $main = $wrapper.children('.sf-flow-table-main').first();
        if (!$main.length) {
            $main = $('<div class="sf-flow-table-main"></div>');
            $wrapper.prepend($main);
        }

        $wrapper.children('.d-flex').appendTo($main);
        $wrapper.children('.sf-dt-table-panel').appendTo($main);

        var $footer = $wrapper.children('.sf-dt-footer').first();
        if (!$footer.length) {
            $footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
            $wrapper.append($footer);
        }

        var $meta = $footer.children('.sf-dt-footer__meta').first();
        if (!$meta.length) {
            $meta = $('<div class="sf-dt-footer__meta"></div>');
            $footer.prepend($meta);
        }

        $wrapper.children('.dataTables_length').appendTo($meta);
        $wrapper.children('.dataTables_info').appendTo($meta);
        $wrapper.children('.dataTables_paginate').appendTo($footer);

        $wrapper.find('.dataTables_processing').appendTo($main.find('.sf-dt-table-panel').first().length
            ? $main.find('.sf-dt-table-panel').first()
            : $main);
    }

    var sfFlowTableSkeletonHidden = false;
    var sfFlowTableLastScrollY = null;
    var sfFlowTableLayoutSyncTimer = null;

    function syncSfFlowTableHorizontalScroll(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scrollBody = $wrapper.find('.dataTables_scrollBody');
        var $scrollHead = $wrapper.find('.dataTables_scrollHead');

        if (!$scrollBody.length || !$scrollHead.length) {
            return;
        }

        $scrollHead.scrollLeft($scrollBody.scrollLeft());

        $scrollBody.off('scroll.sfFlowSync').on('scroll.sfFlowSync', function() {
            $scrollHead.scrollLeft(this.scrollLeft);
        });
    }

    function getTableScrollY() {
        var viewportBottom = $(window).scrollTop() + window.innerHeight;
        var pageBottomPadding = 24;
        var sectionGap = 18;

        if ($('#sf_flow_table_container').hasClass('sf-flow-table-area--loading')) {
            var containerTop = $('#sf_flow_table_container').offset();
            containerTop = containerTop ? containerTop.top : 200;
            return Math.max(200, viewportBottom - containerTop - 180) + 'px';
        }

        if (!$.fn.DataTable.isDataTable('#sample_1')) {
            return Math.max(200, viewportBottom - 400) + 'px';
        }

        var $wrapper = $('#sample_1').closest('.dataTables_wrapper');
        var $scrollHead = $wrapper.find('.dataTables_scrollHead');
        var $footer = $wrapper.children('.sf-dt-footer');
        var scrollBodyTop;

        if ($scrollHead.length && $scrollHead.is(':visible')) {
            scrollBodyTop = $scrollHead.offset().top + $scrollHead.outerHeight(true);
        } else {
            var $searchRow = $wrapper.find('.sf-flow-table-main > .d-flex').first();
            scrollBodyTop = $searchRow.length
                ? $searchRow.offset().top + $searchRow.outerHeight(true)
                : $wrapper.offset().top;
        }

        var footerHeight = ($footer.length && $footer.is(':visible')) ? $footer.outerHeight(true) : 76;
        var available = viewportBottom - scrollBodyTop - footerHeight - sectionGap - pageBottomPadding;

        return Math.max(200, Math.floor(available)) + 'px';
    }

    function applySfFlowTableScrollHeight() {
        if (!$.fn.DataTable.isDataTable('#sample_1')) {
            return;
        }

        var height = getTableScrollY();
        if (sfFlowTableLastScrollY === height) {
            return;
        }
        sfFlowTableLastScrollY = height;

        var table = $('#sample_1').DataTable();
        var settings = table.settings()[0];
        var $scrollBody = $();

        if (settings && settings.oScroll) {
            settings.oScroll.sY = height;
        }

        if (settings && settings.nScrollBody) {
            $scrollBody = $(settings.nScrollBody);
        }
        if (!$scrollBody.length) {
            $scrollBody = $('#sample_1_wrapper .dataTables_scrollBody');
        }

        if ($scrollBody.length) {
            $scrollBody.css({
                maxHeight: height,
                height: height,
                overflowX: 'auto',
                overflowY: 'auto'
            });
            void $scrollBody[0].offsetHeight;
        }

        if (settings && settings.oApi && typeof settings.oApi._fnScrollDraw === 'function') {
            settings.oApi._fnScrollDraw(settings);
        }
    }

    function syncSfFlowTableLayout(adjustColumns) {
        if (!$.fn.DataTable.isDataTable('#sample_1')) {
            return;
        }

        wrapSfDataTableFooter('#sample_1');
        applySfFlowTableScrollHeight();
        if (adjustColumns) {
            $('#sample_1').DataTable().columns.adjust();
        }
        syncSfFlowTableHorizontalScroll('#sample_1');
    }

    function scheduleSfFlowTableLayoutSync(delayMs) {
        delayMs = (typeof delayMs === 'number') ? delayMs : 150;

        if (sfFlowTableLayoutSyncTimer) {
            window.clearTimeout(sfFlowTableLayoutSyncTimer);
        }

        sfFlowTableLayoutSyncTimer = window.setTimeout(function() {
            sfFlowTableLayoutSyncTimer = null;
            syncSfFlowTableLayout(true);
        }, delayMs);
    }

    function hideSfFlowTableSkeleton() {
        if (sfFlowTableSkeletonHidden) {
            return;
        }
        sfFlowTableSkeletonHidden = true;
        $('#sf_flow_toolbar_skeleton').remove();
        $('#sf_flow_toolbar').removeClass('sf-flow-toolbar--loading');
        $('#sf_flow_table_skeleton').remove();
        $('#sf_flow_table_container').removeClass('sf-flow-table-area--loading');
        window.requestAnimationFrame(function() {
            syncSfFlowTableLayout(true);
        });
    }

    //@mitesh@05102026#CloneNameQuote - Keep apostrophes and quotes out of inline JavaScript
    function escapeCloneAttr(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\r\n|\r|\n/g, '&#10;');
    }

    let dataTable;
    let base_url = "<?= site_url(); ?>";
    $(document).ready(function() {
        //@mitesh@17072026#sortLoaderSkeleton - Keep ASC/DESC sort host hidden during skeleton load; it becomes visible after mount beside search (post first draw)
        $('.hidden').not('.sf-flow-sort-host').css('visibility', 'visible');

        $('#select_option').select2({
            dropdownParent: $('#clone_chesheet_modal')
        });

        //@mitesh@12052025#clone_workflow_selectAllUsers Handle Select All checkbox click
        $('#selectAllUsers').on('change', function() {
            if (this.checked) {
                // Select all options
                const allValues = $('#clone_assigned_users option').map(function() {
                    return $(this).val();
                }).get();

                $('#clone_assigned_users').val(allValues).trigger('change');
            } else {
                // Deselect all options
                $('#clone_assigned_users').val(null).trigger('change');
            }
        });

        var refvar = '<?= $refvar; ?>';
        $('.destinationFD').css("display", "none"); // @maulik@24062024
        // $(document).on('change', "#select_option", function() {
        //     $(".select_error").html("");
        //     if (this.value == 'without_question') {
        //         $(".destinationFD").css('display', 'none');
        //     } else {
        //         $(".destinationFD").css('display', 'block');

        //     }
        // });
        //@pravesh@31052024 - Check validation of select option 
        //#M2806@maulik@28062024 - mendatory cahnge done for normal admin and company admin
        // #M0107@maulik@01072024 - clone based on user role changes 
        $("#versionCopy").submit(function() {
            var cloneType = $('input[name="clone_type"]:checked').val();
            //@pravesh@06062024 - Remark to be mandatory
            remark_value = $("#remark").val();

            //@kiran@29042025 - select option error on submit
            var $selectOption = $("#select_option"); // Get the jQuery object for visibility check// Check if select_option is visible before validatingvar 
            isSelectVisible = $selectOption.is(":visible") && $selectOption.css("display") !== "none";
            //end

            _selectOPT = $("#select_option").val();
            if (cloneType == 'create_new_type_version') {
                if (isSelectVisible && _selectOPT == 0 && jQuery.trim(remark_value).length == 0) {
                    $(".remark_error").html('Select the option and fill the remark');
                    return false;
                } else if (isSelectVisible && _selectOPT == 0) {
                    $(".remark_error").html('Select the option');
                    return false;
                } else if (jQuery.trim(remark_value).length == 0) {
                    $(".remark_error").html('Fill the remark');
                    return false;
                }
            } else if (cloneType == 'create_a_copy') {
                //@pravesh@06062024 - Add Indicator in Check sheet clone
                if (isSelectVisible && _selectOPT == 0 && jQuery.trim(remark_value).length == 0) {
                    $(".remark_error").html('Select the option and fill the remark');
                    return false;
                } else if (isSelectVisible && _selectOPT == 0) {
                    $(".remark_error").html('Select the option');
                    return false;
                } else if (jQuery.trim(remark_value).length == 0) {
                    $(".remark_error").html('Fill the remark');
                    return false;
                }

                //@kiran@22012025#checksheetclonenewkiran - set users required //@kiran@28022025- clone_assigned_users is non-mandatory
                // let current_module_id = `<?=$currentModuleId;?>`;
                // if($("#clone_destination").val() != current_module_id && $("#clone_assigned_users").val() == ''){
                //     $(".assignuser_error").html('Please select users');
                //     return false;
                // }
                //End@kiran

            }
            //@pravesh@06062024 - Add Indicator in Check sheet clone
            $("#loading_ajax").css("display", "block");
            $("#loading_ajax").html("<span style='position: fixed;margin-top: 26%;margin-left: 36%;width: 100%;height: 100%;top: 0;bottom: 0;color: white;'>Please wait for a few minutes. We are cloning your checksheet. <br/>Please do not perform any other activity until the cloning process is complete.</span>");
            return true;
        });
        $(".subform_enabledisable").bootstrapSwitch();

        //$('#sample_1').DataTable().destroy();//@kiraan@12032025 - code commented
        // @kiran@12032025 - showing processing on IT admin account worklow listing - Destroy DataTable only if it is already initialized
        if ($.fn.DataTable.isDataTable('#sample_1')) {
            $('#sample_1').DataTable().destroy();
        }

        var offset_start = 0;
	    var page_limit = 10;

        // Apply saved sort before first server request (sort is server-side via ajax.data)
        var sortOrderCookie = getCookie('sort_order_cookie');
        if (sortOrderCookie) {
            $('#sort_order').val(sortOrderCookie);
        }

        // @maulik@13092024 - ##WorkflowListingCookie
        dataTable = $('#sample_1').DataTable({
            scrollY: getTableScrollY(),
            scrollX: true,       // horizontal scroll
            scrollCollapse: true,
            paging: true,
            order: [],
            // dom: 'fBrtlip',
            dom:'<"d-flex justify-content-between align-items-right"fB>rtlip', //@mitesh@04052026#BulkAddRemoveMainFormUsers
            //scrollX: true,
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    className: 'sf-action-btn sf-action-btn--excel buttons-excel',
                    text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" alt=""> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        //columns: ':lt(6)', // Export only the first 6 columns (ID, QR, Name, Modules, Status, Show QR)
                        //columns: ':gt(11)', // Export all columns except the first 11 (ID, Name, Email, Modules, User Role, User Type, Designation, Role Type, DOJ, Employee ID, Status)
                        columns: [0, 2, 3, 4, 5, 6], // Export all columns
                        //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                        //columns: [0, 1, 3] // Only export columns at index 0, 1, and 3
                        format: {
                            body: function(data, row, column, node) {
                                var table = $.fn.dataTable.Api('#sample_1');
                                var rowData = table.row($(node).closest('tr')).data();

                                //@kiran@03122025 - Datatable export issue for checksheet name column showing view-more in excel
                                let exportData = $(node).find('[data-export]').attr('data-export');
                                if (exportData) {
                                    return exportData;
                                }
                                //end@kiran
                                
                                // Get the actual DOM node instead of HTML string
                                var cellContent = $(node).text().trim();    
                                // Check switch state
                                if(column === 4) {
                                    if (rowData && rowData.location_status == 1) {
                                        return cellContent + ' Active '; // Append 'Active' if switch is checked    
                                    }    
                                    return cellContent + ' Disabled '; // Append 'Active' if switch is checked
                                }

                                if(column === 5) {
                                    if (rowData && rowData.is_showdetail_qrcode == 1) {
                                        return cellContent + ' Active '; // Append 'Active' if switch is checked    
                                    }    
                                    return cellContent + ' Disabled '; // Append 'Active' if switch is checked
                                }
                                return cellContent;
                            }
                        }
                    },
                },
            ],
            "language": {
                "search": "",
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 10,
            initComplete: function() {
            //  Append the QR button once the table initializes

                //@mitesh@04052026#BulkAddRemoveMainFormUsers
                let $btnContainer = $("div.dt-buttons");
                $btnContainer.addClass('sf-flow-dt-buttons');

                <?php if($isEditIconAvailable){ ?>
                    $btnContainer.prepend(`
                        <button type="button" id="assignUserBtn" class="sf-bulk-user-btn sf-bulk-user-btn--assign users_mainform_model" rel="bulk_add"
                            style="display:none" title="Assign Users">
                            <img src="<?= site_url(); ?>assets/image_used/Manage.svg" alt="">
                            <span>Assign Users</span>
                        </button>
                        <button type="button" id="removeUserBtn" class="sf-bulk-user-btn sf-bulk-user-btn--remove users_mainform_model" rel="bulk_remove"
                            style="display:none" title="Remove Users">
                            <img src="<?= site_url(); ?>assets/image_used/minus-square.svg" alt="">
                            <span>Remove Users</span>
                        </button>
                    `);

                    $btnContainer.append(
                        '<a href="javascript:void(0)" class="sf-action-btn sf-action-btn--qr" rel="0" data-id="10" id="qrcode-btn">' +
                        '<img src="' + site_url + 'assets/image_used/Group 1181.svg" alt=""> QR Code PDF</a>'
                    );
                <?php } ?>
                //end@mitesh@04052026#BulkAddRemoveMainFormUsers

                wrapSfDataTableFooter('#sample_1');
                mountSfFlowSortBesideSearch();

                var $searchInput = $('#sample_1_filter input[type="search"]');
                $('#sample_1_filter img').remove();
                $searchInput.attr('placeholder', 'Search');
            },
            "lengthMenu": [10, 50, 100, 200, 500], //@maulik@29102024 - ## datatable default record selection dropdown added
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            // @maulik@13092024 - ##WorkflowListingCookie
            stateSave: true,
            stateDuration: -1,
            stateSaveCallback: function(settings, data) {
                // Retrieve the current module
                var currentModule = <?=$currentModuleId?>; // Replace with your logic to get the module
                // Add the module identifier to the state data
                data.module = currentModule;
                // Save the state as a cookie
                setCookie('workflow_listing_datatable_state', JSON.stringify(data)); // Cookie expires when browser close
            },
            stateLoadCallback: function(settings) {
                // Retrieve the current module
                var currentModule = <?=$currentModuleId?>; // Replace this with your logic to get the module
                // Retrieve the saved state from the cookie
                // var savedState = getCookie('workflow_listing_datatable_state');
                // if (savedState) {
                //     var stateData = JSON.parse(savedState);
                //     // console.log('stateData',stateData)
                //     // console.log('currentModule',currentModule)
                    
                //     // Check if the module has changed
                //     if (stateData.module !== currentModule) {
                //         // Module has changed, clear the state
                //         deleteCookie('workflow_listing_datatable_state');
                //         return null; // Return null to reset the DataTable state
                //     }
                //     // If module matches, return the saved state
                //     return stateData;
                // }
                return null; // No state saved
                // // Load the state from the cookie
                // var data = getCookie('workflow_listing_datatable_state');
                // console.log('data',data)
                // console.log('currentModuleId',<?=$currentModuleId?>)
                // // return data ? JSON.parse(data) : null;
                // return data ? JSON.parse(data) : deleteCookie('workflow_listing_datatable_state');
            },
            stateLoadParams: function(settings, data) {
                // Clear the search value (but retain pagination, sorting, etc.)
                data.search.search = ""; // Clear search term from saved state
            },
            // end@maulik
            'ajax': {
                'url': '<?= site_url() ?>/admin/form_via_form/FormViaFormGuiNewController/getFormViaFormGuiFlowNew?reference_form_id=',
                'data': function(d) {
                    d.sort_order = $('#sort_order').val(); // Pass the selected sort order to the server
                    d.reference_form_id = '<?= $reference_form_id; ?>';
                    if (typeof window.getCsrfHash === 'function') {
                        d.csrf_token = window.getCsrfHash();
                    }
                }
            },
            columns: [
                // fvf_main_form_id
                // {
                //     data: 'fvf_main_form_id'
                // },
                {
                    data: null,
                    render: function(data, type, detail, meta) {
                        var html_action = '<div class="sf-id-cell">';
                        if (detail.fvf_main_form_id) {
                                <?php if ($isEditIconAvailable) { ?>
                                html_action += `
                                <div class="m-checkbox-list">
                                    <label class="m-checkbox m-checkbox--brand">
                                        <input type="checkbox" class="rowCheckbox" value="${detail.fvf_main_form_id}" rel="${detail.fvf_main_form_id}" />
                                        <span></span>
                                    </label>
                                </div>`; //@mitesh@04052026#BulkAddRemoveMainFormUsers - value attribute added
                                <?php } ?>
                        }
                        html_action += `<span class="sf-id-cell__id">${detail.fvf_main_form_id}</span>`;

                        html_action += `</div>`;

                        return html_action;
                    },
                },
                // controls
                /*{
                    data: null,
                    render: function(data, type, row) {
                        let fvf_main_form_id = row.fvf_main_form_id;
                        let userRole = <?php echo json_encode($user_role); ?>;
                        let is_schedule_node_connected = row.is_schedule_node_connected;
                        let html = '';

                        //@kiran@23062024#workflowApproveCheck - Hide Action buttons based on workflow apr status
                        let workApprovalStatus = parseInt(row.workflow_approve_status);
                        let isVersionScreen = refvar == 1 ? 1 : 0;
                        workApprovalStatus = userRole == 2 ? 20 : workApprovalStatus;
                        workApprovalStatus = isVersionScreen == 1 ? 25 : workApprovalStatus;
                        //end@kiran

                        html += '<div class="d-flex">';

                        //@kiran@23062024
                        if (![1, 5, 6].includes(workApprovalStatus)) {
                            html += '<a class="btn action_btn" title="View" href="<?= site_url(); ?>admin/formviaform/main/field/sections/' + fvf_main_form_id + '" style="background:black !important;color:white;"><i class="fa fa-eye" aria-hidden="true"></i></a>';
                        }

                        //@kiran@23062024 - Draft || Senf for Approval || Version list screen
                        if (![1, 5, 6, 25].includes(workApprovalStatus)) {
                            html += '<a class="btn action_btn mr-3" style="margin-left: 5px;" href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=' + fvf_main_form_id + '" title="Edit"><i class="flaticon-edit-1 editIcon"></i></a>';
                        }

                        //Clone Checksheet
                        if (![25].includes(workApprovalStatus)) {
                            html += `<a href="javascript:void(0)" class="btn action_btn" onclick="openChecksheetModal(${fvf_main_form_id},'${data.fvf_main_form_name}')" title="Clone Checksheet">
                            <img class='add_btns' src='<?= base_url("assets/image_used/copy.svg") ?>' alt='icon'>
                            </a>`;
                        }

                        //View Controls
                        //@kiran@19062024 - Hide workflow delete option from version list screen
                        let vcontrolurl = site_url + `admin/formviaform/gui/flow-new/view-controls/${fvf_main_form_id}`;
                        let reference_form_id = `<?= $reference_form_id; ?>`;
                        if (reference_form_id) {
                            vcontrolurl += `?reference_form_id=${reference_form_id}`;
                        }
                        //end

                        //@kiran@23062024 - Draft || Senf for Approval || Version list screen
                        if (![1, 5, 6].includes(workApprovalStatus)) {
                            html += `<a href="${vcontrolurl}" style="margin-left: 5px;" class="btn btn-primary view_controls" rel="${fvf_main_form_id}" title="View Controls">
                                <img class='add_btns' src='<?= base_url("assets/image_used/view_controls.svg") ?>' alt='icon'>
                            </a>`;
                        }

                        // @maulik@17062024 - if schedule node i sconnected then show schedule icon and on click redirect
                        //@kiran@23062024 - Workflow should be approved
                        if (is_schedule_node_connected && [1, 25].includes(workApprovalStatus)) {
                            html += '<a href="<?= site_url(); ?>admin/formviaform/schedule/list/' + fvf_main_form_id + '" target="_blank" rel="noopener" style="margin-left: 25px;"><img src="<?= site_url(); ?>assets/flowy-master/demo/assets/event.png" alt="Schedule Image" style="height: 18px;width: 17px;top: 11px;position: relative;transform: scale(3);cursor: pointer;"/></a>';
                        }
                        html += '</div>';

                        return html;
                    },
                },*/
                // controls
                {
                    data: null,
                    render: function(data, type, row) {
                        let fvf_main_form_id = row.fvf_main_form_id;
                        let userRole = <?php echo json_encode($user_role); ?>;
                        let is_schedule_node_connected = row.is_schedule_node_connected;
                        let html = '';
                        //@gunjan@10072024-get main form section question.
                        let countQuestion = parseInt(row.countQuestion, 10) || 0;

                        var imgView = countQuestion > 0 ? 'document-text-active.svg' : 'document-text.svg';
                        var viewStateClass = countQuestion > 0 ? 'ctrl-icon--active' : 'ctrl-icon--empty';

                        //@kiran@23062024#workflowApproveCheck - Hide Action buttons based on workflow apr status
                        let workApprovalStatus = parseInt(row.workflow_approve_status);
                        let isVersionScreen = refvar == 1 ? 1 : 0;
                        workApprovalStatus = isVersionScreen == 1 ? 25 : workApprovalStatus;
                        //end@kiran
                        // @maulik@30082024 ##userpersona
                        var isCloneAvailable = `<?= $isCloneAvailable ? true : false; ?>`;
                        <?php
                        //@mitesh@25022026
                        if($_SERVER['HTTP_HOST'] == HERO_URL && $moduleDepartment == 2 && $this->user_role == 5 || $this->user_role == 3) #Here 2=PQCS Module department
                        {
                            ?>
                            if(row.workflow_approve_status == 1 || row.workflow_approve_status == 2 || row.workflow_approve_status == 7)
                            {
                                isCloneAvailable = true;
                            }
                            else
                            {
                                isCloneAvailable = false;
                            }
                            <?php
                        }
                        ?>
                        var isViewIconAvailable = `<?= $isViewIconAvailable ? true : false; ?>`;
                        var isScheduleIconAvailable = `<?= $isScheduleIconAvailable ? true : false; ?>`;
                        var isViewControlsAvailable = `<?= $isViewControlsAvailable ? true : false; ?>`
                        var isEditIconAvailable = `<?= $isEditIconAvailable ? true : false; ?>`
                        var ref_form_id = `<?=$reference_form_id?>`;//@mitesh@05032025#
                        // end@maulik

                        html += '<div class="sf-controls-actions">'; 

                        if (isViewIconAvailable) {
                            html += '<a href="<?= site_url(); ?>admin/formviaform/main/field/sections/' + fvf_main_form_id + '" class="ctrl-icon ' + viewStateClass + '" title="View"><img src="<?= site_url(); ?>/assets/image_used/' + imgView + '" alt=""></a>';
                        }
                        if (isEditIconAvailable) {
                            html += '<a class="ctrl-icon" href="<?= site_url(); ?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=' + fvf_main_form_id + '&screen=workflow_list" title="Edit"><img src="<?= site_url(); ?>/assets/image_used/data-2.svg" alt=""></a>';
                        }
                        if (isCloneAvailable && !ref_form_id) {
                            //@mitesh@05102026#CloneNameQuote - Form names with quotes broke the inline onclick, so the popup never opened
                            var cloneFormName = escapeCloneAttr(row.fvf_main_form_name);
                            html += `<a href="javascript:void(0)" class="ctrl-icon js-open-clone-checksheet" data-form-id="${fvf_main_form_id}" data-form-name="${cloneFormName}" data-approve-status="${workApprovalStatus}" title="Clone Checksheet"><img src="<?= site_url(); ?>/assets/image_used/document-copy-gray.svg" alt="">
                                </a>`;
                        }

                        let vcontrolurl = site_url + `admin/formviaform/gui/flow-new/view-controls/${fvf_main_form_id}?screen=workflow_list`;
                        let reference_form_id = `<?= $reference_form_id; ?>`;
                        if (reference_form_id) {
                            vcontrolurl += `&reference_form_id=${reference_form_id}`;
                        }
                        if (isViewControlsAvailable) {
                            html += `<a class="ctrl-icon" href="${vcontrolurl}" rel="${fvf_main_form_id}" title="View Controls"><img src="<?= site_url(); ?>/assets/image_used/checksheet-control.svg" alt=""></a>`;
                        }

                        if (isScheduleIconAvailable && is_schedule_node_connected && workApprovalStatus != 25) {
                            html += '<a class="ctrl-icon" href="<?= site_url(); ?>admin/formviaform/schedule/list/' + fvf_main_form_id + '?type=schedule" title="Schedules"><img src="<?= site_url(); ?>/assets/image_used/calendar-edit.svg" alt="Schedule"></a>';
                        }

                        if(isEditIconAvailable){
                            html += '<a href="javascript:void(0)" class="ctrl-icon users_mainform_model" rel="' + fvf_main_form_id + '" title="Edit Form Users"><img src="<?= site_url(); ?>/assets/image_used/Manage.svg" alt=""></a>';
                        }

                        html += '</div>';

                        return html;
                    }
                },
                // main form name
                {
                    data: 'fvf_main_form_name',
                    // render: function(data, type, row) {
                    //     let fvf_main_form_id = row.fvf_main_form_id;
                    //     var isEditIconAvailable = `<?= $isEditIconAvailable ? true : false; ?>` // @maulik@04102024 - ##editoption remove option for edit name when edit is disabled from use rpersona
                    //     //return '<div class="d-flex1"> <i class="fa form_name_edit editIconval' + fvf_main_form_id + '" data-id="' + fvf_main_form_id + '" data-name="' + data + '">&#xf044;</i> <a href="<?= site_url(); ?>admin/formviaform/main/field/sections/' + fvf_main_form_id + '" style="color: #1B7EBC;margin-left: 10px;" class="btn btn-light-primary font-weight-bold form_name' + fvf_main_form_id + '">' + data + '</a> <span class="form_name_input' + fvf_main_form_id + '"></span> </div><br/><span class="addbuttons addbuttons' + fvf_main_form_id + '"></span> ';
                    //     //@gunjan@09072024- Update form name with model
                    //     let datanew = encodeURIComponent(data);//@kiran@25092024 - Bug :-Upon name append the DICE name under the flowy is not updated Form name
                    //     if(isEditIconAvailable){ //@maulik@04102024 - ##editoption if edit icon available then able to change name from popup after click on form name
                    //         return '<div class="d-flex1"> <a href="javascript:void(0)" onclick="openFormNameModal(' + fvf_main_form_id + ',\'' + datanew + '\')" title="Edit Form Name" style="color: #1B7EBC;margin-left: 10px;" class="btn btn-light-primary font-weight-bold form_name form_name_edit' + fvf_main_form_id + '">' + data + '</a> <span class="form_name_input' + fvf_main_form_id + '"></span> </div><br/><span class="addbuttons addbuttons' + fvf_main_form_id + '"></span> ';
                    //     } else {
                    //         return '<div class="d-flex1"> <span style="color: #1B7EBC;margin-left: 10px;" class="btn btn-light-primary font-weight-bold form_name form_name_edit_disabled' + fvf_main_form_id + '">' + data + '</span> <span class="form_name_input' + fvf_main_form_id + '"></span> </div><br/><span class="addbuttons addbuttons' + fvf_main_form_id + '"></span> ';
                    //     }// @maulik@04102024 - end##editoption
                    // }
                    // @maulik@07112024 - ## add view more and view less feature in main form name
                    render: function(data, type, row) {
                        let fvf_main_form_id = row.fvf_main_form_id;
                        let isEditIconAvailable = `<?= $isEditIconAvailable ? true : false; ?>`;
                        let maxLength = 35; // Define the character limit for displaying "View more"

                        // Check if form name length exceeds the maxLength
                        let isLongName = data.length > maxLength;
                        let truncatedData = isLongName ? data.substring(0, maxLength) + '...' : data; // Truncated version

                        let datanew = encodeURIComponent(data);

                        // HTML structure for truncated name with "View more" functionality //@kiran@03122025 - Datatable export issue for checksheet name column showing view-more in excel - added data-export attribute
                        let viewMoreHtml = `
                            <span class="formNameShort${fvf_main_form_id}" style="word-break: break-all; max-width: 260px;" data-export="${data}">${truncatedData}</span>
                            <span class="formNameFull${fvf_main_form_id}" style="display: none; white-space: normal;">${data}</span>
                            <a href="javascript:void(0);" onclick="toggleViewMore(${fvf_main_form_id})" 
                            class="viewMoreLink${fvf_main_form_id}" style="margin-left: 10px; color: blue;white-space: nowrap;">View more</a>
                        `;

                        let editData = `<a href="javascript:void(0)" onclick="openFormNameModal(${fvf_main_form_id}, \`${datanew}\`)" class="form-rename-icon" title="Edit Form Name"><img src="<?= site_url(); ?>/assets/image_used/form-edit.svg" alt=""></a>`;

                        // Decide the display content based on the edit icon availability
                        // @mitesh@24072026#FormNameOverflowFix - Non-edit users must use same sf-form-name-cell layout
                        // (without edit icon) so long names ellipsis correctly and do not overwrite QR column.
                        // Previously wrapped in <a class="btn"> inside .d-flex1 which caused overflow for Normal Admin.
                        if (isEditIconAvailable) {
                            return `
                                <div class="sf-form-name-cell">
                                    <div class="sf-form-name-cell__edit">${editData}</div>
                                    <div class="sf-form-name-cell__text">
                                        ${isLongName ? viewMoreHtml : data}
                                        <span class="form_name_input${fvf_main_form_id}"></span>
                                    </div>
                                    <span class="addbuttons addbuttons${fvf_main_form_id}"></span>
                                </div>
                            `;
                        } else {
                            return `
                                <div class="sf-form-name-cell">
                                    <div class="sf-form-name-cell__text form_name form_name_edit_disabled${fvf_main_form_id}">
                                        ${isLongName ? viewMoreHtml : data}
                                        <span class="form_name_input${fvf_main_form_id}"></span>
                                    </div>
                                    <span class="addbuttons addbuttons${fvf_main_form_id}"></span>
                                </div>
                            `;
                        }
                    }
                    // end
                },
                { 
                    data:'',
                    render: function (data, type, detail, meta) {
                        var html_action = '';
                        if(detail.fvf_main_qrcode != ''){
                            html_action = `<a href="${detail.fvf_main_qrcode}" class=" ml-2" target="_blank" rel="noopener" style="padding: 15px 10px 12px 10px;"><img src="${detail.fvf_main_qrcode}" width="30"></a>`;
                        }
                        return html_action;
                    },
                },
                //@pravesh@24052024 - Workflow Update status
                //@maulik@17062024 - add 2 more status type hidden, Master File
                //@maulik@21112024 - add 3 more status type NPD Master, NPD Draft, NPD Qav
                {
                    data: 'workflow_approve_status',
                    render: function(data, type, row) {
                        if (data == 0) {
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air  btn-warning">Pending</a>';

                            return '<button type="button" id="" rel="" class="btn btn-status planned-color">Pending</button>';

                            

                        } else if (data == 1) {
                            //return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn-success">Approved</a>'; // @gunjan@2502025 - Code commented by gunjan
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn-success">Accepted</a>';// @gunjan@2502025 - Changed status Approve to Accepted

                            return '<button type="button" id="" rel="" class="btn btn-status active-color">Accepted</button>';

                        } else if (data == 2) {
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn-danger">Reject</a>';
                            return '<button type="button" id="" rel="" class="btn btn-status stopped-color">Reject</button>';
                        } else if (data == 3) { // @maulik@17062024 - add 'draft' status type
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn btn-dark">Draft</a>';

                            return '<button type="button" id="" rel="" class="btn btn-status expired-color">Draft</button>';

                        } else if (data == 4) { // maulik@17062024 - add 'send for approval' status type
                            //return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn btn-info">Sent For Approval</a>';// @gunjan@2502025 - Code commented by gunjan
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air btn btn-info">Sent for Acceptance</a>'; // @gunjan@2502025 - Sent for Approval to Sent for Acceptance
                            
                            return '<button type="button" id="" rel="" class="btn btn-status send-acceptence-color">Sent for Acceptance</button>';

                        } else if (data == 5) { // maulik@20062024 - add 'Pending at Approver 1' status type
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color: cadetblue;color: white;">Pending at Approver 1</a>';
                            <?php if($_SERVER['HTTP_HOST'] == HERO_URL) { ?>
                                return '<button type="button" id="" rel="" class="btn btn-status planned-color">Pending at HMCL Approver</button>';
                            <?php } else { ?>
                                return '<button type="button" id="" rel="" class="btn btn-status planned-color">Pending at Approver 1</button>';
                            <?php } ?>

                        } else if (data == 6) { // maulik@20062024 - add 'Pending at Approver 2' status type
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color: #bc7d24;color: white;">Pending at Approver 2</a>';
                            return '<button type="button" id="" rel="" class="btn btn-status planned-color">Pending at Approver 2</button>'
                        } else if (data == 7) { // maulik@20062024 - add 'Master File' status type
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color: #96284d;color: white;">Master File</a>';

                            return '<button type="button" id="" rel="" class="btn btn-status master-color">Master File</button>';
                        } else if (data == 8) { // maulik@25062024 - add 'hidden' status type showing for company admin only
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color: #767676;color: white;">Hidden</a>';

                            return '<button type="button" id="" rel="" class="btn btn-status Hidden-color">Hidden</button>';
                        } else if (data == 9) { // maulik@21112024 - add 'NPD Master' status type showing for company admin only
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color: #1e5c8f;color: white;">NPD Master</a>';

                            return '<button type="button" id="" rel="" class="btn btn-status npd-master-color">NPD Master</button>';
                        } else if (data == 10) { // maulik@21112024 - add 'NPD Draft' status type showing for company admin only
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color: #595d53;color: white;">NPD Draft</a>';

                            return '<button type="button" id="" rel="" class="btn btn-status npd-draft-color">NPD Draft</button>';
                        } else if (data == 11) { // maulik@21112024 - add 'NPD Qav' status type showing for company admin only
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color: #633aad;color: white;">NPD QAV</a>';

                            return '<button type="button" id="" rel="" class="btn btn-status NPD-QAV-color">NPD QAV</button>';
                        } else if (data == 12) { // maulik@27122024 - add 'Cloned From Library' status type showing for company admin only
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air" style="background-color:rgb(240, 11, 68);color: white;">Cloned From Library </a>';

                            return '<button type="button" id="" rel="" class="btn btn-status cloned-color">Cloned From Library</button>'; 
                        } else if (data == 13) { //@mitesh@16032026#PQCSLinkage
                            return '<button type="button" id="" rel="" class="btn btn-status linked-color">Linked</button>';
                        } else if (data == 14) { //@mitesh@29052026#WorkflowHoldStatus - company/IT admin only (same as Hidden)
                            return '<button type="button" id="" rel="" class="btn btn-status hold-color">Hold</button>';
                        } else if (data == 15) { // Under UAT status
                            return '<button type="button" id="" rel="" class="btn btn-status uat-color" style="background-color:#F59E0B !important;color:#FFFFFF !important;">UAT</button>';
                        }
                        else {
                            
                            return '<button type="button" id="" rel="" class="btn btn-status planned-color">Pending</button>';
                            // return '<a href="javascript:void(0)" class="btn m-btn--pill m-btn--air  btn-warning">Pending</a>';
                        }
                    }
                },
                //@pravesh@29052024 - Workflow version update 
                {
                    data: 'workflow_version',
                    render: function(data, type, row) {
                        var refvar = '<?= $refvar; ?>';
                        let fvf_main_form_id = row.fvf_main_form_id;
                        let reference_id = row.clone_reference_id;

                        var version = parseFloat(data);
                        version = (version % 1 === 0) ? version : version;

                        if (data > 0 && refvar == 0) {
                            return '<a href="<?= site_url(); ?>admin/formviaform/gui/flow?reference_form_id=' + fvf_main_form_id + '" class="display_version">Version ' + version + '</a>';
                        } else if (data > 0 && refvar == 1) {
                            return '<span class="display_version">Version ' + version + '</span>';
                        } else {
                            return '<a href="javascript:void(0)"></a>';
                        }

                    }
                },
                //@pravesh@29052024 - clone remark
                {
                    data: 'clone_remark',
                    render: function(data, type, row) {
                        fvf_main_form_id = row.fvf_main_form_id;
                        approved_status = row.workflow_approve_status;
                        if (approved_status !== '1' && approved_status !== '2') {
                            var editData = '';
                            if (data) {
                                let fvf_main_form_id = row.fvf_main_form_id;
                                let datanew = encodeURIComponent(data);
                                newdata = `<span>` + data + `</span>`;
                                editData = `<a href="javascript:void(0)" onclick="openFormRemarkModal(${fvf_main_form_id}, '${datanew}')" class="form-rename-icon editRemark${fvf_main_form_id}" data-id="${fvf_main_form_id}" data-remark="${data}" title="Edit Clone Remark"><img src="<?= site_url(); ?>/assets/image_used/form-edit.svg" alt=""></a>`;
                            } else {
                                newdata = '--';
                            }

                            // <i class="fa form_remark_edit editRemark' + fvf_main_form_id + '" data-id="' + fvf_main_form_id + '" data-remark="' + data + '">&#xf044;</i>

                            return `
                                <div class="sf-form-name-cell">
                                    <div class="sf-form-name-cell__edit">${editData}</div>
                                    <div class="sf-form-name-cell__text remarkLongContentColumn">
                                        <span id="remark${fvf_main_form_id}">${newdata}</span>
                                        <span class="form_remark_input${fvf_main_form_id}"></span>
                                    </div>
                                    <div class="addRemarkbuttons addRemarkbuttons${fvf_main_form_id}"></div>
                                </div>`;
                        } else {
                            return data;
                        }

                    }
                },

                // Sub Form
                // {
                //     data: null,
                //     render: function(data, type, row) {
                //         let fvf_main_form_id = row.fvf_main_form_id;
                //         let html = '';

                //         if (row.sub_forms > 0) {
                //             html += '<a href="javascript:void(0)" class="btn btn-primary mb-2 sub_form_model" rel="' + fvf_main_form_id + '" title="Sub Forms Setting">View Forms</a>';
                //         }
                //         return html;
                //     }
                // },
                // Secondary Forms
                {
                    data: null,
                    className: 'sf-flow-col-center',
                    visible: <?php echo !empty($hideSecondaryFormsColumn) ? 'false' : 'true'; ?>,
                    render: function(data, type, row) {
                        let fvf_main_form_id = row.fvf_main_form_id;
                        let html = '';

                        if (row.secondary_forms > 0) {
                            html += '<a href="<?= site_url(); ?>admin/formviaform/secondary/form/list/' + fvf_main_form_id + '" class="sf-table-action-btn sf-table-action-btn--warning" title="Secondary Forms Setting"><img src="<?= site_url(); ?>/assets/image_used/document-icon.svg" alt="">View Forms</a>';
                        }
                        return html;
                    }
                },

                //@kiran@23052024#informationForm
                {
                    data: 'information_form_name',
                    render: function(data, type, row) {
                        //@mitesh@05112026#NpdMasterPqcsLock - NPD Master has no Information Form action
                        if (Number(row.workflow_approve_status) === 9) {
                            return '';
                        }
                        if (data && row.workflow_approve_status != 13) {
                            let btnClass = row.information_audit_status == 1 ? 'sf-table-action-btn--success' : 'sf-table-action-btn--orange';
                            let icon = row.information_audit_status == 1 ? 'document-cloud.svg' : 'document-icon.svg';
                            return `<a href="${row.info_audit_url}" class="sf-table-action-btn ${btnClass}"><img src="<?= site_url(); ?>/assets/image_used/${icon}" alt="">${data}</a>`;
                        }
                        return "";
                    }
                },
                //End@kiran@23052024

                // Form Type
                // {
                //     data: 'fvf_main_type',
                //     render: function(data, type, row) {
                //         if (data == 1) {
                //             return "Store"
                //         } else {
                //             return "Regular"
                //         }
                //     }
                // },
                // Upload Excel
                {
                    data: 'upload_excel',
                    className: 'sf-flow-col-center',
                    render: function(data, type, row) {
                        //@mitesh@05112026#NpdMasterPqcsLock - NPD Master has no Upload Excel action
                        if (Number(row.workflow_approve_status) === 9) {
                            return '';
                        }
                        //@mitesh@16092026#MismatchPqcsViewReport - Mismatch list: View Report page only when PQCS uploaded; never upload
                        if (row.is_mismatch_pqcs == 1) {
                            if (row.information_audit_status == 1 && row.pqcs_view_url) {
                                return '<a href="' + row.pqcs_view_url + '?redirect=<?= urlencode($current_url); ?>" class="sf-table-action-btn sf-table-action-btn--success" title="View Report"><img src="<?= site_url(); ?>/assets/image_used/document-text-active.svg" alt="">View Report</a>';
                            }
                            return '';
                        }
                        //@mitesh@16032026#PQCSLinkage
                        if (row.workflow_approve_status != 13) {
                            fvf_main_form_id = row.fvf_main_form_id;
                            workflow_approve_status = row.workflow_approve_status;

                            return workflow_approve_status != 7 ? '<a href="<?= site_url() ?>admin/formviaform/main/field/excel-upload/' + fvf_main_form_id + '?redirect=<?= urlencode($current_url); ?>" class="sf-table-action-btn sf-table-action-btn--info" title="<?= $uploadExcelTitle ?>"><img src="<?= site_url(); ?>/assets/image_used/document-upload.svg" alt=""><?= $uploadExcelTitle ?></a>' : '';
                        }

                        return '<a href="<?= site_url() ?>admin/formviaform/main/field/excel-upload/' + row.pqcs_linked_with + '?redirect=<?= urlencode($current_url); ?>" class="sf-table-action-btn sf-table-action-btn--success" title="Linked With PQCS ID - ' + row.pqcs_linked_with + '">Linked With PQCS ID - ' + row.pqcs_linked_with + '</a>';
                    }
                },
                // {
                //     data: null,
                //     render: function(data, type, row) {
                //         // let isScheduled = row.schedule.length > 0;
                //         let isScheduled = row.schedule > 0;
                //         return isScheduled ? "Yes" : "";
                //     }
                // },
                // Assigned Users
                {
                    visible: <?php echo $hideColumns ? 'false' : 'true'; ?>,
                    data: 'assigned_users',
                    render: function(data, type, row) {
                        return renderUserListContent(data, 'assigned_users', type, row.fvf_main_form_id);
                    }
                },
                // Approvers
                {
                    visible: <?php echo $hideColumns ? 'false' : 'true'; ?>,
                    data: 'approvers_users',
                    render: function(data, type, row) {
                        return renderUserListContent(data, 'approvers_users', type, row.fvf_main_form_id);
                    }
                },
                { // @Maulik@18122024 -##issendtomaster
                    data: null,
                    visible: "<?= $user_role == 2 ? true : false ?>", // @maulik@20122024 -- ## show only to company admin
                    render: function(data, type, row) {
                        var user_id = <?= $login_id ?>;
                        var base_url = "<?= site_url() ?>";
                        var is_sendToMaster = row.is_sendtomaster;
                        // return is_sendToMaster == 0 ? `<a href="" style="color white;" class="btn btn-primary font-weight-bold send-to-master" data-form-id="${row.fvf_main_form_id}" data-user-id="${user_id}" data-base-url="${base_url}" >Send To Library</a>` : `<a href="" style="color white;" class="btn btn-danger font-weight-bold send-to-master" data-form-id="${row.fvf_main_form_id}" data-user-id="${user_id}" data-base-url="${base_url}" >Re-Send To Library</a>`;

                        return is_sendToMaster == 0 ? `<a href="javascript:void(0)" class="sf-table-action-btn sf-table-action-btn--violet send-to-master" data-form-id="${row.fvf_main_form_id}" data-user-id="${user_id}" data-base-url="${base_url}"><img src="<?= site_url(); ?>/assets/image_used/send-2.svg" alt="">Send To Library</a>` : `<a href="javascript:void(0)" class="sf-table-action-btn sf-table-action-btn--violet send-to-master" data-form-id="${row.fvf_main_form_id}" data-user-id="${user_id}" data-base-url="${base_url}"><img src="<?= site_url(); ?>/assets/image_used/send-2.svg" alt="">Re-Send To Library</a>`;


                    },
                    // @maulik@20122024 ## add class to td element
                    createdCell: function(td, cellData, rowData, row, col) {
                        $(td).addClass('sent-master'); // Add the custom class only if images exist
                    }
                }
            ],
            "drawCallback": function(settings) {
                hideSfFlowTableSkeleton();
                wrapSfDataTableFooter('#sample_1');
                mountSfFlowSortBesideSearch();
                syncSfFlowTableHorizontalScroll('#sample_1');

                var state = dataTable.state();
                setCookie('workflow_listing_datatable_state', JSON.stringify(state), 1);

                $(".form_only_access_qrcode").bootstrapSwitch();
                $(".is_schedule_audit_form").bootstrapSwitch();
                $(".cronjob_status").bootstrapSwitch();
                $(".subform_enabledisable").bootstrapSwitch();

                page_limit = settings.oAjaxData.length;
                offset_start = settings.oAjaxData.start;
                if ($('#qrcode-btn').length) {
                    $('#qrcode-btn')
                        .attr('rel', offset_start)
                        .attr('data-id', page_limit);
                }

                //@mitesh@31072026#WorkflowCheckboxPersist - Re-apply selections after search/page redraw
                if (typeof window.restoreWorkflowSelectedCheckboxes === 'function') {
                    window.restoreWorkflowSelectedCheckboxes();
                }
            },
            aoColumnDefs: [{
                bSortable: false,
                // aTargets: [-1]
            }]
        });

        $(window).on('resize.sfFlowTable', function() {
            if ($.fn.DataTable.isDataTable('#sample_1')) {
                sfFlowTableLastScrollY = null;
                scheduleSfFlowTableLayoutSync(150);
            }
        });


        // dataTable.buttons().container().appendTo('#customExcelBtnContainer');
        // $('#sample_1_filter').appendTo('#customSearchContainer');


        // @maulik@26-09-2024 modified sorting function — server-side sort via ajax.data.sort_order
        $('#sort_order').on('change', function() {
            var sortOrder = $(this).val();
            setCookie('sort_order_cookie', sortOrder, 365);
            if (dataTable) {
                dataTable.page('first').draw(false);
            }
        });

        // @maulik- 30-04-2024 add asc and desc option for mainform list
        // $('#sort_order').change(function() {
        //     let sortOrder = $(this).val(); // Get selected sort order
        //     setCookie('sort_order_cookie', sortOrder, 365);

        //     $.ajax({
        //         url: '<?= site_url() ?>/admin/form_via_form/FormViaFormGuiNewController/getFormViaFormGuiFlowNew',
        //         method: 'POST',
        //         data: {
        //             sort_order: sortOrder,
        //             start: dataTable.page.info().start, 
        //             length: dataTable.page.info().length
        //         },
        //         success: function(response) {
        //             dataTable.clear();
        //             dataTable.order([0, sortOrder]).draw(); // Keep paging after sorting
        //         },
        //         error: function(xhr, status, error) {
        //             console.log(error)
        //         }
        //     });
        // });
        // end
        $('input[type=radio][name=clone_type]').change(function() {
            if (this.value === 'without_question') {
                unbindSelect2();
                $('#clone_destination').find('option').prop('disabled', true);
                $('#clone_destination').find('option[value="' + <?= $currentModuleId ?> + '"]').prop('disabled', false);
                bindSelect2();
                $('#clone_destination').val('<?= $currentModuleId ?>').trigger('change');
                $('.destination_dd').hide();
            } else {
                unbindSelect2();
                $('#clone_destination').find('option').prop('disabled', false);
                bindSelect2();
                $('.destination_dd').show();
            }
        });
    });
    // code start by pravesh for rename of form name
    $(document).on('click', '.form_name_edit', function() {
        var id = $(this).data('id');
        var oldfname = $(this).data('name');
        $('.form_name' + id).html('');
        $('.form_name_input' + id).html('<input type="text" class="f_name_val" id="new_form_name' + id + '" value="' + oldfname + '">');
        $("#form_id").val(id);
        $(".addbuttons" + id).html('<div class="btn-group" role="group" aria-label="..."><button type="button" class="btn continue btn-default" data-id="' + id + '"><i class="fa fa-check"></i></button><button type="button" class="btn cancel btn-default" data-id="' + id + '"><i class="fa fa-close"></i></button></div>');
        let name = document.getElementById("new_form_name" + id);
        name.focus();
        name.setSelectionRange(name.value.length, name.value.length);
    });
    $(document).on('click', '.continue', function() {
        var fvf_main_form_id = $(this).data('id');
        var newfname = $('#new_form_name' + fvf_main_form_id).val();
        if (newfname !== '') {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/formviaform/gui/update-form-name',
                data: {
                    fn_id: fvf_main_form_id,
                    new_form_name: newfname
                },
                success: function(response) {
                    $('.form_name' + fvf_main_form_id).html(newfname);
                    $('.editIconval' + fvf_main_form_id).data('name', newfname);
                    $(".form_name_input" + fvf_main_form_id).html('');
                    $(".addbuttons" + fvf_main_form_id).html('');
                },
            });
        } else {
            alert('Failed to update');
            $('#new_form_name' + fvf_main_form_id).val('');
            $(".addbuttons" + fvf_main_form_id).html('');
            var oldfname = $('.editIconval' + fvf_main_form_id).data('name');
            $('.form_name' + fvf_main_form_id).html(oldfname);
        }
    });

    //@gunjan@09072024- Update form name with model
    $(document).on('submit', '#form_name_edit', function(e) {
        e.preventDefault();
    });
    $(document).on('click', '.continue1', function(e) {
        e.preventDefault();
        var fvf_main_form_id = $('#formId').val();
        var newfname = $('#formName').val();
        if (newfname !== '') {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/formviaform/gui/update-form-name',
                data: {
                    fn_id: fvf_main_form_id,
                    new_form_name: newfname
                },
                success: function(response) {
                    // $('#formName' + fvf_main_form_id).html(newfname);
                    // $('.editIconval' + fvf_main_form_id).data('name', newfname);
                    location.reload();

                },
            });
        } else {
            alert('Failed to update');

        }
    });
    //@end

    $(document).on('submit', '#form_remark_edit', function(e) {
        e.preventDefault();
    });
    $(document).on('click', '.remarkSubmissionbtn', function(e) {
        e.preventDefault();
        var fvf_main_form_id = $('#formRemarkId').val();
        var formRemark = $("#formRemark").val();
        if (formRemark !== '') {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/formviaform/gui/update-form-remark',
                data: {
                    fn_id: fvf_main_form_id,
                    remark: formRemark
                },
                success: function(response) {
                    location.reload();
                },
            });
        } else {
            alert('Failed to update');

        }
    });


    $(document).on('click', '.cancel', function() {
        var fvf_main_form_id = $(this).data('id');
        $(".form_name_input" + fvf_main_form_id).html('');
        var oldfname = $('.editIconval' + fvf_main_form_id).data('name');
        $('.form_name' + fvf_main_form_id).html(oldfname);
        $(".addbuttons" + fvf_main_form_id).html('');

    });
    // code ends for rename of form name

    // @pravesh@07062024 - Edit remark column
    $(document).on('click', '.form_remark_edit', function() {
        var id = $(this).data('id');
        var oldfname = $(this).data('remark');
        $("#remark" + id).html("<textarea id='remarkupdate" + id + "'>" + oldfname + "</textarea>");
        $(".addRemarkbuttons" + id).html('<div class="btn-group" role="group" aria-label="..."><button type="button" class="btn continueremark btn-default" data-id="' + id + '"><i class="fa fa-check"></i></button><button type="button" class="btn cancelremark btn-default" data-id="' + id + '"><i class="fa fa-close"></i></button></div>');
        let name = document.getElementById("remarkupdate" + id);
        name.focus();
        name.setSelectionRange(name.value.length, name.value.length);
    });

    $(document).on('click', '.continueremark', function() {
        var fvf_main_form_id = $(this).data('id');
        var newremark = $('#remarkupdate' + fvf_main_form_id).val();
        if (newremark !== '') {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/formviaform/gui/update-form-remark',
                data: {
                    fn_id: fvf_main_form_id,
                    remark: newremark
                },
                success: function(response) {
                    //@gunjan@12082024 - #vaptreport Application Vulnerable to Stored XSS and HTML Injection
                    var sanitizedRemark = newremark.replace(/(<([^>]+)>)/ig, "");
                    $("#remark" + fvf_main_form_id).html(sanitizedRemark);
                    $(".editRemark" + fvf_main_form_id).data('remark', sanitizedRemark);
                    //@end
                    //$("#remark" + fvf_main_form_id).html(newremark);
                    //$(".editRemark" + fvf_main_form_id).data('remark', newremark);
                    $(".addRemarkbuttons" + fvf_main_form_id).html('');
                },
            });
        } else {
            alert('Failed to update');
            var oldremark = $('.editRemark' + fvf_main_form_id).data('remark');
            $("#remark" + fvf_main_form_id).html(oldremark);
            $(".addRemarkbuttons" + fvf_main_form_id).html('');
        }
    });

    $(document).on('click', '.cancelremark', function() {
        var fvf_main_form_id = $(this).data('id');
        var oldfname = $('.editRemark' + fvf_main_form_id).data('remark');
        $("#remark" + fvf_main_form_id).html(oldfname);
        $(".addRemarkbuttons" + fvf_main_form_id).html('');

    });


    // Function to set a cookie
    function setCookie(cookieName, cookieValue, expirationDays) {
        var d = new Date();
        d.setTime(d.getTime() + (expirationDays * 24 * 60 * 60 * 1000));
        var expires = "expires=" + d.toUTCString();
        document.cookie = cookieName + "=" + cookieValue + ";" + expires + ";path=/";
    }
    // Function to get a cookie
    function getCookie(cookieName) {
        var name = cookieName + "=";
        var decodedCookie = decodeURIComponent(document.cookie);
        var cookieArray = decodedCookie.split(';');
        for (var i = 0; i < cookieArray.length; i++) {
            var cookie = cookieArray[i];
            while (cookie.charAt(0) == ' ') {
                cookie = cookie.substring(1);
            }
            if (cookie.indexOf(name) == 0) {
                return cookie.substring(name.length, cookie.length);
            }
        }
        return "";
    }
    //@maulik@06012025 Function to delete a cookie
    function deleteCookie(name) {
        document.cookie = name + '=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
    }

    // @pravesh@29052024 - Version Control in Workflow Listing
    // #M0107@maulik@01072024 - clone based on user role changes
    function _create_version_copy() {
        var create_Version = $('input[name="clone_type"]:checked').val();
        var create_copy = $('input[name="clone_type"]:checked').val();
        var userRole = <?= $user_role ?>;
        console.log("User Role:", userRole);
        console.log("Create Version:", create_Version);
        //@Maulik@01072024 - Mandatory change based on user role #clone
        if (create_Version == 'create_new_type_version' && (userRole == 2 || userRole == 7)) {
            $('.selectOptionFD').css('display', 'block');
            $('.destinationFD').css('display', 'none');
            $('#select_option').val(0);
            $('#remark').val('');
            $('.remark_error').html('');
        } else if (create_copy == 'create_a_copy' && (userRole == 2 || userRole == 7)) {
            $('.selectOptionFD').css('display', 'block');
            $('.destinationFD').css('display', 'block');
            $('#select_option').val(0);
            $('#remark').val('');
            $('.remark_error').html('');
        } else if (create_Version == 'create_new_type_version' && userRole == 5) {
            $('.selectOptionFD').css('display', 'block');
            $('.destinationFD').css('display', 'none');
            $('#select_option').val(0);
            $('#remark').val('');
            $('.remark_error').html('');
        } else if (create_copy == 'create_a_copy' && userRole == 5) {
            $('.selectOptionFD').css('display', 'block');
            $('.destinationFD').css('display', 'none');
            $('#select_option').val(0);
            $('#remark').val('');
            $('.remark_error').html('');
        }
    }

    function openChecksheetModal_kiran22042024(formId, formName, workflowApproveStatus) {
        var host = "<?php echo $_SERVER['HTTP_HOST']; ?>"; // @maulik@07032025 - ## host name
        var hero_url = "<?= HERO_URL?>";
        // Reset modal content before applying conditions
        $("#clone_chesheet_modal .clonning_checksheet_name").text('Clone - ' + formName);

        // Reset radio buttons and form elements
        $('input[type=radio][name=clone_type]').parent().show(); // Show all radio buttons
        $('input[type=radio][name=clone_type]').prop("checked", false); // Uncheck all radio buttons
        $('.destination_dd').hide(); // Hide destination dropdown by default
        $("#clone_chesheet_modal .create_new_version").show(); // Show "create new version" by default

        if (workflowApproveStatus == '7' ) { //@gunjan@20012025 - added NDP Master status(9) condition 
            // Hide the first radio button
            $("#clone_chesheet_modal input[name=form_id]").val(formId);
            $('input[type=radio][name=clone_type][value="without_question"]').parent().hide();

            // Check and trigger click event for the second radio button
            $('input[type=radio][name=clone_type][value="create_a_copy"]').prop("checked", true).trigger('click');

            // Hide the "create new version" option
            $("#clone_chesheet_modal .create_new_version").hide();

        }
        //@gunjan@20012025 - added NDP Master status(9) condition to hide with question dropdown and create_new_version radio button
        else if(workflowApproveStatus == '9'){
             // Hide the first radio button
             $("#clone_chesheet_modal input[name=form_id]").val(formId);
            $('input[type=radio][name=clone_type][value="without_question"]').parent().hide();

            // Check and trigger click event for the second radio button
            $('input[type=radio][name=clone_type][value="create_a_copy"]').prop("checked", true).trigger('click');

            // Hide the "create new version" option
            $("#clone_chesheet_modal .create_new_version").hide();
            
            // Hide the "Without Questions" option in the select dropdown
            $('#select_option option[value="with_question"]').hide();

            //@kiran@18042025-Improvement: Information is not relevant for client want to hide the information, also preselected information be store in back end
            $('#select_option option[value="without_question"]').prop('selected', true);
            //end
        }
        //@end
        //@maulik@07032025 - added condition to hide create copy radio button if workflow approval status is 1,2 and 10 1:accept, 2:reject, 10:npd draft
        // else if(host == 'dfos.azurewebsites.net' && (workflowApproveStatus == '1' || workflowApproveStatus == '2' || workflowApproveStatus == '10')){
        else if(host == hero_url && (workflowApproveStatus == '1' || workflowApproveStatus == '2' || workflowApproveStatus == '10')){
        // else if(workflowApproveStatus == '1' || workflowApproveStatus == '2' || workflowApproveStatus == '10'){
             // Hide the first radio button
            $("#clone_chesheet_modal input[name=form_id]").val(formId);
            $('input[type=radio][name=clone_type][value="without_question"]').parent().hide();
            $('#select_option option[value="with_question"]').hide();//@kiran@28032205-Bug :- Like when cloning a "NPD Master", it just shows "Create a Copy". So In Case Cloning from "NPD Draft" and "Accepted" It should only show "Create a Version". 2. And, On creating a version from "NPD Draft" and "Accepted", it should create "NPD Dr
            
            // Check and trigger click event for the second radio button
            $('input[type=radio][name=clone_type][value="create_new_type_version"]').prop("checked", true).trigger('click');

            // Hide the "create new version" option
            $("#clone_chesheet_modal .create_copy").hide();

            //@kiran@18042025-Improvement: Information is not relevant for client want to hide the information, also preselected information be store in back end
            $('#select_option option[value="without_question"]').prop('selected', true);
            //end
        }
        // end@maulik
        else {
            // Reset form for other workflowApproveStatus values
            $('#versionCopy').trigger("reset"); // Reset the form

            _create_version_copy();
            $("#clone_chesheet_modal input[name=form_id]").val(formId);

            // Select the correct destination
            $('#clone_destination').val('<?= $currentModuleId ?>').trigger('change');

            // Handle dropdown display and select2 reinitialization
            unbindSelect2();
            bindSelect2();
            $('.destination_dd').show();

            // Check the second radio button and trigger click
            $('input[type=radio][name=clone_type][value="with_question"]').prop("checked", true).trigger('click');
        }

        // Show the modal
        $("#clone_chesheet_modal").modal("show");
    }

    // backup of openChecksheetModal()
    function openChecksheetModal06092024_maulik(formId, formName) {
        $('#versionCopy').trigger("reset"); // @pravesh@29052024 - for reset form
        _create_version_copy();
        $("#clone_chesheet_modal .clonning_checksheet_name").text('Clone - ' + formName);
        $("#clone_chesheet_modal input[name=form_id]").val(formId);
        $('#clone_destination').val('<?= $currentModuleId ?>').trigger('change');
        unbindSelect2();
        bindSelect2();
        $('.destination_dd').show();
        $('input[type=radio][name=clone_type][value="with_question"]').prop("checked", true);
        $("#clone_chesheet_modal").modal("show");
    }


    // @gunjan@09072024 - function for open popup to update form name
    function openFormNameModal(formId, formName) {
        // $('#versionCopy').trigger("reset"); 
        // _create_version_copy();
        // $("#clone_chesheet_modal .clonning_checksheet_name").text('Clone - ' + formName);
        // $("#clone_chesheet_modal input[name=form_id]").val(formId);
        // $('#clone_destination').val('<?= $currentModuleId ?>').trigger('change');
        // unbindSelect2();
        // bindSelect2();
        // $('.destination_dd').show();
        // $('input[type=radio][name=clone_type][value="with_question"]').prop("checked", true);
        //$('#formName').val(formName);
        $('#formName').val(decodeURIComponent(formName)); //@kiran@25092024 - Bug :-Upon name append the DICE name under the flowy is not updated Form name
        $('#formId').val(formId);
        $("#edit_formName_modal").modal("show");
    }

    // @Nilesh@25072025# form clone remark edit model
    function openFormRemarkModal(formId, formRemark){
        $('#formRemark').val(decodeURIComponent(formRemark)); 
        $('#formRemarkId').val(formId);
        $("#edit_formremark_modal").modal("show");
    }
    // end

    function unbindSelect2() {
        if ($("#clone_destination").data('select2')) {
            $("#clone_destination").select2('destroy');
        }
    }

    function bindSelect2() {
        // $('#clone_destination').select2({
        //     placeholder: "Select CheckSheet",
        //     //dropdownParent: $("#clone_chesheet_modal")
        // });

        $('#clone_destination').select2({
            dropdownParent: $('#clone_chesheet_modal')
        });
    }
</script>

<script type="text/javascript">
    $("#sample_1").on("click", ".sub_form_model", function() {
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiNewController/getForms',
                data: {
                    fvf_main_form_id: fvf_main_form_id,
                    flag: 'sub_form'
                },
                success: function(response) {
                    $(".sub_form_model_div").html(response);
                    $('#sub_form_model').modal('toggle');
                    $(".subform_enabledisable").bootstrapSwitch();
                },
            });
        }
    });

    $("#sample_1").on("click", ".secondary_form_model", function() {
        var fvf_main_form_id = $(this).attr("rel");
        if (fvf_main_form_id) {
            $.ajax({
                type: 'get',
                url: site_url + 'admin/form_via_form/FormViaFormGuiNewController/getForms',
                data: {
                    fvf_main_form_id: fvf_main_form_id,
                    flag: 'secondary_form',
                },
                success: function(response) {
                    $(".secondary_form_model_div").html(response);
                    $('#secondary_form_model').modal('toggle');
                    $(".secondary_form_enabledisable").bootstrapSwitch();
                },
            });
        }
    });

    function escapeHtml(text) {
        return $('<div>').text(text == null ? '' : String(text)).html();
    }

    function renderUserListContent(data, columnId, type, rowId) {
        if (type && type !== 'display') {
            return data || '';
        }

        if (!data) {
            return '';
        }

        var users = String(data).split(',').map(function(name) {
            return name.trim();
        }).filter(function(name) {
            return name.length > 0;
        });

        if (!users.length) {
            return '';
        }

        var maxVisible = 3;
        var listId = columnId + '_' + rowId;
        var hiddenCount = users.length - maxVisible;
        var html = '<div class="sf-user-list" data-column="' + columnId + '" data-list-id="' + listId + '" data-export="' + escapeHtml(data) + '">';

        users.forEach(function(name, index) {
            var isHidden = index >= maxVisible;
            html += '<span class="sf-user-chip' + (isHidden ? ' sf-user-chip--collapsible' : '') + '"' +
                (isHidden ? ' style="display:none;"' : '') + '>' + escapeHtml(name) + '</span>';
        });

        if (hiddenCount > 0) {
            html += '<a href="#" class="sf-user-list__toggle sf-user-list__toggle--more" data-list-id="' + listId + '" data-more-count="' + hiddenCount + '">+' + hiddenCount + ' more</a>';
        }

        html += '</div>';
        return html;
    }

    function renderContent(data, columnId) {
        var maxLength = 50;
        var content = data;

        if (data != null && data.length > maxLength) {
            content = '<span class="truncated">' + data.substr(0, maxLength) + '</span>' +
                '<span class="complete" style="display:none;">' + data + '</span>' +
                '<div style="margin-left:3px;"><a href="#" class="show-more">View More...</a></div>';
        }

        // Add a data attribute to the link to identify the column
        content = '<div data-column="' + columnId + '">' + (content != null ? content : "") + '</div>';
        return content;
    }

    $(document).on('click', '.show-more, .show-less', function(e) {
        e.preventDefault();
        var $container = $(this).closest('[data-column]');
        var $truncated = $container.find('.truncated');
        var $complete = $container.find('.complete');
        var $link = $container.find('.show-more, .show-less');

        if ($link.hasClass('show-more')) {
            $truncated.hide();
            $complete.show();
            $link.text('View Less...').removeClass('show-more').addClass('show-less');
        } else {
            $truncated.show();
            $complete.hide();
            $link.text('View More...').removeClass('show-less').addClass('show-more');
        }
    });

    $(document).on('click', '.sf-user-list__toggle--more', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var listId = $btn.data('list-id');
        var $list = $('.sf-user-list[data-list-id="' + listId + '"]');
        var hiddenCount = $btn.data('more-count');
        var isExpanded = $btn.hasClass('is-expanded');

        if (isExpanded) {
            $list.find('.sf-user-chip--collapsible').hide();
            $btn.text('+' + hiddenCount + ' more').removeClass('is-expanded');
        } else {
            $list.find('.sf-user-chip--collapsible').css('display', 'inline-block');
            $btn.text('Show less').addClass('is-expanded');
        }
    });


    function go() {
        window.history.back()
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
<!-- #Maulik@19062024 - dynamic variable -->
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
    var dynamicVariables = {
        module_id: <?= json_encode(isset($currentModuleId) ? $currentModuleId : ''); ?>,
        form_id: <?= json_encode(isset($approval_data->fvf_main_form_id) ? $approval_data->fvf_main_form_id : ''); ?>,
        audit_id: <?= json_encode(isset($fvf_main_audit_id) ? $fvf_main_audit_id : ''); ?>,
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

<!-- @maulik@041020224 - ##disable spetial characters while editing form name -->
<script type="text/javascript">
    $(document).on('keypress', '[name="formName"]', function(e) {
        //var regex = new RegExp("^[a-zA-Z0-9- ]+$");//@kiran@17032025-line commented
        var regex = new RegExp("^[a-zA-Z0-9_\\- ,.!?();:#@^&*$]+$");//@kiran@17032025-Improvement - Full Stop ,Invert comma and other punctuation marks are not updated
        var key = String.fromCharCode(e.which);

        if (!regex.test(key)) {
            e.preventDefault(); // Prevent input if it doesn't match the allowed characters
        }
    });
</script>
<!-- end@maulik@041020224 -->

<!-- @Nilesh@20032026##-workflowassignusers -->
<script type="text/javascript">
$(document).on("click", '.users_mainform_model', function(){
    var fvf_main_form_id = $(this).attr("rel");
    //@mitesh@04052026#BulkAddRemoveMainFormUsers
    var is_bulk = false;
    var bulk_type = "";
    if(fvf_main_form_id == 'bulk_add' || fvf_main_form_id == 'bulk_remove'){
        is_bulk = true;
        bulk_type = fvf_main_form_id;
        //@mitesh@31072026#WorkflowCheckboxPersist - Use persisted IDs (survives search clear/redraw)
        let selectedIds = (typeof window.getWorkflowSelectedFormIds === 'function')
            ? window.getWorkflowSelectedFormIds()
            : $('.rowCheckbox:checked:not(#checkAll)').map(function () { return $(this).val(); }).get().filter(Boolean);

        fvf_main_form_id = selectedIds.join(",");
    }
    //end@mitesh@04052026#BulkAddRemoveMainFormUsers
    if (fvf_main_form_id) {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/form_via_form/FormViaFormGuiNewController/getFormAssignedUsers',
            data: {
                fvf_main_form_id: fvf_main_form_id,
                is_bulk: is_bulk?1:0, //@mitesh@04052026#BulkAddRemoveMainFormUsers
                bulk_type: bulk_type, //@mitesh@04052026#BulkAddRemoveMainFormUsers
            },
            success: function(response) {
                // console.log('resp',response)
                var isRemove = bulk_type === 'bulk_remove';
                var modalMode = isRemove ? 'remove' : 'assign';
                var modalTitle = isRemove ? 'Remove Users' : 'Assign Users';
                var modalSubtitle = isRemove
                    ? 'Select users you want to remove from the selected form(s)'
                    : (is_bulk ? 'Select users to assign across the selected form(s)' : 'Select users to assign to this main form');

                $('#users_mainform_model').attr('data-mode', modalMode);
                $('#modal_title').text(modalTitle);
                $('#modal_subtitle').text(modalSubtitle);
                $(".users_mainform_model_div").html(response);
                $(".users_mainform_model_div .sf-user-submit-btn").text(isRemove ? 'Remove Users' : 'Assign Users');
                $('#users_mainform_model').modal('toggle');
            },
        });
    }
});
</script>
<!-- end -->

<!-- // @maulik@07112024 - ## add view more and view less feature in main form name -->
<script type="text/javascript">
    function toggleViewMore(fvf_main_form_id) {
        const shortText = document.querySelector(`.formNameShort${fvf_main_form_id}`);
        const fullText = document.querySelector(`.formNameFull${fvf_main_form_id}`);
        const viewMoreLink = document.querySelector(`.viewMoreLink${fvf_main_form_id}`);

        if (shortText.style.display === 'none') {
            // Show truncated version
            shortText.style.display = 'inline';
            fullText.style.display = 'none';
            viewMoreLink.innerText = 'View more';
        } else {
            // Show full version
            shortText.style.display = 'none';
            fullText.style.display = 'inline';
            viewMoreLink.innerText = 'View less';
        }
    }
</script>

<!-- @Maulik@18122024 -##issendtomaster -->
<script type="text/javascript">
    $(document).on('click', '.send-to-master', function(e) {
        e.preventDefault();

        // Get data attributes from the button
        var $button = $(this);
        var formId = $button.data('form-id');

        // API endpoint and parameters
        var apiUrl = site_url + 'admin/form_via_form/FormViaFormGuiNewController/sendToMaster';
        var postData = {
            form_id: formId
        };

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure want to send this workflow to master?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancel',
            confirmButtonText: 'Yes',
        }).then((result) => {
            if (result.isConfirmed) {
                // Make the API call
                $.ajax({
                    url: apiUrl,
                    method: 'POST',
                    data: postData,
                    dataType: 'json', // Ensure the response is parsed as JSON
                    success: function(response) {
                        if (response.success) {
                            // Swal.fire("Success!", response.message, "success");
                            Swal.fire({
                                title: "Success!",
                                text: response.message,
                                icon: "success"
                            }).then(() => {
                                // location.reload();
                                $('#sample_1').DataTable().draw();
                            });
                            $button.closest('td').html('');
                        } else {
                            Swal.fire("Error!", response.message, "error");
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire("Error!", error, "error");
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                Swal.fire("Error!", "No changes were made.", "error");
            }
        });

    });

    function getCloneAssignedUsersDropdownParent($select) {
        var $section = $select.closest('.sf-clone-users-section');
        return $section.length ? $section : $('#clone_chesheet_modal');
    }

    function alignCloneAssignedUsersDropdown($select) {
        var instance = $select.data('select2');
        if (!instance || !instance.$dropdown || !instance.$container) {
            return;
        }

        var $container = instance.$container;
        var $dropdown = instance.$dropdown;
        var $parent = instance.options.get('dropdownParent');

        if (!$parent || !$parent.length) {
            return;
        }

        if ($parent.css('position') === 'static') {
            $parent.css('position', 'relative');
        }

        var containerOffset = $container.offset();
        var parentOffset = $parent.offset();

        $dropdown.css({
            position: 'absolute',
            top: (containerOffset.top - parentOffset.top + $container.outerHeight()) + 'px',
            left: (containerOffset.left - parentOffset.left) + 'px',
            width: $container.outerWidth() + 'px',
            marginTop: 0,
            marginBottom: 0
        });

        $dropdown.removeClass('select2-dropdown--above').addClass('select2-dropdown--below');
    }

    function initCloneAssignedUsersSelect2($select) {
        if (!$select || !$select.length) {
            return;
        }

        if ($select.data('select2')) {
            $select.select2('destroy');
        }

        $select.select2({
            placeholder: "Please select a user",
            width: '100%',
            dropdownParent: getCloneAssignedUsersDropdownParent($select)
        });

        $select.off('select2:open.cloneUserAlign').on('select2:open.cloneUserAlign', function() {
            var $el = $(this);
            window.requestAnimationFrame(function() {
                alignCloneAssignedUsersDropdown($el);
            });
        });
    }

    //@kiran@22012025#checksheetclonenewkiran
    initCloneAssignedUsersSelect2($("#clone_assigned_users"));
    $("#clone_destination").on('change', function(e) {
        let module_id = $(this).val();
        let current_module_id = `<?=$currentModuleId;?>`;
        $(".clone_assigneduserdiv").hide();
        
        if (module_id !== current_module_id) {
            $(".clone_assigneduserdiv").show();
            $.ajax({
                type: 'GET',
                url: '<?= site_url('admin/formviaform/form/clone-users'); ?>',
                data: { module_id: module_id },
                dataType: 'json',
                success: function(response) {
                    console.log("Parsed JSON response:", response);
                    if (response.success) {
                        var usrdrp = $("#clone_assigned_users");
                        usrdrp.empty();
                        usrdrp.select2('destroy').empty();
                        if (response.data.length) {
                            //usrdrp.append("<option value=\"\">Please select a user</option>");
                            response.data.forEach(function(user) {
                                usrdrp.append(`<option value="${user.user_id}">${user.name}</option>`);
                            });
                        } else {
                            usrdrp.append("<option value=\"\">No users found</option>");
                        }

                        // @mitesh@12052025#clone_workflow_selectAllUsers
                        $('#selectAllUsers').prop("checked",false);

                        initCloneAssignedUsersSelect2(usrdrp);
                    } else {
                        var usrdrp = $("#clone_assigned_users");
                        usrdrp.empty();
                        alert(response.message || "An error occurred.");
                    }
                },
                error: function(xhr, status, error) {
                    var usrdrp = $("#clone_assigned_users");
                    usrdrp.empty();
                    console.error("AJAX Error:", error);
                }
            });
        }
    });
    //@end@kiran
</script>

<!-- @kiran@22042025 - Improvement: Information is not relevant for client want to hide the information, also preselected information be store in back end-->
<script type="text/javascript">
    $(document).on('click', '.js-open-clone-checksheet', function (event) {
        event.preventDefault();
        var $link = $(this);
        openChecksheetModal(
            $link.attr('data-form-id'),
            $link.attr('data-form-name'),
            $link.attr('data-approve-status')
        );
    });

    /**
     * Opens the checksheet cloning modal with appropriate options based on workflow approval status
     * @param {string} formId - The ID of the form to clone
     * @param {string} formName - The name of the form to clone
     * @param {string} workflowApproveStatus - The workflow approval status of the form
     */
    function openChecksheetModal(formId, formName, workflowApproveStatus) {
        const host = "<?php echo $_SERVER['HTTP_HOST']; ?>";
        const modal = $("#clone_chesheet_modal");
        const clone_form = $("#versionCopy");
        const cloneTypeRadios = $('input[type=radio][name=clone_type]');
        const selectOptionDropdown = $('#select_option');
        const heroUrl = '<?=HERO_URL;?>';
        let userRole = `<?=$user_role;?>`;
        
        //@mitesh@09022026#WorflowVersioning
        $.ajax({
            url: '<?= site_url('admin/form_via_form/FormViaFormGuiNewController/isPreviousVesrionRejected'); ?>',
            type: 'GET',
            data: { formId: formId },
            dataType: 'json',
            success: function(response) {
                if (response.status == 1) {
                    modal.find("input#create_new_type_version").attr('disabled',true).prop('checked',false);
                    $(".normal_status_label").hide();
                    $(".rejected_status_label").show();
                }
                else{
                    modal.find("input#create_new_type_version").attr('disabled',false).prop('checked',true);
                    $(".normal_status_label").show();
                    $(".rejected_status_label").hide();
                }
            }
        });
        /*
            Pending = 0
            Accepted = 1
            Reject = 2
            Draft = 3
            Sent for Acceptance = 4
            Pending at Approver 2 = 6
            Master File = 7
            Hidden = 8
            NPD Master = 9
            NPD Draft = 10
            NPD QAV = 11
            Hold = 14
        */

        // Initialize modal with default state
        resetModalState();
        
        // Set common values
        modal.find(".clonning_checksheet_name").text(`Clone - ${formName}`);
        modal.find("input[name=form_id]").val(formId);
        
        // Handle different workflow approval status cases
        if (workflowApproveStatus === '7' || workflowApproveStatus === '9') {
            handleNpdDraftAndMasterFileStatus();
            
            if (workflowApproveStatus === '9') {
                handleNpdMasterSpecificCases();
            }

            if(host == heroUrl){
                handleSingleOptionCases();
            }
        } 
        else if (isHeroWithSpecificStatuses(host, workflowApproveStatus) && userRole != 2) {
            handleHeroSpecificCases();
        } 
        else {
            handleDefaultCase();
        }
        
        // Show the modal
        modal.modal("show");

        // Helper functions
        function resetModalState() {
            // Reset UI elements to default state
            cloneTypeRadios.parent().show();
            cloneTypeRadios.prop("checked", false);
            $('.destination_dd').hide();
            modal.find(".create_new_version").show();
            selectOptionDropdown.find('option').show();
        }

        function handleNpdDraftAndMasterFileStatus() {
            // Hide "without question" option and show "create a copy"
            $('input[type=radio][name=clone_type][value="create_a_copy"]')
                .prop("checked", true)
                .trigger('click');
            unbindSelect2();//@kiran@29042025 - module search filter issue resolved
            bindSelect2();//@kiran@29042025 - module search filter issue resolved
            modal.find(".create_new_version").hide();
        }
        
        function handleNpdMasterSpecificCases() {
            // NDP Master specific handling
            selectOptionDropdown.find('option[value="with_question"]').hide();
            selectOptionDropdown.find('option[value="without_question"]').prop('selected', true);
        }

        function isHeroWithSpecificStatuses(host, status) {
            return host == heroUrl && ['1', '2', '10'].includes(status);
        }

        function handleHeroSpecificCases() {
            // DFOS specific handling for certain statuses
            $('input[type=radio][name=clone_type][value="without_question"]').parent().hide();
            selectOptionDropdown.find('option[value="with_question"]').hide();
            
            $('input[type=radio][name=clone_type][value="create_new_type_version"]')
                .prop("checked", true)
                .trigger('click');
                
            modal.find(".create_copy").hide();
            selectOptionDropdown.find('option[value="without_question"]').prop('selected', true);

            // Hide UI elements and set hidden values when only one option exists
            handleSingleOptionCases();
        }

        function handleDefaultCase() {
            // Default case handling
            $('#versionCopy').trigger("reset");
            _create_version_copy();
            
            $('#clone_destination').val('<?= $currentModuleId ?>').trigger('change');
            
            unbindSelect2();
            bindSelect2();
            $('.destination_dd').show();
            
            $('input[type=radio][name=clone_type][value="with_question"]')
                .prop("checked", true)
                .trigger('click');
        }
        
        function handleSingleOptionCases() {
            
            $('#hidden_clone_type').remove();
            $('#hidden_select_option').remove();

            // Handle clone_type radio buttons
            const availableCloneTypes = $('input[type=radio][name=clone_type]').filter(function() {
                return $(this).closest('.form-check').css('display') !== 'none';
            });
            if (availableCloneTypes.length === 1) {
                const selectedValue = availableCloneTypes.val();
                const containerDiv = availableCloneTypes.closest('.form-check');
                // Hide the entire container div
                containerDiv.hide();
                // Add hidden input with the selected value
                clone_form.append(`<input type="hidden" id="hidden_clone_type" name="clone_type" value="${selectedValue}" />`);
            }
            
            // Handle select_option dropdown
            const selectOptionContainer = $('.selectOptionFD');
            const visibleOptions = $('#select_option option').filter(function() {
                return $(this).css('display') !== 'none' && $(this).val() !== '0';
            });
            if (visibleOptions.length === 1) {
                const selectedValue = visibleOptions.val();
                // Hide the entire container div
                selectOptionContainer.hide();
                // Add hidden input with the selected value
                clone_form.append(`<input type="hidden" id="hidden_select_option" name="select_option" value="${selectedValue}" />`);
                // Also hide the label if it exists separately
                $('label.select_option').hide();
            }
        }
    }
</script>
<!-- @end@kiran -->


<!-- @Nilesh@27102025#check all checkbox selected and download selected checkbox qr code in pdf -->
<!-- //@mitesh@31072026#WorkflowCheckboxPersist - Persist row selections across search/page redraw (UI only) -->
<script>
	window.workflowSelectedFormIds = window.workflowSelectedFormIds || new Set();

	window.getWorkflowSelectedFormIds = function () {
		return Array.from(window.workflowSelectedFormIds);
	};

	window.syncWorkflowBulkUserButtons = function () {
		var anyChecked = window.workflowSelectedFormIds.size > 0;
		if (anyChecked) {
			$('#assignUserBtn').show();
			$('#removeUserBtn').show();
		} else {
			$('#assignUserBtn').hide();
			$('#removeUserBtn').hide();
		}
	};

	window.syncWorkflowCheckAllState = function () {
		var $rows = $('#sample_1 tbody .rowCheckbox:not(#checkAll)');
		if (!$rows.length) {
			$('#checkAll, .checkAll').prop('checked', false);
			return;
		}
		var allChecked = $rows.length === $rows.filter(':checked').length;
		$('#checkAll, .checkAll').prop('checked', allChecked);
	};

	window.restoreWorkflowSelectedCheckboxes = function () {
		$('#sample_1 tbody .rowCheckbox:not(#checkAll)').each(function () {
			var id = String($(this).val() || $(this).attr('rel') || '');
			if (!id) return;
			$(this).prop('checked', window.workflowSelectedFormIds.has(id));
		});
		window.syncWorkflowCheckAllState();
		window.syncWorkflowBulkUserButtons();
	};

	$(document).ready(function () {
		//@mitesh@31072026#WorkflowCheckboxPersist - Track individual row toggles in persisted set
		$(document).on('change', '#sample_1 tbody .rowCheckbox:not(#checkAll)', function () {
			var id = String($(this).val() || $(this).attr('rel') || '');
			if (!id) return;
			if ($(this).prop('checked')) {
				window.workflowSelectedFormIds.add(id);
			} else {
				window.workflowSelectedFormIds.delete(id);
			}
			window.syncWorkflowCheckAllState();
			window.syncWorkflowBulkUserButtons();
		});

		//@mitesh@31072026#WorkflowCheckboxPersist - Select-all applies to current page rows only
		$(document).on('change', '#checkAll, .checkAll', function () {
			var checked = $(this).prop('checked');
			$('#checkAll, .checkAll').prop('checked', checked);
			$('#sample_1 tbody .rowCheckbox:not(#checkAll)').each(function () {
				var id = String($(this).val() || $(this).attr('rel') || '');
				$(this).prop('checked', checked);
				if (!id) return;
				if (checked) {
					window.workflowSelectedFormIds.add(id);
				} else {
					window.workflowSelectedFormIds.delete(id);
				}
			});
			window.syncWorkflowBulkUserButtons();
		});
	});

    //  Works even for dynamically created buttons
	$(document).on("click", "#qrcode-btn", function() {
		let offset_start = $(this).attr('rel');
		let page_limit   = $(this).attr('data-id');

        var sort_order = $('#sort_order').val();

		//@mitesh@31072026#WorkflowCheckboxPersist - Prefer persisted selections for QR export
		var selectedIds = (typeof window.getWorkflowSelectedFormIds === 'function')
			? window.getWorkflowSelectedFormIds()
			: Array.from(document.querySelectorAll('#sample_1 tbody .rowCheckbox:checked:not(#checkAll)')).map(function (cb) {
				return cb.getAttribute('rel') || cb.value;
			}).filter(Boolean);

		var fvf_main_form_id = String(selectedIds);

		if (fvf_main_form_id.length > 0) {
			var pdf_url = base_url + "admin/form_via_form/FormViaFormGuiNewController/QRCodePDF?fvf_main_form_ids= " + fvf_main_form_id + "&sort=" + sort_order;
		}else{
			var pdf_url = base_url + "admin/form_via_form/FormViaFormGuiNewController/QRCodePDF?offset=" + offset_start + "&limit=" + page_limit + "&sort=" + sort_order;
		}
		
		window.open(pdf_url);
	});
</script>
<!-- end -->
