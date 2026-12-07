/* Halaman chat & negosiasi: daftar percakapan + isi percakapan (polling 4 detik) */
(() => {
  const { esc, rupiah } = JB;
  const $ = (id) => document.getElementById(id);

  const me = window.JB_USER?.id;
  let cur = null;
  let last = 0;
  let timer = null;
  let convs = [];

  const qid = Number(new URLSearchParams(location.search).get("c")) || 0;

  async function loadList() {
    convs = (await JB.request("api/chat")).conversations;

    $("convList").innerHTML = convs.length
      ? convs
          .map(
            (c) => `<div class="list-group-item chat-item d-flex gap-3 align-items-center ${c.id === cur ? "active" : ""}" data-id="${c.id}">
              ${c.image ? `<img src="${esc(c.image)}" class="chat-thumb" alt="">` : '<div class="chat-thumb">🏍</div>'}
              <div class="flex-grow-1 min-w-0">
                <div class="d-flex justify-content-between gap-2"><span class="fw-semibold text-truncate">${esc(c.otherName)}</span>${c.unread ? `<span class="badge text-bg-danger">${c.unread}</span>` : ""}</div>
                <div class="small text-secondary text-truncate">${esc(c.title)} ${c.year} · ${c.asSeller ? "pembeli" : "penjual"}</div>
                <div class="small text-truncate">${esc(c.lastText || "")}</div></div></div>`,
          )
          .join("")
      : '<div class="list-group-item text-secondary">Belum ada percakapan. Klik sebuah iklan di katalog lalu tekan Kirim Pesan untuk memulai chat.</div>';

    $("convList").querySelectorAll(".chat-item").forEach((el) => el.addEventListener("click", () => openConv(Number(el.dataset.id))));
  }

  const bubble = (m) => {
    const mine = m.senderId === me;

    return `<div class="d-flex"><div class="bubble ${mine ? "mine" : "theirs"}">${
      m.offer ? `<div class="offer">💰 Tawaran ${rupiah(m.offer)}</div><br>` : ""
    }${esc(m.text)}<div class="meta">${JB.clockTime(m.createdAt)}</div></div></div>`;
  };

  async function fetchMsgs(reset) {
    const d = await JB.request(`api/chat/${cur}?after=${reset ? 0 : last}`);

    if (reset) {
      const c = d.conversation;
      const other = d.me === c.sellerId ? c.buyerName : c.sellerName;
      const role = d.me === c.sellerId ? "Pembeli" : "Penjual";

      $("threadHead").innerHTML = `${c.image ? `<img src="${esc(c.image)}" class="chat-thumb" alt="">` : '<div class="chat-thumb">🏍</div>'}
        <div><div class="fw-bold">${esc(other)} <span class="badge text-bg-secondary fw-normal">${role}</span></div>
        <div class="small text-secondary">${esc(c.title)} ${c.year} · ${rupiah(c.price)} · ${esc(c.status)}</div></div>`;
      $("msgs").innerHTML = "";
    }

    if (d.messages.length) {
      const box = $("msgs");
      const bottom = box.scrollHeight - box.scrollTop - box.clientHeight < 80;

      box.insertAdjacentHTML("beforeend", d.messages.map(bubble).join(""));
      last = d.messages[d.messages.length - 1].id;

      if (reset || bottom) box.scrollTop = box.scrollHeight;

      loadList().catch(() => {});
    }
  }

  async function openConv(id) {
    cur = id;
    last = 0;
    history.replaceState(null, "", JB.url("chat") + "?c=" + id);

    $("emptyThread").classList.add("d-none");
    $("thread").classList.remove("d-none");

    try {
      await fetchMsgs(true);
    } catch (e) {
      alert(e.message);
      return;
    }

    await loadList();
    clearInterval(timer);
    timer = setInterval(() => fetchMsgs(false).catch(() => {}), 4000);
  }

  $("formSend").addEventListener("submit", async (e) => {
    e.preventDefault();
    $("sendErr").textContent = "";

    const txt = $("msgInput").value.trim();
    if (!txt || !cur) return;

    const b = $("btnSend");
    b.disabled = true;

    try {
      await JB.request("api/chat", JB.json("POST", { conversationId: cur, message: txt, offer: $("offerInput").value }));

      $("msgInput").value = "";
      $("offerInput").value = "";
      await fetchMsgs(false);
    } catch (err) {
      $("sendErr").textContent = err.message;
    } finally {
      b.disabled = false;
    }
  });

  // Enter = kirim, Shift+Enter = baris baru
  $("msgInput").addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      $("formSend").requestSubmit();
    }
  });

  loadList()
    .then(() => {
      if (qid && convs.some((c) => c.id === qid)) openConv(qid);
      setInterval(() => loadList().catch(() => {}), 15000);
    })
    .catch((e) => alert(e.message));
})();
