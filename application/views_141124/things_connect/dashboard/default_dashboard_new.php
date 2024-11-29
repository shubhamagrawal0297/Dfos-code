<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$active_url = "";$height = "auto";
?>
<style type="text/css">
    span#datetimeView{
        border: 1px solid #00a963;
        padding: 7px 8px;
        background-color: #00a963;
        color: #fff;
        border-radius: 4px;
        box-shadow: 2px 2px 4px 1px #b8b8b8;
    }
    select.dashboard_id{
        background-color: #00a963;
        color: #FFFFFF;
    }
</style>
<div class="m-content">
    <?php if(!empty($module_data) && count($module_data) > 0) { ?>
    <div class="row">
        <div class="col-md-8">
            <?php foreach ($dashboard_list as $key => $drow) : ?>
                <button type="button" rel="<?=$drow->id;?>" style="border-color: <?=$drow->dashboard_color;?>; background-color:<?=$drow->dashboard_color;?>;" data-id="<?=$drow->dashboard_id;?>" class="btn btn-success block_button" id="m_blockui_1_1"><?=$drow->dashboard_disp_name;?></button>
            <?php endforeach; ?>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <select class="form-control m-input dashboard_id" name="dashboard_id">
                  <?php foreach ($module_data as $key => $value) : ?>
                    <?php if($value->modules_url_id == $dashboard_id){
                      $active_url = $value->url ?? "";
                      $height = $value->height ?? "auto";
                    } ?>
                    <option value="<?=$value->modules_url_id;?>" <?=$value->modules_url_id == $dashboard_id ? 'selected' : '';?> ><?=$value->title;?></option>
                  <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-2 mt-2">
            <div class="" style="float: right;text-align: right;"><!-- width: 35%; -->
                <span id="datetimeView" style="background-color:<?=!empty($selectedModule->dashboard_color) ? $selectedModule->dashboard_color : '#00a963';?>; border: 1px solid <?=!empty($selectedModule->dashboard_color) ? $selectedModule->dashboard_color : '#00a963';?>;" ><i class="fa fa-calendar" aria-hidden="true"></i> <?=CURRENT_DATETIME;?></span>
            </div>
        </div>
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <iframe name="iframe" frameborder=0 src="<?=$active_url;?>" style="width: 100%;height: <?=$height;?>px;"></iframe>                                                    
            </div>
        </div>
    </div>
    <?php }else{ ?>
        <div class="row">
            <div class="col-md-12 row"> Coming Soon...</div>
        </div>
    <?php }?>
</div>
<?php $this->load->view("layout/footer");?>
<script type="text/javascript">
    var site_url = "<?=site_url();?>";
    $(".dashboard_id").on("change", function(){
        var dashboard_id = $(this).find("option:selected").val();
        var url = site_url+"/admin/things_connect/dashboard?dashboard_id="+dashboard_id;
        // location.reload(url);
        window.location.replace(url);
        // window.location(url)
    });

    $(".block_button").on("click", function (){
        var id = $(this).attr('rel');
        var dashboard_id = $(this).data('id');
        var audit_module_id = "<?=$audit_module_id;?>";
        var module_id = "<?=$module_id;?>";
        var resource_id = $("#resource_id").find("option:selected").val();
        if(dashboard_id == 5){
            var url = site_url+"admin/dashboard/iot?resource_id="+resource_id+"&view_type=dashboard&module_id="+audit_module_id;
            window.open(url, '_blank');
        }
        if(dashboard_id == 4){
            var url = site_url+"admin/dashboard/things_connect?module_id="+module_id+"&dashboard=performance";
            window.open(url,'_self');
        }
        if(dashboard_id == 1){
            var url = site_url+"admin/dashboard/things_connect/shop/dashboard?module_id="+module_id;
            window.open(url,'_self');
        }
    });
</script>