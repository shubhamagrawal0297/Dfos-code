<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
?>
<style type="text/css">
   .process-list-view {
       position: relative;
       background: white;
       padding: 19px;
       clear: both;
       margin: 15px;
       width: 100%;
   }
</style>
<style type="text/css">
   .section-div{
      background: white;
      padding: 10px;
      border-radius: 14px;
      margin-bottom: 15px;
      box-shadow: 0px 1px 15px 1px rgba(69, 65, 78, 0.08);
   }
   .section-div > strong{
      text-align: center;font-size: 15px;
   }
   .p-icon-div{
      padding: 10px 31px;text-align: center;
      height: 70px;
   }
   .p-text-div{
       text-align: center;
       font-size: 18px;
       font-weight: normal;
       height: 70px;
   }
   .p-text-div > p{
      font-weight: bold;
   }
   .file-icons{
      text-align: center;
      min-height: 50px;
      font-size: 30px;
   }
   .m-footer{
      display: none;
   }
</style>
<div class="m-content">
   <div class="row">
      <div class="col-md-12 process-list-view">
         
         <div class="row mb-3">
            <div class="mb-3 col-md-12" style="text-align: right;">
               <a href="<?=site_url();?>admin/processflow/add" class="btn btn-primary add-flow-btn" style="color: white;">Upload New Process Flow</a>
            </div>
         </div>

         <div class="row" id="FilterDiv">
            <?php
               $data = array("list"=>$list);
               $this->load->view("settings/process_flow/process_flow_list_filter",$data);
            ?>
         </div>
      </div>
   </div>
</div>
<?php $this->load->view("layout/footer");?>
<script type="text/javascript">
   $('#module_group_id').select2({
      placeholder:"Select Group"
   });
</script>
<script type="text/javascript">
   $("#module_group_id").on("change",function(e){
     e.preventDefault();
     var module_group_id = $(this).val();
     getModuleFromGroupFilter(module_group_id);
   });
    
   function getModuleFromGroupFilter(module_group_id)
   {
        $.ajax({
            url : site_url+"admin/settings/processFlow/ProcessFlowController/processFlowListFilter",
            type : 'GET',
            data : {module_group_id:module_group_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
               $("#FilterDiv").html(data);
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });

        return false;
    }
</script>