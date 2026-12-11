function setFieldError(input, message) {
    const field = input.closest(".form-field");
    if (!field) return;

    const errorWrap = field.querySelector(".error-wrap");
    const errorMessage = field.querySelector(".error-message");
    const hasError = message !== '';

    field.classList.toggle('form-field--error', hasError);

    errorMessage.textContent = message;
    errorWrap.hidden = !hasError;
}

function getFieldError(input, isRegisterPage) {
    const value = input.value;
    const trimmed = value.trim();

    if (input.name === "full_name" && !trimmed) return "Full name is required.";

    if (input.name === "email") {
        if (!trimmed) return "Email address is required.";
        if (!/^\S+@\S+\.\S+$/.test(trimmed)) return "Please enter a valid email address";
    }

    if (input.name === "password") {
        if (!value) return "Password is required.";
        if (isRegisterPage && value.length < 8) {
            return "Password must be at least 8 characters long.";
        }
    }

    return '';
}

function initAutoDismissAlerts() {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(alert => {
        const timeoutId = setTimeout(() => {
            alert.style.opacity = '0';

            setTimeout(() => {
                alert.remove();
            }, 400);
        }, 4000);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAutoDismissAlerts();


    const form = document.querySelector('.auth-form');
    if (!form) return;

    const isRegisterPage = Boolean(form.querySelector('#full-name'));

    const inputs = form.querySelectorAll('.input-control__input');

    inputs.forEach(input => {
        input.addEventListener('blur', () => {
            setFieldError(input, getFieldError(input));
        });
    });

    form.addEventListener('submit', (e) => {
        let allValid = true;

        inputs.forEach(input => {
            const message = getFieldError(input, isRegisterPage);
            setFieldError(input, message);

            if (message !== '') {
                allValid = false;
            }
        });

        if (!allValid) {
            e.preventDefault();
        }
    });
});
