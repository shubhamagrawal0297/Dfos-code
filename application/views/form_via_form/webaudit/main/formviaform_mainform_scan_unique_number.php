<?php
//@mitesh@31072026#MyFormsNewUI - Scan unique number screen UI refresh (business logic unchanged)
$this->load->view("layout/header");
?>
<style>
/* @mitesh@01102026#ScanUniqueActivityShell - one white block, same gutters as the Activity page */
.m-body .m-content.mf-scan-page-content {
	padding: 24px 24px 20px;
}
.mf-scan-page {
	--mf-blue: #2563EB;
	--mf-text: #111827;
	--mf-border: #E5E7EB;
	--mf-gutter-x: 32px;
	background: #ffffff;
	border-radius: 12px;
	box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
	margin-bottom: 0;
	width: 100%;
	max-width: none;
}
.mf-scan-page__header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 20px;
	flex-wrap: wrap;
	padding: 32px var(--mf-gutter-x) 22px;
	border-bottom: 1px solid #E9EAEC;
}
.mf-scan-page__title {
	margin: 0 0 4px;
	font-size: 22px;
	font-weight: 700;
	color: #1E293B;
	letter-spacing: -0.02em;
	line-height: 1.25;
}
.mf-scan-page__subtitle {
	margin: 0;
	font-size: 13px;
	font-weight: 400;
	color: #64748B;
	line-height: 1.45;
}
.mf-scan-back {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	height: 36px;
	padding: 0 14px;
	border-radius: 9px;
	border: 1px solid var(--mf-border);
	background: #fff;
	color: #374151;
	font-size: 13px;
	font-weight: 600;
	cursor: pointer;
	text-decoration: none;
	flex-shrink: 0;
}
.mf-scan-back:hover {
	background: #F9FAFB;
	border-color: #D1D5DB;
	color: #111827;
	text-decoration: none;
}
.mf-scan-page__body {
	padding: 28px var(--mf-gutter-x) 32px;
}
.mf-scan-page__body .m-form {
	margin: 0;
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
	z-index: 1;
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
	box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
}
.mf-scan-input:focus {
	border-color: #93C5FD;
	box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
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
	box-shadow: 0 1px 2px rgba(37, 99, 235, 0.25);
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
	color: #111827;
	text-decoration: none;
}
@media (max-width: 767px) {
	.m-body .m-content.mf-scan-page-content {
		padding: 16px 12px 16px;
	}
	.mf-scan-page {
		--mf-gutter-x: 16px;
	}
	.mf-scan-page__header {
		flex-direction: column;
		align-items: stretch;
		gap: 12px;
		padding: 20px var(--mf-gutter-x) 16px;
	}
	.mf-scan-page__title {
		font-size: 20px;
	}
	.mf-scan-back {
		align-self: flex-start;
	}
	.mf-scan-page__body {
		padding: 16px var(--mf-gutter-x) 20px;
	}
	.mf-scan-actions {
		width: 100%;
	}
	.mf-scan-btn {
		flex: 1;
	}
}
</style>

<div class="m-content mf-scan-page-content">
	<?php $this->load->view("layout/flash_messages"); ?>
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

		<div class="mf-scan-page__body">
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
