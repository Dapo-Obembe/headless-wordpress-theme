# Scroll Reveal Animations

This theme has a small, progressive-enhancement scroll-reveal system. Add the
classes to rendered HTML in a PHP template, template part, custom block, or
other markup source. It does not depend on a Full Site Editing theme.

DO NOT USE FOR/IN ABOVE-THE-FOLD SECTIONS

## Usage

Add one reveal class and, optionally, timing classes to the element:

```html
<section class="reveal-up reveal-delay-200">...</section>
```

For a staggered group, put `reveal-stagger` on the parent. Its direct children
will animate in sequence:

```html
<ul class="reveal-stagger reveal-step-slow">
  <li>First item</li>
  <li>Second item</li>
  <li>Third item</li>
</ul>
```

## Classes

| Class                                         | Effect                                                                  |
| --------------------------------------------- | ----------------------------------------------------------------------- |
| `reveal`                                      | Reveals upward; equivalent to `reveal-up`.                              |
| `reveal-up`                                   | Moves upward into view.                                                 |
| `reveal-down`                                 | Moves downward into view.                                               |
| `reveal-left`                                 | Moves in from the left.                                                 |
| `reveal-right`                                | Moves in from the right.                                                |
| `reveal-fade`                                 | Fades in without directional movement.                                  |
| `reveal-zoom`                                 | Fades in while scaling up slightly.                                     |
| `reveal-stagger`                              | Reveals the element's direct children in sequence. Apply to the parent. |
| `reveal-fast`                                 | Uses a 350ms duration.                                                  |
| `reveal-slow`                                 | Uses a 900ms duration.                                                  |
| `reveal-delay-100` through `reveal-delay-600` | Adds the named delay in milliseconds.                                   |
| `reveal-step-fast`                            | Uses a 50ms interval between staggered children.                        |
| `reveal-step-slow`                            | Uses a 140ms interval between staggered children.                       |

Timing classes can be combined with one reveal class, for example
`reveal-left reveal-slow` or `reveal-up reveal-delay-200`.

## Runtime and accessibility

- The CSS hides and animates reveal elements only when scripting is enabled
  and the visitor has not requested reduced motion. Without JavaScript, or
  with reduced motion enabled, content remains visible.
- The JavaScript uses one `IntersectionObserver` and stops observing each
  element after it becomes visible. If `IntersectionObserver` is unavailable,
  the elements are made visible without animation.
- The reveal module is dynamically imported only on pages containing a class
  with `reveal` in its name. It also observes newly swapped HTMX content.
- The block editor is explicitly kept visible and unanimated by the editor
  safety rule in the stylesheet.
- Avoid reveal classes on above-the-fold content that should appear
  immediately.

## Implementation locations

- `assets/css/utilities.css` defines the reveal variants, timing variables,
  stagger rules, reduced-motion/script support, and editor safety rule.
- `assets/js/components/reveal.js` defines the observed element selectors,
  visibility behavior, and HTMX integration.
- `assets/js/app.js` conditionally imports and initializes the reveal module.

To add a new variant, update the CSS selector lists and the `SELECTOR` in
`reveal.js` together. Keep the reduced-motion/no-script behavior progressive:
new styles should not hide content outside the guarded media query. If a new
class needs custom timing or transform values, add those as CSS custom
properties so variants continue to share the common reveal animation.
