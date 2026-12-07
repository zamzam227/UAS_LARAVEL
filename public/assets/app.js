/* ==========================================
   JB GARAGE - Frontend Client (Laravel)
   Memanggil endpoint JSON /api/* (session + CSRF)
========================================== */

const JB = (() => {
  // KONFIGURASI
  const ALLOWED = ["image/jpeg", "image/png", "image/webp"];
  const MAX_FILE = 5 * 1024 * 1024;
  const MAX_IMAGES = 20;

  // Base URL aplikasi dari <meta name="app-url"> (aman jika Laravel dipasang di subfolder)
  const BASE = (document.querySelector('meta[name="app-url"]')?.content || "").replace(/\/$/, "");
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || "";

  const url = (path = "") => BASE + "/" + String(path).replace(/^\//, "");

  // FUNGSI BANTU
  const esc = (s) =>
    String(s ?? "").replace(
      /[&<>"']/g,
      (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c],
    );

  const rupiah = (n) => "Rp " + new Intl.NumberFormat("id-ID").format(Number(n) || 0);

  // REQUEST API: path relatif terhadap base URL, mis. request("api/listings")
  async function request(path, options = {}) {
    const headers = {
      Accept: "application/json",
      "X-Requested-With": "XMLHttpRequest",
      "X-CSRF-TOKEN": CSRF,
      ...(options.headers || {}),
    };

    const r = await fetch(/^https?:/.test(path) ? path : url(path), {
      credentials: "same-origin",
      ...options,
      headers,
    });

    let d;

    try {
      d = await r.json();
    } catch {
      throw new Error("Respons server tidak valid. Muat ulang halaman lalu coba lagi.");
    }

    if (!r.ok || d.success === false) {
      throw new Error(d.message || "Permintaan gagal.");
    }

    return d;
  }

  const json = (method, body) => ({
    method,
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(body),
  });

  // AUTENTIKASI (user dikirim server lewat window.JB_USER)
  async function currentUser() {
    return window.JB_USER || null;
  }

  async function requireLogin() {
    const u = await currentUser();

    if (!u) {
      location.replace(url("login"));
      return null;
    }

    return u;
  }

  // DATA LISTING
  async function listings(mine = false) {
    const d = await request(mine ? "api/listings/mine" : "api/listings");
    return d.listings || [];
  }

  // PAGINATION
  function paginate(items, page, per) {
    const pages = Math.max(1, Math.ceil(items.length / per));
    page = Math.min(Math.max(1, page), pages);

    return {
      page,
      pages,
      total: items.length,
      from: items.length ? (page - 1) * per + 1 : 0,
      to: Math.min(page * per, items.length),
      slice: items.slice((page - 1) * per, page * per),
    };
  }

  function renderPager(el, pg, onChange) {
    if (!el) return;

    if (pg.pages <= 1) {
      el.innerHTML = "";
      return;
    }

    const nums = [...new Set([1, pg.pages, pg.page - 1, pg.page, pg.page + 1])]
      .filter((n) => n >= 1 && n <= pg.pages)
      .sort((a, b) => a - b);

    let html = `<ul class="pagination justify-content-center mb-0">
      <li class="page-item ${pg.page === 1 ? "disabled" : ""}">
        <button class="page-link" data-p="${pg.page - 1}">&laquo;</button></li>`;

    let prev = 0;

    for (const n of nums) {
      if (n - prev > 1) {
        html += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
      }

      html += `<li class="page-item ${n === pg.page ? "active" : ""}">
        <button class="page-link" data-p="${n}">${n}</button></li>`;

      prev = n;
    }

    html += `<li class="page-item ${pg.page === pg.pages ? "disabled" : ""}">
        <button class="page-link" data-p="${pg.page + 1}">&raquo;</button></li></ul>`;

    el.innerHTML = html;

    el.querySelectorAll("button[data-p]").forEach((button) => {
      button.addEventListener("click", () => onChange(Number(button.dataset.p)));
    });
  }

  // KARTU KENDARAAN
  function cardHTML(l) {
    const img = l.images?.[0]
      ? `<img src="${esc(l.images[0])}" class="listing-img" alt="${esc(l.title)}" loading="lazy">`
      : `<div class="listing-img ph">${l.type === "mobil" ? "🚗" : "🏍"}<small>Foto belum tersedia</small></div>`;

    const badge = { Aktif: "success", Review: "warning", Terjual: "secondary" }[l.status] || "secondary";

    return `
      <div class="card listing-card h-100" role="button" data-id="${esc(l.id)}">
        ${img}
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
            <h5 class="card-title h6 mb-0">${esc(l.title)}
              <span class="text-secondary small fw-normal">${esc(l.year)}</span></h5>
            <span class="badge text-bg-${badge}">${esc(l.status)}</span>
          </div>
          <div class="fw-bold">${rupiah(l.price)}</div>
          <div class="small text-secondary mt-1">📍 ${esc(l.city)} · 👁 ${l.views}</div>
        </div>
      </div>`;
  }

  // KOMPRESI FOTO
  function compressImage(file, maxSide = 1200, quality = 0.82) {
    return new Promise((resolve, reject) => {
      const fr = new FileReader();

      fr.onerror = () => reject(Error("Gagal membaca foto."));

      fr.onload = () => {
        const im = new Image();

        im.onerror = () => reject(Error("File bukan gambar valid."));

        im.onload = () => {
          const r = Math.min(1, maxSide / Math.max(im.width, im.height));
          const c = document.createElement("canvas");

          c.width = Math.round(im.width * r);
          c.height = Math.round(im.height * r);
          c.getContext("2d").drawImage(im, 0, 0, c.width, c.height);

          c.toBlob((b) => (b ? resolve(b) : reject(Error("Gagal memproses foto."))), "image/jpeg", quality);
        };

        im.src = fr.result;
      };

      fr.readAsDataURL(file);
    });
  }

  // CHAT
  async function unreadCount() {
    try {
      return (await request("api/chat/unread")).unread || 0;
    } catch {
      return 0;
    }
  }

  function timeAgo(ms) {
    const s = Math.max(0, Math.round((Date.now() - ms) / 1000));

    if (s < 60) return "baru saja";
    if (s < 3600) return Math.floor(s / 60) + " mnt lalu";
    if (s < 86400) return Math.floor(s / 3600) + " jam lalu";

    return new Date(ms).toLocaleDateString("id-ID", { day: "numeric", month: "short" });
  }

  function clockTime(ms) {
    return new Date(ms).toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" });
  }

  // INISIALISASI: badge pesan belum dibaca di menu akun
  document.addEventListener("DOMContentLoaded", () => {
    if (!window.JB_USER) return;

    unreadCount().then((n) => {
      const b = document.getElementById("chatBadge");

      if (b && n > 0) {
        b.textContent = n;
        b.classList.remove("d-none");
      }
    });
  });

  return {
    esc, rupiah, url, request, json,
    currentUser, requireLogin, listings,
    paginate, renderPager, cardHTML,
    unreadCount, timeAgo, clockTime, compressImage,
    ALLOWED, MAX_FILE, MAX_IMAGES,
  };
})();
