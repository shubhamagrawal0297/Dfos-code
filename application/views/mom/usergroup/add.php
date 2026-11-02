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
                                Add User-group
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/user-group/store">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">


                    <input type="hidden" name="id" value="<?= $editdata ? $editdata->id : ''; ?>">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Team Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Team Name" required="" value="<?=$editdata ? $editdata->name : '';?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Users</label>
                                    <select class="form-control DynamicSelect" name="group_users[]" multiple>
                                        <option value="">Select Users</option>
                                        <?php 
                                            foreach($users as $user): 
                                                $selected = "";
                                                if($editdata && is_array($editdata->group_users) && in_array($user->user_id,$editdata->group_users)){
                                                    $selected = "selected";
                                                }
                                        ?>
                                            <option value="<?=$user->user_id;?>" <?=$selected;?>><?=$user->name;?></option>
                                        <?php endforeach;?> 
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2">
                                <div class="form-group">
                                    <label>Team Guide</label>
                                    <select class="form-control DynamicSelect" name="group_guide">
                                        <option value="">Select Guide</option>
                                        <?php foreach($users as $user): ?>
                                            <option value="<?=$user->user_id;?>" <?=$editdata && $editdata->group_guide == $user->user_id ? 'selected' : '';?>><?=$user->name;?></option>
                                        <?php endforeach;?> 
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2">
                                <div class="form-group">
                                    <label>Facilitator</label>
                                    <select class="form-control DynamicSelect" name="group_leader">
                                        <option value="">Select Facilitator</option>
                                        <?php foreach($users as $user): ?>
                                            <option value="<?=$user->user_id;?>" <?=$editdata && $editdata->group_leader == $user->user_id ? 'selected' : '';?>><?=$user->name;?></option>
                                        <?php endforeach;?> 
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="<?=site_url();?>admin/mom/user-groups" class="btn btn-secondary">Cancel</a>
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
</script>