<?php
//@mitesh@31072026#MyFormsNewUI - My Forms listing redesigned (Live / Under UAT, sort, summary cards)
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

$form_counts = isset($form_counts) ? $form_counts : (object) array('total_count' => 0, 'live_count' => 0, 'uat_count' => 0);
$totalCount = (int) ($form_counts->total_count ?? 0);
$liveCount = (int) ($form_counts->live_count ?? 0);
$uatCount = (int) ($form_counts->uat_count ?? 0);
//@mitesh@01102026#MyFormsFooterText - banner copy comes from api/v2 form_counts
$footerTitle = isset($form_counts->footer_title) ? $form_counts->footer_title : 'Awaiting UAT forms are being reviewed.';
$footerSubtitle = isset($form_counts->footer_subtitle) ? $form_counts->footer_subtitle : 'Your feedback and experience help improve the forms before final approval.';
//@mitesh@01102026#MyFormsUatLabel - card, legend, and badges use the list API label
$uatStatusText = (isset($uat_status_text) && $uat_status_text !== '') ? $uat_status_text : 'Awaiting UAT';

$req_data = array();
$form_list = !empty($form_list) ? $form_list : array();
foreach ($form_list as $key => $value_f) {
	if ($value_f->fvf_main_form_style == 4) {
		$url = site_url() . 'admin/web/formviaform/main/auditformfields/' . $value_f->fvf_main_form_id;
		if ($form_unique_number) {
			$url .= "?form_unique_number=" . $form_unique_number;
		}
	} else {
		$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value_f->fvf_main_form_id;
		if ($form_unique_number) {
			$url .= "?form_unique_number=" . $form_unique_number;
		}

		/* @kiran@10-5-23 Dynamic option for shift wise section audit (Is section show) */
		if ($value_f->is_section_wise_audit) {
			if ($value_f->is_section_wise_audit == 1 && $value_f->is_section_show == 1) {
				$url = site_url() . 'admin/web/formviaform/main/section/' . $value_f->fvf_main_form_id . '?fvf_main_audit_id=' . $value_f->fvf_main_audit_id . '&form_unique_number=' . $form_unique_number;

				//@kiran@14082025- line added
				if ($value_f->fvf_main_audit_id) {
					$url = site_url() . 'admin/web/formviaform/main/draft/section/list/' . $value_f->fvf_main_form_id . '/' . $value_f->fvf_main_audit_id . '?form_unique_number=' . $form_unique_number;
				}
				//end@kiran

			} else if ($value_f->is_section_wise_audit == 1 && $value_f->is_section_show == 0) {
				$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value_f->fvf_main_form_id . '?fvf_section_id=' . $value_f->fvf_section_id . '&fvf_main_audit_id=' . $value_f->fvf_main_audit_id . '&form_unique_number=' . $form_unique_number;
			} else if ($value_f->is_section_wise_audit == 0 && $value_f->is_section_show == 1) {
				$url = site_url() . 'admin/web/formviaform/main/section/' . $value_f->fvf_main_form_id . '?form_unique_number=' . $form_unique_number;
			} else if ($value_f->is_section_wise_audit == 0 && $value_f->is_section_show == 0) {
				$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value_f->fvf_main_form_id . '?fvf_section_id=' . $value_f->fvf_section_id . '&form_unique_number=' . $form_unique_number;
			}
		}

		if ($url) {
			if (strpos($url, '?') !== false) {
				$url .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
			} else {
				$url .= "?backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
			}
		}
	}
	/* end*/

	/*@kiran@9-5-23 Deep-linking web*/
	$is_tblank = "";
	if ($value_f->is_enable_deep_link == 1 && $value_f->web_package):
		$url = $value_f->web_package;
		$is_tblank = "target='_blank' rel='noopener noreferrer'";
	endif;
	/*end*/

	$req_data[] = array(
		'url' => $url,
		'is_tblank' => $is_tblank,
		'fvf_main_form_name' => $value_f->fvf_main_form_name,
		'last_audited_date' => $value_f->last_audited_date,
		'is_lastsubmitdate_show' => $value_f->is_lastsubmitdate_show,
		'workflow_approve_status' => isset($value_f->workflow_approve_status) ? $value_f->workflow_approve_status : 1,
	);
}
?>
<?php $this->load->view("layout/header"); ?>
<link rel="stylesheet" href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css">
<style>
/* @mitesh@31072026#MyFormsNewUI */
/* @mitesh@01102026#MyFormsActivityShell - one white block, same gutters as the Activity page */
.m-body .m-content.mf-page-content {
	padding: 24px 24px 20px;
}
.mf-page {
	--mf-blue: #2563EB;
	--mf-blue-soft: #EFF6FF;
	--mf-live: #059669;
	--mf-live-bg: #ECFDF5;
	--mf-live-border: #A7F3D0;
	--mf-uat: #EA580C;
	--mf-uat-bg: #FFF7ED;
	--mf-uat-border: #FDBA74;
	--mf-text: #111827;
	--mf-muted: #6B7280;
	--mf-border: #E5E7EB;
	--mf-card: #FFFFFF;
	--mf-gutter-x: 32px;
	background: #ffffff;
	border-radius: 12px;
	box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
	margin-bottom: 0;
	padding: 0;
}
.mf-page__header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 20px;
	flex-wrap: wrap;
	margin-bottom: 0;
	padding: 32px var(--mf-gutter-x) 22px;
	border-bottom: 1px solid #E9EAEC;
}
.mf-page__body {
	padding: 28px var(--mf-gutter-x) 32px;
}
.mf-page__title {
	margin: 0 0 4px;
	font-size: 22px;
	font-weight: 700;
	color: #1E293B;
	letter-spacing: -0.02em;
	line-height: 1.25;
}
.mf-page__subtitle {
	margin: 0;
	font-size: 13px;
	font-weight: 400;
	color: #64748B;
	line-height: 1.45;
}
.mf-page__tools {
	display: flex;
	align-items: center;
	justify-content: flex-end;
	gap: 8px;
	flex-wrap: wrap;
	margin-left: auto;
}
.mf-tools__divider {
	width: 1px;
	height: 28px;
	background: #E5E7EB;
	margin: 0 4px;
	flex-shrink: 0;
}
.mf-search {
	position: relative;
	width: 285px;
	flex: 0 0 285px;
	min-width: 285px;
	max-width: 285px;
}
.mf-search__icon {
	position: absolute;
	left: 10px;
	top: 50%;
	transform: translateY(-50%);
	color: #9CA3AF;
	font-size: 13px;
	pointer-events: none;
}
.mf-search__input {
	width: 100%;
	height: 36px;
	border: 1.5px solid #E5E7EB;
	border-radius: 9px;
	padding: 0 12px 0 34px;
	font-size: 13px;
	font-weight: 400;
	color: #374151;
	background: #fff;
	outline: none;
	box-shadow: 0 1px 2px rgba(0,0,0,.04);
}
.mf-search__input::placeholder {
	color: #9CA3AF;
	font-size: 12.5px;
}
.mf-search__input:focus {
	border-color: #93C5FD;
	box-shadow: 0 0 0 3px rgba(59,168,254,.14);
}
.mf-icon-btn {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 36px;
	height: 36px;
	border-radius: 9px;
	border: 1.5px solid #E5E7EB;
	background: #fff;
	color: #4B5563;
	cursor: pointer;
	box-shadow: 0 1px 2px rgba(0,0,0,.04);
	text-decoration: none;
	position: relative;
	flex-shrink: 0;
}
.mf-icon-btn:hover {
	background: #F9FAFB;
	border-color: #D1D5DB;
	color: var(--mf-text);
	text-decoration: none;
}
.mf-icon-btn.is-applied {
	background: #EEF2FF;
	border-color: #818CF8;
	color: #4338CA;
	box-shadow: 0 1px 4px rgba(79, 70, 229, 0.14);
}
.mf-icon-btn.is-applied:hover {
	background: #E0E7FF;
	border-color: #818CF8;
	color: #4338CA;
}
.mf-sort {
	position: relative;
}
.mf-sort__menu {
	display: none;
	position: absolute;
	left: 0;
	right: auto;
	top: calc(100% + 6px);
	min-width: 220px;
	background: #fff;
	border: 1px solid var(--mf-border);
	border-radius: 12px;
	box-shadow: 0 12px 28px rgba(15,23,42,.12);
	padding: 6px;
	z-index: 30;
}
.mf-sort.is-open .mf-sort__menu {
	display: block;
}
.mf-sort__item {
	display: block;
	width: 100%;
	text-align: left;
	border: 0;
	background: transparent;
	padding: 10px 12px;
	border-radius: 8px;
	font-size: 13.5px;
	color: #374151;
	cursor: pointer;
}
.mf-sort__item:hover,
.mf-sort__item.is-active {
	background: var(--mf-blue-soft);
	color: var(--mf-blue);
	font-weight: 600;
}
.mf-stats {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 1fr));
	gap: 14px;
	margin-bottom: 20px;
}
.mf-stat-card {
	background: var(--mf-card);
	border: 1px solid var(--mf-border);
	border-radius: 14px;
	padding: 16px 18px;
	display: flex;
	align-items: center;
	justify-content: flex-start;
	gap: 14px;
	box-shadow: 0 1px 2px rgba(0,0,0,.03);
}
.mf-stat-card--total {
	background: #F0F5FF;
	border-color: #D6E4FF;
}
.mf-stat-card__label {
	font-size: 13px;
	color: var(--mf-muted);
	margin-bottom: 4px;
}
.mf-stat-card__value {
	font-size: 28px;
	font-weight: 700;
	color: var(--mf-text);
	line-height: 1.1;
}
.mf-stat-card__icon {
	width: 48px;
	height: 48px;
	border-radius: 50%;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
}
.mf-stat-card__icon svg {
	width: 22px;
	height: 22px;
	display: block;
}
.mf-stat-card__icon--total,
.mf-stat-card__icon--live {
	background: #E8F0FE;
	color: var(--mf-blue);
	border: 1.5px solid #93B4F8;
}
.mf-stat-card__icon--uat {
	background: #FFF4EC;
	color: var(--mf-uat);
	border: 1.5px dashed var(--mf-uat);
}
.mf-list-panel {
	background: transparent;
	border: 0;
	border-radius: 0;
	padding: 0;
	box-shadow: none;
}
.mf-list-panel__head {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	flex-wrap: wrap;
	margin-bottom: 14px;
}
.mf-list-panel__title {
	margin: 0;
	font-size: 16px;
	font-weight: 700;
	color: var(--mf-text);
}
.mf-legend {
	display: inline-flex;
	align-items: center;
	gap: 14px;
	font-size: 12.5px;
	color: var(--mf-muted);
}
.mf-legend__item {
	display: inline-flex;
	align-items: center;
	gap: 6px;
}
.mf-legend__dot {
	width: 8px;
	height: 8px;
	border-radius: 50%;
	display: inline-block;
}
.mf-legend__dot--live { background: var(--mf-live); }
.mf-legend__dot--uat {
	background: transparent;
	border: 1.5px solid var(--mf-uat);
}
.mf-form-list {
	display: flex;
	flex-direction: column;
	gap: 10px;
}
.mf-form-card {
	display: flex;
	align-items: center;
	gap: 14px;
	padding: 14px 16px;
	border: 1px solid var(--mf-border);
	border-radius: 12px;
	background: #fff;
	text-decoration: none !important;
	color: inherit;
	transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
}
.mf-form-card:hover {
	border-color: #BFDBFE;
	box-shadow: 0 4px 14px rgba(37,99,235,.08);
	background: #FCFDFF;
	text-decoration: none !important;
	color: inherit;
}
.mf-form-card__icon {
	width: 44px;
	height: 44px;
	border-radius: 12px;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	color: #fff;
}
.mf-form-card__icon svg {
	width: 22px;
	height: 22px;
	display: block;
}
.mf-form-card--live .mf-form-card__icon {
	background: var(--mf-blue);
	color: #fff;
}
.mf-form-card--uat .mf-form-card__icon {
	background: var(--mf-uat);
	color: #fff;
}
.mf-form-card__main {
	flex: 1;
	min-width: 0;
}
.mf-form-card__title {
	font-size: 15px;
	font-weight: 700;
	color: var(--mf-text);
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
	min-width: 0;
	position: relative;
}
.mf-form-card__title-text {
	display: inline-block;
	white-space: nowrap;
	vertical-align: top;
	will-change: transform;
}
.mf-form-card__title.is-overflow {
	text-overflow: clip;
}
.mf-form-card__title.is-overflow .mf-form-card__title-text {
	animation: mf-title-marquee-scroll linear infinite;
	animation-delay: 1.2s;
	padding-right: 6px;
}
.mf-form-card__title.is-overflow:hover .mf-form-card__title-text {
	animation-play-state: paused;
}
@keyframes mf-title-marquee-scroll {
	0%, 6%    { transform: translateX(0); }
	50%, 56%  { transform: translateX(var(--marquee-distance, 0)); }
	100%      { transform: translateX(0); }
}
@media (prefers-reduced-motion: reduce) {
	.mf-form-card__title.is-overflow .mf-form-card__title-text {
		animation: none;
		max-width: 100%;
		overflow: hidden;
		text-overflow: ellipsis;
	}
}
.mf-form-card__meta {
	margin-top: 5px;
	display: flex;
	align-items: center;
	flex-wrap: wrap;
	gap: 6px;
	font-size: 12.5px;
	line-height: 1.35;
}
.mf-form-card__meta-label {
	color: #9CA3AF;
	font-weight: 500;
}
.mf-form-card__meta-date {
	color: #4B5563;
	font-weight: 600;
}
.mf-form-card__status {
	display: flex;
	flex-direction: column;
	align-items: flex-end;
	gap: 4px;
	flex-shrink: 0;
	min-width: 110px;
}
.mf-badge {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	height: 26px;
	padding: 0 10px;
	border-radius: 999px;
	font-size: 12px;
	font-weight: 600;
	line-height: 1;
}
.mf-badge--live {
	background: var(--mf-live-bg);
	color: var(--mf-live);
	border: 1px solid var(--mf-live-border);
}
.mf-badge--uat {
	background: var(--mf-uat-bg);
	color: var(--mf-uat);
	border: 1px dashed var(--mf-uat-border);
}
.mf-badge__dot {
	width: 7px;
	height: 7px;
	border-radius: 50%;
	background: currentColor;
}
.mf-badge__dot--outline {
	background: transparent;
	border: 1.5px solid currentColor;
}
.mf-form-card__status-note {
	font-size: 11.5px;
	color: var(--mf-muted);
}
.mf-form-card__chevron {
	color: #9CA3AF;
	font-size: 18px;
	flex-shrink: 0;
	margin-left: 4px;
}
/* //@nilesh@05102026#MyFormsEmptyState - same illustration as the Activity empty list */
.mf-page__body.is-empty .mf-stats,
.mf-page__body.is-empty .mf-list-panel__head,
.mf-page__body.is-empty .mf-info {
	display: none;
}
.mf-empty {
	display: flex;
	align-items: center;
	justify-content: center;
	width: 100%;
	min-height: 280px;
	padding: 48px 24px;
	text-align: center;
	background: #ffffff;
	border-radius: 14px;
}
.mf-empty img {
	max-width: 280px;
	width: 100%;
	height: auto;
	opacity: 0.85;
}
.mf-info {
	margin-top: 14px;
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	padding: 10px 16px;
	border-radius: 12px;
	background: #EEF2FF;
	border: 1px solid #E0E7FF;
	color: #1E3A8A;
	overflow: hidden;
}
.mf-info__left {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	min-width: 0;
	flex: 1;
}
.mf-info__icon {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background: #2563EB;
	color: #fff;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 11px;
	font-weight: 700;
	font-style: italic;
	flex-shrink: 0;
	margin-top: 1px;
	line-height: 1;
}
.mf-info__text {
	min-width: 0;
}
.mf-info__title {
	margin: 0;
	font-size: 13px;
	font-weight: 700;
	color: #1E3A8A;
	line-height: 1.35;
}
.mf-info__subtitle {
	margin: 2px 0 0;
	font-size: 12px;
	font-weight: 400;
	color: #4C63B6;
	line-height: 1.35;
}
.mf-info__art {
	flex-shrink: 0;
	width: 110px;
	height: 58px;
	display: flex;
	align-items: center;
	justify-content: flex-end;
}
.mf-info__art img {
	width: 110px;
	height: auto;
	display: block;
	object-fit: contain;
}
.mf-style4-wrap {
	background: transparent;
	border: 0;
	border-radius: 0;
	padding: 0;
}
@media (max-width: 900px) {
	.mf-stats { grid-template-columns: 1fr; }
	.mf-search {
		flex: 1 1 180px;
		width: auto;
		min-width: 160px;
		max-width: 285px;
	}
	.mf-page__tools { width: 100%; }
	.mf-form-card {
		flex-wrap: wrap;
		align-items: flex-start;
	}
	.mf-form-card__status {
		align-items: flex-start;
		min-width: 0;
		width: 100%;
		padding-left: 56px;
	}
	.mf-form-card__chevron {
		margin-left: auto;
	}
	.mf-info {
		flex-direction: column;
		align-items: stretch;
	}
	.mf-info__art {
		width: 100%;
		justify-content: center;
		height: auto;
	}
}

