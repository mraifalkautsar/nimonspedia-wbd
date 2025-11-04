document.addEventListener('DOMContentLoaded', () => {
    const api = new XHttp();

    const registerForm = document.getElementById('registerForm');
    if (!registerForm) return;

    const userTypeRadios = document.querySelectorAll('input[name="user_type"]');
    const commonFields = document.getElementById('commonFields');
    const sellerFields = document.getElementById('sellerFields');
    const submitButton = document.getElementById('registerSubmit');
    const backButton = document.getElementById('backButton');

    let currentStep = 1;
    let formData = new FormData();

    function updateButtonAndFields() {
        const isSeller = document.querySelector('input[name="user_type"]:checked').value === 'seller';

        if (isSeller) {
            if (currentStep === 1) {
                submitButton.textContent = 'Lanjut';
                commonFields.style.display = 'block';
                sellerFields.style.display = 'none';
            } else { // currentStep === 2
                submitButton.textContent = 'Daftar';
                commonFields.style.display = 'none';
                sellerFields.style.display = 'block';
            }
        } else { // isBuyer
            submitButton.textContent = 'Daftar';
            commonFields.style.display = 'block';
            sellerFields.style.display = 'none';
            currentStep = 1; 
        }
    }

    userTypeRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            currentStep = 1;
            updateButtonAndFields();
        });
    });

    if (backButton) {
        backButton.addEventListener('click', () => {
            if (currentStep === 2) {
                currentStep = 1;
                updateButtonAndFields();
            }
        });
    }

    registerForm.addEventListener('submit', function(e) {
        e.preventDefault();
        clearFormErrors();

        const isSeller = document.querySelector('input[name="user_type"]:checked').value === 'seller';

        if (isSeller && currentStep === 1) {
            // --- Step 1 for Seller: Validate and move to Step 2 ---
            formData = new FormData(registerForm);
            
            // Quick validation before proceeding
            let hasErrors = false;
            document.querySelectorAll('#commonFields input[required]').forEach(input => {
                if (!input.value) {
                    displayFormErrors({ [input.name]: ['This field is required.'] });
                    hasErrors = true;
                }
            });

            if (hasErrors) return;

            currentStep = 2;
            updateButtonAndFields();

        } else {
            // --- Final Submission for Buyer or Seller Step 2 ---
            const submit = submitButton;
            submit.disabled = true;
            showLoadingSpinner();

            let finalFormData;
            if (isSeller) {
                // Append step 2 data to existing form data
                const sellerForm = new FormData(registerForm);
                for (let pair of sellerForm.entries()) {
                    formData.set(pair[0], pair[1]);
                }
                finalFormData = formData;
            } else {
                // Buyer submits in one go
                finalFormData = new FormData(registerForm);
            }

            api.postForm('/register', finalFormData, { timeout: 30000 })
                .then(resp => {
                    if (resp && resp.redirect) {
                        window.location.href = resp.redirect;
                    } else {
                        // Handle cases where redirect is not provided
                        window.location.href = '/products';
                    }
                })
                .catch(err => {
                    if (err && err.errors) {
                        displayFormErrors(err.errors);
                        // If error is on step 1 fields, go back
                        const step1Fields = ['name', 'email', 'password', 'confirm_password', 'address'];
                        if (isSeller && Object.keys(err.errors).some(key => step1Fields.includes(key))) {
                            currentStep = 1;
                            updateButtonAndFields();
                        }
                    } else {
                        displayFormErrors({ form: ['An unexpected error occurred. Please try again.'] });
                    }
                })
                .finally(() => {
                    submit.disabled = false;
                    hideLoadingSpinner();
                });
        }
    });

    // Initial setup
    updateButtonAndFields();
});

// Assume these helper functions are defined globally or imported
// function clearFormErrors() { ... }
// function displayFormErrors(errors) { ... }
// function showLoadingSpinner() { ... }
// function hideLoadingSpinner() { ... }
// class XHttp { ... }