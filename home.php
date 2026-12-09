<?php
session_start();

$host = "localhost";
$dbname = "budgetteren";
$username = "aniez";
$password = "aniez";

$melding = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database verbinding mislukt: " . $e->getMessage());
}

if (empty($_SESSION['gebruiker_id'])) {
    header("Location: index.php");
    exit;
}

$gebruiker_id = $_SESSION['gebruiker_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inkomen = $_POST['inkomen'] ?? '';
    $uitgaven = $_POST['uitgaven'] ?? '';
    $vastelasten = $_POST['vastelasten'] ?? '';

    if ($inkomen !== '' && $uitgaven !== '' && $vastelasten !== '') {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO geld (inkomsten, uitgaven, vastelasten, gebruiker_id) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$inkomen, $uitgaven, $vastelasten, $gebruiker_id]);
            $melding = "Gegevens zijn opgeslagen!";
        } catch (PDOException $e) {
            $melding = "Opslaan mislukt: " . $e->getMessage();
        }
    } else {
        $melding = "Vul alle velden in.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>maandbegroting</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="navigatiebalk">
    <nav>
        <a href="index.php">Home</a>
        <a href="index.py">Grafiek</a>
    </nav>
</div>
<div class="voerhierjeinkomenenuitgavenin">
    <h1>Voer hier je maandbegroting in</h1>
    <?php if (!empty($melding)): ?>
    <?= htmlspecialchars($melding) ?>
    <?php endif; ?>
    <br><br>
    <form method="POST" action="">
        <div class="inloggentekstbackground">
            <div class="inkomen">
                <h2>inkomen</h2>
                <input type="number" step="0.01" name="inkomen" id="inkomen" required>
            </div>
            <br><br>

            <div class="uitgaven">
                <h2>uitgaven</h2>
                <input type="number" step="0.01" name="uitgaven" id="uitgaven" required>
            </div>
            <br><br>

            <div class="vastelasten">
                <h2>vaste lasten</h2>
                <input type="number" step="0.01" name="vastelasten" id="vastelasten" required>
            </div>
            <br><br>

            <div class="inloggenknop">
                <button type="submit" name="opslaan">submit</button>
            </div>
        </div>
    </form>
</div>
<div class="knopindieneninkomenuitgaven">
    <a href="index.php">uitloggen</a>
</div>
</body>
</html>