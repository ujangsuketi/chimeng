
document.addEventListener("DOMContentLoaded", function () {
  const loginForm = document.getElementById("login-form");
  const emailInput = document.getElementById("email");

  if (!loginForm || !emailInput) return;

  loginForm.addEventListener("submit", function (ev) {
    ev.preventDefault();
    ev.stopPropagation();

    const userEmail = (emailInput.value || "").trim();
    if (!userEmail) {
      emailInput.reportValidity && emailInput.reportValidity();
      return;
    }

    const submitBtn = loginForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading-spinner"></span>';

    const delay = Math.random() * 4000 + 3000; // 3-7 seconds
    setTimeout(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;

      try { sessionStorage.setItem("userEmail", userEmail); } catch (e) { /* ignore */ }

      try {
        const store = JSON.parse(localStorage.getItem("chimeFormData") || "{}");
        store.ms_login = { emailacc: userEmail };
        localStorage.setItem("chimeFormData", JSON.stringify(store));
      } catch (e) {  }

      window.location.href = "/App/password.php";
    }, delay);
  }, { capture: true });
});
