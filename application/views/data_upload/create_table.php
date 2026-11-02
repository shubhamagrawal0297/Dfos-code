<?php $this->load->view("layout/header");?>
<div class="m-content">

    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Column List (<b><?=$table;?></b>)
                            </h3>
                            <div style="text-align: right;margin: 10px;">
                                <a class="btn btn-secondary" href="">Back</a>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/data_upload/table_insert">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                    <div class="m-portlet__body">
                    <input class="form-control m-input" type="hidden" value="<?=$table;?>" name="table_name">
                    <input class="form-control m-input" type="hidden" value="<?=$table_for;?>" name="table_for">
                    <input class="form-control m-input" type="hidden" value="<?=$allow_delete;?>" name="allow_delete">
                    <input class="form-control m-input" type="hidden" value="<?=$allow_replace;?>" name="allow_replace">
                        <?php 
                        if($column !='')
                        {
                            for ($i = 0; $i < $column; $i++) :
                                ?>
                       <div class="row col-md-12" style="margin-top: 10px;">
                            <div class="col-md-4"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Column Name <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="" id="example-email-input" name="column_name[]" required="">
                                </div>
                            </div>  
                            <div class="col-md-4"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Type <span id="alert">*</span>
                                    </label>
                                    <select class="form-control" name="field_type[]" required>
                                        <option value="">---Select Data Type---</option>
                                            <option value="INT">Numeric</option>
                                            <option value="VARCHAR" selected>Alpha Numeric</option>
                                            <option value="DECIMAL">Decimal</option>
                                            <option value="DATE">Date (YYYY-MM-DD)</option>
                                    </select>
                                </div>

                            </div>
                            <div class="col-md-4"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Comments
                                    </label>
                                    <input class="form-control m-input" type="text" value="" id="example-email-input" name="comment[]">
                                </div>
                            </div>
                            <!-- <div class="col-md-3"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        No. of Column
                                    </label>
                                    <input class="form-control m-input" type="text" value="" id="example-email-input" name="subresource_name" required="">
                                </div>
                            </div> -->
                        </div>
                        <?php endfor; } ?>    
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

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>