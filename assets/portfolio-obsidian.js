"use strict";

const profile = {
  resumeUrl: "",
  email: "kg.studio1904@gmail.com",
  whatsappNumber: "+584244507834",
  instagramUrl: "",
  linkedinUrl: "",
  // Each certification accepts title, category, area, description, issuer, imageUrl and credentialUrl.
  certifications: [],
};
const reduce = matchMedia("(prefers-reduced-motion: reduce)");
const select = (selector) => document.querySelector(selector);
const selectAll = (selector) => [...document.querySelectorAll(selector)];
select("[data-year]").textContent = new Date().getFullYear();

function intro() {
  const screen = select(".intro");
  if (reduce.matches || location.hash || typeof screen.showModal !== "function")
    return;
  try {
    if (sessionStorage.getItem("kt-intro-seen")) return;
    sessionStorage.setItem("kt-intro-seen", "1");
  } catch {
    /* The intro still works with storage disabled. */
  }
  screen.showModal();
  const phases = selectAll(".intro-phase");
  const count = phases[0].querySelector("span");
  const bar = phases[0].querySelector("i");
  let current = -1;
  let frame = 0;
  let started = performance.now();
  const finish = () => {
    if (screen.open) screen.close();
  };
  const onPreference = () => {
    if (reduce.matches) finish();
  };
  screen.addEventListener(
    "close",
    () => {
      cancelAnimationFrame(frame);
      reduce.removeEventListener("change", onPreference);
    },
    { once: true },
  );
  reduce.addEventListener("change", onPreference);
  select(".intro-skip").addEventListener("click", finish);
  function advance(now) {
    const elapsed = now - started;
    if (elapsed >= 2460) {
      finish();
      return;
    }
    const phase = elapsed < 840 ? 0 : elapsed < 1570 ? 1 : 2;
    if (phase !== current) {
      phases.forEach((node, index) =>
        node.classList.toggle("show", index === phase),
      );
      current = phase;
    }
    if (phase === 0) {
      const progress = Math.min(1, elapsed / 700);
      count.textContent = Math.round(progress * 100) + "%";
      bar.style.transform = "scaleX(" + progress + ")";
    }
    if (elapsed >= 2180) phases[2].classList.remove("show");
    frame = requestAnimationFrame(advance);
  }
  frame = requestAnimationFrame(advance);
}

function typeHero() {
  const pair = [select("[data-hero-first]"), select("[data-hero-last]")];
  const lines = [
    ["Kleiver", "Torrealba"],
    ["Full Stack", "Developer"],
  ];
  let timer;
  let state = 0;
  function schedule(callback, delay) {
    timer = setTimeout(callback, delay);
  }
  function render(text) {
    pair.forEach((node, index) => {
      node.textContent = text[index];
    });
  }
  function write(index, length) {
    const words = lines[state];
    pair[index].textContent = words[index].slice(0, length);
    if (length < words[index].length)
      schedule(() => write(index, length + 1), 65);
    else if (index === 0) schedule(() => write(1, 1), 110);
    else if (state === 0) schedule(cycle, 4300);
    else
      schedule(() => {
        state = 0;
        cycle(false);
      }, 2700);
  }
  function cycle(toggle = true) {
    if (toggle) state = 1;
    render(["", ""]);
    write(0, 1);
  }
  function sync() {
    clearTimeout(timer);
    render(lines[0]);
    if (!reduce.matches) schedule(cycle, 2300);
  }
  reduce.addEventListener("change", sync);
  sync();

  const about = select(".about-type");
  const observer = new IntersectionObserver(
    (records) => {
      if (!records.some((record) => record.isIntersecting)) return;
      observer.disconnect();
      if (reduce.matches) return;
      let offset = 0;
      for (const node of [...about.childNodes]) {
        const target =
          node.nodeType === Node.TEXT_NODE
            ? document.createElement("span")
            : node;
        const letters = [...node.textContent.trim()].map((character) => {
          const letter = document.createElement("span");
          letter.textContent = character;
          if (character !== " ")
            letter.animate([{ opacity: 0 }, { opacity: 1 }], {
              duration: 145,
              delay: offset,
              fill: "both",
              easing: "ease-out",
            });
          offset += 32;
          return letter;
        });
        target.replaceChildren(...letters);
        if (node !== target)
          node.replaceWith(target, document.createTextNode(" "));
      }
    },
    { threshold: 0.4 },
  );
  observer.observe(about);
  reduce.addEventListener("change", () => {
    if (reduce.matches)
      for (const a of about.getAnimations({ subtree: true })) a.cancel();
  });
}

