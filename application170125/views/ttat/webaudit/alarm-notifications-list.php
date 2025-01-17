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
                      My Notifications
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
                            <th>TRUCK-NAME</th>
                            <th>ALARM-NAME</th>
                            <th>NOTIFICATION</th>
                            <th>DATE-TIME</th>
                            <th>ACTION BY</th>
                            <th>ACTION IMAGE</th>
                            <th>ACTION REMARK</th>
                            <th>ALARM-CLOSURE</th>
                          </tr>
                      </thead>
                      <tbody>
                           <?php foreach($my_notifications as $key => $row): ?>
                              <tr class="<?=$row->action_status ? 'action-completed' : '';?>">
                                  <td><?=$key+1;?></td>
                                  <td><?=$row->truck_name;?></td>
                                  <td><?=$row->alarm_name;?></td>
                                  <td><?=$row->message;?></td>
                                  <td><?=date('Y-m-d h:i A',strtotime($row->created_at));?></td>
                                  <td><?=$row->action_by_name;?></td>
                                  <td>
                                    <?php if($row->action_image):?>
                                      <a href="<?=$row->action_image;?>" target="_blank"><img src="<?=$row->action_image;?>" width="100"></a>
                                    <?php endif;?>
                                  </td>
                                  <td><?=$row->action_remark;?></td>
                                  <td>
                                    <button type="button" class="btn btn-primary alarmClosure" rel="<?=$row->id;?>">Alarm-Closure</button>
                                  </td>
                           <?php endforeach;?>
                      </tbody>
                  </table>
              </div>
          </div>
      </div>
   </div>
</div>


<!-- Map model -->
<div class="modal fade" id="alarm-close-model" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
            Close Alarm
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="alarm-close-content"></div>
      </div>
    </div>
  </div>
</div>
<!-- End map model -->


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
<script type="text/javascript">
    $(".ttat-alarm-menu").addClass('m-menu__item--active');
</script>
<script type="text/javascript">
  $(".alarmClosure").on("click",function(e){
    var id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+"/admin/ttat/web/my-alarm/notifications-close-view",
        data:{id:id},
        success:function(data){
          $(".alarm-close-content").html(data);
          $('#alarm-close-model').modal('toggle');
        }
    });
  });
</script>