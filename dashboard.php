
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "citizen") {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM complaints WHERE user_id = ?"
);
$stmt->execute([$_SESSION["user_id"]]);
$total = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM complaints WHERE user_id = ? AND status = 'Pending'"
);
$stmt->execute([$_SESSION["user_id"]]);
$pending = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM complaints WHERE user_id = ? AND status = 'Resolved'"
);
$stmt->execute([$_SESSION["user_id"]]);
$resolved = (int) $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Citizen Dashboard | CivicConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
<h1>Welcome to CivicConnect</h1>

<h2>Hello, <?= htmlspecialchars($_SESSION["full_name"]) ?>!</h2>

<p>Manage your neighbourhood complaints and feedback.</p>

<hr>

<h3>Your Complaint Summary</h3>

<p>Total Complaints: <?= $total ?></p>
<p>Pending Complaints: <?= $pending ?></p>
<p>Resolved Complaints: <?= $resolved ?></p>

<hr>

<h3>Quick Actions</h3>

<p><a href="submit_complaint.php">Submit a Complaint</a></p>
<p><a href="my_complaints.php">View My Complaints</a></p>
<p><a href="area_reviews.php">Area Reviews</a></p>
<p><a href="feedback.php">Submit Feedback</a></p>

<form method="POST" action="../auth/logout.php">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
    <button type="submit">Logout</button>
</form>
</div>
</body>
</html>
