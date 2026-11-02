<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$flow_id = $this->input->get('alarm_id');
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
	.addUsers{
	    border: 1px solid;
	    text-align: center;
	    width: 30px;
	    height: 30px;
	    line-height: 30px;
	    border-radius: 20px;
	    background-color: darkgray;
	    color: #fff;
	    cursor: pointer;
	    margin-top: 10px;
	    margin-left: 10px;
	}
	.form-control {
		border-radius: 20px;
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
                                Resource Allocations
                            </h3>
                        </div> 
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>

				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/devicesadd/insert">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($device_id)) { ?>
                        <input type="hidden" name="device_id" value="<?=$device_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
                        <div class="row col-md-12">
                            <div class="col-md-4">
                                <div class="form-group m-form__group">
                                    <label for="example-email-input" class="form-label">
                                        Site Name
                                    </label>
									
                                    <select class="form-control inputclass" name="site_id" id="siteList">
                                        <option value="">---Select Site----</option>
                                        <?php

                                        foreach ($site_list as $key => $value) {
                                        ?>
                                            <option value="<?=$value->site_id;?>" <?=isset($location_id) && $value->site_id == $edit_data->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group">
                                    <label for="example-text-input" class="form-label">
                                        Plant
                                    </label>
									
                                    <select class="form-control inputclass" id="plantList" name="plant_id">
                                        
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group m-form__group">
                                    <label for="example-text-input" class="form-label">
                                        Area
                                    </label>
									
                                    <select class="form-control inputclass" id="departmentList" name="department_id">
                                        
                                    </select>
                                </div>
                            </div>
                        </div>
                    <div class="row col-md-12" style="margin-top: 20px;">
                        <div class="col-md-3">
                               <div class="form-group m-form__group">
                                    <label for="example-text-input" class="form-label">
                                        Resource
                                    </label>
									<span id ="alert">*</span>
									<select class="form-control inputclass" name="location_id" id="location_id" required>
                                        <option value="">---Select Site----</option>
                                        <?php

                                        foreach ($location_data as $key => $values) {
                                        ?>
                                            <option value="<?=$values->location_id;?>" <?=isset($location_id) && $values->location_id == $edit_data->location_id ? 'selected' : '';?>><?=$values->location_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
									
                                </div>
                        </div>
						
						<div class="col-md-5">
                                <div class="form-group m-form__group">
                                    <label for="example-email-input" class="form-label">
                                        PLC Device
                                    </label>
									<span id ="alert">*</span>
                                    <select class="form-control inputclass" name="plc_brand_name" id="plc_brand_name" required>
                                        <option value="">---Select PLC----</option>
                                        <?php

                                        foreach ($plc_brand_list as $keyy => $plc_brand) {
											//print_r($plc_brand); exit;
                                        ?>
                                            <option value="<?=$plc_brand->did;?>" <?=isset($location_id) && $plc_brand->plc_brand_id == $edit_data->plc_brand_id ? 'selected' : '';?>><?=$plc_brand->plc_name.' '.$plc_brand->brand_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                        </div>
						
						<div class="col-md-4">
                                <div class="form-group m-form__group">
                                    <label for="example-email-input" class="form-label">
                                        Gateway
                                    </label>
									<span id ="alert">*</span>
                                    <select class="form-control inputclass" name="gateway_id" id="gateway_id" required>
                                        <option value="">---Select Gateway----</option>
                                        <?php

                                        foreach ($gateway_list as $keyss => $valuess) {
											
										?>
                                            <option value="<?=$valuess->gateway_id;?>" <?=isset($gateway_id) && $valuess->gateway_id == $edit_data->gateway_id ? 'selected' : '';?>><?=$valuess->gateway_name;?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
						
                    </div>

                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12 text-left">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				
			<thead>
                    <tr>
                        <th title="Field #4">
                            Action
                        </th>
						<th title="Field #2">
                            Resource
                        </th>
                        <th title="Field #2">
                            PLC Name
                        </th><th title="Field #2">
                            Gateway Name
                        </th>
                        
                        <th> Status </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($device_list !=''){
							$i=1;
                            foreach ($device_list as $key => $value) {
							
								$location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->location_id);
								
                    ?>
                    <tr>
						<td>
                            <a href="<?=site_url();?>admin/devices/deletes/<?=$value->device_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
                        </td>
					
                        <td>
                            <?=$location_data->location_name;?>
                        </td>
						
                        <td>
                            <?=$value->plc_name.' '.$value->model_no; ?>
                        </td>
						
						<td>
                            <?=$value->gateway_name; ?>
                        </td>
                        
                        <td>
                            <input data-switch="true" class="modulegroup_status make-switch" rel="<?=$value->device_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->status) && $value->status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                        </td>
						
						
                    <?php
						}
                        }
                    ?>
                </tbody>	
				
			</table>
		</div>
	</div>
			

</div>
</div>
</div>			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "drawCallback": function( settings ) {
	        $(".checksheet_status_change").bootstrapSwitch();
	    },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	dom: 'Bfrtip',
	        order: [],
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
	        "drawCallback": function( settings ) {
		        $(".checksheet_status_change").bootstrapSwitch();
		    },
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ 0 ]
	            }
	        ]
	    });
    });
</script>
<script type="text/javascript">
    
    $('#sample_1').on('switchChange.bootstrapSwitch', '.modulegroup_status', function(e, state) {
        
        var status = e.target.checked;
        var id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/computervision/ComputerVisionController/ResourceStatusChange',
            data:{status:status,id:id,'csrf_token':csrf_token},   
            success:function(data){
			   location.reload();
            }
        });
    });
</script>

<script type="text/javascript">
    $('#locationList').select2({
        placeholder:"Select Resource"
    }); 


     function getLocation(department_id){	 
        $.ajax({
            url : site_url+"admin/settings/infra/infraSettings/LocationController/locationListFromDepartment",
            type : 'GET',
            data : {department_id:department_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                
				$('#locationList').find('option').remove();
                $('#locationList').append($("<option></option>").attr("value",'').text("---Select Resource---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
					
                    $.each(data, function(key, value) { 
                        $('#locationList').append($("<option></option>")
                                        .attr("value",value.location_id)
                                        .text(value.location_name)); 
                    });

                    if(typeof location_id !='undefined'){
                    $('#locationList option[value="'+location_id+'"]').attr("selected","selected");
                    //getMachine(location_id)
                   }              
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
    $("#departmentList").on("change",function(){
        var department_id = $(this).val();
        getLocation(department_id);
    });

    if(typeof department_id_edit !='undefined'){
        getLocation(department_id_edit);
    }
</script>

