<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 
?>
<div class="m-content">

    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Material Update
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/material/stockupdate/store" enctype="multipart/form-data">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <div class="m-portlet__body">
                        
                        <div class="row col-md-12" style="margin-top: 10px;">
                            <div class="col-md-8">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Material Update
                                    </label>
                                    <input class="form-control m-input" type="file" name="material_update_file" required="">
                                    <a style="margin-top: 15px" href="<?=site_url();?>sample_csv/material_stock_update_samplefile.xlsx" download>Download sample file</a>
                                </div>
                            </div>
                            <?php if($user_role == 2){ ?>
                            <div class="col-md-4">
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Plants
                                    </label>
                                    <select class="form-control m-select2" name="plant_id" id="plant_id" required>
                                        <option value="">---Select Plant---</option>
                                        <?php
                                            foreach($plant_list as $key => $value)
                                            {
                                        ?>
                                            <option value="<?=$value->plant_id;?>"><?=$value->plant_name;?></option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <?php }else{ ?>
                                <input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
                            <?php } ?>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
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
            
<?php $this->load->view("layout/footer");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#plant_id').select2({
        placeholder:"Select Plant"
    });
</script>
