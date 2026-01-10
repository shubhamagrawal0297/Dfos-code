<?php 
/*$this->load->library('pdf');
$dompdf = new Dompdf\Dompdf();
ob_start();*/
?>
<style type="text/css">
	@page { margin: 0px; }
	body { margin: 0px; }
	.page-break {
		page-break-after: always;
	}
	td > p{
		margin-top: 3px;
		margin-bottom: 10px;
	}

</style>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>DFOS | Audit Report PDF</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="<?=site_url();?>/assets/image_used/logo_login.png" />
	<link rel="stylesheet" href="<?=site_url();?>assets/externaljscss/jquery//bootstrap.min.css">
	<!-- <link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" /> -->
	<!-- <link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" /> -->
	<script src="<?=site_url();?>assets/externaljscss/jquery//jquery.min.js"></script>
	<script src="<?=site_url();?>assets/externaljscss/jquery/popper.min.js"></script>
	<script src="<?=site_url();?>assets/externaljscss/jquery/bootstrap.min.js"></script>
	<style type="text/css">
		@media print {
			body {
				-webkit-print-color-adjust: exact;
				font-size: 12px !important;
			}
            print-color-adjust: exact;
            td{
            	font-size: 12px !important;
            }
			.AuditView{
				background: white;
			    /*padding: 16px;*/
			    border-radius: 14px;
			    margin-bottom: 15px;
			}
			.AuditView > p{
				font-size: 12px;
			}
			.lableName{
				font-size: 12px;
		    	color: #1589C2;
			}
			.borderremove {
				border-left: 0 !important;
				border-right: 0  !important;
			}
			.questiontd{
				background: green !important;
				color: white !important;
			}
			canvas#supplier_product_control, canvas#process_control, canvas#system_control{
				width: 600px !important;
				height: 350px !important;
				margin-left: auto;
		    	margin-right: auto;
			}
			div.m-portlet__head{
		        padding: 8px;
    			background-color: #cfeaef !important;
		    }
            #general_table2 > thead tr{
                background-color:rgb(30,62,158) !important;
                color:#FFFFFF !important;
            }
            #sample_4 tbody td{
/*		        white-space: break-spaces !important;*/
		    }

		}
		table.dataTable tbody th, table.dataTable tbody td{
        	font-size: 12px !important;
        	padding: 4px 6px !important;
        }
        .table td, .table th{
        	padding: 4px 6px !important;
        	font-size: 12px !important;
        }
        table.dataTable thead th, table.dataTable thead td{
        	padding: 4px 6px !important;
        }
        h3.m-portlet__head-text{
        	font-size: 20px !important;
        }
        canvas#supplier_product_control, canvas#process_control, canvas#system_control{
            width: 600px !important;
            height: 350px !important;
            margin-left: auto;
            margin-right: auto;
        }
        #sample_4 tbody td{
/*	        white-space: break-spaces !important;*/
	    }
	</style>
