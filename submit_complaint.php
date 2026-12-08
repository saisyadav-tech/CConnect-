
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
$categories = [
    "Roads",
    "Streetlights",
    "Garbage",
    "Water Supply",
    "Drainage",
    "Public Spaces",
    "Speed Breakers",
    "Other"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["csrf_token"] ?? "";

    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"], $token)) {
        $error = "Invalid request. Refresh the page.";
    } else {
        $title = trim($_POST["title"] ?? "");
        $category = $_POST["category"] ?? "";
        $description = trim($_POST["description"] ?? "");
        $locality = trim($_POST["locality"] ?? "");
        $address = trim($_POST["address_details"] ?? "");
        $imagePath = null;

        if ($title === "" || $description === "" || $locality === "" ||
            !in_array($category, $categories, true)) {
            $error = "Please complete all required fields.";
        } elseif (strlen($title) > 200 || strlen($description) > 5000) {
            $error = "Please shorten the title or description.";
        } else {
            try {
                if (isset($_FILES["complaint_image"]) &&
                    $_FILES["complaint_image"]["error"] !== UPLOAD_ERR_NO_FILE) {

                    if ($_FILES["complaint_image"]["error"] !== UPLOAD_ERR_OK) {
                        throw new RuntimeException("The photo could not be uploaded.");
                    }

                    if ($_FILES["complaint_image"]["size"] > 2 * 1024 * 1024) {
                        throw new RuntimeException("Photo must be 2 MB or smaller.");
                    }

                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($_FILES["complaint_image"]["tmp_name"]);

                    $allowed = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ];

                    if (!isset($allowed[$mime])) {
                        throw new RuntimeException("Only JPG, PNG or WEBP photos are allowed.");
                    }

                    $uploadDir = __DIR__ . "/../uploads/complaints/";

                    if (!is_dir($uploadDir) &&
                        !mkdir($uploadDir, 0755, true)) {
                        throw new RuntimeException("Upload folder could not be created.");
                    }

                    $fileName = bin2hex(random_bytes(16)) . "." . $allowed[$mime];

                    if (!move_uploaded_file(
                        $_FILES["complaint_image"]["tmp_name"],
                        $uploadDir . $fileName
                    )) {
                        throw new RuntimeException("Could not save the uploaded photo.");
                    }

                    $imagePath = "uploads/complaints/" . $fileName;
                }

                $complaintCode = "CC" . date("Ymd") .
                    strtoupper(bin2hex(random_bytes(3)));

                $stmt = $pdo->prepare(
                    "INSERT INTO complaints
                    (complaint_code, user_id, title, category, description,
                     locality, address_details, image_path, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')"
                );

                $stmt->execute([
                    $complaintCode,
                    $_SESSION["user_id"],
                    $title,
                    $category,
                    $description,
                    $locality,
                    $address,
                    $imagePath
                ]);

                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                header("Location: my_complaints.php?submitted=1");
                exit;

            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            } catch (PDOException $e) {
                error_log("Complaint submission error: " . $e->getMessage());
                $error = "Could not save your complaint. Please check the database structure.";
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
    <title>Submit Complaint | CivicConnect</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="form-card">
        <h1>Report a Community Issue</h1>
        <p>Tell us about a problem in your neighbourhood.</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

            <label>Complaint Title *</label>
            <input type="text" name="title" maxlength="200"
                   placeholder="Example: Streetlight not working" required>

            <label>Category *</label>
            <select name="category" required>
                <option value="">Choose a category</option>
                <?php foreach ($categories as $item): ?>
                    <option value="<?= htmlspecialchars($item) ?>">
                        <?= htmlspecialchars($item) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Description *</label>
            <textarea name="description" maxlength="5000"
                      placeholder="Describe the issue..." required></textarea>

            <label>Locality *</label>
            <input type="text" name="locality"
                   placeholder="Your neighbourhood" required>

            <label>Full Address / Landmark</label>
            <input type="text" name="address_details"
                   placeholder="Optional address or nearby landmark">

            <label>Upload Photo (optional, max 2 MB)</label>
            <input type="file" name="complaint_image"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            <button type="submit">Submit Complaint</button>
        </form>

        <p><a href="dashboard.php">← Back to Dashboard</a></p>
    </div>
</div>
</body>
</html>