function carousel() {
  const flow = select(".coverflow");
  const stage = flow.querySelector(".coverflow-stage");
  const slides = [...stage.children];
  const details = [...flow.querySelector(".project-details").children];
  const dots = [...flow.querySelectorAll("[data-project]")];
  const controls = flow.querySelector(".carousel-controls");
  let active = 0;
  let start;
  const count = slides.length;
  function show(index, animate = true) {
    active = (index + count) % count;
    for (let i = 0; i < count; i += 1) {
      const position = ((i - active + 1 + count) % count) - 1;
      slides[i].dataset.position = String(position);
      slides[i].inert = position !== 0;
      slides[i].setAttribute("aria-hidden", String(position !== 0));
      details[i].classList.remove("enter");
      details[i].inert = position !== 0;
      details[i].setAttribute("aria-hidden", String(position !== 0));
      dots[i].setAttribute("aria-pressed", String(i === active));
    }
    if (animate) details[active].classList.add("enter");
    flow.dataset.active = String(active);
  }
  function followHash() {
    const id = location.hash.slice(1);
    const index = details.findIndex(
      (detail) => detail.querySelector("h3").id === id,
    );
    if (index !== -1) show(index, false);
  }
  flow.classList.add("enhanced");
  controls.hidden = false;
  show(0, false);
  followHash();
  window.addEventListener("hashchange", followHash);
  for (const b of flow.querySelectorAll("[data-step]"))
    b.addEventListener("click", () => show(active + Number(b.dataset.step)));
  dots.forEach((b, i) => b.addEventListener("click", () => show(i)));
  flow.addEventListener("keydown", (event) => {
    if (!["ArrowLeft", "ArrowRight", "Home", "End"].includes(event.key)) return;
    event.preventDefault();
    show(
      {
        ArrowLeft: active - 1,
        ArrowRight: active + 1,
        Home: 0,
        End: count - 1,
      }[event.key],
    );
  });
  stage.addEventListener("pointerdown", (event) => {
    if (
      !event.isPrimary ||
      event.button !== 0 ||
      event.target.closest("button,a")
    )
      return;
    start = { id: event.pointerId, x: event.clientX, y: event.clientY };
    stage.setPointerCapture(event.pointerId);
  });
  stage.addEventListener("pointerup", (event) => {
    if (start?.id !== event.pointerId) return;
    const dx = event.clientX - start.x,
      dy = event.clientY - start.y;
    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.25)
      show(active + (dx < 0 ? 1 : -1));
    start = undefined;
  });
  stage.addEventListener("pointercancel", () => {
    start = undefined;
  });
}

function pendulum() {
  const rig = select(".credential-rig"),
    badge = select(".credential");
  let angle = 7,
    speed = 0,
    previous = 0,
    frame = 0,
    drag = null,
    nudge = 0,
    visible = true;
  function step(now) {
    const dt = previous ? Math.min(0.032, (now - previous) / 1000) : 0.016;
    previous = now;
    if (!drag) {
      const target = 6 + Math.sin(now / 850) * 4 + nudge;
      speed += ((target - angle) * 12 - speed * 3.5) * dt;
      angle += speed * dt;
      nudge *= Math.exp(-dt * 2.5);
    }
    rig.style.transform = "rotate(" + angle + "deg)";
    frame = requestAnimationFrame(step);
  }
  function sync() {
    cancelAnimationFrame(frame);
    previous = 0;
    if (!reduce.matches && !document.hidden && visible)
      frame = requestAnimationFrame(step);
    if (reduce.matches) {
      drag = null;
      rig.style.removeProperty("transform");
    }
  }
  badge.addEventListener("pointerdown", (event) => {
    if (reduce.matches || !event.isPrimary || event.button !== 0) return;
    const top = rig.parentElement.getBoundingClientRect();
    drag = {
      id: event.pointerId,
      x: event.clientX,
      angle,
      time: event.timeStamp,
      distance: Math.max(150, event.clientY - top.top),
    };
    badge.setPointerCapture(event.pointerId);
  });
  badge.addEventListener("pointermove", (event) => {
    if (!drag || event.pointerId !== drag.id) return;
    const next = Math.max(
      -25,
      Math.min(
        25,
        drag.angle - ((event.clientX - drag.x) * 65) / drag.distance,
      ),
    );
    speed = Math.max(
      -175,
      Math.min(
        175,
        ((next - angle) * 1000) / Math.max(12, event.timeStamp - drag.time),
      ),
    );
    drag.time = event.timeStamp;
    angle = next;
  });
  badge.addEventListener("lostpointercapture", () => {
    drag = null;
  });
  badge.addEventListener("pointerenter", (event) => {
    if (event.pointerType === "mouse" && !reduce.matches) nudge = -8;
  });
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    sync();
  }).observe(rig.parentElement);
  reduce.addEventListener("change", sync);
  document.addEventListener("visibilitychange", sync);
  sync();
}

