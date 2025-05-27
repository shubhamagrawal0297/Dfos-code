<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(2) { min-width: 50px; }
    #sample_1 th:nth-child(4) { min-width: 100px; }
    #sample_1 th:nth-child(5) { min-width: 50px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    div.dt-buttons{ right: calc(10.6vw) !important;}
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @bhavesh -->
    <div class="row mb-0 p-4 bg-white ml-0 mr-0" style="margin-top: 20px;">
        <div class="col-md-12 btn-twin-header pl-0 pr-0">
            <div class="btn-div">
                <a href="<?=site_url();?>admin/digital-twin-new/materials" class="btn btn-twins <?=$active_twin == 'man' ? 'btn-success': 'btn-default';?> ">
                    Material Mangement
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url()?>admin/material/type" class="btn btn-twins <?=$active_twin == 'machine' ? 'btn-success' : 'btn-default';?>">
                    Add SKU
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url()?>admin/material/subsku" class="btn  btn-twins <?=$active_twin == 'material' ? 'btn-success': 'btn-default';?>">
                    Add SUB SKU
                </a>
            </div>
            <div class="btn-div">
                <a href="<?=site_url()?>admin/material/type/tag" class="btn  btn-twins <?=$active_twin == 'material' ? 'btn-success': 'btn-default';?>">
                    Add Material Tag
                </a>
            </div>
        </div>
    </div>
    <!-- End Sub header @bhavesh -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!-- <button type="button" class="btn btn-default" id="btnAddMaterialtag" style="float:right;margin-bottom: 4px; background-color: #299781;"> <span style="color: #FFF;">Add Material Tag </span></button>
            <a href="<?=site_url()?>admin/material/subsku" class="float-right btn btn-primary mr-3">Add Sub SKU</a> &nbsp;&nbsp;
            <a href="<?=site_url()?>admin/material/type" class="float-right btn btn-blueButton mr-3">Add SKU</a>  -->
            <!-- <a href="<?=site_url();?>admin/material/csv/add" class="btn" style="float: right;"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Bulk Upload</b></a> -->
            <a href="<?=site_url();?>admin/material/csv/add" class="btn btn-white hidden" style="position: absolute; right: 22px; z-index:1"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>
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
    <div class="modal-dialog">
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
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
$(document).ready(function(){
    //ajaxTableLoad();
    $('.hidden').css('visibility', 'visible');
});
//function ajaxTableLoad(is_filter=null){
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
            /*{
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    // html_action +=  `<i rel="${detail.material_id}" class="flaticon-edit-1 editMaterialBtn control_icons" title="Edit"></i>`;
                    html_action +=  `<a href="${site_url}admin/digital-twin-new/materials-delete/${detail.material_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                    html_action += `<i class="fa fa-sitemap mapMaterial control_icons ml-2" rel="${detail.material_id}" style="font-size: 20px;cursor: pointer;color: black;" title="Machine Map"></i>`;
                    
                    html_action += `<div class='mt-3'>`;

                    html_action += `<a href="${site_url}admin/material/edit?material_id=${detail.material_id}" class="btn btn-secondary">Add/Edit Info</a>`;

                    if(detail.material_qrcode_url && detail.material_qrcode_url){
                        html_action += `<a href="${detail.material_qrcode_url}" class="ml-2" target="_blank" style="padding: 15px 10px 12px 10px;"><img src="${detail.material_qrcode_url}" width="30"></a>`;
                    }

                    html_action += `</div>`;

                    return html_action;
                },
            },*/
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
            }
        ]
    });
//}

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

$("#sample_1").on("click", ".mapMaterial", function(){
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
$("#sample_1").on("click", ".editMaterialBtn", function(e){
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
$("#sample_1").on("click", ".qrCode", function(){
    var userQr = $(this).attr("rel");
    $(".userQrCodeDiv").html('<img src="'+userQr+'" alt="QR code" style="width:100%" />');
    $('#qrCodeModel').modal('toggle');
});

</script>