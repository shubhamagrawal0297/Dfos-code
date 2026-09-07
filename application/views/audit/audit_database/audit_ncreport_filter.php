<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<!-- Filter -->
<?php
  $passarg = array("load_type"=>"view","display_filters"=>"resource,checksheet");
  $this->load->view("layout/table_dropdown_filter",$passarg);
?>
<!-- end -->
<div class="form-group">
  <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
 <thead>
    <tr>
      <?php if($user_role == 5) { ?>
       <th>Edit</th>
      <?php } ?>
       <th>Audit date</th>
       <th>Checksheet</th>
       <th>Auditor Name</th>
       <!-- <th>Location Name</th> -->
       <th>Question</th>
       <th>Answer</th>
       <th>Answer Remark</th>
       <th>Suggested Counter Measure</th>
       <th>Answer Image</th>
       <th>Task Responsibility</th>
       <th>Target Date</th>
       <th>Task Status</th>
       <th>Task Completion Remark</th>
       <th>Task Completion Date</th>
       <th>Task Completion Image</th>
       <th>Nc Approve Status</th>
       <th>Approve Status</th>
       <th>Approve Date</th>
    </tr>
 </thead>
 <tbody>
    <?php if($audit_notok_list !='' ){ foreach ($audit_notok_list as $key=>$value) { 
       ?>
    <tr>
      <?php if($user_role == 5) { ?>
       <td>
         <button class="btn btn-default" data-toggle="modal" data-target="#taskupdateview<?=$value->audit_id;?>">Edit</button>
         <style type="text/css">.modal-dialog {max-width: 70%;}</style>
         <div class="modal fade" id="taskupdateview<?=$value->audit_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">
                    Edit Task Data
                  </h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                      &times;
                    </span>
                  </button>
                </div>
                <form method="post" action="<?=site_url();?>admin/ncreport/taskupdate" enctype="multipart/form-data">
                  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                	<input type="hidden" name="audit_id" value="<?=$value->audit_id;?>">
                	<input type="hidden" name="task_responsibility_id_old" value="<?=$value->task_responsibility_id;?>">
	                <div class="modal-body">
	                    <div class="row">
	                      <div class="col-md-6">
	                        <label class="form-label">Responsibility</label>
	                        <select class="form-control" name="task_responsibility_id">
	                          <?php
	                          	foreach ($user_list as $key => $value_u) {
	                          ?>
	                          	<option value="<?=$value_u->user_id;?>" <?=$value_u->user_id == $value->task_responsibility_id ? "selected" : "";?>><?=$value_u->firstname." ".$value_u->lastname;?></option>
	                          <?php
	                          	}
	                          ?>
	                        </select>
	                      </div>
	                      <div class="col-md-6">
	                        <label class="form-label">Task Target Date</label>
	                        <input type="date" name="task_target_date" value="<?=$value->task_target_date;?>" class="form-control">
	                      </div>
	                      <div class="col-md-6 mt-3">
	                        <label class="form-label">Task Status</label>
	                        <select class="form-control" name="task_status">
	                          <!-- <option value="0" <?=$value->task_status == 0 ? "selected" : "";?>>Pending</option> -->
	                          <option value="1" <?=$value->task_status == 1 ? "selected" : "";?>>Submitted</option>
	                          <option value="2" <?=$value->task_status == 2 ? "selected" : "";?>>Completed</option>
	                        </select>
	                      </div>
	                      <div class="col-md-6  mt-3">
	                        <label class="form-label">Task Completion Date</label>
	                        <input type="date" name="task_completion_date" value="<?=$value->task_completion_date;?>" class="form-control">
	                      </div>
                        <div class="col-md-6  mt-3">
                          <label class="form-label">Task Completion Remark</label>
                          <input type="text" name="task_remark" class="form-control" required="" value="<?=$value->task_remark;?>">
                        </div>
                        <div class="col-md-6  mt-3">
                          <label class="form-label">Answer Remark</label>
                          <input type="text" name="answer_remark" class="form-control" required="" value="<?=$value->answer_remark;?>">
                        </div>
                        <div class="col-md-6  mt-3">
                          <label class="form-label">Suggested Counter Measure</label>
                          <input type="text" name="task_counter_measure" class="form-control" required="" value="<?=$value->task_counter_measure;?>">
                        </div>
                        <div class="col-md-6">
                        </div>
                        <div class="col-md-6  mt-3">
                          <label class="form-label">Answer Image</label>
                          <input type="file" accept="image/*" name="answer_image" value="" class="form-control">
                          <?php if($value->answer_image !=''){ ?>
                            <img src="<?=site_url();?>uploads/answer_image/<?=$value->answer_image;?>" width="70" height="70">
                          <?php } ?>
                        </div>
	                      <div class="col-md-6  mt-3">
	                        <label class="form-label">Task Completion Image</label>
	                        <input type="file" accept="image/*" name="task_completion_image" value="" class="form-control">
	                        <?php if($value->task_completion_image !=''){ ?>
        					          <img src="<?=site_url();?>uploads/task_image/<?=$value->task_completion_image;?>" class="mt-2" width="70" height="70">
        					        <?php } ?>
	                      </div>
	                    </div>
	                </div>
	                <div class="modal-footer">
	                	<button type="Submit" class="btn btn-success">Submit</button>
	                  	<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
	                </div>
                </form>
              </div>
            </div>
          </div>
       </td>
      <?php } ?>
       <td>
          <?=date("d M, Y",strtotime($value->audit_created_at));?>
       </td>
       <td>
          <?=$value->checksheet_name;?>
       </td>
       <td>
          <?=$value->firstname." ".$value->lastname;?>
       </td>
       <!-- <td>
          <?=$value->location_name;?>
       </td> -->
       <td>
          <?=$value->question_name;?>
       </td>
       <td>
          <?=$value->answer;?>
       </td>
       <td>
          <?=$value->answer_remark;?>
       </td>
       <td><?=$value->task_counter_measure;?></td>
       <td>
          <?php if($value->answer_image !=''){ ?>
          <a href="<?=site_url();?>uploads/answer_image/<?=$value->answer_image;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url();?>uploads/answer_image/<?=$value->answer_image;?>" width="100" height="100"></a>
         <?php } ?>
       </td>
       <td>
          <?=$value->task_responsibility;?>
       </td>
       <td>
          <?=$value->task_target_date !='0000-00-00' ? date("d M, Y",strtotime($value->task_target_date)) : "";?>
       </td>
       <td>
          <?php 
            if($value->task_status == 0){
              $value->task_status = "Pending";
            }else if($value->task_status == 1){
              $value->task_status = "Submitted";
            }else{
              $value->task_status = "Completed";
            }
          ?>
          <?=$value->task_status;?>
       </td>
       <td><?=$value->task_remark;?></td>
       <td><?=$value->task_completion_date !='0000-00-00' ? date("d M, Y",strtotime($value->task_completion_date)) : '';?></td>
       <td>
         <?php if($value->task_completion_image !=''){ ?>
          <a href="<?=site_url();?>uploads/task_image/<?=$value->task_completion_image;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url();?>uploads/task_image/<?=$value->task_completion_image;?>" width="100" height="100"></a>
         <?php } ?>
       </td>
       <td>
         <?php 
         if($value->nc_approve_status == 0){
            echo "Pending";
         }else if($value->nc_approve_status == 1){
          echo "Approved";
         }else{
          echo "Rejected";
         }
         ?>
       </td>
       <?php 
       if($value->approve_status == 0){
               $value->approve_status = "Pending";
           }else if($value->approve_status == 1){
               $value->approve_status = "Approved";
           }else{
               $value->approve_status = "Rejected";
           }
           ?>
       <td><strong class="<?=$value->approve_status;?>"><?=$value->approve_status;?>
       <td>
          <?=$value->approve_date !='0000-00-00' ? date("d M, Y",strtotime($value->approve_date)) : '';?> 
       </td>
    </tr>
    <?php } } ?>
 </tbody>
</table>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });

    $(document).on('click', '.resetFilter', function(){
      $('#sample_1').DataTable().destroy();

      $("#sample_1").DataTable({
          dom: 'Bfrtip',
          order: [],
          buttons: [
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
          ],
          aoColumnDefs: [
              {
                  bSortable: false,
                  aTargets: [ 0 ]
              }
          ]
        });
    });
</script>
<?php
  $passarg = array("load_type"=>"script","resource_field"=>4,"checksheet_field"=>2);
  $this->load->view("layout/table_dropdown_filter",$passarg);
?>