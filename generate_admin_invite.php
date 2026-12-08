
<?php

// Allow execution through PHP terminal only.
if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Access denied.");
}

require_once __DIR__ . "/../config/database.php";

// Generate a random invitation code.
$invite_code = bin2hex(random_bytes(16));

// Store only its SHA-256 hash.
$token_hash = hash("sha256", $invite_code);

// Invitation expires in 24 hours.
$expires_at = date("Y-m-d H:i:s", time() + 86400);

try {
    $stmt = $pdo->prepare(
        "INSERT INTO admin_invites (token_hash, expires_at)
         VALUES (?, ?)"
    );

    $stmt->execute([$token_hash, $expires_at]);

    echo "Admin invitation created successfully!\n";
    echo "Invitation Code: " . $invite_code . "\n";
    echo "Expires at: " . $expires_at . "\n";

} catch (PDOException $e) {
    echo "Could not create invitation.\n";
}
