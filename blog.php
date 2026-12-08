<?php
$pageTitle = "Event Booking Platform | Blog";
$pageHeading = "Our Event Blog";
$pageSubtitle = "News, tips, and updates about events.";
require __DIR__ . "/includes/header.php";
?>

<main>

        <article class="blog-post">
            <header>
                <h2>Why You Should Attend Music Concerts</h2>

                <p>
                    Published on
                    <time datetime="2026-11-06">November 6, 2026</time>
                </p>
            </header>

            <figure>
                <img src="images/concert.jpg" alt="Concert audience celebrating beneath falling confetti">
                <figcaption>An energetic crowd enjoys a live concert.</figcaption>
            </figure>

            <p>
                Music concerts provide entertainment, create memories, and
                bring people together. They are a great opportunity to enjoy
                live performances from your favorite artists.
            </p>

            <p>
                Through our Event Booking Platform, you can discover and book
                exciting concerts with ease.
            </p>

            <footer>
                <p>Category: Entertainment</p>
            </footer>
        </article>

        <article class="blog-post">
            <header>
                <h2>Benefits of Attending Conferences</h2>

                <p>
                    Published on
                    <time datetime="2026-11-06">November 6, 2026</time>
                </p>
            </header>

            <figure>
                <img src="images/conference.jpg" alt="Audience attending a technology conference">
                <figcaption>A conference audience follows the presentation.</figcaption>
            </figure>

            <p>
                Conferences help people gain knowledge, develop skills,
                and interact with professionals in different fields.
            </p>

            <p>
                They are especially useful for students and people who want
                to improve their careers.
            </p>

            <footer>
                <p>Category: Education</p>
            </footer>
        </article>

        <aside class="notice">
            <h2>Explore More</h2>
            <p>Find exciting events and book your tickets today.</p>
            <a href="data.php">View Events</a>
        </aside>

    </main>

<?php require __DIR__ . "/includes/footer.php"; ?>