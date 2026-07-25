/**
 * IGA â€” Command palette, FAB, focus mode, global UX
 */
(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    injectCommandPalette();
    injectFAB();
    bindHotkeys();
    initSearchTriggers();
    initFocusReadingMode();
    registerServiceWorker();
  });

  /** Resolve a path relative to site root (e.g. "pages/courses.php") */
  function toRoot(pathFromRoot) {
    const path = location.pathname.replace(/\\/g, "/");
    const igaIdx = path.indexOf("/IGA/");
    if (igaIdx !== -1) {
      return path.slice(0, igaIdx + 5) + pathFromRoot.replace(/^\//, "");
    }
    // Virtual host at domain root (iga.test)
    if (path === "/" || path.endsWith("/index.php") || !path.includes("/pages/")) {
      return "/" + pathFromRoot.replace(/^\//, "");
    }
    // Count depth under /pages/
    const after = path.split("/pages/")[1] || "";
    const depth = after.split("/").filter(Boolean).length;
    // file.php => depth 1 under pages; student/x => depth 2
    const ups = "../".repeat(Math.max(depth, 1));
    return ups + pathFromRoot.replace(/^pages\//, depth >= 1 && path.includes("/pages/") ? (depth === 1 ? "" : "") : "");
  }

  function href(rootPath) {
    const path = location.pathname.replace(/\\/g, "/");
    if (path.includes("/IGA/")) {
      return "/IGA/" + rootPath.replace(/^\//, "");
    }
    // iga.test or similar â€” project at web root
    if (!path.includes("/pages/") && (path === "/" || path.endsWith("index.php"))) {
      return rootPath;
    }
    if (path.includes("/pages/auth/") || path.includes("/pages/student/") || path.includes("/pages/instructor/") || path.includes("/pages/admin/") || path.includes("/pages/commerce/") || path.includes("/pages/community/") || path.includes("/pages/security/") || path.includes("/pages/errors/")) {
      return "../../" + rootPath;
    }
    if (path.includes("/pages/")) {
      return "../" + rootPath.replace(/^pages\//, "");
    }
    return rootPath;
  }

  const COMMANDS = [
    { title: "Go to Home", icon: "fa-home", keywords: "home landing", getHref: () => href("index.php") },
    { title: "Browse Courses", icon: "fa-book-open", keywords: "courses catalog learn", getHref: () => href("pages/courses.php") },
    { title: "AI Tutor", icon: "fa-robot", keywords: "ai tutor mentor chat", getHref: () => href("pages/student/ai-tutor.php") },
    { title: "AI Tools Hub", icon: "fa-wand-magic-sparkles", keywords: "ai tools hub assistant", getHref: () => href("pages/student/ai-hub.php") },
    { title: "Learning Roadmap", icon: "fa-route", keywords: "roadmap path progress", getHref: () => href("pages/student/roadmap.php") },
    { title: "My Analytics", icon: "fa-chart-line", keywords: "analytics progress stats", getHref: () => href("pages/student/analytics.php") },
    { title: "Shopping Cart", icon: "fa-cart-shopping", keywords: "cart checkout buy", getHref: () => href("pages/commerce/cart.php") },
    { title: "Community", icon: "fa-users", keywords: "community forums groups", getHref: () => href("pages/community/index.php") },
    { title: "Certificates", icon: "fa-certificate", keywords: "certificate verify", getHref: () => href("pages/student/certificates.php") },
    { title: "Verify Certificate", icon: "fa-qrcode", keywords: "verify qr certificate", getHref: () => href("pages/certificates/verify.php") },
    { title: "Achievements & Rewards", icon: "fa-trophy", keywords: "xp badges leaderboard gamification", getHref: () => href("pages/student/gamification.php") },
    { title: "Security & Devices", icon: "fa-shield-halved", keywords: "security 2fa devices sessions", getHref: () => href("pages/security/devices.php") },
    { title: "Student Dashboard", icon: "fa-gauge-high", keywords: "dashboard student", getHref: () => href("pages/student/dashboard.php") },
    { title: "Instructor Dashboard", icon: "fa-chalkboard-user", keywords: "instructor teach", getHref: () => href("pages/instructor/dashboard.php") },
    { title: "Admin Dashboard", icon: "fa-user-shield", keywords: "admin platform", getHref: () => href("pages/admin/dashboard.php") },
    { title: "Toggle Dark / Light Mode", icon: "fa-moon", keywords: "theme dark light mode", action: "theme" },
    { title: "Toggle Focus Mode", icon: "fa-eye", keywords: "focus distraction free", action: "focus" },
  ];

  function injectCommandPalette() {
    if (document.getElementById("igaCmdk")) return;
    const overlay = document.createElement("div");
    overlay.id = "igaCmdk";
    overlay.className = "cmdk-overlay";
    overlay.setAttribute("role", "dialog");
    overlay.setAttribute("aria-modal", "true");
    overlay.setAttribute("aria-label", "Command palette");
    overlay.innerHTML = `
      <div class="cmdk-panel glass">
        <div class="cmdk-input-wrap">
          <i class="fas fa-search" aria-hidden="true"></i>
          <input type="search" class="cmdk-input" id="cmdkInput" placeholder="Search pages, actions, coursesâ€¦" autocomplete="off" aria-label="Command search" />
          <span class="cmdk-kbd">ESC</span>
        </div>
        <div class="cmdk-list" id="cmdkList" role="listbox"></div>
        <div class="cmdk-footer">
          <span><span class="cmdk-kbd">â†‘â†“</span> navigate</span>
          <span><span class="cmdk-kbd">â†µ</span> open</span>
          <span><span class="cmdk-kbd">Ctrl</span> <span class="cmdk-kbd">K</span> toggle</span>
        </div>
      </div>`;
    document.body.appendChild(overlay);

    const input = document.getElementById("cmdkInput");
    const list = document.getElementById("cmdkList");
    let activeIndex = 0;
    let filtered = COMMANDS;

    function render() {
      const q = (input.value || "").trim().toLowerCase();
      filtered = COMMANDS.filter((c) => {
        const hay = (c.title + " " + (c.keywords || "")).toLowerCase();
        return !q || hay.includes(q);
      });
      activeIndex = 0;
      if (!filtered.length) {
        list.innerHTML = '<div class="cmdk-empty">No results. Try â€œcoursesâ€, â€œAIâ€, or â€œcartâ€.</div>';
        return;
      }
      list.innerHTML = filtered
        .map(
          (c, i) => `
        <button type="button" class="cmdk-item${i === 0 ? " active" : ""}" role="option" data-idx="${i}">
          <i class="fas ${c.icon}" aria-hidden="true"></i>
          <span>${c.title}</span>
        </button>`
        )
        .join("");
      list.querySelectorAll(".cmdk-item").forEach((btn) => {
        btn.addEventListener("click", () => runCommand(filtered[+btn.dataset.idx]));
      });
    }

    input.addEventListener("input", render);
    input.addEventListener("keydown", (e) => {
      if (e.key === "ArrowDown") {
        e.preventDefault();
        activeIndex = Math.min(activeIndex + 1, filtered.length - 1);
        updateActive();
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        activeIndex = Math.max(activeIndex - 1, 0);
        updateActive();
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (filtered[activeIndex]) runCommand(filtered[activeIndex]);
      }
    });

    function updateActive() {
      list.querySelectorAll(".cmdk-item").forEach((el, i) => {
        el.classList.toggle("active", i === activeIndex);
        if (i === activeIndex) el.scrollIntoView({ block: "nearest" });
      });
    }

    overlay.addEventListener("click", (e) => {
      if (e.target === overlay) closeCmdk();
    });

    window.IGA = window.IGA || {};
    window.IGA.openCommandPalette = openCmdk;
    window.IGA.closeCommandPalette = closeCmdk;
    window.IGA.href = href;
    render();
  }

  function openCmdk() {
    const overlay = document.getElementById("igaCmdk");
    if (!overlay) return;
    overlay.classList.add("active");
    const input = document.getElementById("cmdkInput");
    input.value = "";
    input.dispatchEvent(new Event("input"));
    setTimeout(() => input.focus(), 30);
  }

  function closeCmdk() {
    document.getElementById("igaCmdk")?.classList.remove("active");
  }

  function runCommand(cmd) {
    if (!cmd) return;
    closeCmdk();
    if (cmd.action === "theme") {
      document.querySelector("[data-theme-toggle]")?.click();
      return;
    }
    if (cmd.action === "focus") {
      document.body.classList.toggle("focus-mode");
      window.IGA?.toast?.(document.body.classList.contains("focus-mode") ? "Focus mode on" : "Focus mode off");
      return;
    }
    const url = cmd.getHref ? cmd.getHref() : cmd.href;
    if (url) window.location.href = url;
  }

  function injectFAB() {
    if (document.getElementById("igaFab") || document.body.classList.contains("no-fab")) return;
    const wrap = document.createElement("div");
    wrap.id = "igaFab";
    wrap.className = "fab-wrap";
    wrap.innerHTML = `
      <div class="fab-actions" id="fabActions">
        <button type="button" class="fab-action" data-fab="cmdk"><i class="fas fa-terminal"></i> Command palette</button>
        <a class="fab-action" href="${href("pages/student/ai-tutor.php")}"><i class="fas fa-robot"></i> AI Tutor</a>
        <a class="fab-action" href="${href("pages/student/messaging.php")}"><i class="fas fa-comment"></i> Messages</a>
        <a class="fab-action" href="${href("pages/commerce/cart.php")}"><i class="fas fa-cart-shopping"></i> Cart</a>
        <button type="button" class="fab-action" data-fab="focus"><i class="fas fa-eye"></i> Focus mode</button>
      </div>
      <button type="button" class="fab-main" id="fabMain" aria-label="Quick actions" aria-expanded="false" aria-controls="fabActions">
        <i class="fas fa-plus" aria-hidden="true"></i>
      </button>`;
    document.body.appendChild(wrap);

    const main = document.getElementById("fabMain");
    main.addEventListener("click", () => {
      const open = wrap.classList.toggle("open");
      main.setAttribute("aria-expanded", open ? "true" : "false");
    });

    wrap.querySelectorAll("[data-fab]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const a = btn.getAttribute("data-fab");
        if (a === "cmdk") openCmdk();
        if (a === "focus") {
          document.body.classList.toggle("focus-mode");
          wrap.classList.remove("open");
          main.setAttribute("aria-expanded", "false");
        }
      });
    });
  }

  function bindHotkeys() {
    document.addEventListener("keydown", (e) => {
      const isMod = e.ctrlKey || e.metaKey;
      if (isMod && e.key.toLowerCase() === "k") {
        e.preventDefault();
        const overlay = document.getElementById("igaCmdk");
        if (overlay?.classList.contains("active")) closeCmdk();
        else openCmdk();
      }
      if (e.key === "Escape") closeCmdk();
    });
  }

  function initSearchTriggers() {
    document.querySelectorAll("[data-cmdk-open]").forEach((el) => {
      el.addEventListener("click", (e) => {
        e.preventDefault();
        openCmdk();
      });
    });
  }

  function initFocusReadingMode() {
    document.querySelectorAll("[data-focus-toggle]").forEach((btn) => {
      btn.addEventListener("click", () => {
        document.body.classList.toggle("focus-mode");
        window.IGA?.toast?.(document.body.classList.contains("focus-mode") ? "Focus mode enabled" : "Focus mode off");
      });
    });
    document.querySelectorAll("[data-reading-toggle]").forEach((btn) => {
      btn.addEventListener("click", () => {
        document.body.classList.toggle("reading-mode");
        window.IGA?.toast?.(document.body.classList.contains("reading-mode") ? "Reading mode on" : "Reading mode off");
      });
    });
  }

  function registerServiceWorker() {
    if (!("serviceWorker" in navigator)) return;
    const path = location.pathname.replace(/\\/g, "/");
    const swPath = path.includes("/IGA/") ? "/IGA/sw.js" : "/sw.js";
    navigator.serviceWorker.register(swPath).catch(() => {});
  }
})();

