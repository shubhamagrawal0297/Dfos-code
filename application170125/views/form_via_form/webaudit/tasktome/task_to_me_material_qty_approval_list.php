<?php $this->load->view("layout/header"); ?>

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
                        <a href="<?=site_url().'admin/web/formviaform/main/auditedforms'; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Task To Me
					</h3>
				</div>
			</div>
		</div>
        <div class="m-portlet__body">
        <?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_header",['activebtn'=>$activebtn]); ?>
		<?php print_r($material_qty_approval_list); ?>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>