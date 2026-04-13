console.log('assets/js/script.js loaded');
document.addEventListener('DOMContentLoaded', function() {
	const form = document.getElementById('registrationForm');

	// Toggle 'Lainnya' reason text
	const reasonOtherCheckbox = document.getElementById('reason_other');
	const reasonOtherText = document.getElementById('reason_other_text');
	if (reasonOtherCheckbox && reasonOtherText) {
		reasonOtherCheckbox.addEventListener('change', function() {
			reasonOtherText.disabled = !this.checked;
			if (!this.checked) reasonOtherText.value = '';
			if (this.checked) reasonOtherText.focus();
		});
	}

	// Toggle previous club text when relevant
	const expClubRadio = document.getElementById('exp_club');
	const expClubText = document.getElementById('exp_club_text');
	if (expClubRadio && expClubText) {
		document.querySelectorAll('input[name="experience"]').forEach(radio => {
			radio.addEventListener('change', function() {
				expClubText.disabled = !expClubRadio.checked;
				if (!expClubRadio.checked) expClubText.value = '';
				if (expClubRadio.checked) expClubText.focus();
			});
		});
	}

	// Form step navigation (in case footer script not loaded yet)
	document.querySelectorAll('.next-section').forEach(button => {
		button.addEventListener('click', function() {
			const next = this.getAttribute('data-next');
			showSection(next);
			if (next === '4') populateSummary();
		});
	});
	document.querySelectorAll('.prev-section').forEach(button => {
		button.addEventListener('click', function() { showSection(this.getAttribute('data-prev')); });
	});

	function showSection(sectionNumber) {
		document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
		const target = document.getElementById('section' + sectionNumber);
		if (target) target.classList.add('active');
		document.querySelectorAll('.progress-step').forEach((step, index) => {
			step.classList.toggle('active', index < sectionNumber);
		});
		target.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	// Populate summary on review
	function populateSummary() {
		const get = id => (document.getElementById(id) ? document.getElementById(id).value : '');
		const fullName = get('fullName');
		const birthPlace = get('birthPlace');
		const birthDate = get('birthDate');
		const address = get('address');
		const school = get('school');
		const phone = get('phone');
		const email = get('email');
		const emergency = get('emergencyContact');

		document.getElementById('summaryFullName').textContent = fullName || '-';
		document.getElementById('summaryBirth').textContent = (birthPlace || '-') + ' / ' + (birthDate || '-');
		document.getElementById('summaryAddress').textContent = address || '-';
		document.getElementById('summarySchool').textContent = school || '-';
		document.getElementById('summaryPhone').textContent = phone || '-';
		document.getElementById('summaryEmail').textContent = email || '-';
		document.getElementById('summaryEmergency').textContent = emergency || '-';

		// Age calculation
		const ageEl = document.getElementById('summaryAge');
		if (birthDate && ageEl) {
			const dob = new Date(birthDate);
			const diff = Date.now() - dob.getTime();
			const age = Math.floor(diff / (1000 * 60 * 60 * 24 * 365.25));
			ageEl.textContent = isFinite(age) ? age : '-';
		}
	}

	// Validation for grouped requirements and submission
	if (form) {
		form.addEventListener('submit', function(e) {
			clearAlerts();
			const errors = [];

			// Validate grouped required checkbox sets
			document.querySelectorAll('[data-required]').forEach(container => {
				const key = container.getAttribute('data-required');
				if (key === 'positions') {
					const checked = container.querySelectorAll('input[name="position[]"]:checked').length;
					if (!checked) errors.push('Pilih minimal 1 posisi.');
				}
				if (key === 'reasons') {
					const checked = container.querySelectorAll('input[name="reason[]"]:checked').length;
					if (!checked) errors.push('Pilih minimal 1 alasan bergabung.');
					// if 'Lainnya' checked, ensure text provided
					const other = document.getElementById('reason_other');
					if (other && other.checked) {
						const txt = document.getElementById('reason_other_text').value.trim();
						if (!txt) errors.push('Sebutkan alasan lainnya.');
					}
				}
			});

			// If experience club selected, ensure text
			const expClub = document.getElementById('exp_club');
			if (expClub && expClub.checked) {
				const txt = document.getElementById('exp_club_text').value.trim();
				if (!txt) errors.push('Sebutkan nama club sebelumnya.');
			}

			// Confirm checkbox must be checked
			const confirm = document.getElementById('confirmData');
			if (!confirm || !confirm.checked) errors.push('Anda harus menyetujui pernyataan pada form.');

			// Use HTML5 validity for single fields
			if (!form.checkValidity()) {
				errors.push('Isi semua field wajib dengan format yang benar.');
			}

			if (errors.length) {
				e.preventDefault();
				showFormAlert(errors.join('<br>'));
				// navigate to first section containing error
				if (errors[0].toLowerCase().includes('posisi') || errors[0].toLowerCase().includes('alasan')) showSection(1);
				else if (errors[0].toLowerCase().includes('pernyataan')) showSection(4);
				else showSection(1);
				return false;
			}
		});
	}

	function showFormAlert(html) {
		const existing = document.getElementById('formAlert');
		if (existing) existing.remove();
		const alert = document.createElement('div');
		alert.id = 'formAlert';
		alert.className = 'alert alert-danger alert-validation';
		alert.innerHTML = '<strong>Periksa form:</strong><br>' + html;
		const cardBody = document.querySelector('.card-body');
		if (cardBody) cardBody.prepend(alert);
		window.scrollTo({ top: 0, behavior: 'smooth' });
	}

	function clearAlerts() {
		const existing = document.getElementById('formAlert');
		if (existing) existing.remove();
	}
});

// Admin page helpers (search clear, tooltips)
document.addEventListener('DOMContentLoaded', function() {
	const clearBtn = document.getElementById('clearSearch');
	if (clearBtn) {
		clearBtn.addEventListener('click', function() {
			const input = document.getElementById('searchInput');
			if (input) input.value = '';
			// submit the form to refresh list
			clearBtn.closest('form').submit();
		});
	}

	// Initialize bootstrap tooltips if available
	try {
		var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
		tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });
	} catch (e) {
		// bootstrap not available or already initialized
	}
    
	// Initialize simple entrance animations: add .show after short delay
	// For each .animate element, read data-anim and data-delay and add classes after delay
	document.querySelectorAll('.animate').forEach(function(el) {
		var anim = el.getAttribute('data-anim') || 'fadeInUp';
		var delay = parseInt(el.getAttribute('data-delay') || '120', 10);
		setTimeout(function() {
			el.classList.add(anim);
			// trigger visibility
			el.classList.add('show');
		}, delay);
	});
});

