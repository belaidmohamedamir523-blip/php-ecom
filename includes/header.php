<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>amir shop</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>🛒 amir shop</h1>
    <?php if(isset($_SESSION['user'])): ?>
        <p>Bienvenue <?= $_SESSION['user']['username'] ?>
        | <a href="logout.php">Déconnexion</a></p>
    <?php endif; ?>
</header>
