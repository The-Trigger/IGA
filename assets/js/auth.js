/**
 * IGA — Auth form helpers
 * Server-backed forms use data-server-auth and post to PHP.
 */
document.addEventListener("DOMContentLoaded", () => {
  const loginForm = document.getElementById("loginForm");
  if (loginForm && !loginForm.hasAttribute("data-server-auth")) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      if (!loginForm.checkValidity()) {
        loginForm.classList.add("was-validated");
        return;
      }
      const role = document.getElementById("loginRole")?.value || "student";
      IGA.showLoading();
      setTimeout(() => {
        IGA.hideLoading();
        const map = {
          student: "../student/dashboard.php",
          instructor: "../instructor/dashboard.php",
          admin: "../admin/dashboard.php",
        };
        window.location.href = map[role] || map.student;
      }, 900);
    });
  } else if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      if (!loginForm.checkValidity()) {
        e.preventDefault();
        loginForm.classList.add("was-validated");
      }
    });
  }

  const registerForm = document.getElementById("registerForm");
  if (registerForm && !registerForm.hasAttribute("data-server-auth")) {
    registerForm.addEventListener("submit", (e) => {
      e.preventDefault();
      if (!registerForm.checkValidity()) {
        registerForm.classList.add("was-validated");
        return;
      }
      const pass = document.getElementById("regPassword")?.value;
      const confirm = document.getElementById("regConfirm")?.value;
      if (pass !== confirm) {
        IGA.toast("Passwords do not match", "error");
        return;
      }
      const email = document.getElementById("regEmail")?.value;
      if (email) sessionStorage.setItem("iga-reg-email", email);
      IGA.showLoading();
      setTimeout(() => {
        IGA.hideLoading();
        window.location.href = "verify-email.php";
      }, 900);
    });
  } else if (registerForm) {
    registerForm.addEventListener("submit", (e) => {
      if (!registerForm.checkValidity()) {
        e.preventDefault();
        registerForm.classList.add("was-validated");
      }
    });
  }

  const forgotForm = document.getElementById("forgotForm");
  if (forgotForm) {
    forgotForm.addEventListener("submit", (e) => {
      e.preventDefault();
      if (!forgotForm.checkValidity()) {
        forgotForm.classList.add("was-validated");
        return;
      }
      Swal.fire({
        icon: "success",
        title: "Check your email",
        text: "If an account exists, a reset link has been sent.",
        confirmButtonColor: "#198754",
      }).then(() => (window.location.href = "login.php"));
    });
  }

  const twoFactorForm = document.getElementById("twoFactorForm");
  if (twoFactorForm) {
    twoFactorForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const code = [...document.querySelectorAll(".otp-input")].map((i) => i.value).join("");
      if (code.length < 6) {
        IGA.toast("Enter the 6-digit code", "warning");
        return;
      }
      window.location.href = "../student/dashboard.php";
    });

    document.querySelectorAll(".otp-input").forEach((input, idx, arr) => {
      input.addEventListener("input", () => {
        if (input.value && arr[idx + 1]) arr[idx + 1].focus();
      });
      input.addEventListener("keydown", (ev) => {
        if (ev.key === "Backspace" && !input.value && arr[idx - 1]) arr[idx - 1].focus();
      });
    });
  }

  document.querySelectorAll("[data-social-login]").forEach((btn) => {
    btn.addEventListener("click", () => {
      IGA.toast("Social login is a demo — connect OAuth in production", "info");
    });
  });

  document.querySelectorAll("[data-demo-login]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const email = btn.getAttribute("data-demo-login") || "";
      const password = btn.getAttribute("data-demo-password") || "password123";
      const emailInput = document.getElementById("loginEmail");
      const passInput = document.getElementById("loginPassword");
      const form = document.getElementById("loginForm");
      if (emailInput) emailInput.value = email;
      if (passInput) passInput.value = password;
      if (form && form.hasAttribute("data-server-auth")) {
        if (typeof IGA !== "undefined" && IGA.showLoading) IGA.showLoading();
        form.submit();
        return;
      }
      if (typeof IGA !== "undefined" && IGA.toast) {
        IGA.toast("Credentials filled — click Sign in", "success");
      }
    });
  });
});
