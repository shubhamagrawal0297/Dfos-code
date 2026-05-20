<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_plant_asset = $this->session->userdata("is_user_logged_in")['is_plant_asset'];
$dylabels = $this->Sitefunction->getDynamicLables();
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : ''; 

// @maulik @02122024 ##userpersona
$group_id = $this->session->userdata("is_user_logged_in")['group_id'];//  @maulik@02122024 ##userpersona
$isActionAvailable = $this->UserPersona->getAccessLevelData(array(
    "group_id" => $group_id,
    "screen_slug" => 'raise_ticket',
    "access_level_slug" => 'raise_ticket_action_column'
));

$isClosedAvailable = in_array($user_role, [2, 7]);

?>
<?php $this->load->view("layout/header");?>
<style>
    /* // @maulik@20122024 ## raise ticket ajax pagination */
    .image-cell {
        display: flex;
        align-items: center;
        max-width:300px!important;
        overflow: scroll!important;
    }
    .dt-buttons {
        margin-left: 5px;
    }

    .btn-success {
        background-color: #5670F1 !important;
        border-color: transparent !important;
    }

    /* 1. Base Setup */
    .rating-wrapper {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }

    .rating-wrapper input {
        display: none;
    }

    .rating-wrapper label {
        width: 40px;
        height: 40px;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cpath fill='%23ccc' d='M50 2.5l12.9 39.5h41.5L70.9 66.2 83.8 105.7 50 81.2l-33.8 24.5 12.9-39.5L2.6 42h41.5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 70%;
        transition: .3s;
        cursor: pointer;
    }

    /* 2. Persistent Selection (Stays gold if checked) */
    .rating-wrapper input:checked ~ label {
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cpath fill='%23ffc107' d='M50 2.5l12.9 39.5h41.5L70.9 66.2 83.8 105.7 50 81.2l-33.8 24.5 12.9-39.5L2.6 42h41.5z'/%3E%3C/svg%3E");
    }

    /* 3. Hover Effect - ONLY IF NOT READONLY */
    /* This prevents the "gold flash" on mouseover in view mode */
    .rating-wrapper:not(.readonly) label:hover,
    .rating-wrapper:not(.readonly) label:hover ~ label {
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cpath fill='%23ffc107' d='M50 2.5l12.9 39.5h41.5L70.9 66.2 83.8 105.7 50 81.2l-33.8 24.5 12.9-39.5L2.6 42h41.5z'/%3E%3C/svg%3E");
    }

    /* 4. View Mode (Readonly) Adjustments */
    .rating-wrapper.readonly label {
        cursor: default !important;
        pointer-events: none; /* This kills ALL mouse interactions (hover/click) */
    }
    /* @Nilesh@16042026##radio button design */
    /* Increase the scale of the radio button */
        .big-radio {
            width: 20px;
            height: 20px;
            cursor: pointer;
            vertical-align: middle;
            margin-top: 0px !important; /* Fix for Bootstrap alignment */
        }

        /* Adjust the label to align with the bigger button */
        .form-check-label {
            font-size: 1.1rem; /* Make text slightly bigger to match */
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        /* Optional: Change color when selected (Bootstrap primary color) */
        .big-radio:checked {
            background-color: #007bff;
            border-color: #007bff;
        }
    /* @end@Nilesh */
</style>
<!-- // @maulik@25-11-2024 - ## raise ticket ui changes -->
<div class="modal fade" id="ticketClosureModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ticket Closure</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body ticket_closure_div">
                <!-- Content will be loaded here via AJAX -->
            </div>
        </div>
    </div>
</div>
<!-- end -->
<div class="m-content">
    <!-- @Nilesh New Ui desgin start -->
    <div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Raise Ticket</h3>
                </div>
            </div>
        </div>
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/TicketController/addServiceTicket" method="post" enctype="multipart/form-data" id=ticketForm>
                <div class="m-portlet__body">
                    <div class="row">
                        <?php if(in_array($user_role,array(7))) : ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">On Behalf of:</label>
                                    <div class="radio-group ml-4 mt-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input big-radio" type="radio" name="onbehalf" id="self" value="self" checked  >
                                            <label class="form-check-label pl-2 font-weight-bold" for="self">Self</label>
                                        </div>
                                        <div class="form-check form-check-inline ml-4">
                                            <input class="form-check-input big-radio" type="radio" name="onbehalf" id="other" value="other">
                                            <label class="form-check-label pl-2 font-weight-bold" for="other">Other</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 optionUserSelect" style="display:none;" >
                                <div class="form-group">
                                    <label for="example-text-input" class="form-label">
                                        Name<span id="alert">*</span>
                                    </label>
                                    <input type="hidden" name="username" class="form-control m-input" value="">
                                    <select class="form-control m-input" id="user_id" name="user_id" style="width: 100%;">
                                        <option value="">Select User</option>    
                                        <?php foreach ($user_list as $value) { ?>
                                        <option user-name="<?=$value->username?>" value="<?=$value->user_id?>"><?=$value->username?></option>    
                                        <?php } ?>                                        
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="col-md-4 userNameSelected" style="display:block;" >
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Name<span id="alert">*</span>
                                </label>
                                <input required type="text" name="name" class="form-control m-input" value="<?= $username ?>" readonly> <!-- @maulik@30102024 - ## show logged in user name -->
                            </div>
                        </div>       
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Contact Number
                                </label>
                                <!-- @maulik@23122024 - ## contact no must be 10 digit only -->
                                <input type="Number" id="contact_number" name="contact_number" class="form-control m-input" oninput="validateContactNo()" placeholder="Contact Number">
                                <div id="contactNoError" class="error"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <!-- //@mitesh@24102024 Add hidden values for mixpanel  -->
                                <input type="hidden" name="module_name">
                                <input type="hidden" name="module_type">

                                <label for="example-text-input" class="form-label">
                                    Module Name<span id="alert">*</span>
                                </label>
                                <select class="form-control m-input" id="sel1" name="module_id" required >
                                    <option value="">Select Module</option>    
                                    <?php foreach ($module_list as $value) { ?>
                                    <option module-type="<?=$value->module_type?>" value="<?=$value->module_id?>"><?=$value->module_name?></option>    
                                    <?php } ?>                                        
                                    <option value="0">Others</option>
                                </select>
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Severity<span id="alert">*</span>
                                </label>
                                <select class="form-control m-input" id="severity" name="severity" required >  
                                    <option value="">Select Severity</option>
                                    <option value="Critical">Critical</option>
                                    <option value="High">High</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Low">Low</option>
                                </select>
                            </div>
                        </div> -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Category<span id="alert">*</span>
                                </label>
                                <select class="form-control m-input" id="category_id" name="category_id" required >  
                                    <option value="">Select category</option>
                                    <?php foreach($severity_category as $value){ ?>
                                        <option value="<?=$value->category_id?>" data-severity="<?=$value->severity_name;?>" ><?=$value->category_name?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Severity<span id="alert">*</span>
                                </label>
                                <input type="text" name="severity" id="severity_input" class="form-control m-input" placeholder="Severity" readonly>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Subject<span id="alert">*</span>
                                </label>
                                <input type="text" name="subject" required class="form-control m-input" placeholder="Subject" >
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Description<span id="alert">*</span>
                                </label>
                                <textarea name="description" class="form-control m-input" rows="3" required placeholder="Description"></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="example-text-input" class="form-label">
                                    Image
                                </label>
                                <input type="file" name="service_images[]" accept="image/png, image/gif, image/jpeg"  multiple class="form-control m-input" id="imgInp">
                                <img id="blah" src="#" width="100PX" alt="" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12 text-right">
                                <button type="Submit" class="btn btn-success" id="submitBtn" >Submit</button>
                                <button type="button" onclick="resetForm();" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- end -->

    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="col-md-4 pl-0 hidden date_filter" style="display: flex; position: absolute; margin-left: calc(16vw); maragin-top: -22px; z-index: 1;">
                <div class="form-group col-md-8 pl-0 mb-0 moduleSelect">
                    <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="<?=(!empty($search_data->formdate) && $search_data->formdate != '' ? date('d-m-Y',strtotime($search_data->formdate)) : '');?>" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="<?=(!empty($search_data) && $search_data->todate != '' ? date('d-m-Y',strtotime($search_data->todate)) : '');?>"  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer;padding: 8px 14px;border-radius: 4px !important; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
                </div> 
                
                <div>
                    <button class="btn btn-success applydatefilter " style="padding: 9px 30px;">Apply</button>
                </div>
                
            </div>
            <!-- <div class="col-md-2 pl-0 hidden date_filter" style="display: flex; position: absolute; margin-left: calc(64vw); maragin-top: -22px; z-index: 1;">
                <div class="mr-2">
                    <select id="status_filter" class="form-control" style="width: 140px;border-radius: 4px !important;">
                        <option value="">All Tickets</option> 
                        <option value="1">Pending</option>
                        <option value="2">Closed</option>
                        <option value="3">Escalated</option>
                        <option value="4">Reopened</option>
                    </select>
                </div>
            </div> -->
            <table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
                <thead>
                    <tr>
                       
                        <th>TICKET NO </th>
                        <th>Raised By</th> <!-- @Nilesh@30032026##Username to Raised by  -->
                        <!-- <th>NAME</th> -->
                        <th>SUBJECT</th>
                        <!-- <th>TYPE</th> -->
                        <th>MODULE</th>
                        <th>REMARK</th>
                        <th>IMAGE</th>
                        <th>Severity</th>
                        <th>Category</th>
                        <th>STATUS</th>
                        <th>Issue Related to</th> <!-- @Nilesh@25032026## issue related to column add -->
                        <th>CLOSURE REMARK</th><!-- // @maulik@25-11-2024 - ## raise ticket ui changes -->
                        <th>CLOSURE ATTACHMENT</th><!-- // @maulik@25-11-2024 - ## raise ticket ui changes -->
                        <th>RAISED ON</th>
                        <th>CLOSED ON</th>
                        <th>Feedback</th>
                        <!-- @maulik@17122024 - Hide actiion column if user role 8:Machine Manager -->
                        <th class="action-column" >ACTION</th>
                        <!-- @Nilesh@06042026##remove action column access all user hase access action column style="<?=$user_role == 8 ? 'display:none' : ($isActionAvailable?'display:block':'display:none')?>" -->
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>
<!-- @Nilesh@30032026##- feedback model form -->
<div class="modal fade" id="feedbackModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    FeedBack
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=site_url('admin/raise/ticket/feedback');?>" id="submit_map" novalidate>
                    <input type="hidden" name="csrf_token" id="csrf_token_id" value="<?=$this->security->get_csrf_hash();?>" />
                    <input type="hidden" name="ticket_id" id="ticket_id" value="">

                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label d-block">Rate your experience</label>
                                    <div class="rating-wrapper">
                                        <input type="radio" name="product_rating" id="star5" value="5"><label for="star5"></label>
                                        <input type="radio" name="product_rating" id="star4" value="4"><label for="star4"></label>
                                        <input type="radio" name="product_rating" id="star3" value="3"><label for="star3"></label>
                                        <input type="radio" name="product_rating" id="star2" value="2"><label for="star2"></label>
                                        <input type="radio" name="product_rating" id="star1" value="1"><label for="star1"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">
                                        Feedback 
                                    </label>
                                    <textarea class="form-control m-input" name="feedback" id="feedback" title="Feedback" ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success" id="btnEdit" >
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<!-- @Nilesh@end -->

<!-- @Nilesh@17042026##reopen ticket model start -->
<div class="modal fade" id="reOpenModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Re-open Ticket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?=site_url('admin/TicketController/reOpenServiceTicket');?>" enctype="multipart/form-data" id="submit_map" novalidate>
                    <input type="hidden" name="csrf_token" id="csrf_token_id" value="<?=$this->security->get_csrf_hash();?>" />
                    <input type="hidden" name="ticket_id" id="modal_ticket_id">
                    <div class="m-portlet__body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Reason for Re-opening</label>
                                    <textarea class="form-control" name="description" rows="3" required placeholder="Reason for Re-opening"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Attach Images (Optional)</label>
                                    <input type="file" name="ticket_images[]" accept="image/png, image/gif, image/jpeg"  multiple class="form-control m-input" id="imgInp">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success" id="btnEdit" >
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- @Nilesh@17042026##show reopend ticket data -->
<div class="modal fade" id="viewReOpenModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Re-opened Ticket Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label style="font-weight: bold;">Reason for Re-opening:</label>
                                <p id="view_reopen_description" class="p-2 bg-light border rounded"></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label style="font-weight: bold;">Attached Images:</label>
                                <div id="view_reopen_images_container" class="d-flex flex-wrap border p-2 rounded bg-light"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- @end@nilesh -->

<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<?php $this->load->view("layout/DatatableJsCss");?>
<?php
//@mitesh@02062025#RaiseTicketImagePreview
$this->load->view("layout/image_preview");
?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
	button.dt-button.buttons-excel{
		margin-left:0 !important;
	}

    .date_filter{
        position: relative !important;
        margin-left:0 !important;
    }
}
</style>
<!-- @end -->
<style>
    div.dt-buttons{
        right: 0;
        display: flex;
    }
</style>

<script>

    // @Nilesh@15042026## user select 2 declare
    $("#user_id").select2({
        placeholder:"Select User"
    });

    $("#user_id").change(function(){ //@Nilesh@15042026 Add username to store in database 
        $("input[type=hidden][name=username]").val($(this).find("option:selected").text());
    });
    $("#severity").select2({
        placeholder:"Select severity"
    });

    $("#category_id").select2({
        placeholder:"Select category"
    });
    
    // end

    $("#sel1").select2({
        placeholder:"Select Module"
    });

    $("#sel1").change(function(){ //@mitesh@24102024 Add hidden values for mixpanel 
        $("input[type=hidden][name=module_name]").val($(this).find("option:selected").text());
        $("input[type=hidden][name=module_type]").val($(this).find("option:selected").attr("module-type"));
    });

    var start = moment().subtract(29, 'days');
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
    }
    var today = new Date();
	var startNew = moment(today, "DD-MM-YYYY");

	$('#datepicker_todate').daterangepicker({
        autoUpdateInput: false,
        startDate: start,
        endDate: end,
        alwaysShowCalendars: true,
        locale: {
            format: 'DD-MM-YYYY',
            cancelLabel: 'Clear'
        }
    }, cb);
    cb(start, end);

    $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
    $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
    $('#todate').attr('value', end.format('MM/DD/YYYY'));
    
    $(document).ready(function() {

        functionReportDrow();

        $('.applydatefilter').click(function(){
            functionReportDrow();
        });

        function functionReportDrow(){
            var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
            var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
            $('#sample_1').DataTable().clear().destroy();
            $('#sample_1').dataTable({
                order: [],
                dom: 'fBrtlip',
                scrollX: true,
                buttons: [
                    //'excel'
                    {
                        extend: 'excelHtml5',
                        text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                        titleAttr: 'Excel',
                        exportOptions: {
                            columns: ':lt(14)',  
                            //columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                        }
                    },
                ],
                "language": {
                    "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
                    "searchPlaceholder": "Search",
                    "lengthMenu": '_MENU_ items per page',
                    "info": '_START_ - _END_ of _TOTAL_ items',
                },
                pageLength: 10,
                "lengthMenu": [ 10, 50 , 100 , 200 , 500 ],
                "bSort":false,
                'processing': true,
                'serverSide': true,
                "ordering": false,
                'serverMethod': 'post',
                'ajax': {
                    'url': site_url + 'admin/TicketController/listFilter',
                    'data': function(data) {
                        data.fromdate = $('input[name=fromdate').val();
                        data.todate = $('input[name=todate]').val();
                        data[csrf_name] = csrf_token;
                        data.status_filter = $('#status_filter').val();
                    },

                },
                initComplete: function() {
                    // Define your dropdown HTML
                    var filterHtml = `
                        <select id="status_filter" class="form-control status-dropdown-filter" style="width:140px;" >
                            <option value="">All Tickets</option> 
                            <option value="1">Pending</option>
                            <option value="2">Closed</option>
                            <option value="3">Escalated</option>
                            <option value="4">Reopened</option>
                        </select>`;

                    // Prepend it to the DataTables button container (.dt-buttons)
                    // This places it exactly before the Excel button
                    $('.dt-buttons').prepend(filterHtml);

                    // Optional: Trigger table redraw on change
                    $('#status_filter').on('change', function() {
                        $('#sample_1').DataTable().draw();
                    });
                },
                'deferRender': true,
                'columns': [
                    { data: 'service_ticket_no'},
                    { data: 'user_name'},
                    // { data: 'raised_by'},
                    { data: 'service_subject'},
                    { data: 'module_name'},
                    { data: 'service_remark'},
                    { 
                        data: null, title: 'IMAGE',
                        render: function(data, type, detail, meta) {
                            if (detail.service_image && Array.isArray(detail.service_image)) {
                                // Generate HTML for each image
                                return detail.service_image.map(url => 
                                    //@mitesh@02062025#RaiseTicketImagePreview
                                    `<img onclick="showDetails('${url}')" src="${url}" alt="Service Image" style="width:70px; height:70px; margin-right:5px;">`
                                ).join('');
                            }
                            return ''; // Fallback if no images are available
                        },
                        createdCell: function(td, cellData, rowData, row, col) {
                            if (rowData.service_image && Array.isArray(rowData.service_image) && rowData.service_image.length > 0) {
                                $(td).addClass('image-cell'); // Add the custom class only if images exist
                            }
                        }
                        
                    },
                    { data: 'service_severity'},
                    { data: 'service_category'},
                    // { data: 'status_name'},
                    { 
                        data: null, // title: 'CLOSURE ATTACHMENT',
                        render: function(data, type, detail, meta) {
                            var html_action = '';
                            if(detail.status_name == 'Pending'){
                                html_action += ``;
                                html_action += `<button type="button" class="btn btn-status planned-color">Pending</button>`;
                            }
                            if(detail.status_name == 'Completed'){
                                html_action += `<button type="button" style="width:94px;" class="btn btn-status active-color">Closed</button>`;
                            }
                            if(detail.status_name == 'Escalated'){
                                html_action += `<button type="button" style="width:94px;" class="btn btn-status stopped-color">Escalated</button>`;
                            }
                            if(detail.status_name == 'Reopened'){
                                html_action += `<button type="button" style="width:94px;" class="btn btn-status stopped-color">Reopened</button>`;
                            }
                            return html_action;
                        },
                    },
                    { data: 'issue_related_to'},
                    { data: 'closed_remark'},
                    { 
                        data: null, title: 'CLOSURE ATTACHMENT',
                        render: function(data, type, detail, meta) {
                            if(detail.issue_attachment){
                                //@mitesh@02062025#RaiseTicketImagePreview
                                return `<img onclick="showDetails('${detail.issue_attachment}')"  src="${detail.issue_attachment}" alt="Service Image" style="width:70px; height:70px; margin-right:5px;">`;
                            }
                            return '';
                        },

                    },
                    { data: 'created_at'},
                    { data: 'closed_at'},
                    {
                        data:'',
                        class:'text-center',
                        title: 'Feedback',
                        render: function (data, type, detail, meta) {

                            var hasFeedback = (detail.rating && detail.rating > 0) || (detail.feedback_description && detail.feedback_description.trim() !== "");

                            var button_text = hasFeedback ? 'View Feedback' : 'Share Feedback';

                            var show_rating = (detail.is_rating && detail.is_rating > 0) ? true : false;

                            var html_action = '';
                        
                            if (detail.status == 2 && show_rating == true) {
                                html_action = `<button class="btn btn-sm btn-success sendAcknowledgmentBtn" rel="${detail.id}" data-ticket-id="${detail.id}">Acknowledge</button>`;
                            }
                            if (detail.status == 3 && show_rating == true) {

                                html_action = `<button class="btn btn-sm btn-success sendFeedbackBtn" rel="${detail.id}" data-rating-id="${detail.rating}" data-feedback-id="${detail.feedback_description}" data-edit-id="${button_text}" >${button_text}</button>`;
                            }

                            return html_action;
                            
                        },

                    },
                    {
                        data:'',
                        class:'text-center',
                        title: 'ACTION',
                        // visible: "<?= $isActionAvailable ? true : false ?>",
                        render: function (data, type, detail, meta) {
                            let isClosedAvailable = `<?= $isClosedAvailable ? true : false; ?>`;
                            var escalatemsg = "'Are you sure you want to escalate this ticket?'";
                            var html_action = '';
                            if (detail.is_escalation_show == 1 && detail.is_escalation_send == 0 && detail.status == 1) {
                                html_action += `<a class="dropdown-item" href="${site_url}admin/TicketController/serviceTicketEscalation/${detail.id}" onclick="return confirm(${escalatemsg})" ><img src="<?= site_url(); ?>assets/image_used/Tag.svg?>" alt="Escalation" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Escalation </a>`;
                            }

                            if (detail.status == 1 && isClosedAvailable) {
                                html_action += `<a class="dropdown-item showTicketClosurePopup" name="close_ticket" data-ticket-id="${detail.id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Table Action.svg?>" alt="Close Ticket" style="width: 17px; height: 17px;"> Close Ticket </a>`;
                            }
                            if(detail.is_reopen_ticket == 1){
                                html_action += `<a class="dropdown-item reOpenTicket" name="reOpenTicket" data-ticket-id="${detail.id}" href="#"><img src="<?= site_url(); ?>assets/image_used/tag.svg?>" alt="Re-open Ticket" style="width: 17px; height: 17px;"> Re-open Ticket </a>`;
                            }
                            if(detail.is_reopen_data == 1){
                                html_action += `<a class="dropdown-item reOpenTicketView" name="reOpenTicketView" data-ticket-id="${detail.id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Reopen Details" style="width: 17px; height: 17px;"> Reopen Details</a>`;
                            }
                            if (detail.status == 1 || detail.is_reopen_ticket == 1 || detail.is_reopen_data == 1) {
                                return '\
                                    <div class="dropdown">\
                                        <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">\
                                            <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">\
                                        </a>\
                                        <div class="dropdown-menu dropdown-menu-right">\
                                            '+html_action+'\
                                        </div>\
                                    </div>\
                                ';
                            }else{
                                return '';
                            }
                        },
                    }
                ],
            });
        }

        // Redraw table when dropdown changes
        $('#status_filter').on('change', function() {
            functionReportDrow();
        });
    });
</script>
<script>
function resetForm() {
    document.getElementById("ticketForm").reset();
    // document.getElementById("sel1").selectedIndex = 0;
    $('#sel1').val(null).trigger('change');
}
</script>
<!-- // @maulik@25-11-2024 - ## raise ticket ui changes -->
<script type="text/javascript">
    $(document).ready(function() {
        // $(document).on('click','.showTicketClosurePopup',function() {
        $("#sample_1").on("click", ".showTicketClosurePopup", function(){ 
            var ticket_id = $(this).data('ticket-id');
            if (ticket_id) {
                $.ajax({
                    type: 'GET',
                    url: '<?= site_url('admin/TicketController/viewTicketClosure'); ?>',
                    data: {
                        ticket_id: ticket_id,
                    },
                    success: function(response) {
                        //console.log(response);
                        if (response) {
                            $(".ticket_closure_div").html(response);
                            $("#ticketClosureModal").modal('show');
                            $("#ticketClosureModal").removeAttr('aria-hidden');
                        } else {
                            alert("Failed to load ticket details.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + error);
                    }
                });
            }
        });
    });
</script>
<!-- end -->

<!-- @maulik@23122024 - ## contact no must be 10 digit only -->
<script type="text/javascript">
    function validateContactNo() {
        var contactNoInput = document.getElementById('contact_number');
        var contactNoError = document.getElementById('contactNoError');
        var submitBtn = document.getElementById('btn-submit');

        var contactNo = contactNoInput.value.trim(); // Remove leading/trailing spaces

        // checking number length and also checking it should be numeric only
        if ((contactNo.length === 10 && /^\d+$/.test(contactNo)) || (contactNo.length === 0)) {
            contactNoError.textContent = '';
            submitBtn.removeAttribute('disabled');
            
        } else {
            contactNoError.textContent = 'Please enter a valid 10-digit mobile number';
            submitBtn.setAttribute('disabled', 'true'); 
        }
    }
</script>
<!-- end -->

<!-- @Nilesh@20012026#-validation to multiple time submit button in form submit -->
    <script>
        document.getElementById('ticketForm').onsubmit = function() {
            // Disable the button to prevent multiple clicks
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = 'Processing...'; // Optional: Change text to show progress
            return true; // Allow the form to actually submit
        };
    </script>
<!-- end -->
<script>

    $(document).on('click', '.sendAcknowledgmentBtn', function(e) {

        e.preventDefault(); // Prevent immediate toggle
        const ticket_id = $(this).attr('rel');

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you really want to Acknowledge?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancel',
            confirmButtonText: 'Yes',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: site_url + 'admin/TicketController/updteticketStatus', // Update to your actual endpoint
                    type: 'get',
                    data: {
                        ticket_id: ticket_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire(
                                'Acknowledged!',
                                'The ticket has been acknowledged.',
                                'success'
                            ).then(() => {
                                window.location.href = response.redirect_url;
                            });
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        alert('An error occurred while communicating with the server.');
                    }
                });
            }else {
                // User cancelled the change, revert the checkbox to its previous state
                // $this.prop("checked", !status_state);
            }
        });

        // Optional: Show modal, open form, or send AJAX
        // if (confirm(`Are you sure you want to Acknowledge?`)) {
          
        // }
    });

    $(document).on("click", ".sendFeedbackBtn", function(){
        const ticket_id = $(this).attr('rel');

        // This gets the value of data-rating-id
        const rating = $(this).data('rating-id'); 
    
        // This gets the value of data-feedback-id
        const feedback = $(this).data('feedback-id');

        const edit_status = $(this).data('edit-id');



        // 1. Set the hidden ticket ID
        $("#ticket_id").val(ticket_id);
        
        // 2. Clear the textarea feedback
        $("#feedback").val(feedback ? feedback : '');
        
        // 3. UNSELECT all star ratings (sets it to 0/unselected)
        $('input[name="product_rating"]').prop('checked', false);

        // If a rating exists, find the radio button with that value and check it
        if(rating) {
            $(`input[name="product_rating"][value="${rating}"]`).prop('checked', true);
        }

        const rating_wrapper = $(".rating-wrapper");
        if(edit_status == 'View Feedback'){
            rating_wrapper.addClass('readonly'); // CSS uses this to block hover
            $("#btnEdit").hide();
            $("#feedback").prop('disabled', true);
            $('input[name="product_rating"]').prop('disabled', true);
        }else{
            
            rating_wrapper.removeClass('readonly'); // Enables hover again            
            // 2. Enable the actual inputs
            $('input[name="product_rating"]').prop('disabled', false);
            $("#feedback").prop('disabled', false);
            $("#btnEdit").show();
        }

        $("#feedbackModel").modal('toggle');
    });


    // @Nilesh@15042026## To handle dynamic category updates based on the selected severity
    $(document).ready(function() {
        // Data Mapping
        // const categoryData = {
        //     "Critical": [
        //         "Application not functioning", "Unable to submit data", "Login failure", 
        //         "Machine offline", "Workflow not functioning as expected", 
        //         "Unable to select machine/area", "Others"
        //     ],
        //     "High": [
        //         "New user creation", "User mapping issues", "Schedule updates", 
        //         "Model/SKU updates", "Rename/label changes", "Others"
        //     ],
        //     "Medium": [
        //         "Shift time modification", "Data mismatch between reports and dashboard", 
        //         "Machine running but data not updating", "Dashboard alignment issues", 
        //         "Missing graphs/columns in reports", "Others"
        //     ],
        //     "Low": [
        //         "New feature requests", "Filters not working in dashboards/reports", 
        //         "Drill-down functionality not working", "Dashboard data not refreshing", 
        //         "High loading time", "Email notifications not being sent", 
        //         "Request to add more machines/areas in current process", 
        //         "Hardware not working", "Others"
        //     ]
        // };

        // $('#severity').on('change', function() {
        //     const selectedSeverity = $(this).val();
        //     const $categoryDropdown = $('#category');

        //     // Clear existing options
        //     $categoryDropdown.empty();
        //     $categoryDropdown.append('<option value="">Select Category</option>');

        //     if (selectedSeverity && categoryData[selectedSeverity]) {
        //         // Populate new options
        //         categoryData[selectedSeverity].forEach(function(item) {
        //             $categoryDropdown.append($('<option>', {
        //                 value: item,
        //                 text: item
        //             }));
        //         });
        //     }
        // });

        // @Nilesh@11052026# To set severity value in hidden input based on category selection
        $('#category_id').on('change', function() {
            // Get the custom data attribute from the selected option
            var severity = $(this).find(':selected').data('severity');
            
            // Update the hidden input
            $('#severity_input').val(severity);
        });
        // end@nilesh
    });

    $(document).ready(function() {
        // Function to toggle visibility
        function toggleUserSelection() {
            const selectedValue = $('input[name="onbehalf"]:checked').val();
            if (selectedValue === 'self') {
                $('.userNameSelected').show();    // Show the readonly input
                $('.optionUserSelect').hide();    // Hide the dropdown
                $('#user_id').prop('required', false); // Optional: remove required from hidden field
            } else if(selectedValue === 'other' ) {
                $('.userNameSelected').hide();    // Hide the readonly input
                $('.optionUserSelect').show();    // Show the dropdown
                $('#user_id').prop('required', true);  // Optional: make dropdown required
            }else{
                $('.userNameSelected').show();     // Show the readonly input
                $('.optionUserSelect').hide();    // Hide the dropdown
                $('#user_id').prop('required', false); // Optional: remove required from hidden field
            }
        }

        // Trigger on radio button change
        $('input[name="onbehalf"]').on('change', function() {
            toggleUserSelection();
        });

        // Run once on page load to ensure correct state
        toggleUserSelection();
    });

    // @Nilesh@17042026#reopen ticket model show
    $(document).on('click', '.reOpenTicket', function(e) {
        e.preventDefault();
        
        // Get the ID from the data attribute you already have
        const ticketId = $(this).data('ticket-id');
        
        // Set the ID in the hidden input and show modal
        $('#modal_ticket_id').val(ticketId);
        $('#reOpenModal').modal('show');
    });

    $(document).on('click', '.reOpenTicketView', function(e) {
        e.preventDefault();
        
        // 1. Initialize the DataTable instance
        var table = $('#sample_1').DataTable();
        
        // 2. Get the specific row data where the button was clicked
        var rowData = table.row($(this).parents('tr')).data();

        // If your table uses responsive child rows, use this instead:
        if (rowData === undefined) {
            var selected_row = $(this).closest('tr').prev();
            rowData = table.row(selected_row).data();
        }

        if (rowData) {
            // 3. Set Description (matching your key from the PHP controller)
            $('#view_reopen_description').text(rowData.reopen_description || 'No reason provided.');

            // 4. Handle Images Array
            let imageHtml = '';
            if (rowData.reopen_images && rowData.reopen_images.length > 0) {
                rowData.reopen_images.forEach(url => {
                    imageHtml += `
                        <div class="m-1">
                            <a href="javascript:void(0);" onclick="showDetails('${url}')" >
                                <img src="${url}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                            </a>
                        </div>`;
                });
            } else {
                imageHtml = '<p class="text-muted p-2">No images uploaded.</p>';
            }
            
            $('#view_reopen_images_container').html(imageHtml);

            // 5. Open the Modal
            $('#viewReOpenModal').modal('show');
        } else {
            console.error("DataTables row data could not be found.");
        }
    });

    
</script>