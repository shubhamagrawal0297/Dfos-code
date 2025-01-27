<style type="text/css">
    .btn-twins{
        width: 100%;
        box-shadow: 1px 1px 5px 1px grey !important;
    }
    .btn-div{
/*        width: 15%;*/
        margin-right: 10px;
    }
    .btn-twin-header{
        display: flex;
    }
    @media only screen and (max-width: 600px) {
      .btn-twin-header {
        display: block;
      }
      .btn-div{
        width: 100%;
        margin-bottom: 10px;
      }
    }
    .btn-success{
        color: #FFF !important;
    }
    .btn-div > a {
        color: #FFFFFF !important;
    }
    .btn-success{
        background-color: #34bfa3 !important;
        border-color: #34bfa3 !important;
    }
</style>
<div class="row mb-3">
    <div class="col-md-12 btn-twin-header">
        <?php if(!empty($dashboard_list) && $dashboard_list != false || !empty($module_url) && $module_url != false) : ?>
            <select class="form-control m-input" style="width: 250px;" onchange="changeURLSelect(this)">
                <?php if(!empty($module_url)) : ?>
                    <?php $exRurl = site_url('admin/things/connect/external/dashboard'); ?>
                    <?php foreach ($module_url as $key => $urlRow) : ?>
                        <option value="<?=$exRurl;?>/<?=$urlRow->modules_url_id?>" <?= ($active_dashboard_id == $urlRow->modules_url_id) ? "selected": '';?> >
                            <!-- <a href="<?=$exRurl;?>/<?=$urlRow->modules_url_id?>" > -->
                                <?=$urlRow->title ?? '';?>
                            <!-- </a> -->
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php foreach ($dashboard_list as $key => $ds_row): 
                    if($ds_row->dashboard_id == 4){
                        $url = site_url().$ds_row->dashboard_url."?module_id=".$module_id;
                    }else if($ds_row->dashboard_id == 9){
                        $url = site_url('admin/audit/dashboard')."?module_id=".$module_id."&type=audit";
                    }
                    else{
                        $url = site_url().$ds_row->dashboard_url."?module_id=".$module_id;
                    }
                ?>
                <!--  @shraddha- added select dropdown feature -->
                <option value="<?=$url;?>" <?= ($active_dashboard_id == $ds_row->dashboard_id) ? "selected": '';?> >
                    <!-- <a href="<?=$url;?>"> -->
                        <?=$ds_row->dashboard_name ?? $ds_row->static_name;?>
                    <!-- </a> -->
                </option>
                <?php endforeach ?>
            </select>
        <?php endif; ?>
    </div>
</div>
<script type="text/javascript">
    // @shraddha
    function changeURLSelect(elm){
        if(elm.value){
            // alert(elm.value);
            // window.open(elm.value, '');
            window.location.replace(elm.value);
        }
    }
    //end
</script>