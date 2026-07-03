<?php
$this->load->view("layout/header");
?>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <div class="hidden date_filter">
                <div class="form-group mb-0 moduleSelect" style="width: 260px; min-width: 260px;">
                    <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="<?=(!empty($search_data->formdate) && $search_data->formdate != '' ? date('d-m-Y',strtotime($search_data->formdate)) : '');?>" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="<?=(!empty($search_data) && $search_data->todate != '' ? date('d-m-Y',strtotime($search_data->todate)) : '');?>"  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer;padding: 8px 14px;border-radius: 4px !important; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
                </div> 
                <div class="form-group mb-0" style="width: 200px;">
                    <select class="form-control m-input" id="line_id" name="line_id">
                        <option value="">Select Line</option>
                        <?php if(!empty($line_list)): ?>
                            <?php foreach($line_list as $line): ?>
                                <option value="<?=$line->line_value?>" <?=(!empty($search_data->line_id) && $search_data->line_id == $line->line_value ? 'selected' : '');?> ><?=$line->disp_name?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <div>
                    <button class="btn btn-success applydatefilter" style="padding: 9px 30px;">Apply</button>
                </div>
                
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Production Date</th>
                        <th>Shift</th>
                        <th>Section</th>
                        <th>Line Name</th>
                        <th>Model</th>
                        <th>Customer Label</th>
                        <th>Loss Start Time</th>
                        <th>Loss End Time</th>
                        <th>Total Loss Time</th>
                        <th>Loss Category</th>
                        <th>Loss Reason</th>
                        <th>Department</th>
                        <th>Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Total :</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="editRowModal" tabindex="-1" role="dialog" aria-labelledby="editRowModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRowModalLabel">Edit Production Row</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               <div class="loss_data_model_div">
                    <!-- Dynamic content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss");?>
