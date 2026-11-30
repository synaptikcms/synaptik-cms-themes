(function () {
	var header = document.querySelector('.mr-header');
	var check = document.getElementById('mr-nav-check');
	if (header) {
		var onScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
		};
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
	}
	if (check) {
		document.querySelectorAll('.mr-nav a').forEach(function (link) {
			link.addEventListener('click', function () {
				check.checked = false;
			});
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') { check.checked = false; }
		});
	}
}());
