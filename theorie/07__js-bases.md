# JavaScript, les bases

JavaScript s'exécute **dans le navigateur**. Il rend la page vivante : réagir à un clic, changer un texte,
aller chercher des données sans recharger.

Les exercices : [JavaScript, les bases en 9 exercices](../courses/01__js-bases-exercices.md)

## 1. Où l'écrire ?

Dans un fichier à part, chargé à la fin de la page :

```html
<h1>Ma page</h1>

<script src="script.js"></script>
```

À la fin, parce que le navigateur lit de haut en bas : le script doit trouver des éléments déjà créés.

`console.log()` affiche dans la console du navigateur (`F12`). C'est l'équivalent de `var_dump()` en PHP.

## 2. Les variables

[Documentation MDN](https://developer.mozilla.org/fr/docs/Web/JavaScript/Reference/Statements/let)

```js
const prenom = 'Sarah';   // ne sera pas remplacée
let score = 0;            // peut changer
score = score + 1;

console.log('Bonjour ' + prenom);          // Bonjour Sarah
console.log(`${prenom} : ${score} point`); // Sarah : 1 point
```

- `const` par défaut. `let` si la valeur doit changer. `var` est l'ancienne façon : à éviter.
- Les accents graves `` ` `` permettent de mettre une variable dans le texte avec `${...}`.

### Attention au `+`

```js
console.log(5 + 3);            // 8
console.log('5' + 3);          // 53 : du texte, donc on colle
console.log(Number('5') + 3);  // 8
```

Ce qui vient d'un champ de formulaire est **toujours du texte**. Pour calculer : `Number(...)`.

### Attention à l'apostrophe

`'C'est plus'` provoque une erreur : l'apostrophe ferme le texte trop tôt. Prenez des guillemets doubles :

```js
console.log("C'est plus");
```

## 3. Les conditions

```js
const note = 12;

if (note >= 16) {
  console.log('Très bien');
} else if (note >= 10) {
  console.log('Réussi');
} else {
  console.log('À retravailler');
}
// Réussi
```

Comme en PHP : `===` pour comparer, `&&` pour « et », `||` pour « ou », `!` pour le contraire.
Seule différence ici : `else if` s'écrit en deux mots.

```js
const stock = 0;
console.log(stock > 0 ? 'En stock' : 'Épuisé');   // Épuisé
```

## 4. Les tableaux et les objets

```js
const fruits = ['pomme', 'poire'];
fruits.push('kiwi');            // ajoute à la fin
console.log(fruits[0]);         // pomme
console.log(fruits.length);     // 3

const produit = { nom: 'Clavier', prix: 49.9 };
console.log(produit.nom);       // Clavier
produit.prix = 45;              // on peut modifier l'intérieur
```

Un **tableau** est une liste. Un **objet** est une fiche avec des noms de champs.
`const` empêche de remplacer la boîte, pas de changer ce qu'il y a dedans.

## 5. Les boucles

```js
const prix = [10, 20, 5];
let total = 0;

for (const p of prix) {
  total = total + p;
}
console.log(total);   // 35

for (let i = 1; i <= 3; i++) {
  console.log(i);     // 1, puis 2, puis 3
}
```

- `for...of` pour parcourir une liste. C'est le `foreach` de PHP.
- `for` quand on sait combien de fois.

## 6. Les fonctions

```js
function double(n) {
  return n * 2;
}
console.log(double(5));   // 10

// La même en version courte, dite « fléchée »
const triple = (n) => n * 3;
console.log(triple(5));   // 15
```

Sans `return`, une fonction renvoie `undefined`.

## 7. Le hasard : comment ça marche ?

[Documentation MDN](https://developer.mozilla.org/fr/docs/Web/JavaScript/Reference/Global_Objects/Math/random)

`Math.random()` donne un nombre à virgule, de 0 à presque 1. Il peut donner 0, jamais 1.
À chaque appel, le nombre change.

Pour lancer un dé, il faut un nombre **entier**, de 1 à 6 :

```js
const de = Math.floor(Math.random() * 6) + 1;
```

Le calcul se lit de l'intérieur vers l'extérieur. Voici trois tirages, étape par étape :

| Étape | Ce que ça fait | Le plus petit | Au milieu | Le plus grand |
|---|---|---|---|---|
| `Math.random()` | Tire un nombre | 0 | 0.5 | 0.99 |
| `* 6` | Agrandit | 0 | 3 | 5.94 |
| `Math.floor(...)` | Enlève la virgule | 0 | 3 | 5 |
| `+ 1` | Décale, pour commencer à 1 | **1** | **4** | **6** |

- Le `6` est le nombre de résultats possibles. Le `+ 1` est le plus petit résultat.
- Sans `Math.floor`, on aurait des dés à 4,37.
- Sans `+ 1`, on aurait 0 à 5 : parfois 0, jamais 6.

**Est-ce du vrai hasard ?** Pas tout à fait. L'ordinateur fait un calcul dont le résultat a l'air imprévisible : on dit « pseudo-aléatoire ».
C'est parfait pour un jeu, mais pas pour créer un mot de passe.

## 8. Changer la page

La page est un arbre d'éléments, appelé le **DOM**. JavaScript peut en attraper un et le modifier.

```html
<p id="message">Bonjour</p>
<button id="bouton">Changer</button>
```

```js
const message = document.querySelector('#message');
const bouton = document.querySelector('#bouton');

bouton.addEventListener('click', () => {
  message.textContent = 'Au revoir';
  message.style.color = 'red';
});
```

Toujours les 3 mêmes étapes :

1. **Attraper** : `querySelector`, avec un sélecteur comme en CSS (`#id`, `.classe`, `p`).
2. **Écouter** : `addEventListener('click', ...)`. Aussi : `input`, `submit`, `change`.
3. **Modifier** : `textContent`, `style`, `classList.add('actif')`.

### Créer et supprimer un élément

```js
const ligne = document.createElement('li');
ligne.textContent = 'Pommes';
document.querySelector('ul').append(ligne);

ligne.remove();
```

### Lire un champ

```js
const age = Number(document.querySelector('#age').value);
```

## 9. Les formulaires

```html
<form id="formulaire">
  <input id="prenom">
  <button>Envoyer</button>
</form>
<p id="bonjour"></p>
```

```js
const formulaire = document.querySelector('#formulaire');
const prenom = document.querySelector('#prenom');

formulaire.addEventListener('submit', (event) => {
  event.preventDefault();           // ne recharge pas la page

  if (prenom.value.trim() === '') {
    return;                         // on sort : la suite n'est pas exécutée
  }

  document.querySelector('#bonjour').textContent = `Bonjour ${prenom.value}`;
  prenom.value = '';                // vide le champ
});
```

- On écoute `submit` sur le **formulaire**, pas `click` sur le bouton : la touche Entrée marche aussi.
- Un formulaire recharge la page par défaut. `preventDefault()` l'en empêche.
- On lit `.value` **dans** la fonction, au moment de l'envoi. En dehors, le champ est encore vide.
- `.trim()` enlève les espaces au début et à la fin.

## Lire une erreur

La console donne le message, le fichier et la ligne. Lisez-les avant de changer quoi que ce soit.

| Message | Cause fréquente |
|---|---|
| `x is not defined` | Faute de frappe, ou variable jamais créée |
| `Cannot read properties of null` | `querySelector` n'a rien trouvé : mauvais `id`, ou script chargé trop tôt |
| `Assignment to constant variable` | On remplace une `const` : utiliser `let` |
| `x is not a function` | Faute de frappe dans le nom, ou ce n'est pas une fonction |
| Rien ne se passe | Fichier non enregistré, ou mauvais chemin dans `src` |
| `NaN` | Un calcul avec du texte qui n'est pas un nombre |
