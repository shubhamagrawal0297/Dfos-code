<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$report_url = $report_data->report_url ?? '';
if($report_data->module_id !=0){
    $actual_report_url = $report_url.'?module_id='.$report_data->module_id;
}else{
    $actual_report_url = $report_url;
} 
?>
<?php $this->load->view("layout/header");?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab" style="height:750px;">
                <!-- <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                <?=$report_data->report_title ?? '';?>
                            </h3>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="m-portlet__body" style="height:500px;" > -->
                    <iframe src="<?=$actual_report_url;?>" style="height:100%;width:100%;border:none;"  title="<?=$report_data->report_title ?? '';?>"></iframe>
                <!-- </div> -->
            </div>
        </div>
    </div>
</div> 
<?php $this->load->view("layout/footer");?>
