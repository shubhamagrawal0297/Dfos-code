<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    #sample_1 th:nth-child(2) { min-width: 100px; }
    .buttons-excel{ margin-left: 10px; }
    th{text-transform: uppercase;}
    .control_icons{ cursor: pointer; }
    /* @maulik@24122024 ## word overlapping */
    .user-ids {
        word-break: break-all !important;
    }
    /* @maulik@28012025 ## frequency_filter */
    .frequency {
        /* width: 42% !important;
        position: relative;
        top: 35px !important;
        left: 13rem !important; */
        width: 30%;
        top: 36px;
        position: relative;
        left: 18rem;
    }
</style>
<div class="m-content">
    <a href="<?= site_url(); ?>admin/formviaform/gui/flow" class="btn btn-secondary mb-2 ml-0">BACK</a>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        Form via form Schedules
                    </h3>
                </div>
            </div>
            <div style="margin-top: -3rem !important;">
                <!-- @maulik@28012025 ## frequency_filter -->
                    <label style="position: relative;top:70px !important; left:7rem;">Schedule Frequency : &nbsp;&nbsp;</label>
                    <select class="form-control frequency" id="frequency" name="frequency">
                        <option value="">All</option>
                        <option value="1">Daily</option>
                        <option value="2">Weekly</option>
                        <option value="3">Monthly</option>
                        <option value="4">Custom</option>
                    </select>
                <a href="<?=site_url();?>admin/formviaform/schedules/bulk-upload" class="btn" style="float: right;"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px">Bulk Upload</b></a>
            </div>
        </div>
        <div class="m-portlet__body">
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Action</th>
                        <th>Form Name</th>
                        <th>Form-ID</th>
                        <th>Users</th>
                        <th>User-IDs</th>
                        <th>Area</th>
                        <th>Area-ID</th>
                        <th>Resource</th>
                        <th>Resource-ID</th>
                        <th>Sub Resource</th>
                        <th>Subresource-ID</th>
                        <th>Frequency</th>
                        <th>Start date</th>
                        <th>End date</th>
                        <th>Frequency Days</th>
                        <th>Frequency Daily</th>
                        <th>Shift-ID</th>
                        <th>Allow Once</th>
                        <th>Allow Not-planned</th>
                        <th>Type</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Models View -->
<div class="modal fade" id="schedule-editmodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Schedule Edit
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body pt-0">
                <div class="edit-schedulediv"></div>
            </div>
        </div>
    </div>
</div>
<!-- end  -->

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    var user_role = '<?=$user_role;?>';
    $(document).ready(function(){
        ajaxTableLoad();
    });
    function ajaxTableLoad(is_filter=null){
        var frequency = $('#frequency').find("option:selected").val(); // @maulik@28012025 ## frequency_filter
        $('#sample_1').DataTable().destroy();
        $('#sample_1').dataTable({
            order: [],
            dom: 'lBfrtip',
            scrollX: true,
            buttons: [
                'excel'
            ],
            pageLength: 20,
            "lengthMenu": [ 10, 50 , 100 , 200 , 500 , 1000 ],
            "bSort":false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url':site_url+'admin/formviaform/schedules-all-filter',
                'data': function(data){
                    data.frequency = frequency // @maulik@28012025 ## frequency_filter
                }
            },
            'columns': [
            { data: 'fvf_schedule_id'},
                {
                    data:'',
                    render: function (data, type, detail, meta) {
                        var html_action = '';
                        html_action +=  `<i rel="${detail.fvf_schedule_id}" class="flaticon-edit-1 editSchedule control_icons"></i>`;
                        if(user_role != 5){
                            var deletemsg = "'Are you sure want to delete?'";
                            html_action +=  `<i class="fa fa-trash-o deleteIcon control_icons" onclick="deleteSchedule(${detail.fvf_schedule_id})"></i>`;
                        }
                        return html_action;
                    },
                },
                { data: 'fvf_main_form_name' },
                { data: 'fvf_main_form_id' },
                { data: 'fvf_schedule_users_name' },
                { 
                    data: 'fvf_schedule_users_ids',
                    className: 'user-ids' // @maulik@24122024 ## word overlapping
                },
                { data: 'area_name' },
                { data: 'area_id' },
                { data: 'resource_name' },
                { data: 'resource_id' },
                { data: 'subresource_name' },
                { data: 'subresource_id' },
                { data: 'fvf_schedule_frequency_name' },
                { data: 'fvf_schedule_startdate' },
                { data: 'fvf_schedule_enddate' },
                { data: 'fvf_schedule_frequency_days'},
                { data: 'fvf_schedule_frequency_daily'},
                { data: 'shift_id'},
                { data: 'is_allow_once_name' },
                { data: 'is_not_planned'},
                { data: 'fvf_schedule_type_name' },
            ]
        });
    }

    $("#sample_1").on("click", ".editSchedule", function(e){
        e.preventDefault();
        var fvf_schedule_id = $(this).attr("rel");
        addEditSchedule(fvf_schedule_id);
    });
    function addEditSchedule(fvf_schedule_id=null){
        $.ajax({
            type: 'get',
            url: site_url+'admin/formviaform/schedules-edit-view',
            data:{fvf_schedule_id},
            success:function(data){
                $(".edit-schedulediv").html(data);
                $('#schedule-editmodel').modal('toggle');
            }
        });
    }

    function deleteSchedule(fvf_schedule_id){
        var is_confirm = confirm('Are you sure want to delete?');
        if(!is_confirm){
            return;
        }
        $.ajax({
            type: 'get',
            url: site_url+'admin/formviaform/schedule/delete/'+fvf_schedule_id,
            success:function(data){
                $('#sample_1').DataTable().ajax.reload(null, false);
            }
        });
    }

    // @maulik@28012025 ## frequency_filter
    $('#frequency').on('change',function(e){
        e.preventDefault();
		ajaxTableLoad();
    });
    // end
</script>