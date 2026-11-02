<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
//$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$this->load->view("layout/header");
?>
<style>
.form-control[readonly], .form-control {
    border-color: #adadad;
    color: #575962;
}
p {
    margin-top: 0;
    margin-bottom: 4px;
    text-align: center !important;
    color: #040404;
}
.addUsers{
	border: 1px solid;
	text-align: center;
	width: 30px;
	height: 30px;
	line-height: 30px;
	border-radius: 20px;
	background-color: #f97070;
	color: #fff;
	cursor: pointer;
	margin-top: 10px;
	margin-left: 10px;
}
</style>

<div class="m-content">
	<div class="m-portlet m-portlet--tab">
		<div class="row">
			<div class="col-md-12">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Bio Medical Waste Generation Form
							</h3>
							<div style="margin-left: 730px;margin-top: 15px;">
								<?php if(isset($bmw_list[0]->challan_no) && isset($checksheet_year) && isset($checksheet_date))
								{  $challan_no = $bmw_list[0]->challan_no; ?>
								<!-- <a href="<?=site_url('admin/opd/bmw/form/print')?>" class="btn btn-primary" >Print Form</a> -->
								<a target="_blank" rel="noopener" href="<?=site_url();?>admin/opd/bmw/form/print?challan_no=<?=$challan_no;?>&year=<?=$checksheet_year;?>&month=<?=$checksheet_date;?>&date=<?=$checksheet_date;?>">
									<button class="btn btn-primary pull-right">Print Form</button>
								</a>
								<?php } ?>
								<a class="btn btn-default" href="<?=site_url('admin/opd/bmw/form');?>">Back</a>
							</div>
							
							
						</div>
					</div>
				</div>
			</div>
		</div>			
		<div class="row">
		 	<div class="col-md-12">  			
				<?php $this->load->view("layout/flash_messages"); ?>
					<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/opd/BMWController/bmwInsert" enctype="multipart/form-data" id="userInsert" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	               	<?php if(isset($patient_id)) { ?>	
						<input type="hidden" name="patient_id" id="patient_id" value="<?=$patient_id;?>">
					<?php } ?>	
					&nbsp;
					<div class="row">
						<div class="col-md-1">  </div>
					    <div class="col-md-2">  
		                 	<br><br><br><br>
						 	<img  src="<?php echo site_url(); ?>assets/image_used/tree.jpg" style="width:100%;" />
		                </div>				 
					    <div class="col-md-7">            
							<h3 style="text-align: center;">GLOBAL ENVIROMENTAL SOLUTIONS</h3>
							<p style="border-bottom: 1px solid #000;border-top: 1px solid #000;"><b>BIO MEDICAL WASTE MANAGEMENT, E.T.P., INCINERATION</b></p>
							<p>Plant :- Vill. Lamba Khera P.O. Khanpur, Gadarpur Road</p>
							<p>Rudrapur (U.S Nagar) UK Pin :- 120012</p>
							<p><b>[Consent No. 40409 Valid UPTO 31-03-2024]</b></p>	 
							<p>The Bio (Management and handling rules), 1998</p>
							<p style="text-align:left !important;margin-left: 30px;"><b><?php if(isset($bmw_list[0]->challan_no)){ echo $bmw_list[0]->challan_no; } ?></b></p>
							<p style="text-align:right !important;"><b><?php echo date("F", mktime(0, 0, 0, $checksheet_date, 10)).'-'.$checksheet_year; ?></b></p>
							<p style="margin-top: -35px;">SEE RULE 6</p>
							<p>SUHDULE IV</p>
							<p>LABLE FOR TRANSPORT OF BIO MEDIACAL WASTE CONTAINERGS/BAGS</p>	
						</div>
					</div>
					<br><br>
			 		<div class="row">
			 			<div class="col-md-4"></div>
			 			<div class="col-md-8">
							<table id="ank_table" style="margin-top: -35px;">
							   	<thead>
								  	<tr style="font-size: 12px;">
									 	<th>Cat No. Yellow Kg.</th>
									 	<th>Cat No. Red Kg.</th>
									 	<th>Cat No. Blue Kg.</th>
									 	<th>Cat No. Black Kg.</th>
									 	<th>Plastic Waste</th>
									 	<th>Received Qty Per Kg</th>
									 	<th>Total Kg.</th>
									 	<th>Waste Segragated.</th>
									 	<!--<th>Signature</th>-->
									 	<th></th>
									 	<th></th>
									 	<th></th>
									 	<th></th>
								  	</tr>
							   	</thead>
							   	<tbody>
							   		<input type="hidden" name="checksheet_year" value = "<?=$checksheet_year?>">
							   		<input type="hidden" name="checksheet_date" value = "<?=$checksheet_date?>">
								 	<?php
									// print_r($bmw_list);
									if(!empty($bmw_list)){
										$co = count($bmw_list);
										$idx = 1; 
										foreach ($bmw_list as $key => $edit_data) { ?>
								  		<tr class="ank_data_content">
											<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_yellow_kg[]" id="cat_no_yellow_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_yellow_kg : '';?>" required /></td>
											<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_red_kg[]" id="cat_no_red_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_red_kg : '';?>" required="required" /></td>
											<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_blue_kg[]" id="cat_no_blue_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_blue_kg : '';?>" required /></td>
											<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_black_kg[]" id="cat_no_black_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_black_kg : '';?>" required /></td>
											<td style="width: 100px;"><select class="form-control" id="plastic_waste" name="plastic_waste[]" required=""><option value="yes">Yes</option><option value="no">No</option></select></td>
											<td style="width: 75px;"><input class="form-control m-input" type="text" name="received_qty_per_kg[]" id="received_qty_per_kg" value="<?=isset($edit_data) ? $edit_data->received_qty_per_kg : '';?>" required /></td>
											<td style="width: 75px;"><input class="form-control m-input" type="text" name="total_kg[]" id="total_kg" required="required" value="<?=isset($edit_data) ? $edit_data->total_kg : '';?>" /></td>
											<td style="width: 100px;"><select class="form-control" id="waste_segragated" name="waste_segragated[]" required=""><option value="yes">Yes</option><option value="no">No</option></select></td>'
											
											<!--<td style="width: 200px;"><input class="form-control m-input" type="file" name="signature[]" id ="signature" value="<?=isset($edit_data) ? $edit_data->signature : '';?>" /></td>
											<td></td>-->
											<?php if($co == $idx) { ?>
											<td><a href="javascript:void(0);" class="addbutton" title="Add field"><img src="<?php echo base_url("assets/image_used/add-icon.png"); ?>" style="margin-left: 15px;" /></a></td>
											<?php } $idx++; ?>
								  		</tr>
								  	<?php } }
									else{ ?>
										<tr class="ank_data_content">
										<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_yellow_kg[]" id="cat_no_yellow_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_yellow_kg : '';?>" required="required" /></td>
										<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_red_kg[]" id="cat_no_red_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_red_kg : '';?>" required="required" /></td>
										<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_blue_kg[]" id="cat_no_blue_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_blue_kg : '';?>" required /></td>
										<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_black_kg[]" id="cat_no_black_kg" value="<?=isset($edit_data) ? $edit_data->cat_no_black_kg : '';?>" required /></td>
										<td style="width: 100px;"><select class="form-control" id="plastic_waste" name="plastic_waste[]" required=""><option value="yes">Yes</option><option value="no">No</option></select></td>
										<td style="width: 75px;"><input class="form-control m-input" type="text" name="received_qty_per_kg[]" id="received_qty_per_kg" value="<?=isset($edit_data) ? $edit_data->received_qty_per_kg : '';?>" required /></td>
										<td style="width: 75px;"><input class="form-control m-input" type="text" name="total_kg[]" id="total_kg" required="required" value="<?=isset($edit_data) ? $edit_data->total_kg : '';?>" /></td>
										<td style="width: 100px;"><select class="form-control" id="waste_segragated" name="waste_segragated[]" required=""><option value="yes">Yes</option><option value="no">No</option></select></td>'
										<!--<td style="width: 200px;"><input class="form-control m-input" type="file" name="signature[]" id ="signature" value="<?=isset($edit_data) ? $edit_data->signature : '';?>" required /></td>-->
										
										<td><a href="javascript:void(0);" class="addbutton" title="Add field"><img src="<?php echo base_url("assets/image_used/add-icon.png"); ?>" style="margin-left: 15px;" /></a></td>
								  	</tr>
									<?php }	?>
							   </tbody>
							</table>
			 			</div>
			 		</div>
			 		<br>
					<div class="row">
						<div class="col-md-4"></div>
						<div class="col-md-8">
							<div class="row">
								<div class="form-group col-md-4">
									<label for="email">Upload Signature:</label>
									<input class="form-control m-input" type="file" accept="image/*" name="signature" id ="signature" value="<?=isset($edit_data) ? $edit_data->signature : '';?>"/>
								</div>
				  				<div class="form-group col-md-3" style="margin-top:28px">
									<button type="Submit" class="btn btn-primary">Submit</button>
									<button type="reset" class="btn btn-secondary">Cancel</button>
				  				</div>
				  				<div class="form-group col-md-1">
									<?php	
									if(isset($bmw_list[0]->challan_no) && $bmw_list[0]->challan_no !='')
									{
										$cno = $bmw_list[0]->challan_no;
										$data = $this->db->query("SELECT * FROM `opd_bmw_signature` where challan_no = $cno")->row();
										if(!empty($data))
										{
											$sig = base_url().$data->upload_path.$data->bmw_signature; 
										?> 
										<img id="imagepreview" style="height: 100px;margin-top: -12px;"  class="userAvatarImage" src="<?=$sig;?>" alt="" />
										
									<?php } }?>
								</div>
								<div class="form-group col-md-4"></div>				
							</div>
						</div>
					</div>			
				</form>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/serverJS/serverAjaxCall.js?<?=time();?>" type="text/javascript"></script>

