<?php 
$tab = $this->input->get("tab");
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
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
        min-width: 25%;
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

    /****  RIBBON DESIGN CSS  ****/
    .ribbon {
        width: 90px;
        height: 90px;
        overflow: hidden;
        position: absolute;
    }
    .ribbon::before, .ribbon::after {
        position: absolute;
        content: '';
        display: block;
        border: 5px solid #2980b9;
    }
    .ribbon span {
        position: absolute;
        display: block;
        width: 140px;
        padding: 5px 0;
        background-color: #3498db;
        color: #fff;
        font: 700 15px/1 sans-serif;
        text-shadow: 0 1px 1px rgba(0,0,0,.2);
        text-transform: capitalize;
        text-align: center;
    }

    /* top right*/
    .ribbon-top-right {
        top: -10px;
    }
    .ribbon-top-right::before, .ribbon-top-right::after {
        border-top-color: transparent;
        border-right-color: transparent;
    }
    .ribbon-top-right::before {
        top: 0;
        left: 10px;
    }
    .ribbon-top-right::after {
        bottom: 10px;
        right: -2px;
    }
    .ribbon-top-right span {
        left: -10px;
        top: 20px;
        transform: rotate(45deg);
    }
    div.wec-text{
        border: 1px solid #f7f7f7;
        border-radius: 10px;
        background-color: #f7f7f7;
        padding: 10px;
        margin-left: auto;
        margin-right: auto;
    }

    /*** END RIBBON DESIGN CSS ***/
    .section-data{
        padding-left: 10px;
        padding-right: 10px;
        text-align: center;
    }

    .fc-time-grid-container, thead.fc-head, td.fc-axis {
        display: none; 
    }
    .fc-toolbar.fc-header-toolbar{ 
        display: none; 
    }
    .fc-unthemed td.fc-today, .fc-unthemed td.fc-today, .fc-unthemed .fc-divider, .fc-unthemed .fc-row, .fc-unthemed td{ 
        background-color: transparent !important; 
        border: none; 
        border-color: transparent !important; 
    }

    .taskList ul{
        text-align: left; 
        padding: 0 15px; 
    }
    .taskList ul li{ 
        list-style: none; 
        display: inline-block; 
        width: 100%; 
    }
    .taskDetail{ 
        float: left; 
    }
    .taskDetail p{ 
        text-align: left; 
        padding: 0; 
    }
    .taskStatus{ 
        float: right; 
        width: 70px; 
        text-align: center; 
        padding: 2px 5px; 
        border-radius: 4px; 
        color: #fff; 
    }
    .fc-unthemed .fc-event .fc-content{ 
        padding: 5px 25px; 
        line-height: 20px; 
    }

    .content-wrap section{ 
        max-width: 100% !important; 
        background-color: #fff; 
        padding: 0 !important;
        text-align: left !important;
    }
    .m-portlet.m-portlet--mobile {
        box-shadow: none;
    }
    .resetFilter{ 
        float: left; 
        margin-bottom: 10px; 
    }
    #sample_1 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_1 > thead{
        font-size: 13px;
    }
    #sample_2 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_2 > thead{
        font-size: 13px;
    }
    #sample_3 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_3 > thead{
        font-size: 13px;
    }
    #sample_4 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_4 > thead{
        font-size: 13px;
    }
    .m-portlet{
        box-shadow: none;
    }
    .select2-selection__rendered{
        font-size: 13px;
    }
    .select2-container--open {
        z-index: 9999999
    }
    .select2-selection{ border-radius: 20px !important; }
    .select2-container{ width: 100% !important; border-radius: 20px;}
  .select2-selection{ border-radius: 20px !important; }
  .form-control{ border-radius: 20px; }
  .m-form.m-form--fit .m-form__content, .m-form.m-form--fit .m-form__heading, .m-form.m-form--fit .m-form__group{
    padding-left: 20px; padding-right: 0px;
  }
</style>

