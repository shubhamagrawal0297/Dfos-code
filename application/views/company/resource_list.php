<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	button.deleteAllBtn{
		float: right;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
                        <?=$company_data->company_name;?> / <?=(!empty($resource_type) && $resource_type == 'active' ? 'Active' : 'Deleted');?> locations
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<div class="table-responsive">
				<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>     
	                        <th title="Field #2">
								S.No
							</th>
							<th title="Field #2">
								Location Name
							</th>
							<th title="Field #3">
								Table Name
							</th>
							<?php if($resource_type == 'active') : ?>
								<th> Last Active </th>
							<?php endif; ?>
							<th>
								<?php if($resource_type == 'active') {
									echo "CreatedAt";
								}else{
									echo "DeletedAt";
								} ?>
							</th>
							<th>
								Action
							</th>
							<?php if($resource_type == 'deleted') : ?>
								<th><input type="checkbox" id="select_all" name="select_all" value="1"><label for="select_all">&nbsp;Select All</label>&nbsp;&nbsp;Delete Selected</th>
							<?php endif; ?>
						</tr>
					</thead>
					<tbody>
						<?php
							if($location_list !=''){
								$j = 0;
								foreach ($location_list as $key => $row) {
									$j++;
									$tablename = "plc_floattable_".$row->location_id;
						?>
						<tr>   
	                        <td>
	                        	<?=$j;?>
	                        </td>
							<td>
								<?=$row->location_name;?>
							</td>
							<td>
								<?=$tablename;?>
							</td>
							<?php if($resource_type == 'active') : ?>
							<td>
								<?php
									$last_sheen = array(); 
									if($this->db->table_exists($tablename)){
										$last_sheen = $this->db->query("SELECT created_at FROM ".$tablename." ORDER BY created_at DESC LIMIT 1")->row(); 
									} ?> 
									<?=(!empty($last_sheen) ? $last_sheen->created_at : '');?>
							</td>
							<?php endif; ?>
							<td>
								<?php if($resource_type == 'active') {
									echo date("d,M,Y",strtotime($row->created_at));
								}else{
									echo date("d,M,Y",strtotime($row->deleted_at));
								} ?>
							</td>
							<td>
								<?php if($resource_type == 'deleted') : ?>
									<a class="btn action_btn" href="<?=site_url();?>admin/company/CompanyController/deleteResources/<?=$row->location_id;?>?company_id=<?=$company_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
								<?php endif; ?>

								<?php if($resource_type == 'active') : ?>
									<a class="btn action_btn" href="<?=site_url();?>admin/company/CompanyController/updateResourceStatus/<?=$row->location_id;?>?company_id=<?=$company_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
								<?php endif; ?>
							</td>
							<?php if($resource_type == 'deleted') : ?>
							<td>
								<input type="checkbox" class="resource_checked" value="<?=$row->location_id;?>" name="resource_id[]" >
							</td>
							<?php endif; ?>
						</tr>
						<?php
								}
							}
						?>
					</tbody>
				</table>
			</div>
			<!--end: Datatable -->
			<?php if($resource_type == 'deleted') : ?>

			<div class="mt-2">
				<span style="margin-top: 16px;color: red;">Note : Data recovery is not Possible after Deletion of selected resources in any case.</span>
				<button class="btn btn-blueButton deleteAllBtn">Delete Resources</button>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        "drawCallback": function( settings ) {
            $(".company_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#select_all').change(function(){
    	if(this.checked){
    		$(".resource_checked").attr('checked', this.checked);
    	}else{
    		$(".resource_checked").attr('checked', false);
    	}
	});
	$(".deleteAllBtn").on("click", function(){
		var confirm_action = confirm('Are you sure want to delete?');
		if(confirm_action){
			var deleteStatus = false;
			var resource_ids = [];
			$('input[name="resource_id[]"]:checked').each(function() {
			   resource_ids.push(this.value);
			   deleteStatus = true;
			});
			if(deleteStatus == true){
				$.ajax({
		            type: 'get',
		            url: site_url+"admin/company/CompanyController/deleteMultipleResources",
		            data: {resource_ids:resource_ids},
		            success: function (data) {
		            	location.reload();
		            }
		        });
			}else{
				alert('Please select checkbox to delete Resource!');
			}
		}
	});
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
