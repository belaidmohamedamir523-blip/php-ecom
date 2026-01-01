<?php
include "config/db.php";
include "includes/header.php";

// Vérification du rôle admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Accès refusé");
}

/* -------------------------------
   GESTION DES TYPES
---------------------------------*/

// Ajouter un type
if (isset($_POST['add_type'])) {
    $stmt = $pdo->prepare("INSERT INTO type (name) VALUES (?)");
    $stmt->execute([$_POST['type_name']]);
}

// Modifier un type
if (isset($_POST['edit_type'])) {
    $stmt = $pdo->prepare("UPDATE type SET name = ? WHERE id = ?");
    $stmt->execute([$_POST['type_name_edit'], $_POST['type_id_edit']]);
}

// Supprimer un type
if (isset($_GET['del_type'])) {
    $pdo->prepare("DELETE FROM type WHERE id = ?")->execute([$_GET['del_type']]);
}

// Récupérer la liste des types
$types = $pdo->query("SELECT * FROM type")->fetchAll();

/* -------------------------------
   GESTION DES PRODUITS
---------------------------------*/

// Ajouter un produit
if (isset($_POST['add_product'])) {


    $name = $_POST['name'];
    $price = $_POST['price'];
    $type_id = $_POST['type_id'];

    // Vérifier si un fichier a été uploadé
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {

        // Dossier de destination pour les images
        $upload_dir = 'images/';

        // Nom unique pour éviter les conflits
        $filename = time() . '_' . basename($_FILES['image_file']['name']);

        // Déplacer le fichier uploadé vers le dossier images/
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . $filename)) {
            // Enregistrer le nom du fichier dans la base
            $stmt = $pdo->prepare(
                "INSERT INTO products (name, price, image, type_id) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$name, $price, $filename, $type_id]);
        } else {
            echo "Erreur lors de l'upload de l'image.";
        }

    } else {
        echo "Veuillez sélectionner une image valide.";
    }
    
}

// Modifier un produit
if (isset($_POST['edit_product'])) {
    $stmt = $pdo->prepare(
        "UPDATE products SET name = ?, price = ?, image = ?, type_id = ? WHERE id = ?"
    );
    $stmt->execute([
        $_POST['name_edit'],
        $_POST['price_edit'],
        $_POST['image_edit'],
        $_POST['type_id_edit'],
        $_POST['product_id_edit']
    ]);
}

// Supprimer un produit
if (isset($_GET['del_product'])) {
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$_GET['del_product']]);
}

// Récupérer tous les produits avec le nom du type
$products = $pdo->query(
    "SELECT p.*, t.name AS type_name 
     FROM products p 
     LEFT JOIN type t ON p.type_id = t.id"
)->fetchAll();
?>

<div class="box">
    <h2>Gestion des types</h2>
    <form method="post">
        <input name="type_name" placeholder="Nom du nouveau type" required>
        <button name="add_type">Ajouter Type</button>
    </form>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>
        <?php foreach ($types as $t): ?>
        <tr>
            <form method="post">
                <td><?= $t['id'] ?></td>
                <td><input type="text" name="type_name_edit" value="<?= htmlspecialchars($t['name']) ?>"></td>
                <td>
                    <input type="hidden" name="type_id_edit" value="<?= $t['id'] ?>">
                    <button name="edit_type">Modifier</button>
                </td>
                <td><a href="?del_type=<?= $t['id'] ?>" onclick="return confirm('Supprimer ce type ?')">❌</a></td>
            </form>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="box">
    <h2>Gestion des produits</h2>
    <!-- Ajouter un produit -->
    <form method="post" enctype="multipart/form-data">
        <input name="name" placeholder="Nom" required>
        <input name="price" placeholder="Prix" required>
        <input type="file" name="image" placeholder="image.jpg" required>
        <select name="type_id" required>
            <option value="">Sélectionner un type</option>
            <?php foreach ($types as $t): ?>
                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button name="add_product">Ajouter Produit</button>
    </form>

    <!-- Liste des produits avec possibilité de modifier -->
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nom</th>
            <th>Prix</th>
            <th>Image</th>
            <th>Type</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>
<?php foreach ($products as $p): ?>
    <div>
        <p><?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['type_name']) ?>) - <?= $p['price'] ?> DA</p>
        <?php if ($p['image']): ?>
            <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" width="100">
        <?php endif; ?>
        <a href="?del_product=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce produit ?')">❌</a>
    </div>
<?php endforeach; ?>

    </table>
</div>

<?php include "includes/footer.php"; ?>
