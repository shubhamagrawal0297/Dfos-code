<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(2) { min-width: 100px; }
    #sample_1 th:nth-child(4) { min-width: 100px; }
    #sample_1 th:nth-child(5) { min-width: 50px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @Nilesh -->
    <?php $this->load->view('digital_twin_new/sap/digital_twin_api_submenu'); ?>
    <!-- End Sub header @Nilesh -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!-- <button type="button" class="btn btn-primary" id="btnAddSap" style="float:right;margin-bottom: 4px;">Add SAP</button>  -->
            <button type="button" class="btn btn-white hidden" id="btnAddSap" style="position: absolute; right: 20px; z-index:1; padding: 12px 18px;"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Create SAP</button>
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Integration Name</th>
                        <th>Api Url</th>
                        <th>Last Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="sapAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          SAP Add/Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="add-sapdiv"></div>
      </div>
    </div>
  </div>
</div>
<!-- end  -->

<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    div.dt-buttons{
        /* right: 0 !important; */
        right: 148px;
    }
</style>
<script type="text/javascript">

$('.hidden').css('visibility', 'visible'); // Show the select after initializing Select2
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
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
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
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/sap-filter',
            'data': function(data){
            }
        },
        'columns': [
            { data: 'sap_id',class:'text-center'},
            { data: 'sap_name' },
            { data: 'sap_url' },
            { data: 'updated_at' },
            {
                data:'',
                class:'text-center',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";

                    html_action += `<a class="dropdown-item editSapBtn" rel="${detail.sap_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>`;

                    html_action += `<a class="dropdown-item" href="${site_url}admin/digital-twin-new/sap-delete/${detail.sap_id}" onclick="return confirm(${deletemsg})"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>`;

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

$("#btnAddSap").on("click",function(e){
    e.preventDefault();
    addEditSap();
});
$("#sample_1").on("click", ".editSapBtn", function(e){
    e.preventDefault();
    var sap_id = $(this).attr("rel");
    addEditSap(sap_id);
});
function addEditSap(sap_id=null){
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital-twin-new/sap-add',
      data:{sap_id},
      success:function(data){
        $(".add-sapdiv").html(data);
        $('#sapAddEditView').modal('toggle');
      }
    });
}

</script>