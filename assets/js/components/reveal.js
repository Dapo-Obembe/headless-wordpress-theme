/*
 * Scroll reveal: one shared IntersectionObserver, no scroll listeners,
 * each element is unobserved after it reveals.
 *
 * USAGE: Check docs/scroll-reveal.md
 *
 */

const SELECTOR =
  ".reveal,.reveal-up,.reveal-down,.reveal-left,.reveal-right,.reveal-fade,.reveal-zoom,.reveal-stagger";
const SHOWN = "is-visible";

let io = null;
let started = false;

const getObserver = () => {
  // Very old browsers: no observer, callers just show everything.
  if (!("IntersectionObserver" in window)) return null;
  if (io) return io;

  io = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        // Reveal when entering view, or when already scrolled past
        // (anchor links, restored scroll position).
        if (entry.isIntersecting || entry.boundingClientRect.top < 0) {
          entry.target.classList.add(SHOWN);
          io.unobserve(entry.target);
        }
      }
    },
    { rootMargin: "0px 0px -8% 0px" }, // fire a little after it enters the viewport
  );

  return io;
};

export const observeReveal = (root = document) => {
  const targets = [...root.querySelectorAll(SELECTOR)];
  if (root.nodeType === 1 && root.matches(SELECTOR)) targets.push(root);

  const observer = getObserver();

  targets.forEach((el) => {
    if (el.classList.contains(SHOWN)) return;
    if (observer) observer.observe(el);
    else el.classList.add(SHOWN);
  });
};

export const revealAnimation = () => {
  if (started) return; // safe to call more than once
  started = true;

  observeReveal();

  // HTMX swaps: reveal new content as it arrives.
  document.addEventListener("htmx:load", (e) => observeReveal(e.target));
};
