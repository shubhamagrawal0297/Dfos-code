<?php $this->load->view("layout/header"); ?>
<style>
    p {
        margin-bottom: 0.25rem;
    }

    .detailblock {
        /* padding: 10px; */
        /* box-shadow: 0px 1px 7px -1px black; */
        margin-bottom: 15px;
        margin-top: 15px;
    }
    hr {
        padding-top: 0px;
        padding-bottom: 0px;
    }
    .dynamic-buttons > a {
        margin-right: 5px;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text" style="width: 100%;">
                        <?php
                        //@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
                        $this->load->helper('custom');//Load the custom helper
                        // Get the previous URL from the cookie
                        $backUrl = get_ttm_previous_url_cookie();
                        // Check if the cookie exists and set a default value if it doesn't
                        if (!$backUrl) {
                            $backUrl = site_url().'admin/web/formviaform/tasktome/nc-list'; 
                        }

                        $redirectBackViewButton = 'tasktome_nc';
                        if($backScreen)
                        {
                            if($backScreen == 'nc-audit-list-detail')
                            {
                                $backUrl = site_url().'admin/web/formviaform/tasktome/nc-audit-list-detail/'.$audit_id;
                                $redirectBackViewButton = 'tasktome_nc_audit_list';
                            } else if($backScreen == 'tabular_view') // @MAulik@13062024
                            {
                                $backUrl = site_url().'admin/web/formviaform/tasktome/nc-audit-list-detail/'.$audit_id.'?screen=tabular_view';
                                $redirectBackViewButton = 'tasktome_nc_audit_list';
                            }
                        }
                        ?>
                        <a href="<?=$backUrl; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a>
                        <span class="ml-2">NC Detail #<?=$audit_id?></span>
                    </h3>
                    <div class="mt-3">
                        <a href='<?=site_url()?>admin/web/formviaform/main/auditedform/list/detail/<?=$other_data->linked_mainaudit_id;?>?is_screen=tasktome_ncdetail' class="btn btn-dark float-right mb-2"> View Details</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <!-- @Maulik @27-05-2024 nc dynamic report button -->
            <div class="row">
                <div class="col-md-12">
                    <div class="dynamic-buttons col-md-12">
                        <?php if(!empty($other_data->is_detailbtn_task)): ?>
                            <!-- @kiran@04062024 - detail screen as activity -->
                            <!-- site_url() . "admin/web/formviaform/main/auditedform/detail/new/" . $audit_id ."?redirect={$redirectBackViewButton}" -->
                        <?php endif; ?>
                        <?php if(!empty($nc_dynamic_button)) :?>
                            <?php foreach($nc_dynamic_button as $nc_button) :?>
                                <!-- #M0307@maulik@03072024 - API button -->
                                <?php
                                    //@kiran@05072024#botforbutton - BOT button 
                                    if($nc_button->button_url_type == 2) : 
                                ?>
                                    <a href='javascript:void(0)' data-id="<?= $nc_button->modules_url_id ?>" class="btn btn-dark float-right btn-dynamic ml-3 mr-3 botApibutton"> <?= $nc_button->title ?></a>
                                <?php elseif($nc_button->disp_new_tab == 2) : ?>
                                    <a href='javascript:void(0)' data-url="<?= $nc_button->url ?>" class="btn btn-dark float-right btn-dynamic api-button"> <?= $nc_button->title ?> </a>
                                <?php else : ?>
                                    <a href='<?= $nc_button->url ?>' class="btn btn-dark float-right btn-dynamic" <?= $nc_button->disp_new_tab == 1 ? 'target="_blank"' : '' ?>> <?= $nc_button->title ?> </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>  
                    <!-- End -->
                </div>
            </div>
        
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-12 mt-4">
                        <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_nc_list" role="tablist">
                            <!-- @mitesh@24062024-ttm nc_detail_common_view -->
                            <?php $this->load->view("form_via_form/webaudit/tasktome/task_to_me_common_nc_detail_view",[
                                'nc_detail'=>$nc_detail,
                                'dynamicLabel'=>$dynamicLabel,
                                'screen'=>'task_to_me'
                            ]); ?>
                            <!-- /.@mitesh@24062024-ttm nc_detail_common_view -->                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>
<!-- Below line commented by @mitesh@19072024 to avoid datepicker conflicts -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> -->

<script>
    $(document).on('focus', '.m_datepicker_completiondate', function() {
        $(this).datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose: true
        })
    });
</script>
<!-- #Maulik@18062024 - dynamic variable -->
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/dynamic-variable.js"></script>
<script>
	var dynamicVariables = {
        module_id: <?= json_encode(isset($module_id) ? $module_id : ''); ?>,
        form_id: <?= json_encode(isset($nc_detail) ? $nc_detail[0]->fvf_main_form_id : ''); ?>,
        audit_id: <?= json_encode(isset($audit_id) ? $audit_id : ''); ?>,
        nc_id: <?= json_encode(isset($nc_id) ? $nc_id : ''); ?>,
        // #M0407@maulik@04072024 - add section id dynamic
        section_id: <?= json_encode(isset($nc_detail) ? $nc_detail[0]->fvf_section_id : ''); ?>
    };

    replaceDynamicVariable(dynamicVariables);

	$(`#m_accordion_nclist_item_nc_tab_head`).trigger('click');
</script>
<!-- #M0307@maulik@03072024 - call api url in background and redirect same url and show sweet alert -->
<script>
    $(document).ready(function() {
        $('.api-button').click(function() {
            var url = $(this).data('url');
            callAPI(url); // function for calling api url in background
        });
    });
</script>
<!-- end#M0307@maulik -->