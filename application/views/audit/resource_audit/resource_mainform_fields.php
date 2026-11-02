<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
	.m-select2{
		width: 100%;
	}
	.infoIcon{
		font-size: 18px;
	    float: right;
	    cursor: pointer;
	}
</style>
<style type="text/css">
	.question-div {	
	    width: 100%;	
	    box-shadow: 1px 1px 4px 0px;	
	    padding: 15px;	
	    border-radius: 6px;	
	    margin-bottom: 15px;
	}	
	.section-div{	
		box-shadow: 1px 0px 2px 1px black;	
    	padding-bottom: 10px;	
    	margin-bottom: 10px;	
	}
	.sectionQuestions{
		/*border:1px solid lightgrey;*/
		margin: 10px;
		padding: 5px;
		border-radius: 5px;
		padding-top: 15px;
	}
	.section-name{
		/*background: lightgrey;*/
		color: #FFFFFF;
		background: rgb(56 97 176);
	    margin-bottom: 10px;
	    padding: 5px;
	    padding-top: 8px;
	}
	.RadioDiv{
		width: 100%;
	}
	.RadioDiv > div > label{
		float: left;font-size: 15px;
	}
	.RadioDiv > div > input{
		height: 20px;width: 20px;margin-left: 4px;
	}
	.icon-flag{
		background: lightgrey;
	    padding: 0 10px;
	    border: 1px solid lightgrey;
	    font-size: 14px;
	    border-radius: 5px;
	    cursor: pointer;
	    margin-left: 5px;
	    line-height: 30px;
	    padding-top: 5px;
	}
	.question-flags-icons{
		margin-top: 10px;
    	margin-left: 10px;
    	display: inline-flex;
    	width: 100%;
	}
	.active-icon{
		background: #f00a1d;
		border: 1px solid #f00a1d;
		color:#fff;	
	}
	.range_sliderdiv {
	    min-height: 20px;
	    padding: 19px;
	    margin-bottom: 20px;
	    background-color: #f5f5f5;
	    border: 1px solid #e3e3e3;
	    border-radius: 4px;
	    -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
	    box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
	}
	.slider.slider-horizontal{
		width: 100%;
	}
	.tooltip{
		opacity: 1;
	}
	.m-signature-pad--body canvas {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        height: 250px;
        border: 2px solid #CCCCCC;
    }
    .material-qtylabel{
    	font-weight: bold;
	    margin-bottom: -5px;
	    font-size: 14px;
    }
    .DynamicSelect{	
    	width: 100%;	
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;" >
                    <h3 class="m-portlet__head-text">
                        <?=!empty($location) ? $location->location_name : '';?>
                    </h3>
                    <a href="<?=site_url('admin/dashboard/audit');?>" class="btn btn-blueButton mt-3" style="float: right;" >Back</a>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
	        <?php $this->load->view("layout/flash_messages"); ?>
	        <form class="m-form m-form--fit m-form--label-align-right" method="post" id="fvfAuditForm" action="<?=site_url('admin/audit/resource_audit/ResourceAuditWebController/store_audit')?>" novalidate="novalidate">
				<input type="hidden" id="csrf_token_id" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	          	<input type="hidden" name="location_id" value="<?=!empty($location) ? $location->location_id : 0;?>">
	          	<input type="hidden" name="id" value="<?=$edit_data->id ?? 0;?>" >

	          	<div class="col-md-12">
	              	<div class="section-div mt-4">
		                <div class="section-name ">
		                  	<label class="form-label">
		                    	<strong><i class="fa fa-circle"></i>&nbsp;&nbsp;Work Orders </strong>
		                  	</label>
		                </div>
		                <div class="sectionQuestions row" id="sectionQuestionId2">
		                  	<div class="col-md-12">
		                    	<div class="form-group m-form__group row">
		                      		<div class="question-div">
		                        		<div class="question-name">
		                          			<label class="form-label" style="width: 100%;text-align: left;"><strong>1:&nbsp;Job Order No</strong></label>
		                        		</div>
		                        		<div class="question-ans-options ml-3">
				                          	<input type="number" name="job_number" value="<?=$edit_data->job_number ?? 0;?>" class="form-control" required="" aria-required="true">
				                        </div>
		                      		</div>
		                    	</div>
		                  	</div>
		                  	<div class="col-md-12">
		                    	<div class="form-group m-form__group row">
		                      		<div class="question-div">
		                        		<div class="question-name">
		                          			<label class="form-label" style="width: 100%;text-align: left;"><strong>2:&nbsp;Material Code</strong></label>
		                        		</div>
		                        		<div class="question-ans-options ml-3">
		                          			<input type="text" name="material_code" value="<?=$edit_data->material_code ?? '';?>" class="form-control" required="" aria-required="true">
		                        		</div>
		                      		</div>
		                    	</div>
		                  	</div>
			                <div class="col-md-12">
			                    <div class="form-group m-form__group row">
			                      	<div class="question-div">
			                        	<div class="question-name">
			                          		<label class="form-label" style="width: 100%;text-align: left;"><strong>3:&nbsp;Batch ID</strong></label>
			                        	</div>
			                        	<div class="question-ans-options ml-3">
			                          		<input type="text" name="batch_id" value="<?=$edit_data->batch_id ?? '';?>" class="form-control" required="" aria-required="true">
			                        	</div>
			                      	</div>
			                    </div>
			                </div>
		                  	<div class="col-md-12">
		                    	<div class="form-group m-form__group row">
		                      		<div class="question-div">
		                        		<div class="question-name">
		                          			<label class="form-label" style="width: 100%;text-align: left;"><strong>4:&nbsp;Die Set Point (mm)</strong></label>
		                        		</div>
		                        		<div class="question-ans-options ml-3">
		                          			<input type="number" name="die_set_point" value="<?=$edit_data->die_set_point ?? 0;?>" class="form-control" required="" aria-required="true">
		                        		</div>
		                      		</div>
		                    	</div>
		                  	</div>
			                <div class="col-md-12">
			                    <div class="form-group m-form__group row">
			                      	<div class="question-div">
			                        	<div class="question-name">
			                          		<label class="form-label" style="width: 100%;text-align: left;"><strong>5:&nbsp;Max Dia Limit (mm)</strong></label>
			                        	</div>
			                        	<div class="question-ans-options ml-3">
			                          		<input type="number" name="max_dia_limit" value="<?=$edit_data->max_dia_limit ?? 0;?>" class="form-control" required="" aria-required="true">
			                        	</div>
			                      	</div>
			                    </div>
			                </div>
			                <div class="col-md-12">
			                    <div class="form-group m-form__group row">
			                      	<div class="question-div">
			                        	<div class="question-name">
			                          		<label class="form-label" style="width: 100%;text-align: left;"><strong>6:&nbsp;Min Dia Limit (mm)</strong></label>
			                        	</div>
			                        	<div class="question-ans-options ml-3">
			                          		<input type="number" name="min_dia_limit" value="<?=$edit_data->min_dia_limit ?? 0;?>" class="form-control" required="" aria-required="true">
			                        	</div>
			                      	</div>
			                    </div>
			                </div>
		                  	<div class="col-md-12">
		                    	<div class="form-group m-form__group row">
		                      		<div class="question-div">
		                        		<div class="question-name">
		                          			<label class="form-label" style="width: 100%;text-align: left;"><strong>7:&nbsp;Operator Name / ID</strong></label>
		                        		</div>
		                        		<div class="question-ans-options ml-3">
		                          			<input type="text" name="operator_name" value="<?=$edit_data->operator_name ?? '';?>" class="form-control" required="" aria-required="true">
		                        		</div>
		                      		</div>
		                    	</div>
		                  	</div>
			                <div class="col-md-12">
			                    <div class="form-group m-form__group row">
			                      	<div class="question-div">
			                        	<div class="question-name">
			                          		<label class="form-label" style="width: 100%;text-align: left;"><strong>8:&nbsp;Remark</strong></label>
			                        	</div>
			                        	<div class="question-ans-options ml-3">
			                          		<input type="text" name="remark" value="<?=$edit_data->remark ?? '';?>" class="form-control" required="" aria-required="true">
			                        	</div>
			                      	</div>
			                    </div>
			                </div>
			            </div>
		                <!-- Repeat Question -->
		                <!-- End -->
		            </div>
            	</div>
	            <div class="m-portlet__foot m-portlet__foot--fit" style="margin-top: 2%;">
	              	<div class="m-form__actions">
	                	<div class="row">
	                  		<div class="col-10">
	                    		<button type="Submit" class="btn m-btn--pill btn-primary btn-lg m-btn m-btn--custom"> Submit </button>
	                    		<a href="<?=site_url('admin/dashboard/audit');?>" class="btn m-btn--pill btn-secondary btn-lg m-btn m-btn--custom m-btn--label-accent"> Cancel </a>
	                  		</div>
	                	</div>
	              	</div>
	            </div>
	      	</form>
	    </div>
    </div>
    <div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<div class="table-responsive">
				<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr> 
							<th>Id</th>
	                        <th title="Field #2">Location</th>
							<th title="Field #2">Job Number</th>
							<th title="Field #3">Material Code</th>
							<th>Batch ID</th>
							<th>Die Set Point (mm)</th>
							<th>Max Dia Limit (mm)</th>
							<th>Min Dia Limit (mm)</th>
							<th>Operator Name / ID</th>
							<th>Remark</th>
							<th title="Field #4">Created At</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(!empty($datalist) && count($datalist) > 0){
								foreach ($datalist as $key => $row) {
									$locationn = $this->Sitefunction->getIdWiseData("locations","location_id",$row->location_id);
						?>
						<tr> 
							<td><?=$key + 1;?></td>
							<td><?=!empty($locationn) ? $locationn->location_name : '';?></td>
							<td><?=$row->job_number ?? 0;?></td>
							<td><?=$row->material_code ?? '';?></td>
							<td><?=$row->batch_id ?? '';?></td>
							<td><?=$row->die_set_point ?? 0;?></td>
							<td><?=$row->max_dia_limit ?? 0;?></td>
							<td><?=$row->min_dia_limit ?? 0;?></td>
							<td><?=$row->operator_name ?? '';?></td>
							<td><?=$row->remark ?? '';?></td>
							<td><?=$row->created_at;?></td>
							<td>
								<a class="btn action_btn" href="<?=site_url('admin/web/resource/audit/fields/');?><?=$location_id;?>?question_id=<?=$row->id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
								<a class="btn action_btn" href="<?=site_url('admin/audit/resource_audit/ResourceAuditWebController/delete_audit');?>?id=<?=$row->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
							</td>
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
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>
