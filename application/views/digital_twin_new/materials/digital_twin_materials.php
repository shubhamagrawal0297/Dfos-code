<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(3) { min-width: 50px; }
    #sample_1 th:nth-child(5) { min-width: 100px; }
    #sample_1 th:nth-child(6) { min-width: 50px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    div.dt-buttons{ right: 150px !important;}
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @bhavesh -->
    <?php $this->load->view('digital_twin_new/materials/digital_twin_material_submenu'); ?>
    <!-- End Sub header @bhavesh -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        
                        <th>SKU</th>
                        <th>SKU Code</th>
                        <th>SKU Quantity</th>
                        <th>SKU Unit</th>
                        <th>Sub SKU</th>
                        <th>Sub SKU Quantity</th>
                        <th>Sub SKU Unit</th>
                        <!-- <th>Material Tag</th> -->
                        



                        <th>Material Code</th>
                        <th>Material Type</th>
                        <th>Min Quantity</th>
                        <th>Max Quantity</th>
                        <th>Consumption</th>
                        <th>Avg Consumption</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="map-materialmodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Map Material
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="material-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="materialAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Material Add/Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="add-materialdiv"></div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="qrCodeModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 400px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Scan QR
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="userQrCodeDiv">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end  -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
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

        /* Stack the Excel button and Search bar */
        .dt-buttons {
            width: 100%;
            justify-content: center;
            display: block;
            float: left !important;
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
        .md-filter{
            position: relative !important;
            margin-left:0px !important;
            margin-top:8px !important;
        }
        .dataTables_wrapper .dataTables_filter input{
            width: 100% !important;
        }
        .dropdown-menu.dropdown-menu-right{
            left: 100px !important;
        }
        #sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
    }
</style>
<!-- #end -->

<script type="text/javascript">
$(document).ready(function(){
    var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
    var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

    $('.hidden').css('visibility', 'visible');
    $('#sample_1').DataTable().destroy();
    var table = $('#sample_1').dataTable({
        order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    //columns: ':lt(14)',  
                    columns: [0, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14],
                    //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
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
        initComplete: function() {
        //  Append the QR button once the table initializes
            $("div.dt-buttons").append(
                '<a href="<?=site_url();?>admin/material/csv/add" class="btn btn-white" ><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>'
            );
        },
        "drawCallback": function( settings ) {
            //$(".material_compatibility").bootstrapSwitch();
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/materials-filter',
            'data': function(data){
                data[csrf_name] = (typeof window.getCsrfHash === 'function') ? window.getCsrfHash() : csrf_token;
            }
        },
        'columns': [
            { data: 'material_id'},
            {
                data: '',
                class:'text-center',
                render: function(data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    
                    html_action += `<a class="dropdown-item mapMaterial" rel="${detail.material_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/programming-arrow.svg?>" alt="Machine Map"> Machine Map </a>`;
                    html_action += `<a class="dropdown-item" href="${site_url}admin/digital-twin-new/materials-delete/${detail.material_id}" onclick="return confirm(${deletemsg})"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>`;
                    html_action += `<a class="dropdown-item" href="${site_url}admin/material/edit?material_id=${detail.material_id}"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Edit"> Add/Edit info </a>`;
                    if(detail.material_qrcode_url && detail.material_qrcode_url){
                        html_action += `<a class="dropdown-item qrCode" rel="${detail.material_qrcode_url}" href="#"><img src="<?= site_url(); ?>assets/image_used/Qr.svg?>" alt="QR"> QR Details </a>`;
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
            { data: 'material_type' },
            { data: 'material_sku_code' },
            { data: 'initial_quantity' },
            { data: 'material_unit' },
            { data: 'material_sub_sku' },
            { data: 'sub_sku_qty' },
            { data: 'material_sub_sku_unit' },
            // { data: 'material_tag_name' },
            { data: 'material_sub_sku_code' },
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var material_type_data = '';
                    if(detail.material_sub_sku_type == 1){
                      material_type_data = 'RM';
                    }
                    if(detail.material_sub_sku_type == 2){
                      material_type_data = 'PM'; 
                    }
                    return `${material_type_data}`;
                },
            },
            { data: 'minimum_quantity'},
            { data: 'maximum_quantity'},
            { data: 'consumption'},
            { data: 'avg_consumption'},
            {
                data:'',
                visible:false,//@kiran@14052025 - Hide Enable/disable option for SKU
                render: function (data, type, detail, meta) {
                    console.log(detail.material_status);
                    var is_checkd = detail.material_status == 0 ? 'checked' : '';
                    
                    //return `<input type="checkbox" value="${detail.material_status}" ${is_checkd} onclick="material_compatibility(this);" id="material_compatibility" style="width:18px;height:18px;" rel="${detail.material_id}" name="material_compatibility"> (${is_checkd ? 'Enabled' : 'Disabled'})`;
                    return `<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="material_compatibility" name="material_compatibility" rel="${detail.material_status}" ${is_checkd}>
                                        <span></span>
                                    </label>
                                </span>`;

                    /*return `<input data-switch="true" class="material_compatibility make-switch" rel="${detail.material_id}" type="checkbox" data-on-text="Enable" data-off-text="Disable" ${is_checkd} data-on-color="brand" >`;*/
                },
            },
        ]
    });
});

/*$('#sample_1').on('switchChange.bootstrapSwitch', '.material_compatibility', function(e, state) {*/
$(document).on('change', '.material_compatibility', function(e) { 
    e.preventDefault();
    //added by vipin@03May2023
    var $this = $(this);
    var status_state = e.target.checked;
    var status = status_state == true ? 'Enable' : 'Disable';
    //end  
    // var status = document.getElementById("material_compatibility").checked;  
    var material_id = $this.attr("rel");
    var statusnew = status;
    var csrf_token = '<?=$this->security->get_csrf_hash();?>';
    $.ajax({
        type: 'POST',
        url: site_url+'admin/material/MaterialController/materialStatusChange',
        data:{status:statusnew,material_id:material_id,'csrf_token':csrf_token},   
        success:function(data){
            $('#sample_1').DataTable().ajax.reload(null, false);
        }
    });

});

$(document).on("click", ".mapMaterial", function(){
    var material_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/digital_twin_new/DigitalTwinNewController/materialMapView',
        data:{material_id:material_id},
        success:function(data){
            $(".material-mapassigndiv").html(data);
            $('#map-materialmodel').modal('toggle');
        }
    });
});

$("#btnAddMaterial").on("click",function(e){
    e.preventDefault();
    addEditMaterial();
});
$("#btnAddMaterialtag").on("click",function(e){
    e.preventDefault();
    window.location.href = site_url + "admin/material/type/tag";
});
$(document).on("click", ".editMaterialBtn", function(e){
    e.preventDefault();
    var material_id = $(this).attr("rel");
    addEditMaterial(material_id);
});
function addEditMaterial(material_id=null){
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital-twin-new/materials-add',
      data:{material_id},
      success:function(data){
        $(".add-materialdiv").html(data);
        $('#materialAddEditView').modal('toggle');
      }
    });
}
//@bhavesh-22052205 - Qrcode display in modal
$(document).on("click", ".qrCode", function(){
    var userQr = $(this).attr("rel");
    $(".userQrCodeDiv").html('<img src="'+userQr+'" alt="QR code" style="width:100%" />');
    $('#qrCodeModel').modal('toggle');
});

</script>