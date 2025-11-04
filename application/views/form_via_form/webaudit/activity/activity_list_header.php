
<style>
    .active_btn {
        background: #007bff !important;
        color: #fff;
        border-color: #343a40 !important;
    }
    .btn.btn-secondary {
        background: white;
        border-color: #b0b2b7;
        margin-right: 5px;
    }
    label {
        margin-bottom : inherit;
    }

    .btn.active {
        border: 2px solid #000 !important;
    }

    input[type="radio"] {
    display: none; /* Hide the default radio button */
}

/* input[type="radio"] + label {
    display: inline-block;
    padding: 10px 20px;
    background-color: #ccc;
    border: 1px solid #999;
    cursor: pointer;
    border-radius: 5px;
} */

input[type="radio"]:checked + label {
    /* background-color: #bbb; Change background color when checked */
    border: 2px solid #000;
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
    <div class="col-md-12 switch-tabs">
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
        <a href="<?=$activityUrl ?>" style="min-width:30%" class="btn btn-secondary <?=$activebtn == 'activity-list' ? 'active_btn' : ''?>"><?=$dynamic_labels->tab_mysubmission?></a>
        <?php if(isset($dynamic_labels->tab_mydraft)){ ?>
            <a href="<?=$draftActivityUrl?>" style="min-width:30%" class="btn btn-secondary <?=$activebtn == 'draft-list' ? 'active_btn' : ''?>"><?=$dynamic_labels->tab_mydraft?></a>
        <?php } ?>
    </div>
</div>

