<style>
    /* 1. Import Poppins Font */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* 2. Apply Poppins to all elements inside the support system */
    .support-ticket-system,
    .support-ticket-system *,
    .support-ticket-system input,
    .support-ticket-system select,
    .support-ticket-system textarea,
    .support-ticket-system button,
    .select2-container--default .select2-selection--single .select2-selection__rendered,
    .select2-results__option {
        font-family: 'Poppins', sans-serif !important;
    }

    /* 3. Main Container Responsiveness (Form on left, Info on right) */
    .support-grid {
        display: flex;
        flex-direction: column; /* Stack vertically on mobile */
        gap: 24px;
        margin-top: 24px;
    }

    @media (min-width: 992px) { /* Desktop */
        .support-grid {
            flex-direction: row; /* Side-by-side on desktop */
            align-items: flex-start;
        }
        .support-left-col {
            flex: 0 0 68%;
            max-width: 68%;
        }
        .support-right-col {
            flex: 0 0 calc(32% - 24px);
            max-width: calc(32% - 24px);
        }
    }

    /* 4. Form Grid Responsiveness using Grid Areas */
    .support-form-grid {
        display: grid;
        grid-template-columns: 1fr; /* Single column on mobile */
        grid-template-areas:
            "onbehalf"
            "name"
            "contact"
            "module"
            "category"
            "severity"
            "subject"
            "description"
            "attachments";
        gap: 16px;
    }

    @media (min-width: 768px) { /* Tablet and Desktop Form Layout */
        .support-form-grid {
            grid-template-columns: repeat(2, 1fr); /* Two columns */
            grid-template-areas:
                "onbehalf onbehalf"
                "name contact"
                "module category"
                "severity subject"
                "description description"
                "attachments attachments";
            gap: 20px;
        }
    }

    /* 5. Input & Select2 Standardization */
    .support-form-group {
        width: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .support-label {
        font-weight: 500;
        margin-bottom: 6px;
        font-size: 14px;
        color: #374151;
    }

    .support-input, 
    .support-textarea,
    .select2-container .select2-selection--single {
        width: 100% !important;
        border: 1px solid #E1E2E9;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 14px;
        transition: border-color 0.2s;
    }

    /* Force Select2 dropdown container to 100% width */
    .support-form-group .select2-container {
        width: 100% !important;
    }

    .select2-container--default .select2-selection--single {
        height: 42px !important;
        display: flex;
        align-items: center;
    }

    .support-textarea {
        min-height: 100px;
        resize: vertical;
    }
</style>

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
<?php $this->load->view('raise_ticket/service_ticket_css'); ?>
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
    <div class="support-ticket-system">
        <div class="support-banner">
            <div class="support-banner-content">
                <h1>How can we help?</h1>
                <p>Our support team is ready to assist you. Fill out the form below and we'll get started on your request right away.</p>
            </div>
            <div class="support-banner-graphic-wrapper d-none d-md-block">
                <svg class="support-banner-graphic" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M16 32 C16 16, 48 16, 48 32" stroke-linecap="round"/>
                    <rect x="12" y="28" width="8" height="12" rx="4" fill="currentColor" opacity="0.2"/>
                    <rect x="12" y="28" width="8" height="12" rx="4" stroke="currentColor"/>
                    <rect x="44" y="28" width="8" height="12" rx="4" fill="currentColor" opacity="0.2"/>
                    <rect x="44" y="28" width="8" height="12" rx="4" stroke="currentColor"/>
                    <path d="M48 36 L52 42 L48 44" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="32" cy="34" r="12" stroke="currentColor"/>
                    <path d="M22 28 C26 22, 38 22, 42 28" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        <?php $this->load->view("layout/flash_messages"); ?>

        <form class="m-form" action="<?=site_url();?>admin/TicketController/addServiceTicket" method="post" enctype="multipart/form-data" id="ticketForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
            <div class="row mt-4">
                <!-- Left side: Form -->
                <div class="col-lg-8 col-md-12 mb-4">
                    <!-- Ticket Information Card -->
                    <div class="support-card">
                        <div class="support-card-header">
                            <svg class="support-card-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3>Ticket Information</h3>
                        </div>
                        <div class="support-card-body pt-3">
                            <div class="row">
                                <?php if(in_array($user_role,array(7))) : ?>
                                    <div class="col-12 mb-3">
                                        <div class="support-form-group">
                                            <label class="support-label">On Behalf of:</label>
                                            <div class="support-radio-group">
                                                <label class="support-radio-label" for="self">
                                                    <input class="support-radio-input" type="radio" name="onbehalf" id="self" value="self" checked>
                                                    Self
                                                </label>
                                                <label class="support-radio-label" for="other">
                                                    <input class="support-radio-input" type="radio" name="onbehalf" id="other" value="other">
                                                    Other
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if(in_array($user_role,array(7))) : ?>
                                    <div class="col-md-6 mb-3 optionUserSelect hidden">
                                        <div class="support-form-group">
                                            <label class="support-label">Name<span class="support-required">*</span></label>
                                            <input type="hidden" name="username" value="">
                                            <select class="support-select" id="user_id" name="user_id" style="width: 100%;">
                                                <option value="">Select User</option>    
                                                <?php foreach ($user_list as $value) { ?>
                                                <option user-name="<?=$value->username?>" value="<?=$value->user_id?>"><?=$value->username?></option>    
                                                <?php } ?>                                        
                                            </select>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="col-md-6 mb-2 userNameSelected">
                                    <div class="support-form-group">
                                        <label class="support-label">Name<span class="support-required">*</span></label>
                                        <input required type="text" name="name" class="support-input" value="<?= $username ?>" readonly>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-2">
                                    <div class="support-form-group">
                                        <label class="support-label">Contact Number</label>
                                        <input type="tel" id="contact_number" name="contact_number" class="support-input" oninput="validateContactNo()" min="1" placeholder="Contact Number">
                                        <div id="contactNoError" class="error text-danger" style="font-size:12px; margin-top:4px;"></div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="support-form-group">
                                        <input type="hidden" name="module_name">
                                        <input type="hidden" name="module_type">
                                        <label class="support-label">Module Name<span class="support-required">*</span></label>
                                        <select class="support-select" id="sel1" name="module_id" required >
                                            <option value="">Select Module</option>    
                                            <?php foreach ($module_list as $value) { ?>
                                            <option module-type="<?=$value->module_type?>" value="<?=$value->module_id?>"><?=$value->module_name?></option>    
                                            <?php } ?>                                        
                                            <option value="0">Others</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="support-form-group">
                                        <label class="support-label">Category<span class="support-required">*</span></label>
                                        <select class="support-select" id="category_id" name="category_id" required style="width: 100%;">  
                                            <option value="">Select category</option>
                                            <?php foreach($severity_category as $value){ ?>
                                                <option value="<?=$value->category_id?>" data-severity="<?=$value->severity_name;?>" ><?=$value->category_name?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="support-form-group">
                                        <label class="support-label">Subject<span class="support-required">*</span></label>
                                        <input type="text" name="subject" required class="support-input" placeholder="What's the issue about?" >
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="support-form-group">
                                        <label class="support-label">Severity Level</label>
                                        <input type="text" name="severity" id="severity_input" class="support-input" placeholder="Severity" readonly>
                                    </div>
                                </div>

                                <!-- Full Width Fields -->
                                <div class="col-12 mb-3">
                                    <div class="support-form-group">
                                        <label class="support-label">Description<span class="support-required">*</span></label>
                                        <textarea name="description" class="support-textarea" required placeholder="Include steps to reproduce, error messages, and any other relevant details..."></textarea>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <div class="support-form-group">
                                        <label class="support-label">Add attachments</label>    
                                        <div class="custom-file-upload">
                                            <label for="imgInp" class="support-upload-zone">
                                                <div class="support-upload-icon-wrapper">
                                                    <svg class="support-upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                    </svg>
                                                </div>
                                                <div class="support-upload-text">Drag & drop or <span class="support-upload-browse">browse</span></div>
                                                <div class="support-upload-note">Supports jpg, jpeg, png, gif files</div>
                                            </label>
                                            <input type="file" name="service_images[]" accept="image/png, image/gif, image/jpeg, image/jpg" multiple style="display: none;" id="imgInp">
                                            <div id="file-list-preview" class="d-flex flex-wrap mt-2">
                                                <img id="blah" src="#" width="100PX" alt="" style="display:none;" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="support-form-actions mt-3">
                                <button type="Submit" class="support-btn-primary" id="submitBtn">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right side: Info Panels -->
                <div class="col-lg-4 col-md-12">
                    <!-- Resolution Timeline -->
                    <div class="support-card resolution-timeline-card mb-4">
                        <div class="support-card-header">
                            <h3>Resolution Timeline:</h3>
                        </div>
                        <div class="support-card-body">
                            <p class="resolution-intro">The resolution timeline for your ticket will depend on the severity of the issue, as defined below:</p>
                            <ul class="resolution-list">
                                <li><strong>Critical:</strong> 4 working hours</li>
                                <li><strong>High:</strong> 16 working hours</li>
                                <li><strong>Medium:</strong> 24 working hours</li>
                                <li><strong>Low:</strong> 32 working hours</li>
                            </ul>
                            <p class="resolution-footer">&nbsp;</p>
                        </div>
                    </div>

                    <!-- Support Availability Box -->
                    <div class="support-availability-card mb-4">
                        <div class="support-availability-header">
                            <svg class="support-availability-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="9" stroke="#4b5563" stroke-width="2.2" fill="#fff"/>
                                <path d="M12 7V12" stroke="#1f2937" stroke-width="2" stroke-linecap="round"/>
                                <path d="M12 12L15 14" stroke="#ef4444" stroke-width="1.8" stroke-linecap="round"/>
                                <circle cx="12" cy="12" r="1.2" fill="#1f2937"/>
                            </svg>
                            <h3>Support Availability</h3>
                        </div>
                        <p class="support-availability-text">Monday to Saturday, 9:30 AM to 5:30 PM.</p>
                    </div>

                    <!-- Specialists Banner -->
                    <div class="specialists-banner" style="background-image: url('<?= site_url(); ?>assets/image_used/support_specialists.png');">
                        <div class="specialists-banner-text">
                            Your request will be handled by specialists
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- end -->

    <div class="sf-flow-page mt-4 p-0">
        <div class="m-portlet m-portlet--mobile" style="border: none !important; box-shadow: none !important; background: transparent !important;">
            <div class="m-portlet__body sf-flow-table-area sf-flow-table-area--loading" id="sf_flow_table_container" style="padding: 0 !important;">
                <div id="sf_flow_table_skeleton" class="sf-flow-table-skeleton" aria-hidden="true" style="border-radius: 14px;">
                    <div class="sf-flow-table-skeleton__row"></div>
                    <div class="sf-flow-table-skeleton__row"></div>
                    <div class="sf-flow-table-skeleton__row"></div>
                    <div class="sf-flow-table-skeleton__row"></div>
                    <div class="sf-flow-table-skeleton__row"></div>
                </div>
                <div class="hidden date_filter">
                    <div class="moduleSelect">
                        <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="<?=(!empty($search_data->formdate) && $search_data->formdate != '' ? date('d-m-Y',strtotime($search_data->formdate)) : '');?>" />
                        <input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="<?=(!empty($search_data) && $search_data->todate != '' ? date('d-m-Y',strtotime($search_data->todate)) : '');?>"  />
                        <div id="datepicker_todate">
                            <i class="fa fa-calendar"></i>&nbsp;
                            <span></span> <i class="fa fa-caret-down"></i>
                        </div>
                    </div> 
                    <button class="btn btn-success applydatefilter" type="button">Apply</button>
                </div>
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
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
                <form method="post" action="<?=site_url('admin/raise/ticket/feedback');?>" id="feedbackForm" novalidate>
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
                                    <button type="Submit" class="btn btn-success" id="feedbackSubmitBtn" >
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
                <form method="post" action="<?=site_url('admin/TicketController/reOpenServiceTicket');?>" enctype="multipart/form-data" id="reopenForm" novalidate>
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
                                    <input type="file" name="ticket_images[]" accept="image/png, image/gif, image/jpeg, image/jpg"  multiple class="form-control m-input" id="reopenImgInp">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success" id="reopenSubmitBtn" >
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

<!-- Modal for viewing all ticket images -->
<div class="modal fade" id="viewImagesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <style>
        .ticket-images-slider-wrapper {
            position: relative;
            padding: 0 45px;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .ticket-images-slider-container {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            gap: 16px;
            padding: 10px 0;
            width: 100%;
            scrollbar-width: none; /* Firefox */
        }

        .ticket-images-slider-container::-webkit-scrollbar {
            display: none; /* Chrome/Safari */
        }

        .ticket-images-slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            border: 1px solid #E1E2E9;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: background-color 0.2s, transform 0.2s, opacity 0.2s;
            padding: 0;
            outline: none;
        }

        .ticket-images-slider-btn:hover {
            background-color: #F8FAFC;
            transform: translateY(-50%) scale(1.05);
        }

        .ticket-images-slider-btn:active {
            transform: translateY(-50%) scale(0.95);
        }

        .ticket-images-slider-btn.prev-btn {
            left: 0;
        }

        .ticket-images-slider-btn.next-btn {
            right: 0;
        }

        .ticket-image-card {
            flex: 0 0 auto;
            width: 240px;
            background: #ffffff;
            border: 1px solid #E1E2E9;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            margin: 4px 0;
        }

        .ticket-image-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(17, 24, 39, 0.12);
        }

        .ticket-image-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
            cursor: pointer;
            border-bottom: 1px solid #F1F5F9;
        }

        .ticket-image-card-footer {
            padding: 10px 14px;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .ticket-image-card-footer a {
            font-size: 13px;
            color: #5570F1;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .ticket-image-card-footer a:hover {
            color: #4338CA;
        }
    </style>
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15); border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #E1E2E9; padding: 16px 24px; background-color: #fff;">
                <h5 class="modal-title" style="font-weight: 600; font-size: 16px; color: #2C2D33;">Service Ticket Images</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="background-color: #F8FAFC; border-radius: 8px; padding: 8px 12px; margin-top: -4px;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 24px; background-color: #F8FAFC; overflow: hidden;">
                <div class="ticket-images-slider-wrapper">
                    <!-- Left Arrow Button -->
                    <button type="button" class="ticket-images-slider-btn prev-btn" id="sliderPrevBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="2.5" style="width: 18px; height: 18px;">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    
                    <!-- Slider Container -->
                    <div id="modal_ticket_images_container" class="ticket-images-slider-container">
                        <!-- Images will be dynamically loaded here -->
                    </div>
                    
                    <!-- Right Arrow Button -->
                    <button type="button" class="ticket-images-slider-btn next-btn" id="sliderNextBtn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="2.5" style="width: 18px; height: 18px;">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #E1E2E9; padding: 16px 24px; background-color: #fff;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="width: 100px; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500; background-color: #F8FAFC; color: #6C7D91; border: 1px solid #E1E2E9;">Close</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/new_design.css">
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/css/fvf_gui_modern_ui.css">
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
    .custom-swal-popup {
        border-radius: 20px !important;
        padding: 30px !important;
        width: 420px !important;
    }
    .custom-swal-confirm-btn {
        background-color: #FA9A1C !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 20px !important;
        padding: 10px 32px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: background-color 0.2s, transform 0.1s !important;
        outline: none !important;
        box-shadow: 0 4px 12px rgba(250, 154, 28, 0.25) !important;
        margin-top: 15px !important;
    }
    .custom-swal-confirm-btn:hover {
        background-color: #e08817 !important;
    }
    .custom-swal-confirm-btn:active {
        transform: scale(0.98) !important;
    }
    
    /* Highlight the active/selected page in the pagination list */
    .dataTables_wrapper .dataTables_paginate .paginate_button.active,
    .dataTables_wrapper .dataTables_paginate .paginate_button.active a,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current a,
    .dataTables_wrapper .dataTables_paginate .page-item.active .page-link,
    .dataTables_wrapper .dataTables_paginate .active > .page-link,
    .dataTables_wrapper .dataTables_paginate .active {
        background: #1e60eb !important;
        border-color: #1e60eb !important;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(30, 96, 235, 0.22) !important;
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
    
    var currentStatusFilter = "";
    var sfFlowTableSkeletonHidden = false;

    function hideSfFlowTableSkeleton() {
        if (sfFlowTableSkeletonHidden) {
            return;
        }
        sfFlowTableSkeletonHidden = true;
        $('#sf_flow_table_skeleton').remove();
        $('#sf_flow_table_container').removeClass('sf-flow-table-area--loading');
        $('#sample_1').removeClass('hidden');
        $('.date_filter').removeClass('hidden');
        
        // Adjust column sizes now that the container is visible and has width
        setTimeout(function() {
            var table = $('#sample_1').DataTable();
            table.columns.adjust();
        }, 150);
    }

    function wrapSfDataTableFooter(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scroll = $wrapper.children('.dataTables_scroll').first();
        if ($scroll.length && !$scroll.parent().hasClass('sf-dt-table-panel')) {
            $scroll.wrap('<div class="sf-dt-table-panel"></div>');
        }

        var $main = $wrapper.children('.sf-flow-table-main').first();
        if (!$main.length) {
            $main = $('<div class="sf-flow-table-main"></div>');
            $wrapper.prepend($main);
        }

        $wrapper.children('.d-flex').appendTo($main);
        $wrapper.children('.sf-dt-table-panel').appendTo($main);

        var $footer = $wrapper.children('.sf-dt-footer').first();
        if (!$footer.length) {
            $footer = $('<div class="sf-dt-footer" aria-label="Table pagination"></div>');
            $wrapper.append($footer);
        }

        var $meta = $footer.children('.sf-dt-footer__meta').first();
        if (!$meta.length) {
            $meta = $('<div class="sf-dt-footer__meta"></div>');
            $footer.prepend($meta);
        }

        $wrapper.children('.dataTables_length').appendTo($meta);
        $wrapper.children('.dataTables_info').appendTo($meta);
        $wrapper.children('.dataTables_paginate').appendTo($footer);

        $wrapper.find('.dataTables_processing').appendTo($main.find('.sf-dt-table-panel').first().length
            ? $main.find('.sf-dt-table-panel').first()
            : $main);
    }

    function syncSfFlowTableHorizontalScroll(tableSelector) {
        var $wrapper = $(tableSelector).closest('.dataTables_wrapper');
        if (!$wrapper.length) {
            return;
        }

        var $scrollBody = $wrapper.find('.dataTables_scrollBody');
        var $scrollHead = $wrapper.find('.dataTables_scrollHead');

        if (!$scrollBody.length || !$scrollHead.length) {
            return;
        }

        $scrollHead.scrollLeft($scrollBody.scrollLeft());

        $scrollBody.off('scroll.sfFlowSync').on('scroll.sfFlowSync', function() {
            $scrollHead.scrollLeft(this.scrollLeft);
        });
    }

    $(document).ready(function() {

        functionReportDrow();

        $('.applydatefilter').click(function(){
            functionReportDrow();
        });

        function functionReportDrow(){
            var csrf_name = '<?= $this->security->get_csrf_token_name(); ?>';
            var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';
            
            // Save date filter before destroying DataTable so it isn't deleted from DOM
            if ($('.date_filter').length) {
                $('#sf_flow_table_container').prepend($('.date_filter'));
            }

            $('#sample_1').DataTable().clear().destroy();
            $('#sample_1').dataTable({
                order: [],
                dom: '<"d-flex justify-content-between align-items-center"fB>rtlip',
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
                    "search": "",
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
                        data.status_filter = currentStatusFilter;
                    },

                },
                initComplete: function(settings, json) {
                    var $searchInput = $('#sample_1_filter input[type="search"]');
                    $('#sample_1_filter img').remove();
                    $searchInput.attr('placeholder', 'Search');

                    let $btnContainer = $(".dt-buttons");
                    $btnContainer.addClass('sf-flow-dt-buttons');

                    let $topRow = $('#sample_1_filter').parent();
                    let $leftWrapper = $topRow.find('.sf-flow-toolbar-left');
                    if (!$leftWrapper.length) {
                        $leftWrapper = $('<div class="sf-flow-toolbar-left"></div>');
                        $topRow.prepend($leftWrapper);
                    }

                    // Move search filter container into the left wrapper
                    $('#sample_1_filter').appendTo($leftWrapper);
                    
                    // Move status filter dropdown after search filter container inside the left wrapper
                    if (!$('#status_filter').length) {
                        var filterHtml = `
                            <select id="status_filter" class="form-control status-dropdown-filter" style="width:140px;" >
                                <option value="">All Tickets</option> 
                                <option value="1">Pending</option>
                                <option value="2">Closed</option>
                                <option value="3">Escalated</option>
                                <option value="4">Reopened</option>
                            </select>`;
                        $leftWrapper.append(filterHtml);
                        
                        if (currentStatusFilter) {
                            $('#status_filter').val(currentStatusFilter);
                        }

                        $('#status_filter').on('change', function() {
                            currentStatusFilter = $(this).val();
                            $('#sample_1').DataTable().draw();
                        });
                    } else {
                        $('#status_filter').appendTo($leftWrapper);
                    }

                    // Move date filter inside the left wrapper
                    $('.date_filter').appendTo($leftWrapper);
                },
                drawCallback: function(settings) {
                    hideSfFlowTableSkeleton();
                    wrapSfDataTableFooter('#sample_1');
                    syncSfFlowTableHorizontalScroll('#sample_1');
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
                            if (detail.service_image && Array.isArray(detail.service_image) && detail.service_image.length > 0) {
                                var imagesJson = encodeURIComponent(JSON.stringify(detail.service_image));
                                return `<button type="button" class="btn btn-sm btn-success view-service-images-btn" data-images="${imagesJson}" style=" cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">View Images</button>`;
                            }
                            return ''; // Fallback if no images are available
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
                                // html_action += `<a class="dropdown-item reOpenTicketView" name="reOpenTicketView" data-ticket-id="${detail.id}" href="#"><img src="<?= site_url(); ?>assets/image_used/Metrix.svg?>" alt="Reopen Details" style="width: 17px; height: 17px;"> Reopen Details</a>`;
                                html_action += `<a  class="dropdown-item serviceTicketHistory" name="serviceTicketHistory" href="${site_url}admin/service/ticket/history/view/${detail.id}" ><img src="<?= site_url(); ?>assets/image_used/history.svg?>" alt="View History" style="width: 17px; height: 17px;"> View History</a>`;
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

        // View images popup modal handler
        $("#sample_1").on("click", ".view-service-images-btn", function() {
            var imagesJson = $(this).attr('data-images');
            if (imagesJson) {
                var images = JSON.parse(decodeURIComponent(imagesJson));
                var imageHtml = '';
                if (images && images.length > 0) {
                    images.forEach((url, index) => {
                        imageHtml += `
                            <div class="ticket-image-card">
                                <img src="${url}" alt="Service Image ${index + 1}" onclick="showDetails('${url}')">
                                <div class="ticket-image-card-footer">
                                    <a href="${url}" download>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <polyline points="7 10 12 15 17 10"></polyline>
                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                        </svg> Download
                                    </a>
                                </div>
                            </div>`;
                    });
                } else {
                    imageHtml = '<p class="text-muted p-2">No images available.</p>';
                }
                $('#modal_ticket_images_container').html(imageHtml);
                $('#viewImagesModal').modal('show');
                
                // Show/hide navigation buttons based on scroll width vs client width after modal is shown
                setTimeout(function() {
                    var container = $('#modal_ticket_images_container')[0];
                    if (container) {
                        if (container.scrollWidth > container.clientWidth) {
                            $('#sliderPrevBtn, #sliderNextBtn').show();
                        } else {
                            $('#sliderPrevBtn, #sliderNextBtn').hide();
                        }
                    }
                }, 300);
            }
        });

        // Slider Navigation button click handlers
        $('#sliderPrevBtn').off('click').on('click', function() {
            var container = $('#modal_ticket_images_container');
            container.animate({
                scrollLeft: '-=260'
            }, 300);
        });

        // Slider Navigation button click handlers
        $('#sliderNextBtn').off('click').on('click', function() {
            var container = $('#modal_ticket_images_container');
            container.animate({
                scrollLeft: '+=260'
            }, 300);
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
<!-- <script type="text/javascript">
    function validateContactNo() {
        var contactNoInput = document.getElementById('contact_number');
        if (!contactNoInput) {
            return;
        }
        if ($('#ticketForm').data('validator')) {
            $('#contact_number').valid();
        }
    }
</script> -->
<!-- end -->

<!-- @shiv.shankar@20112026 - validation for contact number 10 to 15 digits and non negative numbers -->
<script type="text/javascript">
    /**
     * Registers a custom jQuery Validate method for 10 to 15 digit contact numbers.
     */
    if ($.validator && !$.validator.methods.validContactNo) {
        $.validator.addMethod('validContactNo', function(value, element) {
            if (this.optional(element)) {
                return true;
            }
            return /^\d{10,15}$/.test(value);
        }, 'Please enter a valid contact number (10 to 15 digits).');
    }

    /**
     * Sanitizes the contact number input to digits only (max 15)
     * and triggers live validation on the field.
     */
    function validateContactNo() {
        var contactNoInput = document.getElementById('contact_number');
        if (!contactNoInput) {
            return;
        }

        contactNoInput.value = contactNoInput.value.replace(/\D/g, '').slice(0, 15);

        if ($('#ticketForm').data('validator')) {
            $('#contact_number').rules('add', {
                validContactNo: true
            });
            $('#contact_number').valid();
        }
    }
</script>

<!-- @Nilesh@20012026#-validation to multiple time submit button in form submit -->
    <script>
        $(function () {
            var $ticketForm = $('#ticketForm');
            if (!$ticketForm.length || typeof $.fn.validate !== 'function') {
                return;
            }

            $.validator.addMethod('ticketContactNumber', function (value) {
                var contactNo = $.trim(value || '');
                if (contactNo === '') {
                    return true;
                }
                return /^\d{10}$/.test(contactNo);
            }, 'Please enter a valid 10-digit mobile number.');

            $ticketForm.validate({
                ignore: ':hidden:not(#sel1):not(#category_id):not(#user_id)',
                rules: {
                    name: {
                        normalizer: function (value) {
                            return $.trim(value);
                        }
                    },
                    subject: {
                        normalizer: function (value) {
                            return $.trim(value);
                        }
                    },
                    description: {
                        normalizer: function (value) {
                            return $.trim(value);
                        }
                    },
                    user_id: {
                        required: {
                            depends: function () {
                                return $('input[name="onbehalf"]:checked').val() === 'other';
                            }
                        }
                    },
                    contact_number: {
                        ticketContactNumber: true
                    }
                },
                messages: {
                    name: {
                        required: 'Name is required.'
                    },
                    user_id: {
                        required: 'Please select a user.'
                    },
                    module_id: {
                        required: 'Please select a module.'
                    },
                    category_id: {
                        required: 'Please select a category.'
                    },
                    subject: {
                        required: 'Subject is required.'
                    },
                    description: {
                        required: 'Description is required.'
                    }
                },
                errorClass: 'support-field-error',
                errorElement: 'div',
                highlight: function (element) {
                    var $element = $(element);
                    if ($element.is('select')) {
                        $element.next('.select2-container').addClass('select2-is-invalid');
                        return;
                    }
                    $element.addClass('support-field-invalid');
                },
                unhighlight: function (element) {
                    var $element = $(element);
                    if ($element.is('select')) {
                        $element.next('.select2-container').removeClass('select2-is-invalid');
                        return;
                    }
                    $element.removeClass('support-field-invalid');
                },
                errorPlacement: function (error, element) {
                    if (element.attr('name') === 'contact_number') {
                        $('#contactNoError').empty().append(error);
                        return;
                    }
                    var $select2 = element.next('.select2-container');
                    if ($select2.length) {
                        error.insertAfter($select2);
                        return;
                    }
                    error.insertAfter(element);
                },
                submitHandler: function (form) {
                    var submitBtn = document.getElementById('submitBtn');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = 'Processing...';
                    }
                    form.submit();
                }
            });

            $('#sel1, #category_id, #user_id').on('change.ticketValidate', function () {
                $(this).valid();
            });
        });

        $(document).ready(function() {
            // Disable submit button on reopenForm submission to prevent double clicks
            $('#reopenForm').on('submit', function(e) {
                var description = $(this).find('textarea[name="description"]').val().trim();
                if (description === '') {
                    alert('Reason for Re-opening is required.');
                    e.preventDefault();
                    return false;
                }
                const btn = document.getElementById('reopenSubmitBtn');
                btn.disabled = true;
                btn.innerHTML = 'Processing...';
                return true;
            });

            // Disable submit button on feedbackForm submission to prevent double clicks
            $('#feedbackForm').on('submit', function(e) {
                var rating = $(this).find('input[name="product_rating"]:checked').val();
                if (!rating) {
                    alert('Please select a star rating.');
                    e.preventDefault();
                    return false;
                }
                const btn = document.getElementById('feedbackSubmitBtn');
                btn.disabled = true;
                btn.innerHTML = 'Processing...';
                return true;
            });

            // Disable submit button on ticketClosureForm submission to prevent double clicks (using event delegation as it is loaded via AJAX)
            $(document).on('submit', '#ticketClosureForm', function(e) {
                var issueRelatedTo = $('#issue_related_to').val().trim();
                var closureRemark = $('#closure_remark').val().trim();
                if (issueRelatedTo === '') {
                    alert('Issue Related To is required.');
                    e.preventDefault();
                    return false;
                }
                if (closureRemark === '') {
                    alert('Closure Remark is required.');
                    e.preventDefault();
                    return false;
                }
                const btn = document.getElementById('closureSubmitBtn');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = 'Processing...';
                }
                return true;
            });

            // Select2 HTML5 Validation Handling
            $(document).on('invalid', 'select[required]', function(e) {
                e.preventDefault(); // Suppress native tooltip
                var select2Container = $(this).next('.select2-container');
                select2Container.addClass('select2-is-invalid');
                
                // Focus and open the select2 dropdown for the first invalid element
                var firstInvalid = $('select[required]:invalid').first();
                if (firstInvalid.length && firstInvalid[0] === this) {
                    // Open the dropdown
                    $(this).select2('open');
                    // Scroll to it
                    $('html, body').animate({
                        scrollTop: select2Container.offset().top - 100
                    }, 200);
                }
            });

            $(document).on('change', 'select[required]', function() {
                if ($(this).val()) {
                    $(this).next('.select2-container').removeClass('select2-is-invalid');
                }
            });
        });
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
            $("#feedbackSubmitBtn").hide();
            $("#feedback").prop('disabled', true);
            $('input[name="product_rating"]').prop('disabled', true);
        }else{
            
            rating_wrapper.removeClass('readonly'); // Enables hover again            
            // 2. Enable the actual inputs
            $('input[name="product_rating"]').prop('disabled', false);
            $("#feedback").prop('disabled', false);
            $("#feedbackSubmitBtn").show();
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
                $('.userNameSelected').removeClass('hidden');    // Show the readonly input
                $('.optionUserSelect').addClass('hidden');       // Hide the dropdown
                $('#user_id').val('').trigger('change');        // Clear selected user value
                $('#user_id').prop('required', false); // Optional: remove required from hidden field
            } else if(selectedValue === 'other' ) {
                $('.userNameSelected').addClass('hidden');       // Hide the readonly input
                $('.optionUserSelect').removeClass('hidden');    // Show the dropdown
                $('#user_id').prop('required', true);  // Optional: make dropdown required
            }else{
                $('.userNameSelected').removeClass('hidden');     // Show the readonly input
                $('.optionUserSelect').addClass('hidden');       // Hide the dropdown
                $('#user_id').val('').trigger('change');        // Clear selected user value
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

            $('#viewReOpenModal').modal('show');
        } else {
            console.error("DataTables row data could not be found.");
        }
    });

    // Custom File Upload Preview and Interaction
    $(document).ready(function() {
        let dt = new DataTransfer(); // Holds the actual files

        $('#imgInp').on('change', function() {
            // Reset the DataTransfer object with the newly selected files
            dt = new DataTransfer();
            let invalidFiles = [];
            const allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            const allowedMimeTypes = ['image/png', 'image/jpeg', 'image/gif', 'image/jpg'];

            for (let i = 0; i < this.files.length; i++) {
                const file = this.files[i];
                if (allowedMimeTypes.includes(file.type) || allowedExtensions.test(file.name)) {
                    dt.items.add(file);
                } else {
                    invalidFiles.push(file.name);
                }
            }

            if (invalidFiles.length > 0) {
                showInvalidFilesPopup(invalidFiles);
            }
            updateFilesAndPreviews();
        });

        $(document).on('change', '#reopenImgInp', function() {
            let files = this.files;
            let dtReopen = new DataTransfer();
            let invalidFiles = [];
            const allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            const allowedMimeTypes = ['image/png', 'image/jpeg', 'image/gif', 'image/jpg'];

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                if (allowedMimeTypes.includes(file.type) || allowedExtensions.test(file.name)) {
                    dtReopen.items.add(file);
                } else {
                    invalidFiles.push(file.name);
                }
            }

            if (invalidFiles.length > 0) {
                showInvalidFilesPopup(invalidFiles);
            }

            this.files = dtReopen.files;
        });

        $(document).on('change', '#closure_attachment', function() {
            let files = this.files;
            let dtClosure = new DataTransfer();
            let invalidFiles = [];
            const allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            const allowedMimeTypes = ['image/png', 'image/jpeg', 'image/gif', 'image/jpg'];

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                if (allowedMimeTypes.includes(file.type) || allowedExtensions.test(file.name)) {
                    dtClosure.items.add(file);
                } else {
                    invalidFiles.push(file.name);
                }
            }

            if (invalidFiles.length > 0) {
                showInvalidFilesPopup(invalidFiles);
            }

            this.files = dtClosure.files;
        });

        function showInvalidFilesPopup(invalidFiles) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    html: `
                        <div style="display: flex; flex-direction: column; align-items: center; text-align: center; font-family: 'Poppins', 'Inter', sans-serif;">
                            <!-- Custom Warning Icon -->
                            <div style="background-color: #FFFbeb; width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; border: 4px solid #FEF3C7;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                    <line x1="12" y1="9" x2="12" y2="13"></line>
                                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                </svg>
                            </div>
                            <!-- Badge -->
                            <span style="background-color: #FEF3C7; color: #D97706; padding: 4px 14px; border-radius: 9999px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; display: inline-block;">
                                File Type Error
                            </span>
                            <!-- Title -->
                            <h3 style="font-size: 20px; font-weight: 700; color: #1F2937; margin: 0 0 10px 0; font-family: sans-serif;">
                                Unsupported File Format
                            </h3>
                            <!-- Description -->
                            <p style="font-size: 14px; color: #4B5563; line-height: 1.5; margin: 0 0 8px 0;">
                                Only <strong>jpg, jpeg, png, gif</strong> files are allowed.
                            </p>
                        </div>
                    `,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    buttonsStyling: false,
                    customClass: {
                        popup: 'custom-swal-popup',
                        confirmButton: 'custom-swal-confirm-btn'
                    }
                });
            } else {
                alert('Only image files (png, jpeg, jpg, gif) are allowed. The following file(s) were ignored:\n' + invalidFiles.join('\n'));
            }
        }

        function updateFilesAndPreviews() {
            const previewContainer = $('#file-list-preview');
            // Clear existing previews
            previewContainer.find('.preview-wrapper').remove();
            
            // Update the input element's files
            document.getElementById('imgInp').files = dt.files;
            
            const files = dt.files;
            if (files && files.length > 0) {
                $('.support-upload-text').html('Selected <span class="support-upload-browse">' + files.length + ' file(s)</span>');
                
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const reader = new FileReader();
                    
                    // Closure to keep the correct index
                    reader.onload = (function(index) {
                        return function(e) {
                            const imgWrapper = $(`<div class="preview-wrapper" style="position: relative !important; display: inline-block !important; width: 70px !important; height: 70px !important; margin: 6px !important;"></div>`);
                            const img = $(`<img src="${e.target.result}" class="img-thumbnail" style="width: 100% !important; height: 100% !important; object-fit: cover !important; display: block !important;" />`);
                            const removeBtn = $(`<span class="remove-img-btn" data-index="${index}" style="position: absolute !important; top: 2px !important; right: 2px !important; background-color: #ef4444 !important; color: #ffffff !important; width: 20px !important; height: 20px !important; border-radius: 50% !important; display: flex !important; align-items: center !important; justify-content: center !important; cursor: pointer !important; font-size: 11px !important; box-shadow: 0 1px 3px rgba(0,0,0,0.3) !important; z-index: 5 !important;"><i class="fa fa-times"></i></span>`);
                            
                            imgWrapper.append(img);
                            imgWrapper.append(removeBtn);
                            previewContainer.append(imgWrapper);
                        };
                    })(i);
                    
                    reader.readAsDataURL(file);
                }
            } else {
                $('.support-upload-text').html('Drag & drop or <span class="support-upload-browse">browse</span>');
            }
        }

        // Event delegation for the remove button
        $('#file-list-preview').on('click', '.remove-img-btn', function() {
            const indexToRemove = parseInt($(this).attr('data-index'));
            const newDt = new DataTransfer();
            
            const files = dt.files;
            for (let i = 0; i < files.length; i++) {
                if (i !== indexToRemove) {
                    newDt.items.add(files[i]);
                }
            }
            dt = newDt;
            updateFilesAndPreviews();
        });
    });
</script>