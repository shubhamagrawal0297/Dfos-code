<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	table.tblLog > thead, table.tblLog > thead > tr{
		background: rgb(30,62,158) !important;
	    color: white;
	    vertical-align: middle;
	    border: 0;
	}
</style>
<div class="m-content">

	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                              	Cron JOBs Logs
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body pt-4">
                    <div class="row">
                        <div class="col-md-5"></div>
                        <div class="col-md-3">
                            <select class="form-control m-input" id="company_id">
                                <option value="">Select Company</option>
                                <?php if(!empty($company_list)) : ?>
                                    <?php foreach ($company_list as $key => $value) : ?>
                                    <option value="<?=$value->company_id;?>"><?=$value->company_id;?> - <?=$value->company_name;?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class='input-group date' id='datefilter'>
                                <input type='text' class="form-control m-input" name="formdate" id="formdate" value="<?=(!empty($fromdate) ? date('m/d/Y',strtotime($fromdate)) : date('m/d/Y') );?>" readonly  placeholder="MM/DD/YYYY"/>
                                <span class="input-group-addon">
                                    <i class="la la-calendar"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2 pl-0  text-right">
                            <button type="button" id="btn-filter" class="btn btn-primary">Apply</button>
                            <button type="button" id="btn-reset" class="btn btn-default">Reset</button>
                        </div>
                    </div>
					<!--begin: Datatable -->
					<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>     
								<th title="Field #2">Sr No.</th>
		                        <th title="Field #2">Id</th>
		                        <th title="Field #2">Job Id</th>
		                        <th>Company Name</th>
		                        <th>Remark</th>
								<th>Created At</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable -->
				</div>
            </div>
        </div>
    </div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
   // $('#sample_1').dataTable({
        // order: [],
        // dom: 'Bfrtip',
        // buttons: [
        //     'excel'
        // ],
        // aoColumnDefs: [
        //     {
        //         bSortable: false,
        //         aTargets: [ -1 ]
        //     }
        // ]
    // });

  /*  $('#sample_1').DataTable({
        "processing": true,
        "serverSide": true,
        "order": [],
        "ajax": {
            "url": site_url+"admin/company/CronJobsController/getLists/",
            "type": "GET"
        },
        "columnDefs": [{ 
            "targets": [0],
            "orderable": false
        }],
    });*/
</script>
<script type="text/javascript">
    $(document).ready(function(){
        $("#company_id").select2({placeholder:"Select Company"});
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
        });
        table = $('#sample_1').DataTable({ 
            "processing": true,
            "serverSide": true, 
            "order": [],
            "ajax": {
                "url": site_url+"admin/company/CronJobsController/getLists/",
                "type": "GET",
                "data": function ( data ) {
                    data.company_id = $('#company_id').val();
                    data.formdate = $('input[name=formdate').val();
                }
            },
            "columnDefs": [{ 
                "targets": [ 0 ], 
                "orderable": false, 
            },],
        });
        $('#btn-filter').click(function(){
            table.ajax.reload();  
        });
        $('#btn-reset').click(function(){
            $('input[name=formdate').val('');
            $("#company_id").val(null).trigger("change");
            table.ajax.reload();
        });
    });
</script>