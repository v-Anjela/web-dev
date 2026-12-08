# Week 10 Lab Answers

## Part A: Client-side form validation

### A1. Error helpers

`showError(input, message)` places the message in the input's next sibling,
adds `.invalid`, and marks the input with `aria-invalid="true"`.
`clearError(input)` clears that message, removes `.invalid`, and resets the
ARIA state.

### A2. Submit validation

The submit listener calls `preventDefault()` and checks every field. It
clears old messages before checking, so corrected fields no longer show
stale errors. A failed check prevents submission; a valid form displays
the success message and resets because there is no server.

### A3. Validation rules

The script trims the name and requires at least three characters, checks
the email pattern, accepts integer ages from 16 through 100, requires at
least eight password characters including a digit, and compares the
confirmation with the password.

### A4. Successful registration

When all fields are valid, the page displays `Registration successful` and
resets the form. It still prevents the default submission.

### A5. Test results

| Test input | Accepted or rejected | Message |
|---|---|---|
| Name contains only spaces | Rejected | `Enter your full name (at least 3 letters).` |
| Email `juma@kibu` | Rejected | `Enter an email like name@example.com.` |
| Age `15` | Rejected | `Age must be a number from 16 to 100.` |
| Age `abc` | Rejected | `Age must be a number from 16 to 100.` |
| Password `password` | Rejected | `Use 8 or more characters, including a number.` |
| Password `kibu2026`, confirmation `kibu2025` | Rejected | `Passwords do not match.` |

### A6. Live feedback

Each field is rechecked on `input`. Its message and invalid border clear as
soon as its value is valid. If the password changes after a confirmation
has been entered, the confirmation is checked again too.

## Part B: JSON

### B1. Valid JSON

The script runs `JSON.parse()` on each example when the page loads and logs
whether it is valid in the browser Console.

| Example | Valid? | Reason |
|---|---|---|
| `{"name": "Wanjiku", "year": 2}` | Yes | Keys and string values use double quotes. |
| `{name: "Wanjiku", year: 2}` | No | Property names are not quoted. |
| `{'name': 'Wanjiku'}` | No | JSON strings and keys require double quotes. |
| `["HTML", "CSS", "JavaScript",]` | No | JSON does not allow a trailing comma. |
| `{"units": ["CSC 2130", "CSC 2110"], "active": true}` | Yes | Valid object, array, string and boolean syntax. |

### B2. Student object

```js
const student = {
    name: "Wanjiku",
    registrationYear: 2024,
    units: ["CSC 2130", "CSC 2110", "MAT 2101"],
    fees: { paid: 30000, balance: 15500 }
};
```

`JSON.stringify(student)` produces compact JSON on one line.
`JSON.stringify(student, null, 2)` produces the same data with two-space
indentation and line breaks, which is easier for a person to read.
The script logs both forms in the browser Console.

### B3. Parse books

The script parses the supplied JSON string and logs the second title,
`The River Between`, and the number of books, `2`.

### B4. `typeof`

Before stringifying, the student value is an `object`. `JSON.stringify()`
returns a `string`. Parsing that JSON string with `JSON.parse()` creates an
object again, so its type is `object`. The script logs all three results in
the browser Console.

## Part C: localStorage

### C1–C3. Preferred name

The Save button stores the trimmed preferred name under
`week10PreferredName`. On page load the greeting reads it and says
`Welcome back, NAME`. Forget me removes the key and restores `Welcome`.

### C4. Saved to-do list

Tasks are kept in an array of strings and saved with
`localStorage.setItem(key, JSON.stringify(tasks))` after each addition or
deletion. On load, `JSON.parse()` restores a valid saved array. If the key
is missing, the lab starts with an empty list. Invalid saved data is
cleared rather than crashing the page.

### C5. Stored value type

After `localStorage.setItem("count", 5)`,
`typeof localStorage.getItem("count")` is `"string"` because localStorage
stores strings. Use `Number(localStorage.getItem("count"))` to get the
number `5` back.

### C6. Suitable storage

| Item | Suitable? | Reason |
|---|---|---|
| Theme choice | Suitable | A non-sensitive display preference. |
| Login password | Not suitable | Browser storage is accessible to scripts and is not a password vault. |
| Draft comment | Suitable only if non-sensitive | It is useful to restore, but avoid saving private content on shared devices. |
| National ID number | Not suitable | Highly sensitive identity data should not be stored there. |
| Last page visited | Suitable | A non-sensitive navigation preference. |
| Bank PIN | Not suitable | Financial authentication data must never be stored in browser storage. |

## Part D: Cookies and sessions

### D1–D2. Theme cookie

Changing the theme saves a `theme` cookie with a 30-day `max-age`,
`path=/` and `SameSite=Lax`. `getCookie(name)` returns the decoded value
or `null`. On load the page applies the cookie's theme and updates the
select.

### D3. Update and delete

Choosing the other theme updates the cookie and restarts its 30-day
expiration. The Delete theme cookie button sets `max-age=0` and `path=/`.
The browser's displayed Expires date depends on when the cookie was set;
it is approximately 30 days later, and deletion makes it expire
immediately. Cookies require localhost or Live Server rather than a
`file:///` URL in Chrome.

### D4. Cookie string

After setting both cookies, `document.cookie` is a semicolon-separated
string such as `theme=dark; lang=en`. The order can vary. JavaScript sees
cookie name/value pairs, not attributes such as `max-age`.

### D5. Cookie and session questions

1. `Secure` restricts a cookie to HTTPS; `SameSite` limits when it is sent
   with cross-site requests; `HttpOnly` prevents JavaScript access.
   JavaScript cannot set `HttpOnly`; the server must set it in a response.
2. Cookies are sent with matching HTTP requests and have size limits;
   localStorage is not automatically sent to a server and usually stores
   more data. Both need careful handling and expiration/cleanup.
3. HTTP is stateless because each request is independent and does not
   automatically remember earlier requests. A server-side session stores
   user state between requests and associates it with a session identifier.
4. The browser stores a session ID, usually in a cookie; the server stores
   the session's account and application data.
5. A password in a cookie is exposed and may be sent with requests. Do not
   store it there. Authenticate securely on the server and use a
   server-managed session with a protected session cookie.

## Part E: Project milestone

- The Contact page booking form is validated by `js/script.js`, with a
  separate message beside each invalid field. Its submit handler prevents
  navigation and only displays feedback after valid fields are supplied.
- The project stores only the non-sensitive theme preference
  (`eventBookingTheme`) in localStorage. It is read on page load and applied
  to the body; no name, email, phone, password or booking data is stored.
- The theme button is in the shared navigation on all six main pages, and
  the preference is applied consistently throughout the project.

## Review questions

1. JavaScript validation can be bypassed or disabled, so the server must
   validate every submitted value before trusting or storing it.
2. `JSON.stringify()` converts a JavaScript value to JSON text;
   `JSON.parse()` converts valid JSON text back to a JavaScript value.
3. `setItem()` saves a string; `getItem()` reads it; `removeItem()` deletes
   one key; `clear()` deletes every key for that origin.
4. Set the cookie again with the same name and path and `max-age=0`.
5. A theme preference is an appropriate cookie use. A password or bank PIN
   is an inappropriate use.

## Optional challenge: Registration draft

Each input event saves a JSON object containing only `name`, `email` and
`age` in localStorage. On reload, those values refill the form. Password
and confirmation values are never included. After successful validation,
the draft is removed.
