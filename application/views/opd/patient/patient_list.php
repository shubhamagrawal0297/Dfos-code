<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<!-- <div class="row">
				<div class="col-md-6 text-right">
					<h5 class="mt-2">Search patient</h5>
				</div>
				<div class="col-md-6" style="display:inline-flex;">
					<div class="form-group" style="width:200px;" >
						<input type="text"  class="form-control m-input" name="" placeholder="Enter Employee Id or Employee Name" >
					</div>
					&nbsp;
					<div class="form-group">
						<button class="btn btn-blueButton">Search Patient</button>
					</div>
					<div class="form-group" style="margin-left: 4px;" >
						<button class="btn btn-blueButton">View all Patients</button>
					</div>
				</div>
			</div> -->
			<div class="row">
				<div class="col-md-3">
					<div class="datefilter row mb-3">
						<div class="col-md-3">
							<h5>Patients</h5>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<input type="text"  class="form-control m-input" id="filter_value" name="filter_value" placeholder="Enter Employee Id or Employee Name" >
				</div>
				<div class="col-md-3 text-right" style="display:inline-flex;">
					<a href="javascript:void(0)" class="btn btn-blueButton btnFilterApply" style="margin-bottom: 4px;" >Search Patient</a>
					<a href="javascript:void(0)" class="btn btn-blueButton btnViewAll" style="margin-bottom: 4px;margin-left: 5px;" >View all Patients</a>
				</div>
				<div class="col-md-2">
					<div class="" style="text-align: right;">
						<a class="btn btn-blueButton" href="<?=site_url('admin/opd/setting');?>?active_tab=employee">Add New Patient</a>
					</div>
				</div>
			</div>
			
			
			<div id="filter_div" class="table-responsive">
				<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
					<thead>
						<tr>
							<th>Action</th>
							<th>Employee ID</th>
							<th>Patient Name</th>
							<th>Visit Date Time</th>
						</tr>
					</thead>
					<tbody>
						<?php if(!empty($patient_list) && $patient_list != false) : ?>
							<?php foreach ($patient_list as $key => $row) : ?>
								<tr>
									<td>
										<a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/opd/OPDDashboardController/empVisitDelete/<?=$row->employee_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
										<a class="btn action_btn" title="View" href="<?=site_url();?>/admin/opd/employee/visit/<?=$row->employee_id;?>"><i class="fa fa-eye deleteIcon"></i></a>
									</td>
									<td><?=$row->employee_id_no;?></td>
									<td><?=$row->firstname;?> <?=$row->lastname;?></td>
									<td><?=$row->created_at;?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
    $(document).on('click', '.btnViewAll',function(){
        $.ajax({
            url : site_url+"admin/opd/OPDDashboardController/PatientFilter",
            type : 'GET',
            success : function(data) { 
                $('#filter_div').html(data);
            }
        });
    });
    $(document).on('click', '.btnFilterApply', function(){
    	var filter_val = $('#filter_value').val();
    	if(filter_val != ''){
    		$.ajax({
	            url : site_url+"admin/opd/OPDDashboardController/PatientFilter",
	            type : 'GET',
	            data:{search_val:filter_val},
	            success : function(data) { 
	                $('#filter_div').html(data);
	            }
        	});
    	}

    });
</script>

