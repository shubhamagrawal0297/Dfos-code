<?php 
$this->load->view("layout/header");
$row_arr = array();
?>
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
                    <div class="m-portlet__head-caption mt-4 row" style="display:inline-flex;width: 100%;">
                        <div class="col-md-6">
                            <div class="m-portlet__head-title">
                                <span class="m-portlet__head-icon m--hide">
                                    <i class="la la-gear"></i>
                                </span>
                                <h3 class="m-portlet__head-text">
                                    NC-Summary Report
                                </h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <form method="get" action="<?=site_url('admin/hero/nc-summary/audit/report');?>">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                <div class="row">
                                    <div class="col-md-5">
                                        <select class="form-control m-input" id="fvf_main_form_id" name="fvf_main_form_id">
                                            <option value="">Select Checksheet</option>
                                            <?php if(!empty($form_list)) : ?>
                                                <?php foreach ($form_list as $fkey => $fvalue): ?>
                                                    <option value="<?=$fvalue->fvf_main_form_id;?>" <?=$fvf_main_form_id == $fvalue->fvf_main_form_id ? 'selected' : '';?> ><?=$fvalue->fvf_main_form_name;?></option>
                                                <?php endforeach ?>
                                            <?php endif;?>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <input class="form-control form-control-inline" value="<?=$fromdate;?>" type="text" id="datepicker_fromdate" name="fromdate" placeholder="From Date" />
                                       <!--  <select class="form-control m-input" id="month" name="month">
                                            <option value="">Select Month</option>
                                            <?php for ($mt=1; $mt <= 12 ; $mt++) { 
                                                $mt_date = date('F', mktime(0,0,0,$mt, 1, date('Y')));
                                                $mtN = date('m', mktime(0,0,0,$mt, 1, date('Y')));

                                            ?>
                                                <option value="<?=$mtN;?>" <?=$mtN == $current_month ? 'selected' : '';?> ><?=$mt_date;?></option>
                                            <?php } ?>
                                        </select> -->
                                    </div>
                                    <div class="col-md-2">
                                        <input type="submit" class="btn btn-primary" name="Apply" value="Apply">
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12 table-responsive" >
                            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th colspan="<?=$total_days + 1;?>" style="text-align: center;" align="center">NCs Summary</th>
                                    </tr>
                                    <tr>
                                        <th style="min-width:250px;">Parameter</th>
                                        <?php for( $i = $start_date; $i <= $end_date; $i = $i + 86400 ) {
                                            $dateh = date('d-m-Y', $i); ?>
                                            <th><?=$dateh;?></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($question_list)) : ?>
                                        <?php foreach ($question_list as $qkey => $qrow) : ?>
                                            <tr>
                                                <td style="min-width:250px;"><?=$qrow->fvf_main_field_id;?> - <?=$qrow->fvf_main_field_name ?? '';?></td>
                                                <?php 
                                                $fvf_main_field_id = $qrow->fvf_main_field_id ?? 0;

                                                for( $i = $start_date; $i <= $end_date; $i = $i + 86400 ) 
                                                {
                                                    $fdate = date('Y-m-d', $i);
                                                    $nc_count = 0;
                                                    if(strtotime($fdate) <= strtotime(date('Y-m-d'))){
                                                        $arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_field_id"=>$fvf_main_field_id,"filter_date"=>$fdate);
                                                        $search_key = strtotime($fdate)."_".$fvf_main_field_id;
                                                        if(isset($result[$search_key])){
                                                            $nc_count = $result[$search_key]->nc_count;
                                                            $row_arr[$fdate] = isset($row_arr[$fdate]) ? $row_arr[$fdate] + 1 : 1;
                                                        }else{
                                                            $nc_count = 0;
                                                        }
                                                        // $nc_count = $this->FormViaFormReportModel->get_nc_count($arg);
                                                    } 
                                                ?>
                                                    <th><?=$nc_count;?></th>
                                                <?php } ?>
                                            </tr>
                                        <?php endforeach; ?>
                                        <tr>
                                            <td><strong>Total </strong></td>
                                            <?php for( $i = $start_date; $i <= $end_date; $i = $i + 86400 ) 
                                                {
                                                    $fdate = date('Y-m-d', $i);
                                                ?>
                                                <td>
                                                    <strong><?=isset($row_arr[$fdate]) ? $row_arr[$fdate] : 0;?></strong>
                                                </td>
                                            <?php } ?>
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
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<!-- <script src="<?=site_url();?>assets/externaljscss/chart/chart.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/puppeteer-jquery@0.3.4/lib/index.min.js"></script> -->
<script type="text/javascript">
    var d = new Date();
    $('#datepicker_fromdate').datepicker({
        format: 'mm-yyyy',
        viewMode: "months", 
        minViewMode: "months",
        endDate: "0m",
        defaultDate: new Date(d.getYear(),d.getMonth()),
    });
    $('#sample_1').dataTable({
        order: [],
        "paging": false,
        "ordering":false,
        searching: false, 
        info: false
    });
</script>