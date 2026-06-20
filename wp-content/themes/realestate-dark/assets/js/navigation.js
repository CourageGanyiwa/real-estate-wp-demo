document.addEventListener('DOMContentLoaded', function () {
	var toggleButton = document.querySelector('.menu-toggle');
	var menu = document.querySelector('.primary-menu');

	if (!toggleButton || !menu) {
		return;
	}

	toggleButton.addEventListener('click', function () {
		menu.classList.toggle('toggled');
		var expanded = toggleButton.getAttribute('aria-expanded') === 'true' ? 'false' : 'true';
		toggleButton.setAttribute('aria-expanded', expanded);
	});

	document.addEventListener('click', function (event) {
		if (
			!toggleButton.contains(event.target) &&
			!menu.contains(event.target)
		) {
			menu.classList.remove('toggled');
			toggleButton.setAttribute('aria-expanded', 'false');
		}
	});
});
