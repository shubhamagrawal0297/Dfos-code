<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Add Alarm
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/ttat/alarms/store">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if($editdata):?>
                        <input type="hidden" name="id" value="<?=$editdata->id;?>">
                        <input type="hidden" name="alarm_type" value="<?=$editdata->alarm_type;?>">
                    <?php endif;?>

                    <input type="hidden" name="truck_id" value="<?= $truck_id; ?>">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alarm Type</label>
                                    <select class="form-control" id="alarm_types" name="alarm_type" <?=$editdata ? 'disabled' : '';?>>
                                        <?php foreach($alarm_types as $key => $type):?>
                                            <option value="<?=$key;?>" 
                                                <?=$editdata && $editdata->alarm_type == $key ? 'selected' : '';?>
                                                ><?=$type;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alarm Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Alarm Name" required="" value="<?=$editdata ? $editdata->name : '';?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Every Hours</label>
                                    <select class="form-control" name="hours">
                                        <?php for($i=1;$i<=10;$i++):?>
                                            <option value="<?=$i;?>" 
                                                <?=$editdata && $editdata->hours == $i ? 'selected' : '';?>
                                                ><?=$i;?></option>
                                        <?php endfor;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Notify Users</label>
                                    <select class="form-control" name="notify_users[]" id="notify_users" multiple>
                                        <option value="">Select Users</option>
                                        <?php 
                                            foreach($notifyuserslist as $user):
                                                $selected = "";
                                                if($editdata && is_array($editdata->notify_users) && in_array($user->user_id,$editdata->notify_users)){
                                                    $selected = "selected";
                                                }
                                        ?>
                                            <option value="<?=$user->user_id;?>" <?=$selected;?>><?=$user->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="<?=site_url();?>admin/ttat/trucks" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="row">
      <div class="col-md-12">
          <div class="m-portlet m-portlet--mobile">
              <div class="m-portlet__body">
                  <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                      <thead>
                          <tr>
                              <th>ALARM NAME</th>
                              <th>ALARM TYPE</th>
                              <th>HOURS</th>
                              <th>NOTIFY USERS</th>
                              <th>CREATED</th>
                              <th>ACTION</th>
                          </tr>
                      </thead>
                      <tbody>
                           <?php
                              foreach($list as $row):
                                $notify_users = $this->User->getUsernamesFromIds($row->notify_users); 
                            ?>
                            <tr>
                                <td><?=$row->name;?></td>
                                <td><?=$row->alarm_type;?></td>
                                <td><?=$row->hours;?></td>
                                <td><?=$notify_users;?></td>
                                <td><?=$row->created_at;?></td>
                                <td>
                                    <a href="<?=site_url();?>admin/ttat/alarms/<?=$row->truck_id;?>?id=<?=$row->id;?>" title="Edit details">
                                         <i class="flaticon-edit-1 editIcon control_icons"></i>
                                    </a>
                                    <a href="<?=site_url();?>admin/ttat/alarms/delete/<?=$row->id;?>" title="Delete" onclick="return confirm('Are you sure want to delete?')">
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

<?php $this->load->view("layout/footer");?>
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
    $("#notify_users").select2({
        placeholder:"Select Notify Users"
    });
    $("#alarm_types").select2({
        placeholder:"Select Type"
    });
</script>