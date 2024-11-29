<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <?php if($user_role !=2) { ?>
                    <div class="col-xl-4 order-1 order-xl-2 m--align-right">
                        <a href="<?=site_url();?>admin/mom/add" class="btn btn-accent m-btn m-btn--custom m-btn--icon m-btn--air m-btn--pill">
                            <span>
                                <i class="la la-plus"></i>
                                <span>
                                    ADD MOM
                                </span>
                            </span>
                        </a>
                        <div class="m-separator m-separator--dashed d-xl-none"></div>
                    </div>
                    <?php } ?> -->
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <div id="questionListFilter">
                <table id="grid" width="100%">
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
                                foreach ($mom_list as $key => $value) {
                        ?>
                        <tr>
                            <td><a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>" style="color: #1B7EBC;"><?=$value->mom_subject;?></a></td>
                            <!-- <td>
                                <a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>"><?=$value->mom_no;?></a>
                            </td> -->
                            <td><a href="<?=site_url();?>admin/mom/view/<?=$value->mom_id;?>" style="color: #1B7EBC;"><?=$module_prefix.'/'.$value->mom_no;?></a></td>
                            <td><?=$value->mom_date;?></td>
                            <?php if($user_role !=2 && $user_id == $value->user_id) { ?>
                            <td>
                                <?php
                              $completed_task = [];
                              $com = '0';  
                              $mom_id = $value->mom_id;
                              $tasklist = $this->Sitefunction->getIdWiseDataAllData("mom_tasks","mom_id",$mom_id);
                              if($tasklist){
                             $total = count($tasklist);
                              foreach($tasklist as $key => $data) {
                                  
                                  $task = $data->mom_task_status;

                                  if($task == '1')
                                   {
                                 $completed_task[] = $task;
                                  $com = count($completed_task);
                                   }
                                 
                              }
                              $com_percent = round(($com * 100) / $total) . '%'; 
                              if($com_percent == '100%')
                              { ?>
                                 <div class="w3-padding-32 w3-green w3-circle w3-center" style="width: 100px;">
                                 <?php echo $com_percent; ?>
                                 </div>
                             <?php }
                              else if ($com_percent == '0%') {
                                 ?>
                                 <div class="w3-padding-32 w3-red w3-circle w3-center" style="width: 100px; margin-top: 0px;">
                                 <?php echo $com_percent; ?>
                                 </div>
                             <?php 
                              }
                              else
                              {
                                ?>
                                 <div class="w3-padding-32 w3-gray w3-circle w3-center" style="width: 100px;">
                                 <?php echo $com_percent; ?>
                                 </div>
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
                            $comtask = $this->Sitefunction->getIdWiseDataAllData("mom_tasks","mom_id",$mom_id);

                            if($comtask)
                            {
                              echo $total1 = count($comtask); 
                            }
                            else
                            {                               
                                echo '0';
                                  
                            }?></td>
                            <td><?php echo $com;  ?></td>
                            <td>
                                <a href="<?=site_url();?>admin/mom/task/byme/view/<?=$value->mom_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                <a href="<?=site_url();?>admin/mom/delete/<?=$value->mom_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                            </td>
                            <?php } 
                            else { ?>
                                <td>No Task Assign </td>
                                <td></td>

                               <?php }?>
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
	
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/kendoui/KendoDatatableJsCss");?>
<?php $this->load->view("layout/kendoui/KendoDatatableIntialize");?>