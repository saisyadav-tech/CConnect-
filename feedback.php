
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
        $subject = trim($_POST["subject"] ?? "");
        $message = trim($_POST["message"] ?? "");

        if ($subject === "" || $message === "") {
            $error = "Please complete both fields.";
        } elseif (strlen($subject) > 200 || strlen($message) > 3000) {
            $error = "Please shorten your feedback.";
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO feedback (user_id, subject, message)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $_SESSION["user_id"],
                    $subject,
                    $message
                ]);

                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
                $success = "Thank you! Your feedback has been submitted.";
            } catch (PDOException $e) {
                error_log("Feedback submission error: " . $e->getMessage());
                $error = "Could not save feedback. Please check the feedback table.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Submit Feedback | CivicConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="form-card">
        <h1>Share Your Feedback</h1>
        <p>Your suggestions help us improve CivicConnect.</p>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label>Subject</label>
            <input type="text" name="subject" maxlength="200"
                   placeholder="Enter feedback subject" required>

            <label>Your Feedback</label>
            <textarea name="message" maxlength="3000"
                      placeholder="Write your suggestions..." required></textarea>

            <button type="submit">Send Feedback</button>
        </form>

        <p><a href="dashboard.php">← Back to Dashboard</a></p>
    </div>
</div>
</body>
</html>
