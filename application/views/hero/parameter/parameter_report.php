<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_screen = $this->input->get("is_screen");
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .AuditView{
        background: white;
        /*padding: 16px;*/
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
    .borderremove {
        border-left: 0 !important;
        border-right: 0  !important;
    }
    .questiontd{
/*        background: green;*/
        color: white;
    }
  
</style>
<div class="m-content" id="dvContainer">
    <!-- Product Control -->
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
                                Subjective Parameter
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
                                        <th class="questiontd">Parameter</th>
                                        <th class="questiontd">Class</th>
                                        <th class="questiontd">Product/Process Specification</th>
                                        <th class="questiontd">Inspection Method</th>
                                        <th class="questiontd">Frequency</th>
                                        <th class="questiontd">Observations</th>
                                        <th class="questiontd">Audit Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $k = 0;
                                        $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>explode(",",$section_data),"fvf_main_field_type"=>"Number"); //Scoring
                                        $questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswersNew($array_sect);
                                        foreach ($questions_answer as $keyQ => $value_q):
                                            if(is_numeric($value_q->answer)){
                                                $sum = round($sum + $value_q->answer);
                                                $total_number = $total_number + 1;
                                            }
                                            $main_question = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$value_q->fvf_main_field_id);
                                            $scoring_ans = $value_q->answer ?? 0;
                                            $scoring_min = $main_question->scoring_min_range ?? 0;
                                            $scoring_max = $main_question->scoring_max_range ?? 0;
                                            $remark = "";
                                            $bk_color = "";
                                            if($scoring_ans >= $scoring_min && $scoring_ans <= $scoring_max){
                                                $remark = "OK";
                                                $bk_color = "#008000";
                                            }else{
                                                $remark = "NOK";
                                                $bk_color = "#ff0000";
                                            }
                                            $k++;
                                        ?>
                                            <tr>
                                                <td><?=$k;?></td>
                                                <td><?=$value_q->fvf_main_field_name;?></td>
                                                <td><?=$value_q->fvf_section_name;?></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td align="center"><strong><span  style="color: <?=$bk_color;?>"><?=$value_q->answer;?></span></strong></td>
                                                <td style="color: #FFFFFF; background-color: <?=$bk_color;?>;"><strong><span><?=$remark;?></span></strong></td>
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
                                Objective Parameter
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
                                        <th class="questiontd">Parameter</th>
                                        <th class="questiontd">Class</th>
                                        <th class="questiontd">Product/Process Specification</th>
                                        <th class="questiontd">Inspection Method</th>
                                        <th class="questiontd">Frequency</th>
                                        <th class="questiontd">Observations</th>
                                        <th class="questiontd">Audit Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <?php
                                            $y = 0;
                                            $array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>explode(",",$section_data),"fvf_main_field_type"=>"Dropdown");//Radio
                                            $questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswersNew($array_sect);
                                            // echo $this->db->last_query();
                                            foreach ($questions_answer as $keyQ => $value_q):
                                                $main_question = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$value_q->fvf_main_field_id);
                                                $submission_ans = $value_q->answer ?? '';
                                                // $scoring_min = $main_question->scoring_min_range ?? 0;
                                                // $scoring_max = $main_question->scoring_max_range ?? 0;
                                                $remark = "";
                                                $bk_color = "";
                                                if($submission_ans ==  'ok' || $submission_ans ==  'OK' ){
                                                    $remark = "OK";
                                                    $bk_color = "#008000";
                                                }else{
                                                    $remark = "NOK";
                                                    $bk_color = "#ff0000";
                                                }
                                                $y++;
                                        ?>
                                            <tr>
                                                <td><?=$y;?></td>
                                                <td><?=$value_q->fvf_main_field_name;?></td>
                                                <td><?=$value_q->fvf_section_name;?></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td align="center"><strong><span  style="color: <?=$bk_color;?>"><?=strtoupper($submission_ans);?></span></strong></td>
                                                <td style="color: #FFFFFF; background-color: <?=$bk_color;?>;">
                                                    <strong>
                                                        <span><?=$remark;?></span>
                                                    </strong>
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
    <!-- End Process control -->
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/externaljscss/chart/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/puppeteer-jquery@0.3.4/lib/index.min.js"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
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
</script>