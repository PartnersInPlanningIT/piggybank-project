document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-profile-form]").forEach((form) => {
        const submitButton = form.querySelector("[data-profile-submit]");

        if (!(submitButton instanceof HTMLButtonElement)) {
            return;
        }

        const trackedFields = Array.from(form.elements).filter((field) => {
            return field instanceof HTMLInputElement ||
                field instanceof HTMLTextAreaElement ||
                field instanceof HTMLSelectElement;
        });

        const initialState = trackedFields.map((field) => {
            if (field instanceof HTMLInputElement && field.type === "file") {
                return "";
            }

            if (field instanceof HTMLInputElement &&
                (field.type === "checkbox" || field.type === "radio")) {
                return field.checked ? "1" : "0";
            }

            return field.value;
        });

        const updateSubmitState = () => {
            const hasChanges = trackedFields.some((field, index) => {
                if (field instanceof HTMLInputElement && field.type === "file") {
                    return field.files !== null && field.files.length > 0;
                }

                if (field instanceof HTMLInputElement &&
                    (field.type === "checkbox" || field.type === "radio")) {
                    return (field.checked ? "1" : "0") !== initialState[index];
                }

                return field.value !== initialState[index];
            });

            submitButton.disabled = !hasChanges;
        };

        form.addEventListener("input", updateSubmitState);
        form.addEventListener("change", updateSubmitState);
        updateSubmitState();
    });

    const body = document.body;
    const siteNav = document.querySelector("[data-site-nav]");
    const flashToasts = Array.from(document.querySelectorAll(".flash-toast"));
    const setSidebarOpen = (isOpen) => {
        body.classList.toggle("nav-open", isOpen);
        document.querySelectorAll("[data-sidebar-toggle]").forEach((button) => {
            button.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });
    };
    const closeSidebar = () => setSidebarOpen(false);
    const setSiteNavOpen = (isOpen) => {
        if (!siteNav) {
            return;
        }

        siteNav.classList.toggle("show", isOpen);
        siteNav.classList.toggle("is-open", isOpen);
        document
            .querySelectorAll("[data-site-nav-toggle]")
            .forEach((button) => {
                button.setAttribute("aria-expanded", isOpen ? "true" : "false");
            });
    };
    const closeSiteNav = () => setSiteNavOpen(false);

    if (flashToasts.length > 0) {
        const host = document.createElement("div");
        host.className = "flash-toast-host";
        host.setAttribute("aria-live", "polite");
        host.setAttribute("aria-atomic", "true");
        document.body.appendChild(host);

        const hasBootstrapToast =
            window.jQuery &&
            window.jQuery.fn &&
            typeof window.jQuery.fn.toast === "function";
        const getDelay = (toast) => {
            const delay = Number.parseInt(
                toast.getAttribute("data-delay") || "6000",
                10,
            );

            return Number.isNaN(delay) ? 6000 : delay;
        };
        const shouldAutohide = (toast) =>
            toast.getAttribute("data-autohide") !== "false";
        const hideToast = (toast) => {
            toast.classList.remove("show", "showing");
            toast.classList.add("hide");
            window.setTimeout(() => toast.remove(), 250);
        };

        flashToasts.forEach((toast) => {
            if (!toast.closest(".auth-card")) {
                host.appendChild(toast);
            }

            if (hasBootstrapToast) {
                const $toast = window.jQuery(toast);
                $toast.on("hidden.bs.toast", () => toast.remove());
                $toast.toast({
                    autohide: shouldAutohide(toast),
                    delay: getDelay(toast),
                });
                $toast.toast("show");

                return;
            }

            toast.querySelectorAll("[data-toast-close]").forEach((button) => {
                button.addEventListener("click", () => hideToast(toast));
            });

            toast.classList.remove("hide");
            window.requestAnimationFrame(() => toast.classList.add("show"));

            if (shouldAutohide(toast)) {
                window.setTimeout(() => hideToast(toast), getDelay(toast));
            }
        });
    }

    if (document.querySelector(".modal-overlay.is-open")) {
        body.classList.add("modal-open");
    }

    const openModal = (selector) => {
        const modal =
            typeof selector === "string"
                ? document.querySelector(selector)
                : selector;
        if (!modal) return;
        modal.classList.add("is-open");
        body.classList.add("modal-open");
        const firstInput = modal.querySelector(
            "input, textarea, select, button",
        );
        if (firstInput) {
            window.setTimeout(() => firstInput.focus(), 50);
        }
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.remove("is-open");
        if (!document.querySelector(".modal-overlay.is-open")) {
            body.classList.remove("modal-open");
        }
    };

    document.querySelectorAll("[data-modal-target]").forEach((trigger) => {
        trigger.addEventListener("click", () => {
            const selector = trigger.getAttribute("data-modal-target");
            const modal = document.querySelector(selector);
            if (!modal) return;

            modal.querySelectorAll("[data-modal-field]").forEach((field) => {
                const dataKey = field.getAttribute("data-modal-field");
                const sourceValue =
                    trigger.getAttribute(`data-${dataKey}`) ?? "";
                if (
                    field.tagName === "INPUT" ||
                    field.tagName === "TEXTAREA" ||
                    field.tagName === "SELECT"
                ) {
                    field.value = sourceValue;
                } else {
                    field.textContent = sourceValue;
                }
            });

            openModal(modal);
        });
    });

    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", () =>
            closeModal(button.closest(".modal-overlay")),
        );
    });

    document.querySelectorAll(".modal-overlay").forEach((overlay) => {
        overlay.addEventListener("click", (event) => {
            if (event.target === overlay) {
                closeModal(overlay);
            }
        });
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            document
                .querySelectorAll(".modal-overlay.is-open")
                .forEach(closeModal);
            closeSidebar();
            closeSiteNav();
        }
    });

    document.querySelectorAll("form[data-confirm]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            const message =
                form.getAttribute("data-confirm") ||
                "Are you sure you want to continue?";
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll("[data-sidebar-toggle]").forEach((button) => {
        button.addEventListener("click", () => {
            setSidebarOpen(!body.classList.contains("nav-open"));
        });
    });

    document.querySelectorAll("[data-sidebar-close]").forEach((element) => {
        element.addEventListener("click", () => {
            closeSidebar();
        });
    });

    window.addEventListener("resize", () => {
        if (window.innerWidth > 900 && body.classList.contains("nav-open")) {
            closeSidebar();
        }

        if (window.innerWidth >= 992) {
            closeSiteNav();
        }
    });

    document.querySelectorAll("[data-site-nav-toggle]").forEach((button) => {
        button.addEventListener("click", () => {
            const nextOpenState = !siteNav?.classList.contains("show");
            setSiteNavOpen(Boolean(nextOpenState));
        });
    });

    document.querySelectorAll("[data-site-nav-close]").forEach((link) => {
        link.addEventListener("click", () => {
            if (window.innerWidth < 992) {
                closeSiteNav();
            }
        });
    });

    document.querySelectorAll("[data-password-toggle]").forEach((button) => {
        const inputId = button.getAttribute("aria-controls");
        const input = inputId ? document.getElementById(inputId) : null;
        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const icon = button.querySelector("i");
        const showLabel =
            button.getAttribute("data-show-label") || "Show password";
        const hideLabel =
            button.getAttribute("data-hide-label") || "Hide password";
        button.setAttribute("title", showLabel);

        button.addEventListener("click", () => {
            const isVisible = input.type === "text";
            input.type = isVisible ? "password" : "text";

            const isNowVisible = input.type === "text";
            const nextLabel = isNowVisible ? hideLabel : showLabel;
            button.setAttribute("aria-label", nextLabel);
            button.setAttribute("aria-pressed", isNowVisible ? "true" : "false");
            button.setAttribute("title", nextLabel);

            if (icon) {
                icon.classList.toggle("fa-eye", isNowVisible);
                icon.classList.toggle("fa-eye-slash", !isNowVisible);
            }
        });
    });

    document.querySelectorAll("[data-fill-target]").forEach((button) => {
        button.addEventListener("click", () => {
            const targetSelector = button.getAttribute("data-fill-target");
            const value =
                button.getAttribute("data-fill-value") ||
                button.textContent.trim();
            const target = document.querySelector(targetSelector);
            if (target) {
                target.value = value;
                target.focus();
            }
        });
    });

    document.querySelectorAll(".table-responsive table").forEach((table) => {
        const headerCells = Array.from(table.querySelectorAll("thead th"));
        if (headerCells.length === 0) {
            return;
        }

        table.classList.add("responsive-table");
        const headers = headerCells.map((header, index) => {
            const text = header.textContent.replace(/\s+/g, " ").trim();
            if (text !== "") {
                return text;
            }

            return index === headerCells.length - 1 ? "Actions" : "Details";
        });

        table.querySelectorAll("tbody tr").forEach((row) => {
            Array.from(row.children).forEach((cell, index) => {
                if (
                    !(cell instanceof HTMLTableCellElement) ||
                    cell.hasAttribute("data-label")
                ) {
                    return;
                }

                cell.setAttribute("data-label", headers[index] || "Details");
            });
        });
    });
});
