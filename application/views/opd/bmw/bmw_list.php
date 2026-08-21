<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$user_name = $this->session->userdata("is_user_logged_in")['USER_NAME'];

$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$dylabels = $this->Sitefunction->getDynamicLables();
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
							BMW Form
						</h3>
					</div>
				</div>
			</div>
			<?php $this->load->view("layout/flash_messages"); ?>
			<!--begin::Form-->
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/opd/bmw/form/add');?>" id="userInsert" novalidate> 
			<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
            <div class="row col-md-12" style="margin-top: 20px;">
				<div class="col-md-2">
					<div class="form-group m-form__group row">
						<label class="form-label">
							Month 
						</label>
						<select class="form-control m-input" autocomplete="off" name="checksheet_month" required >	
							<option value="">--Select Month--</option>
							
							<?php $currentMonth = date("m"); ?>
							
							<option value='01' <?php if ($currentMonth == '01') echo 'selected';  ?>>Janaury</option>
							<option value='02' <?php if ($currentMonth == '02') echo 'selected'; ?>>February</option>
							<option value='03' <?php if ($currentMonth == '03') echo 'selected'; ?>>March</option>
							<option value='04' <?php if ($currentMonth == '04') echo 'selected'; ?>>April</option>
							<option value='05' <?php if ($currentMonth == '05') echo 'selected'; ?>>May</option>
							<option value='06' <?php if ($currentMonth == '06') echo 'selected'; ?>>June</option>
							<option value='07' <?php if ($currentMonth == '07') echo 'selected'; ?>>July</option>
							<option value='08' <?php if ($currentMonth == '08') echo 'selected'; ?>>August</option>
							<option value='09' <?php if ($currentMonth == '09') echo 'selected'; ?>>September</option>
							<option value='10' <?php if ($currentMonth == '10') echo 'selected'; ?>>October</option>
							<option value='11' <?php if ($currentMonth == '11') echo 'selected'; ?>>November</option>
							<option value='12' <?php if ($currentMonth == '12') echo 'selected'; ?>>December</option>
						</select>	
					</div>
				</div>	
				<div class="col-md-2">
					<div class="form-group m-form__group row">
						<label class="form-label">
							Year
						</label>
						<select class="form-control m-input" autocomplete="off" name="checksheet_year" required="required" id="ddlYears"></select>
					</div>
				</div>	
				<div class="col-md-6">
					<div class="form-group m-form__group row" style="margin-top: 25px;">
						<label class="form-label"></label>
						<div class="row">
							<div class="col-12">
								<button type="Submit" class="btn btn-primary">
									Submit
								</button>
								<button type="reset" class="btn btn-secondary">
									Cancel
								</button>
							</div>
						</div>
					</div>
				</div>		
			</div>
			<div class="m-form__actions">
			</div>
		  </form>
		</div>
	</div>
</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    window.onload = function () {
        //Reference the DropDownList.
        var ddlYears = document.getElementById("ddlYears");

        //Determine the Current Year.
        var currentYear = (new Date()).getFullYear(); 
        //Loop and add the Year values to DropDownList.
        for (var i = 2018; i <= currentYear; i++) {
            var option = document.createElement("OPTION");
            option.innerHTML = i;
            option.value = i;
            ddlYears.appendChild(option);
        }
		function setSelectedIndex(s, v) {
		    for ( var i = 0; i < s.options.length; i++ ) {
		        if ( s.options[i].text == v ) {
		            s.options[i].selected = true;
		            return;
		        }
		    }
		}
		setSelectedIndex(document.getElementById('ddlYears'),currentYear);
   	};
</script>