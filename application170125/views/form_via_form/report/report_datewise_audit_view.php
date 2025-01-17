<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$ok_count = $not_ok_count = $no_count = $all_count = 0;
$row_arr = array();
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
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="width:100%;">
					<h3 class="m-portlet__head-text"> Daily Audit Report</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-2">
					<label>Select Date</label>
					<input class="form-control form-control-inline" value="<?=date('m-Y');?>" type="text" id="datepicker_fromdate" name="fromdate" placeholder="From Date" />
				</div>
				<div class="col-md-2">
					<button class="btn default applydatefilter mt-4">Apply</button>
				</div>
			</div>

			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <div id="filter_div"> 
				<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
							<th>
								Section
							</th>
							<th>
								Question
							</th>
							<?php foreach($date_list as $key => $date) {
								$row_arr[$key] = (object) array("date"=>$date,"ok_count"=>0,"not_ok"=>0);
							?>
							   <th><?=date("d/m/Y",strtotime($date));?></th>
							<?php 	} ?>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Area</strong></td>
							<td></td>
							<?php foreach($date_list as $date) { 
								if(is_array($result[$date])){ 
									$date_data = $result[$date]; 
									$array_arg = array("area_id"=>$date_data['area_id']);
									$infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
									?>									
									<td><?=$infra_data->area_name;?></td>
									<?php } else{  ?>
							   <td></td>
							<?php }} ?>
					</tr>
					<tr>
						<td><strong>Resource</strong></td>
						<td></td>
						<?php foreach($date_list as $date) { 
							if(is_array($result[$date])){ 
								$date_data = $result[$date]; 
								$array_arg = array("resource_id"=>$date_data['resource_id']);
								$infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
								?>
								
								<td><?=$infra_data->resource_name;?></td>
								<?php } else{  ?>
						   <td></td>
						<?php }} ?>
					</tr>
					<?php 
					// echo "<pre>";print_r($result);
					foreach ($all_question as $qkey => $value) { ?>
					<tr>
						<td>
							<?=$value->fvf_section_name;?>
                        </td>
						<td><?=$value->fvf_main_field_name;?></td>
						<?php foreach($date_list as $kkay => $date) { 
							if(is_array($result[$date])){ 
								$date_data = $result[$date]['answers'];
								$key = array_search($value->fvf_main_field_id, array_column($date_data, 'fvf_main_field_id'));
								$fvf_main_field_id = $date_data[$key]['fvf_main_field_id'] ?? "";
								$answer_data = "";
								if(isset($key) && $key >= 0 && $fvf_main_field_id == $value->fvf_main_field_id){
									$answer_data = $date_data[$key]['answer'] ?? "";
								}
								$bkc = "";
								$fc = "";
								if($answer_data == 'ok'){
									$bkc = "background-color: #008000;";
									$fc = "color: #FFFFFF;";
									$row_arr[$kkay]->ok_count = $row_arr[$kkay]->ok_count + 1; 
									$all_count = $all_count + 1;
								}
								if($answer_data == 'Not Ok'){
									$bkc = "background-color: #ff0000;";
									$fc = "color: #FFFFFF;";
									$row_arr[$kkay]->not_ok = $row_arr[$kkay]->not_ok + 1; 
									$all_count = $all_count + 1;
								}
								$ok_count = $ok_count + ($answer_data == 'ok' ? 1 : 0);
								$not_ok_count = $not_ok_count + ($answer_data == 'Not Ok' ? 1 : 0);
								$no_count = $no_count + (is_numeric($answer_data) ? 1 : 0);
								// $all_count =  $all_count + ($answer_data != '' ? 1 : 0);
									?>
								<td style="<?=$bkc;?> <?=$fc;?>"><?=$answer_data;?></td>
								<?php } else{  ?>
						   <td></td>
						<?php }} ?>
					</tr>
					<?php } ?>
				
					<tr>
						<td><strong>Audited By</strong></td>
						<td></td>
						<?php foreach($date_list as $date) { 
							if(is_array($result[$date])){ 
								$date_data = $result[$date]; ?>
								
								<td><?=$date_data['audited_by'];?></td>
								<?php } else{  ?>
						   <td></td>
						<?php }} ?>
					</tr>
					<tr>
						<td><strong>Total OK Count</strong></td>
						<td></td>
						<?php foreach ($row_arr as $key => $value) { ?>
							<td><strong><?=$value->ok_count ?? 0;?></strong></td>
						<?php } ?>
					</tr>
					<tr>
						<td><strong>Total Not Ok Count</strong></td>
						<td></td>
						<?php foreach ($row_arr as $key => $value) { ?>
							<td><strong><?=$value->not_ok ?? 0;?></strong></td>
						<?php } ?>
					</tr>
					<tr>
						<td><strong>Total </strong></td>
						<td><strong><?=$all_count;?></strong></td>
						<!-- <td><strong><?=count($all_question);?></strong></td> -->
						<?php foreach ($row_arr as $key => $value) { ?>
							<td>-</td>
						<?php } ?>
					</tr>
					<!-- <tr>
						<td><strong>All Count</strong></td>
						<td><strong><?=$all_count;?></strong></td>
						<td><strong>Ok Count</strong></td>
						<td><strong><?=$ok_count;?></strong></td>
						<td><strong>Not Ok Count</strong></td>
						<td><strong><?=$not_ok_count;?></strong></td>
						<td><strong>No Count</strong></td>
						<td><strong><?=$no_count;?></strong></td>
						<?php for ($i=0; $i < (count($date_list) - 6); $i++) { ?>
							<td></td>
						<?php } ?>
					</tr> -->
					</tbody>
				</table>

				

			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Remark
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="consumption_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
				    $('#sample_1').dataTable({
				    	paging:false,
				    	dom: 'Bfrtip',
				        order: [],
				        "drawCallback": function( settings ) {
				            $(".audit_date_cls").datepicker();
				        },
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
    $("#sample_1").on("click", ".consumption_btn", function(){
        var fvf_main_audit_id = $(this).attr("rel");
        if(fvf_main_audit_id){
            $.ajax({
                type:'get',
                url: site_url+'admin/form_via_form/FormViaFormReportController/remarkView',
                data: { fvf_main_audit_id:fvf_main_audit_id },
                success:function(response){
                    $(".consumption_div").html(response);
                    $('#consumption_model').modal('toggle');
                }
            });
        }
    });
    var d = new Date();
    $('#datepicker_fromdate').datepicker({
        format: 'mm-yyyy',
        viewMode: "months", 
    	minViewMode: "months",
    	endDate: "0m",
    	defaultDate: new Date(d.getYear(),d.getMonth()),
    });

    $('.applydatefilter').on('click',function(e){
    	$('#sample_1').DataTable().destroy();
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		if(!fromdate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'get',
			url: site_url+"admin/formviaform/report/datewise/view/<?=$fvf_main_form_id; ?>",
			data : {fromdate:fromdate},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>