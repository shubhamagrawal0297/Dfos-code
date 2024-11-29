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

	.btnDepartment{
		background: white !important;
	    color: #000;
	    font-size: 16px;
	    border: 2px solid lightgray; 
	}
	.btnDepartmentActive{
		border: 2px solid black !important; 
	}
	.btnLabelList{
	    display: block;
		font-size: 17px;
		color: black;
	    margin-bottom: 5px;
	}
</style>

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<span class="m-portlet__head-icon m--hide">
						<i class="la la-gear"></i>
					</span>
					<h3 class="m-portlet__head-text">
						<?=$dylabels->area_label;?> & <?=$dylabels->resource_label;?> List
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="form-group locationDiv">
				<strong class="btnLabelList"><?=$dylabels->area_label;?></strong>
				<?php 
				
					if($department_list !='') {

					foreach ($department_list as $key => $value) {
						if (strpos($value->department_name, 'Safety') !== false) {
							$dpt_imagename = "dptsafety.png";
						}else if(strpos($value->department_name, 'Quality') !== false){
							$dpt_imagename = "dptquality.png";
						}else{
							$dpt_imagename = "dptelse.png";
						}
				?>
					<button class="btn btnDepartment <?=$key == 0 ? 'btnDepartmentActive' :'';?>" rel="<?=$value->department_id;?>"><img src="<?=site_url();?>assets/image_used/dpt/<?=$dpt_imagename;?>" width="50" style="margin-right: 7px;"><?=$value->department_name;?></button>
				<?php
						}
					}
				?>
			</div>
			<div id="filter_div">
				<div class="form-group">
                    <span class="btn btn-blueButton resetFilter">Reset</span>
                </div>
				<table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
					<thead>
						<tr>
							<th title="Field #2">
								<?=$dylabels->resource_label;?>
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if($location_list !=''){

								foreach ($location_list as $key => $value) {
						?>
						<tr>
							<td>
								<a href="<?=site_url();?>admin/audit/detail/<?=$value->location_id;?>"><?=$value->location_name;?></a>
							</td>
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

<!--  end  -->

<script type="text/javascript">
    $('#sample_1').dataTable( {
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        buttons: [
	        {
	            extend: 'excel',
	            text: 'Export to excel',
	            key: {
	                key: 'p',
	                altkey: true
	            }
	        }
	    ]
    });

    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	order: [],
	        dom: 'lBfrtip',
	        "scrollX": true,
	        buttons: [
		        {
		            extend: 'excel',
		            text: 'Export to excel',
		            key: {
		                key: 'p',
		                altkey: true
		            }
		        }
		    ]
	    });
    });
</script>

<script type="text/javascript">

$('.btnDepartment').on('click',function(e){

    e.preventDefault();

    var department_id = $(this).attr("rel");

    $(".btnDepartment").removeClass("btnDepartmentActive");
    $(this).addClass("btnDepartmentActive");

    if(department_id !='')
    {
        $.ajax({
            type: 'GET',
            url: site_url+"admin/audit/ChecksheetAuditController/departmentAuditListFilter",
            data : {department_id:department_id},
            success: function (data)
            {
                $("#filter_div").html(data);
            }
        });
    }
});    
</script>