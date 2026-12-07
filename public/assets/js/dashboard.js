/* Dashboard penjual: statistik, katalog saya, dan chat & negosiasi per iklan (refresh tiap 15 detik) */
(() => {
  const { esc, rupiah } = JB;
  const $ = (id) => document.getElementById(id);
  const badge = (s) => (s === "Aktif" ? "success" : s === "Terjual" ? "secondary" : "warning");

  const fmtDate = (ms) =>
    ms ? new Date(ms).toLocaleDateString("id-ID", { day: "numeric", month: "short", year: "numeric" }) : "-";

  let soldItems = [];

  async function load() {
    const [mine, convs, sales] = await Promise.all([
      JB.listings(true),
      JB.request("api/chat").then((d) => d.conversations.filter((c) => c.asSeller)),
      JB.request("api/sales"),
    ]);

    renderSales(sales);

    const unread = convs.reduce((a, c) => a + c.unread, 0);

    $("stAktif").textContent = mine.filter((l) => l.status === "Aktif").length;
    $("stSold").textContent = sales.summary.totalTerjual;
    $("stViews").textContent = new Intl.NumberFormat("id-ID").format(mine.reduce((a, l) => a + l.views, 0));
    $("stChat").textContent = convs.length;
    $("stUnread").textContent = unread;
    $("tabBadge").textContent = unread;
    $("tabBadge").classList.toggle("d-none", !unread);

    // ===== KATALOG SAYA =====
    $("gridKatalog").innerHTML = mine.length
      ? mine
          .map(
            (l) => `<div class="col-12 col-sm-6 col-lg-3"><div class="card listing-card h-100">
              ${l.images[0] ? `<img src="${esc(l.images[0])}" class="listing-img" alt="${esc(l.title)}" loading="lazy">` : `<div class="listing-img ph">${l.type === "mobil" ? "🚗" : "🏍"}<small>Foto belum tersedia</small></div>`}
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                  <h5 class="card-title h6 mb-0">${esc(l.title)} <span class="text-secondary small fw-normal">${l.year}</span></h5>
                  <span class="badge text-bg-${badge(l.status)}">${esc(l.status)}</span></div>
                <div class="fw-bold">${rupiah(l.price)}</div>
                <div class="small text-secondary mt-1 mb-2">📷 ${l.images.length} foto · 👁 ${l.views} · 💬 ${l.chatCount || 0} chat${l.status === "Terjual" ? `<br>✅ Terjual ${fmtDate(l.soldAt)}` : ""}</div>
                <div class="mt-auto d-flex flex-wrap gap-1">
                  <button class="btn btn-sm btn-outline-secondary" data-act="sold" data-id="${l.id}">${l.status === "Terjual" ? "Aktifkan" : "Tandai terjual"}</button>
                  <button class="btn btn-sm btn-outline-danger" data-act="del" data-id="${l.id}">Hapus</button></div></div></div></div>`,
          )
          .join("")
      : `<div class="col-12"><div class="alert alert-secondary mb-0">Belum ada iklan. <a href="${JB.url("jual")}">Pasang iklan pertama Anda</a>.</div></div>`;

    $("gridKatalog").querySelectorAll("button[data-act]").forEach((b) =>
      b.addEventListener("click", async () => {
        try {
          if (b.dataset.act === "del") {
            if (!confirm("Hapus iklan ini? Chat pembeli pada iklan ini juga ikut terhapus.")) return;
            await JB.request(`api/listings/${b.dataset.id}`, { method: "DELETE" });
          } else {
            await JB.request(`api/listings/${b.dataset.id}/status`, { method: "PATCH" });
          }

          await load();
        } catch (e) {
          alert(e.message);
        }
      }),
    );

    // ===== CHAT / NEGOSIASI per iklan =====
    const byListing = {};
    convs.forEach((c) => (byListing[c.listingId] = byListing[c.listingId] || { c, items: [] }).items.push(c));
    const groups = Object.values(byListing);

    $("listChat").innerHTML = groups.length
      ? groups
          .map(
            (g) => `<div class="card mb-3"><div class="card-header bg-white d-flex align-items-center gap-3">
              ${g.c.image ? `<img src="${esc(g.c.image)}" class="chat-thumb" alt="">` : '<div class="chat-thumb">🏍</div>'}
              <div><div class="fw-bold">${esc(g.c.title)} <span class="text-secondary small fw-normal">${g.c.year}</span></div>
              <div class="small text-secondary">${rupiah(g.c.price)} · ${g.items.length} pembeli</div></div></div>
              <div class="list-group list-group-flush">${g.items
                .map(
                  (c) => `<a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3" href="${JB.url("chat")}?c=${c.id}">
                    <div class="min-w-0"><div class="fw-semibold">${esc(c.otherName)} ${c.unread ? `<span class="badge text-bg-danger">${c.unread} baru</span>` : ""}</div>
                    <div class="small text-secondary text-truncate">${esc(c.lastText || "")}</div>
                    ${c.lastOffer ? `<div class="small"><span class="badge text-bg-warning">Tawaran terakhir ${rupiah(c.lastOffer)}</span></div>` : ""}</div>
                    <div class="small text-secondary text-nowrap">${JB.timeAgo(c.lastAt)}</div></a>`,
                )
                .join("")}</div></div>`,
          )
          .join("")
      : '<div class="alert alert-secondary">Belum ada pembeli yang chat. Pembeli yang menghubungi iklan Anda akan muncul di sini.</div>';
  }

  // ===== TAB TERJUAL & STOK =====
  function renderSales(sales) {
    const sm = sales.summary;

    document.querySelectorAll("[data-stock]").forEach((el) => {
      const [jenis, key] = el.dataset.stock.split(".");
      el.textContent = sm.stock[jenis][key];
    });

    $("sumNilai").textContent = JB.rupiah(sm.totalNilaiTerjual);
    $("sumBulanIni").textContent = sm.terjualBulanIni;
    $("sumTersedia").textContent = sm.totalTersedia;

    soldItems = sales.sold;
    renderSoldTable();
  }

  function renderSoldTable() {
    const jenis = $("filterTerjual").value;
    const rows = soldItems.filter((l) => !jenis || l.type === jenis);

    $("tbTerjual").innerHTML = rows.length
      ? rows
          .map(
            (l) => `<tr>
              <td><div class="d-flex align-items-center gap-2">
                ${l.images[0] ? `<img src="${esc(l.images[0])}" class="my-thumb" alt="">` : `<div class="my-thumb">${l.type === "mobil" ? "🚗" : "🏍"}</div>`}
                <div><div class="fw-semibold">${esc(l.title)}</div><div class="small text-secondary">${l.year}</div></div></div></td>
              <td>${l.type === "mobil" ? "🚗 Mobil" : "🏍 Motor"}</td>
              <td>${esc(l.city)}</td>
              <td class="text-end fw-semibold">${rupiah(l.price)}</td>
              <td class="text-nowrap">${fmtDate(l.soldAt)}</td>
              <td class="text-end"><button class="btn btn-sm btn-outline-secondary" data-reactivate="${l.id}">Aktifkan kembali</button></td></tr>`,
          )
          .join("")
      : `<tr><td colspan="6" class="text-center text-secondary py-4">${
          soldItems.length ? "Tidak ada unit terjual untuk jenis ini." : "Belum ada unit yang terjual. Tandai iklan sebagai terjual di tab Katalog Saya."
        }</td></tr>`;

    $("tbTerjual").querySelectorAll("button[data-reactivate]").forEach((b) =>
      b.addEventListener("click", async () => {
        if (!confirm("Aktifkan kembali iklan ini? Unit akan muncul lagi di katalog.")) return;

        try {
          await JB.request(`api/listings/${b.dataset.reactivate}/status`, { method: "PATCH" });
          await load();
        } catch (e) {
          alert(e.message);
        }
      }),
    );
  }

  $("filterTerjual").addEventListener("change", renderSoldTable);

  load().catch((e) => alert(e.message));
  setInterval(() => load().catch(() => {}), 15000);
})();
