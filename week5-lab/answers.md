# Week 5 Lab Answers

## Part A: CSS and selectors

### A1. Three ways to add CSS

CSS can be written inline in an element's `style` attribute, in an internal
`<style>` block in the document head, or in an external `.css` file linked
with `<link>`. The final page keeps the external stylesheet. It is preferred
for a whole website because one shared file keeps pages consistent and can be
updated in one place.

### A2. Conflicts

When declarations target the same property, an inline style normally wins
over a normal rule in an external stylesheet because it has greater
cascade specificity. The temporary inline red declaration therefore wins
over the external blue declaration. The inline declaration was removed;
the submitted page uses only the external stylesheet.

### A3. Rule parts

For `.card { background-color: #F7F5EF; }`:

- Selector: `.card`
- Declaration: `background-color: #F7F5EF;`
- Property: `background-color`
- Value: `#F7F5EF`

### A4. Selectors

The lab stylesheet uses `p` for paragraph line-height, `.card` for the
light card background, `#join` for the bold navigation item, `nav a` for
navigation links only, `h1, h2` for a shared heading font, and
`.card.highlight` for the orange left border on the highlighted card.

### A5. Rules affecting the second card

The second card is a `section` with both `card` and `highlight` classes.
The author's CSS rules that directly match the card are:

- `*`, `*::before`, `*::after` — box sizing
- `.card` — margin, padding, background, border and rounded corners
- `.card.highlight` — orange left border

Its `h2` matches `h1, h2` and `.card h2`; its paragraph matches `p`, and
the emphasized words match `em`. Font family, font size, line-height and
text color are inherited from `body` where a more specific rule does not
set them. Browser default styles may also appear in DevTools.

### A6. Class versus ID

A class can be reused on many elements and an element can have multiple
classes, so it is useful for reusable styling such as `.card`. An ID
should identify one unique element on a page and is appropriate for
`#join`. Prefer classes for styles shared across elements.

## Part B: Colours, fonts, text and borders

### B1. Colour formats

The page demonstrates the same dark green in three formats:
`#1B5E20` (the highlighted card heading), `rgb(27, 94, 32)` (emphasized
words), and `darkgreen` (footer text). Hexadecimal is a common concise
format in professional stylesheets.

### B2. Fonts

Body text uses `Arial, Helvetica, sans-serif`; headings use `Georgia, serif`.
The final generic family is a fallback category if the named fonts are not
available on a device.

### B3. Text

The body is 16px with 1.6 line-height; headings are 36px and 24px; the
tagline is italic and grey; footer text is centered at 14px; navigation
links are uppercase with 1px letter spacing.

### B4. Backgrounds

The body uses the light `#F7F5EF` background. The header uses a linear
gradient from dark blue (`#172554`) to dark green (`#1B5E20`) with white
text.

### B5. Borders

Cards have a 1px solid light-grey border, 8px rounded corners, 20px
padding and 16px margin. The highlighted card has an additional 6px
orange left border.

### B6. Contrast

Using the WCAG relative-luminance contrast calculation, white header text
against the two ends of the header gradient is approximately **14.69:1**
against `#172554` and **7.87:1** against `#1B5E20`; the gradient remains
above 4.5:1. Body text `#222222` against `#F7F5EF` is approximately
**14.59:1**. All exceed the 4.5:1 target for normal text. These are
calculated values; the browser's DevTools colour picker can be used to
confirm them.

## Part C: The box model

### C1. Diagram

```text
+------------------------------ margin ------------------------------+
|  +--------------------------- border ---------------------------+   |
|  |  +------------------------ padding -----------------------+  |   |
|  |  |                         content                        |  |   |
|  |  +--------------------------------------------------------+  |   |
|  +--------------------------------------------------------------+   |
+---------------------------------------------------------------------+
```

### C2. Padding versus margin

With padding set to 0, the text sits close to the card border because the
inside space is removed. With margin set to 0, the cards sit closer
together because the outside space is removed. Padding is inside the
border; margin is outside it. The submitted `.card` rule restores
20px padding and 16px margin.

### C3. Computed card box

For a `.card`, the authored box-model values are:

- Padding: 20px on each side
- Border: 1px on each side
- Margin: 16px on each side
- Width: auto; content width depends on the available main width

The exact content width/height depends on the browser window and text;
inspect a card's Computed tab to see those live dimensions.

### C4. Width calculation and test

For `width: 300px; padding: 20px; border: 2px; margin: 10px`:

1. With `content-box`, border-to-border width is
   `300 + 20 + 20 + 2 + 2 = 344px`.
2. Including left and right margins, the total horizontal space is
   `344 + 10 + 10 = 364px`.
3. With `border-box`, the border-to-border width is `300px`.

The lab page includes both a `content-box` and a `border-box` sample for
inspection in DevTools.

### C5. Universal box sizing

The stylesheet starts with `box-sizing: border-box` for all elements and
pseudo-elements. This makes declared widths include padding and borders,
which makes sizing and layout calculations easier to reason about.

### C6. Width and centering

`main` uses `max-width: 960px` and `margin: 0 auto`. A fixed
`width: 960px` stays 960px and can overflow a narrower viewport;
`max-width: 960px` caps the width but allows the element to shrink to fit.

## Part D: Project milestone

The Event Booking Platform keeps its existing pages, content and Week 4
forms. Its shared stylesheet is now `css/style.css`, linked from all six
main project pages. The stylesheet is organized into general, layout,
components and forms sections, uses `border-box`, and centers the main
content with a 960px maximum width.

Palette:

- `#172554` — header, navigation and footer backgrounds; headings
- `#2563EB` — links, buttons and accent borders
- `#F4F6F9` — page background
- `#FFFFFF` — cards and text on dark backgrounds

Fonts:

- Arial, Helvetica, sans-serif — body text and controls
- Georgia, "Times New Roman", serif — headings

Navy body text on the `#F4F6F9` page background has approximately **13.6:1**
contrast. White text on the `#172554` header, navigation and footer
background has approximately **14.69:1** contrast. Both exceed 4.5:1.

## Review questions

1. Inline, internal and external CSS. For otherwise equal declarations,
   inline CSS wins over internal or external CSS; the cascade also considers
   importance, specificity and source order.
2. A class is reusable across elements; an ID identifies one unique element.
3. `footer a`
4. Padding is space inside an element's border; margin is space outside it.
5. A generic family provides a fallback when a named font is unavailable.
6. With `content-box`: `400 + 10 + 10 + 5 + 5 = 430px`. With
   `border-box`, the rendered width is 400px, including padding and borders.

## Optional challenge

The semester project's shared stylesheet defines repeated colors as custom
properties in `:root` and reuses them with `var(...)`. Changing a token in
one place updates every component using it, which keeps a large stylesheet
consistent and easier to maintain.
