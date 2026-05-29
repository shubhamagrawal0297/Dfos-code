
<style>
    label {
        margin-bottom: inherit;
    }
    input[type="radio"] {
        display: none;
    }
    .submission-tab-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        padding: 0;
        margin-bottom: 20px;
    }
    .sub-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 20px;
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
    .sub-tab:hover {
        background: #F9FAFB;
        border-color: #D1D5DB;
        color: #374151;
        box-shadow: 0 2px 4px rgba(0,0,0,0.07);
        text-decoration: none;
    }
    .sub-tab.active {
        background: #EEF2FF;
        border-color: #818CF8;
        color: #1E40AF;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(79,70,229,0.14);
    }
    .sub-tab.sub-tab--draft {
        border-color: #C7D2FE;
        color: #4338CA;
    }
    .sub-tab.sub-tab--draft:hover:not(.active) {
        background: #F5F3FF;
        border-color: #A5B4FC;
        color: #3730A3;
    }
    .sub-tab.sub-tab--draft.active {
        background: #EDE9FE;
        border-color: #8B5CF6;
        color: #5B21B6;
        box-shadow: 0 1px 4px rgba(139,92,246,0.18);
    }
    .sub-tab svg {
        flex-shrink: 0;
        opacity: 0.8;
    }
    .sub-tab.active svg {
        opacity: 1;
    }
</style>
<style>
	a { color: inherit; } 
	.card-title {
		color: black;
	}
	a:hover {
		color: #575962;
	}
	.card:hover {
		/* padding: 10px; */
		box-shadow: 0px 1px 7px -1px black;
		cursor: pointer;
		/* margin-bottom: 15px; */
	}
	.card {
		min-height: 200px
	}
	.pending {
		border-top: 3px solid #ffc107;
	}

	.completed {
		border-top: 3px solid #28a745;
	}
    .disable {
		border-top: 3px solid #777;
	}

    .modal-header .close {
        cursor: pointer;
    }
</style>
<div class="filter row">
    <div class="col-md-12">
        <?php
        #@mitesh@07102025#ActivityScreenTableView
        $activityUrl = site_url()."admin/web/formviaform/main/auditedforms";
        $draftActivityUrl = site_url()."admin/web/formviaform/main/auditedforms?is_draft=1";

        if(isset($table_view) && $table_view)
        {
            $activityUrl = site_url()."admin/web/formviaform/main/auditedforms-table-view";
            $draftActivityUrl = site_url()."admin/web/formviaform/main/auditedforms-table-view?is_draft=1";
        }
        ?>
        <div class="submission-tab-group">
            <a href="<?=$activityUrl?>" class="sub-tab <?=$activebtn == 'activity-list' ? 'active' : ''?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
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
    </div>
</div>

