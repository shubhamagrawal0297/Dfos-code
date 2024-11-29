<?php $this->load->view("layout/header"); ?>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
         <div class="mb-4" style="text-align: right;"> 
              <a href="<?=site_url();?>admin/ttat/truck/add" class="btn btn-primary">New Truck</a>
          </div>
          <div class="m-portlet m-portlet--mobile">
              <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                  <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                      Trucks
                    </h3>
                  </div>
                </div>
              </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                  <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                              <th>TRUCK NO</th>
                              <th>DEVICE</th>
                              <th>COLOR-CODE</th>
                              <th>CREATED</th>
                              <th width="250">ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                           <?php 
                              foreach($list as $row):
                            ?>
                              <tr>
                                 <td><?=$row->name;?></td>
                                 <td><?=$row->device_name ?? '';?></td>
                                  <td>
                                    <?php if($row->color_code):?>
                                      <button style="background:<?=$row->color_code;?>;border-color: <?=$row->color_code;?>;padding: 10px;">
                                    <?php endif;?>
                                  </button>
                                  </td>
                                 <td><?=$row->created_at;?></td>
                                 <td>
                                    <a href="<?=site_url();?>admin/ttat/truck/add?id=<?=$row->id;?>" title="Edit details">
                                         <i class="flaticon-edit-1 editIcon control_icons"></i>
                                    </a>
                                    
                                    <a href="<?=site_url();?>admin/ttat/truck/delete/<?=$row->id;?>" title="Delete" onclick="return confirm('Are you sure want to delete?')">
                                         <i class="fa fa-trash-o deleteIcon control_icons"></i>
                                    </a>
                                     
                                    <a title="Map Device"><i class="fa fa-sitemap mapdeviceicon control_icons ml-2" style="font-size:20px;cursor: pointer;" data-rel="<?=$row->device_id;?>" rel="<?=$row->id;?>"></i></a>

                                    <a href="<?=site_url();?>admin/ttat/alarms/<?=$row->id;?>">
                                      <i class="fa fa-clock-o deleteIcon control_icons"></i>
                                    </a>

                                 </td>
                              </tr>
                           <?php endforeach;?>
                      </tbody>
                  </table>
              </div>
          </div>
      </div>
   </div>
</div>

<!-- Map model -->
<div class="modal fade" id="mapdevice" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Map Device
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="map-truckdevice"></div>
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
  $(".mapdeviceicon").on("click",function(e){
      var truck_id = $(this).attr("rel");
      var device_id = $(this).attr("data-rel");
      $.ajax({
          type: 'get',
          url: site_url+"/admin/ttat/truck/map-truck-devices/view",
          data:{truck_id:truck_id,device_id:device_id},   
          success:function(data){
              $(".map-truckdevice").html(data);
              $('#mapdevice').modal('toggle');
          }
      });
  });
</script>
