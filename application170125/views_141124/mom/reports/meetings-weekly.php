<?php $this->load->view("layout/header"); ?>
<style type="text/css">
    .borderremove {
        border-left: 0 !important;
        border-right: 0  !important;
        background: #fff;
    }
</style>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
          <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                      <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            Meetings Report
                        </h3>
                      </div>
                    </div>
                </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                    <div class="filter row">
                        <div class="form-group col-md-4">
                            <label>Year</label>
                            <select class="form-control" id="FilterYear">
                                <?php for($i = date("Y")-3; $i <=date("Y"); $i++):?>
                                    <option value="<?=$i;?>" <?=$filterYear == $i ? "selected" : "";?>><?=$i;?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Month</label>
                            <select class="form-control" id="FilterMonth">
                                <?php for ($m=1; $m<=12; $m++):
                                    $month = date('F', mktime(0,0,0,$m, 1, date('Y')));?>
                                    <option value="<?=$m;?>" <?=$filterMonth == $m ? "selected" : "";?>><?=$month;?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div> 
                  <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                              <th>SR.NO</th>
                              <th>MEETING NAME</th>
                              <th>TEAM</th>
                              <th>GUIDE</th>
                              <th>FACILITATOR</th>
                              <th>AREA</th>
                              <!-- <th>PROJECT NAME</th> -->
                              <th>PROJECT STATUS</th>
                              <?php for($w=1;$w<=5;$w++):?>
                                <th>W<?=$w;?></th>
                              <?php endfor;?>
                              <th>TOTAL SCHEDULED</th>
                              <th>ACTUAL</th>
                              <th>COMPLIANCE</th>
                          </tr>
                      </thead>
                      <tbody>
                            <?php
                                $this->load->view('mom/reports/meetings-weekly-filter');
                            ?>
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
        paging:false,
        sort:false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
</script>
<script type="text/javascript">
    $('#FilterMonth').on('change',function(e){
        e.preventDefault();
        filterYearMonth();
    });
    $('#FilterYear').on('change',function(e){
        e.preventDefault();
        filterYearMonth();
    });
    function filterYearMonth(){
        var filterYear = $("#FilterYear option:selected").val();
        var filterMonth = $("#FilterMonth option:selected").val();
        $.ajax({
            type: 'GET',
            url: site_url+"admin/mom/reports/meetings-weekly/filter",
            data : {filterYear:filterYear,filterMonth:filterMonth},
            success: function (data){
                $('#sample_1').DataTable().destroy();
                $('#sample_1').find('tbody').empty();
                $('#sample_1').find('tbody').append(data);
                $('#sample_1').DataTable({
                    dom: 'Bfrtip',
                    order: [],
                    sort:false,
                    paging:false,
                    buttons: [
                        {extend: 'excel', text: 'Export to Excel'}  //'excel'
                    ]
                }).draw();
            }
        });
    }
</script>