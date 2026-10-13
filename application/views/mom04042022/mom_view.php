<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$dylabels = $this->Sitefunction->getDynamicLables();
$this->load->view("layout/header");
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

<style type="text/css">

    .add_plus_div{
        text-align: right;
        margin-right: 28px;
        margin-top: -17px;
    }
    .add_plus_icon{
        font-size: 23px;cursor: pointer;
    }
    .removeIcon{
        font-size: 23px;
        margin-left: 11px;
        cursor: pointer;
    }

    .lastFieldTable{
        width: 85%;
        float: left;
    }

    .completed_task {
  height: 15px;
  width: 15px;
  background-color: #07f2b2;
  border-radius: 50%;
  display: inline-block;
   }
   .remaining_task {
  height: 15px;
  width: 15px;
  background-color: #a4f5df;
  border-radius: 50%;
  display: inline-block;
   }
    p{
        margin-top: 12px;
        margin-bottom: 18px;
        font-size: 16px;
    }
    .review_on_div p{
        font-size: 15px;
    }
    .review_on_div strong{
        width: 20%;
        display: inline-block;
    }
    .review_on_div span{
        margin-left: 10px;
        font-weight: bold;
    }
    th,td{
        font-size: 16px;
    }
    .Pending{
        background: yellow;
    }
    .WIP{
        background:orange;
    }
    .Complete{
        background:green;
    }
    hr{
        margin-top: 1rem;
        margin-bottom: 1rem;
        width: 100%;
        border-top: 2px solid lightgrey;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body row">
         <?php $this->load->view("layout/flash_messages"); ?>
            <div class="col-md-6">
                <p style="text-align: center;text-decoration: underline;font-weight: bold; text-align: left;">Meeting No : <?=$mom_data->mom_no;?></p>
            </div>
            <div class="col-md-6">
                 <?php $completed_task = [];

                              $com = '0';  
                              $mom_id = $mom_data->mom_id;
                              $tasklist = $this->Sitefunction->getIdWiseDataAllData("mom_tasks","mom_id",$mom_id);
                              if($tasklist){
                             $total = count($tasklist);
                             //$total_task_created[] = $total;
                              foreach($tasklist as $key => $data) {
                                  
                                  $task = $data->mom_task_status;
                                 $total_task_created[] = $task;
                                  if($task == '1')
                                   {
                                 $completed_task[] = $task;
                                  $com = count($completed_task);
                                  $total_task_completed[]= $com;
                                   }
                                 
                              }
                              $com_percent = round(($com * 100) / $total); 
                             $remaining = 100 - $com_percent; } 
                    
                 if($tasklist){  ?>
                <div class="progress" style="height: 50%; background-color: #a4f5df;">
                    
                  <div class="progress-bar" style="width:<?=$com_percent;?>%; height: 100%; background: #07f2b2;"><span style="font-size: 20px;"><?=$com_percent;?> %</span></div><span style="margin-top: 4%; text-align: center;font-size: 20px;  margin-left: <?=$remaining/2;?>%;"><?php if($remaining != '0'){ echo $remaining . '%'; } ?></span>
                </div>
                <div class="col-md-12 row">
                <div class="col-md-6" style="text-align:center">
                  <p><span class="completed_task"></span> Completed Task </p>
                  
                 </div>
                 <div class="col-md-6" style="text-align:center">
                  <p><span class="remaining_task"></span> Remaining Task </p>
                  
                 </div> 
                </div>
                <?php } ?>
            </div>
            <hr>
             <div class="col-md-12 row">
                <div class="col-md-6">
                     <?php if($mom_data->department_id != '0')
                      {  $department_id = $mom_data->department_id;
                         $department = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id);
                          
                        ?>
                    <p><strong><?=$dylabels->area_label;?></strong> : <?=$department !='' ? $department->department_name : "";?></p>
                <?php } ?>
                </div>
                <div class="col-md-6">
                    <?php if($mom_data->location_id != '0')
                      {  $location_id = $mom_data->location_id;
                         $location = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
                          
                     ?>
                    <p><strong><?=$dylabels->resource_label;?></strong> :  <?=$location !='' ? $location->location_name : "";?></p>
                <?php } ?>
                </div>
            </div>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting Subject</strong> : <?=$mom_data->mom_subject;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting Date</strong> : <?=$mom_data->mom_date;?></p>
                </div>
            </div>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <p><strong>Meeting StartTime</strong> : <?=$mom_data->mom_start_time;?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Meeting EndTime</strong> : <?=$mom_data->mom_end_time;?></p>
                </div>
            </div>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Employee Name</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $employee_list = $mom_data->employee_list;

                                foreach ($employee_list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->person_name;?></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Vendor/3p Name</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $vendor_3p_list = $mom_data->vendor_3p_list;

                                foreach ($vendor_3p_list as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->person_name;?></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr>
            <div class="col-md-12 row">
            <div class="col-md-6">
                <p><strong>Meeting Description</strong>
                <p><?=$mom_data->mom_description;?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Meeting Location</strong>
                <p><?=$mom_data->mom_location;?></p>
            </div>
            </div>
            
            <?php if($task_list !='' && count($task_list) > 0 || $task_list_vendors !='' && count($task_list_vendors) > 0) { ?>
            <hr>
            <div class="col-md-12 row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><strong>Task Name</strong></th>
                                <th><strong>Assigned to</strong></th>
                                <th><strong>Target Date</strong></th>
                                <th><strong>Status</strong></th>
                                <th><strong>Remark</strong></th>
                                <th><strong>Attachment</strong></th>
                                <th><strong>Completed Date</strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach ($task_list as $key => $value) {
                               $user_id = $value->task_responsibility_id;
                            ?>
                            <tr>
                                <td><?php 
                                if($login_id == $user_id) { ?>
                                    <a href="<?=site_url();?>admin/mom/task/tome/insertview/<?=$value->mom_task_id;?>" ><?=$value->mom_task_question;?></a>
                                    <?php }
                                else{
                                  echo $value->mom_task_question;
                                } ?></td>
                                <td><?=$value->firstname." ".$value->lastname;?></td>
                                <td><?=$value->mom_task_targetdate;?></td>
                                <td><?=$value->mom_task_status == 1 ? "Completed" : "Pending";?></td>
                                <td><?=$value->mom_task_remark;?></td>
                                <td><?php if($value->mom_task_image)
                                {  ?>
                                    <a href="<?=site_url();?>uploads/task_image/<?=$value->mom_task_image;?>" target="_blank"><i class="fa fa-download" aria-hidden="true"></i></a>
                                    <?php } ?></td>
                                <td><?=$value->mom_task_completeddate !='0000-00-00' ? $value->mom_task_completeddate : "";?></td>
                            </tr>
                            <?php
                                }
                            if($task_list_vendors)
                                {
                                foreach ($task_list_vendors as $key => $value_v) {
                            ?>
                            <tr>
                                <td><?=$value_v->mom_task_question;?></td>
                                <td><?=$value_v->vendor_email;?></td>
                                <td><?=$value_v->mom_task_targetdate;?></td>
                                <td><?=$value_v->mom_task_status == 1 ? "Completed" : "Pending";?></td>
                                <td><?=$value_v->mom_task_remark;?></td>
                                <td><?php if($value_v->mom_task_image)
                                {  ?>
                                    <a href="<?=site_url();?>uploads/task_image/<?=$value_v->mom_task_image;?>" target="_blank"><i class="fa fa-download" aria-hidden="true"></i></a>
                                    <?php } ?></td>
                                <td><?=$value_v->mom_task_completeddate !='0000-00-00' ? $value_v->mom_task_completeddate : "";?></td>
                            </tr>
                            <?php
                                }
                                }
                            ?>                        </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>

            <?php if($mom_data->meeting_type == 'Scheduled') { ?>

             <!-- Add task for sheduled metting type -->
            <div class="col-md-12 row" style="margin-top: 20px;">

                    
                    <div class="col-md-12" id="ImmediateMeeting">
                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/momtask/insert" id="momInsert" enctype="multipart/form-data" novalidate>


                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                            <input type="hidden" name="mom_id" value="<?=$mom_data->mom_id;?>">
                        <table class="table table-bordered" id="TaskTableMOM">
                            <thead>
                                <tr>
                                    <th style="width: 28%;">Task / Point *</th>
                                    <th style="width: 20%;">Person *</th>
                                    <th >Target Date *</th>
                                    <th style="width: 27%;">File</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="mom_task_question[]" class="form-control" required>
                                    </td>
                                    <td>
                                        <select class="form-control m-select2" name="mom_task_person_name[]"  id="vendorlist" >
                                            <option value="">--Select Employee--</option>
                                            <?php
                                                foreach ($user_list as $key => $value) {
                                            ?>
                                                <option value="<?=$value->user_id;?>####<?=$value->firstname.' '.$value->lastname;?>"><?=$value->firstname.' '.$value->lastname;?></option>
                                            <?php
                                                }
                                            ?>
                                            <?php
                                                foreach ($vendor_list as $key => $value) {
                                            ?>
                                                <option value="<?=$value->user_id;?>####<?=$value->firstname.' '.$value->lastname;?>"><?=$value->firstname.' '.$value->lastname;?></option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="mom_task_targetdate[]" class="form-control m_datepicker_targetDate" required>
                                    </td>
                                    <td>
                                        <input type="file" name="mom_task_file[]"  class="form-control lastFieldTable">
                                        <div class="item-actions">
                                            <i class="fa fa-times-circle removeIcon removeEmpTask"></i>
                                        </div>
                                    </td>                     
                                </tr>
                            </tbody>
                        </table>
                        <div class="" style="text-align: right;margin-right: 15px;">
                            <strong class="AddTaskTableRow" style="font-size: 15px;
                            text-decoration: underline;cursor: pointer;">Add Task Row</strong>
                        </div>
                    </div>
                 <div class="col-md-12">
                     <center><button type="Submit" class="btn btn-success"> Save </button></center>
                 </div>
                
            </div>
            </form>
            <!-- Task --> 
            <?php } ?>
        </div>
        <center><div class="col-md-5 row">

            <?php if($mom_data->user_id == $login_id) { ?>
            <div style="text-align: left;color:white;margin-bottom: 10px;" class="col-md-4">
                <a data-toggle="modal" data-target="#momEmailModel" class="btn btn-primary">Send Report</a>
            </div>
            <?php } ?>
            <div style="text-align: left;color:white;margin-bottom: 10px;" class="col-md-4">
                <a data-toggle="modal" data-target="#momurlModel" class="btn btn-primary">Send Public URL</a>
            </div>

            <div style="text-align: right;margin-bottom: 10px;" class="col-md-4">
                <a href="<?=site_url();?>admin/mom/pdf/<?=$mom_data->mom_id;?>/<?=$mom_data->mom_no;?>" class="btn btn-primary">Download MOM</a>
            </div>
        </div></center>
    </div>

</div>

<div class="modal fade" id="momEmailModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Send Pdf Email
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <style type="text/css">
                .select2-dropdown{
                    z-index: 1051;
                }
            </style>
            <form action="<?=site_url();?>admin/mom/email/report/<?=$mom_data->mom_id;?>" method="post">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="modal-body">
                    <div class="form-group m-form__group row">
                        <!-- <table class="table table-bordered" id="EmailListTable" style="width: 100%;">
                            <thead>
                                <th>Email</th>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input class="form-control m-input emailids" type="text" value=""  name="email_ids[]" required=""></td>
                                </tr>
                            </tbody>
                        </table>
                        <strong class="EmailAdd" style="font-size: 15px;text-decoration: underline;cursor: pointer;">Add Email</strong> -->
                        
                        <select class="form-control m-select2" id="userlistemail" name="email_ids[]" multiple required style="width: 100%;">
                            <?php
                                foreach ($user_list as $key => $value) {
                            ?>
                                <option value="<?=$value->email;?>"><?=$value->firstname." ".$value->lastname;?></option>
                            <?php
                                }
                            ?>
                        </select>
                        
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Send
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="momurlModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Send Public URL
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <form action="<?=site_url();?>admin/mom/public/url/<?=$mom_data->mom_id;?>" method="post">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="modal-body">
                    <div class="form-group m-form__group row">
                        <table class="table table-bordered" id="EmailListTable" style="width: 100%;">
                            <thead>
                                <th>URL</th>
                            </thead>
                            <tbody id="tabbody">
                                <tr>
                                    <td><input class="form-control m-input emailids" type="text" value="<?php echo current_url(); ?>"  name="url" required=""></td>                                </tr>
                                <tr>
                                <th>3P Email</th>
                                </tr>
                              <tr>
                                <td><input class="form-control m-input emailids" type="email" value=""  name="email_ids[]" required=""></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>

                                              

                                              <td  style="text-align: center"><a href="#" class="addRow"><i class="glyphicon glyphicon-plus"></i><h1>+</h1></a></td>



                                            </tr>
                            </tfoot>
                        </table>
                        
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Send
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#userlistemail').select2({
        placeholder:"Select User"
    }); 
    $(".EmailAdd").click(function(){
        var $tableBody = $("#EmailListTable").find("tbody"),
        $trLast = $tableBody.find("tr:last"),
        $trNew = $trLast.clone();
        $trNew.find(':text').val('');
        $trLast.after($trNew);
    });
</script>
<script type="text/javascript">
     
    $('[name="mom_task_person_name[]"]').select2({
        placeholder:"Select Employee"
    });
 
    $('#Addtask').on('click',function(){

       alert('hi');

    });

    $(".AddTaskTableRow").click(function(){

        var $tableBody = $("#TaskTableMOM").find("tbody"),
        $trLast = $tableBody.find("tr:last").find("select");
        $tableBody.append('<tr><td><input type="text" name="mom_task_question[]" value="" class="form-control"></td><td><select class="form-control m-select2" name="mom_task_person_name[]">'+$trLast.html()+'</select></td><td><input type="text" name="mom_task_targetdate[]" value="" class="form-control m_datepicker_targetDate"></td><td><input type="file" name="mom_task_file[]" value="" class="form-control  lastFieldTable"><div class="item-actions"><i class="fa fa-times-circle removeIcon removeEmpTask"></i></div></td></tr>');
        $('[name^="mom_task_person_name"]').select2();
    });

    $('#TaskTableMOM').on('click', '.removeEmpTask', function(e){
        if ( $('#TaskTableMOM tbody tr').length === 1 ) return;
        $(this).parents("tr").fadeOut('slow', function () {
            $(this).remove();
        });
        //var id_type = $(this).data("rel");
        //removeDataFromDatabase(id_type);
    });
    
</script>

<script type="text/javascript">

    $('.addRow').on('click',function(){

         

        addRow();

    });

  

  function addRow()

 {

    var tr = '<tr>'+    

                 '<td width="70%" style="padding: 10px;">'+

                 '<input class="form-control m-input emailids" type="email" value=""  name="email_ids[]" required="">'+

                 '</td>'+

                 '</tr>';

        $('#tabbody').append(tr);

 };

</script>