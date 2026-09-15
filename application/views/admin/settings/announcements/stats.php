<?php $this->load->view("layout/header"); ?>
<div class="m-content ann-list-page">
    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width:100%;">
                    <h3 class="m-portlet__head-text">
                        <span style="float:left;margin-top:8px;"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></span>
                        <a href="<?= site_url('admin/settings/announcements'); ?>" class="btn ann-btn" style="float:right;">Back</a>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="m-portlet__body">
                <p class="mb-0">Total views: <strong><?= count($views); ?></strong></p>
            </div>
        </div>
    </div>

    <div class="m-portlet m-portlet--mobile bg-white rounded-12">
        <div class="m-portlet__body">
            <div class="m-portlet__body">
                <table class="table-bordered display hidden" id="sample_1" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Sr.No</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Action</th>
                            <th>Viewed At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($views)): ?>
                            <?php $srNo = 0; ?>
                            <?php foreach ($views as $view): ?>
                                <?php $srNo++; ?>
                                <tr>
                                    <td><?= (int) $srNo; ?></td>
                                    <td><?= htmlspecialchars($view['user_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($view['user_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= htmlspecialchars($view['action'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?= !empty($view['viewed_at']) ? date('d/m/Y H:i', strtotime($view['viewed_at'])) : ''; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<style>
    .ann-list-page .m-portlet__head {
        padding-left: 24px !important;
        padding-right: 24px !important;
    }
    .ann-list-page .m-portlet.bg-white {
        background-color: #fff !important;
        width: 100%;
        overflow: hidden;
    }
    .ann-list-page .m-portlet .m-portlet__body .m-portlet__body {
        padding: 20px 24px 16px !important;
    }
    .ann-list-page .dataTables_wrapper,
    .ann-list-page .dataTables_scroll,
    .ann-list-page .dataTables_scrollHead,
    .ann-list-page .dataTables_scrollBody {
        width: 100% !important;
    }
    .ann-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 110px;
        width: auto !important;
        height: 38px !important;
        padding: 8px 18px !important;
        border-radius: 8px !important;
        border: 1px solid rgba(85, 112, 241, 0.45) !important;
        background: rgba(85, 112, 241, 0.12) !important;
        color: #5570F1 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        box-shadow: none !important;
        transition: background .15s ease, border-color .15s ease, color .15s ease;
    }
    .ann-btn:hover,
    .ann-btn:focus {
        background: rgba(85, 112, 241, 0.22) !important;
        border-color: #5570F1 !important;
        color: #3d56d6 !important;
        text-decoration: none;
    }
    @media (max-width: 767px) {
        .dataTables_wrapper { display: flex; flex-direction: column; overflow-x: auto; }
        .dt-buttons { width: 100% !important; float: none !important; display: flex !important; justify-content: flex-start; margin-bottom: 10px !important; }
        .dataTables_filter { width: 100% !important; text-align: left !important; float: none !important; margin-left: 0 !important; }
        .dataTables_filter label { width: 100%; display: flex !important; align-items: center; }
        .dataTables_filter input { width: 100% !important; margin-left: 10px !important; }
        #sample_1_filter img { margin-top: 0; }
    }
</style>
<script>
    $('#sample_1').dataTable({
        order: [],
        dom: 'frtlip',
        scrollX: true,
        language: {
            search: '<img src="' + site_url + 'assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            searchPlaceholder: "Search",
            lengthMenu: '_MENU_ items per page',
            info: '_START_ - _END_ of _TOTAL_ items',
        },
    });
</script>
