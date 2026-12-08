
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

if (isset($_GET["registered"])) {
    $success = "Registration successful! Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Invalid request. Please refresh the page.";

    } else {

        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $selected_role = $_POST["role"] ?? "";

        if (!in_array($selected_role, ["user", "admin"], true)) {
            $error = "Please select a valid account type.";
        } else {

            $stmt = $pdo->prepare(
                "SELECT id, full_name, email, password_hash, role
                 FROM users
                 WHERE email = ?
                 LIMIT 1"
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (
                $user &&
                password_verify($password, $user["password_hash"]) &&
               (
    ($selected_role === "user" &&
     in_array($user["role"], ["user", "citizen"], true))
    ||
    ($selected_role === "admin" &&
     $user["role"] === "admin")
)
            ) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                // Redirect according to actual database role
                if ($user["role"] === "admin") {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../citizen/dashboard.php");
                }
                exit;

            } else {
                $error = "Incorrect email, password, or account type.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | CivicConnect</title>

    <link rel="stylesheet" href="../assets/css/style.css">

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

        .login-container {
            background: white;
            width: 380px;
            max-width: calc(100% - 40px);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        h1, h2 {
            text-align: center;
        }

        h1 {
            color: #1876c9;
        }

        .role-options {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }

        .role-option {
            flex: 1;
            padding: 14px 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
        }

        .role-option input {
            margin-right: 5px;
        }

        .form-field {
            margin-bottom: 16px;
        }

        .form-field label {
            display: block;
            margin-bottom: 7px;
        }

        .form-field input {
            width: 100%;
            padding: 12px;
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
            font-size: 16px;
        }

        button:hover {
            background: #105da0;
        }

        .error {
            color: red;
            text-align: center;
        }

        .success {
            color: green;
            text-align: center;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="login-container">

    <h1>CivicConnect</h1>
    <h2>Welcome Back!</h2>

    <p style="text-align:center;">
        Login to your account
    </p>

    <?php if ($success): ?>
        <p class="success">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <p><strong>Select Account Type</strong></p>

        <div class="role-options">

            <label class="role-option">
                <input type="radio" name="role"
                    value="user" required checked>
                Citizen
            </label>

            <label class="role-option">
                <input type="radio" name="role"
                    value="admin" required>
                Government Admin
            </label>

        </div>

        <div class="form-field">
            <label>Email Address</label>
            <input type="email" name="email"
                placeholder="Enter your email" required>
        </div>

        <div class="form-field">
            <label>Password</label>
            <input type="password" name="password"
                placeholder="Enter your password" required>
        </div>

        <button type="submit">Login</button>

    </form>

    <div class="register-link">
        Don't have an account?
        <a href="register.php">Create Account</a>
    </div>

</div>

</body>
</html>
