<?php $this->load->view("layout/header");?>
<link href="<?php echo base_url(); ?>assets/css/toastr.min.css" rel="stylesheet">
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>
<?php  $company_id =  $this->session->userdata('company_data') ['company_id'];  ?>
<div class="m-content">

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>

            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <div class="form-group">
             
            
            <style type="text/css">
                ul#menu li {
               display:inline;
               
              }
            </style>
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
                                Booked Data
                            </h3>
                            
                        </div>

                    </div>
                    <br>
                    <p id="textId" style="font-size: 16px;text-align:right; display:none;color:darkblue;">
                        Data Inserted Successfully 
                    <p>
                </div>

                <?php 
                    if($this->session->flashdata('success_csv'))
                    { 
                ?>
                    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('success_csv'); ?>
                    </div> 
                <?php 
                    } 
                ?>

                <?php 
                    if($this->session->flashdata('error_csv'))
                    { 
                ?>
                    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;">
                <?php echo $this->session->flashdata('error_csv'); ?>
                    </div> 
                <?php 
                    } 
                ?>

            </div>
        </div>
    </div>
            <!-- <ul id="menu">
              <li style="margin-left: -39px;" class="btn btn-blueButton resetFilter">Reset</li> 
              
              <li>  <input class="" type="file" value="" name="material_image"></li>
              <li class="btn btn-blueButton" style="margin-left: 15px;"><b>Upload Excel </b> </li>
            </ul>   -->
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        
                        <th>Material Name</th>
                        <th>Material Code</th>
                        <th>Booked Quantity</th>
                        <th>Booking Date</th>
                        <th>Action</th>
                     </tr>
                </thead>
                <tbody>
                    <?php 
                        if(isset($booking_list) && $booking_list !=''){
                            foreach ($booking_list as $key => $value) { ?>
                    <tr>
                        <td> <?php echo $value->material_type; ?> </td>
                        <td> <?php echo $value->material_sku_code; ?> </td>
                        <td> <?php echo $value->material_quantity; ?> </td>
                        <td> <?php echo $value->created_at; ?> </td>
                        <td>
                            <button class="btn btn-primary" type="button" onclick="getBookedMaterial('<?=$value->material_id; ?>','<?=$value->created_at; ?>')">View</button>
                            <button class="btn btn-danger" type="button" onclick="UnBookedMaterial('<?=$value->material_id; ?>','<?=$value->created_at; ?>')">UnBook</button>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            
            <!--end: Datatable -->
        <!--  </form> -->
        </div>
            
    </div>
</div>

<div class="modal fade" id="machineMetadata" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
             Sub Sku List
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="machine-metadata"></div>
      </div>
    </div>
  </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        scrollY: 600,
        scrollX: true,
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
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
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

     function getBookedMaterial(sku_id,date){
        $.ajax({
            type: 'post',
            url: site_url+'admin/material/MaterialReportController/getBooked_material',
            data:{sku_id:sku_id,date:date},
            success:function(data){
                $(".machine-metadata").html(data);
                $('#machineMetadata').modal('toggle'); 
            }
        });
    };    

    function UnBookedMaterial(sku_id,date){
        if (confirm('Are you sure you want to unbook?')) {
            $.ajax({
                type: 'post',
                url: site_url+'admin/material/MaterialReportController/unBooked_material',
                data:{sku_id:sku_id,date:date},
                success:function(data){
                   data = JSON.parse(data);
                    alert(data.msg);
                }
            });
        }
    };   
</script>