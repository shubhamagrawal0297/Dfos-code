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
                                Create/Edit Digital Twin
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>

                <?php  
                $location_id = "";
               if(isset($_GET['machine_id']))
                 { 
                    $machine_id = $_GET['machine_id'];
                    ?>
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/iot/machine/insert" enctype="multipart/form-data">

                      <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                      
                        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $machine_id, ENT_QUOTES, 'UTF-8'); ?>">
                   
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Manufacturer
                                    </label>
                                    <input class="form-control m-input" type="text" name="Manufacturer" required="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Make
                                    </label>
                                    <input class="form-control m-input" type="text" name="machine_make" required="">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Image
                                    </label>
                                    <!-- <input class="form-control m-input" type="file" name="machine_image"> -->
                                    <input type="file" accept="image/*" name="machine_image" class="form-control" onchange="readImageUpload(this);" required=""><img id="imagepreview" src="" alt="" />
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
                                           <tr>
                                              <td style="width: 100%;"><input type="text"  name="sensor[]" class="form-control m-input" placeholder="Sensor"></td> 
                                            </tr>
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
                                        Gauges
                                </div>
                                <div class="form-group">  
                                    <table class="tablepos">
                                        <tbody id="tabsbody">                                            
                                           <tr>
                                              <td style="width: 100%;"><input type="text"  name="gadges[]" class="form-control m-input" placeholder="Gauges" value="" ></td> 
                                            </tr>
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
                                           <tr>
                                              <td style="width: 100%;"><input type="text"  name="sop[]" class="form-control m-input" placeholder="SOP" value="" ></td> 
                                            </tr>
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
              </div>
        </div>
    </div>  
             <?php    }?>   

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
                    
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <table class="m-datatable" id="html_table" width="100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Tag name
                        </th>
                        <th>
                            Site
                        </th>
                        <th>
                            Plant
                        </th>
                        <th>
                            Area
                        </th>
                        <th>
                            Location
                        </th>
                        <th>
                            Hourly Target Production
                        </th>
                        <th title="Field #4">
                            Create/Edit Digital Twin
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($machine_list !=''){
                            foreach ($machine_list as $key => $value) {
                                $currentURL = current_url(); 

                                    $params   = $_SERVER['QUERY_STRING']; 

                                    $fullURL = $currentURL . '?' . $params;
                    ?>
                    <tr>
                        <td>
                            <?=$value->name;?>
                        </td>
                        <td>
                            <?=$value->site_name;?>
                        </td>
                        <td>
                            <?=$value->plant_name;?>
                        </td>
                        <td>
                            <?=$value->department_name;?>
                        </td>
                        <td>
                            <?=$value->location_name;?>
                        </td>
                        <td>
                            <?=$value->hourly_target_production;?>
                        </td>
                        <?php  
                          $flag = $value->digital_twin_flag;
                          if($flag == '0')
                          {
                        ?>
                        <td>
                            <a href="<?=$fullURL;?>&machine_id=<?=$value->machine_id;?>" title="Create Digital Twin"><i class="flaticon-add"></i></a>
                        </td>
                        <?php 
                           }
                           else
                           {  ?>
                          <td>
                            <a href="<?=site_url();?>admin/iot/machine/edit?id=<?=$value->machine_id;?>" title="Edit Digital Twin"><i class="flaticon-edit"></i></a>
                          </td>
                          <?php } ?>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
                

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
<script type="text/javascript">
    $('#tagList').select2({
        placeholder:"Select Tag"
    });
</script>

