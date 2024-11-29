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
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Audit Delete
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row form-group col-md-4">
				<select class="form-control" id="moduleId">
					<?php foreach ($module_list as $key => $value) :?>
						<option value="<?=$value->module_id;?>" <?=$module_id == $value->module_id ? "selected" : "";?>><?=$value->module_name;?></option>
					<?php endforeach;?>
				</select>
			</div>
			<?php $this->load->view("layout/flash_messages"); ?>
			<div class="FilterDiv">
				<?php
				
					$data_arg = array("audit_list"=>$audit_list,'csrf'=>$csrf);
					$this->load->view('settings/auditdeleteoption/auditdeleteoption_filter',$data_arg);
				?>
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
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>
<script type="text/javascript">
	$('#moduleId').on('change',function(e){
		e.preventDefault();
		var module_id = $(this).val();
		$.ajax({
			type: 'get',
			url: site_url+"admin/settings/audit/list/filter",
			data : {module_id:module_id},
			success: function (data){
				$(".FilterDiv").html(data);
			}
		});
	});
</script>