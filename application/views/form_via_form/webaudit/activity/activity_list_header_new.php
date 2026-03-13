<?php      
    $activityUrl = site_url()."admin/web/formviaform/main/auditedforms";
    $draftActivityUrl = site_url()."admin/web/formviaform/main/auditedforms?is_draft=1";

    if(isset($table_view) && $table_view)
    {
        $activityUrl = site_url()."admin/web/formviaform/main/auditedforms-table-view";
        $draftActivityUrl = site_url()."admin/web/formviaform/main/auditedforms-table-view?is_draft=1";
    }
?>
<style>
    /* @Nilesh@12032026 switches new ui css start */
        input[type="radio"]:checked + label {
            border: none !important;
        }

        .segmented-control {
            display: flex;
            position: relative;
            background: #EEF1F6; /* Light grey background */
            border-radius: 12px;
            width: 320px; /* Set a fixed width or use 100% */
            overflow: hidden; /* Ensures the slider stays inside */
            font-family: sans-serif;
        }

        .nav-input { display: none; }

        .nav-label {
            flex: 1; /* Makes both sides exactly equal */
            padding: 14px 0;
            text-align: center;
            cursor: pointer;
            z-index: 2;
            transition: color 0.3s;
            color: #4b5563;
            font-weight: 500;
            margin-bottom: 0 !important;
        }

        .nav-slider {
            position: absolute;
            top: 4px; /* Small gap from top */
            left: 4px; /* Small gap from left */
            height: calc(100% - 8px); /* Full height minus gaps */
            width: calc(50% - 5px); /* Exactly half minus gaps */
            background: #1a56db;
            border-radius: 10px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1;
        }

        /* Logic for sliding and text color */
        #sub-radio:checked ~ .nav-slider { 
            transform: translateX(0); 
        }

        #draft-radio:checked ~ .nav-slider { 
            /* Moves exactly to the second half */
            transform: translateX(100%); 
        }

        /* Color changes */
        #sub-radio:checked ~ label[for="sub-radio"],
        #draft-radio:checked ~ label[for="draft-radio"] {
            color: white;
        }

        /* switch to grid & tabular view css start */
        .view-switcher {
            display: inline-flex;
            background-color: #EEF1F6; /* White background */
            border: 1px solid #EEF1F6; /* Light border */
            border-radius: 12px;
            padding: 6px;
            gap: 4px;
        }

        .view-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .view-btn img {
            width: 24px; /* Adjust icon size */
            height: auto;
            filter: grayscale(1); /* Makes inactive icons grey */
            opacity: 0.5;
        }

        /* The "Active" State */
        .view-btn.active {
            background-color: #f0f7ff; /* Light blue highlight */
        }

        .view-btn.active img {
            filter: none; /* Shows original icon colors */
            opacity: 1;
        }

        .view-btn:hover:not(.active) {
            background-color: #f9fafb;
        }
    /* css end */

