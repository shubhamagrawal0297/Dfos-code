<?php $this->load->view("layout/header"); ?>
<div class="m-content">
    <div class="row mb-3">
        <div class="col-lg-12 col-xxl-12">
            <div class="card card-custom gutter-b" style="padding: 10px;">
                <div class="card-body">
                    <div class="card-box">
                        <div class="row">
                            <div class="col-md-4">
                                <label>From Date</label>
                                <div class="input-group date">
                                    <input type="text" class="form-control" value="<?=date('m/d/Y',strtotime($fromdate));?>" id="datefilter_fromdate" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>To Date</label>
                                <div class="input-group date">
                                    <input type="text" class="form-control" value="<?=date('m/d/Y',strtotime($todate));?>" id="datefilter_todate" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label>Apply</label>
                                <div class="input-group date">
                                    <button type="button" class="btn btn-primary" id="applyFilter">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <div class="row">
      <div class="col-md-12">
          <div class="m-portlet m-portlet--mobile">
              <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                  <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                      Truck Monitoring Report
                    </h3>
                  </div>
                </div>
              </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                  <div class="quickfilter row">
                      <div class="form-group col-md-3">
                            <label>Quick Filter</label>
                          <select class="form-control" id="quickFilter">
                              <option value=""></option>
                              <option value="week">Week</option>
                              <option value="month">Month</option>
                          </select>
                      </div>
                  </div>
                  <table class="table-responsive table-bordered display nowrap" id="sample_1">
                        <thead>
                            <tr>
                                <th>Date of range</th>
                                <?php for($i=1;$i<=count($trucks);$i++):?>
                                    <th>Truck - No of trips</th>
                                    <th>Average Trip time</th>
                                <?php endfor; ?>
                            </tr>
                            <tr>
                                <td>Dated / Truck</td>
                                <?php foreach($trucks as $truck): ?>
                                    <td><?=$truck->name;?></td>
                                    <td>Hrs</td>
                                <?php endforeach;?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $this->load->view("ttat/reports/truck-monitoring-report-filter"); ?>
                        </tbody>
                  </table>
              </div>
          </div>
      </div>
   </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').DataTable({
        dom: 'Bfrtip',
        order: [],
        "paging":false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
    $("#datefilter_fromdate").datepicker({
        autoclose:true
    });
    $("#datefilter_todate").datepicker({
        autoclose:true
    });
</script>
<script type="text/javascript">
    $('#applyFilter').click(function(e) { 
        var fromdate = $("#datefilter_fromdate").val();
        var todate = $("#datefilter_todate").val();
        $("#quickFilter").val("");
        var data = {fromdate:fromdate,todate:todate};
        filterAjaxCall(data);
    });
    $("#quickFilter").change(function(e){
        var quick_filter = $(this).val();
        var data = {quick_filter:quick_filter};
        if(!quick_filter){
            var fromdate = $("#datefilter_fromdate").val();
            var todate = $("#datefilter_todate").val();
            var data = {fromdate:fromdate,todate:todate};
        }
        filterAjaxCall(data);
    });
    function filterAjaxCall(data){
        $.ajax({
            type: 'get',
            url: site_url+"/admin/ttat/ReportController/truckMonitoringReportFilter",
            data : data,
            success: function (data){
                $('#sample_1').DataTable().destroy();
                $('#sample_1').find('tbody').empty();
                $('#sample_1').find('tbody').append(data);
                $('#sample_1').DataTable({
                    dom: 'Bfrtip',
                    order: [],
                    buttons: [
                        {extend: 'excel', text: 'Export to Excel'}  //'excel'
                    ],
                    aoColumnDefs: [
                        {
                            bSortable: false,
                            aTargets: [ -1 ]
                        }
                    ]
                }).draw();
            }
        });
    }
</script>