<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.1.2/css/fixedHeader.dataTables.min.css">


<style type="text/css">
	.table.table-striped thead th {
	    border: 0;
	    background: #10ABD7;
	    color: white;
	    vertical-align: middle;
	}
	button.dt-button, div.dt-button, a.dt-button{
	    background: #10ABD7;
	    padding: 5px 19px;
	    color: white;
	    font-size: 15px;
	    text-align: right;
	    border: 0;
	}
	button.dt-button:hover:not(.disabled), div.dt-button:hover:not(.disabled), a.dt-button:hover:not(.disabled){
	    background: #10ABD7;
	    border: 0;
	}
	.dt-buttons{
	    float: left;
	    margin-left: 22px;
	}
	.dataTables_wrapper.no-footer .dataTables_scrollBody{
		border-bottom: 0px; 
	}
	.columnTR th{
		background: grey !important;
		color: white;
		border: 0px;
		font-weight: bold;
	}
	.dt-buttons{
		margin-left: 0px;
	}
	.BtnActive{
		border: 1px solid black;
	}
	
	.btnChecksheet{
		background: #10ABD7 !important;
		border: 0;
	}
	.btnChecksheetActive{
		border: 2px solid black !important; 
	}
	.btnLabelList{
	    display: block;
	    font-size: 17px;
    	color: black;
	    margin-bottom: 5px;
	}
</style>

<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
	<div class="d-flex align-items-center">
		<div class="mr-auto">
			<h3 class="m-subheader__title m-subheader__title--separator">
				Dashboard
			</h3>
		</div>
	</div>
</div> -->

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
				<table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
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

<!-- <script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script> -->

<!-- datatable export -->
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js "></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js "></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>

    <!-- datatable old required js -->
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/Scroller/js/dataTables.scroller.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/plugins/bootstrap/dataTables.bootstrap.js"></script>

  <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.1.2/js/dataTables.fixedHeader.min.js"></script>
<!--  end  -->
<script type="text/javascript">
    $('#sample_1').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
	        {
	            extend: 'excel',
	            text: 'Export to excel',
	            key: {
	                key: 'p',
	                altkey: true
	            }
	        }
	    ]
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "scrollX": true,
	        buttons: [
		        {
		            extend: 'excel',
		            text: 'Export to excel',
		            key: {
		                key: 'p',
		                altkey: true
		            }
		        }
		    ]
	    });
    });
</script>
<script type="text/javascript">
	$(".auditDatabase").addClass("m-menu__item--active");
</script>