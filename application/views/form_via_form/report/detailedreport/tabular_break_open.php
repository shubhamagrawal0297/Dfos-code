<!DOCTYPE html>
<html lang="en">
<head>
    <title>BREAKDOWN DETAILS</title>
    <meta charset="utf-8">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap.min.css">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script type="text/javascript" src="//cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.js"></script>
  <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css"/>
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
        .daterangepicker .calendar-table th, .daterangepicker .calendar-table td {
        color: black !important;
      }
     
    </style>
</head>
<body style="background-color: #202124;">
<style type="text/css">
    .lableName{
        font-size: 14px;
        color: #1589C2;
    }
</style>
<div class="m-content">
    <div class="row" style="margin: auto; margin-top: 25px;">
                        <div class="row col-md-12" style="margin: auto;">
                            <div class="col-md-3" style="margin-bottom: 10px;">
                               <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/tabular/breakdownopen/<?=$form_id; ?>"  novalidate>
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                <?php if(!empty($date_formula) && $date_formula == 'range')
                                    { ?>
                                <span style="color: #000;">Range: <?php echo $str_date; ?>/ <?php echo $end_date; ?>  <span><br>
                                <?php }else{ ?>
                                     <span style="color: #000;">Select Fiter Type<span><br>
                              <?php } ?>
                                <select class="form-control"  name="date_formula" id="date_formula"  style="padding: 3px; font-size:13px;">
                                    <option value="">Select Date Format</option>
                                    <option value="today" <?=(!empty($date_formula) && $date_formula == 'today' ? 'selected' : '');?> >Today</option>
                                    <option value="current_week" <?=(!empty($date_formula) && $date_formula == 'current_week' ? 'selected' : '');?> >Weeks</option>
                                    <option value="current_month" <?=(!empty($date_formula) && $date_formula == 'current_month' ? 'selected' : '');?> >Month</option>
                                    <option value="current_year" <?=(!empty($date_formula) && $date_formula == 'current_year' ? 'selected' : '');?> >Year</option>
                                    <option value="range" <?=(!empty($date_formula) && $date_formula == 'range' ? 'selected' : '');?> >Range</option>
                                </select>
                            </div>
                            <div class="col-xs-6 col-sm-6 col-md-3" id="range_block"  style="margin-top: 23px; display: <?=(!empty($date_formula) && $date_formula == 'range' ? 'block' : 'none');?>;">
                              <div class='input-group'  id='m_daterangepicker_2' >
                                <input type='text' name="date_range" class="form-control m-input" readonly placeholder="YYYY-MM-DD"/>
                                <span class="input-group-addon">
                                  <i class="la la-calendar-check-o"></i>
                                </span>
                              </div>
                              <input type="hidden" id="start_date" name="start_date" value="<?=(!empty($start_date) ? $str_date : "");?>">
                              <input type="hidden" id="end_date" name="end_date" value="<?=(!empty($end_date) ? $end_date : "");?>">
                            </div>
                            <div class="col-md-1">
                                 <input type="submit"value="Search" class="btn btn-primary" style="color: #fff; margin-top: 15px;">
                             </form>
                            </div>
                            <div class="col-md-1" >
                                <a style="margin-top: 15px;" href="<?=site_url();?>admin/formviaform/tabular/breakdownopen/<?=$form_id; ?>" class="btn btn-success">Refresh</a>
                            </div>
                            <div class="col-md-4"><h3 style="text-align: right; margin-top: 15px;"><span style="color: white;">Total Breakdown Open </span></h3></div>
                        </div>
						<div class="row col-md-12" style="margin:auto;">  
                        <div class="col-md-12">
						<table id="sample_2" class="table-responsive table-bordered table-dark" style="width:100%; table-layout:fixed;">
                            <thead class="thead-light" style="font-size: 16px;">
								<tr>
                                    <td style="width:40px;">Sr.No</td>
                                    <?php foreach ($formquestions as $key => $value) : ?>
                                        <?php if($key == 0)
                                               {
                                                  $width = '40px';
                                               }
                                               else if ($key == 1){
                                                  $width = '70px';
                                               } 
                                               else
                                                {
                                                   $width = '145px';
                                                }?>
                                     <td style="width:<?php echo $width; ?>"><?=$value->fvf_main_field_name;?></td>
                                    <?php endforeach;?>
                                    <?php foreach ($subformquestions as $key => $value) : ?>
                                         <td style="width: 105px;"><?=$value->fvf_sub_field_name;?></td>
                                    <?php endforeach;?>
                                    <td style="width: 105px;">Breakdown Raised By</td>
                                    <td style="width: 105px;">Breakdown Closed By</td>
                                    <td style="width: 100px;">Breakdown Completion Remark</td>
                                    <td style="width: 100px;">Breakdown Completion Image</td>
                                    <td style="width: 95px;">Start Time</td>
                                    <td style="width: 95px;">End Time</td>
                                    <td style="width: 80px;">MTTR</td>
                                    <td style="width: 105px;">Prod loss B/D Hrs</td>
                                </tr>
							</thead>
							<tbody style="font-size: 13px;">
                                 <?php 
                                    foreach ($formaudits as $key => $value) : 
                                        $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                                ?>
                                    <tr>
                                        <td><?=$key+1;?></td>
                                        
                                        <?php foreach ($formquestions as $keyQ => $value_q) : 
                                            $array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
                                            $answer_data = $this->FormViaFormReportModel->detailedReportFormAuditAnswers($array_answer);
                                        ?>
                                            <td>
                                                <?php 
                                                
                                                if($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image):?>
                                                    <img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
                                                    <strong style="word-break: break-word;">
                                                        <a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank" rel="noopener"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a>
                                                    </strong>
                                                <?php else: ?>
                                                    <?=$answer_data ? $answer_data->answer : "";?>
                                                <?php endif;?>
                                            </td>
                                        <?php endforeach;?>
                                        
                                        <?php foreach ($subformquestions as $keyQs => $value_qs) : 
                                            $array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_qs->fvf_sub_field_id);
                                            $answer_data = $this->FormViaFormReportModel->detailedReportSubFormAuditAnswers($array_answer);
                                        ?>
                                            <td>
                                                <?php if($answer_data->fvf_sub_field_type == "no_answer_type" && $answer_data->answer_image):?>
                                                <img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
                                                <strong style="word-break: break-word;"><a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank" rel="noopener"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a></strong>
                                                <?php else: ?>
                                                    <?=$answer_data ? $answer_data->answer : "";?>
                                                <?php endif;?>
                                            </td>

                                        <?php endforeach;?>

                                        <?php
                                            $lastncdata = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
                                        ?>
                                        <td><?=$auditor_data && $lastncdata ? $auditor_data->firstname." ".$auditor_data->lastname : "";?></td>
                                        <td><?=$lastncdata ? $lastncdata->closed_by : "";?></td>
                                        <td><?=$lastncdata ? $lastncdata->task_remark : "";?></td>
                                        <td><?php if($lastncdata->task_completion_image):?>
                                                <img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?>" width="100" class="mb-3">
                                                <strong style="word-break: break-word;"><a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?>" target="_blank" rel="noopener"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?></a></strong>
                                            <?php endif;?>
                                        </td>

                                        <td><?=$value->created_at;?></td>
                                        <td>
                                            <?=$lastncdata ? $lastncdata->task_completion_at : "";?>
                                        </td>
                                        <td><?php
                                                if($lastncdata):
                                                    $seconds  = strtotime($lastncdata->task_completion_at) - strtotime($value->created_at);
                                                    $array_format = array("seconds"=>$seconds);
                                                    $time_diff = $this->Sitefunction->convertSecondsToFormats($array_format);
                                                    echo $time_diff;
                                                else:
                                                    echo "Not applicable";
                                                endif;
                                            ?>
                                        </td>
                                        <td><?php 
                                            if($lastncdata):
                                                echo $time_diff;
                                            endif;
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach;?>
                            </tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	
