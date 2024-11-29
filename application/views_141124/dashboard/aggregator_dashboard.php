<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style type="text/css">
	span#module_name_text{
		display: none !important;
	}
</style>
<div class="m-content">

	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row mt-4" style="display:inline-flex;">
                	<div class="col-md-6"> 
	                	<div class="m-portlet__head-caption">
	                        <div class="m-portlet__head-title">
	                            <span class="m-portlet__head-icon m--hide">
	                                <i class="la la-gear"></i>
	                            </span>
	                            <h3 class="m-portlet__head-text">
	                                Aggregator Dashboard
	                            </h3>
	                        </div>
	                    </div>
	                </div>
                	<div class="col-md-6 text-right">
                		<select class="form-control m-input" id="modulechange" style="width: 40%;margin-left: auto;" >
                			<option value="">Select Module</option>
                			<?php if(!empty($module_list)) : ?>
                				<?php foreach ($module_list as $mkey => $mvalue) : ?>
                					<option value="<?=$mvalue->module_id;?>" <?=$module_list[0]->module_id == $mvalue->module_id ? 'selected' : '';?> ><?=$mvalue->module_name;?></option>
                				<?php endforeach; ?>
                			<?php endif; ?>
                		</select>
                	</div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<div class="m-portlet__body pt-0">
					<div class="row">
						<iframe name="iframe1" id="iframe1" frameborder=0 src="<?=site_url();?>admin/module/dashboard/selection?module_id=<?=$module_id?>&view_type=iframeview" style="width: 100%;height: 1200px;"></iframe>
					</div>
				</div>
            </div>
        </div>
    </div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<script type="text/javascript">
	// location.reload();
	$("#modulechange").on("change", function(){
		var module_id = $(this).val();
		// alert(module_id);
		var url = "<?=site_url();?>"+"admin/module/dashboard/selection?module_id="+module_id+"&view_type=iframeview";
		var ifr = document.getElementsByName('iframe1')[0];
    	ifr.src = url;
	});
	$(document).ready(function(){

    	var ifr = document.getElementsByName('iframe1')[0];
    	ifr.src = ifr.src;
    	// location.reload();
	});
</script>