// ##Nilesh@27112026##- - Modern search and pagination for the IF block activity log
(function ($) {
    'use strict';

    $(function () {
        var table = document.getElementById('ifb_activity_log_table');
        if (!table || !$.fn.dataTable) {
            return;
        }

        $(table).dataTable({
            order: [],
            pageLength: 10,
            searching: true,
            paging: true,
            info: true,
            autoWidth: false,
            dom: '<"sf-flow-table-main"<"d-flex justify-content-between align-items-center"f>t><"sf-dt-footer"<"sf-dt-footer__meta"li>p>',
            language: {
                search: '',
                searchPlaceholder: 'Search'
            },
            aoColumnDefs: [
                { bSortable: false, aTargets: [3] }
            ]
        });
    });
}(jQuery));
