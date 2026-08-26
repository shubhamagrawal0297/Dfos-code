<style>
    .ticket-data{
        /* margin-left: 15px; */
    }
</style>
<form class="m-form m-form--fit m-form--label-align-right" method="post" id="ticketClosureForm" action="<?=site_url();?>admin/TicketController/closeTicket" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="ticket_id" value="<?=$ticket_data->id?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group" style="width: 100%;">
                    <div class="ticket-data">
                        <p>Ticket No : <strong><?=$ticket_data->service_ticket_no;?></strong></p>
                        <p>Service Subject : <strong><?=$ticket_data->service_subject?></strong></p>
                        <p>Status : <strong><?=($ticket_data->status == 1 ? 'Pending' : 'Completed')?></strong></p>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="issue_related_to">Issue Related To</label>
                    <input class="form-control m-input" type="text" value="" id="issue_related_to" name="issue_related_to" required="">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="closure_remark">Closure Remark</label>
                    <input class="form-control m-input" type="text" value="" id="closure_remark" name="closure_remark" required="">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="closure_attachment">Add Attachment</label>
                    <!-- <input class="form-control m-input" type="file" value="" id="closure_attachment" name="closure_attachment" required=""> -->
                    <input type="file" name="closure_attachment" class="form-control" accept="image/png, image/gif, image/jpeg" id="closure_attachment" required="">
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success" id="closureSubmitBtn">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</form>
