/**
 * Ankauf-Funnel: ein Schritt nach dem anderen, Klick-Kacheln, Fotos.
 *
 * Ohne JavaScript: alle Schritte stehen untereinander (normales Formular, POST an /send.php).
 * Mit JavaScript:
 *   - nur ein Schritt sichtbar, Fortschrittsbalken, Zurück/Weiter
 *   - Kachel-Klick → automatisch zum nächsten Schritt
 *   - Eingaben bleiben beim Neuladen erhalten (sessionStorage, ohne Fotos)
 *   - Fotos werden im Browser verkleinert (max. 1600 px, JPEG) → schneller Upload am Handy
 */
(() => {
  const form = document.querySelector("[data-funnel]");
  if (!form) return;

  const STORAGE_KEY = "kule-ankauf";
  const MAX_PHOTOS = 5;
  const MAX_SIZE = 1600;          // längste Bildseite in Pixel
  const JPEG_QUALITY = 0.8;
  const AUTO_NEXT_DELAY = 280;    // ms – kurz die Auswahl zeigen, dann weiter

  const steps = [...form.querySelectorAll("[data-step]")];
  const bar = form.querySelector("[data-funnel-bar]");
  const count = form.querySelector("[data-funnel-count]");
  const backBtn = form.querySelector("[data-funnel-back]");
  const nextBtn = form.querySelector("[data-funnel-next]");
  const submitBtn = form.querySelector("[data-funnel-submit]");
  const status = form.querySelector("[data-form-status]");
  const photoInput = form.querySelector("[data-photos]");
  const thumbs = form.querySelector("[data-thumbs]");

  let current = 0;
  let photos = [];        // { id, blob, name, url }
  let pending = [];       // laufende Bild-Verkleinerungen

  /* ---------- Start ---------- */
  form.classList.add("is-js");
  form.querySelector("[data-funnel-progress]").hidden = false;
  form.querySelector("[data-funnel-nav]").hidden = false;

  const hadPhotos = restore();
  updateSkips();
  const photoStep = steps.findIndex((step) => step.contains(photoInput));
  if (hadPhotos && firstIncompleteStep() > photoStep) {
    // Dateien kann der Browser nicht merken → zurück zum Foto-Schritt mit Hinweis
    show(photoStep, false);
    setStatus("Die Seite wurde neu geladen – bitte die Fotos noch einmal auswählen.", "info");
  } else {
    show(firstIncompleteStep(), false);
  }

  /* ---------- Anzeige ---------- */
  function show(index, moveFocus = true) {
    current = Math.max(0, Math.min(index, steps.length - 1));
    steps.forEach((step, i) => step.classList.toggle("is-active", i === current));

    bar.style.width = ((current + 1) / steps.length) * 100 + "%";
    count.textContent = `Schritt ${current + 1} von ${steps.length}`;
    backBtn.style.visibility = current === 0 ? "hidden" : "visible";
    nextBtn.hidden = current === steps.length - 1;
    setStatus("");

    if (moveFocus) {
      const top = form.getBoundingClientRect().top;
      if (top < 0 || top > window.innerHeight * 0.4) {
        form.scrollIntoView({ block: "start" });
      }
      steps[current].querySelector(".funnel__title")?.focus({ preventScroll: true });
    }
  }

  function setStatus(message, type = "error") {
    status.textContent = message;
    status.className = message ? "form-status is-" + type : "form-status";
  }

  /* ---------- Gruppen, die übersprungen werden (z. B. km bei Landmaschinen) ---------- */
  function updateSkips() {
    form.querySelectorAll("[data-skip-if]").forEach((group) => {
      const [field, value] = group.dataset.skipIf.split("=");
      const skip = form.elements[field]?.value === value;
      group.hidden = skip;
      group.querySelectorAll("input").forEach((input) => {
        input.required = !skip;
        if (skip) input.checked = false;
      });
    });
  }

  function visibleGroups(step) {
    return [...step.querySelectorAll("[data-group]")].filter((g) => !g.hidden);
  }

  /* ---------- Prüfen ---------- */
  function validateStep(step, report = true) {
    for (const group of visibleGroups(step)) {
      if (!group.querySelector("input:checked")) {
        if (report) {
          setStatus("Bitte wählen Sie eine Option aus.");
          group.querySelector("input")?.focus();
        }
        return false;
      }
    }
    const fields = step.querySelectorAll("input:not([type=radio]):not([type=file]), textarea");
    for (const field of fields) {
      if (!field.checkValidity()) {
        if (report) field.reportValidity();
        return false;
      }
    }
    return true;
  }

  // Nächster noch offener Schritt (überspringt z. B. den per Link vorausgewählten Zustand)
  function nextOpenStep() {
    for (let i = current + 1; i < steps.length; i++) {
      if (!validateStep(steps[i], false)) return i;
    }
    return steps.length - 1;
  }

  function firstIncompleteStep() {
    const index = steps.findIndex((step) => !validateStep(step, false));
    return index === -1 ? steps.length - 1 : index;
  }

  /* ---------- Bedienung ---------- */
  nextBtn.addEventListener("click", () => {
    if (validateStep(steps[current])) show(current + 1);
  });

  backBtn.addEventListener("click", () => show(current - 1));

  form.addEventListener("change", (event) => {
    const target = event.target;
    if (target === photoInput) return;

    if (target.type === "radio") {
      updateSkips();
      const step = steps[current];
      const done = visibleGroups(step).every((g) => g.querySelector("input:checked"));
      if (step.contains(target) && done && current < steps.length - 1) {
        setTimeout(() => show(nextOpenStep()), AUTO_NEXT_DELAY);
      }
    }
    save();
  });

  form.addEventListener("input", save);

  /* ---------- Merken (sessionStorage – nur in diesem Browser-Tab) ---------- */
  function save() {
    const data = {};
    for (const [name, value] of new FormData(form)) {
      if (["fotos[]", "website", "ts", "form", "datenschutz"].includes(name)) continue;
      data[name] = value;
    }
    data._photos = photos.length;
    try {
      sessionStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    } catch { /* privater Modus – egal */ }
  }

  /** Gespeicherte Eingaben wiederherstellen. Gibt zurück, ob vorher Fotos gewählt waren. */
  function restore() {
    let data = {};
    try {
      data = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || "{}");
    } catch { return false; }
    const hadPhotos = data._photos > 0;
    delete data._photos;

    // Vorauswahl aus dem Link (?art=…, ?zustand=…) hat Vorrang
    form.querySelectorAll("input[type=radio]:checked").forEach((radio) => {
      data[radio.name] = radio.value;
    });

    for (const [name, value] of Object.entries(data)) {
      const field = form.elements[name];
      if (!field) continue;
      if (field instanceof RadioNodeList) {
        field.forEach((radio) => (radio.checked = radio.value === value));
      } else if (field.type !== "file") {
        field.value = value;
      }
    }
    return hadPhotos;
  }

  /* ---------- Fotos ---------- */
  photoInput.addEventListener("change", () => {
    const files = [...photoInput.files];
    photoInput.value = ""; // gleiche Datei später erneut wählbar

    const free = MAX_PHOTOS - photos.length - pending.length;
    if (files.length > free) {
      setStatus(`Maximal ${MAX_PHOTOS} Fotos – die übrigen wurden nicht übernommen.`);
    }

    files.slice(0, Math.max(0, free)).forEach((file) => {
      const id = Math.random().toString(36).slice(2);
      const item = addThumb(id);
      const job = shrinkImage(file)
        .then((blob) => {
          const url = URL.createObjectURL(blob);
          photos.push({ id, blob, name: `foto-${photos.length + 1}.jpg`, url });
          item.classList.remove("is-loading");
          item.querySelector("img").src = url;
          save();
        })
        .catch(() => {
          item.remove();
          setStatus("Dieses Bildformat wird nicht unterstützt. Bitte JPG/PNG wählen oder Fotos per WhatsApp senden.");
        })
        .finally(() => {
          pending = pending.filter((p) => p !== job);
        });
      pending.push(job);
    });
  });

  function addThumb(id) {
    const item = document.createElement("li");
    item.className = "is-loading";
    item.innerHTML = '<img alt="Ausgewähltes Foto"><button type="button" aria-label="Foto entfernen">×</button>';
    item.querySelector("button").addEventListener("click", () => {
      const photo = photos.find((p) => p.id === id);
      if (photo) URL.revokeObjectURL(photo.url);
      photos = photos.filter((p) => p.id !== id);
      item.remove();
      save();
    });
    thumbs.append(item);
    return item;
  }

  // Bild laden → auf max. 1600 px verkleinern → JPEG. Browser drehen Handyfotos dabei automatisch richtig.
  function shrinkImage(file) {
    return new Promise((resolve, reject) => {
      const url = URL.createObjectURL(file);
      const img = new Image();
      img.onload = () => {
        URL.revokeObjectURL(url);
        const scale = Math.min(1, MAX_SIZE / Math.max(img.naturalWidth, img.naturalHeight));
        const canvas = document.createElement("canvas");
        canvas.width = Math.round(img.naturalWidth * scale);
        canvas.height = Math.round(img.naturalHeight * scale);
        canvas.getContext("2d").drawImage(img, 0, 0, canvas.width, canvas.height);
        canvas.toBlob((blob) => (blob ? resolve(blob) : reject()), "image/jpeg", JPEG_QUALITY);
      };
      img.onerror = () => {
        URL.revokeObjectURL(url);
        reject();
      };
      img.src = url;
    });
  }

  /* ---------- Absenden ---------- */
  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    // Enter-Taste in einem früheren Schritt → nur weiter, nicht absenden
    if (current < steps.length - 1) {
      if (validateStep(steps[current])) show(current + 1);
      return;
    }

    // Alle Schritte prüfen (falls jemand zurückgesprungen ist und etwas gelöscht hat)
    for (let i = 0; i < steps.length; i++) {
      if (!validateStep(steps[i], false)) {
        show(i);
        validateStep(steps[i]);
        return;
      }
    }

    const buttonHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.textContent = pending.length ? "Fotos werden vorbereitet …" : "Wird gesendet …";
    setStatus("");

    await Promise.allSettled(pending);
    submitBtn.textContent = "Wird gesendet …";

    const data = new FormData(form);
    data.delete("fotos[]");
    photos.forEach((photo) => data.append("fotos[]", photo.blob, photo.name));

    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: data,
        headers: { Accept: "application/json" },
      });
      const result = await response.json().catch(() => ({}));

      if (response.ok && result.ok) {
        try { sessionStorage.removeItem(STORAGE_KEY); } catch { /* egal */ }
        window.location.href = result.redirect || "/danke";
        return;
      }
      setStatus(result.message || "Das hat leider nicht geklappt. Bitte rufen Sie uns an oder schreiben Sie per WhatsApp.");
    } catch {
      setStatus("Keine Verbindung. Bitte prüfen Sie Ihr Internet oder rufen Sie uns direkt an.");
    }

    submitBtn.disabled = false;
    submitBtn.innerHTML = buttonHtml;
  });
})();
