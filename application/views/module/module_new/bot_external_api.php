<?php
// @maulik@11092024##botapinewmenu
$nameLabel = "BOT";
if($_SERVER['HTTP_HOST'] == 'devn.dfos.co' || $_SERVER['HTTP_HOST'] == 'qa.dfos.co'){
    $burl = "https://qabot.dfos.co:8080/";
} else {
    if($_SERVER['HTTP_HOST'] == HERO_URL){
        $burl = "https://dfosreport.heromotocorp.com:8080/";
    } else {
        $burl = "https://bot.dfos.co:8080/";
    }
}
$isBotEdit = isset($edit_data) && !empty($edit_data);

if (!function_exists('formatBotApiDateTime')) {
    function formatBotApiDateTime($datetime)
    {
        if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
            return '';
        }

        return date('d M, Y', strtotime($datetime)) . ' | ' . date('h:i A', strtotime($datetime));
    }
}

if (!function_exists('botRunDropdownActions')) {
    function botRunDropdownActions($runStatus)
    {
        $status = (int) $runStatus;
        if ($status === 1) {
            return [[
                'title' => 'Refresh',
                'class' => 'refresh_dag',
                'icon' => 'refresh_icon.svg',
                'target' => '',
            ]];
        }
        if ($status < 2) {
            return [];
        }

        return [
            [
                'title' => 'Play',
                'class' => 'play_dag changeBotState',
                'icon' => 'play_icon.svg',
                'target' => '2',
            ],
            [
                'title' => 'Pause',
                'class' => 'pause_dag changeBotState',
                'icon' => 'pause_icon.svg',
                'target' => '3',
            ],
        ];
    }
}

if (!function_exists('botRunStatusBadge')) {
    function botRunStatusBadge($runStatus)
    {
        $status = (int) $runStatus;
        if ($status === 2 || $status === 4) {
            return ['label' => 'Running', 'class' => 'bot-run-status bot-run-status--running'];
        }
        if ($status === 3) {
            return ['label' => 'Paused', 'class' => 'bot-run-status bot-run-status--paused'];
        }

        return null;
    }
}
?>
<?php $this->load->view("layout/header"); ?>

<style>
    .dt-buttons {
        right: 0px !important;
    }
    #sample_1 th:nth-child(1) {
        min-width: 50px;
    }
    #sample_1 th.bot-name-cell,
    #sample_1 td.bot-name-cell {
        width: 140px;
        min-width: 140px;
        max-width: 140px;
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: anywhere;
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
    th:nth-child(1) { text-align: center; }
    td:nth-child(1), th:nth-child(1) {
        min-width: 85px;
    }
    .gray-color { width: 90px !important;}
    .bot-run-status {
        display: inline-block;
        border: none;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        cursor: default;
    }
    .bot-run-status--running {
        color: #15803D;
        background-color: #DCFCE7;
    }
    .bot-run-status--paused {
        color: #C2410C;
        background-color: #FFEDD5;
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
        height: 900px;
        font-size: 14px;
    }
    .data-api-builder-page .dag-ai-prompt-label {
        font-size: 13px;
        font-weight: 600;
        color: #45464E;
    }
    .data-api-builder-page #dag-ai-generate,
    .data-api-builder-page #dag-ai-use-code {
        border-radius: 10px;
        min-height: 44px;
        font-weight: 600;
        padding: 10px 22px;
    }
    .data-api-action-cell {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 8px;
    }
    .onSelection .select2-container {
        width: 100% !important;
        width: -moz-available !important;
        width: -webkit-fill-available !important;
        width: fill-available !important;
    }
    /* end */
