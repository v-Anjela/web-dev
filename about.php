<?php
$pageTitle = "Event Booking Platform | About Us";
$pageHeading = "About Us";
$pageSubtitle = "Learn more about our event booking services.";
require __DIR__ . "/includes/header.php";
?>

<main>

        <section class="content-section">
            <h2>Who We Are</h2>

            <p>
                We are an <strong>Event Booking Platform</strong> dedicated to
                helping people find and book events conveniently.
            </p>

            <p>
                Our platform provides a simple and reliable way to discover
                <em>concerts, conferences, parties, and other special events</em>.
            </p>

            <p>
                We believe that every event should create a
                <mark>memorable experience</mark>.
            </p>
        </section>

        <section class="content-section">
            <h2>Our Mission</h2>

            <p>
                Our mission is to make event booking easy, accessible, and
                convenient for everyone.
            </p>

            <h2>Our Vision</h2>

            <p>
                Our vision is to become a trusted platform for discovering
                and booking exciting events.
            </p>
        </section>

        <section class="content-section">
            <h2>Our Event Booking Process</h2>

            <ol>
                <li>Browse available events.</li>
                <li>Select your preferred event.</li>
                <li>Choose the ticket quantity.</li>
                <li>Enter your booking details.</li>
                <li>Confirm your booking.</li>
            </ol>
        </section>

        <section class="content-section">
            <h2>Technical Terms</h2>

            <dl>
                <dt><strong>HTML</strong></dt>
                <dd>HyperText Markup Language used to structure web pages.</dd>

                <dt><strong>CSS</strong></dt>
                <dd>Cascading Style Sheets used to style web pages.</dd>

                <dt><strong>Website</strong></dt>
                <dd>A collection of related web pages.</dd>

                <dt><strong>Event Booking</strong></dt>
                <dd>The process of reserving a place or ticket for an event.</dd>
            </dl>
        </section>

        <section class="content-section">
            <h2>Website Development</h2>

            <ul>
                <li>Front-End Development
                    <ul>
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>JavaScript</li>
                    </ul>
                </li>

                <li>Back-End Development
                    <ul>
                        <li>PHP</li>
                        <li>MySQL</li>
                    </ul>
                </li>
            </ul>
        </section>

        <section class="content-section">
            <h2>Event Images</h2>

            <div class="image-container">
                <figure>
                    <img src="images/concert.jpg" alt="Concert audience celebrating beneath falling confetti">
                    <figcaption>Music Concert</figcaption>
                </figure>

                <figure>
                    <img src="images/conference.jpg" alt="Audience attending a technology conference">
                    <figcaption>Business Conference</figcaption>
                </figure>
            </div>
        </section>

        <section class="audio-section">
            <h2>Listen to Our Welcome Audio</h2>

            <audio controls>
                <source src="media/welcome.mp3" type="audio/mpeg">
                Your browser does not support HTML5 audio.
            </audio>
        </section>

    </main>

<?php require __DIR__ . "/includes/footer.php"; ?>