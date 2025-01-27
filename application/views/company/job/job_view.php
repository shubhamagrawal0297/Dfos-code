<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<div class="m-content">

	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                
            </div>
        </div>
    </div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<br>
            <div class="m-portlet__head-caption row" style="display:flex;">
            	<div class="col-md-6">
                	<div class="m-portlet__head-title">
                		<span class="m-portlet__head-icon m--hide">
	                        <i class="la la-gear"></i>
	                    </span>
	                    <h3 class="m-portlet__head-text">
	                        Job ID#<strong><?=$job_id;?></strong>
	                    </h3>
                	</div>
                </div>
                <div class="col-md-6 text-right">
                    <a class="btn btn-default" href="<?=$_SERVER['HTTP_REFERER'];?>"><i class="fa fa-arrow-circle-up"></i>Back</a>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<div class="table-responsive">
				<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
		        			<th>Id</th>
		        			<th>Job Id</th>
		        			<th>Created At</th>
		        			<th>Status</th>
		        		</tr>
					</thead>
					<tbody>
						<?php 
						if(!empty($jobList) && $jobList != false){
	            			foreach ($jobList as $lkey => $lrow) { ?>
	            				<tr>
	            					<td><?=$lrow->id;?></td>
	            					<td><?=$lrow->job_id;?></td>
	            					<td><?=$lrow->created_at;?></td>
	            					<td>
	            						<?php if(!empty($lrow->log_status) && $lrow->log_status == '1') { ?>
	            							<label class="m--font-success">Success</label>
	            						<?php }else{ ?>
	            							<label class="m--font-danger">Failed</label>
	            						<?php }?>
	            					</td>
	            				</tr>
	            				
	            			<?php }
	            		}
	            		?>
					</tbody>
				</table>
			</div>
			<!--end: Datatable -->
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
</script>
