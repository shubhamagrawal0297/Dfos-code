<?php $this->load->view("layout/header_popup"); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">

<div class="m-content">
 
		<div class="m-portlet m-portlet--mobile">

			<div class="m-portlet__head">
				<div class="m-portlet__head-caption">

					<div class="m-portlet__head-title">

						<span class="m-portlet__head-icon m--hide">

							<i class="la la-gear"></i>

						</span>

						<h3 class="m-portlet__head-text">
							Audit Deviation List
                        </h3>

					</div>

				</div>

			</div>

			<div class="m-portlet__body">

				<!--<table class="table table-striped table-bordered table-hover" id="" style="width:30%">

                    <thead>

                        <tr>

                            <th colspan="2">Sorting Panel<button class="btn default sorting_btn_table_notokaudit" style="float: right;line-height: 17px;">Apply</button></th>

                        </tr>

                    </thead>

                        <tr>

                            <td>From Date:

                            </td>

                            <td>

                                <div class="form-group">

                                    <div class="col-md-12">

                                        <input class="form-control form-control-inline datepicker" size="16" type="text" id="datepicker_fromdate" name="fromdate" placeholder="Date" required="required" value="" />

                                    </div>

                                </div>

                            </td>

                        </tr>

                        <tr>

                            <td>To Date:

                            </td>

                            <td>

                                <div class="form-group">

                                    <div class="col-md-12">

                                        <input class="form-control form-control-inline date-picker" size="16" type="text" id="datepicker_todate" name="todate" placeholder="Date" required="required" value="" />

                                    </div>

                                </div>

                            </td>

                        </tr>

                    <tbody>

                    </tbody>

                </table>-->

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

									Section Name

								</th>
                                
                                <th>

									Location Name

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

								if($dashboard_popup !=''){



									foreach ($dashboard_popup as $key => $value) {

							?>

							<tr>

				                <td>

				                  <?=date("d/m/Y",strtotime($value->created_at));?>

				                </td>

								<td>

									<?=$value->section_name;?>

								</td>
                                
                                <td>

									<?=$value->location_name;?>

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



<?php $this->load->view("layout/footer_popup");?>

<!---Google Charts JS -->

<script type="text/javascript" src="<?=site_url();?>assets/js/google_charts/loader.js"></script>

<script type="text/javascript" src="<?=site_url();?>assets/js/serverJS/chart_dashboard.js"></script>

<!---End of Google Charts JS -->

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

    } );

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

