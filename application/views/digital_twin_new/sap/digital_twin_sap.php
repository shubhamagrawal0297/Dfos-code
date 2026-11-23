<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(3) { min-width: 100px; }
    #sample_1 th:nth-child(5) { min-width: 100px; }
    #sample_1 th:nth-child(6) { min-width: 50px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    /* // @shiv-shankar - UI change aligning the SAP table header with its cells and dropping the extra scrollbar */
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
    <!-- Sub header @Nilesh -->
    <?php $this->load->view('digital_twin_new/sap/digital_twin_api_submenu'); ?>
    <!-- End Sub header @Nilesh -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display hidden" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Integration Name</th>
                        <th>Api Url</th>
                        <th>Last Updated</th>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style>
    div.dt-buttons{
        /* right: 0 !important; */
        right: 148px;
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

$('.hidden').css('visibility', 'visible'); // Show the select after initializing Select2
$(document).ready(function(){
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
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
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
        initComplete: function() {
            this.api().columns.adjust();
            $("div.dt-buttons").append(
                '<button type="button" class="btn btn-white mb-1 mr-2" id="btnAddSap"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;" alt="">Create SAP</button>'
            );
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/sap-filter',
            'data': function(data){
                if (typeof window.getCsrfHash === 'function') {
                    data.csrf_token = window.getCsrfHash();
                }
            }
        },
        'columns': [
            { data: 'sap_id',class:'text-center'},
            {
                data:'',
                class:'text-center',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    html_action += `<a class="dropdown-item editSapBtn" rel="${detail.sap_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>`;

                    html_action += `<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="${site_url}admin/digital-twin-new/sap-delete/${detail.sap_id}"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>`;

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
            { data: 'sap_name' },
            { data: 'sap_url' },
            { data: 'updated_at' },
        ]
    });
}

$(document).on("click", "#btnAddSap", function(e){
    e.preventDefault();
    addEditSap();
});
$(document).on("click", ".editSapBtn", function(e){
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

<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
