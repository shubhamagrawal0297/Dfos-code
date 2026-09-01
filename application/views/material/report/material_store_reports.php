<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>
<link rel="stylesheet" href="<?=site_url();?>assets/css/multiselect.css">
<style type="text/css">
    .green_color{
        background-color: green;
        color: white;
    }
    .red_color{
        background-color: red;
        color: white;
    }
    .sky_blue_color
    {
        background-color: #87ceeb;
        color: white;
    }
</style>
<div class="m-content">

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=(!empty($report_data) && $report_data->report_name != '' ? $report_data->report_name : 'Store Inventory');?>
                        Report
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" id="emailSendForm" enctype="multipart/form-data" novalidate>

              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

              <div class="row col-md-12" style="margin-bottom: 25px;">
                <div class="col-md-9">
                    <div class="form-group m-form__group" id="selectUserDiv">
                      <label for="example-text-input" class="form-label">
                        User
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
            <!--begin: Search Form -->
            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material_quantity/store">

              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

            <!--end: Search Form -->
            <!--begin: Datatable -->
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap table-responsive" style="width:100%">
                <thead>
                    <tr>
                        <th>
                            Material
                        </th>
                        <th>
                            Material Type
                        </th>
                        <th>
                            Total Inward Quantity
                        </th>
                        <th>
                            Consumed Quantity
                        </th>
                        <th>
                            Available Quantity
                        </th>
                        <th>
                            Consumtion (%)
                        </th>
                        <th>
                            Last Updated On
                        </th>
                        <th>
                            Last Updated By
                        </th>
                        <th>
                            Range
                        </th>
                     </tr>
                </thead>
                <tbody>
                    <?php

                        if(isset($material_list) && $material_list !=''){

                                 
                            foreach ($material_list as $key => $value) {
                              $location_name = '';
                              $location_id = '';
                              $material_id = $value->material_id; 
                             
                            
                                if($material_id != '0')
                                  {  

                                     $material_data = $this->MaterialModel->getIdWiseData("material_store","material_id",$material_id);
                                     $updated_on = "";
                                     $user_id = "";
                                     if($material_data)
                                     { 
                                      $updated_on = $material_data->created_at;
                                      $user_id = $material_data->user_id;

                                       $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
                                     }
                                     else
                                     {
                                       $updated_on = $value->created_at;
                                       $user_id = $value->user_id;
                                       $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
                                     }
                                  } 
                                  if($material_id != '')
                                  {  

                                    $materials_data = $this->Sitefunction->getIdWiseData("materials_new","material_id",$material_id); 
                                   
                                    $materialtype_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$materials_data->materialtype_id); 
                                     
                                  } 
                               
                    ?> 
                    <tr>
                        
                        <td>
                            <?=$value->material_name;?>
                        </td>
                        <td>
                          <?php if($materialtype_data) 
                          { ?>
                            <?=$materialtype_data->material_type;?>
                        <?php } ?>
                        </td>
                        <td>
                           <?php $totalqty = $this->MaterialModel->totalquantity($material_id); 
                                echo $total_quantity = $totalqty + $value->initial_quantity;
                           ?>
                        </td>
                        <td>
                            <?php $totalconsumeqty = $this->MaterialModel->totalconsumequantity($material_id);
                            if($totalconsumeqty == '')
                            {
                               $totalconsumeqty = '0';
                            }
                            echo $totalconsumeqty; ?>
                        </td>
                        <td>
                           <?php echo $total_available_quantity = $total_quantity - $totalconsumeqty; ?>
                        </td>
                         <td>
                           <?php $per = round(($totalconsumeqty * 100) / $total_quantity, 2 );

                           if(is_nan($per))
                           {
                              echo "0%";
                           }
                           else{
                             echo $per. "%";
                           }  ?>
                        </td>
                        <?php 
                        if($total_available_quantity > $value->minimum_quantity && $total_available_quantity < $value->maximum_quantity){
                                    $range_status = "In Range";
                                    $range_color = "green_color";
                                }else if ($total_available_quantity < $value->minimum_quantity) {
                                    $range_status = "Underflow";
                                    $range_color = "red_color";
                                }
                                else{
                                    $range_status = "Overflow";
                                    $range_color = "sky_blue_color";
                                }
                         ?>
                        <td><?php if($updated_on != ''){ ?> <?=date("d M, Y",strtotime($updated_on));?> | <?=date("h:i A",strtotime($updated_on));?> <?php } ?></td>
                        <td><?php if($user_id) { ?> <?=$user_data->firstname." ".$user_data->lastname;?> <?php } ?></td>
                        <td class="<?=$range_color;?>">
                            <strong class="<?=$range_color;?>"><?=$range_status;?></strong>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
             </form>
            <!--end: Datatable -->
            <div class="row col-md-12">
                <div class="col-md-8 col-sm-12"></div>
                    <div class="col-md-4 col-sm-12">
                       <!--  <button type="submit" name="add_quantity" class="btn btn-primary">Add Quantity</button>
                        <button type="submit" name="consume_quantity" class="btn btn-danger">Consume Quantity</button> -->
                    </div>
            </div>
        
        </div>
            
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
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
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/multiselect.js" type="text/javascript"></script>

<?php if(isset($material_id) && $material_id !=''){ ?>
<script type="text/javascript">
    // var department_id_edit = "<?=$edit_data->department_id;?>";
    // var location_id = "<?=$edit_data->location_id;?>";
    var materialtype_id = "<?=$edit_data->materialtype_id;?>";
    // var subresource_id_edit = "<?=$edit_data->subresource_id;?>";
</script>
<?php } ?>

<script type="text/javascript">

    $('#materialTypeId').select2({
        placeholder:"Select Material Type"
    });
    $('#unit_sect').select2({
        placeholder:"Select Unit"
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
              url: site_url+"admin/material/MaterialController/SendMaterialStoreReport",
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