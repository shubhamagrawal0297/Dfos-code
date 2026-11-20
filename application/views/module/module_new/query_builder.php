<?php $this->load->view("layout/header"); ?>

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
    #generatedQuery {
        min-height: 500px;
        background: #f4f4f4;
        color: #000;
        padding: 20px;
    }
    textarea#generatedQuery[readonly] {
        background: #000 !important;
        color: #fff !important;
    }
    #queryResultDisplaySection {
        width: 100%;
        overflow-y : auto;
    }
    .table-bordered thead th {
        background: #f4f4f4;
    }
    #data_api_forms .select2-container {
        width: 100% !important;
    }
    #data_api_forms .select2-container--default .select2-selection--single,
    #data_api_forms .select2-container--default .select2-selection--multiple {
        box-sizing: border-box;
        display: flex;
        align-items: center;
        height: 40px;
        min-height: 40px;
        border: 1px solid #E1E2E9;
        border-radius: 7px;
        background: #fff;
        position: relative;
    }
    #data_api_forms .select2-container--default .select2-selection--single .select2-selection__rendered,
    #data_api_forms .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: block;
        line-height: 38px;
        padding: 0 36px 0 12px !important;
        margin: 0;
        width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #data_api_forms .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        align-items: center;
    }
    #data_api_forms .select2-container--default .select2-selection--multiple .select2-search--inline {
        float: none;
        display: flex;
        align-items: center;
        margin: 0;
    }
    #data_api_forms .select2-container--default .select2-selection--multiple .select2-search__field {
        margin: 0 !important;
        height: 24px !important;
        line-height: 24px;
    }
    #data_api_forms .select2-container--default .select2-selection--single .select2-selection__arrow,
    #data_api_forms .select2-container--default .select2-selection--multiple .select2-selection__arrow {
        top: 0 !important;
        bottom: 0 !important;
        height: auto !important;
        right: 8px !important;
        left: auto !important;
        width: 1.9rem !important;
        margin: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    #data_api_forms .select2-container--default .select2-selection__arrow:before {
        line-height: 1 !important;
        display: block !important;
    }
    #data_api_forms .select2-container--default .select2-selection__arrow b {
        display: none !important;
    }
</style>

<!-- @shiv.shankar@20112026 - style for select2 dropdown tooltip in query builder -->
<style>
    #data_api_forms .form-group {
        position: relative;
    }

    #data_api_forms select.select2-hidden-accessible {
        position: absolute !important;
        left: 0 !important;
        bottom: 0 !important;
        width: 100% !important;
        height: 40px !important;
        opacity: 0 !important;
        pointer-events: none !important;
        clip: auto !important;
        -webkit-clip-path: none !important;
        clip-path: none !important;
        margin: 0 !important;
    }
</style>

