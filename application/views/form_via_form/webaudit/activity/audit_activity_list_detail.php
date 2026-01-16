<?php $this->load->view("layout/header"); ?>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?php
                        //@kiran@08052024
                        $url_rediect = site_url() . "admin/web/formviaform/main/auditedforms";
                        
                        #@mitesh@07102025#ActivityScreenTableView
                        $backPageView = (isset($_GET['view']) && $_GET['view']) ? $_GET['view']:'';
                        if($backPageView == "tabular")
                        {
                            $url_rediect = site_url()."admin/web/formviaform/main/auditedforms-table-view";
                        }
                        if ($fvf_section_id) :
                            $url_rediect = $_SERVER['HTTP_REFERER'];
                        endif;
                        //@kiran@23052024#informationForm
                        if($is_informationform == 1){
                            $url_rediect = site_url()."admin/formviaform/gui/flow";
                        }
                        //@kiran@04062024 - detail screen as activity
                        if($is_screen){
                            $url_rediect = $_SERVER['HTTP_REFERER'];
                        }

                        if(isset($_GET['audit_id']) && $_GET['audit_id'])
                        {
                            $url_rediect = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $_GET['audit_id'];
                        }

                        //@kiran@23052025
                        if($backbtn){
                            $url_rediect = $backbtn;
                        }
                        //end

                        ?>
                        <a href="<?= $url_rediect; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a>
                        <span class="ml-2">Activity Detail #<?= $audit_id ?></span>
                    </h3>
                </div>
            </div>

            <!-- <div class="btn btn-success expandAll">Expand</div>
            <div class="btn btn-success collapsedAll">Collapsed</div> -->
            <!-- <div style="float:right; margin-top:15px;">
                <div class="btn btn-default expandAll expCollbtn" style="background-color:#F8FAFC">
                    <text>Expand All</text>
                    <i class="la la-plus" style="color:#575962; margin-left:5px"></i>
                </div>
                
            </div> -->
            
        </div>
        <div class="m-portlet__body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_5" role="tablist">
                        <!-- @mitesh@21062024-ttm_secondary_form_view - bind common view for main form details -->
                        <?php $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details",[
                            'main_form'=>$main_form,
                            'secondary_forms'=>$secondary_forms,
                            'dynamic_labels'=>$dynamic_labels,
                            'page_screen'=>'audit_detail',
                            'showExpandIcon' => true //@bhavesh@31122025 - To hide expand icon
                        ]); ?>
                        <!-- /.@mitesh@21062024-ttm_secondary_form_view-bind common view for main form details -->
                        

                        <?php if (!empty($sub_forms)) {
                            foreach ($sub_forms as $sub_form) {
                                if ($sub_form->is_detail_view == 1) {
                                    if ($sub_form->lastAuditData->total_audit == 1) {
                                        $onclick = "getSubFormData(" . $sub_form->fvf_sub_form_id . "," . $sub_form->lastAuditData->fvf_sub_audit_id . "," . $sub_form->lastAuditData->linked_mainaudit_id . ")";
                                        $header_id = $sub_form->fvf_sub_form_id . '_' . $sub_form->lastAuditData->fvf_sub_audit_id;
                                    } else {
                                        $onclick = "getMultipleSubFormData(" . $sub_form->fvf_sub_form_id . "," . $sub_form->lastAuditData->linked_mainaudit_id . ")";
                                        $header_id = $sub_form->fvf_sub_form_id;
                                    }
                        ?>
                        <div class="m-accordion__item">
                            <div class="m-accordion__item-head collapsed" style="background:#fff;"
                                role="tab" id="m_accordion_5_item_<?= $header_id; ?>_s_head" data-toggle="collapse"
                                href="#m_accordion_5_item_<?= $header_id; ?>_s_body" aria-expanded="false"
                                onclick="<?= $onclick ?>">
                                <span class="m-accordion__item-title detail-success">
                                    <h4><?= $sub_form->fvf_sub_form_name; ?></h4>
                                    <?php if (isset($dynamic_labels->submitted_by_details)) { ?>
                                        <strong><?= $dynamic_labels->submitted_by_details ?></strong> <?= $sub_form->lastAuditData->audited_by ?><br>
                                    <?php } ?>
                                    <?php if (isset($dynamic_labels->audit_date_details)) { ?>
                                        <strong><?= $dynamic_labels->audit_date_details ?></strong> <?= (new DateTime($sub_form->lastAuditData->created_at))->format('d F, Y | h:i a') ?>
                                    <br>
                                    <?php } ?>
                                </span>
                                <span class="m-accordion__item-mode">
                                    <i class="la la-plus" style="color:#575962"></i>
                                </span>
                            </div>
                            <div class="m-accordion__item-body collapse"
                                id="m_accordion_5_item_<?= $header_id; ?>_s_body" class=" " role="tabpanel"
                                aria-labelledby="m_accordion_5_item_<?= $header_id; ?>_s_head"
                                data-parent="#m_accordion_5" style="margin:10px;">
                            </div>
                        </div>
                        <?php } else { ?>
                        <div class="btn btn-primary col-md-12 subFormBtn"
                            style="background: yellow !important;margin-bottom:10px;">
                            <div style="color:black;text-decoration: none;"><?= $sub_form->fvf_sub_form_name; ?></div>
                        </div>
                        <?php }
                            }
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>

<script>


//@shraddha@23052024- Show oppened particular section on submit edit any answer in a particular section
var hash = window.location.hash;
if (hash) {
    var value = hash.match(/\d+/g)[0];
    var fvf_main_form_id = hash.match(/\d+/g)[1];
    var fvf_section_id = hash.match(/\d+/g)[2];
    var fvf_main_audit_id = hash.match(/\d+/g)[3];

    // console.log("value: " + value);
    // console.log("fvf_main_form_id: " + fvf_main_form_id);
    // console.log("fvf_section_id: " + fvf_section_id);
    // console.log("fvf_main_audit_id: " + fvf_main_audit_id);
    // console.log("#m_accordion_5_item_" + fvf_section_id + "_" + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + "_body");
    // console.log('#m_accordion_5_item_' + fvf_main_form_id + '_' + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + '_head');

    getFormData(fvf_main_form_id, fvf_main_audit_id);
    
    var bodyID = "#m_accordion_5_item_" + fvf_section_id + "_" + fvf_main_audit_id + "_body";
    
    $("#m_accordion_5_item_" + fvf_section_id + "_" + fvf_main_audit_id + "_body").addClass('show');
    $('#m_accordion_5_item_' + fvf_main_form_id + '_' + fvf_main_audit_id + '_head').click();
    // $('#m_accordion_5_item_' + fvf_main_form_id + '_' + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + '_head').addClass('shrshr123Test')
    // $("#m_accordion_5_item_" + fvf_section_id + "_" + <?= $main_form->lastAuditData->fvf_main_audit_id ?> + "_body").click();  
}//end

//@kiran@06052024 - Open audit data on load in case of closure form audit
let is_screenname = `<?=$is_screen;?>`;
if(is_screenname == 'closure_form_audit' && !hash){
    let mainformdataJson = `<?=json_encode($main_form);?>`;
    if(mainformdataJson){
        let mainformdataobj = JSON.parse(mainformdataJson);
        $(`#m_accordion_5_item_${mainformdataobj.fvf_main_form_id}_${mainformdataobj.fvf_main_audit_id}_head`).trigger('click');
    }
}
//End

var xhr;

//@mitesh@21062024-ttm_secondary_form_view => function getFormData(form_id, audit_id) is moved into application/views/form_via_form/webaudit/activity/audit_activity_main_form_details.php

function getSubFormData(fvf_sub_form_id, sub_form_audit_id, audit_id) {
    // debugger;
    if ($('#m_accordion_5_item_' + fvf_sub_form_id + '_' + sub_form_audit_id + '_s_head').hasClass('collapsed')) {
        xhr = $.ajax({
            type: 'GET',
            url: site_url +
                'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityDataSubFormDetail/' +
                sub_form_audit_id,
            success: function(data) {

                // console.log(filter_status);
                // data = JSON.parse(data);
                if (data.status == 'error') {
                    $('.loadMore').hide()
                    xhr.abort();
                    return;
                }
                $('#m_accordion_5_item_' + fvf_sub_form_id + '_' + sub_form_audit_id + '_s_body').html(
                    data);
            }
        });
    }
}
/*
//@mitesh@27062024-this function is moved in common file -- application/views/form_via_form/webaudit/activity/audit_activity_main_form_details.php
function getMultipleFormData(form_id, audit_id) {
    if ($('#m_accordion_5_item_' + form_id + '_head').hasClass('collapsed')) {
        xhr = $.ajax({
            type: 'GET',
            url: site_url +
                'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityMultipleFormDataDetail/' +
                audit_id + '/' + form_id,
            // data:{form_id:form_id,audit_id:audit_id},   
            success: function(data) {

                // console.log(filter_status);
                // data = JSON.parse(data);
                if (data.status == 'error') {
                    $('.loadMore').hide()
                    xhr.abort();
                    return;
                }
                $('#m_accordion_5_item_' + form_id + '_body').html(data);
            }
        });
    }
}*/

function getMultipleSubFormData(form_id, audit_id) {
    if ($('#m_accordion_5_item_' + form_id + '_s_head').hasClass('collapsed')) {
        xhr = $.ajax({
            type: 'GET',
            url: site_url +
                'admin/form_via_form/webaudit/v3web/FormWebActivityController/activityMultipleSubFormDataDetail/' +
                audit_id + '/' + form_id,
            // data:{form_id:form_id,audit_id:audit_id},   
            success: function(data) {

                // console.log(filter_status);
                // data = JSON.parse(data);
                if (data.status == 'error') {
                    $('.loadMore').hide()
                    xhr.abort();
                    return;
                }
                $('#m_accordion_5_item_' + form_id + '_s_body').html(data);
            }
        });
    }
}

$(document).on('click', '.expandAll', function() {
    $('.show .m-accordion__item-head.collapsed').each(function() {
        $(this).removeClass('collapsed');
        $(this).next('.m-accordion__item-body').addClass('show');
    });
    $(this).find('text').text('Collapse All');
    $(this).removeClass('expandAll').addClass('collapsedAll');
});

$(document).on('click', '.collapsedAll', function() {
    $('.show .m-accordion__item-head').each(function() {
        if (!$(this).hasClass('collapsed')) {
            $(this).click();
        }
    });
    $(this).find('text').text('Expand All');
    $(this).removeClass('collapsedAll').addClass('expandAll');
});
</script>