<?php if(isset($edit_data) && $edit_data !='') { ?>
<input type="hidden" id="plant_id">
<input type="hidden" id="work_id">
<input type="hidden" id="locations_id">
<script type="text/javascript">
	// var location_id_select2 = "<?=$edit_data->location_id;?>";
	// 	$.ajax({
	//     url : site_url+"admin/opd/BMWController/patientAjax",
	//     type : 'GET',
	//     data : {location_id_select2:location_id_select2},
	//     success : function(data) { 
	//         if(data && data !='' && data !='false'){
	//         	// console.log(data);
	//         	var data = JSON.parse(data);
	// 			$("#plant_id").val(data.plant_id);
	// 			$("#work_id").val(data.department_id);
	// 			$("#locations_id").val(data.location_id);
	// 			$('#siteList').val(data.site_id);
	// 			$('#siteList').change();
	//         }
	//     },
	//     error : function(request,error)
	//     {
	//         alert("Request: "+JSON.stringify(request));
	//     }
	// });
	
	
	
</script>	
<?php } ?>		

<script type="text/javascript">
	$('#tagsListSelect2').select2({
		placeholder:"Select Tags"
    });
    $('#medicineListSelect2').select2({
		placeholder:"Select Medicine"
    });  

	// $(document).on('click', '.addUsers', function(){
		// $('.newCreate').append('<div class="multiUser row col-md-12" style="padding-bottom: 40px;">'+$('.userCreate').html()+'</div>');
		// var length = $('.multiUser').length;
	// });
