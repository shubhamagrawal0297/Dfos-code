<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    .resourceOperatorBtn {
        font-size: 20px;
    }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Line ID</th>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Area</th>
                        <th>Plant ID</th>
                        <th>Plant</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-linemodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map Line
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="line-mapassigndiv">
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
<!-- operator map -->
<div class="modal fade" id="map-operatormachinemodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map Line Operator
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-operatorDiv">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
var user_role = '<?=$user_role;?>';
$(document).ready(function(){
    ajaxTableLoad();
});
function ajaxTableLoad(is_filter=null){
    $('#sample_1').DataTable().destroy();
    $('#sample_1').dataTable({
        order: [],
        dom: 'lBfrtip',
        scrollX: true,
        buttons: [
            'excel'
        ],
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
            'url':site_url+'admin/digital-twin-new/lines-filter',
            'data': function(data){
            }
        },
        'columns': [
            { data: 'line_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    
                    var html_action = '';

                    if(user_role != 5){
                        var deletemsg = "'Are you sure want to delete?'";
                        html_action +=  `<a href="${site_url}admin/digital-twin-new/line-delete/${detail.line_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                    }

                    // html_action += `<i class="fa fa-sitemap mapLine control_icons ml-2" rel="${detail.line_id}" dep_id="${detail.department_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;
                    if(user_role != 5){
                        html_action += `<i class="fa fa-sitemap mapLine control_icons ml-2" rel="${detail.line_id}" dep_id="${detail.department_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;
                        html_action += `<i class="fa fa-users resourceOperatorBtn control_icons ml-2" rel="${detail.line_id}" title="Operator" ></i>`;
                    }
                    if(detail.machine_status == 1){
                        html_action += `<a href="${site_url}admin/line/model/plan/${detail.line_id}" class="btn btn-blueButton ml-2 mb-2">Add Matrix</a>`;
                    }
                    return html_action;
                },
            },
            { data: 'line_name' },
            { data: 'area_name' },
            { data: 'plant_id' },
            { data: 'plant_name' }
        ]
    });
}

$("#sample_1").on("click", ".mapLine", function(){
    var line_id = $(this).attr("rel");
    var area_id = $(this).attr("dep_id");
    $.ajax({
        type: 'get',
        url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/lineMapView',
        data:{line_id:line_id,area_id:area_id},
        success:function(data){
            $(".line-mapassigndiv").html(data);
            $('#map-linemodel').modal('toggle');
        }
    });
});
$("#sample_1").on("click", ".resourceOperatorBtn", function() {
        var line_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/digital_twin_new/DigitalTwinNewMachineController/lineOperatorMapView',
            data: {
                line_id: line_id
            },
            success: function(data) {
                $(".machine-operatorDiv").html(data);
                $('#map-operatormachinemodel').modal('toggle');
            }
        });
    });

</script>