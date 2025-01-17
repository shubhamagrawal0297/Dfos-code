<?php $background = ($machine_status == 'plan_inactive' ? '#333F50' : ($machine_status == 'active' ? '#385723' : '#C00000')); ?>
<style type="text/css">
    .modal_pre.big{
        font-size: 240px;
    }
    .percircle{
        background-color: #494f56;
    }
    .percircle>span{
        color: #FFFFFF;
    }
    .preview_active:after{
        background-color: #385723;
    }
    .preview_no:after{
        background-color: #333F50;   
    }
    .preview_not_run:after{
        background-color: #C00000;   
    }
</style>
 <div class="row widget_box" style="background-color:  <?=$background;?>;border-color: <?=$background;?>;" >
    <div class="col-md-12 col-lg-12">
        <h4 class="m-widget24__title">Machine: <?=(!empty($locations->location_name) ? $locations->location_name : '');?> <a class="close" data-dismiss="modal" aria-label="Close" style="color:#FFFFFF;" href="javascript:void(0)"><span aria-hidden="true">&times;</span></a></h4>
        <h4 class="m-widget24__title">Plan SKU: <?=(!empty($plan_sku) ? $plan_sku : '');?></h4>
        <hr style="background-color: #fff;">
    </div>
    <div class="col-md-8 col-lg-8">
        <?php if($machine_status == 'active') : ?>
            <p class="text_deta">Planned Production (Nos): <?=(!empty($plnned_production) ? $plnned_production : 0);?></p>
            <p class="text_deta">Actual Production (Nos): <?=(!empty($actual_production) ? $actual_production : 0);?></p>
            <p class="text_deta">Difference: <?=(!empty($difference_production) ? $difference_production : 0);?></p>
            <p class="text_deta">Rejection (Nos): <?=(!empty($plnned_rejected) ? $plnned_rejected : 0);?></p>
            <p class="text_deta">Net Production (Nos): <?=(!empty($net_production) ? $net_production : 0);?></p>
        <?php endif; ?>
        <?php if($machine_status == 'not_running') : ?>
            <p class="text_deta">Machine Down Since</p>
            <h4 class="m-widget24__title"><?=(!empty($downtime) ? $downtime : 0);?> Min</h4>
            <!-- <p class="text_deta">Downtime Reason</p> -->
            <!-- <h4 class="m-widget24__title">Breakdown</h4> -->
        <?php endif; ?>
        <?php if($machine_status == 'plan_inactive') : ?>
            <h4 class="m-widget24__title">No Plan Available</h4>
            <p class="text_deta">&nbsp;</p>
            <p class="text_deta">&nbsp;</p>
        <?php endif; ?>
    </div>
    <div class="col-md-4 col-lg-4 text-center">
        <?php if($machine_status == 'active') : ?>
            <div id="bluecircle" data-percent="<?=(!empty($oee_total) ? $oee_total : 0);?>" class="big modal_pre preview_active"></div>
        <?php endif; ?>
        <?php if($machine_status == 'plan_inactive') : ?>
            <div id="bluecircle" data-percent="0" class="big modal_pre preview_no"></div>
        <?php endif; ?>
        <?php if($machine_status == 'not_running') : ?>
            <div id="bluecircle" data-percent="0" class="big modal_pre preview_not_run"></div>
        <?php endif; ?>
        <p class="text_deta">OEE%</p>
    </div>
    <div class="col-md-12 col-lg-12">
        <p class="text_deta">Data Last Updated at: <?=(!empty($last_active) ? $last_active : '');?></p>
    </div>
</div>
<script src="<?=site_url()?>assets/externaljscss/percircle/percircle.js"></script>
<script type="text/javascript">
    $("[id$='bluecircle']").percircle({progressBarColor: "#FFFFFF"});
</script>