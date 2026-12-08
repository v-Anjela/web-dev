# Week 7 Lab Answers

## Part A: Variables, data types and operators

### A1. Variables and types

The lab script logs these four values and their types:

| Variable | Example value | Type |
|---|---|---|
| `studentName` | `"Anjela Benson"` | `string` |
| `registrationYear` | `2024` | `number` |
| `feePaid` | `30000` | `number` |
| `registeredForExams` | `false` | `boolean` |

### A2. Valid names

- `studentName` — valid; starts with a letter and uses camel case.
- `2ndYear` — invalid; identifiers cannot start with a digit.
- `fee_balance` — valid; underscores are allowed.
- `total-marks` — invalid; the hyphen is interpreted as subtraction.
- `let` — invalid; it is a reserved keyword.
- `$price` — valid; `$` is permitted in an identifier.
- `firstName` — valid; starts with a letter.

### A3. Predictions and checked results

| Expression | Prediction/result |
|---|---|
| `"5" + 3` | `"53"` — string concatenation |
| `"5" - 3` | `2` |
| `"5" * "2"` | `10` |
| `10 / 4` | `2.5` |
| `10 % 4` | `2` |
| `Number("42") + 8` | `50` |
| `parseInt("42 shillings")` | `42` |
| `Number("abc")` | `NaN` |

### A4. Fee calculator

The balance is KES 15,500. The percentage paid is
`(30000 / 45500) * 100 = 65.9%` when rounded to one decimal place. The
page displays:

```text
Balance: KES 15500 (65.9% paid)
```

### A5. Comparison

- `5 == "5"` → `true`
- `5 === "5"` → `false`
- `5 != "5"` → `false`
- `5 !== "5"` → `true`

Use `===` normally because it compares both value and type, avoiding
implicit type conversion that can make loose comparisons surprising.

### A6. Logical operators

With `age = 20` and `hasId = false`:

1. `age >= 18 && hasId` → `false`
2. `age >= 18 || hasId` → `true`
3. `!hasId` → `true`

## Part B: Making decisions

### B1. Grade results

The script tests all requested marks:

| Mark | Grade |
|---:|---|
| -5 | Invalid mark |
| 0 | E |
| 39 | E |
| 40 | D |
| 69 | B |
| 70 | A |
| 100 | A |
| 105 | Invalid mark |

### B2. Exam eligibility

A student qualifies when `feePaid / totalFee >= 0.75` and
`attendance >= 2 / 3`.

- Amina: eligible (fee and attendance both meet the thresholds).
- Brian: not eligible (fee payment is below 75%).
- Cynthia: not eligible (attendance is below two-thirds).

The script logs these outcomes and displays them in the Exam eligibility
list on the page.

### B3. `switch`

The example sets `day` to `6`, so it logs `Weekend`. Cases 6 and 7 share a
block; the `default` branch logs `Invalid day`.

### B4. Ternary operator

```js
const status = balance <= 0 ? "Cleared" : "Owing";
```

For the current balance of 15,500, the result is `Owing`.

### B5. `switch` or `if ... else if`

`switch` is useful when comparing one expression against several specific
values, such as a day number. `if ... else if` is more suitable for ranges
and compound conditions. Forgetting `break` causes execution to continue
into the next case (fall-through), potentially running several case blocks.

## Part C: Loops and debugging

### C1. Times table

The script logs the 9 times table from `9 × 1 = 9` to `9 × 12 = 108`.
Changing `tableNumber` changes which table the loop prints.

### C2. Sum and count

One loop from 1 through 100 gives:

- Sum: `5050`
- Even-number count: `50`

### C3. Savings loop

At KES 2,000 per month, it takes **23 months** to reach KES 45,500. The
final savings total is **KES 46,000**.

### C4. Infinite loop

The loop never changes `i`, so `i <= 5` remains true forever. Add
`i++` inside the loop, for example after `console.log(i)`. The infinite
loop was not run.

### C5. Debugging the supplied code

The line numbers below count the supplied snippet from its first `const fee`
line:

| Line | Bug | Type | Fix |
|---:|---|---|---|
| 3 | `paid` is a string, so `paid + 5000` concatenates to `"300005000"` | Logic | Store the form value as a number, e.g. `let paid = 30000`, then add `5000` |
| 5 | `i < 10` stops at 9, so only nine increments happen | Logic | Use `i <= 10` |
| 6 | `count` is declared with `const` and then incremented | `TypeError: Assignment to constant variable.` | Declare it with `let` |
| 8 | `consol.log` is misspelled | `ReferenceError: consol is not defined` | Use `console.log` |

The first run stops at line 6 with an assignment-to-constant error, so the
line 8 error appears after fixing line 6 and running again. The corrected
code in `script.js` logs:

```text
Paid: 35000 Balance: 10500 Count: 10
```

### C6. Breakpoints

The first three passes of the C2 loop have these values after each pass:

| Pass | `number` | `sum` | `evenCount` |
|---:|---:|---:|---:|
| 1 | 1 | 1 | 0 |
| 2 | 2 | 3 | 1 |
| 3 | 3 | 6 | 1 |

The script logs those values in the Console to make them easy to compare
while stepping through the loop.

## Part D: Project milestone

The shared `js/script.js` is loaded with `defer` on all six main project
pages:

- **Home page (`index.html`):** displays a time-based greeting using
  `new Date().getHours()` and `if ... else if ... else`.
- **Contact page (`contact.html`):** calculates an estimated event-ticket
  total from the selected event price and ticket quantity. An `if ... else`
  validates the inputs, and a `for` loop adds each ticket price to the total.
- **Other project pages:** load the shared script safely; page-specific
  features run only when their matching elements exist.

The contact estimate is a front-end estimate only; the site does not yet
process or store bookings on a server.

## Review questions

1. Use `const` when a binding should not be reassigned; use `let` when it
   needs to change.
2. `string` (`"hello"`), `number` (`42`), `boolean` (`true`), `undefined`
   (an unassigned variable), and `null` (an intentional empty value).
   `typeof null` returns `"object"` for historical reasons.
3. With `+`, JavaScript concatenates when either operand is a string.
   `-` performs numeric conversion, so `"5" - 3` is `2`.
4. `==` allows type coercion; `===` checks value and type without coercion.
5. Use `for` when iterating a known sequence or count; use `while` when
   repetition depends on a condition that may change.
6. Read Console errors and line numbers; use `console.log()` or a debugger
   breakpoint to inspect values and execution.

## Optional challenge: KibuBungoma

The script logs the values from 1 to 50, substituting `Kibu` for multiples
of 3, `Bungoma` for multiples of 5, and `KibuBungoma` for multiples of
both. The complete result is displayed one item per line in the page.
