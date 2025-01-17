<?php $this->load->view("layout/header"); ?>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
         <div class="mb-4" style="text-align: right;"> 
              <a href="<?=site_url();?>admin/mom/project/add" class="btn btn-primary">New Project</a>
          </div>
          <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                      <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            MOM Projects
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
                              <th>DESCRIPTION</th>
                              <th>PROJECT OWNER</th>
                              <th>PROJECT DOCUMENT</th>
                              <th>CREATED_AT</th>
                              <th width="250">ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                            <?php
                                foreach($projects as $row): 
                                    $row->project_owner_name = $this->User->getUserdataFromId($row->project_owner_id); 
                            ?>
                              <tr>
                                 <td><?=$row->name;?></td>
                                 <td><?=$row->description ?? '';?></td>
                                 <td><?=$row->project_owner_name->name ?? '';?></td>
                                 <td>
                                    <?php if($row->project_document): ?>
                                        <a href="<?=site_url();?>uploads/mom/project_documents/<?=$row->project_document;?>" target="_blank">View file</a>
                                    <?php endif; ?>
                                 </td>
                                 <td><?=$row->created_at;?></td>
                                 <td>
                                    <a href="<?=site_url();?>admin/mom/project/add?id=<?=$row->id;?>" title="Edit details">
                                         <i class="flaticon-edit-1 editIcon control_icons"></i>
                                    </a>
                                        
                                    <a href="<?=site_url();?>admin/mom/project/delete/<?=$row->id;?>" title="Delete" onclick="return confirm('Are you sure want to delete?')">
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