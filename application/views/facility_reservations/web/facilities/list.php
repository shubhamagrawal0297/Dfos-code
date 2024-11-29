<?php 
$this->load->view("layout/header");
?>

<style type="text/css">
    .main-row-div{
        box-shadow: 1px 1px 4px 1px black;
        padding: 5px 5px;
        border-radius: 5px;
        margin-bottom: 15px;
        display: flex;
    }
    .fa-cubes {
        content: "\f1b3";
        font-size: 25px;
        border-radius: 50%;
        padding: 10px;
        background-color: #75CB80;
        color: white;
        margin-top: 15px;
        line-height: 30px;
    }
    .text-mainform{
        font-size: 18px;
        color: black;
        display: inline-block;
        padding: 20px 0px;
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Facilities
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form>
                    <div class="m-portlet__body">
                        <?php
                            $color_array = array("#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1");
                            foreach ($facilities as $key => $value) {
                         ?>
                            <a href="<?=site_url();?>admin/facilities/web/reservation-request/<?=$value->id;?>" style="text-decoration: none;">
                                <div class="main-row-div col-md-12">
                                    <div class="col-md-1 col-sm-12">
                                        <p class="fa fa-cubes" style="background: <?=$color_array[$key];?>" aria-hidden="true"></p>
                                    </div>
                                    <div class="col-md-11 col-sm-12 text-mainform main-form-list">
                                        <strong><?=$value->name;?></strong>
                                    </div>
                                </div>
                            </a>
                        <?php
                            }
                        ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>