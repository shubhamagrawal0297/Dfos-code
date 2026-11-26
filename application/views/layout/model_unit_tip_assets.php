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
	cursor: pointer;
}
.model-info img { width: 16px; height: 16px; display: block; opacity: 0.75; transition: opacity 0.15s ease, transform 0.15s ease; }
.model-info:hover img, .model-info:focus img { opacity: 1; transform: scale(1.1); }
.model-info-tip { display: none; }
#model-info-float {
	position: fixed;
	z-index: 20000;
	max-width: 260px;
	padding: 6px 10px;
	border-radius: 6px;
	background: #1f2937;
	color: #fff;
	font-size: 12px;
	line-height: 1.4;
	pointer-events: none;
	box-shadow: 0 4px 14px rgba(0,0,0,0.25);
}
.model-plan-table th { white-space: nowrap; word-break: normal; }
.model-col-sku { min-width: 155px; }
.model-col-weight { min-width: 150px; }
.model-col-ict { min-width: 170px; }
.model-col-status { min-width: 156px; }
.model-col-sr { min-width: 96px; }
.model-sr { display: inline-flex; align-items: center; gap: 10px; white-space: nowrap; }
.model-plan-table .rowCheckbox { transform: none; width: 16px; height: 16px; margin: 0; cursor: pointer; accent-color: #5570F1; }
.model-status-cell { display: flex; align-items: center; flex-wrap: nowrap; gap: 8px; white-space: nowrap; }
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
	var activeBtn = null;
	function place(button) {
		var rect = button.getBoundingClientRect();
		tip.textContent = button.getAttribute('data-tip') || '';
		tip.hidden = false;
		activeBtn = button;
		var left = rect.left;
		var top = rect.bottom + 6;
		if (left + 260 > window.innerWidth) {
			left = Math.max(10, window.innerWidth - 270);
		}
		if (top + 45 > window.innerHeight) {
			top = Math.max(8, rect.top - 36);
		}
		tip.style.left = left + 'px';
		tip.style.top = top + 'px';
	}
	function hide() {
		tip.hidden = true;
		activeBtn = null;
	}
	document.addEventListener('mouseover', function (event) {
		var button = event.target.closest ? event.target.closest('.model-info') : null;
		if (!button) {
			return;
		}
		place(button);
	});
	document.addEventListener('focusin', function (event) {
		var button = event.target.closest ? event.target.closest('.model-info') : null;
		if (!button) {
			return;
		}
		place(button);
	});
	document.addEventListener('mouseout', function (event) {
		var button = event.target.closest ? event.target.closest('.model-info') : null;
		if (!button) {
			return;
		}
		hide();
	});
	document.addEventListener('focusout', function (event) {
		var button = event.target.closest ? event.target.closest('.model-info') : null;
		if (button) {
			hide();
		}
	});
	document.addEventListener('click', function (event) {
		var button = event.target.closest ? event.target.closest('.model-info') : null;
		if (button) {
			event.preventDefault();
			event.stopPropagation();
			if (!tip.hidden && activeBtn === button) {
				hide();
			} else {
				place(button);
			}
			return;
		}
		hide();
	});
	window.addEventListener('scroll', hide, true);
})();
</script>
