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
    [class*=" fa-"] {
     font-size: 2rem; 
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
    .edit_btn{
        border: 0px;
        background: #f9f9f9;
    }
    button.edit_user.edit_btn:focus{
        outline:none
    }
    .edit_div{
        margin-top: -21px;
        margin-right: 18px;
    }
    .mt-18{
        margin-top:18px;
    }
    .select.m-select2{
        opacity: inherit !important;
    }
    /* @maulik@22102024 ##swal icon size */
    .swal2-icon.swal2-warning {
        font-size: 15px !important;/* Adjust the icon size as needed */
    }
    
</style>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            
            <section id="section-bar-1">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <a href="<?=site_url();?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?=$fvf_main_form_id;?>" class="btn btn-secondary" style="float: left;">Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="m-portlet m-portlet--tab">
                            <div class="m-portlet__head" style="padding-left:18px">
                                <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                        <span class="m-portlet__head-icon m--hide">
                                            <i class="la la-gear"></i>
                                        </span>
                                        <h3 class="m-portlet__head-text">

                                            Create Form WorkFlow (<?=($subform_type == 'secondary_form' ? 'Secondary Form :':($subform_type == 'notify' ? 'Notification IF Block':'Sub Form :'))?> <?=$subform_name;?>)
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            
                            <?php $this->load->view("layout/flash_messages"); ?>
                            
                            <?php //if(!$workflowdata) : onsubmit="return validat();"?>
                            <form class="m-form m-form--fit m-form--label-align-right" id="ifBlockForm" method="post" action="<?=site_url();?>admin/formviaform/workflow/ifblock/store">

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
                                            <label class="form-label"><b>Operator </b></label><br>
                                            <input type="radio" name="operator" value="AND" style="width:18px;height: 18px;vertical-align: top;">&nbsp;<label for="html">AND</label>
                                            <input type="radio" name="operator" value="OR" style="width:18px;height: 18px;vertical-align: top;margin-left:10px">&nbsp;<label for="html">OR</label>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label"><b>Users</b></label>
                                            <select class="form-control m-select2" id="user1" name="if_block_users[]" style="width: 100%;" multiple>
                                                <option value="">---Select Users---</option>
                                                <?php 
                                                foreach ($assigned_users as $key => $value) { ?>
                                                    <option value="<?=$value->user_id;?>" <?=isset($edit_data) && $edit_data->question_id == $value->user_id ? "selected" : "";?>><?=$value->firstname.' '.$value->lastname;?> (<?=$value->email;?>)</option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        </div>
                                    <hr>
                                    <div class="main_form">
                                        <div class="row col-md-12">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Question</label>
                                                <select class="form-control m-select2 " id="questionId1" name="question_id[]" required style="width: 100%;">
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
                                                <label class="form-label">Answer</label>
                                                <input type="text" required name="answer_value[]" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="btn btn-primary addURL">
                                                Add new
                                            </div>
                                        </div>
                                    </div>
                                    <div  style="display:none;">
                                        <div class="row col-md-12" id="toClone">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Question</label>
                                                <select class="form-control abc" name="question_id[]" style="width: 100%;">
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
                                            <div class="col-md-5 mb-3" id="questionOptionsValue">
                                                <label class="form-label">Answer</label>
                                                <input type="text" name="answer_value[]" class="form-control">
                                            </div>
                                            <div class="form-group col-md-1" style="margin-top: 2rem;">
                                                <span class="removeURL" data-rel="1030"><i class="fa fa-trash fa-2x"></i></span>
                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>
                                <div class="m-portlet__foot m-portlet__foot--fit">
                                    <div class="m-form__actions">
                                        <button type="Submit" class="btn btn-success float-right">
                                            Submit
                                        </button>    
                                    </div>
                                </div>
                            </form>
                            <?php// endif;?>
                        </div>
                    </div>
                </div>
                
                <?php if($workflowdata) : ?>
                    
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__body">
                        <!-- @maulik@22102024 - ## multi delete ifblock conditions -->
                        <div>
                            <button class="btn btn-primary" id="DelAuditBtn" onclick="deleteMultipleConditions()" name="Delete" style="margin-bottom: 5px;">Delete All</button>
                        </div>
                        <!-- <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select_all" value=""/></th>
                                    <th>Id</th>
                                    <th>Unique Id</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>Operator</th>
                                    <th>Users</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $id = 1;
                                foreach ($workflowdata as $key => $value) { 
                                foreach ($value as $val) { 
                                ?>
                                <tr>
                                    <td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?=$key++?>"/></td>
                                    <td><?=$id++;?></td>
                                    <td><?=$key;?></td>
                                    <td><?=$val->question_name;?></td>
                                    <td><?=$val->answer_value;?></td>
                                    <td><?=$val->operator;?></td>
                                    <td>
                                        <div class="col-md-11">
                                            <div class="username_div" id="username_<?=$id;?>">
                                                <?=$val->assigned_user;?>
                                            </div>
                                            <div class="select-users" id="select_user_<?=$id;?>" style="display: none;" >
                                                <form id="form_<?=$id;?>" action="<?=site_url();?>admin/formviaform/workflow/ifblock/save_user" method="post">
                                                    <input type="hidden" name="ifb_id" value="<?=$val->id?>">
                                                    <select class="form-control m-select2 select_user" name="if_block_users[]" style="width: 100% !important;" multiple>
                                                        <option value="">---Select Users---</option>
                                                        <?php 
                                                        foreach ($assigned_users as $keyUser => $valueUser) { ?>
                                                            <option value="<?=$valueUser->user_id;?>" <?= in_array($valueUser->user_id,explode(",",$val->if_block_users)) ? "selected":""?>><?=$valueUser->firstname.' '.$valueUser->lastname;?> (<?=$valueUser->email;?>)</option>
                                                        <?php } ?>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="col-md-1 float-right edit_div">
                                            <button type="btn" class="edit_user1 edit_btn <?php if(!($val->if_block_users)) { ?>mt-18<?php }?>" onclick="editUsers(<?=$id;?>)" data-id="<?=$id;?>" title="Edit if block user(s)"><i class="fa fa-edit deleteIcon edit_user_i_<?=$id;?>"></i></button>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a title="Delete Record" href="<?=site_url();?>admin/formviaform/ifBlockflow/delete/<?=$key;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                                    </td>
                                </tr>
                                <?php 
                                } 
                                ?>
                                <tr style="background-color: black;"><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
                                <?php 
                                } 
                                ?>
                            </tbody>
                        </table> -->
                        <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select_all" value=""/></th>
                                    <th>Id</th>
                                    <th>Unique Id</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>Operator</th>
                                    <th>Users</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $id = 1;
                                foreach ($workflowdata as $key => $value) { 
                                    foreach ($value as $val) { 
                                ?>
                                <tr>
                                    <td><input type="checkbox" name="checked_id[]" class="checkbox" value="<?=$key?>"/></td>
                                    <td><?=$id++;?></td>
                                    <td><?=$key;?></td>
                                    <td><?=$val->question_name;?></td>
                                    <td><?=$val->answer_value;?></td>
                                    <td><?=$val->operator;?></td>
                                    <td>
                                        <div class="col-md-11">
                                            <div class="username_div" id="username_<?=$id;?>">
                                                <?=$val->assigned_user;?>
                                            </div>
                                            <div class="select-users" id="select_user_<?=$id;?>" style="display: none;" >
                                                <form id="form_<?=$id;?>" action="<?=site_url();?>admin/formviaform/workflow/ifblock/save_user" method="post">
                                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                                                    <input type="hidden" name="ifb_id" value="<?=$val->id?>">
                                                    <input type="hidden" name="fvf_main_form_id" value="<?=$fvf_main_form_id?>">
                                                    <input type="hidden" name="connector_id" value="<?=$connector_id;?>">
                                                    <input type="hidden" name="iconclick" value="<?=$iconclick?>">
                                                    <input type="hidden" name="next_connector_id" value="<?=$next_connector_id;?>">
                                                    <select class="form-control m-select2 select_user" name="if_block_users[]" style="width: 100% !important;" multiple>
                                                        <option value="">---Select Users---</option>
                                                        <?php 
                                                        foreach ($assigned_users as $keyUser => $valueUser) { ?>
                                                            <option value="<?=$valueUser->user_id;?>" <?= in_array($valueUser->user_id, explode(",", $val->if_block_users)) ? "selected" : "" ?>>
                                                                <?=$valueUser->firstname . ' ' . $valueUser->lastname;?> (<?=$valueUser->email;?>)
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="col-md-1 float-right edit_div">
                                            <button type="button" class="edit_user1 edit_btn <?= !($val->if_block_users) ? 'mt-18' : '' ?>" onclick="editUsers(<?=$id;?>)" data-id="<?=$id;?>" title="Edit if block user(s)">
                                                <i class="fa fa-edit deleteIcon edit_user_i_<?=$id;?>"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a title="Delete Record" href="<?=site_url();?>admin/formviaform/ifBlockflow/delete/<?=$key;?>" onclick="deleteRecord(event, this.href)">
                                            <i class="fa fa-trash-o deleteIcon"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } 
                                ?>
                            </tbody>
                        </table>
                        <!--end: Datatable -->
                    </div>
                </div>
                <?php endif;?>
            </section>
                    <!-- </div> -->
                <!-- </div> -->
            </div>
        <!-- </div> -->
    </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script>
  // (function() {
  //   [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
  //     new CBPFWTabs( el );
  //   });
  // })();
</script>
<script type="text/javascript">
    $('#sample_1').dataTable({
//         responsive: {
//     details: {
//         type: "column",
//         target: "expandable"
//     }
// }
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
    $(function(){
        $('#questionId1').select2({
            placeholder:"Select Question"
        });
        $('#user1').select2({
            placeholder:"Select Users"
        });
        $('.select_user').select2({
            placeholder:"Select Users"
        });
        $('#questionId2').select2({
            placeholder:"Select Question"
        });

        /*
        //Not in use
        $(".edit_user").click(function(){
            //Work on current clicked button event
            var userDivId = $(this).data('id');
            if($(this).find("i").hasClass("fa-save")) {
                $("#form_"+userDivId).submit();
            }
            else {
                //On click of button revert the previous clicked button
                $(".username_div").show();
                $(".select-users").hide();
                $(".edit_user").attr("title","Edit if block user(s)");
                $(".edit_user").not($(this)).find("i").removeClass("fa-save").addClass("fa-edit");
            
                $("#username_"+userDivId).hide();
                $("#select_user_"+userDivId).show();
                $(this).attr("title","Click here to Update");
                $(this).find("i").removeClass("fa-edit").addClass("fa-save");
            }
        });
        */
    });

    function editUsers(data_id)
    {
        var currentSelector = $(".edit_user").attr('data-id',data_id);
        //Work on current clicked button event
        var userDivId = data_id;
        if($(".edit_user_i_"+data_id).hasClass("fa-save")) {
            var $saveForm = $("#form_"+userDivId);
            if (typeof window.getCsrfHash === 'function') {
                var csrfName = '<?= $this->security->get_csrf_token_name(); ?>';
                $saveForm.find('input[name="' + csrfName + '"]').val(window.getCsrfHash());
            }
            $saveForm.submit();
        }
        else {
            //On click of button revert the previous clicked button
            
            if ($('.select_user').data('select2')) {
                // If Select2 is applied, destroy it
                $('.select_user').select2('destroy');
            }

            $('.select_user').select2({
                placeholder:"Select Users"
            });
            $(".username_div").show();
            $(".select-users").hide();
            $(".edit_user").attr("title","Edit if block user(s)");
            $(".edit_user_i_"+data_id).removeClass("fa-save").addClass("fa-edit");
        
            $("#username_"+userDivId).hide();
            $("#select_user_"+userDivId).show();
            $(".edit_user_i_"+data_id).attr("title","Click here to Update");
            $(".edit_user_i_"+data_id).removeClass("fa-edit").addClass("fa-save");
        }
    }
</script>

<script type="text/javascript">

    $(document).on('click', '.addURL', function(){
        var lastDiv = $('#toClone');
        var lastDiv1 = $('.main_form:last');
        var newDiv = lastDiv.clone().removeAttr('id');
        var newDiv = newDiv.clone().attr('class','row col-md-12 main_form');
        lastDiv1.after(newDiv);
        var selectElements = $('.abc');
        var index = selectElements.length - 2; // Get the index of the element before the last one
        console.log(selectElements);
        if (index >= 0) {
            $(selectElements.eq(index)).select2({
                placeholder:"Select Question"
            });
        }
    });
    $(document).on('click', '.removeURL', function(){
        $(this).parents('.main_form').remove();       
    });

    $('#ifBlockForm').on('submit',function() {
        if (typeof window.getCsrfHash === 'function') {
            var csrfName = '<?= $this->security->get_csrf_token_name(); ?>';
            $(this).find('input[name="' + csrfName + '"]').val(window.getCsrfHash());
        }
        var selectValues = [];
        $('select[name="question_id[]"]').each(function() {
            var val1= $(this).val();
            if(val1 != ''){
                selectValues.push(val1);
            }
        });
        if(selectValues.length > 1){
            var radioValue = $('input[name="operator"]:checked').val();
            if(radioValue == undefined){
                event.preventDefault();
                alert('Please Select Operator')
            }
            console.log(radioValue);
        }
    })
</script>

<!-- @maulik@22102024 - ## multi delete ifblock conditions -->
<script type="text/javascript">
        $(document).ready(function() {
        // @shraddha27052024- multiple delete
        $('#select_all').on('click',function(){
            if(this.checked){
                $('.checkbox').each(function(){
                    this.checked = true;
                });
            }else{
                $('.checkbox').each(function(){
                    this.checked = false;
                });
            }
            $("#DelAuditBtn").html("Delete ("+$('.checkbox:checked').length+")");
        });
        $(document).on('click', '.checkbox', function() {
            if($('.checkbox:checked').length == $('.checkbox').length){
                $('#select_all').prop('checked',true);
            }else{
                $('#select_all').prop('checked',false);
            }
            $("#DelAuditBtn").html("Delete ("+$('.checkbox:checked').length+")");
        });//end
    });

    function deleteMultipleConditions() {
        if ($('.checkbox:checked').length > 0) {
            var checkbox_value = [];
            $('.checkbox:checked').each(function() {
                checkbox_value.push($(this).val());
            });
            console.log('checkbox_value',checkbox_value)
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this! Delete will be perfomed based on unique ID all the conditions added against unique id will be deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: site_url + 'admin/formviaform/ifblock/multipledelete',
                        method: "POST",
                        data: { unique_ids: checkbox_value },
                        success: function(res) {
                            $("#DelAuditBtn").html("Delete (0)");
                            // ajaxTableLoad();
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Your ifblock conditions has been deleted.',
                                icon: 'success'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Reload the page only after the user clicks "OK"
                                    location.reload();
                                }
                            });
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Your ifblock conditions is safe :)',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Reload the page only after the user clicks "OK"
                            location.reload();
                        }
                    });
                }
            });

        } else {
            Swal.fire({
                title: 'No records selected',
                text: 'Please select at least one record to delete.',
                icon: "warning",
            });
            return false;
        }
    }

    //@kiran@12112025#ifblocksoftdelete - Feature - 398248 - Add soft delete for if-block conditions
    function deleteRecord(event, deleteUrl) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this! Delete will be perfomed based on unique ID all the conditions added against unique id will be deleted.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = deleteUrl;
            }
        });
    }
    //end@kiran

</script>
<style>

.m-menu__link-text.diy-chg {
    padding-left: 18px !important;
}
</style>