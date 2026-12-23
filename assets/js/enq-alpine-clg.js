
        window.onload = function () {

            const form = document.getElementById("standaloneInquiry");
            const submitButton = document.querySelector(".btn-submit");

            const name = document.getElementById("name");
            const mobile = document.getElementById("mobile");

            if (!form || !submitButton || !name || !mobile) {
                console.error("Form elements missing!");
                return;
            }

            // Patterns
            const namePattern = /^[A-Za-z\s]+$/;
            const mobilePattern = /^[0-9]{10}$/;

            // Blur Validation
            name.addEventListener("blur", () =>
                validateField(name, namePattern, "Only alphabets are allowed.")
            );

            mobile.addEventListener("blur", () =>
                validateField(mobile, mobilePattern, "Enter valid 10-digit number.")
            );

            // Focus remove error
            name.addEventListener("focus", () => removeError(name));
            mobile.addEventListener("focus", () => removeError(mobile));

            // Submit
            form.addEventListener("submit", function (e) {
                e.preventDefault();

                let isValid = true;

                // ✅ proper validation
                if (!validateField(name, namePattern, "Only alphabets allowed")) {
                    isValid = false;
                }

                if (!validateField(mobile, mobilePattern, "Enter valid mobile")) {
                    isValid = false;
                }

                if (isValid) {

                    submitButton.disabled = true;
                    submitButton.innerHTML = "Processing...";

                    const formData = new FormData(form);

                    fetch("https://admin.skilledu.in/alpine_enq.php", {
                        method: "POST",
                        body: formData,
                    })
                        .then((res) => {
                            if (!res.ok) {
                                throw new Error("HTTP " + res.status);
                            }
                            return res.json();
                        })
                        .then((data) => {
                            if (data.status === "success") {
                                Swal.fire({
                                    icon: "success",
                                    title: "Thanks for Your Interest",
                                    text: "Our team will contact you soon.",
                                    showConfirmButton: false,
                                    timer: 10500,
                                    showCancelButton: false,
                                    showDenyButton: false
                                });
                                form.reset();
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: "Something went wrong!",
                                    showConfirmButton: false,
                                    timer: 5500,
                                    showCancelButton: false,
                                    showDenyButton: false
                                });
                            }
                        })
                        .catch((err) => {
                            console.error(err);
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Server error!",
                                showConfirmButton: false,
                                timer: 5500,
                                showCancelButton: false,
                                showDenyButton: false
                            });
                        })
                        .finally(() => {
                            submitButton.disabled = false;
                            submitButton.innerHTML = "Submit Details";
                        });

                }
            });
        };

        // Validate
        function validateField(input, pattern, message) {
            if (!input.value.trim()) {
                showError(input, "This field is required.");
                return false;
            } else if (!pattern.test(input.value)) {
                showError(input, message);
                return false;
            } else {
                removeError(input);
                return true;
            }
        }

        // Show error (niche)
        function showError(input, message) {
            let errorMsg = input.parentElement.querySelector(".error-msg");

            if (!errorMsg) {
                errorMsg = document.createElement("div");
                errorMsg.className = "error-msg";
                input.parentElement.appendChild(errorMsg);
            }

            errorMsg.textContent = message;
            errorMsg.style.color = "red";
            errorMsg.style.fontSize = "13px";
        }

        // Remove error
        function removeError(input) {
            const errorMsg = input.parentElement.querySelector(".error-msg");
            if (errorMsg) {
                errorMsg.remove();
            }
        }

        // Toast
        function showToast(message, icon) {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: icon,
                title: message,
                showConfirmButton: false,
                timer: 3000,
            });
        }

        // Sticky header (matches live skilledu.in)
        $(window).on('scroll', function () {
            var scroll = $(window).scrollTop();
            if (scroll < 245) {
                $("#sticky-header").removeClass("sticky-menu");
                $("#header-fixed-height").removeClass("active-height");
            } else {
                $("#sticky-header").addClass("sticky-menu");
                $("#header-fixed-height").addClass("active-height");
            }
        });

        // Scroll to top
        (function () {
            const scrollTopBtn = document.querySelector('.scroll-to-target');
            if (!scrollTopBtn) return;
            window.addEventListener('scroll', () => {
                if (window.scrollY > 250) {
                    scrollTopBtn.classList.add('open');
                } else {
                    scrollTopBtn.classList.remove('open');
                }
            }, { passive: true });
            scrollTopBtn.addEventListener('click', (e) => {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        })();
    