/**
 * IGA — Chart.js helpers for dashboards
 */
window.IGACharts = (function () {
  "use strict";

  const green = "#198754";
  const gold = "#ffc107";
  const muted = "#6c757d";
  const lightGreen = "#d1e7dd";

  function baseOptions() {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    const tick = isDark ? "#9aafa3" : "#6c757d";
    const grid = isDark ? "rgba(42,61,50,0.6)" : "rgba(226,235,230,0.9)";
    return {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          labels: { color: tick, font: { family: "Plus Jakarta Sans" } },
        },
      },
      scales: {
        x: { ticks: { color: tick }, grid: { color: grid } },
        y: { ticks: { color: tick }, grid: { color: grid } },
      },
    };
  }

  function line(ctx, labels, datasets, extra = {}) {
    if (!ctx || typeof Chart === "undefined") return null;
    return new Chart(ctx, {
      type: "line",
      data: { labels, datasets },
      options: { ...baseOptions(), ...extra },
    });
  }

  function bar(ctx, labels, datasets, extra = {}) {
    if (!ctx || typeof Chart === "undefined") return null;
    return new Chart(ctx, {
      type: "bar",
      data: { labels, datasets },
      options: { ...baseOptions(), ...extra },
    });
  }

  function doughnut(ctx, labels, data, colors) {
    if (!ctx || typeof Chart === "undefined") return null;
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    return new Chart(ctx, {
      type: "doughnut",
      data: {
        labels,
        datasets: [
          {
            data,
            backgroundColor: colors || [green, gold, "#0dcaf0", "#6c757d", "#dc3545"],
            borderWidth: 0,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: "bottom",
            labels: { color: isDark ? "#9aafa3" : muted },
          },
        },
      },
    });
  }

  function initStudentDashboard() {
    const progress = document.getElementById("chartProgress");
    if (progress) {
      line(
        progress,
        ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
        [
          {
            label: "Hours learned",
            data: [1.5, 2.2, 1.8, 3.1, 2.5, 4.0, 2.8],
            borderColor: green,
            backgroundColor: "rgba(25,135,84,0.15)",
            fill: true,
            tension: 0.4,
          },
        ]
      );
    }

    const completion = document.getElementById("chartCompletion");
    if (completion) {
      doughnut(completion, ["Completed", "In progress", "Not started"], [42, 35, 23], [
        green,
        gold,
        lightGreen,
      ]);
    }

    const quiz = document.getElementById("chartQuiz");
    if (quiz) {
      bar(
        quiz,
        ["Week 1", "Week 2", "Week 3", "Week 4"],
        [
          {
            label: "Quiz score %",
            data: [72, 78, 85, 91],
            backgroundColor: green,
            borderRadius: 8,
          },
        ]
      );
    }
  }

  function initInstructorDashboard() {
    const enroll = document.getElementById("chartEnrollments");
    if (enroll) {
      line(
        enroll,
        ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
        [
          {
            label: "Enrollments",
            data: [120, 190, 240, 310, 280, 360],
            borderColor: green,
            backgroundColor: "rgba(25,135,84,0.12)",
            fill: true,
            tension: 0.35,
          },
        ]
      );
    }

    const revenue = document.getElementById("chartRevenue");
    if (revenue) {
      bar(
        revenue,
        ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
        [
          {
            label: "Revenue ($)",
            data: [4200, 5100, 4800, 6200, 7100, 8500],
            backgroundColor: gold,
            borderRadius: 8,
          },
        ]
      );
    }

    const perf = document.getElementById("chartStudentPerf");
    if (perf) {
      doughnut(perf, ["Excellent", "Good", "At risk"], [48, 37, 15], [green, gold, "#dc3545"]);
    }
  }

  function initAdminDashboard() {
    const users = document.getElementById("chartUserGrowth");
    if (users) {
      line(
        users,
        ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul"],
        [
          {
            label: "Students",
            data: [800, 1100, 1450, 1800, 2200, 2650, 3100],
            borderColor: green,
            tension: 0.35,
            fill: false,
          },
          {
            label: "Instructors",
            data: [40, 52, 61, 70, 78, 85, 92],
            borderColor: gold,
            tension: 0.35,
            fill: false,
          },
        ]
      );
    }

    const ai = document.getElementById("chartAiUsage");
    if (ai) {
      bar(
        ai,
        ["Tutor", "Summary", "Quiz Gen", "Translate", "Flashcards", "Career"],
        [
          {
            label: "Requests (k)",
            data: [42, 28, 35, 18, 22, 12],
            backgroundColor: [
              green,
              "#20c997",
              gold,
              "#0dcaf0",
              "#6610f2",
              "#fd7e14",
            ],
            borderRadius: 8,
          },
        ],
        { plugins: { legend: { display: false } } }
      );
    }

    const courses = document.getElementById("chartCoursePopularity");
    if (courses) {
      doughnut(
        courses,
        ["Web Dev", "Data Sci", "AI/ML", "Business", "Design"],
        [32, 24, 18, 15, 11],
        [green, gold, "#0dcaf0", "#6610f2", "#fd7e14"]
      );
    }

    const rev = document.getElementById("chartPlatformRevenue");
    if (rev) {
      line(
        rev,
        ["W1", "W2", "W3", "W4", "W5", "W6", "W7", "W8"],
        [
          {
            label: "Revenue ($k)",
            data: [12, 15, 14, 18, 22, 21, 26, 29],
            borderColor: green,
            backgroundColor: "rgba(25,135,84,0.15)",
            fill: true,
            tension: 0.4,
          },
        ]
      );
    }
  }

  return {
    line,
    bar,
    doughnut,
    initStudentDashboard,
    initInstructorDashboard,
    initAdminDashboard,
    colors: { green, gold, muted, lightGreen },
  };
})();
