<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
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
                                Gateway Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/gateway/gatewayinserts">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <?php if(isset($gateway_id)) { ?>
                        <input type="hidden" name="gateway_id" value="<?=$gateway_id;?>">
                    <?php } ?>
                    <div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
                        <div class="userCreate">
						<div class="row col-md-12">
							
							<div class="col-md-3">
								   <div class="form-group m-form__group">
										<label for="example-text-input" class="form-label">
											Gateway Name
										</label>
										<span id="alert">*</span>
									<input class="form-control" type="text" value="<?=isset($gateway_id) ? $edit_data->gateway_name : '';?>" id="gateway_name" name="gateway_name[]" required>   
									</div>
							</div>
							
                            <div class="col-md-3">
                                <div class="form-group m-form__group">
                                    <label for="example-text-input" class="form-label">
                                        Gateway Unique ID
                                    </label>
									<span id="alert">*</span>
                                    <input class="form-control" type="text" value="<?=isset($gateway_id) ? $edit_data->gateway_unique_id : '';?>" id="gateway_unique_id" name="gateway_unique_id[]" required>
                                   
                                </div>
                            </div>
							
							<div class="col-md-3">
                                <div class="form-group m-form__group">
                                    <label for="example-text-input" class="form-label">
                                        Gateway IP
                                    </label>
									<span id="alert">*</span>
                                    <input class="form-control" type="text" value="<?=isset($gateway_id) ? $edit_data->gateway_ip : '';?>" id="gateway_ip" name="gateway_ip[]" required>
                                    
                                </div>
                            </div>
							
							<div class="col-md-3">
                                <div class="form-group m-form__group">
                                    <label for="example-text-input" class="form-label">
                                        Gateway Port
                                    </label>
									<span id="alert">*</span>
                                    <input class="form-control" type="number" value="<?=isset($gateway_id) ? $edit_data->gateway_port : '';?>" id="gateway_port" name="gateway_port[]" required>
                                    
                                </div>
							</div>

						
                        </div>
						
                    </div>
					
					</div>
					<div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;">
						<div class="newCreate"></div>	
					</div>
					<div class="row col-md-12" style="margin-top: -55px;margin-left: 5px;">
							<div class="form-group m-form__group"> 
								<div class="col-md-1"> 
										<div class="fa fa-plus addUsers"></div>
										
								</div>
							</div>
					</div>
                    <!--<div class="m-portlet__foot m-portlet__foot--fit">-->
                   
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-9"></div>
                                <div class="col-3">
                                    <button type="Submit" class="btn btn-success" onclick="myConfirm()">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                   
                </form>
            </div>
        </div>
    </div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
				<thead>
					<tr>
						
						
						<th title="Field #4">
                            Action
                        </th>
						<th title="Field #2">
                            Gateway Name
                        </th>
						
						<th title="Field #2">
                            Gateway Unique ID
                        </th>

						<th title="Field #2">
                            Gateway IP
                        </th>
						
						<th title="Field #2">
                            Gateway Port
                        </th>
					</tr>
				</thead>
				                </thead>
                <tbody>
                    <?php
                        if($gateway_list !=''){
							$i=1;
                            foreach ($gateway_list as $key => $value) {
							   
                    ?>
                    <tr>
                        
                        <td>
                            <a href="<?=site_url();?>admin/gatewayEdit/edit/<?=$value->gateway_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/gateway/list/<?=$value->gateway_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                        </td>
						<td><?=$value->gateway_name;?></td>
						<td><?=$value->gateway_unique_id;?></td>
						<td><?=$value->gateway_ip;?></td>
						<td><?=$value->gateway_port;?></td>
						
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
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<!-- datatable export -->
  <script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<!--  end  -->

<script type="text/javascript">
	$('#industry_id').select2({
		placeholder:"Select Industry"
    });  
    $('#html_table').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "paging": false,
        "scrollX": true,
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#html_table').DataTable().destroy();

    	$("#html_table").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "paging": false,
	        "scrollX": true,
	    });
    });
	
	$(document).on('click', '.addUsers', function(){
		
		//alert("hello");
		$('.newCreate').append('<div class="multiUser row col-md-12" style="padding-bottom: 40px;">'+$('.userCreate').html()+'</div>');

		$('.newCreate').find('input[name="user_type"]').remove();
		$('.newCreate').find('input[name="user_role"]').remove();

		var length = $('.multiUser').length;//alert(length);
		//$('#user_modules').addClass('user_modules');

		//$('.multiUser').last().addClass('.user_modules');

		$('#user_modules').select2({
			placeholder:"Select Modules"
	    });
	})

</script>
<?php if(empty($gateway_id)){ ?>
<script>
function myConfirm() {
		alert("Are you sure want to create new gateway");
	}
</script>
<?php } ?>

<script type="text/javascript">

  $(function () {
    $('#connection').on('change', function () {
        if ($(this).val() === "rtu") {
            $("#rtu").show();
			$('#ip_address').prop('required',false);
			$('#port').prop('required',false);
			$("#com_port").prop('required',true);
			$("#baud_rate").prop('required',true);
			$("#parity").prop('required',true);
			$("#data_bit").prop('required',true);
			$("#stop_bit").prop('required',true);
            $("#tcp").hide()
			
			
        } else if($(this).val() === "tcp") {
			
            $("#tcp").show();
			$('#ip_address').prop('required',true);
			$('#port').prop('required',true);
			$("#com_port").prop('required',false);
			$("#baud_rate").prop('required',false);
			$("#parity").prop('required',false);
			$("#data_bit").prop('required',false);
			$("#stop_bit").prop('required',false);
            $("#rtu").hide()

			
        }
        else
        {

        }
    }).change();
});
</script>
<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$edit_data->site_id;?>";
	getPlantList(site_id);
</script>	
<?php } ?>

<?php if(isset($pc_model_id) && $pc_model_id !='') { ?>
<script type="text/javascript">
	var site_id = "<?=$pc_model_id;?>";
	getPCLModelList(site_id);
</script>	
<?php } ?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
