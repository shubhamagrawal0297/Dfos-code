<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .custom-file{
        max-width: 24%;
        margin-left: 15px;
    }
    .custom-file-control:lang(en):empty::after{
        content: none !important;
    }
    .custom-file-control:lang(en)::before{
        content: "Import" !important;
    }
    #file2{
        min-width: 70px !important;
        width: 50px !important;
    }
    .custom-file-control::before{
        color: #fff !important;
        background-color: #00a963 !important;
        border-color: #00a963 !important;
        border-radius: 4px !important;
        cursor: pointer !important;
    }
</style>
<style type="text/css">
	.Pending{
		color: orange;
	}
	.Approved{
		color:green;
	}
	.Rejected{
		color:red;
	}
	.moduleButton{
		margin-right: 10px;
		background: #f4f5f8;
		color: #000;
	}
	.moduleButtonActive{
		background: #5867dd;
		border-color: #5867dd;
		color: #fff;
	}
</style>
<div class="m-content">

	<div style="display: block;text-align: right;">
		<a href="<?=site_url();?>admin/audit/mychecksheet" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;display: none;">My checksheets</a>
	</div>

	<!-- <div class="m-portlet m-portlet--mobile">

		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Activity
					</h3>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>Checksheet Name</th>
						<th><?=$dylabels->area_label;?></th>
						<th><?=$dylabels->resource_label;?></th>
						<th>Audit Id</th>
						<th>Audited By</th>
						<th>Auditor Signature</th>
						<th>Audit Duration</th>
						<th>Audit Date</th>
						<th>Audit Status</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($myaudit_list) && $myaudit_list !=''){
							foreach ($myaudit_list as $key => $value) {
					?>
					<tr>
						<td><a href="<?=site_url();?>admin/audit/myaudit/view/<?=$value->audit_unique_id;?>" style="color: #1B7EBC;"><?=$value->checksheet_name;?></a></td>
						<td><?=$value->department_name;?></td>
						<td><?=$value->location_name;?></td>
						<td><a href="<?=site_url();?>admin/audit/myaudit/view/<?=$value->audit_unique_id;?>"><?=$value->audit_unique_id;?></a></td>
						<td><?=$value->firstname." ".$value->lastname;?></td>
						<td>
							<?php if($value->auditor_signature){ ?>
								<img style="border: 1px solid black;" src="<?=$value->auditor_signature;?>" width="100" height="100">
							<?php } ?>
						</td>
						<td><?=$value->audit_duration;?></td>
						<td><?=date("d M, Y",strtotime($value->created_at));?> | <?=date("h:i A",strtotime($value->created_at));?></td>
						<td><strong class="<?=$value->approve_status;?>"><?=$value->approve_status;?></strong></td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div> -->

	<div class="m-portlet m-portlet--mobile">

		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<!-- IOT Compability Reources -->
						Activity / IOT Compatible Resources
					</h3>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
			<!-- <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div> -->
			<table id="sample_2" class="table-bordered display nowrap">
				<thead>
					<tr>
						<th>Resource Name</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($iotResource_list) && $iotResource_list !=''){
							foreach ($iotResource_list as $key => $value) {
					?>
					<tr>
						<td><a href="<?=site_url();?>admin/iot/resource/list/<?=$value->location_id;?>" style="color: #1B7EBC;"><?=$value->location_name;?></a></td>
						<td>
							<?php if($value->batch_compatible == 1 ) : ?>
								<button class="btn btn-danger btn-export" title="Export File?" rel="<?=$value->location_id;?>" data-rel="row" >Export File</button>&nbsp;&nbsp;
	                			<button class="btn btn-danger btn-tag-ref" title="Export Tag Reference?" rel="<?=$value->location_id;?>" data-rel="row" >Export Tag Reference</button>&nbsp;&nbsp;
				                <label class="custom-file">
				                    <input type="file" id="file2" class="custom-file-input" accept="application/vnd.ms-excel"  rel="<?=$value->location_id;?>" >
				                    <span class="custom-file-control form-control"></span>
				                </label>
				                &nbsp;&nbsp;
				                <button class="btn btn-warring btn-log-view" rel="<?=$value->location_id;?>" title="Log Report" ><i class="fa fa-folder-open-o"></i> Log Report</button>
								<a href="<?=site_url('admin/audit/batch/data/edit/')?><?=$value->location_id;?>" class="btn btn-accent" title="Add/Edit Batch Compatible Data" >Add/Edit Batch Compatible Data</a>
				            <?php endif; ?>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
	
</div>
<div class="modal fade" id="machineMetadata" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <?=$dylabels->resource_label;?> Excel Import Log-Data
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
          <div class="machine-metadata"></div>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1, #sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
	        order: [],
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ -1 ]
	            }
	        ]
        });
    });

    $("#sample_2").on("click", ".btn-export", function(){
        var location_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/exportRowTable',
            data:{location_id:location_id},   
            success:function(data){
                var respons = JSON.parse(data);
                var filename = respons.name;
                var fileurl = respons.file;
                // console.log(respons.file);
                // window.open(respons.file,'_blank',filename);

                var downloadLink = document.createElement("a");
                downloadLink.href = fileurl;
                downloadLink.download = filename;

                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }
        });
    });
    $("#sample_2").on("click", ".btn-tag-ref", function(){
        var location_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/exportTagRef',
            data:{location_id:location_id},   
            success:function(data){
                var respons = JSON.parse(data);
                var filename = respons.name;
                var fileurl = respons.file;
                var downloadLink = document.createElement("a");
                downloadLink.href = fileurl;
                downloadLink.download = filename;
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            }
        });
    });
    $("#sample_2").on("change", ".custom-file-input", function(){
        var location_id = $(this).attr("rel");
        // alert(location_id);
        if(!location_id){
            return false;
        }
        var files = $(this)[0].files;
        if(files.length <= 0){
            return false;
        }
        var data = {resource_id:location_id};
        var formData = new FormData();
        formData.append("data", JSON.stringify(data));
        formData.append('machine_data_file',files[0]);
        $.ajax({
            type: "POST",
            url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/uploadMachineData',
            data: formData,
            // dataType: 'json',
            contentType: false,
            processData: false,
            success: function (response) {
                var res = JSON.parse(response);
                if(confirm(res.message)){
					// location.reload();
				}
				location.reload();
                // console.log(response);                      
            }
        });
        // var newfile = document.getElementById("file2");
        // newfile.value = newfile.defaultValue;
    });

    $("#sample_2").on("click", ".btn-log-view", function(){
	    var machine_id = $(this).attr("rel");
	    $.ajax({
	        type: 'get',
	        url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/machine_log_list',
	        data:{machine_id:machine_id},
	        success:function(data){
	            $(".machine-metadata").html(data);
	            $('#machineMetadata').modal('toggle');
	        }
	    });
	});
</script>