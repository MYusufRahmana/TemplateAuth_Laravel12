// script.js

class LoginManager {
    constructor() {
        this.init();
    }

    init() {
        this.initGSAPAnimations();
        this.setupEventListeners();
        this.setupPasswordToggle();
        this.setupFormValidation();
        this.setupKeyboardShortcuts();
    }

    initGSAPAnimations() {
        // Loading screen animation dengan GSAP
        gsap.to(".progress-bar-custom", {
            width: "100%",
            duration: 1.5,
            ease: "power2.inOut",
            onComplete: () => {
                setTimeout(() => {
                    gsap.to("#loading-screen", {
                        opacity: 0,
                        duration: 0.5,
                        ease: "power2.out",
                        onComplete: () => {
                            document
                                .getElementById("loading-screen")
                                .classList.add("hidden");
                            this.animateLoginElements();
                        },
                    });
                }, 500);
            },
        });

        // Animasi logo loading
        gsap.to(".company-logo-loading", {
            scale: 1.1,
            duration: 1,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut",
        });

        gsap.from(".welcome-text", {
            y: 20,
            opacity: 0,
            duration: 0.8,
            delay: 0.3,
            ease: "power3.out",
        });

        gsap.from(".company-name-loading", {
            y: 20,
            opacity: 0,
            duration: 0.8,
            delay: 0.5,
            ease: "power3.out",
        });
    }

    animateLoginElements() {
        const tl = gsap.timeline();

        // Animasi background pattern
        tl.from(".bg-pattern", {
            opacity: 0,
            duration: 1,
            ease: "power2.out",
        });

        // Animasi decorative circles
        tl.from(
            ".decorative-circle",
            {
                scale: 0,
                opacity: 0,
                duration: 1,
                stagger: 0.2,
                ease: "back.out(1.7)",
            },
            "-=0.5",
        );

        // Animasi login card
        tl.from(
            ".login-card-wrapper",
            {
                y: 50,
                opacity: 0,
                duration: 1,
                ease: "power3.out",
            },
            "-=0.8",
        );

        // Animasi logo
        tl.from(
            ".logo-circle",
            {
                scale: 0,
                rotation: -180,
                duration: 1,
                ease: "back.out(1.7)",
            },
            "-=0.5",
        );

        // Animasi judul
        tl.from(
            ".card-title",
            {
                y: 30,
                opacity: 0,
                duration: 0.8,
                ease: "power3.out",
            },
            "-=0.5",
        );

        tl.from(
            ".card-subtitle",
            {
                y: 30,
                opacity: 0,
                duration: 0.8,
                ease: "power3.out",
            },
            "-=0.6",
        );

        tl.from(
            ".badge-company",
            {
                scale: 0,
                opacity: 0,
                duration: 0.5,
                ease: "back.out(1.7)",
            },
            "-=0.4",
        );

        // Animasi form elements
        tl.from(
            ".form-group",
            {
                y: 30,
                opacity: 0,
                duration: 0.8,
                stagger: 0.1,
                ease: "power3.out",
            },
            "-=0.3",
        );

        tl.from(
            ".form-check, .forgot-password",
            {
                y: 20,
                opacity: 0,
                duration: 0.6,
                ease: "power3.out",
            },
            "-=0.2",
        );

        tl.from(
            ".btn-login",
            {
                scale: 0.8,
                opacity: 0,
                duration: 0.8,
                ease: "back.out(1.7)",
            },
            "-=0.2",
        );

        tl.from(
            ".divider",
            {
                y: 20,
                opacity: 0,
                duration: 0.6,
                ease: "power3.out",
            },
            "-=0.3",
        );

        tl.from(
            ".company-info",
            {
                y: 20,
                opacity: 0,
                duration: 0.6,
                ease: "power3.out",
            },
            "-=0.4",
        );

        tl.from(
            ".card-footer",
            {
                y: 30,
                opacity: 0,
                duration: 0.8,
                ease: "power3.out",
            },
            "-=0.2",
        );

        tl.from(
            ".watermark",
            {
                x: -50,
                opacity: 0,
                duration: 1,
                ease: "power3.out",
            },
            "-=0.3",
        );

        tl.from(
            ".version-badge",
            {
                x: 50,
                opacity: 0,
                duration: 1,
                ease: "power3.out",
            },
            "-=0.3",
        );

        // Animasi floating untuk decorative circles
        gsap.to(".circle-1", {
            x: 30,
            y: 30,
            duration: 8,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut",
        });

        gsap.to(".circle-2", {
            x: -30,
            y: -30,
            duration: 10,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut",
        });

        gsap.to(".circle-3", {
            scale: 1.1,
            duration: 5,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut",
        });
    }

