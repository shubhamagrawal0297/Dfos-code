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
    #sample_2 td .error-msg {
        display: block;
        font-size: 12px;
        margin-top: 4px;
        white-space: normal;
        line-height: 1.3;
    }
    #sample_2 .cell-edit.is-invalid {
        border-color: #f4516c;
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
    #sample_2.data-model-multi-print-on th:first-child,
    #sample_2.data-model-multi-print-on td:first-child {
        min-width: 140px;
    }
    #sample_2_filter input { 
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
    }
    #sample_2 tbody.data-model-list-loading {
        opacity: 0.45;
        pointer-events: none;
    }
    #sample_2 .data-model-print-check {
        display: inline-block;
        vertical-align: middle;
        margin: 0 10px 0 0;
        line-height: 1;
    }
    #sample_2 .data-model-print-check .m-checkbox {
        margin: 0;
        padding-left: 28px;
        min-height: 24px;
        line-height: 24px;
    }
    #sample_2 .data-model-print-check .m-checkbox > span {
        top: 0;
        margin: 0;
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
                <button class="btn btn-white hidden btn-export" title="Export File?" rel="<?=$data_model_id;?>" data-rel="row" style="float: right; background-color: rgb(248, 250, 252) !important; margin-top: 14px; width: 100px;" >Export</button>
                <?php if (!empty($multi_print)) : ?>
                <button type="button" class="btn btn-white hidden" id="data_model_print_selected" title="Print one sticker for each selected row" style="float: right; background-color: rgb(248, 250, 252) !important; margin-top: 14px; margin-right: 12px; width: auto; white-space: nowrap;">Print selected</button>
                <?php endif; ?>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            
            <input type="hidden" id="data_model_id" value="<?=$data_model_id?>"> <div class="m-portlet__body" style="padding-top: 0 !important;">
                <div class="table-responsive">
                    <table id="sample_2" class="table-bordered display hidden<?= !empty($multi_print) ? ' data-model-multi-print-on' : '' ?>" style="width:100%;">
                        <thead>
                            <tr>
                                <th><?php if (!empty($multi_print)) : ?><div class="m-checkbox-list data-model-print-check"><label class="m-checkbox m-checkbox--brand"><input type="checkbox" id="data_model_print_all" title="Select all rows on this page"><span></span></label></div> <?php endif; ?>Action</th>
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
                                'multi_print' => !empty($multi_print) ? 1 : 0,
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
<?php
$stickerAppPath = parse_url(base_url(), PHP_URL_PATH);
$stickerAppPath = is_string($stickerAppPath) ? strtolower(rtrim($stickerAppPath, '/')) : '';
$isHriSticker = ($stickerAppPath === '/hri' || substr($stickerAppPath, -4) === '/hri');
?>
<script>window.dataModelStickerTemplate = <?= $isHriSticker ? "'hri'" : "'sku'" ?>;</script>
<script src="<?=site_url();?>assets/js/BrowserPrint-3.1.250.min.js"></script>
<script src="<?=site_url();?>assets/js/data_model_zebra_label.js?v=20261125e"></script>

<style type="text/css">
    #sample_1 tbody td {
        max-width: 400px;
        white-space: nowrap;
    }
