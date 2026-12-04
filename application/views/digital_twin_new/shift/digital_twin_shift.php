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
    #sample_1 tr td:nth-child(7) { padding: 5px 30px; }
    #shiftAddEditView .error-message {
        color: #f4516c;
        display: block;
        margin: 0 0 12px;
    }
    
</style>
<div class="m-content">
    <?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            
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
  <div class="modal-dialog modal-lg" role="document" style="max-width: 1280px;" >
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
<?php $this->load->view("layout/newDesignJsCss");?>
<script src="<?= site_url(); ?>assets/externaljscss/moment/moment.min.js" integrity="sha384-VCGDSwGwLWkVOK5vAWSaY38KZ4oKJ0whHjpJQhjqrMlWadpf2dUVKLgOLBdEaLvZ" crossorigin="anonymous"></script>
<script src="<?= site_url(); ?>assets/externaljscss/moment/moment-with-locales.min.js" integrity="sha384-IFyOtsSJQkqd1kMlhelCNzXIOub/YQewnLE43aaVvkbMDQMBbg7WApLMjn9yuW9M" crossorigin="anonymous"></script>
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
            
            $("div.dt-buttons").append(
                '<button type="button" class="btn btn-white mb-2 mr-2" id="btnAddShift" ><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;" alt="">Add Shift</button>'
            );

             $("div.dt-buttons").append(
                '<a class="btn btn-white mb-2 mr-2" href="<?=site_url('admin/shift/holidys/add')?>" style="width: 230px;" ><img src="<?=site_url();?>assets/image_used/Group 1183.svg" style="margin-right: 5px;" width="50px" alt="">Yearly Holidays Calender</a>'
            );
        },
        "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
        "bSort":false,
        'processing': true,
        'serverSide': true,
        "ordering": false,
        'serverMethod': 'post',
        'ajax': {
            'url':site_url+'admin/digital-twin-new/shift-filter',
            'data': function(data){
                if (typeof window.getCsrfHash === 'function') {
                    data.csrf_token = window.getCsrfHash();
                }
            }
        },
        'columns': [
            { data: 'shift_id', width: '20%'},
            {
                data:'',
                // class:'text-center',
                render: function (data, type, detail, meta) {
                    var html_action = '';
                    html_action +=  `<a class="dropdown-item editShiftBtn" rel="${detail.shift_id}" href="#" title="Edit"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>`;
                    html_action +=  `<a class="dropdown-item editShiftHour" rel="${detail.shift_id}" href="#" title="Shift Setting"><img src="<?= site_url(); ?>assets/image_used/three-o-clock-clock.png?>" alt=""> Shift Setting </a>`;
                    html_action +=  `<a class="dropdown-item dt-confirm-nav" rel="${detail.shift_id}" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="${site_url}admin/digital-twin-new/shift-delete/${detail.shift_id}" title="Delete"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete"> Delete </a>`;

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
            },
        ]
    });
}

$(document).on("click", ".editShiftHour", function(){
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

$(document).on("click", "#btnAddShift", function (e) {
    e.preventDefault();
    addEditShift();
});
$(document).on("click", ".editShiftBtn", function(e){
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
    // var hours = Math.ceil(duration.asHours());

    var hours = duration.asHours();

    // Round to 2 decimal places
    var roundedHours = parseFloat(hours.toFixed(2));

    // alert(hours);
    $('#total_hours').val(roundedHours);
}

</script>

<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
