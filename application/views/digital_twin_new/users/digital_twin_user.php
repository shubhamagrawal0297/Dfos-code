<?php
$this->load->view("layout/header");
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

// @maulik @30082024 ##userpersona
$isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_edit'
));

$isDeleteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_delete'
));
$isAddButtonAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_add'
));
$isMappingAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_mapping'
));
$isBulkUploadAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_bulkupload'
));
$isNotificationAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_notification'
));
$isStatusAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_status'
));
$isAssignSiteAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_site'
));
$isAssignPlantAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_twin_plant'
));

// @maulik @05112024 ##userpersona
$isMFAAvailable = in_array($user_role, [2, 5, 7]) || $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_mfa'
));

$is90DaysPasswordAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'man_digital_twin',
    "access_level_slug" => 'man_digital_90password'
));

//@mitesh@02042025#UserLog
$showLogHistoryIcon = $this->user_role == 2 ? true : false; #2 = Company Admin

$isPasswordResetAvailable = ($user_role == 2); # Company Admin only

// @end@maulik

// $isMandatoryChangePassword = $this->UserPersona->getAccessLevelData(array(
//     "group_id" => $group_id,
//     "screen_slug" => 'man_digital_twin',
//     "access_level_slug" => 'man_digital_mandatory_change_password'
// ));
?>
<style type="text/css">
    #sample_1 th:nth-child(5) {
        min-width: 250px;
    }

    #sample_1 th:nth-child(3),
    #sample_1 th:nth-child(8) {
        min-width: 150px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 200px;
    }

    #sample_1 th:nth-child(6),
    #sample_1 th:nth-child(7),
    #sample_1 th:nth-child(9),
    #sample_1 th:nth-child(10) {
        min-width: 100px;
    }

    .buttons-excel {
        margin-left: 10px;
    }

    th {
        text-transform: uppercase;
    }

    .control_icons {
        cursor: pointer;
    }

    /* @maulik@27092024 */
    .swal2-icon.swal2-warning {
        font-size: 14px !important;
    }

    /* input.select2-search__field { width: auto !important; } */
    .hidden {
        visibility: hidden;
    }

    .dataTables_scroll {
        display: block;
        width: 100% !important;
        max-width: 100%;
    }

    input.select2-search__field:placeholder-shown {
        /* background-color: red !important; */
    }

    #userAddEditView{
        max-width: 100% !important;
        margin:0 !important;
        padding-left:15px;
        margin-top:10px !important;
        margin-bottom:10px !important;
    }
    #map-usermodel{
        max-width: 100% !important;
        margin:0 !important;
        padding-left:15px;
        margin-top:10px !important;
        margin-bottom:10px !important;
    }
    #maparea{
        max-width: 100% !important;
        margin:0 !important;
        padding-left:15px;
        margin-top:10px !important;
        margin-bottom:10px !important;
    }
    #maparea .modal-body {
        max-height: calc(85vh);
        overflow: auto;
    }

    .modal-content{
        margin-top: 5% !important;
    }

