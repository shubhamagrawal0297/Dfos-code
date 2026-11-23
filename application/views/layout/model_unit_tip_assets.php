<style>
.model-head-label { white-space: normal; }
.model-info {
	position: relative;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 18px;
	height: 18px;
	margin-left: 4px;
	padding: 0;
	border: 0;
	background: transparent;
	vertical-align: middle;
	cursor: help;
}
.model-info img { width: 16px; height: 16px; display: block; }
.model-info-tip { display: none; }
#model-info-float {
	position: fixed;
	z-index: 20000;
	max-width: 220px;
	padding: 6px 8px;
	border-radius: 6px;
	background: #1f2937;
	color: #fff;
	font-size: 12px;
	line-height: 1.4;
	pointer-events: none;
}
.model-plan-table th { white-space: nowrap; word-break: normal; }
.model-col-sku { min-width: 200px; }
.model-col-weight { min-width: 168px; }
.model-col-ict { min-width: 196px; }
.model-col-status { min-width: 156px; }
.model-col-sr { min-width: 96px; }
.model-sr { display: inline-flex; align-items: center; gap: 10px; }
.model-plan-table .rowCheckbox { transform: none; width: 16px; height: 16px; margin: 0; }
.model-status-cell { display: flex; align-items: center; flex-wrap: nowrap; gap: 8px; }
#sample_2_wrapper { overflow-x: auto; }
#sample_2.model-plan-table { min-width: 1080px; }
.model-unit-note { display: block; margin-top: 4px; font-size: 12px; color: #7e8299; }
</style>
<div id="model-info-float" hidden></div>
<script>
(function () {
	var tip = document.getElementById('model-info-float');
	if (!tip) {
		return;
	}
	function place(button) {
		var rect = button.getBoundingClientRect();
		tip.textContent = button.getAttribute('data-tip') || '';
		tip.hidden = false;
		var left = rect.left;
		var top = rect.bottom + 6;
		if (left + 220 > window.innerWidth) {
			left = window.innerWidth - 228;
		}
		tip.style.left = left + 'px';
		tip.style.top = top + 'px';
	}
	function hide() {
		tip.hidden = true;
	}
	document.addEventListener('mouseover', function (event) {
		var button = event.target.closest ? event.target.closest('.model-info') : null;
		if (!button) {
			return;
		}
		place(button);
	});
	document.addEventListener('focusin', function (event) {
		if (!event.target.classList || !event.target.classList.contains('model-info')) {
			return;
		}
		place(event.target);
	});
	document.addEventListener('mouseout', function (event) {
		var button = event.target.closest ? event.target.closest('.model-info') : null;
		if (!button) {
			return;
		}
		hide();
	});
	document.addEventListener('focusout', hide);
	window.addEventListener('scroll', hide, true);
})();
</script>
