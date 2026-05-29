
<style>
    .activity-page-header__bottom {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        width: 100%;
    }
    .submission-tab-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        padding: 0;
        margin-bottom: 0;
        flex-shrink: 0;
    }
    .sub-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 18px;
        height: 38px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #ffffff;
        color: #6B7280;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        letter-spacing: 0.01em;
        transition: all 0.18s ease;
        white-space: nowrap;
        text-decoration: none;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .sub-tab:hover:not(.active) {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #374151;
        box-shadow: 0 2px 4px rgba(0,0,0,0.07);
        text-decoration: none;
    }
    .sub-tab.active,
    .sub-tab.sub-tab--draft.active {
        background: #EEF2FF;
        border-color: #818CF8;
        color: #1E40AF;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(79,70,229,0.14);
    }
    .sub-tab svg {
        flex-shrink: 0;
        opacity: 0.85;
    }
    .sub-tab.active svg {
        opacity: 1;
        stroke: #1E40AF;
    }
    .activity-quick-search {
        flex: 0 1 480px;
        min-width: 240px;
        max-width: 480px;
        margin-left: auto;
        position: relative;
    }
    .activity-quick-search__icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9CA3AF;
        pointer-events: none;
        display: inline-flex;
    }
    .activity-quick-search__input {
        width: 100%;
        height: 38px;
        padding: 0 36px 0 38px;
        border: 1.5px solid #E5E7EB;
        border-radius: 9px;
        background: #ffffff;
        color: #374151;
        font-size: 13.5px;
        font-weight: 400;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }
    .activity-quick-search.has-value .activity-quick-search__input {
        padding-right: 72px;
    }
    .activity-quick-search__input::placeholder {
        color: #9CA3AF;
    }
    .activity-quick-search__input:focus {
        outline: none;
        border-color: #93C5FD;
        box-shadow: 0 0 0 3px rgba(59,168,254,0.14);
    }
    .activity-quick-search__clear,
    .activity-quick-search__submit {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 26px;
        height: 26px;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #9CA3AF;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease;
        padding: 0;
        z-index: 2;
    }
    .activity-quick-search__clear {
        right: 34px;
    }
    .activity-quick-search__submit {
        right: 6px;
    }
    .activity-quick-search.has-value .activity-quick-search__clear,
    .activity-quick-search.has-value .activity-quick-search__submit {
        display: inline-flex;
    }
    .activity-quick-search__clear:hover,
    .activity-quick-search__submit:hover {
        background: #F3F4F6;
        color: #374151;
    }
    .activity-quick-search__submit:hover {
        color: #1E40AF;
    }
</style>
<div class="activity-page-header__bottom">
    <?php
    #@mitesh@07102025#ActivityScreenTableView
    $activityUrl = site_url()."admin/web/formviaform/main/auditedforms";
    $draftActivityUrl = site_url()."admin/web/formviaform/main/auditedforms?is_draft=1";

    if(isset($table_view) && $table_view)
    {
        $activityUrl = site_url()."admin/web/formviaform/main/auditedforms-table-view";
        $draftActivityUrl = site_url()."admin/web/formviaform/main/auditedforms-table-view?is_draft=1";
    }

    $quickSearchValue = '';
    if(isset($_GET['checksheet_name']) && $_GET['checksheet_name'] !== '')
    {
        $quickSearchValue = $_GET['checksheet_name'];
    }
    elseif(isset($_GET['auditor_name']) && $_GET['auditor_name'] !== '')
    {
        $quickSearchValue = $_GET['auditor_name'];
    }
    elseif(isset($_GET['ticket_no']) && $_GET['ticket_no'] !== '')
    {
        $quickSearchValue = $_GET['ticket_no'];
    }
    ?>
    <div class="submission-tab-group">
        <a href="<?=$activityUrl?>" class="sub-tab <?=$activebtn == 'activity-list' ? 'active' : ''?>">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <?=$dynamic_labels->tab_mysubmission?>
        </a>
        <?php if(isset($dynamic_labels->tab_mydraft)){ ?>
            <a href="<?=$draftActivityUrl?>" class="sub-tab sub-tab--draft <?=$activebtn == 'draft-list' ? 'active' : ''?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                <?=$dynamic_labels->tab_mydraft?>
            </a>
        <?php } ?>
    </div>

    <div class="activity-quick-search<?= $quickSearchValue !== '' ? ' has-value' : '' ?>">
        <span class="activity-quick-search__icon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </span>
        <input
            type="text"
            id="activityQuickSearch"
            class="activity-quick-search__input"
            placeholder="Search by title, ticket no, submitted by..."
            value="<?=htmlspecialchars($quickSearchValue, ENT_QUOTES, 'UTF-8')?>"
            autocomplete="off"
        >
        <button type="button" id="activityQuickSearchClear" class="activity-quick-search__clear" title="Clear search" aria-label="Clear search">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <button type="button" id="activityQuickSearchSubmit" class="activity-quick-search__submit" title="Search" aria-label="Search">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </button>
    </div>
</div>
