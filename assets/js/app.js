
document.addEventListener("DOMContentLoaded", function () {

    // Smooth page entrance
    document.body.classList.add("page-loaded");

    // Prevent accidental double submission of forms
    document.querySelectorAll("form").forEach(function (form) {
        form.addEventListener("submit", function () {
            const button = form.querySelector('button[type="submit"]');

            if (button && !button.disabled) {
                button.disabled = true;
                button.style.opacity = "0.7";
                button.textContent = "Please wait...";
            }
        });
    });

});