</style>
<?php
//@Nilesh@21102026## - Column type and length for the add/edit row checks. Save payload stays the same.
$dataModelColumnRules = array(
    'reference_audit_id' => array('type' => 'varchar', 'length' => 255),
);
$ruleColumns = is_array($columns_list) ? $columns_list : array();
if (!empty($tags_list)) {
    foreach ($tags_list as $tagRule) {
        $ruleColumn = (string) ($tagRule->data_tag_column ?? '');
        if ($ruleColumn === '' || !in_array($ruleColumn, $ruleColumns, true)) {
            continue;
        }
        $dataModelColumnRules[$ruleColumn] = array(
            'type' => strtolower((string) ($tagRule->data_tag_data_type ?? 'varchar')),
            'length' => (int) ($tagRule->data_tag_length ?? 0),
        );
    }
}
$columnRulesJson = json_encode($dataModelColumnRules, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
if ($columnRulesJson === false) {
    $columnRulesJson = '{}';
}
?>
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
                    $('#data_model_print_all').prop('checked', false);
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

    var dataModelListPrinter = null;
    var dataModelPrintRequest = null;

    function initDataModelListPrinter() {
        if (typeof BrowserPrint === 'undefined') {
            dataModelListPrinter = null;
            return;
        }
        BrowserPrint.getDefaultDevice('printer', function (device) {
            dataModelListPrinter = device || null;
        }, function () {
            dataModelListPrinter = null;
        });
    }

    function selectedDataModelPrintIds() {
        var ids = [];
        $('.data-model-print-row:checked').each(function () {
            var id = parseInt($(this).val(), 10);
            if (!isNaN(id) && id > 0) {
                ids.push(id);
            }
        });
        return ids;
    }

    function syncDataModelPrintAll() {
        var $boxes = $('.data-model-print-row:not(:disabled)');
        var checked = $boxes.filter(':checked').length;
        $('#data_model_print_all').prop('checked', $boxes.length > 0 && checked === $boxes.length);
    }

    function dataModelPrintSkipMessage(printed, skipped) {
        if (skipped < 1) {
            return '';
        }
        var skippedLabel = skipped === 1 ? 'row was' : 'rows were';
        if (printed < 1) {
            return 'No stickers were printed. ' + skipped + ' selected ' + skippedLabel + ' skipped because they have no QR data.';
        }
        var printedLabel = printed === 1 ? 'sticker' : 'stickers';
        return 'Sent ' + printed + ' ' + printedLabel + '. ' + skipped + ' selected ' + skippedLabel + ' skipped because they have no QR data.';
    }

    function finishDataModelPrintQueue($button, message) {
        $button.prop('disabled', false);
        if (message) {
            alert(message);
        }
    }

    function sendDataModelStickerAt(labels, index, skipped, $button) {
        if (index >= labels.length) {
            finishDataModelPrintQueue($button, dataModelPrintSkipMessage(labels.length, skipped));
            return;
        }
        dataModelListPrinter.send(buildDataModelStickerZpl(labels[index]), function () {
            sendDataModelStickerAt(labels, index + 1, skipped, $button);
        }, function (error) {
            finishDataModelPrintQueue($button, 'Print failed: ' + error);
        });
    }

    function sendDataModelStickerJob(labels, skipped) {
        var printable = [];
        (labels || []).forEach(function (label) {
            if (label && label.qrString) {
                printable.push(label);
            }
        });
        var $button = $('#data_model_print_selected');
        if (printable.length === 0) {
            finishDataModelPrintQueue($button, dataModelPrintSkipMessage(0, skipped) || 'No stickers were printed.');
            return;
        }
        $button.prop('disabled', true);
        sendDataModelStickerAt(printable, 0, skipped, $button);
    }

    if (<?= !empty($multi_print) ? 'true' : 'false' ?>) {
    initDataModelListPrinter();

    $('#data_model_print_all').on('change', function () {
        $('.data-model-print-row:not(:disabled)').prop('checked', $(this).is(':checked'));
    });

    $('#sample_2').on('change', '.data-model-print-row', syncDataModelPrintAll);

    $('#data_model_print_selected').on('click', function () {
        var ids = selectedDataModelPrintIds();
        if (ids.length === 0) {
            alert('Select at least one row to print.');
            return;
        }
        if (!dataModelListPrinter) {
            initDataModelListPrinter();
            alert('Printer is not ready. Check that Zebra Browser Print is running, then try again.');
            return;
        }
        if (dataModelPrintRequest) {
            return;
        }
        var $button = $(this);
        $button.prop('disabled', true);
        dataModelPrintRequest = $.ajax({
            type: 'GET',
            url: site_url + 'admin/data_model/DataModelController/dataModelPrintLabels',
            data: {
                data_model_id: $('#data_model_id').val(),
                ids: ids.join(',')
            },
            dataType: 'json',
            success: function (response) {
                if (!response || response.status !== 'success') {
                    alert((response && response.message) ? response.message : 'Could not prepare the stickers.');
                    return;
                }
                sendDataModelStickerJob(response.labels || [], parseInt(response.skipped, 10) || 0);
            },
            error: function () {
                alert('Could not prepare the stickers. Please try again.');
            },
            complete: function () {
                dataModelPrintRequest = null;
                $button.prop('disabled', false);
            }
        });
    });
    }

    var total_count = "<?=count($row_list) ?? 0;?>";
    total_count--;
    var dataModelColumnRules = <?= $columnRulesJson ?>;

    //@Nilesh@21102026## - Client-side only. An empty value stays allowed and the save request is unchanged.
    function dataModelLengthMessage(maxLength, unit) {
        return 'Value cannot be longer than ' + maxLength + ' ' + unit + '.';
    }

    function dataModelDigitLimitMessage(maxLength) {
        var label = maxLength === 1 ? 'digit' : 'digits';
        return 'You cannot add more than ' + maxLength + ' ' + label + '.';
    }

    function dataModelPositiveLength(length) {
        var maxLength = parseInt(length, 10);
        if (isNaN(maxLength) || maxLength < 1) {
            return 0;
        }
        return maxLength;
    }

    function dataModelDigitCount(value) {
        return value.replace(/[^0-9]/g, '').length;
    }

    function dataModelIsDate(value) {
        var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
        if (!match) {
            return false;
        }
        var year = parseInt(match[1], 10);
        var month = parseInt(match[2], 10);
        var day = parseInt(match[3], 10);
        var date = new Date(year, month - 1, day);
        return date.getFullYear() === year && date.getMonth() === month - 1 && date.getDate() === day;
    }

    function dataModelTextMessage(value, length) {
        var maxLength = dataModelPositiveLength(length);
        if (maxLength > 0 && value.length > maxLength) {
            return dataModelLengthMessage(maxLength, 'characters');
        }
        return '';
    }

    //@Nilesh@21102026## - Integer max is the length set on the column. The message uses that digit count.
    function dataModelIntMessage(value, length) {
        if (!/^-?\d+$/.test(value)) {
            return 'Enter a whole number.';
        }
        var maxLength = dataModelPositiveLength(length);
        if (maxLength > 0 && dataModelDigitCount(value) > maxLength) {
            return dataModelDigitLimitMessage(maxLength);
        }
        return '';
    }

    function dataModelFloatMessage(value, length) {
        if (!/^-?(?:\d+\.\d+|\d+)$/.test(value)) {
            return 'Enter a valid number.';
        }
        var dotAt = value.indexOf('.');
        var decimals = dotAt === -1 ? 0 : value.length - dotAt - 1;
        if (decimals > 10) {
            return 'Enter a number with up to 10 decimal places.';
        }
        var maxLength = dataModelPositiveLength(length);
        if (maxLength > 0 && dataModelDigitCount(value) > maxLength) {
            return dataModelLengthMessage(maxLength, 'digits');
        }
        return '';
    }

    function dataModelDateMessage(value, length) {
        if (!dataModelIsDate(value)) {
            return 'Enter a valid date (YYYY-MM-DD).';
        }
        return dataModelTextMessage(value, length);
    }

    function dataModelDateTimeMessage(value, length) {
        var match = /^(\d{4}-\d{2}-\d{2}) ([01]\d|2[0-3]):[0-5]\d:[0-5]\d$/.exec(value);
        if (!match || !dataModelIsDate(match[1])) {
            return 'Enter a valid date and time (YYYY-MM-DD HH:MM:SS).';
        }
        return dataModelTextMessage(value, length);
    }

    function dataModelTimeMessage(value, length) {
        if (!/^([01]\d|2[0-3]):[0-5]\d:[0-5]\d$/.test(value)) {
            return 'Enter a valid time (HH:MM:SS).';
        }
        return dataModelTextMessage(value, length);
    }

    function dataModelColumnError(column, value) {
        if (value === '') {
            return '';
        }
        var rule = dataModelColumnRules[column];
        if (!rule) {
            return '';
        }
        var type = rule.type || 'varchar';
        if (type === 'int' || type === 'tinyint') {
            return dataModelIntMessage(value, rule.length);
        }
        if (type === 'float') {
            return dataModelFloatMessage(value, rule.length);
        }
        if (type === 'date') {
            return dataModelDateMessage(value, rule.length);
        }
        if (type === 'date_time') {
            return dataModelDateTimeMessage(value, rule.length);
        }
        if (type === 'time') {
            return dataModelTimeMessage(value, rule.length);
        }
        return dataModelTextMessage(value, rule.length);
    }

    function clearDataModelCellError($input) {
        $input.removeClass('is-invalid');
        $input.siblings('.error-msg').remove();
    }

    function showDataModelCellError($input, message) {
        clearDataModelCellError($input);
        $input.addClass('is-invalid');
        $('<span class="error-msg text-danger"></span>').text(message).insertAfter($input);
    }

    function validateDataModelCell($input) {
        var message = dataModelColumnError($input.attr('data-column'), $.trim($input.val()));
        if (message !== '') {
            showDataModelCellError($input, message);
            return false;
        }
        clearDataModelCellError($input);
        return true;
    }

    function validateDataModelRow($row) {
        var valid = true;
        var $firstInvalid = null;
        $row.find('.cell-edit').each(function () {
            var $input = $(this);
            if (!validateDataModelCell($input)) {
                valid = false;
                if ($firstInvalid === null) {
                    $firstInvalid = $input;
                }
            }
        });
        if ($firstInvalid !== null) {
            $firstInvalid.trigger('focus');
        }
        return valid;
    }

    $("#sample_2").on('focusout', '.cell-edit', function () {
        validateDataModelCell($(this));
    });

    $("#sample_2").on('input', '.cell-edit', function () {
        var $input = $(this);
        if ($input.hasClass('is-invalid')) {
            validateDataModelCell($input);
        }
    });

    // 1. CLICK: ADD NEW ROW
    $(".addValueNew").click(function(){
        total_count++;
        var row_html = '<tr data-row-id="0">'; // New row, ID is 0
        
        // Add action buttons: SAVE NEW and DELETE
        row_html += '<td>';
        <?php if (!empty($multi_print)) : ?>
        row_html += '<div class="m-checkbox-list data-model-print-check"><label class="m-checkbox m-checkbox--brand"><input type="checkbox" class="data-model-print-row" value="0" title="Select for print" disabled><span></span></label></div>';
        <?php endif; ?>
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
        if (!validateDataModelRow($row)) {
            return;
        }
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

        if (!validateDataModelRow($row)) {
            return;
        }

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
                    var savedPrintId = parseInt(response.new_id, 10);
                    if (!isNaN(savedPrintId) && savedPrintId > 0) {
                        actionCell.find('.data-model-print-row').val(String(savedPrintId)).prop('disabled', false);
                    }
                    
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
