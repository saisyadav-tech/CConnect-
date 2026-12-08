
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $locality = trim($_POST["locality"] ?? "");
    $password = $_POST["password"] ?? "";
    $invite_code = trim($_POST["invite_code"] ?? "");
    $csrf_token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $csrf_token)) {
        $error = "Invalid request. Please refresh the page.";

    } elseif (
        $full_name === "" ||
        $email === "" ||
        $locality === "" ||
        $password === "" ||
        $invite_code === ""
    ) {
        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";

    } else {

        try {
            $pdo->beginTransaction();

            // Verify and lock the invitation.
            $token_hash = hash("sha256", $invite_code);

            $invite = $pdo->prepare(
                "SELECT id FROM admin_invites
                 WHERE token_hash = ?
                 AND used_at IS NULL
                 AND expires_at > NOW()
                 LIMIT 1
                 FOR UPDATE"
            );

            $invite->execute([$token_hash]);
            $valid_invite = $invite->fetch();

            if (!$valid_invite) {

                $pdo->rollBack();
                $error = "Invalid, expired, or already used invitation code.";

            } else {

                // Check whether the email is already registered.
                $check = $pdo->prepare(
                    "SELECT id FROM users WHERE email = ? LIMIT 1"
                );

                $check->execute([$email]);

                if ($check->fetch()) {

                    $pdo->rollBack();
                    $error = "This email is already registered.";

                } else {

                    $password_hash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    // Create Government Admin account.
                    $stmt = $pdo->prepare(
                        "INSERT INTO users
                         (full_name, email, locality, password_hash, role)
                         VALUES (?, ?, ?, ?, 'admin')"
                    );

                    $stmt->execute([
                        $full_name,
                        $email,
                        $locality,
                        $password_hash
                    ]);

                    // Mark invitation as used.
                    $update = $pdo->prepare(
                        "UPDATE admin_invites
                         SET used_at = NOW()
                         WHERE id = ? AND used_at IS NULL"
                    );

                    $update->execute([$valid_invite["id"]]);

                    if ($update->rowCount() !== 1) {
                        throw new RuntimeException(
                            "Invitation could not be marked as used."
                        );
                    }

                    $pdo->commit();

                    header("Location: login.php?registered=1");
                    exit;
                }
            }

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CivicConnect - Government Admin Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef4fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            width: 380px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px #0002;
        }

        h1, h2 {
            text-align: center;
            color: #1876c9;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 9px 0 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #1876c9;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #105da0;
        }

        .message {
            text-align: center;
            color: #d00;
        }

        p {
            text-align: center;
        }

        a {
            color: #1876c9;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>CivicConnect</h1>
    <h2>Government Admin Registration</h2>

    <?php if ($error): ?>
        <p class="message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
        >

        <label>Full Name</label>
        <input type="text" name="full_name"
               placeholder="Enter full name" required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter email address" required>

        <label>Locality</label>
        <input type="text" name="locality"
               placeholder="Enter locality" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Create password"
               minlength="8" required>

        <label>Admin Invitation Code</label>
        <input type="password" name="invite_code"
               placeholder="Enter invitation code" required>

        <button type="submit">
            Register as Government Admin
        </button>

    </form>

    <p>
        Already registered?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>
