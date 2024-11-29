<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<div class="content-wrap">
<?php if(!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
    <section id="section-bar-0">
        <div class="row">
            <div class="col-md-12">
                <div class="m-portlet box_portlet" style="margin-bottom:0px;background-image: linear-gradient(to right, #fff, <?=(!empty($selectedModule->dashboard_background_color) ? $selectedModule->dashboard_background_color : '#fff')?>);">
                    <div class="m-portlet__head ">
                        <div class="row" style="margin-top: 24px;margin-bottom: auto;">
                        <div class="col-md-6" style="padding:0px;">
                            <div class="m-portlet__head-caption">
                                <div class="m-portlet__head-title">
                                    <h3 class="m-portlet__head-text" style="font-size:16px !important;">
                                       <?=(!empty($selectedModule) ? $selectedModule->module_name.' / ' : 'DFOS Dashboard');?> 
                                       <?=(!empty($selectedModule) ? $selectedModule->dashboard_name.' / ' : 'DFOS Dashboard');?> 
                                       <?=(!empty($locationList) ? $locationList->location_name : '');?>
                                    </h3>
                                </div>
                                
                            </div>
                        </div>
                        <div class="col-md-6" style="padding:0px;text-align: right;">
                            <label>Auto Refresh</label>
                            <span class="m-switch m-switch--outline m-switch--success">
                                <label style="margin-bottom: -7px;">
                                    <!-- checked="checked" -->
                                    <input type="checkbox" checked="checked" id="autoAction"  name="">
                                    <span></span>
                                </label>
                            </span>
                                <!-- <label><input type="checkbox" id="autoAction" checked="checked" value="">Auto Refresh</label> -->
                            <a href="javascript:void(0);" onclick='printDiv();' class="btn btn-secondary" style="margin-top: -10px;" ><i class="fa fa-print" aria-hidden="true"></i> pdf</a>
                            <a href="<?=site_url('admin/dashboard/audit');?>" class="btn btn-secondary" style="margin-top: -10px;" ><i class="fa fa-arrow-circle-up"></i> Back</a>
                        </div>
                        </div>
                        <div class="m-portlet__head-tools">
                        </div>
                    </div>
                    <div class="m-portlet__body  m-portlet__body--no-padding">
                    </div>
                </div>
            </div>
        </div>
        <?php if(!empty($groupLabel)) : ?>
            <?php foreach ($groupLabel as $gkey => $grow) {
                if(!empty($grow)) {
                    $background_color = !empty($grow->background_color) && $grow->background_color != '' ? $grow->background_color : '';
            ?>
            <div class="row" style="margin-top: 5px;">
                <div class="col-md-12">
                    <div class="m-portlet box_portlet" style="margin-top: 16px;padding-bottom: 20px;">
                        <div class="m-portlet__head" style="background-color: <?=$background_color;?>;">
                            <div class="m-portlet__head-caption">
                                <div class="m-portlet__head-title">
                                    <h3 class="m-portlet__head-text" style="font-size:15px !important;">
                                        <?=$grow->group_name;?>
                                    </h3>
                                </div>
                            </div>
                            <div class="m-portlet__head-tools">
                            </div>
                        </div>
                        <div class="m-portlet__body  m-portlet__body--no-padding">
                            <div class="row m-row--no-padding m-row--col-separator-xl " style="padding-left: 10px;padding-right: 10px;">
                                <!--  -->
                                <?php if(!empty($grow->labelList)) : ?>
                                <?php foreach ($grow->labelList as $key => $row) :
                                    $backcolor = "";
                                    $font_color = "";
                                    $col_resize = "";
                                    $tagTrgat = "";
                                    $tagLink = 'javascript:void(0)';
                                    if(!empty($row['tag_link']) && $row['tag_link'] != ''){
                                        $tagLink = $row['tag_link'];
                                        $tagTrgat = 'target="_blank"';
                                    }
                                    if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'small'){
                                        $col_resize = "col-xl-2";
                                    }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'large'){
                                        $col_resize = "col-xl-3";
                                    }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'extra_large'){
                                        $col_resize = "col-xl-4";
                                    }else{
                                        $col_resize = "col-xl-2";
                                    }
                                     if($row['val'] == 'N/A'){
                                        $backcolor = "";
                                        $font_color = "";
                                    }else{

                                        if($row['val'] > $row['label_limit'] && $row['val'] < $row['label_limit_max'])
                                        {
                                            $backcolor = "#008000";
                                            $font_color = "#FFF";
                                        }
                                        else if($row['val'] < $row['label_limit'])
                                        {
                                            $backcolor = "#FF0000";
                                            $font_color = "#FFF";
                                        }
                                        else if($row['val'] > $row['label_limit_max'])
                                        {
                                            $backcolor = "#FF0000";
                                            $font_color = "#FFF";
                                        }
                                        else{
                                            $backcolor = "#ffffff";
                                            $font_color = "#000";
                                        }
                                        if($row['label_limit'] == 0 && $row['label_limit_max'] == 0){
                                            $backcolor = "#ffffff";
                                            $font_color = "#000";
                                        }
                                    }
                                ?>

                                <div class="col-md-12 col-lg-6 <?=$col_resize;?> box_element" style="background-color: <?=$backcolor;?> ! important;">
                                    <div class="m-widget24">
                                        <div class="m-widget24__item">
                                            <!-- <p class="m-widget24__title"> -->
                                            <h4 class="m-widget24__title">
                                                <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title" style="color: <?=$font_color;?>;">
                                                <?=ucfirst($row['col']);?>
                                                </a>
                                            </h4>
                                            <!-- </p> -->
                                            <br>
                                            <span class="m-widget24__stats m--font-info">
                                                <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" style="color: <?=$font_color;?> !important;" >
                                                    <?=$row['val'];?>
                                                </a>
                                            </span>
                                            <div class="m--space-10"></div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php endif;?>
                                <?php if(!empty($grow->complexList)) : ?>
                                <?php foreach ($grow->complexList as $kkey => $krow) : ?>
                                    <div class="col-md-12 col-lg-6 col-xl-3 box_element">
                                    <div class="m-widget24">
                                        <div class="m-widget24__item">
                                            <h4 class="m-widget24__title">
                                                <a href="javascript:void(0)"  class="m-widget24__title"  >
                                                <?=ucfirst($krow['kpi_lbl']);?>
                                                </a>
                                            </h4>
                                            <br>
                                            <span class="m-widget24__stats m--font-info">
                                                <a href="javascript:void(0)" class="m-widget24__stats m--font-info" >
                                                    <?=$krow['kpi_val'];?>
                                                </a>
                                            </span>
                                            <div class="m--space-10"></div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if(!empty($grow->booleanKPINew)) : ?>
                                <?php foreach ($grow->booleanKPINew as $bbkey => $bbrow) :
                                    $tagTrgat = "";
                                    $tagLink = 'javascript:void(0)';
                                ?>

                                <div class="col-md-12 col-lg-6 col-xl-3 box_element">
                                    <div class="m-widget24">
                                        <div class="m-widget24__item">
                                            <h4 class="m-widget24__title">
                                                <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title">
                                                <?=ucfirst($bbrow['kpi_label']);?>
                                                </a>
                                            </h4>
                                            <!-- </p> -->
                                            <br>
                                            <span class="m-widget24__stats m--font-info">
                                                <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" >
                                                    <?=!empty($bbrow['kpi_val']) ? $bbrow['kpi_val'] : 0;?>
                                                </a>
                                            </span>
                                            <div class="m--space-10"></div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php endif;?>

                                <?php if(!empty($grow->gaugeList)) : ?>
                                <div class="row" style="margin-top: 5px;padding-left: 10px;padding-right: 10px;width: 100%;">
                                <?php foreach ($grow->gaugeList as $g_key => $g_val) : ?>
                                    <div class="col-md-12 col-lg-6 col-xl-3 box_element_gauge">
                                        <div class="m-portlet box_portlet" style="margin-top: 5px;margin-left: 5px;margin-right: 5px;">
                                            <div class="m-portlet__head">
                                                <div class="m-portlet__head-caption">
                                                    <div class="m-portlet__head-title">
                                                        <h3 class="m-portlet__head-text">
                                                            <?=$g_val['col'];?>
                                                        </h3>
                                                    </div>
                                                </div>
                                                <div class="m-portlet__head-tools">
                                                </div>
                                            </div>
                                            <div class="m-portlet__body">
                                                <canvas class="gauge_canvas" id="gauge_chart_new_<?=$g_key;?>_<?=$grow->group_id;?>" width="250px" height="120px" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'block;' : 'none;')?>" ></canvas>
                                                <?php if(empty($g_val['val']) || $g_val['val'] == 'N/A') : ?>
                                                <p id="error_<?=$g_key;?>" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'none;' : 'block')?>;color: red;margin-bottom: 0px;">No Data Found!</p>

                                                <br>
                                                <?php endif;?>
                                                <span class="m-widget24__stats m--font-info">
                                                    <a href="javascript:void(0)" class="m-widget24__stats m--font-info">
                                                        <?=(!empty($g_val['val']) && $g_val['val'] > 0 ? round($g_val['val'],2) : $g_val['val'] );?> 
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                
                                <?php if(!empty($grow->chartList)) : ?>
                                <div class="row" style="margin-top: 5px;padding-left: 10px;padding-right: 10px;width: 100%;">
                                <?php foreach ($grow->chartList as $g_key => $g_row) : ?>
                                <?php 
                                $is_live = isset($g_row['is_live']) && $g_row['is_live'] == '1' ? true : false;
                                $trgatLink = "";
                                $linkUrl = 'javascript:void(0)';
                                if(!empty($g_row['tag_link']) && $g_row['tag_link'] != ''){
                                    $linkUrl = $g_row['tag_link'];
                                    $trgatLink = 'target="_blank"';
                                }
                                ?>
                                <?php if($g_row['graph_type'] == 'graph2') {
                                    $graph_type = $g_row['graph_trend_second_type'];
                                }else{
                                    $graph_type = $g_row['graph_trend_type'];
                                } ?>
                                <div class="col-md-4">
                                    <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                        <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title" style="margin-top:10px;">
                                                    <h3 class="m-portlet__head-text">
                                                        <!-- <?=$g_row['graph_label'];?> -->
                                                        <a href="<?=$linkUrl;?>" <?=$trgatLink;?>  class="m-widget24__title" style="color: black;"><?=ucfirst($g_row['graph_label']);?></a>
                                                        <a href="javascript:void(0);" class="btn" onclick="functionChartZoomView('<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>','<?=$g_row['graph_name']?>')" style="padding:0px;" >
                                                            <!-- <i class="fa fa-search-plus"></i> -->
                                                            <i class="fa fa-arrows-alt" aria-hidden="true"></i>

                                                        </a>
                                                    </h3>
                                                    
                                                </div>
                                                <!-- <br> -->
                                                <div class="filter_option row">
                                                <?php if($g_row['graph_type'] == 'graph1') : ?>
                                                    <div class="form-group">
                                                        <select class="form-control m-input graphChangeOption" onchange="functionGraphFilter(this,'<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="filter_date_<?=$g_key;?>" >
                                                            <option value="today">Today</option>
                                                            <option value="yesterday">Yesterday</option>
                                                        </select>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if($g_row['graph_type'] == 'graph2') : ?>
                                                <div class="form-group">
                                                <div class='input-group' style="width:150px;">
                                                    <input type='text' name="start_date" id='m_daterangepicker_<?=$g_key;?>_<?=$grow->group_id;?>' onchange="functionDateFiltertemp(this,'<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>')"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                                    <span class="input-group-addon">
                                                        <i class="la la-calendar-check-o"></i>
                                                    </span>
                                                </div>
                                                </div>
                                                <?php endif; ?>
                                                <?php if(isset($g_row['change_option']) && $g_row['change_option'] == true) :?>
                                                    <div class="form-group">
                                                        <select class="form-control m-input graphChangeOption" onchange="functionGraphChange(this,'<?=$g_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="graph_type_<?=$g_key;?>_<?=$grow->group_id;?>" >
                                                            <option value="">Select Graph Type</option>
                                                            <option value="line" <?=(isset($graph_type) && $graph_type == 'line' ? 'selected' : '');?> >Line Graph</option>
                                                            <option value="bar" <?=(isset($graph_type) && $graph_type == 'bar' ? 'selected' : '');?> >Bar Graph</option>
                                                            <!-- <option value="pie" <?=(isset($graph_type) && $graph_type == 'pie' ? 'selected' : '');?> >Pie Graph</option> -->
                                                        </select>
                                                    </div>
                                                <?php endif;?>
                                                </div>
                                            </div>
                                            <?php if(isset($is_live) && $is_live == true) :?>
                                                <label style="color:red;margin-right: -10px;">Live</label>
                                            <?php endif;?>
                                            <div class="m-portlet__head-tools">
                                            </div>
                                        </div>
                                        <div class="m-portlet__body" id="box_<?=$g_key;?>_<?=$grow->group_id;?>">
                                            <canvas id="graph_trend_<?=$g_key;?>_<?=$grow->group_id;?>" width="296px" height="172px"></canvas>
                                            <p id="error_<?=$g_key;?>" style="display:none;color: red;">No Data Found!</p>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                                <?php if(!empty($grow->group_chart)) : ?>
                                <div class="row" style="margin-top: 5px;padding-left: 10px;padding-right: 10px;width: 100%;">
                                <?php foreach ($grow->group_chart as $c_key => $c_row) : ?>
                                <div class="col-md-4">
                                    <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                        <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title" style="margin-top:10px;">
                                                    <h3 class="m-portlet__head-text">
                                                        <?=$c_row['graph_label'];?>
                                                        <a href="javascript:void(0);" class="btn" onclick="functionZoomView(<?=$resource_id?>,<?=$c_row['chart_id']?>,<?=$grow->group_id;?>)" style="padding:0px;" >
                                                        <!-- <i class="fa fa-search-plus"></i> -->
                                                        <i class="fa fa-arrows-alt" aria-hidden="true"></i>

                                                        </a>
                                                    </h3>
                                                </div>
                                                <div class="filter_option row">
                                                    <div class="form-group" style="margin-top:16px;">
                                                        <div class='input-group' style="width:150px;margin-left: auto;margin-right: 0px;">
                                                            <input type='text' name="start_date" id='m_daterangepicker_<?=$c_key;?>_<?=$grow->group_id;?>' onchange="functionGroupGraphFilter(this,'<?=$c_key;?>_<?=$grow->group_id;?>',<?=$resource_id?>,<?=$c_row['chart_id']?>,<?=$grow->group_id;?>)"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                                            <span class="input-group-addon">
                                                                <i class="la la-calendar-check-o"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__head-tools">
                                            </div>
                                        </div>
                                        <div class="m-portlet__body" id="groupBox_<?=$c_key;?>_<?=$grow->group_id;?>">
                                            <canvas id="graph_group_trend_<?=$c_key;?>_<?=$grow->group_id;?>" width="600px" height="350px"></canvas>
                                            <p id="error_<?=$c_key;?>" style="display:none;color: red;">No Data Found!</p>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
            } 
        }  ?>
        <?php endif;?>
         <?php if(!empty($combined_graph)) : ?>
        <div class="row" style="margin-top: 5px;">
            <div class="col-md-12">
                <div class="m-portlet box_portlet" style="margin-top: 16px;padding-bottom: 20px;">
                    <div class="m-portlet__head" style="background-color: <?=$background_color;?>;">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text" style="font-size:15px !important;">Combined Graph</h3>
                            </div>
                        </div>
                        <div class="m-portlet__head-tools">
                        </div>
                    </div>
                    <div class="m-portlet__body  m-portlet__body--no-padding">
                        <div class="row m-row--no-padding m-row--col-separator-xl " style="padding-left: 10px;padding-right: 10px;">
                            <div class="col-md-12 row">
                                <?php foreach ($combined_graph as $cb_key => $cb_val) : ?>
                                <div class="col-md-4">
                                    <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                        <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title" style="margin-top:10px;">
                                                    <h3 class="m-portlet__head-text">
                                                        <?=$cb_val->graph_title;?>
                                                        <a href="<?=site_url('admin/iot/combined/graph/zoom')?>?id=<?=$cb_val->id;?>" class="btn"style="padding:0px;" target="_blank" >
                                                       <i class="fa fa-arrows-alt" aria-hidden="true"></i>
                                                        </a>
                                                    </h3>
                                                </div>
                                            </div>
                                            <div class="m-portlet__head-tools">
                                            </div>
                                        </div>
                                        <div class="m-portlet__body" id="combined_box_<?=$cb_key;?>">
                                            <canvas id="combined_graph_<?=$cb_key;?>" width="600px" height="350px"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-md-12">
                <div class="m-portlet m-portlet--mobile">
                    <div class="col-md-12 row">
                        <div class="col-md-12">
                            <div class="m-portlet" style="margin-top: 16px; box-shadow: none;">
                                <div class="m-portlet__body  m-portlet__body--no-padding">
                                    <div class="row m-row--no-padding m-row--col-separator-xl " style="padding-left: 10px;padding-right: 10px;">
                                        <!--  -->
                                        <?php if(!empty($headerList)) : ?>
                                        <?php foreach ($headerList as $key => $row) : 
                                            $backcolor = "";
                                            $font_color = "";
                                            $col_resize = "";
                                            $tagTrgat = "";
                                            $tagLink = 'javascript:void(0)';
                                            if(!empty($row['tag_link']) && $row['tag_link'] != ''){
                                                $tagLink = $row['tag_link'];
                                                $tagTrgat = 'target="_blank"';
                                            }
                                            if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'small'){
                                                $col_resize = "col-xl-2";
                                            }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'large'){
                                                $col_resize = "col-xl-3";
                                            }else if(!empty($row['kpi_resize']) && $row['kpi_resize'] == 'extra_large'){
                                                $col_resize = "col-xl-4";
                                            }else{
                                                $col_resize = "col-xl-2";
                                            }
                                            if($row['val'] == 'N/A'){
                                                $backcolor = "";
                                                $font_color = "";
                                            }else{
                                                if($row['val'] > $row['label_limit'] && $row['val'] < $row['label_limit_max'])
                                                {
                                                    $backcolor = "#00a963";
                                                    $font_color = "#FFF";
                                                }
                                                else if($row['val'] < $row['label_limit'])
                                                {
                                                    $backcolor = "#FF0000 ";
                                                    $font_color = "#FFF";
                                                }
                                                else if($row['val'] > $row['label_limit_max'])
                                                {
                                                    $backcolor = "#FF0000";
                                                    $font_color = "#FFF";
                                                }
                                                else{
                                                    $backcolor = "";
                                                    $font_color = "";
                                                }
                                                if($row['label_limit'] == 0 && $row['label_limit_max'] == 0){
                                                    $backcolor = "";
                                                    $font_color = "";
                                                }
                                            }
                                            
                                            ?>

                                        <div class="col-md-12 col-lg-6 <?=$col_resize;?> box_element" style="background-color: <?=$backcolor;?> ! important;">
                                            <div class="m-widget24">
                                                <div class="m-widget24__item">
                                                    <h4 class="m-widget24__title">
                                                        <a href="<?=$tagLink;?>" <?=$tagTrgat;?>  class="m-widget24__title" style="color: <?=$font_color;?>;" >
                                                        <?=ucfirst($row['col']);?><!-- <?=$row['label_limit']?> / <?=$row['label_limit_max']?> -->
                                                        </a>
                                                    </h4>
                                                    <br>
                                                    <span class="m-widget24__stats m--font-info">
                                                        <a href="<?=$tagLink;?>" <?=$tagTrgat;?> class="m-widget24__stats m--font-info" style="color: <?=$font_color;?> !important;" >
                                                            <?=$row['val'];?>
                                                        </a>
                                                    </span>
                                                    <div class="m--space-10"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                        <?php endif;?>
                                        <?php if(!empty($complex_kpi)) : ?>
                                        <?php foreach ($complex_kpi as $kkey => $krow) : ?>
                                            <div class="col-md-12 col-lg-6 col-xl-3 box_element">
                                            <div class="m-widget24">
                                                <div class="m-widget24__item">
                                                    <h4 class="m-widget24__title">
                                                        <a href="javascript:void(0)"  class="m-widget24__title"  >
                                                        <?=ucfirst($krow['kpi_lbl']);?>
                                                        </a>
                                                    </h4>
                                                    <br>
                                                    <span class="m-widget24__stats m--font-info">
                                                        <a href="javascript:void(0)" class="m-widget24__stats m--font-info" >
                                                            <?=$krow['kpi_val'];?>
                                                        </a>
                                                    </span>
                                                    <div class="m--space-10"></div>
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
                    <div class="col-md-12 row" style="margin-top: 5px;">
                        <?php if(!empty($gaugeList)) : ?>
                            <?php foreach ($gaugeList as $g_key => $g_val) : ?>
                                <?php 
                                    $is_live = isset($g_val['is_live']) && $g_val['is_live'] == '1' ? true : false;
                                    $gtrgatLink = "";
                                    $glinkUrl = 'javascript:void(0)';
                                    if(!empty($g_val['tag_link']) && $g_val['tag_link'] != ''){
                                        $glinkUrl = $g_val['tag_link'];
                                        $gtrgatLink = 'target="_blank"';
                                    }
                                ?>
                                <div class="col-md-3">
                                    <div class="m-portlet box_portlet" style="margin-top: 5px;margin-left: 5px;margin-right: 5px;">
                                        <div class="m-portlet__head">
                                            <div class="m-portlet__head-caption">
                                                <div class="m-portlet__head-title">
                                                    <h3 class="m-portlet__head-text">
                                                        <!-- <?=$g_val['col'];?> -->
                                                        <a href="<?=$glinkUrl;?>" <?=$gtrgatLink;?>  class="m-widget24__title" style="color: black;"><?=ucfirst($g_val['col']);?></a>
                                                    </h3>
                                                </div>
                                            </div>
                                            <?php if(isset($is_live) && $is_live == true) :?>
                                                <label style="color:red;margin-right: -24px;">Live</label>
                                            <?php endif;?>
                                            <div class="m-portlet__head-tools">
                                            </div>
                                        </div>
                                        <div class="m-portlet__body">
                                            <canvas class="gauge_canvas" id="gauge_chart_<?=$g_key;?>" width="250px" height="120px" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'block;' : 'none;')?>" ></canvas>
                                            <?php if(empty($g_val['val']) || $g_val['val'] == 'N/A') : ?>
                                            <p id="error_<?=$g_key;?>" style="display:<?=(!empty($g_val['val']) && $g_val['val'] > 0 ? 'none;' : 'block')?>;color: red;margin-bottom: 0px;">No Data Found!</p>

                                            <br>
                                            <?php endif;?>
                                            <span class="m-widget24__stats m--font-info">
                                                <a href="javascript:void(0)" class="m-widget24__stats m--font-info">
                                                    <?=(!empty($g_val['val']) && $g_val['val'] > 0 ? round($g_val['val'],2) : $g_val['val'] );?> 
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-12 row" style="margin-top: 5px;">
                        <?php if(!empty($graphLabelArray)) : ?>
                        <?php foreach ($graphLabelArray as $g_key => $g_row) : ?>
                        <?php 
                        $is_live = isset($g_row['is_live']) && $g_row['is_live'] == '1' ? true : false;
                        $trgatLink = "";
                        $linkUrl = 'javascript:void(0)';
                        if(!empty($g_row['tag_link']) && $g_row['tag_link'] != ''){
                            $linkUrl = $g_row['tag_link'];
                            $trgatLink = 'target="_blank"';
                        }
                        ?>
                        <?php if($g_row['graph_type'] == 'graph2') {
                            $graph_type = $g_row['graph_trend_second_type'];
                        }else{
                            $graph_type = $g_row['graph_trend_type'];
                        } ?>
                        <div class="col-md-4">
                            <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title" style="margin-top:10px;">
                                            <h3 class="m-portlet__head-text">
                                                <!-- <?=$g_row['graph_label'];?> -->
                                                <a href="<?=$linkUrl;?>" <?=$trgatLink;?>  class="m-widget24__title" style="color: black;"><?=ucfirst($g_row['graph_label']);?></a>
                                                <a href="javascript:void(0);" class="btn" onclick="functionChartZoomView('<?=$g_key;?>',<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>','<?=$g_row['graph_name']?>')" style="padding:0px;" >
                                                            <!-- <i class="fa fa-search-plus"></i> -->
                                                            <i class="fa fa-arrows-alt" aria-hidden="true"></i>

                                                        </a>
                                            </h3>
                                        </div>
                                        <div class="filter_option row">
                                        <?php if($g_row['graph_type'] == 'graph1') : ?>
                                            <div class="form-group">
                                                <select class="form-control m-input graphChangeOption" onchange="functionGraphFilter(this,<?=$g_key;?>,<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="filter_date_<?=$g_key;?>" >
                                                    <option value="today">Today</option>
                                                    <option value="yesterday">Yesterday</option>
                                                </select>
                                            </div>
                                        <?php endif; ?>
                                        <?php if($g_row['graph_type'] == 'graph2') : ?>
                                        <div class="form-group">
                                        <div class='input-group' style="width:150px;">
                                            <input type='text' name="start_date" id='m_daterangepicker_<?=$g_key;?>' onchange="functionDateFiltertemp(this,<?=$g_key;?>,<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>')"  class="form-control m-input date_filter" readonly placeholder="YYYY-MM-DD" value="" style="width: 60px !important;" />
                                            <span class="input-group-addon">
                                                <i class="la la-calendar-check-o"></i>
                                            </span>
                                        </div>
                                        </div>
                                        <?php endif; ?>
                                        <?php if(isset($g_row['change_option']) && $g_row['change_option'] == true) :?>
                                            <div class="form-group">
                                                <select class="form-control m-input graphChangeOption" onchange="functionGraphChange(this,<?=$g_key;?>,<?=$resource_id?>,<?=$g_row['label_id']?>,'<?=$g_row['type']?>','<?=$g_row['graph_type']?>');" id="graph_type_<?=$g_key;?>" >
                                                    <option value="">Select Graph Type</option>
                                                    <option value="line" <?=(isset($graph_type) && $graph_type == 'line' ? 'selected' : '');?> >Line Graph</option>
                                                    <option value="bar" <?=(isset($graph_type) && $graph_type == 'bar' ? 'selected' : '');?> >Bar Graph</option>
                                                   <!--  <option value="pie" <?=(isset($graph_type) && $graph_type == 'pie' ? 'selected' : '');?> >Pie Graph</option> -->
                                                </select>
                                            </div>
                                        <?php endif;?>
                                        </div>
                                    </div>
                                    <?php if(isset($is_live) && $is_live == true) :?>
                                        <label style="color:red;margin-right: -10px;">Live</label>
                                    <?php endif;?>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body" id="box_<?=$g_key;?>">
                                    <canvas id="graph_trend_<?=$g_key;?>" width="296px" height="172px"></canvas>
                                    <p id="error_<?=$g_key;?>" style="display:none;color: red;">No Data Found!</p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if(!empty($group_chart_list)) : ?>
                        <?php foreach ($group_chart_list as $key => $row) { ?>
                        <div class="col-md-4">
                            <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                <div class="m-portlet__head" style="padding-left:10px;padding-right: 10px;">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                <?=$row['graph_label'];?>
                                                <a href="javascript:void(0);" class="btn" onclick="functionZoomView(<?=$resource_id?>,<?=$row['chart_id']?>,<?=$row->group_id;?>)" style="padding:0px;" >
                                                <!-- <i class="fa fa-search-plus"></i> -->
                                                <i class="fa fa-arrows-alt" aria-hidden="true"></i>

                                            </a>
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body" id="box_<?=$key;?>">
                                    <canvas id="chart_group_view_<?=$key;?>" width="600px" height="350px"></canvas>
                                   <!--  <p id="chart_error_<?=$key;?>" style="display:none;color: red;">No Data Found!</p> -->
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <?php endif; ?>
                        <?php if(!empty($piearray)) : ?>
                        <div class="col-md-4">
                            <div class="m-portlet box_portlet" style="margin-top: 5px;">
                                <div class="m-portlet__head">
                                    <div class="m-portlet__head-caption">
                                        <div class="m-portlet__head-title">
                                            <h3 class="m-portlet__head-text">
                                                Losses Counter Tag
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="m-portlet__head-tools">
                                    </div>
                                </div>
                                <div class="m-portlet__body" id="box_<?=$g_key;?>">
                                    <canvas id="losses_graph" width="600px" height="350px"></canvas>
                                    <p id="error_losses_graph" style="display:none;color: red;">No Data Found!</p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif;?>
  <?php
  foreach ($module_data as $key => $value) {
    ?>
      <section id="section-bar-<?=$key+1?>">
          <div class="row">
              <div class="col-md-12">
                  <div class="m-portlet m-portlet--mobile">
                      <iframe name="iframe<?=$value->modules_url_id;?>" frameborder=0 src="<?=$value->url;?>" style="width: 100%;height: <?=$value->height;?>px;"></iframe>                                                    
                  </div>
              </div>
          </div>
      </section><?php
  }
  ?>
  
</div>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/Chart.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/gauge.min.js"></script>
<script src="<?=site_url();?>assets/externaljscss/chart/chartjs-plugin-labels.js"></script>
<script>
  (function() {

    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>
<script type="text/javascript">
    var BootstrapDaterangepicker = function () {
         var demos = function () {
            // minimum setup
            $('#m_daterangepicker_1, #m_daterangepicker_1_modal').daterangepicker({
                buttonClasses: 'm-btn btn',
                applyClass: 'btn-primary',
                cancelClass: 'btn-secondary'
            });
            $('.date_filter').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                // minYear: 1901,
                // maxYear: parseInt(moment().format('YYYY'),10)
            }, function(start, end, label) {
                // $('#m_daterangepicker_2 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
                $("#start_date").val(start.format('D/MM/YYYY'));
                // $("#end_date").val(end.format('D/MM/YYYY'));
            });
        }
        return {
        // public functions
            init: function() {
                demos(); 
                // validationDemos();
            }
        };
    }();
    jQuery(document).ready(function() {    
        BootstrapDaterangepicker.init();
    });
</script>

<script type="text/javascript">
    function getRandomColor() {
        const colorsArray = ["rgba(255, 99, 132, 0.2)","rgba(54, 162, 235, 0.2)","rgba(255, 206, 86, 0.2)","rgba(75, 192, 192, 0.2)","rgba(153, 102, 255, 0.2)","rgba(255, 159, 64, 0.2)"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    function getRandomBorderColor(back_color){
        var objArray = {"rgba(255, 99, 132, 0.2)":"rgba(255, 99, 132, 1)", "rgba(54, 162, 235, 0.2)":"rgba(54, 162, 235, 1)","rgba(255, 206, 86, 0.2)":"rgba(255, 206, 86, 1)","rgba(75, 192, 192, 0.2)":"rgba(75, 192, 192, 1)","rgba(153, 102, 255, 0.2)":"rgba(153, 102, 255, 1)","rgba(255, 159, 64, 0.2)":"rgba(255, 159, 64, 1)"};
        return objArray[back_color];
    }

    <?php if(!empty($graphLabelArray)) : ?>
        <?php foreach ($graphLabelArray as $g_key => $g_row) : ?>
            var canvas_ids = "graph_trend_<?=$g_key;?>";
            var graph_titale = "<?=$g_row['graph_label'];?>";
            <?php if($g_row['graph_type'] == 'graph2') { ?>
                var graph_type = "<?=$g_row['graph_trend_second_type'];?>";
            <?php }else{ ?>
                var graph_type = "<?=$g_row['graph_trend_type'];?>";
            <?php }?>
            <?php if($g_row['type'] == 'single') : ?>
                var x_arr = [];
                var lab_xaxix = [];
                var data_y = [];
                var dataset_arr = [];
                var lables_x = "<?=$g_row['label'];?>";

                <?php foreach ($g_row['data'] as $key => $d_row) { ?>
                    data_y.push("<?=$d_row->tdata;?>");
                    lab_xaxix.push("<?=$d_row->x_axis;?>");
                   /* lab_xaxix.push("<?=date("H:i",strtotime($d_row->created_at));?>");*/
                <?php } ?>
                var back_ground_color = getRandomColor();
                var border_color = getRandomBorderColor(back_ground_color);
                var data_obj = {
                    label : lables_x,
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data : data_y,
                    fill: false
                };
                dataset_arr.push(data_obj);
                <?php if(!empty($g_row['analog_limit'])) : ?>
                    var arrayLength = lab_xaxix.length;

                    <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                        var data_y = [];
                        var lables_x = "<?=$row['label'];?>";
                        for (var i = 0; i < arrayLength; i++) {
                            data_y.push("<?=$row['value'];?>");
                        } 
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);
                        var data_obj = {
                            label : lables_x,
                            backgroundColor: back_ground_color,
                            borderColor: border_color,
                            borderWidth: 1,
                            data : data_y,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                    <?php } ?>
                <?php endif;?>
                <?php if(!empty($g_row['analoglimit'])) : ?>
                    <?php foreach ($g_row['analoglimit'] as $key => $row) { ?>
                        var data_y = [];
                        var lables_x = "<?=$row['label'];?>";
                        <?php foreach ($row['value'] as $key => $d_row) { ?>
                            data_y.push("<?=$d_row;?>");
                        <?php } ?>
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);
                        var data_obj = {
                            label : lables_x,
                            backgroundColor: back_ground_color,
                            borderColor: border_color,
                            borderWidth: 1,
                            data : data_y,
                            fill: false
                        };
                        dataset_arr.push(data_obj);
                    <?php } ?>
                <?php endif;?>
                new Chart(document.getElementById(canvas_ids), {
                    type: graph_type,
                    data: {
                        labels: lab_xaxix,
                        datasets: dataset_arr,
                    },
                    options: {
                        title: {
                            display: false,
                            text: graph_titale
                        },
                        plugins: {
                            labels: false
                        },
                        // legend: {
                        //     display: false
                        // },
                        scales: {
                            yAxes: [{
                                scaleLabel: {
                                    display: false,
                                    labelString: "Temperature"
                                }
                             }],
                            xAxes: [{
                                scaleLabel: {
                                    display: false,
                                    labelString: "Hours "
                                }
                            }]
                        },
                    }
                });
            <?php else : ?>
                <?php if($g_row['type'] == 'multiple' && !empty($g_row['dataArray'])) : ?>
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    <?php foreach ($g_row['dataArray'] as $key => $row) { ?>
                        var k_counter = 0;
                        var lables_xt = "<?=$row['label'];?>";
                        x_arr.push("<?=$row['label'];?>");
                        var data_yy = [];

                        <?php foreach ($row['data'] as $key => $d_row) { ?>
                            k_counter++;
                            data_yy.push("<?=$d_row->tdata;?>");
                            if(i_countar == 0){
                                lables_h.push("<?=$d_row->x_axis;?>");
                                // lables_h.push("<?=$d_row->shift_hour;?>");
                            }
                        <?php } ?>
                        i_countar++;
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);
                        var data_obj_t = {
                            label : lables_xt,
                            backgroundColor: back_ground_color,
                            borderColor: border_color,
                            borderWidth: 1,
                            data : data_yy,
                            fill: false
                        };
                        dataset_arr2.push(data_obj_t);

                    <?php } ?>
                    <?php if(!empty($g_row['analog_limit'])) : ?>
                        var arrayLength = lables_h.length;

                        <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                            var data_yy = [];
                            var lables_xt = "<?=$row['label'];?>";
                            for (var i = 0; i < arrayLength; i++) {
                                data_yy.push("<?=$row['value'];?>");
                            } 
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        <?php } ?>
                    <?php endif;?>
                    new Chart(document.getElementById(canvas_ids), {
                        type: graph_type,
                        data: {
                            labels: lables_h,
                            datasets: dataset_arr2,
                        },
                        options: {
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            plugins: {
                                labels: false
                            },
                            // legend: {
                            //     display: false
                            // },
                            scales: {
                                yAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Temperature"
                                    }
                                 }],
                                xAxes: [{
                                    scaleLabel: {
                                        display: false,
                                        labelString: "Hours "
                                    }
                                }]
                            },
                        }
                    });

                <?php endif;?>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif;?>
    <?php if(!empty($group_chart_list)) : ?>
        <?php foreach ($group_chart_list as $key => $grow) { ?>
            var canvas_ids_chart = "chart_group_view_<?=$key;?>";
            var graph_titale = "<?=$grow['graph_label'];?>";
            var dataset_arr2 = [];
            var x_arr = [];
            var lables_h = [];
            var i_countar = 0;
            <?php foreach ($grow['dataArray'] as $key => $row) { ?>
                var k_counter = 0;
                var lables_xt = "<?=$row['label'];?>";
                x_arr.push("<?=$row['label'];?>");
                var data_yy = [];

                <?php foreach ($row['data'] as $key => $d_row) { ?>
                    k_counter++;
                    data_yy.push("<?=$d_row->tdata;?>");
                    if(i_countar == 0){
                        lables_h.push("<?=$d_row->x_axis;?>");
                    }
                <?php } ?>
                i_countar++;
                var back_ground_color = getRandomColor();
                var border_color = getRandomBorderColor(back_ground_color);
                var data_obj_t = {
                    label : lables_xt,
                    backgroundColor: back_ground_color,
                    borderColor: border_color,
                    borderWidth: 1,
                    data : data_yy,
                    fill: false
                };
                dataset_arr2.push(data_obj_t);

            <?php } ?>
            <?php if(!empty($grow['limit'])) : ?>
                var arrayLength = lables_h.length;

                <?php foreach ($grow['limit'] as $key => $row) { ?>
                    var data_yy = [];
                    var lables_xt = "<?=$row['label'];?>";
                    for (var i = 0; i < arrayLength; i++) {
                        data_yy.push("<?=$row['value'];?>");
                    } 
                    var back_ground_color = getRandomColor();
                    var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj_t = {
                        label : lables_xt,
                        backgroundColor: back_ground_color,
                        borderColor: border_color,
                        borderWidth: 1,
                        data : data_yy,
                        fill: false
                    };
                    dataset_arr2.push(data_obj_t);
                <?php } ?>
            <?php endif;?>
            new Chart(document.getElementById(canvas_ids_chart), {
                type: 'line',
                data: {
                    labels: lables_h,
                    datasets: dataset_arr2,
                },
                options: {
                    title: {
                        display: false,
                        text: graph_titale
                    },
                    plugins: {
                        labels: false
                    },
                    // legend: {
                    //     display: false
                    // },
                    scales: {
                        yAxes: [{
                            scaleLabel: {
                                display: false,
                                labelString: "Temperature"
                            }
                         }],
                        xAxes: [{
                            scaleLabel: {
                                display: false,
                                labelString: "Hours "
                            }
                        }]
                    },
                }
            });
        <?php } ?>
    <?php endif; ?>

