<style>
    #imagePreviewModal {
        z-index: 10060 !important;
    }

    #imagePreviewModal.show {
        display: block !important;
    }
</style>
<div class="modal fade" id="imagePreviewModal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header p-3">
                <h4 class="modal-title">Image Preview</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="padding: 23px;cursor:pointer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img id="modalPreviewImage" title="Preview" width="100%" class="image_upload_preview" src="" alt="Preview" onerror="this.onerror=null;this.src='';">
                <button type="button" title="Download" class="btn btn-primary btn-sm mt-3 float-right downloadImageButton"><i class="fa fa-download"></i></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- @kiran@31122025 - FR - Option to set dynamic information on audit QR code. -->
<div class="modal fade" id="auditQRcodeModel">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header p-3">
                <h4 class="modal-title">QR Preview</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="padding: 23px;cursor:pointer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Dynamic Content will be loaded here -->
            </div>
        </div>
    </div>
</div>
<!-- end -->
<script>
    function showDetails(record, showDownloadbtn = true, eventFrom = null) {
        var $modals = $("#imagePreviewModal");
        if ($modals.length > 1) {
            $modals.not(":last").remove();
        }

        var $modal = $("#imagePreviewModal");
        $modal.find(".image_upload_preview").attr("src", record);
        $modal.find(".downloadImageButton").attr("src", record);

        if (showDownloadbtn) {
            $modal.find(".downloadImageButton").show();
        } else {
            $modal.find(".downloadImageButton").hide();
        }

        if (!$modal.parent().is("body")) {
            $modal.appendTo("body");
        }

        $modal.modal("show");

        if(eventFrom)
        {
            $.ajax({
                url: site_url+"admin/mixpanel-image-preview",
                method:'POST',
                data:{eventFrom:eventFrom}
            });
        }
    }

    $(document).ready(function() {
        $('.downloadImageButton').click(function() {
            // URL of the image you want to download
            var imageUrl = $(this).attr("src");
            var timestamp = new Date().toISOString().replace(/[-:.]/g, '');
            var fileName = imageUrl.substring(imageUrl.lastIndexOf('/') + 1);

            // Create a temporary anchor element
            var a = $('<a>')
                .attr('href', imageUrl)
                .attr('download', fileName)
                .appendTo('body'); // Append to body

            // Trigger the download
            a[0].click();

            // Remove the temporary anchor element
            a.remove();
        });
    });
</script>
<script>
    //@kiran@31122025 - FR - Option to set dynamic information on audit QR code.
    function showAuditQRcode(fvf_main_audit_id) {
        if(!fvf_main_audit_id){
            return;
        }
        $.ajax({
            url: site_url+"admin/form_via_form/FormViaFormReportController/getAuditQRcodeModal",
            method:'POST',
            data:{fvf_main_audit_id:fvf_main_audit_id},
            success:function(response){
                $("#auditQRcodeModel .modal-body").html(response);
                $("#auditQRcodeModel").modal('show');
            }
        });
    }
    //end@kiran
</script>