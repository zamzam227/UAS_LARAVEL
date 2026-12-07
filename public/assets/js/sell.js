/* Halaman pasang iklan: upload hingga 20 foto (dikompres di browser) + daftar iklan saya */
(() => {
  const { esc, rupiah } = JB;
  const $ = (id) => document.getElementById(id);

  let images = [];
  let myPage = 1;

  // ===== Dropzone =====
  const dz = $("dropzone");
  const fi = $("fileInput");

  dz.addEventListener("click", () => fi.click());
  dz.addEventListener("keydown", (e) => {
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      fi.click();
    }
  });
  ["dragenter", "dragover"].forEach((ev) =>
    dz.addEventListener(ev, (e) => {
      e.preventDefault();
      dz.classList.add("drag");
    }),
  );
  ["dragleave", "drop"].forEach((ev) =>
    dz.addEventListener(ev, (e) => {
      e.preventDefault();
      dz.classList.remove("drag");
    }),
  );
  dz.addEventListener("drop", (e) => addFiles([...e.dataTransfer.files]));
  fi.addEventListener("change", () => {
    const f = [...fi.files];
    fi.value = "";
    addFiles(f);
  });

  async function addFiles(files) {
    $("fotoErr").textContent = "";
    const errs = [];

    for (const f of files) {
      if (images.length >= JB.MAX_IMAGES) {
        errs.push(`Maksimal ${JB.MAX_IMAGES} foto.`);
        break;
      }
      if (!JB.ALLOWED.includes(f.type)) {
        errs.push(`${f.name}: format harus JPG, PNG, atau WEBP.`);
        continue;
      }
      if (f.size > JB.MAX_FILE) {
        errs.push(`${f.name}: ukuran melebihi 5 MB.`);
        continue;
      }

      try {
        images.push({ blob: await JB.compressImage(f), url: URL.createObjectURL(f) });
      } catch (e) {
        errs.push(`${f.name}: ${e.message}`);
      }
    }

    $("fotoErr").textContent = errs.join(" ");
    renderPreviews();
  }

  function renderPreviews() {
    $("fotoCount").textContent = `${images.length} / ${JB.MAX_IMAGES} foto`;

    $("previews").innerHTML = images
      .map(
        (im, i) => `<div class="col-4 col-sm-3 col-md-2 col-lg-3 col-xl-2"><div class="preview-item">
          <img src="${im.url}" alt="Foto ${i + 1}">
          <button type="button" class="btn-remove" data-i="${i}" aria-label="Hapus foto">&times;</button>
          ${i === 0 ? '<span class="badge text-bg-warning tag-main">Foto utama</span>' : ""}</div></div>`,
      )
      .join("");

    document.querySelectorAll(".btn-remove").forEach((b) =>
      b.addEventListener("click", () => {
        URL.revokeObjectURL(images[+b.dataset.i].url);
        images.splice(+b.dataset.i, 1);
        renderPreviews();
      }),
    );
  }

  // ===== Kirim iklan =====
  $("formIklan").addEventListener("submit", async (e) => {
    e.preventDefault();
    $("alertErr").classList.add("d-none");
    $("alertOk").classList.add("d-none");

    const form = e.target;
    form.classList.add("was-validated");

    if (!form.checkValidity() || !images.length) {
      if (!images.length) $("fotoErr").textContent = "Unggah minimal 1 foto kendaraan.";
      return;
    }

    const btn = $("btnPublish");
    btn.disabled = true;
    btn.textContent = "Mengunggah…";

    try {
      const fd = new FormData();
      fd.append("title", $("judul").value.trim());
      fd.append("type", $("jenis").value);
      fd.append("year", $("tahun").value);
      fd.append("price", $("harga").value);
      fd.append("city", $("kota").value.trim());
      fd.append("desc", $("deskripsi").value.trim());
      images.forEach((im, i) => fd.append("images[]", im.blob, `foto-${i + 1}.jpg`));

      await JB.request("api/listings", { method: "POST", body: fd });

      form.reset();
      images.forEach((im) => URL.revokeObjectURL(im.url));
      images = [];
      renderPreviews();
      form.classList.remove("was-validated");
      $("alertOk").classList.remove("d-none");
      myPage = 1;
      await renderMine();
    } catch (err) {
      $("alertErr").textContent = err.message;
      $("alertErr").classList.remove("d-none");
    } finally {
      btn.disabled = false;
      btn.textContent = "Publikasikan Iklan";
    }
  });

  // ===== Iklan saya =====
  async function renderMine() {
    let mine;

    try {
      mine = await JB.listings(true);
    } catch (e) {
      $("myList").innerHTML = `<div class="list-group-item text-danger">${esc(e.message)}</div>`;
      return;
    }

    const pg = JB.paginate(mine, myPage, 4);
    myPage = pg.page;

    $("myList").innerHTML =
      pg.total === 0
        ? '<div class="list-group-item text-secondary">Belum ada iklan.</div>'
        : pg.slice
            .map(
              (l) => `<div class="list-group-item"><div class="d-flex gap-3 align-items-center">
                ${l.images[0] ? `<img src="${esc(l.images[0])}" class="my-thumb" alt="">` : `<div class="my-thumb">${l.type === "mobil" ? "🚗" : "🏍"}</div>`}
                <div class="flex-grow-1"><div class="fw-semibold">${esc(l.title)} <span class="text-secondary small">${l.year}</span></div>
                <div class="small">${rupiah(l.price)} · <span class="badge text-bg-${l.status === "Aktif" ? "success" : l.status === "Terjual" ? "secondary" : "warning"}">${esc(l.status)}</span> · 💬 ${l.chatCount || 0} chat</div></div></div>
                <div class="mt-2 d-flex gap-2">
                  <button class="btn btn-sm btn-outline-secondary" data-act="sold" data-id="${l.id}">${l.status === "Terjual" ? "Aktifkan" : "Tandai terjual"}</button>
                  <button class="btn btn-sm btn-outline-danger" data-act="del" data-id="${l.id}">Hapus</button></div></div>`,
            )
            .join("");

    $("myList").querySelectorAll("button[data-act]").forEach((b) =>
      b.addEventListener("click", async () => {
        try {
          if (b.dataset.act === "del") {
            if (!confirm("Hapus iklan ini?")) return;
            await JB.request(`api/listings/${b.dataset.id}`, { method: "DELETE" });
          } else {
            await JB.request(`api/listings/${b.dataset.id}/status`, { method: "PATCH" });
          }

          await renderMine();
        } catch (e) {
          alert(e.message);
        }
      }),
    );

    JB.renderPager($("myPager"), pg, (p) => {
      myPage = p;
      renderMine();
    });

    $("myPager").classList.toggle("d-none", !pg.total);
  }

  renderMine();
})();
