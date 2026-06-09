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
                <div class="form-group">
                    <label for="loss_category">Loss Category</label>
                    <select class="form-control m-input" id="loss_category" name="loss_category" required="">
                        <option value="">Select Loss Category</option>
                        <?php foreach($loss_category as $category): ?>
                            <option value="<?=$category->fvf_main_field_option_name?>" <?=($edit_data->loss_category == $category->fvf_main_field_option_name) ? 'selected' : ''?> ><?=$category->fvf_main_field_option_name?></option>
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
                            <option value="<?=$reason->fvf_main_field_option_name?>" <?=($edit_data->loss_reason == $reason->fvf_main_field_option_name) ? 'selected' : ''?> ><?=$reason->fvf_main_field_option_name?></option>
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
                            <option value="<?=$dept->fvf_main_field_option_name?>" <?=($edit_data->department == $dept->fvf_main_field_option_name) ? 'selected' : ''?> ><?=$dept->fvf_main_field_option_name?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="remark">Remark</label>
                    <textarea class="form-control m-input" id="remark" name="remarks" rows="3" placeholder="Enter remark..."><?=isset($edit_data->remark) ? $edit_data->remark : ''?></textarea>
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
