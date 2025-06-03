<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    /* #sample_1 th:nth-child(2) { min-width: 50px; } */
    /* #sample_1 th:nth-child(4) { min-width: 50px; } */
    /* #sample_1 th:nth-child(5) { min-width: 50px; } */
    /* .buttons-excel{ margin-right: 107px !important; } */
    div.dt-buttons{ right: 425px !important;}
    /* .buttons-excel{ margin-right: 145px !important; } */
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    .hidden {
        visibility: hidden;
    }
    .mright-6 {
        margin-right: 6rem !important;
    }
    .weekday-badge {
        display: inline-block;
        padding: 4px 11px;
        margin: 2px;
        border: 0.5px solid #BBC5CB;
        border-radius: 28px;
        background-color: #FAFBFF;
        font-size: 12px;
        color: #6E7079;
        text-transform: uppercase;
        text-align: center;
    }
    #shiftAddEditView .modal-body {
        padding-left: 0px !important;
    }
    #sample_1 tr td:nth-child(6) { padding: 5px 30px; }
    
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!-- <button type="button" class="btn btn-primary" id="btnAddShift" style="float:right;margin-bottom: 4px;">Add Shift</button> -->
            <!-- <a class="btn btn-blueButton mr-2" style="float: right;" href="<?=site_url('admin/shift/holidys/add')?>">Yearly Holidays Calender</a> -->
            <button type="button" class="btn btn-white hidden" id="btnAddShift" style="position: absolute; right: 20px; z-index:1; padding: 12px 18px;"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add Shift</button>
<<<<<<< HEAD
            <a class="btn btn-white hidden" style="position: absolute; right: 172px; z-index:1; width: 270px !important; padding: 9.5px 30px !important;" href="<?=site_url('admin/shift/holidys/add')?>"><img src="<?=site_url();?>assets/image_used/Group 1183.svg" style="margin-right: 5px;" width="50px">Yearly Holidays Calender</a>
=======
            <a class="btn btn-white mright-6 hidden" style="position: absolute; right: 95px; z-index:1; width: 270px !important; padding: 9.5px 30px !important;" href="<?=site_url('admin/shift/holidys/add')?>"><img src="<?=site_url();?>assets/image_used/Group 1183.svg" style="margin-right: 5px;" width="50px">Yearly Holidays Calender</a>
>>>>>>> 0d9716ee5126a1658b036e0b9c60e8bdeb8b8c9e
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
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

    $('.hidden').css('visibility', 'visible');
});
function ajaxTableLoad(is_filter=null){
    $('#sample_1').DataTable().destroy();
    $('#sample_1').dataTable({
        order: [],
        // dom: 'lBfrtip',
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
            { data: 'shift_id', width: '20%'},
            {
                // data:'',
                // render: function (data, type, detail, meta) {
                //     var html_action = '';
                //     var deletemsg = "'Are you sure want to delete?'";
                //     html_action +=  `<i rel="${detail.shift_id}" class="flaticon-edit-1 editShiftBtn control_icons" title="Edit"></i>`;
                //     html_action +=  `<i rel="${detail.shift_id}" class="ml-2 fa fa-clock-o editShiftHour deleteIcon control_icons" title="Shift Dashboard Setting"></i>`;
                //     html_action +=  `<a href="${site_url}admin/digital-twin-new/shift-delete/${detail.shift_id}" onclick="return confirm(${deletemsg})"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a>`;
                //     return html_action;
                // },

                data:'',
                // class:'text-center',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    var deletemsg = "'Are you sure want to delete?'";
                    html_action +=  `<a class="dropdown-item editShiftBtn" rel="${detail.shift_id}" href="#" title="Edit"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
                    html_action +=  `<a class="dropdown-item editShiftHour" rel="${detail.shift_id}" href="#" title="Shift Setting"><img src="<?= site_url(); ?>assets/image_used/three-o-clock-clock.png?>" alt=""> Shift Setting </a>`;
                    html_action +=  `<a class="dropdown-item" rel="${detail.shift_id}" href="${site_url}admin/digital-twin-new/shift-delete/${detail.shift_id}" onclick="return confirm(${deletemsg})" title="Delete"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete"> Delete </a>`;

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
                width: '20%'

            },
            { data: 'shift_name' },
            { data: 'start_time' },
            { data: 'end_time' },
            { data: 'total_hours' },
            // { data: 'working_days' },
            {
                data: 'working_days',
                render: function (data, type, row, meta) {
                    if (!data) return '';
                    var days = data.split(',');
                    var html = '';
                    days.forEach(function(day) {
                        html += `<span class="weekday-badge">${day.trim().substring(0, 3).toUpperCase()}</span> `;
                    });
                    return html;
                }
            }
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
    // var start_day_status = $("input[name='start_day_status']:checked").val();
    // var end_day_status = $("input[name='end_day_status']:checked").val();
    var start_day_status = $("#start_day").val();
    var end_day_status = $("#end_day").val();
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