<script type="text/javascript">
     $(document).ready(function() {
    var table = $('#sample_2').DataTable( {
         "bLengthChange": false,
        buttons: [ 'excel']
    } );
 
     table.buttons().container()
         .appendTo( '#sample_2_wrapper .col-sm-6:eq(0)' );
} );
</script>
<script type="text/javascript">
  $(function(){
    var BootstrapDaterangepicker = function () {
    
        //== Private functions
        var demos = function () {
            // input group and left alignment setup
            $('#m_daterangepicker_2').daterangepicker({
                buttonClasses: 'm-btn btn',
                applyClass: 'btn-primary',
                cancelClass: 'btn-secondary'
            }, function(start, end, label) {
                $('#m_daterangepicker_2 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
                // console.log(start.format('D/MM/YYYY') + ' - ' + end.format('D/MM/YYYY'));
                $("#start_date").val(start.format('D/MM/YYYY'));
                // console.log(end.format('D/MM/YYYY'));
                $("#end_date").val(end.format('D/MM/YYYY'));
                // $("#end_date").val(end.format('D/MM/YYYY'));
            });
        }
        return {
            // public functions
            init: function() {
                demos(); 
            }
        };
    }();

    jQuery(document).ready(function() {    
        BootstrapDaterangepicker.init();
    });
  });
  $("#date_formula").on("change", function(){
    var date_formula = $(this).find(":selected").val();
    if(date_formula == 'range'){
      $("#range_block").show();
      
    }else{
      $("#range_block").hide();
    }
  });
</script>
  