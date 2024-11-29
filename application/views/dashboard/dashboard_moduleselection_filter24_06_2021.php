<?php 
    $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    $user_name = $this->session->userdata("is_user_logged_in")['USER_NAME']; 
?>
<div class="col-md-12 row" style="margin-top: 2%;">
    <?php
    // $color_array = array("#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1");
        $color_array = array("#003466","#325C84","#4D7195","#6685A2","#809AB3","#002951","#002448","#001F3C","#001A33","#1B426B","#284A6F","#33526F","#405A73","#003466","#325C84","#4D7195","#6685A2","#809AB3","#002951","#002448","#001F3C","#001A33","#1B426B","#284A6F","#33526F","#405A73","#003466","#325C84","#4D7195","#6685A2","#809AB3","#002951","#002448","#001F3C","#001A33","#1B426B","#284A6F","#33526F","#405A73","#003466","#325C84","#4D7195","#6685A2","#809AB3","#002951","#002448","#001F3C","#001A33","#1B426B","#284A6F","#33526F","#405A73","#003466","#325C84","#4D7195","#6685A2","#809AB3","#002951","#002448","#001F3C","#001A33","#1B426B","#284A6F","#33526F","#405A73","#003466","#325C84","#4D7195","#6685A2","#809AB3","#002951","#002448","#001F3C","#001A33","#1B426B","#284A6F","#33526F","#405A73");
        $random_keys=array_rand($color_array,1);
        foreach ($module_list as $key => $value) {
            if($value->module_type == 'audit'){
            $url = site_url()."admin/module/dashboard/selection?module_id=".$value->module_id;
            $image_url = $value->module_image;
        ?>
        <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
            <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                <?php  if($value->module_type == 'link') { ?>
                    <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?=$value->url;?>" target="_blank" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?=$color_array[$key];?>">
                        <!-- RIBBON -->
                        <?php if($value->module_tagline):?>
                            <div class="ribbon ribbon-top-right"><span><?=$value->module_tagline;?></span></div>
                        <?php endif;?>

                        <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                            <div>
                            <!-- <i class="icon fa fa-home" style="font-size: 48px;"></i> -->
                                <img src="<?=$image_url;?>" style="width: 50px;">
                            </div>
                        </div>
                    </a>
                <?php } else { ?>
                    <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" href="<?=$url;?>" style="width: 82px;height: 82px;border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?=$color_array[$key];?>">
                        <!-- RIBBON -->
                        <?php if($value->module_tagline):?>
                            <div class="ribbon ribbon-top-right"><span><?=$value->module_tagline;?></span></div>
                        <?php endif;?>
                      
                        <div class="flex-auto flex items-center justify-center darken2-hover animate" style="border-radius: 12px;">
                            <div>
                                <!-- <i class="icon fa fa-home" style="font-size: 48px;"></i> -->
                                <img src="<?=$image_url;?>" style="width: 50px;">
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>
            <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select" style="height: 4.5em;font-size: 14px;margin-top: 10px; "><?=$value->module_name;?></div>
        </div>
    <?php } } ?>
    <?php if($user_role == 2):?>
        <div class="col-md-2 col-sm-12" style="margin-bottom: 10px;">
            <div class="relative mb1 mx-auto" style="width: 82px; height: 82px;">
                <a class="flex text-decoration-none animate appIcon flat-shadow text-white pointer" style="width: 82px;height: 82px; cursor: pointer; border-radius: 12px;font-size: 48px; box-shadow: 0px 0px 10px 2px rgba(50,50,50,0.1); background-color: <?=$color_array[2];?>">
                    <span class="fa fa-plus modulePopup" style="font-size: 40px; line-height: 80px; margin-left: 25px;"></span>
                </a>
            </div>
            <div class="big line-height-4 center truncate-block overflow-hidden break-word no-user-select" style="height: 4.5em;font-size: 14px;margin-top: 10px; ">Add Module</div>
        </div>
    <?php endif;?>
</div>