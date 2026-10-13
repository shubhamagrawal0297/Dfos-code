<?php
//@kiran@27072026#mobileOtpLogin - Custom country picker; listing always from api/v1/auth/otp/country-codes
?>
<script type="text/javascript">
(function (window, document) {
	'use strict';

	if (window.DfosCountryCodePicker) {
		return;
	}

	function closeAllPickers(exceptRoot) {
		document.querySelectorAll('.country-code-picker.is-open').forEach(function (picker) {
			if (exceptRoot && picker === exceptRoot) {
				return;
			}
			picker.classList.remove('is-open');
			var trigger = picker.querySelector('.country-code-trigger');
			var menu = picker.querySelector('.country-code-menu');
			if (trigger) {
				trigger.setAttribute('aria-expanded', 'false');
			}
			if (menu) {
				menu.hidden = true;
			}
		});
	}

	if (!window.__dfosCountryPickerDocBound) {
		window.__dfosCountryPickerDocBound = true;
		document.addEventListener('click', function (event) {
			if (!event.target.closest('.country-code-picker')) {
				closeAllPickers(null);
			}
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeAllPickers(null);
			}
		});
	}

	window.DfosCountryCodePicker = {
		init: function (config) {
			var root = typeof config.root === 'string'
				? document.querySelector(config.root)
				: config.root;
			if (!root) {
				return null;
			}

			var apiUrl = config.apiUrl || '';
			var input = root.querySelector(config.inputSelector || 'input[type="hidden"]');
			var trigger = root.querySelector('.country-code-trigger');
			var flagImg = root.querySelector('.country-flag-img, .profile-country-flag-img');
			var codeText = root.querySelector('.country-code-text');
			var menu = root.querySelector('.country-code-menu');
			var countries = [];
			var loaded = false;
			var onChange = typeof config.onChange === 'function' ? config.onChange : null;
			var preferred = config.selected || (input ? input.value : '') || '';

			if (!input || !trigger || !menu || !apiUrl) {
				return null;
			}

			function getValue() {
				return input.value;
			}

			function setLoading(isLoading) {
				trigger.disabled = !!isLoading;
				root.classList.toggle('is-loading', !!isLoading);
				if (isLoading && codeText && !codeText.textContent) {
					codeText.textContent = '…';
				}
			}

			function setValue(code, silent) {
				var match = null;
				for (var i = 0; i < countries.length; i++) {
					if (countries[i].code === code) {
						match = countries[i];
						break;
					}
				}
				if (!match && countries.length) {
					match = countries[0];
				}
				if (!match) {
					return;
				}

				input.value = match.code;
				if (codeText) {
					codeText.textContent = match.label || match.code;
				}
				if (flagImg) {
					if (match.flag_url) {
						flagImg.src = match.flag_url;
						flagImg.style.visibility = 'visible';
					} else {
						flagImg.removeAttribute('src');
						flagImg.style.visibility = 'hidden';
					}
					flagImg.alt = match.name || 'Flag';
				}

				menu.querySelectorAll('[role="option"]').forEach(function (option) {
					var selected = option.getAttribute('data-code') === match.code;
					option.classList.toggle('is-selected', selected);
					option.setAttribute('aria-selected', selected ? 'true' : 'false');
				});

				if (!silent && onChange) {
					onChange(match.code, match);
				}
			}

			function renderMenu() {
				menu.innerHTML = '';
				countries.forEach(function (item) {
					var li = document.createElement('li');
					li.setAttribute('role', 'option');
					li.setAttribute('data-code', item.code);
					li.setAttribute('data-flag-url', item.flag_url || '');
					li.setAttribute('data-name', item.name || '');
					li.className = 'country-code-option';
					li.tabIndex = -1;

					var img = document.createElement('img');
					img.className = 'country-flag-img';
					img.alt = '';
					img.width = 22;
					img.height = 16;
					if (item.flag_url) {
						img.src = item.flag_url;
					} else {
						img.style.visibility = 'hidden';
					}

					var span = document.createElement('span');
					span.className = 'country-code-option-label';
					span.textContent = item.label || item.code;

					li.appendChild(img);
					li.appendChild(span);
					li.addEventListener('click', function (event) {
						event.preventDefault();
						setValue(item.code, false);
						closeAllPickers(null);
						trigger.focus();
					});
					menu.appendChild(li);
				});
			}

			function setCountries(list, keep, apiDefault) {
				countries = Array.isArray(list) ? list.map(function (item) {
					return {
						code: item.code,
						name: item.name || '',
						label: item.label || item.code,
						flag_url: item.flag_url || ''
					};
				}).filter(function (item) {
					return !!item.code;
				}) : [];

				renderMenu();

				var next = keep || apiDefault || '';
				if (next) {
					var exists = countries.some(function (item) { return item.code === next; });
					if (!exists) {
						next = apiDefault || (countries[0] ? countries[0].code : '');
					}
				} else if (countries[0]) {
					next = countries[0].code;
				}

				if (next) {
					setValue(next, true);
				}

				loaded = countries.length > 0;
				setLoading(false);
				trigger.disabled = !loaded;
			}

			function openMenu() {
				if (!loaded) {
					return;
				}
				closeAllPickers(root);
				root.classList.add('is-open');
				trigger.setAttribute('aria-expanded', 'true');
				menu.hidden = false;
			}

			function toggleMenu() {
				if (!loaded) {
					return;
				}
				if (root.classList.contains('is-open')) {
					closeAllPickers(null);
				} else {
					openMenu();
				}
			}

			trigger.addEventListener('click', function (event) {
				event.preventDefault();
				event.stopPropagation();
				toggleMenu();
			});

			// No hardcoded listing — wait for country-codes API.
			input.value = preferred || '';
			if (codeText) {
				codeText.textContent = preferred || '';
			}
			if (flagImg) {
				flagImg.removeAttribute('src');
				flagImg.style.visibility = 'hidden';
				flagImg.alt = '';
			}
			menu.innerHTML = '';
			setLoading(true);

			fetch(apiUrl, {
				method: 'GET',
				headers: { 'Accept': 'application/json' }
			})
				.then(function (res) { return res.json(); })
				.then(function (payload) {
					if (!payload || payload.status !== 'success' || !payload.Root || !payload.Root.country_codes) {
						setLoading(false);
						trigger.disabled = true;
						return;
					}
					var apiDefault = payload.Root.default || '';
					var keep = preferred || apiDefault;
					setCountries(payload.Root.country_codes, keep, apiDefault);
					if (onChange && getValue()) {
						onChange(getValue(), countries.find(function (c) { return c.code === getValue(); }) || null);
					}
				})
				.catch(function () {
					setLoading(false);
					trigger.disabled = true;
					countries = [];
					menu.innerHTML = '';
				});

			return {
				getValue: getValue,
				setValue: function (code) { setValue(code, false); },
				get element() { return input; }
			};
		}
	};
})(window, document);
</script>
