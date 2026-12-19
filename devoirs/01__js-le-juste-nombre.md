# Devoir 1 : le juste nombre

À montrer au prochain cours : **samedi 16 janvier 2027** pour la 5D.

Non coté, sans IA. Au cours, vous me montrez votre page et vous m'expliquez votre code. Pas fini ? Montrez quand même ce que vous avez.

- Obligatoire : **le juste nombre**, étapes 1 à 6.
- Bonus : 5 petits exercices pour revoir le cours du 19 décembre.

Pour vous aider : [JavaScript, les bases](../theorie/07__js-bases.md) et le [code fait en classe](../courses/00__html-js-css-base/script.js).

## Le juste nombre

L'ordinateur choisit un nombre entre 1 et 100. Le joueur le devine, la page répond « C'est plus » ou « C'est moins ».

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

### 1. Le nombre secret

Cette ligne donne un nombre entier au hasard, de 1 à 100 :

```js
let secret = Math.floor(Math.random() * 100) + 1;
```

Affichez-le dans la console, pour pouvoir tester. Rechargez plusieurs fois : il doit changer.

### 2. Lire la réponse

Quand on envoie le formulaire, affichez dans la console le nombre écrit par le joueur. La page ne doit pas se recharger.

Attention : `.value` donne toujours du **texte**. `Number(...)` le transforme en nombre.

### 3. Plus ou moins

Affichez dans `#message` :

| Situation | Message |
|---|---|
| Le secret est plus grand | C'est plus ! |
| Le secret est plus petit | C'est moins ! |
| C'est le bon nombre | Gagné ! |

### 4. Compter les essais

À chaque essai, le nombre affiché dans `#essais` augmente de 1.

### 5. Refuser les mauvaises réponses

Champ vide, `0`, `101` : affichez « Un nombre de 1 à 100 ». Cet essai ne compte **pas**.

### 6. Rejouer

Le bouton « Rejouer » choisit un nouveau secret, remet les essais à 0 et vide le message et le champ.

### Pour aller plus loin

1. Quand on a gagné, le bouton « Essayer » ne marche plus, jusqu'à « Rejouer ».
2. Le message est vert quand on gagne.
3. Maximum 7 essais. Ensuite : « Perdu, c'était 42 ».
4. Affichez la liste des nombres déjà essayés.
5. Gardez le meilleur score après avoir rechargé la page, avec `localStorage`.

## Bonus : revoir le cours

Dans un dossier `03-bonus`. Faites ceux que vous voulez, dans l'ordre que vous voulez.

### Bonus 1. Trouver l'erreur

Chaque code a **une** erreur. Trouvez-la d'abord sans tester, puis corrigez. La page contient :

```html
<p id="message"></p>
<p>Compteur : <span id="valeur">0</span></p>
<button id="plus">+1</button>
```

**A.** La console affiche une erreur avec `null`.

```js
const plus = document.querySelector('plus');
plus.addEventListener('click', () => console.log('clic'));
```

**B.** Aucune erreur, mais rien ne se passe au clic.

```js
const plus = document.querySelector('#plus');
plus.addEventListener('onclick', () => console.log('clic'));
```

**C.** Le compteur reste bloqué à 1.

```js
const plus = document.querySelector('#plus');
const valeur = document.querySelector('#valeur');

plus.addEventListener('click', () => {
  let compteur = 0;
  compteur = compteur + 1;
  valeur.textContent = compteur;
});
```

**D.** Erreur dans la console au premier clic.

```js
const plus = document.querySelector('#plus');
const valeur = document.querySelector('#valeur');
const compteur = 0;

plus.addEventListener('click', () => {
  compteur = compteur + 1;
  valeur.textContent = compteur;
});
```

**E.** Le script ne démarre même pas.

```js
const message = document.querySelector('#message');
message.textContent = 'C'est gagné !';
```

### Bonus 2. Le compteur amélioré

Repartez du compteur fait en classe.

1. Ajoutez un bouton `+5`.
2. Le compteur ne dépasse jamais 20. À 18, un clic sur `+5` donne 20.
3. À 20, la page affiche « Maximum atteint ». Le message disparaît si on redescend.

### Bonus 3. La liste limitée

Repartez de la liste de courses faite en classe.

1. La liste contient au maximum 5 articles.
2. La page affiche le nombre d'articles, par exemple « 3 / 5 ».
3. Ce nombre reste juste quand on **supprime** un article.

### Bonus 4. Le dé

1. Un bouton « Lancer » affiche un nombre au hasard, de 1 à 6.
2. Affichez aussi le nombre de lancers et le total des points.
3. Si on fait 6, le nombre devient vert. Il redevient normal au lancer suivant.

### Bonus 5. Avec vos mots

Répondez dans un fichier `reponses.md`, une ou deux phrases par question.

1. Quelle est la différence entre `let` et `const` ?
2. Quelles sont les 3 étapes pour rendre une page interactive ?
3. Pourquoi le `<script>` est-il à la fin du `<body>` ?
4. À quoi sert `event.preventDefault()` ?
5. Que donne `'5' + 3`, et pourquoi ?

## Envoyer

1. Retirez le `console.log` du secret.
2. Envoyez vos dossiers sur votre repo `lpb-exercices` : [Créer son repo GitHub](../theorie/06__creer-son-repo-github.md).
3. Vérifiez sur GitHub que vos fichiers sont bien là.
