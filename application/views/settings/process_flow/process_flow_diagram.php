<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
?>
<style type="text/css">
   .process-list-view {
       position: relative;
       background: white;
       padding: 19px;
       clear: both;
       width: 100%;
   }
   #createFlowDiagram{ float: right; margin-top: -48px; }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
          <div class="m-portlet m-portlet--tab">
            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <span class="m-portlet__head-icon m--hide">
                            <i class="la la-gear"></i>
                        </span>
                        <h3 class="m-portlet__head-text">
                            Flow Diagram
                        </h3>
                    </div>
                    <a href="<?= site_url();?>admin/processflow/create/flow/<?=$module_id?>"><div class="btn btn-primary" id="createFlowDiagram">Create New Workflow</div></a>
                </div>
            </div>

              <?php
              //var_dump($flowdata->diagram);
              if($flowdata){
                ?>
                    <img src="<?= site_url().FLOWDIAGRAM_IMAGE_PATH.$flowdata->diagram ?>" />
                <?php  
              }
              ?>
          </div>
          
          
        </div>
    </div>
</div>
<div style="clear: both;"></div>

<?php $this->load->view("layout/footer");?>