import './bootstrap';
import 'flatpickr/dist/flatpickr.min.css';

const birthDateInput = document.getElementById('c_birthdate');
const schoolInput = document.getElementById('c_school');
const graduationYearInput = document.getElementById('c_graduation_year');

if (graduationYearInput) {
	graduationYearInput.addEventListener('input', () => {
		graduationYearInput.value = graduationYearInput.value.replace(/\D/g, '').slice(0, 4);
	});
}

if (schoolInput) {
	const uppercaseSchoolName = () => {
		schoolInput.value = schoolInput.value.toLocaleUpperCase('id-ID');
	};
	schoolInput.addEventListener('input', uppercaseSchoolName);
	if (schoolInput.form) schoolInput.form.addEventListener('submit', uppercaseSchoolName);
}

if (birthDateInput) {
	Promise.all([
		import('flatpickr'),
	]).then(([flatpickrModule]) => {
		const flatpickr = flatpickrModule.default;
		flatpickr(birthDateInput, {
			altInput: true,
			altFormat: 'd-m-Y',
			dateFormat: 'Y-m-d',
			maxDate: 'today',
			disableMobile: true,
			allowInput: false,
			onChange: () => birthDateInput.dispatchEvent(new Event('input', { bubbles: true })),
		});
	});
}
