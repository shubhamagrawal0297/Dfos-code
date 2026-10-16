<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
    /* ... [Your existing CSS styles remain the same] ... */
    .table-bordered th {
        color: #6E7079 !important;
    }
    .hidden {
        visibility: hidden;
    }
    /* Helper classes for toggling */
    .cell-display {
        display: block; /* Show by default */
        padding: 6px 12px; /* Mimic input padding */
        min-height: 34px; /* Mimic input height */
    }
    .cell-edit {
        display: none; /* Hide by default */
    }
    .action-icon {
        cursor: pointer;
        margin: 0 5px;
    }

    .pagination-container {
        display: flex;
        justify-content: left;
        align-items: center;
        gap: 6px;
        margin-top: 20px;
    }

    .pagination-container a,
    .pagination-container strong {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        color: #4a4a4a;
        border: 1px solid #e0e0e0;
        background-color: #fff;
        transition: all 0.2s ease;
    }

    .pagination-container a:hover {
        background-color: #f5f5f5;
        border-color: #bdbdbd;
    }

    .pagination-container strong {
        background-color: #4f46e5; /* your blue tone */
        border-color: #4f46e5;
        color: white;
    }
    th:first-child, td:first-child {
        min-width: 70px;
    }
    #sample_2_filter input { 
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
    }
    #sample_2 tbody.data-model-list-loading {
        opacity: 0.45;
        pointer-events: none;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title float-left">
                    <h3 class="m-portlet__head-text">
                        <?=$data_model_label_data->label_name;?>
                    </h3>
                </div>

                <a href="<?=site_url('admin/data/model/lineup/');?><?=$data_model_id?>" class="btn btn-white hidden float-right" style="background-color: #F8FAFC !important;margin-top: 14px; margin-left: 7px; width:75px;" >Back</a>
                <button class="btn btn-white hidden btn-export" title="Export File?" rel="<?=$data_model_id;?>" data-rel="row" style="float: right; background-color: rgb(248, 250, 252) !important; margin-top: 14px; width: 100px;" >Export</button>&nbsp;&nbsp;
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            
            <input type="hidden" id="data_model_id" value="<?=$data_model_id?>"> <div class="m-portlet__body" style="padding-top: 0 !important;">
                <div class="table-responsive">
                    <table id="sample_2" class="table-bordered display  hidden" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Reference audit ID</th>
                                <?php foreach ($tags_list as $key => $value) : ?>
                                    <?php if(in_array($value->data_tag_column,$columns_list)) : ?>
                                        <th><?=$value->data_tag_name;?></th>
                                    <?php endif;?>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody id="data_model_show_tbody">
                            <?php $this->load->view('data_model/partials/data_model_show_tbody', [
                                'row_list' => $row_list,
                                'tags_list' => $tags_list,
                                'columns_list' => $columns_list,
                                'data_model_id' => $data_model_id,
                                'assignee_delete' => $assignee_delete,
                            ]); ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination-container data-model-list-pagination" style="margin-top:15px;">
                    <?=$pagination_links;?>
                </div>
            </div>
            <div class="m-portlet__foot m-portlet__foot--fit">
                <div class="m-form__actions">
                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-add addValueNew" id="addValueNew" data-rel="checkboxOptionTable">
                                <img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New
                            </button>
                            <button type="button" onclick="window.location.href='<?=site_url('admin/data/model/lineup/');?><?=$data_model_id;?>'" class="btn btn-secondary">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            </div>
    </div>
</div>  

