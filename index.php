<?php
require 'db.php';

// Tous les produits, par ordre alphabétique.
$produits = $pdo->query('SELECT id, nom, quantite FROM produits ORDER BY nom')->fetchAll();

$references = count($produits);
$unites = array_sum(array_column($produits, 'quantite'));
$faibles = 0;
$ruptures = 0;

foreach ($produits as $produit) {
    if ($produit['quantite'] === 0) {
        $ruptures++;
    } elseif ($produit['quantite'] < 5) {
        $faibles++;
    }
}

// Libellé et classe d'état d'un produit selon sa quantité.
function etat(int $quantite): array
{
    if ($quantite === 0) {
        return ['En rupture', 'rupture'];
    }
    if ($quantite < 5) {
        return ['Stock faible', 'faible'];
    }
    return ['En stock', 'ok'];
}

$ajoute = isset($_GET['ajoute']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inventaire simple : lister des produits, suivre les quantités et en ajouter.">
    <title>Inventaire — Gestion de stock</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <span class="topbar-nom">Gestion de stock</span>
            <span class="topbar-meta">PHP / MySQL</span>
        </div>
    </header>

    <main class="page">
        <div class="page-head">
            <div>
                <h1>Inventaire</h1>
                <p class="chapo">Les produits, leurs quantités et ce qui commence à manquer.</p>
            </div>
            <a class="bouton" href="ajouter.php">Ajouter un produit</a>
        </div>

        <?php if ($ajoute): ?>
            <p class="message" role="status">Produit ajouté à l’inventaire.</p>
        <?php endif; ?>

        <section class="resume" aria-label="Résumé du stock">
            <div class="resume-item">
                <span class="resume-label">Références</span>
                <strong><?= $references ?></strong>
            </div>
            <div class="resume-item">
                <span class="resume-label">Unités en stock</span>
                <strong><?= $unites ?></strong>
            </div>
            <div class="resume-item">
                <span class="resume-label">Stock faible</span>
                <strong><?= $faibles ?></strong>
            </div>
            <div class="resume-item<?= $ruptures > 0 ? ' is-alerte' : '' ?>">
                <span class="resume-label">Ruptures</span>
                <strong><?= $ruptures ?></strong>
            </div>
        </section>

        <section class="panneau" aria-label="Liste des produits">
            <?php if ($references === 0): ?>
                <div class="vide">
                    <p>Aucun produit pour l’instant.</p>
                    <a class="lien" href="ajouter.php">Ajouter le premier produit</a>
                </div>
            <?php else: ?>
                <table class="tableau">
                    <caption class="sr-only">Liste des produits en stock</caption>
                    <thead>
                        <tr>
                            <th scope="col">Produit</th>
                            <th scope="col" class="col-th-qte">Quantité</th>
                            <th scope="col" class="col-th-etat">État</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $produit): ?>
                            <?php [$libelle, $classe] = etat((int) $produit['quantite']); ?>
                            <tr>
                                <td class="col-nom"><?= e($produit['nom']) ?></td>
                                <td class="col-qte"><?= (int) $produit['quantite'] ?></td>
                                <td class="col-etat">
                                    <span class="badge badge-<?= $classe ?>"><?= $libelle ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <footer class="pied">
        <span>Projet personnel</span>
        <span>PHP &amp; MySQL</span>
    </footer>
</body>
</html>
