<style>
    /* //@mitesh@14072026#imagePreviewModalFit - Keep modal below fixed app header and fully visible without inner scroll */
    #imagePreviewModal {
        z-index: 10060 !important;
        padding: 76px 16px 24px !important;
        overflow-x: hidden;
        overflow-y: auto;
    }

    #imagePreviewModal.show {
        display: block !important;
    }

    #imagePreviewModal .img-preview-modal__dialog {
        max-width: min(720px, calc(100vw - 32px));
        width: 100%;
        margin: 0 auto;
        max-height: calc(100vh - 76px - 24px);
    }

    #imagePreviewModal .img-preview-modal__dialog.modal-dialog-centered {
        min-height: 0 !important;
        height: calc(100vh - 76px - 20px) !important;
        display: flex;
        align-items: center;
    }

    #imagePreviewModal .img-preview-modal__content {
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12), 0 4px 12px rgba(15, 23, 42, 0.06);
        background: #ffffff;
        width: 100%;
        max-height: calc(100vh - 76px - 24px);
        display: flex;
        flex-direction: column;
    }

    #imagePreviewModal .img-preview-modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        border-bottom: 1px solid #F1F5F9;
        background: #ffffff;
        flex: 0 0 auto;
    }

    #imagePreviewModal .img-preview-modal__title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
    }

    #imagePreviewModal .img-preview-modal__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        margin: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #64748B;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s ease, color 0.15s ease;
    }

    #imagePreviewModal .img-preview-modal__close:hover {
        background: #F3F4F6;
        color: #111827;
    }

    #imagePreviewModal .img-preview-modal__close svg {
        display: block;
        width: 18px;
        height: 18px;
    }

    #imagePreviewModal .img-preview-modal__body {
        padding: 18px;
        background: #F8FAFC;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        display: flex;
    }

    #imagePreviewModal .img-preview-modal__frame {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1 1 auto;
        width: 100%;
        min-height: 120px;
        max-height: 100%;
        padding: 12px;
        background: #ffffff;
        border: 1px solid #E9EAEC;
        border-radius: 10px;
        overflow: hidden;
    }

    #imagePreviewModal .img-preview-modal__image {
        display: block;
        max-width: 100%;
        max-height: calc(100vh - 76px - 24px - 150px);
        width: auto;
        height: auto;
        margin: 0 auto;
        object-fit: contain;
        border: none;
        border-radius: 6px;
    }

    #imagePreviewModal .img-preview-modal__footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 12px 18px 16px;
        border-top: 1px solid #F1F5F9;
        background: #ffffff;
        flex: 0 0 auto;
    }

    #imagePreviewModal .img-preview-modal__download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 36px;
        padding: 0 14px;
        margin: 0;
        float: none;
        border: 1px solid #D1D5DB;
        border-radius: 8px;
        background: #ffffff;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    #imagePreviewModal .img-preview-modal__download:hover {
        background: #F9FAFB;
        border-color: #9CA3AF;
        color: #111827;
    }

    #imagePreviewModal .img-preview-modal__download svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    @media (max-width: 767px) {
        #imagePreviewModal {
            padding: 64px 12px 16px !important;
        }

        #imagePreviewModal .img-preview-modal__dialog {
            max-height: calc(100vh - 64px - 16px);
        }

        #imagePreviewModal .img-preview-modal__dialog.modal-dialog-centered {
            height: calc(100vh - 64px - 16px);
        }

        #imagePreviewModal .img-preview-modal__content {
            max-height: calc(100vh - 64px - 16px);
        }

        #imagePreviewModal .img-preview-modal__image {
            max-height: calc(100vh - 64px - 16px - 140px);
        }
    }

</style>
<div class="modal fade img-preview-modal" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered img-preview-modal__dialog" role="document">
        <div class="modal-content img-preview-modal__content">
            <div class="modal-header img-preview-modal__header">
                <h4 class="modal-title img-preview-modal__title" id="imagePreviewModalTitle">Image Preview</h4>
                <button type="button" class="img-preview-modal__close" data-dismiss="modal" aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body img-preview-modal__body">
                <div class="img-preview-modal__frame">
                    <img id="modalPreviewImage" title="Preview" class="image_upload_preview img-preview-modal__image" src="" alt="Preview" onerror="this.onerror=null;this.src='';">
                </div>
            </div>
            <div class="modal-footer img-preview-modal__footer">
                <button type="button" title="Download" class="btn downloadImageButton img-preview-modal__download">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Download</span>
                </button>
            </div>
        </div>
    </div>
