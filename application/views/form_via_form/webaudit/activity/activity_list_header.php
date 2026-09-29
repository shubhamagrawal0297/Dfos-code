
<style>
    .activity-page-header__bottom {
        display: contents;
    }
    .activity-inline-filter-slot {
        grid-column: 1 / -1;
        grid-row: 2;
        min-width: 0;
        width: 100%;
    }
    .activity-inline-filter-slot:not(:has(.activity-inline-filter.is-open)) {
        display: none;
    }
    .activity-page-header:has(.activity-inline-filter.is-open) .activity-page-header__bottom .submission-tab-group,
    .activity-page-header:has(.activity-inline-filter.is-open) .activity-page-header__search-col {
        grid-row: 3;
    }
    .activity-page-header__bottom .submission-tab-group {
        grid-column: 1;
        grid-row: 2;
        align-self: center;
    }
    .activity-page-header__search-col {
        grid-column: 2;
        grid-row: 2;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        width: 100%;
        min-width: 0;
        align-self: center;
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
    .activity-quick-search-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        max-width: 100%;
    }
    .activity-quick-search {
        position: relative;
        width: 285px;
        flex: 0 0 285px;
        min-width: 285px;
        max-width: 285px;
    }
    .activity-quick-search__icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #9CA3AF;
        pointer-events: none;
        display: inline-flex;
    }
    .activity-quick-search__input {
        width: 100%;
        min-width: 0;
        height: 36px;
        padding: 0 12px 0 34px;
        box-sizing: border-box;
        border: 1.5px solid #E5E7EB;
        border-radius: 9px;
        background: #ffffff;
        color: #374151;
        font-size: 13px;
        font-weight: 400;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }
    .activity-quick-search__input::placeholder {
        color: #9CA3AF;
        font-size: 12.5px;
    }
    .activity-quick-search__input:focus {
        outline: none;
        border-color: #93C5FD;
        box-shadow: 0 0 0 3px rgba(59,168,254,0.14);
    }
    .activity-quick-search__actions {
        display: none;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
        min-width: 0;
        justify-content: flex-end;
    }
    .activity-quick-search-wrap.has-value .activity-quick-search__actions {
        display: inline-flex;
    }
    .activity-quick-search__btn--search {
        display: none;
    }
    .activity-quick-search-wrap.has-value .activity-quick-search__btn--search {
        display: inline-flex;
    }
    .activity-quick-search__btn--clear {
        display: none;
    }
    .activity-quick-search-wrap.is-searched .activity-quick-search__btn--clear {
        display: inline-flex;
    }
    .activity-quick-search__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 36px;
        padding: 0 12px;
        border-radius: 9px;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease;
        white-space: nowrap;
    }
    .activity-quick-search__btn svg {
        flex-shrink: 0;
    }
    .activity-quick-search__btn--clear {
        border: 1px solid rgba(107, 114, 128, 0.22);
        background: rgba(107, 114, 128, 0.08);
        color: #6B7280;
        box-shadow: none;
    }
    .activity-quick-search__btn--clear:hover {
        background: rgba(107, 114, 128, 0.14);
        border-color: rgba(107, 114, 128, 0.32);
        color: #374151;
    }
    .activity-quick-search__btn--search {
        border: 1px solid rgba(99, 102, 241, 0.28);
        background: rgba(99, 102, 241, 0.1);
        color: #4F46E5;
        box-shadow: none;
    }
    .activity-quick-search__btn--search:hover {
        background: rgba(99, 102, 241, 0.16);
        border-color: rgba(99, 102, 241, 0.38);
        color: #4338CA;
    }

    @media (max-width: 767px) {
        .activity-page-header__bottom {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }
        .activity-page-header__bottom .submission-tab-group {
            grid-column: auto;
            grid-row: auto;
            width: 100%;
            flex-wrap: wrap;
        }
        .activity-page-header__search-col {
            grid-column: auto;
            grid-row: auto;
            width: 100%;
            justify-content: flex-end;
        }
        .activity-quick-search-wrap {
            width: 100%;
            max-width: 100%;
            flex-wrap: nowrap;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
        }
        .activity-quick-search {
            flex: 1 1 auto;
            width: 100%;
            min-width: 0;
            max-width: 100%;
        }
        .activity-quick-search-wrap.has-value .activity-quick-search,
        .activity-quick-search-wrap.is-searched .activity-quick-search {
            flex: 1 1 auto;
            width: 100%;
            min-width: 0;
            max-width: 100%;
        }
        .activity-quick-search-wrap.has-value .activity-quick-search__actions,
        .activity-quick-search-wrap.is-searched .activity-quick-search__actions {
            flex: 0 0 auto;
            flex-shrink: 0;
        }
        .sub-tab {
            flex: 1 1 auto;
            justify-content: center;
            min-width: 0;
        }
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
    if(isset($_GET['general_search']) && $_GET['general_search'] !== '')
    {
        $quickSearchValue = $_GET['general_search'];
    }
    $quickSearchActive = ($quickSearchValue !== '');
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

    <div class="activity-page-header__search-col">
    <div class="activity-quick-search-wrap<?= $quickSearchActive ? ' is-searched has-value' : '' ?>">
        <div class="activity-quick-search">
            <span class="activity-quick-search__icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </span>
            <input
                type="text"
                id="activityQuickSearch"
                class="activity-quick-search__input"
                placeholder="Search title, ticket, submitted by..."
                value="<?=htmlspecialchars($quickSearchValue, ENT_QUOTES, 'UTF-8')?>"
                autocomplete="off"
            >
        </div>
        <div class="activity-quick-search__actions">
            <button type="button" id="activityQuickSearchSubmit" class="activity-quick-search__btn activity-quick-search__btn--search" title="Search" aria-label="Search">
                <span>Search</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
            <button type="button" id="activityQuickSearchClear" class="activity-quick-search__btn activity-quick-search__btn--clear" title="Clear search" aria-label="Clear search">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
                <span>Clear</span>
            </button>
        </div>
    </div>
    </div>
</div>