</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body mt-4">
            <!-- @bhavesh@24032025 - module selection filter part -->
            <div class="col-md-3 pl-0 hidden md-filter" style="display: flex; position: absolute; margin-left: calc(16vw); margin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 col-sm-12 pl-0 mb-0 moduleSelect">
                    <!-- <label>Module</label> -->
                    <select class="name form-control" name="module[]" id="moduleSelect" style="width: 100%;" multiple="multiple">
                        <!-- <option value="">Select Module</option> -->
                        <?php foreach ($module_list as $module) : ?>
                            <option value="<?= $module->module_id; ?>"><?= $module->module_name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 col-sm-12">
                    <button type="button" class="btn btn-success" id="btnFilterModule" style="padding: 9px 30px;">Apply</button>
                </div>
            </div>
            <!-- @bhavesh@24032025 - End -->
            <table id="sample_1" class="table-bordered display hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Modules</th>
                        <th>User Role</th>
                        <th>User type</th>
                        <th>Department</th>
                        <th>Designation</th> <!-- @maulik@13122024 ## add designation field -->
                        <th>Role Type</th> <!-- @maulik@13122024 ## add role type field -->
                        <th>DOJ</th> <!-- @maulik@13122024 ## add doj field -->
                        <th>Employee ID</th>
                        <th <?= $isStatusAvailable ? '' : 'style="background-color: lightgrey;"' ?>>Status</th>
                        <th <?= $isNotificationAvailable ? '' : 'style="background-color: lightgrey;"' ?>>Email Notification</th>
                        <th <?= $isNotificationAvailable ? '' : 'style="background-color: lightgrey;"' ?>>Push Notification</th>
                        <th <?= $isPasswordResetAvailable ? '' : 'style="background-color: lightgrey;"' ?>>Password Reset</th><!--@gunjan@0312024 ##enable Mandatory Change Password -->
                        <!-- // @maulik @05112024 ##userpersona -->
                        <th <?= $isMFAAvailable ? '' : 'style="background-color: lightgrey;"' ?>>MFA</th> <!--@maulik@27092024 ##MFA-->
                        <th <?= $is90DaysPasswordAvailable ? '' : 'style="background-color: lightgrey;"' ?>>90 Days Password</th> <!--@gunjan@29102024 ##enable 90 days password update-->
                        <!-- //@kiran@25032025#ssoMultiEmail -->
                        <?php //if($user_role == 2):
                        ?>
                        <th>SSO Login</th>
                        <?php //endif;
                        ?>
                        <!-- End -->
                    </tr>
                    </head>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-usermodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 90% !important; 0 auto !important;margin-top:7% !important;margin-bottom:0 !important;">
        <div class="modal-content" style="margin:0 !important; max-width: 100% !important;">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map User
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="mapSitearea" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Site Map
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="map-site-area"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="maparea" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 90% !important; 0 auto !important;margin-top:7% !important;margin-bottom:0 !important;">
        <div class="modal-content" style="margin:0 !important; max-width: 100% !important;">
            <div class="modal-header">
                <h5 class="modal-title">
                    Area Map
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="map-area"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="userAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    User Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="add-userdiv"></div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="qrCodeModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" style="width: 400px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Scan QR
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="userQrCodeDiv">
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/digital-twin-special-access.css?<?= time(); ?>">
<div class="modal fade" id="dtSpecialAccessModal" tabindex="-1" role="dialog" aria-hidden="true" data-save-url="<?= htmlspecialchars(site_url('admin/user/UserController/updateSpecialAccess'), ENT_QUOTES, 'UTF-8'); ?>">
    <div class="modal-dialog dt-sa-dialog" role="document">
        <div class="modal-content dt-sa-shell">
            <div class="dt-sa-hero">
                <div>
                    <p class="dt-sa-kicker">IT Admin</p>
                    <h5 class="dt-sa-title">Special Access</h5>
                    <div class="dt-sa-person">
                        <span class="dt-sa-avatar" id="dtSpecialAccessAvatar">I</span>
                        <span>
                            <span class="dt-sa-user" id="dtSpecialAccessUser">IT Admin</span>
                            <span class="dt-sa-email" id="dtSpecialAccessEmail"></span>
                        </span>
                    </div>
                </div>
                <div class="dt-sa-meter" id="dtSpecialAccessMeter">
                    <strong id="dtSpecialAccessMeterValue">0</strong>
                </div>
                <button type="button" class="dt-sa-close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="dt-sa-form" id="dtSpecialAccessForm" method="post" action="<?= htmlspecialchars(site_url('admin/user/UserController/updateSpecialAccess'), ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                <input type="hidden" name="user_id" id="dtSpecialAccessUserId" value="">
                <div class="dt-sa-toolbar">
                    <div>
                        <p class="dt-sa-count" id="dtSpecialAccessCount">0 of 7 enabled</p>
                        <p class="dt-sa-note">Turn a tool on to grant it. Turning all of them off clears special access.</p>
                    </div>
                    <button type="button" class="dt-sa-text-btn" id="dtSpecialAccessToggleAll">Enable all</button>
                </div>
                <div class="dt-sa-grid">
                    <?php
                    $dtSpecialAccessOptions = array(
                        array('key' => 'can_access_data_api', 'label' => 'Can Access Data API Builder', 'hint' => 'Build and open data APIs', 'tone' => 'api'),
                        array('key' => 'can_access_external_bot_api', 'label' => 'Can Access BOT API Builder', 'hint' => 'Build and open bot APIs', 'tone' => 'bot'),
                        array('key' => 'can_access_data_model_api', 'label' => 'Can Access Data Model', 'hint' => 'Open the data model', 'tone' => 'model'),
                        array('key' => 'can_access_manage_supervisor_jobs', 'label' => 'Can Access Manage Supervisor Jobs', 'hint' => 'Manage supervisor jobs', 'tone' => 'jobs'),
                        array('key' => 'can_access_bulk_assignment', 'label' => 'Can Access Bulk Assignment', 'hint' => 'Assign work in bulk', 'tone' => 'bulk'),
                        array('key' => 'can_access_task_transfer', 'label' => 'Can Access Task Transfer', 'hint' => 'Transfer tasks between users', 'tone' => 'transfer'),
                        array('key' => 'can_access_bold_report_assign', 'label' => 'Can Access Bold Report Assign Users', 'hint' => 'Assign users on Bold Reports', 'tone' => 'report'),
                    );
                    foreach ($dtSpecialAccessOptions as $dtSpecialAccessOption) :
                        $dtSpecialAccessKey = htmlspecialchars($dtSpecialAccessOption['key'], ENT_QUOTES, 'UTF-8');
                        $dtSpecialAccessTone = htmlspecialchars($dtSpecialAccessOption['tone'], ENT_QUOTES, 'UTF-8');
                    ?>
                    <label class="dt-sa-card">
                        <input type="checkbox" name="special_access[<?= $dtSpecialAccessKey; ?>]" value="1" data-sa-key="<?= $dtSpecialAccessKey; ?>">
                        <span class="dt-sa-card__icon dt-sa-card__icon--<?= $dtSpecialAccessTone; ?>"></span>
                        <span class="dt-sa-card__copy">
                            <span class="dt-sa-card__name"><?= htmlspecialchars($dtSpecialAccessOption['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="dt-sa-card__hint"><?= htmlspecialchars($dtSpecialAccessOption['hint'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </span>
                        <span class="dt-sa-switch" aria-hidden="true"></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <div class="dt-sa-foot">
                    <button type="button" class="dt-sa-cancel" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="dt-sa-save" id="dtSpecialAccessSave">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- end  -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<style>
    .m-content {
        max-width: 100%;
    }
    #sample_1_wrapper {
        max-width: 100%;
        margin-top: 0 !important;
    }
    #sample_1_wrapper .user-toolbar {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        gap: 12px;
        width: 100%;
        margin: 0 0 16px;
    }
    #sample_1_wrapper .user-toolbar .dataTables_filter,
    #sample_1_wrapper .user-toolbar .md-filter,
    #sample_1_wrapper .user-toolbar div.dt-buttons {
        float: none !important;
        position: static !important;
        right: auto !important;
        margin: 0 !important;
        min-width: 0;
        text-align: left;
        box-sizing: border-box;
    }
    #sample_1_wrapper .user-toolbar .dataTables_filter {
        /* flex: 0 1 220px; */
        width: 220px;
        max-width: 240px;
    }
    #sample_1_wrapper .user-toolbar .dataTables_filter label {
        display: block;
        width: 100%;
        margin: 0;
        position: relative;
    }
    #sample_1_wrapper .user-toolbar .dataTables_filter input {
        width: 100% !important;
        min-width: 0 !important;
        height: 38px !important;
        margin: 0 !important;
        border: 1px solid #E1E2E9 !important;
        box-sizing: border-box;
        background-color: #fff !important;
    }
    #sample_1_wrapper .user-toolbar #sample_1_filter img {
        position: absolute;
        left: 10px;
        top: 50%;
        margin: 0 !important;
        transform: translateY(-50%);
        width: 14px;
        height: 14px;
    }
    .m-portlet__body > .md-filter {
        display: none !important;
    }
    #sample_1_wrapper .user-toolbar .md-filter {
        display: flex !important;
        /* flex: 0 1 340px; */
        align-items: center;
        gap: 8px;
        width: auto;
        max-width: 420px;
        padding: 0 !important;
        z-index: 2;
    }
    #sample_1_wrapper .user-toolbar .md-filter .moduleSelect,
    #sample_1_wrapper .user-toolbar .md-filter .col-md-4,
    #sample_1_wrapper .user-toolbar .md-filter .col-sm-12 {
        width: auto !important;
        max-width: none !important;
        flex: 0 1 auto !important;
        padding: 0 !important;
        margin: 0 !important;
        min-width: 0;
        height: auto;
    }
    #sample_1_wrapper .user-toolbar .md-filter .moduleSelect {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none;
    }
    #sample_1_wrapper .user-toolbar .md-filter .col-md-4 {
        flex: 0 0 auto !important;
        width: auto !important;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container {
        width: 100% !important;
        max-width: 100% !important;
    }
    /* Same module dropdown as the Machine list: tags wrap inside the box, and the caret stays on the first row. */
    #sample_1_wrapper .user-toolbar .md-filter .select2-container--default .select2-selection--multiple {
        position: relative;
        min-height: 38px !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible;
        border: 1px solid #E1E2E9 !important;
        border-radius: 4px;
        background-color: #fff;
        display: flex;
        align-items: center;
        line-height: normal !important;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-selection--multiple:before {
        top: 16px;
        right: 10px;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        align-items: center;
        flex-wrap: wrap;
        width: 100%;
        margin: 0;
        padding: 4px 44px 4px 8px !important;
        line-height: normal !important;
        overflow: visible;
        white-space: normal;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__choice {
        float: none !important;
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        height: 26px;
        margin: 2px 4px 2px 0 !important;
        padding: 0 6px !important;
        line-height: 24px !important;
        font-size: 13px !important;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__clear {
        position: absolute !important;
        right: 22px;
        top: 8px;
        float: none !important;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 20px !important;
        font-size: 16px !important;
        font-weight: 400;
        z-index: 2;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        position: static !important;
        top: auto !important;
        float: none;
        margin: 0 4px 0 0 !important;
        line-height: 1 !important;
        font-family: inherit;
        font-size: 14px !important;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container .select2-search--inline {
        float: none !important;
        flex: 1 1 90px;
        width: auto;
        min-width: 90px;
        margin: 0;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container .select2-search--inline .select2-search__field {
        margin: 0 !important;
        width: 90px;
        min-width: 90px;
        height: 26px !important;
        line-height: 26px !important;
        font-size: 13px !important;
        font-weight: 400;
        padding: 0 !important;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-search--inline:only-child {
        flex: 1 1 auto;
        min-width: 0;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-search--inline:only-child .select2-search__field {
        width: 100% !important;
        min-width: 0;
    }
    #sample_1_wrapper .user-toolbar .md-filter .select2-container .select2-search--inline .select2-search__field::placeholder {
        color: #6C7D91;
        opacity: 1;
    }
    .machine-module-dropdown {
        border: 1px solid #E1E2E9;
        border-radius: 4px;
    }
    .machine-module-dropdown .select2-results__option {
        padding: 8px 12px;
        font-size: 13px;
        line-height: 1.35;
        white-space: normal;
        word-break: break-word;
    }
    #sample_1_wrapper .user-toolbar #btnFilterModule,
    #sample_1_wrapper .user-toolbar div.dt-buttons .btn,
    #sample_1_wrapper .user-toolbar div.dt-buttons .dt-button {
        height: 38px !important;
        min-height: 38px;
        margin: 0 !important;
        padding: 0 14px !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        box-sizing: border-box;
        line-height: 1;
    }
    #sample_1_wrapper .user-toolbar div.dt-buttons {
        display: flex !important;
        flex: 0 0 auto;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        width: auto;
        margin-left: auto !important;
    }
    #sample_1_wrapper .user-toolbar div.dt-buttons .btn,
    #sample_1_wrapper .user-toolbar div.dt-buttons .dt-button,
    #sample_1_wrapper .user-toolbar div.dt-buttons .btn-white,
    #sample_1_wrapper .user-toolbar button.dt-button.buttons-excel {
        width: auto !important;
    }
    #sample_1_wrapper .dataTables_scroll,
    #sample_1_wrapper .dataTables_scrollHead,
    #sample_1_wrapper .dataTables_scrollBody {
        width: 100% !important;
        max-width: 100%;
    }
    #sample_1_wrapper .dataTables_scrollBody {
        overflow-x: auto !important;
    }
    @media (max-width: 1199px) {
        #sample_1_wrapper,
        #sample_1_wrapper .user-toolbar {
            max-width: 100%;
            min-width: 0;
        }
        #sample_1_wrapper .user-toolbar {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.3fr);
            align-items: center;
            gap: 10px;
            overflow: visible;
        }
        #sample_1_wrapper .user-toolbar .dataTables_filter {
            grid-column: 1;
            grid-row: 1;
            width: 100%;
            max-width: none;
        }
        #sample_1_wrapper .user-toolbar .md-filter {
            grid-column: 2;
            grid-row: 1;
            display: flex !important;
            flex-direction: row !important;
            align-items: center;
            width: 100%;
            max-width: none;
            height: auto;
        }
        #sample_1_wrapper .user-toolbar .md-filter .moduleSelect {
            flex: 1 1 auto !important;
            max-width: none;
        }
        #sample_1_wrapper .user-toolbar div.dt-buttons {
            grid-column: 1 / -1;
            grid-row: 2;
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin-left: 0 !important;
            gap: 10px;
            overflow: visible;
            white-space: normal !important;
            height: auto !important;
        }
        #sample_1_wrapper .user-toolbar div.dt-buttons .btn,
        #sample_1_wrapper .user-toolbar div.dt-buttons .dt-button,
        #sample_1_wrapper .user-toolbar div.dt-buttons .btn-white,
        #sample_1_wrapper .user-toolbar button.dt-button.buttons-excel {
            flex: 0 0 auto !important;
            width: auto !important;
            max-width: 100%;
            min-width: max-content;
        }
    }

    /* Keep the user form below the fixed app header. The title and close stay put; the fields scroll. */
    #userAddEditView.modal.show {
        margin: 0 !important;
        padding-top: 88px !important;
        overflow: hidden !important;
    }
    #userAddEditView .modal-dialog {
        max-width: 90% !important;
        width: 90%;
        min-height: 0 !important;
        height: auto !important;
        margin: 0 auto 12px !important;
    }
    #userAddEditView .modal-content {
        margin: 0 !important;
        max-height: calc(100vh - 108px);
        display: flex;
        flex-direction: column;
        overflow: visible;
    }
    #userAddEditView .modal-header {
        flex: 0 0 auto;
    }
    #userAddEditView .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        max-height: calc(100vh - 180px);
        overflow-y: auto;
    }
    @media (max-width: 992px) {
        #userAddEditView.modal.show {
            padding-top: 68px !important;
        }
        #userAddEditView .modal-content {
            max-height: calc(100vh - 88px);
        }
        #userAddEditView .modal-body {
            max-height: calc(100vh - 160px);
        }
    }
    
    /* @media (max-width: 767px) {
        /* Mobile layout fixes for toolbar spacing */
        /* #sample_1_wrapper .user-toolbar {
            display: block !important;
            height: auto !important;
        }
        #sample_1_wrapper .user-toolbar > .dataTables_filter,
        #sample_1_wrapper .user-toolbar > .md-filter,
        #sample_1_wrapper .user-toolbar > div.dt-buttons {
            display: block !important;
            position: static !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 0 15px 0 !important;
            padding: 0 !important;
        } 
        #sample_1_wrapper .user-toolbar .md-filter {
            display: flex !important;
            flex-direction: row !important;
            align-items: stretch !important;
            gap: 8px !important;
        }
        #sample_1_wrapper .user-toolbar .md-filter .moduleSelect {
            flex: 1 1 auto !important;
            max-width: none !important;
            width: auto !important;
            margin: 0 !important;
        }
        #sample_1_wrapper .user-toolbar div.dt-buttons {
            display: flex !important;
            flex-wrap: wrap !important;
            justify-content: flex-start !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            gap: 8px !important;
            overflow: visible !important;
            height: auto !important;
        }
        #sample_1_wrapper .user-toolbar div.dt-buttons .btn,
        #sample_1_wrapper .user-toolbar div.dt-buttons .dt-button {
            flex: 0 0 auto !important;
            width: auto !important;
            max-width: 100% !important;
            min-width: max-content;
            margin: 0 !important;
        }

        #sample_1_wrapper .dataTables_length,
        #sample_1_wrapper .dataTables_info,
        #sample_1_wrapper .dataTables_paginate {
            float: none !important;
            width: 100%;
            text-align: left !important;
            margin-left: 0 !important;
        }
        .m-portlet .m-portlet__body {
            padding: 12px !important;
        }
        #map-usermodel .modal-dialog,
        #mapSitearea .modal-dialog,
        #maparea .modal-dialog,
        #userAddEditView .modal-dialog {
            margin: 8px auto !important;
            max-width: calc(100% - 16px) !important;
        }
    } */

    /* @shiv.shankar - 23/11/26 - added styles for mobile view */
    @media (max-width: 767px) {
        /* Mobile layout fixes for toolbar */
        #sample_1_wrapper .user-toolbar {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        #sample_1_wrapper .user-toolbar .dataTables_filter {
            width: 100%;
            max-width: 100%;
        }
        #sample_1_wrapper .user-toolbar .md-filter {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap;
            width: 100%;
            max-width: 100%;
            gap: 8px;
        }
        #sample_1_wrapper .user-toolbar .md-filter .moduleSelect {
            flex: 1 1 auto !important;
            max-width: none;
        }
        #sample_1_wrapper .user-toolbar div.dt-buttons {
            display: flex !important;
            flex-wrap: wrap; /* Allows buttons to drop to next line if needed */
            justify-content: flex-start;
            width: 100%;
            gap: 8px;
        }
        #sample_1_wrapper .user-toolbar div.dt-buttons .btn,
        #sample_1_wrapper .user-toolbar div.dt-buttons .dt-button,
        #sample_1_wrapper .user-toolbar div.dt-buttons .btn-white,
        #sample_1_wrapper .user-toolbar button.dt-button.buttons-excel {
            flex: 1 1 auto;
            width: auto !important;
            margin: 0 !important;
        }

        /* Existing mobile styles */
        #sample_1_wrapper .dataTables_length,
        #sample_1_wrapper .dataTables_info,
        #sample_1_wrapper .dataTables_paginate {
            float: none !important;
            width: 100%;
            text-align: left !important;
            margin-left: 0 !important;
        }
        .m-portlet .m-portlet__body {
            padding: 12px !important;
        }
        #map-usermodel .modal-dialog,
        #mapSitearea .modal-dialog,
        #maparea .modal-dialog,
        #userAddEditView .modal-dialog {
            margin: 8px auto !important;
            max-width: calc(100% - 16px) !important;
        }
    }
