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
    #sample_1 th:nth-child(7), #sample_1 td:nth-child(7),
    #sample_1 th:nth-child(8), #sample_1 td:nth-child(8) { max-width: 140px; }
    /* // @shiv-shankar - UI change aligning the line table header with its cells and dropping the extra scrollbar */
    #sample_1_wrapper.dataTables_wrapper {
        overflow-x: visible !important;
    }
    #sample_1_wrapper .dataTables_scrollHead {
        overflow: hidden !important;
    }
    #sample_1_wrapper .dataTables_scrollHeadInner,
    #sample_1_wrapper .dataTables_scrollBody {
        width: 100% !important;
    }
    #sample_1_wrapper .dataTables_scrollBody {
        overflow-x: auto !important;
        overflow-y: hidden !important;
    }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Line Name</th>
                        <th>Add Metrix</th>
                        <th>Area</th>
                        <th>Plant</th>
                        <th>Operator</th>
                        <th>Resource</th>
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
        scrollX: false,
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;" alt=""> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: [0, 2, 4, 5, 6, 7], // Export only specific columns (ID, Line Name, Area, Plant, Operator, Resource)
                    //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    format: {
                        body: function(data, row, column, node) {
                            if (column === 4 || column === 5) {
                                // If the column is Operator or Resource, format it as an Excel formula to force text
                                // This is useful if the data might be interpreted as a number or date
                                return '="' + data + '"';  // Excel formula to force text
                            }
                            return data;
                        }
                    }
                }
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;" alt="">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 50,
        "drawCallback": function() {
            this.api().columns.adjust();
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
                if (typeof window.getCsrfHash === 'function') {
                    data.csrf_token = window.getCsrfHash();
                }
            }
        },
        'columns': [
            { data: 'line_id', width: '10%' },
            {
                data:'',
                width: '20px',
                class:'text-center',
                render: function (data, type, detail, meta) {
                    
                    var html_action = '';

                    if(user_role != 5){
                        html_action += `<a class="dropdown-item resourceOperatorBtn" rel="${detail.line_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Operator" style="width: 17px; height: 17px;"> Map Operator </a>`;

                        html_action += `<a class="dropdown-item mapLine" rel="${detail.line_id}" dep_id="${detail.department_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Map" style="width: 17px; height: 17px;"> Map Line </a>`;
                    }

                    if(user_role != 5){
                        html_action += `<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="${site_url}admin/digital-twin-new/line-delete/${detail.line_id}"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>`;
                    }
                    return '\
						<div class="dropdown">\
							<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px" alt="More actions">\
                            </a>\
						  	<div class="dropdown-menu dropdown-menu-right">\
						    	'+html_action+'\
						  	</div>\
						</div>\
                    ';
                },
            },
            { data: 'line_name' },
            {
                data:'',
                class:'text-center',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    if(detail.machine_status == 1){
                        // html_action += `<a href="${site_url}admin/line/model/plan/${detail.line_id}" class="btn btn-blueButton ml-2 mb-2">Add Matrix</a>`;

                        html_action += `<a class="" href="${site_url}admin/line/model/plan/${detail.line_id}" title="Add Matrix" ><img src="<?= site_url(); ?>assets/image_used/Vector.svg?>" alt="Add Matrix" class="deleteIcon ml-0" style="width: 17px; height: 17px;"></a>`;
                    }
                    return html_action;
                },
            },
            { data: 'area_name' },
            { data: 'plant_name' },
            { data: 'operator_assigned'},
            { data: 'resource'},
        ]
    });
}

$(document).on("click", ".mapLine", function(){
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
$(document).on("click", ".resourceOperatorBtn", function() {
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

<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
