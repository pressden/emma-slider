# Emma Slider

A slider block for the [Emma](https://github.com/pressden/emma) theme. Each slide holds any blocks: a cover for a hero, a logo, a card.

Built on [Splide](https://splidejs.com/). The block renders on the server, so its markup can change without invalidating saved content, and Splide loads only on pages that have a slider.

## Settings

| Panel | Setting | Notes |
|---|---|---|
| Slides | Movement | Slide and stop at the ends, slide and loop around, or fade. |
| Slides | Slides at a time | Desktop, tablet (below 782px) and phone (below 600px). Empty means the same as the next larger size. Fade always shows one. |
| Autoplay | Seconds per slide | 0 turns it off. Visitors get a pause button; autoplay pauses on hover and focus, and waits for a click on play for people who prefer reduced motion. |
| Navigation | Arrows, Dots | Arrows on, dots off by default. |
| Navigation | Arrow position | On the slides; beside them (the slider makes room at its sides; full-width sliders and phones keep them on the slides); or below them, with the dots between. Beside and below never cover logos or text. |
| Accessibility | Slider name | Read out by screen readers. Defaults to "Slideshow". |
| Dimensions | Block spacing | The gap between slides. |

Arrows, dots and the pause button use the theme's `primary` color on `white`.

## Requirements

WordPress 7.2 and PHP 8.4, the same as Emma 3.0.

## Development

```sh
npm ci
npm run build     # or npm start while working
npm run lint:js && npm run lint:css
```

`build/` is committed so the plugin runs from a clone.

## 3.0.0

A rewrite for Emma 3.0. It reads no content saved by earlier versions: sites move over with a migration that converts their sliders.
