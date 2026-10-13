<?php 
 $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
 $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
 $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
 $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
 $company_id = $this->session->userdata('company_data')['company_id'];
 $this->load->view("layout/header");
 ?>
<link rel="stylesheet" href="<?=site_url();?>assets/css/multiselect.css">
<div class="m-content">
   <!--<div class="row">
      <div class="col-md-6">
          <div class="m-portlet m-portlet--tab">
              <div class="m-portlet__head">
                  <div class="m-portlet__head-caption">
                      <div class="m-portlet__head-title">
                          <span class="m-portlet__head-icon m--hide">
                              <i class="la la-gear"></i>
                          </span>
                          <h3 class="m-portlet__head-text">
                              Completion Percent
                          </h3>
                      </div>
                  </div>
              </div>
              <canvas id="myChart" width="400" height="150"></canvas>
              
          </div>
      </div>
      <div class="col-md-6">
          <div class="m-portlet m-portlet--tab">
              <div class="m-portlet__head">
                  <div class="m-portlet__head-caption">
                      <div class="m-portlet__head-title">
                          <span class="m-portlet__head-icon m--hide">
                              <i class="la la-gear"></i>
                          </span>
                          <h3 class="m-portlet__head-text">
                              
                          </h3>
                      </div>
                  </div>
              </div>
              <?php $this->load->view("layout/flash_messages"); ?>
              
              
          </div>
      </div>
      </div>-->
   <div class="m-portlet m-portlet--mobile">
      <div class="m-portlet__body">
         <form class="m-form m-form--fit m-form--label-align-right" method="post" id="emailSendForm" enctype="multipart/form-data" novalidate>

          <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
          
            <div class="row col-md-12" style="margin-bottom: 25px;">
               <div class="col-md-9">
                  <div class="form-group m-form__group" id="selectUserDiv">
                     <label for="example-text-input" class="form-label">
                     User<span id="alert">*</span>
                     </label>
                     <select class="form-control m-select2" id="userlist" name="email[]" multiple required>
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
               <div class="col-md-3" style="margin-top: 20px;">
                  <div class="form-group m-form__group row">
                     <button type="Submit" class="btn btn-success">
                     Submit
                     </button>
                  </div>
               </div>
            </div>
         </form>
         <!--begin: Datatable -->
         <div id="questionListFilter">
            <div class="form-group">
               <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
               <thead>
                  <tr>
                     <th>Subject</th>
                     <!-- <th title="Field #2">
                        MOM No
                        </th> -->
                     <th>MOM Prefix</th>
                     <th>Meeting Date</th>
                     <?php if($user_role !=2) { ?>
                     <th>Percent Completion</th>
                     <th>Task Created</th>
                     <th>Task Completed</th>
                     <th>Action</th>
                     <?php } ?>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     if(isset($mom_list) && $mom_list !=''){
                       $total_task_created = [];
                       $total_task_completed = [];
                         foreach ($mom_list as $key => $value) {
                     ?>
                  <tr>
                     <td><a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>" style="color: #1B7EBC;"><?=$value->mom_subject;?></a></td>
                     <!-- <td>
                        <a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>"><?=$value->mom_no;?></a>
                        </td> -->
                     <td><a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>" style="color: #1B7EBC;"><?=$module_prefix.'/'.$value->mom_no;?></a></td>
                     <td><?=$value->mom_date;?></td>
                     <?php 
                        if($user_role !=2){

                          if($user_id == $value->user_id) { 
                      ?>
                                          <td>
                        <?php
                           $completed_task = [];
                           $com = '0'; 
                           $total = '0';  
                           $mom_id = $value->mom_id;
                           $tasklist = $this->Sitefunction->getIdWiseDataAllData("mom_tasks","mom_id",$mom_id);
                           if($tasklist){
                           $total = count($tasklist);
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
                           $com_percent = round(($com * 100) / $total) . '%'; 
                           if($com_percent == '100%')
                           { 
                               ?>
                        <p class="text-success"> <?php echo $com_percent; ?> </p>
                        <?php }
                           else if ($com_percent == '0%') {
                             
                               ?>
                        <p class="text-danger"> <?php echo $com_percent; ?> </p>
                        <?php 
                           }
                           else
                           {
                             
                                ?>
                        <p class="text-primary"> <?php echo $com_percent; ?> </p>
                        <?php
                           }                             
                           }
                           else
                           {
                             echo 'No Task Assign';
                           }
                           
                               ?>
                        <!-- <a href="<?=site_url();?>admin/mom/task/byme/view/<?=$value->mom_id;?>">Add More Task</a> -->
                     </td>
                     <td><?php  
                        echo $total; 
                        ?></td>
                     <td><?php echo $com;  ?></td>
                     <td>
                        <a href="<?=site_url();?>admin/mom/task/byme/view/<?=$value->mom_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                        <a href="<?=site_url();?>admin/mom/delete/<?=$value->mom_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                     </td>
                     <?php }
                        else { ?>
                     <td>No Task Assign </td>
                     <td></td>
                     <td></td>
                     <td></td>
                     <?php }
                     }
                     
                     ?>
                  </tr>
                  <?php
                     }
                     }
                     ?>
               </tbody>
            </table>
         </div>
         <!--end: Datatable -->
      </div>
   </div>
