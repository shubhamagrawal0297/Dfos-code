<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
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
								Notification
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/notification/insert" id="userInsert" novalidate>

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
					<div class="m-portlet__body">
						<div class="row col-md-12">
							<div class="col-md-12">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Notification<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="text" value="" name="notification" required="">
								</div>
							</div>
						</div>

						<div class="row col-md-12"  style="margin-top: 20px;">
							<div class="col-md-12">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										User<span id="alert">*</span>
									</label>
									<select class="form-control m-select2" id="userlistNoti" name="user_id[]" multiple required>
										<!-- <option value="All">All</option> -->
										<?php
											foreach ($user_list as $key => $value) {
										?>
											<option value="<?=$value->user_id;?>"><?=$value->firstname." ".$value->lastname;?></option>
										<?php 
											} 
										?>
									</select>
								</div>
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

	<div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <div id="questionListFilter">
                <table class="m-datatable" id="html_table" width="100%">
                    <thead>
                        <tr>
                            <th title="Field #2">
                                Sender Name
                            </th>
                            <th title="Field #2">
                                Receiver Name
                            </th>
                            <th title="Field #4">
                                Subject
                            </th>
                            <th title="Field #4">
                                Message
                            </th>
                            <th>
                            	Date
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($notification_list !=''){
                                foreach ($notification_list as $key => $value) {
                        ?>
                        <tr>
                            <td>
                                <?=$value->sender_name;?>
                            </td>
                            <td>
                                <?=$value->receiver_name;?>
                            </td>
                            <td>
                                <?=$value->subject;?>
                            </td>
                            <td>
                                <?=$value->message;?>
                            </td>
                            <td>
                                <?=date("Y-m-d",strtotime($value->created_at));?>
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <!--end: Datatable -->
        </div>
    </div>

</div>

	
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript">
	$('#userlistNoti').select2({
		placeholder:"Select User"
    }); 
</script>