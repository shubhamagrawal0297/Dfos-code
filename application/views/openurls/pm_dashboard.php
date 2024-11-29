<?php

$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];
$company_name = $this->session->userdata("company_data")['company_name'];
$module_name = $this->session->userdata("is_user_logged_in")['module_name'];
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : ''; 
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$module_type = isset($this->session->userdata("is_user_logged_in")['module_type']) ? $this->session->userdata("is_user_logged_in")['module_type'] : "audit";
$selected_module = isset($this->session->userdata("is_user_logged_in")['selected_module']) ? $this->session->userdata("is_user_logged_in")['selected_module'] : "";

$array_logo = array("name_logo"=>"yes","login_logo"=>"yes");
$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
$name_logo = $logo_data['name_logo'];
$login_logo = $logo_data['login_logo'];
 ?>
 <!DOCTYPE html>
<html lang="en" >
    <head>
        <meta charset="utf-8" />
        <title>
            <?=APP_TITLE;?> | Dashboard
        </title>
        <meta name="description" content="Latest updates and statistic charts">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta http-equiv="Cache-Control" content="no-cache" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!--begin::Web font -->
        <script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
        <script>
          WebFont.load({
            google: {"families":["Montserrat:300,400,500,600,700","Roboto:300,400,500,600,700"]},
            active: function() {
                sessionStorage.fonts = true;
            }
          });
        </script>
        <link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
        <link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
        <link rel="shortcut icon" href="<?=$login_logo;?>" />
        <link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
    </head>
    <!-- end::Head -->
    <!-- end::Body -->
    <body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
    <div id="loading_ajax"></div>
        <div class="m-grid m-grid--hor m-grid--root m-page"> 
        <!-- begin::Body -->
            <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body" style="padding-left: 0px;padding-top: 0px !important;" >
<style type="text/css">
    a.icon{
        margin: 0 2px;
        padding-left: 10px;
        padding-right: 10px;
        padding-top: 6px;
        padding-bottom: 6px;
        line-height: 30px;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #ccc;
        background-color: #f7f7f7;
        color: #74777b;
        transition: background-color 0.2s, color 0.2s;
        text-decoration: none;
    }
    .wrapper {
        /*width: 250px;*/
        /*height: 250px;*/
    }

