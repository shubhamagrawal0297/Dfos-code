<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
      <?php if(empty($module_data) || $active_module->module_dashboard_status == 1){ ?>
        <style type="text/css">
          div#active_div{
            display: none;
          }
        </style>
        <div class="col-md-12 row"> Coming Soon...</div>
      <?php } ?>

<style type="text/css">
	.green_color{
		background-color: green;
		color: white;
	}
	.red_color{
		background-color: red;
		color: white;
	}
</style>

<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">

<style type="text/css">
  .tabs-style-bar nav{
    background: none !important;
  }
  .tabs-style-bar nav ul li a {
    margin: 0 2px;
    padding-left: 10px;
    padding-right: 10px;
    line-height: 30px;
    border-radius: 4px;
    box-shadow: 2px 2px 4px 1px #ccc;
  }
  .tabs nav ul li{
    margin-top: 8px !important;
    flex: 0 !important;
    /*min-width: 14%;*/
    margin-right: 10px;
  }
  .tabs nav ul{
    justify-content: inherit !important;
  }
  .tabs-style-bar nav ul li a span{
    font-weight: 400;
  }
  .tabs-style-bar nav ul li a{
    text-decoration: none;
  }
  .content-wrap section{ max-width: 100%; }
  .tabs nav ul{
    width:100%;
    margin: 0;
    margin-left: 10px;
  }
  .tabs nav ul li{
    flex: 0 !important;
    /*min-width: 14%;*/
  }
</style>

<div id="active_div" class="m-content" style="padding: 0px  !important">
  <div class="row">
    <div class="col-md-12">
       	<?php 
        if($module_data && count($module_data) > 0){?>
          <div class="">

            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
              <div class="tabs tabs-style-bar">
                <nav>
                  <ul><?php
                  foreach ($module_data as $tkey => $tvalue) {?>
                    <li><a href="#section-bar-<?=$tkey+1?>" class="icon icon-box">
                      <span><?= $tvalue->title?></span>
                    </a>
                    </li><?php
                  }
                  ?>
                  
                </ul>
              </nav>
              <div class="content-wrap">
                <?php
                foreach ($module_data as $key => $value) {?>
                  <section id="section-bar-1">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="m-portlet m-portlet--mobile">
                          <iframe frameborder=0 src="<?=$value->url;?>" style="width: 100%;height: <?=$value->height;?>px;overflow-x: scroll;"></iframe>                                                    
                        </div>
                      </div>
                    </div>
                    </section><?php
                  }
                  ?>
                  
                </div>
              </div>
            </div>

          </div>
        <?php }else{?>
          <!-- <div class="col-md-12 row"> Coming Soon...</div> -->

          <div class="col-md-12 mt-3">
            <div class="card-box" align="center">
              <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-3   ">
                  <div class="card-box" style="background-color:#FF860D;padding:20px;  border-radius:10px;">
                     <div class="bg-icon float-left"> <i class="flaticon-folder-2" style="color:#fff; font-size:2rem;"></i> 
                     </div>
                     <div class="text-right">
                        <a target="_blank" href="<?= site_url();?>admin/dashboard/material/report" style="text-decoration:none; font-size:16px; color:#fff;"> <span>Total Material</span>
                        </a>
                        <br>
                        <span style="color:#FFF; font-size:24px;"><?php echo count($material_list); ?></span> 
                     </div>
                  </div>
                </div>

                <?php 
                if(count($dataMaterialTypes) > 0){
                  foreach ($dataMaterialTypes as $key => $mvalue) {?>
                    <div class="col-sm-12 col-md-12 col-lg-3   ">
                      <div class="card-box" style="background-color:#FF860D;padding:20px;  border-radius:10px;">
                         <div class="bg-icon float-left"> <i class="flaticon-folder-2" style="color:#fff; font-size:2rem;"></i> 
                         </div>
                         <div class="text-right">
                            <a href="<?= site_url();?>admin/dashboard/material/report?material_type=<?= $mvalue->materialtype_id?>" target="_blank" style="text-decoration:none; font-size:16px; color:#fff;"> <span><?= $mvalue->material_type?></span>
                            </a>
                            <br>
                            <span style="color:#FFF; font-size:24px;"><?= $mvalue->count; ?></span> 
                         </div>
                      </div>
                    </div><?php
                  }
                }?>
                

              </div>
            </div>
          </div>

          <div class="col-md-12 mt-4">
            <div class="m-portlet m-portlet--mobile">
              <div class="m-portlet__body">

                <?php //echo '<pre>'; print_r($dataConsumed); echo json_encode($dataSpare); print_r($material_list);?>
                <div class="row">
                  <div class="col-xl-6">
                    <div class="m-portlet m-portlet--bordered-semi m-portlet--full-height" style="background-color: #F3F6F9;border-radius: 10px;box-shadow: none;">
                      <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                          <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                              <i class="fa fa-calendar" style="font-size: 16px;"></i>&nbsp;&nbsp;Monthly Consumption
                            </h3>
                            <div id="filterMaterial" style="position: absolute; right: 25px; top: 20px; width: 300px;">
                              <select name="material" class="filterMaterial form-control">
                                <!-- <option value="">Select Material</option> -->
                                <?php
                                $c = 0;
                                foreach ($material_list as $key => $value) {
                                    $data = $this->MaterialModel->totalConsumeQuantityMonthWise(array("material_id"=>$value->material_id));
                                    
                                    if(count($data) > 0){ ?>
                                      <option value="<?= $value->material_id?>" <?= ($c == 0) ? 'Selected' : ''; ?>><?= $value->material_name;?></option> <?php 
                                      $c++;
                                    }
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="m-portlet__body">
                        <div class="m-widget4">
                          <div class="m-portlet-fit--sides m--margin-top-10 m--margin-top-20" style="height:260px;">
                            <div class="section-data">
                              <div id="consumedChart" style="height: 300px;">
                                <?php if(!$dataConsumed) { echo '<div style="text-align:center;"><strong>Record not found</strong></div>'; }?>
                              </div>

                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-6">
                    <div class="m-portlet m-portlet--bordered-semi m-portlet--full-height" style="background-color: #F3F6F9;border-radius: 10px;box-shadow: none;">
                      <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                          <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                              <i class="fa fa-calendar" style="font-size: 16px;"></i>&nbsp;&nbsp;Monthly Spare Cost
                            </h3>
                            <div id="filterMaterialSpare" style="position: absolute; right: 25px; top: 20px; width: 300px;">
                              <select name="materialSpare" class="filterMaterialSpare form-control">
                                <!-- <option value="">Select Material</option> -->
                                <?php
                                $s = 0;
                                foreach ($material_list as $key => $value) { 
                                    $data = $this->MaterialModel->totalSpareCostMonthWise(array("material_id"=>$value->material_id));
                                    if(count($data) > 0){?>
                                      <option value="<?= $value->material_id?>" <?= ($s == 0) ? 'Selected' : ''; ?>><?= $value->material_name;?></option> <?php 
                                        $s++;
                                    }
                                }
                                ?>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="m-portlet__body">
                        <div class="m-widget4">
                          <div class="m-portlet-fit--sides m--margin-top-10 m--margin-top-20" style="height:260px;">
                            <div class="section-data">
                              <div id="spareChart" style="height: 300px;">
                                <?php if(!$dataSpare) { echo '<div style="text-align:center;"><strong>Record not found</strong></div>'; }?>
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
          </div>


        <?php } ?>
    </div>
  </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>

<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>
<script>
(function() {

  [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
    new CBPFWTabs( el );
  });

})();
</script>

