<?php
include "config/db.php";
include "includes/header.php";

$types = $pdo->query("SELECT * FROM type")->fetchAll();

$type_id = isset($_GET['type_id']) ? $_GET['type_id'] : null;
$products = [];

if ($type_id) {
    // Filtrer selon le type choisi
    $stmt = $pdo->prepare("SELECT p.*, t.name AS type_name
                           FROM products p
                           LEFT JOIN type t ON p.type_id = t.id 
                           WHERE type_id = ?");
    $stmt->execute([$type_id]);
    $products = $stmt->fetchAll();
}


?>

<div class="box">
    <h2>types</h2>

    <form method="GET" action="index.php">
        <label>Filtrer par type :</label>
        <select name="type_id">
            <option value="">Tous</option>
            <?php foreach ($types as $t): ?>
                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrer</button>


        <div>
            <h2>Liste des produits</h2>
            <?php 
            if (empty($products)) {
                echo "<p>Aucun produit disponible.</p>";
            }
            else {
            foreach ($products as $p): ?>
                <div>
                    <p><?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['type_name']) ?>) - <?= $p['price'] ?>
                        DA</p>
                    <a href="pay.php?id=<?= $p['id'] ?>">Payer</a>
                </div>
            <?php endforeach; ?>
            <?php } ?>
        </div>
    </form>

</div>

<?php include "includes/footer.php"; ?>