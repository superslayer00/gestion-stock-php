<?php 
require 'db.php'; 

$req = $pdo->query("SELECT * FROM produits");
$produits = $req->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventaire</title>
</head>
<body>
    <h1>Liste des produits</h1>
    <a href="ajouter.php">Ajouter un produit</a>
    
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Quantité</th>
        </tr>
        <?php foreach ($produits as $p): ?>
        <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo $p['nom']; ?></td>
            <td><?php echo $p['quantite']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>