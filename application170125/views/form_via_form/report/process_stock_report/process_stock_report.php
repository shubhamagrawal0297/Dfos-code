<?php $this->load->view("layout/header");?>
<style type="text/css">
	.dataTables_length{
		margin-right: 15px;
	}
	.noborder{
		border-top: 0px !important;
		border-bottom: 0px !important;
	}
	.whitebg{
		background: #fff;
	}
	.no-bottom:not(:last-child){
		border-bottom: 0px !important;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Process Stock Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<div class="col-md-2">
					<label>Forms</label>
					<select class="form-control" id="formId" style="width: 100%;">
						<option value=""></option>
						<?php foreach ($forms as $key => $value):?>
							<option value="<?=$value->fvf_main_form_id;?>" <?=$form_id == $value->fvf_main_form_id ? 'selected' : '';?>><?=$value->fvf_main_form_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
			</div>
			<table class="table table-bordered display nowrap" id="sample_1">
              	<thead>
                  <tr>
                      <th>MATERIAL</th>
                      <th>QTY</th>
                      <th>No of Bags</th>
                      <th>Batch No</th>
                      <th>Inward Date</th>
                      <th>Inward Qty</th>
                  </tr>
              	</thead>
              	<tbody>
              		<?php foreach($records as $row):?>
              			<?php foreach($row as $keya => $audit):?>
              				<?php if($audit->answers_ar): ?>
          					<tr>
          					<?php foreach($audit->answers_ar as $key => $answer):?>
	          					<?php if($key == 0):?>
	          						<td class="whitebg <?=$keya != 0 ? 'noborder' : 'no-bottom';?> "><?=$keya == 0 ? $row['material_name'] : "";?></td>
	              					<td class="whitebg <?=$keya != 0 ? 'noborder' : 'no-bottom';?>"><?=$keya == 0 ?$row['available_qty'] : "";?></td>
	              				<?php endif;?>
          							<td><?=$answer;?></td>
          					<?php endforeach;?>
          					</tr>
          					<?php endif;?>
              			<?php endforeach;?>
              		<?php endforeach;?>
              	</tbody>
          	</table>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$("#formId").select2({
		placeholder:"Select Form"
	});
</script>
<script type="text/javascript">
	$('#formId').on('change',function(e){
	});
	$('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        buttons: [
            'excel'
        ]
    });
</script>