</style>
<!-- @Nilesh@12032026## new ui for activity list & draft list button -->
<div class="filter row mt-2">
    <div class="col-md-6">
        <div class="segmented-control">
            <input type="radio" name="nav-toggle" id="sub-radio" class="nav-input" <?=$activebtn == 'activity-list' ? 'checked' : ''?>>
            <label for="sub-radio" class="nav-label" data-url="<?=$activityUrl ?>"><?=$dynamic_labels->tab_mysubmission?></label>

            <input type="radio" name="nav-toggle" id="draft-radio" class="nav-input" <?=$activebtn == 'draft-list' ? 'checked' : ''?> >
            <label for="draft-radio" class="nav-label" data-url="<?=$draftActivityUrl?>"><?=$dynamic_labels->tab_mydraft?></label>

            <div class="nav-slider"></div>
        </div>
    </div>
    <div class="col-md-6 text-right">
        <div class="view-switcher">
            <a id="switchToTabularViewbtn" href="<?= site_url('admin/web/formviaform/main/auditedforms-table-view?is_uiSwitch=2'); ?>" 
            class="view-btn <?= ($view_type == 'tabular') ? 'active' : ''; ?>" 
            title="Switch to Tabular View">
                <img src="<?= site_url('assets/icons/table_view.png'); ?>" alt="Table View">
            </a>

            <a id="switchToGridViewbtn" href="<?= site_url('admin/web/formviaform/main/auditedforms?is_uiSwitch=1'); ?>" 
            class="view-btn <?= ($view_type == 'grid') ? 'active' : ''; ?>" 
            title="Switch to Normal View">
                <img src="<?= site_url('assets/icons/card_view.png'); ?>" alt="Card View">
            </a>
        </div>
        <!-- <a id="switchToTabularView" 
            title="Switch to Tabular View"
            href="<?= site_url('admin/web/formviaform/main/auditedforms-table-view?is_uiSwitch=2'); ?>" 
            class="btn hidden btn-k-i-transperancy p-0">
            <img width="44" src="<?= site_url('assets/icons/table_view.png'); ?>" alt="Table View">
        </a> -->
        <?php
        if($activity_type != 2)
        {
            $filterBtnClass = "filter-btn-selected";
            $isPending = false;
            $isCompleted = false;
            $isAll = true;
            if(isset($_GET["filter_status"]) && $_GET["filter_status"] == "2")
            {
                $isPending = false;
                $isCompleted = true;
                $isAll = false;
            }
            elseif(isset($_GET["filter_status"]) && $_GET["filter_status"] == "1")
            {
                $isPending = true;
                $isCompleted = false;
                $isAll = false;
            }
        ?>
        <button type="button" data-value="4" class="filter-btn btn btn-info mb-4 <?=$isAll?$filterBtnClass:''?>">All</button>
        <button type="button" data-value="1" class="filter-btn btn btn-warning mb-4 <?=$isPending?$filterBtnClass:''?>">Pending</button>
        <button type="button" data-value="2" class="filter-btn btn btn-success mb-4 <?=$isCompleted?$filterBtnClass:''?>">Completed</button>
        <?php } ?>

        <button type="button" class="btn btn-primary mb-4" data-toggle="modal" data-target="#exampleModal">Filter</button>
		<a href="<?=site_url().'admin/web/formviaform/main/auditedforms';?>" type="button" class="btn btn-primary mb-4" id="clear_filter" style="display: none;">Clear Filter</a>
    </div>
</div>
<!-- @end@Nilesh -->

<script>
    document.querySelectorAll('.nav-input').forEach(input => {
        input.addEventListener('change', (e) => {
            // Find the label associated with the clicked radio button
            const label = document.querySelector(`label[for="${e.target.id}"]`);
            const targetUrl = label.getAttribute('data-url');
            
            // Optional: Add a small delay so the user sees the animation before redirecting
            setTimeout(() => {
            window.location.href = targetUrl;
            }, 200); 
        });
    });

    // Check if the current URL has '?is_draft=1' 
    if (window.location.search.indexOf('is_draft=1') !== -1) {
        // Get the existing href of the link
        var url = document.getElementById('switchToTabularViewbtn').href;
        
        // If URL already has query parameters, append with '&is_draft=1'
        // Otherwise, append with '?is_draft=1'
        if (url.indexOf('?') !== -1) {
            document.getElementById('switchToTabularViewbtn').href = url + '&is_draft=1';
        } else {
            document.getElementById('switchToTabularViewbtn').href = url + '?is_draft=1';
        }

        // 2. Update Grid View Button
        var gridBtn = document.getElementById('switchToGridViewbtn');
        if (gridBtn) {
            var grid_url = gridBtn.href;
            gridBtn.href = grid_url + (grid_url.indexOf('?') !== -1 ? '&' : '?') + 'is_draft=1';
        }
    }
</script>