

<?php
session_start();

require_once __DIR__ . "/../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $locality = trim($_POST["locality"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $full_name === "" ||
        $email === "" ||
        $locality === "" ||
        $password === ""
    ) {
        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";

    } else {

        try {
            // Check whether email already exists
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ? LIMIT 1"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $error = "This email is already registered.";

            } else {

                // Securely hash the password
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Register new citizen
                $stmt = $pdo->prepare(
                    "INSERT INTO users
                    (full_name, email, locality, password_hash, role)
                    VALUES (?, ?, ?, ?, 'citizen')"
                );

                $stmt->execute([
                    $full_name,
                    $email,
                    $locality,
                    $password_hash
                ]);

                // Redirect after successful registration
                header("Location: login.php?registered=1");
                exit;
            }

        } catch (PDOException $e) {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CivicConnect - Create Account</title>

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
    <h2>Create Account</h2>

    <?php if ($error): ?>
        <p class="message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>
        <input
            type="text"
            name="full_name"
            placeholder="Enter your full name"
            required
        >

        <label>Email Address</label>
        <input
            type="email"
            name="email"
            placeholder="Enter your email"
            required
        >

        <label>Locality</label>
        <input
            type="text"
            name="locality"
            placeholder="Enter your locality"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Create password"
            minlength="8"
            required
        >

        <button type="submit">Create Account</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>



