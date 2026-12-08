<?php
$pageTitle = "Event Booking Platform | Gallery";
$pageHeading = "Event Gallery";
$pageSubtitle = "Explore moments from our events.";
require __DIR__ . "/includes/header.php";
?>

<main>

        <section class="content-section">
            <h2>Event Pictures</h2>

            <div class="gallery-container">

                <figure>
                    <img src="images/concert.jpg" alt="Concert audience celebrating beneath falling confetti">
                    <figcaption>Music Concert</figcaption>
                </figure>

                <figure>
                    <img src="images/conference.jpg" alt="Audience attending a technology conference">
                    <figcaption>Technology Conference</figcaption>
                </figure>

                <figure>
                    <img src="images/party.jpg" alt="Colorful balloons arranged for a celebration">
                    <figcaption>Birthday Party</figcaption>
                </figure>

            </div>
        </section>

        <section class="content-section">
            <h2>Gallery Event Summary</h2>

            <div class="table-container">
                <table>
                    <caption>Summary of Events in Our Gallery</caption>

                    <thead>
                        <tr>
                            <th scope="col">Event</th>
                            <th scope="col">Category</th>
                            <th scope="col">Description</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Music Concert</td>
                            <td>Entertainment</td>
                            <td>Live music and performances.</td>
                        </tr>

                        <tr>
                            <td>Technology Conference</td>
                            <td>Education</td>
                            <td>Learning and sharing technology ideas.</td>
                        </tr>

                        <tr>
                            <td>Birthday Party</td>
                            <td>Celebration</td>
                            <td>Celebrating special occasions.</td>
                        </tr>
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="3">Three event categories displayed.</td>
                        </tr>
                    </tfoot>

                </table>
            </div>
        </section>

        <section class="video-section">
            <h2>Event Video</h2>

            <video controls width="600" height="350" poster="images/banner.jpg">
                <source src="media/event-intro.mp4" type="video/mp4">
                Your browser does not support HTML5 video.
            </video>
        </section>

        <aside class="notice">
            <h2>Want to Attend an Event?</h2>
            <p>Visit our events page to discover available events.</p>
            <a href="data.php">Explore Events</a>
        </aside>

    </main>

<?php require __DIR__ . "/includes/footer.php"; ?>