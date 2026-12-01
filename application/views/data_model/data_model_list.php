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
        border-radius: 4px !important;
        cursor: pointer !important;
        background-color: #5670F1 !important;
        border-color: transparent !important;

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
    .btn.btn-export, .btn.btn-tag-ref, .btn.add-edit {
        background: #F8FAFC !important;
        border-color: #F8FAFC !important;
        color: #6C7D91 !important;
    }
    .hidden{
        visibility:hidden;
    }
</style>
<div class="m-content">
    <!-- <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<?=$data_model_label_data->label_name;?>
					</h3>
				</div>
			</div>
		</div>
    </div> -->
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<table id="sample_2" class="table-bordered display nowrap hidden" style="width:100%">
				<thead>
					<tr>
						<th>Data Model Name</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($model_list) && $model_list !=''){
							foreach ($model_list as $key => $value) {
					?>
					<tr>
						<!-- <td><a href="<?=site_url('admin/data/model/data/edit/');?><?=$value->data_model_id;?>" style="color: #1B7EBC;"><?=$value->data_model_name;?></a></td> -->
                        <td><a href="<?=site_url('admin/data/model/lineup/');?><?=$value->data_model_id;?>" style="color: #1B7EBC;"><?= htmlspecialchars((string) $value->data_model_name, ENT_QUOTES, 'UTF-8'); ?></a></td>
						<td>
                            <button class="btn btn-white hidden btn-export" title="Export File?" rel="<?=$value->data_model_id;?>" data-rel="row" >Export File</button>&nbsp;&nbsp;
                            <button class="btn btn-white hidden btn-tag-ref" title="Export Tag Reference?" rel="<?=$value->data_model_id;?>" data-rel="row" style="width:185px;" >Export Tag Reference</button>&nbsp;&nbsp;
                           
                            <!-- <button class="btn btn-warring btn-log-view" rel="<?=$value->data_model_id;?>" title="Log Report" ><i class="fa fa-folder-open-o"></i> Log Report</button> -->
                            <a href="<?=site_url('admin/data/model/lineup/')?><?=$value->data_model_id;?>" class="btn btn-white hidden add-edit" title="Add/Edit Data" >Add/Edit Data</a>

                            <label class="custom-file hidden">
                                <input type="file" id="file2" class="custom-file-input" accept="application/vnd.ms-excel"  rel="<?=$value->data_model_id;?>" >
                                <span class="custom-file-control form-control"></span>
                            </label>
                            &nbsp;&nbsp;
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
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });
    $('#sample_2').dataTable({
		"bSort":false,
        "ordering": false,
        dom: 'frtlip',
        order: [],
        // buttons: [
        //     //'excel'
        //     {
        //         extend: 'excelHtml5',
        //         text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
        //         titleAttr: 'Excel',
        //         exportOptions: {
        //             columns: ':not(:last-child)', // Export all columns except the last one (Action column)
        //         }
        //     },
        // ],
		"language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
		// your DataTable options
		initComplete: function() {
			// Initialize dropdowns after table is loaded
			//initDropdowns();
			//DropdownManager.init();
		},
        "drawCallback": function( settings ) {
	        $(".checksheet_status_change").bootstrapSwitch();
			// Reinitialize dropdowns after each table redraw
        	//initDropdowns();
			//DropdownManager.init();
	    },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });

    $("#sample_2").on("click", ".btn-export", function(){
        var data_model_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/data_model/DataModelController/exportRowTable',
            data:{data_model_id:data_model_id},   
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
        var data_model_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url+'admin/data_model/DataModelController/exportTagRef',
            data:{data_model_id:data_model_id},   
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
        var data_model_id = $(this).attr("rel");
        if(!data_model_id){
            return false;
        }
        var files = $(this)[0].files;
        if(files.length <= 0){
            return false;
        }
        var data = {data_model_id:data_model_id};
        var formData = new FormData();
        formData.append("data", JSON.stringify(data));
        formData.append('machine_data_file',files[0]);
        $.ajax({
            type: "POST",
            url: site_url+'admin/data_model/DataModelController/uploadMachineData',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                var res = JSON.parse(response);
                showDtNoticeSwal('Data Model', 'Notice', res.message || '').then(function () {
                    location.reload();
                });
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