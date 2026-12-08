# Week 9 Lab Answers

## Part A: The DOM tree and selecting elements

### A1. DOM tree

```text
body (parent)
├── h1: "Library" (child of body)
├── ul (child of body)
│   ├── li: "Books" (child of ul)
│   └── li: "Journals" (child of ul)
└── p: "Open 8am to 6pm" (child of body)
```

The two `li` elements are siblings because they have the same parent, `ul`.
The `body` is their ancestor and the parent of the `h1`, `ul` and `p`.

### A2. ID selection

- `document.getElementById("welcome")` returns the paragraph element with
  that ID.
- `document.getElementById("Welcome")` returns `null`.

IDs are case-sensitive, so the capitalized `W` does not match the lowercase
ID in the page.

### A3. Selecting elements

The script logs the page title by ID and by `querySelector`, the first link
inside `nav`, all `.unit` elements, and all `input` elements.
`querySelectorAll()` returns a static `NodeList`.

### A4. Unit selection

The starter list contains two units, so its initial `.length` is `2`.
`forEach()` logs the text of each unit. The later Part C render replaces
that list with three units.

### A5. Parent and sibling

Before the Part C list is rendered, the first unit's parent is `ul#unitList`,
which has two children. Its `nextElementSibling` is the `CSC 2110` list
item. After the list is rendered in Part C, it contains three items.

## Part B: Changing content, attributes and styles

### B1. Text content

`textContent` changes the page title to `Kibabii Student Portal`.

### B2. `innerHTML` and `textContent`

With `innerHTML`, `"<b>Hello</b>"` is parsed as HTML and appears as bold
Hello. With `textContent`, the same characters appear literally, including
the `<b>` and `</b>` tags. The script runs both assignments in order, so
the final displayed value is the literal text from the second assignment.

### B3. Attributes

The logo uses the local image `../images/kibabii-logo.svg` and descriptive alt
text. `setAttribute()` updates the university link's `href` and `target`;
`getAttribute("href")` logs `https://www.kibu.ac.ke`.

### B4. Styles

Setting `element.style` changes only that element's inline style. The final
script instead adds the reusable `.highlight` class, whose background and
padding are defined in the stylesheet.

### B5. Dark mode

Clicking the theme button toggles `.dark` on the body. The button changes
between `Dark mode` and `Light mode` to describe the next action.

### B6. Dynamic menu

Clicking Menu toggles the `.hidden` class on the navigation and updates
`aria-expanded`.

### B7. Live greeting

The `input` event reads `nameInput.value.trim()`. It shows `Hello, NAME!`
for a non-empty name and `Hello, guest!` for an empty or whitespace-only
value.

## Part C: Creating and removing elements

### C1. Render units

The script clears the starter list, creates an `li` for each unit in the
array, adds the `unit` class, assigns text with `textContent`, and appends
the item. The final list contains three units.

### C2. Clear the list

The Clear list button calls `replaceChildren()` on `#unitList`, removing
all its list items.

### C3. Add a task

The Add button trims the input. An empty value displays
`Please type a task.`; a non-empty value creates a list item, clears the
message and input, and updates the task count.

### C4. Delete a task

Each task has a Delete button with its own `click` listener. It removes
only that task's `li` and then updates the count.

### C5. Mark done

Clicking the task text toggles `.done`, which adds a line-through and grey
text.

### C6. Task counter

`updateCount()` reads `taskList.children.length` and displays the correct
singular or plural count. It runs after every successful addition and
deletion.

### C7. Enter key

The `keydown` handler checks `event.key === "Enter"`, prevents the default
action and calls the same `addTask()` function as the Add button.

## Part D: Project milestone

- The mobile navigation button toggles the menu's `.is-open` class and
  updates `aria-expanded` in `js/script.js`.
- The home page lets users save events from event cards and remove them
  from a saved-events list. The array, created list items and remove
  controls are managed with DOM methods in `js/script.js`.
- The Contact page has a live booking estimate that updates when the event
  or ticket quantity changes.
- The Contact page intercepts form submission, prevents navigation and
  displays feedback.
- All six project pages load the separate `js/script.js` file with `defer`;
  no inline `onclick` attributes are used.

## Review questions

1. The DOM is the browser's in-memory tree of objects representing the
   document. The HTML file is the source markup; JavaScript can change the
   DOM without rewriting that source file.
2. `getElementById()` selects by ID directly; `querySelector()` accepts a
   CSS selector and returns its first match.
3. `querySelectorAll()` returns a static `NodeList`; use `forEach()` to
   visit its elements.
4. A CSS class keeps presentation in the stylesheet, can be reused, and is
   easy to add or remove. Inline `style` changes mix presentation into the
   script and are harder to maintain consistently.
5. Create the element, set its content or attributes, then append it to a
   parent.
6. `textContent` treats user-provided text as text rather than parsing it
   as HTML, which avoids interpreting markup a user typed.
7. It creates an `li`, sets its text, appends it to `#taskList`, then adds
   the `.done` class. The page displays a completed “Revise for CAT” item
   with line-through styling.

## Optional challenge: Unit search

The search input compares the trimmed query and each unit's text in
lowercase. It toggles `.hidden` for units that do not include the query,
making matching independent of capitalization. Clearing the search shows
all remaining units again.
