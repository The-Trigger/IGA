/**
 * IGA — Dashboard interactions
 */
document.addEventListener("DOMContentLoaded", () => {
  const path = window.location.pathname;

  if (path.includes("/student/") && typeof IGACharts !== "undefined") {
    IGACharts.initStudentDashboard();
  }
  if (path.includes("/instructor/") && typeof IGACharts !== "undefined") {
    if (path.includes("dashboard.html") || path.endsWith("/instructor/")) {
      IGACharts.initInstructorDashboard();
    }
  }
  if (path.includes("/admin/") && typeof IGACharts !== "undefined") {
    IGACharts.initAdminDashboard();
  }

  // DataTables — only auto-init tables that opt in and are not yet initialized
  if (typeof $ !== "undefined" && $.fn.DataTable) {
    $("table.datatable").each(function () {
      const el = this;
      if (el.getAttribute("data-dt-manual") === "1") return;
      if ($.fn.DataTable.isDataTable(el)) return;
      $(el).DataTable({
        pageLength: 8,
        order: [],
        language: { search: "Filter:" },
      });
    });
  }

  // AI Tutor chat demo
  const chatForm = document.getElementById("aiTutorForm");
  const chatBox = document.getElementById("chatMessages");
  if (chatForm && chatBox) {
    chatForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const input = document.getElementById("chatInput");
      const text = input?.value?.trim();
      if (!text) return;
      appendMsg(text, "user");
      input.value = "";
      setTimeout(() => {
        appendMsg(
          "Here's a clear explanation: " +
            text +
            " — In IGA, I'd break this into steps, give an example, then a quick check question. (Demo AI response)",
          "ai"
        );
      }, 700);
    });
  }

  function appendMsg(text, role) {
    const div = document.createElement("div");
    div.className = "msg " + role;
    div.textContent = text;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // Voice buttons (demo)
  document.getElementById("voiceInputBtn")?.addEventListener("click", () => {
    IGA.toast("Voice input ready (demo) — connect Web Speech API", "info");
  });
  document.getElementById("voiceOutputBtn")?.addEventListener("click", () => {
    IGA.toast("Voice output ready (demo) — connect TTS", "info");
  });

  // AI tool generators
  document.querySelectorAll("[data-ai-generate]").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const label = btn.dataset.aiGenerate || "content";
      IGA.showLoading();
      setTimeout(() => {
        IGA.hideLoading();
        const out = document.getElementById("aiOutput");
        if (out) {
          out.innerHTML =
            "<h5>Generated " +
            label +
            "</h5><p class='mb-0'>Sample AI-generated " +
            label.toLowerCase() +
            " for your course. Connect your LLM API to replace this demo output with live results.</p>";
        }
        IGA.toast(label + " generated", "success");
      }, 1100);
    });
  });

  // Assignment upload demo
  document.getElementById("assignmentUpload")?.addEventListener("change", (e) => {
    const file = e.target.files?.[0];
    if (file) IGA.toast("Selected: " + file.name, "success");
  });

  document.getElementById("submitAssignment")?.addEventListener("click", () => {
    IGA.confirm("Submit assignment?", "You can resubmit until the deadline.").then((r) => {
      if (r.isConfirmed) {
        IGA.toast("Assignment submitted (demo)", "success");
      }
    });
  });

  // Wishlist
  document.querySelectorAll("[data-wishlist]").forEach((btn) => {
    btn.addEventListener("click", () => {
      btn.classList.toggle("active");
      const on = btn.classList.contains("active");
      btn.innerHTML = on
        ? '<i class="fas fa-heart text-danger"></i>'
        : '<i class="far fa-heart"></i>';
      IGA.toast(on ? "Added to wishlist" : "Removed from wishlist");
    });
  });

  // Enroll
  document.querySelectorAll("[data-enroll]").forEach((btn) => {
    btn.addEventListener("click", () => {
      IGA.confirm("Enroll in this course?", "You'll get full access immediately.").then((r) => {
        if (r.isConfirmed) {
          IGA.toast("Enrolled successfully!", "success");
          const p = window.location.pathname.replace(/\\/g, "/");
          let player = "pages/student/player.html";
          if (p.includes("/student/")) player = "player.html";
          else if (p.includes("/pages/")) player = "student/player.html";
          setTimeout(() => (window.location.href = player), 800);
        }
      });
    });
  });

  // Quiz timer demo
  const timerEl = document.getElementById("quizTimer");
  if (timerEl) {
    let secs = parseInt(timerEl.dataset.seconds || "1800", 10);
    const tick = () => {
      const m = String(Math.floor(secs / 60)).padStart(2, "0");
      const s = String(secs % 60).padStart(2, "0");
      timerEl.textContent = m + ":" + s;
      if (secs <= 0) {
        IGA.toast("Time's up! Auto-submitting…", "warning");
        return;
      }
      secs--;
      setTimeout(tick, 1000);
    };
    tick();
  }
});
