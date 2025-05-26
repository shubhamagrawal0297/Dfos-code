<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }

    div.dt-buttons{
        right: 0 !important;
    }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Area Name</th>
                        <th>Plant</th>
                        <th>Module Assigned</th>
                        <th>Resource Id</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-areamodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map <?=$dylabels->area_label;?>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="area-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="map_area_approver" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Approver Map : <span class="map_area_name"></span>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="area_approver_div"></div>
      </div>
    </div>
  </div>
</div>
<!-- end  -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    div.dt-buttons{
        right: 0 !important;
    }
</style>
<script type="text/javascript">
var user_role = '<?=$user_role;?>';
$(document).ready(function(){
    ajaxTableLoad();
});
function ajaxTableLoad(is_filter=null){
    $('#sample_1').DataTable().destroy();
    $('#sample_1').dataTable({
        order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel'
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 50,
        "drawCallback": function( settings ) {
            //
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/areas-filter',
            'data': function(data){
            }
        },
        'columns': [
            { data: 'area_id'},
            { data: 'area_name' },
            { data: 'plant_name' },
            { data: 'area_modules' },
            { data: 'resource_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    
                    var html_action = '';

                    if(user_role != 5){
                        var deletemsg = "'Are you sure want to delete?'";
                        // html_action +=  `<a href="${site_url}admin/digital-twin-new/area-delete/${detail.area_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                        html_action += `<a class="dropdown-item" href="${site_url}admin/digital-twin-new/area-delete/${detail.area_id}" onclick="return confirm(${deletemsg})"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>`;
                    }

                    // html_action += `<i class="fa fa-sitemap mapArea control_icons ml-2" rel="${detail.area_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;

                    html_action += `<a class="dropdown-item mapArea" rel="${detail.area_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Machine Map" style="width: 17px; height: 17px;"> Map </a>`;

                    
                    
                    //html_action += `<i class="fa fa-users mapApprover control_icons ml-2" rel="${detail.area_id}" data-rel="${detail.area_name}" style="font-size: 20px;cursor: pointer;color: black;" title="Users"></i>`;//@kiran@26032024-removed because this feature introduced in flow checksheeet-workflow sequence approval
                    
                    // return html_action;

                    return '\
						<div class="dropdown">\
							<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">\
                            </a>\
						  	<div class="dropdown-menu dropdown-menu-right">\
						    	'+html_action+'\
						  	</div>\
						</div>\
                    ';
                },
            },
            
            
        ]
    });
}

$("#sample_1").on("click", ".mapArea", function(){
    var area_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/areaMapView',
        data:{area_id:area_id},
        success:function(data){
            $(".area-mapassigndiv").html(data);
            $('#map-areamodel').modal('toggle');
        }
    });
});
$("#sample_1").on("click", ".mapApprover", function(){
    var area_id = $(this).attr("rel");
    var area_name = $(this).attr("data-rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/approverMapView',
        data:{area_id:area_id},
        success:function(data){
          $(".area_approver_div").html(data);
          $(".map_area_name").html(area_name);
          $('#map_area_approver').modal('toggle');
        }
    });
});

</script>