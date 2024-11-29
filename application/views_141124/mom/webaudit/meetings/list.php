<?php $this->load->view("layout/header"); ?>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
         <div class="mb-4" style="text-align: right;"> 
              <a href="<?=site_url();?>admin/mom/web/meeting/add" class="btn btn-primary">New Meeting</a>
          </div>
          <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                      <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            MOM Meetings
                        </h3>
                      </div>
                    </div>
                </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                  <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                              <th>MEETING NAME</th>
                              <th>TEAM</th>
                              <th>START-DATE</th>
                              <th>END-DATE</th>
                              <th>FREQUENCY</th>
                              <th>CREATED_AT</th>
                              <th>ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                            <?php
                                foreach($meetings as $row):
                            ?>
                              <tr>
                                 <td><?=$row->name;?></td>
                                 <td><?=$row->user_group_name;?></td>
                                 <td><?=date('d/m/Y',strtotime($row->start_date));?></td>
                                 <td><?=date('d/m/Y',strtotime($row->end_date));?></td>
                                 <td><?=$row->frequency_label;?></td>
                                 <td><?=$row->created_at;?></td>
                                 <td>
                                    <a href="<?=site_url();?>admin/mom/web/meeting/delete/<?=$row->id;?>" title="Delete" onclick="return confirm('Are you sure want to delete?')"> 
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