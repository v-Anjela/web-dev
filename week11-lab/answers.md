# Week 11 Lab Answers

## Part A: Usability review

### A1. Booking feedback

| Action | Result |
|---|---|
| Enter a five-digit phone number and book | A red border appears around the phone field. There is no written explanation or confirmation. |
| Enter a phone number with at least ten characters and book | The page says “Booked for” and the entered name. It does not check whether the name is present or whether the phone contains digits. |

### A2. Usability principles

| Principle | Problem in `broken.html` |
|---|---|
| Consistency | Booking and comment actions look like boxes but are not styled or presented as standard buttons. |
| Navigation | The opening-hours link says only “click here”, so its destination is unclear out of context. |
| Feedback | A successful booking gives a message, but an invalid phone only gets a red border. |
| Error messages | The phone error is not explained in words and is not associated with the field for assistive technology. |
| Readability | Body text is 11px and light grey on white. |
| Mobile usability | There is no viewport declaration, and the controls have no layout or sizing for a narrow screen. |

### A3. Phone viewport

At 360px wide, the default page scaling can make the already small text hard
to read. The narrow, unlabelled inputs and small clickable boxes are also
difficult to identify and use accurately.

### A4. Example website review

Example: a university student portal. A consistent navigation bar helps
students find units and notices (consistency and navigation). A vague
login error such as “Invalid input” does not tell a student what to correct
(feedback and error messages).

## Part B: Accessibility fixes

### B1. Lighthouse on the broken page

The Lighthouse score was not captured in this workspace. The page has
accessibility issues that Lighthouse can report, including missing document
language, unlabeled inputs, insufficient text contrast, and controls that
are not keyboard-operable. The exact score and order of findings depend on
the browser audit.

### B2. Keyboard test on the broken page

Tab reaches the inputs and the opening-hours link, but it does not reach
either clickable `div`. The Book and Post actions therefore cannot be
activated by keyboard. The focus outline is also removed, so the current
focus is difficult to see.

### B3. Changes in `fixed.html`

The fixed page has English document language and a descriptive title,
ordered headings, descriptive image text, associated labels, telephone
input, real forms and buttons, visible focus, readable high-contrast text,
descriptive link text, and written field errors connected with
`aria-describedby`. Its JavaScript is in `script.js` and uses event
listeners.

### B4. Lighthouse on the fixed page

The second Lighthouse score was not captured in this workspace. The fixes
address the listed structural and interaction problems; any remaining
findings should be taken from the local Lighthouse report.

### B5. Keyboard test on the fixed page

The form controls and buttons are keyboard-focusable. A user can move
between them with Tab and Shift+Tab, submit with Enter or Space, and see
the focus outline. Invalid input produces a written error beside the
relevant field.

## Part C: Web security

### C1. Cross-Site Scripting

- `Great service today` appears as ordinary text.
- `<b>Great service</b>` is rendered as bold text.
- `<img src="x" onerror="alert('XSS')">` attempts to load a missing image,
  then runs its event-handler JavaScript when the load fails.

If comments were stored and shown to every visitor, an attacker could run
script in each visitor's browser. Depending on the site, that could
manipulate the page or make requests as the visitor. The vulnerable code
uses `innerHTML`, which interprets the comment as markup.

### C2. XSS fix

The fixed page creates each comment with `document.createElement("p")` and
assigns its content with `textContent`. The three inputs display as text,
including the tags and image-handler characters. The booking result also
uses `textContent`.

### C3. Input validation

The phone must match `^0[17][0-9]{8}$`; the name must not be empty; and a
comment may contain no more than 200 characters. These checks are repeated
on the server in Week 12 because browser-side JavaScript can be bypassed
or altered. The server must validate before using or storing submitted
values.

### C4. SQL injection

1. The constructed query is:

   ```sql
   SELECT * FROM users WHERE email = '' OR 1=1 -- ' AND password = 'x'
   ```

2. The injected quote closes the email string, and `OR 1=1` is true for
   every row. MySQL treats the rest of the line after `-- ` as a comment,
   including the password condition.
3. Use placeholders and bind the values separately:

   ```php
   $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
   $stmt = $pdo->prepare($sql);
   $stmt->execute([$email, $pw]);
   ```

4. The example uses a plaintext password instead of a password hash, and
   `SELECT *` returns more user data than the login check needs.

### C5. Passwords

A password is the original secret; a password hash is a one-way derived
value stored for verification. PHP uses `password_hash()` to create a hash
and `password_verify()` to check a submitted password against it.

### C6. Cookies and HTTPS

Cookie values and a logged-in site's certificate issuer were not inspected
here. The requested observations must be made in the user's own logged-in
browser; no cookie values should be copied into this answer.

## Part D: Project milestone review

| Check | Result | What I changed |
|---|---|---|
| Every page has `lang`, a clear title and headings in order | Fix | Changed standalone notice headings to `h2`. |
| Every image has suitable alt text | Pass | Images have descriptive alternatives. |
| Every input has a label | Pass | Project forms have associated labels. |
| Actions work with keyboard and show focus | Fix | Escape now closes the mobile navigation and returns focus to its button. |
| Text contrast is at least 4.5:1 | Pass | The existing foreground/background combinations use high-contrast colors. |
| Errors are shown in words beside the field | Pass | Booking validation writes the specific error beside each field. |
| User text uses `textContent`, not `innerHTML` | Pass | Project-generated user text is inserted as text. |
| Inputs are checked against allow-list rules | Pass | Phone characters, event IDs and ticket counts are constrained in the booking form. |
| No sensitive data is stored in browser or GitHub | Pass | Only the non-sensitive theme preference is stored in localStorage. |
| Lighthouse accessibility score, before and after | Not recorded | Lighthouse was not run in this workspace. |

## Review questions

1. **Four usability principles:** consistency (same navigation placement),
   feedback (a clear save confirmation), error prevention (confirm before
   deleting), and recognition rather than recall (visible labels/options).
2. **POUR:** Perceivable, Operable, Understandable and Robust.
3. A placeholder disappears when a value is entered and may be missed by
   assistive technology; a label remains available and identifies the
   field.
4. Use `alt=""` when an image is decorative and adds no information beyond
   nearby text.
5. First rule of ARIA: use native HTML elements and semantics when they
   already provide the required behavior.
6. Input validation checks whether data meets rules. Output encoding makes
   data safe for the context where it is displayed. Output encoding,
   such as inserting comments with `textContent`, prevents markup from
   being interpreted when displayed.
7. A prepared statement keeps SQL structure separate from user values, so
   input is treated as data rather than executable SQL.
8. HTTPS encrypts traffic in transit and authenticates the server through
   its certificate. It does not secure a compromised server or prevent
   unsafe application code, phishing, or client-side attacks.

## Optional challenge: Week 9 menu

The Week 9 menu uses a button with `aria-expanded` and `aria-controls`.
The script updates `aria-expanded` when toggled and closes the menu with
Escape, returning focus to the menu button.
