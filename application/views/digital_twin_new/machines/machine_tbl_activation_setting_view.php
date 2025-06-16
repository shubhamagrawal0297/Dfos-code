<style type="text/css">
    .custom-file{
        max-width: 20%;
        margin-left: 15px;
    }
    .custom-file-control:lang(en):empty::after{
        content: none !important;
    }
    .custom-file-control:lang(en)::before{
        content: " " !important;
    }
    #file2{
        /* min-width: 70px !important;
        width: 50px !important; */
    }
    .custom-file-control::before{
        /* color: #fff !important;
        background-color: #00a963 !important;
        border-color: #00a963 !important;
        border-radius: 4px !important;
        cursor: pointer !important; */
    }
    table.dataTable.no-footer{ border-bottom: none !important; margin-bottom: 21px;}
</style>
<div class="modal-body">
	<div class="row">
        <div class="col-md-12">
            <div class="m-portlet__body">
                <table class="table table-bordered" style="width:100%" id="sample_2">
                    <thead>
                        <tr>
                            <th>Sr No.</th>
                            <th>Table Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>plc_floattable_<?=$machine_id;?></td>
                            <td id="tdid_row" style="display:inline-flex;">
                                <?php 
                                $tablename_row = "plc_floattable_".$machine_id;
                                $checkTabl = $this->SitefunctionIot->checkTableExists($tablename_row); 
                                    $is_checkd_row =  $checkTabl ? 'checked' : '';
                                    if(!$checkTabl){
                                        echo "<span>Deleted</span>";
                                    }else{
                                ?>
                                <button type="button" class="btn btn-tblExport btn-export" title="Export File?" rel="<?=$machine_id;?>" data-rel="row"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Export File</button>
                                <!-- <button class="btn btn-danger btn-export" title="Export File?" rel="<?=$machine_id;?>" data-rel="row" >Export File</button>&nbsp;&nbsp; -->
                                <button type="button" class="btn btn-tblExportRef btn-tag-ref" title="Export Tag Reference?" rel="<?=$machine_id;?>" data-rel="row"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Export Tag Reference</button>
                                <!-- <button class="btn btn-danger btn-tag-ref" title="Export Tag Reference?" rel="<?=$machine_id;?>" data-rel="row" >Export Tag Reference</button>&nbsp;&nbsp; -->
                                <?php } ?>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>plc_floattable_<?=$machine_id;?>_dashboard</td>
                            <td id="tdid_dashboard">
                                <?php 
                                    $tablename_dashboard = "plc_floattable_".$machine_id."_dashboard";
                                    $checkTablDH = $this->SitefunctionIot->checkTableExists($tablename_dashboard); 
                                    $is_checkd_dh =  $checkTablDH ? 'checked' : '';
                                    if(!$checkTablDH){
                                        echo "<span>Deleted</span>";
                                    }else{
                                ?>
                                    <button class="btn btn-primary drop_btn" title="Delete?" rel="<?=$machine_id;?>" data-rel="dashboard" >Delete</button>
                                    <!-- <input data-switch="true" class="table_status make-switch" rel="<?=$machine_id;?>" data-rel="dashboard" type="checkbox" data-on-text="Active" data-off-text="InActive" <?=$is_checkd_dh;?> data-on-color="brand" > -->
                                <?php } ?>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>plc_floattable_<?=$machine_id;?>_boolean_dashboard</td>
                            <td id="tdid_boolean_dashboard">
                                <?php 
                                    $tablename_bdashboard = "plc_floattable_".$machine_id."_boolean_dashboard";
                                    $checkTablBD = $this->SitefunctionIot->checkTableExists($tablename_bdashboard); 
                                    $is_checkd_bdh =  $checkTablBD ? 'checked' : '';
                                    if(!$is_checkd_bdh){
                                        echo "<span>Deleted</span>";
                                    }else{
                                ?>
                                    <button class="btn btn-primary drop_btn" title="Delete?" rel="<?=$machine_id;?>" data-rel="boolean_dashboard" >Delete</button>
                                <!-- <input data-switch="true" class="table_status make-switch" rel="<?=$machine_id;?>" data-rel="boolean_dashboard" type="checkbox" data-on-text="Active" data-off-text="InActive" <?=$is_checkd_bdh;?> data-on-color="brand" > -->
                                <?php } ?>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>plc_floattable_<?=$machine_id;?>_countbool</td>
                            <td id="tdid_countbool" >
                                <?php 
                                    $tablename_countbool = "plc_floattable_".$machine_id."_countbool";
                                    $checkTablCB = $this->SitefunctionIot->checkTableExists($tablename_countbool); 
                                    $is_checkd_cb =  $checkTablCB ? 'checked' : '';
                                    if(!$is_checkd_cb){
                                        echo "<span>Deleted</span>";
                                    }else{
                                ?>
                                    <button class="btn btn-primary drop_btn" title="Delete?" rel="<?=$machine_id;?>" data-rel="countbool" >Delete</button>
                                    <!-- <input data-switch="true" class="table_status make-switch" rel="<?=$machine_id;?>" data-rel="countbool" type="checkbox" data-on-text="Active" data-off-text="InActive" <?=$is_checkd_cb;?> data-on-color="brand" > -->
                                <?php } ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="m-portlet__foot m-portlet__foot--fit">
                <div class="m-form__actions">
                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    $('#sample_2').DataTable({
        "bSort":false,
        "ordering": false,
        searching: false, 
        paging: false, 
        info: false,
        "drawCallback": function( settings ) {
            $(".table_status").bootstrapSwitch();
        }
    });

    $('#sample_2').on('switchChange.bootstrapSwitch', '.table_status', function(e, state) {
        var status = e.target.checked;
        var location_id = $(this).attr("rel");
        var table_type = $(this).attr("data-rel");
        status = status == true ? 'Active' : 'InActive';
        if(confirm("Are you sure want to "+status+"?")){
            $.ajax({
                type: 'get',
                url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/tableActivationConfig',
                data:{status:status,machine_id:location_id,table_type:table_type},   
                success:function(data){
                }
            });
        }else{
            if(status == true){
                $(this).bootstrapToggle('on')
                // $(this).prop( "checked", false ).change();
            }else{
                $(this).bootstrapToggle('off')
                // $(this).prop( "checked", true ).change();
            }
        }
        
    });
    $('#sample_2').on('click', '.drop_btn', function() {
        var location_id = $(this).attr("rel");
        var table_type = $(this).attr("data-rel");
        var status =  'InActive';
        if(confirm("Are you sure want to "+status+"?")){
            $.ajax({
                type: 'get',
                url: site_url+'admin/digital_twin_new/DigitalTwinNewMachineController/tableActivationConfig',
                data:{status:status,machine_id:location_id,table_type:table_type},   
                success:function(data){
                    // $(this).remove();
                    $("#tdid_"+table_type).html('<span>Deleted</span>');
                }
            });
        }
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
    $(".custom-file-input").bind("change", function(){
        var location_id = $(this).attr("rel");
        if(!location_id){
            return false;
        }
        // var file = document.getElementById('file2');
        // if(file.files.length == 0){
        //     return false;
        // }
        var files = $('#file2')[0].files;
        if(files.length <= 0){
            return false;
        }
        var data = {resource_id:location_id};
        var formData = new FormData();
        formData.append("data", JSON.stringify(data));
        // formData.append("machine_data_file", file.files);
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
                alert(res.message);
                // console.log(response);                      
            }
        });
        var newfile = document.getElementById("file2");
        newfile.value = newfile.defaultValue;
    });
</script>