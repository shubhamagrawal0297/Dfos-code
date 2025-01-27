<?php 
//$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$this->load->view("layout/header");
?>
<style>
   .custom-swal-popup {
    width: auto !important;
    max-width: 500px; /* Example for setting a max width */
    max-height: 500px;
}
.swal2-icon.swal2-warning {
   font-size:28px;
}
   </style>
<div class="m-content">
  <div class="row">
    <div class="col-md-12">
       <div class="AuditView">
           
       		<div class="col-md-12 row"> <input type="hidden" id="userId" value="<?php echo $user_id; ?>"></div>
       
          <!-- <div class="col-md-12 row">
             <strong>Coming Soon</strong>
          </div> -->
       </div>
    </div>
  </div>

  
</div>
<?php $this->load->view("layout/footer"); ?>
<?php //if ($this->session->flashdata('password_reset_alert')): ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var uId = $("#userId").val(); 
            Swal.fire({
                title: "Mandatory Password Change",
                text: "Your session has expired. Please change your password for your account's security",
                icon: "warning",
                showCancelButton: false,
                confirmButtonText: "Reset Password",
                allowOutsideClick: false, // Disable clicks outside the popup
               allowEscapeKey: false,   // Disable the Escape key
               customClass: {
                     popup: 'custom-swal-popup'
                  },
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href =  "<?php echo site_url('user/reset/mandatorypassword/'); ?>" + uId;
                }
            });
        });
    </script>
<?php //endif; 
die;?>