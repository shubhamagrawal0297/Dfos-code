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
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">MTBF Report</strong>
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
						<div class="row">
							<div class="form-group col-md-4">
								<label>Year</label>
								<select class="form-control" id="FilterYear">
									<option value="">All</option>
									<?php for($i = date("Y")-3; $i <=date("Y"); $i++){
									?>
										<option value="<?=$i;?>" <?=$filterYear == $i ? "selected" : "";?>><?=$i;?></option>
									<?php } ?>
								</select>
							</div>
							<div class="form-group col-md-4">
								<label>Month</label>
								<select class="form-control" id="FilterMonth">
									<option value="">All</option>
									<?php for ($m=1; $m<=12; $m++) {
							     		$month = date('F', mktime(0,0,0,$m, 1, date('Y')));
									?>
										<option value="<?=$m;?>" <?=$filterMonth == $m ? "selected" : "";?>><?=$month;?></option>
										
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="FilterDiv">
							<?php
								$data_arg = array("machinedata"=>$machinedata, "form_id"=>$form_id);
								$this->load->view('form_via_form/report/detailedreport/report_formaudits_mtbf_filter',$data_arg);
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#sample_2').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "paging": false,
        aoColumnDefs: [
        	{
                bSortable: false,
                aTargets: [ 0 ]
            },
            {
                bSortable: false,
                aTargets: [ 1 ]
            }
        ]
    });
</script>

<script type="text/javascript">
	$('#FilterMonth').on('change',function(e){
		e.preventDefault();
		filterYearMonth();
	});
	$('#FilterYear').on('change',function(e){
		e.preventDefault();
		filterYearMonth();
	});
	function filterYearMonth(){
		var filterYear = $("#FilterYear option:selected").val();
		var filterMonth = $("#FilterMonth option:selected").val();
		var form_id = "<?=$form_id;?>";
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/detailed/mtbfreport/filter",
			data : {form_id:form_id,filterYear:filterYear,filterMonth:filterMonth},
			success: function (data){
				$(".FilterDiv").html(data);
			}
		});
	}
</script>