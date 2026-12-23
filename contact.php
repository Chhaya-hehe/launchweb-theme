<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $message = htmlspecialchars(trim($_POST["message"] ?? ""));
} else {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Received — LaunchWeb</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; align-items: center; min-height: 100vh;">
    <main class="container" style="max-width: 620px;">
        <div class="feature-card" style="padding: 2.75rem;">
            <span class="badge" style="margin-bottom: 1.25rem;">
                <span class="pulse"></span> Submission Confirmed
            </span>
            <h2 style="font-size: 1.9rem; margin-bottom: 0.75rem;">Thank you, <?php echo $name; ?>!</h2>
            <p style="color: var(--muted); margin-bottom: 1.5rem;">
                We received your enquiry from <strong style="color: var(--text);"><?php echo $email; ?></strong>:
            </p>
            <blockquote style="background: var(--bg); border-left: 3px solid var(--accent); padding: 1.1rem 1.25rem; border-radius: 8px; color: #e4e4e7; margin-bottom: 2rem;">
                <?php echo nl2br($message); ?>
            </blockquote>
            <a href="index.php" class="btn btn-primary">&larr; Back to Home</a>
        </div>
    </main>
</body>
</html>