</style>
<div class="data-api-builder-page">
<div class="m-content">

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12 data-api-form-card">
        <div class="data-api-portlet-head">
            <div>
                <h3 class="data-api-portlet-head__title">
                    <?= $isBotEdit ? 'Edit BOT' : 'Create BOT'; ?>
                </h3>
                <p class="data-api-portlet-head__subtitle">Configure bot type, description, and DAG frontend code.</p>
            </div>
            <a href="<?= site_url('admin/builder'); ?>" class="data-api-doc-btn" target="_blank" rel="noopener noreferrer">Query Builder</a>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body p-0">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/bot_external_api/store" id="bot_external_api_forms" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="edit_file" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" />
                <input type="hidden" name="dag_run_id" value="<?= isset($edit_data) ? $edit_data->dag_run_id : ''; ?>" />

                <div class="data-api-form-body">
                    <div class="data-api-section">
                        <h4 class="data-api-section__title">Basic information</h4>
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="api_url" class="form-label">
                                    Bot Name
                                </label>
                                <input class="form-control m-input" id="api_url" type="text" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" name="api_url" placeholder="Enter Api Name" <?= isset($edit_data) && $edit_data->api_name ? 'disabled' : 'required'; ?>>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-group mb-md-0">
                                <label for="bot_type" class="form-label">
                                    Bot Type
                                </label>
                                <select class="form-control m-input m-select2" id="bot_type" name="api_type_main" required="">
                                    <option value="">Select Bot Type</option>
                                    <option value="Process" <?= isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run') ) ? 'selected' : ''; ?>>Process</option>
                                    <option value="IoT" <?= isset($edit_data) && in_array($edit_data->bot_type, array('IoT','Ems') ) ? 'selected' : ''; ?>>IOT</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 onSelection" style="display: <?= isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run', 'Iot')) ? 'block' : 'none'; ?>;">
                            <div class="form-group mb-md-0">
                                <label for="type_selection" class="form-label botTypeLabel">
                                    <?= isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run') ) ? 'Select Process' : (isset($edit_data) && in_array($edit_data->bot_type, array('IoT') ) ? 'Select IoT' : 'Select Process'); ?>
                                </label>
                                <select class="form-control m-input m-select2" id="type_selection" name="api_type" required="">
                                    <option value="">Select Type</option>
                                    <?php
                                    if(isset($edit_data) && in_array($edit_data->bot_type, array('On Submission', 'Auto Run') ) ){
                                        $processTypes = ['On Submission', 'Auto Run'];
                                        foreach($processTypes as $type){
                                            echo '<option value="'.$type.'" '.(isset($edit_data) && $edit_data->bot_type == $type ? 'selected' : '').'>'.$type.'</option>';
                                        }
                                    } elseif(isset($edit_data) && in_array($edit_data->bot_type, array('IoT', 'Ems') ) ){
                                        $iotTypes = ['Ems'];
                                        foreach($iotTypes as $type){
                                            echo '<option value="'.$type.'" '.(isset($edit_data) && $edit_data->bot_type == $type ? 'selected' : '').'>'.$type.'</option>';
                                        }
                                    }?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="form-group mb-0">
                                <label class="form-label" for="api_description">Bot Description</label>
                                <textarea class="form-control m-input" name="api_description" id="api_description" placeholder="Enter Api Description" rows="3"><?= isset($edit_data) ? $edit_data->description : ''; ?></textarea>
                            </div>
                        </div>
                    </div>
                    </div>

                    <div class="data-api-section">
                        <h4 class="data-api-section__title">AI code generation</h4>
                        <p class="data-api-section__hint">Describe the business use case to draft DAG frontend code, then review each step before using it in the editor.</p>
                            <?php $this->load->view('dag_creator/ai_panel'); ?>
                    </div>

                    <div class="data-api-section">
                            <h4 class="data-api-section__title">Code</h4>
                            <p class="data-api-section__hint">Review and edit the DAG frontend snippet before submit.</p>
                            <div class="form-group mb-0">
                                <label class="form-label sr-only" for="editor">Code</label>
                                <div id="editor"><?= isset($edit_data) ? $edit_data->code : ''; ?></div>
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
                                <a href="<?= site_url(); ?>admin/bot_api_builder" class="btn btn-secondary">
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
                <h3 class="data-api-portlet-head__title">Saved BOTs</h3>
                <p class="data-api-portlet-head__subtitle">Deploy, edit, and monitor published bots.</p>
            </div>
        </div>
        <div class="m-portlet__body ">
            <table class="table-bordered display hidden" id="sample_1" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th class="bot-name-cell">Name</th>
                        <th>Descrption</th>
                        <th>Type</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Copy URL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($list as $key => $value):

                            $fileParts = explode('.', $value->name);
                            $fileName = $fileParts[0];
                    ?>
                    <tr>
                        <td>
                            <div class="data-api-action-cell">
                            <div class="dropdown mt-2" style="display: inline-block;">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <?php if($value->run_status == 0) { ?>
                                    <a title="Deployed" class="dropdown-item deployed" rel="<?=$value->dag_run_id;?>"><img src="<?= site_url(); ?>assets/image_used/code.svg?>" alt="Deployed" class="ml-0"> Deploy </a>
                                    <?php } ?>
                                    <?php //if($value->user_id == $this->user_id) { ?>
                                    <a title="Edit" class="dropdown-item editFile" href="<?=site_url();?>admin/bot_api_builder?file=<?=$value->name;?>" rel="<?=$value->name;?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" class="ml-0"> Edit </a>
                                    <?php //} ?>
                                    <?php if( in_array($value->run_status, [2,3,4]) ) { ?>
                                    <a title="Log" class="dropdown-item" target="_blank" rel="noopener noreferrer" href="<?= $burl;?>dags/<?= $fileName;?>/grid" ><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Edit" class="ml-0"> Logs </a>
                                    <?php } ?>
                                    <?php foreach (botRunDropdownActions($value->run_status) as $runControl) { ?>
                                    <a title="<?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>" href="javascript:void(0)" class="dropdown-item <?= htmlspecialchars($runControl['class'], ENT_QUOTES, 'UTF-8'); ?>" rel="<?=$value->dag_run_id?>"<?php if ($runControl['target'] !== '') { ?> data-status="<?= htmlspecialchars($runControl['target'], ENT_QUOTES, 'UTF-8'); ?>"<?php } ?>>
                                        <img src="<?= site_url(); ?>assets/image_used/<?= htmlspecialchars($runControl['icon'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>" class="ml-0">
                                        <?= htmlspecialchars($runControl['title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php
                                $statusBadge = botRunStatusBadge($value->run_status);
                                if ($statusBadge) {
                            ?>
                            <span class="<?= htmlspecialchars($statusBadge['class'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($statusBadge['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php } ?>
                            </div>
                        </td>
                        <td class="bot-name-cell"><?=$fileName;?></td>
                        <td><?=$value->description;?></td>
                        <td><?= $value->bot_type; ?></td>
                        <td><?= formatBotApiDateTime(isset($value->created_at) ? $value->created_at : ''); ?></td>
                        <td><?= formatBotApiDateTime(isset($value->updated_at) ? $value->updated_at : ''); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-secondary copy-api-url-btn"
                                data-url="<?= htmlspecialchars($burl . 'api/v1/dags/'.$fileName.'/dagRuns', ENT_QUOTES, 'UTF-8'); ?>"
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


</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<link rel="stylesheet" type="text/css" href="<?= site_url('assets/css/builder-page.css'); ?>">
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
<?php $this->load->view('layout/cdn/ace'); ?>
<script>
    var editor = ace.edit("editor");
    window.dagAceEditor = editor;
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

    $('#bot_type').select2({
        placeholder: "Select Bot Type",
        //allowClear: true
    });
    $('#type_selection').select2({
        placeholder: "Select Type",
        //allowClear: true
    });

    $(document).on('change', '#bot_type', function() {
        var selectedType = $(this).val();
        if (selectedType === 'Process') {
            $('#type_selection').html('<option value="">Select Process</option><option value="On Submission">On Submission</option><option value="Auto Run">Auto Run</option>');
            $('#type_selection').prop('required', true);
            $('.botTypeLabel').text('Select Process');
            $('.onSelection').show();
        } else if (selectedType === 'IoT') {
            $('#type_selection').html('<option value="">Select IoT</option><option value="Ems">Ems</option>');
            $('#type_selection').prop('required', true);
            $('.botTypeLabel').text('Select IoT');
            $('.onSelection').show();
        } else {
            $('#type_selection').html('');
            $('#type_selection').prop('required', false);
            $('.onSelection').hide();
        }
    });

    // Before form submit, copy editor content into hidden textarea
    // document.querySelector("form").addEventListener("submit", function() {
    //     document.getElementById("code").value = editor.getValue();
    // });

    $('form').on('submit', function(e) {
        console.log("jQuery submit event fired!");
        //alert("Form submitting via jQuery!");

        e.preventDefault();

        var code = editor.getValue();
        console.log("Editor value retrieved:", code.substring(0, 50) + "...");
        console.log("Full value:", code);

        document.getElementById("code").value = code;
        this.submit(); // Proceed with form submission
    });
</script>
<script src="<?= site_url('assets/js/dag-code-generator.js'); ?>?v=20260924desc"></script>
<script type="text/javascript">
    
    // end@maulik#
    $('#sample_1').dataTable({
        "bSort": false,
        "ordering": false,
        autoWidth: false,
        order: [],
        dom: 'fBrtlip',
        stateSave: true,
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
        }, {
            aTargets: [1],
            sWidth: '140px',
            sClass: 'bot-name-cell'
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

    $(document).on('click', '.deployed', function() {
        var dag_id = $(this).attr("rel");
        if(typeof dag_id !='undefined'){
            //window.location.href = site_url + "admin/bot_external_api/deployBotApi?dag_run_id=" + dag_id;
            $.ajax({
                url: site_url + "admin/DataApiController/deployBotAPI",
                type: 'post',
                data: {
                    dag_run_id: dag_id,
                },
                success: function(result) {
                    //alert(result);
                    //console.log(result);
                    location.reload();
                }
            });
        }
    });

    $(document).on('click', '.changeBotState', function() {
        var dag_id = $(this).attr("rel");
        var status = $(this).data("status");
        
        if(typeof dag_id !='undefined'){
            $.ajax({
                url: site_url + "admin/DataApiController/changeBotAPIStatus",
                type: 'post',
                data: {
                    dag_run_id: dag_id,
                    status: status,
                },
                success: function(result) {
                    location.reload();
                }
            });
        }
    });

    $(document).on('click', '.refresh_dag', function() {
        var dag_id = $(this).attr("rel");
        
        if(typeof dag_id !='undefined'){
            $.ajax({
                url: site_url + "admin/DataApiController/checkDag",
                type: 'post',
                data: {
                    dag_run_id: dag_id,
                },
                success: function(result) {
                    alert(result);
                    location.reload();
                }
            });
        }
    });
</script>