</style>
<!-- #end -->
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>

<script type="text/javascript">
    //@kiran@26082026#authFlagsEmail - MFA, reset password, and SSO apply to email-based login only
    function hasValidUserEmail(email) {
        email = String(email || '').trim();
        return email !== '' && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showAuthFlagEnableError(title, message, $toggle, previousState) {
        $toggle.prop('checked', !previousState);
        //@Nilesh@16102026##-MFA validation alert uses the same popup layout as the other switches
        if (String(title || '').indexOf('MFA') !== -1) {
            showDtNoticeSwal('MFA', title, message);
            return;
        }
        Swal.fire(title, message, 'error');
    }

    //@Nilesh@19102026##-Badge label for the auth-flag success popup
    function placeUserToolbar() {
        var $wrapper = $('#sample_1_wrapper');
        if (!$wrapper.length || $wrapper.children('.user-toolbar').length) {
            return;
        }
        var $filter = $wrapper.children('.dataTables_filter');
        var $buttons = $wrapper.children('div.dt-buttons');
        if (!$filter.length && !$buttons.length) {
            return;
        }
        var $toolbar = $('<div class="user-toolbar"></div>');
        $toolbar.append($filter);
        $toolbar.append($('.md-filter'));
        $toolbar.append($buttons);
        $wrapper.prepend($toolbar);
    }

    function dtAuthResultBadge(errorTitle) {
        var title = String(errorTitle || '');
        if (title.indexOf('MFA') !== -1) {
            return 'MFA';
        }
        if (title.indexOf('90 days') !== -1) {
            return 'Password';
        }
        if (title.indexOf('reset password') !== -1) {
            return 'Reset';
        }
        if (title.indexOf('SSO') !== -1) {
            return 'SSO';
        }
        return 'Updated';
    }

    function handleAuthFlagAjaxResponse(data, $toggle, previousState, successMessage, errorTitle, refreshTable) {
        if (data && data.status === 'success') {
            if (refreshTable && $.fn.DataTable.isDataTable('#sample_1')) {
                $('#sample_1').DataTable().draw(false);
            }
            //@Nilesh@19102026##-Auth flag success uses the shared Digital Twin popup
            showDtResultSwal(dtAuthResultBadge(errorTitle), 'Updated!', data.message || successMessage);
            return;
        }

        var errorMessage = (data && data.message) ? data.message : 'Unable to update status.';
        showAuthFlagEnableError(errorTitle, errorMessage, $toggle, previousState);
    }

    //@bhavesh@24032025 - no need of this
    $(document).ready(function() {
        //ajaxTableLoad();
        $("#moduleSelect").select2({
            placeholder: "Search module",
            allowClear: true,
            width: "100%"
        });
        $('#moduleSelect').on('select2:open', function() {
            $('.select2-container--open .select2-dropdown').addClass('machine-module-dropdown');
        });

        $('.hidden').css('visibility', 'visible'); // Show the select after initializing Select2
    });
    //function ajaxTableLoad(is_filter=null){
    
    //@gunjan@03122024 - emable mandatory change password
    // let isMandatoryChangePassword = `<?= $isMandatoryChangePassword ? true : false; ?>`;
    // @maulik @05112024 ##userpersona
   
    $(document).ready(function() {
        var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        let isMFAAvailable = `<?= $isMFAAvailable ? true : false; ?>`;
        let is90DaysPasswordAvailable = `<?= $is90DaysPasswordAvailable ? true : false; ?>`;
        let isPasswordResetAvailable = `<?= $isPasswordResetAvailable ? true : false; ?>`;
        var isStatusAvailable = `<?= $isStatusAvailable ? true : false; ?>`;
        var isNotificationAvailable = `<?= $isNotificationAvailable ? true : false; ?>`;

        function manCellDisplay(data, type) {
            if (type !== 'display') {
                return data;
            }
            if (data === null || data === undefined || String(data).trim() === '') {
                return '-';
            }
            return data;
        }

        $('#sample_1').DataTable().destroy();
        var table = $('#sample_1').DataTable({
            order: [],
            dom: 'fBrtlip',
            scrollX: true,
            buttons: [
                //'excel'
                {
                    extend: 'excelHtml5',
                    text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                    titleAttr: 'Excel',
                    exportOptions: {
                        columns: [0, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
                        format: {
                            body: function(data, row, column, node) {
                                var cellContent = $(node).text().trim();
                                var dt = $.fn.dataTable.Api('#sample_1');
                                var cellIndex = dt.cell(node).index();
                                if (!cellIndex || cellIndex.column !== 12) {
                                    return cellContent;
                                }

                                var rowData = dt.row(cellIndex.row).data();
                                if (rowData && parseInt(rowData.user_status, 10) === 0) {
                                    return 'Active';
                                }
                                return 'Disabled';
                            }
                        }
                    },
                },
            ],
            "language": {
                "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                "searchPlaceholder": "Search",
                "lengthMenu": '_MENU_ items per page',
                "info": '_START_ - _END_ of _TOTAL_ items',
            },
            pageLength: 50,
            initComplete: function() {
                <?php if ($isAddButtonAvailable) : ?>
                    $("div.dt-buttons").append(
                    '<button type="button" class="btn btn-white mb-2 mr-2" id="btnAddUser"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Create User</button>'
                );
                <?php endif; ?>

                <?php if ($isBulkUploadAvailable) : ?>
                    $("div.dt-buttons").append(
                        '<a href="<?= site_url(); ?>admin/user/csv_upload" class="btn btn-white mb-2" ><img src="<?= site_url(); ?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>'
                    );
                <?php endif; ?>
                placeUserToolbar();
                this.api().columns.adjust();
            },
            "drawCallback": function(settings) {
                // $(".user_status_change").bootstrapSwitch();
                /* $(".user_notification_email").bootstrapSwitch();
                $(".user_notification_push").bootstrapSwitch();*/

                //$(".mandatoryChangePassword_switch").bootstrapSwitch(); // @gunjan@29102024 ##mandatory change password
                //$(".mfa_switch").bootstrapSwitch(); // @maulik@27092024 ##MFA
                //$(".password_switch").bootstrapSwitch(); // @gunjan@29102024 ##MFA
                //$(".enable_sso_switch").bootstrapSwitch(); //@kiran@25032025#ssoMultiEmail
            },
            "lengthMenu": [10, 50, 100, 200, 500],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/digital-twin-new/users-filter',
                'data': function(data) {
                    //@bhavesh@24032025 - passing module id for filter.
                    var module_id = $('[name="module[]"]').val();
                    data.module = module_id;
                    data[csrf_name] = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : csrf_token;
                }
            },
            'deferRender': true,
            'columns': [{
                    data: 'user_id'
                },
                {
                    data: '',
                    class: 'text-center',
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        let isEditIconAvailable = `<?= $isEditIconAvailable ? true : false; ?>`;
                        let isDeleteAvailable = `<?= $isDeleteAvailable ? true : false; ?>`;
                        let isMappingAvailable = `<?= $isMappingAvailable ? true : false; ?>`;
                        let isAssignSiteAvailable = `<?= $isAssignSiteAvailable ? true : false; ?>`;
                        let isAssignPlantAvailable = `<?= $isAssignPlantAvailable ? true : false; ?>`;
                        let showLogHistoryIcon = `<?= $showLogHistoryIcon ? true : false; ?>`;

                        if (isEditIconAvailable) {
                            //html_action +=  `<i rel="${detail.user_id}" class="flaticon-edit-1 editUserBtn control_icons" title="Edit"></i>`;
                            html_action += `<a class="dropdown-item editUserBtn" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
                            if (parseInt(detail.user_role, 10) === 7) {
                                var specialAccessUserId = parseInt(detail.user_id, 10);
                                if (specialAccessUserId > 0) {
                                    html_action += `<a class="dropdown-item dt-special-access" data-user-id="${specialAccessUserId}" href="#"><img src="<?= site_url(); ?>assets/image_used/finger-scan.svg" alt="Special Access"> Special Access </a>`;
                                }
                            }
                        }
                        if (isMappingAvailable) {
                            //html_action += `<i class="fa fa-sitemap mapUser control_icons ml-2" rel="${detail.user_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;
                            html_action += `<a class="dropdown-item mapUser" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Map"> Map </a>`;
                        }
                        if (showLogHistoryIcon) {
                            //html_action +=  `<a target="_blank" rel="noopener noreferrer" href="<?= site_url('admin/digital-twin-new/show-log/') ?>${detail.user_id}"><i class="fa fa-history logHistoryBtn control_icons ml-2" title="Show User Log History" style="font-size: 20px;cursor: pointer;color: black;"></i></a>`;
                            html_action += `<a class="dropdown-item" target="_blank" rel="noopener noreferrer" href="<?= site_url('admin/digital-twin-new/show-log/') ?>${detail.user_id}"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Log" rel="${detail.user_id}" class="logHistoryBtn"> Log </a>`;
                        }
                        if (detail.user_qrcode && detail.user_qrcode_url) {
                            //html_action += `<a href="${detail.user_qrcode_url}" class=" ml-2" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 0px;"><img src="${detail.user_qrcode_url}" width="39" style="margin-bottom:3%"></a>`;
                            //target="_blank" href="${detail.user_qrcode_url}"
                            html_action += `<a class="dropdown-item qrCode" rel="${detail.user_qrcode_url}" href="#"><img src="<?= site_url(); ?>assets/image_used/Qr.svg?>" alt="QR"> QR Details </a>`;
                        }
                        if (isAssignSiteAvailable) {
                            //html_action += `<button class="btn btn-secondary mapSitebtn" rel="${detail.user_id}">Assign Site</button>`;
                            html_action += `<a class="dropdown-item mapSitebtn" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Tag.svg?>" alt="Assign Site"> Assign Site </a>`;
                        }
                        if (isAssignPlantAvailable) {
                            //html_action += `<button class="btn btn-secondary ml-2 mapPlantbtn" rel="${detail.user_id}">Assign Plant</button>`;
                            html_action += `<a class="dropdown-item mapPlantbtn" rel="${detail.user_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Add Plant"> Add Plant </a>`;
                        }
                        if (isDeleteAvailable) {
                            //html_action +=  `<a href="${site_url}admin/user/delete/${detail.user_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                            html_action += `<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="${site_url}admin/user/delete/${detail.user_id}"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>`;
                        }

                        return '\
                            <div class="dropdown">\
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                    <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">\
                                </a>\
                                <div class="dropdown-menu dropdown-menu-right">\
                                    ' + html_action + '\
                                </div>\
                            </div>\
                        ';
                    },
                },
                //End Action Column
                {
                    data: 'name',
                    render: manCellDisplay
                },
                {
                    data: 'email',
                    render: manCellDisplay
                },
                // @maulik@28102024 - ## seemore user module
                {
                    data: 'user_modules_name',
                    render: function(data, type, row) {
                        if (type !== 'display') {
                            return data;
                        }
                        if (data === null || data === undefined || String(data).trim() === '') {
                            return '-';
                        }
                        return renderContent(data, 'user_modules_name');
                    }
                },
                // end
                {
                    data: 'user_role_name',
                    render: manCellDisplay
                },
                {
                    data: 'user_type',
                    render: manCellDisplay
                },
                {
                    data: 'department',
                    render: manCellDisplay
                },
                {
                    data: 'user_designation',
                    render: manCellDisplay
                }, // @maulik@13122024 ## add designation field
                {
                    data: 'role_type',
                    render: manCellDisplay
                }, // @maulik@13122024 ## add role type field
                { // @maulik@13122024 ## add doj field
                    // data: 'date_of_joining' 
                    data: '',
                    render: function(data, type, detail, meta) {
                        if (detail.date_of_joining != null) {
                            return moment(detail.date_of_joining).format('DD/MM/YYYY');
                        }
                        if (type !== 'display') {
                            return '';
                        }
                        return '-';
                    }
                },
                {
                    data: 'employee_id',
                    render: manCellDisplay
                },
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.user_status == 0 ? 'checked' : '';
                        // @maulik @30082024 ##userpersona
                        var disabledAttr = isStatusAvailable ? '' : 'disabled';
                        var greyStyle = isStatusAvailable ? '' : 'style="background-color: lightgrey;"';
                        // @maulik@23-09-2024 ##statustext - show status label
                        var statusLabel = detail.user_status == 0 ? 'Active' : 'Disabled';
                        // return `<input type="checkbox" value="${detail.user_status}" ${is_checkd} onclick="user_status_change(this);" id="user_status_change" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_status_change">`;
                        /*return `
                            <div style='display:flex;' class="status-wrapper" rel="${detail.user_id}">
                                <input type="checkbox" value="${detail.user_status}" ${is_checkd} 
                                onclick="user_status_change(this);" id="user_status_change_${detail.user_id}" 
                                style="width:18px;height:18px;" rel="${detail.user_id}" 
                                name="user_status_change" ${disabledAttr} ${greyStyle}> 
                                <label style='margin-left:5px;' id="statusLabel_${detail.user_id}">(${statusLabel})</label>
                            </div>`;*/

                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" class="user_status_change" name="user_status_change" rel="${detail.user_id}" ${is_checkd} ${disabledAttr}>
                                            <span></span>
                                        </label>
                                    </span>`;
                    },
                },
                {
                    data: '',
                    //class:'text-center',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.is_email_notification == 1 ? 'checked' : '';
                        // @maulik @30082024 ##userpersona
                        var disabledAttr = isNotificationAvailable ? '' : 'disabled';
                        var greyStyle = isNotificationAvailable ? '' : 'style="background-color: lightgrey;"';
                        //return `<input type="checkbox" value="${detail.is_email_notification}" ${is_checkd} onclick="user_notification_email(this);" id="user_notification_email" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_email" ${disabledAttr} ${greyStyle}>`;
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" class="user_notification_email" name="user_notification_email" rel="${detail.user_id}" ${is_checkd} ${disabledAttr}>
                                            <span></span>
                                        </label>
                                    </span>`;

                        /*return `<input data-switch="true" class="user_notification_email make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                    },
                },
                {
                    data: '',
                    //class:'text-center',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.is_push_notification == 1 ? 'checked' : '';
                        // @maulik @30082024 ##userpersona
                        var disabledAttr = isNotificationAvailable ? '' : 'disabled';
                        var greyStyle = isNotificationAvailable ? '' : 'style="background-color: lightgrey;"';
                        //return `<input type="checkbox" value="${detail.is_push_notification}" ${is_checkd} onclick="user_notification_push(this);" id="user_notification_push" style="width:18px;height:18px;" rel="${detail.user_id}" name="user_notification_push" ${disabledAttr} ${greyStyle}>`;
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                        <label>
                                            <input type="checkbox" class="user_notification_push" name="user_notification_push" rel="${detail.user_id}" ${is_checkd} ${disabledAttr}>
                                            <span></span>
                                        </label>
                                    </span>`;

                        /*return `<input data-switch="true" class="user_notification_push make-switch" rel="${detail.user_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                    },
                },

                // @gunjan @03122024 ##Mandatory Change Password
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.is_new_password == 1 ? 'checked' : '';
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = (isPasswordResetAvailable && hasEmail) ? '' : 'disabled';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="mandatoryChangePassword_switch" name="" rel="${detail.user_id}" data-email="${detail.email || ''}" ${is_checkd} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },

                // @maulik @27092024 ##MFA
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.enable_mfa == 1 ? 'checked' : '';
                        // @maulik @05112024 ##userpersona
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = (isMFAAvailable && hasEmail) ? '' : 'disabled';
                        var greyStyle = isMFAAvailable ? '' : 'style="background-color: lightgrey;"';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="mfa_switch" name="" rel="${detail.user_id}" data-mobile="${detail.mobile_number || ''}" data-email="${detail.email || ''}" ${is_checkd} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },

                // @gunjan @27092024 ##90 days password policy
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        var is_checkd = detail.enable_password == 1 ? 'checked' : '';
                        // @maulik @05112024 ##userpersona
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = (is90DaysPasswordAvailable && hasEmail) ? '' : 'disabled';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="password_switch" name="" rel="${detail.user_id}" data-email="${detail.email || ''}" ${is_checkd} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;
                    },
                },

                //@kiran@25032025#ssoMultiEmail
                {
                    data: '',
                    render: function(data, type, detail, meta) {
                        let is_checked = detail.enable_sso == 1 ? 'checked' : '';
                        var hasEmail = hasValidUserEmail(detail.email);
                        var disabledAttr = hasEmail ? '' : 'disabled';
                        return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="enable_sso_switch" name="" rel="${detail.user_id}" data-email="${detail.email || ''}" ${is_checked} ${disabledAttr}>
                                        <span></span>
                                    </label>
                                </span>`;

                    },
                },
                //End@kiran
            ]
        });

        placeUserToolbar();

        $(window).on('resize.dtUsers', function () {
            table.columns.adjust();
        });

        // Remove sensitive columns based on role
        <?php if ($user_role != 2): ?>
            table.column(15).visible(false); // Password Reset: company admin only
        <?php endif; ?>
        <?php if (!in_array($user_role, [2, 5, 7])): ?>
            //unset($columns[3], $columns[4]);
            table.column(16).visible(false); // MFA: company admin, normal admin, IT admin
        <?php endif; ?>

        //@bhavesh24032025 - module filter apply button.
        $(document).on('click', '#btnFilterModule', function() {
            table.draw();
        });

    });
    

    // }


    /*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_email', function(e, state) {*/
    // @maulik@06112024 - ## show confirmation popup while changing email notification status
    $(document).on('change', '.user_notification_email', function(e) {
        //var status = document.getElementById("user_notification_email").checked; //console.log("hii");
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var user_id = $this.attr("rel");
        var status_state = e.target.checked;
        var status = status_state == true ? true : false;
        var type = "email";
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        showDtConfirmSwal('Email', 'Do you really want to change the email notification status?').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/user/UserController/userNotificationStatusChange',
                    data: {
                        status: status,
                        id: user_id,
                        type: type,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        //@Nilesh@19102026##-Email success uses the shared Digital Twin popup
                        showDtResultSwal('Email', 'Success!', 'Email notification status has been updated.');
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !status_state);
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the email notification status.',
                            'error'
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                $this.prop("checked", !status_state);
            }
        });
    })
    /*});*/

    /*$('#sample_1').on('switchChange.bootstrapSwitch', '.user_notification_push', function(e, state) {*/
    // @maulik@06112024 - ## show confirmation popup while changing push notification status
    $(document).on('change', '.user_notification_push', function(e) {
        //var status = document.getElementById("user_notification_push").checked; 
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var user_id = $this.attr("rel");
        var status_state = e.target.checked;
        var status = status_state == true ? true : false;
        var type = "push";
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        showDtConfirmSwal('Push', 'Do you really want to change the push notification status?').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/user/UserController/userNotificationStatusChange',
                    data: {
                        status: status,
                        id: user_id,
                        type: type,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        //@Nilesh@19102026##-Push success uses the shared Digital Twin popup
                        showDtResultSwal('Push', 'Success!', 'Push notification status has been updated.');
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !status_state);
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the push notification status.',
                            'error'
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                $this.prop("checked", !status_state);
            }
        });
    })
    /*});*/

    // @maulik@27092024 - ##show confirmation alert while changeing user status
    $(document).on('change', '.user_status_change', function(e) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var user_id = $this.attr("rel");
        var status_state = e.target.checked;
        var status = status_state == true ? 'Enable' : 'Disable';
        var newStatusLabel = status == true ? '(Active)' : '(Disabled)';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

        // SweetAlert confirmation dialog
        showDtConfirmSwal('Status', 'Do you really want to change the user status?').then((result) => {
            if (result.isConfirmed) {
                // User confirmed the change, proceed with the status update
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/user/UserController/userStatusChange',
                    data: {
                        status: status,
                        user_id: user_id,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        // Update status label
                        //$("#statusLabel_" + user_id).text(newStatusLabel);
                        //@Nilesh@19102026##-User status success uses the shared Digital Twin popup
                        showDtResultSwal('Status', 'Updated!', 'User status has been updated.');
                    },
                    error: function(xhr, status, error) {
                        // Revert the checkbox to its original state if the request fails
                        $this.prop("checked", !status_state);
                        Swal.fire(
                            'Error!',
                            'An error occurred while updating the user status.',
                            'error'
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                $this.prop("checked", !status_state);
            }
        });
    })


    /*$('#sample_1').on('click', '#user_status_change', function(e, state) {*/
    function user_status_change_27092024(thisStatus) {
        //var status = document.getElementById("user_status_change").checked;
        var user_id = $(thisStatus).attr("rel");

        var $this = $(thisStatus);
        var status;
        if ($this.is(":checked")) {
            status = 'Enable';
            // @maulik@23092024 ##statustext - change status label
            $("#statusLabel_" + user_id).text('(Active)');
        } else {
            status = 'Disable';
            // @maulik@23092024 ##statustext - change status label
            $("#statusLabel_" + user_id).text('(Disabled)');
        }
        //status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/user/UserController/userStatusChange',
            data: {
                status: status,
                user_id: user_id,
                'csrf_token': csrf_token
            },
            success: function(data) {

            }
        });
    }
    /*});*/

    $(document).on("click", ".mapUser", function() {
        var user_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewUserController/userMapView',
            data: {
                user_id: user_id
            },
            success: function(data) {
                $(".user-mapassigndiv").html(data);
                $('#map-usermodel').modal('toggle');
            }
        });
    });

    $(document).on("click", ".mapSitebtn", function(e) {
        e.preventDefault();
        var user_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewUserController/userSiteMapView',
            data: {
                user_id
            },
            success: function(data) {
                $(".map-site-area").html(data);
                $('#mapSitearea').modal('toggle');
            }
        });
    });

    $(document).on("click", ".mapPlantbtn", function(e) {
        e.preventDefault();
        var user_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewUserController/userPlantMapView',
            data: {
                user_id
            },
            success: function(data) {
                $(".map-area").html(data);
                $('#maparea').modal('toggle');
            }
        });
    });

    $(document).on("click", "#btnAddUser", function(e) {
        e.preventDefault();
        addEditUser();
    });

    // $("#btnAddUser").on("click", function(e) {
    //     alert("create user click....");
    //     e.preventDefault();
    //     addEditUser();
    // });
    $(document).on("click", ".editUserBtn", function(e) {
        e.preventDefault();
        var user_id = $(this).attr("rel");
        addEditUser(user_id);
    });

    function addEditUser(user_id = null) {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital-twin-new/users-add',
            data: {
                user_id
            },
            success: function(data) {
                $(".add-userdiv").html(data);
                $('#userAddEditView').modal('toggle');
            }
        });
    }

    // @maulik@27092024 - ##MFA  switchChange.bootstrapSwitch
    $(document).on('change', '.mfa_switch', function(e, state) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var mfa_status_state = e.target.checked; // Use the `state` parameter to determine the status
        var mfa_status = mfa_status_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var mobileNumber = String($this.data('mobile') || '').replace(/\D/g, '');
        var emailId = String($this.data('email') || '').trim();

        if (mfa_status === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable MFA',
                'Email ID is not added for this user. Please add a valid email address before enabling MFA.',
                $this,
                mfa_status_state
            );
            return;
        }

        if (mfa_status === 1 && !mobileNumber) {
            showAuthFlagEnableError(
                'Cannot enable MFA',
                'Mobile number is not added for this user. Please add a mobile number before enabling MFA.',
                $this,
                mfa_status_state
            );
            return;
        }

        showDtConfirmSwal('MFA', 'Do you really want to change MFA status for all accounts with this email ID?').then((result) => {
            if (result.isConfirmed) {
                // User confirmed the change, make the AJAX call
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/user/UserController/updateUserMFAStatus',
                    dataType: 'json',
                    data: {
                        mfa_status: mfa_status,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            mfa_status_state,
                            'MFA status has been updated.',
                            'Cannot enable MFA',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            mfa_status_state
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !mfa_status_state);
            }
        });
    });

    // @gunjan@29102024 - ##90 days password    switchChange.bootstrapSwitch
    $(document).on('change', '.password_switch', function(e, state) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var password_status_state = e.target.checked; // Use the `state` parameter to determine the status
        var password_status = password_status_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var emailId = String($this.data('email') || '').trim();

        if (password_status === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable 90 days password',
                'Email ID is not added for this user. Please add a valid email address before enabling 90 days password.',
                $this,
                password_status_state
            );
            return;
        }

        showDtConfirmSwal('Password', 'Do you really want to change 90 days password status for all accounts with this email ID?').then((result) => {
            if (result.isConfirmed) {
                // User confirmed the change, make the AJAX call
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/user/UserController/updateUserPasswordStatus',
                    dataType: 'json',
                    data: {
                        password_status: password_status,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            password_status_state,
                            '90 Days Password status has been updated.',
                            'Cannot enable 90 days password',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            password_status_state
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !password_status_state);
            }
        });
    });
    //@end

    // @gunjan@03122024 - ##mandatory change  password  switchChange.bootstrapSwitch
    $(document).on('change', '.mandatoryChangePassword_switch', function(e, state) {
        e.preventDefault(); // Prevent immediate toggle
        var $this = $(this);
        var password_status_state = e.target.checked; // Use the `state` parameter to determine the status
        var password_status = password_status_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var emailId = String($this.data('email') || '').trim();

        if (password_status === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable reset password',
                'Email ID is not added for this user. Please add a valid email address before enabling reset password.',
                $this,
                password_status_state
            );
            return;
        }

        showDtConfirmSwal('Reset', 'Do you really want to change reset password status for all accounts with this email ID?').then((result) => {
            if (result.isConfirmed) {
                // User confirmed the change, make the AJAX call
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/user/UserController/updateUserMandatoryChangePasswordStatus',
                    dataType: 'json',
                    data: {
                        password_status: password_status,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            password_status_state,
                            'Mandatory change password status has been updated.',
                            'Cannot enable reset password',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            password_status_state
                        );
                    }
                });
            } else {
                // User cancelled the change, revert the checkbox to its previous state
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !password_status_state);
            }
        });
    });
    //@end

    //@kiran@25032025#ssoMultiEmail  switchChange.bootstrapSwitch
    $(document).on('change', '.enable_sso_switch', function(e, state) {
        var $this = $(this);
        var enable_sso_state = e.target.checked;
        enable_sso = enable_sso_state == true ? 1 : 0;
        var user_id = $this.attr("rel");
        var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
        var emailId = String($this.data('email') || '').trim();

        if (enable_sso === 1 && !hasValidUserEmail(emailId)) {
            showAuthFlagEnableError(
                'Cannot enable SSO',
                'Email ID is not added for this user. Please add a valid email address before enabling SSO.',
                $this,
                enable_sso_state
            );
            return;
        }

        showDtConfirmSwal('SSO', 'Are you sure you want to change SSO login status for all accounts with this email ID? If enabled, the user will not be able to log in using an ID and password.').then((result) => {
            if (result.isConfirmed) {
                // User confirmed the change, make the AJAX call
                $.ajax({
                    type: 'POST',
                    url: site_url + 'admin/user/UserController/updateSSOloginFlag',
                    dataType: 'json',
                    data: {
                        enable_sso: enable_sso,
                        user_id: user_id,
                        email: emailId,
                        'csrf_token': csrf_token
                    },
                    success: function(data) {
                        handleAuthFlagAjaxResponse(
                            data,
                            $this,
                            enable_sso_state,
                            'SSO login status has been changed.',
                            'Cannot enable SSO',
                            true
                        );
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON || {};
                        showAuthFlagEnableError(
                            'Error!',
                            response.message || 'An unexpected error occurred.',
                            $this,
                            enable_sso_state
                        );
                    }
                });
            } else {
                //$this.bootstrapSwitch('state', !state, true);
                $this.prop('checked', !enable_sso_state);
            }
        });
    });
    //end

    //@bhavesh-22052205 - Qrcode display in modal
    $(document).on("click", ".qrCode", function() {
        var userQr = $(this).attr("rel");
        $(".userQrCodeDiv").html('<img src="' + userQr + '" alt="QR code" style="width:100%" />');
        $('#qrCodeModel').modal('toggle');
    });

    // The module filter sits in the toolbar and grows with the selected tags. Extra top margin would push the user list down.
    $('#moduleSelect').on('select2:select select2:unselect', function() {
        $(".dataTables_scroll").css("margin-top", "0");
    });
</script>

<!-- @maulik@28102024 - ## seemore user module -->
<script type="text/javascript">
    function modulePreviewText(text, maxLength) {
        var slice = text.substr(0, maxLength);
        var lastComma = slice.lastIndexOf(',');
        var lastSpace = slice.lastIndexOf(' ');
        var lastBreak = lastComma > lastSpace ? lastComma : lastSpace;
        if (lastBreak <= 0) {
            return slice;
        }
        return slice.substr(0, lastBreak).replace(/[,\s]+$/, '');
    }

    function renderContent(data, columnId) {
        var maxLength = 100;
        var content = data;

        if (data != null && data.length > maxLength) {
            content = '<span class="truncated">' + modulePreviewText(data, maxLength) + '...</span>' +
                '<span class="complete" style="display:none;">' + data + '</span>' +
                '<div style="margin-left:3px;"><a href="#" class="show-more">See More...</a></div>';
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
            $link.text('See Less...').removeClass('show-more').addClass('show-less');
        } else {
            $truncated.show();
            $complete.hide();
            $link.text('See More...').removeClass('show-less').addClass('show-more');
        }
    });
</script>
<script src="<?= site_url(); ?>assets/js/digital-twin-special-access.js?<?= time(); ?>"></script>
<!-- end -->