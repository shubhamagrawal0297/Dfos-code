<style>
	#sample_2_wrapper {
		overflow-x: auto;
	}
	.model-plan-table#sample_2 {
		min-width: 1080px;
	}
	.model-plan-table > thead > tr > th {
		word-break: normal !important;
		overflow-wrap: normal !important;
		white-space: nowrap;
		vertical-align: middle;
	}
	.model-head-label {
		white-space: nowrap;
	}
	.model-info {
		position: relative;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 22px;
		height: 22px;
		margin-left: 4px;
		padding: 0;
		border: 0;
		background: transparent;
		vertical-align: middle;
		cursor: pointer;
	}
	.model-info img {
		display: block;
		width: 16px;
		height: 16px;
	}
	.model-info-tip {
		display: none;
	}
	.model-unit-note {
		display: block;
		margin-top: 4px;
		color: #7e8299;
		font-size: 12px;
		line-height: 1.35;
		white-space: normal;
	}
	.model-plan-table .model-col-sku {
		min-width: 200px !important;
		width: 210px !important;
		max-width: none !important;
	}
	.model-plan-table .model-col-weight {
		min-width: 168px !important;
		width: 176px !important;
		max-width: none !important;
	}
	.model-plan-table .model-col-ict {
		min-width: 196px !important;
		width: 210px !important;
		max-width: none !important;
	}
	.model-plan-table .model-col-status {
		min-width: 156px !important;
		width: 156px !important;
	}
	.model-plan-table .model-col-sr {
		min-width: 96px !important;
		width: 96px !important;
	}
	.model-sr {
		display: inline-flex;
		align-items: center;
		gap: 10px;
		white-space: nowrap;
	}
	.model-plan-table .rowCheckbox {
		transform: none !important;
		width: 16px;
		height: 16px;
		margin: 0 !important;
		flex: 0 0 16px;
	}
	.model-status-cell {
		display: flex;
		align-items: center;
		gap: 8px;
		white-space: nowrap;
	}
	#model-info-float {
		display: none;
		position: fixed;
		z-index: 2000;
		max-width: 240px;
		padding: 6px 10px;
		border-radius: 6px;
		background: #1f2430;
		color: #fff;
		font-size: 12px;
		font-weight: 500;
		line-height: 1.35;
		white-space: nowrap;
		pointer-events: none;
	}
	@media (max-width: 767px) {
		.model-unit-note {
			font-size: 12px;
		}
		#model-info-float {
			white-space: normal;
		}
	}
</style>
<script>
	$(document).on('mouseenter focus', '.model-info', function () {
		var tipText = $(this).attr('data-tip') || '';
		var $tip = $('#model-info-float');
		if (!$tip.length) {
			$tip = $('<div id="model-info-float" role="tooltip"></div>').appendTo('body');
		}
		var rect = this.getBoundingClientRect();
		var left = rect.left + (rect.width / 2);
		$tip.text(tipText).css({
			display: 'block',
			top: (rect.bottom + 8) + 'px',
			left: left + 'px',
			transform: 'translateX(-50%)'
		});
	});
	$(document).on('mouseleave blur', '.model-info', function () {
		$('#model-info-float').hide();
	});
</script>
