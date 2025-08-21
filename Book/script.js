document.addEventListener('DOMContentLoaded', function() {
    // Contact Form Validation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(event) {
            let isValid = true;
            const name = contactForm.querySelector('#contactName');
            const email = contactForm.querySelector('#contactEmail');
            const subject = contactForm.querySelector('#contactSubject');
            const message = contactForm.querySelector('#contactMessage');

            // Reset validation states
            [name, email, subject, message].forEach(field => {
                field.classList.remove('is-invalid');
                field.nextElementSibling.style.display = 'none';
            });

            // Validate fields
            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                name.nextElementSibling.style.display = 'block';
                isValid = false;
            }
            if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                email.classList.add('is-invalid');
                email.nextElementSibling.style.display = 'block';
                isValid = false;
            }
            if (!subject.value.trim()) {
                subject.classList.add('is-invalid');
                subject.nextElementSibling.style.display = 'block';
                isValid = false;
            }
            if (!message.value.trim() || message.value.length < 10) {
                message.classList.add('is-invalid');
                message.nextElementSibling.style.display = 'block';
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }

    // Registration Form Validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(event) {
            let isValid = true;
            const name = registerForm.querySelector('#name');
            const email = registerForm.querySelector('#email');
            const address = registerForm.querySelector('#address');
            const image = registerForm.querySelector('#image');

            // Reset validation states
            [name, email, address, image].forEach(field => {
                if (field) {
                    field.classList.remove('is-invalid');
                    field.nextElementSibling.style.display = 'none';
                }
            });

            // Validate fields
            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                name.nextElementSibling.style.display = 'block';
                isValid = false;
            }
            if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                email.classList.add('is-invalid');
                email.nextElementSibling.style.display = 'block';
                isValid = false;
            }
            if (!address.value.trim()) {
                address.classList.add('is-invalid');
                address.nextElementSibling.style.display = 'block';
                isValid = false;
            }
            if (image.files.length > 0) {
                const file = image.files[0];
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    image.classList.add('is-invalid');
                    image.nextElementSibling.style.display = 'block';
                    isValid = false;
                }
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }
});