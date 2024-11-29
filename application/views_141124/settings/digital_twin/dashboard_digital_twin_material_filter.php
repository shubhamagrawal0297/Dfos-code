<?php $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE']; ?>
<table id="sample_3" class="table-responsive table-bordered display nowrap" style="width:100%;">
    <thead>
        <tr>
            <th>
                Action
            </th>
            <th title="Field #2">
                Material
            </th>
         <!--    <th title="Field #2">
                Material Type
            </th> -->
            <th title="Field #2">
                Material Code
            </th>
            <th title="Field #2">
                Material Type
            </th>
           <!--  <th title="Field #4">
                Plant Name
            </th> -->
            <th>
                Unit
            </th>
            <th>
                Initial Quantity
            </th>
            <th>
                Min Quantity
            </th>
            <th>
                Max Quantity
            </th>
            <th>
                Consumption
            </th>
            <th>
                Avg Consumption
            </th>
			<th>
                 Status
            </th>
			
			<th>
                 Addition info
            </th>
         </tr>
    </thead>
    <tbody>
        <?php
            if(isset($material_list) && $material_list !=''){
                foreach ($material_list as $key => $value) {
                    
                    $material_id = $value->material_id;           
        ?>
        <tr>
            <td>
                <a href="<?=site_url();?>admin/material/edit?material_id=<?=$value->material_id;?>"><i class="flaticon-edit-1 editIcon control_icons"></i></a>
                <?php if($user_role !=5){ ?>
                <a href="<?=site_url();?>admin/material/MaterialController/deleteMaterial/<?=$value->material_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons"></i></a>
                <?php } ?>
                <i class="fa fa-sitemap mapMaterial control_icons ml-2" rel="<?=$value->material_id;?>" style="font-size: 20px;cursor: pointer;color: black;"></i>
            </td>
            <td>
                <?=$value->material_name;?>
            </td>
          <!--   <td>
                <?=$value->material_type;?>
            </td> -->
            <td>
                <?=$value->material_code;?>
            </td>
          <td>
          <?php 
            if($value->materialtype_id)
              { 
                 $material_type_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$value->materialtype_id);

                echo $material_type_data->material_type;
              } ?>
            </td>
            <td>
                <?=$value->unit;?>
            </td>
            <td>
              <?=$value->initial_quantity;?>
            </td>
            <td>
                <?=$value->minimum_quantity;?>
            </td>
            <td>
                <?=$value->maximum_quantity;?>
            </td>
            <td>
                <?=$value->consumption;?>
            </td>
            <td>
                <?=$value->avg_consumption;?>
            </td>
			
			<td>
			  <input data-switch="true" class="material_compatibility make-switch" rel="<?=$value->material_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->material_status) && $value->material_status == 0){ ?> checked="checked"  <?php } ?>  data-on-color="brand" >
			</td>
			
			<td>
				<a class="btn btn-success" href="<?=site_url();?>admin/material/edit?material_id=<?=$value->material_id;?>" style="text-decoration: none;color: white;">Add/Edit Info</a>
			</td>
            
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<!-- Model -->
<div class="modal fade" id="map-materialmodel" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
      <h5 class="modal-title">
        Map Material
      </h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">
          &times;
        </span>
      </button>
    </div>
    <div class="modal-body">
      <div class="material-mapassigndiv">
        
      </div>
    </div>
      </div>
  </div>
</div>
<!-- end  -->
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
  $('#sample_3').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
    $(document).on('click', '.resetFilterMaterial', function(){
        $('#sample_3').DataTable().destroy();

        $("#sample_3").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ 0 ]
                }
            ]
        });
    });
</script>
<script type="text/javascript">
  $('#sample_3').on('switchChange.bootstrapSwitch', '.material_compatibility', function(e, state) {
        
        var status = e.target.checked;
        var material_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        
        $.ajax({
            type: 'POST',
            url: site_url+'admin/material/MaterialController/materialStatusChange',
            data:{status:status,material_id:material_id,'csrf_token':csrf_token},   
            success:function(data){
				//console.log(data);
                location.reload();
            }
        });
    });
</script>
<script type="text/javascript">
  $("#sample_3").on("click", ".mapMaterial", function(){
    var material_id = $(this).attr("rel");
    $.ajax({
        type: 'GET',
        url: site_url+'admin/material/MaterialController/materialMapView',
        data:{material_id:material_id},   
        success:function(data){
          $(".material-mapassigndiv").html(data);
            $('#map-materialmodel').modal('toggle');
        }
    });
  });
</script>