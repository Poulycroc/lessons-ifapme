# Test de niveau : HTML, CSS, JavaScript, PHP

5 questions, 25 minutes, sur papier. **Ce n'est pas coté.**

- Pas d'ordinateur, pas d'IA : le but est de savoir d'où vous partez.
- Vous ne savez pas ? Écrivez « je ne sais pas ». C'est une réponse utile.

Avant de commencer, donnez-vous une note de 0 (jamais vu) à 5 (à l'aise) en HTML, CSS, JavaScript et PHP.

## 1. HTML : trouvez les erreurs

Ce code contient 3 erreurs. Recopiez-le en le corrigeant.

```html
<h1>Mon site<h1>
<img href="chat.jpg" alt="Un chat">
<a src="contact.html">Me contacter</a>
```

## 2. CSS : de quelle couleur ?

```css
p { color: blue; }
#intro { color: green; }
.important { color: red; }
```

```html
<p>Texte A</p>
<p class="important">Texte B</p>
<p id="intro" class="important">Texte C</p>
```

1. De quelle couleur est chaque texte ?
2. Écrivez la règle CSS qui centre le texte de tous les `h1`.

## 3. JavaScript : qu'est-ce qui s'affiche ?

```js
const prix = [5, 10, 20];
let total = 0;

for (const p of prix) {
  if (p >= 10) {
    total = total + p;
  }
}

console.log(total);
console.log('5' + 3);
```

1. Qu'affiche chaque `console.log` ?
2. Expliquez avec vos mots ce que fait la boucle.

## 4. PHP : lire et modifier

```php
<?php
$prenom = 'Sarah';
$age = 18;

if ($age > 18) {
    $statut = 'majeure';
} else {
    $statut = 'mineure';
}

echo $prenom . ' est ' . $statut;
```

1. Qu'affiche ce code ?
2. En Belgique, on est majeur à 18 ans. Que faut-il changer dans le code ?

## 5. Qui fait quoi ?

Pour chaque tâche, choisissez le langage le plus adapté : HTML, CSS, JavaScript ou PHP.

1. Mettre un titre et un paragraphe dans une page.
2. Changer la couleur d'un bouton quand la souris passe dessus.
3. Afficher un message quand on clique sur un bouton, sans recharger la page.
4. Enregistrer un formulaire d'inscription dans une base de données.

Dernière question : lequel de ces 4 langages s'exécute sur le serveur, et pas dans le navigateur ?
