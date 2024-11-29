<?php 
$this->load->view("layout/header"); 
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<style type="text/css">
.tabs-style-bar nav {
    background: none !important;
}
.tabs-style-bar nav ul li a {
    margin: 0 2px;
    padding-left: 10px;
    padding-right: 10px;
    line-height: 30px;
    border-radius: 4px;
    box-shadow: 2px 2px 4px 1px #ccc;
}
.tabs nav ul li {
    margin-top: 8px !important;
    flex: 0 !important;
    /*min-width: 14%;*/
    margin-right: 10px;
}
.tabs nav ul {
    justify-content: inherit !important;
}
.tabs-style-bar nav ul li a span {
    font-weight: 400;
}
.tabs-style-bar nav ul li a {
    text-decoration: none;
}
.content-wrap section {
    max-width: 100%;
}
.tabs nav ul {
    width: 100%;
    margin: 0;
    margin-left: 10px;
}
.tabs nav ul li {
    flex: 0 !important;
    /*min-width: 14%;*/
}
.m-portlet {
    margin-bottom: 0px;
}
.tabs-style-bar nav ul li.tab-current a {
    background: #26234d;
}
</style>
<div class="m-content" style="padding: 0px !important;">
    <div class="row">
        <div class="col-lg-12 col-xxl-12">
            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                <div class="tabs tabs-style-bar">
                    <nav>
                        <ul>
                            <?php foreach($dashboardurls as $key => $urldata):?>
                            <li id="ank_man">
                                <a href="#section-bar-<?=$key+1;?>" class="icon icon-box">
                                    <span><?=$urldata->title;?></span>
                                </a>
                            </li>
                            <?php endforeach;?>
                        </ul>
                    </nav>
                    <div class="content-wrap">
                        <?php foreach($dashboardurls as $key => $urldata):?>
                        <section id="section-bar-<?=$key+1?>">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="m-portlet m-portlet--mobile">
                                        <iframe frameborder=0 src="<?=$urldata->url;?>" style="width: 100%;height: <?=$urldata->height;?>px;overflow-x: scroll;"></iframe>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <?php endforeach;?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script>
  (function() {
    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });
  })();
</script>