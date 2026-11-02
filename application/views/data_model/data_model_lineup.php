<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
    .table-bordered th{
        color: #6E7079 !important;
    }
    .hidden{
        visibility:hidden;
    }
    .pagination-container {
        display: flex;
        justify-content: left;
        align-items: center;
        gap: 6px;
        margin-top: 20px;
    }

    .pagination-container a,
    .pagination-container strong {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        color: #4a4a4a;
        border: 1px solid #e0e0e0;
        background-color: #fff;
        transition: all 0.2s ease;
    }

    .pagination-container a:hover {
        background-color: #f5f5f5;
        border-color: #bdbdbd;
    }

    .pagination-container strong {
        background-color: #4f46e5; /* your blue tone */
        border-color: #4f46e5;
        color: white;
    }
    #sample_2_filter input { 
        border: 1px solid #dbe3ee !important;
        border-radius: 8px !important;
    }
    #sample_2 tbody.data-model-list-loading {
        opacity: 0.45;
        pointer-events: none;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title float-left">
					<h3 class="m-portlet__head-text">
						<?=$data_model_label_data->label_name;?>
					</h3>
				</div>
                <a href="<?=site_url('admin/data/model/view');?>" class="btn btn-white hidden float-right" style="background-color: #F8FAFC !important;margin-top: 14px; margin-left: 7px; width:75px;" >Back</a>
			</div>
		</div>
        <?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
            <form method="post" action="<?=site_url('admin/data_model/DataModelController/updateTableData');?>" >
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="data_model_id" value="<?=$data_model_id?>">
                <div class="m-portlet__body" style="padding-top: 0 !important;">
                    <div class="table-responsive">
                        <table id="sample_2" class="table-bordered display nowrap hidden" style="width:100%;">
                            <thead>
                                <tr>
                                    <th><strong><?= $unique_column;?></strong></th>
                                    <th><strong>Action</strong></th>
                                </tr>
                            </thead>
                            <tbody id="data_model_lineup_tbody">
                                <?php $this->load->view('data_model/partials/data_model_lineup_tbody', [
                                    'row_list' => $row_list,
                                    'unique_column' => $unique_column,
                                    'data_model_id' => $data_model_id,
                                ]); ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-container data-model-list-pagination" style="margin-top:15px;">
                        <?=$pagination_links;?>
                    </div>
                <!--end: Datatable -->
                </div>
                
            </form>
		</div>
	</div>
</div>	

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $('.hidden').css('visibility', 'visible');

        var ajaxListUrl = <?= json_encode(site_url('admin/data/model/lineup/list/' . $data_model_id)) ?>;
        var lineupUrl = <?= json_encode(site_url('admin/data/model/lineup/' . $data_model_id)) ?>;
        var initialSearch = <?= json_encode($search ?? '') ?>;
        var searchIconSrc = <?= json_encode(site_url('assets/image_used/Search.svg')) ?>;
        var listRequest = null;
        var lastLoadedSearch = initialSearch;
        var lastLoadedOffset = <?= (int) ($offset ?? 0) ?>;

        function syncLineupUrl(searchTerm, pageOffset) {
            if (!window.history || !window.history.replaceState) {
                return;
            }
            var url = lineupUrl;
            var parts = [];
            if (searchTerm) {
                parts.push('search=' + encodeURIComponent(searchTerm));
            }
            if (pageOffset > 0) {
                parts.push('page=' + encodeURIComponent(pageOffset));
            }
            if (parts.length) {
                url += '?' + parts.join('&');
            }
            window.history.replaceState(null, '', url);
        }

        function loadLineupList(pageOffset) {
            pageOffset = pageOffset || 0;
            var searchTerm = ($('#lineup_search').val() || '').trim();

            if (searchTerm === lastLoadedSearch && pageOffset === lastLoadedOffset) {
                return;
            }

            if (listRequest) {
                listRequest.abort();
            }

            var $tbody = $('#data_model_lineup_tbody');
            $tbody.addClass('data-model-list-loading');

            listRequest = $.ajax({
                type: 'GET',
                url: ajaxListUrl,
                data: {
                    search: searchTerm,
                    page: pageOffset
                },
                dataType: 'json',
                success: function (response) {
                    if (response.status !== 'success') {
                        return;
                    }
                    $tbody.html(response.tbody);
                    $('.data-model-list-pagination').html(response.pagination);
                    lastLoadedSearch = searchTerm;
                    lastLoadedOffset = response.offset || 0;
                    syncLineupUrl(searchTerm, lastLoadedOffset);
                },
                complete: function () {
                    $tbody.removeClass('data-model-list-loading');
                    listRequest = null;
                }
            });
        }

        $('#sample_2').dataTable({
            "paging": false,
            "ordering": false,
            "info": false,
            "searching": false,
            dom: 'rtlip',
            initComplete: function () {
                var $wrapper = $('#sample_2').closest('.dataTables_wrapper');
                var $input = $('<input type="search" placeholder="Search" id="lineup_search">').val(initialSearch);
                var $filter = $('<div id="sample_2_filter" class="dataTables_filter"><label></label></div>');
                $filter.find('label').append($('<img width="16px" style="margin-right: 8px;">').attr('src', searchIconSrc)).append($input);
                $wrapper.prepend($filter);

                var debounceTimer;
                $input.on('keyup input', function () {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(function () {
                        loadLineupList(0);
                    }, 400);
                });
            },
        });

        $(document).on('click', '.data-model-list-pagination a', function (e) {
            e.preventDefault();
            var href = $(this).attr('href');
            if (!href) {
                return;
            }
            var pageOffset = 0;
            try {
                var linkUrl = new URL(href, window.location.origin);
                pageOffset = parseInt(linkUrl.searchParams.get('page') || '0', 10) || 0;
            } catch (err) {
                var match = href.match(/[?&]page=(\d+)/);
                pageOffset = match ? parseInt(match[1], 10) : 0;
            }
            loadLineupList(pageOffset);
        });
    });
</script>