function techOrbit() {
  const orbit = select(".orbit"),
    nodes = [...orbit.querySelectorAll("li")],
    tip = select(".tech-tooltip");
  let size,
    angle = 0,
    rate = 1,
    last = 0,
    id = 0,
    visible = false,
    focused = null,
    hovered = null;
  function showTip() {
    const target = focused || hovered;
    for (const item of orbit.querySelectorAll(".tech-item")) {
      if (item === target) item.setAttribute("aria-describedby", tip.id);
      else item.removeAttribute("aria-describedby");
    }
    tip.hidden = !target;
    if (target) tip.textContent = target.dataset.description;
  }
  for (const item of orbit.querySelectorAll(".tech-item")) {
    item.addEventListener("mouseenter", () => {
      hovered = item;
      showTip();
    });
    item.addEventListener("mouseleave", () => {
      hovered = null;
      showTip();
    });
    item.addEventListener("focus", () => {
      focused = item;
      showTip();
    });
    item.addEventListener("blur", () => {
      focused = null;
      showTip();
    });
    item.addEventListener("click", () => {
      focused = item;
      showTip();
    });
    item.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        focused = null;
        hovered = null;
        showTip();
      }
    });
  }
  function tick(now) {
    const dt = last ? Math.min(0.05, (now - last) / 1000) : 0;
    last = now;
    const nextRate = focused ? 0 : hovered ? 0.05 : 1;
    rate += (nextRate - rate) * (1 - Math.exp(-dt * 9));
    angle += dt * rate * 0.37;
    const radius = size.width * 0.37;
    nodes.forEach((node, i) => {
      const t = angle + (i * 2 * Math.PI) / nodes.length;
      const x = Math.cos(t) * radius,
        depth = Math.sin(t);
      const y = depth * size.height * 0.23 - x * 0.21;
      const z = depth * 100;
      const scale = 800 / (800 - z);
      node.style.transform =
        "translate3d(calc(-50% + " +
        x +
        "px),calc(-50% + " +
        y +
        "px),0) scale(" +
        scale +
        ")";
      node.style.opacity = String(0.75 + (depth + 1) * 0.125);
      node.style.zIndex = String(2 + Math.round((depth + 1) * 10));
    });
    id = requestAnimationFrame(tick);
  }
  function sync() {
    cancelAnimationFrame(id);
    last = 0;
    orbit.classList.toggle("is-orbiting", !reduce.matches);
    if (reduce.matches)
      nodes.forEach((node) => {
        node.style.removeProperty("transform");
        node.style.removeProperty("opacity");
        node.style.removeProperty("z-index");
      });
    else if (size && visible && !document.hidden)
      id = requestAnimationFrame(tick);
  }
  new ResizeObserver(([entry]) => {
    size = entry.contentRect;
    sync();
  }).observe(orbit);
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    sync();
  }).observe(orbit);
  reduce.addEventListener("change", sync);
  document.addEventListener("visibilitychange", sync);
}

function stars() {
  const canvas = select(".sky");
  const context = canvas.getContext("2d");
  if (!context) return;
  const points = Array.from({ length: 56 }, () => [
    Math.random(),
    Math.random(),
    0.3 + Math.random() * 0.85,
    0.14 + Math.random() * 0.32,
  ]);
  let pending = false;
  function paint() {
    pending = false;
    const density = Math.min(1.5, window.devicePixelRatio || 1);
    const width = canvas.clientWidth,
      tileHeight = canvas.clientHeight / 2;
    canvas.width = Math.round(width * density);
    canvas.height = Math.round(tileHeight * 2 * density);
    context.scale(density, density);
    for (const [x, y, r, alpha] of points) {
      context.fillStyle = "rgba(255,217,192," + alpha + ")";
      for (const offset of [0, tileHeight]) {
        context.beginPath();
        context.arc(x * width, y * tileHeight + offset, r, 0, 2 * Math.PI);
        context.fill();
      }
    }
  }
  new ResizeObserver(() => {
    if (!pending) {
      pending = true;
      requestAnimationFrame(paint);
    }
  }).observe(canvas);
}

