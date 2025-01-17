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
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <button type="button" class="btn btn-primary" id="btnAddBot" style="float:right;margin-bottom: 4px;">Add BOT</button> 
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Api Name</th>
                        <th>Api Url</th>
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
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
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
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/bot-filter',
            'data': function(data){
            }
        },
        'columns': [
            { data: 'bot_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    html_action +=  `<i rel="${detail.bot_id}" class="flaticon-edit-1 editBotBtn control_icons" title="Edit"></i>`;
                    html_action +=  `<a href="${site_url}admin/digital-twin-new/bot-delete/${detail.bot_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                    return html_action;
                },
            },
            { data: 'bot_name' },
            { data: 'bot_url' }
        ]
    });
}

$("#btnAddBot").on("click",function(e){
    e.preventDefault();
    addEditBot();
});
$("#sample_1").on("click", ".editBotBtn", function(e){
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