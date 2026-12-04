const header = document.getElementById("site-header");
const heroSection = document.getElementById("inicio");
const heroStage = document.getElementById("hero-stage");
const navLinks = Array.from(document.querySelectorAll('.nav a[href^="#"]'));
const sections = Array.from(document.querySelectorAll("main > section"));
const filterButtons = Array.from(document.querySelectorAll(".filter-pill"));
const productCards = Array.from(document.querySelectorAll("#menu-grid .product"));
const modal = document.getElementById("photo-modal");
const modalTitle = document.getElementById("modal-title");
const modalImage = document.getElementById("modal-image");
const modalDesc = document.getElementById("modal-desc");
const modalClose = document.getElementById("modal-close");

function setActiveNav(sectionId) {
  navLinks.forEach(link => {
    if (link.getAttribute("href") === `#${sectionId}`) {
      link.setAttribute("aria-current", "page");
    } else {
      link.removeAttribute("aria-current");
    }
  });
}

if ("IntersectionObserver" in window && sections.length) {
  const observer = new IntersectionObserver(
    entries => {
      const visible = entries
        .filter(entry => entry.isIntersecting)
        .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
      if (visible[0]?.target?.id) {
        setActiveNav(visible[0].target.id);
      }
    },
    { rootMargin: "-25% 0px -55% 0px", threshold: [0.1, 0.35, 0.6] }
  );
  sections.forEach(section => observer.observe(section));
}

let scrollTicking = false;

function updateScrollEffects() {
  scrollTicking = false;
  const scrollY = window.scrollY || window.pageYOffset || 0;

  if (header) {
    header.classList.toggle("is-scrolled", scrollY > 24);
  }

  if (heroStage && heroSection) {
    const heroHeight = Math.max(heroSection.offsetHeight, 480);
    const fadeDistance = heroHeight * 0.68;
    const progress = Math.min(Math.max(scrollY / fadeDistance, 0), 1);
    heroStage.style.setProperty("--hero-fade", progress.toFixed(4));
  }
}

function onScroll() {
  if (!scrollTicking) {
    scrollTicking = true;
    window.requestAnimationFrame(updateScrollEffects);
  }
}

window.addEventListener("scroll", onScroll, { passive: true });
window.addEventListener("resize", onScroll, { passive: true });
updateScrollEffects();

let activeCategory = "todos";

function applyMenuFilter(category) {
  if (category === activeCategory) return;
  activeCategory = category;

  filterButtons.forEach(btn => {
    btn.setAttribute("aria-pressed", String(btn.dataset.filter === category));
  });

  let visibleIndex = 0;
  productCards.forEach(card => {
    card.classList.remove("is-entering");
    const matches = category === "todos" || card.dataset.category === category;
    card.hidden = !matches;
    if (matches) {
      card.style.setProperty("--enter-index", String(visibleIndex));
      visibleIndex += 1;
    }
  });

  if (productCards.length) {
    void productCards[0].parentElement?.offsetWidth;
  }

  productCards.forEach(card => {
    if (!card.hidden) {
      card.classList.add("is-entering");
    }
  });
}

productCards.forEach(card => {
  card.addEventListener("animationend", () => {
    card.classList.remove("is-entering");
  });
});

filterButtons.forEach(button => {
  button.addEventListener("click", () => {
    applyMenuFilter(button.dataset.filter || "todos");
  });
});

// El módulo de tienda actualiza el indicador con el horario semanal compartido.

if (modal && modalTitle && modalImage && modalDesc) {
  document.addEventListener("click", event => {
    const trigger = event.target.closest("[data-lightbox-src]");
    if (!trigger) return;

    modalTitle.textContent = trigger.dataset.lightboxTitle || "";
    modalImage.src = trigger.dataset.lightboxSrc || "";
    modalImage.alt = trigger.querySelector("img")?.alt || trigger.dataset.lightboxTitle || "";
    modalDesc.textContent = trigger.dataset.lightboxDesc || "";

    if (typeof modal.showModal === "function") {
      modal.showModal();
    }
  });

  modalClose?.addEventListener("click", () => modal.close());
  modal.addEventListener("click", event => {
    if (event.target === modal) modal.close();
  });
}
