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
    /* end */
</style>
<div class="m-content">


    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title float-left">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Data API
                    </h3>
                </div>
                <div class="button-div float-right">
                    <a href="<?= site_url('query/view_file/api'); ?>" class="btn btn-success ml-2 mt-3" target="_blank" style="color: #fff;"><strong>API Doc</strong></a>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/data_api/store" id="data_api_forms" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="edit_file" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" />

                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group ">
                                <label class="form-label">
                                    Request Type
                                </label>
                                <select class="form-control m-input" name="request_type" id="request_type" required>
                                    <option value="">Select Request Type</option>
                                    <option value="GET" <?= isset($edit_data) && $edit_data->request_type == 'GET' ? 'selected' : ''; ?>>GET</option>
                                    <option value="POST" <?= isset($edit_data) && $edit_data->request_type == 'POST' ? 'selected' : ''; ?>>DrillDown</option>
                                    <option value="VALIDATION" <?= isset($edit_data) && $edit_data->request_type == 'VALIDATION' ? 'selected' : ''; ?>>Validation</option>
                                    <option value="INSERT" <?= isset($edit_data) && $edit_data->request_type == 'INSERT' ? 'selected' : ''; ?>>POST</option>
                                    <option value="QR" <?= isset($edit_data) && $edit_data->request_type == 'QR' ? 'selected' : ''; ?>>QR</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row table_name_section" style="display: <?= isset($edit_data) && $edit_data->request_type == 'INSERT' ? 'block' : 'none'; ?>;">
                        <div class="col-md-8">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    Table Name
                                </label>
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
                                    if($maxRows > 0):
                                        $argumentValue = $argument_keys[0];
                                    else:
                                        $argumentValue = '';
                                    endif;
                                ?>
                                <input class="form-control m-input" id="table_name" type="text" value="<?= $argumentValue?>" name="table_name[]" placeholder="Enter Table Name" />
                            </div>
                        </div>
                    </div>
                    <!-- style="display: <?= isset($edit_data) && $edit_data->request_type == 'INSERT' ? 'none' : 'block'; ?>;" -->
                    <div class="row" id="argument_section" style="display: <?= isset($edit_data) && in_array($edit_data->request_type, array('INSERT')) ? 'none' : 'block'; ?>;">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">Argument</label>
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
                                        <input type="text" class="form-control m-input" name="argument_key[]" placeholder="Key" value="<?= isset($argument_keys[$i]) ? $argument_keys[$i] : ''; ?>" />
                                        <!-- <input type="text" class="form-control m-input" name="argument_value[]" placeholder="Value" value="<?= isset($argument_values[$i]) ? $argument_values[$i] : ''; ?>" /> -->
                                        <div class="input-group-append">
                                            <span class="input-group-text remove_argument_btn" style="cursor: pointer; background-color: #f4516c; color: white; border-radius: 5px; padding: 5px 10px; margin-left: 10px">- Remove</span>
                                        </div>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text add_argument_btn" style="cursor: pointer; background-color: #5d78ff; color: white; border-radius: 5px; padding: 4px 10px">+ Add</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row ">
                        <div class="col-md-8 bot_section" style="display: <?= isset($edit_data) && in_array($edit_data->request_type, array('INSERT')) ? 'block' : 'none'; ?>;">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    BOT URL
                                </label>
                                <input class="form-control m-input" id="bot_url" type="text" value="<?= isset($edit_data) ? $edit_data->bot_url : ''; ?>" name="bot_url" placeholder="Enter Bot Url">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    Api Name
                                </label>
                                <input class="form-control m-input" id="api_url" type="text" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" name="api_url" placeholder="Enter Api Name" <?= isset($edit_data) && $edit_data->api_name ? 'disabled' : 'required'; ?>>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class=" form-group ">
                                <label>Api Description</label>
                                <textarea class="form-control m-input" name="api_description" id="api_description" placeholder="Enter Api Description" rows="3"><?= isset($edit_data) ? $edit_data->description : ''; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row editorSection" style="display: <?= isset($edit_data) && in_array($edit_data->request_type, array('INSERT')) ? 'none' : 'block'; ?>;">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Code</label>
                                <div id="editor"><?= isset($edit_data) && !empty($edit_data) ? $edit_data->code : htmlentities("<!-- Write your query here!--> \n<!-- eg: Select * from users --> \n"); ?></div>
                                <textarea class="form-control m-input" name="code" id="code" placeholder="Enter Code" rows="6" style="display:none;"></textarea>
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

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body ">
            <table class="table-bordered display hidden" id="sample_1" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Method</th>
                        <th>URL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($list as $key => $value):
                    ?>
                    <tr>
                        <td>
                            <div class="dropdown mt-2">
                                <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                    <img src="<?= site_url(); ?>assets/image_used/white_dots.svg">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <?php
                                    // if($value->user_id == $this->user_id)
                                    // {
                                    ?>
                                    <a title="Edit" class="dropdown-item editFile" href="<?=site_url();?>admin/data_api_builder?file=<?=$value->name . '.php';?>" ><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" class="ml-0"> Edit </a>
                                    <!-- <a title="Delete" class="dropdown-item deleteFile" rel="<?=$value->file_path;?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a> -->
                                    <?php
                                    // }
                                    ?>
                                </div>
                            </div>
                        </td>
                        <td><?=$value->name;?></td>
                        <td><?=$value->method == 'POST' ? 'Drilldown' : ($value->method == 'INSERT' ? 'POST' : $value->method);?></td>
                        <td><a href="<?= site_url()?>api/v6/custom/<?= $value->method == 'POST' ? 'drilldown' : ($value->method == 'VALIDATION' ? 'validation' : ($value->method == 'INSERT' ? 'post' : ($value->method == 'QR' ? 'qr-data' : 'data'))) ?>/<?=$value->name;?>" target="_blank" ><?= site_url()?>api/v6/custom/<?= $value->method == 'POST' ? 'drilldown' : ($value->method == 'VALIDATION' ? 'validation' : ($value->method == 'INSERT' ? 'post' : ($value->method == 'QR' ? 'qr-data' : 'data'))) ?>/<?=$value->name;?> </a></td>
                    </tr>
                    <?php
                        endforeach;
                    ?>
                </tbody>
            </table>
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
    function confirmDelete(link) {
        if (confirm("Are you sure you want to delete?")) {
            return true; // Proceed with the deletion
        } else {
            return false; // Cancel the deletion
        }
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
    });

    // Add argument row     <input type="text" class="form-control m-input" name="argument_value[]" placeholder="Value">
    $('.add_argument_btn').on('click', function() {
        var newRow = `<div class="input-group mb-3 argument_row">
                        <input type="text" class="form-control m-input" name="argument_key[]" placeholder="Key">
                        <div class="input-group-append">
                            <span class="input-group-text remove_argument_btn" style="cursor: pointer; background-color: #f4516c; color: white; border-radius: 5px; padding: 5px 10px; margin-left: 10px">- Remove</span>
                        </div>
                    </div>`;
        $('.argument_wrapper').append(newRow);
    });

    // Remove argument row
    $(document).on('click', '.remove_argument_btn', function() {
        if($('#request_type').val() === 'POST' || $('#request_type').val() === 'VALIDATION') {
            if ($('.argument_row').length > 1) { // Ensure at least one row remains
                $(this).closest('.argument_row').remove();
            }  else {
                alert('At least one argument row is required.');
            }
        } else {
            if($('#request_type').val() === '' || typeof $('#request_type').val() === 'undefined') {
                alert('Please select Request Type first.');
                return false;

            }
            $(this).closest('.argument_row').remove();
        }
    });


</script>