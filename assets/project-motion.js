(() => {
  const burgerModule = new URL("./burger-showcase.mjs", document.currentScript.src);
  const reducedMotion = matchMedia("(prefers-reduced-motion: reduce)");
  const hover = matchMedia("(hover: hover) and (pointer: fine)");
  const currency = new Intl.NumberFormat("es-ES", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });

  function easeOut(progress) {
    // Invert the x coordinate of cubic-bezier(0.16, 1, 0.3, 1).
    let low = 0;
    let high = 1;
    for (let i = 0; i < 12; i += 1) {
      const t = (low + high) / 2;
      const inverse = 1 - t;
      const x = 0.48 * inverse ** 2 * t + 0.9 * inverse * t ** 2 + t ** 3;
      if (x < progress) low = t;
      else high = t;
    }
    return 1 - (1 - (low + high) / 2) ** 3;
  }

  function finishOnAnimation(element, name, finish, signal) {
    element.addEventListener("animationend", (event) => {
      if (event.target === element && event.animationName === name) finish();
    }, { signal });
  }

  function alignToCover(figure, layer, signal) {
    const cover = figure.firstElementChild;
    function align() {
      const css = getComputedStyle(cover);
      const left = parseFloat(css.paddingLeft);
      const top = parseFloat(css.paddingTop);
      const boxWidth = cover.clientWidth - left - parseFloat(css.paddingRight);
      const boxHeight = cover.clientHeight - top - parseFloat(css.paddingBottom);
      const ratio = (cover.naturalWidth || Number(cover.getAttribute("width"))) /
        (cover.naturalHeight || Number(cover.getAttribute("height")));
      if (boxWidth <= 0 || boxHeight <= 0 || !(ratio > 0)) return;
      const width = Math.min(boxWidth, boxHeight * ratio);
      const height = width / ratio;
      layer.style.setProperty("--cover-x", `${cover.offsetLeft + left + (boxWidth - width) / 2}px`);
      layer.style.setProperty("--cover-y", `${cover.offsetTop + top + (boxHeight - height) / 2}px`);
      layer.style.setProperty("--cover-width", `${width}px`);
      layer.style.setProperty("--cover-height", `${height}px`);
    }
    align();
    const resize = new ResizeObserver(align);
    resize.observe(figure);
    resize.observe(cover);
    signal.addEventListener("abort", () => resize.disconnect(), { once: true });
  }

  function QuotesDashboardMotion(figure, signal, finish) {
    const chart = figure.querySelector(".quotes-motion");
    const counters = [...chart.querySelectorAll("[data-value]")].map((label, index) => ({
      text: label.firstChild,
      total: Number(label.dataset.value),
      isCurrency: index === 0,
      delay: index === 0 ? 1200 : 1200 + (index - 1) * 80,
    }));
    const started = performance.now();
    let frame;

    function tick(now) {
      const elapsed = now - started;
      for (const { text, total, isCurrency, delay } of counters) {
        const progress = (elapsed - delay) / 900;
        const value = progress <= 0 ? 0 : progress >= 1 ? total : total * easeOut(progress);
        const next = isCurrency ? `$${currency.format(value)}` : String(Math.round(value));
        if (text.data !== next) text.data = next;
      }
      if (elapsed < 2340) frame = requestAnimationFrame(tick);
    }

    finishOnAnimation(chart.querySelector(".quotes-motion__tip"), "quotes-tip", finish, signal);
    signal.addEventListener("abort", () => cancelAnimationFrame(frame), { once: true });
    // Resolve the hidden state before replaying so an in-flight CSS timeline restarts.
    getComputedStyle(chart).display;
    alignToCover(figure, chart, signal);
    tick(started);
    figure.dataset.motion = "quotes";
  }

  function burgerVideo(figure, render, path, signal, finish, ready, waitForMedia) {
    const video = document.createElement("video");
    video.muted = true;
    video.playsInline = true;
    video.disablePictureInPicture = true;
    video.src = path;
    render.append(video);
    video.addEventListener("ended", finish, { signal });
    video.addEventListener("error", finish, { signal });
    video.addEventListener("waiting", waitForMedia, { signal });
    video.addEventListener("playing", () => {
      ready();
      figure.dataset.motion = "media";
    }, { signal });
    signal.addEventListener("abort", () => {
      video.pause();
      video.removeAttribute("src");
      video.load();
    }, { once: true });
    video.play().catch(() => { if (!signal.aborted) finish(); });
  }

  function burgerFrames(figure, render, path, count, fps, signal, finish, ready) {
    const cache = new Map();
    const bufferSize = 12;
    let nextToLoad = 0;
    let started;
    let displayed = -1;
    let frame;

    function buffer(index) {
      nextToLoad = Math.max(nextToLoad, index);
      while (nextToLoad < Math.min(count, index + bufferSize)) {
        const img = new Image();
        img.decoding = "async";
        img.alt = "";
        const entry = { img, decoded: false };
        const key = nextToLoad++;
        cache.set(key, entry);
        img.src = path.replace("{frame}", String(key + 1).padStart(4, "0"));
        img.decode().then(() => { entry.decoded = true; }, () => {
          if (!signal.aborted && cache.has(key)) finish();
        });
      }
    }

    function draw(now) {
      if (started === undefined) {
        if (!cache.get(0).decoded) {
          frame = requestAnimationFrame(draw);
          return;
        }
        started = now;
        ready();
        figure.dataset.motion = "media";
      }

      const index = Math.floor((now - started) * fps / 1000);
      if (index >= count) {
        finish();
        return;
      }
      buffer(index);
      // Keep the last decoded frame visible while the next frame is loading.
      for (let candidate = index; candidate > displayed && candidate >= index - bufferSize; candidate -= 1) {
        const entry = cache.get(candidate);
        if (!entry?.decoded) continue;
        render.replaceChildren(entry.img);
        displayed = candidate;
        break;
      }
      for (const [key, entry] of cache) {
        if (key >= Math.max(displayed, index - bufferSize)) break;
        cache.delete(key);
        entry.img.removeAttribute("src");
      }
      frame = requestAnimationFrame(draw);
    }

    signal.addEventListener("abort", () => {
      cancelAnimationFrame(frame);
      for (const { img } of cache.values()) img.removeAttribute("src");
      cache.clear();
    }, { once: true });
    buffer(0);
    frame = requestAnimationFrame(draw);
  }

  function BurgerShowcaseMotion(figure, signal, finish) {
    const { video, frames, frameCount, frameFps = "30" } = figure.dataset;
    if (!video && !frames) {
      let replay;
      import(burgerModule.href).then(({ mountBurgerShowcase }) => {
        if (!signal.aborted) replay = mountBurgerShowcase(figure, signal, finish);
      }).catch(() => { if (!signal.aborted) finish(); });
      return () => replay?.();
    }

    const count = Number(frameCount);
    const fps = Number(frameFps);
    if (!video && (!frames.includes("{frame}") || !Number.isInteger(count) || count < 1 || !(fps > 0 && fps <= 60))) {
      finish();
      return;
    }

    const render = document.createElement("div");
    render.className = "burger-motion__render";
    figure.append(render);
    render.setAttribute("aria-hidden", "true");
    alignToCover(figure, render, signal);
    let timeout;
    const ready = () => clearTimeout(timeout);
    const waitForMedia = () => {
      ready();
      timeout = setTimeout(finish, 8000);
    };
    waitForMedia();
    signal.addEventListener("abort", () => {
      ready();
      render.remove();
    }, { once: true });
    if (video) burgerVideo(figure, render, video, signal, finish, ready, waitForMedia);
    else burgerFrames(figure, render, frames, count, fps, signal, finish, ready);
  }

  function connectPreview(figure, play, lifetime, replayOnHover = false) {
    const slide = figure.closest(".slide");
    const replay = figure.querySelector(".project-motion__replay");
    const intro = document.querySelector(".intro");
    const { signal } = lifetime;
    let visible = false;
    let wasEligible = false;
    let currentRun;
    let replayScene;

    function stop() {
      delete figure.dataset.motion;
      currentRun?.abort();
      currentRun = undefined;
      replayScene = undefined;
    }

    const isActive = () => !slide.dataset.position || slide.dataset.position === "0";
    function start() {
      if (reducedMotion.matches || !isActive() || intro?.open) return;
      if (replayScene) {
        replayScene();
        return;
      }
      stop();
      currentRun = new AbortController();
      const run = currentRun;
      const restart = play(figure, run.signal, () => { if (currentRun === run) stop(); });
      if (currentRun === run) replayScene = restart;
    }

    function sync() {
      replay.hidden = reducedMotion.matches;
      const eligible = !reducedMotion.matches && visible && isActive() && !document.hidden && !intro?.open;
      if (!eligible) stop();
      else if (!wasEligible) start();
      wasEligible = eligible;
    }

    const intersection = new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting && entry.intersectionRatio >= 0.4;
      sync();
    }, { threshold: 0.4 });
    intersection.observe(figure);
    const position = new MutationObserver(sync);
    position.observe(slide, { attributes: true, attributeFilter: ["data-position"] });
    replay.addEventListener("click", start, { signal });
    if (replayOnHover) {
      figure.addEventListener("pointerenter", (event) => {
        if (hover.matches && event.pointerType === "mouse" && visible && (!currentRun || figure.dataset.motion === "burger-final")) start();
      }, { signal });
    }
    reducedMotion.addEventListener("change", sync, { signal });
    document.addEventListener("visibilitychange", sync, { signal });
    intro?.addEventListener("close", sync, { signal });
    signal.addEventListener("abort", () => {
      intersection.disconnect();
      position.disconnect();
      stop();
      replay.hidden = true;
    }, { once: true });
    sync();
  }

  const components = { QuotesDashboardMotion, BurgerShowcaseMotion };
  let lifetime;

  function mount() {
    if (!window.IntersectionObserver || !window.ResizeObserver || lifetime) return;
    lifetime = new AbortController();
    const previews = [...document.querySelectorAll("[data-component]")].filter((figure) =>
      Object.hasOwn(components, figure.dataset.component),
    );
    const byFigure = new Map();
    for (const figure of previews) {
      const connection = new AbortController();
      byFigure.set(figure, connection);
      const name = figure.dataset.component;
      connectPreview(figure, components[name], connection, name === "BurgerShowcaseMotion");
    }
    const removals = new MutationObserver(() => {
      for (const [figure, connection] of byFigure) {
        if (figure.isConnected) continue;
        connection.abort();
        byFigure.delete(figure);
      }
      if (!byFigure.size) removals.disconnect();
    });
    removals.observe(document.body, { childList: true, subtree: true });
    lifetime.signal.addEventListener("abort", () => {
      removals.disconnect();
      for (const connection of byFigure.values()) connection.abort();
    }, { once: true });
  }

  window.addEventListener("pagehide", () => {
    lifetime?.abort();
    lifetime = undefined;
  });
  window.addEventListener("pageshow", mount);
  mount();
})();
