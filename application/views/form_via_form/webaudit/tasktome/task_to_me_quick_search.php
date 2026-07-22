<?php
/**
 * //@mitesh@20072026#TTM_Search - TTM listing quick search UI (same UX as Activity auditedforms general_search).
 * Placed in the top tools row, before Pending/Completed filters. Independent of modal #filter.
 */
$quickSearchValue = '';
if (isset($_GET['general_search']) && $_GET['general_search'] !== '') {
    $quickSearchValue = $_GET['general_search'];
}
$quickSearchActive = ($quickSearchValue !== '');
?>
<style>
    /* @mitesh@20072026#TTM_Search - Styles for TTM quick search in tools row (desktop + responsive) */
    .ttm-page-ui .activity-quick-search-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }
    .ttm-page-ui .activity-quick-search {
        position: relative;
        flex: 1 1 auto;
        min-width: 200px;
        width: 100%;
    }
    /* Keep input usable when Search/Clear appear */
    .ttm-page-ui .activity-quick-search-wrap.has-value .activity-quick-search,
    .ttm-page-ui .activity-quick-search-wrap.is-searched .activity-quick-search {
        min-width: 200px;
        flex: 1 1 220px;
    }
    .activity-quick-search__icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        pointer-events: none;
        display: inline-flex;
    }
    .activity-quick-search__input {
        width: 100%;
        height: 38px;
        border: 1.5px solid #E5E7EB;
        border-radius: 9px;
        padding: 0 12px 0 34px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        outline: none;
    }
    .activity-quick-search__input::placeholder {
        color: #94A3B8;
    }
    .activity-quick-search__input:focus {
        border-color: #818CF8;
        box-shadow: 0 0 0 3px rgba(129,140,248,0.18);
    }
    .activity-quick-search__actions {
        display: none;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
    }
    .activity-quick-search-wrap.has-value .activity-quick-search__actions {
        display: inline-flex;
    }
    .activity-quick-search__btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 38px;
        padding: 0 12px;
        border-radius: 9px;
        border: 1.5px solid #E5E7EB;
        background: #fff;
        color: #475569;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .activity-quick-search__btn svg {
        flex: 0 0 auto;
    }
    .activity-quick-search__btn--search {
        background: #EEF2FF;
        border-color: #818CF8;
        color: #1E40AF;
    }
    .activity-quick-search__btn--search:hover {
        background: #E0E7FF;
    }
    .activity-quick-search__btn--clear {
        display: none;
    }
    .activity-quick-search-wrap.is-searched .activity-quick-search__btn--clear {
        display: inline-flex;
    }
    .activity-quick-search__btn--clear:hover {
        background: #F8FAFC;
        border-color: #CBD5E1;
    }
    @media (max-width: 1199px) {
        .ttm-page-ui .activity-quick-search {
            min-width: 160px;
        }
        .ttm-page-ui .activity-quick-search-wrap.has-value .activity-quick-search,
        .ttm-page-ui .activity-quick-search-wrap.is-searched .activity-quick-search {
            min-width: 160px;
            flex: 1 1 160px;
        }
        .ttm-page-ui .activity-quick-search__btn {
            padding: 0 10px;
        }
        .ttm-page-ui .activity-quick-search__btn span {
            display: none;
        }
    }
    @media (max-width: 767px) {
        /* @mitesh@20072026#TTM_Search - Mobile after search: input full width, Search/Clear on next line inside search col only */
        .ttm-page-ui .activity-quick-search-wrap {
            width: 100%;
            max-width: 100%;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .ttm-page-ui .activity-quick-search {
            min-width: 0;
            flex: 1 1 100%;
            width: 100%;
        }
        .ttm-page-ui .activity-quick-search-wrap.has-value .activity-quick-search,
        .ttm-page-ui .activity-quick-search-wrap.is-searched .activity-quick-search {
            min-width: 0;
            flex: 1 1 100%;
            width: 100%;
        }
        .ttm-page-ui .activity-quick-search-wrap.has-value .activity-quick-search__actions,
        .ttm-page-ui .activity-quick-search-wrap.is-searched .activity-quick-search__actions {
            flex: 1 1 100%;
            width: 100%;
            display: inline-flex;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: 6px;
        }
        .ttm-page-ui .activity-quick-search__btn span {
            display: inline;
        }
    }
</style>
<div class="activity-page-header__search-col">
    <div class="activity-quick-search-wrap<?= $quickSearchActive ? ' is-searched has-value' : '' ?>">
        <div class="activity-quick-search">
            <span class="activity-quick-search__icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </span>
            <?php /* @mitesh@20072026#TTM_Search - Quick search input; searches title/ticket/question/submitted by */ ?>
            <input
                type="text"
                id="activityQuickSearch"
                class="activity-quick-search__input"
                placeholder="Search title, ticket, question, submitted by..."
                value="<?= htmlspecialchars($quickSearchValue, ENT_QUOTES, 'UTF-8') ?>"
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
