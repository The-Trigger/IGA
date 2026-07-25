/**
 * IGA Instructor AI Assist.
 * Available on every instructor page: any element with data-ai-tool="<tool-id>"
 * opens the shared generate modal. Optional attributes on the trigger:
 *   data-ai-target="#selector"   insert generated text into that field
 *   data-ai-topic="text"         seed the topic
 *   data-ai-topic-from="#sel"    seed the topic from another field's value
 *   data-ai-preset='{"qtype":"Essay"}'  preset any modal field
 */
(function () {
  const root = document.getElementById("aiAssistRoot");
  if (!root) return;

  const endpoint = root.dataset.endpoint || "";
  const defaultTopic = root.dataset.defaultTopic || "";
  let TOOLS = [];
  try {
    TOOLS = JSON.parse(root.dataset.tools || "[]");
  } catch (_) {
    TOOLS = [];
  }
  const byId = new Map(TOOLS.map((t) => [t.id, t]));

  const modalEl = document.getElementById("aiGenerateModal");
  const modal = modalEl && window.bootstrap ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;
  const pickerEl = document.getElementById("aiToolPicker");

  const formPane = document.getElementById("aiModalForm");
  const resultWrap = document.getElementById("aiModalResultWrap");
  const resultBox = document.getElementById("aiModalResult");
  const targetChip = document.getElementById("aiModalTargetChip");
  const btnGenerate = document.getElementById("aiGenerateBtn");
  const btnBack = document.getElementById("aiModalBack");
  const btnCopy = document.getElementById("aiModalCopy");
  const btnInsert = document.getElementById("aiModalInsert");

  const FIELD_IDS = {
    topic: "aiFieldTopic",
    level: "aiFieldLevel",
    duration: "aiFieldDuration",
    standard: "aiFieldStandard",
    units: "aiFieldUnits",
    credits: "aiFieldCredits",
    weeks: "aiFieldWeeks",
    slides: "aiFieldSlides",
    contentType: "aiFieldContentType",
    assignType: "aiFieldAssignType",
    qtype: "aiFieldQtype",
    count: "aiFieldCount",
    examType: "aiFieldExamType",
    student: "aiFieldStudent",
    lang: "aiFieldLang",
    assistTask: "aiFieldAssistTask",
    paste: "aiFieldPaste",
  };

  let activeTool = null;
  let activeTarget = null;
  let lastResult = "";

  function escapeHtml(s) {
    return String(s)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  function showForm() {
    formPane?.classList.remove("d-none");
    resultWrap?.classList.add("d-none");
    btnBack?.classList.add("d-none");
    btnCopy?.classList.add("d-none");
    btnInsert?.classList.add("d-none");
    btnGenerate?.classList.remove("d-none");
  }

  function showResult() {
    formPane?.classList.add("d-none");
    resultWrap?.classList.remove("d-none");
    btnBack?.classList.remove("d-none");
    btnCopy?.classList.remove("d-none");
    btnGenerate?.classList.remove("d-none");
    if (btnGenerate) btnGenerate.innerHTML = '<i class="fas fa-rotate me-1"></i> Regenerate';
    btnInsert?.classList.toggle("d-none", !activeTarget);
  }

  function openTool(toolId, opts) {
    const tool = byId.get(toolId);
    if (!tool) return;
    activeTool = tool;
    activeTarget = opts.target || null;
    lastResult = "";

    document.getElementById("aiModalTitle").textContent = tool.label;
    document.getElementById("aiModalBlurb").textContent = tool.blurb;
    document.getElementById("aiModalToolId").value = tool.id;

    const featBox = document.getElementById("aiModalFeatures");
    if (featBox) {
      featBox.innerHTML = "";
      (tool.features || []).forEach((f, i) => {
        const id = "aiFeat_" + i;
        featBox.insertAdjacentHTML(
          "beforeend",
          '<div class="form-check"><input class="form-check-input" type="checkbox" id="' +
            id +
            '" value="' +
            escapeHtml(f) +
            '" checked><label class="form-check-label small" for="' +
            id +
            '">' +
            escapeHtml(f) +
            "</label></div>"
        );
      });
    }

    const fields = new Set(tool.fields || []);
    document.querySelectorAll("[data-ai-field]").forEach((wrap) => {
      const name = wrap.dataset.aiField;
      wrap.classList.toggle("d-none", name !== "topic" && !fields.has(name));
    });
    const topicWrap = document.querySelector('[data-ai-field="topic"]');
    topicWrap?.classList.toggle("d-none", (tool.fields || []).length === 0);

    const topicInput = document.getElementById(FIELD_IDS.topic);
    if (topicInput) {
      const seeded = opts.topic || defaultTopic;
      if (seeded) topicInput.value = seeded;
    }

    if (opts.preset) {
      Object.keys(opts.preset).forEach((k) => {
        const el = document.getElementById(FIELD_IDS[k]);
        if (el) el.value = opts.preset[k];
      });
    }

    if (targetChip) {
      targetChip.textContent = activeTarget ? "Will insert into the selected field" : "";
      targetChip.classList.toggle("d-none", !activeTarget);
    }

    if (btnGenerate) btnGenerate.innerHTML = '<i class="fas fa-wand-magic-sparkles me-1"></i> Generate';
    showForm();

    if (pickerEl && window.bootstrap) {
      bootstrap.Offcanvas.getInstance(pickerEl)?.hide();
    }
    modal?.show();
  }

  // Any trigger anywhere on the page
  document.addEventListener("click", (e) => {
    const trigger = e.target.closest("[data-ai-tool]");
    if (!trigger) return;
    e.preventDefault();

    let topic = trigger.dataset.aiTopic || "";
    const from = trigger.dataset.aiTopicFrom;
    if (!topic && from) {
      const src = document.querySelector(from);
      if (src) topic = src.value || src.textContent || "";
    }

    let preset = null;
    if (trigger.dataset.aiPreset) {
      try {
        preset = JSON.parse(trigger.dataset.aiPreset);
      } catch (_) {
        preset = null;
      }
    }

    openTool(trigger.dataset.aiTool, {
      target: trigger.dataset.aiTarget || null,
      topic: topic.trim(),
      preset: preset,
    });
  });

  btnBack?.addEventListener("click", showForm);

  btnGenerate?.addEventListener("click", async () => {
    if (!activeTool || !endpoint) return;
    const payload = { tool: activeTool.id, features: [] };
    Object.keys(FIELD_IDS).forEach((key) => {
      const el = document.getElementById(FIELD_IDS[key]);
      if (el) payload[key] = el.value;
    });
    payload.features = [...document.querySelectorAll("#aiModalFeatures input:checked")].map((el) => el.value);

    btnGenerate.disabled = true;
    window.IGA?.showLoading?.();
    try {
      const res = await fetch(endpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify(payload),
      });
      const data = await res.json();
      if (!data.ok) throw new Error(data.error || "Generation failed");

      if (resultBox) resultBox.innerHTML = data.html;
      lastResult = resultBox ? resultBox.innerText : "";
      showResult();

      // Mirror into a page-level output panel when the page has one
      const pageOut = document.getElementById("aiOutput");
      if (pageOut) {
        pageOut.innerHTML = data.html;
        pageOut.classList.remove("d-none");
      }

      const badge = document.getElementById("aiMonthBadge");
      if (badge) {
        const n = parseInt(badge.dataset.count || "0", 10) + 1;
        badge.dataset.count = String(n);
        badge.innerHTML = '<i class="fas fa-bolt"></i> ' + n.toLocaleString() + " AI requests this month";
      }
      window.IGA?.toast?.(activeTool.label + " generated", "success");
    } catch (err) {
      window.IGA?.toast?.(err.message || "Could not generate", "error");
    } finally {
      btnGenerate.disabled = false;
      window.IGA?.hideLoading?.();
    }
  });

  btnCopy?.addEventListener("click", () => {
    if (!lastResult) return;
    navigator.clipboard?.writeText(lastResult);
    window.IGA?.toast?.("Copied to clipboard", "success");
  });

  btnInsert?.addEventListener("click", () => {
    if (!activeTarget) return;
    const field = document.querySelector(activeTarget);
    if (!field) {
      window.IGA?.toast?.("Target field not found", "warning");
      return;
    }
    if ("value" in field) {
      field.value = field.value ? field.value + "\n\n" + lastResult : lastResult;
      field.dispatchEvent(new Event("input", { bubbles: true }));
    } else {
      field.innerHTML = resultBox ? resultBox.innerHTML : "";
    }
    modal?.hide();
    field.scrollIntoView({ behavior: "smooth", block: "center" });
    field.focus?.();
    window.IGA?.toast?.("Inserted into page", "success");
  });

  // Offcanvas picker search
  const pickerSearch = document.getElementById("aiPickerSearch");
  pickerSearch?.addEventListener("input", () => {
    const q = pickerSearch.value.trim().toLowerCase();
    document.querySelectorAll("[data-picker-item]").forEach((item) => {
      item.classList.toggle("d-none", q && !(item.dataset.search || "").includes(q));
    });
    document.querySelectorAll("[data-picker-section]").forEach((sec) => {
      sec.classList.toggle("d-none", sec.querySelectorAll("[data-picker-item]:not(.d-none)").length === 0);
    });
  });

  // ——— Hub page only: category + search filtering of the tool grid ———
  const catalogEl = document.getElementById("aiToolsCatalog");
  if (catalogEl) {
    const searchInput = document.getElementById("aiToolSearch");
    const catButtons = document.querySelectorAll("[data-ai-cat]");

    const filterTools = () => {
      const q = (searchInput?.value || "").trim().toLowerCase();
      const cat = document.querySelector("[data-ai-cat].active")?.dataset.aiCat || "all";
      document.querySelectorAll("[data-tool-card]").forEach((card) => {
        const matchQ = !q || (card.dataset.search || "").includes(q);
        const matchC = cat === "all" || card.dataset.category === cat;
        card.classList.toggle("d-none", !(matchQ && matchC));
      });
      document.querySelectorAll("[data-cat-section]").forEach((sec) => {
        sec.classList.toggle("d-none", sec.querySelectorAll("[data-tool-card]:not(.d-none)").length === 0);
      });
    };

    searchInput?.addEventListener("input", filterTools);
    catButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        catButtons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        filterTools();
      });
    });

    document.getElementById("copyAiOutput")?.addEventListener("click", () => {
      const text = document.getElementById("aiOutput")?.innerText;
      if (text) {
        navigator.clipboard?.writeText(text);
        window.IGA?.toast?.("Copied to clipboard", "success");
      }
    });
    document.getElementById("clearAiOutput")?.addEventListener("click", () => {
      const out = document.getElementById("aiOutput");
      if (out) out.innerHTML = "";
    });
    document.getElementById("exportAiOutput")?.addEventListener("click", () => {
      const out = document.getElementById("aiOutput");
      if (!out?.innerText) {
        window.IGA?.toast?.("Nothing to export", "warning");
        return;
      }
      const w = window.open("", "_blank");
      if (!w) return;
      w.document.write("<html><head><title>IGA AI Export</title></head><body>" + out.innerHTML + "</body></html>");
      w.document.close();
      w.print();
    });
  }
})();
