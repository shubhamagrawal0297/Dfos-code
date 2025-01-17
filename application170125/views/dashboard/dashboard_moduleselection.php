<?php
$this->load->view("layout/header");
$this->load->view("dashboard/dashboardmodule.css");
?>

<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/js/TabStylesInspiration/css/tabstyles.css" />

<div class="m-content" style="padding: 15px 15px;">
    <?php $this->load->view("layout/flash_messages"); ?>
    <div class="row">
        <div class="tabDiv mt-0">
            <div class="filter_data">
                <?php $this->load->view("dashboard/dashboard_moduleselection_filter"); ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal HTML -->
<!-- module expiry popup #maulik@29-03-2024  -->
<div class="modal fade" id="moduleExpiryModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-div">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Module Expiry
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="moduleExpiry_div">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>

<script type="text/javascript">
    $(document).on("keyup", ".search_txt", function() {
        var search_data = $("#search_txt").val();
        $.ajax({
            type: 'POST',
            beforeSend: function() {
                $('#loading_ajax').show();
            },
            url: site_url + "admin/DashboardController/dashboardModule",
            data: {
                filter: true,
                search_data: search_data,
                module_list_api_result: '<?= htmlspecialchars(json_encode($module_list_api_result), ENT_QUOTES) ?>',
            },
            global: false,
            success: function(response) {
                $(".filter_data").html(response);
            },
            complete: function() {
                $('#loading_ajax').hide();
            }
        });
    });
</script>
<script type="text/javascript">
    function showExpiryPopup(is_expire, expire_msg) {
        if (is_expire == '1') {
            $('#moduleExpiryModel').modal('toggle');
            $('.moduleExpiry_div').html(expire_msg);
            return false; // Prevent default action
        }
        return true;
    }
</script>
<script type="text/javascript">
    $(document).on("click", function(event) {
        //console.log("ready!");
        var x = document.getElementById("dropdown-content");
        var el = document.getElementById("codedata") ? document.getElementById("codedata").value : '';
        var id = document.getElementById("datacode");

        if (x && x.style.display === "block") {
            if (el == '0') {
                document.getElementById("codedata").value = '1';
            } else if (el == '1') {
                document.getElementById("codedata").value = '0';
                x.style.display = "none";
            }
        }
    });
</script>
<!-- #showLoader@Maulik@09072024 - show loader in module screen -->
<script type="text/javascript">
    $(window).on('load', function() {
        $('#loading_ajax').hide();
    });
    $(".show-loader").click(function() {
        $('#loading_ajax').show();
    });
</script>
<!-- end@maulik -->