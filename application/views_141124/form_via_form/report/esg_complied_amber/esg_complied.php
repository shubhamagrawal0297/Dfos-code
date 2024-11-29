<?php $this->load->view("layout/header");?>
<style type="text/css">
	.question-bg{
		background-color: #111C31;
		color: #fff;
	}
	.section-bg{
		background-color: lightgrey;
		font-weight: bold;
	}
	.question-hide-bg{
		background-color: #f9a53c;
		color: #000;
	}
	.active-type{
		border:2px solid black;
	}
	table#sample_2 td{
		border: 2px solid #afafaf !important;
		/* padding: 1rem; */
		font-size: 14px;
	} 
	table#sample_2{
		border: 3px solid #afafaf !important;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
	          	<div class="m-portlet__head-title" style="width:100%;">
	            	<h3 class="m-portlet__head-text"><strong>ESG Complied Report(Amber)</strong></h3>
	          	</div>
	      	</div>
		</div>
		<div class="m-portlet__body">
			<div class="row mb-3">
				<div class="row col-md-12 mb-2">
					<div class="col-md-6">
						<a href="<?=site_url();?>admin/formviaform/report/esg-complied-report/amber?type=1" class="btn btn-primary <?=$active_type == 1 ? 'active-type' : '';?>">YTD</a>
						<a href="<?=site_url();?>admin/formviaform/report/esg-complied-report/amber?type=2" class="btn btn-primary <?=$active_type == 2 ? 'active-type' : '';?>">YOY</a>
					</div>
					<?php if(!empty($forms)):?>
					<div class="col-md-6">
						<a href="<?=site_url();?>cronjob/formviaform/esg-yearly/hide-question-insert" class="btn btn-success" style="float:right;color:white;margin-left: 20px;"  onclick="return confirm('Are you sure you want to new sync?')" onclick="$('#loading_ajax').show();" title="Press this when someone performs an audit OR someone change a answer of existing audited audit.">Sync Aggregate Dashboard</a> <!-- This  will truncate all data of yearly table and re-insert with calculation -->
						<a href="<?=site_url();?>admin/formviaform/report/esg-complied/sync-data" class="btn btn-success" style="float: right;" onclick="$('#loading_ajax').show();" title="Press this when someone performs an audit OR someone change a answer of existing audited audit.">Sync Audits</a>
					</div>
					<?php endif;?>
				</div>
				<div class="col-md-3">
					<label>Checksheets</label>
					<select class="form-control" id="checksheetId" style="width: 100%;">
						<?php foreach ($forms as $key => $value):?>
							<option value="<?=$value->fvf_main_form_id;?>" data-rel="<?=$value->fvf_main_areas;?>" <?=$value->fvf_main_form_id == $selected_form_id ? 'selected' : '';?>><?=$value->fvf_main_form_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<div class="col-md-3">
					<label>Areas</label>
					<select class="form-control" id="areaId" style="width: 100%;">
						<option value="0">All</option>
						<?php foreach ($areas as $key => $value):?>
							<option value="<?=$value->area_id;?>" <?=$value->area_id == $selected_area_id ? 'selected' : '';?>><?=$value->area_name;?></option>
						<?php endforeach;?>
					</select>
				</div>
				<?php if($active_type == 1):?>
				<div class="col-md-3">
					<label>Year</label>
					<select class="form-control" id="yearId">
						<?php foreach($years as $key => $year): ?>
							<option value="<?=$year;?>" <?=$selected_year == $year ? "selected" : "";?>><?=$year;?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<?php endif;?>
				<div class="col-md-2">
					<button class="btn btn-primary mt-4" id="applyFilter">Apply</button>
				</div>
				<div class="col-md-12 mt-3">
					<table id="sample_1" class="table table-responsive table-bordered display nowrap">
						<?php
							if($active_type == 1):
								$this->load->view('form_via_form/report/esg_complied_amber/esg_complied_filter_monthly');
							else:
								$this->load->view('form_via_form/report/esg_complied_amber/esg_complied_filter_yearly');
							endif;
						?>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="auditdetailsmodelshow" role="dialog" aria-labelledby="auditdetailsmodelshow" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="auditdetailsmodelshow">
					Materials data
				</h5>
				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						&times;
					</span>
				</button> -->
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<table class="table table-bordered display nowrap" style="width:100%" id="sample_2">
							
							<tbody>
								<tr>
									<td>Date of filing the data</td>
									<td><?=(!empty($audit_data) && $audit_data->audit_date ? $audit_data->audit_date : '')?></td>
								</tr>
								<tr>
									<td>Data owner: Name and designation</td>
									<td><?=(!empty($audit_data) && $audit_data->audited_by ? $audit_data->audited_by : '')?></td>
								</tr>
								<tr>
									<td>Data sheets filled by: Name and designation</td>
									<td>Mr. Jitender yadav</td>
								</tr>
								<tr>
									<td>Data sheets approved by: Name and designation</td>
									<td>Mr. Vinit Chaudhary (Plant Head)</td>
								</tr>
								<tr>
									<td>Address of the plant</td>
									<td style="text-align:center;">
										<span style="text-align:center;" >
											Amber Enterprises India Limited<br />
												P 14 Street No.1 Sec-3 <br />
										Model Economic Township Village Dadri Toe<br />
												Jhajjar, Haryana- 124103<br />
										</span>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-md-12">
						<p>Instructions:</p>
						<p><strong>GRI 301-1</strong></p>
						<p>1. Total weight (in Metric Tonnes, MT) that are used to produce and package the organization’s primary products and services during the reporting period, by:</p>
						<ol type="I"> 
							<li>Non-renewable materials used</li>
							<li>Renewable materials used</li>
						</ol>
						<p><strong>GRI 301-2</strong></p>
						<p>1. Percentage of recycled input materials used to manufacture the organization’s primary products and services</p>
						<p><strong>GRI 301-3</strong></p>
						<p>1. Percentage of reclaimed products and their packaging materials for each product category</p>
						<p><strong>BRSR Principle 2</strong></p>
						<p>Essential Indicator: Materials used, recycled or reused</p>
						<p>Leadership Indicator: Reclaimed products and their packaging materials reused, recycled and safely disposed</p>
					</div>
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
<iframe id="txtArea1" style="display:none"></iframe>
<!-- <button id="btnExport" onclick="fnExcelReport();"> EXPORT </button> -->

