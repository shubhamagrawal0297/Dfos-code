<?php
$this->load->view("layout/header");
?>
<style>
    .sf-status-swal.swal2-popup {
        width: 420px;
        padding: 28px 28px 22px;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
    }
    .sf-status-swal-confirm .swal2-title,
    .sf-status-swal-confirm .swal2-header {
        display: none;
        padding: 0;
    }
    .sf-status-swal .swal2-content {
        margin: 0;
        padding: 0;
    }
    .sf-status-swal .swal2-actions {
        margin: 22px 0 0;
        gap: 10px;
    }
    .sf-status-swal .swal2-styled {
        min-width: 110px;
        padding: 10px 22px;
        border-radius: 999px !important;
        font-size: 14px;
        font-weight: 600;
        box-shadow: none !important;
    }
    .sf-status-swal .swal2-confirm {
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28) !important;
    }
    .sf-status-popup {
        text-align: center;
    }
    .sf-status-popup__icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #b45309;
    }
    .sf-status-popup__badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 12px;
        background: #fffbeb;
        color: #b45309;
    }
    .sf-status-popup__title {
        margin: 0 0 8px;
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.3;
    }
    .sf-status-popup__text {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #64748b;
    }
</style>
<div class="m-content">
  <div class="row">
    <div class="col-md-12">
       <div class="AuditView">
       		<div class="col-md-12 row"> <input type="hidden" id="userId" value="<?php echo $user_id; ?>"></div>
       </div>
    </div>
  </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('layout/cdn/sweetalert2'); ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var uId = $("#userId").val();
        var popupHtml = ''
            + '<div class="sf-status-popup">'
            + '  <div class="sf-status-popup__icon">&#9888;</div>'
            + '  <span class="sf-status-popup__badge">Password Change</span>'
            + '  <h3 class="sf-status-popup__title">Mandatory Password Change</h3>'
            + '  <p class="sf-status-popup__text">Your session has expired. Please change your password for your account\'s security</p>'
            + '</div>';

        Swal.fire({
            html: popupHtml,
            showCancelButton: false,
            confirmButtonText: "Reset Password",
            confirmButtonColor: "#2563eb",
            allowOutsideClick: false,
            allowEscapeKey: false,
            focusConfirm: true,
            customClass: {
                popup: "sf-status-swal sf-status-swal-confirm"
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                window.location.href = "<?php echo site_url('user/reset/mandatorypassword/'); ?>" + uId;
            }
        });
    });
</script>
<?php die; ?>
