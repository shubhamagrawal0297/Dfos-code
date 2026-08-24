<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
?>
<?php $this->load->view("layout/header");?>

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
                                Edit Process Flow
                            </h3>                           
                        </div>                                         
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/iot/Processflow/update">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">

                        <div class="row col-md-12">

                            <div class="col-md-3"></div>                            

                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <table>
                                        <tbody id="tabbody"> 
                                  <?php 
     
                                       if($machine_id != '') {  ?>
                                        <input type="hidden" name="id" value="<?php echo $machine_id; ?>">
                                        <?php } ?> 

                                          <?php 
     
                                         if($process_flow_lists != '') { 
     
                                            foreach ($process_flow_lists as $key => $value) {
                                           ?>                                                      
                                            <tr>                                                                                            
                                              <td  width="70%" style="padding: 10px;">
                                                <select class="form-control m-select2" name="location[]"> <option value="<?=$value->line;?>" selected="true"><?=$value->line;?></option>
                                                   <?php  if($value->line == 'Assembly')
                                                     { ?>
                                                      <option value="Machine">Machine</option>
                                                      <option value="Inspection">Inspection</option>
                                                    <?php }
                                                    elseif ($value->line == 'Machine') {
                                                       ?>
                                                      <option value="Assembly">Assembly</option>
                                                      <option value="Inspection">Inspection</option>
                                                    <?php }
                                                    else{
                                                      ?>
                                                       <option value="Assembly">Assembly</option>
                                                       <option value="Machine">Machine</option>
                                                     <?php } ?>
                                                 </select>
                                              </td>
                                              
                                              <td width="25%" ><input type="text"  name="quantity[]" class="form-control m-input" placeholder="Quantity" value="<?=$value->quantity;?>">
                                              </td>  
                                                                                            
                                            </tr>
                                        <?php  } } ?>
                                         </tbody>  
                                         <tfoot>
                                            <tr>
                                              <td  border="none"></td>
                                              <td class="addbutton"><a class="btn btn-accent addRow"><span style="color: white;"><i class="flaticon-plus"></i></span></a></td>
                                            </tr>
                                         </tfoot> 
                                    </table>

                                </div>

                            </div>

                            <div class="col-md-2"></div>
                        </div>
                    </div>

                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12">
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
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('[name="location[]"]').select2({
        placeholder:"Select Location"
    }); 
     $('.addRow').on('click',function(){

         

         addRow();

    });

 function addRow()

 {
    var tr = '<tr>'+    
                 '<td width="70%" style="padding: 10px;">'+

                 '<select class="form-control m-select2" name="location[]">'+

                 '<option value="0" selected="true" disabled="true">Select a Location</option>'+

                 '<option value="Assembly">Assembly</option>'+

                 '<option value="Machine">Machine</option>'+

                 '<option value="Inspection">Inspection</option>'+

                 '</select>'+

                 '</td>'+

                 '<td width="25%">'+

                 '<input type="text"  name="quantity[]" class="form-control" placeholder="Quantity" value="">'+

                 '</td>'+

                 '</tr>';
        $('#tabbody').append(tr);
 };
</script>