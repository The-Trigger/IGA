/**
 * IGA — Shared frontend utilities
 */
(function () {
  "use strict";

  // Theme
  const stored = localStorage.getItem("iga-theme");
  if (stored === "dark" || (!stored && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
    document.documentElement.setAttribute("data-theme", "dark");
  }

  document.addEventListener("DOMContentLoaded", () => {
    initThemeToggle();
    initAOS();
    initTooltips();
    initSidebar();
    initNewsletter();
    initSearchForms();
    enhanceStickyNav();
  });

  function enhanceStickyNav() {
    document.querySelectorAll(".iga-navbar, .iga-topbar").forEach((el) => {
      el.classList.add("glass");
    });
  }

  function initThemeToggle() {
    document.querySelectorAll("[data-theme-toggle]").forEach((btn) => {
      updateThemeIcon(btn);
      btn.addEventListener("click", () => {
        const isDark = document.documentElement.getAttribute("data-theme") === "dark";
        const next = isDark ? "light" : "dark";
        if (next === "dark") {
          document.documentElement.setAttribute("data-theme", "dark");
        } else {
          document.documentElement.removeAttribute("data-theme");
        }
        localStorage.setItem("iga-theme", next);
        document.querySelectorAll("[data-theme-toggle]").forEach(updateThemeIcon);
      });
    });
  }

  function updateThemeIcon(btn) {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    const icon = btn.querySelector("i");
    if (icon) {
      icon.className = isDark ? "fas fa-sun" : "fas fa-moon";
    }
  }

  function initAOS() {
    if (typeof AOS !== "undefined") {
      AOS.init({ duration: 700, once: true, offset: 40, easing: "ease-out-cubic" });
    }
  }

  function initTooltips() {
    if (typeof bootstrap !== "undefined") {
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        new bootstrap.Tooltip(el);
      });
    }
  }

  function initSidebar() {
    const sidebar = document.getElementById("igaSidebar");
    const toggle = document.getElementById("sidebarToggle");
    const backdrop = document.getElementById("sidebarBackdrop");

    if (!sidebar || !toggle) return;

    toggle.addEventListener("click", () => {
      if (window.innerWidth < 992) {
        sidebar.classList.toggle("mobile-open");
        backdrop?.classList.toggle("show");
      } else {
        sidebar.classList.toggle("collapsed");
        document.body.classList.toggle("sidebar-collapsed");
        localStorage.setItem(
          "iga-sidebar-collapsed",
          sidebar.classList.contains("collapsed") ? "1" : "0"
        );
      }
    });

    backdrop?.addEventListener("click", () => {
      sidebar.classList.remove("mobile-open");
      backdrop.classList.remove("show");
    });

    if (localStorage.getItem("iga-sidebar-collapsed") === "1" && window.innerWidth >= 992) {
      sidebar.classList.add("collapsed");
      document.body.classList.add("sidebar-collapsed");
    }
  }

  function initNewsletter() {
    document.querySelectorAll("[data-newsletter]").forEach((form) => {
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        const email = form.querySelector('input[type="email"]')?.value;
        if (!email) return;
        if (typeof Swal !== "undefined") {
          Swal.fire({
            icon: "success",
            title: "Subscribed!",
            text: "You'll receive IGA learning updates at " + email,
            confirmButtonColor: "#198754",
          });
        }
        form.reset();
      });
    });
  }

  function initSearchForms() {
    document.querySelectorAll("[data-iga-search]").forEach((form) => {
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        const q = form.querySelector("input")?.value?.trim();
        if (!q) return;
        const base = form.dataset.igaSearch || "pages/courses.html";
        window.location.href = base + (base.includes("?") ? "&" : "?") + "q=" + encodeURIComponent(q);
      });
    });
  }

  // Global helpers
  window.IGA = {
    showLoading() {
      let el = document.getElementById("igaLoading");
      if (!el) {
        el = document.createElement("div");
        el.id = "igaLoading";
        el.className = "loading-overlay active";
        el.innerHTML = '<div class="iga-spinner"></div>';
        document.body.appendChild(el);
      } else {
        el.classList.add("active");
      }
    },
    hideLoading() {
      document.getElementById("igaLoading")?.classList.remove("active");
    },
    toast(title, icon = "success") {
      if (typeof Swal !== "undefined") {
        Swal.fire({
          toast: true,
          position: "top-end",
          icon,
          title,
          showConfirmButton: false,
          timer: 2800,
          timerProgressBar: true,
        });
      }
    },
    confirm(title, text) {
      if (typeof Swal === "undefined") return Promise.resolve({ isConfirmed: confirm(title) });
      return Swal.fire({
        title,
        text,
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#198754",
        cancelButtonColor: "#6c757d",
      });
    },
    skeleton(container, count = 3) {
      if (!container) return;
      container.innerHTML = Array.from({ length: count })
        .map(
          () =>
            `<div class="iga-card iga-card-static mb-3"><div class="skeleton skeleton-title"></div><div class="skeleton skeleton-line"></div><div class="skeleton skeleton-line w-75"></div></div>`
        )
        .join("");
    },
  };
})();
