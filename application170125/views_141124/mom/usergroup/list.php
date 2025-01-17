<?php $this->load->view("layout/header"); ?>
<div class="m-content">
   <div class="row">
      <div class="col-md-12">
         <div class="mb-4" style="text-align: right;"> 
              <a href="<?=site_url();?>admin/mom/user-group/add" class="btn btn-primary">New Team</a>
          </div>
          <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                      <div class="m-portlet__head-title">
                        <h3 class="m-portlet__head-text">
                            MOM Teams
                        </h3>
                      </div>
                    </div>
                </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              <div class="m-portlet__body">
                  <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                              <th>TEAM NAME</th>
                              <th>TEAM USERS</th>
                              <th>TEAM GUIDE</th>
                              <th>TEAM LEADER</th>
                              <th>CREATED_AT</th>
                              <th width="250">ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                            <?php
                                foreach($user_groups as $row): 
                                    $row->group_users_name = $this->User->getUsernamesFromIds($row->group_users);
                                    $row->group_guide_name = $this->User->getUserdataFromId($row->group_guide);
                                    $row->group_leader_name = $this->User->getUserdataFromId($row->group_leader); 
                            ?>
                              <tr>
                                 <td><?=$row->name;?></td>
                                 <td><?=$row->group_users_name ?? '';?></td>
                                 <td><?=$row->group_guide_name->name ?? '';?></td>
                                 <td><?=$row->group_leader_name->name ?? '';?></td>
                                 <td><?=$row->created_at;?></td>
                                 <td>
                                    <a href="<?=site_url();?>admin/mom/user-group/add?id=<?=$row->id;?>" title="Edit details">
                                         <i class="flaticon-edit-1 editIcon control_icons"></i>
                                    </a>
                                    
                                    <a href="<?=site_url();?>admin/mom/user-group/delete/<?=$row->id;?>" title="Delete" onclick="return confirm('Are you sure want to delete?')">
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