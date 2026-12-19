# JavaScript : les bases en 9 exercices

Le cours : [JavaScript, les bases](../theorie/07__js-bases.md). Non coté, sans IA.

## Préparer

Les fichiers de départ sont dans [00__html-js-css-base](00__html-js-css-base) : `index.html`, `style.css` et `script.js`.

1. Créez un dossier `01-js-bases` et recopiez-y les 3 fichiers.
2. Ouvrez `index.html` dans le navigateur, puis la console : `F12` (sur Mac : `Cmd` + `Option` + `J` dans Chrome).
3. Vous devez lire « Ça marche ».

`script.js` contient déjà la correction des exercices 7 et 8, faits ensemble en classe.

Tout votre code va dans `script.js`. L'exercice 9 a son propre dossier.

## 1. Se présenter

Rangez votre prénom et votre année de naissance dans des variables. Affichez dans la console :

```
Je m'appelle Sarah et j'ai 27 ans en 2026.
```

L'âge doit être **calculé**, pas écrit à la main.

## 2. Que va-t-il s'afficher ?

Répondez sur papier **avant** de tester.

```js
console.log('5' + 3);
console.log('5' - 3);
console.log(5 === '5');

let a = 10;
let b = a;
b = b + 1;
console.log(a, b);
```

## 3. Le prix du cinéma

Gratuit avant 3 ans, 7 € avant 18 ans, 11 € ensuite. Affichez le prix selon la variable `age`.

| `age` | Prix |
|---|---|
| 2 | 0 |
| 3 | 7 |
| 17 | 7 |
| 18 | 11 |

## 4. La table de multiplication

Affichez la table de 7 avec une boucle, de `7 x 1 = 7` à `7 x 10 = 70`.

Ensuite : changez **une seule** valeur pour avoir la table de 9.

## 5. Les notes

```js
const notes = [12, 8, 15, 17, 9];
```

Affichez la moyenne, la meilleure note et le nombre de notes réussies (10 ou plus).

Résultat attendu : `12.2`, `17`, `3`.

## 6. Des fonctions

1. Écrivez `prixTTC(prix)` qui **renvoie** le prix avec 21 % de TVA. `prixTTC(100)` donne `121`.
2. Écrivez `estMajeur(age)` qui renvoie `true` ou `false`. Testez avec 17 et 18.
3. Écrivez `moyenne(notes)` à partir de l'exercice 5. Que renvoie-t-elle pour `[]` ? Que devrait-elle renvoyer ?

## 7. Le compteur

On passe dans la page. Ces éléments sont déjà dans `index.html` :

```html
<p>Compteur : <span id="valeur">0</span></p>
<button id="plus">+1</button>
<button id="moins">-1</button>
<button id="reset">Remettre à zéro</button>
```

1. Faites marcher les 3 boutons.
2. Le compteur ne descend jamais sous 0.
3. À partir de 10, le nombre devient rouge. Il redevient normal en dessous.

## 8. La liste de courses

Déjà dans `index.html` aussi :

```html
<form id="formulaire">
  <input id="article" placeholder="Article">
  <button>Ajouter</button>
</form>
<ul id="liste"></ul>
```

1. Quand on envoie le formulaire, l'article s'ajoute à la liste et le champ se vide.
2. Un article vide n'est pas ajouté.
3. Un clic sur un article le supprime.

Indice : un formulaire recharge la page. Pour l'empêcher, il faut `event.preventDefault()`.

## 9. Le juste nombre

L'ordinateur choisit un nombre entre 1 et 100. Le joueur le devine, la page répond « C'est plus » ou « C'est moins ».

Environ 45 minutes, seul ou à deux.

### Préparer

Créez un **nouveau** dossier `02-juste-nombre` avec `index.html`, `style.css` et `script.js`. Dans le `<body>` :

```html
<h1>Le juste nombre</h1>

<form id="formulaire">
  <label for="essai">Votre nombre, de 1 à 100</label>
  <input id="essai" type="number">
  <button id="valider">Essayer</button>
</form>

<p id="message"></p>
<p>Essais : <span id="essais">0</span></p>
<button id="rejouer">Rejouer</button>

<script src="script.js"></script>
```

### 9.1 Le nombre secret

Cette ligne donne un nombre entier au hasard, de 1 à 100 :

```js
let secret = Math.floor(Math.random() * 100) + 1;
```

Affichez-le dans la console, pour pouvoir tester. Rechargez plusieurs fois : il doit changer.

### 9.2 Lire la réponse

Quand on envoie le formulaire, affichez dans la console le nombre écrit par le joueur. La page ne doit pas se recharger.

Attention : `.value` donne toujours du **texte**. `Number(...)` le transforme en nombre.

### 9.3 Plus ou moins

Affichez dans `#message` :

| Situation | Message |
|---|---|
| Le secret est plus grand | C'est plus ! |
| Le secret est plus petit | C'est moins ! |
| C'est le bon nombre | Gagné ! |

### 9.4 Compter les essais

À chaque essai, le nombre affiché dans `#essais` augmente de 1.

### 9.5 Refuser les mauvaises réponses

Champ vide, `0`, `101` : affichez « Un nombre de 1 à 100 ». Cet essai ne compte **pas**.

### 9.6 Rejouer

Le bouton « Rejouer » choisit un nouveau secret, remet les essais à 0 et vide le message et le champ.

### Le juste nombre, pour les rapides

1. Quand on a gagné, le bouton « Essayer » ne marche plus, jusqu'à « Rejouer ».
2. Le message est vert quand on gagne.
3. Maximum 7 essais. Ensuite : « Perdu, c'était 42 ».
4. Affichez la liste des nombres déjà essayés.
5. Gardez le meilleur score après avoir rechargé la page, avec `localStorage`.

Avant d'envoyer, retirez le `console.log` du secret.

## Pour les rapides

- Exercice 8 : affichez le nombre d'articles, toujours à jour.
- Exercice 8 : gardez la liste après avoir rechargé la page, avec `localStorage`.
- Exercice 5 : refaites-le avec `filter()` et `reduce()`, sans boucle `for`.

## À la fin du cours

Envoyez vos exercices sur votre repo : [Créer son repo GitHub](../theorie/06__creer-son-repo-github.md).