</script>
<script type="text/javascript" src="https://bernii.github.io/gauge.js/dist/gauge.min.js" ></script>
<script type="text/javascript">
    function getRandomColorGauge() {
        const colorsArray = ["#30B32D","#FFDD00","#F03E3E","#0074CC","#eb09d1","#09cdeb"];
        const random = Math.floor(Math.random() * colorsArray.length);
        return colorsArray[random];
    }
    <?php if(!empty($gaugeList)) : ?>
        <?php foreach ($gaugeList as $key => $row) { ?>
            <?php if(!empty($row['val']) && $row['val'] > 0 ) : ?>
            var ids = "gauge_chart_<?=$key?>";
            var val = parseFloat("<?=(!empty($row['val']) ? $row['val'] : 0);?>");
            var min_val = parseFloat("<?=(!empty($row['min_val']) ? $row['min_val'] : 0);?>");
            var max_val = parseFloat("<?=(!empty($row['max_val']) ? $row['max_val'] : 0);?>");
            var active_color = "";
            if(val >= min_val && val <= max_val){
                active_color = "#42f560";
            }else{
                active_color = "#F03E3E";
            }
            // var max_val =  (val + ((val*20)/100));
            var random_color = getRandomColorGauge();
            var opts = {
                    angle: 0, // The span of the gauge arc
                    lineWidth: 0.2, // The line thickness
                    radiusScale: 1, // Relative radius
                    pointer: {
                        length: 0.55, // // Relative to gauge radius
                        strokeWidth: 0.049, // The thickness
                        color: '#000000' // Fill color
                    },
                    limitMax: false,     // If false, max value increases automatically if value > maxValue
                    limitMin: false,     // If true, the min value of the gauge will be fixed
                    colorStart: '#f56358',   // Colors
                    colorStop: active_color,    // just experiment with them
                    strokeColor: '#E0E0E0',  // to see which ones work best for you
                    generateGradient: true,
                    highDpiSupport: true,     // High resolution support
                      // renderTicks is Optional
                    renderTicks: {
                        divisions: 7,
                        divWidth: 1.5,
                        divLength: 0.88,
                        divColor: '#333333',
                        subDivisions: 6,
                        subLength: 0.42,
                        subWidth: 1.3,
                        subColor: '#666666'
                    },
                    staticLabels: {
                        font: "16px sans-serif",  // Specifies font
                        labels: [min_val, val, max_val],  // Print labels at these values
                        color: "#000000",  // Optional: Label text color
                        fractionDigits: 0  // Optional: Numerical precision. 0=round off.
                    },

                  
                };
                var target = document.getElementById(ids); // your canvas element
                var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                gauge.maxValue = max_val; // set max gauge value
                gauge.setMinValue(min_val);  // Prefer setter over gauge.minValue = 0
                gauge.animationSpeed = 45; // set animation speed (32 is default value)
                gauge.set(val); // set actual value
            <?php endif;?>
        <?php } ?>
    <?php endif;?>
