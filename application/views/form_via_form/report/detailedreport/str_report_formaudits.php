<!DOCTYPE html>
<html lang="en">
<head>
    <title>BREAKDOWN DETAILS</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css" rel="stylesheet"/>
    <link href="https://nightly.datatables.net/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.dataTables.min.css"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <!-- <script src="http://code.jquery.com/jquery-latest.js"></script> -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <style type="text/css">

      body {
    margin: 0;
    font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol";
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #fff;
    text-align: left;
    background-color: #fff;
}
      
        .sectionName{
            background: lightgrey;
            padding: 5px;
            margin-bottom: 10px;
        }
        .sectionName > li{
            list-style: none;
        }
        .sectionName > li > strong{
            padding: 5px;color: black;font-weight: bold;margin-bottom: 0;

        }
        .resizable { width: 32%; height: 100px; padding: 0.5em; }
        .resizable h3 { text-align: center; margin: 0; }
        
        form#filter_form{
            margin-left: 5%;
            width: 100% !important;
        }

        @media only screen and (max-width: 768px) {
           /* For mobile phones: */
           [class*="kpistyle1"] {
            width: 46%;
            display: inline-block !important;
           }
         }
         @media only screen and (max-width: 768px) {
           /* For mobile phones: */
           [class*="kpi_chart"] {
            width: 98%;
            display: inline-block !important;
           }
         }
       .custom_color
        {
            color: black;  
        }
        .custom_table_color
        {
            color: #6c757d;  
        }
       .custom_size
        {
            font-size: 12px;  
        }
        p#error_txt{
          color: red;
          font-size: 14px;
          font-weight: 500;
          margin-top: 10px;
        }
        #header_txt{
          font-size: 14px;
          font-weight: 500;
          color: #666666;
        }
        img.img_box{
          background-color: #dee2e6;
        }
       
      .table td, th {
        padding: .7rem;
      }
      .daterangepicker .calendar-table th, .daterangepicker .calendar-table td {
        color: black !important;
      }
    </style>
</head>
<body style="background-color: #202124;">
<style type="text/css">
	.AuditView{
		background: #eeeff3;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
    .drp-selected 
    {
        color: black;
    }
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="margin: 10px; margin-right: 0px;">
				<div class="AuditData row">
					<div class="col-md-12">
						<style type="text/css">
							.borderremove {
								border-left: 0 !important;
								border-right: 0  !important;
							}
							.questiontd{
								background: green;
								color: white;
							}
						</style>
						<div class="datefilter row mb-3">
							<div class="col-md-2">
								<label style="color: black;">Fromdate</label>
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate;?>" placeholder="From Date" />
							</div>
							<div class="col-md-2">
								<label style="color: black;">Todate</label>
								<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate;?>" placeholder="To Date" />
							</div>
							<div class="col-md-2" style="margin-top: 7px;">
								<button class="btn btn-success default applydatefilter mt-4" >Apply</button>
							</div>
						</div>
						<div id="filter_div">
							<?php
								$data_arg = array("formaudits"=>$formaudits, "formquestions"=>$formquestions, "subformquestions"=>$subformquestions, "machinedata"=>$machinedata);
								$this->load->view('form_via_form/report/detailedreport/str_report_formaudits_filter',$data_arg);
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        //"paging": false,
    });
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    var site_url = "<?=site_url();?>";

    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var fvf_main_form_id = '<?=$fvf_main_form_id?>';
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/formviaform/report/detailed/form/audits/strfilter",
			data : {fromdate:fromdate,todate:todate,fvf_main_form_id:fvf_main_form_id},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });
</script>