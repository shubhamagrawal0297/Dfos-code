<!DOCTYPE html>
<html lang="en">
<head>
    <title>MTBF DASHBOARD</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.dataTables.min.css"/>
   
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
 <script src="http://code.jquery.com/jquery-latest.js"></script>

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
    </style>
</head>
<body style="background-color: #202124;">
<style type="text/css">
	.AuditView{
		background: #e2e4ef;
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
</style>
<div class="m-content">
	<div class="row" style="margin: auto; margin-top: 25px;">
		<div class="col-md-12" >
			<!-- <div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Audit Report View</strong>
			</div> -->
			<div class="AuditView">
				<div class="AuditData row">
					<div class="col-md-12">
						
						
						<table id="sample_2" class="table table-bordered" style="width:100%">
							<thead>
								<tr style="background-color: #1f73bc;">
									<td>Machine name</td>
									<td>MTBF</td>
								</tr>
							</thead>
							<tbody class="custom_color">
								<?php 
                                function date_sort($a, $b) {
                                    return strtotime($a) - strtotime($b);
                                }
                                foreach ($machinedata as $key => $value) :
                                    $dates = explode(',', $value->created_at);
                                    usort($dates, "date_sort");
                                    $seconds = 0;
                                    $previous_date = "";
                                    foreach ($dates as $keyD => $value_date) {
                                        if(!$previous_date){
                                            $previous_date = $value_date;
                                        }
                                        if($previous_date){
                                            $seconds += strtotime($value_date) - strtotime($previous_date);
                                            $previous_date = $value_date;
                                        }
                                    }
                                    $mtbf_diff = 0;
                                    if($seconds){
                                        $seconds = $seconds / count($dates);
                                        $array_format = array("seconds"=>$seconds);
                                        $mtbf_diff = $this->Sitefunction->convertSecondsToFormats($array_format);
                                    }
                                ?>
									<tr>
										<td><?=$value->answer;?></td>
										<td><?=$mtbf_diff;?></td>
									</tr>
								<?php endforeach;?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>
<script type="text/javascript">
 $(document).ready(function() {
    $('#sample_2').DataTable( {
        dom: 'Bfrtip',
        buttons: [
           'csv', 'excel', 'pdf'
        ]
    } );
} );
  
</script>
