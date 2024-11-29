<?php $this->load->view("layout/header");?>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<div class="row">
				<div class="col-md-6">
					<div class="datefilter row mb-3">
						<div class="col-md-6">
							<h5><strong>Department Report</strong></h5>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="row"> 
					<div class="col-md-6" style="text-align: right;">
						<div class="form-group" style="width:60%;float: right;" >
							<select class="form-control m-input" id="department_id" >
								<option value="">Select Department</option>
								<?php if(!empty($department_list)) : ?>
									<?php foreach ($department_list as $key => $drow) : ?>
										<option value="<?=$drow->department_id;?>" <?=(!empty($department_id) && $department_id == $drow->department_id ? 'selected' : '');?> ><?=$drow->department_name;?></option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<!-- <label>Date</label> -->
						<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
						<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
						<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
						    <i class="fa fa-calendar"></i>&nbsp;
						    <span></span> <i class="fa fa-caret-down"></i>
						</div>
					</div>
					</div>
				</div>
			</div>
			<div id="filter_div" class="table-responsive">
				<table id="sample_1" class="table-bordered display nowrap" style="width:100%" data-page-length='25'>
					<thead>
						<tr>
							<th>#No</th>
							<th>Date Of Visit</th>
							<th>Full Name</th>
							<th>Employee Id</th>
							<th>Symptoms</th>
							<th>Medicines Furnished</th>
							<th>Remark Input</th>
							<th>Department</th>
							<th>Height</th>
							<th>Weight</th>
							<th>Blood Pressure</th>
						</tr>
					</thead>
					<tbody>
						<?php if(!empty($report_list)) {
							foreach ($report_list as $key => $row) {
								$tagList = "";
								$md_list = "";
								if(!empty($row->tag_ids)){
									$tglist = explode(",",$row->tag_ids);
									$i = 1;
									$ij = count($tglist);
									foreach ($tglist as $tkey => $trow) {
										$opd_tags = $this->Sitefunction->getIdWiseData("opd_tags","tag_id",$trow);

										if($i < $ij){
											$tagList .= $opd_tags->tag_name.",";
										}else{
											$tagList .= $opd_tags->tag_name;
										}
										$i++;
									}
								}
								if(!empty($row->medicine_ids)){
									$mdList = explode(",",$row->medicine_ids);
									$j = 1;
									$tcount = count($mdList);
									foreach ($mdList as $mkey => $mrow) {
										$opd_md = $this->Sitefunction->getIdWiseData("opd_medicines","medicine_id",$mrow);
										if($j < $tcount){
											$md_list .= $opd_md->medicine_name.",";
										}else{
											$md_list .= $opd_md->medicine_name;
										}
										$j++;
									}
								} 
								$departments = $this->Sitefunction->getIdWiseData("departments","department_id",$row->department_id);
								$department_name = !empty($departments) && $departments->department_name ? $departments->department_name : ''; 
								?>
								<tr>
									<td><?=$key+1;?></td>
									<td><?=$row->created_at;?></td>
									<td><?=$row->firstname;?> <?=$row->lastname;?></td>
									<td><?=$row->employee_id_no;?></td>
									<td><?=$tagList;?></td>
									<td><?=$md_list;?></td>
									<td><?=$row->remark;?></td>
									<td><?=$department_name;?></td>
									<td><?=$row->height;?></td>
									<td><?=$row->weight;?></td>
									<td><?=$row->blood_pressure;?></td>
								</tr>
							<?php 
							}
						}?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
	var i_active = 0;
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
    var start = moment().set('hour', 0).set('minute',0);	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        $('#fromdate').attr('value', start.format('YYYY-MM-DD'));
        $('#todate').attr('value', end.format('YYYY-MM-DD'));
        if(i_active > 0){
        	functionFilterReport();
        }
        i_active++;
    }
    $('#datepicker_todate').daterangepicker({
    	timePicker: true,
    	timePicker24Hour: true,
    	timePickerSeconds: false,
    	timePickerIncrement:30,
    	alwaysShowCalendars: true,
        startDate: start,
        endDate: end,
        autoUpdateInput: false,
        locale: {
		  	cancelLabel: 'Clear'
		},
        ranges: {
           'Today': [moment().set('hour', 0), moment().set('hour', 23)],
           'Yesterday': [moment().subtract(1, 'days').set('hour',0), moment().subtract(1, 'days').set('hour',23)],
           'Last 7 Days': [moment().subtract(6, 'days').set('hour', 0), moment().set('hour', 23)],
           'Last 30 Days': [moment().subtract(29, 'days').set('hour', 0), moment().set('hour', 23)],
           'This Month': [moment().startOf('month').set('hour', 0), moment().endOf('month').set('hour', 23)],
           'Last Month': [moment().subtract(1, 'month').startOf('month').set('hour', 0), moment().subtract(1, 'month').endOf('month').set('hour', 23)]
        }
    }, cb);

    cb(start, end);
    $("#department_id").on("change", function(){
    	functionFilterReport();
    });
    function functionFilterReport(){
    	var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var department_id = $("#department_id").find("option:selected").val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/opd/OPDDashboardController/filterDepartmentReport",
			data : {fromdate:fromdate,todate:todate,department_id:department_id},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
    }
</script>
