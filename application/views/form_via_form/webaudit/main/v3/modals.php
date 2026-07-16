<!-- Question info view model -->
<div class="modal fade" id="infoModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header p-3">
                <h5 class="modal-title">
                    Question Info
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <div class="modal-body">
                <div class="map-scheduleview">
                    <div class="infoModelData">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    #previewModal {
        z-index: 12000 !important;
        position: fixed !important;
        inset: 0;
    }

    .modal-backdrop.preview-modal-backdrop {
        z-index: 11990 !important;
    }

    #previewModal .modal-dialog {
        margin: 90px auto 20px;
        max-width: min(900px, calc(100vw - 24px));
        width: 90%;
    }

    @media (max-width: 767.98px) {
        #previewModal .modal-dialog {
            margin: 76px auto 12px;
            max-width: calc(100vw - 12px);
        }
    }
</style>
<!-- @nilesh@02012025#--preview model -->
<div class="modal fade audit-preview-modal" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content audit-preview-modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel"><i class="fa fa-clipboard"></i> Audit Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="previewContent" style="max-height: 70vh; overflow-y: auto;">
                </div>
            <div class="modal-footer">
                <button type="button" class="btn audit-preview-close-btn" data-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn btn-primary" onclick="$('#submitBtn').click();">Submit Audit</button> -->
            </div>
        </div>
    </div>
</div>
<script>
    $(document).on('shown.bs.modal', '#previewModal', function () {
        $('.modal-backdrop').last().addClass('preview-modal-backdrop');
    });

    $(document).on('hidden.bs.modal', '#previewModal', function () {
        $('.modal-backdrop.preview-modal-backdrop').removeClass('preview-modal-backdrop');
    });
</script>