</script>
<script type="text/javascript">
<?php if(!empty($groupLabel)) : ?>
    <?php foreach ($groupLabel as $gkey => $grow) { ?>
        <?php if(!empty($grow->gaugeList)) : ?>
            <?php foreach ($grow->gaugeList as $key => $row) : ?>
                <?php if(!empty($row['val']) && $row['val'] > 0 ) : ?>
                var ids = "gauge_chart_new_<?=$key?>_<?=$grow->group_id;?>";
                var val = parseFloat("<?=(!empty($row['val']) ? $row['val'] : 0);?>");
                var min_val = parseFloat("<?=(!empty($row['min_val']) ? $row['min_val'] : 0);?>");

                var max_val = parseFloat("<?=(!empty($row['max_val']) ? $row['max_val'] : 0);?>");
                var active_color = "";
                if(val >= min_val && val <= max_val){
                    active_color = "#42f560";
                }else{
                    active_color = "#F03E3E";
                }
                // console.log(val);
                var random_color = getRandomColorGauge();
                var opts = {
                    angle: 0, // The span of the gauge arc
                    lineWidth: 0.2, // The line thickness
                    radiusScale: 1, // Relative radius
                    pointer: {
                        length: 0.55, // // Relative to gauge radius
                        strokeWidth: 0.049, // The thickness
                        color: '#000000' // Fill color
                    },
                    limitMax: false,     // If false, max value increases automatically if value > maxValue
                    limitMin: false,     // If true, the min value of the gauge will be fixed
                    colorStart: '#f56358',   // Colors
                    colorStop: active_color,    // just experiment with them
                    strokeColor: '#E0E0E0',  // to see which ones work best for you
                    generateGradient: true,
                    highDpiSupport: true,     // High resolution support
                      // renderTicks is Optional
                    renderTicks: {
                        divisions: 7,
                        divWidth: 1.5,
                        divLength: 0.88,
                        divColor: '#333333',
                        subDivisions: 6,
                        subLength: 0.42,
                        subWidth: 1.3,
                        subColor: '#666666'
                    },
                    staticLabels: {
                        font: "16px sans-serif",  // Specifies font
                        labels: [min_val, val, max_val],  // Print labels at these values
                        color: "#000000",  // Optional: Label text color
                        fractionDigits: 0  // Optional: Numerical precision. 0=round off.
                    },

                  
                };
                var target = document.getElementById(ids); // your canvas element
                var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                gauge.maxValue = max_val; // set max gauge value
                gauge.setMinValue(min_val);  // Prefer setter over gauge.minValue = 0
                gauge.animationSpeed = 32; // set animation speed (32 is default value)
                gauge.set(val); // set actual value
                // console.log(val);
                <?php endif;?>
            <?php endforeach; ?>
        <?php endif;?>
        <?php if(!empty($grow->chartList)) : ?>
            <?php foreach ($grow->chartList as $g_key => $g_row) : ?>

                var canvas_ids = "graph_trend_<?=$g_key;?>_<?=$grow->group_id;?>";
                var graph_titale = "<?=$g_row['graph_label'];?>";
                <?php if($g_row['graph_type'] == 'graph2') { ?>
                    var graph_type = "<?=$g_row['graph_trend_second_type'];?>";
                <?php }else{ ?>
                    var graph_type = "<?=$g_row['graph_trend_type'];?>";
                <?php }?>
                // var graph_type = 'bar';
                <?php if($g_row['type'] == 'single') : ?>
                    var x_arr = [];
                    var lab_xaxix = [];
                    var data_y = [];
                    var dataset_arr = [];
                    var lables_x = "<?=$g_row['label'];?>";

                    <?php foreach ($g_row['data'] as $key => $d_row) { ?>
                        data_y.push("<?=$d_row->tdata;?>");
                        lab_xaxix.push("<?=$d_row->x_axis;?>");
                       /* lab_xaxix.push("<?=date("H:i",strtotime($d_row->created_at));?>");*/
                    <?php } ?>
                    var back_ground_color = getRandomColor();
                    var border_color = getRandomBorderColor(back_ground_color);
                    var data_obj = {
                        label : lables_x,
                        backgroundColor: back_ground_color,
                        borderColor: border_color,
                        borderWidth: 1,
                        data : data_y,
                        fill: false
                    };
                    dataset_arr.push(data_obj);
                    <?php if(!empty($g_row['analog_limit'])) : ?>
                        var arrayLength = lab_xaxix.length;
                        <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                            var data_y = [];
                            var lables_x = "<?=$row['label'];?>";
                            for (var i = 0; i < arrayLength; i++) {
                                data_y.push("<?=$row['value'];?>");
                            } 
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                        <?php } ?>
                    <?php endif;?>
                    <?php if(!empty($g_row['analoglimit'])) : ?>
                        <?php foreach ($g_row['analoglimit'] as $key => $row) { ?>
                            var data_y = [];
                            var lables_x = "<?=$row['label'];?>";
                            <?php foreach ($row['value'] as $key => $d_row) { ?>
                                data_y.push("<?=$d_row;?>");
                            <?php } ?>
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                        <?php } ?>
                    <?php endif;?>
                    // alert('single');
                    new Chart(document.getElementById(canvas_ids), {
                        type: graph_type,
                        data: {
                            labels: lab_xaxix,
                            datasets: dataset_arr,
                        },
                        options: {
                            title: {
                                display: false,
                                text: graph_titale
                            },
                            plugins: {
                                labels: false
                            },
                            // plugins: {
                            //     legend: {
                            //         labels: {
                            //             font: {
                            //                 size: 14
                            //             }
                            //         }
                            //     }
                            // },
                            // scales: {
                            //     yAxes: [{
                            //         scaleLabel: {
                            //             display: false,
                            //             labelString: "Temperature"
                            //         }
                            //      }],
                            //     xAxes: [{
                            //         scaleLabel: {
                            //             display: false,
                            //             labelString: "Hours "
                            //         }
                            //     }]
                            // },
                        }
                    });
                <?php else : ?>
                    <?php if($g_row['type'] == 'multiple' && !empty($g_row['dataArray'])) : ?>
                        var dataset_arr2 = [];
                        var x_arr = [];
                        var lables_h = [];
                        var i_countar = 0;
                        <?php foreach ($g_row['dataArray'] as $key => $row) { ?>
                            var k_counter = 0;
                            var lables_xt = "<?=$row['label'];?>";
                            x_arr.push("<?=$row['label'];?>");
                            var data_yy = [];

                            <?php foreach ($row['data'] as $key => $d_row) { ?>
                                k_counter++;
                                data_yy.push("<?=$d_row->tdata;?>");
                                if(i_countar == 0){
                                    lables_h.push("<?=$d_row->x_axis;?>");
                                    // lables_h.push("<?=$d_row->shift_hour;?>");
                                }
                            <?php } ?>
                            i_countar++;
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);

                        <?php } ?>
                        <?php if(!empty($g_row['analog_limit'])) : ?>
                            var arrayLength = lables_h.length;

                            <?php foreach ($g_row['analog_limit'] as $key => $row) { ?>
                                var data_yy = [];
                                var lables_xt = "<?=$row['label'];?>";
                                for (var i = 0; i < arrayLength; i++) {
                                    data_yy.push("<?=$row['value'];?>");
                                } 
                                var back_ground_color = getRandomColor();
                                var border_color = getRandomBorderColor(back_ground_color);
                                var data_obj_t = {
                                    label : lables_xt,
                                    backgroundColor: back_ground_color,
                                    borderColor: border_color,
                                    borderWidth: 1,
                                    data : data_yy,
                                    fill: false
                                };
                                dataset_arr2.push(data_obj_t);
                            <?php } ?>
                        <?php endif;?>
                        // alert('multiple');
                        // console.log(dataset_arr2);
                        new Chart(document.getElementById(canvas_ids), {
                            type: graph_type,
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                plugins: {
                                    labels: false
                                },
                                // plugins: {
                                //     legend: {
                                //         labels: {
                                //             font: {
                                //                 size: 14
                                //             }
                                //         }
                                //     }
                                // },
                                // scales: {
                                //     yAxes: [{
                                //         scaleLabel: {
                                //             display: false,
                                //             labelString: "Temperature"
                                //         }
                                //      }],
                                //     xAxes: [{
                                //         scaleLabel: {
                                //             display: false,
                                //             labelString: "Hours "
                                //         }
                                //     }]
                                // },
                            }
                        });

                    <?php endif;?>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php if(!empty($grow->group_chart)) : ?>
            <?php foreach ($grow->group_chart as $c_key => $c_row) : ?>
                var canvas_ids = "graph_group_trend_<?=$c_key;?>_<?=$grow->group_id;?>";
                var graph_titale = "<?=$c_row['graph_label'];?>";
                <?php if(!empty($c_row['dataArray'])) : ?>
                    var dataset_arr2 = [];
                    var x_arr = [];
                    var lables_h = [];
                    var i_countar = 0;
                    var total_tags = "<?=count($c_row['dataArray']);?>";
                    <?php foreach ($c_row['dataArray'] as $key => $row) { ?>
                        var k_counter = 0;
                        var lables_xt = "<?=$row['label'];?>";
                        x_arr.push("<?=$row['label'];?>");
                        var data_yy = [];

                        <?php foreach ($row['data'] as $key => $d_row) { ?>
                            k_counter++;
                            data_yy.push("<?=$d_row->tdata;?>");
                            if(i_countar == 0){
                                lables_h.push("<?=$d_row->x_axis;?>");
                            }
                        <?php } ?>
                        i_countar++;
                        var yaxisIds = 'y'+i_countar;
                        var back_ground_color = getRandomColor();
                        var border_color = getRandomBorderColor(back_ground_color);
                        if(total_tags >= 2){
                            if(i_countar > 2){
                                var yaxixs_val = "y1";
                            }else{
                                var yaxixs_val = yaxisIds;
                            }
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                yAxisID: yaxixs_val,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }else{
                            var data_obj_t = {
                                label : lables_xt,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_yy,
                                fill: false
                            };
                            dataset_arr2.push(data_obj_t);
                        }
                    <?php } ?>
                    if(total_tags >= 2){
                        new Chart(document.getElementById(canvas_ids), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                plugins: {
                                    labels: false
                                },
                                scales: {
                                    yAxes: [{
                                        id: 'y1',
                                        type: 'linear',
                                        position: 'left',
                                    }, {
                                        id: 'y2',
                                        type: 'linear',
                                        position: 'right',
                                    }]
                                }
                            }
                        });
                    }else{
                         new Chart(document.getElementById(canvas_ids), {
                            type: 'line',
                            data: {
                                labels: lables_h,
                                datasets: dataset_arr2,
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: false,
                                    text: graph_titale
                                },
                                plugins: {
                                    labels: false
                                },
                                scales: {
                                    yAxes: [{
                                        scaleLabel: {
                                            display: false,
                                            labelString: "Temperature"
                                        }
                                     }],
                                    xAxes: [{
                                        scaleLabel: {
                                            display: false,
                                            labelString: "Hours "
                                        }
                                    }]
                                },
                            }
                        });
                    }
                       
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php } ?>
<?php endif;?>
</script>
<script type="text/javascript">
    <?php if(!empty($piearray)) { ?>
        var label_arr = [];
        var score_arr = [];
        <?php foreach ($piearray as $key => $value) { ?>
            label_arr.push("<?=$value['label']?>");
            score_arr.push("<?=$value['data_total']?>");
        <?php  } ?>
        new Chart(document.getElementById("losses_graph"), {
            type: 'pie',
            data: {
              labels: label_arr,
              datasets: [{
                label: "losses counter",
                backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                data: score_arr
              }]
            },
            options: {
              title: {
                display: false,
                text: ''
              }
            }
        });
    <?php }else{ ?>
        $("#error_losses_graph").show();
    <?php } ?>