/* //@mitesh@04082026#MyFormsMobileUI - Mobile-only layout polish; desktop rules above unchanged */
@media (max-width: 767px) {
	.m-body .m-content.mf-page-content {
		padding: 16px 12px 16px;
	}

	.mf-page {
		--mf-gutter-x: 16px;
		padding: 0;
	}

	.mf-page__header {
		flex-direction: column;
		align-items: stretch;
		gap: 12px;
		margin-bottom: 0;
		padding: 20px var(--mf-gutter-x) 16px;
	}

	.mf-page__body {
		padding: 16px var(--mf-gutter-x) 20px;
	}

	.mf-page__title {
		font-size: 20px;
	}

	.mf-page__subtitle {
		font-size: 13px;
		margin-top: 0;
	}

	.mf-page__tools {
		width: 100%;
		display: flex;
		flex-wrap: nowrap;
		align-items: center;
		gap: 8px;
	}

	.mf-search {
		flex: 1 1 auto;
		min-width: 0;
		width: auto;
	}

	.mf-search__input {
		height: 36px;
		font-size: 13px;
		border-radius: 9px;
	}

	.mf-icon-btn {
		width: 36px;
		height: 36px;
		flex-shrink: 0;
	}

	.mf-tools__divider {
		display: none;
	}

	.mf-sort__menu {
		/* //@mitesh@04082026#MyFormsMobileSortMenu - open toward the right so menu stays on-screen */
		left: 0;
		right: auto;
		min-width: 200px;
		max-width: calc(100vw - 32px);
	}

	.mf-stats {
		grid-template-columns: 1fr;
		gap: 10px;
		margin-bottom: 14px;
	}

	.mf-stat-card {
		padding: 12px 14px;
		border-radius: 12px;
		gap: 12px;
	}

	.mf-stat-card__icon {
		width: 40px;
		height: 40px;
	}

	.mf-stat-card__icon svg {
		width: 18px;
		height: 18px;
	}

	.mf-stat-card__label {
		font-size: 12px;
	}

	.mf-stat-card__value {
		font-size: 22px;
	}

	.mf-list-panel {
		padding: 0;
		border-radius: 0;
	}

	.mf-list-panel__head {
		flex-direction: column;
		align-items: flex-start;
		gap: 8px;
		margin-bottom: 12px;
	}

	.mf-list-panel__title {
		font-size: 15px;
	}

	.mf-legend {
		flex-wrap: wrap;
		gap: 10px 14px;
		font-size: 12px;
	}

	.mf-form-list {
		gap: 8px;
	}

	/* Override 900px wrap so status sits under title without full-width stretch issues */
	.mf-form-card {
		display: grid;
		grid-template-columns: 40px minmax(0, 1fr) auto;
		grid-template-areas:
			"icon main chevron"
			"icon status chevron";
		column-gap: 10px;
		row-gap: 6px;
		align-items: start;
		flex-wrap: unset;
		padding: 12px;
		border-radius: 12px;
	}

	.mf-form-card__icon {
		grid-area: icon;
		width: 40px;
		height: 40px;
		border-radius: 10px;
		align-self: start;
	}

	.mf-form-card__icon svg {
		width: 18px;
		height: 18px;
	}

	.mf-form-card__main {
		grid-area: main;
		min-width: 0;
	}

	.mf-form-card__title {
		font-size: 14px;
		white-space: nowrap;
		overflow: hidden;
		line-height: 1.35;
	}

	.mf-form-card__meta {
		margin-top: 4px;
		font-size: 11.5px;
		gap: 4px;
	}

	.mf-form-card__status {
		grid-area: status;
		width: auto;
		min-width: 0;
		padding-left: 0;
		align-items: flex-start;
	}

	.mf-badge {
		height: 24px;
		padding: 0 8px;
		font-size: 11px;
	}

	.mf-form-card__chevron {
		grid-area: chevron;
		margin-left: 0;
		align-self: center;
		font-size: 16px;
	}

	.mf-info {
		margin-top: 12px;
		padding: 12px;
		gap: 10px;
		border-radius: 10px;
	}

	.mf-info__title {
		font-size: 12.5px;
	}

	.mf-info__subtitle {
		font-size: 11.5px;
	}

	.mf-info__art {
		display: none;
	}

	.mf-empty {
		min-height: 220px;
		padding: 28px 12px;
	}

	.mf-style4-wrap {
		padding: 0;
		border-radius: 0;
	}
}

