/* Halaman registrasi: indikator kekuatan password + validasi Bootstrap (server tetap memvalidasi ulang) */
(() => {
  const form = document.getElementById("formReg");
  const pw = document.getElementById("password");
  const pw2 = document.getElementById("password2");

  const strong = (v) => v.length >= 8 && /[A-Za-z]/.test(v) && /\d/.test(v);

  function score(v) {
    let s = 0;
    if (v.length >= 8) s++;
    if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
    if (/\d/.test(v)) s++;
    if (/[^A-Za-z0-9]/.test(v)) s++;
    return s;
  }

  function checkConfirm() {
    pw2.setCustomValidity(pw2.value === pw.value ? "" : "beda");
  }

  pw.addEventListener("input", () => {
    const s = score(pw.value);
    const bar = document.getElementById("pwBar");

    bar.style.width = s * 25 + "%";
    bar.className = "progress-bar " + (s <= 1 ? "bg-danger" : s <= 2 ? "bg-warning" : "bg-success");

    pw.setCustomValidity(strong(pw.value) ? "" : "lemah");
    checkConfirm();
  });

  pw2.addEventListener("input", checkConfirm);

  form.addEventListener("submit", (e) => {
    checkConfirm();
    pw.setCustomValidity(strong(pw.value) ? "" : "lemah");
    form.classList.add("was-validated");

    if (!form.checkValidity()) {
      e.preventDefault();
      return;
    }

    const btn = document.getElementById("btnReg");
    btn.disabled = true;
    btn.textContent = "Memproses…";
  });
})();
