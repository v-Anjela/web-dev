# Event Booking Platform

## Project Description

The Event Booking Platform is a website designed to help users discover
and book different events such as music concerts, conferences, birthday
parties, business seminars, and end-year parties.

The project demonstrates the use of HTML5, CSS, JavaScript, PHP, MySQL and
sessions in developing a structured, responsive and interactive website.
The booking form is validated on the server and saves records to MySQL.
Staff sign in with database-backed password hashes to manage bookings.

## Course Information

- Course Code: CSC2130
- Course Name: Introduction to Web Development
- Project: Event Booking Platform
- Laboratory: Weeks 2–13

## Project Objectives

1. Create a multi-page website using HTML5.
2. Use semantic HTML elements.
3. Create navigation links between pages.
4. Display images using the img element.
5. Create structured HTML tables.
6. Embed audio and video.
7. Embed Google Maps using an iframe.
8. Apply CSS styling to web pages.
9. Use JavaScript to display a greeting and calculate event ticket totals.
10. Validate booking data in PHP and protect account pages with sessions.
11. Store users and bookings in MySQL with prepared statements.

## Project Files

- index.php: Home page with event discovery search, category shortcuts, and featured booking actions
- about.php: About the platform
- blog.php: Event articles and blog posts
- contact.php: Contact information, event booking form, server-side validation and submission reference
- data.php: Database-backed, filterable event catalog with descriptions, photos and booking links
- gallery.php: Event images, table, and video
- login.php, dashboard.php and logout.php: Database login and session pages
- add-event.php: Admin-only event publishing form with validated image uploads
- add-user.php: Create the first admin, then add admin/staff accounts
- bookings.php, booking.php, edit-booking.php, delete-booking.php: Protected booking CRUD
- includes/: Shared PHP layout, session/authentication helpers and database connection
- event_booking_db.sql: Database schema, event details and sample event seed data
- css/style.css: Shared website styling
- js/script.js: Event catalog, saved-event interaction, hamburger navigation, booking estimate and submit feedback
- week5-lab/: Week 5 CSS fundamentals exercise and written answers
- week6-lab/: Week 6 layout and responsive design exercise
- week7-lab/: Week 7 JavaScript fundamentals lab and written answers
- week8-lab/: Week 8 functions, arrays, objects and events lab
- week9-lab/: Week 9 DOM manipulation lab and written answers
- week10-lab/: Week 10 form, JSON, cookies and storage lab
- week11-lab/: Week 11 usability, accessibility and security lab
- week12-lab/: Week 12 PHP, form handling, sessions and login lab
- week13-lab/: Week 13 MySQL, PHP CRUD, role checks and visits challenge

## Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP 8
- Apache (XAMPP)
- Visual Studio Code
- Git
- GitHub

## Event Photo Sources

The locally stored event photos are from Unsplash and are used under the
[Unsplash License](https://unsplash.com/license):

- Event hero: [photo-1501386761578-eac5c94b800a](https://images.unsplash.com/photo-1501386761578-eac5c94b800a)
- Concert: [photo-1492684223066-81342ee5ff30](https://images.unsplash.com/photo-1492684223066-81342ee5ff30)
- Conference: [photo-1540575467063-178a50c2df87](https://images.unsplash.com/photo-1540575467063-178a50c2df87)
- Celebration: [photo-1530103862676-de8c9debad1d](https://images.unsplash.com/photo-1530103862676-de8c9debad1d)

## Folder Structure

EventBookingPlatform/

    index.php
    about.php
    blog.php
    contact.php
    data.php
    gallery.php
    login.php
    add-user.php
    add-event.php
    dashboard.php
    logout.php
    bookings.php
    booking.php
    edit-booking.php
    delete-booking.php
    event_booking_db.sql
    includes/
        header.php
        footer.php
        session.php
        auth.php
        db.php
        db.local.php.example
    README.md
    css/
        style.css
    js/
        script.js

    week5-lab/
        index.html
        style.css
        answers.md

    week6-lab/
        index.html
        style.css
        answers.md

    week7-lab/
        index.html
        script.js
        answers.md

    week8-lab/
        index.html
        style.css
        script.js
        answers.md

    week9-lab/
        index.html
        style.css
        script.js
        answers.md

    week10-lab/
    week11-lab/
    week12-lab/
    week13-lab/

    images/
        logo.svg
        banner.jpg
        concert.jpg
        conference.jpg
        party.jpg
        kibabii-logo.svg
        events/ (uploaded event photos)

    media/
        welcome.mp3
        event-intro.mp4

## How to Run the Project

1. Copy the project folder into `C:\xampp\htdocs\csc2130-project`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Import `event_booking_db.sql` in phpMyAdmin.
4. Configure database access with environment variables (`EVENT_DB_HOST`,
   `EVENT_DB_NAME`, `EVENT_DB_USER`, `EVENT_DB_PASS`) or copy
   `includes/db.local.php.example` to the ignored `includes/db.local.php`
   and set local values there. The XAMPP default `root` account with an
   empty password is for local development only.
5. Open `http://localhost/csc2130-project/`. Do not open `.php` files by
   double-clicking them or through a static preview; PHP only runs through a
   PHP-enabled web server.
6. Ensure the `images/` and `media/` folders are present.
7. On a new database, use `add-user.php` to create the first administrator.
   The first account is forced to the admin role; sign in and create a
   staff account. Passwords are stored as hashes.
8. For an existing database, import the updated `event_booking_db.sql` to
   create event details for the seeded events. Existing booking records are
   retained.

Choose **Book** beside an event (or **Book this event** on the home page) to
open a preselected booking form. Successful submissions are saved in MySQL
and return a reference number. The site records booking requests but does
not process payments.

To publish an event, sign in as an administrator, open the dashboard, and
choose **Publish an event**. Enter its category, date, optional start time,
venue, ticket price, and description, then upload a JPEG, PNG, or WebP image
up to 5 MB. Published events appear on the home page and events table and can
be booked from either page. The `images/events/` folder must be writable by
Apache for image uploads.

Do not commit `includes/db.local.php` or real database credentials. The
`.gitignore` excludes the local configuration file.

If Apache cannot start because port 80 is already in use, open
`C:\xampp\apache\conf\httpd.conf`, change `Listen 80` to `Listen 8080` and
`ServerName localhost:80` to `ServerName localhost:8080`, then restart Apache.
Use `http://localhost:8080/csc2130-project/` afterward.

## Git Commands

Initialize Git:

    git init

Add files:

    git add .

Commit changes:

    git commit -m "Create Event Booking Platform"

Connect to GitHub:

    git remote add origin YOUR_GITHUB_REPOSITORY_URL

Push the project:

    git branch -M main
    git push -u origin main

## Conclusion

The Event Booking Platform demonstrates the fundamental concepts of
HTML5 and CSS. It includes web page structure, navigation, images,
tables, audio, video, and embedded maps.