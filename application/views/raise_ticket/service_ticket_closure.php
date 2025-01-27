<style>
    .ticket-data{
        margin-left: 15px;
    }
</style>
<form class="m-form m-form--fit m-form--label-align-right" method="post" id="ticketClosureForm" action="<?=site_url();?>admin/TicketController/closeTicket" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="ticket_id" value="<?=$ticket_data->id?>">
    <div class="row modalBodyContent">
        <div class="ticket-data">
            <p>Ticket No : <?=$ticket_data->service_ticket_no?></p>
            <p>Service Subject : <?=$ticket_data->service_subject?></p>
            <p>Status : <?=($ticket_data->status == 1 ? 'Pending' : 'Completed')?></p>
        </div>
    </div>
    <hr>
    <div class="row modalBodyContent">
        <div class="col-md-12 mb-2">
            <label for="issue_related_to">Issue Related To</label>
            <input class="form-control m-input" type="text" value="" id="issue_related_to" name="issue_related_to" required="">
        </div>

        <div class="col-md-12 mb-2">
            <label for="closure_remark">Closure Remark</label>
            <input class="form-control m-input" type="text" value="" id="closure_remark" name="closure_remark" required="">
        </div>

        <div class="col-md-12 mb-2">
            <label for="closure_attachment">Add Attachment</label>
            <!-- <input class="form-control m-input" type="file" value="" id="closure_attachment" name="closure_attachment" required=""> -->
            <input type="file" name="closure_attachment" class="form-control" accept="image/png, image/gif, image/jpeg" id="closure_attachment" required="">
        </div>
    </div>
    <hr>
    <a class="btn btn-secondary">Cancel</a>
    <input type="submit" value="Submit" class="btn btn-success">
</form>
