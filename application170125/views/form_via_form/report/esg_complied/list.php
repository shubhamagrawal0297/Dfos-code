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
	.yellowbg{
		background: #f9a53c;
		color: #000;
	}
	.sectionbg{
		background: lightgrey;
		color: #000;
	}
	.blackbg{
		background: #111C31;
		color: #fff;
	}
	.activetype{
		border: 2px solid black;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
	        <div class="m-portlet__head-caption">
	          <div class="m-portlet__head-title" style="width:100%;">
	            <h3 class="m-portlet__head-text">
	              	<strong>ESG Complied Report</strong>
	            	
	            	<a href="<?=site_url();?>cronjob/formviaform/esg-yearly/hide-question-insert" class="btn btn-success" style="float:right;color:white;margin-right: 20px;" onclick="$('#loading_ajax').show();" title="Press this when someone performs an audit OR someone change a answer of existing audited audit.">Sync Data Yearly</a> <!-- This  will truncate all data of yearly table and re-insert with calculation -->
	            	
	            	<a href="<?=site_url();?>cronjob/formviaform/hide-question-insert" class="btn btn-success" style="float:right;color:white;margin-right: 20px;" onclick="$('#loading_ajax').show();" title="Press this when someone performs an audit.">Sync Data Monthly</a><!-- This will insert form hide question into calculated answer to answers table -->
	            	
	            	<?php if($user_role == 2):?>
	            	<a href="<?=site_url();?>admin/formviaform/report/esg-fresh-sync" class="btn btn-success" style="float:right;color:white;margin-right: 20px;" onclick="return confirm('Are you sure you want to new sync? it will delete all calculated questions from audit table.?')" onclick="$('#loading_ajax').show();" title="Press this button when someone change formula of question or add new question.">Fresh Sync</a> <!-- This will remove all hide questions entries from answers table -->
	            	<?php endif;?>

	            </h3>
	          </div>
	        </div>
	    </div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<!-- <div class="col-md-4">
					<label>Forms</label>
					<select class="form-control" id="formId" style="width: 100%;">
						<?php foreach ($forms as $key => $value):?>
							<option value="<?=$value->fvf_main_form_id;?>" <?=$value->fvf_main_form_id == $form_id ? "selected" : "";?>><?=$value->fvf_main_form_name;?></option>
						<?php endforeach;?>
					</select>
				</div> -->
				<div class="col-md-4">
					<label>Areas</label>
					<select class="form-control" id="areaId" style="width: 100%;">
						<?php if($type == 'yoy'):?>
						<?php endif;?>
						<option value="">All</option>
						<?php foreach ($areas as $key => $value):?>
							<option value="<?=$value->area_id;?>" <?=$value->area_id == $selected_area_id ? 'selected' : '';?>><?=$value->area_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<?php if($type == 'ytd'):?>
				<div class="col-md-4">
					<label>Year</label>
					<select class="form-control" id="FilterYear">
						<?php foreach($year_list as $year): ?>
							<option value="<?=$year;?>" <?=$filterYear == $year ? "selected" : "";?>><?=$year;?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php endif;?>
				<div class="col-md-2">
					<button class="btn btn-primary applydatefilter mt-4">Apply</button>
				</div>
				<div class="col-md-2">
					<a href="<?=site_url();?>admin/formviaform/report/esg-complied?type=ytd" class="btn btn-primary <?=$type == 'ytd' ? 'activetype' : '';?>">YTD</a>
					<a href="<?=site_url();?>admin/formviaform/report/esg-complied?type=yoy" class="btn btn-primary <?=$type == 'yoy' ? 'activetype' : '';?>">YOY</a>
				</div>
			</div>
			
			<div id="filter_div">
				<?php $this->load->view("form_via_form/report/esg_complied/list_filter");?>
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
        sort:false,
        paginate:false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
        ],
    });
    $("#areaId").select2({
    	//placeholder:"Select Form",
    });
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
</script>

<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var form_id = '<?=$fvf_main_form_id;?>';
		var area_id = $("#areaId option:selected").val();
		var year = $("#FilterYear option:selected").val();
		var form_name = '';
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/esg-complied-filter",
			data : {year:year,form_id:form_id,area_id:area_id,form_name:form_name,type:'<?=$type;?>'},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>