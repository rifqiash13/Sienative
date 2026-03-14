// ========================================
// Sienative Digital Indonesia - Main JS
// ========================================

document.addEventListener("DOMContentLoaded", () => {
    initNavbar();
    initScrollAnimations();
    initCounterAnimations();
    initMobileMenu();
    initSmoothScroll();
});

// ---- Navbar scroll effect ----
function initNavbar() {
    const navbar = document.getElementById("navbar");
    if (!navbar) return;

    const isDarkHeader = navbar.dataset.darkHeader === "true";
    const logoText = document.getElementById("logo-text");
    const logoSubtext = document.getElementById("logo-subtext");
    const navLinks = document.querySelectorAll(".nav-links a:not(:last-child)");
    const mobileBtn = document.getElementById("mobile-menu-btn");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 20) {
            navbar.classList.add(
                "bg-white/95",
                "shadow-lg",
                "shadow-slate-200/50",
            );
            navbar.classList.remove("bg-transparent");

            if (isDarkHeader) {
                if (logoText)
                    logoText.classList.replace("text-white", "text-slate-800");
                if (logoSubtext)
                    logoSubtext.classList.replace(
                        "text-primary-300",
                        "text-primary-600",
                    );

                navLinks.forEach((link) => {
                    link.classList.replace("text-white/90", "text-slate-600");
                    link.classList.replace(
                        "hover:text-white",
                        "hover:text-primary-600",
                    );
                    if (link.classList.contains("bg-white/10")) {
                        link.classList.replace("bg-white/10", "bg-primary-50");
                        link.classList.replace(
                            "text-white",
                            "text-primary-600",
                        );
                    } else {
                        link.classList.replace(
                            "hover:bg-white/10",
                            "hover:bg-primary-50",
                        );
                    }
                });

                if (mobileBtn) {
                    mobileBtn.classList.replace(
                        "text-white/90",
                        "text-slate-600",
                    );
                    mobileBtn.classList.replace(
                        "hover:text-white",
                        "hover:text-primary-600",
                    );
                    mobileBtn.classList.replace(
                        "hover:bg-white/10",
                        "hover:bg-primary-50",
                    );
                }
            }
        } else {
            navbar.classList.remove(
                "bg-white/95",
                "shadow-lg",
                "shadow-slate-200/50",
            );
            navbar.classList.add("bg-transparent");

            if (isDarkHeader) {
                if (logoText)
                    logoText.classList.replace("text-slate-800", "text-white");
                if (logoSubtext)
                    logoSubtext.classList.replace(
                        "text-primary-600",
                        "text-primary-300",
                    );

                navLinks.forEach((link) => {
                    link.classList.replace("text-slate-600", "text-white/90");
                    link.classList.replace(
                        "hover:text-primary-600",
                        "hover:text-white",
                    );
                    if (link.classList.contains("bg-primary-50")) {
                        link.classList.replace("bg-primary-50", "bg-white/10");
                        link.classList.replace(
                            "text-primary-600",
                            "text-white",
                        );
                    } else {
                        link.classList.replace(
                            "hover:bg-primary-50",
                            "hover:bg-white/10",
                        );
                    }
                });

                if (mobileBtn) {
                    mobileBtn.classList.replace(
                        "text-slate-600",
                        "text-white/90",
                    );
                    mobileBtn.classList.replace(
                        "hover:text-primary-600",
                        "hover:text-white",
                    );
                    mobileBtn.classList.replace(
                        "hover:bg-primary-50",
                        "hover:bg-white/10",
                    );
                }
            }
        }
    });

    // Trigger scroll event on init to apply correct styles based on starting scroll position
    window.dispatchEvent(new Event("scroll"));
}

// ---- Scroll-triggered animations via IntersectionObserver ----
function initScrollAnimations() {
    const observerOptions = {
        root: null,
        rootMargin: "0px 0px -80px 0px",
        threshold: 0.1,
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("fade-in-up");
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll("[data-animate]").forEach((el) => {
        el.style.opacity = "0";
        observer.observe(el);
    });
}

// ---- Counter animation ----
function initCounterAnimations() {
    const counters = document.querySelectorAll("[data-counter]");
    if (!counters.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(
                        el.getAttribute("data-counter"),
                        10,
                    );
                    const suffix = el.getAttribute("data-suffix") || "";
                    animateCounter(el, target, suffix);
                    observer.unobserve(el);
                }
            });
        },
        { threshold: 0.5 },
    );

    counters.forEach((c) => observer.observe(c));
}

function animateCounter(el, target, suffix) {
    let current = 0;
    const increment = target / 60;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        el.textContent = Math.floor(current) + suffix;
    }, 25);
}

// ---- Mobile menu ----
function initMobileMenu() {
    const btn = document.getElementById("mobile-menu-btn");
    const menu = document.getElementById("mobile-menu");
    const icon = document.getElementById("menu-icon");
    if (!btn || !menu) return;

    btn.addEventListener("click", () => {
        menu.classList.toggle("hidden");
        if (icon) {
            const isOpen = !menu.classList.contains("hidden");
            icon.innerHTML = isOpen
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>';
        }
    });

    menu.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            menu.classList.add("hidden");
            if (icon) {
                icon.innerHTML =
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>';
            }
        });
    });
}

// ---- Smooth scroll for anchor links ----
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", (e) => {
            e.preventDefault();
            const targetId = anchor.getAttribute("href");
            if (targetId === "#") return;
            const target = document.querySelector(targetId);
            if (target) {
                const offset = 80;
                const pos =
                    target.getBoundingClientRect().top +
                    window.scrollY -
                    offset;
                window.scrollTo({ top: pos, behavior: "smooth" });
            }
        });
    });
}
