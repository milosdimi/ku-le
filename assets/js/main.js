/**
 * Ku-Le Cars – Haupt-Script (kein Framework).
 * 1. Mobile Navigation   2. Header beim Scrollen   3. Nach-oben-Button
 * 4. Einblend-Animation  5. Formular-Versand  6. Hero-Effekte
 */
document.addEventListener("DOMContentLoaded", () => {
  initNavigation();
  initHeaderAndTopButton();
  initReveal();
  initHero();
  document.querySelectorAll("form[data-ajax]").forEach(initForm);
});

/* ---------- 1. Mobile Navigation ---------- */
function initNavigation() {
  const toggle = document.querySelector("[data-nav-toggle]");
  const nav = document.querySelector("[data-nav]");
  if (!toggle || !nav) return;

  const setOpen = (open) => {
    toggle.setAttribute("aria-expanded", String(open));
    nav.classList.toggle("is-open", open);
  };

  toggle.addEventListener("click", () => {
    setOpen(toggle.getAttribute("aria-expanded") !== "true");
  });

  // Menü schließen bei Klick auf einen Link oder mit Escape
  nav.addEventListener("click", (event) => {
    if (event.target.closest("a")) setOpen(false);
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setOpen(false);
  });
}

/* ---------- 2. + 3. Header-Schatten & Nach-oben-Button ---------- */
function initHeaderAndTopButton() {
  const header = document.querySelector("[data-header]");
  const topButton = document.querySelector("[data-to-top]");

  const update = () => {
    const y = window.scrollY;
    header?.classList.toggle("is-scrolled", y > 40);
    if (topButton) topButton.hidden = y < 600;
  };

  window.addEventListener("scroll", update, { passive: true });
  update();

  topButton?.addEventListener("click", () => {
    window.scrollTo({ top: 0 });
    document.querySelector("#inhalt")?.focus({ preventScroll: true });
  });
}

/* ---------- 4. Einblend-Animation ---------- */
// Nur Elemente, die beim Laden noch NICHT sichtbar sind, werden animiert.
// Ohne JavaScript ist alles normal sichtbar.
function initReveal() {
  const items = document.querySelectorAll("[data-reveal]");
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (!("IntersectionObserver" in window) || reduced) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.15, rootMargin: "0px 0px -40px 0px" }
  );

  items.forEach((item) => {
    if (item.getBoundingClientRect().top < window.innerHeight) return;
    item.classList.add("reveal");
    observer.observe(item);
  });
}

/* ---------- 5. Formular-Versand ---------- */
// Funktioniert auch ohne JS (normales POST an /send.php mit Weiterleitung).
// Mit JS: kein Seitenwechsel bei Fehlern, Lade-Status, klare Meldungen.
function initForm(form) {
  const status = form.querySelector("[data-form-status]");
  const button = form.querySelector('[type="submit"]');
  const buttonText = button?.innerHTML;

  const showStatus = (message, type) => {
    if (!status) return;
    status.textContent = message;
    status.className = "form-status is-" + type;
    status.focus?.();
  };

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    // Browser-Validierung (required, type=email …)
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    button.disabled = true;
    button.textContent = "Wird gesendet …";
    showStatus("", "info");

    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        headers: { Accept: "application/json" },
      });
      const result = await response.json().catch(() => ({}));

      if (response.ok && result.ok) {
        window.location.href = result.redirect || "/danke";
        return;
      }
      showStatus(result.message || "Das hat leider nicht geklappt. Bitte rufen Sie uns an oder schreiben Sie per WhatsApp.", "error");
    } catch {
      showStatus("Keine Verbindung. Bitte prüfen Sie Ihr Internet oder rufen Sie uns direkt an.", "error");
    }

    button.disabled = false;
    button.innerHTML = buttonText;
  });
}

/* ---------- 6. Hero: Parallax, Maus-Licht, wechselndes Wort, optionales Video ---------- */
function initHero() {
  const hero = document.querySelector("[data-hero]");
  if (!hero) return;
  const calm = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const img = hero.querySelector("[data-hero-img]");

  // Wechselndes Wort ("Autos" → "Motorrädern" → …)
  const rotator = hero.querySelector("[data-rotator]");
  if (rotator && !calm) {
    const words = rotator.dataset.words.split("|");
    let index = words.length - 1; // startet mit dem Wort, das schon dasteht
    setInterval(() => {
      if (document.hidden) return;
      index = (index + 1) % words.length;
      rotator.classList.add("is-out");
      setTimeout(() => {
        rotator.textContent = words[index];
        rotator.classList.replace("is-out", "is-in");
        rotator.getBoundingClientRect(); // Startposition übernehmen
        rotator.classList.remove("is-in");
      }, 350);
    }, 2600);
  }

  if (calm) return;

  // Parallax: Bild scrollt langsamer als die Seite
  let ticking = false;
  const media = () => hero.querySelectorAll(".hero__img");
  window.addEventListener("scroll", () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {
      const y = Math.min(window.scrollY, hero.offsetHeight);
      media().forEach((el) => (el.style.translate = `0 ${y * 0.3}px`));
      ticking = false;
    });
  }, { passive: true });

  // Licht folgt der Maus (nur mit Maus, nicht am Handy)
  if (window.matchMedia("(pointer: fine)").matches) {
    hero.addEventListener("pointermove", (event) => {
      const rect = hero.getBoundingClientRect();
      hero.style.setProperty("--mx", `${event.clientX - rect.left}px`);
      hero.style.setProperty("--my", `${event.clientY - rect.top}px`);
      hero.classList.add("is-pointer");
    });
    hero.addEventListener("pointerleave", () => hero.classList.remove("is-pointer"));
  }

  // Video nur am Desktop und nicht im Datensparmodus laden
  const src = hero.dataset.video;
  const saveData = navigator.connection && navigator.connection.saveData;
  if (src && img && !saveData && window.matchMedia("(min-width: 768px)").matches) {
    const video = document.createElement("video");
    Object.assign(video, { muted: true, loop: true, playsInline: true, autoplay: true, preload: "auto" });
    video.className = "hero__img hero__video";
    video.setAttribute("aria-hidden", "true");
    video.src = src;
    video.addEventListener("playing", () => video.classList.add("is-playing"), { once: true });
    img.after(video);
    video.play().catch(() => video.remove());
  }
}
