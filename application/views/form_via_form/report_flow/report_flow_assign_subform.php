<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$company_id = $this->session->userdata('company_data')['company_id'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$tab = $this->input->get("tab");
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>

<style type="text/css">
    .tabs-style-bar nav{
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
    .tabs nav ul li{
        margin-top: 8px !important;
        flex: 0 !important;
        min-width: 25%;
    }
    .tabs nav ul{
        justify-content: inherit !important;
    }
    .tabs-style-bar nav ul li a span{
        font-weight: 400;
    }
    .tabs-style-bar nav ul li a{
        text-decoration: none;
    }

    /****  RIBBON DESIGN CSS  ****/
    .ribbon {
        width: 90px;
        height: 90px;
        overflow: hidden;
        position: absolute;
    }
    .ribbon::before, .ribbon::after {
        position: absolute;
        content: '';
        display: block;
        border: 5px solid #2980b9;
    }
    .ribbon span {
        position: absolute;
        display: block;
        width: 140px;
        padding: 5px 0;
        background-color: #3498db;
        color: #fff;
        font: 700 15px/1 sans-serif;
        text-shadow: 0 1px 1px rgba(0,0,0,.2);
        text-transform: capitalize;
        text-align: center;
    }

    /* top right*/
    .ribbon-top-right {
        top: -10px;
    }
    .ribbon-top-right::before, .ribbon-top-right::after {
        border-top-color: transparent;
        border-right-color: transparent;
    }
    .ribbon-top-right::before {
        top: 0;
        left: 10px;
    }
    .ribbon-top-right::after {
        bottom: 10px;
        right: -2px;
    }
    .ribbon-top-right span {
        left: -10px;
        top: 20px;
        transform: rotate(45deg);
    }
    div.wec-text{
        border: 1px solid #f7f7f7;
        border-radius: 10px;
        background-color: #f7f7f7;
        padding: 10px;
        margin-left: auto;
        margin-right: auto;
    }

    /*** END RIBBON DESIGN CSS ***/
    .section-data{
        padding-left: 10px;
        padding-right: 10px;
        text-align: center;
    }

    .fc-time-grid-container, thead.fc-head, td.fc-axis {
        display: none; 
    }
    .fc-toolbar.fc-header-toolbar{ 
        display: none; 
    }
    .fc-unthemed td.fc-today, .fc-unthemed td.fc-today, .fc-unthemed .fc-divider, .fc-unthemed .fc-row, .fc-unthemed td{ 
        background-color: transparent !important; 
        border: none; 
        border-color: transparent !important; 
    }

    .taskList ul{
        text-align: left; 
        padding: 0 15px; 
    }
    .taskList ul li{ 
        list-style: none; 
        display: inline-block; 
        width: 100%; 
    }
    .taskDetail{ 
        float: left; 
    }
    .taskDetail p{ 
        text-align: left; 
        padding: 0; 
    }
    .taskStatus{ 
        float: right; 
        width: 70px; 
        text-align: center; 
        padding: 2px 5px; 
        border-radius: 4px; 
        color: #fff; 
    }
    .fc-unthemed .fc-event .fc-content{ 
        padding: 5px 25px; 
        line-height: 20px; 
    }

    .content-wrap section{ 
        max-width: 100% !important; 
        background-color: #fff; 
        padding: 0 !important;
        text-align: left !important;
    }
    .m-portlet.m-portlet--mobile {
        box-shadow: none;
    }
    .resetFilter{ 
        float: left; 
        margin-bottom: 10px; 
    }
    #sample_1 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_1 > thead{
        font-size: 13px;
    }
    #sample_2 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_2 > thead{
        font-size: 13px;
    }
    .m-portlet{
        box-shadow: none;
    }
    .select2-selection__rendered{
        font-size: 13px;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />

<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <a href="<?=site_url();?>admin/formviaform/sub/field/create/new/<?=$fvf_sub_form_id;?>" class="btn btn-primary mb-3">Back</a>
            <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                <div class="tabs tabs-style-bar">
                    <nav>
                        <style type="text/css">
                            .tabs nav ul{
                                width:100%;
                                margin: 0;
                            }
                            .tabs nav ul li{
                                flex: 0 !important;
                                min-width: 25%;
                            }
                        </style>
                        <ul>
                            <li id="optionlevel_flow_li">
                                <a href="#section-bar-1" class="icon icon-display"><span>Option Report-Flow</span></a>
                            </li>
                            <li id="arealevel_flow_li">
                                <a href="#section-bar-2" class="icon icon-display"><span>Area Report-Flow</span></a>
                            </li>
                        </ul>
                    </nav>
                    <div class="content-wrap">
                        <section id="section-bar-1">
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
                                                        Create Report Flow Sub-Form
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/question/reportflow/assign/store/subform">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="id" value="<?=isset($id) ? $id : '';?>">
                                            <input type="hidden" name="fvf_sub_form_id" value="<?=$fvf_sub_form_id?>">

                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="questionId" name="fvf_sub_field_id" style="width: 100%;" required>
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questionlist as $key => $value) {
                                                            ?>
                                                                <option value="<?=$value->fvf_sub_field_id;?>" <?=isset($edit_data) && $edit_data->fvf_sub_field_id == $value->fvf_sub_field_id ? "selected" : "";?>><?=$value->fvf_sub_field_name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="questionOptions" name="fvf_sub_field_option_id" style="width: 100%;" required>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Users</label>
                                                        <select class="form-control m-select2" id="report_send_usersids" name="report_usersids[]" multiple="" style="width: 100%;" required>
                                                            <option value="">---Select User---</option>
                                                            <?php
                                                                foreach ($userlist as $key => $value) {
                                                                    $usersassigned = isset($edit_data) ? explode(',',$edit_data->report_usersids) : array();
                                                            ?>
                                                                <option value="<?=$value->user_id;?>" <?=in_array($value->user_id,$usersassigned) ? "selected" : "";?>><?=$value->name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Main Form Question</label>
                                                        <select class="form-control m-select2" id="main_form_question" name="main_form_question[]" multiple="" style="width: 100%;" required>
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($main_formdata as $key => $value) {
                                                                    $questionassigned = isset($edit_data) ? explode(',',$edit_data->report_mainformquestions) : array();
                                                            ?>
                                                                <option value="<?=$value->fvf_main_field_id;?>" <?=in_array($value->fvf_main_field_id,$questionassigned) ? "selected" : "";?>><?=$value->fvf_main_field_name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Users</th>
                                                <th>Main Form Question</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($listdata as $key => $value) {
                                                    if($value->report_usersids){
                                                        $usersname = $this->User->getUsernamesFromIds($value->report_usersids);
                                                    }
                                                    if($value->report_mainformquestions){
                                                    $questionname = $this->FormViaFormMailFlowModel->getQuestionnamesFromIds($value->report_mainformquestions);
                                                   }
                                            ?>
                                            <tr>
                                                <td><?=$value->fvf_sub_field_name;?></td>
                                                <td><?=$value->fvf_sub_field_option_name;?></td>
                                                <td><?=$usersname;?></td>
                                                <td><?=$questionname;?></td>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/question/reportflow/subform/<?=$fvf_sub_form_id;?>?id=<?=$value->fvf_sub_field_option_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                                                    <a href="<?=site_url();?>admin/formviaform/question/reportflow/delete/subform/<?=$value->fvf_sub_field_option_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                        </section>
                        <section id="section-bar-2">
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
                                                        Create Area Report Flow
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/question/reportflow/assign/area/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                                            <input type="hidden" name="form_id" value="<?=$form_id?>">
                                            <input type="hidden" name="form_type" value="<?=$form_type;?>">

                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Area</label>
                                                        <select class="form-control m-select2" id="areaId" name="area_id" style="width: 100%;" required>
                                                            <option value="">---Select Area---</option>
                                                            <?php
                                                                foreach ($form_areas as $key => $value) {
                                                            ?>
                                                                <option value="<?=$value->department_id;?>"><?=$value->department_name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Users</label>
                                                        <select class="form-control m-select2" id="user_idsArea" name="user_ids[]" multiple="" style="width: 100%;" required>
                                                            <option value="">---Select User---</option>
                                                            <?php
                                                                foreach ($userlist as $key => $value) {
                                                            ?>
                                                                <option value="<?=$value->user_id;?>"><?=$value->name;?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="m-portlet__foot m-portlet__foot--fit">
                                                <div class="m-form__actions">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <button type="Submit" class="btn btn-success">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Area Name</th>
                                                <th>Users</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                foreach ($area_reports as $key => $value) {
                                                    if($value->user_ids){
                                                        $usersname = $this->User->getUsernamesFromIds($value->user_ids);
                                                    }
                                            ?>
                                            <tr>
                                                <td><?=$value->area_name;?></td>
                                                <td><?=$usersname;?></td>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/question/reportflow/area/delete/<?=$value->id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                            </tr>
                                            <?php
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script>
    (function() {
        [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
        new CBPFWTabs( el );
        });
    })();
    var tab = "<?=$tab;?>";
    if(tab && tab == 2){
        $('#section-bar-1').removeClass("content-current");
        $('#section-bar-2').addClass("content-current");
        $('#optionlevel_flow_li').removeClass("tab-current");
        $('#arealevel_flow_li').addClass("tab-current");
    }
    $(document).on('click', '#optionlevel_flow_li', function(){
        $('#section-bar-2').removeClass("content-current");
        $('#section-bar-1').addClass("content-current");
        $('#arealevel_flow_li').removeClass("tab-current");
        $('#optionlevel_flow_li').addClass("tab-current");
    });
    $(document).on('click', '#arealevel_flow_li', function(){
        $('#section-bar-2').addClass("content-current");
        $('#section-bar-1').removeClass("content-current");
        $('#arealevel_flow_li').addClass("tab-current");
        $('#optionlevel_flow_li').removeClass("tab-current");
    });
</script>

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
    $('#sample_2').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>

<?php if(isset($edit_data)) { ?>
<script type="text/javascript">
    var fvf_sub_field_id = "<?=$edit_data->fvf_sub_field_id;?>";
    var fvf_sub_field_option_id = "<?=$edit_data->fvf_sub_field_option_id;?>";
</script>
<?php } ?>

<script type="text/javascript">
    $('#questionId').select2({
        placeholder:"Select Question"
    });
    $('#questionOptions').select2({
        placeholder:"Select option"
    });
    $('#report_send_usersids').select2({
        placeholder:"Select option"
    });
    $('#main_form_question').select2({
        placeholder:"Select Question"
    });
    $('#areaId').select2({
        placeholder:"Select Area"
    });
    $('#user_idsArea').select2({
        placeholder:"Select User"
    });
</script>

<script type="text/javascript">

    if(typeof fvf_sub_field_id !='undefined'){
        getQuestionOptions(fvf_sub_field_id);
    }

    $('#questionId').on('change', function(e) {
        e.preventDefault();
        var fvf_sub_field_id = $(this).val();
        getQuestionOptions(fvf_sub_field_id);
    });

    function getQuestionOptions(fvf_sub_field_id){
        $.ajax({
            url : site_url+"admin/form_via_form/FormViaFormMailFlowController/QuestionOptionListAjaxSubform",
            type : 'GET',
            data : {fvf_sub_field_id:fvf_sub_field_id},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                $('#questionOptions').find('option').remove();
                $('#questionOptions').append($("<option></option>").attr("value",'').text("---Select Option---"));              
                if(data && data !='' && data !='false'){
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {   
                        $('#questionOptions').append($("<option></option>").attr("value",value.fvf_sub_field_option_id).text(value.fvf_sub_field_option_name)); 
                    });
                    /* edit code */
                    if(typeof fvf_sub_field_option_id !='undefined'){
                        $('#questionOptions option[value="'+fvf_sub_field_option_id+'"]').attr("selected","selected");
                    }
                    /* end */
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
</script>