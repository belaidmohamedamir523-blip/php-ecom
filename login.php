<?php
include "config/db.php";

if (isset($_POST['login'])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE username=? AND password=?"
    );
    $stmt->execute([
        $_POST['username'],
        md5($_POST['password'])
    ]);
    $user = $stmt->fetch();

    if ($user) {
        // Stocker les informations dans la session
        $_SESSION['user'] = $user;

        // Redirection selon le rôle
        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $message = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>

<form method="post" class="box">
    <input name="username" placeholder="Utilisateur">
    <input type="password" name="password" placeholder="Mot de passe">
    <button name="login">Connexion</button>
</form>