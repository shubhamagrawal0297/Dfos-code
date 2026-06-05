<style>
    .ticket-data{
        /* margin-left: 15px; */
    }
</style>
<form class="m-form m-form--fit m-form--label-align-right" method="post" id="ticketClosureForm" action="<?=site_url();?>admin/things_connect/ThingsConnectReportController/productionLossUpdate" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="row_id" value="<?=$row_id?>">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group" style="width: 100%;">
                    <div class="ticket-data">
                        <!-- <p>Ticket No : <strong><?=$edit_data->service_ticket_no;?></strong></p>
                        <p>Service Subject : <strong><?=$edit_data->service_subject?></strong></p>
                        <p>Status : <strong><?=($edit_data->status == 1 ? 'Pending' : 'Completed')?></strong></p> -->
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="loss_category">Loss Category</label>
                    <select class="form-control m-input" id="loss_category" name="loss_category" required="">
                        <option value="">Select Loss Category</option>
                        <?php foreach($loss_category as $category): ?>
                            <option value="<?=$category->fvf_main_field_option_name?>"><?=$category->fvf_main_field_option_name?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="loss_reason">Loss Reason</label>
                    <select class="form-control m-input" id="loss_reason" name="loss_reason" required="">
                        <option value="">Select Loss Reason</option>
                        <?php foreach($loss_reason as $reason): ?>
                            <option value="<?=$reason->fvf_main_field_option_name?>"><?=$reason->fvf_main_field_option_name?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="department">Department</label>
                    <select class="form-control m-input" id="department" name="department" required="">
                        <option value="">Select Department</option>
                        <?php foreach($department as $dept): ?>
                            <option value="<?=$dept->fvf_main_field_option_name?>"><?=$dept->fvf_main_field_option_name?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="Submit" class="btn btn-success">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</form>
