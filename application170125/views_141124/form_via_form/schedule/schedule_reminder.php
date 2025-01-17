<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="row mb-2">
                <?php
                $url_back = site_url()."admin/formviaform/schedule/list/".$scheduledata->fvf_main_form_id;
                ?>
                <a href="<?=$url_back;?>" class="btn btn-secondary" style="float: right;">Back</a>
            </div>
            <div class="row">
                <div class="col-md-12 pl-0">
                    <div class="m-portlet m-portlet--tab">
                        <div class="m-portlet__head">
                            <div class="m-portlet__head-caption">
                                <div class="m-portlet__head-title">
                                    <span class="m-portlet__head-icon m--hide">
                                        <i class="la la-gear"></i>
                                    </span>
                                    <h3 class="m-portlet__head-text">
                                        Schedule Reminder (Schedule-ID : <?=$fvf_schedule_id;?>)
                                    </h3>
                                </div>
                            </div>
                        </div>
                        
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <form class="m-form m-form--fit m-form--label-align-right" id="ifBlockForm" method="post" action="<?=site_url();?>admin/formviaform/schedule/reminder-store">

                            <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
                            
                            <input type="hidden" name="fvf_main_form_id" value="<?=$form_id?>">
                            <input type="hidden" name="fvf_schedule_id" value="<?=$fvf_schedule_id?>">

                            <div class="m-portlet__body">
                                <div class="main_form">
                                    <div class="row col-md-12">
                                        <div class="col-md-4 mb-3">
                                            <label>Type</label>
                                            <div class="radio-group">
                                                <input type="radio" name="reminder_type" value="1" class="checkbox mr-2" checked>Reminder
                                                <input type="radio" name="reminder_type" value="2" class="checkbox mr-2">Escalation
                                            </div>
                                        </div>
                                        <div class="col-md-8 mb-3">
                                            <label>Day</label>
                                            <div class="radio-group">
                                                <input type="radio" name="is_next_day" value="0" class="checkbox mr-2" checked>Current
                                                <input type="radio" name="is_next_day" value="1" class="checkbox mr-2">Next
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Time</label>
                                            <input type="time" required name="reminder_time" class="form-control">              
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label>Users (Leave blank for all users)</label>
                                            <select class="form-control" id="user_ids" name="user_ids[]" style="width: 100%;" multiple>
                                                <option value=""></option>
                                                <?php foreach($users as $user):?>
                                                    <option value="<?=$user->user_id;?>"><?=$user->name;?></option>
                                                <?php endforeach;?>
                                            </select>
                                        </div>
                                        <div class="col-md-8 mb-3" id="questionOptionsValue">
                                            <label class="form-label">Push Message / Mail Subject</label>
                                            <textarea name="reminder_message" class="form-control" required></textarea>
                                        </div>
                                        <div class="col-md-8 mb-3">
                                            <label class="form-label">Mail Content</label>
                                            <textarea class="summernote form-control" name="reminder_mail_content" rows="6"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet__foot m-portlet__foot--fit">
                                <div class="m-form__actions">
                                    <div class="row">
                                        <div class="col-10">
                                            <button type="Submit" class="btn btn-success">
                                                Submit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet m-portlet--mobile col-md-12">
            <div class="m-portlet__body">
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Message</th>
                            <th>Users</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            foreach($list as $key => $value):
                                $user_names = "";
                                if($value->user_ids):
                                    $user_names = $this->User->getUsernamesFromIds($value->user_ids);
                                endif;
                        ?>
                            <tr>
                                <td><?=$key+1;?></td>
                                <td><?=$value->reminder_type == 1 ? 'Reminder' : 'Escalation';?></td>
                                <td><?=$value->is_next_day ? 'Next' : 
                                'Current';?></td>
                                <td><?=date('h:i A',strtotime($value->reminder_time));?></td>
                                <td><?=$value->reminder_message;?></td>
                                <td><?=$user_names;?></td>
                                <?php
                                $deleteUrl = site_url('admin/formviaform/schedule/reminder-delete/'.$value->id);
                                ?>
                                <td class="text-center"><a onclick="showSweetAlert('<?=$deleteUrl?>')"><i class="fa fa-trash-o deleteIcon"></i></a></td>
                            </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/summernote.js" type="text/javascript"></script>
<script type="text/javascript">
    $("#reminder_type").select2({
        placeholder:"Select Frequency"
    });
    $("#user_ids").select2({
        placeholder:"Select User"
    })
    $("#sample_1").DataTable();
</script>