<?php 
	$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
	$this->load->view("layout/header");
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
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
	.editAnswer
	{
		text-decoration: underline;
		cursor: pointer;
	}
	table.dataTable thead th, table.dataTable thead td {
	    padding: 10px 18px;
	    border-bottom: 1px solid #111;
	    background: #1e3e9e;
	    color: #fff;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Process Report</strong>
				<a href="<?=site_url();?>admin/formviaform/report/detailed/forms" style="float: right;margin-top: -7px;" class="btn btn-secondary mb-2 ml-0">BACK</a>
			</div>
			<div class="AuditView">
				<div class="AuditData row">
					<div class="col-md-12">
						<style type="text/css">
							.borderremove {
								border-left: 0 !important;
								border-right: 0  !important;
							}
							.questiontd{
								background: green;
								color: white;
							}
						</style>
						<div class="datefilter row mb-3">
							<div class="col-md-2">
								<label>Fromdate</label>
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate ? $fromdate : "";?>" placeholder="From Date" />
							</div>
							<div class="col-md-2">
								<label>Todate</label>
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate ? $todate : "";?>" placeholder="To Date" />
							</div>
							<div class="col-md-2">
								<button class="btn default applydatefilter mt-4" onclick="ajaxTableLoad()">Apply</button>
							</div>
							
							<?php if(in_array($user_role, array(5)) || in_array($user_role, array(2))):?>
							<div class="col-md-4">
								<label>Users</label>
								<select class="form-control m-input m-select2 DynamicSelect" id="user_ids" multiple="">
									<?php if(!empty($users)) : ?>
										<?php foreach ($users as $uk => $uv) : ?>
											<option value="<?=$uv->user_id;?>"><?=$uv->name;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>
							<div class="col-md-2">
								<br>
								<button class="btn btn-blueButton sendMailReport" style="margin-top:8px;" >Send Mail Report</button>
							</div>
							<?php endif;?>
							<div class="col-md-4 is_secondary_filter">
								<label>Secondary Form List</label>
								<select class="form-control m-input m-select2 DynamicSelectSecondary" onchange="getSecondaryFormQuestion(this)" id="secondaryFormId">
									<option value="">--Select Secondary Form</option>
									<?php if(!empty($secondary_form_list)) : ?>
										<?php foreach ($secondary_form_list as $sk => $sv) : ?>
											<option value="<?=$sv->fvf_main_form_id;?>"><?=$sv->fvf_main_form_name;?></option>
										<?php endforeach; ?>
									<?php endif; ?>
								</select>
							</div>

							<div class="col-md-4 is_secondary_filter">
								<label>Secondary Form Question</label>
								<select class="form-control m-input m-select2 DynamicSelectSecondaryQue" id="secondaryFormQue" multiple>
									
								</select>
							</div>
							<div class="col-md-2 is_secondary_filter">
								<br>
								<button class="btn btn-blueButton applydatefilter" onclick="ajaxTableLoad()" style="margin-top:8px;" >Apply</button>
							</div>
						</div>
						<div id="filter_div">
							<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
							<thead>

							</thead>
							</table>
							<?php
								// $data_arg = array("formaudits"=>$formaudits, "formquestions"=>$formquestions, "subformquestions"=>$subformquestions, "machinedata"=>$machinedata,"secondaryFormQue"=>$secondaryFormQue);
								// $this->load->view('form_via_form/report/detailedreport/report_formaudits_filter',$data_arg);
							?>  
						</div>
						
						<hr><br>

						<!-- <a href="<?=site_url();?>admin/formviaform/report/detailed/mtbfreport/<?=$form_id;?>" class="btn btn-primary mt-4">MTBF Report</a> -->

					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Edit model -->
<div class="modal fade" id="auditEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Audit Answer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="auditEditData"></div>
            </div>
        </div>
    </div>
</div>
<!-- End edit model -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	// $('.is_secondary_filter').hide();
    // $('#sample_1').DataTable();
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    

    // $('.applydatefilter').on('click',function(e){
	// 	e.preventDefault();
	// 	var fromdate = $('input[name=fromdate').val();
	// 	var todate = $('input[name=todate]').val();
	// 	var secondaryFormId =$('#secondaryFormId').val();
	// 	var secondaryFormQue =$('#secondaryFormQue').val();
	// 	var fvf_main_form_id = '<?=$fvf_main_form_id?>';
	// 	if(!fromdate || !todate){
	// 		alert("Please Select Date");
	// 	}
	// 	$.ajax({
	// 		type: 'GET',
	// 		url: site_url+"admin/formviaform/report/detailed/form/audits/filter",
	// 		data : {fromdate:fromdate,todate:todate,fvf_main_form_id:fvf_main_form_id,secondaryFormQue:secondaryFormQue,secondaryFormId:secondaryFormId},
	// 		success: function (data){
	// 			$("#filter_div").html(data);
	// 		}
	// 	});
	// });
</script>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });
    $('.DynamicSelectSecondary').select2({
		placeholder:"--- Select Secondary Form ---"
    });
     $('.DynamicSelectSecondaryQue').select2({
		placeholder:"--- Select Secondary Form ---"
    });