</div>
<!-- @kiran@31122025 - FR - Option to set dynamic information on audit QR code. -->
<style>
    #auditQRcodeModel {
        z-index: 10060 !important;
    }
    #auditQRcodeModel.show {
        display: block !important;
    }
    #auditQRcodeModel .qr-preview-modal__dialog {
        max-width: min(420px, calc(100vw - 32px));
        margin: 1.25rem auto;
    }
    #auditQRcodeModel .qr-preview-modal__content {
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12), 0 4px 12px rgba(15, 23, 42, 0.06);
        background: #ffffff;
    }
    #auditQRcodeModel .qr-preview-modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        border-bottom: 1px solid #F1F5F9;
        background: #ffffff;
    }
    #auditQRcodeModel .qr-preview-modal__title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        line-height: 1.3;
    }
    #auditQRcodeModel .qr-preview-modal__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        margin: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #64748B;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s ease, color 0.15s ease;
    }
    #auditQRcodeModel .qr-preview-modal__close:hover {
        background: #F3F4F6;
        color: #111827;
    }
    #auditQRcodeModel .qr-preview-modal__close svg {
        display: block;
        width: 18px;
        height: 18px;
    }
    #auditQRcodeModel .qr-preview-modal__body {
        padding: 18px;
        background: #F8FAFC;
        overflow: visible;
        max-height: none;
    }
    #auditQRcodeModel .qr-preview-modal__footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 12px 18px 16px;
        border-top: 1px solid #F1F5F9;
        background: #ffffff;
        text-align: right;
    }
    #auditQRcodeModel .qr-preview-modal__footer .qr-preview-modal__download {
        float: none;
        margin: 0;
    }
    #auditQRcodeModel .qr-preview-modal__download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 38px;
        padding: 0 18px;
        margin: 0;
        float: none;
        border: 1px solid rgba(99, 102, 241, 0.28);
        border-radius: 9px;
        background: rgba(99, 102, 241, 0.1);
        color: #4F46E5;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        box-shadow: none;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    #auditQRcodeModel .qr-preview-modal__download:hover {
        background: rgba(99, 102, 241, 0.16);
        border-color: rgba(99, 102, 241, 0.38);
        color: #4338CA;
    }
    #auditQRcodeModel .qr-preview-modal__download svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }
</style>
<div class="modal fade qr-preview-modal" id="auditQRcodeModel" tabindex="-1" role="dialog" aria-labelledby="auditQRcodeModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered qr-preview-modal__dialog" role="document">
        <div class="modal-content qr-preview-modal__content">
            <div class="modal-header qr-preview-modal__header">
                <h4 class="modal-title qr-preview-modal__title" id="auditQRcodeModalTitle">QR Preview</h4>
                <button type="button" class="qr-preview-modal__close" data-dismiss="modal" aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-body qr-preview-modal__body">
                <!-- Dynamic content loaded via AJAX -->
            </div>
            <div class="modal-footer qr-preview-modal__footer">
                <button type="button" title="Download" class="btn qr-preview-modal__download" id="auditQrDownloadBtn" onclick="downloadAuditImage()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span>Download</span>
                </button>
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
            $modal.find(".img-preview-modal__footer").show();
        } else {
            $modal.find(".downloadImageButton").hide();
            $modal.find(".img-preview-modal__footer").hide();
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
            var imageUrl = $(this).attr("src");
            if (!imageUrl) {
                return;
            }
            var fileName = imageUrl.substring(imageUrl.lastIndexOf('/') + 1);

            var a = $('<a>')
                .attr('href', imageUrl)
                .attr('download', fileName)
                .appendTo('body');

            a[0].click();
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
        var $modal = $("#auditQRcodeModel");
        $modal.find(".qr-preview-modal__body").html(
            '<div class="qr-preview-modal__loading">Loading…</div>'
        );
        if (!$modal.parent().is("body")) {
            $modal.appendTo("body");
        }
        $modal.modal("show");
        var postData = {fvf_main_audit_id: fvf_main_audit_id};
        postData['<?= $this->security->get_csrf_token_name(); ?>'] = '<?= $this->security->get_csrf_hash(); ?>';
        $.ajax({
            url: site_url+"admin/form_via_form/FormViaFormReportController/getAuditQRcodeModal",
            method:'POST',
            data: postData,
            success:function(response){
                $modal.find(".qr-preview-modal__body").html(response);
            },
            error:function(){
                $modal.find(".qr-preview-modal__body").html(
                    '<div class="qr-preview-modal__loading">Unable to load QR code.</div>'
                );
            }
        });
    }
    //end@kiran
</script>
