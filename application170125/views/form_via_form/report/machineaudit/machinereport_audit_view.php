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
				<strong style="text-align: center;font-size: 15px;">Audit Report View</strong>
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
						<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
							<thead>
								<tr>
									<th class="borderremove">Machine : <?=$machinedata->answer;?></th>
									<th class="borderremove"></th>
									<th>Date : <?=date("d/m/Y h:i A",strtotime($machinedata->created_at));?></th>
									<th class="borderremove"></th>
								</tr>
								<tr>
									<th class="questiontd">SrNo</th>
									<th class="questiontd">Description</th>
									<th class="questiontd">Marks</th>
									<th class="questiontd">Answer</th>
								</tr>
							</thead>
							<tbody>
								<?php
									foreach ($sectiondata as $key => $value):
								?>
									<tr>
										<td class="borderremove"></td>
										<td class="borderremove"><strong><?=$value->fvf_section_name;?></strong></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
									</tr>
									<?php
										$array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
										$questions_answer = $this->FormViaFormReportModel->getMachineReportSectionQuestionanswers($array_sect);
										$sum = 0;
										foreach ($questions_answer as $keyQ => $value_q):
											$sum += $value_q->fvf_main_field_option_value;
									?>
										<tr>
											<td><?=$keyQ+1;?></td>
											<td><?=$value_q->fvf_main_field_name;?></td>
											<td><?=$value_q->fvf_main_field_option_value ? $value_q->fvf_main_field_option_value : 0;?></td>
											<td><?=$value_q->answer;?></td>
										</tr>
									<?php
										endforeach;
									?>
									<tr>
										<td class="borderremove"></td>
										<td class="borderremove">Total Marks</td>
										<td><strong><?=$sum;?></strong></td>
										<td></td>
									</tr>
								<?php
									endforeach;
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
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
            },
            {
                bSortable: false,
                aTargets: [ 2 ]
            },
            {
                bSortable: false,
                aTargets: [ 3 ]
            }
        ]
    });
</script>