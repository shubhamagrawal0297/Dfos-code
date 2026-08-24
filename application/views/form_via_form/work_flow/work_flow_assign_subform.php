<?php 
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
    #sample_3 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_3 > thead{
        font-size: 13px;
    }
    #sample_4 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_4 > thead{
        font-size: 13px;
    }
    #sample_5 tbody td {
        white-space: nowrap;
        overflow: auto;
        font-size: 13px;
    }
    #sample_5 > thead{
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
            <div>
                <a href="<?=site_url();?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?=$fvf_main_form_id;?>" class="btn btn-secondary" style="float: right;">Back</a>
            </div>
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
                            <li id="normal_worflow_li">
                                <a href="#section-bar-1" class="icon icon-box"><span>Normal workflow</span></a>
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
                                                        Create Form WorkFlow (Sub Form : <?=$subform_name;?>)
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php $this->load->view("layout/flash_messages"); ?>
                                        
                                        <?php if(!$workflowdata) : ?>
                                        <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/formviaform/workflow/new/store">

                                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                            
                                            <input type="hidden" name="id" value="<?=isset($id) ? $id : '';?>">
                                            <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">

                                            <input type="hidden" name="iconclick" value="<?=$iconclick?>">

                                            <input type="hidden" name="subform_id" value="<?=$subform_id;?>">

                                            <input type="hidden" name="connector_id" value="<?=$connector_id;?>">
                                            <input type="hidden" name="next_connector_id" value="<?=$next_connector_id;?>">

                                            <div class="m-portlet__body">
                                                <div class="row col-md-12">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Question</label>
                                                        <select class="form-control m-select2" id="questionId" name="question_id" required style="width: 100%;">
                                                            <option value="">---Select Question---</option>
                                                            <?php
                                                                foreach ($questions as $key => $value) {
                                                            ?>
                                                                <option value="<?=$value->question_id;?>####<?=$value->form_type;?>####<?=$value->form_id;?>####<?=$value->answer_type;?>" data-rel="<?=$value->answer_type;?>" <?=isset($edit_data) && $edit_data->question_id == $value->question_id ? "selected" : "";?>><?=$value->question_name;?> (<?=$value->form_name;?>)</option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3" id="questionOptionsValue">
                                                        <label class="form-label">Answer options</label>
                                                        <select class="form-control m-select2" id="questionOptions" name="option_id" style="width: 100%;">
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3" id="questionNumberValue" style="display: none;">
                                                        <label class="form-label">Answer Value</label>
                                                        <input type="number" class="form-control" name="option_id_number" placeholder="Enter Value">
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
                                        <?php endif;?>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if($workflowdata) : ?>
                                
                            <div class="m-portlet m-portlet--mobile">
                                <div class="m-portlet__body">
                                    <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Question Name</th>
                                                <th>Option Name</th>
                                                <th>Sub Form</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><?=$workflowdata->question_name;?> - (<?=$workflowdata->question_form_name;?>)</td>
                                                <td><?=$workflowdata->option_name;?></td>
                                                <td><?=$subform_name;?></td>
                                                <td>
                                                    <a href="<?=site_url();?>admin/formviaform/workflow/delete/<?=$workflowdata->fvf_workflow_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <!--end: Datatable -->
                                </div>
                            </div>
                            <?php endif;?>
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
</script>

<?php if(isset($edit_data)) { ?>
<script type="text/javascript">
    var question_id = "<?=$edit_data->question_id;?>####<?=$edit_data->form_type;?>";
    var option_id = "<?=$edit_data->option_id;?>";
</script>
<?php } ?>

<script type="text/javascript">
    $('#questionId').select2({
        placeholder:"Select Question"
    });
    $('#questionOptions').select2({
        placeholder:"Select option"
    });
</script>

<script type="text/javascript">

    if(typeof question_id !='undefined'){
        getQuestionOptions(question_id);
    }

    $('#questionId').on('change', function(e) {
        e.preventDefault();
        
        var question_id = $(this).val();
        var answer_type = $("#questionId option:selected").data("rel");
                
        $("#questionNumberValue").hide();
        $("#questionOptionsValue").show();

        if(answer_type == "Number"){
            $("#questionNumberValue").show();
            $("#questionOptionsValue").hide();
            return;
        }

        getQuestionOptions(question_id,"questionOptions");
    });

    function getQuestionOptions(question_id,htmlid){
        $.ajax({
            url : site_url+"admin/form_via_form/FormViaFormWorkFlowController/QuestionOptionListAjaxNew",
            type : 'GET',
            data : {question_id:question_id,fvf_main_form_id:"<?=$fvf_main_form_id;?>"},
            cache: false,
            timeout: 20000,
            success : function(data) { 
                
                $('#'+htmlid).find('option').remove();
                $('#'+htmlid).append($("<option></option>").attr("value",'').text("---Select Option---"));      

                if(data && data !='' && data !='false'){

                    var data = JSON.parse(data);

                    var question = data.questions;

                    $.each(question, function(key, value) {   
                        $('#'+htmlid).append($("<option></option>").attr("value",value.option_id).text(value.option_name)); 
                    });

                    /* edit code */
                    if(typeof option_id !='undefined'){
                        $('#'+htmlid+' option[value="'+option_id+'"]').attr("selected","selected");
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