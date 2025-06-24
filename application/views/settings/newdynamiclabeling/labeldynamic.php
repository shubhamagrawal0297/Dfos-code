<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<?php if($_GET['reportid'] == 'material_requirement'){ ?>
    <style type="text/css">
    .isvisible {
         display: none;
    }
</style>
<?php } ?>
<div class="m-content">
    <?php $this->load->view('settings/dynamiclabeling/new/dynamic_label_header'); ?>
    <!-- <div class="row">
        <div class="col-md-12"> -->
            <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Dynamic Module Labels
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row col-md-12">
                        <div class="col-md-4">
                            <label class="form-label">Label</label>
                            <select class="form-control m-select2" id="report_name_id" name="report_name" style="width: 100%;">
                                <?php
                                    foreach ($labeltype_list as $key => $value) {
                                ?>
                                    <option value="<?=$value->label_type;?>" <?=$label_type == $value->label_type ? "selected" : "";?>><?=$value->label_name;?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                        <?php if($module_list){ ?>
                        <div class="col-md-4">
                            <label class="form-label">Module</label>
                            <select class="form-control m-select2" id="module_list" name="module_id" style="width: 100%;">
                                <?php
                                    foreach ($module_list as $key => $value) {
                                ?>
                                    <option value="<?=$value->module_id;?>" <?=$module_id == $value->module_id ? "selected" : "";?>><?=$value->module_name;?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                    <?php } ?>
                    </div>
                    <div class="reportColumns col-md-12 mt-3">
                        <?php
                            $data_arg = array("dynamicLabel"=>$dynamicLabel,"module_id"=>$module_id);
                            $this->load->view('settings/newdynamiclabeling/labeldynamic_add',$data_arg);
                        ?>
                    </div>
                </div>
            </div>
        <!-- </div>
    </div> -->
</div>


<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>
    
<script type="text/javascript">
    $('#report_name_id').select2({
        placeholder:"Select Report"
    });

    $('#module_list').select2({
        placeholder:"Select Module"
    });

    
</script>
<script type="text/javascript">
    // var module_id = "<?=$module_id;?>";
    // var labeltype = "<?=$label_type;?>";
    $("#report_name_id").on("change",function(e){
        let labelType = $(this).find(":selected").val();
        window.location.href = site_url+"admin/dynamiclabelnew?labeltype="+labelType;
    });

    $("#module_list").on("change",function(e){
        var labelType = $('#report_name_id').find(":selected").val();
        var moduleType = $(this).find(":selected").val();
        window.location.href = site_url+"admin/dynamiclabelnew?labeltype="+labelType+"&module_id="+moduleType;
    });
</script>