<div class="modal fade" id="dataModeldata" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Data Model Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">
                    &times;
                </span>
                </button>
            </div>
            <div class="data-modeldata"></div>
            
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<style type="text/css">
    #sample_1 tbody td {
        max-width: 400px;
        white-space: nowrap;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');

        var ajaxListUrl = <?= json_encode(site_url('admin/data/model/data/edit/list/' . $data_model_id)) ?>;
        var editListUrl = <?= json_encode(site_url('admin/data/model/data/edit/' . $data_model_id)) ?>;
        var questionAnswerId = <?= json_encode($column_value ?? '') ?>;
        var initialSearch = <?= json_encode($search ?? '') ?>;
        var searchIconSrc = <?= json_encode(site_url('assets/image_used/Search.svg')) ?>;
        var listOffset = <?= (int) ($offset ?? 0) ?>;
        var listRequest = null;
        var lastLoadedSearch = initialSearch;
        var lastLoadedOffset = listOffset;

        function buildEditListUrl(searchTerm, pageOffset) {
            var parts = [];
            if (questionAnswerId) {
                parts.push('question_answer_id=' + encodeURIComponent(questionAnswerId));
            }
            if (searchTerm) {
                parts.push('search=' + encodeURIComponent(searchTerm));
            }
            if (pageOffset > 0) {
                parts.push('page=' + encodeURIComponent(pageOffset));
            }
            return parts.length ? (editListUrl + '?' + parts.join('&')) : editListUrl;
        }

        function syncListUrl(searchTerm, pageOffset) {
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', buildEditListUrl(searchTerm, pageOffset));
            }
        }

        function loadDataModelList(pageOffset) {
            pageOffset = pageOffset || 0;
            var searchTerm = ($('#data_model_show_search').val() || '').trim();

            if (searchTerm === lastLoadedSearch && pageOffset === lastLoadedOffset) {
                return;
            }

            if (listRequest) {
                listRequest.abort();
            }

            var $tbody = $('#data_model_show_tbody');
            $tbody.addClass('data-model-list-loading');

            listRequest = $.ajax({
                type: 'GET',
                url: ajaxListUrl,
                data: {
                    question_answer_id: questionAnswerId,
                    search: searchTerm,
                    page: pageOffset
                },
                dataType: 'json',
                success: function (response) {
                    if (response.status !== 'success') {
                        return;
                    }
                    $tbody.html(response.tbody);
                    $('.data-model-list-pagination').html(response.pagination);
                    listOffset = response.offset || 0;
                    lastLoadedSearch = searchTerm;
                    lastLoadedOffset = listOffset;
                    syncListUrl(searchTerm, listOffset);
                },
                complete: function () {
                    $tbody.removeClass('data-model-list-loading');
                    listRequest = null;
                }
            });
        }

        $('#sample_2').dataTable({
            "paging": false,
            "ordering": false,
            "info": false,
            "searching": false,
            dom: 'rtlip',
            initComplete: function () {
                var $wrapper = $('#sample_2').closest('.dataTables_wrapper');
                var $input = $('<input type="search" placeholder="Search" id="data_model_show_search">').val(initialSearch);
                var $filter = $('<div id="sample_2_filter" class="dataTables_filter"><label></label></div>');
                $filter.find('label').append($('<img width="16px" style="margin-right: 8px;">').attr('src', searchIconSrc)).append($input);
                $wrapper.prepend($filter);

                var debounceTimer;
                $input.on('keyup input', function () {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(function () {
                        loadDataModelList(0);
                    }, 400);
                });
            },
        });

        $(document).on('click', '.data-model-list-pagination a', function (e) {
            e.preventDefault();
            var href = $(this).attr('href');
            if (!href) {
                return;
            }
            var pageOffset = 0;
            try {
                var linkUrl = new URL(href, window.location.origin);
                pageOffset = parseInt(linkUrl.searchParams.get('page') || '0', 10) || 0;
            } catch (err) {
                var match = href.match(/[?&]page=(\d+)/);
                pageOffset = match ? parseInt(match[1], 10) : 0;
            }
            loadDataModelList(pageOffset);
        });
    });

    var total_count = "<?=count($row_list) ?? 0;?>";
    total_count--;

    // 1. CLICK: ADD NEW ROW
    $(".addValueNew").click(function(){
        total_count++;
        var row_html = '<tr data-row-id="0">'; // New row, ID is 0
        
        // Add action buttons: SAVE NEW and DELETE
        row_html += '<td>';
        row_html += '<a href="javascript:void(0)" class="mr-2 action-icon saveNewRow" title="Save New" ><img src="<?=site_url();?>assets/image_used/document-text-active.svg" width="16px"></a>'; // Special button for new rows
        row_html += '<i class="fa fa-close action-icon deleteRow" title="Delete" data-id="0"></i>';
        row_html += '</td>';
        row_html += '<td>';
        row_html += '<span class="cell-display" style="display:none;"></span>'; // Add empty span
        row_html += '<input type="text" class="form-control cell-edit" style="display:block;" data-column="reference_audit_id" value="">'; // Show input
        row_html += '</td>';

        // Add input fields for each column
        <?php foreach ($tags_list as $key => $value) : ?>
            <?php if(in_array($value->data_tag_column,$columns_list)) : ?>
                <?php $columnname = $value->data_tag_column; ?>
                row_html += '<td>';
                // New rows are in edit mode by default
                row_html += '<span class="cell-display" style="display:none;"></span>'; // Add empty span
                row_html += '<input type="text" class="form-control cell-edit" style="display:block;" data-column="<?=$columnname?>" value="">'; // Show input
                row_html += '</td>';
            <?php endif;?>
        <?php endforeach; ?>

        row_html += '</tr>';
        $("#sample_2 tbody").append(row_html);
    });

    // 2. CLICK: EDIT EXISTING ROW
    $("#sample_2").on('click','.editRow',function(){
        var $row = $(this).closest('tr');
        
        // Hide display spans, show edit inputs
        $row.find('.cell-display').hide();
        $row.find('.cell-edit').show();
        
        // Toggle action buttons
        $row.find('.editRow').hide();
        $row.find('.saveRow').show();
    });

    // 3. CLICK: SAVE EXISTING ROW (AJAX)
    $("#sample_2").on('click','.saveRow',function(){
        var $row = $(this).closest('tr');
        var row_id = $row.data('row-id');
        var data_model_id = $("#data_model_id").val();
        
        var rowData = {
            id: row_id,
            data_model_id: data_model_id,
            columns: {}
        };

        // @bhavesh-02032026 if no option then return
        if($row.find('.cell-edit').length == 0){
            $row.find('.editRow').show();
            $row.find('.saveRow').hide();
            return;
        }
        // @bhavesh-02032026 if no option then return ebd
        // Collect data from all inputs in this row
        $row.find('.cell-edit').each(function() {
            var $input = $(this);
            var column = $input.data('column');
            var value = $.trim($input.val());

            $input.val(value);
            rowData.columns[column] = value;
            $input.siblings('.cell-display').text(value);
        });

        // --- Send data via AJAX ---
        $.ajax({
            type: 'POST',
            url: site_url + "admin/data_model/DataModelController/updateSingleRow",
            data: rowData,
            dataType: 'json',
            success: function (response) {
                if(response.status == 'success') {
                    // Toggle back to display mode
                    $row.find('.cell-display').show();
                    $row.find('.cell-edit').hide();
                    $row.find('.editRow').show();
                    $row.find('.saveRow').hide();
                    // alert('Row Updated!'); // Optional success message
                } else {
                    alert('Error updating row: ' + response.message);
                }
            },
            error: function() {
                alert('An unknown error occurred. Please try again.');
            }
        });
    });

    // 4. CLICK: SAVE NEW ROW (AJAX)
    $("#sample_2").on('click','.saveNewRow',function(){
        var $row = $(this).closest('tr');
        var data_model_id = $("#data_model_id").val();
        
        var rowData = {
            data_model_id: data_model_id,
            columns: {}
        };

        // Collect data
        $row.find('.cell-edit').each(function() {
            var $input = $(this);
            var column = $input.data('column');
            var value = $.trim($input.val());

            $input.val(value);
            rowData.columns[column] = value;
            $input.siblings('.cell-display').text(value);
        });

        // --- Send data via AJAX ---
        $.ajax({
            type: 'POST',
            url: site_url + "admin/data_model/DataModelController/saveNewRow",
            data: rowData,
            dataType: 'json',
            success: function (response) {
                if(response.status == 'success' && response.new_id) {
                    // --- Update the row to be a normal "existing" row ---
                    $row.data('row-id', response.new_id); // Set the new ID
                    $row.attr('data-row-id', response.new_id); // Update the attribute
                    $row.find('.deleteRow').data('id', response.new_id).attr('data-id', response.new_id); // Update delete button
                    
                    // Toggle to display mode
                    $row.find('.cell-display').show();
                    $row.find('.cell-edit').hide();

                    // Change buttons from "Save New" to "Edit/Save"
                    var actionCell = $row.find('td:first');
                    actionCell.find('.saveNewRow').remove(); // Remove "Save New"
                    actionCell.prepend('<a href="javascript:void(0)"class="action-icon editRow" title="Edit" ><img src="<?=site_url()?>assets/image_used/edit.svg" width="16px"></a><a href="javascript:void(0)" style="display:none;" class="mr-2 action-icon saveRow" title="Save" ><img src="<?=site_url();?>assets/image_used/document-text-active.svg" width="16px"></a>');
                    
                    // alert('Row Saved!'); // Optional
                } else {
                    alert('Error saving row: ' + response.message);
                }
            },
            error: function() {
                alert('An unknown error occurred. Please try again.');
            }
        });
    });


    // 5. CLICK: DELETE ROW (Your existing function)
    $("#sample_2").on('click','.deleteRow',function(){
        var id = $(this).attr("data-id");
        var $row = $(this).closest('tr');
        
        if(typeof id !='undefined' && id != '' && id != '0'){
            //@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
                $row.remove();
                DataDelete(id); // Call AJAX delete
            
    }
});
        } else {
            // If ID is 0 or undefined, it's a new row that hasn't been saved. Just remove it.
            $row.remove();
        }
    });

    function DataDelete(id){
        var data_model_id = "<?=$data_model_id?>";
        $.ajax({
            type: 'get',
            url: site_url+"admin/data_model/DataModelController/deleteTableRow",
            data: {id:id,data_model_id:data_model_id},
            success: function (data) {
                console.log(data); // Or show a success message
            }
        });
    }

    $("#sample_2").on("click", ".viewDetail", function(){
	    var id = $(this).attr("data-id");
        var data_model_id = $(this).attr("data-rel");
	    $.ajax({
	        type: 'get',
	        url: site_url+'admin/data_model/DataModelController/dataModelDetail',
	        data:{data_model_id:data_model_id, id:id},
	        success:function(data){
	            $(".data-modeldata").html(data);
	            $('#dataModeldata').modal('toggle');
	        }
	    });
	});

    // @bhavesh-20022026 - Export data
    $(document).on("click", ".btn-export", function(){
        var data_model_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/data_model/DataModelController/exportDataModelData',
            data:{data_model_id:data_model_id,page:'<?=$offset?>',unique_value:'<?=$column_value?>'},   
            success:function(data){
                var respons = JSON.parse(data);
                var filename = respons.name;
                var fileurl = respons.file;
                // console.log(respons.file);
                // window.open(respons.file,'_blank',filename);

                var downloadLink = document.createElement("a");
                downloadLink.href = fileurl;
                downloadLink.download = filename;

                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }
        });
    });
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
