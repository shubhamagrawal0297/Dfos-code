<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .addbutton 
    {
      text-align: center;
      padding-top: 4%;

    }

   .tablepos
   {
    margin-left: 4%;
    margin-top: -3%;
    width:91%;
   } 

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
                                Edit Digital Twin
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <?php
                        if($machine_list !=''){
                            foreach ($machine_list as $key => $value) {
                    ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/iot/machine/insert" enctype="multipart/form-data">

                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                        <input type="hidden" name="id" value="<?php echo $value->machine_id; ?>">
                        <input type="hidden" name="machine_img" value="<?php echo $value->machine_image; ?>">
                   
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Manufacturer
                                    </label>
                                    <input class="form-control m-input" type="text" name="Manufacturer" required="" value="<?php echo $value->manufacturer; ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Make
                                    </label>
                                    <input class="form-control m-input" type="text" name="machine_make" required="" value="<?php echo $value->machine_make; ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Image
                                    </label>
                                    <!-- <input class="form-control m-input" type="file" name="machine_image"> -->
                                    <input type="file" accept="image/*" name="machine_image" class="form-control" onchange="readImageUpload(this);"><img id="imagepreview" src="" alt="" />
                                    <?php if($value->machine_make != '')
                                    { ?>
                                    <img  src="<?php echo base_url('uploads/machine_images/'. $value->machine_image);?>" alt="" />
                                    <?php } ?>

                                </div>
                            </div>
                        </div>

                        <hr style="margin-top: 20px;">
                        <div class="row col-md-12" style="margin-top: 20px;">

                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                        Sensor
                                 </div>
                                 <div class="form-group">  
                                    <table class="tablepos">
                                        <tbody id="tabbody">
                                       <?php  if($sensor_list !=''){
                                        foreach ($sensor_list as $key => $sensor) {
                                        ?>                                            
                                           <tr>
                                              <input type="hidden" name="sensor_id[]" value="<?php echo $sensor->sensor_id; ?>">
                                              <td style="width: 100%;"><input type="text"  name="sensor[]" class="form-control m-input" placeholder="Sensor" value="<?php echo $sensor->sensor; ?>"></td> 
                                            </tr>
                                        <?php }
                                    }
                                    else{ ?>
                                         <tr>
                                        <td style="width: 100%;"><input type="text"  name="sensor[]" class="form-control m-input" placeholder="Sensor"></td> 
                                            </tr>
                                      <?php  }
                                        ?>
                                         </tbody>  
                                         <tfoot>
                                            <tr>
                                              <td class="addbutton"><a class="btn btn-accent addRow"><span style="color: white;"><i class="flaticon-plus"></i></span></a></td>
                                            </tr>
                                         </tfoot> 
                                    </table>
                                 </div>   
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                        Gadges
                                </div>
                                <div class="form-group">  
                                    <table class="tablepos">
                                        <tbody id="tabsbody">   
                                        <?php  if($gadges_list !=''){
                                        foreach ($gadges_list as $key => $gadges) {
                                        ?>                                         
                                           <tr>
                                             <input type="hidden" name="gadges_id[]" value="<?php echo $gadges->gadges_id; ?>">
                                              <td style="width: 100%;"><input type="text"  name="gadges[]" class="form-control m-input" placeholder="Gadges" value="<?php echo $gadges->gadges; ?>" ></td> 
                                            </tr>
                                            <?php }
                                    }
                                    else{ ?>
                                         <tr>
                                              <td style="width: 100%;"><input type="text"  name="gadges[]" class="form-control m-input" placeholder="Gadges" value="" ></td> 
                                            </tr>
                                         <?php  }
                                        ?>
                                         </tbody>  
                                         <tfoot>
                                            <tr>
                                              <td class="addbutton"><a class="btn btn-accent adRow"><span style="color: white;"><i class="flaticon-plus"></i></span></a></td>
                                            </tr>
                                         </tfoot> 
                                    </table>
                                 </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                      SOP
                                </div>
                                <div class="form-group">  
                                    <table class="tablepos">
                                        <tbody id="sopbody">
                                        <?php  if($sop_list !=''){
                                        foreach ($sop_list as $key => $sop) {
                                        ?>                                               
                                           <tr>
                                              <input type="hidden" name="sop_id[]" value="<?php echo $sop->sop_id; ?>">
                                              <td style="width: 100%;"><input type="text"  name="sop[]" class="form-control m-input" placeholder="SOP" value="<?php echo $sop->sop; ?>" ></td> 
                                            </tr>
                                         <?php }
                                    }
                                    else{ ?>
                                         <tr>
                                              <td style="width: 100%;"><input type="text"  name="sop[]" class="form-control m-input" placeholder="SOP" value="" ></td> 
                                            </tr>
                                          <?php  }
                                        ?>   
                                         </tbody>  
                                         <tfoot>
                                            <tr>
                                              <td class="addbutton"><a class="btn btn-accent addsop"><span style="color: white;"><i class="flaticon-plus"></i></span></a></td>
                                            </tr>
                                         </tfoot> 
                                    </table>
                                 </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                
                                <div class="col-12">
                                    <center><button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button></center>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
       <?php  } } ?>
            </div>
        </div>
    </div>
    
    
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('.addRow').on('click',function(){
         
         addRow();
    });
  
  function addRow()
 {
    var tr = '<tr>'+    
                 '<td style="padding-top:10px">'+
                 '<input type="text"  name="sensor[]" class="form-control m-input" placeholder="Sensor">'+
                 '</td>'+                                       
                 '</tr>';
        $('#tabbody').append(tr);
 };
</script>

<script type="text/javascript">
    $('.adRow').on('click',function(){
         
         adRow();
    });
  
  function adRow()
 {
    var tr = '<tr>'+    
                 '<td style="padding-top:10px">'+
                 '<input type="text"  name="gadges[]" class="form-control m-input" placeholder="Gadges">'+
                 '</td>'+                                       
                 '</tr>';
        $('#tabsbody').append(tr);
 };
</script>
<script type="text/javascript">
    $('.addsop').on('click',function(){
         
         addsop();
    });
  
  function addsop()
 {
    var tr = '<tr>'+    
                 '<td style="padding-top:10px">'+
                 '<input type="text"  name="sop[]" class="form-control m-input" placeholder="SOP">'+
                 '</td>'+                                       
                 '</tr>';
        $('#sopbody').append(tr);
 };
</script>