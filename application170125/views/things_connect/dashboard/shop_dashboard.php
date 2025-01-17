<?php 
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
   /* .not_running.big{
        font-size: 240px;
    }*/
</style>
<div class="row">
    <div class="row col-md-12 m-section__content mt-4 pl-4 ml-4">
        <div class="col-md-10">
            <!-- admin/dashboard/iot?resource_id=2090&view_type=dashboard -->
        <?php if(!empty($dashboard_list)) : ?>
        <?php foreach ($dashboard_list as $key => $row) { ?>
            <button type="button" rel="<?=$row->id;?>" style="border-color: <?=$row->dashboard_color;?>; background-color:<?=$row->dashboard_color;?>;" data-id="<?=$row->dashboard_id;?>" class="btn btn-success block_button" id="m_blockui_1_1"><?=$row->dashboard_disp_name;?></button>
        <?php } ?>
        <?php endif; ?>
        </div>
        <div class="col-md-2">
            <div class="form-group pr-4 mr-4" >
                <select class="form-control m-input" id="resource_id" >
                    <option value="">Select Resource</option>
                <?php if(!empty($machine_list)) : ?>
                    <?php foreach ($machine_list as $key => $value) : ?>
                        <option value="<?=$value->location_id;?>" <?=$resource_id == $value->location_id ? 'selected' : '';?> ><?=$value->location_name;?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
                </select>
            </div>
        </div>
    </div>