<?php
$this->load->view("layout/image_preview");
?>
<style>
    /* Flex container for Datatables header elements (Search, Custom filters, Export buttons) */
    .table-header-flex {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
        width: 100%;
    }
    
    .table-header-flex .dataTables_filter,
    .table-header-flex .dt-buttons,
    .table-header-flex .date_filter {
        float: none !important;
        margin: 0 !important;
        position: static !important;
    }
    
    /* Order elements: Search on left, Date & Line filter in middle, Excel button on right */
    .table-header-flex .dataTables_filter {
        order: 1;
    }
    .table-header-flex .date_filter {
        order: 2;
        display: flex !important;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .table-header-flex .dt-buttons {
        order: 3;
        margin-left: auto !important;
    }

    @media (max-width: 991px) {
        .table-header-flex {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .table-header-flex {
            flex-direction: column;
            align-items: stretch !important;
            gap: 15px;
        }
        .table-header-flex .dataTables_filter,
        .table-header-flex .dt-buttons,
        .table-header-flex .date_filter {
            width: 100% !important;
        }
        .table-header-flex .dt-buttons {
            margin-left: 0 !important;
        }
        .table-header-flex .date_filter {
            flex-direction: column;
            align-items: stretch !important;
            gap: 10px;
        }
        .table-header-flex .date_filter .moduleSelect,
        .table-header-flex .date_filter .form-group {
            width: 100% !important;
            max-width: none !important;
            margin-right: 0 !important;
        }
        .table-header-flex .date_filter button {
            width: 100% !important;
        }
        .table-header-flex .dataTables_filter label {
            width: 100%;
            display: flex !important;
            align-items: center;
        }
        .table-header-flex .dataTables_filter input {
            width: 100% !important;
            margin-left: 10px !important;
        }
        #sample_1_filter img {
            margin-top: 0;
        }
    }

    /* Place horizontal scrollbar below the footer */
    .dataTables_scroll {
        overflow-x: auto !important;
        width: 100%;
    }
    .dataTables_scrollHead,
    .dataTables_scrollBody,
    .dataTables_scrollFoot {
        width: max-content !important;
        min-width: 100%;
        overflow: visible !important;
    }
    .dataTables_scrollBody {
        overflow-x: hidden !important;
    }
    /* Override global wrapper scrollbar to prevent duplicates */
    .dataTables_wrapper {
        overflow-x: visible !important;
    }
    
    /* Elegant footer styling */
    .dataTables_scrollFootInner table {
        background-color: #f8fafc;
        border-top: 1px solid #E1E2E9 !important;
        border-bottom: 1px solid #E1E2E9 !important;
    }
    .dataTables_scrollFootInner table tfoot th {
        color: #6C7D91;
        font-weight: 600;
        padding: 10px !important;
    }
</style>
<script>

    $("#line_id").select2({
        placeholder:"Select Line",
        allowClear: true,
        width: '100%'
    });

    var fromDateVal = $('#fromdate').val();
    var toDateVal = $('#todate').val();
    var start = fromDateVal ? (fromDateVal.includes('-') ? moment(fromDateVal, 'DD-MM-YYYY') : moment(fromDateVal, 'MM/DD/YYYY')) : moment().subtract('days');
    var end = toDateVal ? (toDateVal.includes('-') ? moment(toDateVal, 'DD-MM-YYYY') : moment(toDateVal, 'MM/DD/YYYY')) : moment().set('hour', 23);
    var productionTable;

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
    }
    var today = new Date();
	var startNew = moment(today, "DD-MM-YYYY");

	$('#datepicker_todate').daterangepicker({
        autoUpdateInput: false,
        startDate: start,
        endDate: end,
        alwaysShowCalendars: true,
        locale: {
            format: 'DD-MM-YYYY',
            cancelLabel: 'Clear'
        }
    }, cb);
    cb(start, end);

    $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
    $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
    $('#todate').attr('value', end.format('MM/DD/YYYY'));

    $(document).ready(function() {

        functionReportDrow();

        $('.applydatefilter').click(function(){
            functionReportDrow();
        });

        $(document).on('click', '.edit-row', function(e) {

            e.preventDefault(); // Prevent immediate toggle
            const row_id = $(this).attr('rel');
            if (row_id) {

                $.ajax({
                    type: 'GET',
                    url: '<?= site_url('admin/things_connect/ThingsConnectReportController/getProductionLossData'); ?>',
                    data: {
                        row_id: row_id,
                    },
                    success: function(response) {
                        //console.log(response);
                        if (response) {
                            $(".loss_data_model_div").html(response);
                            
                            var fromDateVal = $('#fromdate').val();
                            var toDateVal = $('#todate').val();
                            var lineIdVal = $('#line_id').val();
                            var $form = $(".loss_data_model_div").find('form');
                            if ($form.length) {
                                $form.append('<input type="hidden" name="filter_fromdate" value="' + fromDateVal + '">');
                                $form.append('<input type="hidden" name="filter_todate" value="' + toDateVal + '">');
                                $form.append('<input type="hidden" name="filter_line_id" value="' + lineIdVal + '">');
                            }

                            $("#editRowModal").modal('toggle');
                            // $("#editRowModal").removeAttr('aria-hidden');
                        } else {
                            alert("Failed to load ticket details.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + error);
                    }
                });
            }
                           
            // $('#editRowModal').modal('show');
        });

        function functionReportDrow(){
              var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
            var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

            var line_id = $("#line_id").find("option:selected").val();

            if ($.fn.DataTable.isDataTable('#sample_1')) {
                $('.m-portlet__body').prepend($('.date_filter'));
                productionTable.clear().destroy();
                $('.table-header-flex').remove();
            }
            productionTable = $('#sample_1').DataTable({
                order: [],
                dom: '<"table-header-flex"fB>rtlip',
                scrollX: true,
                buttons: [
                    //'excel'
                    {
                        extend: 'excelHtml5',
                        text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                        titleAttr: 'Excel',
                        footer: true,
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },
                ],
                "language": {
                    "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                    "searchPlaceholder": "Search",
                    "lengthMenu": '_MENU_ items per page',
                    "info": '_START_ - _END_ of _TOTAL_ items',
                },
                pageLength: 10,
                "lengthMenu": [ 10, 50 , 100 , 200 , 500 ],
                "bSort":false,
                'processing': true,
                'serverSide': true,
                "ordering": false,
                'serverMethod': 'post',
                'ajax': {
                    'url': site_url + 'admin/production/data/report/filter',
                    'data': function(data) {
                        data.line_id = line_id;
                        data.fromdate = $('input[name="fromdate"]').val();
                        data.todate = $('input[name="todate"]').val();
                        data[csrf_name] = csrf_token;
                    },

                },
                columns: [
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'Production_date' },
                    { data: 'cus_shift' },
                    { data: 'section' },
                    { data: 'line_name' },
                    { data: 'model' },
                    { data: 'customer_label' },
                    { data: 'loss_start_time' },
                    { data: 'loss_end_time' },
                    { data: 'total_loss_time' },
                    { data: 'loss_category' },
                    { data: 'loss_reason' },
                    { data: 'department' },
                    { data: 'remarks' },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return '<button type="button" class="btn btn-sm btn-outline-primary edit-row" rel="' + data.id + '" title="Edit"><i class="fa fa-edit"></i></button>';
                        }
                    }
                ],
                "footerCallback": function(row, data, start, end, display) {
                    var api = this.api();

                    // Helper to convert time HH:MM:SS to seconds
                    var timeToSeconds = function(timeStr) {
                        if (!timeStr || typeof timeStr !== 'string') return 0;
                        var parts = timeStr.split(':');
                        if (parts.length < 3) return 0;
                        var hours = parseInt(parts[0], 10) || 0;
                        var minutes = parseInt(parts[1], 10) || 0;
                        var seconds = parseInt(parts[2], 10) || 0;
                        return (hours * 3600) + (minutes * 60) + seconds;
                    };

                    // Helper to convert seconds to HH:MM:SS
                    var secondsToTime = function(totalSeconds) {
                        var hours = Math.floor(totalSeconds / 3600);
                        var minutes = Math.floor((totalSeconds % 3600) / 60);
                        var seconds = totalSeconds % 60;
                        
                        var paddedHours = hours.toString().padStart(2, '0');
                        var paddedMinutes = minutes.toString().padStart(2, '0');
                        var paddedSeconds = seconds.toString().padStart(2, '0');
                        
                        return paddedHours + ':' + paddedMinutes + ':' + paddedSeconds;
                    };

                    // Calculate the sum of the total_loss_time column (index 9)
                    var totalSeconds = api
                        .column(9, { page: 'current' })
                        .data()
                        .reduce(function(accumulator, currentValue) {
                            return accumulator + timeToSeconds(currentValue);
                        }, 0);

                    // Update the footer cell
                    $(api.column(9).footer()).html(secondsToTime(totalSeconds));
                }
            });

            // Move the date filter inside the flex header container
            $('.table-header-flex').append($('.date_filter'));
            $('.date_filter').removeClass('hidden');
        }
    });
</script>


