<?php
require_once __DIR__ . "/includes/functions.php";

$homepageEvents = [];
$featuredEvent = null;
$eventsError = "";
try {
    require __DIR__ . "/includes/db.php";
    $statement = $pdo->query(
        "SELECT e.event_id AS id, e.event_name AS name, e.ticket_price AS price, " .
        "d.category, d.event_date AS date, d.event_time AS time, d.venue, " .
        "d.description, d.event_image AS image " .
        "FROM events e JOIN event_details d ON d.event_id = e.event_id " .
        "WHERE d.is_published = 1 ORDER BY d.event_date ASC, e.event_id ASC"
    );
    $homepageEvents = $statement->fetchAll();
    foreach ($homepageEvents as $event) {
        if ($event["date"] >= date("Y-m-d")) {
            $featuredEvent = $event;
            break;
        }
    }
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $eventsError = "Events are temporarily unavailable. Please try again later.";
}

$categoryLabels = [
    "entertainment" => "Entertainment",
    "education" => "Education",
    "celebration" => "Celebration",
    "business" => "Business"
];
$pageTitle = "Event Booking Platform | Home";
$pageHeading = "Event Booking Platform";
$pageSubtitle = "Your gateway to unforgettable experiences!";
require __DIR__ . "/includes/header.php";
?>

<main>

        <section class="home-hero" aria-labelledby="home-hero-heading">
            <div class="home-hero-copy">
                <p class="home-eyebrow">EVENTS WORTH SHOWING UP FOR</p>
                <h2 id="home-hero-heading">Find your next <span>great experience.</span></h2>
                <p class="home-hero-description">
                    Discover concerts, conferences, and celebrations happening around Bungoma.
                </p>
                <p id="event-greeting" aria-live="polite"></p>

                <form class="home-search" action="data.php" method="get" role="search">
                    <div class="form-group">
                        <label for="home-category">Category</label>
                        <select id="home-category" name="event_category">
                            <option value="">All categories</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="education">Education</option>
                            <option value="celebration">Celebration</option>
                            <option value="business">Business</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="home-date">Event date</label>
                        <input id="home-date" type="date" name="event_date">
                    </div>
                    <div class="form-group">
                        <label for="home-location">Location</label>
                        <input id="home-location" type="search" name="event_location"
                               placeholder="Bungoma or Kibabii">
                    </div>
                    <button class="btn form-button" type="submit">Find events</button>
                </form>

                <nav class="home-category-links" aria-label="Browse event categories">
                    <a href="data.php">All events</a>
                    <a href="data.php?event_category=entertainment">Music</a>
                    <a href="data.php?event_category=education">Learning</a>
                    <a href="data.php?event_category=celebration">Celebrations</a>
                    <a href="data.php?event_category=business">Business</a>
                </nav>
            </div>

            <div class="home-hero-art">
                <img src="<?= project_h($featuredEvent["image"] ?? "images/banner.jpg") ?>"
                     alt="<?= project_h($featuredEvent ? $featuredEvent["name"] . " event" : "Crowd enjoying a live event under colorful lights") ?>"
                     class="banner">
                <?php if ($featuredEvent): ?>
                    <div class="home-featured-card">
                        <p class="home-featured-label">UP NEXT</p>
                        <h3><?= project_h($featuredEvent["name"]) ?></h3>
                        <p class="home-featured-detail">
                            <time datetime="<?= project_h($featuredEvent["date"]) ?>">
                                <?= project_h(date("d F Y", strtotime($featuredEvent["date"]))) ?>
                            </time>
                            <span aria-hidden="true">·</span> <?= project_h($featuredEvent["venue"]) ?>
                        </p>
                        <p class="home-featured-price">From <strong>KSh <?= number_format((float) $featuredEvent["price"]) ?></strong></p>
                        <a class="btn" href="contact.php?event=<?= rawurlencode($featuredEvent["id"]) ?>">Book this event</a>
                    </div>
                <?php else: ?>
                    <div class="home-featured-card">
                        <p class="home-featured-label">UP NEXT</p>
                        <h3>No upcoming events yet</h3>
                        <p class="home-featured-detail">Check the event listings for newly published dates.</p>
                        <a class="btn" href="data.php">Browse events</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="features" aria-labelledby="popular-events-heading">
            <h2 id="popular-events-heading">Find your kind of event</h2>
            <p>Save an event for later or go straight to booking.</p>

            <?php if ($eventsError !== ""): ?>
                <p class="field-error" role="alert"><?= project_h($eventsError) ?></p>
            <?php elseif (!$homepageEvents): ?>
                <p>No events have been published yet.</p>
            <?php else: ?>
                <div class="card-container">
                    <?php foreach ($homepageEvents as $event): ?>
                        <article class="event-card">
                            <img src="<?= project_h($event["image"]) ?>" alt="<?= project_h($event["name"] . " event") ?>" loading="lazy">
                            <p class="event-card-category"><?= project_h($categoryLabels[$event["category"]] ?? ucfirst($event["category"])) ?></p>
                            <h3><?= project_h($event["name"]) ?></h3>
                            <p class="event-card-schedule">
                                <?= project_h(date("d F Y", strtotime($event["date"]))) ?>
                                <?php if ($event["time"]): ?> · <?= project_h(substr($event["time"], 0, 5)) ?><?php endif; ?>
                                · <?= project_h($event["venue"]) ?>
                            </p>
                            <p class="event-card-description"><?= project_h($event["description"]) ?></p>
                            <p class="event-card-price">From <strong>KSh <?= number_format((float) $event["price"]) ?></strong></p>
                            <div class="event-card-actions">
                                <button class="event-action save-event" type="button"
                                        data-event-id="<?= project_h($event["id"]) ?>"
                                        data-event-name="<?= project_h($event["name"]) ?>"
                                        data-price="<?= project_h($event["price"]) ?>">
                                    Save event
                                </button>
                                <a class="btn" href="contact.php?event=<?= rawurlencode($event["id"]) ?>">Book this event</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="intro">
            <h2>Welcome to Our Event Booking Platform</h2>

            <p>
                Our platform helps people discover, plan, and book different
                events. Whether you love concerts, conferences, or birthday
                parties, we make event booking simple and convenient.
            </p>

            <p>
                We connect event organizers with people looking for exciting
                experiences.
            </p>
        </section>

        <section class="content-section" aria-labelledby="saved-events-heading">
            <h2 id="saved-events-heading">My Saved Events</h2>
            <p id="saved-events-message" role="status" aria-live="polite">
                Save an event from the cards above to keep it on this page.
            </p>
            <ul id="saved-event-list" class="saved-event-list"></ul>
        </section>

        <section class="booking-steps">
            <h2>How to Book an Event</h2>

            <ol>
                <li>Visit our events page.</li>
                <li>Select your preferred event.</li>
                <li>Choose the number of tickets.</li>
                <li>Complete your booking.</li>
                <li>Receive your booking confirmation.</li>
            </ol>
        </section>

        <section class="video-section">
            <h2>Watch Our Event Introduction</h2>

            <video controls width="600" height="350" poster="images/banner.jpg">
                <source src="media/event-intro.mp4" type="video/mp4">
                Your browser does not support HTML5 video.
            </video>
        </section>

        <aside class="notice">
            <h2>Upcoming Events</h2>
            <p>Stay updated with our latest concerts, conferences, and celebrations.</p>
            <a href="data.php">View Upcoming Events</a>
        </aside>

    </main>

<?php require __DIR__ . "/includes/footer.php"; ?>