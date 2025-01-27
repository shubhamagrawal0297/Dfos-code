<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
?>
<?php $this->load->view("layout/header");?>
<style>
    
    .rightside {
  
  flex-direction: row-reverse;
}
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        
                            <div class="row">
                            <div class="col-md-6">
                                <h3 class="m-portlet__head-text">
                               Process Flow  </h3>
                            </div>
                            <div class="col-md-6 rightside">
                               <?php if($process_flow_lists !='')
                                {
                               foreach ($process_flow_lists as $key => $process_flow)
                                 {     
                                   $machine_id = $process_flow->machine_id;

                               }
                           }
                                    ?>  
                            <button class="btn btn-success"><a href="<?=site_url();?>admin/iot/Processflow/edit?machine_id=<?=$machine_id;?>"><span style="color: white;">Edit</span></a></button>
                                    
                                    </div>
                        </div>
                        
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>

                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__body">
                       <div class="row rightside">
                <?php

                if($process_flow_lists !=''){

                    foreach ($process_flow_lists as $key => $process_flow) {

                        $val = $process_flow->line;

                        $qty= $process_flow->quantity;

                    if($val == 'Assembly')

                    {

                        for ($i = 1; $i <= $qty; $i++) {

                         ?>
                            <div class="card" style="width: 9rem;">
                              <img class="card-img-top" src="<?=site_url();?>uploads/machine_images/assembly.png" alt="Card image cap">
                              <div class="card-body">
                                <p class="card-text"><?=$process_flow->line;?></p>
                              </div>
                            </div>

                             <?php
                                }
                    }
                    elseif ($val == 'Machine') {

                        for ($i = 1; $i <= $qty; $i++) {

                         ?>
                            <div class="card" style="width: 9rem;">
                              <img class="card-img-top" src="<?=site_url();?>uploads/machine_images/machine.png" alt="Card image cap">
                              <div class="card-body">
                                <p class="card-text"><?=$process_flow->line;?></p>
                              </div>
                            </div>

                             <?php
                                }
                    }
                    else
                    {

                        for ($i = 1; $i <= $qty; $i++) {

                         ?>
                            <div class="card" style="width: 9rem;">
                              <img class="card-img-top" src="<?=site_url();?>uploads/machine_images/inspection.png" alt="Card image cap">
                              <div class="card-body">
                                <p class="card-text"><?=$process_flow->line;?></p>
                              </div>
                            </div>

                             <?php
                         }
                     }
                  }
                }
                                ?>
                          </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>    
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>