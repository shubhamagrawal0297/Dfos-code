<?php 

    $machine_running=0;$machine_not_running=0;$machine_not_planned=0;
    $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    $this->load->view("layout/header");
?>
<link rel="stylesheet" href="<?=site_url()?>assets/externaljscss/percircle/percircle.css">
<style type="text/css">
    div.m-content{
        padding-left: 24px !important;
        padding-top: 12px !important;
    }
    div.graph_box{
        border: 1px solid #e4e4e4;
        border-radius: 10px;
        height: 100%;
    }
    div.box_element{
        width:90% !important;
        margin-left: auto;
        margin-right: auto;
        margin-top: 10px;
    }
    label.tital-label{
        color: #6a6666;
        margin-bottom: 0;
    }
    label.high-text{
        color: #FFFFFF;
        padding: 4px 14px;
        margin-bottom: 0;
    }
    #resource_id{
        /*width: 80%;*/
        display: none;
    }
    #gauge{
        /*width: 300px;*/
        text-align: center;
    }
    #gauge-text{
        top: -50px;
        position: relative;
        font-size: 20px;
        font-weight: bold;
    }
    span#datetimeView {
        border: 1px solid #00a963;
        padding: 7px 8px;
        background-color: #00a963;
        color: #fff;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #b8b8b8;
    }
    h2.m-widget24__title{
        color: #FFFFFF;
    }
    h4.m-widget24__title{
        color: #FFFFFF;
    }
    div.widget_box{
        background-color: #101D30;
        border-color: #101D30;
        padding: 12px;
        border-radius: 20px;
        margin: 8px;
    }
    p.text_deta{
        color: #FFFFFF;
    }
    .percircle.big {
        font-size: 120px;
    }
    .percircle{
        background-color: #494f56;
    }
    
    .percircle>span{
        color: #FFFFFF;
    }
    .active_plan:after{
        background-color: #385723;
    }
    .no_plan:after{
        background-color: #333F50;   
    }
    .not_running:after{
        background-color: #C00000;   
    }
    .active_class {
        background-color: #1d9910 !important;
    }
    .nonactive_class{
        background-color: #ff0000 !important;
    }
</style>
<div class="m-content" style="display: <?=!empty($module_url) ? 'block;' : 'none;';?>" >
    <?php $this->load->view('layout/audit_header',array("dashboard_list"=>$dashboard_list,"module_url"=>$module_url,"module_id"=>$module_id,"active_dashboard_id"=>$active_url_id ?? 0)); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head pr-0 row " style="display:inline-flex;" >
                    <div class="col-md-6">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title mt-4" style="width:100%;">
                                <span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span>
                                <h3 class="m-portlet__head-text"><?=$active_dashboard->title ?? '';?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-right pt-4">
                        <span id="datetimeView" class="mt-4" style="background-color:#04d77f; border: 1px solid #04d77f;"><i class="fa fa-calendar" aria-hidden="true"></i> <?=date('d-m-Y H:i:s',strtotime(CURRENT_DATETIME));?></span>
                    </div>
                </div>
                <div class="m-portlet__body  m-portlet__body--no-padding" style="margin:0;overflow: hidden;">
                    <iframe id="iframe" src="<?=$active_dashboard->url ?? '';?>" style="    margin: -2px; width: 100%;" width="100%" height="<?=$active_dashboard->height ?? '100%';?>" ></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<script type="text/javascript">
    $(document).ready(function(){
        $(".block_button").on("click", function (){
            // return false;
            var id = $(this).attr('rel');
            var dashboard_id = $(this).data('id');
            var audit_module_id = "<?=$audit_module_id;?>";
            var module_id = "<?=$module_id;?>";
            var resource_id = $("#resource_id").find("option:selected").val();
            if(dashboard_id == 5){
                var url = site_url+"admin/dashboard/iot?resource_id="+resource_id+"&view_type=dashboard&module_id="+audit_module_id;
                // window.open(url, '_blank');
            }
            if(dashboard_id == 4){
                var url = site_url+"admin/dashboard/things_connect?module_id="+module_id+"&dashboard=performance";
                // window.open(url,'_self');
            }
            if(dashboard_id == 1){
                var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+module_id;
                // window.open(url,'_self');
            }
            if(dashboard_id == 6){
                var url = site_url+"admin/things_connect/textile/dashboard?module_id="+module_id;
                // window.open(url,'_self');
            }
            if(dashboard_id == 7){
                var url = site_url+"admin/things_connect/tax/performance/dashboard?module_id="+module_id;
                // window.open(url,'_self');
            }
        });
    });
</script>