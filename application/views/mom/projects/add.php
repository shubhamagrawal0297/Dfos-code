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
                                Add Project
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/mom/project/store" enctype="multipart/form-data">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="id" value="<?= $editdata ? $editdata->id : ''; ?>">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Project Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Project Name" required="" value="<?=$editdata ? $editdata->name : '';?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Project Owner</label>
                                    <select class="form-control DynamicSelect" name="project_owner_id">
                                        <option value="">Select Owner</option>
                                        <?php foreach($users as $user): ?>
                                            <option value="<?=$user->user_id;?>" <?=$editdata && $editdata->project_owner_id == $user->user_id ? 'selected' : '';?>><?=$user->name;?></option>
                                        <?php endforeach;?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2">
                                <div class="form-group">
                                    <label>Project Document</label>
                                    <input type="file" name="project_document" class="form-control" accept=".pdf">
                                    <?php if($editdata && $editdata->project_document): ?>
                                        <a href="<?=site_url();?>uploads/mom/project_documents/<?=$editdata->project_document;?>" target="_blank" rel="noopener">View file</a>
                                    <?php endif;?>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2">
                                <div class="form-group">
                                    <label>Project Description</label>
                                    <textarea class="form-control" name="description"><?=$editdata->description ?? '';?></textarea>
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
</script>