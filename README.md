# Gestion de stock

Petite application web pour tenir un inventaire : lister des produits, suivre
leurs quantités et en ajouter. Écrite en PHP et MySQL, sans framework.

![Aperçu de l'inventaire](apercu.png)

## Ce que fait l'application

- **Inventaire** : la liste des produits avec leur quantité et un état lisible
  (en stock, stock faible sous 5 unités, en rupture).
- **Résumé** : nombre de références, unités en stock, stock faible et ruptures,
  recalculés à chaque affichage.
- **Ajout** : un formulaire pour créer un produit (nom et quantité), avec
  vérification des champs et message de confirmation.

## Prérequis

- PHP 8 ou plus, avec l'extension `pdo_mysql`
- MySQL ou MariaDB

## Installation

1. Créer la base, la table et les produits d'exemple :

   ```bash
   mysql -u root < database.sql
   ```

2. Vérifier les réglages de connexion dans `db.php`. Par défaut : hôte
   `localhost`, base `mon_stock`, utilisateur `root`, mot de passe vide. On peut
   aussi les changer avec les variables d'environnement `DB_HOST`, `DB_NAME`,
   `DB_USER` et `DB_PASS`.

3. Lancer le serveur local :

   ```bash
   php -S localhost:8000
   ```

4. Ouvrir <http://localhost:8000> dans le navigateur.

## Structure

```text
index.php      liste des produits et résumé du stock
ajouter.php    formulaire d'ajout d'un produit
db.php         connexion PDO et fonction d'échappement e()
style.css      habillage de l'application
database.sql   création de la base, de la table produits et données d'exemple
apercu.png     capture de l'écran d'inventaire
```

## Détails techniques

- Une seule table : `produits` (`id`, `nom`, `quantite`).
- Les requêtes SQL utilisent des requêtes préparées.
- Tous les textes affichés passent par `e()` (`htmlspecialchars`) pour éviter
  d'injecter du HTML.
- L'ajout passe en POST puis redirige vers la liste (POST-redirect-GET), donc
  un rafraîchissement ne crée pas de doublon.
- L'état d'un produit est calculé à l'affichage : rupture à 0, stock faible
  entre 1 et 4, en stock à partir de 5.
- Mise en page adaptée au téléphone : sous 640 px, le tableau devient une
  liste de fiches.

## Limites

- Pas de modification ni de suppression de produit.
- Pas de gestion de comptes : l'application est prévue pour un usage local.
