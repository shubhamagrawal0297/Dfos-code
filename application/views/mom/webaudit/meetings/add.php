<?php 
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Add Meeting
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/web/meeting/store" enctype="multipart/form-data">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="id" value="<?= $editdata ? $editdata->id : ''; ?> ">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Team</label>
                                    <select class="form-control DynamicSelect" name="user_group_id">
                                        <option value="">Select Group</option>
                                        <?php foreach($user_groups as $group): ?>
                                            <option value="<?=$group->id;?>" <?=$editdata && $editdata->user_group_id == $group->id ? 'selected' : '';?>><?=$group->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="text" name="start_date" class="form-control date-picker-mom">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Frequency</label>
                                    <select class="form-control DynamicSelect" name="frequency" id="frequencyId">
                                        <option value="">Select Frequency</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="daily">Daily</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 frequency_days_cls mt-2" style="display: none;">
                                <div class="form-group">
                                    <label>Frequency Days</label>
                                    <input type="number" name="frequency_days" class="form-control" value="" min="1">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="<?=site_url();?>admin/mom/projects" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<script type="text/javascript">
    $(".DynamicSelect").select2({
        placeholder:"Select Value"
    });
    $(".date-picker-mom").datepicker({
        todayHighlight:true
    });
</script>
<script type="text/javascript">
    $("#frequencyId").on("change",function(e){
        $(".frequency_days_cls").css('display','none');
        if($(this).val() == "custom"){
            $(".frequency_days_cls").css('display','inline-block');
        }
    });
</script>