<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(1),#sample_1 th:nth-child(2){ max-width: 30px;}
    #sample_1 tbody td { max-width: 200px !important;}
    #sample_1 th:nth-child(6) { min-width: 250px; }
    #sample_1 th:nth-child(4), #sample_1 th:nth-child(9) { min-width: 150px; }
    #sample_1 th:nth-child(5) { min-width: 200px; }
    #sample_1 th:nth-child(7), #sample_1 th:nth-child(8), #sample_1 th:nth-child(10), #sample_1 th:nth-child(11) { min-width: 100px; }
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
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Area Name</th>
                        <th>Plant</th>
                        <th>Module Assigned</th>
                        <th>Resource Id</th>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    div.dt-buttons{
        right: 0 !important;
        
    }
    button.dt-button{
        margin-right : 0 !important;
    }
</style>
<!-- @Nilesh@22012026# mobile responsive css  -->
<style>
    div.dt-buttons{
        right: 0 !important;
    }
    @media (max-width: 767px) {
        /* Make the DataTable Search bar full width on mobile */
        .dataTables_filter {
            text-align: left !important;
            width: 100%;
        }
        .dataTables_filter label {
            width: 100%;
            display: flex !important;
            align-items: center;
        }
        .dataTables_filter input {
            width: 100% !important;
            margin-left: 10px !important;
        }
        /* Ensure the table doesn't break the container */
        .dataTables_wrapper {
            overflow-x: auto;
        }

        #sample_1_wrapper{
            margin-top: 0px;
        }
        button.dt-button.buttons-excel{
            margin-left: 0;
            margin-bottom: 0.5rem !important;
        }
        div.dt-buttons{
            float: left !important;
            text-align: left !important;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
    }
</style>
<!-- #end -->
<script type="text/javascript">
var user_role = '<?=$user_role;?>';

$(document).ready(function(){
    $('.hidden').css('visibility', 'visible');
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
                titleAttr: 'Excel',
                exportOptions: {
                    //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    columns: [0, 2, 3, 4, 5],
                    format: {
                        body: function(data, row, column, node) {
                            if (column === 3 || column === 4) {
                                // For columns 3 and 4, format the data as text
                                return '="' + data + '"';  // Excel formula to force text
                            }
                            return data;
                        }
                    }
                }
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
                if (typeof window.getCsrfHash === 'function') {
                    data.csrf_token = window.getCsrfHash();
                }
            }
        },
        'columns': [
            { data: 'area_id'},
            {
                data:'',
                class:'text-center',
                render: function (data, type, detail, meta) {
                    
                    var html_action = '';

                    html_action += `<a class="dropdown-item mapArea" rel="${detail.area_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Machine Map" style="width: 17px; height: 17px;"> Map </a>`;
                    
                    if(user_role != 5){
                        var deletemsg = "'Are you sure want to delete?'";
                        html_action += `<a class="dropdown-item" href="${site_url}admin/digital-twin-new/area-delete/${detail.area_id}" onclick="return confirm(${deletemsg})"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>`;
                    }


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
            { data: 'area_name' },
            { data: 'plant_name' },
            { data: 'area_modules' },
            { data: 'resource_id'},
        ]
    });
}

$(document).on("click", ".mapArea", function(){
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
$(document).on("click", ".mapApprover", function(){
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