function linksAndContact() {
  const external = (label, url) => {
    const anchor = document.createElement("a");
    anchor.textContent = label;
    anchor.href = url;
    return anchor;
  };
  if (profile.resumeUrl) select("[data-resume]").href = profile.resumeUrl;
  else
    select("[data-resume]").addEventListener("click", (event) => {
      if (typeof select(".resume").showModal === "function") {
        event.preventDefault();
        select(".resume").showModal();
      }
    });
  const number = profile.whatsappNumber.replace(/[^0-9]/g, "");
  const whatsapp = number ? "https://wa.me/" + number : "";
  const email = profile.email ? "mailto:" + profile.email : "";
  for (const [channel, url] of [
    ["whatsapp", whatsapp],
    ["instagram", profile.instagramUrl],
    ["email", email],
  ]) {
    if (!url) continue;
    const link = select(`[data-social="${channel}"]`);
    link.href = url;
    link.hidden = false;
    link.removeAttribute("aria-disabled");
    link.removeAttribute("title");
  }
  if (profile.linkedinUrl) {
    const link = external("in", profile.linkedinUrl);
    link.className = "social";
    link.setAttribute("aria-label", "LinkedIn");
    select(".socials").append(link);
  }
  function contactItem(label, value, url) {
    const row = document.createElement("div"),
      term = document.createElement("dt"),
      data = document.createElement("dd");
    term.textContent = label;
    data.append(external(value, url));
    row.append(term, data);
    select(".contact-items").prepend(row);
  }
  if (whatsapp) contactItem("WhatsApp", "+" + number, whatsapp);
  if (email) contactItem("Email", profile.email, email);
  const grid = select(".certificate-grid");
  if (profile.certifications.length) grid.replaceChildren();
  for (const credential of profile.certifications) {
    const card = document.createElement("article");
    card.className = "certificate-card";
    if (credential.imageUrl) {
      const image = document.createElement("img");
      image.src = credential.imageUrl;
      image.alt = credential.title;
      image.loading = "lazy";
      card.append(image);
    }
    const meta = document.createElement("p"),
      title = document.createElement("h3"),
      description = document.createElement("p"),
      footer = document.createElement("footer");
    meta.className = "credential-meta";
    for (const value of [credential.category, credential.area]) {
      const label = document.createElement("span");
      label.textContent = value || "";
      meta.append(label);
    }
    title.textContent = credential.title;
    description.textContent = credential.description;
    footer.append(credential.issuer);
    if (credential.credentialUrl)
      footer.append(external("View Credential ↗", credential.credentialUrl));
    card.append(meta, title, description, footer);
    grid.append(card);
  }
  const form = select(".contact-form"),
    status = form.querySelector(".form-status"),
    backup = form.querySelector(".message-copy");
  if (number)
    form.querySelector("button").textContent = "Send Message via WhatsApp";
  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    const data = new FormData(form);
    const values = ["name", "email", "subject", "message"].map((k) =>
      String(data.get(k)).trim(),
    );
    const [name, email, subject, message] = values;
    if (!name || !subject || !message) {
      status.textContent = "Completa el nombre, el asunto y el mensaje.";
      return;
    }
    const text = [
      "Nombre: " + name,
      email && "Correo: " + email,
      "Asunto: " + subject,
      "",
      message,
    ]
      .filter((v, i) => v || i === 3)
      .join("\n");
    if (number) {
      const link = external(
        "WhatsApp",
        whatsapp + "?text=" + encodeURIComponent(text),
      );
      link.target = "_blank";
      link.rel = "noopener";
      link.click();
      status.textContent = "Mensaje preparado para WhatsApp.";
      return;
    }
    try {
      await navigator.clipboard.writeText(text);
      status.textContent = "Mensaje copiado.";
    } catch {
      backup.hidden = false;
      backup.value = text;
      backup.focus();
      backup.select();
      status.textContent = "Selecciona y copia el mensaje preparado.";
    }
  });
}

function navigation() {
  const links = selectAll(".nav-frame nav a");
  function sync() {
    let active = links[0];
    for (const link of links)
      if (
        document.querySelector(link.hash).getBoundingClientRect().top <=
        innerHeight * 0.38
      )
        active = link;
    for (const link of links) {
      if (link === active) link.setAttribute("aria-current", "location");
      else link.removeAttribute("aria-current");
    }
  }
  let pending = false;
  const update = () => {
    if (!pending)
      requestAnimationFrame(() => {
        pending = false;
        sync();
      });
    pending = true;
  };
  window.addEventListener("scroll", update, { passive: true });
  window.addEventListener("resize", update);
  window.addEventListener("hashchange", update);
  sync();
}

intro();
typeHero();
carousel();
pendulum();
techOrbit();
stars();
linksAndContact();
navigation();
