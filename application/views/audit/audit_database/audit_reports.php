<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>
<link rel="stylesheet" href="<?=site_url();?>assets/css/email/email.multiple.css">
<link rel="stylesheet" href="<?=site_url();?>assets/css/multiselect.css">
<style type="text/css">
	.Pending{
		color: orange;
	}
	.Approved{
		color:green;
	}
	.Rejected{
		color:red;
	}
</style>
<div class="m-content">

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Audit List
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<!--begin: Search Form -->
			<div class="row col-md-12" style="margin-top: 20px;">
		        <div class="col-md-6">
					<table class="table table-striped table-bordered table-hover" id="" style="width:30%">
		            <thead>
		               <tr>
		                  <th colspan="2">Sorting Panel
		                     <button class="btn default sorting_btn_table_notokaudit" style="float: right;line-height: 17px;">Apply</button>
		                  </th>
		               </tr>
		            </thead>
		            <tr>
		               <td>From Date:</td>
		               <td>
		                  <div class="form-group">
		                     <div class="col-md-12">
		                        <input class="form-control form-control-inline datepicker" size="16" type="text" id="datepicker_fromdate" name="fromdate" placeholder="Date" required="required" value="<?=$fromdate;?>" />
		                     </div>
		                  </div>
		               </td>
		            </tr>
		            <tr>
		               <td>To Date:</td>
		               <td>
		                  <div class="form-group">
		                     <div class="col-md-12">
		                        <input class="form-control form-control-inline date-picker" size="16" type="text" id="datepicker_todate" name="todate" placeholder="Date" required="required" value="<?=$todate;?>" />
		                     </div>
		                  </div>
		               </td>
		            </tr>
		            <tbody></tbody>
		         </table>
		     	</div>
		     	<div class="col-md-6">
			        <form class="m-form m-form--fit m-form--label-align-right" method="post" id="emailSendForm" enctype="multipart/form-data" novalidate>
			        	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
			           	<div class="col-md-12">
			                <!-- <div class="form-group m-form__group row">
			                   <label for="example-email-input" class="form-label">
			                   Email <span id="alert">(Separate each email address with a comma)</span>
			                   </label>
			                   <textarea name="email" class ="form-control"></textarea>
			                </div> -->
			                <div class="form-group m-form__group" id="selectUserDiv">
								<label for="example-text-input" class="form-label">
									User (To Send Mail) 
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
			            <div class="col-md-12" style="margin-top: 10px;">
			                <div class="form-group m-form__group row">
			                    <button type="Submit" class="btn btn-success">
			                        Submit
			                    </button>
			                </div>
			            </div>
			        </form>
			    </div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin: Datatable -->
		        <div id="filter_div" class="table-responsive">
		        	<!-- Filter -->
					<?php
						$passarg = array("load_type"=>"view","display_filters"=>"area,resource,checksheet");
						$this->load->view("layout/table_dropdown_filter",$passarg);
					?>
					<!-- end -->
		        	<div class="form-group">
	                	<span class="btn btn-blueButton resetFilter">Reset</span>
	            	</div>
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>
								<th>Audit Date</th>
								<th>Report pdf</th>
								<th>Checksheet Name</th>
								<th>Audited By</th>
								<th>Auditor Signature</th>
								<th>Audit Duration</th>
								<th>Approval Status</th>
								<th>NC Status</th>
							</tr>
						</thead>
						<tbody>
							<?php
							
								if(isset($audit_report_list) && $audit_report_list !=''){
									foreach ($audit_report_list as $key => $value) {
							?>
							<tr>
								<td><?=date("d M, Y",strtotime($value->audit_created_at));?> | <?=date("h:i A",strtotime($value->audit_created_at));?></td>
								<td>
		                        	<a href="<?=site_url('admin/audit/report/pdf');?>?audit_id=<?=$value->audit_id;?>&audit_unique_id=<?=$value->audit_unique_id;?>">Export PDF</a>
		                     	</td>
								<td><a href="<?=site_url();?>admin/audit/view/<?=$value->audit_unique_id;?>"  style="color: #1B7EBC;"><?=$value->checksheet_name;?></a></td>
								<td><?=$value->firstname." ".$value->lastname;?></td>
								<td>
									<?php if($value->auditor_signature){ ?>
										<img style="border: 1px solid black;" src="<?=$value->auditor_signature;?>" width="100" height="100">
									<?php } ?>
								</td>
								<td><?=$value->audit_duration;?></td>
								<?php 
								   if($value->approve_status == 0){
					                    $value->approve_status = "Pending";
					                }else if($value->approve_status == 1){
					                    $value->approve_status = "Approved";
					                }else{
					                    $value->approve_status = "Rejected";
					                }
					                ?>
								<td><strong class="<?=$value->approve_status;?>"><?=$value->approve_status;?></strong></td>
								<?php 
								     $audit_unique_id = $value->audit_unique_id;
								     $nc = $this->ChecksheetAuditModel->getNCStatus($audit_unique_id);

								        if($nc)
								      	{
		                                                           $status =  'Contains_NC';
		                                                           $NC_status = 'Rejected';
								      	 }
								      	else
								      	 {
								      	  $status = 'All Ok';
								      	  $NC_status = 'Approved';
								      	 }	
								      		?>
								<td><strong class="<?=$NC_status;?>"><?=$status;?></strong ></td>
							</tr>
							<?php
									}
								}
							?>
						</tbody>
					</table>
				</div>
				<!--end: Datatable -->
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
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
    		dom: 'Bfrtip',
	      	order: [],
	      	buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
	      });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/css/email/jquery.email.multiple.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/multiselect.js" type="text/javascript"></script>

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

    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
</script>
<script type="text/javascript">
   $('.sorting_btn_table_notokaudit').on('click',function(e){
       e.preventDefault();
       var fromdate = jQuery('input[name=fromdate').val();
       var todate = jQuery('input[name=todate]').val();

       if(fromdate !='' && todate !='')
       	{
         	$.ajax({
	            type: 'GET',
	            url: site_url+"admin/audit/webaudit/AuditReportController/audit_Report_Filter",
	            data : {fromdate:fromdate,todate:todate},
	            success: function (data)
	            {
	               $("#filter_div").html(data);
	            }
         	});
      	}
      	else{
           alert("Please Select Date");
      	}
   }); 


   $("form#emailSendForm").on("submit", function (e) {
   		e.preventDefault();
   		
   		if($('#userlist').val() != ''){
   			var csrf_token = '<?=$this->security->get_csrf_hash();?>';
   			var data_send = $("#emailSendForm").serialize();
    		data_send += '&csrf_token='+csrf_token;
   			$.ajax({
	            type: 'POST',
	            url: site_url+"admin/audit/webaudit/AuditReportController/SendAuditReport",
	            data : data_send,
	            success: function ()
	            {
	            	$('#userlist').prop('selected', false);
	            	$('#userlist').val('');
	            	$('#selectUserDiv ul li').removeClass('selected');
	            	$('input[type="checkbox"]').prop('checked', false);
	            	$('#selectUserDiv').find('.ms-options-wrap > button > span').html('Select User');
	               	alert('Email sent successfully!');
	               	location.reload();
	            }
	         });
   		}else{
   			alert('Please select user!');
   		}
   		
   });    
</script>

<?php
	$passarg = array("load_type"=>"script","area_field"=>3,"resource_field"=>4,"checksheet_field"=>2);
	$this->load->view("layout/table_dropdown_filter",$passarg);
?>