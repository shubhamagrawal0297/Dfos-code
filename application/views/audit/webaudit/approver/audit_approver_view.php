<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Pending{
		color:orange;
	}
	.Submitted{
		color:blue;
	}
	.Completed{
		color:green;
	}
	.NotokPoint{
		color:red;
	}
	.OkNAPoint{
		color:green;
	}
</style>
<div class="m-content">

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Audit Approve detail
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
				<thead>
					<tr>
						<th title="Field #2">
							Question
						</th>
						<th>
							Answer
						</th>
						<th>
							Remark
						</th>
						<th>
							Description
						</th>
						<th>
							Counter Measure
						</th>
						<th>
							Target Date
						</th>
						<th>
							Responsibility
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($approver_view) && $approver_view !=''){

							foreach ($approver_view as $key => $value) {

								$tr_color_class = $value->ans_option_note == 'NotOk' ? 'NotokPoint' : 'OkNAPoint';
								$task_assign_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
								$value->task_responsibility_id = $task_assign_data !='' ? $task_assign_data->firstname." ".$task_assign_data->lastname : '';
					?>
					<tr>
						<td class="<?=$tr_color_class;?>">
							<?=$value->question_name;?>
						</td>
						<td>
							<?=$value->answer;?>
						</td>
						<td>
							<?=$value->answer_remark;?>
						</td>
						<td>
							<?=$value->answer_description;?>
						</td>
						<td>
							<?=$value->task_counter_measure;?>
						</td>
						<td>
							<?=$value->task_target_date !='0000-00-00' ? date("d M, Y",strtotime($value->task_target_date)): '';?>
						</td>
						<td>
							<?=$value->task_responsibility_id;?>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/audit/approver/insert">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<input type="hidden" name="audit_unique_id" value="<?=$audit_unique_id;?>">
				<?php if($approver_view[0]->approve_status ==0) { ?>
				<div class="col-12" style="margin-top: 20px;">
	                <button type="Submit" name="btn_approve" value="btn_approve" class="btn btn-success buttons_apporval" style="background: green;">
	                    Approve
	                </button>
	                <button type="Submit" name="btn_reject" value="btn_reject" class="btn btn-danger buttons_apporval" style="background: red;">
	                    Reject
	                </button>
	            </div>
        		<?php } ?>
        	</form>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$('#html_table').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            order: [],
	        dom: 'lBfrtip',
	        "scrollX": true,
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
        });
    });
</script>