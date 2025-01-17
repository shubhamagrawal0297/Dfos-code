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
						Process Report
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<!-- <div class="row">
				<div class="form-group col-md-4">
					<label>Year</label>
					<select class="form-control" id="FilterYear">
						<option value="">All</option>
						<?php for($i = date("Y")-3; $i <=date("Y"); $i++){
						?>
							<option value="<?=$i;?>" <?=$filterYear == $i ? "selected" : "";?>><?=$i;?></option>
						<?php } ?>
					</select>
				</div>
				<div class="form-group col-md-4">
					<label>Month</label>
					<select class="form-control" id="FilterMonth">
						<option value="">All</option>
						<?php for ($m=1; $m<=12; $m++) {
				     		$month = date('F', mktime(0,0,0,$m, 1, date('Y')));
						?>
							<option value="<?=$m;?>" <?=$filterMonth == $m ? "selected" : "";?>><?=$month;?></option>
						<?php } ?>
					</select>
				</div>
			</div> -->
			<table class="table table-bordered display nowrap" id="sample_1">
		      	<thead>
		          <tr>
		              <th>Material</th>
		              <th>Process QTY</th>
		              <th>RM Stock QTY</th>
		              <th>Production QTY</th>
		              <th>Rework Qty</th>
		              <th>Rejection Qty</th>
		              <th>FG Qty</th>
		          </tr>
		      	</thead>
		      	<tbody>
		      		<?php 
		      			foreach($records as $row):
		      				$row->rework_qty = floor(($row->rework_qty*100))/100;
		      		?>
		      			<tr>
		      				<td><?=$row->material_name;?></td>
		      				<td><?=number_format((float)$row->process_qty, 2, '.', '');?></td>
		      				<td><?=number_format((float)$row->rm_stock_qty, 2, '.', '');?></td>
		      				<td><?=number_format((float)$row->production_qty, 2, '.', '');?></td>
		      				<td><?=number_format((float)$row->rework_qty, 2, '.', '');?></td>
		      				<td><?=number_format((float)$row->rejection_qty, 2, '.', '');?></td>
		      				<td><?=number_format((float)$row->fg_qty, 2, '.', '');?></td>
		      			</tr> 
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

<script type="text/javascript">
	$('#FilterMonth').on('change',function(e){
		e.preventDefault();
		filterYearMonth();
	});
	$('#FilterYear').on('change',function(e){
		e.preventDefault();
		filterYearMonth();
	});
	function filterYearMonth(){
		var filterYear = $("#FilterYear option:selected").val();
		var filterMonth = $("#FilterMonth option:selected").val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/process-report-filter",
			data : {filterYear:filterYear,filterMonth:filterMonth},
			dataType:'json',
			success: function (data){
				$('#sample_1').DataTable().destroy();
        $('#sample_1').find('tbody').empty();
        var rows = "";
        $(data).each(function(index,value){
        		rows += `<tr>
        				<td>${value.material_name}</td>
        				<td>${value.process_qty}</td>
        				<td>${value.rm_stock_qty}</td>
        				<td>${value.production_qty ?? 0}</td>
        				<td>${value.rework_qty ?? 0}</td>
        				<td>${value.fg_qty ?? 0}</td>
        		</tr>`;
        });
        $('#sample_1').find('tbody').append(rows);
        $('#sample_1').DataTable({
            dom: 'Bfrtip',
		        order: [],
		        sort:false,
		        buttons: [
		            {extend: 'excel', text: 'Export to Excel'}	//'excel'
		        ],
		        pageLength:30
        }).draw();
			}
		});
	}
</script>