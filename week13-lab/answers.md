# CSC2130 Week 13 Lab Answers

## Part A: SQL and phpMyAdmin

Run the statements in `queries.sql` from top to bottom. Before A5 the
sample data gives these counts: all patients 5; names and phones 5; female
patients 3; November 2026 registrations 2; names containing `Wa` 1; total
patients 5. After A5, patient 2 has phone `0799000111`, patient 5 is absent,
and 4 patients remain. A6's UPDATE has no WHERE clause, so it changes every
patient's phone number to `0700000000`.

The optional `visits` table uses a foreign key with `ON DELETE RESTRICT`.
Deleting a patient with visits is rejected until the related visit rows are
removed.

## Part B: PDO and queries

`db.php` connects with PDO and prints only `Database connection failed`
when the connection cannot be made; the detailed exception goes to the
server log. Changing the database name to `clinic_dbx` produces that
generic message.

`list.php` uses `fetchAll()` for the matching rows and escapes every
displayed value. `view.php` uses a prepared statement for its ID. Search
uses `LIKE ?` and the bound value `%search text%`.

The unsafe demonstration query would return every row for
`view_unsafe.php?id=0 OR 1=1`, because the injected OR condition is true.
The safe `view.php` treats the complete input as one value and returns
“Patient not found.” The temporary unsafe demonstration file is not kept
in the submitted application.

## Part C: CRUD tests

Database-dependent checks need Apache and MySQL running and the SQL in
`clinic_db.sql` imported. MySQL was not running in this environment, so
these are the expected outcomes from the implemented pages; run them
locally and replace this note with your observed results:

| Test | Expected behavior |
|---|---|
| Add a valid patient | Redirects to the list and the row appears |
| Add a patient with phone `12345` | Validation error; no row is inserted |
| Edit a patient's phone | Redirects to that patient's view with the new phone |
| Open `edit.php?id=999` | “Patient not found.” |
| Cancel the delete confirmation | Request is cancelled; patient remains |
| Confirm delete | Admin deletes the patient; it disappears from the list |
| Add a patient named `<b>Test</b>` | The value is escaped and shown as plain text |

Delete uses POST because deleting changes server data. A GET link can be
triggered by crawlers, previews, or cross-site requests without the user
intending to confirm a destructive action. POST plus the confirmation
dialog reduces accidental deletion; authorization is still enforced on
the server.

## Part D: Database login and access control

Create the first administrator at `add_user.php`; the first account is
forced to the admin role. Sign in as that administrator and create a staff
account. Only hashes from `password_hash()` are stored. Login retrieves
the row by email with a prepared statement and checks the hash with
`password_verify()`.

| Test | Expected behavior |
|---|---|
| Open `list.php` while logged out | Redirects to `login.php` |
| Log in as staff | Patient list appears; no Delete buttons |
| Staff submits a copied delete form | HTTP 403 and “Access denied”; nothing deleted |
| Admin deletes a patient | Patient is removed unless visits prevent deletion |
| Log out, then open `add.php` | Redirects to `login.php` |

Hiding a Delete button is only a display change. A user can submit a
crafted request directly, so `delete.php` checks the role on every request.

## Part E: Project milestone

The project database uses `users.id` and `bookings.booking_id` as primary
keys, and `events.event_id` as the event lookup key. `contact.php` creates
bookings; `bookings.php` lists them; `booking.php` views one; `edit-booking.php`
updates one; and `delete-booking.php` deletes one. Management routes and
the dashboard require a session. Deletion is admin-only. Import
`event_booking_db.sql` and create the first admin through `add-user.php`.

`db.php` should not contain a production password in a public repository.
This lab reads connection settings from environment variables, with the
documented local XAMPP root/empty-password defaults; keep real credentials
in environment settings or an ignored local configuration file.

## Review questions

1. A primary key uniquely identifies each row. `patient_id` is stable and
   unique, while names can repeat or change.
2. `SELECT full_name FROM patients WHERE gender = 'Male' ORDER BY registered DESC;`
3. `fetch()` returns one row; `fetchAll()` returns all remaining rows.
4. A prepared statement sends SQL structure separately from bound values.
   `0 OR 1=1` is therefore treated as an ID value, not executable SQL.
5. A hash allows password verification without storing the original
   password; a database leak does not directly reveal users' passwords.
6. Users can construct requests that bypass hidden buttons, so the server
   must verify authorization before changing data.
7. A database password in public source can be copied and used to access
   the database. Use environment variables or an ignored local config file
   and commit only a safe example configuration.

## Optional challenge: visits

Each visit has its own `visit_id` and a `patient_id` foreign key.
`view.php` lists visits newest first and provides a visit form. The
foreign key prevents deleting a patient that still has visits because the
constraint uses `ON DELETE RESTRICT`.