</script>
<script>
function loadElement()
{
	var rowCount = $('.ank_data_content').length+1;
	var htmlButton = '';
	if(rowCount != 1){
		htmlButton = '<td><a href="javascript:void(0);" class="addbutton" title="Add field"><img src="<?php echo base_url("assets/image_used/add-icon.png"); ?>" style="margin-left: 18px;"/></a>'
		+ '<a href="javascript:void(0);" class="deletebutton" title="Subtract field"><img src="<?php echo base_url("assets/image_used/remove-icon.png"); ?>" style="margin-left: 10px;width: 24px;"/></a></td> &nbsp;';
	}else{
		htmlButton = '<td><a href="javascript:void(0);" class="addbutton" title="Add field"><img src="<?php echo base_url("assets/image_used/add-icon.png"); ?> " style="margin-left: 18px;"/></a></td>';	
	}
	var content='<tr class="ank_data_content">'
					+'<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_yellow_kg[]" id="cat_no_yellow_kg" required="required" /></td>'
					+'<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_red_kg[]" id="cat_no_red_kg" required="required" /></td>'
					+'<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_blue_kg[]" id="cat_no_blue_kg" required /></div></td>'
					+'<td style="width: 75px;"><input class="form-control m-input" type="text" name="cat_no_black_kg[]" id="cat_no_black_kg" required /></td>'
					+'<td style="width: 100px;"><select class="form-control" id="plastic_waste" name="plastic_waste[]" required=""><option value="yes">Yes</option><option value="no">No</option></select></td>'
					+'<td style="width: 75px;"><input class="form-control m-input" type="text" name="received_qty_per_kg[]" id="received_qty_per_kg" required /></td>'
					+'<td style="width: 75px;"><input class="form-control m-input" type="text" name="total_kg[]" id="total_kg" required="required" /></td>'
					+'<td style="width: 100px;"><select class="form-control" id="waste_segragated" name="waste_segragated[]" required=""><option value="yes">Yes</option><option value="no">No</option></select></td>'
					//+'<td style="width: 200px;"><input class="form-control m-input" type="file" name="signature[]" id ="signature" /></td>'
					//+'<td></td>'
					+htmlButton;
				+'</tr>';
				
				$('#ank_table').append(content);
}
// $(document).ready(function(){	
	// loadElement();
// });

$(document).on('click', '.addbutton', function(){			
	loadElement();
});
	
$(document).on('click', '.deletebutton', function(){			
	$(this).closest('tr').remove();
});
</script>
<?php if(isset($edit_data->symptoms_injury)){ ?>
<script>
	$(document).ready(function(){
		//debugger;
			var sikness_ids = [<?php echo $edit_data->symptoms_injury ?>];
			$('#tagsListSelect2').val(sikness_ids);
			$('#tagsListSelect2').trigger('change');	
	
	});
</script>
<?php } ?>

