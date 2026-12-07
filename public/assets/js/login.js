/* Halaman login: tampil/sembunyi password + validasi Bootstrap sebelum submit */
(() => {
  const form = document.getElementById("formLogin");
  const pw = document.getElementById("password");

  document.getElementById("togglePw").addEventListener("click", (e) => {
    const show = pw.type === "password";
    pw.type = show ? "text" : "password";
    e.target.textContent = show ? "Sembunyikan" : "Lihat";
  });

  form.addEventListener("submit", (e) => {
    form.classList.add("was-validated");

    if (!form.checkValidity()) {
      e.preventDefault();
      return;
    }

    const btn = document.getElementById("btnLogin");
    btn.disabled = true;
    btn.textContent = "Memproses…";
  });
})();
