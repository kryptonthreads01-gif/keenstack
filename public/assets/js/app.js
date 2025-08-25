document.addEventListener('DOMContentLoaded', () => {
	// Basic fade-in animation for sections
	const observer = new IntersectionObserver((entries) => {
		entries.forEach((entry) => {
			if (entry.isIntersecting) {
				entry.target.classList.add('animate__fadeInUp');
				observer.unobserve(entry.target);
			}
		});
	}, { threshold: 0.1 });

	document.querySelectorAll('section').forEach((el) => {
		observer.observe(el);
	});
});

