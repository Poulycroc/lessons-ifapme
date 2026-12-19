# PHP, partie 2 : PHP, JavaScript et base de données ensemble

On reprend les bases pour en faire une vraie page : une recherche de produits qui se met à jour pendant qu'on tape.

Il faut le dossier `crud` et la base `lpb` de la fiche [Le CRUD en PHP et MySQL](02__crud-php-mysql.md).

## Qui fait quoi ?

```
Navigateur                               Serveur
HTML, CSS, JavaScript                    PHP  <->  MySQL

1. on tape "cla"
2. JavaScript demande  ---------------->  3. PHP reçoit "cla"
                                          4. PDO interroge la base
6. JavaScript affiche  <----------------  5. PHP répond en JSON
```

PHP a fini son travail quand la page arrive dans le navigateur. JavaScript, lui, continue après.
Pour se reparler, ils doivent passer par une **requête**.

## 1. PHP dans le HTML

```php
<?php $produits = [['nom' => 'Clavier', 'prix' => 49.90], ['nom' => 'Souris', 'prix' => 19.90]]; ?>

<ul>
  <?php foreach ($produits as $produit): ?>
    <li><?= htmlspecialchars($produit['nom']) ?> : <?= number_format($produit['prix'], 2, ',', ' ') ?> €</li>
  <?php endforeach ?>
</ul>

<?php if (count($produits) === 0): ?>
  <p>Aucun produit.</p>
<?php endif ?>
```

- `<?= ... ?>` est le raccourci de `<?php echo ... ?>`.
- `foreach (...):` et `endforeach` remplacent les accolades : plus lisible au milieu du HTML.

## 2. Recevoir des données

| | `$_GET` | `$_POST` |
|---|---|---|
| Où ? | dans l'adresse : `page.php?q=cla` | dans la requête, invisible dans l'adresse |
| Pour | lire, chercher, filtrer | créer, modifier, supprimer |

```php
$texte = trim($_GET['q'] ?? '');
```

`?? ''` évite une erreur si `q` n'est pas dans l'adresse. `trim()` enlève les espaces autour.

## 3. Ranger la requête SQL dans une fonction

Créez `crud/fonctions.php` :

```php
<?php
function chercherProduits(PDO $pdo, string $texte): array
{
    $requete = $pdo->prepare('SELECT id, nom, prix FROM produits WHERE nom LIKE ? ORDER BY nom');
    $requete->execute(['%' . $texte . '%']);

    return $requete->fetchAll();
}
```

- `LIKE '%cla%'` trouve tout ce qui **contient** « cla ».
- Les `%` vont dans la valeur, pas dans la requête.
- La fonction reçoit `$pdo` entre parenthèses : elle ne voit pas les variables du dehors.

## 4. Répondre en JSON

Créez `crud/api.php` :

```php
<?php
require 'db.php';
require 'fonctions.php';

$texte = trim($_GET['q'] ?? '');

header('Content-Type: application/json');
echo json_encode(chercherProduits($pdo, $texte));
```

Ouvrez `api.php?q=cla` dans le navigateur : pas de page, seulement des données.
Le JSON est un format de texte que PHP et JavaScript comprennent tous les deux.

**Testez toujours cette adresse avant d'écrire le JavaScript.** Si elle ne marche pas, le JavaScript ne marchera pas.

## 5. Afficher avec JavaScript

Créez `crud/recherche.html` :

```html
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Recherche</title>

<h1>Recherche</h1>
<label>Produit <input id="recherche"></label>
<ul id="resultats"></ul>

<script src="recherche.js"></script>
```

Créez `crud/recherche.js` :

```js
const champ = document.querySelector('#recherche');
const liste = document.querySelector('#resultats');

async function chercher() {
  const reponse = await fetch('api.php?q=' + encodeURIComponent(champ.value));
  const produits = await reponse.json();

  liste.innerHTML = '';

  for (const produit of produits) {
    const ligne = document.createElement('li');
    ligne.textContent = produit.nom + ' : ' + produit.prix + ' €';
    liste.append(ligne);
  }
}

champ.addEventListener('input', chercher);
chercher();
```

- `fetch` envoie la requête, `await` attend la réponse.
- `encodeURIComponent` protège les caractères spéciaux comme `&` dans l'adresse.
- `textContent` affiche du texte, jamais du HTML. C'est le `htmlspecialchars()` de JavaScript.

## Les mêmes bases, deux langages

| | PHP | JavaScript |
|---|---|---|
| Variable | `$nom = 'Léa';` | `let nom = 'Léa';` |
| Coller du texte | `'a' . 'b'` | `'a' + 'b'` |
| Afficher pour déboguer | `var_dump($x)` | `console.log(x)` |
| Parcourir | `foreach ($liste as $x)` | `for (const x of liste)` |
| Clé | `$produit['nom']` | `produit.nom` |
| Fonction | `function f($x) { }` | `function f(x) { }` |

## Ça ne marche pas ?

1. Ouvrez `api.php?q=` : du JSON, ou une erreur PHP ?
2. Dans le navigateur, `F12`, onglet **Console** : un message rouge ?
3. Onglet **Réseau** : la requête part-elle ? Que répond le serveur ?

`Unexpected token '<'` veut dire que PHP a renvoyé du HTML, souvent une erreur, au lieu du JSON.

## Exercices

> **Exercice 1.** Affichez « Aucun résultat » quand la liste est vide.

> **Exercice 2.** Ajoutez un champ « prix maximum ». Il faut changer le HTML, le JavaScript, `api.php`
> et `chercherProduits()`. Faites d'abord la liste des changements sur papier.

> **Exercice 3.** Affichez sous la liste le nombre de produits et leur prix moyen.
> Attention à la liste vide : on ne divise pas par zéro.
