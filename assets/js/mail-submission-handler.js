// mail-submission-handler.js
// Submits the contact form to send-contact.php (EmailJS via .env) and redirects to WhatsApp.

document.addEventListener('DOMContentLoaded', function () {
    const contactForm = document.getElementById('contact-form');
    if (!contactForm) {
        return;
    }

    const WHATSAPP_PHONE = '918989099962';

    const ajaxResponse =
        contactForm.querySelector('.ajax-response') ||
        (contactForm.parentElement && contactForm.parentElement.querySelector('.ajax-response')) ||
        document.querySelector('.ajax-response');

    const submitButton = document.getElementById('submit-btn') || contactForm.querySelector('button[type="submit"]');
    const submitLabel = submitButton ? submitButton.querySelector('span') : null;
    const defaultButtonText = submitLabel ? submitLabel.textContent : (submitButton ? submitButton.textContent : 'Submit Message');

    function showResponse(type, message) {
        if (!ajaxResponse) {
            return;
        }
        ajaxResponse.className = 'ajax-response ' + type;
        ajaxResponse.textContent = message;
        ajaxResponse.style.display = 'block';
    }

    function setLoading(isLoading) {
        if (!submitButton) {
            return;
        }
        submitButton.disabled = isLoading;
        submitButton.classList.toggle('loading', isLoading);
        if (submitLabel) {
            submitLabel.textContent = isLoading ? 'Sending...' : defaultButtonText;
        } else {
            submitButton.textContent = isLoading ? 'Sending...' : defaultButtonText;
        }
    }

    function buildWhatsAppUrl(name, message) {
        const text = 'Name: ' + name + '\nMessage: ' + message;
        const params = new URLSearchParams({
            phone: WHATSAPP_PHONE,
            text: text,
            type: 'phone_number',
            app_absent: '0'
        });
        return 'https://api.whatsapp.com/send/?' + params.toString();
    }

    contactForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (ajaxResponse) {
            ajaxResponse.style.display = 'none';
            ajaxResponse.className = 'ajax-response';
            ajaxResponse.textContent = '';
        }

        const formData = new FormData(contactForm);
        const payload = {
            name: String(formData.get('name') || '').trim(),
            email: String(formData.get('email') || '').trim(),
            phone: String(formData.get('phone') || '').trim(),
            message: String(formData.get('message') || '').trim()
        };

        setLoading(true);

        try {
            const response = await fetch('send-contact.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json().catch(function () {
                return null;
            });

            if (!response.ok || !data || !data.ok) {
                const technicalError = (data && data.error) ? data.error : ('HTTP ' + response.status);
                console.error('Contact form server error:', { status: response.status, error: technicalError });

                let userMessage = "We're unable to submit your message right now. Please try again later.";
                if (response.status === 400 && data && data.error) {
                    userMessage = data.error;
                }
                showResponse('error', userMessage);
                return;
            }

            const whatsappUrl = buildWhatsAppUrl(payload.name, payload.message);
            contactForm.reset();
            showResponse('success', 'Thank you! Your message has been submitted successfully.');

            setTimeout(function () {
                window.location.href = whatsappUrl;
            }, 800);
        } catch (error) {
            console.error('Contact form submission failed:', error);
            showResponse('error', "We're unable to submit your message right now. Please try again later.");
        } finally {
            setLoading(false);
        }
    });
});
