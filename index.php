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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=IBM+Plex+Mono:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <header class="entete">
            <p class="marque"><span>Gestion de stock</span><span>MySQL / PHP</span></p>
            <div class="titre">
                <h1>Inventaire</h1>
                <a class="bouton" href="ajouter.php">Ajouter un produit <span aria-hidden="true">+</span></a>
            </div>
            <p class="chapo">Les produits, leurs quantités, et ce qui commence à manquer.</p>
        </header>

        <?php if ($ajoute): ?>
            <p class="message" role="status">Produit ajouté à l’inventaire.</p>
        <?php endif; ?>

        <section class="resume" aria-label="Résumé du stock">
            <div class="resume-item">
                <span class="resume-label">Références</span>
                <strong><?= str_pad((string) $references, 2, '0', STR_PAD_LEFT) ?></strong>
            </div>
            <div class="resume-item">
                <span class="resume-label">Unités en stock</span>
                <strong><?= $unites ?></strong>
            </div>
            <div class="resume-item">
                <span class="resume-label">Stock faible</span>
                <strong><?= str_pad((string) $faibles, 2, '0', STR_PAD_LEFT) ?></strong>
            </div>
            <div class="resume-item<?= $ruptures > 0 ? ' is-alerte' : '' ?>">
                <span class="resume-label">Ruptures</span>
                <strong><?= str_pad((string) $ruptures, 2, '0', STR_PAD_LEFT) ?></strong>
            </div>
        </section>

        <?php if ($references === 0): ?>
            <div class="vide">
                <p>Aucun produit pour l’instant.</p>
                <a class="lien" href="ajouter.php">Ajouter le premier produit</a>
            </div>
        <?php else: ?>
            <table class="registre">
                <caption class="sr-only">Liste des produits en stock</caption>
                <thead>
                    <tr>
                        <th scope="col">N°</th>
                        <th scope="col">Produit</th>
                        <th scope="col">Quantité</th>
                        <th scope="col">État</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $i => $produit): ?>
                        <?php [$libelle, $classe] = etat((int) $produit['quantite']); ?>
                        <tr>
                            <td data-label="N°" class="col-num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></td>
                            <td data-label="Produit" class="col-nom"><?= e($produit['nom']) ?></td>
                            <td data-label="Quantité" class="col-qte"><?= (int) $produit['quantite'] ?></td>
                            <td data-label="État" class="col-etat">
                                <span class="badge badge-<?= $classe ?>"><?= $libelle ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <footer class="pied">
            <span>Projet personnel</span>
            <span>PHP &amp; MySQL</span>
        </footer>
    </div>
</body>
</html>
