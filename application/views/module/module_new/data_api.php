<?php $this->load->view("layout/header"); ?>
<?php
$template = <<<'PHP'
<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class className extends CI_Controller {

    protected $db;

    public function __construct()
    {
        $CI =& get_instance();
        // Load readonly DB connection
        $this->db = $CI->load->database('readonly', TRUE);
    }

    public function index()
    {
        // Write your API code here...
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => "Method not allowed."]);
            die;
        }

        try { 
            // Query to fetch data
            $query = "";

            // Validation: Only SELECT queries allowed
            $trimmedQuery = ltrim($query); // remove leading spaces
            if (!preg_match('/^SELECT\s/i', $trimmedQuery)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => "Only SELECT queries are allowed."]);
                die;
            }
                
            $queryResult = $this->db->query($query);
            $data = $queryResult->result_array();
            
            if(empty($data)){
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No Data Found..'
                ]);
                die;
            }

            http_response_code(200);
            echo json_encode($data);
            die;

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
PHP;
?>

<style>
    .dt-buttons {
        right: 0px !important;
    }
    #sample_1 th:nth-child(1) {
        min-width: 50px;
    }
    #sample_1 th:nth-child(2) {
        min-width: 200px;
    }

    #sample_1 th:nth-child(4) {
        min-width: 100px;
    }

    #sample_1 th:nth-child(5) {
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

    #sample_1 thead tr th {
        background-color: #ffffff;
        color: #575962;
    }

    #sample_1_wrapper {
        width: 100%;
        overflow-x: auto;

    }



    /* #sample_1.dataTable tbody td {
        word-wrap: break-word;
    } */
    /* @maulik@25102024 ## password masking */
    .input-group-addon a,
    a:hover {
        color: #565252;
    }

    .input-group .input-group-addon {
        background-color: #d5d6d9;
    }
    table.dataTable.no-footer { border-bottom: none !important;}
    #editor {
        width: 100%;
        height: 500px;
        border: 1px solid #ddd;
        font-size: 14px;
    }
    #apiTestResultBody {
        max-height: 320px;
        overflow: auto;
        background: #1e1e1e;
        color: #d4d4d4;
        padding: 12px;
        border-radius: 6px;
        font-size: 13px;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .api-test-status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 12px;
    }
    .api-test-status-success {
        background: #34bfa3;
        color: #fff;
    }
    .api-test-status-error {
        background: #f4516c;
        color: #fff;
    }
    #apiTestModal .modal-body {
        padding: 0 24px 24px 24px;
    }
    #apiTestModal .modal-body .form-group {
        margin-bottom: 20px;
    }
    #apiTestModal .modal-body .form-group:last-child {
        margin-bottom: 0;
    }
    #apiTestModal .modal-body label.form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
    }
    #apiTestModal .modal-footer {
        border-top: 1px solid #E1E2E9;
        padding: 16px 24px 24px;
        justify-content: flex-end;
        gap: 10px;
    }
    #apiTestModal .modal-footer .btn {
        min-width: 100px;
        margin: 0;
    }
    #apiTestResultSection {
        margin-top: 8px;
        padding-top: 16px;
    }
    #apiTestResultSection hr {
        margin: 0 0 16px 0;
        border-color: #E1E2E9;
    }
    #apiTestResultMessage {
        color: #45464E;
        font-size: 14px;
    }
    #test_simple_fields .test-section-title {
        font-weight: 600;
        color: #45464E;
        margin: 16px 0 12px;
        font-size: 14px;
    }
    #test_simple_fields .test-section-title:first-child {
        margin-top: 0;
    }
    #test_advanced_toggle {
        color: #5570F1;
        cursor: pointer;
        font-size: 13px;
        display: inline-block;
        margin-top: 8px;
    }
    .data-api-action-cell {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 8px;
    }
    .data-api-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.25;
        color: #45464E;
        background: #fff;
        border: 1px solid #E8EAEF;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        vertical-align: middle;
    }
    .data-api-edit-btn:hover,
    .data-api-edit-btn:focus {
        color: #45464E;
        background: #F3F4F6;
        border-color: #D1D5DB;
        outline: none;
        box-shadow: 0 1px 4px rgba(16, 24, 40, 0.06);
    }
    .data-api-edit-btn img {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        display: block;
        opacity: 0.85;
    }
    .data-api-test-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.25;
        color: #5570F1;
        background: #F4F6FF;
        border: 1px solid #C8D0FA;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        box-shadow: none;
        vertical-align: middle;
    }
    .data-api-test-btn:hover,
    .data-api-test-btn:focus {
        color: #fff;
        background: #5570F1;
        border-color: #5570F1;
        outline: none;
        box-shadow: 0 2px 6px rgba(85, 112, 241, 0.35);
    }
    .data-api-test-btn img {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        display: block;
    }
    .data-api-test-btn:hover img,
    .data-api-test-btn:focus img {
        filter: brightness(0) invert(1);
    }
    .m-form__actions .data-api-form-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .m-form__actions .data-api-test-btn {
        padding: 9px 18px;
        font-size: 14px;
        min-height: 40px;
    }
    .copy-api-url-btn {
        white-space: nowrap;
        border-radius: 8px;
        font-weight: 500;
        font-size: 13px;
        padding: 7px 14px;
    }

    /* Data API builder page layout & form design */
    .data-api-builder-page {
        --dab-primary: #5570F1;
        --dab-primary-soft: #F4F6FF;
        --dab-border: #E8EAEF;
        --dab-text: #45464E;
        --dab-muted: #8B8D97;
        --dab-surface: #FAFBFC;
        --dab-radius: 12px;
    }
    .data-api-builder-page .data-api-form-card,
    .data-api-builder-page .data-api-list-card {
        border: 1px solid var(--dab-border);
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.04);
        overflow: hidden;
    }
    .data-api-builder-page .data-api-portlet-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 28px;
        border-bottom: 1px solid var(--dab-border);
        background: #fff;
    }
    .data-api-builder-page .data-api-portlet-head__title {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: var(--dab-text);
        line-height: 1.3;
    }
    .data-api-builder-page .data-api-portlet-head__subtitle {
        margin: 4px 0 0;
        font-size: 13px;
        color: var(--dab-muted);
        font-weight: 400;
    }
    .data-api-builder-page .data-api-doc-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        color: #fff !important;
        background: linear-gradient(135deg, #34bfa3 0%, #2da890 100%);
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(52, 191, 163, 0.35);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .data-api-builder-page .data-api-doc-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(52, 191, 163, 0.4);
        color: #fff !important;
        text-decoration: none;
    }
    .data-api-builder-page .data-api-form-body {
        padding: 24px 28px 8px;
        background: #fff;
    }
    .data-api-builder-page .data-api-section {
        background: var(--dab-surface);
        border: 1px solid var(--dab-border);
        border-radius: var(--dab-radius);
        padding: 22px 24px;
        margin-bottom: 20px;
    }
    .data-api-builder-page .data-api-section__title {
        margin: 0 0 18px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--dab-muted);
    }
    .data-api-builder-page .data-api-section__hint {
        margin: -10px 0 16px;
        font-size: 13px;
        color: var(--dab-muted);
        line-height: 1.45;
    }
    .data-api-builder-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--dab-text);
        margin-bottom: 8px;
    }
    .data-api-builder-page .form-control.m-input,
    .data-api-builder-page select.form-control.m-input {
        min-height: 44px;
        border: 1px solid var(--dab-border);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        color: var(--dab-text);
        background: #fff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .data-api-builder-page .form-control.m-input:focus,
    .data-api-builder-page select.form-control.m-input:focus {
        border-color: var(--dab-primary);
        box-shadow: 0 0 0 3px rgba(85, 112, 241, 0.12);
    }
    .data-api-builder-page .form-control.m-input:disabled {
        background: #F3F4F6;
        color: #6B7280;
    }
    .data-api-builder-page textarea.form-control.m-input {
        min-height: auto;
        resize: vertical;
    }
    .data-api-builder-page .data-api-field-error {
        display: block;
        width: 100%;
        margin-top: 4px;
        color: #E74C68;
        font-size: 12px;
        font-weight: 600;
    }
    .data-api-builder-page .argument_wrapper .argument_row {
        align-items: stretch;
        margin-bottom: 10px !important;
    }
    .data-api-builder-page .argument_wrapper .argument_row .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .data-api-builder-page .data-api-arg-btn {
        cursor: pointer;
        border: none;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        padding: 8px 14px;
        transition: opacity 0.15s ease, transform 0.1s ease;
        user-select: none;
    }
    .data-api-builder-page .data-api-arg-btn:hover {
        opacity: 0.92;
        transform: translateY(-1px);
    }
    .data-api-builder-page .data-api-arg-btn--remove {
        background: #FEE9ED;
        color: #E74C68;
        margin-left: 8px;
        border-radius: 0 10px 10px 0 !important;
        height: 100%;
        display: inline-flex;
        align-items: center;
    }
    .data-api-builder-page .data-api-arg-btn--add {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--dab-primary-soft);
        color: var(--dab-primary);
        border: 1px dashed #C8D0FA;
        margin-top: 4px;
    }
    .data-api-builder-page .data-api-arg-actions {
        margin-top: 8px;
    }
    .data-api-builder-page #editor {
        border: 1px solid var(--dab-border);
        border-radius: var(--dab-radius);
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .data-api-builder-page .data-api-form-footer {
        padding: 20px 28px;
        background: #F8F9FC;
        border-top: 1px solid var(--dab-border);
    }
    .data-api-builder-page .data-api-form-footer .btn-success {
        border-radius: 10px;
        padding: 10px 22px;
        font-weight: 600;
        min-height: 44px;
    }
    .data-api-builder-page .data-api-form-footer .btn-secondary {
        border-radius: 10px;
        padding: 10px 22px;
        font-weight: 500;
        min-height: 44px;
        background: #fff;
        border: 1px solid var(--dab-border);
        color: var(--dab-text);
    }
    .data-api-builder-page .data-api-list-card {
        margin-top: 24px;
    }
    .data-api-builder-page .data-api-list-card .m-portlet__body {
        padding: 0 28px 24px;
    }
    .data-api-builder-page #sample_1 {
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid var(--dab-border) !important;
        border-radius: var(--dab-radius);
        overflow: hidden;
    }
    .data-api-builder-page #sample_1 thead tr th {
        background: #F8F9FC !important;
        color: var(--dab-text) !important;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.05em;
        padding: 14px 16px !important;
        border-bottom: 1px solid var(--dab-border) !important;
    }
    .data-api-builder-page #sample_1 tbody td {
        padding: 14px 16px !important;
        vertical-align: middle !important;
        color: var(--dab-text);
        font-size: 14px;
        border-color: var(--dab-border) !important;
    }
    .data-api-builder-page #sample_1 tbody tr:hover td {
        background: #FAFBFF;
    }
    .data-api-method-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.02em;
    }
    .data-api-method-badge--get { background: #E8F4FD; color: #1E88C7; }
    .data-api-method-badge--post,
    .data-api-method-badge--insert { background: #FFF4E5; color: #C77D1E; }
    .data-api-method-badge--validation { background: #F3E8FF; color: #7C3AED; }
    .data-api-method-badge--qr { background: #E8F5E9; color: #2E7D32; }
    .data-api-builder-page .copy-api-url-btn {
        background: #fff;
        border: 1px solid var(--dab-border);
        color: var(--dab-text);
    }
    .data-api-builder-page .copy-api-url-btn:hover {
        background: var(--dab-surface);
        border-color: #C8CBD3;
    }
    /* end */
</style>
<?php
if (!function_exists('data_api_builder_public_url')) {
    function data_api_builder_public_url($apiName, $method)
    {
        $segment = 'data';
        if ($method === 'POST') {
            $segment = 'drilldown';
        } elseif ($method === 'VALIDATION') {
            $segment = 'validation';
        } elseif ($method === 'INSERT') {
            $segment = 'post';
        } elseif ($method === 'QR') {
            $segment = 'qr-data';
        }

        return site_url() . 'api/v6/custom/' . $segment . '/' . $apiName;
    }
}
$dataApiTestIconUrl = site_url('assets/image_used/send-2.svg');
$isDataApiEdit = isset($edit_data) && !empty($edit_data);
?>
<div class="data-api-builder-page">
<div class="m-content">


    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12 data-api-form-card">
        <div class="data-api-portlet-head">
            <div>
                <h3 class="data-api-portlet-head__title">
                    <?= $isDataApiEdit ? 'Edit Data API' : 'Create Data API'; ?>
                </h3>
                <p class="data-api-portlet-head__subtitle">Configure request type, arguments, and query code for your custom API.</p>
            </div>
            <a href="<?= site_url('query/view_file/api'); ?>" class="data-api-doc-btn" target="_blank" rel="noopener">API Documentation</a>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body p-0">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/data_api/store" id="data_api_forms" enctype="multipart/form-data" autocomplete="off" novalidate>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="edit_file" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" />

                <div class="data-api-form-body">
                    <div class="data-api-section">
                        <h4 class="data-api-section__title">Basic information</h4>
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label class="form-label" for="request_type">
                                    Request Type
                                </label>
                                <select class="form-control m-input" name="request_type" id="request_type">
                                    <option value="">Select Request Type</option>
                                    <option value="GET" <?= isset($edit_data) && $edit_data->request_type == 'GET' ? 'selected' : ''; ?>>GET</option>
                                    <option value="POST" <?= isset($edit_data) && $edit_data->request_type == 'POST' ? 'selected' : ''; ?>>DrillDown</option>
                                    <option value="VALIDATION" <?= isset($edit_data) && $edit_data->request_type == 'VALIDATION' ? 'selected' : ''; ?>>Validation</option>
                                    <option value="INSERT" <?= isset($edit_data) && $edit_data->request_type == 'INSERT' ? 'selected' : ''; ?>>POST</option>
                                    <option value="QR" <?= isset($edit_data) && $edit_data->request_type == 'QR' ? 'selected' : ''; ?>>QR</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="api_url" class="form-label">
                                    API Name
                                </label>
                                <input class="form-control m-input" id="api_url" type="text" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" name="api_url" placeholder="e.g. PlantListApi" <?= isset($edit_data) && $edit_data->api_name ? 'disabled' : ''; ?>>
                            </div>
                        </div>
                    <div class="col-lg-4 col-md-6 table_name_section" style="display: <?= isset($edit_data) && $edit_data->request_type == 'INSERT' ? 'block' : 'none'; ?>;">
                            <div class="form-group mb-md-0">
                                <label for="table_name" class="form-label">
                                    Table Name
                                </label>
                                <?php
                                    if(isset($edit_data) && $edit_data->parameters){
                                        $argument_keys = json_decode($edit_data->parameters);
                                    } else {
                                        $argument_keys = [''];
                                    }
                                    $maxRows = count($argument_keys);
                                    if($maxRows > 0):
                                        $argumentValue = $argument_keys[0];
                                    else:
                                        $argumentValue = '';
                                    endif;
                                ?>
                                <input class="form-control m-input" id="table_name" type="text" value="<?= $argumentValue?>" name="table_name[]" placeholder="Enter table name" />
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 bot_section" style="display: <?= isset($edit_data) && in_array($edit_data->request_type, array('INSERT')) ? 'block' : 'none'; ?>;">
                            <div class="form-group mb-md-0">
                                <label for="bot_url" class="form-label">
                                    BOT URL
                                </label>
                                <input class="form-control m-input" id="bot_url" type="text" value="<?= isset($edit_data) ? $edit_data->bot_url : ''; ?>" name="bot_url" placeholder="https://...">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label for="api_description" class="form-label">API Description</label>
                                <textarea class="form-control m-input" name="api_description" id="api_description" placeholder="Brief description of what this API does" rows="3"><?= isset($edit_data) ? $edit_data->description : ''; ?></textarea>
                            </div>
                        </div>
                    </div>
                    </div>

                    <div class="data-api-section" id="argument_section" style="display: <?= isset($edit_data) && in_array($edit_data->request_type, array('INSERT')) ? 'none' : 'block'; ?>;">
                        <h4 class="data-api-section__title">Arguments</h4>
                        <p class="data-api-section__hint">Define query or body parameter keys accepted by this API.</p>
                        <div class="form-group mb-0">
                                <div class="argument_wrapper">
                                    <?php
                                    /*$argument_keys = isset($edit_data) && $edit_data->argument_key ? json_decode($edit_data->argument_key) : [''];
                                    $argument_values = isset($edit_data) && $edit_data->argument_value ? json_decode($edit_data->argument_value) : [''];
                                    $maxRows = max(count($argument_keys), count($argument_values));
                                    for ($i = 0; $i < $maxRows; $i++):*/ 
                                    if(isset($edit_data) && $edit_data->parameters){
                                        $argument_keys = json_decode($edit_data->parameters);
                                    } else {
                                        $argument_keys = [''];
                                    }
                                    $maxRows = count($argument_keys);
                                    for ($i = 0; $i < $maxRows; $i++):
                                    ?>
                                    <div class="input-group mb-3 argument_row">
                                        <input type="text" class="form-control m-input" name="argument_key[]" placeholder="Parameter key (e.g. plant_id)" value="<?= isset($argument_keys[$i]) ? $argument_keys[$i] : ''; ?>" />
                                        <div class="input-group-append">
                                            <span class="input-group-text data-api-arg-btn data-api-arg-btn--remove remove_argument_btn">Remove</span>
                                        </div>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                                <div class="data-api-arg-actions">
                                    <span class="data-api-arg-btn data-api-arg-btn--add add_argument_btn">+ Add argument</span>
                                </div>
                        </div>
                    </div>
                    
                    <div class="data-api-section editorSection" style="display: <?= isset($edit_data) && in_array($edit_data->request_type, array('INSERT')) ? 'none' : 'block'; ?>;">
                            <h4 class="data-api-section__title">Code</h4>
                            <p class="data-api-section__hint">Write your SQL query and validation logic. Use comments as shown in the template.</p>
                            <div class="form-group mb-0">
                                <label class="form-label sr-only" for="editor">Code</label>
                                <div id="editor"><?= isset($edit_data) && !empty($edit_data) ? $edit_data->code : htmlentities("<!-- Write your query here!--> \n<!-- eg: Select * from users --> \n"); ?></div>
                                <textarea class="form-control m-input" name="code" id="code" placeholder="Enter Code" rows="6" style="display:none;"></textarea>
                            </div>
                    </div>
                </div>
                <div class="data-api-form-footer m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12 data-api-form-actions">
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <?php if (isset($edit_data) && in_array($edit_data->request_type, array('GET', 'VALIDATION', 'POST'), true)):
                                    $editTestApiName = preg_replace('/\.php$/i', '', (string) ($edit_data->api_name ?? ''));
                                ?>
                                <button type="button" class="data-api-test-btn test-api-btn" id="editTestApiBtn"
                                    data-api-name="<?= htmlspecialchars($editTestApiName, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-method="<?= htmlspecialchars($edit_data->request_type, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-parameters="<?= htmlspecialchars($edit_data->parameters ?? '[]', ENT_QUOTES, 'UTF-8'); ?>">
                                    <img src="<?= $dataApiTestIconUrl; ?>" alt="" aria-hidden="true">
                                    Test API
                                </button>
                                <?php endif; ?>
                                <a href="<?= site_url(); ?>admin/data_api_builder" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white rounded-12 data-api-list-card">
        <div class="data-api-portlet-head">
            <div>
                <h3 class="data-api-portlet-head__title">Saved APIs</h3>
                <p class="data-api-portlet-head__subtitle">Manage, test, and copy endpoint URLs for your published APIs.</p>
            </div>
        </div>
        <div class="m-portlet__body ">
            <table class="table-bordered display hidden" id="sample_1" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Method</th>
                        <th>Copy URL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($list as $key => $value):
                            $publicApiUrl = data_api_builder_public_url($value->name, $value->method);
                            $canTestApi = in_array($value->method, array('GET', 'VALIDATION', 'POST'), true);
                    ?>
                    <tr>
                        <td>
                            <div class="data-api-action-cell">
                                <a title="Edit API" class="data-api-edit-btn editFile"
                                    href="<?= site_url(); ?>admin/data_api_builder?file=<?= $value->name . '.php'; ?>">
                                    <img src="<?= site_url(); ?>assets/image_used/edit.svg" alt="" aria-hidden="true">
                                    Edit
                                </a>
                                <?php if ($canTestApi): ?>
                                <a title="Test API" href="#" class="data-api-test-btn test-api-btn"
                                    data-api-name="<?= htmlspecialchars($value->name, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-method="<?= htmlspecialchars($value->method, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-parameters="<?= htmlspecialchars($value->parameters ?? '[]', ENT_QUOTES, 'UTF-8'); ?>">
                                    <img src="<?= $dataApiTestIconUrl; ?>" alt="" aria-hidden="true">
                                    Test
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><strong><?=$value->name;?></strong></td>
                        <td>
                            <?php
                            $methodLabel = $value->method == 'POST' ? 'Drilldown' : ($value->method == 'INSERT' ? 'POST' : $value->method);
                            $methodClass = 'get';
                            if ($value->method === 'POST') {
                                $methodClass = 'post';
                            } elseif ($value->method === 'VALIDATION') {
                                $methodClass = 'validation';
                            } elseif ($value->method === 'INSERT') {
                                $methodClass = 'insert';
                            } elseif ($value->method === 'QR') {
                                $methodClass = 'qr';
                            }
                            ?>
                            <span class="data-api-method-badge data-api-method-badge--<?= $methodClass; ?>"><?= htmlspecialchars($methodLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-secondary copy-api-url-btn"
                                data-url="<?= htmlspecialchars($publicApiUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                title="Copy API URL">
                                Copy URL
                            </button>
                        </td>
                    </tr>
                    <?php
                        endforeach;
                    ?>
                </tbody>
            </table>
        </div>
    </div>


    <div class="modal fade" id="apiTestModal" tabindex="-1" role="dialog" aria-labelledby="apiTestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="apiTestModalLabel">Test API</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="api-test-modal-content">
                    <input type="hidden" id="test_api_name" value="">
                    <input type="hidden" id="test_request_type" value="">

                    <div class="form-group">
                        <label class="form-label">API Name</label>
                        <input type="text" class="form-control m-input" id="test_api_name_display" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Request Type</label>
                        <input type="text" class="form-control m-input" id="test_request_type_display" readonly>
                    </div>

                    <div id="test_argument_fields"></div>

                    <div id="test_simple_fields"></div>
                    <div id="test_simple_fields_message" class="text-muted" style="display:none; font-size: 13px;"></div>

                    <div id="test_advanced_fields" style="display:none;">
                        <div id="test_validation_fields" style="display:none;">
                            <div class="form-group">
                                <label class="form-label">form_answer_json <span class="text-danger">*</span></label>
                                <textarea class="form-control m-input" id="test_form_answer_json" rows="6" placeholder='[{"section_id": 1, "question_array": [[{"fvf_main_field_id": "123", "answer": "sample"}]]}]'></textarea>
                            </div>
                        </div>

                        <?php /* Test API: infra_data / manual DrillDown JSON disabled — uncomment to restore
                        <div id="test_drilldown_fields" style="display:none;">
                            <div class="form-group">
                                <label class="form-label">selected_values <span class="text-danger">*</span></label>
                                <textarea class="form-control m-input" id="test_selected_values" rows="6" placeholder='{"section_key": [{"question_id": "1", "answer": "sample"}]}'></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">current_section_key <span class="text-danger">*</span></label>
                                <input type="text" class="form-control m-input" id="test_current_section_key" placeholder="section_key">
                            </div>
                        </div>

                        <div id="test_infra_data_field" style="display:none;">
                            <div class="form-group">
                                <label class="form-label">infra_data (optional JSON)</label>
                                <textarea class="form-control m-input" id="test_infra_data" rows="3" placeholder='{"plant_id": "1"}'></textarea>
                            </div>
                        </div>
                        */ ?>
                    </div>

                    <a href="#" id="test_advanced_toggle" style="display:none;">Show advanced JSON options</a>

                    <div id="apiTestResultSection" style="display:none;">
                        <hr>
                        <div class="d-flex align-items-center mb-2">
                            <strong class="mr-2">Result</strong>
                            <span id="apiTestStatusBadge" class="api-test-status-badge"></span>
                            <span id="apiTestExecutionTime" class="ml-auto text-muted" style="font-size: 12px;"></span>
                        </div>
                        <div id="apiTestResultMessage" class="mb-2"></div>
                        <pre id="apiTestResultBody"></pre>
                    </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="runApiTestBtn">Run Test</button>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
	button.dt-button.buttons-excel{
		margin-left:0 !important;
	}
}
</style>
<!-- @end -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.0/ace.js"></script>
<script>
    var editor = ace.edit("editor");
    editor.setTheme("ace/theme/monokai");
    editor.session.setMode("ace/mode/php");

    // Load PHP code into editor
    <?php if(isset($edit_data) && $edit_data->code): ?>
        editor.setValue(`<?php echo str_replace('`', '\`', $edit_data->code); ?>`, -1);
        editor.setOptions({
            fontSize: "14px",
            showPrintMargin: false,
        });
        editor.session.setUseWrapMode(true);
    <?php endif; ?>

    // Before form submit, copy editor content into hidden textarea
    // document.querySelector("form").addEventListener("submit", function() {
    //     document.getElementById("code").value = editor.getValue();
    // });

    function dataApiTypeNeedsArgument(requestType) {
        return requestType === 'POST' || requestType === 'VALIDATION';
    }

    function clearDataApiFieldError($field) {
        var $row = $field.closest('.argument_row');
        if ($row.length) {
            $row.next('.data-api-field-error').remove();
            return;
        }
        $field.next('.data-api-field-error').remove();
    }

    function showDataApiFieldError($field, message) {
        clearDataApiFieldError($field);
        var $error = $('<div class="data-api-field-error"></div>').text(message);
        var $row = $field.closest('.argument_row');
        if ($row.length) {
            $row.after($error);
            return;
        }
        $field.after($error);
    }

    function validateDataApiForm() {
        var isValid = true;
        var $requestType = $('#request_type');
        var $apiName = $('#api_url');
        var requestType = $requestType.val();

        clearDataApiFieldError($requestType);
        clearDataApiFieldError($apiName);
        clearDataApiFieldError($('#table_name'));
        $('.argument_row').next('.data-api-field-error').remove();

        if (!requestType) {
            showDataApiFieldError($requestType, 'Please select Request Type.');
            isValid = false;
        }

        if (!$apiName.prop('disabled') && $.trim($apiName.val()) === '') {
            showDataApiFieldError($apiName, 'Please enter API Name.');
            isValid = false;
        }

        if (requestType === 'INSERT' && $.trim($('#table_name').val()) === '') {
            showDataApiFieldError($('#table_name'), 'Please enter Table Name.');
            isValid = false;
        }

        if (dataApiTypeNeedsArgument(requestType)) {
            $('.argument_row input[name="argument_key[]"]').each(function() {
                if ($.trim($(this).val()) === '') {
                    showDataApiFieldError($(this), 'Please enter a parameter key.');
                    isValid = false;
                }
            });
        }

        return isValid;
    }

    $('#data_api_forms').on('submit', function(e) {
        e.preventDefault();
        document.getElementById('code').value = editor.getValue();
        if (!validateDataApiForm()) {
            var $firstError = $('#data_api_forms .data-api-field-error').first();
            if ($firstError.length) {
                $firstError.prev(':input').trigger('focus');
            }
            return;
        }
        this.submit();
    });

    $('#data_api_forms').on('input change', 'input, select, textarea', function() {
        clearDataApiFieldError($(this));
    });
</script>
<script type="text/javascript">
    
    // end@maulik#
    $('#sample_1').dataTable({
        "bSort": false,
        "ordering": false,
        order: [],
        dom: 'fBrtlip',
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?= site_url(); ?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
        "language": {
            "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        "drawCallback": function(settings) {
            $(".company_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
</script>
<script>
    function copyTextToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }

        var $temp = $('<textarea readonly style="position:absolute;left:-9999px;"></textarea>');
        $temp.val(text);
        $('body').append($temp);
        $temp[0].select();
        try {
            document.execCommand('copy');
            return Promise.resolve();
        } catch (err) {
            return Promise.reject(err);
        } finally {
            $temp.remove();
        }
    }

    $(document).on('click', '.copy-api-url-btn', function(e) {
        e.preventDefault();
        var url = $(this).data('url');
        var $btn = $(this);
        var originalText = $btn.text();

        copyTextToClipboard(url).then(function() {
            $btn.text('Copied!');
            setTimeout(function() {
                $btn.text(originalText);
            }, 1500);
        }).catch(function() {
            alert('Unable to copy URL. Please copy it manually.');
        });
    });

    function confirmDelete(link) {
        if (confirm("Are you sure you want to delete?")) {
            return true; // Proceed with the deletion
        } else {
            return false; // Cancel the deletion
        }
    }

    function argumentRowHtml() {
        return '<div class="input-group mb-3 argument_row">' +
            '<input type="text" class="form-control m-input" name="argument_key[]" placeholder="Parameter key (e.g. plant_id)">' +
            '<div class="input-group-append">' +
            '<span class="input-group-text data-api-arg-btn data-api-arg-btn--remove remove_argument_btn">Remove</span>' +
            '</div></div>';
    }

    function requestTypeNeedsArgument(requestType) {
        return requestType === 'POST' || requestType === 'VALIDATION';
    }

    function ensureRequiredArgumentRow(requestType) {
        if (!requestTypeNeedsArgument(requestType)) {
            return;
        }
        if ($('.argument_row').length > 0) {
            return;
        }
        $('.argument_wrapper').append(argumentRowHtml());
    }

    $('#request_type').on('change', function() {
        var selectedType = $(this).val();
        if (selectedType === 'INSERT') {
            $('#argument_section').hide();
            $('.editorSection').hide();
            $('.table_name_section').show();
            $('.bot_section').show();
        } else {
            $('#argument_section').show();
            $('.editorSection').show();
            $('.table_name_section').hide();
            $('.bot_section').hide();
        }

        if (selectedType === 'VALIDATION') {
            editor.setValue('<!-- Sample data  [{"var1": "value1", "var2": "value2"}]  --> \n <!-- Write form data --> \n \n <!-- End form data --> \n\n <!-- Write your query here -->\n \n \n <!-- End your query --> \n \n <!-- Write your condition here --> \n \n \n <!-- End your condition --> \n \n')
            editor.setOptions({
                fontSize: "14px",
                showPrintMargin: false,
            });
            editor.session.setUseWrapMode(true);
        } else if (selectedType === 'QR') {
            editor.setValue('<!-- Write your query here -->\n \n \n <!-- End your query --> \n \n <!-- Write your condition here --> \n \n \n <!-- End your condition --> \n \n')
            editor.setOptions({
                fontSize: "14px",
                showPrintMargin: false,
            });
            editor.session.setUseWrapMode(true);
        } else {
            editor.setValue('<!-- Write your query here!--> \n<!-- eg: Select * from users --> \n');
            editor.setOptions({
                fontSize: "14px",
                showPrintMargin: false,
            });
            editor.session.setUseWrapMode(true);
        }
        ensureRequiredArgumentRow(selectedType);
    });

    // Add argument row     <input type="text" class="form-control m-input" name="argument_value[]" placeholder="Value">
    $('.add_argument_btn').on('click', function() {
        $('.argument_wrapper').append(argumentRowHtml());
    });

    // Remove argument row
    $(document).on('click', '.remove_argument_btn', function() {
        if (requestTypeNeedsArgument($('#request_type').val()) && $('.argument_row').length <= 1) {
            alert('At least one argument row is required.');
            return;
        }
        var $row = $(this).closest('.argument_row');
        $row.next('.data-api-field-error').remove();
        $row.remove();
    });


    function getApiMethodLabel(method) {
        if (method === 'POST') {
            return 'DrillDown';
        }
        if (method === 'VALIDATION') {
            return 'Validation';
        }
        return method;
    }

    function resetApiTestResult() {
        $('#apiTestResultSection').hide();
        $('#apiTestStatusBadge').removeClass('api-test-status-success api-test-status-error').text('');
        $('#apiTestExecutionTime').text('');
        $('#apiTestResultMessage').text('');
        $('#apiTestResultBody').text('');
    }

    function escapeHtml(value) {
        return $('<div>').text(value || '').html();
    }

    function getVariableTypeLabel(type) {
        if (type === 'option_question') {
            return 'Option question';
        }
        if (type === 'sum') {
            return 'Sum field';
        }
        return 'Field';
    }

    function buildSimpleTestFields(config, method) {
        var html = '';
        var hasFields = false;

        if (config.arguments && config.arguments.length > 0) {
            hasFields = true;
            html += '<div class="test-section-title">Arguments</div>';
            html += '<p class="text-muted mb-3" style="font-size: 13px;">Enter values for the arguments configured in this API.</p>';
            config.arguments.forEach(function(argKey) {
                html += '<div class="form-group">';
                html += '<label class="form-label">' + escapeHtml(argKey) + '</label>';
                html += '<input type="text" class="form-control m-input test-simple-input" data-field-type="arg" data-field-key="' + escapeHtml(argKey) + '" placeholder="Enter value for ' + escapeHtml(argKey) + '">';
                html += '</div>';
            });
        }

        if (config.variables && config.variables.length > 0) {
            hasFields = true;
            html += '<div class="test-section-title">Test Values</div>';
            html += '<p class="text-muted mb-3" style="font-size: 13px;">Enter sample values for the variables defined in this API.</p>';
            config.variables.forEach(function(variable) {
                html += '<div class="form-group">';
                html += '<label class="form-label">' + escapeHtml(variable.key) + ' <small class="text-muted">(' + getVariableTypeLabel(variable.type) + ')</small></label>';
                html += '<input type="text" class="form-control m-input test-simple-input" data-field-type="var" data-field-key="' + escapeHtml(variable.key) + '" placeholder="Enter test value">';
                html += '</div>';
            });
        }

        if (config.infra_fields && config.infra_fields.length > 0) {
            hasFields = true;
            html += '<div class="test-section-title">Infra parameters</div>';
            html += '<p class="text-muted mb-3" style="font-size: 13px;">Values for <code>$infra_*</code> used in your API query or condition.</p>';
            config.infra_fields.forEach(function(infraKey) {
                html += '<div class="form-group">';
                html += '<label class="form-label">$infra_' + escapeHtml(infraKey) + ' <small class="text-muted">(Infra)</small></label>';
                html += '<input type="text" class="form-control m-input test-simple-input" data-field-type="infra" data-field-key="' + escapeHtml(infraKey) + '" placeholder="Enter value for $infra_' + escapeHtml(infraKey) + '">';
                html += '</div>';
            });
        }

        $('#test_simple_fields').html(html);

        if (!hasFields) {
            var emptyMsg = (method === 'VALIDATION')
                ? 'No arguments, code variables, or infra parameters were found. Use advanced form_answer_json below if needed.'
                : 'No arguments, code variables, or infra parameters were found for this API. You can still run the test with defaults where applicable.';
            $('#test_simple_fields_message').text(emptyMsg).show();
        } else {
            $('#test_simple_fields_message').hide();
        }

        return hasFields;
    }

    function configureAdvancedFields(method, showByDefault) {
        $('#test_validation_fields').hide();
        /* Test API: drilldown / infra advanced fields disabled — uncomment HTML + lines below to restore
        $('#test_drilldown_fields').hide();
        $('#test_infra_data_field').hide();
        */

        if (method === 'VALIDATION') {
            $('#test_validation_fields').show();
        }
        /* else if (method === 'POST') {
            $('#test_drilldown_fields').show();
            $('#test_infra_data_field').show();
        } else if (method === 'GET') {
            $('#test_infra_data_field').show();
        } */

        if (method === 'VALIDATION' && showByDefault) {
            $('#test_advanced_fields').show();
            $('#test_advanced_toggle').text('Hide advanced JSON options');
        } else {
            $('#test_advanced_fields').hide();
            $('#test_advanced_toggle').text('Show advanced JSON options');
        }
    }

    $(document).on('click', '.test-api-btn', function(e) {
        e.preventDefault();

        var apiName = $(this).data('api-name');
        var method = $(this).data('method');
        var $btn = $(this);

        $('#test_api_name').val(apiName);
        $('#test_request_type').val(method);
        $('#test_api_name_display').val(apiName);
        $('#test_request_type_display').val(getApiMethodLabel(method));

        $('#test_argument_fields').empty();
        $('#test_simple_fields').empty();
        $('#test_simple_fields_message').hide().text('');
        $('#test_form_answer_json').val('');
        // $('#test_selected_values').val('');
        // $('#test_current_section_key').val('');
        // $('#test_infra_data').val('');
        $('#test_advanced_fields').hide();
        $('#test_advanced_toggle').hide();
        resetApiTestResult();

        $('#apiTestModal').modal('show');
        $('#runApiTestBtn').prop('disabled', true).text('Loading...');

        $.ajax({
            url: "<?= site_url('admin/data_api/test_fields'); ?>",
            type: "POST",
            data: {
                api_name: apiName,
                request_type: method,
                csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
            },
            dataType: "json",
            success: function(response) {
                if (response.status !== 'success') {
                    alert(response.message || 'Unable to load test fields.');
                    $('#apiTestModal').modal('hide');
                    return;
                }

                var hasSimpleFields = buildSimpleTestFields(response, method);
                configureAdvancedFields(method, !hasSimpleFields);
                if (method === 'VALIDATION') {
                    $('#test_advanced_toggle').show();
                } else {
                    $('#test_advanced_toggle').hide();
                }
            },
            error: function() {
                alert('Unable to load test fields.');
                $('#apiTestModal').modal('hide');
            },
            complete: function() {
                $('#runApiTestBtn').prop('disabled', false).text('Run Test');
            }
        });
    });

    $('#test_advanced_toggle').on('click', function(e) {
        e.preventDefault();
        if ($('#test_advanced_fields').is(':visible')) {
            $('#test_advanced_fields').hide();
            $(this).text('Show advanced JSON options');
        } else {
            $('#test_advanced_fields').show();
            $(this).text('Hide advanced JSON options');
        }
    });

    $('#runApiTestBtn').on('click', function() {
        var apiName = $('#test_api_name').val();
        var requestType = $('#test_request_type').val();
        var useAdvancedJson = $('#test_advanced_fields').is(':visible') ? '1' : '0';
        var postData = {
            api_name: apiName,
            request_type: requestType,
            use_advanced_json: useAdvancedJson,
            csrf_token: '<?= $this->security->get_csrf_hash(); ?>'
        };

        $('.test-simple-input[data-field-type="arg"]').each(function() {
            postData['test_arg_' + $(this).data('field-key')] = $(this).val();
        });

        $('.test-simple-input[data-field-type="infra"]').each(function() {
            postData['test_infra_' + $(this).data('field-key')] = $(this).val();
        });

        if (useAdvancedJson === '1' && requestType === 'VALIDATION') {
            postData.form_answer_json = $('#test_form_answer_json').val();
        } else {
            $('.test-simple-input[data-field-type="var"]').each(function() {
                var fieldKey = $(this).data('field-key');
                postData['test_var_' + fieldKey] = $(this).val();
            });
        }

        resetApiTestResult();
        $('#runApiTestBtn').prop('disabled', true).text('Running...');

        $.ajax({
            url: "<?= site_url('admin/data_api/test'); ?>",
            type: "POST",
            data: postData,
            dataType: "json",
            success: function(response) {
                var httpCode = response.http_code || 500;
                var isSuccess = response.status === 'success';
                var badgeClass = isSuccess ? 'api-test-status-success' : 'api-test-status-error';

                $('#apiTestStatusBadge')
                    .addClass(badgeClass)
                    .text('HTTP ' + httpCode);

                if (response.execution_time_ms !== undefined) {
                    $('#apiTestExecutionTime').text(response.execution_time_ms + ' ms');
                }

                $('#apiTestResultMessage').text(response.message || '');

                if (response.body !== null && response.body !== undefined && response.body !== '') {
                    if (typeof response.body === 'object') {
                        $('#apiTestResultBody').text(JSON.stringify(response.body, null, 2));
                    } else {
                        $('#apiTestResultBody').text(response.body);
                    }
                } else {
                    $('#apiTestResultBody').text('No response body returned.');
                }

                $('#apiTestResultSection').show();
            },
            error: function(xhr) {
                var message = 'Unable to run API test.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                $('#apiTestStatusBadge')
                    .addClass('api-test-status-error')
                    .text('HTTP ' + (xhr.status || 500));
                $('#apiTestResultMessage').text(message);

                if (xhr.responseJSON && xhr.responseJSON.body) {
                    if (typeof xhr.responseJSON.body === 'object') {
                        $('#apiTestResultBody').text(JSON.stringify(xhr.responseJSON.body, null, 2));
                    } else {
                        $('#apiTestResultBody').text(xhr.responseJSON.body);
                    }
                } else if (xhr.responseText) {
                    $('#apiTestResultBody').text(xhr.responseText);
                }

                $('#apiTestResultSection').show();
            },
            complete: function() {
                $('#runApiTestBtn').prop('disabled', false).text('Run Test');
            }
        });
    });


</script>