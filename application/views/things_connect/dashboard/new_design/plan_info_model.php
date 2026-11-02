<div class="modal-header">
    <h5 class="modal-title">
        Plan Quantity Information for <strong><?=$location_name;?></strong> 
    </h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="machine-tagDiv">
                    <p>Plan Production Quantity : <strong><?=$plan_production;?></strong></p>
                    <p>Actual Production Quantity : <strong><?=$actual_production;?></strong></p>
                    <p>Balance Quantity : <strong><?=$balance_quantity;?></strong></p>
                    
                </div>
            </div>
        </div>
    </div>
    <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
            <div class="row">
                <div class="col-12">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>