<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                <div class="tabs tabs-style-bar">
                    <nav>
                        <style type="text/css">
                            .tabs nav ul{
                                width:100%;
                                margin: 0;
                            }
                            .tabs nav ul li{
                                flex: 0 !important;
                                min-width: 25%;
                            }
                        </style>
                        <ul>
                            <li id="manlevel_li">
                                <a href="#section-bar-1" class="icon icon-display" style="margin-left: -3px;"><span>MAN</span></a>
                            </li>
                            <li id="machinelevel_li">
                                <a href="#section-bar-2" class="icon icon-display"><span>MACHINE</span></a>
                            </li>
                            <li id="materiallevel_li">
                                <a href="#section-bar-3" class="icon icon-display"><span>MATERIAL</span></a>
                            </li>
                            <li id="arealevel_li">
                                <a href="#section-bar-4" class="icon icon-display"><span>AREA</span></a>
                            </li>
                        </ul>
                    </nav>
                    <div class="content-wrap">
                        <section id="section-bar-1">
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                              <th>Name</th>
                                              <th>Email</th>
                                              <th>User Role</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($user_list as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value->firstname." ".$value->lastname;?></td>
                                                <td><?=$value->email;?></td>
                                                <td><?=$value->role;?></td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-2">
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body table-responsive">
                                    <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Controls</th>
                                                <th>Resource Name</th>
                                                <th>Resource Qrcode</th>
                                                <th>IOT Compatibility</th>
                                                <th>Addition info</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($machine_list as $key => $value) {
                                            ?>
                                            <tr>
                                                <td style="width: 280px;">
                                                    <?php $update_plant_id = isset($location_list_menu) ? "" : $value->plant_id; ?>
                                                    <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/location/list/<?=$update_plant_id;?>?location_id=<?=$value->location_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                                    <?php if($user_role !=5){ ?>
                                                    <!-- <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/location/delete/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                    <?php } ?>
                                                    <i class="fa fa-sitemap mapMachine control_icons ml-2" rel="<?=$value->location_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i> -->

                                                    <!-- Add By Ankit -->
                                                    <?php 
                                                        if($value->compatibility_status == 0){
                                                                $style = "style='display: none !important;'"; 
                                                        }else{
                                                                $style = ""; 
                                                        }   
                                                    ?>
                                                    <!-- End Add By Ankit -->

                                                    <!--<a class="btn action_btn" title="Resource Allocation" href="<?=site_url();?>admin/resource_allocation/list_map/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to Map Resource Allocation ?')"><i class="fa fa-tree" style="color: #000;"></i></a>-->
                      
                                                    <a class="btn action_btn" href="<?=site_url();?>admin/shift/create/list/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to create Shift ?')" title="Shift"><i class="fa fa-clock-o" style="color: #000;"></i></a>
                                                    
                                                    <a <?php echo $style; ?> class="btn action_btn" title="Parameter" href="<?=site_url();?>admin/resource_allocation/lists/<?=$value->location_id;?>" onclick="return confirm('Are you sure want to create parameter to resource ?')"><i class="fa fa-tag" style="color: #000;"></i></a>
                                                    
                                                    
                                                </td>
                                                <td><?=$value->location_name;?></td>
                                                <td>
                                                    <?php if($value->resource_qrcode) { ?>
                                                        <a href="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().QR_CODE_PATH."resources/".$value->resource_qrcode;?>" width="30"></a>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <input data-switch="true" class="location_compatibility make-switch" rel="<?=$value->location_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->compatibility_status) && $value->compatibility_status == 1){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
                                                    <br>
                                                    <?php 
                                                    /*if($value->compatibility_status == 0){
                                                        echo $table_name = ''; 
                                                    }else if($value->compatibility_status == 1){
                                                        echo $table_name = $value->plc_table_name; 
                                                    } */
                                                    ?> 
                                                </td>
                                                <td>
                                                    <a class="btn btn-success" href="<?=site_url();?>admin/location/additionalinfo/add?location_id=<?=$value->location_id;?>" style="text-decoration: none;color: white;">Add/Edit Info</a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- Model -->
                              <div class="modal fade" id="map-machinemodel" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog">
                                      <div class="modal-content">
                                        <div class="modal-header">
                                      <h5 class="modal-title">
                                        Map Machine
                                      </h5>
                                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">
                                          &times;
                                        </span>
                                      </button>
                                    </div>
                                    <div class="modal-body">
                                      <div class="machine-mapassigndiv">
                                        
                                      </div>
                                    </div>
                                      </div>
                                  </div>
                              </div>
                            <!-- end  -->
                        </section>
                        <section id="section-bar-3">
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_3" class="table-responsive table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Material</th>
                                                <th>Material Qrcode</th>
                                                <th>Material type</th>
                                                <th>Material Code</th>
                                                <th>Unit</th>
                                                <th>Initial Quantity</th>
                                                <th>Min Quantity</th>
                                                <th>Max Quantity</th>
                                                <th>Consumption</th>
                                                <th>Avg Consumption</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($material_list as $key => $value) {
                                            ?>
                                            <tr>
                                                <td><?=$value->material_name;?></td>
                                                <td>
                                                    <?php if($value->material_qrcode) { ?>
                                                    <a href="<?=site_url().QR_CODE_PATH."material/".$value->material_qrcode;?>" target="_blank" rel="noopener noreferrer"><img src="<?=site_url().QR_CODE_PATH."material/".$value->material_qrcode;?>" width="30"></a>
                                                    <?php } ?>
                                                </td>
                                                <td><?=$value->material_type;?></td>
                                                <td><?=$value->material_code;?></td>
                                                <td><?=$value->unit;?></td>
                                                <td><?=$value->initial_quantity;?></td>
                                                <td><?=$value->minimum_quantity;?></td>
                                                <td><?=$value->maximum_quantity;?></td>
                                                <td><?=$value->consumption;?></td>
                                                <td><?=$value->avg_consumption;?></td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-4">
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_4" class="table-bordered display nowrap" style="width:100%">
                                      <thead>
                                          <tr>
                                              <th>Area Name</th>
                                              <th>Plant Name</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          <?php foreach ($area_list as $key => $value) {
                                          ?>
                                          <tr>
                                              <td><?=$value->department_name;?></td>
                                              <td><?=$value->plant_name;?></td>
                                          </tr>
                                          <?php
                                              }
                                          ?>
                                      </tbody>
                                  </table>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script>
    (function() {
        [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
        new CBPFWTabs( el );
        });
    })();
    var tab = "<?=$tab;?>";
    if(tab && tab == 2){
        $('#section-bar-1').removeClass("content-current");
        $('#section-bar-2').removeClass("content-current");
        $('#section-bar-2').addClass("content-current");
        $('#manlevel_li').removeClass("tab-current");
        $('#materiallevel_li').removeClass("tab-current");
        $('#machinelevel_li').addClass("tab-current");
    }
    if(tab && tab == 3){
        $('#section-bar-1').removeClass("content-current");
        $('#section-bar-2').removeClass("content-current");
        $('#section-bar-3').addClass("content-current");
        $('#manlevel_li').removeClass("tab-current");
        $('#machinelevel_li').addClass("tab-current");
        $('#materiallevel_li').addClass("tab-current");
    }
    if(tab && tab == 4){
        $('#section-bar-1').removeClass("content-current");
        $('#section-bar-2').removeClass("content-current");
        $('#section-bar-3').removeClass("content-current");
        $('#section-bar-4').addClass("content-current");
        $('#manlevel_li').removeClass("tab-current");
        $('#machinelevel_li').removeClass("tab-current");
        $('#materiallevel_li').removeClass("tab-current");
        $('#arealevel_li').addClass("tab-current");
    }
    $(document).on('click', '#manlevel_li', function(){
        $('#section-bar-2').removeClass("content-current");
        $('#section-bar-3').removeClass("content-current");
        $('#section-bar-1').addClass("content-current");
        $('#machinelevel_li').removeClass("tab-current");
        $('#materiallevel_li').removeClass("tab-current");
        $('#manlevel_li').addClass("tab-current");
    });
    $(document).on('click', '#machinelevel_li', function(){
        $('#section-bar-2').addClass("content-current");
        $('#section-bar-1').removeClass("content-current");
        $('#section-bar-3').removeClass("content-current");
        $('#machinelevel_li').addClass("tab-current");
        $('#manlevel_li').removeClass("tab-current");
        $('#materiallevel_li').removeClass("tab-current");
    });
    $(document).on('click', '#materiallevel_li', function(){
        $('#section-bar-3').addClass("content-current");
        $('#section-bar-1').removeClass("content-current");
        $('#section-bar-2').removeClass("content-current");
        $('#materiallevel_li').addClass("tab-current");
        $('#manlevel_li').removeClass("tab-current");
        $('#machinelevel_li').removeClass("tab-current");
    });
    $(document).on('click', '#arealevel_li', function(){
        $('#section-bar-4').addClass("content-current");
        $('#section-bar-1').removeClass("content-current");
        $('#section-bar-2').removeClass("content-current");
        $('#section-bar-3').removeClass("content-current");
        $('#arealevel_li').addClass("tab-current");
        $('#manlevel_li').removeClass("tab-current");
        $('#machinelevel_li').removeClass("tab-current");
        $('#materiallevel_li').removeClass("tab-current");
    });
</script>

<script type="text/javascript">
    $('#user_modules').select2({
        placeholder:"Select Modules"
    });

    $('#sample_2').on('switchChange.bootstrapSwitch', '.location_compatibility', function(e, state) {
        
        var status = e.target.checked;
        var location_id = $(this).attr("rel");

        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';

        $.ajax({
            type: 'POST',
            url: site_url+'admin/settings/infra/infraSettings/LocationController/locationCompatibilityChange',
            data:{status:status,location_id:location_id,'csrf_token':csrf_token},   
            success:function(data){
              //window.location.href = site_url+'admin/digital/twin?machine=2';
              location.reload();
            }
        });
    });
    $("#sample_2").on("click", ".mapMachine", function(){
        var machine_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/settings/infra/infraSettings/LocationController/machineMapView',
            data:{machine_id:machine_id},   
            success:function(data){
              $(".machine-mapassigndiv").html(data);
                $('#map-machinemodel').modal('toggle');
            }
        });
    });

    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
    $('#sample_3').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
    $('#sample_4').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
</script>