<?php $this->load->view("layout/footer");?>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.8/xlsx.full.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<?php $this->load->view("layout/DatatableJsCss");?>


<script type="text/javascript">
	$("#checksheetId").select2();
	$("#yearId").select2();
	$("#areaId").select2();
	$("#sample_1").dataTable({
		dom: 'Bfrtip',
        order: [],
        sort:false,
        paginate:false,
		// headerRows: 2,
        buttons: [
            // {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
        ],
		initComplete: function(){
	      	$("div.dt-buttons").append('<a href="javascript:void(0)" class="btn btn-blueButton " id="downloadExcel" >Export to Excel</a>'); 
			$("div.dt-buttons").append('<a href="javascript:void(0)" class="btn btn-blueButton ml-2" data-toggle="modal" data-target="#auditdetailsmodelshow" ><i class="fa fa-info-circle" aria-hidden="true"></i></a>');
	   	},     
	});
	$("#checksheetId").change(function(e){
		var form_id = $(this).val();
		var form_areas = $(this).find(":selected").attr('data-rel');
		if(!form_id)return false;
		$.ajax({
			type: 'POST',
			url: site_url+"admin/form_via_form/esg-report/FormEsgController/getFormAreas",
			data : {form_id:form_id,form_areas:form_areas},
			success: function (data){
				var area_dp = $("#areaId");
                area_dp.empty();
                var resourcecount = data.length;
                if(resourcecount != 1){
                	area_dp.append("<option value=\"\"></option>");
                }
                $.each(data, function(key, value) {
                    area_dp.append(`<option value='${value.area_id}' ${key == 0 ? 'selected' : ''}>${value.area_name}</option>`);
                });
			}
		});
	});
	$("#applyFilter").click(function(e){
		var form_id = $("#checksheetId").find(":selected").val();
		var area_id = $("#areaId").find(":selected").val();
		var year = $("#yearId").find(":selected").val();
		var active_type = `<?=$active_type;?>`;
		if(!form_id){
			return false;
		}
		$.ajax({
			type: 'POST',
			url: site_url+"admin/form_via_form/esg-report/FormEsgController/esgCompliedReportAmberFilter",
			data : {form_id:form_id,area_id:area_id,year:year,active_type:active_type},
			success: function (data){
				$('#sample_1').DataTable().clear().destroy();
				$("#sample_1").html(data);
				$("#sample_1").dataTable({
					dom: 'Bfrtip',
			        order: [],
			        sort:false,
			        paginate:false,
			        buttons: [
			            {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
			        ],
				});
			}
		});
	});
</script>

<script>
	// document.getElementById("downloadExcel").addEventListener("click", function() {
    //   // Get the table
    //   	var table = document.getElementById("sample_1");

    //   	// Prepare CSV content
    // 	//   var csvContent = "data:text/csv;charset=utf-8,";
	// 	var csvContent = "";
    //   	// Headers
    //   	var headers = [];
    //   	for (var i = 0; i < table.rows[0].cells.length; i++) {
    //     	headers.push(table.rows[0].cells[i].innerText);
    //   	}
    //   	csvContent += headers.join(",") + "\r\n";
    //   	// Rows
    //   	for (var i = 1; i < table.rows.length; i++) {
    //     	var row = [];
    //     	for (var j = 0; j < table.rows[i].cells.length; j++) {
    //       		row.push(table.rows[i].cells[j].innerText);
    //     	}
    //     	csvContent += row.join(",") + "\r\n";
    //   	}

    //   	// Create a blob
    //   	var blob = new Blob([csvContent], {type: "text/csv"});

    //   	// Create a URL
    //   	var url = window.URL.createObjectURL(blob);

    //   	// Create a link element
    //   	var a = document.createElement("a");
    //   	a.href = url;
    //   	a.download = "data.csv";

    //   	// Append the link to the body
    //   	document.body.appendChild(a);

    //   	// Click the link
    //   	a.click();

    //   	// Cleanup
    //   	window.URL.revokeObjectURL(url);
    //   	document.body.removeChild(a);
    // });


	// document.getElementById("downloadExcel").addEventListener("click", function() {
    //   // Get the table
    //   var table = document.getElementById("sample_1");
    //   var html = table.outerHTML;

    //   // Create a blob
    //   var blob = new Blob([html], {type: "text/csv;charset=utf-8"});
	// //   Microsoft Excel Worksheet (.xlsx)

    //   // Create a URL
    //   var url = window.URL.createObjectURL(blob);

    //   // Create a link element
    //   var a = document.createElement("a");
    //   a.href = url;
    //   a.download = "data.csv";

    //   // Append the link to the body
    //   document.body.appendChild(a);

    //   // Click the link
    //   a.click();

    //   // Cleanup
    //   window.URL.revokeObjectURL(url);
    //   document.body.removeChild(a);
    // });

	// document.getElementById("downloadExcel").addEventListener("click", function() {
	// 	// Get the HTML table element
	// 	var table = document.getElementById("sample_1");

	// 	// Convert the table to a workbook
	// 	var workbook = XLSX.utils.table_to_book(table);

	// 	// Convert the workbook to a binary string
	// 	var binaryString = XLSX.write(workbook, { bookType: 'xlsx', type: 'binary' });

	// 	// Convert the binary string to a Blob
	// 	var blob = new Blob([s2ab(binaryString)], { type: 'application/octet-stream' });

	// 	// Create a link element to download the Blob
	// 	var a = document.createElement("a");
	// 	document.body.appendChild(a);
	// 	a.style = "display: none";
	// 	var url = window.URL.createObjectURL(blob);
	// 	a.href = url;
	// 	a.download = "data.xlsx";
	// 	a.click();
	// 	window.URL.revokeObjectURL(url);
	// });

	// Utility function to convert a string to an ArrayBuffer
	function s2ab(s) {
		var buf = new ArrayBuffer(s.length);
		var view = new Uint8Array(buf);
		for (var i = 0; i != s.length; ++i) view[i] = s.charCodeAt(i) & 0xFF;
		return buf;
	}
	
	//Custom excel export amber jajjar @kiran@04032024
	var checksheetContent = "";
	let selected_form_id = `<?=$selected_form_id;?>`;
	let audit_date = `<?=$audit_data->audit_date;?>`;
	let audited_by = `<?=$audit_data->audited_by;?>`;
	if(selected_form_id == 9206){//AIR
		checksheetContent = [
			["Instructions:"],
			["GRI 305-7", "1. Total weight (in Metric Tonnes, MT) that are used to produce and package the organization’s primary products and services during the reporting period, by: I. Non-renewable materials used , II. Renewable materials used"],
			["GRI 301-2", "Significant air emissions, in Metric Tonnes (MT), for each of the following: I. NOx, ii. SOx, iii. Persistent Organic Pollutants (POP), iv. Volatile Organic Compounds (VOC), v. Hazardous Air Pollutants (HAP), vi. Particulate Matter (PM), vii. Other standard categories of air emissions identified in relevant regulations"],
			["BRSR Principle 6 ", "Essential Indicator: NOx, SOx, Particulate Matter (PM), Persistent organic pollutants (POP), Volatile organic compounds (VOC), Hazardous air pollutants (HAP)"],
			["Date of filing the data", (audit_date ? audit_date : '')],
			["Data owner: Name and designation", (audited_by ? audited_by : '')],
			["Data sheets filled by: Name and designation", "Mr. Ashish Goyal (Sr. Manager)"],
			["Data sheets approved by: Name and designation", "Mr. Vinit Chaudhary (Plant Head)"],
			["Address of the plant", "Amber Enterprises India Limited , P 14 Street No.1 Sec-3 , Model Economic Township Village Dadri Toe , Jhajjar, Haryana- 124103"]
		];
	}
	if(selected_form_id == 9207){//MATERIAL
		checksheetContent = [
			["Instructions:"],
			["GRI 301-1", "1. Total weight (in Metric Tonnes, MT) that are used to produce and package the organization’s primary products and services during the reporting period, by: I. Non-renewable materials used , II. Renewable materials used"],
			["GRI 301-2", "1. Percentage of recycled input materials used to manufacture the organization’s primary products and services"],
			["GRI 301-3", "1. Percentage of reclaimed products and their packaging materials for each product category"],
			["BRSR Principle 2 ","Essential Indicator: Materials used, recycled or reused , Leadership Indicator: Reclaimed products and their packaging materials reused, recycled and safely disposed"],
			["Date of filing the data", (audit_date ? audit_date : '')],
			["Data owner: Name and designation", (audited_by ? audited_by : '')],
			["Data sheets filled by: Name and designation", "Mr. Jitender Yadav"],
			["Data sheets approved by: Name and designation", "Mr. Vinit Chaudhary (Plant Head)"],
			["Address of the plant", "Amber Enterprises India Limited , P 14 Street No.1 Sec-3 , Model Economic Township Village Dadri Toe , Jhajjar, Haryana- 124103"]
		];
	}
	if(selected_form_id == 9208){//WASTE
		checksheetContent = [
			["Instructions:"],
			["GRI 306-3", "1. Total weight of waste generated in metric tons, and a breakdown of this total by composition of the waste."],
			["GRI 306-4", "1. Total weight of waste diverted from disposal in metric tons, and a breakdown of this total by the following recovery operations: I. Preparation for reuse; ii. Recycling; iii. Other recovery operations."],
			["GRI 306-5", "1. Total weight of waste directed to disposal in metric tons, and a breakdown of this total by the following disposal operations: I. Incineration (with energy recovery); ii. Incineration (without energy recovery); iii. Landfilling; iv. Other disposal operations"],
			["BRSR Principle 2","Essential Indicator: Waste recovered through recycling, reusing and other recovery operations; Waste disposal by incineration, landfilling and other disposal operation (Plastic waste, e-waste, hazardous waste, non-hazardous waste, packaging waste, and other relevant waste categories)"],
			["Date of filing the data", (audit_date ? audit_date : '')],
			["Data owner: Name and designation", (audited_by ? audited_by : '')],
			["Data sheets filled by: Name and designation", "Mr. Praveen Kumar (Asst. Mgr.)"],
			["Data sheets approved by: Name and designation", "Mr. Vinit Chaudhary (Plant Head)"],
			["Address of the plant", "Amber Enterprises India Limited , P 14 Street No.1 Sec-3 , Model Economic Township Village Dadri Toe , Jhajjar, Haryana- 124103"]
		];
	}
	if(selected_form_id == 9209){//WATER
		checksheetContent = [
			["Instructions:"],
			["GRI 303-3", "Total water withdrawal from all areas in kilolitres (kL) , I. Surface water - water that occurs naturally on the Earth’s surface in ice sheets, ice caps, glaciers, icebergs, bogs, ponds, lakes, rivers, and streams , ii. Groundwater - water that is being held in, and that can be recovered from, an underground formation , iii. Seawater - water in a sea or in an ocean, iv. Produced water - water that enters the organization’s boundary as a result of extraction (e.g., crude oil), processing (e.g., sugar cane crushing), or use of any raw material, and has to consequently be managed by the organization , v. Third-party water -  municipal water suppliers and municipal wastewater treatment plants, public or private utilities, and other organizations involved in the provision, transport, treatment, disposal, or use of water"],
			["GRI 303-4", "Total water discharge to all areas (as described above)"],
			["GRI 303-5", "Total water consumption"],
			["BRSR Principle 2","Essential Indicator: Water withdrawal, water consumption, water discharge in kilolitres , Leadership Indicator: Water stress"],
			["Date of filing the data", (audit_date ? audit_date : '')],
			["Data owner: Name and designation", (audited_by ? audited_by : '')],
			["Data sheets filled by: Name and designation", "Mr. Ashish Goyal (Sr. Manager)"],
			["Data sheets approved by: Name and designation", "Mr. Vinit Chaudhary (Plant Head)"],
			["Address of the plant", "Amber Enterprises India Limited , P 14 Street No.1 Sec-3 , Model Economic Township Village Dadri Toe , Jhajjar, Haryana- 124103"]
		];
	}
	if(selected_form_id == 9219){//ENGERGY
		checksheetContent = [
			["Instructions:"],
			["GRI 302-1", "1. Total weight (in Metric Tonnes, MT) that are used to produce and package the organization’s primary products and services during the reporting period, by: I. Non-renewable materials used , II. Renewable materials used"],
			["GRI 302-4", "1. Percentage of recycled input materials used to manufacture the organization’s primary products and services"],
			["BRSR Principle 2" , "Essential Indicator : Electricity and fuel consumption from renewable and non-renewable sources, total energy consumption"],
			["Date of filing the data", (audit_date ? audit_date : '')],
			["Data owner: Name and designation", (audited_by ? audited_by : '')],
			["Data sheets filled by: Name and designation", "Mr. Ashish Goyal (Sr. Manager)"],
			["Data sheets approved by: Name and designation", "Mr. Vinit Chaudhary (Plant Head)"],
			["Address of the plant", "Amber Enterprises India Limited , P 14 Street No.1 Sec-3 , Model Economic Township Village Dadri Toe , Jhajjar, Haryana- 124103"]
		];
	}
	//@kiran@04032024-add custom rows on top of excel export
	document.getElementById("downloadExcel").addEventListener("click", function () {
		var tables = document.querySelectorAll("table");
		var workbook = XLSX.utils.book_new();
		// Create a new worksheet
		var firstWorksheet = XLSX.utils.aoa_to_sheet([[]]);
		var customRow = checksheetContent;
		// Add the custom row to the worksheet
		var customData = [];
		customRow.forEach(function (value) {
			if (Array.isArray(value)) {
				customData.push(value);
			} else {
				customData.push([value]);
			}
		});
		XLSX.utils.sheet_add_aoa(firstWorksheet, customData, { top: true });
		// Convert the existing table to a worksheet
		var firstTable = tables[0];
		var existingTableWorksheet = XLSX.utils.table_to_sheet(firstTable);
		// Append the existing table data to the new worksheet
		var existingTableData = XLSX.utils.sheet_to_json(existingTableWorksheet, { header: 1 });
		XLSX.utils.sheet_add_aoa(firstWorksheet, existingTableData, { origin: -1, top: true });
		XLSX.utils.book_append_sheet(workbook, firstWorksheet, "Sheet 1");
		// Save the workbook
		var wbout = XLSX.write(workbook, { bookType: 'xlsx', type: 'binary' });
		var blob = new Blob([s2ab(wbout)], { type: "application/octet-stream" });
		var url = window.URL.createObjectURL(blob);
		// Export
		var a = document.createElement("a");
		a.href = url;
		a.download = "ESG_monitoring_report.xlsx";
		a.click();
		window.URL.revokeObjectURL(url);
	});
	
	// document.getElementById("downloadExcel").addEventListener("click", function () {
		
	// 	var tables = document.querySelectorAll("table");
	// 	var workbook = XLSX.utils.book_new();

	// 	// Append your custom row to the first worksheet
	// 	var firstTable = tables[0]; // Assuming you want to modify the first table
	// 	var firstWorksheet = XLSX.utils.table_to_sheet(firstTable);
		
	// 	var customRow = checksheetContent;

	// 	//firstWorksheet['!rows'].push({ hpt: 24 }); // Adjust row height for better visibility

	// 	customRow.forEach(function (value, i) {
	// 		if (Array.isArray(value)) {
	// 			// If it's an array, it's a table row
	// 			XLSX.utils.sheet_add_aoa(firstWorksheet, [value], { origin: -1, top: true, left: i });
	// 		} else {
	// 			// If it's a string, it's a regular row
	// 			XLSX.utils.sheet_add_aoa(firstWorksheet, [[value]], { origin: -1, top: true, left: i });
	// 		}
	// 	});

	// 	XLSX.utils.book_append_sheet(workbook, firstWorksheet, "Sheet 1");

	// 	// Save the workbook
	// 	var wbout = XLSX.write(workbook, { bookType: 'xlsx', type: 'binary' });
	// 	var blob = new Blob([s2ab(wbout)], { type: "application/octet-stream" });
	// 	var url = window.URL.createObjectURL(blob);

	// 	//Export
	// 	var a = document.createElement("a");
	// 	a.href = url;
	// 	a.download = "ESG_monitoring_report.xlsx";
	// 	a.click();
	// 	window.URL.revokeObjectURL(url);
	// });
	//End
	
	// document.getElementById("downloadExcel").addEventListener("click", function() {
	// 	fnExcelReport();
	// });

	function fnExcelReport() {
		var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
		var j = 0;
		var tab = document.getElementById('sample_1'); // id of table

		for (j = 0; j < tab.rows.length; j++) {
			tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
			//tab_text=tab_text+"</tr>";
		}

		tab_text = tab_text + "</table>";
		tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
		tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
		tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

		var msie = window.navigator.userAgent.indexOf("MSIE ");

		// If Internet Explorer
		if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) {
			txtArea1.document.open("txt/html", "replace");
			txtArea1.document.write(tab_text);
			txtArea1.document.close();
			txtArea1.focus();

			sa = txtArea1.document.execCommand("SaveAs", true, "Say Thanks to Sumit.xls");
		} else {
			// other browser not tested on IE 11
			sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));
		}

		return sa;
	}

  </script>