</div>
<?php $task_com =  count($total_task_completed);
   $total_task =  count($total_task_created);  
   $task_com_percent = round(($task_com * 100) / $total_task); ?>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
   $('#sample_1').dataTable({
       dom: 'Bfrtip',
       order: [],
       buttons: [
           {extend: 'excel', text: 'Export to Excel'}    //'excel'
       ],
       aoColumnDefs: [
           {
               bSortable: false,
               aTargets: [ -1 ]
           }
       ]
   });
   
   $(document).on('click', '.resetFilter', function(){
     $('#sample_1').DataTable().destroy();
   
     $("#sample_1").DataTable({
         dom: 'Bfrtip',
         order: [],
         buttons: [
             {extend: 'excel', text: 'Export to Excel'}    //'excel'
         ],
         aoColumnDefs: [
             {
                 bSortable: false,
                 aTargets: [ -1 ]
             }
         ]
     });
   });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.1.4/Chart.min.js"></script>
<script src="<?=site_url();?>assets/js/multiselect.js" type="text/javascript"></script>
<script type="text/javascript">
   var ctx = document.getElementById("myChart");
   var myChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ["Completed Task %","Remaining Task %",],
        datasets: [{
            label: 'Remaining Task',
            data: [<?php echo $task_com_percent; ?> ,100 - <?php echo $task_com_percent; ?>],
            backgroundColor: [
             
                '#04cc39','#e0343c'
            ],
            borderColor: [
               
                'rgba(255, 159, 64, 1)'
            ],
            borderWidth: 0
        }]
    },
    options: {
        rotation: 1 * Math.PI,
        circumference: 1 * Math.PI
    }
   });
</script>
<script type="text/javascript">
   $('#userlist').multiselect({
     columns: 1,
         placeholder: 'Select User',
         search: true,
         searchOptions: {
             'default': 'Search User'
         },
         selectAll: true,
     }); 
   
    $("form#emailSendForm").on("submit", function (e) {
       e.preventDefault();
       
       if($('#userlist').val() != ''){
        var data_send = $("#emailSendForm").serialize();
        
         $.ajax({
               type: 'get',
               url: site_url+"admin/mom/MomController/MomReport",
               data : data_send,
               success: function ()
               {
                 $('#userlist').prop('selected', false);
                 $('#userlist').val('');
                 $('#selectUserDiv ul li').removeClass('selected');
                 $('input[type="checkbox"]').prop('checked', false);
                 $('#selectUserDiv').find('.ms-options-wrap > button > span').html('Select User');
                   alert('Email sent successfully!');
               }
            });
       }else{
         alert('Please select user!');
       }
       
    });    
</script>