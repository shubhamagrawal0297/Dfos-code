<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(2) { min-width: 200px; }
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
            <button type="button" class="btn btn-primary" id="btnAddShift" style="float:right;margin-bottom: 4px;">Add Shift</button>
            <a class="btn btn-blueButton mr-2" style="float: right;" href="<?=site_url('admin/shift/holidys/add')?>">Yearly Holidays Calender</a>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Action</th>
                        <th>Shift Name</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Total Hours</th>
                        <th>Working Days</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="shiftAddEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Shift Add/Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="add-shiftdiv"></div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="shiftHourEditView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 999px;" >
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          Shift Hours
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="edit-shifthourdiv"></div>
      </div>
    </div>
  </div>
</div>
<!-- end  -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment-with-locales.min.js"></script>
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
            'url':site_url+'admin/digital-twin-new/shift-filter',
            'data': function(data){
            }
        },
        'columns': [
            { data: 'shift_id'},
            {
                data:'',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    html_action +=  `<i rel="${detail.shift_id}" class="flaticon-edit-1 editShiftBtn control_icons" title="Edit"></i>`;
                    html_action +=  `<i rel="${detail.shift_id}" class="ml-2 fa fa-clock-o editShiftHour deleteIcon control_icons" title="Shift Dashboard Setting"></i>`;
                    html_action +=  `<a href="${site_url}admin/digital-twin-new/shift-delete/${detail.shift_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                    return html_action;
                },
            },
            { data: 'shift_name' },
            { data: 'start_time' },
            { data: 'end_time' },
            { data: 'total_hours' },
            { data: 'working_days' },
        ]
    });
}

$("#sample_1").on("click", ".editShiftHour", function(){
    var shift_id = $(this).attr("rel");
    $.ajax({
        type: 'get',
        url: site_url+'admin/digital_twin_new/DigitalTwinNewShiftController/shiftHourEditView',
        data:{shift_id:shift_id},
        success:function(data){
            $(".edit-shifthourdiv").html(data);
            $('#shiftHourEditView').modal('toggle');
        }
    });
});

$("#btnAddShift").on("click",function(e){
    e.preventDefault();
    addEditShift();
});
$("#sample_1").on("click", ".editShiftBtn", function(e){
    e.preventDefault();
    var shift_id = $(this).attr("rel");
    addEditShift(shift_id);
});
function addEditShift(shift_id=null){
    $.ajax({
      type: 'get',
      url: site_url+'admin/digital-twin-new/shift-add',
      data:{shift_id},
      success:function(data){
        $(".add-shiftdiv").html(data);
        $('#shiftAddEditView').modal('toggle');
      }
    });
}

function calculatehour() {
    var start_time  = $('#start_time').val();
    var end_time  = $('#end_time').val();
    var start_day_status = $("input[name='start_day_status']:checked").val();
    var end_day_status = $("input[name='end_day_status']:checked").val();
    var currentDate = moment().format("YYYY-MM-DD");
    var nextDate =  moment().add(1, 'days').format("YYYY-MM-DD");
    // var timeDiff = moment.duration(nextDate.diff(currentDate)).asHours()
    if(start_day_status == 0){
        var start_day = currentDate +' '+ start_time;
    }
    if(start_day_status == 1)
    {
        var start_day = nextDate+' '+start_time;
    }

    if(end_day_status == 0){
        var end_day = currentDate+' '+end_time;
    }
    if(end_day_status == 1)
    {
        var end_day = nextDate+' '+end_time;
    }

    var startDate = moment(start_day, "YYYY-MM-DD H:mm:ss");
    var endDate = moment(end_day, "YYYY-MM-DD H:mm:ss");

    // Calculate the time difference
    var duration = moment.duration(endDate.diff(startDate));
    var hours = Math.ceil(duration.asHours());
    // alert(hours);
    $('#total_hours').val(hours);
}

</script>