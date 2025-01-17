<?php $this->load->view("layout/header"); ?>
<style type="text/css">
.AuditView {
    background: white;
    padding: 16px;
    border-radius: 14px;
    margin-bottom: 15px;
}

.AuditView>p {
    font-size: 13px;
}

.Approved {
    background: green;
    color: white;
}

.Rejected {
    background: red;
    color: white;
}

.Pending {
    background: orange;
    color: black;
}

/*table#sample_1 thead th, table#sample_1 tbody td{
		max-width: 750px !important; 
        min-width: 50px !important;
        white-space: normal;
	}*/
#sample_1 tbody td {
    max-width: 750px !important;
    min-width: 75px !important;
    white-space: nowrap !important;
}

#sample_1 thead th {
    max-width: 750px !important;
    min-width: 75px !important;
    white-space: nowrap !important;
}

.dataTables_scrollHead table thead tr th {
    background-color: #111c31 !important;
    color: #fff !important;
}
/* .dataTables_scrollHead {
    overflow: auto !important;
} */
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        My Reservations
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body table-responsive">
            <!-- <div class="tableFixHead"> -->
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>
                            ID
                        </th>
                        <th id="maxWidth">
                            Reservation Date
                        </th>
                        <th>
                            Reservation Time
                        </th>
                        <th>
                            Type
                        </th>
                        <th>
                            Facility Name
                        </th>
                        <th id="maxWidth">Question & Answer</th>
                        <th>
                            Reservation By
                        </th>
                        <th>
                            Coordinator
                        </th>
                        <th>
                            Approve Status
                        </th>
                        <th>
                            Approval On
                        </th>
                        <th>
                            Approve By
                        </th>
                        <!-- <th>Action</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($reservations as $key => $value) :
                        // $question_data = $this->SitefunctionIot->get_data_by_id("facility_reservation_answers","reservation_id",$value->id);
                        $question_data = $this->FacilityModel->get_question_data($value->id);

                    ?>
                    <tr>
                        <td><a href="<?= site_url(); ?>admin/facilities/web/reservations/detail/<?= $value->id; ?>"><?= $value->id; ?></a></td>
                        <td id="maxWidth"><?= $value->reservation_date; ?></td>
                        <!--@kiran@08112023-removed this line  date('d-m-Y',strtotime($value->reservation_date)); -->
                        <td><?= $value->reservation_time; ?></td>
                        <td><?= $value->facility_type_name; ?></td>
                        <td><?= $value->facility_name; ?></td>
                        <td id="maxWidth">
                            <?php foreach ($question_data as $qkey => $qrow) : ?>
                            <p><?= ($qrow->question_name ?? ""); ?> - <?= ($qrow->answer ?? ""); ?></p>
                            <?php endforeach; ?>
                        </td>
                        <td><?= $value->reservation_by; ?></td>
                        <td><?=$value->coordinator_status_name;?></td>
                        <td class=" <?= ($value->approve_status_name == 'Approved') ? 'Approved' : (($value->approve_status_name == 'Rejected') ? 'Rejected' : ''); ?>"><?= $value->approve_status_name; ?></td>
                        <!-- <td><?= $this->User->getUsernamesFromIds($value->approval_on) ?></td> -->
                        <!-- Add approvalOn list based on "is_approval_flow" By Maulik@26Dec2023 -->
                        <td><?= $value->approvalOn ?></td>
                        <td><?= ($value->approve_status_name == 'Approved') ? $value->approve_by_name : ''; ?></td>
                        <!-- <td><a class="btn action_btn" href="javascript:void(0)" rel="<?= $value->id; ?>" title="Question Answer" style="color: #575962;" ><i class="fa fa-file"></i></a></td> -->
                    </tr>
                    <?php
                    endforeach;
                    ?>
                </tbody>
            </table>
            <!-- </div> -->
        </div>
    </div>
</div>

<div class="modal fade" id="question_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Reservations Question Answer
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="question_div">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
$('#sample_1').dataTable({
    "scrollX": true,
    // scrollY: 450,
    // fixedHeader: true,
    pageLength: 5,
    dom: 'Bfrtip',
    order: [],
    buttons: [{
            extend: 'excel',
            text: 'Export to Excel'
        } //'excel'
    ],

});

$("#sample_1").on("click", ".action_btn", function() {
    var reservation_id = $(this).attr("rel");
    if (reservation_id) {
        $.ajax({
            type: 'get',
            url: site_url + 'admin/facility_reservations/web/FacilityWebController/myReservationsQuestionList',
            data: {
                reservation_id: reservation_id
            },
            success: function(response) {
                $(".question_div").html(response);
                $('#question_model').modal('toggle');
            }
        });
    }
});
</script>