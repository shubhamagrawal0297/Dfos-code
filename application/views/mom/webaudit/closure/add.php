<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .ab_pr_label{
        font-size: 15px;
        vertical-align: super;
        margin-left: 10px;
    }
    .ab_pr_radio{
        width: 20px;
        height: 20px;
    }
</style>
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
                                Meeting Closure
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/web/meetings/closure/store" enctype="multipart/form-data">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="meeting_id" value="<?= $meeting_id; ?>">

                    <input type="hidden" name="date" value="<?= $date; ?>">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Project Name</label>
                                    <input type="text" name="project_name" class="form-control" value="" autofocus>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Projects Types</label>
                                    <select class="form-control DynamicSelect" name="project_type_id">
                                        <?php foreach($meeting_data->project_types as $project): ?>
                                            <option value="<?=$project->id;?>"><?=$project->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Mark Attendance</label>
                                    <table class="table table-bordered">
                                    <?php foreach($meeting_data->meeting_users as $mtng_user):?>
                                        <tr>
                                            <td><?=$mtng_user->name;?></td>
                                            <td>
                                                <input type="radio" name="meeting_users[<?=$mtng_user->user_id;?>]" value="1" class="ab_pr_radio"><span class="ab_pr_label">Present</span>
                                            </td>
                                            <td>
                                                <input type="radio" name="meeting_users[<?=$mtng_user->user_id;?>]" value="2" class="ab_pr_radio"><span class="ab_pr_label">Absent</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Project Document</label>
                                    <input type="file" name="closure_document" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Remark</label>
                                    <textarea class="form-control" name="remark"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Is Final Meeting</label>
                                    <input type="checkbox" name="is_final_meeting" value="1" style="width:18px;height: 18px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="<?=site_url();?>admin/mom/web/meetings/calendar" class="btn btn-secondary">Cancel</a>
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