</style>
<div class="m-content pt-3 " style="padding: 10px 10px !important;" >
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-6 pl-0">
                <?php if(!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                    <!-- <a href="javascript:void(0);" class="icon" onclick="location.href='<?=site_url('admin/dashboard/form_via_form')?>';" ><i class="icon icon-box"></i><span><?=(!empty($selectedModule->dashboard_name) ? $selectedModule->dashboard_name : 'DFOS Dashboard');?></span></a> -->
                <?php endif; ?>
                <?php if(!empty($selectedModule) && $selectedModule->pm_dashboard_status == '1') : ?>
                    <!-- <a href="javascript:void(0);" class="icon" style="background-color:#00a963;color: #fff;" ><i class="icon icon-box"></i><span>PM Dashboard</span></a> -->
                <?php endif; ?>
            </div>
            <div class="col-md-6 mt-3"></div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row " style="display:inline-flex;" >
                    <div class="col-md-2">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title mt-4" style="width:100%;">
                                <span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span>
                                <h3 class="m-portlet__head-text">PM Dashboard</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-10 text-right pt-4" style="display:inline-flex;" >
                        <select class="form-control m-input ml-2" id="site_id" name="site_id" style="width:18%;" >
                            <option value="">Select Site</option>
                            <?php if(!empty($site_list) && $site_list != false) : ?>
                                <?php foreach ($site_list as $sk => $sv) : ?>
                                    <option value="<?=$sv->site_id;?>" <?=$site_list[0]->site_id == $sv->site_id ? 'selected' : '';?> ><?=$sv->site_name;?></option>
                                    
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <select class="form-control m-input ml-2" id="plant_id" name="plant_id" style="width:18%;" >
                            <option value="">Select Plant</option>
                            <?php if(!empty($plant_list) && $plant_list != false) : ?>
                                <?php foreach ($plant_list as $pk => $pv) : ?>
                                    <option value="<?=$pv->plant_id;?>" <?=$plant_list[0]->plant_id == $pv->plant_id ? 'selected' : '';?> ><?=$pv->plant_name;?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <select class="form-control m-input ml-2" id="area_id" name="area_id" style="width:18%;">
                            <option value="">Select Area</option>
                            <?php if(!empty($area_list) && $area_list != false) : ?>
                                <?php foreach ($area_list as $dk => $dv) : ?>
                                    <option value="<?=$dv->department_id;?>" <?=$area_list[0]->department_id == $dv->department_id ? 'selected' : '';?> ><?=$dv->department_name;?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <select class="form-control m-input ml-2" id="resource_id" name="resource_id" style="width:18%;">
                            <option value="">Select Resource</option>
                            <?php if(!empty($resource_list) && $resource_list != false) : ?>
                                <?php foreach ($resource_list as $rk => $rv) : ?>
                                    <option value="<?=$rv->location_id;?>" <?=$resource_list[0]->location_id == $rv->location_id ? 'selected' : '';?> ><?=$rv->location_name;?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <select class="form-control m-input ml-2" id="sub_resource_id" name="sub_resource_id" style="width:18%;">
                            <option value="">Select Sub-Resource</option>
                        </select>
                        <input type="month" class="form-control m-input ml-2" id="fromdate" value="<?=date('Y-m');?>" name="fromdate" style="width:18%;margin-bottom: 16px;padding-top: 5px;" >
                        <span class="mt-2 ml-2"><strong>To</strong></span>
                        <input type="month" class="form-control m-input ml-2" id="todate" value="<?=date('Y-m');?>" name="todate" style="width:18%;margin-bottom: 16px;padding-top: 5px;" >
                        <!-- <select class="form-control m-input ml-2" id="month_id" name="month_id" style="width:18%;"> -->
                            <!-- <option value="">Select Month</option> -->
                           <?php //for ($m=1; $m<=12; $m++) {
                                // $month = date('F', mclass="form-control m-input ml-2" id="month_id" name="month_id" style="width:18%;"ktime(0,0,0,$m, 1, date('Y')));
                                // $monthid = date('m', mktime(0,0,0,$m, 1, date('Y')));
                                // $current_month = date('m');
                                // if($current_month >= $monthid ){
                                ?>
                                <!-- <option value="<?=$monthid;?>" <?=$monthid == $current_month ? 'selected' : '';?> ><?=$month;?></option> -->
                            <?php  //} }  ?>

                        <!-- </select> -->
                        <div>                        
                            <button class="btn btn-secondary m-btn ml-2" id="action_btn" >Apply</button>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body  m-portlet__body--no-padding">
                    <div class="row m-row--no-padding m-row--col-separator-xl">
                        <div class="col-md-3 p-4 text-center">
                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                Overall PM Compliance
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body">
                                    <div class="wrapper">
                                        <canvas id="overall_pm" width="300" height="300"></canvas>
                                    </div>
                                </div>
                            </div>
                           <!--  <h4>Overall PM Compliance</h4>
                            <div class="wrapper">
                                <canvas id="overall_pm" width="300" height="300"></canvas>
                            </div> -->
                        </div>
                        <div class="col-md-9 p-4 text-center">
                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                <!-- User Wise PM Planned Vs Actual -->
                                                User Wise PM Planned Vs Actual
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body">
                                    <div id="resource_box"></div>
                                </div>
                            </div>
                            <!-- <h4>User Wise PM Planned Vs Actual</h4>
                            <div id="resource_box"></div> -->
                        </div>
                    </div>
                    <div class="row m-row--no-padding m-row--col-separator-xl">
                        <div class="col-md-6 text-center">
                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                Section Wise PM Planned Vs Actual
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body">
                                    <div id="section_box">
                                        <canvas id="section_plan_vs_actual" width="600px" height="200px"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="m-portlet graph_box" style="margin-top: 5px;">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                Month Wise PM Planned Vs Actual
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body">
                                    <div id="month_box">
                                        <canvas id="month_plan_vs_actual" width="600px" height="200px"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/externaljscss/chart/chart.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>
<script type="text/javascript">
    $(document).on('change', '#site_id', function() {
        var site_id = $(this).val();
        if(site_id) {
            $('#plant_id').empty();
            $('#area_id').empty();
            $('#resource_id').empty();
            $('#sub_resource_id').empty();
            $('#plant_id').append("<option value='' >Select Plant</option>");
            $('#area_id').append("<option value='' >Select Area</option>");
            $('#resource_id').append("<option value='' >Select Resource</option>");
            $('#sub_resource_id').append("<option value='' >Select Sub Resource</option>");
            $.ajax({
                type: 'GET',
                url: site_url+"admin/OpenUrlController/getPlantList",
                data : {site_id:site_id},
                success: function (data){
                    $.each(JSON.parse(data), function(key, value) {
                        $('#plant_id').append("<option value="+ value.plant_id + ">" + value.plant_name+ "</option>");
                    });
                }
            });
        }
    });
    $(document).on('change', '#plant_id', function() {
        var plant_id = $(this).val();
        if(plant_id) {
            $('#area_id').empty();
            $('#resource_id').empty();
            $('#sub_resource_id').empty();
            $('#area_id').append("<option value='' >Select Area</option>");
            $('#resource_id').append("<option value='' >Select Resource</option>");
            $('#sub_resource_id').append("<option value='' >Select Sub Resource</option>");
            $.ajax({
                type: 'GET',
                url: site_url+"admin/OpenUrlController/getAreaList",
                data : {plant_id:plant_id},
                success: function (data){
                    $.each(JSON.parse(data), function(key, value) {
                        $('#area_id').append("<option value="+ value.department_id + " >" + value.department_name+ "</option>");
                    });
                }
            });
        }
    });
    $(document).on('change', '#area_id', function() {
        var area_id = $(this).val();
        if(area_id) {
            $('#resource_id').empty();
            $('#sub_resource_id').empty();
            $('#resource_id').append("<option value='' >Select Resource</option>");
            $('#sub_resource_id').append("<option value='' >Select Sub Resource</option>");
            $.ajax({
                type: 'GET',
                url: site_url+"admin/OpenUrlController/getResourceList",
                data : {area_id:area_id},
                success: function (data){
                    $.each(JSON.parse(data), function(key, value) {
                        $('#resource_id').append("<option value="+ value.location_id + " >" + value.location_name+ "</option>");
                    });
                }
            });
        }
    });
    $(document).on('change', '#resource_id', function() {
        var resource_id = $(this).val();
        if(area_id) {
            $('#sub_resource_id').empty();
            $('#sub_resource_id').append("<option value='' >Select Sub Resource</option>");
            $.ajax({
                type: 'GET',
                url: site_url+"admin/OpenUrlController/getSubResourceList",
                data : {resource_id:resource_id},
                success: function (data){
                    $.each(JSON.parse(data), function(key, value) {
                        $('#sub_resource_id').append("<option value="+ value.subresource_id + " >" + value.subresource_name+ "</option>");
                    });
                }
            });
        }
    });
</script>
<script type="text/javascript">
    $("#action_btn").on("click", function(){
        PlannedVsAcual();
    });
    $(document).ready(function(){
        PlannedVsAcual();
    });
    function PlannedVsAcual(){
        $("canvas#resourcewiseplannedVsactual").remove();
        $("canvas#overall_pm").remove();
        $("canvas#section_plan_vs_actual").remove();
        // $("canvas#month_plan_vs_actual").remove();
        var site_id = $("#site_id").find("option:selected").val();
        var plant_id = $("#plant_id").find("option:selected").val();
        var area_id = $("#area_id").find("option:selected").val();
        var resource_id = $("#resource_id").find("option:selected").val();
        var sub_resource_id = $("#sub_resource_id").find("option:selected").val();
        // var month_id = $("#month_id").find("option:selected").val();
        var fromdate = $("#fromdate").val();
        var todate = $("#todate").val();

        $.ajax({
            url:site_url+"admin/OpenUrlController/plannedVsActualFilter",
            type:"get",
            data:{site_id:site_id,plant_id:plant_id,area_id:area_id,resource_id:resource_id,sub_resource_id:sub_resource_id,fromdate:fromdate,todate:todate},
            success:function(data){
                if(data != false){
                    var jdata = $.parseJSON(data);
                    var userAudit = jdata.user_audit;
                    var plant_audit = jdata.plant_audit;
                    var pending_audits = jdata.pending_audits;
                    var total_submission = jdata.total_submission;
                    $("div.wrapper").append('<canvas id="overall_pm" width="300" height="300"></canvas>');

                    // if(userAudit != false){
                        $("div#resource_box").append('<canvas id="resourcewiseplannedVsactual" width="600px" height="200px"></canvas>');
                        $("div#section_box").append('<canvas id="section_plan_vs_actual" width="600px" height="200px"></canvas>');
                        // $("div#month_box").append('<canvas id="month_plan_vs_actual" width="600px" height="200px"></canvas>');
                        var resourceList = [];
                        var plannedAduit = [];
                        var actualAudit = [];
                        var compliance = [];
                        var dataset_arr = [];
                        for (var i in userAudit) {
                            resourceList.push(userAudit[i].username);
                            plannedAduit.push(userAudit[i].planned_audit);
                            actualAudit.push(userAudit[i].actual_audit);
                            compliance.push(userAudit[i].compliance);
                        }
                        var data_array = {
                            label : "Compliance ",
                            type: "line",
                            borderColor: "#d4180b",
                            data: compliance,
                            // yAxisID: "y2",
                            fill: false
                        };
                        dataset_arr.push(data_array);
                        var data_obj = {
                            label : 'Planned Audit',
                            backgroundColor: '#3363D0',
                            borderColor: '#3363D0',
                            borderWidth: 1,
                            data : plannedAduit,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                        var data_obj = {
                            label : 'Actual Audit',
                            backgroundColor: '#FF7400',
                            borderColor: '#FF7400',
                            borderWidth: 1,
                            data : actualAudit,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                        new Chart(document.getElementById("resourcewiseplannedVsactual"), {
                            type: 'bar',
                            data: {
                              labels: resourceList,
                              datasets: dataset_arr
                            },
                            options: {
                                legend: { display: false },
                                title: {
                                    display: false,
                                    text: 'Hira Graph'
                                },
                                responsive: true,
                                // scales: {
                                //     x: {
                                //         stacked: true,
                                //     },
                                //     y: {
                                //         stacked: true
                                //     }
                                // }
                            }
                        });
                    // }
                    var piedata = [];
                    piedata.push(total_submission);
                    piedata.push(pending_audits);

                    new Chart(document.getElementById("overall_pm"), {
                        type: 'pie',
                        data: {
                          labels: ["Completed", "Pending"],
                          datasets: [{
                            label: "Overall PM Compliance",
                            backgroundColor: ["#3e95cd", "#FF7800"],
                            data: piedata
                          }]
                        },
                        options: {
                          title: {
                            display: false,
                            text: 'Predicted world population (millions) in 2050'
                          }
                        }
                    });

                    // plant audit 
                    var plantList = [];
                    var pplannedAduit = [];
                    var pactualAudit = [];
                    var dataset_arr = [];
                    var compliance_data = [];
                    for (var i in plant_audit) {
                        plantList.push(plant_audit[i].plant_name);
                        pplannedAduit.push(plant_audit[i].planned_audit);
                        pactualAudit.push(plant_audit[i].actual_audit);
                        compliance_data.push(plant_audit[i].compliance);
                    }
                    var data_array = {
                        label : "Compliance ",
                        type: "line",
                        borderColor: "#d4180b",
                        data: compliance_data,
                        // yAxisID: "y2",
                        fill: false
                    };
                    dataset_arr.push(data_array);
                    var data_obj = {
                        label : 'Planned Audit',
                        backgroundColor: '#3363D0',
                        borderColor: '#3363D0',
                        borderWidth: 1,
                        data : pplannedAduit,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                    var data_obj = {
                        label : 'Actual Audit',
                        backgroundColor: '#FF7400',
                        borderColor: '#FF7400',
                        borderWidth: 1,
                        data : pactualAudit,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                    new Chart(document.getElementById("section_plan_vs_actual"), {
                        type: 'bar',
                        data: {
                          labels: plantList,
                          datasets: dataset_arr
                        },
                        options: {
                            legend: { display: false },
                            title: {
                                display: false,
                                text: 'Hira Graph'
                            },
                            responsive: true,
                        }
                    });
                    // end plant audit
                }
            }
        });
    }
    <?php if(!empty($month_audit) ) : ?>
        var monthList = [];
        var plannedAduit = [];
        var actualAudit = [];
        var compliance = [];
        var dataset_arr = [];

        <?php foreach ($month_audit as $mkey => $mrow) : ?>
            monthList.push("<?=$mrow->month_list;?>");
            plannedAduit.push("<?=$mrow->planned_audit;?>");
            actualAudit.push("<?=$mrow->actual_audit;?>");
            compliance.push("<?=$mrow->compliance;?>");
        <?php endforeach; ?>
        var data_array = {
            label : "Compliance ",
            type: "line",
            borderColor: "#d4180b",
            data: compliance,
            // yAxisID: "y2",
            fill: false
        };
        dataset_arr.push(data_array);
        var data_obj = {
            label : 'Planned Audit',
            backgroundColor: '#3363D0',
            borderColor: '#3363D0',
            borderWidth: 1,
            data : plannedAduit,
            fill: false
        };
        dataset_arr.push(data_obj);
        var data_obj = {
            label : 'Actual Audit',
            backgroundColor: '#FF7400',
            borderColor: '#FF7400',
            borderWidth: 1,
            data : actualAudit,
            fill: false
        };
        dataset_arr.push(data_obj);
        new Chart(document.getElementById("month_plan_vs_actual"), {
            type: 'bar',
            data: {
              labels: monthList,
              datasets: dataset_arr
            },
            options: {
                legend: { display: false },
                title: {
                    display: false,
                    text: 'Hira Graph'
                },
                responsive: true,
            }
        });
    <?php endif; ?>
</script>
<script type="text/javascript">
    // new Chart(document.getElementById("pie-chart"), {
    //     type: 'pie',
    //     data: {
    //       labels: ["Completed", "Pending"],
    //       datasets: [{
    //         label: "Population (millions)",
    //         backgroundColor: ["#3e95cd", "#FF7800"],
    //         data: [45,55]
    //       }]
    //     },
    //     options: {
    //       title: {
    //         display: true,
    //         text: 'Predicted world population (millions) in 2050'
    //       }
    //     }
    // });
</script>