<?php
require __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";
project_require_admin();

$databaseError = false;
try {
    require __DIR__ . "/includes/db.php";
} catch (PDOException $exception) {
    $databaseError = true;
}

$categories = [
    "entertainment" => "Entertainment",
    "education" => "Education",
    "celebration" => "Celebration",
    "business" => "Business"
];
$values = [
    "event_name" => "",
    "category" => "",
    "event_date" => "",
    "event_time" => "",
    "venue" => "",
    "ticket_price" => "",
    "description" => ""
];
$errors = [];
$flash = project_take_flash();
$maxImageSize = 5 * 1024 * 1024;
$imageExtensions = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

if (!isset($_SESSION["event_form_token"]) || !is_string($_SESSION["event_form_token"])) {
    $_SESSION["event_form_token"] = bin2hex(random_bytes(32));
}

if (!$databaseError && $_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $field => $default) {
        $input = $_POST[$field] ?? $default;
        $values[$field] = is_string($input) ? trim($input) : $default;
    }

    $postedToken = $_POST["csrf_token"] ?? "";
    if (!is_string($postedToken) || !hash_equals($_SESSION["event_form_token"], $postedToken)) {
        $errors["form"] = "The form expired. Reload the page and try again.";
    }
    if (strlen($values["event_name"]) < 3 || strlen($values["event_name"]) > 100) {
        $errors["event_name"] = "Enter an event name between 3 and 100 characters.";
    }
    if (!array_key_exists($values["category"], $categories)) {
        $errors["category"] = "Choose an event category.";
    }
    if (!project_valid_date($values["event_date"]) || $values["event_date"] < date("Y-m-d")) {
        $errors["event_date"] = "Choose today or a future event date.";
    }
    if ($values["event_time"] !== "" &&
        !preg_match("/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/", $values["event_time"])) {
        $errors["event_time"] = "Enter a valid event start time.";
    }
    if (strlen($values["venue"]) < 3 || strlen($values["venue"]) > 150) {
        $errors["venue"] = "Enter a venue between 3 and 150 characters.";
    }
    if (!preg_match("/^[0-9]{1,8}(?:\\.[0-9]{1,2})?$/", $values["ticket_price"])) {
        $errors["ticket_price"] = "Enter a ticket price from 0 to 99,999,999.99.";
    }
    if (strlen($values["description"]) < 20 || strlen($values["description"]) > 2000) {
        $errors["description"] = "Enter a description between 20 and 2,000 characters.";
    }

    $uploadedImage = $_FILES["event_image"] ?? null;
    $imageExtension = null;
    if (!is_array($uploadedImage) || !isset($uploadedImage["error"], $uploadedImage["tmp_name"], $uploadedImage["size"])) {
        $errors["event_image"] = "Choose an event image.";
    } elseif ($uploadedImage["error"] !== UPLOAD_ERR_OK) {
        $errors["event_image"] = $uploadedImage["error"] === UPLOAD_ERR_INI_SIZE ||
            $uploadedImage["error"] === UPLOAD_ERR_FORM_SIZE
            ? "The image is larger than the server upload limit."
            : "The image upload failed. Choose the file again.";
    } elseif ((int) $uploadedImage["size"] < 1 || (int) $uploadedImage["size"] > $maxImageSize) {
        $errors["event_image"] = "Choose an image no larger than 5 MB.";
    } elseif (!is_uploaded_file($uploadedImage["tmp_name"])) {
        $errors["event_image"] = "The uploaded image could not be verified.";
    } else {
        $imageInfo = getimagesize($uploadedImage["tmp_name"]);
        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($uploadedImage["tmp_name"]);
        if (!is_array($imageInfo) || !isset($imageExtensions[$mimeType]) ||
            ($imageInfo["mime"] ?? "") !== $mimeType ||
            $imageInfo[0] > 6000 || $imageInfo[1] > 6000) {
            $errors["event_image"] = "Use a valid JPEG, PNG, or WebP image up to 6,000 pixels wide and high.";
        } else {
            $imageExtension = $imageExtensions[$mimeType];
        }
    }

    if (!$errors) {
        $uploadDirectory = __DIR__ . "/images/events";
        if (!is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0755, true) &&
            !is_dir($uploadDirectory)) {
            $errors["event_image"] = "The server could not prepare the event image folder.";
        } else {
            $imageFileName = "event-" . bin2hex(random_bytes(16)) . "." . $imageExtension;
            $imagePath = $uploadDirectory . "/" . $imageFileName;
            if (!move_uploaded_file($uploadedImage["tmp_name"], $imagePath)) {
                $errors["event_image"] = "The image could not be saved. Check the images folder permissions.";
            } else {
                $eventId = null;
                try {
                    $pdo->beginTransaction();
                    $usedEventIds = $pdo->query("SELECT event_id FROM events")->fetchAll(PDO::FETCH_COLUMN);
                    $usedEventIds = array_fill_keys($usedEventIds, true);
                    for ($number = 1; $number <= 999; $number++) {
                        $candidate = sprintf("EV%03d", $number);
                        if (!isset($usedEventIds[$candidate])) {
                            $eventId = $candidate;
                            break;
                        }
                    }
                    if ($eventId === null) {
                        throw new RuntimeException("The event ID range is full.");
                    }

                    $insertEvent = $pdo->prepare(
                        "INSERT INTO events (event_id, event_name, ticket_price) VALUES (?, ?, ?)"
                    );
                    $insertEvent->execute([
                        $eventId,
                        $values["event_name"],
                        number_format((float) $values["ticket_price"], 2, ".", "")
                    ]);
                    $insertDetails = $pdo->prepare(
                        "INSERT INTO event_details " .
                        "(event_id, category, event_date, event_time, venue, description, event_image, is_published) " .
                        "VALUES (?, ?, ?, ?, ?, ?, ?, 1)"
                    );
                    $insertDetails->execute([
                        $eventId,
                        $values["category"],
                        $values["event_date"],
                        $values["event_time"] === "" ? null : $values["event_time"] . ":00",
                        $values["venue"],
                        $values["description"],
                        "images/events/" . $imageFileName
                    ]);
                    $pdo->commit();
                    project_set_flash("Event published. It is now listed for booking.");
                    unset($_SESSION["event_form_token"]);
                    header("Location: add-event.php");
                    exit;
                } catch (PDOException $exception) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    if (is_file($imagePath) && !unlink($imagePath)) {
                        error_log("Could not remove unused event image: " . $imagePath);
                    }
                    error_log($exception->getMessage());
                    $errors["form"] = "The event could not be published. Please try again.";
                } catch (RuntimeException $exception) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    if (is_file($imagePath) && !unlink($imagePath)) {
                        error_log("Could not remove unused event image: " . $imagePath);
                    }
                    $errors["form"] = $exception->getMessage();
                }
            }
        }
    }
}