</head>
<body>
	<div class="container-fluid" id="dvContainer">
		<div class="jumbotron mb-0 pb-0 pt-2" style="background-color: #fff;" style="padding-bottom: 0px;margin-bottom: 0px;">
			<div class="row col-md-12 pl-0 pr-0">
				<div class="col-md-6 mt-2 pl-0 pr-0" style="width: 100%; font-size: 20px;">
					<p class="mb-1"><strong>Checksheet</strong> : <?=$main_audit->fvf_main_form_name;?></p>
					<p class="mb-1"><strong>Audit Report Submission Date</strong>: <?=date("d M, Y h:i A",strtotime($main_audit->created_at));?></p>
					<p class="mb-1"><strong>Audited By</strong> : <?=$main_audit->audited_by;?></p>
					<p class="mb-1"><strong>Control Number</strong> : <?='IMDM:QA:BP:FF:18';?></p>
					<!-- $main_audit->control_number -->
					<p class=""><strong>Overall score </strong>
						<?php 
						// $array_score = array("fvf_main_audit_id"=>$main_audit->fvf_main_audit_id); 
							// echo $this->FormViaFormReportModel->fvfAuditOverallScore($array_score);
						?>
					</p>
					<table class="table table-bordered" style="max-width:50% !important;">
						<tr>
							<th style="text-align:right;">Over all Score</th>
							<th style="text-align:right;">Total Score</th>
							<th style="text-align:right;">Percentage%</th>
                            <th style="text-align:right;">Remark</th>
						</tr>
                        
                        <?php if(!empty($summary_data)) : 
                            $ij_count = 0;$mx_tot = 0;$ac_tot = 0;$sc_tot = 0;
                            foreach ($summary_data as $gkey => $arow) :           
                                $ij_count++;
                                if($arow->Details != '' && $arow->Details != 'NA'){
                                    $mx_tot = $mx_tot + $arow->max_score;
                                    $ac_tot = $ac_tot + $arow->Details;
                                    $sc_tot = $sc_tot + $arow->score_percent;

                                }
                            endforeach;

                            $background = "#000000";
                            $remark = "";$bc_color = "";
                            if(!empty($ac_tot) && !empty($mx_tot)){
                                $allover_avg = round(($ac_tot/$mx_tot) * 100,2);
                            }else{
                                $allover_avg = 0;
                            }
                            if($allover_avg >= 90){
                                $remark = "Excellent";
                                $bc_color = "#00b050 !important";
                            }else if($allover_avg >= 50 && $allover_avg < 60){
                                $remark = "Satisfactory";
                                $bc_color = "#ffc000 !important";
                            }else if($allover_avg >= 60 && $allover_avg < 75){
                                $remark = "Average";
                                $bc_color = "#ffff00 !important";
                            }else if($allover_avg >= 75 && $allover_avg < 90){
                                $remark = "Good";
                                $bc_color = "#92d050 !important";
                            }else{
                                $remark = "Poor";
                                $bc_color = "#ff0000 !important";
                            }
                        endif;

                            ?>
                        <tr>
                            <td align="right"><?=$mx_tot;?></td>
                            <td align="right"><?=$ac_tot;?></td>
                            <td align="right"><?=sprintf('%0.2f', $allover_avg);?></td>
                            <td align="right" style="background-color:<?=$bc_color;?>">
                                <span style="color:<?=$background;?>">
                                    <?=$remark;?>
                                </span>
                            </td>
                        </tr>
                        <!-- @Nilesh@02042024  -->
						<!-- <tr>
							<?php $m_score = 0;$a_score = 0;$p_score = 0;?>
							<?php foreach ($audit_summary_data as $gkey => $arow) : ?>
								<?php
									$m_score = $m_score + $arow->max_score;
									$a_score = $a_score + $arow->actual_score;
									$p_score = $p_score + $arow->score_percent;
                                    
								?>
							<?php endforeach; ?>
                            <?php 
                                $percentage_count = ($m_score != 0) ? round(($a_score / $m_score) * 100 ,2) : 0;
                                $background = "#000000";
                                $remark = "";$bc_color = "";
                                if($percentage_count >= 90){
                                    $remark = "Excellent";
                                    $bc_color = "#00b050 !important";
                                }else if($percentage_count >= 50 && $percentage_count < 60){
                                    $remark = "Satisfactory";
                                    $bc_color = "#ffc000 !important";
                                }else if($percentage_count >= 60 && $percentage_count < 75){
                                    $remark = "Average";
                                    $bc_color = "#ffff00 !important";
                                }else if($percentage_count >= 75 && $percentage_count < 90){
                                    $remark = "Good";
                                    $bc_color = "#92d050 !important";
                                }else{
                                    $remark = "Poor";
                                    $bc_color = "#ff0000 !important";
                                }
                            ?>
							<td align="right"><?=$m_score?></td>
							<td align="right"><?=$a_score?></td>
							<td align="right"><?=$percentage_count;?></td> 
                            <td align="right" style="background-color:<?=$bc_color;?>;" ><?=$remark;?></td>
						</tr> -->
                        <!-- end -->
					</table>
				</div>
				<div class="col-md-6 pl-0 pr-0" style="width: 100%;text-align: right;float: none;">
					<!-- <img src="<?=site_url();?>/assets/image_used/hero_logo.jpg" width="100" height="100"> -->
                    <div>
                    	<img src="<?=site_url();?>/assets/image_used/new_hero_logo.svg" width="300">
                    </div>
                    <div>
                    	<a href="javascript:void(0)" style="color: #111;background: white;border-color: #ebedf2;" class="btn btn-secondary" id="downpdf"><i class="fa fa-print" aria-hidden="true"></i> Download</a>
                    </div>
				</div>
			</div>
		</div>
		<!-- <div class="page-break"></div> -->
		<div class="container-fluid" >
			<div class="row">
		        <div class="col-md-12">
		            <div class="m-portlet m-portlet--tab" >
		                <div class="m-portlet__body" style="border: .5px solid; ">
                             <div class="row">
                                <div class="col-md-12 table-responsive">
	                                	<div class="m-portlet__head" style="padding: 8px;background-color: #cfeaef !important;">
					                    <div class="m-portlet__head-caption">
					                        <div class="m-portlet__head-title" style="width:100%;" >
					                            <span class="m-portlet__head-icon m--hide">
					                                <h3 class="m-portlet__head-text">
					                                General Information
					                            	</h3>
					                            </span>		                            
					                        </div>
					                    </div>
			                		</div>
                                    <table class="table table-bordered table-hover" id="general_table2" style="width:100%">
                                        <thead>
                                            <tr style="background-color:rgb(0,128,0) !important;color:#FFFFFF;">
                                                <th class="questiontd" style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;text-align:right; padding: 5px;">Supplier : <?=$area_name;?>
                                                </th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;padding: 5px;" class="questiontd">Audited By : <?=$main_audit->audited_by;?></th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;padding: 5px;" class="questiontd">Date : <?=date("d/m/Y h:i A",strtotime($main_audit->created_at));?></th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                                <div class="col-md-6 table-responsive">
                                    <table class="table table-bordered table-hover" id="general_table" style="width:100%" >
                                        <thead>
                                            <tr style="background-color:rgb(30,62,158) !important;color:#FFFFFF;">
                                                <th style="background-color:rgb(30,62,158) !important;color:#FFFFFF !important;" class="questiontd" colspan="2">General Information 1</th>
                                            </tr>
                                            <tr>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd">Vendor Details</th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd">General Information</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(!empty($general_section)) : ?>
                                                <?php foreach ($general_section as $gkey => $grow) : ?>
                                                    <tr>
                                                        <td><?=$grow->Vendor_Details;?></td>
                                                        <td><?=$grow->Details != '' ? $grow->Details : 'NA';?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6 table-responsive">
                                    <table class="table table-bordered table-hover" id="general_table1" style="width:100%" >
                                        <thead>
                                            <tr style="background-color:rgb(30,62,158) !important;color:#FFFFFF;">
                                                <th style="background-color:rgb(30,62,158) !important;color:#FFFFFF !important;" class="questiontd" colspan="2">General Information 2</th>
                                            </tr>
                                            <tr>
                                            	<th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd" colspan="2">Current Performance(Last Month)</th>
                                                <!-- <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd">Vendor Details</th> -->
                                                <!-- <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd">General Information</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(!empty($general_section1)) : ?>
                                                <?php foreach ($general_section1 as $gkey => $grow) : ?>
                                                    <tr>
                                                        <td><?=$grow->Vendor_Details;?></td>
                                                        <td><?=$grow->Details != '' ? $grow->Details : 'NA';?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
		            </div>
		        </div>
		    </div>
	
            <br>
        	<div class="row">
                <div class="col-md-12">
                    <div class="m-portlet m-portlet--tab" >                        
                        <div class="m-portlet__body" style="border: .5px solid;">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                	<div class="m-portlet__head" style="padding: 8px;background-color: #cfeaef !important;">
			                            <div class="m-portlet__head-caption">
			                                <div class="m-portlet__head-title" style="width:100%;" >
			                                    <h3 class="m-portlet__head-text">
			                                        Audit Summary
			                                    </h3>
			                                </div>
			                            </div>
                        			</div>	
                                    <table class="table table-bordered table-hover" id="sudit_summary_table" style="width:100%" >
                                        <thead>
                                            <tr>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd">S.No.</th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd">Area of Evaluation</th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd" style="text-align:center;" align="center">Max. Marks</th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd" style="text-align:center;" align="center">Actual Marks</th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd" style="text-align:center;" align="center">Score %</th>
                                                <th style="background-color:rgb(0,128,0) !important;color:#FFFFFF !important;" class="questiontd" style="text-align:center;" align="center">Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(!empty($summary_data)) : $ij_count = 0;
                                                $mx_tot = 0;$ac_tot = 0;$sc_tot = 0;
                                                $poor = "#ff0000";
                                                $satisfactory = "#ffc000";
                                                $avarage = "#0D0D0D";
                                                $good = "#92d050";
                                                $excellent = "#00b050";
                                                $all_avg = 0;
                                             ?>
                                                <?php foreach ($summary_data as $gkey => $arow) : ?>
                                                    <?php 
                                                        $ij_count++;
                                                        // $section_data = $this->Sitefunction->getIdWiseData("form_via_form_main_sections","fvf_section_id",$arow->area_of_evaluation);
                                                        $background = "#000000";
                                                        $remark = "";$bc_color = "";
                                                        if($arow->score_percent >= 90){
                                                            // $background = $excellent;
                                                            $remark = "Excellent";
                                                            $bc_color = "#00b050 !important";
                                                        }else if($arow->score_percent >= 50 && $arow->score_percent < 60){
                                                            // $background = $satisfactory;
                                                            $remark = "Satisfactory";
                                                            $bc_color = "#ffc000 !important";
                                                        }else if($arow->score_percent >= 60 && $arow->score_percent < 75){
                                                            // $background = $avarage;
                                                            $remark = "Average";
                                                            $bc_color = "#ffff00 !important";
                                                        }else if($arow->score_percent >= 75 && $arow->score_percent < 90){
                                                            // $background = $good;
                                                            $remark = "Good";
                                                            $bc_color = "#92d050 !important";
                                                        }else{
                                                            // $background = $poor;
                                                            $remark = "Poor";
                                                            $bc_color = "#ff0000 !important";
                                                        }

                                                        if($arow->Details != '' && $arow->Details != 'NA'){
		                                                    $mx_tot = $mx_tot + $arow->max_score;
		                                                    $ac_tot = $ac_tot + $arow->Details;
		                                                    $sc_tot = $sc_tot + $arow->score_percent;

		                                                }
                                                    ?>
                                                    <tr>
                                                        <td><?=$ij_count;?></td>
                                                        <td><?=$arow->section_name;?></td>
                                                        <td align="right"><?=!empty($arow->Details) && $arow->Details != 'N/A' && !empty($arow->max_score) ? $arow->max_score : 0;?></td>
                                                		<td align="right"><?=(!empty($arow->Details) ? $arow->Details : 0);?></td>
                                                		<td align="right"><?=!empty($arow->Details) && $arow->Details != 'N/A' && !empty($arow->score_percent) ? $arow->score_percent : 0;?></td>
                                                        <td align="right" style="background-color:<?=$bc_color;?>"><span style="color:<?=$background;?>"><?=$remark;?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                <?php 
                                                    $background = "#000000";
                                                    $remark = "";$bc_color = "";
                                                    if(!empty($ac_tot) && !empty($mx_tot)){
                                                		// $allover_avg = round(($ac_tot/$mx_tot) * 100,2);
                                                    	$allover_avg = round(($ac_tot/$mx_tot) * 100,2);
                                            		}else{
                                                		$allover_avg = 0;
                                            		}
                                                    if($allover_avg >= 90){
                                                        $remark = "Excellent";
                                                        $bc_color = "#00b050 !important";
                                                    }else if($allover_avg >= 50 && $allover_avg < 60){
                                                        $remark = "Satisfactory";
                                                        $bc_color = "#ffc000 !important";
                                                    }else if($allover_avg >= 60 && $allover_avg < 75){
                                                        $remark = "Average";
                                                        $bc_color = "#ffff00 !important";
                                                    }else if($allover_avg >= 75 && $allover_avg < 90){
                                                        $remark = "Good";
                                                        $bc_color = "#92d050 !important";
                                                    }else{
                                                        $remark = "Poor";
                                                        $bc_color = "#ff0000 !important";
                                                    }
                                                ?>
                                                <tr>
                                                    <td></td>
                                                    <td align="right"><strong>Total</strong></td>
                                                    <td align="right"><?=$mx_tot;?></td>
                                                    <td align="right"><?=$ac_tot;?></td>
                                                    <td align="right"><?=sprintf('%0.2f', $allover_avg);?></td>
                                                    <td align="right" style="background-color:<?=$bc_color;?>"><span style="color:<?=$background;?>"><?=$remark;?></span></td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Product Control
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body" style="padding-top: 10px;">
                    <div class="row">
                        <div class="col-md-5 table-responsive">
                            <table class="table table-bordered table-hover" id="product_table" style="width:100%" >
                                <thead>
                                    <tr>
                                        <th style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important; text-align:center;" class="questiontd">Parameters</th>
                                        <th style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;" class="questiontd">Max.</th>
                                        <th style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;" class="questiontd" >Actual</th>
                                        <th style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;" class="questiontd" >Score %</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 

                                    if(!empty($product_control_data)) :
                                        $poor = "#ff0000";
                                        $satisfactory = "#ffc000";
                                        $avarage = "#0D0D0D";
                                        $good = "#92d050";
                                        $excellent = "#00b050";
                                        $black = "#000000";
                                     ?>
                                        <?php foreach ($product_control_data as $pkey => $prow) :
                                            // $section_data = $this->Sitefunction->getIdWiseData("form_via_form_main_sections","fvf_section_id",$prow->area_of_evaluation);
                                            $background = "";
                                            $bc_color = "";
                                            if($prow->score_percent >= 90){
                                                // $background = $excellent;
                                                $background = $black;
                                                $bc_color = "#00b050";
                                            }else if($prow->score_percent >= 50 && $prow->score_percent < 60){
                                                $bc_color = "#ffc000";
                                                // $background = $satisfactory;
                                                $background = $black;
                                            }else if($prow->score_percent >= 60 && $prow->score_percent < 75){
                                                $bc_color = "#FEFE00";
                                                // $background = $avarage;
                                                $background = $black;
                                            }else if($prow->score_percent >= 75 && $prow->score_percent < 90){
                                                $bc_color = "#92d050";
                                                $background = $black;
                                                // $background = $good;
                                            }else{
                                                $bc_color = "#ff0000";
                                                $background = $black;
                                                // $background = $poor;
                                            }
                                         ?>
                                            <tr>
                                                <td><?=!empty($prow->global_tag_name) ? substr($prow->global_tag_name, 29) : '';?></td>
                                                <td align="center"><?=$prow->Details != '' && $prow->Details != 'NA' && !empty($prow->max_score) ? $prow->max_score : 0;?></td>
                                                <td align="center"><?=$prow->Details != '' && $prow->Details != 'NA' ? $prow->Details : 'NA';?></td>
                                                <td align="center" style="background-color:<?=$bc_color;?>"><span style="color:<?=$background;?>"><strog><?=$prow->score_percent;?></strog></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-7">
                            <!-- graph block -->
                            <canvas id="supplier_product_control" width="300px" height="150px"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Process Control
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body" style="padding-top: 10px;">
                    <div class="row">
                        <div class="col-md-5 table-responsive">
                            <table class="table table-bordered table-hover" id="process_table" style="width:100%" >
                                <thead>
                                    <tr>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;" >Parameters</th>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;">Max.</th>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;">Actual</th>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;">Score %</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($process_control_data)) : 
                                        // echo "<pre>";print_r($process_control_data);
                                        $poor = "#ff0000";
                                        $satisfactory = "#ffc000";
                                        $avarage = "#0D0D0D";
                                        $good = "#92d050";
                                        $excellent = "#00b050";
                                        $black = "#000000";
                                        ?>
                                        <?php foreach ($process_control_data as $pckey => $pcrow) :
                                            $background = "";
                                            $bc_color = "";
                                            if($pcrow->score_percent >= 90){
                                                $background = $black;
                                                // $background = $excellent;
                                                $bc_color = "#00b050";
                                            }else if($pcrow->score_percent >= 50 && $pcrow->score_percent < 60){
                                                 $bc_color = "#ffc000";
                                                // $background = $satisfactory;
                                                $background = $black;
                                            }else if($pcrow->score_percent >= 60 && $pcrow->score_percent < 75){
                                                $bc_color = "#FEFE00";
                                                $background = $black;
                                                // $background = $avarage;
                                            }else if($pcrow->score_percent >= 75 && $pcrow->score_percent < 90){
                                                $bc_color = "#92d050";
                                                // $background = $good;
                                                $background = $black;
                                            }else{
                                                $bc_color = "#ff0000";
                                                // $background = $poor;
                                                $background = $black;
                                            }
                                         ?>
                                            <tr>
                                                <td><?=!empty($pcrow->global_tag_name) ? substr($pcrow->global_tag_name, 29) : '';?></td>
                                                <td align="center"><?=$pcrow->Details != '' && $pcrow->Details != 'NA' && !empty($pcrow->max_score) ? $pcrow->max_score : 0;?></td>
                                                <td align="center"><?=$pcrow->Details != '' && $pcrow->Details != 'NA' ? $pcrow->Details : 'NA';?></td>
                                                <td align="center" style="background-color:<?=$bc_color;?>"><span style="color:<?=$background;?>"><?=$pcrow->score_percent;?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-7">
                            <!-- graph block -->
                            <canvas id="process_control" width="300px" height="150px"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                System Control
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body" style="padding-top: 10px;">
                    <div class="row">
                        <div class="col-md-5 table-responsive">
                            <table class="table table-bordered table-hover" id="system_table" style="width:100%" >
                                <thead>
                                    <tr>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;">Parameters</th>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;">Max.</th>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;">Actual</th>
                                        <th class="questiontd" style="background-color: rgb(0, 128, 0) !important; color: rgb(255, 255, 255) !important;text-align:center;">Score %</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($system_control_data)) : 
                                        $poor = "#ff0000";
                                        $satisfactory = "#ffc000";
                                        $avarage = "#0D0D0D";
                                        $good = "#92d050";
                                        $excellent = "#00b050";
                                        $black = "#000000";
                                        ?>
                                        <?php foreach ($system_control_data as $skey => $srow) :
                                            $background = "";
                                            $bc_color = "";
                                            if($srow->score_percent >= 90){
                                                // $background = $excellent;
                                                $background = $black;
                                                $bc_color = "#00b050";
                                            }else if($srow->score_percent >= 50 && $srow->score_percent < 60){
                                                $bc_color = "#ffc000";
                                                // $background = $satisfactory;
                                                $background = $black;
                                            }else if($srow->score_percent >= 60 && $srow->score_percent < 75){
                                                $bc_color = "#FEFE00";
                                                // $background = $avarage;
                                                $background = $black;
                                            }else if($srow->score_percent >= 75 && $srow->score_percent < 90){
                                                $bc_color = "#92d050";
                                                // $background = $good;
                                                $background = $black;
                                            }else{
                                                $bc_color = "#ff0000";
                                                // $background = $poor;
                                                $background = $black;
                                            }
                                         ?>
                                            <tr>
                                                <td><?=!empty($srow->global_tag_name) ? substr($srow->global_tag_name, 28) : '';?></td>
                                                <td align="center"><?=$srow->Details != '' && $srow->Details != 'NA' && !empty($srow->max_score) ? $srow->max_score : 0;?></td>
                                                <td align="center"><?=$srow->Details != '' && $srow->Details != 'NA' ? $srow->Details : 'NA';?></td>
                                                <td align="center" style="background-color:<?=$bc_color;?>"><span style=" color:<?=$background;?>"><?=$srow->score_percent;?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-7">
                            <!-- graph block -->
                            <canvas id="system_control" width="300px" height="150px"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>

    <!-- Additional comment section -->
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <!-- <div class="m-portlet__head" style="padding: 8px;background-color: #cfeaef !important;">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Additional Comments
                            </h3>
                        </div>
                    </div>
                </div> -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                        <span class="m-portlet__head-icon m--hide">
                                            <i class="la la-gear"></i>
                                        </span>
                                        <h3 class="m-portlet__head-text">
                                            Observation Highlights
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive" >
                                        <table id="sample_5" class="table-bordered display nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th class="questiontd">Sr.No</th>
                                                    <th class="questiontd">Section</th>
                                                    <th class="questiontd">Question</th>
                                                    <th class="questiontd">Answer</th>
                                                    <th class="questiontd">Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $k = 0;
                                                ?>  
                                                    <?php
                                                        $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$obervation_section_id);
                                                        $observation_highlights = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswersNew($array_sect);
                                                        // echo "<pre>";print_r($questions_answer);
                                                        foreach ($observation_highlights as $keyQ => $value_q):
                                                            
                                                            $k++;
                                                    ?>
                                                        <tr>
                                                            <td><?=$k;?></td>
                                                            <td><?=$value_q->fvf_section_name;?></td>
                                                            <td><strong><?=$value_q->fvf_main_field_name;?></strong></td>
                                                            <td>
                                                                <span style="white-space:pre-line !important;" ><?=$value_q->answer != '' && $value_q->answer != 'NA' ? $value_q->answer : 'NA';?></span>
                                                            </td>
                                                            <td>
                                                                <?=$value_q->answer_remark;?>
                                                                <?php if($value_q->answer_image){
                                                                    $answer_arr = explode(',', $value_q->answer_image);
                                                                    foreach ($answer_arr as $value) {
                                                                        $imageNewUrl = $this->ImageUpload->getAnswerImageUrl($value,$value_q->created_at);
                                                                    ?>
                                                                    <?php if($imageNewUrl) : ?>
                                                                        <a href="<?=$imageNewUrl;?>" target="_blank" >  
                                                                        <img src="<?=$imageNewUrl;?>" width="100">
                                                                        </a>
                                                                    <?php endif; ?>
                                                                <?php } } ?>     		
                                                            </td>
                                                        </tr>
                                                    <?php
                                                        endforeach;
                                                    ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end -->
    <br>
	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                <!-- Supplier Audit  -->
                                Product Control
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12 table-responsive" >
                            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="questiontd">Sr.No</th>
                                        <th class="questiontd">Section</th>
                                        <th class="questiontd">Check Point</th>
                                        <th class="questiontd" style="text-align:center;">Maximum Score</th>
                                        <th class="questiontd" style="text-align:center;">Actual Score</th>
                                        <th class="questiontd">Observation</th>
                                        <th class="questiontd">Image</th>
                                        <!-- <th class="questiontd">Remark</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <?php
                                        $k = 0;
                                        $total_score = 0;
                                        $total_number = 0;
                                        // foreach ($sectiondata as $key => $value):
                                    ?>  
                                        <?php
                                            $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$product_data_sections);
                                            // $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
                                            $questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswersNew($array_sect);
                                            // echo "<pre>";print_r($questions_answer);
                                            $sum = 0;
                                            $max_sum = 0;
                                            foreach ($questions_answer as $keyQ => $value_q):
                                                if(is_numeric($value_q->answer)){
                                                    $sum = round($sum + $value_q->answer);
                                                    $total_number = $total_number + 1;
                                                }
                                                $main_question = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$value_q->fvf_main_field_id);
                                                if(!empty($main_question) && $value_q->answer != '' && $value_q->answer != 'NA' && !empty($main_question->scoring_max_range)){
                                                    $max_sum = $max_sum + $main_question->scoring_max_range;
                                                }

                                                $global_tagid = !empty($main_question) ? $main_question->global_tag_id : 0;

                                                $global_tagdata = $this->SitefunctionIot->get_data_by_id("global_tags","global_tag_id",$global_tagid,"",array(),"","","","row");

                                                $fvf_max_question_number = $this->FormViaFormReportModel->fvfMainMaxQuestionNumberValue($value_q->fvf_main_field_id);
                                                $percentage = "";
                                                if($fvf_max_question_number){
                                                    $percentage = ($value_q->answer * 100) / $fvf_max_question_number;
                                                    $percentage = number_format($percentage, 2);
                                                }
                                                $ac_data = $value_q->answer ?? 0;
                                                $mx_data = $main_question->scoring_max_range ?? 0;
                                                //$percentage_dt = round(($ac_data / $mx_data) * 100 ,2);
                                                if ($mx_data != 0) {
                                                    $ac_data_numeric = (float)$ac_data;
                                                    $mx_data_numeric = (float)$mx_data;
                                                    $percentage_dt = round(($ac_data_numeric / $mx_data_numeric) * 100 ,2);
                                                } else {
                                                    $percentage_dt = 0; // or any default value
                                                }
                                                $background = "#000000";
                                                /*$remark = "";$bc_color = "";
                                                if($percentage_dt >= 90){
                                                    $remark = "Excellent";
                                                    $bc_color = "#00b050 !important";
                                                }else if($percentage_dt >= 50 && $percentage_dt < 60){
                                                    $remark = "Satisfactory";
                                                    $bc_color = "#ffc000 !important";
                                                }else if($percentage_dt >= 60 && $percentage_dt < 75){
                                                    $remark = "Average";
                                                    $bc_color = "#ffff00 !important";
                                                }else if($percentage_dt >= 75 && $percentage_dt < 90){
                                                    $remark = "Good";
                                                    $bc_color = "#92d050 !important";
                                                }else{
                                                    $remark = "Poor";
                                                    $bc_color = "#ff0000 !important";
                                                }*/
                                                $k++;
                                        ?>
                                            <tr style="<?=$value_q->answer == '' || $value_q->answer == 'NA' ? 'background-color:#b9b5b5;' : '';?>" >
                                                <td><?=$k;?></td>
                                                <td><?=$value_q->fvf_section_name;?></td>
                                                <!-- <td><?=!empty($global_tagdata) ? $global_tagdata->global_tag_name : '';?></td> -->
                                                <td><?=$value_q->fvf_main_field_name;?></td>
                                                <td align="center"><?=!empty($main_question) && $value_q->answer != '' && $value_q->answer != 'NA' ? $main_question->scoring_max_range : 0;?></td>
                                                <td align="center"><?=$value_q->answer != '' && $value_q->answer != 'NA' ? $value_q->answer : 'NA';?></td>
                                                <td><span style="white-space: pre-line"><?=$value_q->answer_remark;?></span></td>
                                               <td>
                                                    <?php if($value_q->answer_image){ 
                                                        $answer_arr = explode(',', $value_q->answer_image);
                                                        foreach ($answer_arr as $value) {
                                                        	$imageNewUrl = $this->ImageUpload->getAnswerImageUrl($value,$value_q->created_at);
                                                        ?>
                                                        <?php if($imageNewUrl):?>
	                                                        <a href="<?=$imageNewUrl;?>" target="_blank" >  
	                                                          <img src="<?=$imageNewUrl;?>" width="100">
	                                                        </a>
                                                        <?php endif;?>
                                                    <?php }} ?>
                                                </td>
                                                <!-- <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td> -->
                                                <!-- <td><?=$value_q->is_nc_marked ? "Yes" : "";?></td>
                                                <td><?=$value_q->task_remark;?></td>
                                                <td>
                                                    <?php if($value_q->task_completion_image){ ?>
                                                        <img src="<?=site_url();?>uploads/form_via_form/task_images/<?=$value_q->task_completion_image;?>" width="100">
                                                        </strong>
                                                    <?php } ?>
                                                </td>
                                                <td><?=$fvf_max_question_number;?></td> -->
                                            </tr>
                                        <?php
                                            endforeach;
                                        ?>
                                    <?php if($main_audit->view_score_form==0 && $is_screen !='audit') { $total_score += $sum; ?>
                                        <tr>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove" align="right"><strong>Total Score :</strong></td>
                                            <td align="center" class="borderremove"><strong><?=$max_sum;?></strong></td>
                                            <td align="center" class="borderremove"><strong><?=$sum;?></strong></td>
                                            <?php 
                                                $percentage_dt = round(($sum / $max_sum) * 100 ,2);
                                                $remark = "";$bc_color = "";
                                                if($percentage_dt >= 90){
                                                    $remark = "Excellent";
                                                    $bc_color = "#00b050 !important";
                                                }else if($percentage_dt >= 50 && $percentage_dt < 60){
                                                    $remark = "Satisfactory";
                                                    $bc_color = "#ffc000 !important";
                                                }else if($percentage_dt >= 60 && $percentage_dt < 75){
                                                    $remark = "Average";
                                                    $bc_color = "#ffff00 !important";
                                                }else if($percentage_dt >= 75 && $percentage_dt < 90){
                                                    $remark = "Good";
                                                    $bc_color = "#92d050 !important";
                                                }else{
                                                    $remark = "Poor";
                                                    $bc_color = "#ff0000 !important";
                                                }
                                            ?>
                                            <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td>
                                            <!-- <td class="borderremove"></td> -->
                                            <td class="borderremove"></td>
                                            <!-- <td class="borderremove"></td> -->
                                            <!-- <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td> -->
                                        </tr>
                                    <?php } ?>

                                    <?php
                                        foreach ($sub_audits as $key => $value) {
                                    ?>
                                        <tr style="background: #10ABD7 !important;color:white">
                                            <th class="borderremove"></th>
                                            <th class="borderremove"><?=$value->fvf_sub_form_name;?></th>
                                            <th class="borderremove"></th>
                                            <th class="borderremove"></th>
                                            <!-- <th class="borderremove"></th>
                                            <td class="borderremove"></td>
                                            <th class="borderremove"></th>
                                            <th class="borderremove"></th> -->
                                            <th><?=$value->audited_by;?></th>
                                            <th><?=date("d/m/Y h:i A",strtotime($value->created_at));?></th>
                                            <td class="borderremove"></td>
                                            <!-- <td class="borderremove"></td> -->
                                        </tr>

                                        <tr>
                                            <th class="questiontd">Sr.No</th>
                                            <th class="questiontd">Section</th>
                                            <th class="questiontd">Check Point</th>
                                            <th class="questiontd" style="text-align:center;">Maximum Score</th>
                                            <th class="questiontd" style="text-align:center;">Actual Score</th>
                                            <th class="questiontd">Observation</th>
                                            <th class="questiontd">Image</th>
                                            <!-- <th class="questiontd">Remark</th> -->
                                        <!--    <th class="questiontd">NC marked</th>
                                            <th class="questiontd">NC remark</th>
                                            <th class="questiontd">Completion Image</th>
                                            <th class="questiontd">Total</th> -->
                                            <!-- <th class="questiontd">Percentage</th> -->
                                            <!-- <th class="questiontd">Tag</th> -->
                                        </tr>
                                            
                                    <?php 
                                        $u = 0;
                                        $sub_formdata = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id"=>$value->fvf_sub_audit_id));
                                            $sub_anser = 0;$sub_max = 0;
                                            foreach ($sub_formdata as $keyQ => $value_q){
                                                $sub_anser = $sub_anser + $value_q->answer;
                                                $fvf_max_question_number = $this->FormViaFormReportModel->fvfSubMaxQuestionNumberValue($value_q->fvf_sub_field_id);
                                                $percentage = "";
                                                if($fvf_max_question_number){
                                                    $percentage = ($value_q->answer * 100) / $fvf_max_question_number;
                                                    $percentage = number_format($percentage, 2);
                                                }

                                                $sub_question = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$value_q->fvf_sub_field_id);
                                                if(!empty($sub_question) && !empty($sub_question->scoring_max_range)){
                                                    $sub_max = $sub_max + $sub_question->scoring_max_range;
                                                }

                                                $global_tagid = !empty($sub_question) ? $sub_question->global_tag_id : 0;

                                                $global_tagdata = $this->SitefunctionIot->get_data_by_id("global_tags","global_tag_id",$global_tagid,"",array(),"","","","row");
                                                $ac_data = $value_q->answer ?? 0;
                                                $mx_data = $sub_question->scoring_max_range ?? 0;
                                                /*$percentage_dt = round(($ac_data / $mx_data) * 100 ,2);
                                                $background = "#000000";
                                                $remark = "";$bc_color = "";
                                                if($percentage_dt >= 90){
                                                    $remark = "Excellent";
                                                    $bc_color = "#00b050 !important";
                                                }else if($percentage_dt >= 50 && $percentage_dt < 60){
                                                    $remark = "Satisfactory";
                                                    $bc_color = "#ffc000 !important";
                                                }else if($percentage_dt >= 60 && $percentage_dt < 75){
                                                    $remark = "Average";
                                                    $bc_color = "#ffff00 !important";
                                                }else if($percentage_dt >= 75 && $percentage_dt < 90){
                                                    $remark = "Good";
                                                    $bc_color = "#92d050 !important";
                                                }else{
                                                    $remark = "Poor";
                                                    $bc_color = "#ff0000 !important";
                                                }*/
                                                $u++;
                                    ?>
                                        <tr>
                                            <td><?=$u;?></td>
                                            <td><?=(!empty($global_tagdata) ? $global_tagdata->global_tag_name : '');?></td>
                                            <td><?=$value_q->fvf_sub_field_name;?></td>
                                            <td align="center"><?=(!empty($sub_question) ? $sub_question->scoring_max_range : '');?></td>
                                            <td align="center"><?=$value_q->answer;?></td>
                                            <td><span style="white-space: pre-line"><?=$value_q->answer_remark;?></span></td>
                                            <td>
                                                <?php if($value_q->answer_image){ 
                                                    $answer_arr = explode(',', $value_q->answer_image);
                                                        foreach ($answer_arr as $value) {
                                                        	$imageNewUrl = $this->ImageUpload->getAnswerImageUrl($value,$value_q->created_at);
                                                            ?>
                                                    <?php if($imageNewUrl):?>
                                                        <a href="<?=$imageNewUrl;?>" target="_blank" >  
                                                          <img src="<?=$imageNewUrl;?>" width="100">
                                                        </a>
                                                    <?php endif;?>
                                                <?php }} ?>
                                            </td>
                                            <!-- <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td> -->
                                        </tr>
                                    <?php
                                            }
                                        }
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    
    <!-- End Supplier wise product control -->
    <!-- Process control -->
	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                <!-- Supplier Audit  -->
                                Process Control
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12 table-responsive" >
                            <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="questiontd">Sr.No</th>
                                        <th class="questiontd">Section</th>
                                        <th class="questiontd">Check Point</th>
                                        <th class="questiontd" style="text-align:center;">Maximum Score</th>
                                        <th class="questiontd" style="text-align:center;">Actual Score</th>
                                        <th class="questiontd">Observation</th>
                                        <th class="questiontd">Image</th>
                                        <!-- <th class="questiontd">Remark</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <?php
                                        $total_score = 0;
                                        $total_number = 0;
                                        // foreach ($sectiondata as $key => $value):
                                    ?>  
                                        <?php
                                            $y = 0;
                                            $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$process_data_sections);
                                            // $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
                                            $questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswersNew($array_sect);
                                            // echo "<pre>";print_r($questions_answer);
                                            $sum = 0;$total_max = 0;
                                            foreach ($questions_answer as $keyQ => $value_q):
                                                if(is_numeric($value_q->answer)){
                                                    $sum = $sum + $value_q->answer;
                                                    $total_number = $total_number + 1;
                                                }

                                                $main_question = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$value_q->fvf_main_field_id);
                                                if(!empty($main_question) && $value_q->answer != '' && $value_q->answer != 'NA' && $main_question->scoring_max_range){
                                                    $total_max = $total_max + $main_question->scoring_max_range;
                                                }

                                                $global_tagid = !empty($main_question) ? $main_question->global_tag_id : 0;

                                                $global_tagdata = $this->SitefunctionIot->get_data_by_id("global_tags","global_tag_id",$global_tagid,"",array(),"","","","row");
                                                
                                                $fvf_max_question_number = $this->FormViaFormReportModel->fvfMainMaxQuestionNumberValue($value_q->fvf_main_field_id);
                                                $percentage = "";
                                                if($fvf_max_question_number){
                                                    $percentage = ($value_q->answer * 100) / $fvf_max_question_number;
                                                    $percentage = number_format($percentage, 2);
                                                }
                                                $ac_data = $value_q->answer ?? 0;
                                                $mx_data = $main_question->scoring_max_range ?? 0;
                                                
                                                $y++;
                                        ?>
                                            <tr style="<?=$value_q->answer == '' || $value_q->answer == 'NA' ? 'background-color:#b9b5b5;' : '';?>">
                                                <td><?=$y;?></td>
                                                <td><?=$value_q->fvf_section_name;?></td>
                                                <!-- <td><?=!empty($global_tagdata) ? $global_tagdata->global_tag_name : '';?></td> -->
                                                <td><?=$value_q->fvf_main_field_name;?></td>
                                                <td align="center"><?=!empty($main_question) && $value_q->answer != '' && $value_q->answer != 'NA' ? $main_question->scoring_max_range : 0;?></td>
                                                <td align="center"><?=$value_q->answer != '' && $value_q->answer != 'NA' ? $value_q->answer : 'NA';?></td>
                                                <td><span style="white-space: pre-line"><?=$value_q->answer_remark;?></span></td>
                                                <td>
                                                    <?php if($value_q->answer_image){ 
                                                        $answer_arr = explode(',', $value_q->answer_image);
                                                        foreach ($answer_arr as $value) {
                                                        	$imageNewUrl = $this->ImageUpload->getAnswerImageUrl($value,$value_q->created_at);
                                                    ?>
                                                        <?php if($imageNewUrl):?>
	                                                        <a href="<?=$imageNewUrl;?>" target="_blank" >  
	                                                          <img src="<?=$imageNewUrl;?>" width="100">
	                                                        </a>
                                                        <?php endif;?>
                                                    <?php }} ?>
                                                </td>
                                                <!-- <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td> -->
                                                <!-- <td><?=$value_q->is_nc_marked ? "Yes" : "";?></td>
                                                <td><?=$value_q->task_remark;?></td>
                                                <td>
                                                    <?php if($value_q->task_completion_image){ ?>
                                                        <img src="<?=site_url();?>uploads/form_via_form/task_images/<?=$value_q->task_completion_image;?>" width="100">
                                                        </strong>
                                                    <?php } ?>
                                                </td>
                                                <td><?=$fvf_max_question_number;?></td> -->
                                            </tr>
                                        <?php
                                            endforeach;
                                        ?>
                                    <?php if($main_audit->view_score_form==0 && $is_screen !='audit') { $total_score += $sum; ?>
                                        <tr>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove" align="right"><strong>Total Score : </strong></td>
                                            <td align="center" class="borderremove"><strong><?=$total_max?></strong></td>
                                            <td align="center" class="borderremove"><strong><?=$sum;?></strong></td>
                                            <?php 
                                                $percentage_dt = round(($sum / $total_max) * 100 ,2);
                                                $background = "#000000";
                                                $remark = "";$bc_color = "";
                                                if($percentage_dt >= 90){
                                                    $remark = "Excellent";
                                                    $bc_color = "#00b050 !important";
                                                }else if($percentage_dt >= 50 && $percentage_dt < 60){
                                                    $remark = "Satisfactory";
                                                    $bc_color = "#ffc000 !important";
                                                }else if($percentage_dt >= 60 && $percentage_dt < 75){
                                                    $remark = "Average";
                                                    $bc_color = "#ffff00 !important";
                                                }else if($percentage_dt >= 75 && $percentage_dt < 90){
                                                    $remark = "Good";
                                                    $bc_color = "#92d050 !important";
                                                }else{
                                                    $remark = "Poor";
                                                    $bc_color = "#ff0000 !important";
                                                }
                                            ?>
                                            <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td>
                                            <!-- <td class="borderremove"></td> -->
                                            <td class="borderremove"></td>
                                            <!-- <td class="borderremove"></td> -->
                                            <!-- <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td> -->
                                        </tr>
                                    <?php } ?>
                                    <?php
                                        // endforeach;
                                    ?>
                                    <!-- 
                                    <?php if($total_score):
                                        $average = $total_score/$total_number;
                                    ?>
                                        <tr>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove">Overall Score : <strong><?=$total_score;?></strong></td>
                                            <td class="borderremove">Average Score : <strong><?=number_format($average,2);?></strong></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                        </tr>
                                    <?php endif;?> -->

                                    <?php
                                        foreach ($sub_audits as $key => $value) {
                                    ?>
                                        <tr style="background: #10ABD7 !important;color:white">
                                            <th class="borderremove"></th>
                                            <th class="borderremove"><?=$value->fvf_sub_form_name;?></th>
                                            <!-- <th class="borderremove"></th>
                                            <th class="borderremove"></th>
                                            <th class="borderremove"></th>
                                            <td class="borderremove"></td> -->
                                            <th class="borderremove"></th>
                                            <th class="borderremove"></th>
                                            <th><?=$value->audited_by;?></th>
                                            <th><?=date("d/m/Y h:i A",strtotime($value->created_at));?></th>
                                            <td class="borderremove"></td>
                                            <!-- <td class="borderremove"></td> -->
                                        </tr>

                                        <tr>
                                            <th class="questiontd">Sr.No</th>
                                            <th class="questiontd">Section</th>
                                            <th class="questiontd">Check Point</th>
                                            <th class="questiontd" style="text-align:center;">Maximum Score</th>
                                            <th class="questiontd" style="text-align:center;">Actual Score</th>
                                            <th class="questiontd">Observation</th>
                                            <th class="questiontd">Image</th>
                                            <!-- <th class="questiontd">Remark</th> -->
                                        <!--    <th class="questiontd">NC marked</th>
                                            <th class="questiontd">NC remark</th>
                                            <th class="questiontd">Completion Image</th>
                                            <th class="questiontd">Total</th> -->
                                        </tr>
                                            
                                    <?php 
                                        $u = 0;
                                        $sub_formdata = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id"=>$value->fvf_sub_audit_id));
                                            foreach ($sub_formdata as $keyQ => $value_q){

                                                $fvf_max_question_number = $this->FormViaFormReportModel->fvfSubMaxQuestionNumberValue($value_q->fvf_sub_field_id);
                                                $percentage = "";
                                                if($fvf_max_question_number){
                                                    $percentage = ($value_q->answer * 100) / $fvf_max_question_number;
                                                    $percentage = number_format($percentage, 2);
                                                }

                                                $sub_question = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$value_q->fvf_sub_field_id);

                                                $global_tagid = !empty($sub_question) ? $sub_question->global_tag_id : 0;

                                                $global_tagdata = $this->SitefunctionIot->get_data_by_id("global_tags","global_tag_id",$global_tagid,"",array(),"","","","row");
                                                $ac_data = $value_q->answer ?? 0;
                                                $mx_data = $sub_question->scoring_max_range ?? 0;
                                                /*$percentage_dt = round(($ac_data / $mx_data) * 100 ,2);
                                                $background = "#000000";
                                                $remark = "";$bc_color = "";
                                                if($percentage_dt >= 90){
                                                    $remark = "Excellent";
                                                    $bc_color = "#00b050 !important";
                                                }else if($percentage_dt >= 50 && $percentage_dt < 60){
                                                    $remark = "Satisfactory";
                                                    $bc_color = "#ffc000 !important";
                                                }else if($percentage_dt >= 60 && $percentage_dt < 75){
                                                    $remark = "Average";
                                                    $bc_color = "#ffff00 !important";
                                                }else if($percentage_dt >= 75 && $percentage_dt < 90){
                                                    $remark = "Good";
                                                    $bc_color = "#92d050 !important";
                                                }else{
                                                    $remark = "Poor";
                                                    $bc_color = "#ff0000 !important";
                                                }*/
                                                $u++;
                                    ?>
                                        <tr>
                                            <td><?=$u;?></td>
                                            <td><?=(!empty($global_tagdata) ? $global_tagdata->global_tag_name : '');?></td>
                                            <td><?=$value_q->fvf_sub_field_name;?></td>
                                            <td align="center"><?=(!empty($sub_question) ? $sub_question->scoring_max_range : '');?></td>
                                            <td align="center"><?=$value_q->answer;?></td>
                                            <td><span style="white-space: pre-line"><?=$value_q->answer_remark;?></span></td>
                                            <td>
                                                <?php if($value_q->answer_image){
                                                    $answer_arr = explode(',', $value_q->answer_image);
                                                    foreach ($answer_arr as $value) {
                                                    	$imageNewUrl = $this->ImageUpload->getAnswerImageUrl($value,$value_q->created_at);
                                                 ?>
                                                    <?php if($imageNewUrl):?>
                                                        <a href="<?=$imageNewUrl;?>" target="_blank" >  
                                                          <img src="<?=$imageNewUrl;?>" width="100">
                                                        </a>
                                                    <?php endif;?>
                                                <?php }} ?>
                                            </td>
                                            <!-- <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td> -->
                                        </tr>
                                    <?php
                                            }
                                        }
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <!-- End Process control -->
    <!-- System Control  -->
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                <!-- Supplier Audit  -->
                                System Control
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12 table-responsive" >
                            <table id="sample_3" class="table-bordered display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="questiontd">Sr.No</th>
                                        <th class="questiontd">Section</th>
                                        <th class="questiontd">Check Point</th>
                                        <th class="questiontd" style="text-align:center;">Maximum Score</th>
                                        <th class="questiontd" style="text-align:center;">Actual Score</th>
                                        <th class="questiontd">Observation</th>
                                        <th class="questiontd">Image</th>
                                        <!-- <th class="questiontd">Remark</th> -->
                                        <!-- <th class="questiontd">NC marked</th>
                                        <th class="questiontd">NC remark</th>
                                        <th class="questiontd">Completion Image</th>
                                        <th class="questiontd">Total</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <?php
                                        $total_score = 0;
                                        $total_number = 0;
                                        // foreach ($sectiondata as $key => $value):
                                    ?>  
                                        <?php
                                            $p = 0;
                                            $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$system_data_sections);

                                            // $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
                                            $questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswersNew($array_sect);
                                            $sum = 0;$total_max = 0;
                                            foreach ($questions_answer as $keyQ => $value_q):
                                                if(is_numeric($value_q->answer)){
                                                    $sum = $sum + $value_q->answer;
                                                    $total_number = $total_number + 1;
                                                }

                                                $main_question = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$value_q->fvf_main_field_id);
                                                if(!empty($main_question) && $value_q->answer != '' && $value_q->answer != 'NA' && !empty($main_question->scoring_max_range)){
                                                    $total_max = $total_max + $main_question->scoring_max_range;
                                                }
                                                $global_tagid = !empty($main_question) ? $main_question->global_tag_id : 0;

                                                $global_tagdata = $this->SitefunctionIot->get_data_by_id("global_tags","global_tag_id",$global_tagid,"",array(),"","","","row");
                                                
                                                $fvf_max_question_number = $this->FormViaFormReportModel->fvfMainMaxQuestionNumberValue($value_q->fvf_main_field_id);
                                                $percentage = "";
                                                if($fvf_max_question_number){
                                                    $percentage = ($value_q->answer * 100) / $fvf_max_question_number;
                                                    $percentage = number_format($percentage, 2);
                                                }
                                                $ac_data = $value_q->answer ?? 0;
                                                $mx_data = $main_question->scoring_max_range ?? 0;
                                                
                                                $p++;
                                        ?>
                                            <tr style="<?=$value_q->answer == ''  || $value_q->answer == 'NA' ? 'background-color:#b9b5b5;' : '';?>" >
                                                <td><?=$p;?></td>
                                                <td><?=$value_q->fvf_section_name;?></td>
                                                <!-- <td><?=!empty($global_tagdata) ? $global_tagdata->global_tag_name : '';?></td> -->
                                                <td><?=$value_q->fvf_main_field_name;?></td>
                                                <td align="center"><?=!empty($main_question) && $value_q->answer != '' && $value_q->answer != 'NA' ? $main_question->scoring_max_range : 0;?></td>
                                                <td align="center"><?=$value_q->answer != '' && $value_q->answer != 'NA' ? $value_q->answer : 'NA';?></td>
                                                <td><span style="white-space: pre-line"><?=!empty($value_q->answer_remark) ? $value_q->answer_remark : '';?></span></td>
                                                <td>
                                                    <?php if($value_q->answer_image){
                                                        $answer_arr = explode(',', $value_q->answer_image);
                                                        foreach ($answer_arr as $value) {
                                                        	$imageNewUrl = $this->ImageUpload->getAnswerImageUrl($value,$value_q->created_at);
                                                         ?>
                                                        <?php if($imageNewUrl):?>
	                                                        <a href="<?=$imageNewUrl;?>" target="_blank" >  
	                                                          <img src="<?=$imageNewUrl;?>" width="100">
	                                                        </a>
                                                        <?php endif;?>
                                                    <?php }} ?>
                                                </td>
                                                
                                                <!-- <td><?=$value_q->is_nc_marked ? "Yes" : "";?></td>
                                                <td><?=$value_q->task_remark;?></td>
                                                <td>
                                                    <?php if($value_q->task_completion_image){ ?>
                                                        <img src="<?=site_url();?>uploads/form_via_form/task_images/<?=$value_q->task_completion_image;?>" width="100">
                                                        </strong>
                                                    <?php } ?>
                                                </td>
                                                <td><?=$fvf_max_question_number;?></td> -->
                                            </tr>
                                        <?php
                                            endforeach;
                                        ?>
                                    <?php if($main_audit->view_score_form==0 && $is_screen !='audit') { $total_score += $sum; ?>
                                        <tr>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove" align="right"><strong>Total Score : </strong></td>
                                            <td align="center" class="borderremove"><strong><?=$total_max;?></strong></td>
                                            <td align="center" class="borderremove"><strong><?=$sum;?></strong></td>
                                            <?php 
                                                $percentage_dt = round(($sum / $total_max) * 100 ,2);
                                                $background = "#000000";
                                                $remark = "";$bc_color = "";
                                                if($percentage_dt >= 90){
                                                    $remark = "Excellent";
                                                    $bc_color = "#00b050 !important";
                                                }else if($percentage_dt >= 50 && $percentage_dt < 60){
                                                    $remark = "Satisfactory";
                                                    $bc_color = "#ffc000 !important";
                                                }else if($percentage_dt >= 60 && $percentage_dt < 75){
                                                    $remark = "Average";
                                                    $bc_color = "#ffff00 !important";
                                                }else if($percentage_dt >= 75 && $percentage_dt < 90){
                                                    $remark = "Good";
                                                    $bc_color = "#92d050 !important";
                                                }else{
                                                    $remark = "Poor";
                                                    $bc_color = "#ff0000 !important";
                                                }
                                            ?>
                                            <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td>
                                            <!-- <td class="borderremove"></td> -->
                                            <td class="borderremove"></td>
                                            <!-- <td class="borderremove"></td> -->
                                            <!-- <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td> -->
                                        </tr>
                                    <?php } ?>
                                    <?php
                                        // endforeach;
                                    ?>
                                <!-- 
                                    <?php if($total_score):
                                        $average = $total_score/$total_number;
                                    ?>
                                        <tr>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove">Overall Score : <strong><?=$total_score;?></strong></td>
                                            <td class="borderremove">Average Score : <strong><?=number_format($average,2);?></strong></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                            <td class="borderremove"></td>
                                        </tr>
                                    <?php endif;?> -->

                                    <?php
                                        foreach ($sub_audits as $key => $value) {
                                    ?>
                                        <tr style="background: #10ABD7 !important;color:white">
                                            <th class="borderremove"></th>
                                            <th class="borderremove"><?=$value->fvf_sub_form_name;?></th>
                                            <!-- <th class="borderremove"></th>
                                            <th class="borderremove"></th>
                                            <th class="borderremove"></th>
                                            <td class="borderremove"></td> -->
                                            <th class="borderremove"></th>
                                            <th class="borderremove"></th>
                                            <th><?=$value->audited_by;?></th>
                                            <th><?=date("d/m/Y h:i A",strtotime($value->created_at));?></th>
                                            <td class="borderremove"></td>
                                            <!-- <td class="borderremove"></td> -->
                                        </tr>

                                        <tr>
                                            <th class="questiontd">Sr.No</th>
                                            <th class="questiontd">Section</th>
                                            <th class="questiontd">Check Point</th>
                                            <th class="questiontd" style="text-align:center;">Maximum Score</th>
                                            <th class="questiontd" style="text-align:center;">Actual Score</th>
                                            <th class="questiontd">Observation</th>
                                            <th class="questiontd">Image</th>
                                            <!-- <th class="questiontd">Remark</th> -->
                                            <!-- <th class="questiontd">NC marked</th>
                                            <th class="questiontd">NC remark</th>
                                            <th class="questiontd">Completion Image</th>
                                            <th class="questiontd">Total</th> -->
                                        </tr>
                                            
                                    <?php 
                                        $k = 0;
                                        $sub_formdata = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id"=>$value->fvf_sub_audit_id));
                                            foreach ($sub_formdata as $keyQ => $value_q){

                                                $fvf_max_question_number = $this->FormViaFormReportModel->fvfSubMaxQuestionNumberValue($value_q->fvf_sub_field_id);
                                                $percentage = "";
                                                if($fvf_max_question_number){
                                                    $percentage = ($value_q->answer * 100) / $fvf_max_question_number;
                                                    $percentage = number_format($percentage, 2);
                                                }

                                                $sub_question = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$value_q->fvf_sub_field_id);

                                                $global_tagid = !empty($sub_question) ? $sub_question->global_tag_id : 0;

                                                $global_tagdata = $this->SitefunctionIot->get_data_by_id("global_tags","global_tag_id",$global_tagid,"",array(),"","","","row");
                                                $ac_data = $value_q->answer ?? 0;
                                                $mx_data = $sub_question->scoring_max_range ?? 0;
                                                // $percentage_dt = round(($ac_data / $mx_data) * 100 ,2);
                                                // $background = "#000000";
                                                // $remark = "";$bc_color = "";
                                                // if($percentage_dt >= 90){
                                                //     $remark = "Excellent";
                                                //     $bc_color = "#00b050 !important";
                                                // }else if($percentage_dt >= 50 && $percentage_dt < 60){
                                                //     $remark = "Satisfactory";
                                                //     $bc_color = "#ffc000 !important";
                                                // }else if($percentage_dt >= 60 && $percentage_dt < 75){
                                                //     $remark = "Average";
                                                //     $bc_color = "#ffff00 !important";
                                                // }else if($percentage_dt >= 75 && $percentage_dt < 90){
                                                //     $remark = "Good";
                                                //     $bc_color = "#92d050 !important";
                                                // }else{
                                                //     $remark = "Poor";
                                                //     $bc_color = "#ff0000 !important";
                                                // }
                                                $k++;
                                    ?>
                                        <tr>
                                            <td><?=$k;?></td>
                                            <td><?=(!empty($global_tagdata) ? $global_tagdata->global_tag_name : '');?></td>
                                            <td><?=$value_q->fvf_sub_field_name;?></td>
                                            <td align="center"><?=(!empty($sub_question) ? $sub_question->scoring_max_range : '');?></td>
                                            <td align="center"><?=$value_q->answer;?></td>
                                            <td><span style="white-space: pre-line"><?=$value_q->answer_remark;?></span></td>
                                            <td>
                                                <?php if($value_q->answer_image){ 
                                                    $answer_arr = explode(',', $value_q->answer_image);
                                                        foreach ($answer_arr as $value) {
                                                        	$imageNewUrl = $this->ImageUpload->getAnswerImageUrl($value,$value_q->created_at);
                                                            ?>
                                                    <?php if($imageNewUrl):?>
                                                        <a href="<?=$imageNewUrl;?>" target="_blank" >  
                                                          <img src="<?=$imageNewUrl;?>" width="100">
                                                        </a>
                                                    <?php endif;?>
                                                <?php }} ?>
                                            </td>
                                            <!-- <td style="background-color: <?=$bc_color;?>"><?=$remark;?></td> -->
                                        </tr>
                                    <?php
                                            }
                                        }
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end System Control -->
    <br>
    <!-- Additional comment section -->
    
    <!-- end -->
    <br>
	</div>
