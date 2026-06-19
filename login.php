<?php
/**
 * Inlogpagina voor de behandelaar.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functies.php';

session_start();

// Al ingelogd? Direct door naar het dashboard.
if (isset($_SESSION['behandelaar_id'])) {
    header('Location: dashboard.php');
    exit;
}

$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email'] ?? '');
    $wachtwoord = $_POST['wachtwoord'] ?? '';

    if ($email === '' || $wachtwoord === '') {
        $fout = 'Vul uw e-mailadres en wachtwoord in.';
    } else {
        $db = maakVerbinding();
        $stmt = $db->prepare('SELECT * FROM behandelaars WHERE email = ?');
        $stmt->execute([$email]);
        $arts = $stmt->fetch();

        if ($arts && password_verify($wachtwoord, $arts['wachtwoord_hash'])) {
            // Login geslaagd
            session_regenerate_id(true);
            $_SESSION['behandelaar_id']   = $arts['id'];
            $_SESSION['behandelaar_naam'] = $arts['naam'];
            header('Location: dashboard.php');
            exit;
        } else {
            $fout = 'Onjuist e-mailadres of wachtwoord.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen — Praktijk Burhani</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/stijl.css">
</head>
<body>
<div class="login-wrap">
    <div class="login-kaart">
        <h1>Praktijk Burhani</h1>
        <p class="sub">Log in om afspraken te beheren</p>

        <?php if ($fout !== ''): ?>
            <div class="melding fout" style="display:block;"><?= veilig($fout) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="veld">
                <label for="email">E-mailadres</label>
                <input type="email" id="email" name="email" required autofocus>
            </div>
            <div class="veld">
                <label for="wachtwoord">Wachtwoord</label>
                <input type="password" id="wachtwoord" name="wachtwoord" required>
            </div>
            <button type="submit" class="btn btn-primair" style="width:100%;">Inloggen</button>
        </form>

        <p style="text-align:center; margin-top:20px; font-size:0.85rem;">
            <a href="../index.php">← Terug naar de website</a>
        </p>
    </div>
</div>
</body>
</html>
