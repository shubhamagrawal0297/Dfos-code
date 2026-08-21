<style type="text/css">
  .select2-dropdown{
    z-index: 1050 !important;
  }
  #userInsert label.error,
  #userInsert .error {
    color: #f4516c;
    font-size: 12px;
    display: block;
    margin-top: 4px;
  }
</style>
<div id="subuserValidationMessage" class="col-md-12 mt-1"></div>
<form class="m-form m-form--fit" method="post" action="<?=site_url();?>admin/subuser/user/insert" id="userInsert" novalidate>
  <input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
  <input type="hidden" id="user_id_id" name="user_id" value="<?=$user_data->id ?? '';?>">
  <input type="hidden" name="user_qrcode" value="<?=$user_data->user_qrcode ?? '';?>">
  <div class="m-portlet__body">
    <div class="row col-md-12 userCreate">
      <div class="col-md-6">
          <div class="form-group m-form__group row">
              <label class="form-label">
                  First Name
              </label>
              <input class="form-control m-input" type="text" value="<?=$user_data->firstname ?? '';?>" name="firstname"  placeholder="First Name" readonly>
          </div>
      </div>
      <div class="col-md-6">
          <div class="form-group m-form__group row">
              <label class="form-label">Last Name</label>
              <input class="form-control m-input" type="text" value="<?=$user_data->lastname ?? '';?>" name="lastname" placeholder="Last Name" readonly>
          </div>
      </div>
      <div class="col-md-6 mt-3">
          <div class="form-group m-form__group row">
              <label class="form-label">Email</label>
              <input class="form-control m-input" type="email" value="<?=$user_data->email ?? '';?>"  name="email"  placeholder="Email" readonly>
          </div>
      </div>
      
      <div class="col-md-6 mt-3">
        <div class="form-group m-form__group row">
          <label class="form-label">Password </label>
          <input class="form-control m-input" type="text" value="<?=$user_data->password_de ?? '';?>"  name="password" placeholder="Password" readonly>
        </div>
      </div>
      <!-- @kiran@19082026#mobileOtpLogin - Show signup country code and mobile; read-only, still submitted on insert -->
      <div class="col-md-6 mt-3">
        <div class="form-group m-form__group row">
          <label class="form-label">Country Code</label>
          <input class="form-control m-input" type="text" value="<?= htmlspecialchars($user_data->country_code ?? '', ENT_QUOTES, 'UTF-8'); ?>" name="country_code" placeholder="Country Code" readonly>
        </div>
      </div>
      <div class="col-md-6 mt-3">
        <div class="form-group m-form__group row">
          <label class="form-label">Mobile Number</label>
          <input class="form-control m-input" type="text" value="<?= htmlspecialchars($user_data->phone ?? '', ENT_QUOTES, 'UTF-8'); ?>" name="mobile_number" placeholder="Mobile Number" readonly>
        </div>
      </div>
      <div class="col-md-6  mt-3">
        <div class="form-group m-form__group row">
          <label>Assign Company <span id="alert">*</span></label>
          <select class="modulelist user_company_select" id="company_id" name="company_id" style="width: 100%;" required>
            <option value="">Select Company</option>
            <?php foreach($company_list as $company):?>
              <option value="<?=$company->company_id;?>"><?=$company->company_name;?></option>
            <?php endforeach;?>
          </select>
        </div>
      </div>
    </div>
  </div>
  <div class="m-portlet__foot m-portlet__foot--fit">
    <div class="m-form__actions">
      <div class="row">
        <div class="col-12" style="text-align:left;">
          <button type="Submit" class="btn btn-success" style="padding: 8px 35px;font-size: 16px;">
            Submit
          </button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</form>

<script src="<?=site_url();?>assets/js/validate.js?<?=time();?>" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script type="text/javascript">
  $(document).ready(function(){
    // @maulik@23072024 - Assign company dropdown is not searchable
    $("#company_id").select2({
      placeholder:"Select Company",
      //dropdownParent: $("#userAddEditView")
    });
    // end@maulik

    //@kiran@19082026 - Select2 hides the original select; jQuery Validate ignores :hidden by default
    var $userInsertForm = $("#userInsert");
    var validator = $userInsertForm.validate();
    validator.settings.ignore = [];
    validator.settings.errorPlacement = function(error, element) {
      if (element.attr("name") === "company_id") {
        error.insertAfter(element.next(".select2"));
      } else if (element.hasClass("m-select2")) {
        element.parent().append(error);
      } else {
        error.insertAfter(element);
      }
    };
    $("#company_id").rules("add", {
      required: true,
      messages: { required: "Please select a company" }
    });
    $("#company_id").on("change", function() {
      $(this).valid();
    });
  });
</script>

<script type="text/javascript">
    $("#userInsert").submit(function(e) {
        var user_id = '<?=$user_data->id?>'; // @maulik@24-07-2024 - get user id to be assigned to the company
        e.preventDefault();
        if(!$(this).valid()){
            return;
        }
        $("#subuserValidationMessage").html("");
        $.ajax({
            type: 'post',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            dataType: 'json',
            success: function (response) {
                if (!response || response.success === false) {
                    var errorText = (response && response.error) ? response.error : "Please select a company";
                    $("#subuserValidationMessage").html('<p class="error">* ' + errorText + '</p>');
                    return;
                }
                $('#sample_1').DataTable().ajax.reload(null, false);
                $('#userAddEditView').modal('hide');
                deleteSubUser(user_id) // @maulik@24-07-2024 - delete user from signup_temp table after assign it to the company
                //@kiran@19082026 - Show assign success on App User List
                var companyName = response.company_name || $.trim($("#company_id option:selected").text());
                var successMsg = response.message || ('User assigned to ' + companyName);
                Swal.fire("Success", successMsg, "success");
            }
        });
    });

    // @maulik@24-07-2024 - delete user from signup_temp table after assign it to the company
    function deleteSubUser(user_id=null){
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/subuser/delete-subuser',
            data:{user_id:user_id,'csrf_token':csrf_token},   
            success:function(data){
                $('#sample_1').DataTable().ajax.reload(null, false);
            }
        });
    }
    // end@maulik
</script>