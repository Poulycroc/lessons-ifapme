# Test de niveau, version hard : PHP et JavaScript

Pour ceux qui ont déjà codé. 5 questions, 40 minutes. **Ce n'est pas coté.**

- Sans IA et sans exécuter le code : lisez, réfléchissez, écrivez.
- Vous bloquez ? Écrivez jusqu'où vous êtes arrivé.

## 1. PHP : qu'est-ce qui s'affiche ?

```php
<?php
function ajouter(array $liste, int $valeur): int
{
    $liste[] = $valeur;
    return count($liste);
}

$notes = [12, 8, 15];
$taille = ajouter($notes, 10);

echo $taille . ' / ' . count($notes);
```

1. Qu'affiche ce code ? Pourquoi ?
2. Vous connaissez Python ? Le même code avec une liste Python donnerait-il le même résultat ?

## 2. PHP : le code respecte-t-il la demande ?

La demande du client :

> Les membres ont 10 % de remise sur leur panier.
> La livraison coûte 5 €. Elle est gratuite à partir de 50 €, remise déjà déduite.

Le code livré :

```php
<?php
function total(float $panier, bool $membre): float
{
    $livraison = 5;

    if ($panier > 50) {
        $livraison = 0;
    }

    if ($membre) {
        $panier = $panier * 0.9;
    }

    return $panier + $livraison;
}

echo total(50, false);
echo ' / ';
echo total(52, true);
```

1. Qu'affiche ce code ?
2. Que devrait-il afficher d'après la demande ?
3. Trouvez les 2 erreurs et corrigez la fonction.

## 3. PHP et MySQL : où est le danger ?

Cette page supprime un client. On l'ouvre avec `supprimer.php?id=3`.

```php
<?php
$id = $_GET['id'];
$pdo->query("DELETE FROM clients WHERE id = $id");
```

1. Que se passe-t-il si quelqu'un ouvre `supprimer.php?id=3 OR 1=1` ?
2. Réécrivez ce code pour que ce ne soit plus possible.

## 4. JavaScript : qu'est-ce qui s'affiche, et dans quel ordre ?

```js
const a = [1, 2, 3];
const b = a;
const c = [...a];

b.push(4);
c.push(5, 6);

console.log(a.length, b.length, c.length);
console.log(a.filter((n) => n % 2 === 0).map((n) => n * 10));
console.log(1 == '1', 1 === '1');

setTimeout(() => console.log('A'), 0);
console.log('B');
```

Pourquoi peut-on modifier `a` alors qu'il est déclaré avec `const` ?

## 5. À vous d'écrire : en PHP, puis en JavaScript

Voici des ventes :

| produit | quantite |
|---|---|
| clavier | 3 |
| souris | 5 |
| clavier | 2 |

Écrivez une fonction `totalParProduit` qui reçoit cette liste et renvoie la quantité totale par produit :
`clavier` vaut 5, `souris` vaut 5.

1. En PHP, avec un tableau de tableaux associatifs.
2. En JavaScript, avec un tableau d'objets.
3. Que renvoie votre fonction si la liste est vide ?
