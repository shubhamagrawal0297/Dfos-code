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
?>
<?php $this->load->view("layout/header");?>
<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
    <div class="d-flex align-items-center">
        <div class="mr-auto">
            <h3 class="m-subheader__title m-subheader__title--separator">
                Dashboard
            </h3>
        </div>
    </div>
</div> -->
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
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Raise Ticket
                            </h3>
                        </div>
                    </div>
                </div>

                <?php $this->load->view("layout/flash_messages"); ?>
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" action="<?=site_url();?>admin/TicketController/addServiceTicket" method="post" enctype="multipart/form-data" id=ticketForm>

                    <div class="m-portlet__body">
                        <div class="m-form__heading">
                            <h3 class="m-form__heading-title" style="font-weight: bold;font-size: 1.6rem;">
                               Raise Ticket
                            </h3>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Name*
                                    </label>
                                    <input required type="text" name="name" class="form-control" value="<?= $username ?>" readonly> <!-- @maulik@30102024 - ## show logged in user name -->
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Contact Number*
                                    </label>
                                    <!-- @maulik@23122024 - ## contact no must be 10 digit only -->
                                    <input type="Number" id="contact_number" name="contact_number" class="form-control" oninput="validateContactNo()" required>
                                    <div id="contactNoError" class="error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row col-md-12 mt-3">
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <!-- //@mitesh@24102024 Add hidden values for mixpanel  -->
                                    <input type="hidden" name="module_name">
                                    <input type="hidden" name="module_type">

                                    <label for="example-text-input" class="form-label">
                                        Module Name
                                    </label>
                                    <select class="form-control" id="sel1" name="module_id">
                                        <option value="">Select Module</option>    
                                        <?php foreach ($module_list as $value) { ?>
                                        <option module-type="<?=$value->module_type?>" value="<?=$value->module_id?>"><?=$value->module_name?></option>    
                                        <?php } ?>                                        
                                        <option value="0">Others</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" style="display: none;">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Email ID
                                    </label>
                                    <input type="email" name="email_id" value="<?=$email;?>" class="form-control" readonly="readonly" style="background-color: #eeeeee;" >
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Image
                                    </label>
                                    <input type="file" name="service_images[]" accept="image/png, image/gif, image/jpeg"  multiple class="form-control" id="imgInp"> <!-- @maulik@30102024 - ## allow multiple image upload -->
                                    <!-- <input type="file" name="imageFile" accept="image/png, image/gif, image/jpeg" class="form-control" id="imgInp" > -->
                                    <img id="blah" src="#" width="100PX" alt="" />
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            
                            
                            <!-- <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Image
                                    </label>
                                    <input type="file" name="imageFile" accept="image/png, image/gif, image/jpeg"  class="form-control" id="imgInp" >
                                    <img id="blah" src="#" width="100PX" alt="" />
                                </div>
                            </div> -->
                        </div>

                        <div class="row col-md-12 mt-3">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Subject*
                                    </label>
                                    <input type="text" name="subject" required class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row col-md-12 mt-3">
                            <div class="col-md-12">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Description*
                                    </label>
                                    <textarea name="description" rows="5" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-4"></div>
                                <div class="col-10">
                                    <button type="Submit" id="btn-submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a  href="javascript:void(0);" type="reset" class="btn btn-secondary" onclick="resetForm();">
                                        Cancel
                                    </a>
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
            <div class="datefilter row mb-3">
                <div class="col-md-8"></div>
                <div class="col-md-3">
					<label>Date</label>
					<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="<?=(!empty($search_data->formdate) && $search_data->formdate != '' ? date('d-m-Y',strtotime($search_data->formdate)) : '');?>" />
					<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value="<?=(!empty($search_data) && $search_data->todate != '' ? date('d-m-Y',strtotime($search_data->todate)) : '');?>"  />
					<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
					    <i class="fa fa-calendar"></i>&nbsp;
					    <span></span> <i class="fa fa-caret-down"></i>
					</div>
				</div>
                <div class="col-md-1 mt-4">
					<button class="btn btn-primary applydatefilter mt-2">Apply</button>
				</div>
            </div>
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                       
                        <th>TICKET NO </th>
                        <th>NAME</th>
                        <th>SUBJECT</th>
                        <!-- <th>TYPE</th> -->
                        <th>MODULE</th>
                        <th>REMARK</th>
                        <th>USERNAME</th>
                        <th>IMAGE</th>
                        <th>STATUS</th>
                        <th>CLOSURE REMARK</th><!-- // @maulik@25-11-2024 - ## raise ticket ui changes -->
                        <th>CLOSURE ATTACHMENT</th><!-- // @maulik@25-11-2024 - ## raise ticket ui changes -->
                        <th>RAISED ON</th>
                        <th>CLOSED ON</th>
                        <?php if ($isActionAvailable) : ?><!--@maulik@02122024 ##userpersona -->
                            <!-- @maulik@17122024 - Hide actiion column if user role 8:Machine Manager -->
                            <th class="action-column" style="<?=$user_role == 8 ? 'display:none' : ''?>">ACTION</th>
                        <?php endif; ?>
                        <!-- <th>Action</th>// @maulik@25-11-2024 - ## raise ticket ui changes -->

                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<?php
//@mitesh@02062025#RaiseTicketImagePreview
$this->load->view("layout/image_preview");
?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>
<script>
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
    
    functionReportDrow();

    $('.applydatefilter').click(function(){
        functionReportDrow();
    });

    function functionReportDrow(){
        $('#sample_1').DataTable().clear().destroy();
        $('#sample_1').dataTable({
            order: [],
            dom: 'lBfrtip',
            buttons: [
                'excel'
            ],
            pageLength: 10,
            "drawCallback": function(settings) {
                // $(".audit_date_cls").datepicker();
            },
            "lengthMenu": [10, 50, 100, 200, 500, 1000],
            "bSort": false,
            'processing': true,
            'serverSide': true,
            "ordering": false,
            'serverMethod': 'post',
            'ajax': {
                'url': site_url + 'admin/TicketController/listFilter',
                'data': function(data) {
                    data.fromdate = $('input[name=fromdate').val();
                    data.todate = $('input[name=todate]').val();
                },

            },
            'deferRender': true,
            'columns': [
                { data: 'service_ticket_no'},
                { data: 'raised_by'},
                { data: 'service_subject'},
                { data: 'module_name'},
                { data: 'service_remark'},
                { data: 'user_name'},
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
                { data: 'status_name'},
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
                    data: null, 
                    title: 'ACTION',
                    visible: "<?= $isActionAvailable ? true : false ?>",
                    render: function(data, type, detail, meta) {
                        var html_action = '';
                        if (detail.is_escalation_show == 1 && detail.is_escalation_send == 0 && detail.status == 1) {
                            html_action += `<a href="<?= site_url(); ?>admin/TicketController/serviceTicketEscalation/${detail.id}" class="btn btn-primary" name="escalation_btn" id="escalation_btn" style="color: white; margin-bottom:5px;">
                                Escalation
                            </a>`;
                        }
                        if (detail.status == 1) {
                            html_action += `<a href="#" name="close_ticket" class="btn btn-primary showTicketClosurePopup"
                                data-ticket-id="${detail.id}">
                                Close Ticket
                            </a>`;
                        }
                        return html_action;
                    },
                }
            ],
            "drawCallback": function(settings) {
        
            },
        });
    }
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