<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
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
                                Add Trip
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/ttat/trip/store">
                    
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <input type="hidden" name="id" value="<?= $editdata ? $editdata->id : ''; ?> ">

                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Trip Name" required="" value="<?=$editdata ? $editdata->name : '';?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Latitude</label>
                                    <input type="text" name="latitude" class="form-control" placeholder="Enter Latitude" required="" value="<?=$editdata ? $editdata->latitude : '';?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Longitude</label>
                                    <input type="text" name="longitude" class="form-control" placeholder="Enter Longitude" required="" value="<?=$editdata ? $editdata->longitude : '';?>" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Type</label>
                                <div class="radio-inline">
                                    <label class="radio">
                                    <input type="radio" name="triptype" value="0" required="" <?= $editdata && $editdata->triptype == 0 ? 'checked' : ''; ?> style="width: 20px;height: 20px;" >
                                    <span></span>Source</label>
                                    <label class="radio ml-3">
                                    <input type="radio" name="triptype" value="1" required="" <?= $editdata && $editdata->triptype == 1 ? 'checked' : ''; ?> style="width: 20px;height: 20px;">
                                    <span></span>Destination</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                                <a href="<?=site_url();?>admin/ttat/trips" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>