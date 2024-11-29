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
		<div class="m-portlet__body">
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>
							ID
						</th>
						<th>
							Form Name
						</th>
					</tr>
				</thead>
				<tbody>
				<?php
					foreach ($formlist as $key => $value) {
						if(isset($form_type) && $form_type != '' && $form_type == 'mtbf'){
							$url_dyn = site_url().'admin/formviaform/report/detailed/mtbfreport/'.$value->fvf_main_form_id;
						}else if(isset($form_type) && $form_type != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?type='.$form_type;
						}else if(isset($audit_user_id) && $audit_user_id != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?user_id='.$audit_user_id;
						}else if(isset($monthYear) && $monthYear != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?monthYear='.$monthYear;
						}else if(isset($department_id) && $department_id != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?department_id='.$department_id;
						}else if(isset($filter_date) && $filter_date != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?filter_date='.$filter_date;
						}else if(isset($task_responsibility_id) && $task_responsibility_id != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?task_responsibility_id='.$task_responsibility_id;
						}else if(isset($resource_id) && $resource_id != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?resource_id='.$resource_id;
						}else if(isset($global_tag_id) && $global_tag_id != '' && isset($answer) && $answer != ''){
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id.'?global_tag_id='.$global_tag_id.'&answer='.$answer;
						}
						else{
							$url_dyn = site_url().'admin/dashboard/form_via_form/form/audit/'.$value->fvf_main_form_id;
						}
				?>
					<tr>
						<td><a href="<?=$url_dyn;?>"><?=$value->fvf_main_form_id;?></a></td>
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