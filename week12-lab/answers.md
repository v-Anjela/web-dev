# Week 12 Lab Answers

## PHP setup

The local XAMPP PHP CLI reports PHP 8.5.12. The temporary `phpinfo()` page
is not included in the submitted folder because it exposes server details.

## Part A: PHP basics

### A1. PHP output

The browser's View Source shows the rendered heading and date, not the PHP
code. PHP runs on the server and sends its generated HTML to the browser.

### A2. Variables and quotes

Double-quoted strings interpolate variables. Concatenation with `.` produces
the same sentence by joining separate values. Single-quoted strings keep
variable names literal, so `$name` appears as `$name` rather than its value.

### A3. Grades

| Mark | Grade |
|---:|:---:|
| 39 | E |
| 40 | D |
| 59 | C |
| 70 | A |
| 100 | A |

### A4. Unit marks

The page loops through an associative array and uses `grade()` for each
row. The five marks average to 64.8.

### A5. Seven times table

The `for` loop prints the products from 7 × 1 through 7 × 12.

### A6. `==` and `===`

`==` compares values after type conversion; `===` requires the value and
type to match. `5 == "5"` is `true`; `5 === "5"` is `false`.

## Part B: Processing forms

### B1. GET

The submitted search term appears in the address bar as the `q` query
parameter, for example `search.php?q=concert`. GET appends form values to
the URL, so they are visible in browser history and should not be used for
passwords or other sensitive values.

### B2–B5. Registration

The register page reads POST values on the server, trims them, validates
the full name, email, phone and age, and prints errors above the form.
Values are escaped with `htmlspecialchars()` when shown again. With
`<b>Juma</b>` as the name, the tags appear as text; removing
`htmlspecialchars()` would cause the browser to render `Juma` in bold.

### B6. Server validation

The PHP validation runs after a POST even when JavaScript is unavailable
or a browser-side attribute is removed. Client-side checks can be bypassed,
so the server must validate before accepting submitted values.

### B7. Includes

`a1.php`, `search.php` and `register.php` include `header.php` and
`footer.php`. The links are written once in `header.php`.

## Part C: Sessions and login

### C1. Visit counter

The session counter starts at 1 and increases on each request in that
browser session. A private window has a separate session cookie, so its
counter starts at 1. The session cookie value is not copied into this file
because it functions as a bearer token.

### C2–C3. Password hash and test users

The one-use hash was generated locally with PHP's `password_hash()` and
only the hash is kept in `users.php`. The temporary hash-generation page
is not included.

### C4–C6. Login, dashboard and logout

The login handler uses `password_verify()`, regenerates the session ID on
success, and redirects to the protected dashboard. The dashboard redirects
unauthenticated visitors to `login.php`. Logout clears and destroys the
session before redirecting. Both test accounts use the lab password
`Kibu@2026`; one is a student and one is an admin for the optional exercise.

### C7. Login checks

| Test | Result |
|---|---|---|
| Open `dashboard.php` without logging in | Redirects to `login.php` |
| Correct email, wrong password | Shows “Wrong email or password” |
| Unknown email | Shows the same “Wrong email or password” message |
| Correct email and password | Redirects to the dashboard and greets the account |
| Log out, then use Back and reload | The session is destroyed; the dashboard redirects to login |

## Part D: Project milestone

The public event pages remain public. The booking page processes its POST
with server-side validation and escaped output. In the project, the
protected page is `dashboard.php`, which redirects to `login.php` when no
user is signed in. In the Week 12 lab, `admin.php` also redirects guests to
login and returns HTTP 403 to a signed-in non-admin.

## Review questions

1. Client-side code runs in the browser, such as the event booking estimate
   in `js/script.js`. Server-side code runs in PHP, such as validating a
   posted booking in `contact.php`.
2. Double-clicking a PHP file opens it as text because no PHP server
   interprets it. `http://localhost/` sends the request to Apache and PHP.
3. `$_GET` contains URL query parameters and is useful for searches.
   `$_POST` contains values submitted in the request body and is suitable
   for forms that change or submit data.
4. `htmlspecialchars()` encodes HTML-significant characters so submitted
   text is displayed as text instead of markup. It helps prevent
   cross-site scripting when output is placed in HTML.
5. `include` reports a warning and continues if a file is missing.
   `require` reports a fatal error and stops the script.
6. Session data is stored server-side. The browser sends a session ID
   cookie, which the server uses to find the corresponding session.
7. A password hash is one-way to verify and reduces exposure if the user
   database is disclosed; the original password is not stored.
8. `header("Location: ...")` only sends a redirect response. `exit`
   prevents the rest of the current script from running after the redirect.

## Optional challenge

`users.php` assigns `student` and `admin` roles. `login.php` stores the
role in the session, and `admin.php` allows only admins; a signed-in
non-admin receives HTTP 403 and “Access denied”. `session.php` records
each request time and expires a session after 15 minutes without activity.
