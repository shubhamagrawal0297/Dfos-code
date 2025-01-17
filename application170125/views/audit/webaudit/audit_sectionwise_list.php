<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Pending{
		border-left: 9px solid orange;
	}
	.Submitted{
		border-left: 9px solid blue;
	}
	.Completed{
		border-left: 9px solid green;
	}
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
</style>
<div class="m-content" style="height: 500px;overflow-y: scroll;">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Section List</strong>
			</div>
			<?php
				if($section_list !='' && count($section_list) > 0) {

					foreach ($section_list as $key => $value) {

						if(isset($audit_unique_id) && $audit_unique_id !=''){
							$url_redirect = site_url()."admin/audit/draft/view/".$audit_unique_id."?section_id=".$value->section_id;
						}else {
							$url_redirect = site_url()."admin/audit/question/list?checksheet_id=".$value->checksheet_id."&location_id=".$location_id."&department_id=".$department_id."&section_id=".$value->section_id;
						}
			?>

				<a style="color: black;text-decoration: none;" href="<?=$url_redirect;?>">
					<div class="AuditView <?=$value->section_audit_status;?>">
						<p><?=$value->section_name;?></p>
					</div>
				</a>
			<?php
					}
				}
			?>
		</div>
	</div>
</div>
		
<?php $this->load->view("layout/footer");?>

<script type="text/javascript">
	//$(".TaskTome").addClass("m-menu__item--active");
</script>