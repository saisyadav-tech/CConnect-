
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Allow only Government Admin
if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

// CSRF protection
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

// Update complaint status
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {
        die("Invalid security token. Please refresh the page.");
    }

    $complaint_id = (int)($_POST["complaint_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    $allowed_statuses = [
        "Submitted",
        "Under Review",
        "In Progress",
        "Resolved",
        "Rejected"
    ];

    if (
        $complaint_id > 0 &&
        in_array($status, $allowed_statuses, true)
    ) {
        $stmt = $pdo->prepare(
            "UPDATE complaints
             SET status = ?, updated_at = NOW()
             WHERE id = ?"
        );

        $stmt->execute([$status, $complaint_id]);

        $message = "Complaint status updated successfully.";
    } else {
        $message = "Invalid complaint status.";
    }
}

// Fetch complaints with citizen details
$stmt = $pdo->query(
    "SELECT
        c.id,
        c.complaint_code,
        c.title,
        c.category,
        c.description,
        c.locality,
        c.address_details,
        c.image_path,
        c.status,
        c.admin_response,
        c.created_at,
        u.full_name,
        u.email
     FROM complaints c
     INNER JOIN users u ON c.user_id = u.id
     ORDER BY c.created_at DESC"
);

$complaints = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Complaints | CivicConnect</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #123b70;
            color: white;
            padding: 22px 30px;
        }

        header h2 {
            margin: 0;
        }

        .container {
            padding: 25px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #1d4ed8;
            text-decoration: none;
            font-weight: bold;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .complaint {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000012;
        }

        .complaint h3 {
            color: #123b70;
            margin-top: 0;
        }

        .details {
            line-height: 1.8;
        }

        .complaint img {
            max-width: 260px;
            max-height: 200px;
            object-fit: contain;
            display: block;
            margin: 12px 0;
            border-radius: 8px;
        }

        select, button {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #cbd5e1;
        }

        button {
            background: #1d4ed8;
            color: white;
            border: none;
            cursor: pointer;
            margin-left: 5px;
        }

        button:hover {
            background: #123b70;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<header>
    <h2>CivicConnect – Manage Complaints</h2>
</header>

<div class="container">

    <a class="back" href="dashboard.php">
        ← Back to Admin Dashboard
    </a>

    <?php if ($message !== ""): ?>
        <div class="message"><?= e($message) ?></div>
    <?php endif; ?>

    <h2>Citizen Complaints</h2>

    <?php if (count($complaints) === 0): ?>

        <div class="empty">
            No complaints have been submitted yet.
        </div>

    <?php else: ?>

        <?php foreach ($complaints as $c): ?>

            <div class="complaint">

                <h3><?= e($c["title"]) ?></h3>

                <div class="details">

                    <strong>Complaint Code:</strong>
                    <?= e($c["complaint_code"]) ?><br>

                    <strong>Citizen:</strong>
                    <?= e($c["full_name"]) ?><br>

                    <strong>Email:</strong>
                    <?= e($c["email"]) ?><br>

                    <strong>Category:</strong>
                    <?= e($c["category"]) ?><br>

                    <strong>Locality:</strong>
                    <?= e($c["locality"]) ?><br>

                    <strong>Address:</strong>
                    <?= e($c["address_details"]) ?><br>

                    <strong>Description:</strong><br>
                    <?= nl2br(e($c["description"])) ?><br>

                    <strong>Current Status:</strong>
                    <?= e($c["status"]) ?><br>

                    <strong>Submitted:</strong>
                    <?= e($c["created_at"]) ?><br>

                    <?php if (!empty($c["image_path"])): ?>

                        <?php
                        $filename = basename(
                            str_replace("\\", "/", $c["image_path"])
                        );
                        $image_url = "../uploads/complaints/" .
                                     rawurlencode($filename);
                        ?>

                        <strong>Uploaded Photo:</strong>

                        <a href="<?= e($image_url) ?>" target="_blank">
                            <img
                                src="<?= e($image_url) ?>"
                                alt="Complaint photo"
                            >
                        </a>

                    <?php endif; ?>

                    <?php if (!empty($c["admin_response"])): ?>
                        <strong>Admin Response:</strong><br>
                        <?= nl2br(e($c["admin_response"])) ?><br>
                    <?php endif; ?>

                </div>

                <hr>

                <form method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION["csrf_token"]) ?>"
                    >

                    <input
                        type="hidden"
                        name="complaint_id"
                        value="<?= (int)$c["id"] ?>"
                    >

                    <label><strong>Update Status:</strong></label>

                    <select name="status" required>
                        <?php
                        $statuses = [
                            "Submitted",
                            "Under Review",
                            "In Progress",
                            "Resolved",
                            "Rejected"
                        ];
                        ?>

                        <?php foreach ($statuses as $status): ?>
                            <option
                                value="<?= e($status) ?>"
                                <?= $c["status"] === $status ? "selected" : "" ?>
                            >
                                <?= e($status) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">
                        Update Status
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>
