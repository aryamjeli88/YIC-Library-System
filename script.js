document.addEventListener("DOMContentLoaded", function() {
    const forms = document.querySelectorAll("form");
    
    forms.forEach(form => {
        form.addEventListener("submit", function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll("[required]");
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = "#b23b2c";
                } else {
                    field.style.borderColor = "#d7ccc8";
                }
            });

            const emailField = form.querySelector('input[type="email"]');
            if (emailField && emailField.value) {
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!regex.test(emailField.value)) {
                    alert("Please enter a valid email address");
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    });
});