</script>
<script type="text/javascript">
    var pageLoaded = 0;
    $(document).ready(function(){
        setTimeout(function () {
            pageLoaded++; 
        }, 3000);
    });
    function functionDateFiltertemp(graphArray,graph_ids_index = "",resource_id = 0,label_id = 0,dataType = "",graph_default = ""){
        if(pageLoaded == 0){
            return false;
        }
        // return false;
        var graph_ids = "graph_trend_"+graph_ids_index;

        var box_ids = "box_"+graph_ids_index;
        var type_ids = "#graph_type_"+graph_ids_index;
        var filter_date = $(graphArray).val();
        var graph_type_temp = $(type_ids).find("option:selected").val();
        var graph_type = (graph_type_temp && graph_type_temp != 'undefined' ? graph_type_temp : 'line');
        $("canvas#"+graph_ids).remove();
        $.ajax({
            type:'GET',
            url:site_url+"admin/DashboardController/filterDashboarGraph",
            data:{resource_id:resource_id,label_id:label_id,dataType:dataType,graph_default:graph_default,filter_date:filter_date,graph_type:graph_type},
            global: false,
            success:function(dataRespons){
                // alert(graph_ids);
                
                // return false;
                var graphData = JSON.parse(dataRespons);
                // console.log(graphData);
                if(typeof graphData !== 'undefined' && graphData != null){
                    $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="296px" height="172px"></canvas>');
                    // $("div#"+box_ids).append('<canvas id="'+graph_ids+'" width="600px" height="350px"></canvas>');
                    $.each(graphData, function(key, value) {

                        var graph_titale = value['graph_label']
                        var lables_h = [];
                        if(value['type'] == 'single'){
                            var x_arr = [];
                            var lab_xaxix = [];
                            var data_y = [];
                            var dataset_arr = [];
                            var lables_x = value['label'];
                            var dataobj=  value['data'];
                            for (let x in dataobj) {
                                data_y.push(dataobj[x].tdata);
                                var mydate = new Date(dataobj[x].created_at);
                                var hour = mydate.getHours();
                                var minutes = mydate.getMinutes();
                                // lab_xaxix.push(hour+":"+minutes);
                                lab_xaxix.push(dataobj[x].x_axis);
                            }
                            var back_ground_color = getRandomColor();
                            var border_color = getRandomBorderColor(back_ground_color);
                            var data_obj = {
                                label : lables_x,
                                backgroundColor: back_ground_color,
                                borderColor: border_color,
                                borderWidth: 1,
                                data : data_y,
                                fill: false
                            };
                            dataset_arr.push(data_obj);
                            if(value['analog_limit']){
                                var arrayLength = lab_xaxix.length;
                                $.each(value['analog_limit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    for (var i = 0; i <= arrayLength; i++) {
                                        data_y.push(anvalue['value']);
                                    } 
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        // type: "line",
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(value['analoglimit']){
                                $.each(value['analoglimit'], function(ankey, anvalue) {
                                    var data_y = [];
                                    var lables_x = anvalue['label'];
                                    var dataobj=  anvalue['value'];
                                    for (let x in dataobj) {
                                        data_y.push(dataobj[x]);
                                    }
                                    var back_ground_color = getRandomColor();
                                    var border_color = getRandomBorderColor(back_ground_color);
                                    var data_obj = {
                                        label : lables_x,
                                        backgroundColor: back_ground_color,
                                        borderColor: border_color,
                                        borderWidth: 1,
                                        data : data_y,
                                        fill: false
                                    };
                                    dataset_arr.push(data_obj);
                                });
                            }
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'bar',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            labels: false
                                        },
                                        title: {
                                            display: true,
                                            text: graph_titale
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                            
                            if(graph_type == 'line'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'line',
                                    data: {
                                        labels: lab_xaxix,
                                        datasets: dataset_arr,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            labels: false
                                        },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                        }else{
                            var dataset_arr2 = [];
                            var x_arr = [];
                            var i_countar = 0;
                            var dataobj=  value['dataArray'];
                            for (let x in dataobj) {
                                var k_counter = 0;
                                var lables_xt = dataobj[x].label;
                                x_arr.push(dataobj[x].label);
                                var data_yy = [];
                                var rowData = dataobj[x].data;
                                for(let y in rowData){
                                    k_counter++;
                                    data_yy.push(rowData[y].tdata);
                                    if(i_countar == 0){
                                        // lables_h.push(rowData[y].shift_hour);
                                        lables_h.push(rowData[y].x_axis);
                                    }
                                }
                                i_countar++;
                                // console.log(lables_h);
                                var back_ground_color = getRandomColor();
                                var border_color = getRandomBorderColor(back_ground_color);
                                var data_obj_t = {
                                    label : lables_xt,
                                    backgroundColor: back_ground_color,
                                    borderColor: border_color,
                                    borderWidth: 1,
                                    data : data_yy,
                                    fill: false
                                };
                                dataset_arr2.push(data_obj_t);
                                
                            }
                                if(value['analog_limit']){
                                    var arrayLength = lables_h.length;
                                    
                                    $.each(value['analog_limit'], function(ankey, anvalue) {
                                        // console.log(anvalue);
                                        var data_yy = [];
                                        var lables_xt = anvalue.label;
                                        for (var i = 0; i < arrayLength; i++) {
                                            data_yy.push(anvalue.value);
                                        } 
                                        var back_ground_color = getRandomColor();
                                        var border_color = getRandomBorderColor(back_ground_color);
                                        var data_obj_t = {
                                            label : lables_xt,
                                            backgroundColor: back_ground_color,
                                            borderColor: border_color,
                                            borderWidth: 1,
                                            data : data_yy,
                                            fill: false
                                        };
                                        dataset_arr2.push(data_obj_t);
                                    });
                                }
                           
                            // console.log(lables_h);
                            if(graph_type == 'line'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'line',
                                    data: {
                                        labels: lables_h,
                                        datasets: dataset_arr2,
                                    },
                                    options: {
                                        // legend: { display: false },
                                        plugins: {
                                            labels: false
                                        },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                            if(graph_type == 'bar'){
                                new Chart(document.getElementById(graph_ids), {
                                    type: 'bar',
                                    data: {
                                        labels: lables_h,
                                        datasets: dataset_arr2
                                    },
                                    options: {
                                        // legend: { display: false },
                                        title: {
                                            display: false,
                                            text: graph_titale
                                        },
                                        plugins: {
                                            labels: false
                                        },
                                        scales: {
                                            yAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Temperature"
                                                }
                                             }],
                                            xAxes: [{
                                                scaleLabel: {
                                                    display: false,
                                                    labelString: "Hours "
                                                }
                                            }]
                                        },
                                    }
                                });
                            }
                        }
                    });
                }
            }
        });
    }
</script>
<!-- Combined graph  -->
<script type="text/javascript">
<?php if(!empty($combined_graph)) : ?>
    <?php foreach ($combined_graph as $cob_key => $cob_row) : ?>
        var canvas_ids = "combined_graph_<?=$cob_key;?>";
        var graph_titale = "<?=$cob_row->graph_title;?>";
            var x_arr = [];
            var lab_xaxix = [];
            var data_y = [];
            var dataset_arr = [];
            var lables_x = "<?=$cob_row->data_list['tag_label'];?>";

            <?php foreach ($cob_row->data_list['tag_data'] as $key => $d_row) { ?>
                data_y.push("<?=$d_row->tag_data;?>");
                lab_xaxix.push("<?=$d_row->shift_hour;?>");
            <?php } ?>
            var background_color = randomColorNew('<?=$cob_key;?>');
            var data_obj = {
                label : lables_x,
                backgroundColor: background_color,
                borderColor: background_color,
                borderWidth: 1,
                data : data_y,
                fill: false
            };
            dataset_arr.push(data_obj);
            new Chart(document.getElementById(canvas_ids), {
                type: graph_type,
                data: {
                    labels: lab_xaxix,
                    datasets: dataset_arr,
                },
                options: {
                    title: {
                        display: false,
                        text: graph_titale
                    },
                    plugins: {
                        labels: false
                    }
                }
            });
    <?php endforeach; ?>
<?php endif;?>
</script>
<!-- end Combined graph -->