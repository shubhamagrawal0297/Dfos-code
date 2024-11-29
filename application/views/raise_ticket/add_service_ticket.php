<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$is_plant_asset = $this->session->userdata("is_user_logged_in")['is_plant_asset'];
$dylabels = $this->Sitefunction->getDynamicLables();
$email = isset($this->session->userdata("is_user_logged_in")['USER_EMAIL']) ? $this->session->userdata("is_user_logged_in")['USER_EMAIL'] : ''; 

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
                                    <input required type="text" name="name" class="form-control">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group m-form__group row">
                                    <label for="example-text-input" class="form-label">
                                        Contact Number*
                                    </label>
                                    <input type="Number" name="contact_number" class="form-control" required>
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
                                        Module Id
                                    </label>
                                    <select class="form-control" id="sel1" name="module_id">
                                        <option value="">Select Module</option>    
                                        <?php foreach ($module_list as $value) { ?>
                                        <option module-type="<?=$value->module_type?>" value="<?=$value->module_id?>"><?=$value->module_name?></option>    
                                        <?php } ?>
                                        <?php if($user_role !=7 ) : ?>
                                            <option value="0">Others</option>
                                        <?php endif; ?>    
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
                                    <input type="file" name="imageFile" accept="image/png, image/gif, image/jpeg"  class="form-control" id="imgInp" >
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
                                    <button type="Submit" class="btn btn-success">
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
            <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                       
                        <th>TICKET NO. </th>
                        <th>NAME</th>
                        <th>SUBJECT</th>
                        <th>TYPE</th>
                        <th>MODULE</th>
                        <th>REMARK</th>
                        <th>USERNAME</th>
                        <th>IMAGE</th>
                        <th>STATUS</th>
                        <th>CLOSED REMARK</th>
                        <th>CLOSE</th>
                        <th>CREATED AT</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($ticket_list) && $ticket_list !=''){
                            foreach ($ticket_list as $key => $row) {
                    ?>
                    <tr>
                        <td><?=$row->service_ticket_no;?></td>
                        <td><?=$row->raised_by;?></td>
                        <td><?=$row->service_subject;?></td>
                        <td><?=ucfirst($row->service_type);?></td>
                        <td><?=$row->module_name;?></td>
                        <td><?=$row->service_remark;?></td>
                        <td><?=$row->user_name;?></td>
                        <td>
                        <?php if($row->service_image):?>
                        <img src="<?=$row->service_image;?>" width="100">
                        <?php endif;?>
                        </td>
                        <td><?=$row->status_name;?></td>
                        <td><?=$row->closed_remark;?></td>
                        <td><?=empty($row->closed_at)? '' : date('d-m-Y H:i:s',strtotime($row->closed_at));?></td>
                        <td><?=date('d-m-Y H:i:s',strtotime($row->created_at));?></td>
                        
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
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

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

    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>
<script>
function resetForm() {
    document.getElementById("ticketForm").reset();
    // document.getElementById("sel1").selectedIndex = 0;
    $('#sel1').val(null).trigger('change');
}
</script>