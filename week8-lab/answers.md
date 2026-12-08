# Week 8 Lab Answers

## Part A: Functions

### A1. `greet(name)`

The function returns a greeting, and these calls log:

```text
Hello, Achieng!
Hello, Brian!
Hello, Cynthia!
```

### A2. Fee functions

| Fee paid | Balance | Percent paid |
|---:|---:|---:|
| KES 0 | KES 45,500 | 0.0% |
| KES 30,000 | KES 15,500 | 65.9% |
| KES 45,500 | KES 0 | 100.0% |

`calculateBalance(fee, paid)` returns `fee - paid`. `percentPaid(fee, paid)`
returns the percentage rounded to one decimal place.

### A3. `getGrade(mark)`

Marks 70 and above return A; 60–69 return B; 50–59 return C; 40–49 return
D; marks below 40 return E. Values below 0, above 100, or not finite return
`"Invalid"`.

### A4. Arrow functions

```js
const greetArrow = (name) => `Hello, ${name}!`;
const calculateBalanceArrow = (fee, paid) => fee - paid;
```

They return the same results as the regular functions.

### A5. `return` versus `console.log`

The first `squareWithoutReturn(4)` prints `16`, but the function has no
`return` statement, so its result is `undefined`. Assigning the return
value to `result` does not capture what `console.log` printed. Fix it by
returning the calculation:

```js
function square(n) {
    return n * n;
}
```

Now `square(4)` returns `16`.

### A6. Scope

1. `Kibabii`
2. `BSc Computer Science`
3. `Kibabii`
4. A `ReferenceError`, because `course` is declared inside `showCourse`
   and does not exist in the outer scope. The lab catches this error so the
   remaining examples can continue.

## Part B: Arrays and objects

### B1. Marks array

- First mark: `68`
- Last mark: `90`
- Number of marks: `5`

### B2. Array methods

Starting with `["CSC 2130", "CSC 2110"]`:

1. `push("MAT 2101")` → `["CSC 2130", "CSC 2110", "MAT 2101"]`
2. `unshift("COM 2100")` → `["COM 2100", "CSC 2130", "CSC 2110", "MAT 2101"]`
3. `pop()` → `["COM 2100", "CSC 2130", "CSC 2110"]`
4. `includes("CSC 2130")` → `true`
5. `indexOf("CSC 2110")` → `2`

### B3. Loops and average

The marks total is `368`; the average is `73.6`. `average([])` returns
`null` because an empty list has no meaningful average. The function checks
for an empty array before dividing by its length.

### B4. Callbacks

The mark/grade pairs are 68/B, 74/A, 55/C, 81/A and 90/A. All five marks
pass because each is at least 40. Mapping the marks to grades returns
`["B", "A", "C", "A", "A"]`.

### B5. Student object

The student is accessed with `student.name` and `student["regNo"]`. The
object then gets the email property and has its year changed to 3. Its
units list has four entries.

### B6. Method and `this`

The `summary()` method uses `this.name`, `this.regNo`, `this.year` and
`this.units.length`. It returns:

```text
Achieng (CSC/045/2025), Year 3, 4 units
```

### B7. Array of students

The loop logs a grade for each student. David has the highest mark, 90,
which is an A.

## Part C: Events

### C1. Click

Each click displays the current time in `HH:MM` format and increments the
click count, for example `Hello! You clicked at 10:25 (clicked 2 times)`.
The handler also logs the event type and target.

### C2. Menu toggle

The click listener toggles the `hidden` class on the menu and updates the
button's `aria-expanded` value.

### C3. Input

The `input` listener updates the counter as text is entered. It adds the
warning style when fewer than 10 characters remain (more than 90 of 100
characters have been typed).

### C4. Change

The unit title is looked up in `unitTitles` using the selected unit code.
Choosing the empty first option clears the title.

### C5. Submit

The submit handler calls `event.preventDefault()`. If either field is
blank after trimming whitespace, it displays `Please fill in both fields`.
Otherwise it displays `Thank you, we will reply to EMAIL` and resets the
form.

### C6. The event object

Clicking the button logs `click` and the button element
(`<button id="helloBtn">Say hello</button>`). `event.target` is the element
that received the event.

### C7. `input` versus `change`

`input` fires as the value changes while typing, pasting or editing.
`change` fires when the edited value is committed; for a textarea this
normally happens after changing the text and then leaving the field.

## Part D: Project milestone

The project's shared `js/script.js` is loaded with `defer` on all six main
pages. Every handler is attached with `addEventListener`; there are no
inline `onclick` attributes.

- **Home page:** a click handler toggles the phone navigation menu.
- **Contact page:** `findEvent(eventId)` searches an array of event objects;
  `calculateTicketTotal(price, quantity)` returns the ticket estimate.
  Changing the event or ticket count updates the estimate. Submitting the
  booking form is intercepted with `preventDefault()` and displays a
  message explaining that this demo does not save bookings.
- **Home page:** `getGreeting(hour)` returns a time-based greeting.
- **Other project pages:** the shared navigation listener is attached
  safely; the script checks for page-specific elements before using them.

The event catalog is an array of objects, and a `for...of` loop finds an
event by ID. The ticket calculation also loops over the requested tickets.

## Review questions

1. A parameter is the name in a function definition; an argument is the
   value supplied when calling that function.
2. `return` sends a value back to the caller so it can be stored, passed to
   another function or used in an expression.
3. A local variable is available only within its function or block; a
   global variable is available outside that local scope.
4. `push` adds to the end; `pop` removes from the end; `filter` creates an
   array of matching items; `map` creates a transformed array.
5. Use an object for one item with named properties; use an array for an
   ordered collection of items.
6. `addEventListener` keeps behavior out of HTML, allows multiple listeners
   for an event, and supports a wider range of event types.
7. `preventDefault()` stops the browser's default form navigation/reload so
   JavaScript can validate and respond to the submission.

## Optional challenge: Mini marks calculator

Each submission stores `{ unit, mark, grade }` in an array. The list, average
and overall grade are recalculated and displayed after every entry. The
calculator reuses `getGrade()` and `average()`, validates marks from 0 to
100, and leaves previous entries in the running list.
