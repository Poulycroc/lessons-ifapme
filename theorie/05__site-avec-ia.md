# PHP, partie 3 : construire un site avec l'IA

Un site complet et fonctionnel, avec une IA pour écrire une partie du code. Une seule règle :

> **Vous signez le code. Si vous ne savez pas expliquer une ligne, elle n'entre pas dans le projet.**

L'IA écrit vite et avec assurance, même quand elle se trompe. Votre travail : savoir quoi demander, et vérifier.

## Le projet : les réservations d'un restaurant

Le client, Chez Nino, vous envoie ceci :

> 1. Un visiteur réserve avec son nom, une date et un nombre de personnes.
> 2. Une réservation compte de 1 à 8 personnes.
> 3. On ne réserve pas dans le passé. Aujourd'hui est accepté.
> 4. Le restaurant a 20 places par jour. S'il n'en reste pas assez, on affiche combien il en reste.
> 5. Nino voit toutes les réservations à venir, par date, et peut en annuler une.
> 6. La page de Nino est protégée par un mot de passe.

## Étape 1 : comprendre, sans IA

Sur papier, en groupe :

- Quelles pages ? Quels champs ? Quelle table ?
- Que se passe-t-il si tout est complet ?
- Qu'est-ce que le client n'a **pas** dit ? Écrivez 3 questions à lui poser.

Une IA ne vous dira pas toujours que la demande est incomplète. Souvent, elle invente la réponse.

## Étape 2 : la table, sans IA

```sql
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    jour DATE NOT NULL,
    personnes INT NOT NULL
);
```

Vous savez l'écrire, et tout le reste en dépend.

## Étape 3 : demander petit morceau par petit morceau

« Fais-moi un site de réservation » donne 400 lignes que personne ne relira. Demandez **une page à la fois**.

Une bonne demande contient 4 choses :

| | Exemple |
|---|---|
| Le contexte | PHP sans framework, PDO, MySQL. Voici ma table et mon `db.php`. |
| La tâche | Écris seulement `reserver.php` : le formulaire et l'enregistrement. |
| Les règles | De 1 à 8 personnes, pas de date passée, 20 places par jour. |
| Les limites | Requêtes préparées. Pas de librairie. Code simple, pour débutant. |

Ajoutez à la fin : **« Avant de coder, pose-moi les questions nécessaires. »**

Ne collez jamais dans une IA un vrai mot de passe, ni les données de vrais clients.

## Étape 4 : relire avant de lancer

- [ ] Je sais expliquer chaque ligne.
- [ ] Les requêtes SQL utilisent `prepare()` et des `?`.
- [ ] Tout texte affiché passe par `htmlspecialchars()`.
- [ ] Les données sont vérifiées en PHP, pas seulement dans le HTML.
- [ ] Chaque règle du client est dans le code. Je montre la ligne.
- [ ] Rien en trop : pas de page ni d'option que personne n'a demandée.

## Étape 5 : essayer de casser

Testez les limites, pas seulement le cas normal :

| Je teste | J'attends |
|---|---|
| 0, 1, 8 et 9 personnes | refusé, accepté, accepté, refusé |
| hier, aujourd'hui | refusé, accepté |
| 18 places prises, puis une demande de 2, puis de 1 | acceptée, puis refusée |
| un nom comme `<b>Léa</b>` ou `L'Hermite` | affiché tel quel, sans erreur |
| la page de Nino sans mot de passe | refusée |

Un bug trouvé ? Comprenez-le **d'abord**. Ensuite, demandez une correction précise, pas « ça marche pas ».

## Exercice : relisez le code d'une IA

Une IA a livré ce code pour `reserver.php`. Il tourne, et la démo se passe bien.

```php
<?php
require 'db.php';

$nom = $_POST['nom'];
$jour = $_POST['jour'];
$personnes = $_POST['personnes'];

$total = $pdo->query("SELECT SUM(personnes) FROM reservations WHERE jour = '$jour'")->fetchColumn();

if ($total > 20) {
    echo 'Désolé, nous sommes complets.';
} else {
    $pdo->query("INSERT INTO reservations (nom, jour, personnes) VALUES ('$nom', '$jour', $personnes)");
    echo "Merci $nom, votre table est réservée !";
}
```

1. Quelles règles du client ne sont pas respectées ? Citez leur numéro.
2. Trouvez les 2 failles de sécurité.
3. Il y a déjà 18 personnes. Quelqu'un réserve pour 6. Que se passe-t-il ?
4. Corrigez le code, sans IA.

## À rendre

- Le site qui fonctionne.
- Vos demandes à l'IA, copiées dans un fichier.
- Une erreur que l'IA a faite, et comment vous l'avez trouvée.
- 2 minutes à l'oral : on choisit un morceau de code, vous l'expliquez.