<div class="m-content">


    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption ">
                <div class="m-portlet__head-title float-left " >
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        Query Builder
                    </h3>
                </div>
                <!-- @Nilesh@19022026#access file if user logged in -->
                <div class="button-div float-right">
                    <!-- <a href="<?= site_url(); ?>/assets/html/DFOS_EMS_Query.html" class="btn btn btn-success ml-2  mt-3" target="_blank" rel="noopener noreferrer" style="color: #fff;" >EMS</a>
                    <a href="<?= site_url(); ?>/assets/html/DFOS_Filter_Query.html" class="btn  btn btn-success ml-2 mt-3" target="_blank" rel="noopener noreferrer" style="color: #fff;" >Filter</a>
                    <a href="<?= site_url(); ?>/assets/html/DFOS_IoT_Query.html" class="btn  btn btn-success ml-2 mt-3" target="_blank" rel="noopener noreferrer" style="color: #fff;" >iOT</a> -->

                    <a href="<?= site_url('query/view_file/ems'); ?>" class="btn btn-success ml-2 mt-3" target="_blank" rel="noopener noreferrer" style="color: #fff;"><strong>EMS</strong></a>
                    <a href="<?= site_url('query/view_file/filter'); ?>" class="btn btn-success ml-2 mt-3" target="_blank" rel="noopener noreferrer" style="color: #fff;"><strong>Filter</strong></a>
                    <a href="<?= site_url('query/view_file/iot'); ?>" class="btn btn-success ml-2 mt-3" target="_blank" rel="noopener noreferrer" style="color: #fff;"><strong>OEE</strong></a>
                </div>
                <!-- @end#nilesh -->
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>

        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="" id="data_api_forms" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="edit_file" value="<?= isset($edit_data) ? $edit_data->api_name : ''; ?>" />

                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    Module
                                </label>
                                <!-- <input class="form-control m-input" id="form_id" type="text" value="" name="form_id" placeholder="Enter Form ID" required> -->
                                <select class="name form-control" name="module" id="moduleSelect" style="width: 100%;">
                                    <option value="">Select Module</option>
                                    <?php foreach ($module_list as $module) : ?>
                                        <option value="<?= $module->module_id; ?>"><?= $module->module_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    Main Form
                                </label>
                                <!-- <input class="form-control m-input" id="form_id" type="text" value="" name="form_id" placeholder="Enter Form ID" required> -->
                                <select class="form-control m-input m-select2" name="main_form" id="Mainform" placeholder="Select Main Form" required>
                                    <option value="" disabled selected></option>
                                    <?php foreach($mainForm as $form){ ?>
                                        <option value="<?= $form->fvf_main_form_id ?>"> (<?= $form->fvf_main_form_id ?>) <?= $form->fvf_main_form_name ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    Secondary Form
                                </label>
                                <!-- <input class="form-control m-input" id="form_id" type="text" value="" name="form_id" placeholder="Enter Form ID" required> -->
                                <select class="form-control m-input m-select2" name="secondary_form[]" id="secondaryForm" placeholder="Select Secondary Form" multiple>
                                    <!-- Options will be populated dynamically based on main form selection -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group ">
                                <label for="url" class="form-label">
                                    Query Type
                                </label>
                                <select class="form-control m-input" name="form_type" id="form_type" required>
                                    <option value="audit" selected>Audit</option>
                                    <option value="schedule">Schedule</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    Generic Fields
                                </label>
                                <select placeholder="Select Generic Fields" id="genericFields" class="form-control m-input m-select2" name="generic_fields[]" id="identify_by" multiple>
                                    <option value="main_form_id">main_form_id</option>
                                    <option value="main_form_name">main_form_name</option>
                                    <option value="plant_id">plant_id</option>
                                    <option value="plant_name">plant_name</option>
                                    <option value="department_id">department_id</option>
                                    <option value="department_name">department_name</option>
                                    <option value="machine_id">machine_id</option>
                                    <option value="machine_name">machine_name</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" id="identify-question-div">
                            <div class="form-group">
                                <label class="form-label">
                                    Identify questions by
                                </label>
                                <select class="form-control m-input" name="identify_by" id="identify_by" required>
                                    <option value="question_id" selected>Question ID</option>
                                    <option value="universal_tag">Universal Tag</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" form-group ">
                                <label>Column Suffix (optional)</label>
                                <input type="text" class="form-control m-input" name="suffix" id="suffix" placeholder="e.g., _final or 1" /input>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" id="generateQueryBtn" class="btn btn-success" style="width: 150px;">
                                    Generate Query
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12" id="queryResultSection" style="display:none;">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width: 100%;">
                    <!-- <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span> -->
                    <h3 class="m-portlet__head-text col-md-5">
                        Generated Query
                    </h3>
                    
                    <button type="button" class="btn btn-success mt-4 mr-3 execute_Btn float-right" onclick="runQuery()">
                        Run Query
                    </button>
                    <button type="button" class="btn btn-default mt-4 mr-3 copy_Btn float-right" onclick="copyQuery()">
                        Copy Query
                    </button>
                    <!-- <button type="button" class="btn btn-default mt-4 mr-3 edit_Btn float-right" onclick="editQuery()">
                        Edit Query
                    </button> -->
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="m-portlet__body">
                <div class="row" id="queryDisplaySection">
                    <div class="col-md-12">
                        <textarea id="generatedQuery" class="form-control" rows="6" readonly></textarea>
                    </div>
                </div>
                <div class="row" id="errorSection">
                    <div class="col-md-12">
                        <div id="errorMessage" class="text-danger mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12" id="queryResultDisplaySection" style="display:none;">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width: 100%;">
                    <!-- <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span> -->
                    <h3 class="m-portlet__head-text col-md-5">
                        Query Result (Limited to 20 rows for performance)
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="m-portlet__body">
                <div class="row" id="errorSectionTable" style="display:none;">
                    <div class="col-md-12">
                        <div id="errorMessageTable" class="text-danger mt-3"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div id="queryResult"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php $this->load->view("layout/footer"); ?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style tye="text/css">
    .table-bordered th, .table-bordered td {
        border: 1px solid #e5e6e9 !important;
    }
</style>
<script>
    $('#moduleSelect').select2({
        placeholder:"Select Module",
        width:"100%"
    });
    $('#Mainform').select2({
        placeholder:"Select Main Form",
        width:"100%"
    }); 
    $('#secondaryForm').select2({
        placeholder:"Select Secondary Form",
        width:"100%"
    }); 
    $('#genericFields').select2({
        placeholder:"Select Generic Fields",
        width:"100%"
    });
    $('#form_type').select2({
        width:"100%",
        minimumResultsForSearch: Infinity
    });
    $('#identify-question-div select[name="identify_by"]').select2({
        width:"100%",
        minimumResultsForSearch: Infinity
    });
    
    $('#generateQueryBtn').on('click', function () {

        let form = document.getElementById('data_api_forms');

        // ✅ Trigger HTML5 validation
        if (!form.checkValidity()) {
            form.reportValidity(); // shows error messages
            return;
        }

        // ✅ Validation passed → AJAX
        $.ajax({
            url: "<?= site_url('admin/DataApiController/generateQuery'); ?>",
            type: "POST",
            data: $('#data_api_forms').serialize(),
            dataType: "json",
            success: function (response) {
                if (response.status === 'success') {
                    $('#generatedQuery').val(response.query);
                    $('#queryResultSection').show();
                    $('#queryDisplaySection').show();
                    $('.copy_Btn').text('Copy Query');
                    $('#errorMessage').hide();
                    $('.copy_Btn').show();
                } else {
                    //alert(response.message);
                    $('#errorMessage').text(response.message).show();
                    $('#queryResultSection').show();
                    $('#queryDisplaySection').hide();
                    $('.copy_Btn').hide();
                }
                $('#queryResultDisplaySection').hide();
            },
            error: function () {
                //alert('Something went wrong!');
                $('#errorMessage').text(response.message).show();
                $('#queryResultSection').show();
                $('#queryDisplaySection').hide();
                $('.copy_Btn').hide();
                $('#queryResultDisplaySection').hide();
            }
        });

    });

    function copyQuery() {
        let textarea = document.getElementById("generatedQuery");
        textarea.select();
        document.execCommand("copy");
        //alert("Query copied to clipboard!");
        $('.copy_Btn').text('Copied!');
    }

    function editQuery() {
        if($('#generatedQuery').is('[readonly]')){
            $('#generatedQuery').prop('readonly', false).focus();
            $('.edit_Btn').text('Save Query');
        }else{
            $('#generatedQuery').prop('readonly', true);
            $('.edit_Btn').text('Edit Query');
        }   
    }
    function runQuery() {
        let query = $('#generatedQuery').val();
        if(query){
            $.ajax({
                url: "<?= site_url('admin/DataApiController/runQuery'); ?>",
                type: "POST",
                data: {query: query, csrf_token: '<?= $this->security->get_csrf_hash(); ?>'},
                dataType: "json",
                success: function (response) {
                    //console.log(response.data);
                    if (response.status === 'success') {
                        // Want to display results in a table format
                        let tableHtml = '<table class="table table-bordered"><thead><tr>';

                        if(response.data.length === 0){
                            $('#queryResultDisplaySection').hide();
                            $('#errorMessage').text('Query executed successfully but returned no results.').removeClass('text-danger').addClass('text-success').show();
                            return;
                        }
                        // Add table headers
                        response.columns.forEach(function(col){
                            tableHtml += `<th>${col}</th>`;
                        });
                        tableHtml += '</tr></thead><tbody>';
                        // Add table rows
                        response.data.forEach(function(row){
                            tableHtml += '<tr>';
                            response.columns.forEach(function(col){
                                tableHtml += `<td>${row[col]}</td>`;
                            });
                            tableHtml += '</tr>';
                        });
                        tableHtml += '</tbody></table>';
                        $('#queryResult').html(tableHtml);
                        $('#queryResultDisplaySection').show();
                        $('#errorSectionTable').hide();

                        //$('#errorMessage').text('Query executed successfully!').removeClass('text-danger').addClass('text-success').show();
                        $('#errorMessage').hide();
                    } else {
                        $('#queryResultDisplaySection').show();
                        $('#errorSectionTable').show();
                        $('#errorMessageTable').text(response.message);
                    }
                },
                error: function (response) {
                    response = response.responseJSON;
                    // Stop loading and show error message
                    $('#loading_ajax').hide();
                    $('#queryResultDisplaySection').show();
                    $('#queryResult').html('');
                    //$('#errorMessage').text(response.message).removeClass('text-success').addClass('text-danger').show();
                    //$('#errorMessage').text('An error occurred while executing the query. Please try again.').removeClass('text-success').addClass('text-danger').show();
                    $('#errorSectionTable').show();
                    $('#errorMessageTable').text(response.message);
                }
            });
        }
    }

    //@Nilesh@23012026#-when query type selected as schedule then hide Identify questions option
    $(document).on("change", "#form_type", function(){
        let query_type = $(this).find("option:selected").val();
        if(query_type == 'schedule'){
            $("#identify-question-div").hide();
        }else{
            $("#identify-question-div").show();
        }
    });
    //end

    $(document).on('change', '#moduleSelect', function(){
        let module_id = $(this).val();
        if(module_id){
            $.ajax({
                url: "<?= site_url('admin/DataApiController/getFormsByModule'); ?>",
                type: "POST",
                data: {module_id: module_id, csrf_token: '<?= $this->security->get_csrf_hash(); ?>'},
                dataType: "json",
                success: function (response) {
                    if (response.status === 'success') {
                        let options = '<option value="" disabled selected></option>';
                        response.data.forEach(function(form){
                            options += `<option value="${form.fvf_main_form_id}"> (${form.fvf_main_form_id}) ${form.fvf_main_form_name}</option>`;
                        });
                        $('#Mainform').html(options);
                        $('#secondaryForm').html('<option value="" disabled selected>Select Secondary Form</option>');
                    } else {
                        alert(response.message);
                    }
                },
                error: function () {
                    alert('Something went wrong!');
                }
            });
        }else{
            $('#Mainform').html('<option value="" disabled selected>Select Main Form</option>');
            $('#secondaryForm').html('<option value="" disabled selected>Select Secondary Form</option>');
        }
        
    });

    $(document).on("change", "#Mainform", function(){
        let main_form_id = $(this).find("option:selected").val();
        if(main_form_id){
            $.ajax({
                url: "<?= site_url('admin/DataApiController/getSecondaryForms'); ?>",
                type: "POST",
                data: {main_form_id: main_form_id, csrf_token: '<?= $this->security->get_csrf_hash(); ?>'},
                dataType: "json",
                success: function (response) {
                    if (response.status === 'success') {
                        let options = '';
                        response.data.forEach(function(form){
                            options += `<option value="${form.fvf_main_form_id}"> (${form.fvf_main_form_id}) ${form.fvf_main_form_name}</option>`;
                        });
                        $('#secondaryForm').html(options);
                    } else {
                        alert(response.message);
                    }
                },
                error: function () {
                    alert('Something went wrong!');
                }
            });
        }else{
            $('#secondaryForm').html('<option value="" disabled selected>Select Secondary Form</option>');
        }
    });
</script>