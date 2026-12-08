
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "citizen") {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT complaint_code, title, category, locality, status,
            admin_response, created_at
     FROM complaints
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$stmt->execute([$_SESSION["user_id"]]);
$complaints = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Complaints | CivicConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .complaint-item {
            background: white;
            padding: 22px;
            margin: 18px 0;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(20,60,110,.07);
        }
        .complaint-item h3 { color: #0754a4; }
        .code { color: #66758a; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">
    <h1>My Complaints</h1>
    <p>Track the progress of the issues you have reported.</p>

    <?php if (isset($_GET["submitted"])): ?>
        <div class="success">Your complaint was submitted successfully!</div>
    <?php endif; ?>

    <a class="btn" href="submit_complaint.php">+ Submit New Complaint</a>

    <?php if (!$complaints): ?>
        <div class="card">
            <h3>No complaints yet</h3>
            <p>You haven't submitted any complaints.</p>
        </div>
    <?php endif; ?>

    <?php foreach ($complaints as $complaint): ?>
        <div class="complaint-item">
            <span class="code">
                <?= htmlspecialchars($complaint["complaint_code"]) ?>
            </span>

            <h3><?= htmlspecialchars($complaint["title"]) ?></h3>

            <p><strong>Category:</strong>
                <?= htmlspecialchars($complaint["category"]) ?></p>

            <p><strong>Locality:</strong>
                <?= htmlspecialchars($complaint["locality"]) ?></p>

            <p><strong>Submitted:</strong>
                <?= htmlspecialchars($complaint["created_at"]) ?></p>

            <p><strong>Status:</strong>
                <span class="status <?= strtolower($complaint["status"]) === "resolved" ? "resolved" : "pending" ?>">
                    <?= htmlspecialchars($complaint["status"]) ?>
                </span>
            </p>

            <?php if (!empty($complaint["admin_response"])): ?>
                <p><strong>Admin response:</strong>
                    <?= htmlspecialchars($complaint["admin_response"]) ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <p><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
