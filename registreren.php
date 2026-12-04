<?php
session_start();

$host = "localhost";
$dbname = "budgetteren";
$username = "aniez";
$password = "aniez";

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

$melding = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gebruikersnaam = $_POST['gebruikersnaam'] ?? '';
    $wachtwoord = $_POST['wachtwoord'] ?? '';
    $wachtwoordGehasht = password_hash($wachtwoord, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO gebruikers (gebruikersnaam, wachtwoord) VALUES (?, ?)");
    if ($stmt->execute([$gebruikersnaam, $wachtwoordGehasht])) {
        $melding = "Je bent geregistreerd";
    } else {
        $melding = "registratie mislukt";
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
</head>
<body>

<?php if (!empty($melding)): ?>
    <p><b><?= $melding ?></b></p>
<?php endif; ?>

<form method="POST" action="">
    <div class="voornaam">
        <h2>gebruikersnaam</h2>
        <input type="text" name="gebruikersnaam" placeholder="gebruikersnaam" required>
    </div>
    <div class="wachtwoordregistratie">
        <h2>wachtwoord</h2>
        <input type="password" name="wachtwoord" placeholder="wachtwoord" required>
    </div>

    <br>
    <button type="submit">Submit</button>

    <br><br>
    <a href="index.php">terug</a>
</form>

</body>
</html>
