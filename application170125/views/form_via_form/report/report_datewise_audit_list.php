<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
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
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>
							ID
						</th>
						<th>
							Main Form Name
						</th>
						
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($audit_list as $key => $value) {
				?>
					<tr>
						<td>
							<a href="<?=site_url();?>admin/formviaform/report/datewise/view/<?=$value->fvf_main_form_id;?>?is_screen=audit" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_form_id;?></a>
                        </td>

						<td><?=$value->fvf_main_form_name;?></td>	
					</tr>
				<?php
					}
				?>
				</tbody>
			</table>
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
    $(".audit_date_cls").datepicker();
</script>