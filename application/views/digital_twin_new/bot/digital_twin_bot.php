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
    .custom-add-bot {
        padding: 6px 30px !important; /* Use !important if default styles override it */
    }
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <!-- Sub header @Nilesh -->
    <?php $this->load->view('digital_twin_new/sap/digital_twin_api_submenu'); ?>
    <!-- End Sub header @Nilesh -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body hidden">

            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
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
<div class="modal fade" id="botAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          BOT Add/Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="add-botdiv"></div>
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
        initComplete: function() {
            
            $("div.dt-buttons").append(
                '<button type="button" class="btn btn-white mb-1 mr-2" id="btnAddBot" ><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Create BOT</button>'
            );
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/bot-filter',
            'data': function(data){
                if (typeof window.getCsrfHash === 'function') {
                    data.csrf_token = window.getCsrfHash();
                }
            }
        },
        'columns': [
            { data: 'bot_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";

                    // html_action +=  `<i rel="${detail.bot_id}" class="flaticon-edit-1 editBotBtn control_icons" title="Edit"></i>`;
                    // html_action +=  `<a href="${site_url}admin/digital-twin-new/bot-delete/${detail.bot_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;

                    html_action += `<a class="dropdown-item editBotBtn" rel="${detail.bot_id}" href="#"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>`;

                    html_action += `<a class="dropdown-item" href="${site_url}admin/digital-twin-new/bot-delete/${detail.bot_id}" onclick="return confirm(${deletemsg})"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>`;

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
            { data: 'bot_name' },
            { data: 'bot_url' },
            { data: 'updated_at' },
        ]
    });
}


$(document).on("click", "#btnAddBot", function(e){
    e.preventDefault();
    addEditBot();
});
$(document).on("click", ".editBotBtn", function(e){
    e.preventDefault();
    var bot_id = $(this).attr("rel");
    addEditBot(bot_id);
});
function addEditBot(bot_id=null){
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital-twin-new/bot-add',
      data:{bot_id},
      success:function(data){
        $(".add-botdiv").html(data);
        $('#botAddEditView').modal('toggle');
      }
    });
}

</script>