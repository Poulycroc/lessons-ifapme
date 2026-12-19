# Le CRUD en PHP et MySQL

CRUD : les 4 actions de base sur des données. Presque toutes les applications web en sont faites.

| Lettre | Action | SQL | Exemple |
|---|---|---|---|
| **C**reate | créer | `INSERT` | ajouter un produit |
| **R**ead | lire | `SELECT` | afficher la liste |
| **U**pdate | modifier | `UPDATE` | changer un prix |
| **D**elete | supprimer | `DELETE` | retirer un produit |

On construit une petite liste de produits. Dans `htdocs/lpb`, créez un dossier `crud`. À la fin il contiendra :

```
crud/
  db.php          la connexion
  index.php       lire la liste
  ajouter.php     créer
  modifier.php    modifier
  supprimer.php   supprimer
```

## 1. La table

Dans phpMyAdmin, onglet SQL :

```sql
CREATE DATABASE lpb CHARACTER SET utf8mb4;
USE lpb;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix DECIMAL(8, 2) NOT NULL
);

INSERT INTO produits (nom, prix) VALUES ('Clavier', 49.90), ('Souris', 19.90);
```

L'`id` est rempli tout seul par MySQL. C'est lui qui permet de désigner **une** ligne précise.

## 2. La connexion : `db.php`

```php
<?php
$pdo = new PDO(
    'mysql:host=127.0.0.1;port=8889;dbname=lpb;charset=utf8mb4',
    'root',
    'root',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
```

- Le port dépend de votre installation : `8889` ou `3306`. Voir les préférences de MAMP.
- Avec WAMP ou XAMPP, le mot de passe est en général vide : `''`.
- `ERRMODE_EXCEPTION` : une erreur SQL s'affiche au lieu de passer inaperçue.

## 3. Lire : `index.php`

```php
<?php
require 'db.php';

$produits = $pdo->query('SELECT * FROM produits ORDER BY nom')->fetchAll();
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Produits</title>

<h1>Produits</h1>
<p><a href="ajouter.php">Ajouter un produit</a></p>

<table>
  <?php foreach ($produits as $produit): ?>
    <tr>
      <td><?= htmlspecialchars($produit['nom']) ?></td>
      <td><?= $produit['prix'] ?> €</td>
      <td><a href="modifier.php?id=<?= $produit['id'] ?>">Modifier</a></td>
      <td>
        <form method="post" action="supprimer.php">
          <input type="hidden" name="id" value="<?= $produit['id'] ?>">
          <button>Supprimer</button>
        </form>
      </td>
    </tr>
  <?php endforeach ?>
</table>
```

`htmlspecialchars()` affiche le texte tel quel, même si quelqu'un a mis du HTML ou du JavaScript dans le nom.

## 4. Créer : `ajouter.php`

La même page affiche le formulaire (GET) et traite l'envoi (POST).

```php
<?php
require 'db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prix = $_POST['prix'] ?? '';

    if ($nom === '' || !is_numeric($prix) || $prix < 0) {
        $erreur = 'Il faut un nom et un prix valide.';
    } else {
        $requete = $pdo->prepare('INSERT INTO produits (nom, prix) VALUES (?, ?)');
        $requete->execute([$nom, $prix]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Ajouter un produit</title>

<h1>Ajouter un produit</h1>
<p><?= $erreur ?></p>

<form method="post">
  <label>Nom <input name="nom" required></label>
  <label>Prix <input name="prix" type="number" step="0.01" min="0" required></label>
  <button>Ajouter</button>
</form>
```

- `required` aide l'utilisateur, mais il peut être contourné : on vérifie **toujours** aussi en PHP.
- `header('Location: ...')` renvoie vers la liste. Sans cette ligne, recharger la page ajouterait le produit une deuxième fois.

## 5. Modifier : `modifier.php`

Deux étapes : aller chercher le produit pour remplir le formulaire, puis enregistrer.

```php
<?php
require 'db.php';

$requete = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
$requete->execute([$_GET['id'] ?? 0]);
$produit = $requete->fetch();

if (!$produit) {
    http_response_code(404);
    exit('Produit introuvable');
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prix = $_POST['prix'] ?? '';

    if ($nom === '' || !is_numeric($prix) || $prix < 0) {
        $erreur = 'Il faut un nom et un prix valide.';
    } else {
        $requete = $pdo->prepare('UPDATE produits SET nom = ?, prix = ? WHERE id = ?');
        $requete->execute([$nom, $prix, $produit['id']]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Modifier un produit</title>

<h1>Modifier un produit</h1>
<p><?= $erreur ?></p>

<form method="post">
  <label>Nom <input name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required></label>
  <label>Prix <input name="prix" type="number" step="0.01" min="0" value="<?= $produit['prix'] ?>" required></label>
  <button>Enregistrer</button>
</form>
```

## 6. Supprimer : `supprimer.php`

```php
<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requete = $pdo->prepare('DELETE FROM produits WHERE id = ?');
    $requete->execute([$_POST['id'] ?? 0]);
}

header('Location: index.php');
```

On supprime avec un formulaire en POST, jamais avec un simple lien : un lien peut être ouvert par erreur,
ou par un robot qui visite la page.

## Les 4 règles à retenir

1. **Jamais de variable collée dans une requête SQL.** Toujours `prepare()` avec des `?`, puis `execute()`.
   Sinon, un visiteur peut écrire son propre SQL : c'est une **injection SQL**.
2. **Jamais de texte affiché sans `htmlspecialchars()`.** Sinon, un visiteur peut exécuter son JavaScript
   chez les autres : c'est une faille **XSS**.
3. **Jamais de `UPDATE` ou `DELETE` sans `WHERE`.** Sinon, toute la table y passe.
4. **Toujours vérifier les données reçues en PHP**, même si le formulaire HTML les vérifie déjà.

## Ça ne marche pas ?

| Message | À vérifier |
|---|---|
| `Connection refused` | MySQL est-il démarré ? Le port est-il le bon ? |
| `Access denied for user 'root'` | Le mot de passe : `root` avec MAMP, souvent vide ailleurs |
| `Unknown database 'lpb'` | La base n'est pas créée, ou a un autre nom |
| `Table 'lpb.produits' doesn't exist` | La table n'est pas créée dans la bonne base |
| `headers already sent` | Il y a du texte ou un espace avant `<?php` |

## Pour aller plus loin

- Ajouter une colonne `stock` et l'utiliser dans les 4 pages.
- Ajouter une recherche par nom avec `LIKE`.
- Le formulaire est écrit deux fois (ajouter et modifier) : comment ne l'écrire qu'une fois ?
