<?php
session_start();

if (empty($_SESSION['gebruiker_id'])) {
    header("Location: index.php");
    exit;
}

$gebruiker_id = (int) $_SESSION['gebruiker_id'];
$cmd = "MPLBACKEND=Agg MPLCONFIGDIR=/tmp/matplotlib /var/www/budgetteren/.venv/bin/python3 /var/www/budgetteren/grafiek.py " . $gebruiker_id . " 2>&1";
$output = trim((string) shell_exec($cmd));
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="navigatiebalk">
    <nav>
        <a href="home.php">Home</a>
    </nav>
</div>

<div class="voerhierjeinkomenenuitgavenin">
    <h1>Tabel</h1>
    <div class="inloggentekstbackground" style="width: 640px; max-width: 92vw; text-align: center;">
        <?php if ($output === "EMPTY"): ?>
            <p>Er zijn nog geen gegevens opgeslagen om een grafiek te maken.</p>
        <?php elseif (preg_match('/^[A-Za-z0-9+\/=]+$/', $output)): ?>
            <img src="data:image/png;base64,<?= htmlspecialchars($output) ?>" alt="Maandbegroting grafiek" style="max-width: 100%; height: auto;">
        <?php else: ?>
            <p>Kon geen grafiek genereren.</p>
        <?php endif; ?>
    </div>
</div>

<div class="knopindieneninkomenuitgaven">
    <a href="index.php">uitloggen</a>
</div>
</body>
</html>