    setupEventListeners() {
        // Form submission
        const loginForm = document.getElementById("loginForm");
        if (loginForm) {
            loginForm.addEventListener("submit", (e) => this.handleSubmit(e));
        }

        // Forgot password link
        const forgotLink = document.getElementById("forgotPassword");
        if (forgotLink) {
            forgotLink.addEventListener("click", (e) => {
                e.preventDefault();
                this.showAlert(
                    "info",
                    "Silakan hubungi administrator IT untuk reset password",
                );
            });
        }

        // Input hover effects dengan GSAP
        document.querySelectorAll(".form-control").forEach((input) => {
            input.addEventListener("focus", () => {
                gsap.to(input.closest(".input-group"), {
                    scale: 1.02,
                    duration: 0.3,
                    ease: "power2.out",
                });
            });

            input.addEventListener("blur", () => {
                gsap.to(input.closest(".input-group"), {
                    scale: 1,
                    duration: 0.3,
                    ease: "power2.out",
                });
            });
        });
    }

    setupPasswordToggle() {
        const toggleBtn = document.getElementById("togglePassword");
        const passwordInput = document.getElementById("password");

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener("click", () => {
                const type =
                    passwordInput.type === "password" ? "text" : "password";
                passwordInput.type = type;

                const icon = toggleBtn.querySelector("i");
                icon.classList.toggle("fa-eye");
                icon.classList.toggle("fa-eye-slash");

                // Animasi toggle dengan GSAP
                gsap.fromTo(
                    toggleBtn,
                    { scale: 0.8 },
                    { scale: 1, duration: 0.3, ease: "back.out" },
                );

                // Focus kembali ke input
                passwordInput.focus();
            });
        }
    }

    setupFormValidation() {
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");

        if (emailInput) {
            emailInput.addEventListener("blur", () =>
                this.validateEmail(emailInput),
            );
            emailInput.addEventListener("input", () =>
                this.clearError(emailInput),
            );
        }

        if (passwordInput) {
            passwordInput.addEventListener("blur", () =>
                this.validatePassword(passwordInput),
            );
            passwordInput.addEventListener("input", () =>
                this.clearError(passwordInput),
            );
        }
    }

    validateEmail(input) {
        const value = input.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!value) {
            this.showError("email", "Email wajib diisi");
            return false;
        }

        if (!emailRegex.test(value)) {
            this.showError("email", "Format email tidak valid");
            return false;
        }

        if (!value.endsWith("@ptmaju.co.id")) {
            this.showWarning("Gunakan email perusahaan (@ptmaju.co.id)");
        }

        this.clearError("email");
        return true;
    }

    validatePassword(input) {
        const value = input.value.trim();

        if (!value) {
            this.showError("password", "Password wajib diisi");
            return false;
        }

        if (value.length < 6) {
            this.showError("password", "Password minimal 6 karakter");
            return false;
        }

        this.clearError("password");
        return true;
    }

    showError(field, message) {
        const input = document.getElementById(field);
        const errorDiv = document.getElementById(`${field}Error`);

        if (input && errorDiv) {
            input.classList.add("is-invalid");
            errorDiv.textContent = message;
            errorDiv.style.display = "block";

            // Shake animation dengan GSAP
            gsap.to(input.closest(".form-group"), {
                x: -10,
                duration: 0.1,
                repeat: 5,
                yoyo: true,
                ease: "power2.inOut",
            });
        }
    }

    clearError(field) {
        const input =
            typeof field === "string" ? document.getElementById(field) : field;
        const fieldId = typeof field === "string" ? field : field.id;
        const errorDiv = document.getElementById(`${fieldId}Error`);

        if (input && errorDiv) {
            input.classList.remove("is-invalid");
            errorDiv.textContent = "";
            errorDiv.style.display = "none";
        }
    }

    showWarning(message) {
        this.showAlert("warning", message);
    }

    showAlert(type, message) {
        const alertContainer = document.getElementById("alertContainer");
        if (!alertContainer) return;

        const alertDiv = document.createElement("div");
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.role = "alert";
        alertDiv.innerHTML = `
            <i class="fas ${
                type === "success"
                    ? "fa-check-circle"
                    : type === "danger"
                      ? "fa-exclamation-circle"
                      : type === "warning"
                        ? "fa-exclamation-triangle"
                        : "fa-info-circle"
            } me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        alertContainer.innerHTML = "";
        alertContainer.appendChild(alertDiv);

        // Animasi alert dengan GSAP
        gsap.from(alertDiv, {
            y: -20,
            opacity: 0,
            duration: 0.5,
            ease: "power3.out",
        });

        // Auto remove setelah 5 detik
        setTimeout(() => {
            if (alertDiv.parentNode) {
                gsap.to(alertDiv, {
                    y: -20,
                    opacity: 0,
                    duration: 0.3,
                    ease: "power2.in",
                    onComplete: () => alertDiv.remove(),
                });
            }
        }, 5000);
    }

    setupKeyboardShortcuts() {
        document.addEventListener("keydown", (e) => {
            // Ctrl/Cmd + Enter untuk submit
            if ((e.ctrlKey || e.metaKey) && e.key === "Enter") {
                const loginForm = document.getElementById("loginForm");
                if (loginForm) {
                    loginForm.dispatchEvent(new Event("submit"));
                }
            }

            // Escape untuk reset form
            if (e.key === "Escape") {
                const inputs = document.querySelectorAll(".form-control");
                inputs.forEach((input) => {
                    input.value = "";
                    this.clearError(input.id);
                });
            }
        });
    }

    // Update script.js - bagian handleSubmit

    // Update script.js - bagian handleSubmit

    async handleSubmit(e) {
        e.preventDefault();

        const form = e.target;
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        const submitBtn = document.getElementById("loginBtn");
        const btnText = submitBtn.querySelector(".btn-text");
        const btnSpinner = submitBtn.querySelector(".btn-spinner");
        const btnIcon = submitBtn.querySelector(".btn-icon");
        const alertContainer = document.getElementById("alertContainer");

        // Reset alert
        if (alertContainer) {
            alertContainer.innerHTML = "";
        }

        // Validasi cepat
        if (!emailInput.value.trim() || !passwordInput.value.trim()) {
            this.showAlert("warning", "Email dan password wajib diisi");
            return;
        }

        // Animasi loading
        submitBtn.disabled = true;
        btnText.classList.add("d-none");
        btnSpinner.classList.remove("d-none");
        btnIcon.style.opacity = "0.5";

        try {
            // Ambil CSRF token dari meta tag atau input
            const csrfToken =
                document.querySelector('meta[name="csrf-token"]')?.content ||
                document.querySelector('input[name="_token"]')?.value;

            if (!csrfToken) {
                throw new Error("CSRF token tidak ditemukan");
            }

            const formData = new FormData(form);

            // Gunakan fetch API untuk submit form
            const response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (response.ok && data.success) {
                this.showAlert(
                    "success",
                    data.message || "Login berhasil! Mengalihkan...",
                );

                // Redirect ke dashboard
                setTimeout(() => {
                    window.location.href = data.redirect || "/admin/dashboard";
                }, 1000);
            } else {
                // Tampilkan error dari server
                const errorMessage = data.message || "Login gagal";
                this.showAlert("danger", errorMessage);

                // Tampilkan error spesifik untuk field jika ada
                if (data.errors) {
                    if (data.errors.email) {
                        this.showError("email", data.errors.email[0]);
                    }
                    if (data.errors.password) {
                        this.showError("password", data.errors.password[0]);
                    }
                }

                // Reset button
                this.resetButton(submitBtn, btnText, btnSpinner, btnIcon);

                // Shake effect
                this.shakeElement(".login-card");
            }
        } catch (error) {
            console.error("Login error:", error);

            // Handle CSRF token error
            if (error.message.includes("CSRF") || error.status === 419) {
                this.showAlert(
                    "danger",
                    "Sesi telah berakhir. Silakan refresh halaman.",
                );

                // Tambahkan tombol refresh
                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            } else {
                this.showAlert(
                    "danger",
                    "Terjadi kesalahan. Silakan coba lagi.",
                );
            }

            // Reset button
            this.resetButton(submitBtn, btnText, btnSpinner, btnIcon);
        }
    }

    // Method baru untuk reset button
    resetButton(btn, btnText, btnSpinner, btnIcon) {
        btn.disabled = false;
        btnText.classList.remove("d-none");
        btnSpinner.classList.add("d-none");
        if (btnIcon) btnIcon.style.opacity = "1";
    }

    // Method baru untuk menampilkan error field
    showError(field, message) {
        const input = document.getElementById(field);
        const errorDiv = document.getElementById(`${field}Error`);

        if (input && errorDiv) {
            input.classList.add("is-invalid");
            errorDiv.textContent = message;
            errorDiv.style.display = "block";
        }
    }

    shakeElement(element) {
        gsap.to(element, {
            x: -10,
            duration: 0.1,
            repeat: 3,
            yoyo: true,
            ease: "power2.inOut",
        });
    }
}

// Initialize ketika DOM loaded
document.addEventListener("DOMContentLoaded", () => {
    window.loginManager = new LoginManager();
});

// Handle page visibility
document.addEventListener("visibilitychange", () => {
    if (!document.hidden) {
        const loadingScreen = document.getElementById("loading-screen");
        if (loadingScreen && !loadingScreen.classList.contains("hidden")) {
            // Refresh animations if needed
            gsap.fromTo(
                ".company-logo-loading",
                { scale: 1 },
                { scale: 1.1, duration: 1, repeat: -1, yoyo: true },
            );
        }
    }
});

// Prevent form submission on Enter jika ada error
document.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && e.target.tagName !== "TEXTAREA") {
        const form = e.target.closest("form");
        if (form && form.id === "loginForm") {
            const invalidInputs = form.querySelectorAll(".is-invalid");
            if (invalidInputs.length > 0) {
                e.preventDefault();
                form.querySelector(".is-invalid").focus();
            }
        }
    }
});
