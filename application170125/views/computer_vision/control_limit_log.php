<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide">
                        <i class="la la-gear"></i>
                    </span>
                    <h3 class="m-portlet__head-text">
					 	<?=(!empty($tag) ? $tag->tag_type.'/' : '');?>Control Limit LogList
                    </h3>
                </div>
            </div>
            <a class="btn btn-blueButton" href="<?=site_url('admin/resource_allocation/lists');?>/<?=$resource_id;?>" style="float: right; margin-top: 15px;" >Back</a>
        </div>
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <div class="table-responsive">
				<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
					 <thead>
	                    <tr>
	                        <th title="Field #4">#</th>
							<th>User</th>
							<th>Tag</th>
	                        <th>Min</th>
	                        <th>Max</th>
	                        <th>Control Limit 1</th>
	                        <th>Control Limit 2</th>
	                        <th>Control Limit 3</th>
							<th title="Field #2">
	                            Date
	                        </th>
	                    </tr>
	                </thead>
					<tbody>
	                   	<?php if(!empty($history_list)) : $i_count = 0; ?>
	                   		<?php foreach ($history_list as $key => $row) : ?>
	                   			<?php 
	                   				$i_count++;
	                   				$username = "";
	                   				$user = $this->Sitefunction->getIdWiseData("users","user_id",$row->user_id);
	                   				if(!empty($user)){
	                   					$username = $user->firstname.' '.$user->lastname;
	                   				}

	                   			?>
	                   			<tr>
	                   				<td><?=$i_count;?></td>
	                   				<td><?=$username;?></td>
	                   				<td><?=(!empty($tag) ? $tag->tag_id : '');?></td>
	                   				<td><?=(!empty($row->limit1) ? $row->limit1 : 0);?></td>
	                   				<td><?=(!empty($row->limit2) ? $row->limit2 : 0);?></td>
	                   				<td><?=(!empty($row->limit3) ? $row->limit3 : 0);?></td>
	                   				<td><?=(!empty($row->limit4) ? $row->limit4 : 0);?></td>
	                   				<td><?=(!empty($row->limit5) ? $row->limit5 : 0);?></td>
	                   				<td><?=$row->created_at;?></td>
	                   			</tr>
	                   		<?php endforeach; ?>
	               		<?php endif;?>
	                </tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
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