<?php
require 'db.php';

$erreurs = [];
$nom = '';
$quantite = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $quantite = trim($_POST['quantite'] ?? '');

    if ($nom === '') {
        $erreurs[] = 'Indique le nom du produit.';
    } elseif (mb_strlen($nom) > 120) {
        $erreurs[] = 'Le nom ne doit pas dépasser 120 caractères.';
    }

    if ($quantite === '' || !ctype_digit($quantite)) {
        $erreurs[] = 'La quantité doit être un nombre entier positif ou zéro.';
    }

    if ($erreurs === []) {
        $requete = $pdo->prepare('INSERT INTO produits (nom, quantite) VALUES (?, ?)');
        $requete->execute([$nom, (int) $quantite]);

        header('Location: index.php?ajoute=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ajouter un produit à l’inventaire : nom et quantité.">
    <title>Ajouter un produit — Gestion de stock</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <span class="topbar-nom">Gestion de stock</span>
            <span class="topbar-meta">Fiche produit</span>
        </div>
    </header>

    <main class="page page-etroite">
        <div class="page-head">
            <div>
                <h1>Nouveau produit</h1>
                <p class="chapo">Un nom, une quantité. Le produit apparaît ensuite dans l’inventaire.</p>
            </div>
        </div>

        <?php if ($erreurs !== []): ?>
            <div class="erreurs" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <p><?= e($erreur) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="fiche" method="POST" action="ajouter.php" novalidate>
            <div class="champ">
                <label for="nom">Nom du produit</label>
                <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="120" required autocomplete="off" placeholder="Ex. : Ramette de papier A4">
            </div>

            <div class="champ">
                <label for="quantite">Quantité en stock</label>
                <input type="number" id="quantite" name="quantite" value="<?= e($quantite) ?>" min="0" step="1" required inputmode="numeric" placeholder="0">
            </div>

            <div class="actions">
                <button class="bouton" type="submit">Enregistrer le produit</button>
                <a class="lien" href="index.php">Retour à l’inventaire</a>
            </div>
        </form>
    </main>

    <footer class="pied">
        <span>Projet personnel</span>
        <span>PHP &amp; MySQL</span>
    </footer>
</body>
</html>
