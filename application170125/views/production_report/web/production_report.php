<?php 
	$array_logo = array("name_logo"=>"yes","login_logo"=>"yes");
	$logo_data = $this->Sitefunction->logoUrlsDynamic($array_logo);
	$name_logo = $logo_data['name_logo'];
	$login_logo = $logo_data['login_logo'];
	$loomtotal = 0;$kgtotal = 0;
	$shifta_total = 0;$shifta_kg = 0;
	$shiftb_total = 0;$shiftb_kg = 0;

?>
<!DOCTYPE html>
<html lang="en" >
	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>
			<?=APP_TITLE;?> | Dashboard
		</title>
		<meta name="description" content="Latest updates and statistic charts">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta http-equiv="Cache-Control" content="no-cache" />
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!--begin::Web font -->
		<script src="<?=site_url();?>assets/externaljscss/jquery/webfont.js"></script>
		<script>
          WebFont.load({
            google: {"families":["Montserrat:300,400,500,600,700","Roboto:300,400,500,600,700"]},
            active: function() {
                sessionStorage.fonts = true;
            }
          });
		</script>
		<!--end::Web font -->
        <!--begin::Base Styles -->
		<link href="<?=site_url();?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
		<link href="<?=site_url();?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
		<!--end::Base Styles -->
		<!-- <link rel="shortcut icon" href="<?=site_url();?>assets/image_used/favicon.png" /> -->
		<!-- <link rel="shortcut icon" href="<?=site_url();?>assets/image_used/logo_login.png" /> -->
		<link rel="shortcut icon" href="<?=$login_logo;?>" />
		<link href="<?=site_url();?>assets/css/custom.css?<?=time();?>" rel="stylesheet" type="text/css" />
		<style type="text/css">
			thead#tblHead{
		        position: sticky;
		        top: 0;
		    }
		    div.datefilter{
		    	background-color: #041564;
		    	color: #ffffff;
		    }
		    .AuditView{
				background: white;
			    padding: 16px;
			    margin-bottom: 15px;
			}
			#table_shift > thead{
				background: #041564 !important;
				color: #ffffff;
			}
		</style>
		</head>
	<!-- end::Head -->
    <!-- end::Body -->
	<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >

	<div id="loading_ajax"></div>
	<!-- <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body"> -->
	<div class="m-content" style="overflow:hidden;" >
		<div class="row">
			<div class="col-md-12">
				<div class="AuditView">
					<div class="AuditData row">
						<div class="col-md-12">
							<div class="datefilter row mb-3" >
								<div class="col-md-4">
									<h5 class="m-portlet__head-text mt-3">Loom Total Production : <span id="loomtotal"></span></h5>
								</div>
								<div class="col-md-5"></div>
								<div class="col-md-2">
									<input class="form-control form-control-inline mt-2 mb-2" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?= !empty($today) ? date('m/d/Y',strtotime($today)) : date('m/d/Y');?>" placeholder="Date" />
								</div>
								<div class="col-md-1">
									<button class="btn default applydatefilter mt-2 mb-2">Apply</button>
								</div>
							</div>
							<div class="datefilter row mb-3" >
								<div class="col-md-3">
									<h5 class="m-portlet__head-text mt-3 mb-3">A-Shift(6:30 AM to 6:30 PM) : <span id="shifta_total"></span></h5>
								</div>
								<div class="col-md-6"></div>
								<div class="col-md-3">
									<h5 class="m-portlet__head-text mt-3 mb-3">B-Shift(6:30 PM to 6:30 AM) : <span id="shiftb_total"></span></h5>
								</div>
							</div>
							<div id="filter_div" style="overflow-x: auto;max-height:550px;">
							</div>
							<hr><br>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- </div> -->
	<footer class="m-grid__item		m-footer " style="position: absolute;margin-bottom: -20px; background-color: #f2f3f8;box-shadow:none;" ><!-- style="display: none;" -->
		<div class="m-container m-container--fluid m-container--full-height m-page__container">
			<div class="m-stack m-stack--flex-tablet-and-mobile m-stack--ver m-stack--desktop">
				<div class="m-stack__item m-stack__item--left m-stack__item--middle m-stack__item--last" style="text-align:right;">
					<span class="m-footer__copyright">
						Copyright &copy; <?=date('Y');?> All Right Reserved | Designed & Developed by NRV DesignX Pvt Ltd
					</span>
				</div>
				
			</div>
		</div>
	</footer>
</div>
<script type="text/javascript">
	var site_url = "<?=site_url();?>";
</script>	
<!--begin::Base Scripts -->
<script src="<?=site_url();?>assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/base/scripts.bundle.js" type="text/javascript"></script>
<!--end::Base Scripts -->   
<!--begin::Page Snippets -->
<script src="<?=site_url();?>assets/app/js/dashboard.js" type="text/javascript"></script>
<!--end::Page Snippets -->

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/validator/validation.js?<?=time();?>" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/serverJS/serverAjaxCall.js?<?=time();?>" type="text/javascript"></script>
</body>
	<!-- end::Body -->
</html>

<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#table_shift').dataTable({
    	"paging":   false,
    	"info":     false,
        order: [],
        // dom: 'Bfrtip',
        // buttons: [
        //     {extend: 'excel', text: 'Export to Excel'}	//'excel'
        // ],
        //"paging": false,
    });
    
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    
    $(document).ready(function(){
    	updateReport();
    });

    $('.applydatefilter').on('click',function(e){
		e.preventDefault();
		updateReport();
		
	});
	function updateReport(){
		var shift_id = <?=$shift_id;?>;
		var fromdate = $('input[name=fromdate').val();
		var fvf_main_form_id = '<?=$fvf_main_form_id?>';
		if(!fromdate){
			alert("Please Select Date");
			return false;
		}
		$.ajax({
			type: 'GET',
			url: site_url+"admin/form_via_form/FormViaFormWebController/productionReportfilterNew",
			data : {fromdate:fromdate,fvf_main_form_id:fvf_main_form_id},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	}
</script>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"Select Resources",
		allowClear: true
    });
    $('.ProductSelect').select2({
		placeholder:"Select Product type",
		allowClear: true
    });
    $("#product_type").on("change",function (){
    	// $("#location_id").val('').change();
    });
    $("#location_id").on("change",function (){
    	$("#product_type").val('').change();
    });
</script>