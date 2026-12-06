const hero = document.getElementById('inicio');
const scene = hero.querySelector('.hero-sticky');
const stage = hero.querySelector('.hero-stage');
const stack = stage.querySelector('.hero-stack');
const fallingLayers = Array.from(stack.querySelectorAll('.hero-layer')).reverse();
const words = Array.from(hero.querySelectorAll('.hero-word-slot'));
const hint = hero.querySelector('.hero-scroll-hint');
const motion = matchMedia('(prefers-reduced-motion: reduce)');
const duration = 1000;
const rest = 'translate3d(0, 0, 0) scale(1)';
const gravity = 'cubic-bezier(.32, 0, .67, 0)';
const settle = 'cubic-bezier(.22, 1, .36, 1)';
const firstLanding = 670;
const landingDelays = [0, 54, 106, 156, 204];
const compressionDuration = 12;
const settleDuration = 60;
const assembledProgress = (firstLanding + landingDelays.at(-1) + compressionDuration + settleDuration) / duration;
let animations = [];
let removeFallback = () => {};
let resizeFrame;
let sceneVisible = false;
let assembledAt = Infinity;

function updateIdle() {
  const settled = sceneVisible && window.scrollY >= assembledAt;
  if (settled !== stack.hasAttribute('data-settled')) stack.toggleAttribute('data-settled', settled);
}

function translate(x, y, scale = 1) {
  return 'translate3d(' + x + 'px, ' + y + 'px, 0) scale(' + scale + ')';
}

function getTracks(stageBounds, easing) {
  const layerTracks = fallingLayers.map((layer, index) => {
    const lift = new DOMMatrixReadOnly(getComputedStyle(layer).transform).m42;
    const open = `translateY(${lift}px) scaleY(1)`;
    const closed = 'translateY(0px) scaleY(1)';
    // Use milliseconds on the reference timeline, then scrub those same beats with scroll.
    const contact = firstLanding + landingDelays[index];
    const compression = contact + compressionDuration;
    return [layer, [
      { offset: 0, transform: open },
      { offset: (contact - 540) / duration, transform: open, easing: gravity },
      { offset: contact / duration, transform: closed },
      { offset: compression / duration, transform: 'translateY(0px) scaleY(.96)', easing: settle },
      { offset: (compression + settleDuration) / duration, transform: closed },
      { offset: 1, transform: closed },
    ]];
  });

  const wordTracks = words.map((slot, index) => {
    // The slot keeps its original layout box while its child is transformed.
    const bounds = slot.getBoundingClientRect();
    const x = stageBounds.left + stageBounds.width * .5 - (bounds.left + bounds.width * .5);
    const y = stageBounds.top + stageBounds.height * (.43 + index * .016) - (bounds.top + bounds.height * .5);
    const lost = translate(x, y, .09);
    return [slot.firstElementChild, [
      { offset: 0, transform: rest, opacity: 1 },
      { offset: .035 + index * .026, transform: rest, opacity: 1, easing },
      { offset: .53 + index * .035, transform: translate(x * .85, y * .81, .48), opacity: .72, easing },
      { offset: .76 + index * .044, transform: lost, opacity: 0 },
      { offset: 1, transform: lost, opacity: 0 },
    ]];
  });

  return [...layerTracks, ...wordTracks, [hint, [
    { offset: 0, opacity: 1 },
    { offset: .14, opacity: 1 },
    { offset: .34, opacity: 0 },
    { offset: 1, opacity: 0 },
  ]]];
}

function scrubManually(tracks, start, distance) {
  animations = tracks.map(([element, keyframes]) => {
    const animation = element.animate(keyframes, { duration, fill: 'both' });
    animation.pause();
    return animation;
  });
  let frame;
  let previousTime;
  function paint() {
    frame = undefined;
    const progress = Math.max(0, Math.min(1, (window.scrollY - start) / distance));
    const time = progress * duration;
    if (time === previousTime) return;
    previousTime = time;
    for (const animation of animations) animation.currentTime = time;
  }
  function schedule() {
    if (frame === undefined) frame = requestAnimationFrame(paint);
  }
  window.addEventListener('scroll', schedule, { passive: true });
  removeFallback = () => {
    window.removeEventListener('scroll', schedule);
    cancelAnimationFrame(frame);
  };
  paint();
}

function setUp() {
  resizeFrame = undefined;
  removeFallback();
  animations.forEach(animation => animation.cancel());
  animations = [];
  assembledAt = Infinity;
  updateIdle();
  if (motion.matches) return;

  const distance = hero.offsetHeight - scene.offsetHeight;
  if (distance <= 0) return;
  const insetTop = parseFloat(getComputedStyle(scene).insetBlockStart);
  const heroStart = hero.getBoundingClientRect().top + window.scrollY - insetTop;
  assembledAt = heroStart + distance * assembledProgress;
  updateIdle();
  const easing = getComputedStyle(hero).getPropertyValue('--ease-scene').trim();
  const tracks = getTracks(stage.getBoundingClientRect(), easing);

  if (typeof ViewTimeline === 'function' && 'rangeStart' in Animation.prototype && typeof CSS.px === 'function') {
    // Match the view timeline's viewport to the pinned scene, including on zoomed layouts.
    const insetBottom = document.documentElement.clientHeight - insetTop - scene.offsetHeight;
    const timeline = new ViewTimeline({ subject: hero, inset: [CSS.px(insetTop), CSS.px(insetBottom)] });
    animations = tracks.map(([element, keyframes]) => element.animate(keyframes, {
      timeline, rangeStart: 'contain 0%', rangeEnd: 'contain 100%', duration: 'auto', fill: 'both',
    }));
    return;
  }

  scrubManually(tracks, heroStart, distance);
}

function queueSetup() {
  if (resizeFrame === undefined) resizeFrame = requestAnimationFrame(setUp);
}

const observer = new ResizeObserver(queueSetup);
observer.observe(scene);
observer.observe(stage);
window.addEventListener('resize', queueSetup, { passive: true });
window.addEventListener('scroll', updateIdle, { passive: true });
motion.addEventListener('change', queueSetup);
new IntersectionObserver(([entry]) => {
  sceneVisible = entry.isIntersecting;
  updateIdle();
}).observe(stage);
setUp();
