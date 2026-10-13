<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
	th{
		font-weight: bold !important;
	}
	.table-bordered{
		font-size: 16px;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: left;">
				<strong style="text-align: center;font-size: 15px;">Material Update</strong>
			</div>
			<?php $this->load->view("layout/flash_messages"); ?>
			<div class="m-portlet m-portlet--tab">
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/dash/material/store">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<input type="hidden" name="location_id" value="<?=$location_id;?>">

					<div class="m-portlet__body">
						<div class="col-md-12">
							<table class="table table-bordered">
								<thead>
									<th>Material</th>
									<th style="width: 20%;">New Available</th>
                                                                        <th>Action</th>
									<th >Current Available</th>
                                                                        <th >Consumed</th>
									<th>Last Updated Value</th>
									<th>Last Updated Date</th>
								</thead>
								<tbody>
									<?php
										foreach ($material_list as $key => $value) {
									?>
										<tr>
											<td><?=$value->material_name;?></td>
											<td><input type="text" name="available_stock[<?=$value->material_id;?>]" class="form-control"></td>
                                                                                        <td>
                                                                                           <!-- <button type="submit" name="add_quantity" class="btn btn-primary" title="Add Quantity"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                                                           <button type="submit" name="consume_quantity" class="btn btn-danger" title="Consumed Quantity"><i class="fa fa-minus" aria-hidden="true"></i></button> -->
                                                                                           <button type="submit" name="add_quantity" class="btn btn-primary" title="Add Quantity"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                                                        </td>
											<td><?=$value->available_stock;?></td>
                                                                                        <?php if(!$value->consume)
                                                                                                 {
                                                                                                   $value->consume = '0';
                                                                                                  } ?>
                                                                                        <td><?=$value->consume;?></td>
											<td><?=$value->last_updated_stock;?></td>
											<td><?=$value->last_updated_date;?></td>
										</tr>
									<?php
										}
									?>
								</tbody>
							</table>
						</div>
						<div class="row col-md-12">
							<div class="col-md-8 col-sm-12"></div>
							<div class="col-md-4 col-sm-12">
								<button type="submit" class="btn btn-primary">Submit</button>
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
	$(".mm_menu").addClass("m-menu__item--active");
</script>
