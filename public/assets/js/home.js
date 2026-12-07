/* Halaman beranda: form kontak, scrollspy, katalog iklan (cari/filter/pagination) + detail & chat */

// ===== Form kontak + modal konfirmasi =====
(() => {
  const form = document.getElementById("formKontak");
  const modal = new bootstrap.Modal(document.getElementById("modalKonfirmasi"));
  const alertOk = document.getElementById("alertTerkirim");

  document.getElementById("btnKirim").addEventListener("click", () => {
    form.classList.add("was-validated");
    if (form.checkValidity()) modal.show();
  });

  document.getElementById("btnYa").addEventListener("click", async () => {
    const btn = document.getElementById("btnYa");
    btn.disabled = true;

    try {
      await JB.request(
        "api/contact",
        JB.json("POST", {
          name: document.getElementById("nama").value,
          email: document.getElementById("email").value,
          message: document.getElementById("pesan").value,
        }),
      );

      modal.hide();
      form.reset();
      form.classList.remove("was-validated");
      alertOk.classList.remove("d-none");
      setTimeout(() => alertOk.classList.add("d-none"), 5000);
    } catch (e) {
      alert(e.message);
    } finally {
      btn.disabled = false;
    }
  });
})();

// ===== Scrollspy menu navbar =====
(() => {
  const links = document.querySelectorAll(".navbar-jb .nav-link");

  if (!("IntersectionObserver" in window)) return;

  const spy = new IntersectionObserver(
    (entries) =>
      entries.forEach((e) => {
        if (e.isIntersecting) {
          links.forEach((l) => l.classList.toggle("active", (l.getAttribute("href") || "").endsWith("#" + e.target.id)));
        }
      }),
    { rootMargin: "-40% 0px -55% 0px" },
  );

  ["beranda", "tentang", "listing", "inspektor", "kontak"].forEach((id) => {
    const el = document.getElementById(id);
    if (el) spy.observe(el);
  });
})();

// ===== Katalog iklan =====
(() => {
  const PER = 6;
  let page = 1;
  let all = [];

  const $ = (id) => document.getElementById(id);
  const detail = new bootstrap.Modal($("modalDetail"));

  // Kotak chat di modal detail: tamu -> ajakan login, pemilik -> link dashboard, lainnya -> form chat
  const chatBox = (l, u) => {
    if (!u) {
      return `<a class="btn btn-primary" href="${JB.url("login")}">Masuk untuk chat dengan penjual</a>`;
    }

    if (u.id === l.ownerId) {
      return `<div class="alert alert-secondary mb-0">Ini iklan Anda. Lihat pembeli yang chat di <a href="${JB.url("dashboard")}">Dashboard Penjual</a>.</div>`;
    }

    return `<div class="border rounded-3 p-3 bg-light">
      <h6 class="mb-2">💬 Chat dengan penjual</h6>
      <textarea id="chatMsg" class="form-control mb-2" rows="2" maxlength="1000">Halo, apakah ${JB.esc(l.title)} ${l.year} masih tersedia?</textarea>
      <div class="input-group mb-2"><span class="input-group-text">Tawaran Rp</span>
        <input type="number" id="chatOffer" class="form-control" min="100000" step="50000" placeholder="opsional, isi jika ingin nego"></div>
      <div id="chatErr" class="text-danger small mb-2"></div>
      <button type="button" class="btn btn-primary" id="btnChat">Kirim Pesan</button></div>`;
  };

  const bindChat = (l) => {
    const b = $("btnChat");
    if (!b) return;

    b.addEventListener("click", async () => {
      $("chatErr").textContent = "";
      b.disabled = true;

      try {
        const r = await JB.request(
          "api/chat",
          JB.json("POST", { listingId: l.id, message: $("chatMsg").value, offer: $("chatOffer").value }),
        );

        location.href = JB.url("chat") + "?c=" + r.conversationId;
      } catch (e) {
        $("chatErr").textContent = e.message;
        b.disabled = false;
      }
    });
  };

  function render() {
    const q = $("cari").value.trim().toLowerCase();
    const jenis = $("filterJenis").value;
    const urut = $("urut").value;

    const items = all.filter(
      (l) => l.status === "Aktif" && (!jenis || l.type === jenis) && (!q || (l.title + " " + l.city).toLowerCase().includes(q)),
    );

    items.sort((a, b) => (urut === "murah" ? a.price - b.price : urut === "mahal" ? b.price - a.price : b.createdAt - a.createdAt));

    const pg = JB.paginate(items, page, PER);
    page = pg.page;

    $("gridListing").innerHTML = pg.total
      ? pg.slice.map((l) => `<div class="col-12 col-sm-6 col-lg-4">${JB.cardHTML(l)}</div>`).join("")
      : '<div class="col-12"><div class="alert alert-secondary mb-0">Tidak ada iklan yang cocok.</div></div>';

    $("infoListing").textContent = pg.total ? `Menampilkan ${pg.from}–${pg.to} dari ${pg.total} iklan` : "";

    JB.renderPager($("pagerListing"), pg, (p) => {
      page = p;
      render();
      $("listing").scrollIntoView({ behavior: "smooth" });
    });

    $("gridListing").querySelectorAll(".listing-card").forEach((c) => c.addEventListener("click", () => openDetail(c.dataset.id)));
  }

  // Membuka detail = mencatat kunjungan (views + 1) lalu menampilkan modal
  async function openDetail(id) {
    try {
      const result = await JB.request(`api/listings/${id}/view`, { method: "POST" });
      const l = result.listing;
      const u = await JB.currentUser();

      const gal = l.images.length
        ? `<div id="gal" class="carousel slide mb-3"><div class="carousel-inner">${l.images
            .map((s, i) => `<div class="carousel-item ${i ? "" : "active"}"><img src="${JB.esc(s)}" alt="Foto ${i + 1}"></div>`)
            .join("")}</div>${
            l.images.length > 1
              ? '<button class="carousel-control-prev" type="button" data-bs-target="#gal" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button><button class="carousel-control-next" type="button" data-bs-target="#gal" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>'
              : ""
          }</div>`
        : `<div class="listing-img ph mb-3" style="aspect-ratio:16/9">${l.type === "mobil" ? "🚗" : "🏍"}<small>Foto belum tersedia</small></div>`;

      $("detailJudul").textContent = `${l.title} ${l.year}`;
      $("detailBody").innerHTML =
        gal +
        `<div class="h4">${JB.rupiah(l.price)}</div>
         <p class="text-secondary mb-2">📍 ${JB.esc(l.city)} · 👁 ${l.views} views · Penjual: <b>${JB.esc(l.ownerName)}</b></p>
         <p>${JB.esc(l.desc)}</p>${chatBox(l, u)}`;

      detail.show();
      bindChat(l);

      const ix = all.findIndex((x) => String(x.id) === String(id));
      if (ix >= 0) all[ix] = l;
      render();
    } catch (e) {
      alert(e.message);
    }
  }

  ["cari", "filterJenis", "urut"].forEach((id) =>
    $(id).addEventListener("input", () => {
      page = 1;
      render();
    }),
  );

  JB.listings()
    .then((items) => {
      all = items;
      render();
    })
    .catch((e) => {
      $("gridListing").innerHTML = `<div class="col-12"><div class="alert alert-danger">${JB.esc(e.message)}</div></div>`;
    });
})();
