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
            <button type="button" class="btn btn-primary" id="btnAddSap" style="float:right;margin-bottom: 4px;">Add SAP</button> 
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
            'url':site_url+'admin/digital-twin-new/sap-filter',
            'data': function(data){
            }
        },
        'columns': [
            { data: 'sap_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    html_action +=  `<i rel="${detail.sap_id}" class="flaticon-edit-1 editSapBtn control_icons" title="Edit"></i>`;
                    html_action +=  `<a href="${site_url}admin/digital-twin-new/sap-delete/${detail.sap_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                    return html_action;
                },
            },
            { data: 'sap_name' },
            { data: 'sap_url' }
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