/* @shiv.shankar - 20/11/2026 Update empty state */
.mf-empty-state {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        width: 100%;
        padding: 56px 24px;
        margin: 16px 0;
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        box-sizing: border-box;
    }

    .mf-empty-state__icon {
        width: 56px;
        height: 56px;
        margin-bottom: 16px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .mf-empty-state__icon svg {
        width: 28px;
        height: 28px;
        display: block;
    }

    .mf-empty-state__title {
        margin: 0 0 8px 0 !important;
        font-size: 17px;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.4;
    }

    .mf-empty-state__desc {
        margin: 0 !important;
        max-width: 380px;
        font-size: 14px;
        color: #64748b;
        line-height: 1.5;
    }

@media (max-width: 480px) {
	.mf-page__tools {
		flex-wrap: nowrap;
		justify-content: flex-end;
	}

	.mf-search {
		flex: 1 1 auto;
		width: auto;
		min-width: 0;
		max-width: none;
	}

	/* //@mitesh@04082026#MyFormsMobileSortMenu - sort sits left of search;
	   keep dropdown left-aligned so it opens into the viewport (rightward). */
	.mf-sort__menu {
		left: 0;
		right: auto;
	}

	.mf-form-card {
		grid-template-columns: 36px minmax(0, 1fr) auto;
		padding: 10px;
		column-gap: 8px;
	}

	.mf-form-card__icon {
		width: 36px;
		height: 36px;
	}

	/*  */

	.mf-empty {
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		text-align: center;
		padding: 48px 24px;
		margin: 16px 0;
		background: #ffffff;
		border: 1px dashed #cbd5e1;
		border-radius: 14px;
		box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
	}

	.mf-empty__icon {
		width: 56px;
		height: 56px;
		margin-bottom: 16px;
		border-radius: 50%;
		background: #f1f5f9;
		color: #64748b;
		display: inline-flex;
		align-items: center;
		justify-content: center;
	}

	.mf-empty__icon svg {
		width: 28px;
		height: 28px;
		display: block;
	}

	.mf-empty__title {
		margin: 0 0 6px 0;
		font-size: 16px;
		font-weight: 600;
		color: #0f172a;
		line-height: 1.4;
	}

	.mf-empty__desc {
		margin: 0;
		max-width: 380px;
		font-size: 13.5px;
		color: #64748b;
		line-height: 1.5;
	}
}
</style>

<div class="m-content mf-page-content">
	<?php $this->load->view("layout/flash_messages"); ?>
	<div class="mf-page">
		<div class="mf-page__header">
			<div>
				<h1 class="mf-page__title">My Forms</h1>
				<p class="mf-page__subtitle"></p>
			</div>
			<?php if ($dashboard_style != 4): ?>
				<div class="mf-page__tools">
					<?php
					$mfSortOptions = array(
						'name_asc' => 'A-Z — By form name',
						'name_desc' => 'Z-A — By form name',
						'created_asc' => 'Latest Created Asc',
						'created_desc' => 'Latest Created Desc',
					);
					$mfListSort = (isset($list_sort) && isset($mfSortOptions[$list_sort])) ? $list_sort : 'created_desc';
					$mfSortApplied = ($mfListSort !== 'created_desc');
					?>
					<div class="mf-sort" id="mfSort">
						<button type="button" class="mf-icon-btn<?= $mfSortApplied ? ' is-applied' : '' ?>" id="mfSortToggle" title="Sort" aria-haspopup="true" aria-expanded="false">
							<img src="<?= site_url(); ?>assets/image_used/sorting.svg" alt="Sort" style="width:16px;height:16px;" onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
							<i class="fa fa-sort-amount-desc" style="display:none;" aria-hidden="true"></i>
						</button>
						<div class="mf-sort__menu" role="menu">
							<?php foreach ($mfSortOptions as $mfSortKey => $mfSortLabel): ?>
								<button type="button" class="mf-sort__item<?= $mfListSort === $mfSortKey ? ' is-active' : '' ?>" data-sort="<?= $mfSortKey ?>" role="menuitem"><?= $mfSortLabel ?></button>
							<?php endforeach; ?>
						</div>
					</div>
					<a href="<?= site_url(); ?>admin/web/formviaform/main/scan-unique-number" class="mf-icon-btn" title="Scan unique number">
						<i class="fa fa-qrcode" aria-hidden="true"></i>
					</a>
					<span class="mf-tools__divider" aria-hidden="true"></span>
					<div class="mf-search">
						<i class="fa fa-search mf-search__icon" aria-hidden="true"></i>
						<input type="search" class="mf-search__input" placeholder="Search forms..." id="formFilter" autocomplete="off">
					</div>
				</div>
			<?php endif; ?>
		</div>

		<div class="mf-page__body<?= ($dashboard_style != 4 && empty($req_data)) ? ' is-empty' : '' ?>">
		<?php if ($dashboard_style == 4): ?>
			<div class="mf-style4-wrap">
				<div class="form-group mb-0">
					<select style="width: 100%;" class="form-control" id="redirectSelect" onchange="redirectSelect(this)">
						<option value="">Select Form</option>
						<?php foreach ($req_data as $key => $value) { ?>
							<option value="<?= $value['url'] ?>"><?= htmlspecialchars($value['fvf_main_form_name'], ENT_QUOTES, 'UTF-8'); ?></option>
						<?php } ?>
					</select>
				</div>
			</div>
		<?php else: ?>
			<?php
			//@mitesh@31072026#MyFormsNewUI - clipboard + pencil icon matching screenshot (stroke uses currentColor)
			$mfClipboardIcon = '<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14.5 3.5H15.5C16.6046 3.5 17.5 4.39543 17.5 5.5V16.5C17.5 17.6046 16.6046 18.5 15.5 18.5H8.5C7.39543 18.5 6.5 17.6046 6.5 16.5V5.5C6.5 4.39543 7.39543 3.5 8.5 3.5H9.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><rect x="9.5" y="1.75" width="5" height="3.5" rx="1" stroke="currentColor" stroke-width="1.6"/><path d="M9.25 9H14.75" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M9.25 12.25H13.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M14.2 14.1L19.35 8.95C19.95 8.35 20.85 8.35 21.45 8.95C22.05 9.55 22.05 10.45 21.45 11.05L16.3 16.2C16.05 16.45 15.7 16.6 15.35 16.65L13.55 16.95C13.25 17 13 16.75 13.05 16.45L13.35 14.65C13.4 14.3 13.55 13.95 13.8 13.7Z" stroke="currentColor" stroke-width="1.45" stroke-linejoin="round"/><path d="M18.35 9.95L20.05 11.65" stroke="currentColor" stroke-width="1.45" stroke-linecap="round"/></svg>';
			?>
			<div class="mf-stats">
				<div class="mf-stat-card mf-stat-card--total">
					<div class="mf-stat-card__icon mf-stat-card__icon--total"><?= $mfClipboardIcon ?></div>
					<div>
						<div class="mf-stat-card__label">Total Forms</div>
						<div class="mf-stat-card__value" id="mfTotalCount"><?= $totalCount; ?></div>
					</div>
				</div>
				<div class="mf-stat-card">
					<div class="mf-stat-card__icon mf-stat-card__icon--live"><?= $mfClipboardIcon ?></div>
					<div>
						<div class="mf-stat-card__label">Live Forms</div>
						<div class="mf-stat-card__value" id="mfLiveCount"><?= $liveCount; ?></div>
					</div>
				</div>
				<div class="mf-stat-card">
					<div class="mf-stat-card__icon mf-stat-card__icon--uat"><?= $mfClipboardIcon ?></div>
					<div>
						<div class="mf-stat-card__label" id="mfUatLabel"><?= htmlspecialchars($uatStatusText, ENT_QUOTES, 'UTF-8') ?></div>
						<div class="mf-stat-card__value" id="mfUatCount"><?= $uatCount; ?></div>
					</div>
				</div>
			</div>

			<div class="mf-list-panel">
				<div class="mf-list-panel__head">
					<h2 class="mf-list-panel__title"></h2>
					<div class="mf-legend">
						<span class="mf-legend__item"><span class="mf-legend__dot mf-legend__dot--live"></span> Live (Published)</span>
						<span class="mf-legend__item"><span class="mf-legend__dot mf-legend__dot--uat"></span> <span id="mfUatLegend"><?= htmlspecialchars($uatStatusText, ENT_QUOTES, 'UTF-8') ?></span></span>
					</div>
				</div>

				<div class="mf-form-list section-list-container question-list-container">
					<?php if (!empty($req_data)): ?>
						<?php $this->load->view('form_via_form/webaudit/main/formviaform_mainform_list', array('req_data' => $req_data, 'uat_status_text' => $uatStatusText)); ?>
					<?php else: ?>
						<!-- <div class="mf-empty">
							<img src="<?= site_url(); ?>assets/image_used/No_record_found.jpg" alt="No records found">
						</div> -->

						<!-- @shiv.shankar - 20/11/2026 Update empty state -->
						<div class="mf-empty-state" role="status" aria-live="polite">
							<div class="mf-empty-state__icon" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M9 12H15M9 16H13M17 21H7C5.89543 21 5 20.1046 5 19V5C5 3.89543 5.89543 3 7 3H12.5858C12.851 3 13.1054 3.10536 13.2929 3.29289L18.7071 8.70711C18.8946 8.89464 19 9.149 19 9.41421V19C19 20.1046 18.1046 21 17 21Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
									<path d="M13 3V8C13 8.55228 13.4477 9 14 9H19" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</div>
							<h4 class="mf-empty-state__title">No Data Found</h4>
							<p class="mf-empty-state__desc">There are currently no records available to display. Try adjusting your filters or check back later.</p>
						</div>
					<?php endif; ?>
				</div>

				<button class="loadMore btn btn-primary" style="display:none;" onclick="formList()" rel="<?= (int)$offset ?>"></button>

				<div class="mf-info">
					<div class="mf-info__left">
						<span class="mf-info__icon" aria-hidden="true">i</span>
						<div class="mf-info__text">
							<p class="mf-info__title" id="mfFooterTitle"><?= htmlspecialchars($footerTitle, ENT_QUOTES, 'UTF-8') ?></p>
							<p class="mf-info__subtitle" id="mfFooterSubtitle"><?= htmlspecialchars($footerSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
						</div>
					</div>
					<div class="mf-info__art" aria-hidden="true">
						<img src="<?= site_url(); ?>assets/image_used/my_forms/uat_info_illustration.svg" alt="">
					</div>
				</div>
			</div>
		<?php endif; ?>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script src="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.js"></script>
<?php $this->load->view('layout/cdn/datatable_pageloadmore'); ?>
<script type="text/javascript">
	$(document).ajaxStart(function () {
		$("#loading_ajax").hide();
	});

	var form_unique_number = '';
	<?php if (!empty($form_unique_number)) { ?>
		form_unique_number = <?= json_encode($form_unique_number) ?>;
	<?php } ?>

	<?php
	if (!isset($mfListSort)) {
		$mfListSort = (isset($list_sort) && in_array($list_sort, array('name_asc', 'name_desc', 'created_asc', 'created_desc'), true)) ? $list_sort : 'created_desc';
	}
	?>
	var defaultSort = 'created_desc';
	var currentSort = <?= json_encode($mfListSort) ?>;
	var lastSearchValue = '';
	var searchDebounceTimer = null;

	//@mitesh@30072026#FormListScrollVanish - Search resets list; scroll only appends load-more
	//@mitesh@31072026#MyFormsNewUI - sort also resets list
	//@mitesh@31072026#MyFormsAltTabRefresh - Only refetch when search text actually changes
	// (Alt+Tab was firing keyup on the search box and refreshing the list)
	function searchFilter(force) {
		var currentValue = $.trim($('#formFilter').val() || '');
		if (!force && currentValue === lastSearchValue) {
			return;
		}
		lastSearchValue = currentValue;
		$('.loadMore').attr('rel', 0);
		formList({ reset: true });
	}

	function scheduleSearchFilter() {
		clearTimeout(searchDebounceTimer);
		searchDebounceTimer = setTimeout(function () {
			searchFilter(false);
		}, 300);
	}

	let isLoading = false;
	let hasMoreData = <?= !empty($is_more_data) ? 'true' : 'false' ?>;
	let xhr;

	$(window).on('scroll', function () {
		if (isLoading || !hasMoreData) return;
		if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
			isLoading = true;
			formList({ reset: false });
		}
	});

	//@mitesh@31072026#MyFormsAltTabRefresh - use input event instead of keyup so Alt/Tab focus changes do not refresh
	$('#formFilter').on('input', function () {
		scheduleSearchFilter();
	});
	// Enter still searches immediately
	$('#formFilter').on('keydown', function (e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			clearTimeout(searchDebounceTimer);
			searchFilter(false);
		}
	});

	var mfNoRecordImage = <?= json_encode(site_url() . 'assets/image_used/No_record_found.jpg') ?>;

	function mfEmptyListHtml() {
		return '<div class="mf-empty"><img src="' + mfNoRecordImage + '" alt="No records found"></div>';
	}

	function setMyFormsEmptyState(isEmpty) {
		$('.mf-page__body').toggleClass('is-empty', !!isEmpty);
	}

	function updateFormCounts(counts) {
		if (!counts) return;
		$('#mfTotalCount').text(counts.total_count || 0);
		$('#mfLiveCount').text(counts.live_count || 0);
		$('#mfUatCount').text(counts.uat_count || 0);
		if (typeof counts.footer_title === 'string') {
			$('#mfFooterTitle').text(counts.footer_title);
		}
		if (typeof counts.footer_subtitle === 'string') {
			$('#mfFooterSubtitle').text(counts.footer_subtitle);
		}
	}

	function updateUatStatusText(text) {
		if (typeof text !== 'string' || text === '') {
			return;
		}
		$('#mfUatLabel, #mfUatLegend').text(text);
	}

	function formList(opts) {
		opts = opts || {};
		var reset = !!opts.reset;

		if (xhr && xhr.readyState !== 4) {
			xhr.abort();
		}
		var filter_search = $('#formFilter').val();
		var offset = $('.loadMore').attr('rel');

		//@mitesh@30072026#FormListScrollVanish - Never clear existing rows on infinite scroll.
		if (reset) {
			$(".section-list-container").html('');
			hasMoreData = true;
		} else {
			var offsetNum = parseInt(offset, 10);
			if ((!offsetNum || offsetNum === 0) && $(".section-list-container").children('.mf-form-card').length > 0) {
				isLoading = false;
				return;
			}
		}

		xhr = $.ajax({
			type: 'POST',
			url: site_url + 'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainListFilter',
			data: {
				offset: offset,
				filter_search: filter_search,
				form_unique_number: form_unique_number,
				theme: 'new',
				sort: currentSort
			},
			success: function (data) {
				try {
					data = (typeof data === 'string') ? JSON.parse(data) : data;
				} catch (e) {
					isLoading = false;
					return;
				}
				if (data && data.status) {
					setMyFormsEmptyState(false);
					if (reset) {
						$(".section-list-container").html(data.data || '');
					} else {
						$(".section-list-container").append(data.data);
					}
					if (typeof data.offset !== 'undefined' && data.offset !== null && data.offset !== '') {
						$('.loadMore').attr('rel', data.offset);
					}
					hasMoreData = !!data.is_more_data;
					updateFormCounts(data.form_counts);
					updateUatStatusText(data.uat_status_text);
					scheduleFormTitleMarqueeRefresh(document.querySelector('.section-list-container'));
					isLoading = false;
				} else {
					if (reset) {
						hasMoreData = false;
						$(".section-list-container").html(mfEmptyListHtml());
						setMyFormsEmptyState(true);
						updateFormCounts(data && data.form_counts ? data.form_counts : { total_count: 0, live_count: 0, uat_count: 0 });
						updateUatStatusText(data && data.uat_status_text);
					}
					isLoading = false;
				}
			},
			error: function (jqXHR, textStatus) {
				if (textStatus === 'abort') return;
				isLoading = false;
			}
		});
	}

	//@mitesh@01102026#MyFormsTitleMarquee - scroll only when the form name is wider than the row
	// One direction is 44% of the cycle. 36px/s keeps a long name readable.
	function formTitleMarqueeDuration(distance) {
		var travelShare = 0.44;
		var pixelsPerSecond = 36;
		var duration = (distance / pixelsPerSecond) / travelShare;
		return Math.max(28, duration).toFixed(1) + 's';
	}

	function refreshFormTitleMarquee(scope) {
		var root = scope || document;
		root.querySelectorAll('.mf-form-card__title').forEach(function (wrap) {
			var text = wrap.querySelector('.mf-form-card__title-text');
			if (!text) {
				return;
			}
			wrap.classList.remove('is-overflow');
			text.style.removeProperty('--marquee-distance');
			text.style.removeProperty('animation-duration');
			text.style.transform = '';
			var overflowPx = text.scrollWidth - wrap.clientWidth;
			if (overflowPx > 2) {
				var distance = Math.ceil(overflowPx) + 8;
				wrap.classList.add('is-overflow');
				text.style.setProperty('--marquee-distance', '-' + distance + 'px');
				text.style.setProperty('animation-duration', formTitleMarqueeDuration(distance));
			}
		});
	}

	function scheduleFormTitleMarqueeRefresh(scope) {
		refreshFormTitleMarquee(scope);
		requestAnimationFrame(function () {
			refreshFormTitleMarquee(scope);
		});
	}

	var formTitleMarqueeResizeTimer;
	$(window).on('resize', function () {
		clearTimeout(formTitleMarqueeResizeTimer);
		formTitleMarqueeResizeTimer = setTimeout(function () {
			scheduleFormTitleMarqueeRefresh();
		}, 150);
	});
	$(function () {
		scheduleFormTitleMarqueeRefresh();
	});

	//@mitesh@31072026#MyFormsNewUI - sort dropdown
	$('#mfSortToggle').on('click', function (e) {
		e.stopPropagation();
		$('#mfSort').toggleClass('is-open');
		$(this).attr('aria-expanded', $('#mfSort').hasClass('is-open') ? 'true' : 'false');
	});
	$(document).on('click', function () {
		$('#mfSort').removeClass('is-open');
		$('#mfSortToggle').attr('aria-expanded', 'false');
	});
	$('#mfSort').on('click', function (e) {
		e.stopPropagation();
	});
	function syncSortAppliedState() {
		$('#mfSortToggle').toggleClass('is-applied', currentSort !== defaultSort);
		$('.mf-sort__item').removeClass('is-active');
		$('.mf-sort__item').filter(function () {
			return $(this).data('sort') === currentSort;
		}).addClass('is-active');
	}

	function syncSortQuery() {
		var params = new URLSearchParams(window.location.search);
		if (currentSort && currentSort !== defaultSort) {
			params.set('sort', currentSort);
		} else {
			params.delete('sort');
		}
		var query = params.toString();
		window.history.replaceState(null, '', window.location.pathname + (query ? '?' + query : '') + window.location.hash);
	}

	$('.mf-sort__item').on('click', function () {
		var sort = $(this).data('sort');
		currentSort = sort;
		syncSortAppliedState();
		syncSortQuery();
		$('#mfSort').removeClass('is-open');
		$('#mfSortToggle').attr('aria-expanded', 'false');
		$('.loadMore').attr('rel', 0);
		formList({ reset: true });
	});
</script>
<script>
	$('#redirectSelect').select2();
	function redirectSelect(thiselement) {
		var selectedValue = $(thiselement).val();
		var target = $(thiselement).attr('target');
		if (selectedValue) {
			if (target == '_blank') {
				window.open(selectedValue, '_blank');
			} else {
				window.location.href = selectedValue;
			}
		}
	}
</script>