</div>
<div class="m-content" style="display: <?=!empty($dashboard_list) ? 'block;' : 'none;';?>" >
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head pr-0 row " style="display:inline-flex;" >
                    <div class="col-md-6">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title mt-4" style="width:100%;">
                                <span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span>
                                <h3 class="m-portlet__head-text">SHOP LEVEL DASHBOARD</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-right pt-4">
                        <span id="datetimeView" class="mt-4" style="background-color:#04d77f; border: 1px solid #04d77f;"><i class="fa fa-calendar" aria-hidden="true"></i> <?=CURRENT_DATETIME;?></span>
                        &nbsp;
                        <label>Auto Refresh</label>
                        <span class="m-switch m-switch--outline m-switch--success">
                            <label style="margin-bottom: -13px;">
                                  <!-- checked="checked" -->
                                <input type="checkbox" id="autoRefresh"  name="" <?=(!empty($auto_mode) && $auto_mode == 'refresh' ? 'checked' : '');?> >
                                <span></span>
                            </label>
                        </span>
                    </div>
                </div>
                <div class="m-portlet__body  m-portlet__body--no-padding">
                    <div class="row m-row--no-padding m-row--col-separator-xl">
                        <div class="col-md-12 col-lg-6 col-xl-3">
                            <div class="widget_box text-center" style="background-color:#101D30;border-color: #101D30;" >
                                <h2 class="m-widget24__title"><?=!empty($machine_list) ? count($machine_list) : 0;?></h2>
                                <h2 class="m-widget24__title">Connected</h2>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-6 col-xl-3">
                            <div class="widget_box text-center" style="background-color:#385723;border-color: #385723;" >
                                <h2 class="m-widget24__title"><?=$machine_running;?></h2>
                                <h2 class="m-widget24__title">Running</h2>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-6 col-xl-3">
                            <div class="widget_box text-center" style="background-color:#C00000;border-color: #C00000;" >
                                <h2 class="m-widget24__title"><?=$machine_not_running;?></h2>
                                <h2 class="m-widget24__title">Not Running</h2>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-6 col-xl-3">
                            <div class="widget_box text-center" style="background-color:#333F50;border-color: #333F50;" >
                                <h2 class="m-widget24__title"><?=$machine_not_planned;?></h2>
                                <h2 class="m-widget24__title">With No Plan</h2>
                            </div>
                        </div>

                    </div>
                    <div class="row m-row--no-padding m-row--col-separator-xl">
                        <?php if(!empty($machine_list) && $machine_list != false) : ?>
                            <?php foreach ($machine_list as $key => $row) : ?>
                            <?php 
                                $background = ($row->planned_status == 'inactive' ? '#333F50' : ($row->running_status == 'active' ? '#385723' : '#C00000'));
                                // if($row->running_status == 'active'){
                                //     $active_classes = "active_class";
                                // }else{
                                //     $active_classes = "nonactive_class";
                                // }
                                $active_classes = ($row->running_status == 'inactive' ? 'nonactive_class' : ($row->running_status == 'active' ? 'active_class' : 'nonactive_class'));
                                $machine_status = ($row->planned_status == 'inactive' ? 'plan_inactive' : ($row->running_status == 'active' ? 'active' : 'not_running'));
                                 ?>
                                <div class="col-md-12 col-lg-6 col-xl-4" id="popupmodel_<?=$row->location_id;?>" >
                                    <div class="row widget_box" style="background-color:  <?=$background;?>;border-color: <?=$background;?>;" >
                                        <div class="col-md-12 col-lg-12">
                                            <h4 class="m-widget24__title"><?=(!empty($row->location_name) ? $row->location_name : '');?> 
                                               <div class="m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-left m-dropdown--align-push" data-dropdown-toggle="hover" aria-expanded="true" style="float:right;top: -4px;" >
                                                    <a href="javascript:void(0)" class="m-portlet__nav-link m-dropdown__toggle btn m-btn m-btn--link pr-0 pt-0">
                                                        <i class="la la-ellipsis-v" style="color:#FFF;font-size: 30px;"></i>
                                                    </a>
                                                    <div class="m-dropdown__wrapper">
                                                        <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
                                                        <div class="m-dropdown__inner">
                                                            <div class="m-dropdown__body">
                                                                <div class="m-dropdown__content">
                                                                    <ul class="m-nav">
                                                                      <!--   <li class="m-nav__section m-nav__section--first">
                                                                            <span class="m-nav__section-text">
                                                                                Quick Actions
                                                                            </span>
                                                                        </li> -->
                                                                        <?php //if(!in_array($user_role, array(2))):?>
                                                                        <li class="m-nav__item">
                                                                            <a href="<?=site_url('admin/mould/add/')?><?=$row->location_id;?>" target="_blank" class="m-nav__link"><i class="m-nav__link-icon fa fa-folder-open-o"></i><span class="m-nav__link-text">Matrix</span></a>
                                                                        </li>
                                                                        <?php //endif; ?>
                                                                        <li class="m-nav__item">
                                                                            <a href="<?=site_url('admin/iot/hourly/production/report')?>?resource_id=<?=$row->location_id;?>" target="_blank" class="m-nav__link"><i class="m-nav__link-icon fa fa-folder-open-o"></i><span class="m-nav__link-text">Rejection</span></a>
                                                                        </li>
                                                                        <li class="m-nav__item">
                                                                            <a href="<?=site_url('admin/iot/hourly/downtime/report');?>?resource_id=<?=$row->location_id;?>" target="_blank" class="m-nav__link"><i class="m-nav__link-icon fa fa-folder-open-o"></i><span class="m-nav__link-text">Downtime</span>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <a href="<?=site_url('admin/things_connect/shop/dashboard/view/new/')?><?=$row->location_id;?>" target="_blank" class="zoom_btn"  style="float: right;color:#FFFFFF;" title="Zoom"><i class="fa fa-expand"></i></a>
                                                <!-- rel="<?=$row->location_id;?>"  href="javascript:void(0)" -->

                                            </h4>
                                            <h4 class="m-widget24__title">Plan SKU: <?=(!empty($row->active_model) ? $row->active_model->mould_name : '');?></h4>
                                            <hr style="background-color: #fff;">
                                        </div>

                                        <input type="hidden" name="machine_status_<?=$row->location_id;?>" id="machine_status_<?=$row->location_id;?>" value="<?=$machine_status;?>">
                                        <input type="hidden" name="plnned_production_<?=$row->location_id;?>" id="plnned_production_<?=$row->location_id;?>" value="<?=(!empty($row->active_production) ? $row->active_production['plnned_production_count'] : 0);?>">
                                        <input type="hidden" name="actual_production_<?=$row->location_id;?>" id="actual_production_<?=$row->location_id;?>" value="<?=(!empty($row->active_production) ? $row->active_production['actual_production_count'] : 0);?>">
                                        <input type="hidden" name="difference_production_<?=$row->location_id;?>" id="difference_production_<?=$row->location_id;?>" value="<?=(!empty($row->active_production) ? $row->active_production['difference_production_count'] : 0);?>">
                                        <input type="hidden" name="plnned_rejected_<?=$row->location_id;?>" id="plnned_rejected_<?=$row->location_id;?>" value="<?=(!empty($row->active_production) ? $row->active_production['plnned_rejected_qty'] : 0);?>">
                                        <input type="hidden" name="net_production_<?=$row->location_id;?>" id="net_production_<?=$row->location_id;?>" value="<?=(!empty($row->active_production) ? $row->active_production['net_production_count'] : 0);?>">
                                        <input type="hidden" name="downtime_<?=$row->location_id;?>" id="downtime_<?=$row->location_id;?>" value="<?=(!empty($row->downtime) ? $row->downtime : 0);?>">
                                        <input type="hidden" name="plan_sku_<?=$row->location_id;?>" id="plan_sku_<?=$row->location_id;?>" value="<?=(!empty($row->active_model) ? $row->active_model->mould_name : '');?>">
                                        <input type="hidden" name="oee_total_<?=$row->location_id;?>" id="oee_total_<?=$row->location_id;?>" value="<?=(!empty($row->active_production) ? $row->active_production['oee_total'] : 0);?>">
                                        <input type="hidden" name="last_active_<?=$row->location_id;?>" id="last_active_<?=$row->location_id;?>" value="<?=(!empty($row->last_active_status) ? $row->last_active_status->created_at : '');?>">

                                        <div class="col-md-8 col-lg-8">
                                            <?php if($machine_status == 'active') : ?>
                                                <p class="text_deta">Planned Production (Nos): <?=(!empty($row->active_production) ? round($row->active_production['plnned_production_count']) : 0);?></p>
                                                <p class="text_deta">Actual Production (Nos): <?=(!empty($row->active_production) ? $row->active_production['actual_production_count'] : 0);?></p>
                                                <p class="text_deta">Difference: <?=(isset($row->active_production['plnned_production_count']) && isset($row->active_production['actual_production_count']) ? $row->active_production['plnned_production_count'] - $row->active_production['actual_production_count'] : 0 ); ?></p>
                                                <!-- <?=(!empty($row->active_production) ? $row->active_production['difference_production_count'] : 0);?> -->
                                                <p class="text_deta">Rejection (Nos): <?=(!empty($row->active_production) ? $row->active_production['plnned_rejected_qty'] : 0);?></p>
                                                <p class="text_deta">Net Production (Nos): <?=(!empty($row->active_production) ? $row->active_production['net_production_count'] : 0);?></p>
                                                <!-- <p class="text_deta">A:<?=$row->active_production['availability_total'];?>, P:<?=$row->active_production['parformance_today'];?>, Q:<?=$row->active_production['total_quality'];?></p>
                                                <p class="text_deta">uptime:<?=$row->active_production['total_today_uptime'];?>, plan production time:<?=$row->active_production['total_running_time'];?></p> -->
                                            <?php endif; ?>
                                            <?php if($machine_status == 'not_running') : ?>
                                                <p class="text_deta">Today's Downtime : <?=(!empty($row->downtime) ? $row->downtime : 0);?> Min</p>
                                                <p class="text_deta">Current Downtime : <?=(!empty($row->current_downtime) ? $row->current_downtime : 0);?> Min</p>
                                                <p class="text_deta">Planned Production (Nos): <?=(!empty($row->active_production) ? round($row->active_production['plnned_production_count']) : 0);?></p>
                                                <p class="text_deta">Actual Production (Nos): <?=(!empty($row->active_production) ? $row->active_production['actual_production_count'] : 0);?></p>
                                                <p class="text_deta">Difference: <?=(isset($row->active_production['plnned_production_count']) && isset($row->active_production['actual_production_count']) ? $row->active_production['plnned_production_count'] - $row->active_production['actual_production_count'] : 0 ); ?></p>
                                                <!-- <?=(!empty($row->active_production) ? $row->active_production['difference_production_count'] : 0);?> -->
                                                <p class="text_deta">Rejection (Nos): <?=(!empty($row->active_production) ? $row->active_production['plnned_rejected_qty'] : 0);?></p>
                                                <p class="text_deta">Net Production (Nos): <?=(!empty($row->active_production) ? $row->active_production['net_production_count'] : 0);?></p>

                                                <!-- <p class="text_deta">A:<?=$row->active_production['availability_total'];?>, P:<?=$row->active_production['parformance_today'];?>, Q:<?=$row->active_production['total_quality'];?></p>
                                                <p class="text_deta">uptime:<?=$row->active_production['total_today_uptime'];?>, plan production time:<?=$row->active_production['total_running_time'];?></p> -->
                                                <!-- <h4 class="m-widget24__title"><?=(!empty($row->downtime) ? $row->downtime : 0);?> Min</h4> -->
                                                <!-- <p class="text_deta">Downtime Reason</p> -->
                                                <!-- <h4 class="m-widget24__title">Breakdown</h4> -->
                                            <?php endif; ?>
                                            <?php if($machine_status == 'plan_inactive') : ?>
                                                <h4 class="m-widget24__title">No Plan Available</h4>
                                                <h4 class="m-widget24__title">Actual Shot : <?=(!empty($row->actual_shot) ? $row->actual_shot : 0);?></h4>
                                                <p class="text_deta">&nbsp;</p>
                                                <p class="text_deta">&nbsp;</p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-4 col-lg-4 text-center pl-0 pr-0">
                                            <?php if($machine_status == 'active') : ?>
                                                <div id="bluecircle" data-percent="<?=(!empty($row->active_production) && !is_nan($row->active_production['oee_total']) ? $row->active_production['oee_total'] : 0);?>" class="big active_plan"></div>
                                            <?php endif; ?>
                                            <?php if($machine_status == 'plan_inactive') : ?>
                                                <div id="no_plan" data-percent="<?=(!empty($row->active_production) && !is_nan($row->active_production['oee_total']) ? $row->active_production['oee_total'] : 0);?>" class="big no_plan"></div>
                                            <?php endif; ?>
                                            <?php if($machine_status == 'not_running') : ?>
                                                <div id="not_running" data-percent="<?=(!empty($row->active_production) && !is_nan($row->active_production['oee_total']) ? $row->active_production['oee_total'] : 0);?>" class="big not_running"></div>
                                            <?php endif; ?>
                                            <p class="text_deta">OEE%</p>
                                        </div>
                                        <div class="col-md-10 col-lg-10">
                                            <p class="text_deta">Data Last Updated at: <?=(!empty($row->last_active_status) ? $row->last_active_status->created_at : '');?></p>
                                        </div>
                                        <div class="col-md-1 col-lg-1"></div>
                                        <div class="col-md-1 col-lg-1">
                                            <span class="m-badge m-badge--success <?=$active_classes;?>"></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editModalData" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
           <!--  <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Hourly Uptime Reason
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="rejection_div">
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div> -->
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<!-- <script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script> -->
<script src="<?=site_url()?>assets/externaljscss/percircle/percircle.js"></script>
<script src="<?=site_url()?>assets/demo/default/custom/components/base/dropdown.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    var interval = null;
    $('#autoRefresh').change(function(e) {
        e.preventDefault();
        var module_id = "<?=$module_id;?>";
        if(this.checked) {
            interval = setInterval(function() {
                var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+module_id+"&auto_mode=refresh";
                window.open(url,"_self");
            },60000);
        }else{
            clearInterval(interval);
        }
    });
    <?php if(!empty($auto_mode) && $auto_mode == 'refresh') : ?>
        interval = setInterval(function() {
            var module_id = "<?=$module_id;?>";
            var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+module_id+"&auto_mode=refresh";
            window.open(url,"_self");
        },60000);
    <?php endif; ?>
});
</script>
<script type="text/javascript">
    $("#resource_id").on("change", function(){
        var resource_id = $(this).val();
        if(resource_id){
            var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+"<?=$module_id;?>"+"&resource_id="+resource_id;
            window.location.replace(url);
        }
    });
    $(document).ready(function(){
        $("[id$='bluecircle']").percircle({progressBarColor: "#FFFFFF"});
        $("[id$='no_plan']").percircle({progressBarColor: "#FFFFFF"});
        $("[id$='not_running']").percircle({progressBarColor: "#FFFFFF"});
        $(".block_button").on("click", function (){
            var id = $(this).attr('rel');
            var dashboard_id = $(this).data('id');
            var audit_module_id = "<?=$audit_module_id;?>";
            var module_id = "<?=$module_id;?>";
            var resource_id = $("#resource_id").find("option:selected").val();
            if(dashboard_id == 5){
                var url = site_url+"admin/dashboard/iot?resource_id="+resource_id+"&view_type=dashboard&module_id="+audit_module_id;
                window.open(url, '_blank');
            }
            if(dashboard_id == 4){
                var url = site_url+"admin/dashboard/things_connect?module_id="+module_id+"&dashboard=performance";
                window.open(url,'_self');
            }
            if(dashboard_id == 1){
                var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+module_id;
                window.open(url,'_self');
            }
        });/*
        $(".zoom_btn").on("click", function(){
            var resource_id = $(this).attr('rel');

            var machine_status =  $("#machine_status_"+resource_id).val();
            var plnned_production =  $("#plnned_production_"+resource_id).val();
            var actual_production =  $("#actual_production_"+resource_id).val();
            var difference_production =  $("#difference_production_"+resource_id).val();
            var plnned_rejected =  $("#plnned_rejected_"+resource_id).val();
            var net_production =  $("#net_production_"+resource_id).val();
            var downtime =  $("#downtime_"+resource_id).val();
            var plan_sku =  $("#plan_sku_"+resource_id).val();
            var oee_total =  $("#oee_total_"+resource_id).val();
            var last_active =  $("#last_active_"+resource_id).val();

            $.ajax({
                type: 'get',
                url: site_url+'admin/computervision/ThingsConnectController/getModelData',
                data:{resource_id:resource_id,machine_status:machine_status,plnned_production:plnned_production,actual_production:actual_production,difference_production:difference_production,plnned_rejected:plnned_rejected,net_production:net_production,downtime:downtime,plan_sku:plan_sku,oee_total:oee_total,last_active:last_active},   
                success:function(data){
                    $(".modal-content").html(data);
                    $('#editModalData').modal('toggle');
                }
            });

        });*/
    });
</script>