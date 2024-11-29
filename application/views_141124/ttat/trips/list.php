<?php $this->load->view("layout/header"); ?>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
         <div class="mb-4" style="text-align: right;"> 
              <a href="<?=site_url();?>admin/ttat/trip/add" class="btn btn-primary">New Trip</a>
          </div>
          <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                  <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                      Trips
                    </h3>
                  </div>
                </div>
                </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                  <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                                <th>NAME</th>
                                <th>LATITUDE</th>
                                <th>LONGITUDE</th>
                                <th>TYPE</th>
                                <th>STATUS</th>
                                <th>CREATED</th>
                                <th width="100">ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                           <?php foreach($list as $row): ?>
                              <tr>
                                 <td><?=$row->name;?></td>
                                 <td><?=$row->latitude;?></td>
                                 <td><?=$row->longitude;?></td>
                                 <td><?=$row->triptype == 1 ? 'Destination' : 'Source';?></td>
                                 <td>
                                    <div class="col-lg-9 col-md-9 col-sm-12">
                                        <input data-switch="true" type="checkbox" class="activestatuschange" <?=$row->status == 0 ? "checked" : ""; ?> data-on-text="Enabled" data-off-text="Disabled" data-on-color="primary" data-rel="<?=$row->id;?>"/>
                                    </div>
                                </td>
                                <td><?=$row->created_at;?></td>
                                 <td>
                                    <a href="<?=site_url();?>admin/ttat/trip/add?id=<?=$row->id;?>" title="Edit details">
                                         <i class="flaticon-edit-1 editIcon control_icons"></i>
                                    </a>
                                    
                                    <a href="<?=site_url();?>admin/ttat/trip/delete/<?=$row->id;?>" title="Delete" onclick="return confirm('Are you sure want to delete?')">
                                         <i class="fa fa-trash-o deleteIcon control_icons"></i>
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

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        "drawCallback": function( settings ) {
            $(".activestatuschange").bootstrapSwitch();
        },
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
</script>
<script type="text/javascript">
    $('[data-switch=true]').bootstrapSwitch();
</script>
<script type="text/javascript">
    $('#sample_1').on('switchChange.bootstrapSwitch', '.activestatuschange', function(e, state) {
        var status = e.target.checked;
        var id = $(this).data("rel");
        status = status == true ? 0 : 1;
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'/admin/ttat/TripController/trip_status_change',
            data:{status:status,id:id,"csrf_token": csrf_token},
            success:function(data){
                location.reload();
            }
        });
    });
</script>