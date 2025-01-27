<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.1.2/css/fixedHeader.dataTables.min.css">


<style type="text/css">
	.table.table-striped thead th {
	    border: 0;
	    background: #10ABD7;
	    color: white;
	    vertical-align: middle;
	}
	button.dt-button, div.dt-button, a.dt-button{
	    background: #10ABD7;
	    padding: 5px 19px;
	    color: white;
	    font-size: 15px;
	    text-align: right;
	    border: 0;
	}
	button.dt-button:hover:not(.disabled), div.dt-button:hover:not(.disabled), a.dt-button:hover:not(.disabled){
	    background: #10ABD7;
	    border: 0;
	}
	.dt-buttons{
	    float: left;
	    margin-left: 22px;
	}
	.dataTables_wrapper.no-footer .dataTables_scrollBody{
		border-bottom: 0px; 
	}
	.columnTR th{
		background: grey !important;
		color: white;
		border: 0px;
		font-weight: bold;
	}
	.dt-buttons{
		margin-left: 0px;
	}
	.BtnActive{
		border: 1px solid black;
	}
	
	.btnChecksheet{
		background: #10ABD7 !important;
		border: 0;
	}
	.btnChecksheetActive{
		border: 2px solid black !important; 
	}
	.btnLabelList{
	    display: block;
	    font-size: 17px;
    	color: black;
	    margin-bottom: 5px;
	}
</style>

<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
	<div class="d-flex align-items-center">
		<div class="mr-auto">
			<h3 class="m-subheader__title m-subheader__title--separator">
				Dashboard
			</h3>
		</div>
	</div>
</div> -->

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<span class="m-portlet__head-icon m--hide">
						<i class="la la-gear"></i>
					</span>
					<h3 class="m-portlet__head-text">
						Audit List | <?=$dylabels->area_label;?> Name : <?=$department_name;?> | <?=$dylabels->resource_label;?> Name : <?=$location_name;?>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="col-md-12 row monthFilterDiv">
				<div class="form-group">
					Month
					<select class="form-control monthAuditFilter m-select2" id="monthAuditFilter">
						<?php
						for ($m=1; $m<=12; $m++) {
					    	$month = date('F', mktime(0,0,0,$m, 1, date('Y')));
					     	$selected_month =date("m");
						?>
						<option value="<?=$m;?>" <?=$m == $selected_month ? 'selected' : '';?>><?=$month;?></option>
						<?php } ?>
					</select>
				</div>&nbsp;&nbsp;
				<div class="form-group">
					Year
					<select class="form-control yearAuditFilter m-select2" id="yearAuditFilter">
						<?php
						$firstYear = (int)date('Y') - 2;
						$lastYear = date("Y");
						for($i=$firstYear;$i<=$lastYear;$i++)
						{
							$selected = $i == $lastYear ? "selected" : "";

						    echo '<option value='.$i.' '.$selected.'>'.$i.'</option>';
						}
						?>
					</select>
				</div>&nbsp;&nbsp;
			</div>
			<div class="form-group locationDiv">
				<strong class="btnLabelList">Checksheets</strong>
				<?php 
					if($checksheet_list !=''){
						
						foreach ($checksheet_list as $key => $value) {
				?>
					<button class="btn btn-primary btnChecksheet <?=$key == 0 ? 'btnChecksheetActive' :'';?>" rel="<?=$value->checksheet_id;?>"><?=$value->checksheet_name;?></button>
				<?php
						}
					}
				?>
			</div>
			<div id="filter_div">
				
			</div>
			<!--end: Datatable -->
		</div>
	</div>
</div>	
<?php $this->load->view("layout/footer");?>

<!-- <script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script> -->

<!-- datatable export -->
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js "></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js "></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>

    <!-- datatable old required js -->
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/Scroller/js/dataTables.scroller.min.js"></script>
  <script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/plugins/bootstrap/dataTables.bootstrap.js"></script>

  <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.1.2/js/dataTables.fixedHeader.min.js"></script>
  <script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!--  end  -->

<script type="text/javascript">
	$('#monthAuditFilter').select2({
		placeholder:"Select Month"
    });  
	$('#yearAuditFilter').select2({
		placeholder:"Select Year"
    });

var location_id = "<?=$location_id;?>";

$('.monthAuditFilter').on('change',function(e){
    e.preventDefault();
    AuditFilter();
}).trigger("change"); 

$('.yearAuditFilter').on('change',function(e){
    e.preventDefault();
    AuditFilter();
}).trigger("change"); 

$('.btnChecksheet').on('click',function(e){
    e.preventDefault();
    $(".btnChecksheet").removeClass("btnChecksheetActive");
    $(this).addClass("btnChecksheetActive");
    AuditFilter();
});    

function AuditFilter()
{
	var checksheet_id = $(".btnChecksheetActive").attr("rel");
    var month = $(".monthAuditFilter option:selected").val();
    var typefilter = $(".BtnActive").attr("rel");
    var year = $(".yearAuditFilter option:selected").val();
    
    if(checksheet_id !='' || $month !='')
    {
        $.ajax({
            type: 'GET',
            url: site_url+"admin/audit/ChecksheetAuditController/auditDetailFilterMonth",
            data : {month:month,year:year,location_id:location_id,typefilter:typefilter,checksheet_id:checksheet_id},
            success: function (data)
            {
                $("#filter_div").html(data);
            }
        });
    }
}

</script>

<script type="text/javascript">
	$(".auditDatabase").addClass("m-menu__item--active");
</script>