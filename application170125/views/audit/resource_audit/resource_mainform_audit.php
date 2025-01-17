<?php 
	$this->load->view("layout/header");
	$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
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
	#sample_1 tbody td{
        max-width: 750px !important; 
        min-width: 120px !important;
        white-space: normal;
        padding: 2px 3px !important;
    }
    #sample_1 thead th{
        max-width: 750px !important; 
        min-width: 120px !important;
        white-space: normal;
    }
    #sample_1 tbody td#smllcol{
        max-width: 750px !important; 
        min-width: 50px !important;
        white-space: normal;
        padding: 2px 3px !important;
    }
    #sample_1 thead th#smllcol{
        max-width: 750px !important; 
        min-width: 50px !important;
        white-space: normal;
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
        <div class="m-portlet__body pt-2">
        	<div class="datefilter row">
        		<div class="col-md-10"></div>
				<div class="col-md-2">
					<div class='input-group date' id='datefilter'>
						<input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('m/d/Y',strtotime($fromdate)) : date('m/d/Y') );?>" readonly  placeholder="MM/DD/YYYY"/>
						<span class="input-group-addon">
							<i class="la la-calendar"></i>
						</span>
					</div>
				</div>
			</div>
			<!--begin: Datatable -->
			<div class="table-responsive" id="filter_div">
				<table id="sample_1" class="table table-bordered display nowrap" style="width:100%">
					<thead>
						<tr> 
							<th id="smllcol">Id</th>
	                        <th>Machine</th>
	                        <th>Start Time</th>
	                        <th>End Time</th>
	                        <!-- <th>Tag</th> -->
	                        <th id="smllcol">Production</th>
							<!-- <th>Job Number</th> -->
							<!-- <th>Material Code</th> -->
							<th>Batch ID</th>
							<!-- <th>Die Set Point (mm)</th> -->
							<!-- <th>Max Dia Limit (mm)</th> -->
							<!-- <th>Min Dia Limit (mm)</th> -->
							<!-- <th>Operator Name / ID</th> -->
							<!-- <th>Remark</th> -->
							<!-- <th title="Field #4">Created At</th> -->
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(!empty($datalist) && count($datalist) > 0){
								foreach ($datalist as $key => $row) {
									$locationn = $this->Sitefunction->getIdWiseData("locations","location_id",$row->resource_id);
									$tagdata = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$row->tag_id);
									$tagname = !empty($tagdata) ? $row->tag_id.' - '.$tagdata->tag_type : '';

						?>
						<tr> 
							<td id="smllcol">
								<?=$key + 1;?>
								<input type="hidden" name="id" value="<?=$row->id ?? 0;?>">
								<input type="hidden" name="seq_id" value="<?=$row->seq_id ?? 0;?>">
								<input type="hidden" name="tag_id" value="<?=$row->tag_id ?? 0;?>">
								<input type="hidden" name="resource_id" value="<?=$row->resource_id ?? 0;?>">
							</td>
							<td><?=!empty($locationn) ? $locationn->location_name : '';?></td>
							<td><?=$row->start_time;?></td>
							<td><?=$row->end_time;?></td>
							<!-- <td><?=$tagname ?? $row->tag_id;?></td> -->
							<td id="smllcol" align="right"><?=$row->tag_value ?? 0;?></td>
							<!-- <td>
								<input type="number" class="form-control m-input" value="<?=$row->job_number ?? 0;?>" name="job_number" readonly >
							</td>
							<td>
								<input type="text" class="form-control m-input" value="<?=$row->material_code ?? '';?>" name="material_code" readonly >
							</td> -->
							<td>
								<input type="text" class="form-control m-input" value="<?=$row->batch_id ?? '';?>" name="batch_id" readonly >
							</td>
							<!-- <td>
								<input type="number" class="form-control m-input" value="<?=$row->die_set_point ?? 0;?>" name="die_set_point" readonly >
							</td>
							<td>
								<input type="number" class="form-control m-input" value="<?=$row->max_dia_limit ?? 0;?>" name="max_dia_limit" readonly >
							</td>
							<td>
								<input type="number" class="form-control m-input" value="<?=$row->min_dia_limit ?? 0;?>" name="min_dia_limit" readonly >	
							</td>
							<td>
								<input type="text" class="form-control m-input" value="<?=$row->operator_name ?? '';?>" name="operator_name" readonly >
							</td>
							<td>
								<input type="text" class="form-control m-input" value="<?=$row->remark ?? '';?>" name="remark" readonly >
							</td>
							<td><?=$row->start_time;?></td> -->
							<td>
								<a class="btn action_btn editbtn" title="edit" href="javascript:void(0)"><i class="flaticon-edit editIcon" ></i></a>
								<a class="btn action_btn delbtn" title="Update" href="javascript:void(0)"><i class="flaticon-paper-plane editIcon" ></i></a>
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
        "bInfo" : false,
	    "paging": false,
	    "ordering": false,
    });
    $('#datefilter').datepicker({
    	'dateFormat': 'dd-mm-yy',
    	todayBtn: "linked",
    	clearBtn: true,
        todayHighlight: true,
        orientation: "bottom right",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    }).change(filterReport);

    jQuery('.delbtn').on('click', function() {
    	$form = $("<form></form>");
	    var $row = jQuery(this).closest('tr').clone();
	    var $columns = $row.find('td > input');
	    $form.append($columns);
	    var $currrow = jQuery(this).closest('tr');
	    var $currcolumns = $currrow.find('td > input');
	    // $columns.addClass('row-highlight');
	    /*jQuery.each($columns, function(i, item) {
	    	$form.append(item);
	    });*/
	   	$.ajax({
	   		url:site_url+"/admin/audit/resource_audit/ResourceAuditWebController/updateRecord",
	   		type:"get",
	   		data: $form.serialize(),
	   		success:function(response){
	   			var data_response = JSON.parse(response);
	   			if(data_response != '[]' && data_response.status == 'success'){
	   				alert(data_response.message);
	   				$currcolumns.attr('readonly', 'readonly');
	   			}else if(data_response != '[]' && data_response.status == 'error'){
	   				alert(data_response.message);
	   			}else{

	   			}
	   		}
	   	});
	});
	// jQuery('.editbtn').on('click', function() {
	jQuery('.editbtn').on('click', function (){
		var $row = jQuery(this).closest('tr');
	    var $columns = $row.find('td > input');
	    $columns.removeAttr('readonly');

	    // $("input").attr("disabled", true);
	});

	function filterReport(){
		var fromdate = $('input[name=formdate').val();
		var resource_id = "<?=$location_id;?>";
		if(resource_id) {
			$.ajax({
				type: 'get',
				url: site_url+"/admin/audit/resource_audit/ResourceAuditWebController/filterResourceAudit",
				data : {location_id:resource_id,fromdate:fromdate},
				success: function (data){
					$("#filter_div").html(data);
				}
			});
		}
		
	}

</script>
