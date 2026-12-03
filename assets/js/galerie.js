/**
 * Fotogalerie auf der Fahrzeug-Detailseite.
 * Ohne JavaScript: Fotos lassen sich wischen/scrollen (CSS scroll-snap).
 * Mit JavaScript: Pfeile, Vorschaubilder, Zähler "2 / 7", Pfeiltasten.
 */
(() => {
  const gallery = document.querySelector("[data-gallery]");
  if (!gallery) return;

  const track = gallery.querySelector("[data-gallery-track]");
  const slides = [...track.children];
  if (slides.length < 2) return;

  const prev = gallery.querySelector("[data-gallery-prev]");
  const next = gallery.querySelector("[data-gallery-next]");
  const count = gallery.querySelector("[data-gallery-count]");
  const thumbsBox = document.querySelector("[data-gallery-thumbs]");
  const thumbs = thumbsBox ? [...thumbsBox.children] : [];

  let current = 0;

  prev.hidden = false;
  next.hidden = false;
  if (thumbsBox) thumbsBox.hidden = false;

  function goTo(index) {
    index = (index + slides.length) % slides.length;
    track.scrollTo({ left: slides[index].offsetLeft, behavior: "smooth" });
  }

  function update(index) {
    current = index;
    count.textContent = `${index + 1} / ${slides.length}`;
    thumbs.forEach((thumb, i) => thumb.setAttribute("aria-current", i === index ? "true" : "false"));
    // Aktives Vorschaubild in die Mitte der Leiste (nur waagrecht – Seite springt nicht)
    const thumb = thumbs[index];
    if (thumb) {
      thumbsBox.scrollTo({ left: thumb.offsetLeft - (thumbsBox.clientWidth - thumb.clientWidth) / 2, behavior: "smooth" });
    }
  }

  prev.addEventListener("click", () => goTo(current - 1));
  next.addEventListener("click", () => goTo(current + 1));
  thumbs.forEach((thumb, i) => thumb.addEventListener("click", () => goTo(i)));

  track.addEventListener("keydown", (event) => {
    if (event.key === "ArrowLeft") { event.preventDefault(); goTo(current - 1); }
    if (event.key === "ArrowRight") { event.preventDefault(); goTo(current + 1); }
  });

  // Welches Foto ist gerade sichtbar? (auch beim Wischen am Handy)
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) update(slides.indexOf(entry.target));
    });
  }, { root: track, threshold: 0.6 });
  slides.forEach((slide) => observer.observe(slide));

  update(0);
})();
