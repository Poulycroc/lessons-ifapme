# JavaScript : les bases en 8 exercices

Le cours : [JavaScript, les bases](../theorie/07__js-bases.md). Non coté, sans IA.

## Préparer

Créez un dossier `01-js-bases` avec 2 fichiers.

`index.html` :

```html
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>JS, les bases</title>

<h1>JS, les bases</h1>

<script src="script.js"></script>
```

`script.js` :

```js
console.log('Ça marche');
```

Ouvrez `index.html` dans le navigateur, puis la console : `F12` (sur Mac : `Cmd` + `Option` + `J` dans Chrome).
Vous devez lire « Ça marche ».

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

On passe dans la page. Ajoutez dans `index.html`, **avant** la balise `<script>` :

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

## Pour les rapides

- Exercice 8 : affichez le nombre d'articles, toujours à jour.
- Exercice 8 : gardez la liste après avoir rechargé la page, avec `localStorage`.
- Exercice 5 : refaites-le avec `filter()` et `reduce()`, sans boucle `for`.

## À la fin du cours

Envoyez vos exercices sur votre repo : [Créer son repo GitHub](../theorie/06__creer-son-repo-github.md).
