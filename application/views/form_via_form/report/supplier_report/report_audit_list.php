<?php $this->load->view("layout/header");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/externaljscss/toastify/toastify.min.css">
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

	/* Status Color*/
	.Pending{
		background: orange;
	}
	.Approved{
		background:green;
		color: white;
	}
	.Rejected{
		background:red;
	}
	.contain_nc{
		background: red;
	}
	.allok{
		background: green;
		color:white;
	}
	.Draft{
		background: orange;
	}
	.Completed{
		background:green;
		color: white;
	}

	body > div.success{
		background: linear-gradient(135deg, #2bc04a, #1fba3b) !important;
		color: #FFFFFF !important;
	}
	body > div.error{
		background: linear-gradient(135deg, #f01616, #fa2626) !important;
		color: #FFFFFF !important;
	}
	/* end*/
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="datefilter row mb-3">
				<div class="col-md-2">
					<label>Fromdate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_fromdate" name="fromdate" value="<?=$fromdate;?>" placeholder="From Date" />
				</div>
				<div class="col-md-2">
					<label>Todate</label>
					<input class="form-control form-control-inline" size="16" type="text" id="datepicker_todate" name="todate" value="<?=$todate;?>" placeholder="To Date" />
				</div>
				<div class="col-md-2">
					<button class="btn default applydatefilter mt-4">Apply</button>
				</div>
			</div>
			<div id="filter_div">
				<?php
					$data_arg = array("audit_list"=>$audit_list,"report_type"=>$report_type);
					$this->load->view('form_via_form/report/supplier_report/checksheet_audit_list_filter',$data_arg);
				?>
			</div>
		</div>
	</div>
</div>
<div class="modal fade" id="consumption_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width:1100px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Remark
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="consumption_div">
	        </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/toastify/toastify.min.js"></script> 

<script type="text/javascript">
	function mqtt(){

        dataSave();
        sendData();
	}
</script>

	

<script type="text/javascript">
	function dataSave(){
		
		var add_idArr = $('input[name=add_idArr').val();
		var remove_idArr = $('input[name=remove_idArr').val();
		var defaultCheckArr = $('input[name=defaultCheckArr').val();
		$.ajax({
                type:'post',
                url: site_url+'admin/form_via_form/FormViaFormReportController/remarkViewStatus',
                data: { add_idArr:add_idArr, remove_idArr:remove_idArr, defaultCheckArr:defaultCheckArr },
                
                success:function(response){
                }
          });
	 }

	function sendData()
	{  
	 	var fvf_main_audit_id = $("#add_fvf_main_audit_id").val();
	 	//script location 
        // var script_url = "https://<?=HERO_URL?>/hero-gurgaon/index.php";
		var script_url = site_url+"api/hero/send/sap/data";
        var chnage_class = "btn-success";
        $.ajax({
			type:'get',
			url: script_url,
			data: { type:"checking",fvf_main_audit_id:fvf_main_audit_id },
			success:function(response){
				var dataArray = JSON.parse(response);
				if(dataArray.status == 1){
					var dataRec = JSON.parse(dataArray.data);
					// console.log(dataRec);
					if(dataRec[0].msg !== undefined && dataRec[0].msg == 'OK'){
						$("#send_detail").removeClass("btn-warning");
						$("#send_detail").addClass("btn-success");
						Toastify({
							text: dataArray.message,
							className: "success",
							duration: 3000,
							left:"-100px",
							gravity: "top",
							style: {
								background: "linear-gradient(to center, #00b09b, #96c93d)",
								color: "#ffffff",
								fontSize: "18px",
								height:"60px",
							}
						}).showToast();
					}else{
						Toastify({
							text: dataArray.message,
							// text: "Not able to send data to SAP. Please contact support",
							className: "error",
							duration: 3000,
							left:"-100px",
							gravity: "top",
							style: {
								background: "linear-gradient(to center, #00b09b, #96c93d)",
								color: "#ffffff",
								fontSize: "18px",
								height:"60px",
							}
						}).showToast();
					}
					
				}else{
					Toastify({
						text: dataArray.message,
						// text: "Not able to send data to SAP. Please contact support",
						className: "error",
						duration: 3000,
						left:"-100px",
						gravity: "top",
						style: {
							background: "linear-gradient(to center, #00b09b, #96c93d)",
							color: "#ffffff",
							fontSize: "18px",
							height:"60px",
						}
					}).showToast();
				}
			}
		});
	 }
</script>


<script type="text/javascript">
	$('#sample_2').DataTable( {
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    } );
    var table = $('#sample_1').DataTable( {
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    } );
    $('.check_columns').click(function() {
	    var column = table.column( $(this).attr('data-column') );
        column.visible( ! column.visible() );
	});
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
    $("#sample_1").on("click", ".consumption_btn", function(){
        var fvf_main_audit_id = $(this).attr("rel");
        if(fvf_main_audit_id){
            $.ajax({
                type:'get',
                url: site_url+'admin/form_via_form/FormViaFormReportController/remarkView',
                data: { fvf_main_audit_id:fvf_main_audit_id },
                success:function(response){
                    $(".consumption_div").html(response);
                    $('#consumption_model').modal('toggle');
                    $('#add_fvf_main_audit_id').val(fvf_main_audit_id);
                }
            });
        }
    });
</script>
<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var report_type = "<?=$report_type?>";
		if(!fromdate || !todate){
			alert("Please Select Date");
		}
		$.ajax({
			type: 'get',
			url: site_url+"admin/form_via_form/FormViaFormReportController/reportSupplierAuditFilter",
			data : {fromdate:fromdate,todate:todate,report_type:report_type},
			success: function (data){
				$("#filter_div").html(data);
			}
		});
	});
</script>

<script type="text/javascript">
	$('#idar').on('click',function(e){
		e.preventDefault();
		var add_idArr = $('input[name=add_idArr').val();
		var remove_idArr = $('input[name=remove_idArr').val();
		var defaultCheckArr = $('input[name=defaultCheckArr').val();
		
		// console.log(defaultCheckArr);
		$.ajax({
                type:'post',
                url: site_url+'admin/form_via_form/FormViaFormReportController/remarkViewStatus',
                data: { add_idArr:add_idArr, remove_idArr:remove_idArr, defaultCheckArr:defaultCheckArr },
                success:function(response){
                	console.log(response);
                    //window.location.reload();
                }
          });
	});

	function SAPSend(fvf_main_audit_id = 0){
		if(fvf_main_audit_id > 0){
			
		}
        $.ajax({
			type:'get',
			url: site_url+"api/hero/sap/send/data/new",
			data: { fvf_main_audit_id:fvf_main_audit_id },
			success:function(response){
				var dataArray = JSON.parse(response);
				console.log(dataArray);
				if(dataArray.status == 1){
					Toastify({
						text: dataArray.message,
						className: "success",
						duration: 3000,
						left:"-100px",
						gravity: "top",
						style: {
							background: "linear-gradient(to center, #00b09b, #96c93d)",
							color: "#ffffff",
							fontSize: "18px",
							height:"60px",
						}
					}).showToast();
				}else{
					Toastify({
						text: dataArray.message,
						// text: "Not able to send data to SAP. Please contact support",
						className: "error",
						duration: 3000,
						left:"-100px",
						gravity: "top",
						style: {
							background: "linear-gradient(to center, #00b09b, #96c93d)",
							color: "#ffffff",
							fontSize: "18px",
							height:"60px",
						}
					}).showToast();
				}
			}
		});
	}
</script>