</div>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/externaljscss/chart/chart.js"></script>
<script type="text/javascript">
	
    function printDiv() 
    {
        window.print();
    }
</script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        // dom: 'Bfrtip',
        // buttons: [
        //     {extend: 'excel', text: 'Export to Excel'}	//'excel'
        // ],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#sample_2').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#sample_3').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#sample_4').dataTable({
        order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#sample_5').dataTable({
        order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#general_table').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
     $('#sudit_summary_table').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#product_table').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#product_table2').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#product_table3').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#process_table').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
    $('#system_table').dataTable({
    	order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
</script>
<script type="text/javascript">
// Chart.defaults.global.defaultFontSize = 16;
	// supplier product control
	<?php if(!empty($product_control_data)) : ?>
		var data_label = [];
		var data_product = [];
		<?php foreach ($product_control_data as $pkey => $prow) : ?>
            data_label.push("<?=!empty($prow->global_tag_name) ? substr($prow->global_tag_name, 29) : '';?>");
			data_product.push(<?=$prow->Details != '' && $prow->Details != 'NA' && !empty($prow->score_percent) ? $prow->score_percent : 0;?>);
		<?php endforeach; ?>
		new Chart(document.getElementById("supplier_product_control"), {
	        type: 'radar',
	        data: {
	          labels: data_label,
	          datasets: [{
	            label: 'Product Control',
	            data: data_product,
	            fill: true,
	            backgroundColor: 'rgba(255, 99, 132, 0.2)',
	            borderColor: 'rgb(255, 99, 132)',
	            pointBackgroundColor: 'rgb(255, 99, 132)',
	            pointBorderColor: '#fff',
	            pointHoverBackgroundColor: '#fff',
	            pointHoverBorderColor: 'rgb(255, 99, 132)'
	          }]

	        },
	        options: {
                responsive: true,
                title: {
                    display: false,
                    text: 'Product Control'
                },
               	borderWidth: 6,
                scales: {
                    r: {
                    	grid: {
        					lineWidth: 4,
        					// color: '#575962'
      					},
                        pointLabels: {
                            font: {
                              size: 14,
                              weight: 'bold'
                            }
                        },
                        min: 0,
                        max: 100,
                        stepSize: 20,
                    }
                },
                /*scale: {
                    min: 0,
                    max: 100,
                    stepSize: 10,
                },*/
	        	/*responsive: true,
            	maintainAspectRatio: false,
	        	plugins: {
			      	legend: {
			        	labels: {
			          		font: {
			            		size: 8
			          		},
			          		// color: 'red',
			        	}
			      	}
			    },
	            responsive: true,
	            scaleBeginAtZero: false,
	            title: {
	                display: false,
	                text: 'Product Control'
	            },
                scale: {
                    ticks: {
                        beginAtZero: true,
                        stepSize: 10,
                        max: 100,
                        min:0,
                    }
                }*/
	            /*scales: {
                    r: {
                        pointLabels: {
						    font: {
						      size: 8
						    }
						},
                        beginAtZero: false,
                    },
                    suggestedMin: 0,
                    suggestedMax: 100,
                }*/
               
	            // legend: {
	            //     display: true,
	            //     position: 'left'
	            // }
	        }
	    });
	<?php endif; ?>

	//process controll
	<?php if(!empty($process_control_data)) : ?>
		var data_label = [];
		var data_product = [];
		<?php foreach ($process_control_data as $pckey => $pcrow) : ?>
            data_label.push("<?=!empty($pcrow->global_tag_name) ? substr($pcrow->global_tag_name, 29) : '';?>");
			data_product.push(<?=$pcrow->Details != '' && $pcrow->Details != 'NA' && !empty($pcrow->score_percent) ? $pcrow->score_percent : 0;?>);
		<?php endforeach; ?>

		new Chart(document.getElementById("process_control"), {
	        type: 'radar',
	        data: {
	          labels: data_label,
	          datasets: [{
	            label: 'Process Control',
	            data: data_product,
	            fill: true,
	            backgroundColor: 'rgba(179,181,198,0.2)',
	            borderColor: 'rgba(179,181,198,1)',
	            pointBackgroundColor: 'rgba(179,181,198,1)',
	            pointBorderColor: '#fff',
	            pointHoverBackgroundColor: '#fff',
	            pointHoverBorderColor: 'rgb(255, 99, 132)'
	          }]

	        },
	        options: {
                responsive: true,
                title: {
                    display: false,
                    text: 'Product Control'
                },
                borderWidth: 6,
                scales: {
                    r: {
                    	grid: {
        					lineWidth: 4,
        					// color: '#575962'
      					},
                        pointLabels: {
                            font: {
                              size: 14,
                              weight: 'bold'
                            }
                        },
                        min: 0,
                        max: 100,
                        stepSize: 20,
                    }
                },
	        // 	responsive: true,
            // 	maintainAspectRatio: false,
	        // 	plugins: {
			   //    	legend: {
			   //      	labels: {
			   //        		font: {
			   //          		size: 8
			   //        		},
			   //        		// color: 'red',
			   //      	}
			   //    	}
			   //  },
	           //  responsive: true,
	           //  scaleBeginAtZero: false,
	           //  title: {
	           //      display: false,
	           //      text: 'Process Control'
	           //  },
               //  scale: {
               //      ticks: {
               //          beginAtZero: true,
               //          min:0,
               //          max: 100,
               //          stepSize: 10,
               //      }
               //  },
	           // /* scales: {
               //      r: {
               //          pointLabels: {
			// 			    font: {
			// 			      size: 8
			// 			    }
			// 			},
               //          beginAtZero: false,
               //      },
               //      // suggestedMin: 0,
               //      // suggestedMax: 100
               //      // ticks: {
               //      //     max:100,
               //      //     min: 0,
               //      //     beginAtZero: true,
               //      // },
               //  },*/
	           //  legend: {
	           //      display: true,
	           //      position: 'left'
	           //  }
	        }
	    });
	<?php endif; ?>
	
	// System Controll
	<?php if(!empty($system_control_data)) : ?>
		var data_label = [];
		var data_product = [];
		<?php foreach ($system_control_data as $skey => $srow) : ?>
			data_label.push("<?=!empty($srow->global_tag_name) ? substr($srow->global_tag_name, 28) : '';?>");
			data_product.push(<?=$srow->Details != '' && $srow->Details != 'NA' && !empty($srow->score_percent) ? $srow->score_percent : 0;?>);
		<?php endforeach; ?>
		new Chart(document.getElementById("system_control"), {
	        type: 'radar',
	        data: {
	          labels: data_label,
	          datasets: [{
	            label: 'System Control',
	            data: data_product,
	            fill: true,
	            backgroundColor: 'rgba(60,186,159,0.2)',
	            borderColor: 'rgba(60,186,159,1)',
	            pointBackgroundColor: 'rgba(60,186,159,1)',
	            pointBorderColor: '#fff',
	            pointHoverBackgroundColor: '#fff',
	            pointHoverBorderColor: 'rgba(60,186,159)'
	          }]

	        },
	        options: {
                responsive: true,
                title: {
                    display: false,
                    text: 'System Control'
                },
                borderWidth: 6,
                scales: {
                    r: {
                    	grid: {
        					lineWidth: 4,
        					// color: '#575962'
      					},
                    	// angleLines: {
                    		// lineWidth: 6,
                    		// color: "lightgreen"
                			// display: false
            			// },
                        pointLabels: {
                            font: {
                              	size: 14,
                              	weight: 'bold'
                            }
                        },
                        min: 0,
                        max: 100,
                        stepSize: 20,
                    }
                },
	        	/*responsive: true,
            	maintainAspectRatio: false,
	        	plugins: {
			      	legend: {
			        	labels: {
			          		font: {
			            		size: 8
			          		},
			          		// color: 'red',
			        	}
			      	}
			    },
	            responsive: true,
	            scaleBeginAtZero: false,
	            title: {
	                display: true,
	                text: 'System Control'
	            },
                scale: {
                    ticks: {
                        beginAtZero: true,
                        stepSize: 10,
                        max: 100,
                        min:0,
                    }
                },
	            scales: {
                    r: {
                        pointLabels: {
						    font: {
						      size: 8
						    }
						},
                        beginAtZero: false,
                    },
                    // suggestedMin: 0,
                    // suggestedMax: 100
                    ticks: {
                        max:100,
                        min: 0,
                        beginAtZero: true,
                    },
                },
	            legend: {
	                display: true, 
	                position: 'left'
	            }*/
	        }
	    });
	<?php endif; ?>
	$("#downpdf").on("click", function(){
		window.print();
	});
</script>
</body>
</html>
<?php
/*
$html = ob_get_clean();
$dompdf->loadHtml($html);
$dompdf->set_option('isHtml5ParserEnabled', true);
$dompdf->setPaper('A4', 'portrait'); //landscape
$dompdf->render();
$pdf = $dompdf->output();
$dompdf->stream($main_audit->fvf_main_form_name.".pdf"); 
exit(0);
*/

?>