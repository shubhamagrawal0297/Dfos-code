<?php
//@mitesh@31072026#MyFormsNewUI - Scan unique number screen UI refresh (business logic unchanged)
$this->load->view("layout/header");
?>
<style>
/* @mitesh@31072026#MyFormsNewUI - Scan Unique Number */
.mf-scan-page {
	--mf-blue: #2563EB;
	--mf-blue-soft: #EFF6FF;
	--mf-text: #111827;
	--mf-muted: #6B7280;
	--mf-border: #E5E7EB;
	padding: 8px 4px 28px;
	width: 100%;
	max-width: none;
}
.mf-scan-page__header {
	display: flex;
	align-items: flex-start;
	justify-content: space-between;
	gap: 16px;
	flex-wrap: wrap;
	margin-bottom: 18px;
}
.mf-scan-page__title {
	margin: 0;
	font-size: 28px;
	font-weight: 700;
	color: var(--mf-text);
	letter-spacing: -0.02em;
	line-height: 1.2;
}
.mf-scan-page__subtitle {
	margin: 6px 0 0;
	font-size: 14px;
	color: var(--mf-muted);
}
.mf-scan-back {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	height: 40px;
	padding: 0 14px;
	border-radius: 10px;
	border: 1px solid var(--mf-border);
	background: #fff;
	color: #374151;
	font-size: 14px;
	font-weight: 500;
	cursor: pointer;
	box-shadow: 0 1px 2px rgba(0,0,0,.04);
	text-decoration: none;
}
.mf-scan-back:hover {
	background: #F9FAFB;
	border-color: #D1D5DB;
	color: var(--mf-text);
	text-decoration: none;
}
.mf-scan-card {
	background: #fff;
	border: 1px solid var(--mf-border);
	border-radius: 16px;
	padding: 28px 24px 22px;
	box-shadow: 0 1px 2px rgba(0,0,0,.03);
}
.mf-scan-card__intro {
	display: flex;
	align-items: flex-start;
	gap: 16px;
	margin-bottom: 20px;
}
.mf-scan-card__visual {
	width: 64px;
	height: 64px;
	border-radius: 16px;
	background: var(--mf-blue-soft);
	color: var(--mf-blue);
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 28px;
	flex-shrink: 0;
	margin-bottom: 0;
}
.mf-scan-card__copy {
	min-width: 0;
	flex: 1;
}
.mf-scan-card__heading {
	margin: 0 0 6px;
	font-size: 18px;
	font-weight: 700;
	color: var(--mf-text);
}
.mf-scan-card__help {
	margin: 0;
	font-size: 13.5px;
	color: var(--mf-muted);
	line-height: 1.45;
}
.mf-scan-label {
	display: block;
	font-size: 13px;
	font-weight: 600;
	color: #374151;
	margin-bottom: 8px;
}
.mf-scan-input-wrap {
	position: relative;
	margin-bottom: 20px;
}
.mf-scan-input-wrap .fa {
	position: absolute;
	left: 14px;
	top: 50%;
	transform: translateY(-50%);
	color: #9CA3AF;
	font-size: 15px;
	pointer-events: none;
}
.mf-scan-input {
	width: 100%;
	height: 48px;
	border: 1px solid var(--mf-border);
	border-radius: 12px;
	padding: 0 14px 0 40px;
	font-size: 15px;
	color: var(--mf-text);
	background: #fff;
	outline: none;
	box-shadow: 0 1px 2px rgba(0,0,0,.04);
}
.mf-scan-input:focus {
	border-color: #93C5FD;
	box-shadow: 0 0 0 3px rgba(37,99,235,.12);
}
.mf-scan-actions {
	display: flex;
	align-items: center;
	gap: 10px;
	flex-wrap: wrap;
}
.mf-scan-btn {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	height: 42px;
	padding: 0 18px;
	border-radius: 10px;
	font-size: 14px;
	font-weight: 600;
	cursor: pointer;
	border: 1px solid transparent;
	transition: background .15s ease, border-color .15s ease, box-shadow .15s ease;
}
.mf-scan-btn--primary {
	background: var(--mf-blue);
	color: #fff;
	box-shadow: 0 1px 2px rgba(37,99,235,.25);
}
.mf-scan-btn--primary:hover {
	background: #1D4ED8;
	color: #fff;
}
.mf-scan-btn--secondary {
	background: #fff;
	border-color: var(--mf-border);
	color: #374151;
	text-decoration: none;
}
.mf-scan-btn--secondary:hover {
	background: #F9FAFB;
	border-color: #D1D5DB;
	color: var(--mf-text);
	text-decoration: none;
}
@media (max-width: 640px) {
	.mf-scan-page__title { font-size: 24px; }
	.mf-scan-card { padding: 22px 16px 18px; }
	.mf-scan-card__intro { gap: 12px; }
	.mf-scan-card__visual { width: 52px; height: 52px; font-size: 22px; border-radius: 14px; }
	.mf-scan-actions { width: 100%; }
	.mf-scan-btn { flex: 1; }
}
</style>

<div class="m-content">
	<div class="mf-scan-page">
		<div class="mf-scan-page__header">
			<div>
				<h1 class="mf-scan-page__title">Checksheet Unique Number</h1>
				<p class="mf-scan-page__subtitle">Scan or enter a unique number to open the matching form.</p>
			</div>
			<a href="<?= site_url('admin/web/formviaform/main/formlist'); ?>" class="mf-scan-back">
				<i class="fa fa-arrow-left" aria-hidden="true"></i> Back
			</a>
		</div>

		<?php $this->load->view("layout/flash_messages"); ?>

		<div class="mf-scan-card">
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url('admin/web/formviaform/main/scan-unique-number-submit'); ?>">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

				<label for="form_unique_number" class="mf-scan-label">Enter Checksheet Unique Number</label>
				<div class="mf-scan-input-wrap">
					<i class="fa fa-barcode" aria-hidden="true"></i>
					<input
						type="text"
						name="form_unique_number"
						value=""
						id="form_unique_number"
						class="mf-scan-input form-control"
						autofocus
						required
						placeholder="Scan or type unique number"
						autocomplete="off">
				</div>

				<div class="mf-scan-actions">
					<button type="Submit" class="mf-scan-btn mf-scan-btn--primary">Submit</button>
					<a href="<?= site_url('admin/web/formviaform/main/formlist'); ?>" class="mf-scan-btn mf-scan-btn--secondary">Cancel</a>
				</div>
			</form>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view('form_via_form/webaudit/main/formviaform_ifblock_status_apicall'); ?>
