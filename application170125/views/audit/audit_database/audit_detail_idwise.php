<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<span class="m-portlet__head-icon m--hide">
						<i class="la la-gear"></i>
					</span>
					<h3 class="m-portlet__head-text">
						Audit Detail
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div id="filter_div">
				<div class="form-group">
	                <span class="btn btn-blueButton resetFilter">Reset</span>
	            </div>
				<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
			                <th>
			                  Audit date
			                </th>
			                <th>
			                	Audited By
			                </th>
							<th>
								Section Name
							</th>
							<th>
								Question
							</th>
							<th>
								Answer
							</th>
							<th>
								Answer Remark
							</th>
							<th>
								Answer Image
							</th>
							<th>
								Value
							</th>
							<th>
								Description
							</th>
							<th>
								Task Responsibility
							</th>
							<th>
								Target Date
							</th>
							<th>
								Counter Measure
							</th>
							<th>
								Task Remark
							</th>
							<th>
								Task Completion Date
							</th>
							<th>
								Approve Status
							</th>
							<th>
								Approve Date
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if($audit_detail_data !=''){

								foreach ($audit_detail_data as $key => $value) {
						?>
						<tr>
			                <td>
			                  <?=date("d/m/Y",strtotime($value->created_at));?>
			                </td>
			                <td>
								<?=$value->firstname." ".$value->lastname;?>
							</td>
							<td>
								<?=$value->section_name;?>
							</td>
							<td>
								<?=$value->question_name;?>
							</td>
							<td>
								<?=$value->answer;?>
							</td>
							<td>
								<?=$value->answer_remark;?>
							</td>
							<td>
								<?php if($value->answer_image !=''){ ?>
								<img src="<?=site_url();?>uploads/answer_image/<?=$value->answer_image;?>" width="100">
								<?php } ?>
							</td>
							<td>
								<?=$value->is_value_comment;?>
							</td>
							<td>
								<?=$value->answer_description;?>
							</td>
							<th>
								<?=$value->task_responsibility_id;?>
							</th>
							<th>
								<?=$value->task_target_date !='0000-00-00' ? $value->task_target_date : "";?>
							</th>
							<th>
								<?=$value->task_counter_measure;?>
							</th>
							<th>
								<?=$value->task_remark;?>
							</th>
							<th>
								<?=$value->task_completion_date !='0000-00-00' ? $value->task_completion_date : "";?>
							</th>
							<th>
								<?=$value->approve_status;?>
							</th>
							<th>
								<?=$value->approve_date;?>
							</th>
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
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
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
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ -1 ]
	            }
	        ]
		});
    });
</script>

<script type="text/javascript">
	$(".auditDatabase").addClass("m-menu__item--active");
</script>