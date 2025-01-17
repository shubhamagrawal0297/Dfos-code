<table id="sample_6" class="table-bordered display nowrap" style="width:100%">
  <thead>
      <tr>
          <th>Action</th>
          <th>Area Name</th>
          <th>Area Id</th>
          <th>Plant Name</th>
      </tr>
  </thead>
  <tbody>
      <?php
          foreach ($area_list as $key => $value) {

            $array_arg = array("department_id"=>$value->department_id);
            $area_resources = $this->DigitalTwinModel->digitaltwinAreaResources($array_arg);

      ?>
      <tr>
          <td>
            <i class="fa fa-sitemap control_icons mapArea ml-2"  style="font-size: 20px;cursor: pointer;color: black;" rel="<?=$value->department_id;?>" data-rel="<?=$value->department_name;?>"></i>
            &nbsp;&nbsp;
            
            <i class="fa fa-users control_icons mapApprover ml-2"  style="font-size: 20px;cursor: pointer;color: black;" rel="<?=$value->department_id;?>" data-rel="<?=$value->department_name;?>">

          </td>
          <td><?=$value->department_name;?></td>
          <td><?=$value->department_id;?></td>
          <td><?=$value->plant_name;?></td>
      </tr>
      <?php
          }
      ?>
  </tbody>
</table>
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/app/js/dashboard.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

    <script src="<?=site_url();?>assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
    <script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>
    
    <script src="<?=site_url();?>assets/js/serverJS/serverAjaxCall.js?<?=time();?>" type="text/javascript"></script>
    <?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">

  $('#sample_6').dataTable({
    dom: 'Bfrtip',
    order: [],
    "drawCallback": function( settings ) {
    },
    buttons: [
        {extend: 'excel', text: 'Export to Excel'}  //'excel'
    ],
    aoColumnDefs: [
      {
        bSortable: false,
        aTargets: [ -1 ]
      }
    ]
  });
</script>

<script type="text/javascript">
  $("#sample_6").on("click", ".mapArea", function(){
    var area_id = $(this).attr("rel");
    var area_name = $(this).attr("data-rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/settings/infra/infraSettings/DepartmentController/areaMapView',
        data:{area_id:area_id},   
        success:function(data){
          $(".area_module_resource_div").html(data);
          $(".map_area_name").html(area_name);
          $('#map_area_module_resource').modal('toggle');
        }
    });
  });


  $("#sample_6").on("click", ".mapApprover", function(){
    var area_id = $(this).attr("rel");
    var area_name = $(this).attr("data-rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/settings/infra/infraSettings/DepartmentController/approverMapView',
        data:{area_id:area_id},
        success:function(data){
          $(".area_approver_div").html(data);
          $(".map_area_name").html(area_name);
          $('#map_area_approver').modal('toggle');
        }
    });
  });
  
</script>