$pageTitle = "Event Booking Platform | Add Event";
$pageHeading = "Publish an Event";
$pageSubtitle = "Create an event for people to discover and book.";
require __DIR__ . "/includes/header.php";
?>
<main>
    <section class="content-section">
        <h2>New event</h2>
        <?php if ($flash !== ""): ?><p role="status"><?= project_h($flash) ?></p><?php endif; ?>
        <?php if ($databaseError): ?>
            <p class="field-error" role="alert">Events are unavailable because the database connection failed.</p>
        <?php else: ?>
            <?php if ($errors): ?>
                <ul class="field-error" role="alert">
                    <?php foreach ($errors as $error): ?><li><?= project_h($error) ?></li><?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <form class="project-form" method="post" action="add-event.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= project_h($_SESSION["event_form_token"]) ?>">
                <div class="form-group">
                    <label for="event-name">Event name</label>
                    <input id="event-name" name="event_name" maxlength="100" value="<?= project_h($values["event_name"]) ?>" required>
                </div>
                <div class="form-group">
                    <label for="event-category">Category</label>
                    <select id="event-category" name="category" required>
                        <option value="">Choose a category</option>
                        <?php foreach ($categories as $value => $label): ?>
                            <option value="<?= project_h($value) ?>" <?= $values["category"] === $value ? "selected" : "" ?>>
                                <?= project_h($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="event-date">Event date</label>
                    <input id="event-date" name="event_date" type="date" min="<?= project_h(date("Y-m-d")) ?>"
                           value="<?= project_h($values["event_date"]) ?>" required>
                </div>
                <div class="form-group">
                    <label for="event-time">Start time (optional)</label>
                    <input id="event-time" name="event_time" type="time" step="60" value="<?= project_h($values["event_time"]) ?>">
                </div>
                <div class="form-group">
                    <label for="event-venue">Venue</label>
                    <input id="event-venue" name="venue" maxlength="150" value="<?= project_h($values["venue"]) ?>" required>
                </div>
                <div class="form-group">
                    <label for="ticket-price">Ticket price (KSh)</label>
                    <input id="ticket-price" name="ticket_price" type="number" min="0" max="99999999.99"
                           step="0.01" value="<?= project_h($values["ticket_price"]) ?>" required>
                </div>
                <div class="form-group">
                    <label for="event-description">Description</label>
                    <textarea id="event-description" name="description" rows="5" maxlength="2000"
                              minlength="20" required><?= project_h($values["description"]) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="event-image">Event image</label>
                    <input id="event-image" name="event_image" type="file" accept="image/jpeg,image/png,image/webp" required>
                    <small>JPEG, PNG, or WebP; maximum 5 MB.</small>
                </div>
                <button class="btn form-button" type="submit">Publish event</button>
            </form>
        <?php endif; ?>
        <p><a href="dashboard.php">Return to dashboard</a></p>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
