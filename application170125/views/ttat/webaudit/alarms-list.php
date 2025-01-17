<?php $this->load->view("layout/header"); ?>
<style type="text/css">
  .action-completed{
    background: #18e518 !important;
    color: black;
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
                      My-Alarms
                    </h3>
                  </div>
                </div>
              </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                  <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                            <th>S.NO</th>
                            <th>ALARM-NAME</th>
                            <th>TRUCK-NAME</th>
                            <th>TODAY'S ALARM</th>
                            <th>TOTAL ALARM</th>
                          </tr>
                      </thead>
                      <tbody>
                           <?php foreach($my_alarms as $key => $row): ?>
                              <tr class="<?=$row->alarm_notification_status == 'Completed' ? 'action-completed' : '';?>">
                                <td><?=$key+1;?></td>
                                <td><a href="<?=site_url();?>admin/ttat/web/my-alarm/notifications/<?=$row->alarm_id;?>"><?=$row->alarm_name;?></a></td>
                                <td><?=$row->truck_name;?></td>
                                <td><?=$row->today_alarm;?></td>
                                <td><?=$row->total_alarms;?></td>
                            </tr>
                           <?php endforeach;?>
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
</script>