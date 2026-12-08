# Week 6 Lab Answers

## Part A: Display and positioning

### A1. Block and inline

An `article.card` is a block element: it starts on a new line and normally
uses the available width. An `a` element is inline by default: it stays in
the current line and only uses the space its content needs. The coloured
test borders were removed after comparing the elements.

### A2. Inline-block versus inline

With `display: inline-block`, navigation list items remain on the same line
but accept vertical padding and dimensions like a small box. With
`display: inline`, they remain in the text flow; vertical padding can paint
outside the line box and does not create the same predictable box height.

### A3. Hiding an element

`display: none` removes the sidebar from layout, so the cards can use the
space it occupied. `visibility: hidden` hides it but preserves its layout
space. The final stylesheet restores the sidebar to visible.

### A4. Positioning the badge

The hero is `position: relative`, so the absolutely positioned badge uses
the hero as its containing block and sits 16px from its top and right edges.
If `position: relative` is removed, the badge uses the nearest positioned
ancestor; with none present, it is positioned against the initial containing
block (the page/viewport area).

### A5. Sticky header

The header sticks to the top while scrolling reaches it, remains in normal
flow, and stops at the boundary of its scroll container. A fixed header is
removed from normal flow and stays attached to the viewport regardless of
its original position. Extra event-card content makes the page tall enough
to scroll and observe the sticky behavior.

### A6. Position values

| Position value | Stays in normal flow? | Positioned relative to |
|---|---|---|
| `static` | Yes | Normal document flow |
| `relative` | Yes | Its normal position |
| `absolute` | No | Nearest positioned ancestor, or initial containing block |
| `fixed` | No | Viewport |
| `sticky` | Yes, until it sticks | Nearest scroll container and its containing block |

## Part B: Flexbox

### B1. Navigation bar

The header uses Flexbox to put the logo at the start and navigation at the
end on wider screens. The navigation links form a row with a 24px gap.

### B2. `justify-content`

- `flex-start`: items gather at the start of the main axis.
- `center`: items gather in the center of the main axis.
- `flex-end`: items gather at the end of the main axis.
- `space-between`: first and last items touch the ends, with even space
  between items.
- `space-around`: each item has equal space around it, so outer spaces are
  half the size of the spaces between neighboring items.

### B3. Card row

With Flexbox, cards wrap as the available row width changes; wider rows fit
more cards, and narrow rows wrap them to fewer columns. In
`flex: 1 1 250px`, the first `1` is `flex-grow`, the second `1` is
`flex-shrink`, and `250px` is the `flex-basis`.

### B4. Centering

The 300px hero uses `display: flex`, `justify-content: center` and
`align-items: center` to center its heading horizontally and vertically.

### B5. Main axis

With `flex-direction: row`, `justify-content` works horizontally and
`align-items` vertically. With `flex-direction: column`, their directions
swap: `justify-content` works vertically and `align-items` horizontally.
The final navigation is a row on screens 600px and wider.

## Part C: Grid and responsive design

### C1. Card grid

The desktop card grid uses `grid-template-columns: repeat(3, 1fr)` with a
16px gap. `1fr` means one equal share of the available grid-track space,
after gaps are accounted for.

### C2. Page layout

At desktop width, `.layout` uses `grid-template-columns: 3fr 1fr`, giving
the main cards area three fractions of the available width for every one
fraction given to the sidebar.

### C3. Mobile-first

With three card columns and a two-column page layout at about 360px, cards
and text become cramped and the navigation can overflow. The final CSS uses
one card column and a stacked sidebar on phones, two card columns from
600px, then three card columns and a 3:1 main/sidebar layout from 992px.
Starting with the phone layout and adding `min-width` rules makes the
smallest screen the default and progressively enhances larger screens.

### C4. Small-screen navigation

The base header and navigation links are stacked in a column. At 600px and
above, Flexbox places the logo and link row side by side.

### C5. Responsive test results

| Viewport width | Cards per row | Sidebar position | Navigation layout | Sideways page scrolling |
|---|---:|---|---|---|
| 360px | 1 | Below cards | Stacked column | No |
| 768px | 2 | Below cards | Horizontal row | No |
| 1280px | 3 | To the right of cards | Horizontal row | No |

These are the expected layout results from the implemented breakpoints.
Confirm them in DevTools device mode when reviewing the page in a browser.

### C6. Viewport meta tag

Without the viewport meta tag, mobile browsers may use a wider virtual
layout viewport and scale the page down to fit. Text and controls appear
smaller, and responsive breakpoints may not behave as expected. The tag is
present in the submitted lab page.

### C7. Flexbox or Grid

Flexbox is useful for arranging items along one axis, such as the logo and
navigation links in a row. Grid is useful for a two-dimensional layout,
such as the event cards in rows and columns or the main-content/sidebar
layout.

## Part D: Project milestone

The existing Event Booking Platform pages remain intact and use their
shared `css/style.css`. The common header and navigation use Flexbox;
home-page event cards and gallery items use CSS Grid. Layout is mobile-first:
cards use one column by default, two from 600px and three from 992px. The
page header/navigation stack on phones and become horizontal on wider
screens. Images fit their containers, forms and submit buttons are full
width on phones, and the viewport meta tag is present on every main project
page.

Responsive layout description:

- **360px phone:** stacked branding/navigation, single-column cards and
  gallery, full-width form controls and buttons.
- **768px tablet:** navigation runs horizontally, cards/gallery use two
  columns, main content and sidebar remain stacked.
- **1280px desktop:** branding and navigation share a row, cards/gallery
  use three columns, and the centered content has more room.

## Review questions

1. `block` starts on a new line and takes available width; `inline` stays
   within a line and ignores width/height; `inline-block` stays in the line
   but accepts box dimensions and padding.
2. Its nearest positioned ancestor establishes the containing block; if
   there is none, the initial containing block is used.
3. In a flex row, `justify-content` aligns and distributes items horizontally
   on the main axis; `align-items` aligns them vertically on the cross axis.
4. `grid-template-columns: repeat(4, 1fr); gap: 20px;`
5. Mobile-first starts with phone-friendly base styles, then uses
   `min-width` media queries to add layout for progressively larger screens.
6. It tells mobile browsers to use the device's CSS-pixel width as the
   viewport, allowing media queries and sizing to work at the intended scale.
