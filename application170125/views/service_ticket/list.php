<?php $this->load->view("layout/header"); ?>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
          <div class="m-portlet m-portlet--mobile">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                  <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                      Service Tickets
                    </h3>
                  </div>
                </div>
            </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>From Date</label>
                        <div class="input-group date">
                            <input type="text" class="form-control" value="<?=date('d-m-Y',strtotime($fromdate));?>" id="datefilter_fromdate" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>To Date</label>
                        <div class="input-group date">
                            <input type="text" class="form-control" value="<?=date('d-m-Y',strtotime($todate));?>" id="datefilter_todate" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label>Apply</label>
                        <div class="input-group date">
                            <button type="button" class="btn btn-primary" id="applyFilter">Apply</button>
                        </div>
                    </div>
                </div>

                  <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                            <th>TICKET NO</th>
                            <th>RAISED BY</th>
                            <th>SUBJECT</th>
                            <th>TYPE</th>
                            <th>MODULE</th>
                            <th>REMARK</th>
                            <th>USERNAME</th>
                            <th>IMAGE</th>
                            <th>CLOSED BY</th>
                            <th>CLOSED REMARK</th>
                            <th>CLOSED AT</th>
                            <th>STATUS</th>
                            <th>CREATED</th>
                            <th>ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                            <?php $this->load->view("service_ticket/list_filter");?>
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
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
    $("#datefilter_fromdate").datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
    });
    $("#datefilter_todate").datepicker({
        format: 'dd-mm-yyyy',
        autoclose:true,
    });
</script>
<script type="text/javascript">
    $('#applyFilter').click(function(e) { 
        e.preventDefault();
        var fromdate = $("#datefilter_fromdate").val();
        var todate = $("#datefilter_todate").val();
        var data = {fromdate:fromdate,todate:todate};
        filterAjaxCall(data);
    });
    function filterAjaxCall(data){
        $.ajax({
            type: 'get',
            url: site_url+"/admin/service_ticket/ServiceTicketController/listFilter",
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
                }).draw();
            }
        });
    }
</script>