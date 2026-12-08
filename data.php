<?php
require_once __DIR__ . "/includes/functions.php";
$categoryOptions = [
    "entertainment" => "Entertainment",
    "education" => "Education",
    "celebration" => "Celebration",
    "business" => "Business"
];

$selectedCategory = $_GET["event_category"] ?? "";
if (!is_string($selectedCategory) || !array_key_exists($selectedCategory, $categoryOptions)) {
    $selectedCategory = "";
}

$selectedDate = $_GET["event_date"] ?? "";
if (!is_string($selectedDate)) {
    $selectedDate = "";
}
if ($selectedDate !== "") {
    $parsedDate = DateTime::createFromFormat("!Y-m-d", $selectedDate);
    if (!$parsedDate || $parsedDate->format("Y-m-d") !== $selectedDate) {
        $selectedDate = "";
    }
}

$selectedLocation = $_GET["event_location"] ?? "";
if (!is_string($selectedLocation)) {
    $selectedLocation = "";
}
$selectedLocation = substr(trim($selectedLocation), 0, 100);

$filteredEvents = [];
$pageError = "";
try {
    require __DIR__ . "/includes/db.php";
    $conditions = ["d.is_published = 1"];
    $parameters = [];
    if ($selectedCategory !== "") {
        $conditions[] = "d.category = :category";
        $parameters[":category"] = $selectedCategory;
    }
    if ($selectedDate !== "") {
        $conditions[] = "d.event_date = :event_date";
        $parameters[":event_date"] = $selectedDate;
    }
    if ($selectedLocation !== "") {
        $conditions[] = "d.venue LIKE :event_location";
        $parameters[":event_location"] = "%" . $selectedLocation . "%";
    }
    $statement = $pdo->prepare(
        "SELECT e.event_id AS id, e.event_name AS name, e.ticket_price AS price, " .
        "d.category, d.event_date AS date, d.event_time AS time, d.venue, " .
        "d.description, d.event_image AS image " .
        "FROM events e JOIN event_details d ON d.event_id = e.event_id " .
        "WHERE " . implode(" AND ", $conditions) .
        " ORDER BY d.event_date ASC, e.event_id ASC"
    );
    $statement->execute($parameters);
    $filteredEvents = $statement->fetchAll();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $pageError = "Events are temporarily unavailable. Please try again later.";
}

$pageTitle = "Event Booking Platform | Events Table";
$pageHeading = "Available Events";
$pageSubtitle = "Explore events and their ticket prices.";
require __DIR__ . "/includes/header.php";
?>

<main>

        <section class="content-section">
            <h2>Upcoming Events</h2>

            <div class="table-container">
                <table>
                    <caption>Published events and ticket information</caption>

                    <thead>
                        <tr>
                            <th scope="col">Event</th>
                            <th scope="col">Category</th>
                            <th scope="col">Description</th>
                            <th scope="col">Date and time</th>
                            <th scope="col">Venue</th>
                            <th scope="col">Ticket Price (KSh)</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($filteredEvents as $event): ?>
                            <tr>
                                <td>
                                    <div class="event-table-summary">
                                        <img src="<?= project_h($event["image"]) ?>" alt="<?= project_h($event["name"]) ?>" loading="lazy">
                                        <div>
                                            <strong><?= project_h($event["name"]) ?></strong>
                                            <small><?= project_h($event["id"]) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= project_h($categoryOptions[$event["category"]] ?? ucfirst($event["category"])) ?></td>
                                <td><?= project_h($event["description"]) ?></td>
                                <td>
                                    <time datetime="<?= project_h($event["date"] . ($event["time"] ? "T" . $event["time"] : "")) ?>">
                                        <?= project_h(date("d/m/Y", strtotime($event["date"]))) ?>
                                        <?php if ($event["time"]): ?> · <?= project_h(substr($event["time"], 0, 5)) ?><?php endif; ?>
                                    </time>
                                </td>
                                <td><?= project_h($event["venue"]) ?></td>
                                <td><?= number_format((float) $event["price"]) ?></td>
                                <td><a class="btn" href="contact.php?event=<?= rawurlencode($event["id"]) ?>">Book</a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if ($pageError !== ""): ?>
                            <tr><td colspan="7"><?= project_h($pageError) ?></td></tr>
                        <?php elseif (!$filteredEvents): ?>
                            <tr><td colspan="7">No events match those filters. Try changing or clearing them.</td></tr>
                        <?php endif; ?>
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="7">
                                All ticket prices are listed in Kenyan Shillings (KSh).
                            </td>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </section>

        <section class="content-section">
            <h2>Search Events</h2>

            <form class="project-form event-search-form" action="data.php" method="get">
                <div class="form-group">
                    <label for="event-category">Event category</label>
                    <select id="event-category" name="event_category">
                        <option value="">All categories</option>
                        <?php foreach ($categoryOptions as $categoryValue => $categoryLabel): ?>
                            <option value="<?= htmlspecialchars($categoryValue, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" <?= $selectedCategory === $categoryValue ? "selected" : "" ?>>
                                <?= htmlspecialchars($categoryLabel, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="event-date">Event date</label>
                    <input type="date" id="event-date" name="event_date"
                           value="<?= htmlspecialchars($selectedDate, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">
                </div>

                <div class="form-group">
                    <label for="event-location">Location</label>
                    <input type="text" id="event-location" name="event_location"
                           value="<?= htmlspecialchars($selectedLocation, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                           placeholder="For example, Bungoma" maxlength="100">
                </div>

                <button type="submit" class="btn form-button">Apply filters</button>
                <?php if ($selectedCategory !== "" || $selectedDate !== "" || $selectedLocation !== ""): ?>
                    <a class="btn" href="data.php">Clear filters</a>
                <?php endif; ?>
            </form>
            <p class="event-results" role="status">
                <?= count($filteredEvents) ?> <?= count($filteredEvents) === 1 ? "event" : "events" ?> found.
            </p>
        </section>

        <section class="content-section">
            <h2>Book Your Event</h2>

            <p>
                Select an event from the table above to open its booking form.
            </p>

            <a href="contact.php" class="btn">Contact Us for Booking</a>
        </section>

    </main>

<?php require __DIR__ . "/includes/footer.php"; ?>