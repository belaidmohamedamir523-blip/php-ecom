<?php
include "config/db.php";
include "includes/header.php";

$products = $pdo->query("SELECT * FROM products where type_id = ")->fetchAll();
?>

<div class="box">
<h2>Produits</h2>

<?php foreach($products as $p): ?>
<p>
<?= $p['name'] ?> 
<a href="pay.php?id=<?= $p['id'] ?>">Voir</a>
</p>
<?php endforeach; ?>
</div>

<?php include "includes/footer.php"; ?>
