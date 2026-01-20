<?php
require 'db.php';

if (isset($_POST['ok'])) {
    $n = $_POST['nom'];
    $q = $_POST['quantite'];

    $sql = "INSERT INTO produits (nom, quantite) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$n, $q]);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Nouveau produit</h2>
    <form method="POST">
        Nom: <input type="text" name="nom" required><br>
        Quantité: <input type="number" name="quantite" required><br>
        <input type="submit" name="ok" value="Ajouter">
    </form>
</body>
</html>