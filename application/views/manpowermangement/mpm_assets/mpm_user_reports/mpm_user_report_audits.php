<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .btnreport{
        background-color: #1783BE !important;
        border-color: #1783BE !important;
        color: #fff !important;
    }
</style>
<div class="m-content">
        <!-- <div class="row">
            <div class="col-md-12 row">
                <div class="col-md-4">
                    <div class="form-group">
                        Module
                        <select class="form-control m-select2" id="moduleID">
                            <?php
                                foreach ($module_list as $key => $value) {
                            ?>
                                <option value="<?=$value->module_id;?>"><?=$value->module_name;?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="m-portlet m-portlet--mobile">
            <div class="m-portlet__body">
                <div class="row mb-3">
                    <div class="col-md-12 mb-3">
                        <a href="<?=site_url();?>admin/mpm/assets/users/detail/<?=$user_id;?>" class="btn btn-default">Back</a>
                    </div>
                    <div class="col-md-12">
                        <strong style="font-size: 16px;">Audits</strong>
                    </div>
                </div>
                <div id="divAudits" class="table-responsive">
                    <div class="form-group">
                        <span class="btn btn-blueButton resetFilter">Reset</span>
                    </div>
                    <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                        <thead>
                            <tr>
                                <th>AUDIT-ID</th>
                                <th>AUDITOR</th>
                                <th>RESOURCE</th>
                                <th>CHECKSHEET</th>
                                <th>AUDIT-DATE</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach ($audits as $key => $value) {
                            ?>
                            <tr>
                                <td><?=$value->audit_unique_id;?></td>
                                <td><?=$value->auditor;?></td>
                                <td><?=$value->location_name;?></td>
                                <td><?=$value->checksheet_name;?></td>
                                <td><?=$value->created_at;?></td>
                                <td><a href="<?=site_url();?>admin/mpm/assets/users/report/detail?id=<?=$value->audit_unique_id;?>&module_type=<?=$module_type;?>" class="btn btn-default btnreport">View Detail</a></td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type="text/javascript">

    var myTable;
    $(document).ready(function() {
      myTable = $("#html_table").DataTable();
    });

    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            order: [],
          });
    });

    $('#moduleID').select2({
        placeholder:"Select Module"
    });

    function getModuleFromGroupFilter(module_group_id)
    {
        $.ajax({
            url : site_url+"admin/manpower/MpmUserManagementController/moduleListGroupIdFilter",
            type : 'GET',
            data : {module_group_id:module_group_id,module_type:'<?=$module_type;?>'},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#moduleID').find('option').remove();
                $('#moduleID').append($("<option></option>").attr("value",'').text("---Select Module---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                         $('#moduleID').append($("<option></option>")
                                        .attr("value",value.module_id)
                                        .text(value.module_name)); 
                    });
                }
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });

        return false;
    }

    $(document).on('change', '#moduleID', function(e){
        e.preventDefault();
        var module_id = $(this).val();
        getAuditsFromModuleFilter(module_id);
    });

    function getAuditsFromModuleFilter(module_id)
    {
        $.ajax({
            url : site_url+"admin/manpower/MpmUserManagementController/assetsReportModuleIdWiseFilter",
            type : 'GET',
            data : {module_id:module_id,user_id:"<?=$user_id;?>",module_type:'<?=$module_type;?>'},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                myTable.clear();
                var jsonObject = JSON.parse(data);
                var audits = jsonObject;
                var result = audits.map(function(item){
                    var result = [];
                    var action_ar = '<a href="<?=site_url();?>admin/mpm/assets/users/report/detail?id='+item.audit_unique_id+'&module_type=<?=$module_type;?>" class="btn btn-default btnreport">View Detail</a>';
                    result.push(item.audit_unique_id); 
                    result.push(item.auditor); 
                    result.push(item.location_name); 
                    result.push(item.checksheet_name); 
                    result.push(item.created_at); 
                    result.push(action_ar);
                    return result;
                });
                myTable.rows.add(result); // add to DataTable instance
                myTable.draw(); // always redraw
            },
            error : function(request,error)
            {
                $("#loading_ajax").hide();
                return;
            }
        });

        return false;
    }

</script>