</script>


<script>
	$(document).ready(function(){
		ajaxTableLoad();
	});

	function ajaxTableLoad1(is_filter=null){
	}
	let check = 1;
	function ajaxTableLoad(is_filter=null){
		if(check != 1){
				// $('#sample_1').DataTable().clear().draw();
			$('#sample_1').DataTable().destroy();
			$('#sample_1 thead').empty();
			$('#sample_1 tbody').empty();
		}
		
		fvf_main_form_id = '<?=$fvf_main_form_id?>';

		var saveData = $.ajax({
		type: "POST",
		url: site_url+'admin/form_via_form/FormViaFormReportController/formReportAuditFilterAjax',
		data: {
			fromdate : $('input[name=fromdate').val(),
			fromdate : $('input[name=fromdate').val(),
			todate :  $('input[name=todate]').val(),
			secondaryFormId : $('#secondaryFormId').val(),
			secondaryFormQue : $('#secondaryFormQue').val(),
			fvf_main_form_id : fvf_main_form_id,
			onlyHeaders: 1
		},
		// dataType: "text",
		success: function(resultData){
			var columns = JSON.parse(resultData).aoColumns;
		
			var headerRow = '';
			headerRow = $('#sample_1 thead').append('<tr></tr>').find('tr');
			columns.forEach(function(column) {
				headerRow.append('<th>' + column + '</th>');
			});
			$('#sample_1').DataTable({
				order: [],
				retrieve: true,
				dom: 'lBfrtip',
				scrollX: true,
				scrollCollapse: true,
				scrollY: '50vh',
				scrollX: '50vh',
				buttons: [
					'excel'
				],
				pageLength: 10,
				// "drawCallback": function( settings ) {
				// // $(".user_status_change").bootstrapSwitch();
				// /* $(".user_notification_email").bootstrapSwitch();
				// 	$(".user_notification_push").bootstrapSwitch();*/
				// },
				"lengthMenu": [ 10, 50 , 100 , 200 , 500 ],
				"bSort":false,
				'processing': true,
				'serverSide': true,
				'paging': true,
				"ordering": false,
				'ajax': {
					url:site_url+'admin/form_via_form/FormViaFormReportController/formReportAuditFilterAjax',
					method: 'POST',
					data: function(data){
						data.fromdate = $('input[name=fromdate').val();
						data.todate = $('input[name=todate]').val();
						data.secondaryFormId =$('#secondaryFormId').val();
						data.secondaryFormQue =$('#secondaryFormQue').val();
						data.fvf_main_form_id = fvf_main_form_id;
					},
					dataSrc: function(json) {
						return json.aaData; // Return data for DataTable
					}
				},
				drawCallback: function(settings) {
                var api = this.api();
                var rowCount = api.rows().count();
                var lastRowNode = api.row(rowCount - 1).node();
                lastRowNode.style.backgroundColor = '#69c369';
            }
			});
			check = 0;
		}
	});		
	}

</script>

<script type="text/javascript">
	$(document).on('click', '.editAnswer', function(e){
		e.preventDefault();
		var ans_data = $(this).attr("rel");
		var data = JSON.parse(ans_data);
		if(data){
			$.ajax({
	            url : site_url+"admin/form_via_form/FormViaFormReportController/formReportAuditEditView",
	            type : 'get',
	            data : {answer_data:data},
	            success : function(data) {  
	            	$(".auditEditData").html(data);
					$("#auditEdit").modal('toggle');
	            }
	        });
		}
	});
	$(".sendMailReport").on("click", function(e){
		e.preventDefault();
		var userids = $("#user_ids").val();
		// alert(userids);

		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var fvf_main_form_id = '<?=$fvf_main_form_id?>';
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormReportController/sendMainAuditReport",
			data : {fromdate:fromdate,todate:todate,fvf_main_form_id:fvf_main_form_id,userids:userids},
			success: function (data){
				var jsonrespons = JSON.parse(data);
				alert(jsonrespons);
				console.log(jsonrespons);
				// location.reload();
				// $("#filter_div").html(data);
			}
		});
	});

	function getSecondaryFormQuestion(data) {
		secondaryFormId = data.value;
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormReportController/getSecondaryFormQuestion",
			data : {secondaryFormId:secondaryFormId},
			success: function (data){
				var jsonrespons = JSON.parse(data);
				var optionHtml = jsonrespons.map(function(item){
					return `<option value='${item.fvf_main_field_id}'>${item.fvf_main_field_name}</option>`
				}
				);
				$("#secondaryFormQue").html(optionHtml.join(''));
			}
		});
	}
	<?php if(!$is_secondary_filter->is_display){ ?>
		window.onload = (event) => {
  			console.log("page is fully loaded");
    		$('.is_secondary_filter').hide();
		};
	<?php } ?>
</script>