<script type="text/javascript">
	$('#html_table').dataTable( {
	    order: [],
	    dom: 'lBfrtip',
	    "paging": false,
	    "scrollX": true,
	});

  function dashboardChart(jsonData){
    new Morris.Bar({
            element: 'consumedChart',
            data: jsonData,
            xkey: 'm',
            ykeys: ['count'], //['a'],
            labels: ['Counts: '],
            hideHover: 'auto',
            resize: true,
            redraw: true
        });
  }

  function dashboardSpareChart(jsonData){
    new Morris.Bar({
            element: 'spareChart',
            data: jsonData,
            xkey: 'm',
            ykeys: ['count'], //['a'],
            labels: ['Counts: '],
            hideHover: 'auto',
            resize: true,
            redraw: true
        });
  }

  jQuery(document).ready(function() {
      //Consume
      var material_id = $('.filterMaterial').val();
      if(material_id){
        var data_res = ajaxCall(material_id);
        if(data_res.length > 0){
          var json_new = data_res;
          dashboardChart(json_new);  
        } else {
          $('#consumedChart').html('<div style="text-align:center;"><strong>Record not found</strong></div>');
        }  
      } else {
        $('#consumedChart').html('<div style="text-align:center;"><strong>Record not found</strong></div>');
      } 
      

      //Spare
      var spare_material_id = $('.filterMaterialSpare').val();
      if(spare_material_id){
        var data_res_spare = ajaxCallSpare(spare_material_id);
        if(data_res_spare.length > 0){
          var json_new_spare = data_res_spare;
          dashboardSpareChart(json_new_spare);
        } else {
          $('#spareChart').html('<div style="text-align:center;"><strong>Record not found</strong></div>');
        }  
      } else {
        $('#spareChart').html('<div style="text-align:center;"><strong>Record not found</strong></div>');
      }
      

  });

  $(document).on('change', '.filterMaterial', function(){
    var material_id = $(this).val();
    $('#consumedChart').empty();
    var data_res = ajaxCall(material_id);
    if(data_res.length > 0){
      var json_new = data_res;
      dashboardChart(json_new);  
    } else {
      $('#consumedChart').html('<div style="text-align:center;"><strong>Record not found</strong></div>');
    }
    
  });

  $(document).on('change', '.filterMaterialSpare', function(){
    var material_id = $(this).val();
    $('#spareChart').empty();
    var data_res = ajaxCallSpare(material_id);
    if(data_res.length > 0){
      var json_new = data_res;
      dashboardSpareChart(json_new);
    } else {
      $('#spareChart').html('<div style="text-align:center;"><strong>Record not found</strong></div>');
    }

  });

  function ajaxCall(data)
  {
    var data;
    $.ajax({
      url : site_url+"admin/material/DashboardMaterialController/dashboardMaterialFilterNew",
      type : 'GET',
      data : {material_id:data},
      cache: false,
      async:false,
      timeout: 20000,
      beforeSend:function(){
        $("#loading_ajax").show();
      },
      success : function(data_res) {
        data = JSON.parse(data_res);
        $("#loading_ajax").hide();
      }
    });
    return data;
  }

  function ajaxCallSpare(data)
  {
    var data;
    $.ajax({
      url : site_url+"admin/material/DashboardMaterialController/dashboardMaterialFilterSpare",
      type : 'GET',
      data : {material_id:data},
      cache: false,
      async:false,
      timeout: 20000,
      beforeSend:function(){
        $("#loading_ajax").show();
      },
      success : function(data_res) {
        data = JSON.parse(data_res);
        $("#loading_ajax").hide();
      }
    });
    return data;
  }
</script>
