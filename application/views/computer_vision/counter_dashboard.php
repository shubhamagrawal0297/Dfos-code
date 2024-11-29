<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">

<div class="m-content">
   <div class="card-box" align="center">
      
	  <div class="row">
         <div class="col-sm-12 col-md-12 col-lg-3   ">
            <div class="card-box" style="background-color:#007bff;padding:35px;  border-radius:10px;">
               <div class="bg-icon float-left"> <i class="flaticon-folder-2" style="color:#fff; font-size:2rem;"></i> 
               </div>
               <div class="text-right">
                  <a href="#" onclick="openColorBox(2);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Sites</span>
                  </a>
                  <br>
                  <span style="color:#FFF; font-size:24px;"><?php echo $total_site_count; ?></span> 
               </div>
            </div>
         </div>
         <div class="col-sm-12 col-md-12 col-lg-3 ">
	
	
            <div class="card-box" style="background-color:#6610f2;padding:35px; border-radius:10px;">

               <div class="bg-icon float-left"> <i class="flaticon-clipboard" style="color:#fff; font-size:2rem;"></i>

               </div>

               <div class="text-right">

                  <!--onclick="openColorBox(1);"-->

                  <a href="#" onclick="openColorBoxgraph(1)" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Plants</span>

                  </a>

                  <br>

	
	
                  <span style="color:#FFF; font-size:24px;"><?php echo $total_plant_count; ?></span>

               </div>

            </div>

         </div>

         <div class="col-sm-12 col-md-12 col-lg-3 ">

            <div class="card-box" style="padding:35px;border-radius:10px; background-color:#6f42c1;">

               <div class="bg-icon float-left"> <i class="flaticon-graph" style="color:#fff; font-size:2rem;"></i>

               </div>

               <div class="text-right">	<a href="#" onclick="openColorBox(5);" style="text-decoration:none; font-size:16px; color:#fff;"><span>Total Departments</span>

                  </a>

                  <br>

                  <span style="color:#FFF; font-size:24px;"><?php echo $total_department_count; ?></span>

               </div>

            </div>

         </div>

         <div class="col-sm-12 col-md-12 col-lg-3  ">

            <div class="card-box " style="padding:35px;border-radius:10px;background-color:#e83e8c;">

               <div class="bg-icon float-left"> <i class="flaticon-diagram" style="color:#fff; font-size:2rem;"></i>

               </div>

               <div class="text-right">

                  <a href="#" onclick="openColorBox(6);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Resource</span>

                  </a>

                  <br>

                  <span style="color:#FFF; font-size:24px;"><?php echo $total_resource_count; ?></span>

               </div>

            </div>

         </div>

      </div>

      <br />

      <div class="row" align="center">

         <div class="col-sm-12 col-md-12 col-lg-3 ">

            <div class="card-box" style="background-color:#dc3545;padding:35px;border-radius:10px;">

               <div class="bg-icon float-left"> <i class="flaticon-list-1" style="color:#fff; font-size:2rem;"></i>

               </div>

               <div class="text-right">

                  <a href="#" onclick="openColorBox(3);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total PLC</span>

                  <br>

                  <span style="color:#FFF; font-size:24px;"><?php echo $total_device_count; ?></span>

                  </a>

               </div>

            </div>

         </div>

         <div class="col-sm-12 col-md-12 col-lg-3   ">

            <div class="card-box" style="background-color:#fd7e14;padding:35px;  border-radius:10px;">

               <div class="bg-icon float-left"> <i class="flaticon-folder-2" style="color:#fff; font-size:2rem;"></i> 

               </div>

               <div class="text-right">

                  <a href="#" onclick="openColorBox(2);" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Resource Allocation</span>

                  </a>

                  <br>

                  <span style="color:#FFF; font-size:24px;"><?php echo $total_resource_allocation_count; ?></span> 

               </div>

            </div>

         </div>

         <div class="col-sm-12 col-md-12 col-lg-3 ">

            <div class="card-box" style="background-color:#ffc107;padding:35px; border-radius:10px;">

               <div class="bg-icon float-left"> <i class="flaticon-clipboard" style="color:#fff; font-size:2rem;"></i>

               </div>

               <div class="text-right">

                  <!--onclick="openColorBox(1);"-->

                  <a href="#" onclick="openColorBoxgraph(1)" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Parameter Groups</span>

                  </a>

                  <br>

                  <span style="color:#FFF; font-size:24px;"><?php echo $total_tag_group_count; ?></span>

               </div>

            </div>

         </div>

         <div class="col-sm-12 col-md-12 col-lg-3 ">

            <div class="card-box" style="padding:35px;border-radius:10px; background-color:#28a745;">

               <div class="bg-icon float-left"> <i class="flaticon-graph" style="color:#fff; font-size:2rem;"></i>

               </div>

               <div class="text-right">	<a href="#" onclick="openColorBox(5);" style="text-decoration:none; font-size:16px; color:#fff;"><span>Total Parameter<font size="-2"></font></span>

                  </a>

                  <br>

                  <span style="color:#FFF; font-size:24px;"><?php echo $total_tag_count; ?></span>

               </div>

            </div>

         </div>

      </div>

   </div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<!-- datatable export -->
  <script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<!--  end  -->
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
