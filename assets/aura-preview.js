(() => {
  const preview = document.querySelector(
    '[data-component="AuraPreviewAnimation"]',
  );
  const playback = preview.querySelector(".aura-playback");
  const caption = preview.querySelector(".aura-static-caption");
  const reduced = matchMedia("(prefers-reduced-motion: reduce)");

  const syncPlayback = () => {
    playback.hidden = reduced.matches;
    caption.hidden = !reduced.matches;
  };

  playback.addEventListener("click", () => {
    const paused = preview.classList.toggle("is-paused");
    playback.textContent = paused ? "Reanudar animación" : "Pausar animación";
  });

  reduced.addEventListener("change", syncPlayback);
  syncPlayback();
})();
