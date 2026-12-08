
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "citizen") {
    header("Location: ../auth/login.php");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"], $token)) {
        $error = "Invalid request. Please refresh the page.";
    } else {
        $locality = trim($_POST["locality"] ?? "");
        $rating = filter_input(INPUT_POST, "rating", FILTER_VALIDATE_INT);
        $reviewText = trim($_POST["review_text"] ?? "");

        if ($locality === "" || !$rating || $rating < 1 || $rating > 5 || $reviewText === "") {
            $error = "Please complete all fields and choose a rating.";
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO reviews (user_id, locality, rating, review_text)
                     VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([
                    $_SESSION["user_id"],
                    $locality,
                    $rating,
                    $reviewText
                ]);

                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
                $success = "Thank you! Your review has been submitted.";
            } catch (PDOException $e) {
                error_log("Review submission error: " . $e->getMessage());
                $error = "Could not save your review. Please check the reviews table.";
            }
        }
    }
}

$reviews = $pdo->query(
    "SELECT r.locality, r.rating, r.review_text, r.created_at, u.full_name
     FROM reviews r
     JOIN users u ON r.user_id = u.id
     ORDER BY r.created_at DESC
     LIMIT 20"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Area Reviews | CivicConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="form-card">
        <h1>Share Your Area Review</h1>
        <p>Help us understand how your neighbourhood is doing.</p>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label>Locality</label>
            <input type="text" name="locality" required
                   placeholder="Enter your locality">

            <label>Rating</label>
            <select name="rating" required>
                <option value="">Select rating</option>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very Good</option>
                <option value="3">3 - Average</option>
                <option value="2">2 - Needs Improvement</option>
                <option value="1">1 - Poor</option>
            </select>

            <label>Your Review</label>
            <textarea name="review_text" maxlength="2000"
                      placeholder="Share your experience..." required></textarea>

            <button type="submit">Submit Review</button>
        </form>
    </div>

    <h2>Recent Community Reviews</h2>

    <?php foreach ($reviews as $review): ?>
        <div class="card">
            <h3><?= htmlspecialchars($review["locality"]) ?></h3>
            <p><strong>Rating:</strong>
                <?= (int)$review["rating"] ?>/5</p>
            <p><?= htmlspecialchars($review["review_text"]) ?></p>
            <small>
                By <?= htmlspecialchars($review["full_name"]) ?>
                · <?= htmlspecialchars($review["created_at"]) ?>
            </small>
        </div>
    <?php endforeach; ?>

    <p><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
