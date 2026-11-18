<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="datefilter row mb-3">
                <div class="col-md-4">
                    SKU
                    <select name="sku" id="sku" class="form-control" onchange="getSubSku(1)">
                        <option value="">Select SKU</option>
                        <?php foreach ($material_type_list as $value) { ?>
                        
                        <option value="<?=$value->materialtype_id;?>"><?=$value->material_type.'-'.$value->material_sku_code;?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4">
                    Quantity
                    <input type="number" name='sku_qty' class="form-control" id="sku_qty" onchange='document.getElementById("apply").removeAttribute("style");'>
                </div>

                <div class="col-md-4">
                    Action<br>
                    <button type="button" name="apply" onclick='getSubSku(0)' class="btn btn-primary" id="apply" title="Apply Changes">Submit</button>
                    <button type="button" name="book" onclick='book()' class="btn btn-primary" id="booking" title="Book Quantity" disabled>Book</button>
                    <a type="button" href="<?=site_url('admin/material/booked'); ?>" name="Unbook" class="btn btn-primary" id="unbooking" title="UnBooking">Un-Book</a>
                </div>
            </div>            

            <?php $this->load->view("layout/flash_messages"); ?>
            <!--begin: Search Form -->
            <form id="myForm" class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material/book">

            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>

            <div id="divFilter">
                
            </div>
            <!--end: Datatable -->
         </form>
        </div>
            
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript" language="javascript" src="<?= site_url(); ?>assets/externaljscss/datatable/dataTables.select.min.js"></script>
<script type="text/javascript">
    document.getElementById("apply").style.visibility = "hidden";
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
    let getSubSku  = function(state1){
        let quantity = $('#sku_qty').val();
        if(state1 == '1'){
            quantity= '';
        }
        let value = $('#sku').val();
        if(quantity == '' || quantity > 0){
            
            $.ajax({
                type : 'GET',
                // data : {alarm_id:alarm_id},
                timeout: 20000,
                cache: false,           
                url : site_url+"admin/material/materialReportController/subSkuList/"+value+"/"+quantity,
                type : 'GET',
                success : function(data) { 
                console.log(data);
                    $('#divFilter').html(data);
                    // $('.btn_filter').hide();
                }
            });
        }
        else
        {
            alert('Quantity Must be greater than 0');
        }
    }

    $(document).on('change', '.btn_filter',function(){
            var alarm_id = '<?php echo $this->uri->segment(4); ?>';
            $.ajax({
            type : 'GET',
            data : {alarm_id:alarm_id},
            timeout: 20000,
            cache: false,           
            url : site_url+"admin/alarms/alarm/AlarmReportController/tableIotTriggerFilter",
            type : 'GET',
            success : function(data) { 
            console.log(data);
                $('#divFilter').html(data);
                // $('.btn_filter').hide();
            }
        });
    });

    function get_not_schedule(id,req_qty,blocked){
        var unloading = 'unloading'+id;
        var intransit = 'intransit'+id;
        var vendor_end = 'vendor_end'+id;
        var update_id = 'update'+id;
        var not_schedule = 'not_schedule'+id;
        var material_sub_sku = 'material_sub_sku'+id;
        var unloading_data = document.getElementById(unloading).value;
        var intransit_data = document.getElementById(intransit).value;
        var vendor_end_data = document.getElementById(vendor_end).value;
        unloading_data = unloading_data == ''? 0:parseFloat(unloading_data); 
        intransit_data = intransit_data == ''? 0:parseFloat(intransit_data); 
        vendor_end_data = vendor_end_data == ''? 0:parseFloat(vendor_end_data); 
        if((vendor_end_data == 0 && intransit_data == 0 && unloading_data == 0) || req_qty >=0 ){
            var not_schedule_data = 0;
        }
        else{
            var not_schedule_data = (req_qty+(blocked+unloading_data+intransit_data+vendor_end_data)).toFixed(3);
            if(not_schedule_data > 0){
                document.getElementById(material_sub_sku).bgColor ='#92d050';
            }
            else
            {
                document.getElementById(material_sub_sku).bgColor ='#ff0000';
            }
        }
        document.getElementById(update_id).removeAttribute("disabled");
        document.getElementById(not_schedule).innerHTML  = not_schedule_data;
    }

    function save_data(id){
        var unloading = 'unloading'+id;
        var intransit = 'intransit'+id;
        var vendor_end = 'vendor_end'+id;
        var not_schedule = 'not_schedule'+id;
        var update_id = 'update'+id;
        var updated_quanity = 'updated_quanity'+id;
        var unloading_data = document.getElementById(unloading).value;
        var intransit_data = document.getElementById(intransit).value;
        var vendor_end_data = document.getElementById(vendor_end).value;
        unloading_data = unloading_data == ''? 0:parseInt(unloading_data); 
        intransit_data = intransit_data == ''? 0:parseInt(intransit_data); 
        vendor_end_data = vendor_end_data == ''? 0:parseInt(vendor_end_data); 
        document.getElementById(update_id).setAttribute("disabled","disabled");
        document.getElementById(updated_quanity).innerHTML = document.getElementById(not_schedule).innerHTML;
        $.ajax({
            type : 'GET',
            data : {unloading_data:unloading_data,intransit_data:intransit_data,vendor_end_data:vendor_end_data},
            timeout: 20000,
            cache: false,           
            url : site_url+"admin/material/materialReportController/saveData/"+id,
            type : 'GET',
            success : function(data) { 
            data = JSON.parse(data);
            alert(data.msg);
            }
        })
    }

    function book(){
        let updated_quanity;
        let status = true;;
        material_ids.forEach( (id) => {
          updated_quanity = 'updated_quanity'+id.id;
          not_schedule_data = document.getElementById(updated_quanity).innerHTML ;
          if(parseInt(not_schedule_data) < 0){
            return status = false;
          }
        });
        if(status){
            document.getElementById("myForm").submit();
            // alert('You have sufficient material quantity');
        }
        else
        {
            alert('You have insufficient material quantity');
        }
        
        // fruits.forEach(myFunction);

    }
</script> 