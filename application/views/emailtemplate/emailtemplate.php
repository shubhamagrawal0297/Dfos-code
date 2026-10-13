<?php $this->load->view("layout/header");?>
<div class="m-content">

	<div class="m-portlet m-portlet--mobile">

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
	                                Email Template
	                            </h3>
	                        </div>
	                    </div>
	                </div>
	                <?php $this->load->view("layout/flash_messages"); ?>
	                <!--begin::Form-->
	                <form class="m-form m-form--fit m-form--label-align-right" id="email_temp_form" method="post" action="<?=site_url();?>admin/emailtemplate/edit/<?=$template_id;?>">

	                	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

	                    <div class="m-portlet__body">
	                    	<div class="form-group m-form__group row">
	                            <label for="example-email-input" class="form-label">
	                                Template List <span class="required-star">*</span>
	                            </label>
	                            <select name="template_id" class="form-control m-select2 onchangedropdown" id="template_id" required>
	                            	<?php
	                            		foreach ($template_list as $key => $value) {
	                            	?>
	                            		<option value="<?=$value->email_template_id;?>" <?php if($this->uri->segment($this->uri->total_segments()) == $value->email_template_id){
										echo "selected"; }?>><?=$value->title;?></option>
	                            	<?php
	                            		}
	                            	?>
	                            	
	                            </select>
	                        </div>
	                        <div class="form-group m-form__group row">
	                            <label for="example-email-input" class="form-label">
	                                Subject <span class="required-star">*</span>
	                            </label>
	                            <input class="form-control m-input" type="text" value="<?=isset($template_data) ? $template_data->subject : '';?>" id="example-email-input" name="subject" required="">
	                        </div>
	                        <div class="form-group m-form__group row">
								<label for="example-email-input" class="form-label">
	                                Message <span class="required-star">*</span>
	                            </label>
								<div class="col-md-12">
									<textarea class="summernote form-control" name="message" rows="6" required><?=isset($template_data) ? $template_data->message : '';?></textarea>
								</div>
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
</div>
			
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/summernote.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">
$(function(){
  $(".onchangedropdown").change(function(){
    window.location= "<?php echo base_url('/admin/emailtemplate/list'); ?>" +'/'+ $(this).val()
  });
});

$('#template_id').select2({
	placeholder:"Select Template"
});  
</script>