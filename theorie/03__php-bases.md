# PHP, partie 1 : les bases

Un rappel en 4 morceaux : variables, conditions, boucles, fonctions. Presque tous les langages ont les mêmes.

- Partie 2 : [PHP, JavaScript et base de données ensemble](04__php-avance.md)
- Partie 3 : [Construire un site avec l'IA](05__site-avec-ia.md)

## 1. Les variables

[Documentation PHP](https://www.php.net/manual/fr/language.variables.basics.php)

Une variable est une boîte avec une étiquette : on y range une valeur pour la réutiliser.

```php
<?php
$prenom = 'Sarah';     // string : du texte
$age = 27;             // int : un nombre entier
$prix = 19.90;         // float : un nombre à virgule (avec un point)
$membre = true;        // bool : vrai ou faux
$telephone = null;     // null : pas de valeur
```

Le nom commence par `$`, jamais par un chiffre. `$prix` et `$Prix` sont deux variables différentes.

### Afficher

```php
<?php
$prenom = 'Sarah';
$age = 27;

echo 'Bonjour ' . $prenom . ', ' . $age . ' ans';   // Bonjour Sarah, 27 ans
echo "Bonjour $prenom";                             // Bonjour Sarah
echo 'Bonjour $prenom';                             // Bonjour $prenom
```

Le point `.` colle des textes. Les guillemets doubles remplacent la variable par sa valeur, les simples non.

### Voir ce qu'il y a vraiment dedans

```php
<?php
var_dump('5');      // string(1) "5"
var_dump(5);        // int(5)
var_dump('5' + 3);  // int(8)
var_dump('5' . 3);  // string(2) "53"
```

`var_dump()` montre le type **et** la valeur. C'est le premier réflexe quand un résultat est bizarre.

### Les constantes

```php
<?php
const TVA = 0.21;
echo 100 * (1 + TVA);   // 121
```

Une constante ne change jamais pendant le script. Pas de `$`, et un nom en majuscules.

> **Exercice 1.** Un article coûte 49,90 € hors TVA. Affichez : `Clavier : 60.38 € TVA comprise`.
> Utilisez une constante, et `round($nombre, 2)` pour arrondir.

## 2. Les conditions

[Documentation PHP](https://www.php.net/manual/fr/control-structures.if.php)

Une condition permet au code de choisir.

```php
<?php
$note = 12;

if ($note >= 16) {
    echo 'Très bien';
} elseif ($note >= 10) {
    echo 'Réussi';
} else {
    echo 'À retravailler';
}
// Réussi
```

PHP lit de haut en bas et s'arrête à la **première** condition vraie. L'ordre compte.

### Comparer

| Opérateur | Signification |
|---|---|
| `===` | même valeur et même type |
| `!==` | différent |
| `==` | même valeur après conversion : à éviter |
| `>` et `>=` | plus grand, plus grand ou égal |
| `<` et `<=` | plus petit, plus petit ou égal |

```php
<?php
var_dump(5 == '5');    // bool(true)
var_dump(5 === '5');   // bool(false)
```

Attention : un seul `=` ne compare pas, il **range une valeur**. `if ($age = 18)` est toujours vrai.

### Combiner

```php
<?php
$age = 20;
$carte = false;

if ($age >= 18 && $carte) { echo 'ET : les deux'; }
if ($age >= 18 || $carte) { echo 'OU : au moins un'; }   // OU : au moins un
if (!$carte) { echo ' / NON : le contraire'; }           // / NON : le contraire
```

### En une ligne

```php
<?php
$stock = 0;
echo $stock > 0 ? 'En stock' : 'Épuisé';   // Épuisé

$pseudo = null;
echo $pseudo ?? 'Anonyme';                  // Anonyme
```

- `condition ? si vrai : si faux`
- `??` : la valeur de droite si celle de gauche n'existe pas ou vaut `null`.

> **Exercice 2.** Un cinéma : gratuit avant 3 ans, 7 € avant 18 ans, 11 € ensuite.
> Affichez le prix pour `$age`. Testez avec 2, 3, 17 et 18 : les erreurs se cachent aux limites.

## 3. Les tableaux et les boucles

[Documentation PHP](https://www.php.net/manual/fr/language.types.array.php)

### Les tableaux

```php
<?php
// Une liste : les positions commencent à 0
$fruits = ['pomme', 'poire', 'kiwi'];
$fruits[] = 'mangue';          // ajoute à la fin
echo $fruits[0];               // pomme
echo count($fruits);           // 4

// Un tableau associatif : on choisit le nom des clés
$produit = ['nom' => 'Clavier', 'prix' => 49.90];
echo $produit['nom'];          // Clavier
```

### `foreach` : pour parcourir un tableau

```php
<?php
$stock = ['clavier' => 3, 'souris' => 0, 'écran' => 5];

foreach ($stock as $nom => $quantite) {
    echo $nom . ' : ' . $quantite . "\n";
}
// clavier : 3
// souris : 0
// écran : 5
```

C'est la boucle que vous utiliserez le plus. Une base de données renvoie un tableau de ce genre :

```php
<?php
$produits = [
    ['nom' => 'Clavier', 'prix' => 49.90],
    ['nom' => 'Souris', 'prix' => 19.90],
];

$total = 0;
foreach ($produits as $produit) {
    $total = $total + $produit['prix'];
}
echo $total;   // 69.8
```

### `for` et `while`

```php
<?php
// for : on sait combien de fois
for ($i = 1; $i <= 3; $i++) {
    echo $i . ' ';              // 1 2 3
}

// while : on continue tant que c'est vrai
$argent = 10;
while ($argent >= 4) {
    $argent = $argent - 4;
}
echo $argent;                   // 2
```

Si la condition d'un `while` ne devient jamais fausse, la boucle ne s'arrête pas.

### Passer ou arrêter

```php
<?php
foreach ([4, 0, 7, -1, 9] as $n) {
    if ($n === 0) { continue; }   // passe au suivant
    if ($n < 0) { break; }        // arrête la boucle
    echo $n . ' ';                // 4 7
}
```

> **Exercice 3.** Avec le tableau `$produits`, ajoutez 2 produits, puis affichez le nombre de produits
> à moins de 30 € et le nom du plus cher.

## 4. Les fonctions

[Documentation PHP](https://www.php.net/manual/fr/functions.user-defined.php)

Une fonction est une petite machine : des valeurs entrent, un résultat sort.

```php
<?php
function prixTTC(float $prix, float $tva = 0.21): float
{
    return round($prix * (1 + $tva), 2);
}

echo prixTTC(100);         // 121
echo prixTTC(100, 0.06);   // 106
```

- `float $prix` : le type attendu. PHP refuse du texte comme `'abc'`.
- `$tva = 0.21` : la valeur utilisée si on ne donne rien.
- `: float` : le type du résultat.

### `return` ou `echo` ?

`echo` affiche. `return` **rend** la valeur, et on en fait ce qu'on veut : l'afficher, l'additionner, l'enregistrer.
Une fonction qui calcule utilise `return`.

```php
<?php
function double(int $n): int
{
    return $n * 2;
}

echo double(5) + 1;        // 11
echo double(double(5));    // 20
```

### Ce qui se passe dans la fonction reste dans la fonction

```php
<?php
$total = 10;

function remettreAZero(): void
{
    $total = 0;    // une autre variable, qui porte le même nom
}

remettreAZero();
echo $total;       // 10
```

Une fonction ne voit que ce qu'on lui donne entre parenthèses.

> **Exercice 4.** Écrivez `prixCinema(int $age): int` à partir de l'exercice 2.
> Utilisez-la dans une boucle pour calculer le total d'une famille : `[2, 9, 17, 41, 43]`.

## Tout ensemble

> **Exercice 5.** Voici un panier :
>
> `$panier = [['nom' => 'Clavier', 'prix' => 49.90, 'quantite' => 1], ['nom' => 'Souris', 'prix' => 19.90, 'quantite' => 2]];`
>
> Écrivez `totalPanier(array $panier): float`. La livraison coûte 5 €, elle est gratuite à partir de 50 €.
> Que doit renvoyer la fonction pour un panier vide ? Décidez, et expliquez votre choix.
