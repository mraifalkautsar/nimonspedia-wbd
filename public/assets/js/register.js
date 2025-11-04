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
            } else {
                submitButton.textContent = 'Daftar';
                commonFields.style.display = 'none';
                sellerFields.style.display = 'block';
            }
        } else {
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
            formData = new FormData(registerForm);
            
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
            const submit = submitButton;
            submit.disabled = true;
            showLoadingSpinner();

            let finalFormData;
            if (isSeller) {
                const sellerForm = new FormData(registerForm);
                for (let pair of sellerForm.entries()) {
                    formData.set(pair[0], pair[1]);
                }
                finalFormData = formData;
            } else {
                finalFormData = new FormData(registerForm);
            }

            api.post('/register', finalFormData, { timeout: 30000 })
                .then(resp => {
                    console.log('Success response:', resp);
                    if (resp && resp.redirect) {
                        window.location.href = resp.redirect;
                    } else {
                        window.location.href = '/products';
                    }
                })
                .catch(err => {
                    console.log('Error response:', err);
                    
                    let errors = null;
                    
                    if (err && err.data && err.data.errors) {
                        errors = err.data.errors;
                    } else if (err && err.errors) {
                        errors = err.errors;
                    } else if (err && typeof err === 'object' && Object.keys(err).length > 0) {
                        errors = err;
                    }
                    
                    if (errors) {
                        displayFormErrors(errors);
                        const step1Fields = ['name', 'email', 'password', 'confirm_password', 'address'];
                        if (isSeller && Object.keys(errors).some(key => step1Fields.includes(key))) {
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

    updateButtonAndFields();
});