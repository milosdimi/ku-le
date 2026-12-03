/**
 * Fahrzeug-Verwaltung (/verwaltung)
 *  1. Status-Auswahl speichert sofort
 *  2. Sicherheitsabfrage vor dem Löschen
 *  3. Fotos: im Browser verkleinern (1600 px + 640 px), einzeln hochladen, sortieren, löschen
 */
(() => {
  /* ---------- 1. Status sofort speichern ---------- */
  document.querySelectorAll("[data-autosubmit] select").forEach((select) => {
    select.addEventListener("change", () => select.form.requestSubmit());
  });

  /* ---------- 2. Löschen bestätigen ---------- */
  document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });

  /* ---------- 3. Fotos ---------- */
  const box = document.querySelector("[data-photos]");
  if (!box) return;

  const BIG = 1600;
  const SMALL = 640;
  const QUALITY = 0.82;

  const grid = box.querySelector("[data-photo-grid]");
  const input = box.querySelector("[data-photo-input]");
  const status = box.querySelector("[data-photo-status]");
  const count = box.querySelector("[data-photo-count]");
  const tools = box.querySelector("[data-photo-tools]");
  const max = Number(box.dataset.max) || 20;
  let busy = false;

  function setStatus(text, type = "") {
    status.textContent = text;
    status.className = "form-status" + (type ? " is-" + type : "");
  }

  function names() {
    return [...grid.children].map((item) => item.dataset.name);
  }

  /** Liste neu aufbauen (nach jeder Antwort vom Server). */
  function render(photos) {
    grid.replaceChildren(
      ...photos.map((photo, i) => {
        const item = document.createElement("li");
        item.className = "admin-photo";
        item.dataset.name = photo.name;
        const img = document.createElement("img");
        img.src = photo.src;
        img.alt = `Foto ${i + 1}`;
        item.append(img, tools.content.cloneNode(true));
        item.querySelector("[data-photo-left]").disabled = i === 0;
        item.querySelector("[data-photo-right]").disabled = i === photos.length - 1;
        return item;
      })
    );
    count.textContent = `(${photos.length})`;
  }

  async function send(fields, files = {}) {
    const data = new FormData();
    data.append("csrf", box.dataset.csrf);
    data.append("id", box.dataset.id);
    Object.entries(fields).forEach(([key, value]) => {
      (Array.isArray(value) ? value : [value]).forEach((v) => data.append(key, v));
    });
    Object.entries(files).forEach(([key, [blob, name]]) => data.append(key, blob, name));

    const response = await fetch(window.location.pathname, {
      method: "POST",
      body: data,
      headers: { Accept: "application/json" },
      credentials: "same-origin",
    });
    let json = null;
    try {
      json = await response.json();
    } catch {
      /* keine JSON-Antwort */
    }
    if (!response.ok || !json || !json.ok) {
      throw new Error((json && json.error) || "Fehler beim Speichern. Bitte Seite neu laden.");
    }
    render(json.fotos);
    return json;
  }

  /* Bild laden und auf maxSide verkleinern → WebP (oder JPEG, falls der Browser kein WebP kann) */
  function loadImage(file) {
    return new Promise((resolve, reject) => {
      const url = URL.createObjectURL(file);
      const img = new Image();
      img.onload = () => {
        URL.revokeObjectURL(url);
        resolve(img);
      };
      img.onerror = () => {
        URL.revokeObjectURL(url);
        reject(new Error("Bild kann nicht gelesen werden"));
      };
      img.src = url;
    });
  }

  function toBlob(canvas, type) {
    return new Promise((resolve) => canvas.toBlob(resolve, type, QUALITY));
  }

  async function shrink(img, maxSide) {
    const scale = Math.min(1, maxSide / Math.max(img.naturalWidth, img.naturalHeight));
    const canvas = document.createElement("canvas");
    canvas.width = Math.round(img.naturalWidth * scale);
    canvas.height = Math.round(img.naturalHeight * scale);
    canvas.getContext("2d").drawImage(img, 0, 0, canvas.width, canvas.height);
    let blob = await toBlob(canvas, "image/webp");
    if (!blob || blob.type !== "image/webp") blob = await toBlob(canvas, "image/jpeg");
    if (!blob) throw new Error("Bild konnte nicht umgewandelt werden");
    return blob;
  }

  input.addEventListener("change", async () => {
    const files = [...input.files];
    input.value = "";
    if (!files.length || busy) return;

    const free = max - grid.children.length;
    if (free <= 0) {
      setStatus(`Maximal ${max} Fotos pro Fahrzeug.`, "error");
      return;
    }
    const todo = files.slice(0, free);

    busy = true;
    let done = 0;
    const failed = [];
    for (const file of todo) {
      setStatus(`Foto ${done + failed.length + 1} von ${todo.length} wird verkleinert und hochgeladen …`, "info");
      try {
        const img = await loadImage(file);
        const big = await shrink(img, BIG);
        const small = await shrink(img, SMALL);
        const ext = big.type === "image/webp" ? "webp" : "jpg";
        await send({ action: "upload" }, { foto: [big, "foto." + ext], klein: [small, "klein." + ext] });
        done++;
      } catch (error) {
        failed.push(`${file.name}: ${error.message}`);
      }
    }
    busy = false;

    if (failed.length) {
      setStatus(`${done} hochgeladen, ${failed.length} fehlgeschlagen – ${failed.join("; ")}`, "error");
    } else {
      const skipped = files.length - todo.length;
      setStatus(
        `${done} ${done === 1 ? "Foto" : "Fotos"} gespeichert.` +
          (skipped ? ` ${skipped} übersprungen (maximal ${max}).` : ""),
        skipped ? "info" : "success"
      );
    }
  });

  /* Sortieren + Löschen */
  grid.addEventListener("click", async (event) => {
    const button = event.target.closest("button");
    if (!button || busy) return;
    const item = button.closest(".admin-photo");
    const list = names();
    const index = list.indexOf(item.dataset.name);

    if (button.matches("[data-photo-delete]")) {
      if (!window.confirm("Dieses Foto löschen?")) return;
      list.splice(index, 1);
    } else if (button.matches("[data-photo-left]") && index > 0) {
      [list[index - 1], list[index]] = [list[index], list[index - 1]];
    } else if (button.matches("[data-photo-right]") && index < list.length - 1) {
      [list[index + 1], list[index]] = [list[index], list[index + 1]];
    } else {
      return;
    }

    busy = true;
    item.classList.add("is-busy");
    try {
      // Leere Liste: ein leerer Eintrag, damit "bilder" trotzdem mitgeschickt wird
      await send({ action: "fotos", "bilder[]": list.length ? list : [""] });
      setStatus(button.matches("[data-photo-delete]") ? "Foto gelöscht." : "Reihenfolge gespeichert.", "success");
    } catch (error) {
      item.classList.remove("is-busy");
      setStatus(error.message, "error");
    }
    busy = false;
  });

  // Werkzeuge an die vom Server gelieferten Fotos hängen
  render(
    [...grid.children].map((item) => ({ name: item.dataset.name, src: item.querySelector("img").getAttribute("src") }))
  );
})();
