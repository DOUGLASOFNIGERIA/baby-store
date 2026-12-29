(function () {
	"use strict";

	var countElement = document.querySelector("[data-bag-count]");
	var toast = document.querySelector("[data-cart-toast]");
	var storedCount = Number(window.localStorage.getItem("little-sprout-bag-count") || 0);
	var demoButtons = document.querySelectorAll("[data-add-to-bag]");

	if (countElement && demoButtons.length > 0) {
		countElement.textContent = String(storedCount);
	}

	demoButtons.forEach(function (button) {
		button.addEventListener("click", function () {
			storedCount += 1;
			window.localStorage.setItem("little-sprout-bag-count", String(storedCount));

			if (countElement) {
				countElement.textContent = String(storedCount);
			}

			if (toast) {
				toast.classList.add("is-visible");
				window.setTimeout(function () {
					toast.classList.remove("is-visible");
				}, 1800);
			}
		});
	});

	var newsletterForm = document.querySelector("[data-newsletter-form]");
	var newsletterMessage = document.querySelector("[data-newsletter-message]");

	if (newsletterForm && newsletterMessage) {
		newsletterForm.addEventListener("submit", function (event) {
			event.preventDefault();
			newsletterMessage.textContent = "Thanks for your interest! Connect a newsletter service to collect sign-ups.";
			newsletterForm.reset();
		});
	}
})();
