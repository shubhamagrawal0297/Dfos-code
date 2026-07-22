<script>
function activityDetailGetOpenMainBody() {
    var $accordion = $('.activity-detail-portlet .main_form_accordian #m_accordion_6');
    if ($accordion.length) {
        return $accordion.closest('.m-accordion__item-body');
    }
    var $body = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-body.show');
    if (!$body.length) {
        $body = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-body').first();
    }
    return $body;
}

function activityDetailToggleAllSections(shouldExpand) {
    var $body = activityDetailGetOpenMainBody();
    if (!$body.length) {
        return;
    }
    $body.find('#m_accordion_6 > .m-accordion__item').each(function() {
        var $item = $(this);
        var $head = $item.children('.m-accordion__item-head');
        var $sectionBody = $item.children('.m-accordion__item-body');
        if (!$head.length || !$sectionBody.length) {
            return;
        }
        $sectionBody.addClass('collapse');
        if (shouldExpand) {
            $head.removeClass('collapsed').attr('aria-expanded', 'true');
            $sectionBody.addClass('show');
        } else {
            $head.addClass('collapsed').attr('aria-expanded', 'false');
            $sectionBody.removeClass('show');
        }
    });
}

function activityDetailFixSectionCollapseMarkup($container) {
    if (!$container || !$container.length) {
        return;
    }
    $container.find('#m_accordion_6 > .m-accordion__item > .m-accordion__item-body').each(function() {
        var $sectionBody = $(this);
        if (!$sectionBody.hasClass('collapse')) {
            $sectionBody.addClass('collapse');
        }
    });
}

function activityDetailOpenFirstSectionOnly($container) {
    if (!$container || !$container.length) {
        return;
    }
    activityDetailFixSectionCollapseMarkup($container);
    $container.find('#m_accordion_6 > .m-accordion__item').each(function(index) {
        var $item = $(this);
        var $head = $item.children('.m-accordion__item-head');
        var $sectionBody = $item.children('.m-accordion__item-body');
        if (!$head.length || !$sectionBody.length) {
            return;
        }
        $sectionBody.addClass('collapse');
        if (index === 0) {
            $head.removeClass('collapsed').attr('aria-expanded', 'true');
            $sectionBody.addClass('show');
        } else {
            $head.addClass('collapsed').attr('aria-expanded', 'false');
            $sectionBody.removeClass('show');
        }
    });
    activityDetailSyncExpCollBtnLabel();
}

function activityDetailSyncExpCollBtnLabel() {
    var $btn = $('.activity-detail-portlet .main_form_accordian .expCollbtn');
    if (!$btn.length) {
        return;
    }
    var $openSections = $('.activity-detail-portlet .main_form_accordian #m_accordion_6 > .m-accordion__item > .m-accordion__item-head:not(.collapsed)');
    if ($openSections.length) {
        $btn.removeClass('expandAll').addClass('collapsedAll');
        $btn.find('.expCollbtn__label, text').text('Collapse All');
    } else {
        $btn.removeClass('collapsedAll').addClass('expandAll');
        $btn.find('.expCollbtn__label, text').text('Expand All');
    }
}

function activityDetailUpdateExpCollBtnVisibility() {
    var $head = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-head');
    var $actions = $head.find('.activity-detail-head-actions');
    if (!$actions.length) {
        return;
    }
    var $mainBody = $('.activity-detail-portlet .main_form_accordian > .m-accordion__item-body');
    var isParentOpen = !$head.hasClass('collapsed') && $mainBody.hasClass('show');
    if (isParentOpen) {
        $actions.css({ display: '', visibility: '', pointerEvents: '' });
        activityDetailSyncExpCollBtnLabel();
    } else {
        $actions.css({ display: 'none', visibility: 'hidden', pointerEvents: 'none' });
    }
}

function activityDetailExpCollBtnClick(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    var $btn = $(e && e.currentTarget ? e.currentTarget : '.activity-detail-portlet .main_form_accordian .expCollbtn').closest('.expCollbtn');
    if (!$btn.length) {
        return false;
    }
    if ($btn.hasClass('collapsedAll')) {
        activityDetailToggleAllSections(false);
    } else if ($btn.hasClass('expandAll')) {
        activityDetailToggleAllSections(true);
    }
    activityDetailSyncExpCollBtnLabel();
    return false;
}

$(document).on('click', '.activity-detail-portlet .expCollbtn', function(e) {
    activityDetailExpCollBtnClick(e);
});

$(document).on('click', '.activity-detail-portlet .main_form_accordian > .m-accordion__item-head', function() {
    setTimeout(activityDetailUpdateExpCollBtnVisibility, 320);
});

$(document).on('click', '.activity-detail-portlet .main_form_accordian #m_accordion_6 > .m-accordion__item > .m-accordion__item-head', function() {
    setTimeout(activityDetailSyncExpCollBtnLabel, 320);
});

$(document).ready(function() {
    activityDetailUpdateExpCollBtnVisibility();
});
</script>
