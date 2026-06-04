<?php
$this->load->view("layout/header");
?>
<style>
    .report-filter .form-group {
        margin-bottom: 0;
    }
    .report-filter .btn {
        margin-top: 24px;
    }
    table#production_data_table th,
    table#production_data_table td {
        white-space: nowrap;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Production Date Report</h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="row report-filter mb-3">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>From Date</label>
                        <input type="date" class="form-control" id="fromdate" name="fromdate" value="<?= date('Y-m-d'); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>To Date</label>
                        <input type="date" class="form-control" id="todate" name="todate" value="<?= date('Y-m-d'); ?>">
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="applyFilter" class="btn btn-primary">Apply</button>
                </div>
            </div>
            <div class="table-responsive">
                <table id="production_data_table" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>Production Date</th>
                            <th>Shift</th>
                            <th>Section</th>
                            <th>Line Name</th>
                            <th>Model</th>
                            <th>Customer Label</th>
                            <th>Loss Start Time</th>
                            <th>Loss End Time</th>
                            <th>Total Loss Time</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script>
    var productionTable;
    function initProductionTable() {
        if ($.fn.DataTable.isDataTable('#production_data_table')) {
            $('#production_data_table').DataTable().destroy();
        }

        productionTable = $('#production_data_table').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: '<?= site_url('admin/production/data/report/filter'); ?>',
                type: 'POST',
                data: function (d) {
                    d.fromdate = $('#fromdate').val();
                    d.todate = $('#todate').val();
                }
            },
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            columns: [
                { data: 'Production_date' },
                { data: 'cus_shift' },
                { data: 'section' },
                { data: 'line_name' },
                { data: 'model' },
                { data: 'customer_label' },
                { data: 'loss_start_time' },
                { data: 'loss_end_time' },
                { data: 'total_loss_time' }
            ],
            order: [[0, 'asc']],
            language: {
                emptyTable: 'No data available for selected date range.'
            }
        });
    }

    $(document).ready(function () {
        initProductionTable();

        $('#applyFilter').on('click', function () {
            productionTable.ajax.reload();
        });
    });
</script>
