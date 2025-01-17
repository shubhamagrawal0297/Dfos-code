<?php $this->load->view("layout/header"); ?>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
         <div class="mb-4" style="text-align: right;"> 
              <a href="<?=site_url();?>admin/ttat/device/add" class="btn btn-primary">New Device</a>
          </div>
          <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                      <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                          Devices
                        </h3>
                      </div>
                    </div>
                </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                  <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                              <th>DEVICE NAME</th>
                              <th>DEVICE UNIQUE ID</th>
                              <th>CREATED</th>
                              <th width="250">ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                           <?php foreach($list as $row): ?>
                              <tr>
                                 <td><?=$row->name;?></td>
                                 <td><?=$row->device_unique_id;?></td>
                                 <td><?=$row->created_at;?></td>
                                 <td>
                                    <a href="<?=site_url();?>admin/ttat/device/add?id=<?=$row->id;?>" title="Edit details">
                                         <i class="flaticon-edit-1 editIcon control_icons"></i>
                                    </a>
                                    
                                    <a href="<?=site_url();?>admin/ttat/device/delete/<?=$row->id;?>" title="Delete" onclick="return confirm('Are you sure want to delete?')">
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
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
</script>